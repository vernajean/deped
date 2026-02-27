<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/orders.php';
require_once __DIR__ . '/lib/pdf.php';

function failWithStatus(int $statusCode, string $message, string $details = ''): never
{
    http_response_code($statusCode);
    echo h($message);

    if ($details !== '') {
        echo '<br><pre>' . h($details) . '</pre>';
    }

    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    failWithStatus(400, 'Invalid or missing order ID.');
}

try {
    $order = findOrderById($id);
} catch (PDOException $exception) {
    failWithStatus(500, 'Database error.', $exception->getMessage());
}

if ($order === null) {
    failWithStatus(404, 'Order not found.');
}

$fields = [
    'date' => date('F d, Y', strtotime((string) $order['order_date'])),
    'number' => (string) $order['order_number'],
    'year' => (string) $order['order_year'],
    'district' => (string) $order['district'],
    'teacher' => (string) $order['teacher'],
    'school' => (string) $order['school'],
    'coforme_name' => (string) $order['conforme_name'],
];

$result = generatePdfFromTemplate(
    __DIR__ . '/template.pdf',
    __DIR__ . '/fill_pdf.py',
    $fields,
    'ao_' . (string) $order['id']
);

if (!$result['ok']) {
    failWithStatus(500, (string) ($result['error'] ?? 'PDF generation failed.'), (string) ($result['output'] ?? ''));
}

$pdfPath = (string) $result['pdf_path'];
$filename = 'Assignment_Order_'
    . preg_replace('/[^A-Za-z0-9_-]/', '_', (string) $order['order_number'])
    . '_' . $order['order_year'] . '.pdf';

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($pdfPath));
header('Cache-Control: private, must-revalidate');
header('Pragma: public');

readfile($pdfPath);
@unlink($pdfPath);
exit;
