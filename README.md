# DepEd Assignment Orders System

A lightweight PHP application for managing assignment orders and generating filled PDF files from a reusable fillable template.

## Features
- Create and list assignment orders
- Validate input before saving
- Generate PDF from a fillable template by field name
- Save only, or save and generate PDF in one action
- Import-ready SQL file with sample seed data

## Requirements
- PHP 8.1+ (tested on 8.3)
- MySQL / MariaDB
- Composer dependencies already installed:
  - `setasign/fpdi`
  - `tecnickcom/tcpdf`
- Python 3 with `pypdf`

Install Python dependency:

```bash
python -m pip install pypdf
```

On Windows, this also works:

```bash
py -3 -m pip install pypdf
```

## Quick Start
1. Place project in your web root (example: `D:\laragon\www\deped`).
2. Configure database credentials in `db.php`.
3. Import database:
   - Option A: import `deped_orders.sql` in phpMyAdmin
   - Option B: open `setup.php` in browser
4. Ensure `template.pdf` exists in the project root.
5. Install Python dependency (`pypdf`).
6. Open `index.php` in browser.

## Daily Use
1. Click `Add New Order`.
2. Fill required fields.
3. Click one action:
   - `Save Order` to save record only
   - `Save & Generate PDF` to save and immediately download PDF
4. You can also use `Download PDF` from the table for existing rows.

## Project Structure
- `index.php` - main page, list, and add-order modal
- `add.php` - creates a new order
- `generate_pdf.php` - generates and streams PDF
- `setup.php` - one-time DB/table setup
- `db.php` - database config and PDO connection
- `fill_pdf.py` - fills AcroForm fields using `pypdf`
- `deped_orders.sql` - schema + sample data
- `lib/helpers.php` - common web/session/helper utilities
- `lib/orders.php` - order queries, validation, and create logic
- `lib/pdf.php` - Python process and PDF generation helper logic
- `assets/style.css` - UI styles
- `assets/app.js` - modal/toast behavior

## HTTP Endpoints
- `GET /index.php` - list orders
- `POST /add.php` - create order
- `GET /generate_pdf.php?id={id}` - generate and download PDF
- `GET /setup.php` - initialize DB/table

## Documentation
- User guide: `docs/USER_GUIDE.md`
- Developer guide: `docs/DEVELOPER_GUIDE.md`
- Troubleshooting: `docs/TROUBLESHOOTING.md`

