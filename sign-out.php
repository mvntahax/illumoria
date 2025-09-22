<?php
require_once 'config.php';

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $_SESSION = [];
    session_destroy();
} else {
    $_SESSION = [];
    session_destroy();
}

header("Location: " . SITE_URL);
exit;
?>