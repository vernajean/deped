<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/orders.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$input = collectOrderInput($_POST);
$errors = validateOrderInput($input);
$action = (string) ($_POST['action'] ?? 'save');

if ($errors !== []) {
    flashFormState($errors, $input);
    redirect('index.php?status=error');
}

try {
    $orderId = createOrder($input);

    if ($action === 'save_generate') {
        redirect('generate_pdf.php?id=' . $orderId);
    }

    redirect('index.php?status=success');
} catch (PDOException $exception) {
    flashFormState(['Database error: ' . $exception->getMessage()], $input);
    redirect('index.php?status=error');
}
