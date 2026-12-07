<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!empty($_SESSION['donor_id'])) {
    header('Location: dashboard.php');
    exit();
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = trim($_POST['name'] ?? '');
    $guardian_name = trim($_POST['guardian_name'] ?? '');
    $gender        = $_POST['gender'] ?? '';
    $dob           = $_POST['dob'] ?? '';
    $weight        = $_POST['weight'] ?? '';
    $blood_group   = $_POST['blood_group'] ?? '';
    $email         = trim($_POST['email'] ?? '');
    $address       = trim($_POST['address'] ?? '');
    $contact       = trim($_POST['contact'] ?? '');
    $username      = trim($_POST['username'] ?? '');
    $password      = $_POST['password'] ?? '';
    $confirm       = $_POST['confirm_password'] ?? '';

    // Required-field validation (matches the existing donor table's NOT NULL columns)
    if ($name === '' || $guardian_name === '' || $gender === '' || $dob === '' || $weight === '' ||
        $blood_group === '' || $email === '' || $address === '' || $contact === '' ||
        $username === '' || $password === '') {
        $errors[] = 'Please fill in every field.';
    }

    if (!$errors && !in_array($gender, ['Male', 'Female'], true)) {
        $errors[] = 'Please select a valid gender.';
    }

    if (!$errors && !in_array($blood_group, blood_groups(), true)) {
        $errors[] = 'Please select a valid blood group.';
    }

    if (!$errors && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!$errors && (!ctype_digit((string)$weight) || (int)$weight <= 0)) {
        $errors[] = 'Please enter a valid weight in kilograms.';
    }

    if (!$errors && $password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors && strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }

    // Prevent duplicate accounts: same username, or same email already registered
    if (!$errors) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM donor WHERE username = ? OR email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 'ss', $username, $email);
        mysqli_stmt_execute($stmt);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($existing) {
            $errors[] = 'An account with that username or email already exists.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO donor (name, guardian_name, gender, dob, weight, blood_group, email, address, contact, username, password)
             VALUES (?,?,?,?,?,?,?,?,?,?,?)"
        );
        mysqli_stmt_bind_param(
            $stmt,
            'sssssssssss',
            $name, $guardian_name, $gender, $dob, $weight, $blood_group, $email, $address, $contact, $username, $hash
        );

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
        } else {
            $errors[] = 'Something went wrong while creating your account. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Donor Registration · BDMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrap">
    <div class="auth-visual">
        <svg class="pulse-line" viewBox="0 0 420 34" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 17 H130 L145 5 L160 29 L175 17 H420" />
        </svg>
        <h2>Join as a donor and start saving lives.</h2>
        <p>Create your donor account to log donations, check current blood stock, and stay up to date on campaigns and urgent announcements.</p>
    </div>
    <div class="auth-form-side">
        <div class="auth-box" style="max-width:460px;">
            <div class="mark"><i class="fa-solid fa-user-plus"></i></div>
            <h1 class="h3 mb-1">Donor Registration</h1>
            <p class="text-muted-soft mb-4">Fill in your details to create a donor account.</p>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check me-1"></i>
                    Your donor account has been created successfully! You can now log in.
                </div>
                <a href="login.php" class="btn btn-pulse w-100">
                    <i class="fa-solid fa-arrow-right-to-bracket me-1"></i>Go to Donor Login
                </a>
            <?php else: ?>

                <?php foreach ($errors as $e): ?>
                    <div class="alert alert-danger"><?= h($e) ?></div>
                <?php endforeach; ?>

                <form method="post" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required value="<?= h($_POST['name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Guardian's Name</label>
                            <input type="text" name="guardian_name" class="form-control" required value="<?= h($_POST['guardian_name'] ?? '') ?>">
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
                            <input type="date" name="dob" class="form-control" required value="<?= h($_POST['dob'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Weight (kg)</label>
                            <input type="number" name="weight" min="1" class="form-control" required value="<?= h($_POST['weight'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Blood Group</label>
                            <select class="form-select" name="blood_group" required>
                                <option value="">Select</option>
                                <?php foreach (blood_groups() as $g): ?>
                                    <option value="<?= $g ?>" <?= (($_POST['blood_group'] ?? '') === $g) ? 'selected' : '' ?>><?= $g ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required value="<?= h($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Home Address</label>
                            <input type="text" name="address" class="form-control" required value="<?= h($_POST['address'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Number</label>
                            <input type="text" name="contact" class="form-control" required value="<?= h($_POST['contact'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required value="<?= h($_POST['username'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control" required>
                                <span class="input-group-text password-toggle" data-target="password"><i class="fa-solid fa-eye"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                                <span class="input-group-text password-toggle" data-target="confirm_password"><i class="fa-solid fa-eye"></i></span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-pulse w-100 mt-4">
                        <i class="fa-solid fa-user-plus me-1"></i>Create Account
                    </button>
                </form>

                <p class="text-center mt-4" style="font-size:0.85rem;">
                    Already have an account? <a href="login.php">Log in</a>
                </p>
            <?php endif; ?>

            <p class="text-center mt-3" style="font-size:0.85rem;">
                <a href="../index.php"><i class="fa-solid fa-arrow-left me-1"></i>Back to home</a>
            </p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/app.js"></script>
</body>
</html>
