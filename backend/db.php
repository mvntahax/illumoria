<?php

$APP_ENV = getenv('APP_ENV') ?: 'production';

// Load .env if exists and DB vars not already set
if (getenv('DB_HOST') === false && file_exists(__DIR__ . '/../.env')) {
    foreach (file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if ($line[0] === '#' || strpos($line, '=') === false) continue;
        list($k, $v) = array_map('trim', explode('=', $line, 2));
        putenv("$k=$v");
        $_ENV[$k] = $v;
    }
}

// Get DB settings (fall back to safe defaults)
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USERNAME') ?: 'root';
$dbPass = getenv('DB_PASSWORD') ?: '';
$dbName = getenv('DB_DATABASE') ?: 'illumoria';
$dbPort = getenv('DB_PORT') ?: 3306;
$dbCharset = getenv('DB_CHARSET') ?: 'utf8mb4';

// Error reporting
ini_set('display_errors', $APP_ENV === 'development' ? 1 : 0);
error_reporting($APP_ENV === 'development' ? E_ALL : E_ALL & ~E_NOTICE & ~E_WARNING);

// Connect
$conn = @mysqli_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
if (!$conn) {
    $msg = 'Database connection failed.';
    if ($APP_ENV === 'development') {
        die($msg . ' Error: ' . mysqli_connect_error());
    }
    error_log('DB Connection Error: ' . mysqli_connect_error());
    die($msg);
}

// Set charset
mysqli_set_charset($conn, $dbCharset);
?>
