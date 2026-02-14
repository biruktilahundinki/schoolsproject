<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has student role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

// Set page title
$pageTitle = "Notifications";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get notifications
$notifications = [];
$unreadCount = 0;
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

try {
    // Build query based on filter
    $query = "SELECT * FROM notifications WHERE user_id = ?";
    $params = [$_SESSION['user_id']];
    
    if ($filter === 'unread') {
        $query .= " AND is_read = 0";
    } elseif ($filter === 'read') {
        $query .= " AND is_read = 1";
    }
    
    $query .= " ORDER BY created_at DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $notifications = $stmt->fetchAll();
    
    // Count unread notifications
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $unreadCount = $stmt->fetch()['count'];
    
    // Mark all notifications as read when viewing the page
    if (!empty($notifications) && $filter !== 'unread') {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$_SESSION['user_id']]);
        
        // Update session unread count
        $_SESSION['unread_notifications'] = 0;
    }
    
} catch (PDOException $e) {
    error_log("Error fetching notifications: " . $e->getMessage());
    $_SESSION['message'] = "Error loading notifications. Please try again later.";
    $_SESSION['message_type'] = "danger";
}

// Handle notification actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear_all'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM notifications WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $_SESSION['message'] = "All notifications cleared successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php");
            exit();
        } catch (PDOException $e) {
            error_log("Error clearing notifications: " . $e->getMessage());
            $_SESSION['message'] = "Error clearing notifications. Please try again later.";
            $_SESSION['message_type'] = "danger";
        }
    }
    
    if (isset($_POST['delete_notification'])) {
        $notificationId = $_POST['notification_id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
            $stmt->execute([$notificationId, $_SESSION['user_id']]);
            $_SESSION['message'] = "Notification deleted successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php");
            exit();
        } catch (PDOException $e) {
            error_log("Error deleting notification: " . $e->getMessage());
            $_SESSION['message'] = "Error deleting notification. Please try again later.";
            $_SESSION['message_type'] = "danger";
        }
    }
    
    if (isset($_POST['mark_as_read'])) {
        $notificationId = $_POST['notification_id'];
        try {
            $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
            $stmt->execute([$notificationId, $_SESSION['user_id']]);
            
            // Update unread count in session
            $_SESSION['unread_notifications'] = max(0, ($_SESSION['unread_notifications'] - 1));
            
            $_SESSION['message'] = "Notification marked as read!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php");
            exit();
        } catch (PDOException $e) {
            error_log("Error marking notification as read: " . $e->getMessage());
            $_SESSION['message'] = "Error updating notification. Please try again later.";
            $_SESSION['message_type'] = "danger";
        }
    }
}

// Function to get notification icon based on type
function getNotificationIcon($type) {
    switch ($type) {
        case 'success': return 'fas fa-check-circle';
        case 'warning': return 'fas fa-exclamation-triangle';
        case 'danger': return 'fas fa-exclamation-circle';
        case 'primary': return 'fas fa-info-circle';
        default: return 'fas fa-bell';
    }
}

// Function to format notification time
function formatNotificationTime($timestamp) {
    $now = new DateTime();
    $notificationTime = new DateTime($timestamp);
    $interval = $now->diff($notificationTime);
    
    if ($interval->y > 0) {
        return $interval->y . ' year' . ($interval->y > 1 ? 's' : '') . ' ago';
    } elseif ($interval->m > 0) {
        return $interval->m . ' month' . ($interval->m > 1 ? 's' : '') . ' ago';
    } elseif ($interval->d > 0) {
        return $interval->d . ' day' . ($interval->d > 1 ? 's' : '') . ' ago';
    } elseif ($interval->h > 0) {
        return $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
    } elseif ($interval->i > 0) {
        return $interval->i . ' minute' . ($interval->i > 1 ? 's' : '') . ' ago';
    } else {
        return 'Just now';
    }
}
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
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #0dcaf0;
        }
        
        .notifications-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .notifications-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .notification-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            transition: background-color 0.3s;
            position: relative;
        }
        
        .notification-item:last-child {
            border-bottom: none;
        }
        
        .notification-item:hover {
            background-color: #f8f9fa;
        }
        
        .notification-item.unread {
            background-color: #f0f8ff;
            border-left: 4px solid var(--primary-color);
        }
        
        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .notification-content {
            flex-grow: 1;
        }
        
        .notification-time {
            font-size: 0.8rem;
            color: var(--secondary-color);
            margin-top: 5px;
        }
        
        .notification-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .notification-item:hover .notification-actions {
            opacity: 1;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--secondary-color);
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .badge-unread {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.7rem;
        }
        
        .filter-buttons {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .notification-actions {
                opacity: 1;
                position: static;
                margin-top: 10px;
                text-align: right;
            }
            
            .notification-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .notification-icon {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h2 class="h3 mb-4">Notifications</h2>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $_SESSION['message_type'] === 'success' ? 'check' : 'info'; ?>-circle me-2"></i>
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>

        <div class="notifications-container">
            <div class="notifications-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><i class="fas fa-bell me-2"></i>My Notifications</h4>
                        <p class="mb-0">Stay updated with your academic activities</p>
                    </div>
                    <?php if ($unreadCount > 0): ?>
                        <span class="badge bg-warning badge-unread"><?php echo $unreadCount; ?> unread</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="p-4">
                <!-- Filter Buttons -->
                <div class="filter-buttons">
                    <div class="btn-group" role="group">
                        <a href="notifications.php" class="btn btn-outline-primary <?php echo $filter === 'all' ? 'active' : ''; ?>">All Notifications</a>
                        <a href="notifications.php?filter=unread" class="btn btn-outline-primary <?php echo $filter === 'unread' ? 'active' : ''; ?>">Unread Only</a>
                        <a href="notifications.php?filter=read" class="btn btn-outline-primary <?php echo $filter === 'read' ? 'active' : ''; ?>">Read Only</a>
                    </div>
                    
                    <?php if (!empty($notifications)): ?>
                    <form method="POST" class="d-inline float-end">
                        <button type="submit" name="clear_all" class="btn btn-outline-danger" 
                                onclick="return confirm('Are you sure you want to clear all notifications?')">
                            <i class="fas fa-trash me-1"></i> Clear All
                        </button>
                    </form>
                    <?php endif; ?>
                </div>

                <!-- Notifications List -->
                <?php if (!empty($notifications)): ?>
                    <div class="list-group">
                        <?php foreach ($notifications as $notification): ?>
                            <div class="notification-item d-flex align-items-start position-relative <?php echo !$notification['is_read'] ? 'unread' : ''; ?>">
                                <div class="notification-icon bg-<?php echo $notification['type']; ?> text-white">
                                    <i class="<?php echo getNotificationIcon($notification['type']); ?>"></i>
                                </div>
                                
                                <div class="notification-content">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($notification['title']); ?></h6>
                                    <p class="mb-1"><?php echo htmlspecialchars($notification['message']); ?></p>
                                    <div class="notification-time">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo formatNotificationTime($notification['created_at']); ?>
                                    </div>
                                    
                                    <?php if (!empty($notification['related_url'])): ?>
                                        <div class="mt-2">
                                            <a href="<?php echo htmlspecialchars($notification['related_url']); ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-external-link-alt me-1"></i> View Details
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="notification-actions">
                                    <?php if (!$notification['is_read']): ?>
                                        <form method="POST" class="d-inline me-1">
                                            <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                            <button type="submit" name="mark_as_read" class="btn btn-sm btn-outline-success"
                                                    title="Mark as read">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                        <button type="submit" name="delete_notification" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Delete this notification?')" title="Delete">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-bell-slash"></i>
                        <h5>No Notifications</h5>
                        <p>You don't have any notifications yet. Check back later for updates.</p>
                        <a href="../student/dashboard.php" class="btn btn-primary mt-3">
                            <i class="fas fa-tachometer-alt me-1"></i> Back to Dashboard
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
            
            // Mark notification as read when clicked
            document.querySelectorAll('.notification-item').forEach(function(item) {
                item.addEventListener('click', function(e) {
                    if (!e.target.closest('.notification-actions')) {
                        const form = this.querySelector('form[action="mark_as_read"]');
                        if (form) {
                            form.submit();
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>