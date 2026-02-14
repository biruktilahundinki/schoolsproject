<?php
// Security helper functions

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: ../auth/login.php");
        exit();
    }
}

function hasPermission($requiredRole) {
    if (!isLoggedIn()) return false;
    
    if (is_array($requiredRole)) {
        return in_array($_SESSION['user_role'], $requiredRole);
    }
    
    return $_SESSION['user_role'] === $requiredRole;
}

function redirectIfNotPermitted($requiredRole) {
    if (!hasPermission($requiredRole)) {
        header("Location: ../auth/access_denied.php");
        exit();
    }
}

function logActivity($action, $table_name = '', $record_id = null, $old_values = null, $new_values = null) {
    global $pdo;

    // Only log if user is logged in
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        return; // Silently skip logging for guests
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO audit_logs 
            (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $_SESSION['user_id'],
            $action,
            $table_name,
            $record_id,
            $old_values ? json_encode($old_values) : null,
            $new_values ? json_encode($new_values) : null,
            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ]);
    } catch (PDOException $e) {
        error_log("Audit log failed: " . $e->getMessage());
    }
}
?>