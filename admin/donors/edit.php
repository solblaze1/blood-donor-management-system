<?php
$base = '../../';
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth_admin.php';

$pageTitle = 'Edit Donor';
$activeNav = 'donors';
$eyebrow = 'Donor Management';

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM donor WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$donor = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$donor) {
    set_flash('error', 'Donor record not found.');
    header('Location: index.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $guardian = trim($_POST['guardian_name'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $weight = $_POST['weight'] ?? '';
    $bloodGroup = $_POST['blood_group'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $newPassword = $_POST['password'] ?? '';

    if ($name === '' || $guardian === '' || $gender === '' || $dob === '' || $weight === '' ||
        $bloodGroup === '' || $email === '' || $address === '' || $contact === '') {
        $errors[] = 'Please fill in every field.';
    }

    if (!$errors) {
        if ($newPassword !== '') {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "UPDATE donor SET name=?, guardian_name=?, gender=?, dob=?, weight=?, blood_group=?, email=?, address=?, contact=?, password=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'ssssssssssi', $name, $guardian, $gender, $dob, $weight, $bloodGroup, $email, $address, $contact, $hash, $id);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE donor SET name=?, guardian_name=?, gender=?, dob=?, weight=?, blood_group=?, email=?, address=?, contact=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'sssssssssi', $name, $guardian, $gender, $dob, $weight, $bloodGroup, $email, $address, $contact, $id);
        }
        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', 'Donor record updated successfully.');
            header('Location: index.php');
            exit();
        } else {
            $errors[] = 'Something went wrong while saving. Please try again.';
        }
    }
    $donor = array_merge($donor, $_POST);
}

require '../../includes/admin_layout_top.php';
?>

<div class="card-panel form-shell">
    <div class="card-panel-head">Edit Donor's Details</div>
    <div class="card-panel-body">
        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= h($e) ?></div>
        <?php endforeach; ?>

        <form method="post" novalidate>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input class="form-control" name="name" required value="<?= h($donor['name']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Guardian's Name</label>
                    <input class="form-control" name="guardian_name" required value="<?= h($donor['guardian_name']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Gender</label>
                    <select class="form-select" name="gender" required>
                        <option value="Male" <?= $donor['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $donor['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date of Birth</label>
                    <input class="form-control" type="date" name="dob" required value="<?= h($donor['dob']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Weight (kg)</label>
                    <input class="form-control" type="number" name="weight" min="1" required value="<?= h($donor['weight']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Blood Group</label>
                    <select class="form-select" name="blood_group" required>
                        <?php foreach (blood_groups() as $g): ?>
                            <option value="<?= $g ?>" <?= $donor['blood_group'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email Address</label>
                    <input class="form-control" type="email" name="email" required value="<?= h($donor['email']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Contact Number</label>
                    <input class="form-control" name="contact" required value="<?= h($donor['contact']) ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Address</label>
                    <input class="form-control" name="address" required value="<?= h($donor['address']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Username</label>
                    <input class="form-control" value="<?= h($donor['username']) ?>" disabled>
                    <div class="form-hint">Usernames cannot be changed once created.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">New Password <span class="text-muted-soft">(optional)</span></label>
                    <div class="input-group">
                        <input class="form-control" type="password" name="password" id="password" placeholder="Leave blank to keep current password">
                        <span class="input-group-text password-toggle" data-target="password"><i class="fa-solid fa-eye"></i></span>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-pulse"><i class="fa-solid fa-check me-1"></i>Update Donor</button>
                <a href="index.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require '../../includes/admin_layout_bottom.php'; ?>
