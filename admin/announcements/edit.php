<?php
$base = '../../';
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth_admin.php';

$pageTitle = 'Edit Announcement';
$activeNav = 'announcements';
$eyebrow = 'Outreach';

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM announcements WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$announcement = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$announcement) {
    set_flash('error', 'Announcement not found.');
    header('Location: index.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $bloodGroup = $_POST['blood_group_needed'] ?? '';
    $date = $_POST['announcement_date'] ?? '';
    $organizer = trim($_POST['organizer'] ?? '');
    $requirements = trim($_POST['requirements'] ?? '');

    if ($title === '' || $bloodGroup === '' || $date === '' || $organizer === '' || $requirements === '') {
        $errors[] = 'Please fill in every field.';
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, "UPDATE announcements SET title=?, blood_group_needed=?, announcement_date=?, organizer=?, requirements=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'sssssi', $title, $bloodGroup, $date, $organizer, $requirements, $id);
        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', 'Announcement updated.');
            header('Location: index.php');
            exit();
        } else {
            $errors[] = 'Something went wrong while saving. Please try again.';
        }
    }
    $announcement = array_merge($announcement, $_POST);
}

require '../../includes/admin_layout_top.php';
?>

<div class="card-panel form-shell">
    <div class="card-panel-head">Edit Announcement</div>
    <div class="card-panel-body">
        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= h($e) ?></div>
        <?php endforeach; ?>

        <form method="post" novalidate>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Announcement Title</label>
                    <input class="form-control" name="title" required value="<?= h($announcement['title']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Blood Group Needed</label>
                    <select class="form-select" name="blood_group_needed" required>
                        <?php foreach (blood_groups() as $g): ?>
                            <option value="<?= $g ?>" <?= $announcement['blood_group_needed'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input class="form-control" type="date" name="announcement_date" required value="<?= h($announcement['announcement_date']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Organizer</label>
                    <input class="form-control" name="organizer" required value="<?= h($announcement['organizer']) ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Requirements / Message</label>
                    <textarea class="form-control" name="requirements" rows="4" required><?= h($announcement['requirements']) ?></textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-pulse"><i class="fa-solid fa-check me-1"></i>Update Announcement</button>
                <a href="index.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require '../../includes/admin_layout_bottom.php'; ?>
