# User Guide

## What This System Does
This system stores assignment order records and generates a completed PDF based on your fillable template.

## Open the System
1. Start your local server (Laragon/XAMPP).
2. Open `index.php` in your browser.

## Add a New Order
1. Click `Add New Order`.
2. Fill all required fields:
   - Date
   - Special Order No.
   - Year
   - District
   - Teacher / Appointee
   - School / Station
   - Conforme printed name

## Save Actions
The form has 2 submit buttons:

1. `Save Order`
- Saves the record only.
- Returns to the list.

2. `Save & Generate PDF`
- Saves the record.
- Immediately opens/downloads the generated PDF.

## Generate PDF for Existing Record
In the table, click `Download PDF` on any row.

## If Validation Fails
- The form reopens automatically.
- Your previous input stays in the form.
- Errors are shown above the table.

## Basic Data Rules
- Year must be 4 digits.
- All fields are required.
- PDF generation uses fillable field names from `template.pdf`.

## Backup Recommendation
Regularly export your database (`deped_orders`) using phpMyAdmin.

