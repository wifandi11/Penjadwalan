
from __future__ import annotations

import json
import sys
import time
from collections import defaultdict
from pathlib import Path
from typing import Any

try:
    from ortools.sat.python import cp_model
except ImportError as exc:
    raise SystemExit(
        "Modul OR-Tools belum terpasang. "
        "Jalankan: python -m pip install -r solver/requirements.txt"
    ) from exc


def solve(data: dict[str, Any]) -> dict[str, Any]:

    # =========================================================
    # 1. INPUT DATA PENJADWALAN
    # =========================================================

    days = [str(day).strip().lower() for day in data["hari"]]

    slots = data["slot_waktu"]
    classes = data["kelas"]
    curriculum = data["kurikulum_kelas"]
    assignments = data["penugasan"]

    availability_raw = data.get("ketersediaan", {})
    blocked_raw = data.get("blokir_pengajar", [])

    if not days:
        raise ValueError("Data hari penjadwalan kosong.")

    # C9: hanya menggunakan slot JP1 dan JP2.
    allowed_slot_codes = {"JP1", "JP2"}

    allowed_slots = [
        slot for slot in slots
        if str(slot["kode_slot"]).strip().upper() in allowed_slot_codes
    ]

    slot_codes = {
        int(slot["id"]): str(slot["kode_slot"]).strip().upper()
        for slot in allowed_slots
    }

    slot_ids = list(slot_codes.keys())

    if set(slot_codes.values()) != allowed_slot_codes:
        raise ValueError(
            "Slot waktu harus menyediakan JP1 dan JP2."
        )

    if not classes:
        raise ValueError("Data kelas kosong.")

    if not curriculum:
        raise ValueError("Data kurikulum kelas kosong.")

    if not assignments:
        raise ValueError("Data penugasan kosong.")

    class_by_id = {
        int(item["id"]): item
        for item in classes
    }

    assignment_by_id = {
        int(item["id"]): item
        for item in assignments
    }

    if len(assignment_by_id) != len(assignments):
        raise ValueError("Ditemukan ID penugasan yang duplikat.")

    # =========================================================
    # 2. PENGOLAHAN DATA
    # =========================================================

    availability: dict[int, set[str]] = {
        int(teacher_id): {
            str(day).strip().lower()
            for day in teacher_days
        }
        for teacher_id, teacher_days in availability_raw.items()
    }

    blocked = {
        (
            int(item["pengajar_id"]),
            str(item["hari"]).strip().lower(),
            int(item["slot_waktu_id"])
        )
        for item in blocked_raw
    }

    # C2 dan C3:
    # Penugasan dikelompokkan berdasarkan kelas dan mata pelajaran.
    # Hanya penugasan yang sesuai dengan kurikulum kelas yang
    # akan menjadi kandidat variabel keputusan.

    assignment_by_course: dict[
        tuple[int, int], list[dict[str, Any]]
    ] = defaultdict(list)

    for assignment in assignments:

        key = (
            int(assignment["kelas_id"]),
            int(assignment["mapel_id"])
        )

        assignment_by_course[key].append(assignment)

    # =========================================================
    # 3. PEMBUATAN MODEL CP-SAT
    # =========================================================

    model = cp_model.CpModel()

    variables: dict[tuple[int, str, int], Any] = {}

    variables_by_course: dict[
        tuple[int, int], list[Any]
    ] = defaultdict(list)

    variables_by_course_day: dict[
        tuple[int, int, str], list[Any]
    ] = defaultdict(list)

    variables_by_class_slot: dict[
        tuple[int, str, int], list[Any]
    ] = defaultdict(list)

    variables_by_teacher_slot: dict[
        tuple[int, str, int], list[Any]
    ] = defaultdict(list)

    combinations_before_pruning = 0

    # =========================================================
    # 4. INISIALISASI DOMAIN DAN PEMBUATAN VARIABEL
    # =========================================================

    for course in curriculum:

        class_id = int(course["kelas_id"])
        mapel_id = int(course["mapel_id"])
        frequency = int(course["frekuensi_mingguan"])

        course_key = (class_id, mapel_id)

        if class_id not in class_by_id:
            raise ValueError(
                f"Kelas ID {class_id} tidak ditemukan."
            )

        if frequency < 1:
            raise ValueError(
                f"Frekuensi mata pelajaran kelas {class_id}, "
                f"mapel {mapel_id} harus lebih dari 0."
            )

        # C2 dan C3: mengambil kandidat penugasan
        # yang sesuai dengan kelas dan mata pelajaran kurikulum.
        candidates = assignment_by_course.get(course_key, [])

        if not candidates:
            raise ValueError(
                f"Tidak ditemukan penugasan untuk kelas "
                f"{class_id}, mapel {mapel_id}."
            )

        combinations_before_pruning += (
            len(candidates) * len(days) * len(slot_ids)
        )

        for assignment in candidates:

            assignment_id = int(assignment["id"])
            teacher_id = int(assignment["pengajar_id"])

            available_days = availability.get(
                teacher_id, set()
            )

            for day in days:

                # C7: pengajar hanya dapat dijadwalkan
                # pada hari yang tersedia.
                if day not in available_days:
                    continue

                for slot_id in slot_ids:

                    # C1: blokir jadwal aktif dari jenjang
                    # lain juga disaring sebelum variabel dibuat.
                    if (teacher_id, day, slot_id) in blocked:
                        continue

                    # Variabel keputusan Boolean.
                    var = model.NewBoolVar(
                        f"x_a{assignment_id}_t{teacher_id}_"
                        f"c{class_id}_m{mapel_id}_{day}_s{slot_id}"
                    )

                    variables[
                        (assignment_id, day, slot_id)
                    ] = var

                    # Pengelompokan variabel untuk constraint.
                    variables_by_course[course_key].append(var)

                    variables_by_course_day[
                        (class_id, mapel_id, day)
                    ].append(var)

                    variables_by_class_slot[
                        (class_id, day, slot_id)
                    ].append(var)

                    variables_by_teacher_slot[
                        (teacher_id, day, slot_id)
                    ].append(var)

    # =========================================================
    # 5. PENERAPAN CONSTRAINT C1-C9
    # =========================================================

    # ---------------------------------------------------------
    # C1: PENGAJAR TIDAK BOLEH BENTROK
    # Satu pengajar maksimal mengajar satu kelas pada
    # hari dan slot waktu yang sama.
    # ---------------------------------------------------------

    for variables_for_teacher_slot in (
        variables_by_teacher_slot.values()
    ):

        model.Add(
            sum(variables_for_teacher_slot) <= 1
        )

    # ---------------------------------------------------------
    # C2: KESESUAIAN PENGAJAR DENGAN MAPEL, KELAS, JENJANG
    #
    # Kandidat variabel hanya dibuat dari data penugasan
    # yang cocok dengan kelas dan mapel pada kurikulum.
    # Identitas kelas juga menentukan jenjangnya.
    # ---------------------------------------------------------

    # Implementasi C2 dilakukan pada pembentukan candidates
    # dan penyaringan variabel di bagian inisialisasi domain.
    # Tidak diperlukan constraint tambahan karena variabel
    # yang tidak sesuai tidak pernah dibuat.

    # ---------------------------------------------------------
    # C3: MATA PELAJARAN SESUAI DENGAN KELAS DAN JENJANG
    #
    # Kurikulum kelas menjadi acuan mata pelajaran yang
    # boleh dibuatkan variabel keputusan.
    # ---------------------------------------------------------

    # Implementasi C3 dilakukan melalui course_key dan
    # assignment_by_course pada pembentukan domain.
    # Mapel yang tidak terdapat dalam kurikulum kelas
    # tidak menjadi kandidat penjadwalan.

    # ---------------------------------------------------------
    # C4: FREKUENSI MATA PELAJARAN PER MINGGU
    # Jumlah penempatan harus sama dengan frekuensi kurikulum.
    # ---------------------------------------------------------

    for course in curriculum:

        course_key = (
            int(course["kelas_id"]),
            int(course["mapel_id"])
        )

        frequency = int(course["frekuensi_mingguan"])

        model.Add(
            sum(variables_by_course[course_key]) == frequency
        )

    # ---------------------------------------------------------
    # C5: SETIAP KELAS WAJIB MEMPEROLEH SELURUH MAPEL
    # Setiap mata pelajaran dalam kurikulum minimal
    # mendapatkan satu penempatan dalam satu minggu.
    # ---------------------------------------------------------

    for course in curriculum:

        course_key = (
            int(course["kelas_id"]),
            int(course["mapel_id"])
        )

        model.Add(
            sum(variables_by_course[course_key]) >= 1
        )

    # ---------------------------------------------------------
    # C6: TIDAK BOLEH ADA JAM KOSONG
    # Setiap kelas harus memiliki tepat satu kegiatan
    # pada setiap hari dan slot pembelajaran.
    # ---------------------------------------------------------

    for class_item in classes:

        class_id = int(class_item["id"])

        for day in days:

            for slot_id in slot_ids:

                model.Add(
                    sum(
                        variables_by_class_slot[
                            (class_id, day, slot_id)
                        ]
                    ) == 1
                )

    # ---------------------------------------------------------
    # C7: HARI PENGAJAR SESUAI KETERSEDIAAN
    #
    # Sudah diterapkan pada inisialisasi domain:
    # variabel tidak dibuat jika hari tidak tersedia.
    # ---------------------------------------------------------

    # ---------------------------------------------------------
    # C8: TILAWATI UNTUK ULA 1, ULA 2, ULA 3
    # Frekuensi dua kali dalam seminggu dan harus
    # ditempatkan pada dua hari yang berbeda.
    # ---------------------------------------------------------

    for course in curriculum:

        class_id = int(course["kelas_id"])
        mapel_id = int(course["mapel_id"])

        class_name = str(
            class_by_id[class_id]["nama_kelas"]
        ).strip().casefold()

        mapel_name = str(
            course["nama_mapel"]
        ).strip().casefold()

        if (
            mapel_name == "tilawati"
            and class_name in {"ula 1", "ula 2", "ula 3"}
        ):

            course_key = (class_id, mapel_id)

            frequency = int(
                course["frekuensi_mingguan"]
            )

            if frequency != 2:
                raise ValueError(
                    f"Frekuensi Tilawati untuk {class_name} "
                    "harus 2 kali seminggu."
                )

            # Memastikan total penempatan Tilawati tepat dua.
            model.Add(
                sum(variables_by_course[course_key]) == 2
            )

            # Memastikan maksimal satu penempatan per hari.
            for day in days:

                model.Add(
                    sum(
                        variables_by_course_day[
                            (class_id, mapel_id, day)
                        ]
                    ) <= 1
                )

    # ---------------------------------------------------------
    # C9: HANYA MENGGUNAKAN SLOT JP1 DAN JP2
    #
    # Domain variabel sejak awal hanya dibentuk dari
    # slot yang kode_slot-nya JP1 atau JP2.
    # ---------------------------------------------------------

    # Implementasi C9 dilakukan pada bagian input data
    # melalui allowed_slots dan slot_ids.

    # =========================================================
    # 6. MENJALANKAN CP-SAT SOLVER
    # =========================================================

    solver = cp_model.CpSolver()

    solver.parameters.max_time_in_seconds = float(
        data.get("max_time_seconds", 90)
    )

    solver.parameters.num_search_workers = 8
    solver.parameters.random_seed = 42

    started = time.perf_counter()

    status = solver.Solve(model)

    elapsed = time.perf_counter() - started

    status_name = solver.StatusName(status)

    success = status in (
        cp_model.OPTIMAL,
        cp_model.FEASIBLE,
    )

    # =========================================================
    # 7. MENYIAPKAN OUTPUT
    # =========================================================

    output: dict[str, Any] = {
        "success": success,
        "status": status_name,
        "waktu_komputasi_detik": round(elapsed, 6),
        "total_kombinasi_awal": int(
            combinations_before_pruning
        ),
        "variabel_aktif": len(variables),
        "jumlah_cabang": int(solver.NumBranches()),
        "jumlah_konflik": int(solver.NumConflicts()),
        "jumlah_jadwal": 0,
        "jadwal": [],
    }

    # =========================================================
    # 8. SOLUSI DITEMUKAN DAN PEMBENTUKAN JADWAL
    # =========================================================

    if success:

        schedule = []

        day_order = {
            day: index
            for index, day in enumerate(days)
        }

        slot_order = {
            slot_id: index
            for index, slot_id in enumerate(slot_ids)
        }

        for (
            assignment_id,
            day,
            slot_id
        ), variable in variables.items():

            # Hanya mengambil variabel yang bernilai 1.
            if solver.Value(variable) != 1:
                continue

            assignment = assignment_by_id[assignment_id]

            schedule.append(
                {
                    "penugasan_id": assignment_id,
                    "pengajar_id": int(
                        assignment["pengajar_id"]
                    ),
                    "kelas_id": int(
                        assignment["kelas_id"]
                    ),
                    "mapel_id": int(
                        assignment["mapel_id"]
                    ),
                    "hari": day,
                    "slot_waktu_id": slot_id,
                    "kode_slot": slot_codes[slot_id],
                }
            )

        # Mengurutkan jadwal berdasarkan kelas, hari,
        # dan slot waktu.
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


# =============================================================
# 9. PROSES INPUT DAN OUTPUT FILE JSON
# =============================================================

def main() -> int:

    if len(sys.argv) != 3:

        print(
            "Usage: python run_solver_cli.py "
            "<input.json> <output.json>",
            file=sys.stderr
        )

        return 2

    input_path = Path(sys.argv[1])
    output_path = Path(sys.argv[2])

    try:

        with input_path.open(
            "r",
            encoding="utf-8"
        ) as file:

            input_data = json.load(file)

        result = solve(input_data)

        output_path.parent.mkdir(
            parents=True,
            exist_ok=True
        )

        with output_path.open(
            "w",
            encoding="utf-8"
        ) as file:

            json.dump(
                result,
                file,
                indent=2,
                ensure_ascii=False
            )

        return 0

    except Exception as exc:

        print(
            f"Solver error: {type(exc).__name__}: {exc}",
            file=sys.stderr
        )

        return 1


if __name__ == "__main__":
    raise SystemExit(main())
