<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has teacher role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_TEACHER);

// Set page title
$pageTitle = "Teacher Notifications";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get teacher details and assigned students
$teacherDetails = [];
$assignedStudents = [];
$notifications = [];
$unreadCount = 0;
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

try {
    // Get teacher details
    $stmt = $pdo->prepare("
        SELECT t.*, u.first_name, u.last_name 
        FROM teachers t 
        JOIN users u ON t.user_id = u.id 
        WHERE t.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $teacherDetails = $stmt->fetch();
    
    // Make sure teacher_id is set in session
    if (!isset($_SESSION['teacher_id']) && isset($teacherDetails['id'])) {
        $_SESSION['teacher_id'] = $teacherDetails['id'];
    }

    // Get assigned students (students in classes taught by this teacher)
    $stmt = $pdo->prepare("
        SELECT DISTINCT s.id, s.student_id, u.first_name, u.last_name, u.email
        FROM students s
        JOIN users u ON s.user_id = u.id
        JOIN classes c ON s.class_id = c.id
        JOIN class_subjects cs ON c.id = cs.class_id
        WHERE cs.teacher_id = ?
        ORDER BY u.first_name, u.last_name
    ");
    $stmt->execute([$_SESSION['teacher_id']]);
    $assignedStudents = $stmt->fetchAll();

    // Get notifications for this teacher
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
    
    // Handle notification actions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['mark_all_read']) && !empty($notifications)) {
            $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0");
            $stmt->execute([$_SESSION['user_id']]);
            
            // Update session and redirect
            $_SESSION['unread_notifications'] = 0;
            $_SESSION['message'] = "All notifications marked as read!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php");
            exit();
        }
        
        if (isset($_POST['clear_all'])) {
            $stmt = $pdo->prepare("DELETE FROM notifications WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $_SESSION['message'] = "All notifications cleared successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php");
            exit();
        }
        
        if (isset($_POST['delete_notification'])) {
            $notificationId = $_POST['notification_id'];
            $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
            $stmt->execute([$notificationId, $_SESSION['user_id']]);
            $_SESSION['message'] = "Notification deleted successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php");
            exit();
        }
        
        if (isset($_POST['mark_as_read'])) {
            $notificationId = $_POST['notification_id'];
            $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
            $stmt->execute([$notificationId, $_SESSION['user_id']]);
            
            // Update unread count
            $_SESSION['unread_notifications'] = max(0, ($_SESSION['unread_notifications'] - 1));
            
            $_SESSION['message'] = "Notification marked as read!";
            $_SESSION['message_type'] = "success";
            header("Location: notifications.php");
            exit();
        }
        
        if (isset($_POST['send_notification'])) {
            $title = trim($_POST['title']);
            $message = trim($_POST['message']);
            $type = $_POST['type'];
            $recipientIds = $_POST['recipients'] ?? [];
            
            if (empty($title) || empty($message) || empty($recipientIds)) {
                $_SESSION['message'] = "Please fill all required fields and select at least one recipient.";
                $_SESSION['message_type'] = "danger";
            } else {
                // Insert notification for each selected student
                $insertCount = 0;
                foreach ($recipientIds as $studentId) {
                    // Get user_id from student_id
                    $stmt = $pdo->prepare("SELECT user_id FROM students WHERE id = ?");
                    $stmt->execute([$studentId]);
                    $student = $stmt->fetch();
                    
                    if ($student) {
                        $stmt = $pdo->prepare("
                            INSERT INTO notifications (user_id, title, message, type, created_at, expires_at)
                            VALUES (?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY))
                        ");
                        $result = $stmt->execute([$student['user_id'], $title, $message, $type]);
                        if ($result) {
                            $insertCount++;
                        }
                    }
                }
                
                $_SESSION['message'] = "Notification sent to $insertCount students successfully!";
                $_SESSION['message_type'] = "success";
                header("Location: notifications.php");
                exit();
            }
        }
    }
    
} catch (PDOException $e) {
    error_log("Error in teacher notifications: " . $e->getMessage());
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
        
        .send-notification-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .student-list {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
        }
        
        .student-checkbox {
            margin-right: 8px;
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
                <h2 class="h3 mb-4">Teacher Notifications</h2>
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
                        <h4 class="mb-0"><i class="fas fa-bell me-2"></i>Teacher Notifications</h4>
                        <p class="mb-0">Send notifications to your students and manage your notifications</p>
                    </div>
                    <?php if ($unreadCount > 0): ?>
                        <span class="badge bg-warning badge-unread"><?php echo $unreadCount; ?> unread</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="p-4">
                <!-- Send Notification Form -->
                <div class="send-notification-card">
                    <h5 class="mb-3"><i class="fas fa-paper-plane me-2"></i>Send Notification to Students</h5>
                    <form method="POST" action="notifications.php">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="title" class="form-label">Notification Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" required maxlength="255">
                            </div>
                            <div class="col-md-6">
                                <label for="type" class="form-label">Notification Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="info">Information</option>
                                    <option value="success">Success</option>
                                    <option value="warning">Warning</option>
                                    <option value="danger">Important</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" name="message" rows="3" required maxlength="1000"></textarea>
                                <div class="form-text text-end"><span id="charCount">0</span>/1000 characters</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Select Students <span class="text-danger">*</span></label>
                                <div class="student-list">
                                    <?php if (!empty($assignedStudents)): ?>
                                        <div class="mb-2">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAll">
                                                <i class="fas fa-check-square me-1"></i> Select All
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAll">
                                                <i class="fas fa-times-circle me-1"></i> Deselect All
                                            </button>
                                        </div>
                                        <?php foreach ($assignedStudents as $student): ?>
                                            <div class="form-check">
                                                <input class="form-check-input student-checkbox" type="checkbox" 
                                                       name="recipients[]" value="<?php echo $student['id']; ?>" 
                                                       id="student_<?php echo $student['id']; ?>">
                                                <label class="form-check-label" for="student_<?php echo $student['id']; ?>">
                                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                                    (<?php echo htmlspecialchars($student['student_id']); ?>)
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted">No students assigned to your classes.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="send_notification" class="btn btn-primary" 
                                        <?php echo empty($assignedStudents) ? 'disabled' : ''; ?>>
                                    <i class="fas fa-paper-plane me-1"></i> Send Notification
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Filter Buttons -->
                <div class="filter-buttons">
                    <div class="btn-group" role="group">
                        <a href="notifications.php?filter=all" class="btn btn-outline-primary <?php echo $filter === 'all' ? 'active' : ''; ?>">All Notifications</a>
                        <a href="notifications.php?filter=unread" class="btn btn-outline-primary <?php echo $filter === 'unread' ? 'active' : ''; ?>">Unread Only</a>
                        <a href="notifications.php?filter=read" class="btn btn-outline-primary <?php echo $filter === 'read' ? 'active' : ''; ?>">Read Only</a>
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
                                    onclick="return confirm('Are you sure you want to clear all notifications?')">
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
                                    <h6 class="mb-1"><?php echo htmlspecialchars($notification['title']); ?></h6>
                                    <p class="mb-1"><?php echo htmlspecialchars($notification['message']); ?></p>
                                    <div class="notification-time">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo formatNotificationTime($notification['created_at']); ?>
                                        <?php if ($notification['expires_at']): ?>
                                            • Expires: <?php echo date('M j, Y', strtotime($notification['expires_at'])); ?>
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
                        <p>You don't have any notifications yet.</p>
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
                    charCount.textContent = this.value.length;
                });
            }
            
            // Select all/deselect all functionality
            const selectAllBtn = document.getElementById('selectAll');
            const deselectAllBtn = document.getElementById('deselectAll');
            const studentCheckboxes = document.querySelectorAll('.student-checkbox');
            
            if (selectAllBtn) {
                selectAllBtn.addEventListener('click', function() {
                    studentCheckboxes.forEach(checkbox => {
                        checkbox.checked = true;
                    });
                });
            }
            
            if (deselectAllBtn) {
                deselectAllBtn.addEventListener('click', function() {
                    studentCheckboxes.forEach(checkbox => {
                        checkbox.checked = false;
                    });
                });
            }
            
            // Form validation
            const notificationForm = document.querySelector('form');
            if (notificationForm) {
                notificationForm.addEventListener('submit', function(e) {
                    const selectedStudents = document.querySelectorAll('.student-checkbox:checked');
                    if (selectedStudents.length === 0) {
                        e.preventDefault();
                        alert('Please select at least one student to send the notification to.');
                    }
                });
            }
        });
    </script>
</body>
</html>