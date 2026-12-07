<?php
$base = '../';
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth_donor.php';

$pageTitle = 'Blood Stock';
$activeNav = 'blood-stock';
$eyebrow = 'Donation';

$summary = mysqli_query($conn, "SELECT blood_group, COALESCE(SUM(quantity_ml),0) total FROM blood GROUP BY blood_group ORDER BY blood_group");
$records = mysqli_query($conn, "SELECT * FROM blood ORDER BY collection_date DESC LIMIT 30");

require '../includes/donor_layout_top.php';
?>

<div class="row g-3 mb-3">
    <?php mysqli_data_seek($summary, 0); while ($s = mysqli_fetch_assoc($summary)): ?>
        <div class="col-6 col-md-3">
            <div class="stat-card tone-pulse">
                <div class="stat-icon"><span class="badge-group" style="background:transparent;color:var(--pulse-dark);font-size:1rem;"><?= h($s['blood_group']) ?></span></div>
                <div>
                    <div class="stat-value"><?= number_format((int)$s['total']) ?></div>
                    <div class="stat-label">ml available</div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
    <?php if (mysqli_num_rows($summary) === 0): ?>
        <div class="col-12">
            <div class="empty-state"><i class="fa-solid fa-flask"></i>No blood stock recorded yet.</div>
        </div>
    <?php endif; ?>
</div>

<div class="card-panel">
    <div class="card-panel-head">Recent Collection Records</div>
    <div class="table-panel">
        <table class="data-table">
            <thead><tr><th>Blood Group</th><th>Quantity (ml)</th><th>Collected On</th></tr></thead>
            <tbody>
            <?php if (mysqli_num_rows($records) === 0): ?>
                <tr><td colspan="3"><div class="empty-state"><i class="fa-solid fa-droplet"></i>No records to show.</div></td></tr>
            <?php else: while ($r = mysqli_fetch_assoc($records)): ?>
                <tr>
                    <td><span class="badge-group"><?= h($r['blood_group']) ?></span></td>
                    <td><?= (int)$r['quantity_ml'] ?></td>
                    <td><?= format_date($r['collection_date']) ?></td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../includes/donor_layout_bottom.php'; ?>
