<?php
/**
 * Expects, from the including page:
 *   $base       - relative path prefix back to the project root ('../' or '../../')
 *   $pageTitle  - string shown in <title> and the topbar heading
 *   $activeNav  - string key used to highlight the current sidebar link
 *   $eyebrow    - (optional) small label above the page title in the topbar
 */
$activeNav = $activeNav ?? '';
$eyebrow = $eyebrow ?? 'Administrator';
$adminName = $_SESSION['admin_name'] ?? 'Admin';
$initial = strtoupper(substr($adminName, 0, 1));

function nav_active($key, $activeNav)
{
    return $key === $activeNav ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> · BDMS Admin</title>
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
            <div class="brand-text">Blood Donor MS<small>Admin Panel</small></div>
        </div>

        <div class="sidebar-section">Overview</div>
        <ul class="sidebar-nav">
            <li><a class="<?= nav_active('dashboard', $activeNav) ?>" href="<?= $base ?>admin/dashboard.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
        </ul>

        <div class="sidebar-section">Donor Management</div>
        <ul class="sidebar-nav">
            <li><a class="<?= nav_active('donors', $activeNav) ?>" href="<?= $base ?>admin/donors/index.php"><i class="fa-solid fa-users"></i> All Donors</a></li>
            <li><a class="<?= nav_active('donors-add', $activeNav) ?>" href="<?= $base ?>admin/donors/add.php"><i class="fa-solid fa-user-plus"></i> Add Donor</a></li>
        </ul>

        <div class="sidebar-section">Blood Inventory</div>
        <ul class="sidebar-nav">
            <li><a class="<?= nav_active('blood', $activeNav) ?>" href="<?= $base ?>admin/blood/index.php"><i class="fa-solid fa-droplet"></i> Collection Records</a></li>
            <li><a class="<?= nav_active('blood-add', $activeNav) ?>" href="<?= $base ?>admin/blood/add.php"><i class="fa-solid fa-plus"></i> Log Collection</a></li>
        </ul>

        <div class="sidebar-section">Outreach</div>
        <ul class="sidebar-nav">
            <li><a class="<?= nav_active('campaigns', $activeNav) ?>" href="<?= $base ?>admin/campaigns/index.php"><i class="fa-solid fa-bullhorn"></i> Campaigns</a></li>
            <li><a class="<?= nav_active('announcements', $activeNav) ?>" href="<?= $base ?>admin/announcements/index.php"><i class="fa-solid fa-triangle-exclamation"></i> Announcements</a></li>
        </ul>

        <div class="sidebar-foot">
            Signed in as <strong style="color:#fff"><?= h($adminName) ?></strong><br>
            <a href="<?= $base ?>admin/logout.php" style="color:#e4b3ba;">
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
                <div class="avatar"><?= h($initial) ?></div>
                <span class="d-none d-sm-inline"><?= h($adminName) ?></span>
            </div>
        </header>
        <div class="content">
            <?= render_flash() ?>
