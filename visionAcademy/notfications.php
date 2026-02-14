<?php
session_start();
require_once 'config/db.php';
require_once 'config/constants.php';
require_once 'config/security.php';
require_once 'includes/notifications.php';

// Check if user is logged in
redirectIfNotLoggedIn();

// Set page title
$pageTitle = "Notifications";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize notification system
$notificationSystem = new NotificationSystem($pdo);

// Handle actions
$action = $_GET['action'] ?? '';
$notificationId = $_GET['id'] ?? 0;

if ($action && $notificationId) {
    switch ($action) {
        case 'read':
            $notificationSystem->markAsRead($notificationId, $_SESSION['user_id']);
            $_SESSION['message'] = "Notification marked as read.";
            $_SESSION['message_type'] = "success";
            break;
            
        case 'delete':
            $notificationSystem->deleteNotification($notificationId, $_SESSION['user_id']);
            $_SESSION['message'] = "Notification deleted.";
            $_SESSION['message_type'] = "success";
            break;
            
        case 'read-all':
            $notificationSystem->markAllAsRead($_SESSION['user_id']);
            $_SESSION['message'] = "All notifications marked as read.";
            $_SESSION['message_type'] = "success";
            break;
    }
    
    // Redirect to avoid form resubmission
    header("Location: notifications.php");
    exit();
}

// Get user notifications
$notifications = $notificationSystem->getUserNotifications($_SESSION['user_id'], 0, false);
$unreadNotifications = $notificationSystem->getUserNotifications($_SESSION['user_id'], 0, true);
$unreadCount = count($unreadNotifications);

// Get notification types
$typeClasses = NotificationSystem::getTypeClasses();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' | ' . APP_NAME; ?></title>
    
    <!-- Bootstrap CSS from CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Styles -->
    <style>
        .notification-item {
            border-left: 4px solid;
            transition: all 0.3s;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        
        .notification-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .notification-item.unread {
            background-color: #f8f9fa;
            border-left-width: 6px;
        }
        
        .notification-icon {
            font-size: 1.5rem;
            margin-right: 15px;
        }
        
        .notification-time {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .notification-actions {
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .notification-item:hover .notification-actions {
            opacity: 1;
        }
        
        .badge-notification {
            font-size: 0.7rem;
            padding: 0.35em 0.65em;
        }
        
        @media (max-width: 768px) {
            .notification-actions {
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">Notifications</h2>
                    <div>
                        <?php if ($unreadCount > 0): ?>
                            <a href="notifications.php?action=read-all" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-check-double me-1"></i> Mark All as Read
                            </a>
                        <?php endif; ?>
                        <span class="badge bg-primary rounded-pill"><?php echo count($notifications); ?> total</span>
                        <?php if ($unreadCount > 0): ?>
                            <span class="badge bg-danger rounded-pill"><?php echo $unreadCount; ?> unread</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Notification Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="btn-group" role="group">
                            <a href="notifications.php" class="btn btn-outline-primary">All Notifications</a>
                            <a href="notifications.php?filter=unread" class="btn btn-outline-primary">Unread Only</a>
                        </div>
                    </div>
                </div>

                <!-- Notifications List -->
                <div class="card">
                    <div class="card-body">
                        <?php if (!empty($notifications)): ?>
                            <div class="list-group">
                                <?php foreach ($notifications as $notification): 
                                    $isUnread = !$notification['is_read'];
                                    $typeClass = $typeClasses[$notification['type']] ?? 'primary';
                                    $icon = NotificationSystem::getTypeIcon($notification['type']);
                                    $timeAgo = getTimeAgo($notification['created_at']);
                                ?>
                                    <div class="list-group-item notification-item p-3 border-left-<?php echo $typeClass; ?> <?php echo $isUnread ? 'unread' : ''; ?>">
                                        <div class="d-flex align-items-start">
                                            <div class="notification-icon text-<?php echo $typeClass; ?>">
                                                <i class="<?php echo $icon; ?>"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($notification['title']); ?></h6>
                                                    <small class="notification-time"><?php echo $timeAgo; ?></small>
                                                </div>
                                                <p class="mb-1"><?php echo htmlspecialchars($notification['message']); ?></p>
                                                <?php if (!empty($notification['related_url'])): ?>
                                                    <a href="<?php echo htmlspecialchars($notification['related_url']); ?>" class="btn btn-sm btn-outline-<?php echo $typeClass; ?> mt-2">
                                                        View Details
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                            <div class="notification-actions ms-3">
                                                <?php if ($isUnread): ?>
                                                    <a href="notifications.php?action=read&id=<?php echo $notification['id']; ?>" 
                                                       class="btn btn-sm btn-outline-success" title="Mark as read">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <a href="notifications.php?action=delete&id=<?php echo $notification['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger" title="Delete"
                                                   onclick="return confirm('Are you sure you want to delete this notification?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                                <h5>No notifications yet</h5>
                                <p class="text-muted">You'll see important updates here when they become available.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Pagination would go here if implemented -->
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Auto-refresh notification count every minute
        setInterval(function() {
            fetch('includes/notifications_ajax.php?action=unread_count')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const badge = document.querySelector('.navbar .fa-bell').parentElement.querySelector('.badge');
                        if (data.count > 0) {
                            if (badge) {
                                badge.textContent = data.count;
                            } else {
                                const newBadge = document.createElement('span');
                                newBadge.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger';
                                newBadge.textContent = data.count;
                                document.querySelector('.navbar .fa-bell').parentElement.appendChild(newBadge);
                            }
                        } else if (badge) {
                            badge.remove();
                        }
                    }
                })
                .catch(error => console.error('Error fetching notification count:', error));
        }, 60000);
    </script>
</body>
</html>

<?php
// Helper function to display time ago
function getTimeAgo($timestamp) {
    $time = strtotime($timestamp);
    $timeDiff = time() - $time;
    
    if ($timeDiff < 60) {
        return 'Just now';
    } elseif ($timeDiff < 3600) {
        $minutes = floor($timeDiff / 60);
        return $minutes . ' min ago';
    } elseif ($timeDiff < 86400) {
        $hours = floor($timeDiff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($timeDiff < 2592000) {
        $days = floor($timeDiff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M j, Y', $time);
    }
}
?>