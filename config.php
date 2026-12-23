<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ADMIN_USER', 'admin');
// ለሙከራ: password (በራስሽ ፓስወርድ ለመቀየር password_hash ተጠቀሚ)
define('ADMIN_PASS_HASH', '$2y$12$DiXSSr2XktE1MGCaLVLFg.gRqhzgjDB1ynNnUhuX2X3HlEUWTBgp2');

define('EVENT_CODE', 'HYOSTE2026');

function is_admin_logged_in(): bool {
    return !empty($_SESSION['hyoste_admin_logged_in']);
}

function require_admin_login(string $lang = 'am'): void {
    if (!is_admin_logged_in()) {
        header('Location: login.php?lang=' . urlencode($lang));
        exit;
    }
}