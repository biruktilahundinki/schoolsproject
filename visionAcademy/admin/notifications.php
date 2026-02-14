<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER]);



// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get notifications by category
$notifications = [];
$unreadCount = 0;
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

try {
    // Build query based on filter and category
    $query = "SELECT n.*, u.first_name, u.last_name, u.role 
              FROM notifications n 
              LEFT JOIN users u ON n.user_id = u.id 
              WHERE 1=1";
    $params = [];
    
    if ($filter === 'unread') {
        $query .= " AND n.is_read = 0";
    } elseif ($filter === 'read') {
        $query .= " AND n.is_read = 1";
    }
    
    if ($category !== 'all') {
        $query .= " AND n.type = ?";
        $params[] = $category;
    }
    
    $query .= " ORDER BY n.created_at DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $notifications = $stmt->fetchAll();
    
    // Count unread notifications by category
    $categoryCounts = [
        'all' => 0,
        'info' => 0,
        'success' => 0,
        'warning' => 0,
        'danger' => 0,
        'primary' => 0
    ];
    
    $stmt = $pdo->prepare("SELECT type, COUNT(*) as count FROM notifications WHERE is_read = 0 GROUP BY type");
    $stmt->execute();
    $unreadByCategory = $stmt->fetchAll();
    
    foreach ($unreadByCategory as $row) {
        $categoryCounts[$row['type']] = $row['count'];
        $categoryCounts['all'] += $row['count'];
    }
    
    $unreadCount = $categoryCounts['all'];
    
    // Handle mark all as read
    if (isset($_POST['mark_all_read']) && !empty($notifications)) {
        $markQuery = "UPDATE notifications SET is_read = 1 WHERE is_read = 0";
        if ($category !== 'all') {
            $markQuery .= " AND type = ?";
            $stmt = $pdo->prepare($markQuery);
            $stmt->execute([$category]);
        } else {
            $stmt = $pdo->prepare($markQuery);
            $stmt->execute();
        }
        
        $_SESSION['message'] = "All notifications marked as read!";
        $_SESSION['message_type'] = "success";
        header("Location: notifications.php?filter=$filter&category=$category");
        exit();
    }
    
    // Handle notification actions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['clear_all'])) {
            $clearQuery = "DELETE FROM notifications";
            if ($category !== 'all') {
                $clearQuery .= " WHERE type = ?";
                $stmt = $pdo->prepare($clearQuery);
                $stmt->execute([$category]);
            } else {
                $stmt = $pdo->prepare($clearQuery);
                $stmt->execute();
            }
            
            $_SESSION['message'] = "All notifications cleared successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php?filter=$filter&category=$category");
            exit();
        }
        
        if (isset($_POST['delete_notification'])) {
            $notificationId = $_POST['notification_id'];
            $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ?");
            $stmt->execute([$notificationId]);
            $_SESSION['message'] = "Notification deleted successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php?filter=$filter&category=$category");
            exit();
        }
        
        if (isset($_POST['mark_as_read'])) {
            $notificationId = $_POST['notification_id'];
            $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
            $stmt->execute([$notificationId]);
            
            $_SESSION['message'] = "Notification marked as read!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php?filter=$filter&category=$category");
            exit();
        }
        
        if (isset($_POST['send_notification'])) {
            $title = $_POST['title'];
            $message = $_POST['message'];
            $type = $_POST['type'];
            $recipientType = $_POST['recipient_type'];
            $priority = $_POST['priority'] ?? 'normal';
            
            // Determine recipient user IDs based on selection
            $userIds = [];
            
            if ($recipientType === 'all') {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE status = 'active'");
                $stmt->execute();
                $users = $stmt->fetchAll();
                foreach ($users as $user) {
                    $userIds[] = $user['id'];
                }
            } elseif ($recipientType === 'students') {
                $stmt = $pdo->prepare("SELECT u.id FROM users u JOIN students s ON u.id = s.user_id WHERE u.status = 'active'");
                $stmt->execute();
                $users = $stmt->fetchAll();
                foreach ($users as $user) {
                    $userIds[] = $user['id'];
                }
            } elseif ($recipientType === 'teachers') {
                $stmt = $pdo->prepare("SELECT u.id FROM users u JOIN teachers t ON u.id = t.user_id WHERE u.status = 'active'");
                $stmt->execute();
                $users = $stmt->fetchAll();
                foreach ($users as $user) {
                    $userIds[] = $user['id'];
                }
            } elseif ($recipientType === 'staff') {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE role IN ('admin', 'director', 'record_officer') AND status = 'active'");
                $stmt->execute();
                $users = $stmt->fetchAll();
                foreach ($users as $user) {
                    $userIds[] = $user['id'];
                }
            } elseif ($recipientType === 'specific') {
                $specificUsers = $_POST['specific_users'] ?? [];
                $userIds = array_map('intval', $specificUsers);
            }
            
            // Insert notification for each user
            $insertCount = 0;
            foreach ($userIds as $userId) {
                $stmt = $pdo->prepare("
                    INSERT INTO notifications (user_id, title, message, type, priority, created_at, expires_at)
                    VALUES (?, ?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY))
                ");
                $result = $stmt->execute([$userId, $title, $message, $type, $priority]);
                if ($result) {
                    $insertCount++;
                }
            }
            
            $_SESSION['message'] = "Notification sent to $insertCount users successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php?filter=$filter&category=$category");
            exit();
        }
    }
    
    // Get users for specific recipient selection
    $allUsers = [];
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, role FROM users WHERE status = 'active' ORDER BY role, first_name, last_name");
    $stmt->execute();
    $allUsers = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error in admin notifications: " . $e->getMessage());
    $_SESSION['message'] = "Error processing request. Please try again later.";
    $_SESSION['message_type'] = "danger";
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

// Function to get category display name
function getCategoryDisplayName($type) {
    switch ($type) {
        case 'info': return 'Information';
        case 'success': return 'Success';
        case 'warning': return 'Warnings';
        case 'danger': return 'Important';
        case 'primary': return 'Primary';
        default: return 'All Types';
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

// Function to get priority badge class
function getPriorityBadgeClass($priority) {
    switch ($priority) {
        case 'urgent': return 'danger';
        case 'important': return 'warning';
        default: return 'secondary';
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
        
        .send-notification-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .category-pill {
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .category-pill:hover {
            transform: translateY(-2px);
        }
        
        .category-pill.active {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .user-select-list {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            margin-top: 10px;
        }
        
        .user-select-item {
            padding: 5px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .user-select-item:last-child {
            border-bottom: none;
        }
        
        .stats-card {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .stats-number {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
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
                        <h4 class="mb-0"><i class="fas fa-bell me-2"></i>System Notifications</h4>
                        <p class="mb-0">Manage and send notifications to users - Categorized View</p>
                    </div>
                    <?php if ($unreadCount > 0): ?>
                        <span class="badge bg-warning badge-unread"><?php echo $unreadCount; ?> unread</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="p-4">
                <!-- Category Statistics -->
                <div class="row mb-4">
                    <div class="col-md-2">
                        <div class="stats-card">
                            <div class="stats-number text-primary"><?php echo $categoryCounts['all']; ?></div>
                            <div class="stats-label">Total Unread</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stats-card">
                            <div class="stats-number text-info"><?php echo $categoryCounts['info']; ?></div>
                            <div class="stats-label">Information</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stats-card">
                            <div class="stats-number text-success"><?php echo $categoryCounts['success']; ?></div>
                            <div class="stats-label">Success</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stats-card">
                            <div class="stats-number text-warning"><?php echo $categoryCounts['warning']; ?></div>
                            <div class="stats-label">Warnings</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stats-card">
                            <div class="stats-number text-danger"><?php echo $categoryCounts['danger']; ?></div>
                            <div class="stats-label">Important</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stats-card">
                            <div class="stats-number" style="color: #6f42c1;"><?php echo $categoryCounts['primary']; ?></div>
                            <div class="stats-label">Primary</div>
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
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="col-md-6">
                                <label for="type" class="form-label">Notification Type</label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="info">Information</option>
                                    <option value="success">Success</option>
                                    <option value="warning">Warning</option>
                                    <option value="danger">Important</option>
                                    <option value="primary">Primary</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="priority" class="form-label">Priority</label>
                                <select class="form-select" id="priority" name="priority">
                                    <option value="normal">Normal</option>
                                    <option value="important">Important</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="recipient_type" class="form-label">Send To</label>
                                <select class="form-select" id="recipient_type" name="recipient_type" required onchange="toggleUserSelection()">
                                    <option value="all">All Users</option>
                                    <option value="students">Students Only</option>
                                    <option value="teachers">Teachers Only</option>
                                    <option value="staff">Staff Only</option>
                                    <option value="specific">Specific Users</option>
                                </select>
                                
                                <div id="userSelection" style="display: none;">
                                    <label class="form-label mt-2">Select Users:</label>
                                    <div class="user-select-list">
                                        <?php foreach ($allUsers as $user): ?>
                                            <div class="user-select-item">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="specific_users[]" value="<?php echo $user['id']; ?>" id="user_<?php echo $user['id']; ?>">
                                                    <label class="form-check-label" for="user_<?php echo $user['id']; ?>">
                                                        <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                                        <span class="badge bg-secondary"><?php echo ucfirst($user['role']); ?></span>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="3" required></textarea>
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

                <!-- Category Filter -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="mb-3">Filter by Category</h5>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="notifications.php?filter=<?php echo $filter; ?>&category=all" 
                               class="badge category-pill bg-<?php echo $category === 'all' ? 'primary' : 'secondary'; ?> text-decoration-none p-2">
                                <i class="fas fa-layer-group me-1"></i> All Types
                                <span class="badge bg-light text-dark ms-1"><?php echo $categoryCounts['all']; ?></span>
                            </a>
                            <a href="notifications.php?filter=<?php echo $filter; ?>&category=info" 
                               class="badge category-pill bg-<?php echo $category === 'info' ? 'info' : 'secondary'; ?> text-decoration-none p-2">
                                <i class="fas fa-info-circle me-1"></i> Information
                                <span class="badge bg-light text-dark ms-1"><?php echo $categoryCounts['info']; ?></span>
                            </a>
                            <a href="notifications.php?filter=<?php echo $filter; ?>&category=success" 
                               class="badge category-pill bg-<?php echo $category === 'success' ? 'success' : 'secondary'; ?> text-decoration-none p-2">
                                <i class="fas fa-check-circle me-1"></i> Success
                                <span class="badge bg-light text-dark ms-1"><?php echo $categoryCounts['success']; ?></span>
                            </a>
                            <a href="notifications.php?filter=<?php echo $filter; ?>&category=warning" 
                               class="badge category-pill bg-<?php echo $category === 'warning' ? 'warning' : 'secondary'; ?> text-decoration-none p-2">
                                <i class="fas fa-exclamation-triangle me-1"></i> Warnings
                                <span class="badge bg-light text-dark ms-1"><?php echo $categoryCounts['warning']; ?></span>
                            </a>
                            <a href="notifications.php?filter=<?php echo $filter; ?>&category=danger" 
                               class="badge category-pill bg-<?php echo $category === 'danger' ? 'danger' : 'secondary'; ?> text-decoration-none p-2">
                                <i class="fas fa-exclamation-circle me-1"></i> Important
                                <span class="badge bg-light text-dark ms-1"><?php echo $categoryCounts['danger']; ?></span>
                            </a>
                            <a href="notifications.php?filter=<?php echo $filter; ?>&category=primary" 
                               class="badge category-pill bg-<?php echo $category === 'primary' ? 'primary' : 'secondary'; ?> text-decoration-none p-2">
                                <i class="fas fa-star me-1"></i> Primary
                                <span class="badge bg-light text-dark ms-1"><?php echo $categoryCounts['primary']; ?></span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Filter Buttons -->
                <div class="filter-buttons">
                    <div class="btn-group" role="group">
                        <a href="notifications.php?filter=all&category=<?php echo $category; ?>" class="btn btn-outline-primary <?php echo $filter === 'all' ? 'active' : ''; ?>">All Notifications</a>
                        <a href="notifications.php?filter=unread&category=<?php echo $category; ?>" class="btn btn-outline-primary <?php echo $filter === 'unread' ? 'active' : ''; ?>">Unread Only</a>
                        <a href="notifications.php?filter=read&category=<?php echo $category; ?>" class="btn btn-outline-primary <?php echo $filter === 'read' ? 'active' : ''; ?>">Read Only</a>
                    </div>
                    
                    <?php if (!empty($notifications)): ?>
                    <div class="float-end">
                        <form method="POST" class="d-inline me-2">
                            <button type="submit" name="mark_all_read" class="btn btn-outline-success">
                                <i class="fas fa-check-double me-1"></i> Mark All as Read
                            </button>
                        </form>
                        <form method="POST" class="d-inline">
                            <button type="submit" name="clear_all" class="btn btn-outline-danger" 
                                    onclick="return confirm('Are you sure you want to clear all notifications? This action cannot be undone.')">
                                <i class="fas fa-trash me-1"></i> Clear All
                            </button>
                        </form>
                    </div>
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
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($notification['title']); ?></h6>
                                        <?php if (!empty($notification['priority']) && $notification['priority'] !== 'normal'): ?>
                                            <span class="badge bg-<?php echo getPriorityBadgeClass($notification['priority']); ?> ms-2">
                                                <?php echo ucfirst($notification['priority']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <p class="mb-1"><?php echo htmlspecialchars($notification['message']); ?></p>
                                    
                                    <div class="notification-time">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo formatNotificationTime($notification['created_at']); ?>
                                        <?php if ($notification['expires_at']): ?>
                                            • Expires: <?php echo date('M j, Y', strtotime($notification['expires_at'])); ?>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($notification['first_name'])): ?>
                                            • To: <?php echo htmlspecialchars($notification['first_name'] . ' ' . $notification['last_name']); ?>
                                            <span class="badge bg-secondary"><?php echo ucfirst($notification['role']); ?></span>
                                        <?php endif; ?>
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
                        <p>There are no <?php echo $category !== 'all' ? getCategoryDisplayName($category) . ' ' : ''; ?>notifications<?php echo $filter !== 'all' ? ' that are ' . $filter : ''; ?>.</p>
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
            
            // Character counter for message textarea
            const messageTextarea = document.getElementById('message');
            const charCount = document.getElementById('charCount');
            
            if (messageTextarea && charCount) {
                messageTextarea.addEventListener('input', function() {
                    charCount.textContent = this.value.length + ' characters';
                });
                
                // Initialize character count
                charCount.textContent = messageTextarea.value.length + ' characters';
            }
            
            // Initialize user selection visibility
            toggleUserSelection();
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