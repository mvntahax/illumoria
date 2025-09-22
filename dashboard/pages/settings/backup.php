<?php
require_once __DIR__ . '/../../../backend/db.php';
require_once __DIR__ . '/../../src/functions.php';

$backup_dir = 'backups/';
$backup_file = $dbname . '_' . date('Y-m-d_H-i-s') . '.sql';

$backup_path = $backup_dir . $backup_file;

if (!is_dir($backup_dir)) {
    if (!mkdir($backup_dir, 0777, true)) {
        $_SESSION['error'] = 'Failed to create the backup directory. Please check permissions.';
        header('Location: ../dashboard/pages/settings/index.php');
        exit();
    }
}

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    $_SESSION['error'] = 'Could not connect to the database: ' . mysqli_connect_error();
    header('Location: ../dashboard/pages/settings/index.php');
    exit();
}

$handle = fopen($backup_path, 'w');

if ($handle === false) {
    $_SESSION['error'] = 'Failed to create backup file. Check directory permissions.';
    mysqli_close($conn);
    header('Location: ../dashboard/pages/settings/index.php');
    exit();
}

fwrite($handle, "-- Database backup of '$dbname' on " . date('Y-m-d H:i:s') . "\n\n");
$tables = [];
$result = mysqli_query($conn, "SHOW TABLES");

if (!$result) {
    $_SESSION['error'] = 'Failed to retrieve tables from the database: ' . mysqli_error($conn);
    fclose($handle);
    mysqli_close($conn);
    redirect('/dashboard/pages/settings/index.php');
    exit();
}

while ($row = mysqli_fetch_row($result)) {
    $tables[] = $row[0];
}

foreach ($tables as $table) {
    $result_create = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
    if (!$result_create) {
        $_SESSION['error'] = "Failed to retrieve CREATE statement for table `$table`: " . mysqli_error($conn);
        fclose($handle);
        mysqli_close($conn);
        redirect('/dashboard/pages/settings/index.php');
        exit();
    }

    $row_create = mysqli_fetch_row($result_create);
    fwrite($handle, "DROP TABLE IF EXISTS `$table`;\n");
    fwrite($handle, $row_create[1] . ";\n\n");

    $result_data = mysqli_query($conn, "SELECT * FROM `$table`");
    if (!$result_data) {
        $_SESSION['error'] = "Failed to retrieve data from table `$table`: " . mysqli_error($conn);
        fclose($handle);
        mysqli_close($conn);
        redirect('/dashboard/pages/settings/index.php');
        exit();
    }

    while ($row_data = mysqli_fetch_assoc($result_data)) {
        $insert_sql = "INSERT INTO `$table` VALUES (";
        $values = [];
        foreach ($row_data as $value) {
            if (is_null($value)) {
                $values[] = "NULL";
            } else {
                $values[] = "'" . mysqli_real_escape_string($conn, $value) . "'";
            }
        }
        $insert_sql .= implode(',', $values) . ");\n";
        fwrite($handle, $insert_sql);
    }
    fwrite($handle, "\n");
}

fwrite($handle, "COMMIT;\n");

fclose($handle);
mysqli_close($conn);

$_SESSION['success'] = "Database backup created successfully: " . $backup_file;
redirect('/dashboard/pages/settings/index.php');
exit();