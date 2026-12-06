"""CP-SAT solver untuk Sistem Penjadwalan Pengajar Madrasah Diniyah.

Dipanggil oleh Laravel:
    python run_solver_cli.py input.json output.json

Model menggunakan hard constraints C1-C9 sesuai konfigurasi database/proposal.
"""

from __future__ import annotations

import json
import sys
import time
from collections import defaultdict
from pathlib import Path
from typing import Any

try:
    from ortools.sat.python import cp_model
except ImportError as exc:  # pragma: no cover - pesan untuk instalasi lokal
    raise SystemExit(
        "Modul OR-Tools belum terpasang. Jalankan: python -m pip install -r solver/requirements.txt"
    ) from exc


def solve(data: dict[str, Any]) -> dict[str, Any]:
    days = [str(day).lower() for day in data["hari"]]
    slots = data["slot_waktu"]
    classes = data["kelas"]
    curriculum = data["kurikulum_kelas"]
    assignments = data["penugasan"]
    availability_raw = data.get("ketersediaan", {})
    blocked_raw = data.get("blokir_pengajar", [])

    slot_ids = [int(slot["id"]) for slot in slots]
    slot_codes = {int(slot["id"]): str(slot["kode_slot"]) for slot in slots}
    class_by_id = {int(item["id"]): item for item in classes}

    availability: dict[int, set[str]] = {
        int(teacher_id): {str(day).lower() for day in teacher_days}
        for teacher_id, teacher_days in availability_raw.items()
    }
    blocked = {
        (int(item["pengajar_id"]), str(item["hari"]).lower(), int(item["slot_waktu_id"]))
        for item in blocked_raw
    }

    assignment_by_course: dict[tuple[int, int], list[dict[str, Any]]] = defaultdict(list)
    for assignment in assignments:
        key = (int(assignment["kelas_id"]), int(assignment["mapel_id"]))
        assignment_by_course[key].append(assignment)

    model = cp_model.CpModel()
    variables: dict[tuple[int, str, int], Any] = {}
    variables_by_course: dict[tuple[int, int], list[Any]] = defaultdict(list)
    variables_by_course_day: dict[tuple[int, int, str], list[Any]] = defaultdict(list)
    variables_by_class_slot: dict[tuple[int, str, int], list[Any]] = defaultdict(list)
    variables_by_teacher_slot: dict[tuple[int, str, int], list[Any]] = defaultdict(list)

    combinations_before_pruning = 0

    # Setiap variabel mewakili satu penugasan pengajar-mapel-kelas pada hari dan slot tertentu.
    for course in curriculum:
        class_id = int(course["kelas_id"])
        mapel_id = int(course["mapel_id"])
        frequency = int(course["frekuensi_mingguan"])
        course_key = (class_id, mapel_id)
        candidates = assignment_by_course.get(course_key, [])
        combinations_before_pruning += len(candidates) * len(days) * len(slots)

        for assignment in candidates:
            assignment_id = int(assignment["id"])
            teacher_id = int(assignment["pengajar_id"])
            available_days = availability.get(teacher_id, set())

            for day in days:
                if day not in available_days:
                    continue
                for slot_id in slot_ids:
                    if (teacher_id, day, slot_id) in blocked:
                        continue

                    var = model.NewBoolVar(
                        f"x_a{assignment_id}_t{teacher_id}_c{class_id}_m{mapel_id}_{day}_s{slot_id}"
                    )
                    variables[(assignment_id, day, slot_id)] = var
                    variables_by_course[course_key].append(var)
                    variables_by_course_day[(class_id, mapel_id, day)].append(var)
                    variables_by_class_slot[(class_id, day, slot_id)].append(var)
                    variables_by_teacher_slot[(teacher_id, day, slot_id)].append(var)

        # C4: frekuensi mingguan setiap mata pelajaran mengikuti kurikulum.
        model.Add(sum(variables_by_course[course_key]) == frequency)

        # C8: Tilawati untuk Ula 1, Ula 2, dan Ula 3 dua kali pada hari berbeda.
        class_name = str(class_by_id[class_id]["nama_kelas"])
        mapel_name = str(course["nama_mapel"]).strip().casefold()
        if mapel_name == "tilawati" and class_name in {"Ula 1", "Ula 2", "Ula 3"}:
            model.Add(frequency == 2)
            for day in days:
                model.Add(sum(variables_by_course_day[(class_id, mapel_id, day)]) <= 1)

    # C1: seorang pengajar maksimal mengajar satu kelas pada hari dan slot yang sama,
    # termasuk bentrok dengan jadwal aktif jenjang yang tidak sedang digenerate.
    for variables_for_teacher_slot in variables_by_teacher_slot.values():
        model.Add(
            sum(variables_for_teacher_slot) <= 1)

    # C5 dan C6: setiap kelas harus memiliki tepat satu mata pelajaran di setiap slot.
    for class_item in classes:
        class_id = int(class_item["id"])
        for day in days:
            for slot_id in slot_ids:
                model.Add(sum(variables_by_class_slot[(class_id, day, slot_id)]) == 1)

    solver = cp_model.CpSolver()
    solver.parameters.max_time_in_seconds = float(data.get("max_time_seconds", 90))
    solver.parameters.num_search_workers = 8
    solver.parameters.random_seed = 42

    started = time.perf_counter()
    status = solver.Solve(model)
    elapsed = time.perf_counter() - started
    status_name = solver.StatusName(status)
    success = status in (cp_model.OPTIMAL, cp_model.FEASIBLE)

    output: dict[str, Any] = {
        "success": success,
        "status": status_name,
        "waktu_komputasi_detik": round(elapsed, 6),
        "total_kombinasi_awal": int(combinations_before_pruning),
        "variabel_aktif": len(variables),
        "jumlah_cabang": int(solver.NumBranches()),
        "jumlah_konflik": int(solver.NumConflicts()),
        "jumlah_jadwal": 0,
        "jadwal": [],
    }

    if success:
        schedule = []
        day_order = {day: index for index, day in enumerate(days)}
        slot_order = {slot_id: index for index, slot_id in enumerate(slot_ids)}

        for (assignment_id, day, slot_id), variable in variables.items():
            if solver.Value(variable) != 1:
                continue
            assignment = next(item for item in assignments if int(item["id"]) == assignment_id)
            schedule.append(
                {
                    "penugasan_id": assignment_id,
                    "pengajar_id": int(assignment["pengajar_id"]),
                    "kelas_id": int(assignment["kelas_id"]),
                    "mapel_id": int(assignment["mapel_id"]),
                    "hari": day,
                    "slot_waktu_id": slot_id,
                    "kode_slot": slot_codes[slot_id],
                }
            )

        schedule.sort(
            key=lambda item: (
                int(item["kelas_id"]),
                day_order[item["hari"]],
                slot_order[int(item["slot_waktu_id"])],
            )
        )
        output["jadwal"] = schedule
        output["jumlah_jadwal"] = len(schedule)

    return output


def main() -> int:
    if len(sys.argv) != 3:
        print("Usage: python run_solver_cli.py <input.json> <output.json>", file=sys.stderr)
        return 2

    input_path = Path(sys.argv[1])
    output_path = Path(sys.argv[2])

    try:
        with input_path.open("r", encoding="utf-8") as file:
            input_data = json.load(file)

        result = solve(input_data)
        output_path.parent.mkdir(parents=True, exist_ok=True)
        with output_path.open("w", encoding="utf-8") as file:
            json.dump(result, file, indent=2, ensure_ascii=False)
        return 0
    except Exception as exc:  # tulis error agar Laravel dapat menampilkan penyebabnya
        print(f"Solver error: {type(exc).__name__}: {exc}", file=sys.stderr)
        return 1


if __name__ == "__main__":
    raise SystemExit(main())
