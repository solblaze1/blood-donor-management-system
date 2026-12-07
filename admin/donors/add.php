<?php
$base = '../../';
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth_admin.php';

$pageTitle = 'Add Donor';
$activeNav = 'donors-add';
$eyebrow = 'Donor Management';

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
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $guardian === '' || $gender === '' || $dob === '' || $weight === '' ||
        $bloodGroup === '' || $email === '' || $address === '' || $contact === '' || $username === '' || $password === '') {
        $errors[] = 'Please fill in every field.';
    }

    if (!$errors) {
        $check = mysqli_prepare($conn, "SELECT id FROM donor WHERE username = ?");
        mysqli_stmt_bind_param($check, 's', $username);
        mysqli_stmt_execute($check);
        if (mysqli_num_rows(mysqli_stmt_get_result($check)) > 0) {
            $errors[] = 'That username is already taken. Please choose another.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO donor (name, guardian_name, gender, dob, weight, blood_group, email, address, contact, username, password) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'sssssssssss', $name, $guardian, $gender, $dob, $weight, $bloodGroup, $email, $address, $contact, $username, $hash);
        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', 'Donor "' . $name . '" was added successfully.');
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
    <div class="card-panel-head">Add Donor's Details</div>
    <div class="card-panel-body">
        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= h($e) ?></div>
        <?php endforeach; ?>

        <form method="post" novalidate>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input class="form-control" name="name" placeholder="e.g. Harry Den" required value="<?= h($_POST['name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Guardian's Name</label>
                    <input class="form-control" name="guardian_name" placeholder="Guardian's full name" required value="<?= h($_POST['guardian_name'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Gender</label>
                    <select class="form-select" name="gender" required>
                        <option value="">Select</option>
                        <option value="Male" <?= (($_POST['gender'] ?? '') === 'Male') ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= (($_POST['gender'] ?? '') === 'Female') ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date of Birth</label>
                    <input class="form-control" type="date" name="dob" required value="<?= h($_POST['dob'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Weight (kg)</label>
                    <input class="form-control" type="number" name="weight" min="1" required value="<?= h($_POST['weight'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Blood Group</label>
                    <select class="form-select" name="blood_group" required>
                        <option value="">Select</option>
                        <?php foreach (blood_groups() as $g): ?>
                            <option value="<?= $g ?>" <?= (($_POST['blood_group'] ?? '') === $g) ? 'selected' : '' ?>><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email Address</label>
                    <input class="form-control" type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Contact Number</label>
                    <input class="form-control" name="contact" required value="<?= h($_POST['contact'] ?? '') ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Address</label>
                    <input class="form-control" name="address" required value="<?= h($_POST['address'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Username</label>
                    <input class="form-control" name="username" placeholder="Used for donor login" required value="<?= h($_POST['username'] ?? '') ?>">
                    <div class="form-hint">This is what the donor will use to sign in to the donor portal.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input class="form-control" type="password" name="password" id="password" required>
                        <span class="input-group-text password-toggle" data-target="password"><i class="fa-solid fa-eye"></i></span>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-pulse"><i class="fa-solid fa-check me-1"></i>Save Donor</button>
                <a href="index.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require '../../includes/admin_layout_bottom.php'; ?>
