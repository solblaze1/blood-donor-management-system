<?php
/**
 * Shared helper functions for the Blood Donor Management System.
 */

// Clean/escape user-supplied text for safe display
function h($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Standard list of blood groups used in every dropdown across the system
function blood_groups()
{
    return ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
}

// Calculate age (years) from a date of birth
function calculate_age($dob)
{
    if (empty($dob)) {
        return '-';
    }
    $birth = new DateTime($dob);
    $today = new DateTime('today');
    return $birth->diff($today)->y;
}

// Format a date for display, e.g. 2026-06-14 -> 14 Jun 2026
function format_date($date)
{
    if (empty($date) || $date === '0000-00-00') {
        return '-';
    }
    return date('d M Y', strtotime($date));
}

// Store a one-time flash message in the session
function set_flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Retrieve (and clear) the flash message, rendered as a Bootstrap alert
function render_flash()
{
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $type = $flash['type'] === 'error' ? 'danger' : h($flash['type']);
    return '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">'
        . h($flash['message']) .
        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
}

// Small helper to keep old input values in a re-displayed form after a validation error
function old($key, $default = '')
{
    return h($_SESSION['old'][$key] ?? $default);
}
