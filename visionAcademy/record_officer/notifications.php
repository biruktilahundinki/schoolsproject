<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has record officer role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_RECORD_OFFICER);

// Set page title
$pageTitle = "Manage Notifications";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$notifications = [];
$unreadCount = 0;
$successMessage = '';
$errorMessage = '';
$filter = $_GET['filter'] ?? 'all';
$category = $_GET['category'] ?? 'all';
$allStudents = [];
$allTeachers = [];
$allParents = [];

try {
    // Fetch all active students for notification sending
    $stmt = $pdo->prepare("SELECT u.id, u.first_name, u.last_name FROM users u 
                          JOIN students s ON u.id = s.user_id 
                          WHERE u.status = 'active' ORDER BY u.first_name, u.last_name");
    $stmt->execute();
    $allStudents = $stmt->fetchAll();
    
    // Fetch all active teachers for notification sending
    $stmt = $pdo->prepare("SELECT u.id, u.first_name, u.last_name FROM users u 
                          JOIN teachers t ON u.id = t.user_id 
                          WHERE u.status = 'active' ORDER BY u.first_name, u.last_name");
    $stmt->execute();
    $allTeachers = $stmt->fetchAll();
    
    // Fetch all active parents for notification sending
    $stmt = $pdo->prepare("SELECT u.id, u.first_name, u.last_name FROM users u 
                          WHERE u.role = 'parent' AND u.status = 'active' 
                          ORDER BY u.first_name, u.last_name");
    $stmt->execute();
    $allParents = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error fetching users: " . $e->getMessage());
}

// Handle notification actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mark_all_read'])) {
        try {
            $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0");
            $stmt->execute([$_SESSION['user_id']]);
            $successMessage = "All notifications marked as read!";
        } catch (PDOException $e) {
            error_log("Error marking notifications as read: " . $e->getMessage());
            $errorMessage = "Failed to mark notifications as read.";
        }
    } elseif (isset($_POST['delete_all_read'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM notifications WHERE user_id = ? AND is_read = 1");
            $stmt->execute([$_SESSION['user_id']]);
            $successMessage = "All read notifications deleted!";
        } catch (PDOException $e) {
            error_log("Error deleting read notifications: " . $e->getMessage());
            $errorMessage = "Failed to delete read notifications.";
        }
    } elseif (isset($_POST['send_notification'])) {
        $title = $_POST['title'] ?? '';
        $message = $_POST['message'] ?? '';
        $type = $_POST['type'] ?? 'info';
        $priority = $_POST['priority'] ?? 'normal';
        $recipientType = $_POST['recipient_type'] ?? 'students';
        
        if (empty($title) || empty($message)) {
            $errorMessage = "Title and message are required.";
        } else {
            try {
                $userIds = [];
                
                if ($recipientType === 'students') {
                    foreach ($allStudents as $student) {
                        $userIds[] = $student['id'];
                    }
                } elseif ($recipientType === 'teachers') {
                    foreach ($allTeachers as $teacher) {
                        $userIds[] = $teacher['id'];
                    }
                } elseif ($recipientType === 'parents') {
                    foreach ($allParents as $parent) {
                        $userIds[] = $parent['id'];
                    }
                } elseif ($recipientType === 'all') {
                    foreach ($allStudents as $student) {
                        $userIds[] = $student['id'];
                    }
                    foreach ($allTeachers as $teacher) {
                        $userIds[] = $teacher['id'];
                    }
                    foreach ($allParents as $parent) {
                        $userIds[] = $parent['id'];
                    }
                } elseif ($recipientType === 'specific') {
                    $specificUsers = $_POST['specific_users'] ?? [];
                    $userIds = array_map('intval', $specificUsers);
                }
                
                $insertCount = 0;
                $stmt = $pdo->prepare("
                    INSERT INTO notifications (user_id, title, message, type, priority, created_at, expires_at)
                    VALUES (?, ?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY))
                ");
                
                foreach ($userIds as $userId) {
                    if ($stmt->execute([$userId, $title, $message, $type, $priority])) {
                        $insertCount++;
                    }
                }
                
                $successMessage = "Notification sent to $insertCount recipient(s) successfully!";
            } catch (PDOException $e) {
                error_log("Error sending notification: " . $e->getMessage());
                $errorMessage = "Failed to send notification.";
            }
        }
    } elseif (isset($_POST['notification_id'])) {
        $notificationId = $_POST['notification_id'];
        
        if (isset($_POST['mark_read'])) {
            try {
                $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
                $stmt->execute([$notificationId, $_SESSION['user_id']]);
                $successMessage = "Notification marked as read!";
            } catch (PDOException $e) {
                error_log("Error marking notification as read: " . $e->getMessage());
                $errorMessage = "Failed to mark notification as read.";
            }
        } elseif (isset($_POST['delete'])) {
            try {
                $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
                $stmt->execute([$notificationId, $_SESSION['user_id']]);
                $successMessage = "Notification deleted!";
            } catch (PDOException $e) {
                error_log("Error deleting notification: " . $e->getMessage());
                $errorMessage = "Failed to delete notification.";
            }
        }
    }
}

// Fetch notifications based on filter
try {
    $query = "SELECT * FROM notifications WHERE user_id = ?";
    $params = [$_SESSION['user_id']];
    
    switch ($filter) {
        case 'unread':
            $query .= " AND is_read = 0";
            break;
        case 'read':
            $query .= " AND is_read = 1";
            break;
        case 'important':
            $query .= " AND priority = 'high'";
            break;
    }
    
    if ($category !== 'all') {
        $query .= " AND type = ?";
        $params[] = $category;
    }
    
    $query .= " ORDER BY created_at DESC, priority DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $notifications = $stmt->fetchAll();
    
    // Get unread count
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $unreadCount = $stmt->fetch()['count'];
    
} catch (PDOException $e) {
    error_log("Error fetching notifications: " . $e->getMessage());
    $errorMessage = "Failed to load notifications.";
}

// Function to get notification icon
function getNotificationIcon($type, $priority = 'normal') {
    $icons = [
        'info' => 'fas fa-info-circle text-info',
        'success' => 'fas fa-check-circle text-success',
        'warning' => 'fas fa-exclamation-triangle text-warning',
        'danger' => 'fas fa-exclamation-circle text-danger',
        'primary' => 'fas fa-bell text-primary'
    ];
    
    return $icons[$type] ?? 'fas fa-bell text-primary';
}

// Function to get priority badge class
function getPriorityBadge($priority) {
    switch ($priority) {
        case 'urgent': return 'danger';
        case 'important': return 'warning';
        default: return 'secondary';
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
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .notification-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }
        
        .notification-item.unread {
            border-left-color: var(--primary-color);
            background-color: #f0f8ff;
        }
        
        .notification-item.important {
            border-left-color: var(--danger-color);
            background-color: #fff5f5;
        }
        
        .notification-icon {
            font-size: 1.5rem;
            width: 50px;
            text-align: center;
        }
        
        .notification-content {
            flex: 1;
        }
        
        .notification-actions {
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .notification-item:hover .notification-actions {
            opacity: 1;
        }
        
        .send-notification-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
        }
        
        .filter-buttons .btn {
            border-radius: 20px;
            margin: 2px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--secondary-color);
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-top: 3px solid var(--primary-color);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
            color: var(--primary-color);
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .user-select-list {
            max-height: 250px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            margin-top: 10px;
        }
        
        .user-select-item {
            padding: 8px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .user-select-item:last-child {
            border-bottom: none;
        }
        
        .bulk-actions {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .notification-actions {
                opacity: 1;
                margin-top: 10px;
            }
            
            .notification-item {
                padding: 12px;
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
                <h2 class="h3 mb-4"><i class="fas fa-bell me-2"></i>Notification Management</h2>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $successMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $errorMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="notifications-container">
            <div class="notifications-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-0"><i class="fas fa-envelope me-2"></i>Send & Manage Notifications</h4>
                        <p class="mb-0">Send notifications to students, teachers, and parents</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <span class="badge bg-light text-dark fs-6">
                            <i class="fas fa-bell me-1"></i>
                            <?php echo $unreadCount; ?> Unread
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-4">
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo count($allStudents); ?></div>
                            <div class="stats-label">Total Students</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo count($allTeachers); ?></div>
                            <div class="stats-label">Total Teachers</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo count($allParents); ?></div>
                            <div class="stats-label">Total Parents</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo $unreadCount; ?></div>
                            <div class="stats-label">Your Unread Notifications</div>
                        </div>
                    </div>
                </div>

                <!-- Send Notification Form -->
                <div class="send-notification-card">
                    <h5 class="mb-3"><i class="fas fa-paper-plane me-2"></i>Send New Notification</h5>
                    <form method="POST" action="notifications.php">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="title" class="form-label">Notification Title</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter notification title" required>
                            </div>
                            <div class="col-md-3">
                                <label for="type" class="form-label">Type</label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="info">Information</option>
                                    <option value="success">Success</option>
                                    <option value="warning">Warning</option>
                                    <option value="danger">Important</option>
                                    <option value="primary">Primary</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="priority" class="form-label">Priority</label>
                                <select class="form-select" id="priority" name="priority">
                                    <option value="normal">Normal</option>
                                    <option value="important">Important</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label for="recipient_type" class="form-label">Send To</label>
                                <select class="form-select" id="recipient_type" name="recipient_type" required onchange="toggleUserSelection()">
                                    <option value="students">All Students</option>
                                    <option value="teachers">All Teachers</option>
                                    <option value="parents">All Parents</option>
                                    <option value="all">All Recipients</option>
                                    <option value="specific">Specific Users</option>
                                </select>
                                
                                <div id="userSelection" style="display: none;">
                                    <label class="form-label mt-3">Select Recipients:</label>
                                    <div class="user-select-list">
                                        <h6 class="text-muted small mb-2">Students</h6>
                                        <?php foreach ($allStudents as $student): ?>
                                            <div class="user-select-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="specific_users[]" value="<?php echo $student['id']; ?>" id="user_<?php echo $student['id']; ?>">
                                                    <label class="form-check-label" for="user_<?php echo $student['id']; ?>">
                                                        <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        
                                        <hr class="my-2">
                                        <h6 class="text-muted small mb-2">Teachers</h6>
                                        <?php foreach ($allTeachers as $teacher): ?>
                                            <div class="user-select-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="specific_users[]" value="<?php echo $teacher['id']; ?>" id="user_<?php echo $teacher['id']; ?>">
                                                    <label class="form-check-label" for="user_<?php echo $teacher['id']; ?>">
                                                        <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        
                                        <hr class="my-2">
                                        <h6 class="text-muted small mb-2">Parents</h6>
                                        <?php foreach ($allParents as $parent): ?>
                                            <div class="user-select-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="specific_users[]" value="<?php echo $parent['id']; ?>" id="user_<?php echo $parent['id']; ?>">
                                                    <label class="form-check-label" for="user_<?php echo $parent['id']; ?>">
                                                        <?php echo htmlspecialchars($parent['first_name'] . ' ' . $parent['last_name']); ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="4" placeholder="Enter your notification message" required></textarea>
                                <div class="form-text text-end" id="charCount">0 characters</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="send_notification" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-1"></i> Send Notification
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Filter Buttons -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="mb-3">Your Notifications</h5>
                        <div class="filter-buttons">
                            <a href="?filter=all&category=all" class="btn btn-sm <?php echo $filter === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">
                                <i class="fas fa-list me-1"></i> All
                            </a>
                            <a href="?filter=unread&category=all" class="btn btn-sm <?php echo $filter === 'unread' ? 'btn-warning' : 'btn-outline-warning'; ?>">
                                <i class="fas fa-envelope me-1"></i> Unread
                                <?php if ($unreadCount > 0): ?>
                                <span class="badge bg-danger"><?php echo $unreadCount; ?></span>
                                <?php endif; ?>
                            </a>
                            <a href="?filter=read&category=all" class="btn btn-sm <?php echo $filter === 'read' ? 'btn-success' : 'btn-outline-success'; ?>">
                                <i class="fas fa-envelope-open me-1"></i> Read
                            </a>
                            <a href="?filter=important&category=all" class="btn btn-sm <?php echo $filter === 'important' ? 'btn-danger' : 'btn-outline-danger'; ?>">
                                <i class="fas fa-exclamation-triangle me-1"></i> Important
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Bulk Actions -->
                <?php if (!empty($notifications)): ?>
                <div class="bulk-actions">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <strong>Bulk Actions:</strong>
                        </div>
                        <div class="col-md-4 text-end">
                            <form method="POST" class="d-inline">
                                <button type="submit" name="mark_all_read" class="btn btn-success btn-sm">
                                    <i class="fas fa-check-double me-1"></i> Mark All as Read
                                </button>
                            </form>
                            <form method="POST" class="d-inline ms-1">
                                <button type="submit" name="delete_all_read" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Are you sure you want to delete all read notifications?')">
                                    <i class="fas fa-trash me-1"></i> Delete Read
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Notifications List -->
                <?php if (!empty($notifications)): ?>
                    <div class="notifications-list">
                        <?php foreach ($notifications as $notification): ?>
                            <?php
                            $itemClass = 'notification-item';
                            if (!$notification['is_read']) {
                                $itemClass .= ' unread';
                            }
                            if ($notification['priority'] === 'urgent') {
                                $itemClass .= ' important';
                            }
                            ?>
                            
                            <div class="<?php echo $itemClass; ?>">
                                <div class="d-flex align-items-start">
                                    <!-- Notification Icon -->
                                    <div class="notification-icon me-3">
                                        <i class="<?php echo getNotificationIcon($notification['type']); ?>"></i>
                                    </div>
                                    
                                    <!-- Notification Content -->
                                    <div class="notification-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-0"><?php echo htmlspecialchars($notification['title']); ?></h6>
                                            <div>
                                                <span class="badge bg-<?php echo getPriorityBadge($notification['priority']); ?> me-1">
                                                    <?php echo ucfirst($notification['priority']); ?>
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <p class="mb-2"><?php echo htmlspecialchars($notification['message']); ?></p>
                                        
                                        <div class="notification-time">
                                            <i class="fas fa-clock me-1"></i>
                                            <?php echo formatNotificationTime($notification['created_at']); ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Notification Actions -->
                                    <div class="notification-actions ms-3">
                                        <?php if (!$notification['is_read']): ?>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                                <button type="submit" name="mark_read" class="btn btn-success btn-sm" title="Mark as Read">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <form method="POST" class="d-inline ms-1">
                                            <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                            <button type="submit" name="delete" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Are you sure you want to delete this notification?')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <i class="fas fa-bell-slash"></i>
                        <h4>No Notifications</h4>
                        <p>
                            <?php if ($filter === 'all'): ?>
                                You're all caught up! There are no notifications at the moment.
                            <?php else: ?>
                                No <?php echo $filter; ?> notifications found.
                                <a href="?filter=all&category=all" class="btn btn-sm btn-outline-primary ms-2">View All Notifications</a>
                            <?php endif; ?>
                        </p>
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
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
            
            // Character counter for message textarea
            const messageTextarea = document.getElementById('message');
            const charCount = document.getElementById('charCount');
            
            if (messageTextarea && charCount) {
                messageTextarea.addEventListener('input', function() {
                    charCount.textContent = this.value.length + ' characters';
                });
            }
        });
        
        function toggleUserSelection() {
            const recipientType = document.getElementById('recipient_type');
            const userSelection = document.getElementById('userSelection');
            
            if (recipientType && userSelection) {
                userSelection.style.display = recipientType.value === 'specific' ? 'block' : 'none';
            }
        }
    </script>
</body>
</html>
