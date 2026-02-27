# Troubleshooting

## 1) "Python with pypdf is not available"
Cause:
- Python is missing, not in PATH, or `pypdf` is not installed in the active Python runtime.

Fix:
```bash
python -m pip install pypdf
```
or
```bash
py -3 -m pip install pypdf
```

## 2) "No matching template fields found"
Cause:
- Field names in code do not match the fillable field names in `template.pdf`.

Fix:
1. Verify field names in template.
2. Ensure keys in `generate_pdf.php` match exactly.
3. Keep `coforme_name` if that is the template field name.

## 3) "template.pdf not found"
Cause:
- Template file missing or renamed.

Fix:
- Ensure `template.pdf` exists in project root: `D:\laragon\www\deped\template.pdf`.

## 4) "Invalid or missing order ID"
Cause:
- `generate_pdf.php` was opened without a valid `id`.

Fix:
- Use links from table or open:
  - `generate_pdf.php?id=1`

## 5) Database connection errors
Cause:
- Wrong DB credentials in `db.php`.

Fix:
1. Check `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`.
2. Confirm MySQL service is running.
3. Import `deped_orders.sql` if DB/table is missing.

## 6) Save works but PDF download fails
Cause:
- Python script runtime issue or field mismatch.

Fix:
1. Run from project root:
```bash
python fill_pdf.py template.pdf test_output.pdf test_fields.json
```
2. Check terminal error output.
3. Re-check template field names.

## 7) Styling or modal behavior not loading
Cause:
- Asset paths not found.

Fix:
- Confirm files exist:
  - `assets/style.css`
  - `assets/app.js`
- Ensure `index.php` loads them with relative paths.

