<?php
// setup_admin.php - One-time use script to create first admin
session_start();

// Allow access only from localhost for security
$allowed = false;
if ($_SERVER['REMOTE_ADDR'] === '127.0.0.1' || $_SERVER['REMOTE_ADDR'] === '::1') {
    $allowed = true;
}

if (!$allowed) {
    die('Access denied. This script can only run on localhost.');
}

// Include database configuration
require_once '../config/db.php';

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Check if admin already exists
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
$stmt->execute();
$result = $stmt->fetch();

if ($result['count'] > 0) {
    die('Admin user already exists. Please delete this script for security reasons.');
}

// Default admin credentials (change these!)
$adminData = [
    'username' => 'admin',
    'email' => 'admin@ambichohigh.edu.et',
    'password' => '12345678', // Change this!
    'first_name' => 'System',
    'last_name' => 'Administrator',
    'role' => 'admin'
];

// Hash password
$hashedPassword = password_hash($adminData['password'], PASSWORD_DEFAULT);

try {
    // Insert admin user
    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password, role, first_name, last_name, status, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())
    ");
    
    $stmt->execute([
        $adminData['username'],
        $adminData['email'],
        $hashedPassword,
        $adminData['role'],
        $adminData['first_name'],
        $adminData['last_name']
    ]);
    
    $user_id = $pdo->lastInsertId();
    
    echo "Admin user created successfully!<br>";
    echo "Username: " . $adminData['username'] . "<br>";
    echo "Password: " . $adminData['password'] . "<br>";
    echo "Email: " . $adminData['email'] . "<br><br>";
    echo "<strong>IMPORTANT:</strong> Delete this script immediately after use for security reasons!";
    
} catch (PDOException $e) {
    die("Error creating admin user: " . $e->getMessage());
}
?>