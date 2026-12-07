<?php
$base = '../../';
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth_admin.php';

$pageTitle = 'Edit Campaign';
$activeNav = 'campaigns';
$eyebrow = 'Outreach';

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM campaigns WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$campaign = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$campaign) {
    set_flash('error', 'Campaign not found.');
    header('Location: index.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['campaign_name'] ?? '');
    $organizer = trim($_POST['organizer_name'] ?? '');
    $phone = trim($_POST['contact_phone'] ?? '');
    $date = $_POST['campaign_date'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if ($name === '' || $organizer === '' || $phone === '' || $date === '' || $venue === '' || $desc === '') {
        $errors[] = 'Please fill in every field.';
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, "UPDATE campaigns SET campaign_name=?, organizer_name=?, contact_phone=?, campaign_date=?, venue=?, description=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'ssssssi', $name, $organizer, $phone, $date, $venue, $desc, $id);
        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', 'Campaign updated successfully.');
            header('Location: index.php');
            exit();
        } else {
            $errors[] = 'Something went wrong while saving. Please try again.';
        }
    }
    $campaign = array_merge($campaign, $_POST);
}

require '../../includes/admin_layout_top.php';
?>

<div class="card-panel form-shell">
    <div class="card-panel-head">Edit Campaign</div>
    <div class="card-panel-body">
        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= h($e) ?></div>
        <?php endforeach; ?>

        <form method="post" novalidate>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Campaign Name</label>
                    <input class="form-control" name="campaign_name" required value="<?= h($campaign['campaign_name']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Campaign Date</label>
                    <input class="form-control" type="date" name="campaign_date" required value="<?= h($campaign['campaign_date']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Organizer Name</label>
                    <input class="form-control" name="organizer_name" required value="<?= h($campaign['organizer_name']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Organizer Phone</label>
                    <input class="form-control" name="contact_phone" required value="<?= h($campaign['contact_phone']) ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Venue</label>
                    <input class="form-control" name="venue" required value="<?= h($campaign['venue']) ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="4" required><?= h($campaign['description']) ?></textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-pulse"><i class="fa-solid fa-check me-1"></i>Update Campaign</button>
                <a href="index.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require '../../includes/admin_layout_bottom.php'; ?>
