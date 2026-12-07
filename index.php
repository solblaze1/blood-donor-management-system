<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$donorCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM donor"))['c'] ?? 0;
$bloodUnits = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(quantity_ml),0) c FROM blood"))['c'] ?? 0;
$campaignCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM campaigns"))['c'] ?? 0;
$groupsStocked = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT blood_group) c FROM blood"))['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blood Donor Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <nav class="public-nav d-flex align-items-center justify-content-between">
        <div class="brand"><div class="mark"><i class="fa-solid fa-droplet"></i></div> Blood Donor Management System</div>
        <div class="d-flex gap-2">
            <a href="donor/login.php" class="btn btn-ghost btn-sm">Donor Login</a>
            <a href="admin/login.php" class="btn btn-outline-pulse btn-sm">Admin Login</a>
        </div>
    </nav>
</div>

<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="eyebrow">Donor &middot; Inventory &middot; Campaign Management</div>
                <h1>One record for every donor. One signal for every emergency.</h1>
                <svg class="pulse-line" viewBox="0 0 420 34" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 17 H130 L145 5 L160 29 L175 17 H420" />
                </svg>
                <p class="lead">A centralised, web-based platform that lets administrators manage donor records and blood collection details, while donors log their own donations and stay informed on campaigns and urgent announcements.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="donor/login.php" class="btn btn-pulse">
                        <i class="fa-solid fa-hand-holding-droplet me-1"></i> I'm a Donor
                    </a>
                    <a href="admin/login.php" class="btn btn-ghost">
                        <i class="fa-solid fa-user-shield me-1"></i> Administrator Access
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <a href="donor/login.php" class="access-card d-block text-decoration-none">
                            <div class="stat-icon" style="background:var(--pulse-tint); color:var(--pulse-dark)"><i class="fa-solid fa-user"></i></div>
                            <h3 class="h5 mb-1">Donor Portal</h3>
                            <p class="text-muted-soft mb-0" style="font-size:0.88rem;">Log a donation, check blood stock, and follow campaigns &amp; announcements.</p>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="admin/login.php" class="access-card d-block text-decoration-none">
                            <div class="stat-icon" style="background:var(--life-tint); color:var(--life)"><i class="fa-solid fa-user-shield"></i></div>
                            <h3 class="h5 mb-1">Admin Panel</h3>
                            <p class="text-muted-soft mb-0" style="font-size:0.88rem;">Manage donors, inventory, campaigns and announcements from one dashboard.</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-strip py-4">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3">
                <div class="figure text-mono"><?= (int)$donorCount ?></div>
                <div class="label">Registered donors</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="figure text-mono"><?= number_format((int)$bloodUnits) ?> ml</div>
                <div class="label">Blood in inventory</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="figure text-mono"><?= (int)$groupsStocked ?>/8</div>
                <div class="label">Blood groups stocked</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="figure text-mono"><?= (int)$campaignCount ?></div>
                <div class="label">Active campaigns</div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-title">What the system does</div>
        <h2 class="mb-4" style="max-width:32ch;">Two focused modules, one shared database</h2>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="info-card">
                    <div class="stat-icon" style="background:var(--pulse-tint); color:var(--pulse-dark)"><i class="fa-solid fa-users"></i></div>
                    <h3 class="h6">Donor management</h3>
                    <p class="text-muted-soft mb-0" style="font-size:0.9rem;">Administrators register donors and keep identity, contact and blood-group details up to date.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <div class="stat-icon" style="background:var(--life-tint); color:var(--life)"><i class="fa-solid fa-droplet"></i></div>
                    <h3 class="h6">Blood inventory</h3>
                    <p class="text-muted-soft mb-0" style="font-size:0.9rem;">Every collection is logged with quantity and date, summarised on the dashboard by blood group.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <div class="stat-icon" style="background:var(--amber-tint); color:var(--amber)"><i class="fa-solid fa-bullhorn"></i></div>
                    <h3 class="h6">Campaigns &amp; announcements</h3>
                    <p class="text-muted-soft mb-0" style="font-size:0.9rem;">Organise donation drives and broadcast urgent blood-type requirements to every donor.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="site-footer">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; <?= date('Y') ?> Blood Donor Management System</span>
        <span>Built with PHP &amp; MySQL &middot; Runs on XAMPP</span>
    </div>
</footer>

</body>
</html>
