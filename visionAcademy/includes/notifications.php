<?php
// notifications.php - Notification management system

class NotificationSystem {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Create a new notification
     */
    public function createNotification($userId, $title, $message, $type = 'info', $relatedUrl = null, $expiresAt = null) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO notifications (user_id, title, message, type, related_url, expires_at)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            return $stmt->execute([$userId, $title, $message, $type, $relatedUrl, $expiresAt]);
        } catch (PDOException $e) {
            error_log("Error creating notification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create notification for multiple users
     */
    public function createBulkNotification($userIds, $title, $message, $type = 'info', $relatedUrl = null, $expiresAt = null) {
        try {
            $this->pdo->beginTransaction();
            
            $stmt = $this->pdo->prepare("
                INSERT INTO notifications (user_id, title, message, type, related_url, expires_at)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            foreach ($userIds as $userId) {
                $stmt->execute([$userId, $title, $message, $type, $relatedUrl, $expiresAt]);
            }
            
            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Error creating bulk notification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create notification for users by role
     */
    public function createNotificationByRole($role, $title, $message, $type = 'info', $relatedUrl = null, $expiresAt = null) {
        try {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE role = ? AND status = 'active'");
            $stmt->execute([$role]);
            $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (!empty($users)) {
                return $this->createBulkNotification($users, $title, $message, $type, $relatedUrl, $expiresAt);
            }
            
            return true;
        } catch (PDOException $e) {
            error_log("Error creating notification by role: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user notifications
     */
    public function getUserNotifications($userId, $limit = 10, $unreadOnly = false) {
        try {
            $sql = "
                SELECT n.* 
                FROM notifications n 
                WHERE n.user_id = ? 
                AND (n.expires_at IS NULL OR n.expires_at > NOW())
            ";
            
            if ($unreadOnly) {
                $sql .= " AND n.is_read = 0";
            }
            
            $sql .= " ORDER BY n.created_at DESC";
            
            if ($limit > 0) {
                $sql .= " LIMIT " . (int)$limit;
            }
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching user notifications: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get unread notification count
     */
    public function getUnreadCount($userId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) 
                FROM notifications 
                WHERE user_id = ? 
                AND is_read = 0 
                AND (expires_at IS NULL OR expires_at > NOW())
            ");
            $stmt->execute([$userId]);
            
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error fetching unread count: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Mark notification as read
     */
    public function markAsRead($notificationId, $userId = null) {
        try {
            $sql = "UPDATE notifications SET is_read = 1 WHERE id = ?";
            $params = [$notificationId];
            
            if ($userId !== null) {
                $sql .= " AND user_id = ?";
                $params[] = $userId;
            }
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Error marking notification as read: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mark all notifications as read
     */
    public function markAllAsRead($userId) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE notifications 
                SET is_read = 1 
                WHERE user_id = ? 
                AND is_read = 0
            ");
            return $stmt->execute([$userId]);
        } catch (PDOException $e) {
            error_log("Error marking all notifications as read: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete notification
     */
    public function deleteNotification($notificationId, $userId = null) {
        try {
            $sql = "DELETE FROM notifications WHERE id = ?";
            $params = [$notificationId];
            
            if ($userId !== null) {
                $sql .= " AND user_id = ?";
                $params[] = $userId;
            }
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Error deleting notification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Clean up expired notifications
     */
    public function cleanupExpiredNotifications() {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM notifications WHERE expires_at < NOW()");
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error cleaning up expired notifications: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get notification types with their Bootstrap classes
     */
    public static function getTypeClasses() {
        return [
            'info' => 'primary',
            'success' => 'success',
            'warning' => 'warning',
            'danger' => 'danger',
            'primary' => 'primary'
        ];
    }
    
    /**
     * Get icon for notification type
     */
    public static function getTypeIcon($type) {
        $icons = [
            'info' => 'fas fa-info-circle',
            'success' => 'fas fa-check-circle',
            'warning' => 'fas fa-exclamation-triangle',
            'danger' => 'fas fa-exclamation-circle',
            'primary' => 'fas fa-bell'
        ];
        
        return $icons[$type] ?? 'fas fa-bell';
    }
}

// Initialize notification system
function initNotificationSystem() {
    global $pdo;
    return new NotificationSystem($pdo);
}

// Helper function to display notification badge in navbar
function getNotificationBadge($userId) {
    global $pdo;
    
    try {
        $notificationSystem = new NotificationSystem($pdo);
        $unreadCount = $notificationSystem->getUnreadCount($userId);
        
        if ($unreadCount > 0) {
            return '<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">' . $unreadCount . '</span>';
        }
    } catch (Exception $e) {
        error_log("Error getting notification badge: " . $e->getMessage());
    }
    
    return '';
}
?>