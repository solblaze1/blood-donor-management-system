<?php
/**
 * Include at the top of every protected donor page.
 * Redirects to the donor login page if no donor is logged in.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['donor_id'])) {
    header('Location: login.php');
    exit();
}
