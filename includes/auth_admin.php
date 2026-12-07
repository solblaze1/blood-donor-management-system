<?php
/**
 * Include at the top of every protected admin page.
 * Redirects to the admin login page if no admin is logged in.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_id'])) {
    // Work out how many folders deep we are under /admin/ so the redirect always lands on admin/login.php
    $scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    $afterAdmin = substr($scriptPath, strpos($scriptPath, '/admin/') + strlen('/admin/'));
    $depth = substr_count($afterAdmin, '/');
    header('Location: ' . str_repeat('../', $depth) . 'login.php');
    exit();
}
