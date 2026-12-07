<?php
$base = '../../';
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth_admin.php';

$pageTitle = 'Blood Collection Records';
$activeNav = 'blood';
$eyebrow = 'Blood Inventory';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM blood WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    set_flash('success', 'Blood collection record deleted.');
    header('Location: index.php');
    exit();
}

$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = mysqli_prepare($conn, "SELECT * FROM blood WHERE donor_name LIKE ? OR blood_group LIKE ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, 'ss', $like, $like);
    mysqli_stmt_execute($stmt);
    $records = mysqli_stmt_get_result($stmt);
} else {
    $records = mysqli_query($conn, "SELECT * FROM blood ORDER BY id DESC");
}

require '../../includes/admin_layout_top.php';
?>

<div class="card-panel">
    <div class="card-panel-head">
        <span>Blood Collection Records</span>
        <a href="add.php" class="btn btn-pulse btn-sm"><i class="fa-solid fa-plus me-1"></i>Log Collection</a>
    </div>
    <div class="card-panel-body pb-0">
        <form method="get" class="d-flex gap-2 mb-3" style="max-width:380px;">
            <input type="text" name="q" class="form-control" placeholder="Search by donor or blood group" value="<?= h($search) ?>">
            <button class="btn btn-ghost"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>
    <div class="table-panel">
        <table class="data-table">
            <thead>
            <tr>
                <th>Donor</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Group</th>
                <th>Qty (ml)</th>
                <th>Collected On</th>
                <th>Contact</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($records) === 0): ?>
                <tr><td colspan="8"><div class="empty-state"><i class="fa-solid fa-droplet"></i>No blood collection records found.</div></td></tr>
            <?php else: while ($r = mysqli_fetch_assoc($records)): ?>
                <tr>
                    <td><?= h($r['donor_name']) ?></td>
                    <td><?= h($r['gender']) ?></td>
                    <td><?= calculate_age($r['dob']) ?></td>
                    <td><span class="badge-group"><?= h($r['blood_group']) ?></span></td>
                    <td><?= (int)$r['quantity_ml'] ?></td>
                    <td><?= format_date($r['collection_date']) ?></td>
                    <td><?= h($r['contact']) ?></td>
                    <td class="text-end">
                        <a href="edit.php?id=<?= (int)$r['id'] ?>" class="btn btn-ghost btn-sm" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <a href="index.php?delete=<?= (int)$r['id'] ?>" class="btn btn-ghost btn-sm" title="Delete" data-confirm="Delete this collection record?"><i class="fa-solid fa-trash" style="color:var(--pulse)"></i></a>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../../includes/admin_layout_bottom.php'; ?>
