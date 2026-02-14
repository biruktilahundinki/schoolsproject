<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin or director role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR]);

// Get class_id from request
$classId = isset($_GET['class_id']) ? $_GET['class_id'] : '';

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

$sections = [];

if ($classId) {
    try {
        $stmt = $pdo->prepare("SELECT id, section_name FROM sections WHERE class_id = ? ORDER BY section_name");
        $stmt->execute([$classId]);
        $sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching sections: " . $e->getMessage());
    }
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($sections);
?>
