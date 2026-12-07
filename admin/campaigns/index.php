<?php
$base = '../../';
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth_admin.php';

$pageTitle = 'Campaigns';
$activeNav = 'campaigns';
$eyebrow = 'Outreach';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM campaigns WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    set_flash('success', 'Campaign deleted.');
    header('Location: index.php');
    exit();
}

$campaigns = mysqli_query($conn, "SELECT * FROM campaigns ORDER BY campaign_date DESC");

require '../../includes/admin_layout_top.php';
?>

<div class="card-panel">
    <div class="card-panel-head">
        <span>Blood Donation Campaigns</span>
        <a href="add.php" class="btn btn-pulse btn-sm"><i class="fa-solid fa-plus me-1"></i>New Campaign</a>
    </div>
    <div class="table-panel">
        <table class="data-table">
            <thead>
            <tr>
                <th>Campaign</th>
                <th>Organizer</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Venue</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($campaigns) === 0): ?>
                <tr><td colspan="6"><div class="empty-state"><i class="fa-solid fa-bullhorn"></i>No campaigns created yet.</div></td></tr>
            <?php else: while ($c = mysqli_fetch_assoc($campaigns)): ?>
                <tr>
                    <td><?= h($c['campaign_name']) ?></td>
                    <td><?= h($c['organizer_name']) ?></td>
                    <td><?= h($c['contact_phone']) ?></td>
                    <td><?= format_date($c['campaign_date']) ?></td>
                    <td><?= h($c['venue']) ?></td>
                    <td class="text-end">
                        <a href="edit.php?id=<?= (int)$c['id'] ?>" class="btn btn-ghost btn-sm" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <a href="index.php?delete=<?= (int)$c['id'] ?>" class="btn btn-ghost btn-sm" title="Delete" data-confirm="Delete campaign '<?= h($c['campaign_name']) ?>'?"><i class="fa-solid fa-trash" style="color:var(--pulse)"></i></a>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../../includes/admin_layout_bottom.php'; ?>
