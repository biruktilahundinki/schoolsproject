<?php
// debug.php - Temporary error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Test database connection
try {
    require_once 'config/db.php';
    $database = new Database();
    $pdo = $database->getConnection();
    echo "Database connection: SUCCESS<br>";
} catch (PDOException $e) {
    echo "Database connection: FAILED - " . $e->getMessage() . "<br>";
}

// Test session
session_start();
echo "Session started: " . (isset($_SESSION) ? 'YES' : 'NO') . "<br>";

// Test includes
echo "Testing includes...<br>";
$includes = ['config/constants.php', 'config/security.php', 'includes/header.php'];
foreach ($includes as $include) {
    if (file_exists($include)) {
        echo "$include: EXISTS<br>";
    } else {
        echo "$include: MISSING<br>";
    }
}
?>