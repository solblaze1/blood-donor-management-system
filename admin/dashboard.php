<?php
$base = '../';
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth_admin.php';

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
$eyebrow = 'Overview';

$donorCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM donor"))['c'] ?? 0;
$bloodUnits = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(quantity_ml),0) c FROM blood"))['c'] ?? 0;
$campaignCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM campaigns"))['c'] ?? 0;
$announcementCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM announcements"))['c'] ?? 0;

// Blood available per group, for the pie chart
$groupData = [];
$res = mysqli_query($conn, "SELECT blood_group, COALESCE(SUM(quantity_ml),0) total FROM blood GROUP BY blood_group ORDER BY blood_group");
while ($row = mysqli_fetch_assoc($res)) {
    $groupData[] = $row;
}

// Recent donations
$recentBlood = mysqli_query($conn, "SELECT * FROM blood ORDER BY id DESC LIMIT 5");

// Recent announcements
$recentAnnouncements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY id DESC LIMIT 4");

require '../includes/admin_layout_top.php';
?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card tone-pulse">
            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
            <div>
                <div class="stat-value"><?= (int)$donorCount ?></div>
                <div class="stat-label">Total Donors</div>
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
            <div class="card-panel-head">
                Blood Available by Group
            </div>
            <div class="card-panel-body">
                <?php if (empty($groupData)): ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-chart-pie"></i>
                        No blood collection records yet.
                    </div>
                <?php else: ?>
                    <canvas id="bloodGroupChart" height="240"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-panel mb-3">
            <div class="card-panel-head">
                Recent Collections
                <a href="blood/index.php" class="btn btn-ghost btn-sm">View all</a>
            </div>
            <div class="table-panel">
                <table class="data-table">
                    <thead>
                    <tr><th>Donor</th><th>Group</th><th>Qty (ml)</th><th>Collected</th></tr>
                    </thead>
                    <tbody>
                    <?php if (mysqli_num_rows($recentBlood) === 0): ?>
                        <tr><td colspan="4" class="text-center text-muted-soft py-4">No records yet.</td></tr>
                    <?php else: while ($row = mysqli_fetch_assoc($recentBlood)): ?>
                        <tr>
                            <td><?= h($row['donor_name']) ?></td>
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
                <a href="announcements/index.php" class="btn btn-ghost btn-sm">View all</a>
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

<?php if (!empty($groupData)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('bloodGroupChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_column($groupData, 'blood_group')) ?>,
        datasets: [{
            data: <?= json_encode(array_map('intval', array_column($groupData, 'total'))) ?>,
            backgroundColor: ['#c8102e','#0f5c4a','#b8790f','#1a1a1d','#8f0b1f','#4a4a4f','#5f8f7f','#d98c2b']
        }]
    },
    options: {
        plugins: { legend: { position: 'bottom', labels: { font: { family: 'Inter' } } } }
    }
});
</script>
<?php endif; ?>

<?php require '../includes/admin_layout_bottom.php'; ?>
