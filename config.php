<?php
ob_start();
session_start();

require_once __DIR__ . '/backend/db.php';

$settingsResult = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings");
$settings = [];
if ($settingsResult) {
    while ($row = mysqli_fetch_assoc($settingsResult)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Site constants
define('SITE_NAME', $settings['site_name'] ?? 'Illumoria');
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
define('SITE_URL', $protocol . '://' . $_SERVER['HTTP_HOST']);

// For saving files to disk
define('UPLOAD_PATH', '/uploads/');

// For displaying uploaded files in browser
define('UPLOAD_URL', '/' . SITE_NAME . '/uploads/');

// Allowed extensions
$allowed_extensions = ['png', 'jpg', 'jpeg', 'gif', 'webp'];
?>