<?php
$base = '../../';
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth_admin.php';

$pageTitle = 'Announcements';
$activeNav = 'announcements';
$eyebrow = 'Outreach';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM announcements WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    set_flash('success', 'Announcement deleted.');
    header('Location: index.php');
    exit();
}

$announcements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY announcement_date DESC");

require '../../includes/admin_layout_top.php';
?>

<div class="card-panel">
    <div class="card-panel-head">
        <span>Announcements</span>
        <a href="add.php" class="btn btn-pulse btn-sm"><i class="fa-solid fa-plus me-1"></i>New Announcement</a>
    </div>
    <div class="table-panel">
        <table class="data-table">
            <thead>
            <tr>
                <th>Title</th>
                <th>Group Needed</th>
                <th>Date</th>
                <th>Organizer</th>
                <th>Requirements</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($announcements) === 0): ?>
                <tr><td colspan="6"><div class="empty-state"><i class="fa-solid fa-triangle-exclamation"></i>No announcements posted yet.</div></td></tr>
            <?php else: while ($a = mysqli_fetch_assoc($announcements)): ?>
                <tr>
                    <td><?= h($a['title']) ?></td>
                    <td><span class="badge-group"><?= h($a['blood_group_needed']) ?></span></td>
                    <td><?= format_date($a['announcement_date']) ?></td>
                    <td><?= h($a['organizer']) ?></td>
                    <td style="max-width:280px; white-space:normal;"><?= h(mb_strimwidth($a['requirements'], 0, 90, '…')) ?></td>
                    <td class="text-end">
                        <a href="edit.php?id=<?= (int)$a['id'] ?>" class="btn btn-ghost btn-sm" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <a href="index.php?delete=<?= (int)$a['id'] ?>" class="btn btn-ghost btn-sm" title="Delete" data-confirm="Delete announcement '<?= h($a['title']) ?>'?"><i class="fa-solid fa-trash" style="color:var(--pulse)"></i></a>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../../includes/admin_layout_bottom.php'; ?>
