<?php
$base = '../';
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth_donor.php';

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
$eyebrow = 'Overview';

$donorId = (int)$_SESSION['donor_id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM donor WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $donorId);
mysqli_stmt_execute($stmt);
$donor = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$bloodUnits = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(quantity_ml),0) c FROM blood"))['c'] ?? 0;
$campaignCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM campaigns"))['c'] ?? 0;
$announcementCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM announcements"))['c'] ?? 0;

$stmt = mysqli_prepare($conn, "SELECT COUNT(*) c FROM blood WHERE donor_id = ?");
mysqli_stmt_bind_param($stmt, 'i', $donorId);
mysqli_stmt_execute($stmt);
$myDonations = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['c'] ?? 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM blood WHERE donor_id = ? ORDER BY id DESC LIMIT 5");
mysqli_stmt_bind_param($stmt, 'i', $donorId);
mysqli_stmt_execute($stmt);
$myHistory = mysqli_stmt_get_result($stmt);

$recentAnnouncements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY id DESC LIMIT 3");

require '../includes/donor_layout_top.php';
?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card tone-pulse">
            <div class="stat-icon"><i class="fa-solid fa-hand-holding-droplet"></i></div>
            <div>
                <div class="stat-value"><?= (int)$myDonations ?></div>
                <div class="stat-label">Your Donations</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card tone-life">
            <div class="stat-icon"><i class="fa-solid fa-droplet"></i></div>
            <div>
                <div class="stat-value"><?= number_format((int)$bloodUnits) ?></div>
                <div class="stat-label">Blood Available (ml)</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card tone-amber">
            <div class="stat-icon"><i class="fa-solid fa-bullhorn"></i></div>
            <div>
                <div class="stat-value"><?= (int)$campaignCount ?></div>
                <div class="stat-label">Campaigns</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card tone-ink">
            <div class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div>
                <div class="stat-value"><?= (int)$announcementCount ?></div>
                <div class="stat-label">Announcements</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card-panel h-100">
            <div class="card-panel-head">Your Profile</div>
            <div class="card-panel-body">
                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--border);">
                    <span class="text-muted-soft">Name</span><strong><?= h($donor['name']) ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--border);">
                    <span class="text-muted-soft">Blood Group</span><span class="badge-group"><?= h($donor['blood_group']) ?></span>
                </div>
                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--border);">
                    <span class="text-muted-soft">Age</span><strong><?= calculate_age($donor['dob']) ?> yrs</strong>
                </div>
                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--border);">
                    <span class="text-muted-soft">Weight</span><strong><?= h($donor['weight']) ?> kg</strong>
                </div>
                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--border);">
                    <span class="text-muted-soft">Contact</span><strong><?= h($donor['contact']) ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted-soft">Email</span><strong><?= h($donor['email']) ?></strong>
                </div>
                <a href="donate.php" class="btn btn-pulse w-100 mt-3"><i class="fa-solid fa-hand-holding-droplet me-1"></i>Donate Blood</a>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-panel mb-3">
            <div class="card-panel-head">Your Donation History</div>
            <div class="table-panel">
                <table class="data-table">
                    <thead><tr><th>Group</th><th>Qty (ml)</th><th>Collected</th></tr></thead>
                    <tbody>
                    <?php if (mysqli_num_rows($myHistory) === 0): ?>
                        <tr><td colspan="3" class="text-center text-muted-soft py-4">You haven't logged a donation yet.</td></tr>
                    <?php else: while ($row = mysqli_fetch_assoc($myHistory)): ?>
                        <tr>
                            <td><span class="badge-group"><?= h($row['blood_group']) ?></span></td>
                            <td><?= (int)$row['quantity_ml'] ?></td>
                            <td><?= format_date($row['collection_date']) ?></td>
                        </tr>
                    <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-panel">
            <div class="card-panel-head">
                Latest Announcements
                <a href="announcements.php" class="btn btn-ghost btn-sm">View all</a>
            </div>
            <div class="card-panel-body">
                <?php if (mysqli_num_rows($recentAnnouncements) === 0): ?>
                    <div class="empty-state" style="padding:1.5rem;"><i class="fa-solid fa-bullhorn"></i>No announcements yet.</div>
                <?php else: while ($a = mysqli_fetch_assoc($recentAnnouncements)): ?>
                    <div class="d-flex justify-content-between align-items-start py-2" style="border-bottom:1px solid var(--border);">
                        <div>
                            <strong><?= h($a['title']) ?></strong>
                            <div class="text-muted-soft" style="font-size:0.82rem;"><?= format_date($a['announcement_date']) ?> &middot; <?= h($a['organizer']) ?></div>
                        </div>
                        <span class="badge-group"><?= h($a['blood_group_needed']) ?></span>
                    </div>
                <?php endwhile; endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require '../includes/donor_layout_bottom.php'; ?>
