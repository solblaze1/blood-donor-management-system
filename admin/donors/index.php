<?php
$base = '../../';
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth_admin.php';

$pageTitle = 'Donors';
$activeNav = 'donors';
$eyebrow = 'Donor Management';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM donor WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    set_flash('success', 'Donor record deleted.');
    header('Location: index.php');
    exit();
}

// Search
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = mysqli_prepare($conn, "SELECT * FROM donor WHERE name LIKE ? OR username LIKE ? OR blood_group LIKE ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, 'sss', $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $donors = mysqli_stmt_get_result($stmt);
} else {
    $donors = mysqli_query($conn, "SELECT * FROM donor ORDER BY id DESC");
}

require '../../includes/admin_layout_top.php';
?>

<div class="card-panel">
    <div class="card-panel-head">
        <span>All Donors</span>
        <a href="add.php" class="btn btn-pulse btn-sm"><i class="fa-solid fa-user-plus me-1"></i>Add Donor</a>
    </div>
    <div class="card-panel-body pb-0">
        <form method="get" class="d-flex gap-2 mb-3" style="max-width:380px;">
            <input type="text" name="q" class="form-control" placeholder="Search by name, username or blood group" value="<?= h($search) ?>">
            <button class="btn btn-ghost"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>
    <div class="table-panel">
        <table class="data-table">
            <thead>
            <tr>
                <th>Name</th>
                <th>Username</th>
                <th>Guardian</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Group</th>
                <th>Contact</th>
                <th>Address</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($donors) === 0): ?>
                <tr><td colspan="9"><div class="empty-state"><i class="fa-solid fa-users"></i>No donor records found.</div></td></tr>
            <?php else: while ($d = mysqli_fetch_assoc($donors)): ?>
                <tr>
                    <td><?= h($d['name']) ?></td>
                    <td class="text-mono"><?= h($d['username']) ?></td>
                    <td><?= h($d['guardian_name']) ?></td>
                    <td><?= h($d['gender']) ?></td>
                    <td><?= calculate_age($d['dob']) ?></td>
                    <td><span class="badge-group"><?= h($d['blood_group']) ?></span></td>
                    <td><?= h($d['contact']) ?></td>
                    <td><?= h($d['address']) ?></td>
                    <td class="text-end">
                        <a href="edit.php?id=<?= (int)$d['id'] ?>" class="btn btn-ghost btn-sm" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <a href="index.php?delete=<?= (int)$d['id'] ?>" class="btn btn-ghost btn-sm" title="Delete" data-confirm="Delete donor '<?= h($d['name']) ?>'? This cannot be undone."><i class="fa-solid fa-trash" style="color:var(--pulse)"></i></a>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../../includes/admin_layout_bottom.php'; ?>
