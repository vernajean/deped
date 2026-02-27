#!/usr/bin/env python3
"""Fill a PDF template's AcroForm fields from a JSON file.

Usage:
    python fill_pdf.py <template.pdf> <output.pdf> <fields.json>
"""

from __future__ import annotations

import json
import sys
from pathlib import Path
from typing import NoReturn


def fail(message: str, exit_code: int = 1) -> NoReturn:
    print(message, file=sys.stderr)
    raise SystemExit(exit_code)


def load_pypdf():
    try:
        from pypdf import PdfReader, PdfWriter
        from pypdf.generic import BooleanObject, NameObject, NumberObject
    except ModuleNotFoundError:
        fail("Missing dependency: pypdf. Install with: python -m pip install pypdf")

    return PdfReader, PdfWriter, BooleanObject, NameObject, NumberObject


def set_readonly_flag(field_ref, name_object, number_object) -> None:
    """Set /Ff read-only bit on a field and all descendants."""
    try:
        field = field_ref.get_object()
    except Exception:
        return

    current_flags = int(field.get(name_object("/Ff"), 0))
    field[name_object("/Ff")] = number_object(current_flags | 1)

    for child in field.get(name_object("/Kids"), []):
        set_readonly_flag(child, name_object, number_object)


def read_fields(json_path: Path) -> dict[str, str]:
    try:
        data = json.loads(json_path.read_text(encoding="utf-8-sig"))
    except Exception as exc:
        fail(f"Cannot read JSON file '{json_path}': {exc}")

    if not isinstance(data, dict):
        fail("Invalid JSON payload: expected an object of field names to values.")

    return {str(key): str(value) for key, value in data.items()}


def fill_pdf(template_path: Path, output_path: Path, fields: dict[str, str]) -> None:
    PdfReader, PdfWriter, BooleanObject, NameObject, NumberObject = load_pypdf()

    try:
        reader = PdfReader(str(template_path))
        writer = PdfWriter()
        writer.append(reader)

        template_fields = set((reader.get_fields() or {}).keys())
        matched_fields = {k: v for k, v in fields.items() if not template_fields or k in template_fields}

        if template_fields and not matched_fields:
            available = ", ".join(sorted(template_fields))
            fail(f"No matching template fields found. Available fields: {available}")

        for page in writer.pages:
            writer.update_page_form_field_values(page, matched_fields, auto_regenerate=False)

        acroform = writer._root_object.get("/AcroForm")
        if acroform:
            try:
                acroform = acroform.get_object()
            except Exception:
                pass

            for field in acroform.get(NameObject("/Fields"), []):
                set_readonly_flag(field, NameObject, NumberObject)

            acroform[NameObject("/NeedAppearances")] = BooleanObject(True)

        with output_path.open("wb") as output_file:
            writer.write(output_file)
    except Exception as exc:
        fail(f"Error while filling PDF: {exc}")


def main() -> None:
    if len(sys.argv) != 4:
        fail("Usage: fill_pdf.py <template.pdf> <output.pdf> <fields.json>")

    template_path = Path(sys.argv[1])
    output_path = Path(sys.argv[2])
    json_path = Path(sys.argv[3])

    fields = read_fields(json_path)
    fill_pdf(template_path, output_path, fields)
    print("OK")


if __name__ == "__main__":
    main()
