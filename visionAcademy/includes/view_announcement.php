<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/security.php';

// Check if user is logged in
redirectIfNotLoggedIn();

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get announcement ID from URL
$announcementId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($announcementId <= 0) {
    $_SESSION['message'] = "Invalid announcement ID.";
    $_SESSION['message_type'] = "danger";
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

try {
    // Fetch announcement details
    $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
    $stmt->execute([$announcementId]);
    $announcement = $stmt->fetch();
    
    if (!$announcement) {
        $_SESSION['message'] = "Announcement not found.";
        $_SESSION['message_type'] = "danger";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE related_id = ? AND user_id = ? AND type = 'announcement'");
    $stmt->execute([$announcementId, $_SESSION['user_id']]);
    
    // Update session unread count
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $unreadCount = $stmt->fetch()['count'];
    $_SESSION['unread_notifications'] = $unreadCount;
    
} catch (PDOException $e) {
    error_log("Error fetching announcement: " . $e->getMessage());
    $_SESSION['message'] = "Error loading announcement.";
    $_SESSION['message_type'] = "danger";
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($announcement['title']); ?> | <?php echo APP_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .announcement-detail-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 30px;
            margin-bottom: 30px;
        }
        
        .announcement-detail-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
        }
        
        .announcement-detail-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .announcement-detail-meta {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .announcement-detail-body {
            padding: 30px;
        }
        
        .announcement-detail-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #333;
            margin-bottom: 20px;
        }
        
        .announcement-detail-footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            border-top: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .announcement-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-right: 10px;
        }
        
        .badge-all { background-color: #0d6efd; color: white; }
        .badge-student { background-color: #198754; color: white; }
        .badge-teacher { background-color: #0dcaf0; color: white; }
        .badge-parent { background-color: #ffc107; color: black; }
        .badge-admin { background-color: #dc3545; color: white; }
        .badge-record_officer { background-color: #6f42c1; color: white; }
        .badge-public { background-color: #20c997; color: white; }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include __DIR__ . '/header.php'; ?>

    <!-- Main Content -->
    <div class="container">
        <div class="announcement-detail-container">
            <div class="announcement-detail-header">
                <h1 class="announcement-detail-title"><?php echo htmlspecialchars($announcement['title']); ?></h1>
                <div class="announcement-detail-meta">
                    <i class="fas fa-calendar me-2"></i>
                    <?php echo date('F j, Y \a\t g:i A', strtotime($announcement['start_date'])); ?>
                </div>
            </div>
            
            <div class="announcement-detail-body">
                <div class="announcement-detail-content">
                    <?php echo nl2br(htmlspecialchars($announcement['content'])); ?>
                </div>
            </div>
            
            <div class="announcement-detail-footer">
                <div>
                    <span class="announcement-badge badge-<?php echo $announcement['target_role']; ?>">
                        <i class="fas fa-users me-1"></i>
                        <?php 
                            $roleLabels = [
                                'all' => 'All Users',
                                'student' => 'Students',
                                'teacher' => 'Teachers',
                                'parent' => 'Parents',
                                'admin' => 'Admins',
                                'record_officer' => 'Record Officers',
                                'public' => 'Public'
                            ];
                            echo $roleLabels[$announcement['target_role']] ?? 'Unknown';
                        ?>
                    </span>
                </div>
                <a href="<?php echo $_SERVER['HTTP_REFERER'] ?? '../student/dashboard.php'; ?>" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include __DIR__ . '/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
