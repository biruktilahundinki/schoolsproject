<?php
session_start();
require_once '../config/db.php';
require_once '../config/security.php';

header('Content-Type: application/json');

// Check if user is logged in and is a record officer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'record_officer') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$teacherId = $_GET['id'] ?? '';

if (empty($teacherId)) {
    echo json_encode(['success' => false, 'message' => 'Teacher ID required']);
    exit;
}

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $stmt = $pdo->prepare("
        SELECT t.*, u.username, u.email, u.first_name, u.last_name, u.status
        FROM teachers t
        LEFT JOIN users u ON t.user_id = u.id
        WHERE t.id = ?
    ");
    $stmt->execute([$teacherId]);
    $teacher = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($teacher) {
        echo json_encode([
            'success' => true,
            'date_of_birth' => $teacher['date_of_birth'],
            'gender' => $teacher['gender'],
            'address' => $teacher['address'],
            'date_of_hire' => $teacher['date_of_hire'],
            'qualifications' => $teacher['qualifications']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Teacher not found']);
    }
} catch (PDOException $e) {
    error_log("Error fetching teacher data: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
