<?php
$base = '../';
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth_donor.php';

$pageTitle = 'My Profile';
$activeNav = 'profile';
$eyebrow = 'Account';

// Always operate on the currently logged-in donor only — never trust an id from the request.
$donorId = (int)$_SESSION['donor_id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM donor WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $donorId);
mysqli_stmt_execute($stmt);
$donor = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$donor) {
    // Should not happen for a valid session, but fail safely.
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}

$errors = [];
$success = '';

// Where profile pictures live on disk and how to reach them from the browser
$uploadDir = __DIR__ . '/../assets/uploads/profile-pictures/';
$uploadUrlBase = $base . 'assets/uploads/profile-pictures/';

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];
$maxFileSize = 2 * 1024 * 1024; // 2 MB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---------------------------------------------------------------
    // Handle "details" form submission
    // ---------------------------------------------------------------
    if (($_POST['form'] ?? '') === 'details') {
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

        if ($name === '' || $guardian_name === '' || $gender === '' || $dob === '' || $weight === '' ||
            $blood_group === '' || $email === '' || $address === '' || $contact === '' || $username === '') {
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

        // Prevent duplicate username/email against OTHER donor records
        if (!$errors) {
            $stmt = mysqli_prepare($conn, "SELECT id FROM donor WHERE (username = ? OR email = ?) AND id <> ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, 'ssi', $username, $email, $donorId);
            mysqli_stmt_execute($stmt);
            if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
                $errors[] = 'That username or email is already used by another account.';
            }
        }

        if (!$errors) {
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE donor SET name=?, guardian_name=?, gender=?, dob=?, weight=?, blood_group=?, email=?, address=?, contact=?, username=? WHERE id=?"
            );
            mysqli_stmt_bind_param(
                $stmt,
                'ssssssssssi',
                $name, $guardian_name, $gender, $dob, $weight, $blood_group, $email, $address, $contact, $username, $donorId
            );
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['donor_name'] = $name;
                set_flash('success', 'Your profile has been updated successfully.');
                header('Location: profile.php');
                exit();
            } else {
                $errors[] = 'Something went wrong while saving your details. Please try again.';
            }
        }

        // Re-fill the form with submitted values on error
        $donor = array_merge($donor, $_POST);
    }

    // ---------------------------------------------------------------
    // Handle "picture" form submission
    // ---------------------------------------------------------------
    if (($_POST['form'] ?? '') === 'picture') {
        if (empty($_FILES['profile_picture']) || $_FILES['profile_picture']['error'] === UPLOAD_ERR_NO_FILE) {
            $errors[] = 'Please choose an image to upload.';
        } elseif ($_FILES['profile_picture']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The file could not be uploaded. Please try again.';
        } else {
            $file = $_FILES['profile_picture'];

            if ($file['size'] > $maxFileSize) {
                $errors[] = 'Image is too large. Maximum allowed size is 2MB.';
            } elseif (!is_uploaded_file($file['tmp_name'])) {
                $errors[] = 'Invalid upload. Please try again.';
            } else {
                // Never trust the browser-supplied MIME type or the original filename.
                // Inspect the actual file content instead.
                $imageInfo = @getimagesize($file['tmp_name']);
                $detectedMime = $imageInfo['mime'] ?? null;

                if (!$imageInfo || !isset($allowedTypes[$detectedMime])) {
                    $errors[] = 'Only JPG, PNG, and WEBP images are allowed.';
                } else {
                    $extension = $allowedTypes[$detectedMime];
                    $newFilename = 'donor_' . $donorId . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
                    $destination = $uploadDir . $newFilename;

                    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                        $errors[] = 'Unable to create upload directory.';
                    }

                    if (move_uploaded_file($file['tmp_name'], $destination)) {
                        // Remove the previous picture file, if any, to avoid orphaned uploads
                        if (!empty($donor['profile_picture'])) {
                            $oldPath = $uploadDir . basename($donor['profile_picture']);
                            if (is_file($oldPath)) {
                                @unlink($oldPath);
                            }
                        }

                        $stmt = mysqli_prepare($conn, "UPDATE donor SET profile_picture = ? WHERE id = ?");
                        mysqli_stmt_bind_param($stmt, 'si', $newFilename, $donorId);
                        if (mysqli_stmt_execute($stmt)) {
                            set_flash('success', 'Your profile picture has been updated.');
                            header('Location: profile.php');
                            exit();
                        } else {
                            $errors[] = 'Your image was uploaded but could not be saved. Please try again.';
                        }
                    } else {
                        $errors[] = 'Something went wrong while uploading your image. Please try again.';
                    }
                }
            }
        }
    }
}

require '../includes/donor_layout_top.php';
?>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card-panel h-100">
            <div class="card-panel-head">Profile Picture</div>
            <div class="card-panel-body text-center">
                <?php if (!empty($donor['profile_picture'])): ?>
                    <img src="<?= h($uploadUrlBase . $donor['profile_picture']) ?>?v=<?= time() ?>"
                         alt="Profile picture"
                         style="width:140px;height:140px;border-radius:50%;object-fit:cover;border:3px solid var(--border);">
                <?php else: ?>
                    <div class="avatar" style="width:140px;height:140px;font-size:2.5rem;margin:0 auto;">
                        <?= h(strtoupper(substr($donor['name'], 0, 1))) ?>
                    </div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" class="mt-4 text-start" novalidate>
                    <input type="hidden" name="form" value="picture">
                    <label class="form-label">Upload New Picture</label>
                    <input type="file" name="profile_picture" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                    <div class="form-hint">JPG, PNG or WEBP. Max size 2MB.</div>
                    <button type="submit" class="btn btn-pulse w-100 mt-3">
                        <i class="fa-solid fa-upload me-1"></i>Upload Picture
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-panel form-shell" style="max-width:none;">
            <div class="card-panel-head">Edit My Details</div>
            <div class="card-panel-body">
                <?php foreach ($errors as $e): ?>
                    <div class="alert alert-danger"><?= h($e) ?></div>
                <?php endforeach; ?>

                <form method="post" novalidate>
                    <input type="hidden" name="form" value="details">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input class="form-control" name="name" required value="<?= h($donor['name']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Guardian's Name</label>
                            <input class="form-control" name="guardian_name" required value="<?= h($donor['guardian_name']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gender</label>
                            <select class="form-select" name="gender" required>
                                <option value="Male" <?= $donor['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= $donor['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date of Birth</label>
                            <input class="form-control" type="date" name="dob" required value="<?= h($donor['dob']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Weight (kg)</label>
                            <input class="form-control" type="number" name="weight" min="1" required value="<?= h($donor['weight']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Blood Group</label>
                            <select class="form-select" name="blood_group" required>
                                <?php foreach (blood_groups() as $g): ?>
                                    <option value="<?= $g ?>" <?= $donor['blood_group'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input class="form-control" type="email" name="email" required value="<?= h($donor['email']) ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <input class="form-control" name="address" required value="<?= h($donor['address']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Number</label>
                            <input class="form-control" name="contact" required value="<?= h($donor['contact']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input class="form-control" name="username" required value="<?= h($donor['username']) ?>">
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-pulse"><i class="fa-solid fa-check me-1"></i>Save Changes</button>
                        <a href="dashboard.php" class="btn btn-ghost">Cancel</a>
                    </div>
                    <p class="form-hint mt-3">To change your password, please contact the administrator.</p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require '../includes/donor_layout_bottom.php'; ?>
