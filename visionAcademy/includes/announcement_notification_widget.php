<?php
/**
 * Announcement Notification Widget
 * Display recent announcement notifications for users
 */

require_once __DIR__ . '/announcement_notifications.php';

// Get recent announcement notifications for current user
$announcementNotifications = [];
if (isset($_SESSION['user_id'])) {
    $announcementNotifications = getAnnouncementNotifications($pdo, $_SESSION['user_id'], 5);
}
?>

<div class="announcement-notifications-widget">
    <style>
        .announcement-notifications-widget {
            margin-bottom: 20px;
        }
        
        .announcement-notification-item {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .announcement-notification-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .announcement-notification-item.unread {
            border-left: 4px solid #ffc107;
        }
        
        .announcement-notification-title {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 0.95rem;
        }
        
        .announcement-notification-content {
            font-size: 0.85rem;
            opacity: 0.95;
            margin-bottom: 8px;
            line-height: 1.4;
        }
        
        .announcement-notification-time {
            font-size: 0.75rem;
            opacity: 0.8;
        }
        
        .announcement-notification-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            margin-right: 5px;
        }
        
        .announcement-notifications-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .announcement-notifications-header h5 {
            margin: 0;
            font-weight: 600;
            color: #333;
        }
        
        .announcement-notifications-count {
            background: #667eea;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .announcement-notifications-empty {
            text-align: center;
            padding: 20px;
            color: #999;
        }
        
        .announcement-notifications-empty i {
            font-size: 2rem;
            margin-bottom: 10px;
            opacity: 0.5;
        }
    </style>
    
    <div class="announcement-notifications-header">
        <h5><i class="fas fa-bullhorn me-2"></i>Recent Announcements</h5>
        <span class="announcement-notifications-count"><?php echo count($announcementNotifications); ?></span>
    </div>
    
    <?php if (!empty($announcementNotifications)): ?>
        <?php foreach ($announcementNotifications as $notification): ?>
            <div class="announcement-notification-item <?php echo !$notification['is_read'] ? 'unread' : ''; ?>">
                <div class="announcement-notification-title">
                    <i class="fas fa-star me-1"></i><?php echo htmlspecialchars($notification['title']); ?>
                </div>
                <div class="announcement-notification-content">
                    <?php echo htmlspecialchars($notification['message']); ?>
                </div>
                <div class="announcement-notification-time">
                    <i class="fas fa-clock me-1"></i><?php echo date('M j, Y g:i A', strtotime($notification['created_at'])); ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="announcement-notifications-empty">
            <div><i class="fas fa-inbox"></i></div>
            <p>No announcements yet</p>
        </div>
    <?php endif; ?>
</div>
