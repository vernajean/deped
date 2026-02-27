<?php
/**
 * generate_pdf.php
 *
 * Fills the PDF template's AcroForm fields BY FIELD NAME — no coordinates needed.
 * Delegates the actual PDF filling to fill_pdf.py (uses pypdf library).
 *
 * Requirements on the server (run once):
 *   pip install pypdf
 */

require_once __DIR__ . '/db.php';

// ── 1. Get record ─────────────────────────────────────────────────────────────
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); die('Invalid or missing order ID.'); }

try {
    $pdo  = getDB();
    $stmt = $pdo->prepare('SELECT * FROM assignment_orders WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row  = $stmt->fetch();
} catch (PDOException $e) {
    http_response_code(500);
    die('Database error: ' . htmlspecialchars($e->getMessage()));
}

if (!$row) { http_response_code(404); die('Order not found.'); }

// ── 2. Build field data ───────────────────────────────────────────────────────
$fields = [
    'date'         => date('F d, Y', strtotime($row['order_date'])),
    'number'       => $row['order_number'],
    'year'         => (string) $row['order_year'],
    'district'     => $row['district'],
    'teacher'      => $row['teacher'],
    'school'       => $row['school'],
    'coforme_name' => $row['conforme_name'],
];

// ── 3. Paths ──────────────────────────────────────────────────────────────────
$templatePath = __DIR__ . '/template.pdf';
$outputPath   = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ao_' . $row['id'] . '_' . time() . '.pdf';
$scriptPath   = __DIR__ . '/fill_pdf.py';
$jsonPath     = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ao_fields_' . $row['id'] . '_' . time() . '.json';

if (!file_exists($templatePath)) {
    http_response_code(500);
    die('template.pdf not found in the system folder.');
}

// ── 4. Write JSON to a temp file instead of passing via command line ──────────
// This avoids ALL shell escaping / quoting issues on Windows and Linux.
file_put_contents($jsonPath, json_encode($fields, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

// ── 5. Detect Python executable ───────────────────────────────────────────────
// On XAMPP Windows, Python is usually just "python" in PATH.
// Try python3 first, fall back to python.
$python = 'python3';
if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    $python = 'python';
}

// ── 6. Build and run command ──────────────────────────────────────────────────
$cmd = sprintf(
    '%s %s %s %s %s 2>&1',
    $python,
    escapeshellarg($scriptPath),
    escapeshellarg($templatePath),
    escapeshellarg($outputPath),
    escapeshellarg($jsonPath)   // pass the JSON file path, not raw JSON
);

$result = shell_exec($cmd);

// Clean up JSON temp file
@unlink($jsonPath);

if (!file_exists($outputPath) || filesize($outputPath) === 0) {
    http_response_code(500);
    die('PDF generation failed.<br><pre>' . htmlspecialchars((string)$result) . '</pre>');
}

// ── 7. Stream filled PDF to browser ──────────────────────────────────────────
$filename = 'Assignment_Order_'
    . preg_replace('/[^A-Za-z0-9_-]/', '_', $row['order_number'])
    . '_' . $row['order_year'] . '.pdf';

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($outputPath));
header('Cache-Control: private, must-revalidate');
header('Pragma: public');

readfile($outputPath);

@unlink($outputPath);
exit;