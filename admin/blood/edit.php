<?php
$base = '../../';
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth_admin.php';

$pageTitle = 'Edit Blood Record';
$activeNav = 'blood';
$eyebrow = 'Blood Inventory';

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM blood WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$record = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$record) {
    set_flash('error', 'Blood record not found.');
    header('Location: index.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['donor_name'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $weight = $_POST['weight'] ?? '';
    $bloodGroup = $_POST['blood_group'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $qty = $_POST['quantity_ml'] ?? '';
    $collection = $_POST['collection_date'] ?? '';

    if ($name === '' || $gender === '' || $dob === '' || $weight === '' || $bloodGroup === '' ||
        $address === '' || $contact === '' || $qty === '' || $collection === '') {
        $errors[] = 'Please fill in every field.';
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, "UPDATE blood SET donor_name=?, gender=?, dob=?, weight=?, blood_group=?, address=?, contact=?, quantity_ml=?, collection_date=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'sssssssisi', $name, $gender, $dob, $weight, $bloodGroup, $address, $contact, $qty, $collection, $id);
        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', 'Blood collection record updated.');
            header('Location: index.php');
            exit();
        } else {
            $errors[] = 'Something went wrong while saving. Please try again.';
        }
    }
    $record = array_merge($record, $_POST);
}

require '../../includes/admin_layout_top.php';
?>

<div class="card-panel form-shell">
    <div class="card-panel-head">Edit Blood Collection Record</div>
    <div class="card-panel-body">
        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= h($e) ?></div>
        <?php endforeach; ?>

        <form method="post" novalidate>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Donor Full Name</label>
                    <input class="form-control" name="donor_name" required value="<?= h($record['donor_name']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Gender</label>
                    <select class="form-select" name="gender" required>
                        <option value="Male" <?= $record['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $record['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date of Birth</label>
                    <input class="form-control" type="date" name="dob" required value="<?= h($record['dob']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Weight (kg)</label>
                    <input class="form-control" type="number" name="weight" min="1" required value="<?= h($record['weight']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Blood Group</label>
                    <select class="form-select" name="blood_group" required>
                        <?php foreach (blood_groups() as $g): ?>
                            <option value="<?= $g ?>" <?= $record['blood_group'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Quantity (ml)</label>
                    <input class="form-control" type="number" name="quantity_ml" min="1" required value="<?= h($record['quantity_ml']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Collection Date</label>
                    <input class="form-control" type="date" name="collection_date" required value="<?= h($record['collection_date']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <input class="form-control" name="address" required value="<?= h($record['address']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Number</label>
                    <input class="form-control" name="contact" required value="<?= h($record['contact']) ?>">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-pulse"><i class="fa-solid fa-check me-1"></i>Update Record</button>
                <a href="index.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require '../../includes/admin_layout_bottom.php'; ?>
