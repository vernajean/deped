#!/usr/bin/env python3
"""
fill_pdf.py
-----------
Called by generate_pdf.php via shell_exec().

Usage:
    python fill_pdf.py <template.pdf> <output.pdf> <fields.json>

The 3rd argument is a PATH to a JSON file (not raw JSON string).
This avoids all Windows shell quoting/escaping issues.

Requirements (install once):
    pip install pypdf
"""

import sys
import json
from pypdf import PdfReader, PdfWriter
from pypdf.generic import NameObject, BooleanObject

if len(sys.argv) < 4:
    print("Usage: fill_pdf.py <template> <output> <json_file>", file=sys.stderr)
    sys.exit(1)

template_path = sys.argv[1]
output_path   = sys.argv[2]
json_path     = sys.argv[3]  # path to JSON file, not raw JSON

# Read fields from JSON file
try:
    with open(json_path, 'r', encoding='utf-8') as f:
        fields = json.load(f)
except Exception as e:
    print(f"Cannot read JSON file '{json_path}': {e}", file=sys.stderr)
    sys.exit(1)

# Fill the PDF
try:
    reader = PdfReader(template_path)
    writer = PdfWriter()
    writer.append(reader)

    # Fill all AcroForm fields by name — no coordinates needed
    writer.update_page_form_field_values(
        writer.pages[0],
        fields,
        auto_regenerate=False
    )

    # NeedAppearances = True tells the PDF viewer to render each field
    # value using the field's own embedded font, size, and alignment
    acroform = writer._root_object.get('/AcroForm')
    if acroform:
        acroform[NameObject('/NeedAppearances')] = BooleanObject(True)

    with open(output_path, 'wb') as out:
        writer.write(out)

    print("OK")
    sys.exit(0)

except Exception as e:
    print(f"Error: {e}", file=sys.stderr)
    sys.exit(1)