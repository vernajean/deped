# Developer Guide

## Stack
- PHP (plain, no framework)
- MySQL via PDO
- Python (`pypdf`) for AcroForm field filling
- Frontend: HTML + CSS + small vanilla JS

## Application Flow
1. `index.php`
- Loads orders and flash messages
- Shows modal form and table

2. `add.php`
- Accepts POST form submission
- Validates using `lib/orders.php`
- Creates order
- Redirects:
  - `index.php?status=success`
  - or `generate_pdf.php?id={new_id}` for `save_generate`

3. `generate_pdf.php`
- Finds order by ID
- Maps DB values to PDF field names
- Calls `lib/pdf.php` helper
- Streams generated PDF to browser

4. `fill_pdf.py`
- Reads JSON payload of field values
- Writes values to fillable fields by name
- Outputs generated PDF file

## Core Modules
- `lib/helpers.php`
  - session helpers
  - redirect helper
  - safe HTML escaping helper

- `lib/orders.php`
  - `getAllOrders()`
  - `findOrderById(int $id)`
  - `collectOrderInput(array $source)`
  - `validateOrderInput(array $input)`
  - `createOrder(array $input): int`

- `lib/pdf.php`
  - Python runtime detection
  - command execution
  - temp JSON and output file handling
  - structured generation result

## PDF Field Mapping
The mapping is done in `generate_pdf.php`:
- `date`
- `number`
- `year`
- `district`
- `teacher`
- `school`
- `coforme_name`

Important: `coforme_name` matches the actual field name inside `template.pdf`. Keep this exact key unless the template field is renamed.

## Changing the Form
When adding a new field, update all of the following:
1. Database schema (`deped_orders.sql` and/or `setup.php`)
2. Form UI (`index.php`)
3. Input collection + validation (`lib/orders.php`)
4. Insert statement (`lib/orders.php`)
5. PDF mapping (`generate_pdf.php`)
6. Template form field name (`template.pdf`)

## Local Validation Checklist
Run after changes:

```bash
php -l index.php
php -l add.php
php -l generate_pdf.php
php -l lib/helpers.php
php -l lib/orders.php
php -l lib/pdf.php
python -m py_compile fill_pdf.py
```

## Coding Notes
- Use `declare(strict_types=1);` in PHP files.
- Keep user input escaped with `h()`.
- Prefer helper modules over repeating logic in entry scripts.
- Keep temporary PDF/JSON file cleanup in place.

