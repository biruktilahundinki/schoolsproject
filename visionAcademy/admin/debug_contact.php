<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

echo "<h1>Debug Contact Messages</h1>";

// Check database connection
try {
    $database = new Database();
    $pdo = $database->getConnection();
    echo "<p style='color: green;'>✓ Database connection successful</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    exit;
}

// Check if table exists
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'contact_messages'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ contact_messages table exists</p>";
    } else {
        echo "<p style='color: red;'>✗ contact_messages table does not exist</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error checking table: " . $e->getMessage() . "</p>";
}

// Check session and permissions
if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red;'>✗ User not logged in</p>";
} else {
    echo "<p style='color: green;'>✓ User logged in (ID: " . $_SESSION['user_id'] . ")</p>";
}

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo "<p style='color: red;'>✗ User does not have admin role</p>";
} else {
    echo "<p style='color: green;'>✓ User has admin role</p>";
}
?>