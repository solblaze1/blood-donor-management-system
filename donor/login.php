<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!empty($_SESSION['donor_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT id, username, password, name FROM donor WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $donor = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($donor && password_verify($password, $donor['password'])) {
        $_SESSION['donor_id'] = $donor['id'];
        $_SESSION['donor_name'] = $donor['name'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Donor Login · BDMS</title>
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
        <h2>Every donation counts. Log yours in seconds.</h2>
        <p>Sign in to record a donation, check current blood stock, and stay up to date on campaigns and urgent announcements.</p>
    </div>
    <div class="auth-form-side">
        <div class="auth-box">
            <div class="mark"><i class="fa-solid fa-hand-holding-droplet"></i></div>
            <h1 class="h3 mb-1">Donor Login</h1>
            <p class="text-muted-soft mb-4">Sign in with the credentials provided by the administrator.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= h($error) ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required autofocus value="<?= h($_POST['username'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control" required>
                        <span class="input-group-text password-toggle" data-target="password"><i class="fa-solid fa-eye"></i></span>
                    </div>
                </div>
                <button type="submit" class="btn btn-pulse w-100">Log In</button>
            </form>

            <p class="text-center mt-4" style="font-size:0.85rem;">
                <a href="../index.php"><i class="fa-solid fa-arrow-left me-1"></i>Back to home</a>
                &nbsp;&middot;&nbsp;
				<a href="register.php">Create Account</a>
                <br>
                &nbsp;&middot;&nbsp;<a href="../admin/login.php">Admin login</a>&nbsp;&middot;&nbsp;
            </p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/app.js"></script>
</body>
</html>
