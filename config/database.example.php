<?php
// Copy this file to database.php and enter your LOCAL development database settings.
// Do not commit database.php or put real hosting credentials in a public repository.

define('DB_HOST', 'localhost');
define('DB_USER', 'your_local_database_username');
define('DB_PASS', 'your_local_database_password');
define('DB_NAME', 'blood_donor_system');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('Database connection failed. Check your local database configuration.');
}

mysqli_set_charset($conn, 'utf8mb4');
