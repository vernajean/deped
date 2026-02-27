<?php
/**
 * add.php – handles the Add Order form submission
 */
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Validate & sanitise
$errors = [];

$order_date    = trim($_POST['order_date']    ?? '');
$order_number  = trim($_POST['order_number']  ?? '');
$order_year    = trim($_POST['order_year']    ?? '');
$district      = trim($_POST['district']      ?? '');
$teacher       = trim($_POST['teacher']       ?? '');
$school        = trim($_POST['school']        ?? '');
$conforme_name = trim($_POST['conforme_name'] ?? '');

if (!$order_date)    $errors[] = 'Date is required.';
if (!$order_number)  $errors[] = 'Order number is required.';
if (!$order_year || !ctype_digit($order_year) || strlen($order_year) !== 4)
                     $errors[] = 'A valid 4-digit year is required.';
if (!$district)      $errors[] = 'District is required.';
if (!$teacher)       $errors[] = 'Teacher name is required.';
if (!$school)        $errors[] = 'School is required.';
if (!$conforme_name) $errors[] = 'Conforme name is required.';

if ($errors) {
    // Store errors in session and redirect back
    session_start();
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_data']   = $_POST;
    header('Location: index.php?status=error');
    exit;
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        INSERT INTO assignment_orders
            (order_date, order_number, order_year, district, teacher, school, conforme_name)
        VALUES
            (:order_date, :order_number, :order_year, :district, :teacher, :school, :conforme_name)
    ");
    $stmt->execute([
        ':order_date'    => $order_date,
        ':order_number'  => $order_number,
        ':order_year'    => $order_year,
        ':district'      => $district,
        ':teacher'       => $teacher,
        ':school'        => $school,
        ':conforme_name' => $conforme_name,
    ]);
    header('Location: index.php?status=success');
} catch (PDOException $e) {
    session_start();
    $_SESSION['form_errors'] = ['Database error: ' . $e->getMessage()];
    header('Location: index.php?status=error');
}
exit;