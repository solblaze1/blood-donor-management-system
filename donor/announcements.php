<?php
$base = '../';
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth_donor.php';

$pageTitle = 'Announcements';
$activeNav = 'announcements';
$eyebrow = 'Community';

$announcements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY announcement_date DESC");

require '../includes/donor_layout_top.php';
?>

<div class="row g-3">
    <?php if (mysqli_num_rows($announcements) === 0): ?>
        <div class="col-12"><div class="empty-state"><i class="fa-solid fa-triangle-exclamation"></i>No announcements at this time.</div></div>
    <?php else: while ($a = mysqli_fetch_assoc($announcements)): ?>
        <div class="col-md-6">
            <div class="card-panel h-100">
                <div class="card-panel-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h3 class="h5 mb-0"><?= h($a['title']) ?></h3>
                        <span class="badge-group"><?= h($a['blood_group_needed']) ?></span>
                    </div>
                    <p class="text-muted-soft" style="font-size:0.9rem;"><?= h($a['requirements']) ?></p>
                    <div class="text-mono" style="font-size:0.82rem; color:var(--ink-soft);">
                        <div><i class="fa-regular fa-calendar me-1"></i><?= format_date($a['announcement_date']) ?></div>
                        <div><i class="fa-solid fa-user me-1"></i><?= h($a['organizer']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; endif; ?>
</div>

<?php require '../includes/donor_layout_bottom.php'; ?>
