<?php
$base = '../';
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth_donor.php';

$pageTitle = 'Donate Blood';
$activeNav = 'donate';
$eyebrow = 'Donation';

$donorId = (int)$_SESSION['donor_id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM donor WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $donorId);
mysqli_stmt_execute($stmt);
$donor = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = $_POST['quantity_ml'] ?? '';
    $collectionDate = $_POST['collection_date'] ?? '';

    if ($qty === '' || (int)$qty <= 0) {
        $errors[] = 'Please enter a valid quantity in millilitres.';
    }
    if ($collectionDate === '') {
        $errors[] = 'Please choose the date of donation.';
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, "INSERT INTO blood (donor_id, donor_name, gender, dob, weight, blood_group, address, contact, quantity_ml, collection_date) VALUES (?,?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param(
            $stmt,
            'isssssssis',
            $donorId, $donor['name'], $donor['gender'], $donor['dob'], $donor['weight'],
            $donor['blood_group'], $donor['address'], $donor['contact'], $qty, $collectionDate
        );
        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', 'Thank you! Your donation of ' . (int)$qty . 'ml has been recorded.');
            header('Location: dashboard.php');
            exit();
        } else {
            $errors[] = 'Something went wrong while saving. Please try again.';
        }
    }
}

require '../includes/donor_layout_top.php';
?>

<div class="card-panel form-shell">
    <div class="card-panel-head">Log a Blood Donation</div>
    <div class="card-panel-body">
        <p class="text-muted-soft">Your profile details below are used automatically. Just confirm the quantity and date of your donation.</p>

        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= h($e) ?></div>
        <?php endforeach; ?>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input class="form-control" value="<?= h($donor['name']) ?>" disabled>
            </div>
            <div class="col-md-3">
                <label class="form-label">Blood Group</label>
                <input class="form-control" value="<?= h($donor['blood_group']) ?>" disabled>
            </div>
            <div class="col-md-3">
                <label class="form-label">Weight (kg)</label>
                <input class="form-control" value="<?= h($donor['weight']) ?>" disabled>
            </div>
        </div>

        <form method="post" novalidate>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Quantity Donated (ml)</label>
                    <input class="form-control" type="number" name="quantity_ml" min="1" max="500" required value="<?= h($_POST['quantity_ml'] ?? '') ?>">
                    <div class="form-hint">A typical donation is around 350&ndash;450 ml.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Donation Date</label>
                    <input class="form-control" type="date" name="collection_date" max="<?= date('Y-m-d') ?>" required value="<?= h($_POST['collection_date'] ?? date('Y-m-d')) ?>">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-pulse"><i class="fa-solid fa-hand-holding-droplet me-1"></i>Confirm Donation</button>
                <a href="dashboard.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require '../includes/donor_layout_bottom.php'; ?>
