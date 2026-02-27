<?php
/**
 * index.php – Main page
 * Lists all assignment orders and provides an Add modal form.
 */
require_once __DIR__ . '/db.php';

session_start();

// Flash messages
$status      = $_GET['status'] ?? '';
$formErrors  = $_SESSION['form_errors'] ?? [];
$formData    = $_SESSION['form_data']   ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_data']);

// Fetch all orders (newest first)
try {
    $orders = getDB()
        ->query("SELECT * FROM assignment_orders ORDER BY created_at DESC")
        ->fetchAll();
} catch (PDOException $e) {
    $orders    = [];
    $dbError   = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DepEd – Assignment Orders</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
/* ── Reset & Base ─────────────────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --navy:   #0d2b5e;
    --navy2:  #163a7a;
    --gold:   #c9a227;
    --gold2:  #e8bc3a;
    --cream:  #faf7f2;
    --white:  #ffffff;
    --gray:   #64748b;
    --gray2:  #94a3b8;
    --light:  #f1f5f9;
    --red:    #dc2626;
    --green:  #16a34a;
    --border: #dde3ed;
    --shadow: 0 4px 24px rgba(13,43,94,.10);
    --shadow-lg: 0 8px 48px rgba(13,43,94,.18);
    --radius: 10px;
}

html { font-size: 15px; }

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    color: #1e293b;
    min-height: 100vh;
}

/* ── Header ───────────────────────────────────────────────────────────────── */
.site-header {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy2) 100%);
    color: var(--white);
    padding: 0 32px;
    display: flex;
    align-items: center;
    gap: 20px;
    height: 72px;
    box-shadow: 0 2px 16px rgba(13,43,94,.35);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-logo {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    border: 2px solid var(--gold);
    object-fit: cover;
    flex-shrink: 0;
}

.header-logo-placeholder {
    width: 46px; height: 46px;
    border-radius: 50%;
    border: 2px solid var(--gold);
    background: rgba(201,162,39,.18);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; flex-shrink: 0;
}

.header-titles { flex: 1; line-height: 1.25; }
.header-titles small {
    font-family: 'EB Garamond', serif;
    font-size: .8rem;
    color: rgba(255,255,255,.7);
    letter-spacing: .06em;
    display: block;
}
.header-titles h1 {
    font-family: 'EB Garamond', serif;
    font-size: 1.3rem;
    font-weight: 700;
    letter-spacing: .01em;
    color: var(--white);
}

.header-subtitle {
    font-size: .78rem;
    color: var(--gold2);
    font-weight: 500;
    letter-spacing: .08em;
    text-transform: uppercase;
}

/* ── Page wrapper ─────────────────────────────────────────────────────────── */
.page-wrap {
    max-width: 1100px;
    margin: 0 auto;
    padding: 36px 24px 60px;
}

/* ── Toolbar ──────────────────────────────────────────────────────────────── */
.toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    gap: 16px;
    flex-wrap: wrap;
}

.toolbar-title {
    font-family: 'EB Garamond', serif;
    font-size: 1.6rem;
    font-weight: 600;
    color: var(--navy);
}

.toolbar-title span {
    font-size: .95rem;
    font-family: 'DM Sans', sans-serif;
    font-weight: 400;
    color: var(--gray);
    margin-left: 10px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 22px;
    border-radius: var(--radius);
    font-family: 'DM Sans', sans-serif;
    font-size: .9rem;
    font-weight: 600;
    cursor: pointer;
    border: none;
    text-decoration: none;
    transition: all .18s;
    white-space: nowrap;
}

.btn-primary {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy2) 100%);
    color: var(--white);
    box-shadow: 0 2px 10px rgba(13,43,94,.28);
}
.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 18px rgba(13,43,94,.38);
}

.btn-pdf {
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold2) 100%);
    color: var(--navy);
    box-shadow: 0 2px 8px rgba(201,162,39,.35);
    padding: 7px 16px;
    font-size: .82rem;
}
.btn-pdf:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(201,162,39,.45);
}

/* ── Toast notifications ──────────────────────────────────────────────────── */
.toast {
    padding: 14px 20px;
    border-radius: var(--radius);
    margin-bottom: 22px;
    font-size: .9rem;
    font-weight: 500;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    animation: slideDown .3s ease;
}
.toast-success { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
.toast-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
.toast ul { margin: 6px 0 0 18px; }

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── Card / Table ─────────────────────────────────────────────────────────── */
.card {
    background: var(--white);
    border-radius: 14px;
    box-shadow: var(--shadow);
    overflow: hidden;
    border: 1px solid var(--border);
}

.table-wrap { overflow-x: auto; }

table {
    width: 100%;
    border-collapse: collapse;
    font-size: .9rem;
}

thead tr {
    background: linear-gradient(90deg, var(--navy) 0%, var(--navy2) 100%);
}

thead th {
    padding: 14px 18px;
    text-align: left;
    font-family: 'DM Sans', sans-serif;
    font-size: .78rem;
    font-weight: 600;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: rgba(255,255,255,.85);
    white-space: nowrap;
}

tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .15s;
}
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: #f8fafc; }

tbody td {
    padding: 13px 18px;
    color: #334155;
    vertical-align: middle;
}

.td-num {
    font-family: 'EB Garamond', serif;
    font-size: 1rem;
    font-weight: 700;
    color: var(--navy);
}

.td-badge {
    display: inline-block;
    padding: 3px 10px;
    background: #eff6ff;
    color: var(--navy2);
    border-radius: 20px;
    font-size: .78rem;
    font-weight: 600;
    border: 1px solid #bfdbfe;
}

.td-date { color: var(--gray); font-size: .85rem; }

.td-actions { text-align: right; }

.empty-state {
    text-align: center;
    padding: 60px 24px;
    color: var(--gray2);
}
.empty-state .empty-icon { font-size: 3rem; margin-bottom: 12px; }
.empty-state p { font-size: .95rem; }

/* ── Modal ────────────────────────────────────────────────────────────────── */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(13,43,94,.45);
    backdrop-filter: blur(3px);
    z-index: 200;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    pointer-events: none;
    transition: opacity .22s;
}
.modal-overlay.open {
    opacity: 1;
    pointer-events: all;
}

.modal {
    background: var(--white);
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
    width: 100%;
    max-width: 620px;
    max-height: 90vh;
    overflow-y: auto;
    transform: translateY(24px) scale(.97);
    transition: transform .25s cubic-bezier(.34,1.56,.64,1);
}
.modal-overlay.open .modal {
    transform: translateY(0) scale(1);
}

.modal-header {
    padding: 24px 28px 18px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.modal-header h2 {
    font-family: 'EB Garamond', serif;
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--navy);
}
.modal-close {
    background: none;
    border: none;
    font-size: 1.4rem;
    color: var(--gray);
    cursor: pointer;
    line-height: 1;
    padding: 4px 8px;
    border-radius: 6px;
    transition: background .15s;
}
.modal-close:hover { background: var(--light); }

.modal-body { padding: 24px 28px 28px; }

/* ── Form ─────────────────────────────────────────────────────────────────── */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px 20px;
}
.form-grid .span-2 { grid-column: 1 / -1; }

.field label {
    display: block;
    font-size: .82rem;
    font-weight: 600;
    color: #475569;
    margin-bottom: 6px;
    letter-spacing: .03em;
}
.field label .req { color: var(--red); margin-left: 2px; }

.field input {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-family: 'DM Sans', sans-serif;
    font-size: .92rem;
    color: #1e293b;
    background: var(--white);
    transition: border-color .18s, box-shadow .18s;
    outline: none;
}
.field input:focus {
    border-color: var(--navy2);
    box-shadow: 0 0 0 3px rgba(22,58,122,.12);
}
.field input::placeholder { color: var(--gray2); }

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid var(--border);
}

.btn-cancel {
    background: var(--light);
    color: var(--gray);
    border: 1.5px solid var(--border);
}
.btn-cancel:hover { background: #e2e8f0; }

/* ── Responsive ───────────────────────────────────────────────────────────── */
@media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-grid .span-2 { grid-column: 1; }
    .site-header { padding: 0 16px; }
    .page-wrap { padding: 20px 12px 40px; }
    tbody td, thead th { padding: 11px 12px; }
}
</style>
</head>
<body>

<!-- ── HEADER ──────────────────────────────────────────────────────────────── -->
<header class="site-header">
    <div class="header-logo-placeholder">🏫</div>
    <div class="header-titles">
        <small>Republic of the Philippines</small>
        <h1>Department of Education</h1>
    </div>
    <div class="header-subtitle">Division of Southern Leyte</div>
</header>

<!-- ── MAIN ───────────────────────────────────────────────────────────────── -->
<main class="page-wrap">

    <!-- Toolbar -->
    <div class="toolbar">
        <div class="toolbar-title">
            Assignment Orders
            <span><?= count($orders) ?> record<?= count($orders) !== 1 ? 's' : '' ?></span>
        </div>
        <button class="btn btn-primary" onclick="openModal()">
            + &nbsp;Add New Order
        </button>
    </div>

    <!-- Flash: success -->
    <?php if ($status === 'success'): ?>
    <div class="toast toast-success">
        ✅ &nbsp;Assignment order saved successfully.
    </div>
    <?php endif; ?>

    <!-- Flash: errors -->
    <?php if ($status === 'error' && $formErrors): ?>
    <div class="toast toast-error">
        ⚠️ &nbsp;Please fix the following errors:
        <ul><?php foreach ($formErrors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>

    <?php if (isset($dbError)): ?>
    <div class="toast toast-error">❌ Database error: <?= htmlspecialchars($dbError) ?></div>
    <?php endif; ?>

    <!-- Table Card -->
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
                        <th style="text-align:right">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <div class="empty-icon">📄</div>
                                <p>No assignment orders yet.<br>Click <strong>Add New Order</strong> to create one.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $i => $o): ?>
                    <tr>
                        <td class="td-date"><?= $i + 1 ?></td>
                        <td class="td-num">
                            <span class="td-badge">SO-<?= htmlspecialchars($o['order_number']) ?></span>
                        </td>
                        <td class="td-date"><?= htmlspecialchars(date('M d, Y', strtotime($o['order_date']))) ?></td>
                        <td class="td-date"><?= htmlspecialchars($o['order_year']) ?></td>
                        <td><?= htmlspecialchars($o['district']) ?></td>
                        <td><?= htmlspecialchars($o['teacher']) ?></td>
                        <td><?= htmlspecialchars($o['school']) ?></td>
                        <td><?= htmlspecialchars($o['conforme_name']) ?></td>
                        <td class="td-date"><?= htmlspecialchars(date('M d, Y', strtotime($o['created_at']))) ?></td>
                        <td class="td-actions">
                            <a class="btn btn-pdf"
                               href="generate_pdf.php?id=<?= (int)$o['id'] ?>"
                               target="_blank">
                                📄 &nbsp;PDF
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<!-- ── ADD MODAL ──────────────────────────────────────────────────────────── -->
<div class="modal-overlay" id="addModal" onclick="handleOverlayClick(event)">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">

        <div class="modal-header">
            <h2 id="modalTitle">New Assignment Order</h2>
            <button class="modal-close" onclick="closeModal()" aria-label="Close">&times;</button>
        </div>

        <div class="modal-body">
            <form method="POST" action="add.php">

                <div class="form-grid">

                    <!-- Date -->
                    <div class="field">
                        <label for="order_date">Date <span class="req">*</span></label>
                        <input type="date" id="order_date" name="order_date"
                               value="<?= htmlspecialchars($formData['order_date'] ?? date('Y-m-d')) ?>"
                               required>
                    </div>

                    <!-- Order No. + Year -->
                    <div class="field">
                        <label for="order_number">Special Order No. <span class="req">*</span></label>
                        <input type="text" id="order_number" name="order_number"
                               placeholder="e.g. 001"
                               value="<?= htmlspecialchars($formData['order_number'] ?? '') ?>"
                               required>
                    </div>

                    <div class="field">
                        <label for="order_year">Year (S.) <span class="req">*</span></label>
                        <input type="text" id="order_year" name="order_year"
                               placeholder="e.g. 2026"
                               maxlength="4"
                               value="<?= htmlspecialchars($formData['order_year'] ?? date('Y')) ?>"
                               required>
                    </div>

                    <!-- District -->
                    <div class="field">
                        <label for="district">District <span class="req">*</span></label>
                        <input type="text" id="district" name="district"
                               placeholder="e.g. Southern Leyte II"
                               value="<?= htmlspecialchars($formData['district'] ?? '') ?>"
                               required>
                    </div>

                    <!-- Teacher -->
                    <div class="field span-2">
                        <label for="teacher">Teacher / Appointee Name & Position <span class="req">*</span></label>
                        <input type="text" id="teacher" name="teacher"
                               placeholder="e.g. Jean Abarzosa, Teacher I"
                               value="<?= htmlspecialchars($formData['teacher'] ?? '') ?>"
                               required>
                    </div>

                    <!-- School -->
                    <div class="field span-2">
                        <label for="school">School / Station <span class="req">*</span></label>
                        <input type="text" id="school" name="school"
                               placeholder="e.g. ABC Elementary School"
                               value="<?= htmlspecialchars($formData['school'] ?? '') ?>"
                               required>
                    </div>

                    <!-- Conforme -->
                    <div class="field span-2">
                        <label for="conforme_name">Conforme – Printed Name <span class="req">*</span></label>
                        <input type="text" id="conforme_name" name="conforme_name"
                               placeholder="e.g. John Doe"
                               value="<?= htmlspecialchars($formData['conforme_name'] ?? '') ?>"
                               required>
                    </div>

                </div><!-- /.form-grid -->

                <div class="form-actions">
                    <button type="button" class="btn btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">💾 &nbsp;Save Order</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
// Open modal automatically if there were form errors (keep data visible)
<?php if ($status === 'error' && $formErrors): ?>
document.addEventListener('DOMContentLoaded', openModal);
<?php endif; ?>

function openModal() {
    document.getElementById('addModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('addModal').classList.remove('open');
    document.body.style.overflow = '';
}

// Close when clicking the backdrop (not the modal itself)
function handleOverlayClick(e) {
    if (e.target === document.getElementById('addModal')) closeModal();
}

// ESC key closes modal
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

// Auto-dismiss toast after 4 s
document.querySelectorAll('.toast').forEach(t => {
    setTimeout(() => { t.style.transition = 'opacity .5s'; t.style.opacity = '0';
        setTimeout(() => t.remove(), 500); }, 4000);
});
</script>
</body>
</html>