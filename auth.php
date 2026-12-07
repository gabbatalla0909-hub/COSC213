<?php

date_default_timezone_set('America/Vancouver');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function is_admin(): bool {
    return ($_SESSION['role'] ?? '') === 'admin';
}


function require_login(): void {
    if (!is_logged_in()) {
        header("Location: index.php?message=" . urlencode("Please log in first."));
        exit;
    }
}


function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
