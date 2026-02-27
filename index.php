<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/helpers.php';
require_once __DIR__ . '/lib/orders.php';

ensureSessionStarted();

$status = (string) ($_GET['status'] ?? '');
$formErrors = pullFlash('form_errors', []);
$formData = pullFlash('form_data', []);

$dbError = null;
$orders = [];

try {
    $orders = getAllOrders();
} catch (PDOException $exception) {
    $dbError = $exception->getMessage();
}

$hasFormErrors = $status === 'error' && is_array($formErrors) && $formErrors !== [];
$orderCount = count($orders);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DepEd Assignment Orders</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body data-has-form-errors="<?= $hasFormErrors ? '1' : '0' ?>">
<header class="site-header">
    <img class="logo-mark" src="depedlogo.jpg" alt="DepEd logo">
    <div class="header-title">
        <small>Republic of the Philippines</small>
        <h1>Department of Education</h1>
    </div>
    <div class="header-subtitle">Division of Southern Leyte</div>
</header>

<main class="page">
    <div class="toolbar">
        <h2>Assignment Orders <span><?= $orderCount ?> record<?= $orderCount === 1 ? '' : 's' ?></span></h2>
        <button class="btn btn-primary" type="button" onclick="openModal()">Add New Order</button>
    </div>

    <?php if ($status === 'success'): ?>
    <div class="toast toast-success" data-toast>
        Assignment order saved successfully.
    </div>
    <?php endif; ?>

    <?php if ($hasFormErrors): ?>
    <div class="toast toast-error" data-toast>
        Please fix the following errors:
        <ul>
            <?php foreach ($formErrors as $error): ?>
            <li><?= h((string) $error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <?php if ($dbError !== null): ?>
    <div class="toast toast-error" data-toast>
        Database error: <?= h($dbError) ?>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order No.</th>
                        <th>Date</th>
                        <th>Year</th>
                        <th>District</th>
                        <th>Teacher / Appointee</th>
                        <th>School / Station</th>
                        <th>Conforme</th>
                        <th>Added</th>
                        <th class="actions">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($orders === []): ?>
                    <tr>
                        <td colspan="10">
                            <div class="empty">
                                No assignment orders yet. Click <strong>Add New Order</strong> to create one.
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $index => $order): ?>
                        <tr>
                            <td class="row-muted"><?= $index + 1 ?></td>
                            <td class="row-number"><span class="badge">SO-<?= h((string) $order['order_number']) ?></span></td>
                            <td class="row-muted"><?= h(date('M d, Y', strtotime((string) $order['order_date']))) ?></td>
                            <td class="row-muted"><?= h((string) $order['order_year']) ?></td>
                            <td><?= h((string) $order['district']) ?></td>
                            <td><?= h((string) $order['teacher']) ?></td>
                            <td><?= h((string) $order['school']) ?></td>
                            <td><?= h((string) $order['conforme_name']) ?></td>
                            <td class="row-muted"><?= h(date('M d, Y', strtotime((string) $order['created_at']))) ?></td>
                            <td class="actions">
                                <a class="btn btn-pdf" href="generate_pdf.php?id=<?= (int) $order['id'] ?>" target="_blank">Download PDF</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div class="modal-overlay" id="addModal" aria-hidden="true" onclick="onOverlayClick(event)">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="addOrderTitle">
        <div class="modal-header">
            <h3 id="addOrderTitle">New Assignment Order</h3>
            <button class="modal-close" type="button" onclick="closeModal()" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body">
            <form method="POST" action="add.php" autocomplete="off">
                <div class="form-grid">
                    <div class="field">
                        <label for="order_date">Date *</label>
                        <input type="date" id="order_date" name="order_date" required value="<?= h(old($formData, 'order_date', date('Y-m-d'))) ?>">
                    </div>

                    <div class="field">
                        <label for="order_number">Special Order No. *</label>
                        <input type="text" id="order_number" name="order_number" required placeholder="e.g. 001" value="<?= h(old($formData, 'order_number')) ?>">
                    </div>

                    <div class="field">
                        <label for="order_year">Year (S.) *</label>
                        <input type="text" id="order_year" name="order_year" maxlength="4" required placeholder="e.g. 2026" value="<?= h(old($formData, 'order_year', date('Y'))) ?>">
                    </div>

                    <div class="field">
                        <label for="district">District *</label>
                        <input type="text" id="district" name="district" required placeholder="e.g. Southern Leyte II" value="<?= h(old($formData, 'district')) ?>">
                    </div>

                    <div class="field span-2">
                        <label for="teacher">Teacher / Appointee Name &amp; Position *</label>
                        <input type="text" id="teacher" name="teacher" required placeholder="e.g. Jean Abarzosa, Teacher I" value="<?= h(old($formData, 'teacher')) ?>">
                    </div>

                    <div class="field span-2">
                        <label for="school">School / Station *</label>
                        <input type="text" id="school" name="school" required placeholder="e.g. ABC Elementary School" value="<?= h(old($formData, 'school')) ?>">
                    </div>

                    <div class="field span-2">
                        <label for="conforme_name">Conforme - Printed Name *</label>
                        <input type="text" id="conforme_name" name="conforme_name" required placeholder="e.g. John Doe" value="<?= h(old($formData, 'conforme_name')) ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-secondary" type="button" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" type="submit" name="action" value="save">Save Order</button>
                    <button class="btn btn-pdf" type="submit" name="action" value="save_generate">Save &amp; Generate PDF</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="assets/app.js" defer></script>
</body>
</html>
