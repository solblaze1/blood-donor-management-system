<?php
$base = '../';
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth_donor.php';

$pageTitle = 'Campaigns';
$activeNav = 'campaigns';
$eyebrow = 'Community';

$campaigns = mysqli_query($conn, "SELECT * FROM campaigns ORDER BY campaign_date DESC");

require '../includes/donor_layout_top.php';
?>

<div class="row g-3">
    <?php if (mysqli_num_rows($campaigns) === 0): ?>
        <div class="col-12"><div class="empty-state"><i class="fa-solid fa-bullhorn"></i>No campaigns have been announced yet.</div></div>
    <?php else: while ($c = mysqli_fetch_assoc($campaigns)): ?>
        <div class="col-md-6">
            <div class="card-panel h-100">
                <div class="card-panel-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h3 class="h5 mb-0"><?= h($c['campaign_name']) ?></h3>
                        <span class="badge-group" style="background:var(--life-tint); color:var(--life);"><?= format_date($c['campaign_date']) ?></span>
                    </div>
                    <p class="text-muted-soft" style="font-size:0.9rem;"><?= h($c['description']) ?></p>
                    <div class="text-mono" style="font-size:0.82rem; color:var(--ink-soft);">
                        <div><i class="fa-solid fa-location-dot me-1"></i><?= h($c['venue']) ?></div>
                        <div><i class="fa-solid fa-user me-1"></i><?= h($c['organizer_name']) ?></div>
                        <div><i class="fa-solid fa-phone me-1"></i><?= h($c['contact_phone']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; endif; ?>
</div>

<?php require '../includes/donor_layout_bottom.php'; ?>
