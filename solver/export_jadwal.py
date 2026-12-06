"""Export jadwal Madrasah Diniyah to XLSX or PDF.

Usage:
    python export_jadwal.py input.json output.xlsx xlsx
    python export_jadwal.py input.json output.pdf pdf
"""

from __future__ import annotations

import json
import sys
from pathlib import Path
from typing import Any
from xml.sax.saxutils import escape


def read_payload(path: Path) -> dict[str, Any]:
    with path.open("r", encoding="utf-8") as handle:
        return json.load(handle)


def export_xlsx(data: dict[str, Any], output_path: Path) -> None:
    try:
        from openpyxl import Workbook
        from openpyxl.styles import Alignment, Border, Font, PatternFill, Side
        from openpyxl.utils import get_column_letter
    except ImportError as exc:
        raise RuntimeError(
            "Paket openpyxl belum terpasang. Jalankan: "
            ".venv\\Scripts\\python.exe -m pip install -r solver\\export-requirements.txt"
        ) from exc

    classes = data.get("classes", [])
    days = data.get("days", [])
    if not classes or not days:
        raise ValueError("Data kelas atau hari untuk ekspor Excel kosong.")

    workbook = Workbook()
    sheet = workbook.active
    sheet.title = "Jadwal " + str(data.get("jenjang", "")).title()

    last_column = len(classes) + 2
    sheet.merge_cells(start_row=1, start_column=1, end_row=1, end_column=last_column)
    title_cell = sheet.cell(row=1, column=1, value=data.get("title", "Jadwal Pelajaran"))
    title_cell.font = Font(name="Arial", size=14, bold=True, color="FFFFFF")
    title_cell.fill = PatternFill("solid", fgColor="244C68")
    title_cell.alignment = Alignment(horizontal="center", vertical="center")
    sheet.row_dimensions[1].height = 28

    headers = ["HARI", "JAM"] + [item.get("label", item.get("nama_kelas", "KELAS")) for item in classes]
    for column, value in enumerate(headers, start=1):
        cell = sheet.cell(row=2, column=column, value=value)
        cell.font = Font(name="Arial", size=10, bold=True, color="FFFFFF")
        cell.fill = PatternFill("solid", fgColor="365B76")
        cell.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
    sheet.row_dimensions[2].height = 30

    thin_gray = Side(style="thin", color="C7D0D5")
    cell_border = Border(left=thin_gray, right=thin_gray, top=thin_gray, bottom=thin_gray)
    row_number = 3

    for day in days:
        start_row = row_number
        slots = day.get("slots", [])
        for slot in slots:
            jam_cell = sheet.cell(row=row_number, column=2, value=slot.get("label", ""))
            jam_cell.font = Font(name="Arial", size=10, bold=True, color="344638")
            jam_cell.fill = PatternFill("solid", fgColor="F1F4EF")
            jam_cell.alignment = Alignment(horizontal="center", vertical="center")
            jam_cell.border = cell_border

            for index, item in enumerate(slot.get("cells", []), start=3):
                subject = str(item.get("mapel", "-") or "-").upper()
                teacher = str(item.get("pengajar", "-") or "-")
                cell = sheet.cell(row=row_number, column=index, value=f"{subject}\n{teacher}")
                cell.font = Font(name="Arial", size=9, color="243A48")
                cell.fill = PatternFill("solid", fgColor="EAF1F5")
                cell.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
                cell.border = cell_border

            row_number += 1

        end_row = row_number - 1
        day_cell = sheet.cell(row=start_row, column=1, value=day.get("label", ""))
        if end_row > start_row:
            sheet.merge_cells(start_row=start_row, start_column=1, end_row=end_row, end_column=1)
        day_cell.font = Font(name="Arial", size=9, bold=True, color="263A2C")
        day_cell.fill = PatternFill("solid", fgColor="F1F4EF")
        day_cell.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
        day_cell.border = cell_border
        for merged_row in range(start_row, end_row + 1):
            sheet.cell(row=merged_row, column=1).border = cell_border
            sheet.row_dimensions[merged_row].height = 38

    sheet.column_dimensions["A"].width = 15
    sheet.column_dimensions["B"].width = 9
    for column in range(3, last_column + 1):
        sheet.column_dimensions[get_column_letter(column)].width = 23

    sheet.freeze_panes = "C3"
    sheet.sheet_view.showGridLines = False
    sheet.page_setup.orientation = "landscape"
    sheet.page_setup.paperSize = sheet.PAPERSIZE_A4
    sheet.page_setup.fitToWidth = 1
    sheet.page_setup.fitToHeight = 1
    sheet.sheet_properties.pageSetUpPr.fitToPage = True
    sheet.print_title_rows = "1:2"
    sheet.print_area = f"A1:{get_column_letter(last_column)}{row_number - 1}"

    output_path.parent.mkdir(parents=True, exist_ok=True)
    workbook.save(output_path)


def export_pdf(data: dict[str, Any], output_path: Path) -> None:
    try:
        from reportlab.lib import colors
        from reportlab.lib.enums import TA_CENTER
        from reportlab.lib.pagesizes import A4, landscape
        from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
        from reportlab.lib.units import mm
        from reportlab.platypus import Paragraph, SimpleDocTemplate, Spacer, Table, TableStyle
    except ImportError as exc:
        raise RuntimeError(
            "Paket reportlab belum terpasang. Jalankan: "
            ".venv\\Scripts\\python.exe -m pip install -r solver\\export-requirements.txt"
        ) from exc

    classes = data.get("classes", [])
    days = data.get("days", [])
    if not classes or not days:
        raise ValueError("Data kelas atau hari untuk ekspor PDF kosong.")

    page_size = landscape(A4)
    doc = SimpleDocTemplate(
        str(output_path),
        pagesize=page_size,
        rightMargin=10 * mm,
        leftMargin=10 * mm,
        topMargin=10 * mm,
        bottomMargin=10 * mm,
        title=str(data.get("title", "Jadwal Pelajaran")),
    )

    styles = getSampleStyleSheet()
    title_style = ParagraphStyle(
        "ScheduleTitle", parent=styles["Title"], fontName="Helvetica-Bold",
        fontSize=13, leading=16, textColor=colors.HexColor("#244C68"),
        alignment=TA_CENTER, spaceAfter=5 * mm,
    )
    header_style = ParagraphStyle(
        "ScheduleHeader", parent=styles["Normal"], fontName="Helvetica-Bold",
        fontSize=7.5, leading=9, textColor=colors.white, alignment=TA_CENTER,
    )
    body_style = ParagraphStyle(
        "ScheduleBody", parent=styles["Normal"], fontName="Helvetica",
        fontSize=7.1, leading=9, textColor=colors.HexColor("#243A48"), alignment=TA_CENTER,
    )
    day_style = ParagraphStyle(
        "ScheduleDay", parent=body_style, fontName="Helvetica-Bold",
        textColor=colors.HexColor("#263A2C"),
    )
    slot_style = ParagraphStyle(
        "ScheduleSlot", parent=body_style, fontName="Helvetica-Bold",
    )

    header = [Paragraph("HARI", header_style), Paragraph("JAM", header_style)]
    header.extend(Paragraph(escape(str(item.get("label", "KELAS"))), header_style) for item in classes)
    table_data: list[list[Any]] = [header]
    span_commands = []

    for day in days:
        start_row = len(table_data)
        slots = day.get("slots", [])
        for slot in slots:
            row: list[Any] = ["", Paragraph(escape(str(slot.get("label", ""))), slot_style)]
            for item in slot.get("cells", []):
                subject = escape(str(item.get("mapel", "-") or "-" ).upper())
                teacher = escape(str(item.get("pengajar", "-") or "-"))
                row.append(Paragraph(f"<b>{subject}</b><br/>{teacher}", body_style))
            table_data.append(row)

        end_row = len(table_data) - 1
        table_data[start_row][0] = Paragraph(escape(str(day.get("label", ""))), day_style)
        if end_row > start_row:
            span_commands.append(("SPAN", (0, start_row), (0, end_row)))

    available_width = page_size[0] - (20 * mm)
    first_width = 17 * mm
    second_width = 12 * mm
    class_width = (available_width - first_width - second_width) / len(classes)
    column_widths = [first_width, second_width] + [class_width] * len(classes)

    table = Table(table_data, colWidths=column_widths, repeatRows=1, hAlign="CENTER")
    commands = [
        ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#365B76")),
        ("BACKGROUND", (0, 1), (1, -1), colors.HexColor("#F1F4EF")),
        ("BACKGROUND", (2, 1), (-1, -1), colors.HexColor("#EAF1F5")),
        ("GRID", (0, 0), (-1, -1), 0.45, colors.HexColor("#9EADB5")),
        ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
        ("ALIGN", (0, 0), (-1, -1), "CENTER"),
        ("LEFTPADDING", (0, 0), (-1, -1), 3),
        ("RIGHTPADDING", (0, 0), (-1, -1), 3),
        ("TOPPADDING", (0, 0), (-1, -1), 5),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
    ]
    commands.extend(span_commands)
    table.setStyle(TableStyle(commands))

    story = [Paragraph(escape(str(data.get("title", "Jadwal Pelajaran"))), title_style), table]
    output_path.parent.mkdir(parents=True, exist_ok=True)
    doc.build(story)


def main() -> int:
    if len(sys.argv) != 4:
        print("Usage: python export_jadwal.py <input.json> <output_path> <xlsx|pdf>", file=sys.stderr)
        return 2

    input_path = Path(sys.argv[1])
    output_path = Path(sys.argv[2])
    file_format = sys.argv[3].lower()

    try:
        data = read_payload(input_path)
        if file_format == "xlsx":
            export_xlsx(data, output_path)
        elif file_format == "pdf":
            export_pdf(data, output_path)
        else:
            raise ValueError("Format ekspor harus xlsx atau pdf.")
        return 0
    except Exception as exc:
        print(f"Export error: {type(exc).__name__}: {exc}", file=sys.stderr)
        return 1


if __name__ == "__main__":
    raise SystemExit(main())
