<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['unreadCount' => 0]);
    exit;
}

$database = new Database();
$pdo = $database->getConnection();

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as unreadCount FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    
    echo json_encode(['unreadCount' => $result['unreadCount']]);
} catch (PDOException $e) {
    echo json_encode(['unreadCount' => 0]);
}
?>