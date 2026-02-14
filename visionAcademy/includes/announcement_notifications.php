<?php
/**
 * Announcement Notification Helper
 * Handles creating notifications for announcements based on target role
 */

/**
 * Create notifications for announcement based on target role
 * @param PDO $pdo Database connection
 * @param int $announcement_id Announcement ID
 * @param string $target_role Target role (all, student, teacher, parent, admin, record_officer, public)
 * @param string $title Announcement title
 * @param string $content Announcement content
 * @param int $author_id Author user ID
 * @return int Number of notifications created
 */
function createAnnouncementNotifications($pdo, $announcement_id, $target_role, $title, $content, $author_id) {
    try {
        $notificationCount = 0;
        
        // Determine which users should receive the notification
        $userQuery = "";
        
        if ($target_role === 'public') {
            // Public announcements don't send notifications (displayed on home page)
            return 0;
        } elseif ($target_role === 'all') {
            // Send to all active users except the author
            $userQuery = "SELECT id FROM users WHERE status = 'active' AND id != ? AND role IN ('student', 'teacher', 'parent', 'director', 'admin', 'record_officer')";
        } elseif ($target_role === 'admin') {
            // Send to all active admins
            $userQuery = "SELECT id FROM users WHERE status = 'active' AND role = 'admin'";
        } elseif ($target_role === 'record_officer') {
            // Send to all active record officers
            $userQuery = "SELECT id FROM users WHERE status = 'active' AND role = 'record_officer'";
        } elseif ($target_role === 'student') {
            // Send to all active students
            $userQuery = "SELECT id FROM users WHERE status = 'active' AND role = 'student'";
        } elseif ($target_role === 'teacher') {
            // Send to all active teachers
            $userQuery = "SELECT id FROM users WHERE status = 'active' AND role = 'teacher'";
        } elseif ($target_role === 'parent') {
            // Send to all active parents
            $userQuery = "SELECT id FROM users WHERE status = 'active' AND role = 'parent'";
        }
        
        if (!empty($userQuery)) {
            $stmt = $pdo->prepare($userQuery);
            
            if ($target_role === 'all') {
                $stmt->execute([$author_id]);
            } else {
                $stmt->execute();
            }
            
            $users = $stmt->fetchAll();
            
            // Create notification for each user
            $notificationStmt = $pdo->prepare("
                INSERT INTO notifications (user_id, title, message, type, priority, related_url, created_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            
            foreach ($users as $user) {
                $notificationStmt->execute([
                    $user['id'],
                    $title,
                    substr($content, 0, 200), // Truncate content to 200 chars for notification
                    'announcement',
                    'normal',
                    'director/manage_announcements.php'
                ]);
                $notificationCount++;
            }
        }
        
        return $notificationCount;
        
    } catch (Exception $e) {
        error_log("Error creating announcement notifications: " . $e->getMessage());
        return 0;
    }
}

/**
 * Delete notifications for a specific announcement
 * @param PDO $pdo Database connection
 * @param int $announcement_id Announcement ID
 * @return bool Success status
 */
function deleteAnnouncementNotifications($pdo, $announcement_id) {
    try {
        $stmt = $pdo->prepare("
            DELETE FROM notifications 
            WHERE related_url LIKE ? AND type = 'announcement'
        ");
        $stmt->execute(['%announcement_id=' . $announcement_id . '%']);
        return true;
    } catch (Exception $e) {
        error_log("Error deleting announcement notifications: " . $e->getMessage());
        return false;
    }
}

/**
 * Get announcement notifications for a specific user
 * @param PDO $pdo Database connection
 * @param int $user_id User ID
 * @param int $limit Number of notifications to fetch
 * @return array Array of notifications
 */
function getAnnouncementNotifications($pdo, $user_id, $limit = 10) {
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM notifications 
            WHERE user_id = ? AND type = 'announcement'
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error fetching announcement notifications: " . $e->getMessage());
        return [];
    }
}
?>
