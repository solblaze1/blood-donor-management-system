<?php
/**
 * Expects: $base, $pageTitle, $activeNav, $eyebrow (optional)
 */
$activeNav = $activeNav ?? '';
$eyebrow = $eyebrow ?? 'Donor';
$donorName = $_SESSION['donor_name'] ?? 'Donor';
$initial = strtoupper(substr($donorName, 0, 1));

if (!function_exists('nav_active')) {
    function nav_active($key, $activeNav)
    {
        return $key === $activeNav ? 'active' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> · BDMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="sidebar-backdrop"></div>
<div class="shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="mark"><i class="fa-solid fa-droplet"></i></div>
            <div class="brand-text">Blood Donor MS<small>Donor Portal</small></div>
        </div>

        <div class="sidebar-section">Overview</div>
        <ul class="sidebar-nav">
            <li><a class="<?= nav_active('dashboard', $activeNav) ?>" href="<?= $base ?>donor/dashboard.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
        </ul>

        <div class="sidebar-section">Donation</div>
        <ul class="sidebar-nav">
            <li><a class="<?= nav_active('donate', $activeNav) ?>" href="<?= $base ?>donor/donate.php"><i class="fa-solid fa-hand-holding-droplet"></i> Donate Blood</a></li>
            <li><a class="<?= nav_active('blood-stock', $activeNav) ?>" href="<?= $base ?>donor/blood-stock.php"><i class="fa-solid fa-flask"></i> Blood Stock</a></li>
        </ul>

        <div class="sidebar-section">Community</div>
        <ul class="sidebar-nav">
            <li><a class="<?= nav_active('campaigns', $activeNav) ?>" href="<?= $base ?>donor/campaigns.php"><i class="fa-solid fa-bullhorn"></i> Campaigns</a></li>
            <li><a class="<?= nav_active('announcements', $activeNav) ?>" href="<?= $base ?>donor/announcements.php"><i class="fa-solid fa-triangle-exclamation"></i> Announcements</a></li>
        </ul>

        <div class="sidebar-section">Account</div>
        <ul class="sidebar-nav">
            <li><a class="<?= nav_active('profile', $activeNav) ?>" href="<?= $base ?>donor/profile.php"><i class="fa-solid fa-id-card"></i> My Profile</a></li>
        </ul>

        <div class="sidebar-foot">
            Signed in as <strong style="color:#fff"><?= h($donorName) ?></strong><br>
            <a href="<?= $base ?>donor/logout.php" style="color:#e4b3ba;">
                <i class="fa-solid fa-right-from-bracket"></i> Sign out
            </a>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div style="display:flex; align-items:center; gap:0.9rem;">
                <button class="sidebar-toggle btn btn-sm" aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></button>
                <div>
                    <div class="breadcrumb-eyebrow"><?= h($eyebrow) ?></div>
                    <h1><?= h($pageTitle) ?></h1>
                </div>
            </div>
            <div class="user-chip">
            <?php
            $profilePic = $_SESSION['donor_profile_picture'] ?? '';
            ?>

            <div class="avatar" style="overflow:hidden;">
                <?php if ($profilePic): ?>
                    <img src="<?= $base ?>assets/uploads/profile-pictures/<?= h($profilePic) ?>?v=<?= time() ?>"
                         alt="Profile"
                         style="width:100%;height:100%;object-fit:cover;">
                <?php else: ?>
                    <?= h($initial) ?>
                <?php endif; ?>
            </div>
                <span class="d-none d-sm-inline"><?= h($donorName) ?></span>
            </div>
        </header>
        <div class="content">
            <?= render_flash() ?>
