<?php
$base = '../../';
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth_admin.php';

$pageTitle = 'New Announcement';
$activeNav = 'announcements';
$eyebrow = 'Outreach';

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
        $stmt = mysqli_prepare($conn, "INSERT INTO announcements (title, blood_group_needed, announcement_date, organizer, requirements) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'sssss', $title, $bloodGroup, $date, $organizer, $requirements);
        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', 'Announcement "' . $title . '" was published.');
            header('Location: index.php');
            exit();
        } else {
            $errors[] = 'Something went wrong while saving. Please try again.';
        }
    }
}

require '../../includes/admin_layout_top.php';
?>

<div class="card-panel form-shell">
    <div class="card-panel-head">Publish an Announcement</div>
    <div class="card-panel-body">
        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= h($e) ?></div>
        <?php endforeach; ?>

        <form method="post" novalidate>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Announcement Title</label>
                    <input class="form-control" name="title" placeholder="e.g. Urgent: Serious Accident Case" required value="<?= h($_POST['title'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Blood Group Needed</label>
                    <select class="form-select" name="blood_group_needed" required>
                        <option value="">Select</option>
                        <?php foreach (blood_groups() as $g): ?>
                            <option value="<?= $g ?>"><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input class="form-control" type="date" name="announcement_date" required value="<?= h($_POST['announcement_date'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Organizer</label>
                    <input class="form-control" name="organizer" required value="<?= h($_POST['organizer'] ?? '') ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Requirements / Message</label>
                    <textarea class="form-control" name="requirements" rows="4" placeholder="e.g. Weight at least 50kg, no alcohol 24hrs prior to donation..." required><?= h($_POST['requirements'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-pulse"><i class="fa-solid fa-check me-1"></i>Publish</button>
                <a href="index.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require '../../includes/admin_layout_bottom.php'; ?>
