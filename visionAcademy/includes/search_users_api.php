<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER]);

header('Content-Type: application/json');

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit();
}

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $searchQuery = "%$query%";
    
    // Search users by name or email
    $stmt = $pdo->prepare("
        SELECT 
            u.id, 
            u.first_name, 
            u.last_name, 
            u.email, 
            u.role,
            CASE 
                WHEN u.role = 'student' THEN 'Student'
                WHEN u.role = 'teacher' THEN 'Teacher'
                WHEN u.role = 'parent' THEN 'Parent'
                ELSE 'Staff'
            END as role_display
        FROM users u
        WHERE u.status = 'active' 
        AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)
        LIMIT 10
    ");
    
    $stmt->execute([$searchQuery, $searchQuery, $searchQuery]);
    $users = $stmt->fetchAll();
    
    $result = [];
    foreach ($users as $user) {
        $result[] = [
            'id' => $user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'role' => $user['role_display']
        ];
    }
    
    echo json_encode($result);
    
} catch (PDOException $e) {
    error_log("Error in search users: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error searching users']);
}
?>
