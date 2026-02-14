<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define constants if not already defined
if (!defined('APP_NAME')) {
    define('APP_NAME', 'Vision Academy');
}
if (!defined('PROFILE_PIC_PATH')) {
    define('PROFILE_PIC_PATH', 'assets/img/uploads/profiles/');
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);

// Get user information if logged in
$userName = '';
$userRole = '';
$profilePicture = '';

if ($isLoggedIn) {
    $userName = $_SESSION['first_name'] . ' ' . $_SESSION['last_name'];
    $userRole = $_SESSION['user_role'];
    $profilePicture = !empty($_SESSION['profile_picture']) ? 
        PROFILE_PIC_PATH . $_SESSION['profile_picture'] : 
        'https://cdn-icons-png.flaticon.com/512/847/847969.png';
    
    // Format role for display
    $roleDisplay = ucwords(str_replace('_', ' ', $userRole));
}

// Get unread notifications count if logged in
$unreadNotificationsCount = 0;

// Helper function to get dashboard URL based on role
function getDashboardURL($role) {
    switch ($role) {
        case 'admin':
            return '../admin/dashboard.php';
        case 'director':
            return '../director/dashboard.php';
        case 'record_officer':
            return '../record_officer/dashboard.php';
        case 'teacher':
            return '../teacher/dashboard.php';
        case 'student':
            return '../student/dashboard.php';
        case 'parent':
            return '../parent/dashboard.php';    
        default:
            return 'index.php';
    }
}

// <?php
// Get unread notifications count if logged in
$unreadNotificationsCount = 0;
$recentNotifications = [];

if ($isLoggedIn && isset($pdo)) {
    try {
        // Get recent notifications (last 5)
        $stmt = $pdo->prepare("
            SELECT * FROM notifications 
            WHERE user_id = ? 
            ORDER BY created_at DESC 
            LIMIT 5
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $recentNotifications = $stmt->fetchAll();

        // Get unread count
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count FROM notifications 
            WHERE user_id = ? AND is_read = 0
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $row = $stmt->fetch();
        $unreadNotificationsCount = $row['count'] ?? 0;
    } catch (PDOException $e) {
        error_log("Error fetching notifications: " . $e->getMessage());
        $unreadNotificationsCount = 0;
        $recentNotifications = [];
    }
} else {
    $unreadNotificationsCount = 0;
    $recentNotifications = [];
}

// Store in session for easy access
$_SESSION['unread_notifications'] = $unreadNotificationsCount;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' . APP_NAME : APP_NAME; ?></title>
    
    <!-- Bootstrap CSS from CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Styles (inline for simplicity) -->
<style>
    /* Fixed Navbar */
    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1050;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    /* Prevent content from hiding under fixed header */
    body {
        padding-top: 76px; /* Matches navbar height */
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Optional: Smooth background change on scroll */
    .navbar.scrolled {
        background-color: rgba(13, 110, 253, 0.98) !important;
        backdrop-filter: blur(10px);
    }

    .navbar-brand {
        font-weight: 600;
    }

    .dropdown-menu {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    .badge-notification {
        position: absolute;
        top: 2px;
        right: 2px;
        font-size: 0.6rem;
        padding: 0.25em 0.5em;
    }

    .profile-img {
        width: 30px;
        height: 30px;
        object-fit: cover;
        border: 2px solid rgba(255,255,255,0.3);
    }

    main {
        min-height: calc(100vh - 76px);
    }

    .breadcrumb {
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
        background-color: #e9ecef;
        border-radius: 0.375rem;
    }

    /* Optional: Add smooth transition on mobile menu */
    .navbar-collapse {
        transition: all 0.3s ease;
    }
</style>
    
    <link rel="icon" type="image/x-icon" href="/visionAcademy/assets/img/favicon.ico">
    
</head>
<body>
    <!-- Header Navigation -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container-fluid">
                <!-- Brand/Logo -->
                <a class="navbar-brand" href="<?php echo $isLoggedIn ? getDashboardURL($userRole) : 'index.php'; ?>">
                    <img src="/visionAcademy/assets/img/logoVisionn.png" alt="School Logo" height="40" class="d-inline-block align-text-top me-2">
                    <?php echo APP_NAME; ?>
                </a>
                
                <!-- Mobile Toggle Button -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <!-- Navigation Content -->
                <div class="collapse navbar-collapse" id="navbarContent">
                    <?php if ($isLoggedIn): ?>
                    <!-- Navigation Menu for Logged-in Users -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <!-- Dashboard Link -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo getDashboardURL($userRole); ?>">
                                <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                            </a>
                        </li>
                        
                        <!-- Students Menu -->
                        <?php if (in_array($userRole, ['admin',  'record_officer'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="studentsDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-graduate me-1"></i> Students
                            </a>
                            <ul class="dropdown-menu">
                                <?php if (in_array($userRole, [ 'record_officer'])): ?>
                                <li><a class="dropdown-item" href="../record_officer/manage_students.php">Manage Students</a></li>
                             <!--<li><a class="dropdown-item" href="../admin/manage_users.php">User Management</a></li
                                <li><a class="dropdown-item" href="../admin/manage_teachers.php">Manage Teachers</a></li>
                                <li><a class="dropdown-item" href="../admin/manage_parents.php">Manage Parents</a></li> -->
                                <li><a class="dropdown-item" href="../record_officer/view_students.php">View Students</a></li>

                                <?php endif; ?>
                                <?php if (in_array($userRole, ['admin', 'director'])): ?>
                             <!--   <li><a class="dropdown-item" href="../director/assign_sections.php">Assign Sections</a></li>
                                -->   <li><a class="dropdown-item" href="../admin/manage_students.php">Manage Students</a></li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <?php endif; ?>
                        
                        <!-- parent -->
                         <?php if (in_array($userRole, ['parent'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="academicDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-book me-1"></i> Academics
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="../parent/feedback.php">feedback</a></li>
            
                                <li><a class="dropdown-item" href="../parent/view_student_attendance.php">Attendance</a></li>
                             <!--   <li><a class="dropdown-item" href="../parent/view_announcements.php">Announcements</a></li>-->
                            </ul>
                        </li>
                        <?php endif; ?>
                        
                        <!-- Academics Menu -->
                        <?php if (in_array($userRole, [ 'director'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="academicDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-book me-1"></i> Academics
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="../admin/manage_classes.php">Manage Classes</a></li>
                                <li><a class="dropdown-item" href="../admin/manage_sections.php">Manage Sections</a></li>
                                <li><a class="dropdown-item" href="../director/add_schedule.php">Manage Schedules</a></li>
                                <li><a class="dropdown-item" href="../admin/manage_subjects.php">Manage Subjects</a></li>
                                <li><a class="dropdown-item" href="../director/manage_calendar.php">Academic Calendar</a></li>
                            </ul>
                        </li>
                        <?php endif; ?>
                        
                        <!-- Administration Menu -->
                        <?php if ($userRole == 'admin'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cogs me-1"></i> Administration
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="../admin/manage_users.php">User Management</a></li>
                              <!--  <li><a class="dropdown-item" href="../admin/manage_teachers.php">Manage Teachers</a></li>  -->                              
                                  <li><a class="dropdown-item" href="../admin/manage_contact_messages.php">Manage Contact</a></li>
                               <!--  <li><a class="dropdown-item" href="../admin/manage_parents.php">Manage Parents</a></li> -->
                              <!--  <li><a class="dropdown-item" href="../admin/system_settings.php">System Settings</a></li>-->
                                <li><a class="dropdown-item" href="../admin/backup_restore.php">Backup & Restore</a></li>
                                <li><a class="dropdown-item" href="../admin/audit_logs.php">Audit Logs</a></li>
                            </ul>
                        </li>
                        <?php endif; ?>
                        
                        <!-- Teaching Menu -->
                        <?php if ($userRole == 'teacher'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="teacherDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-chalkboard-teacher me-1"></i> Teaching
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="../teacher/manage_attendance.php">Attendance</a></li>
                                <li><a class="dropdown-item" href="../teacher/manage_grades.php">Grades</a></li>
                                <li><a class="dropdown-item" href="../teacher/add_comments.php">Student Comments</a></li>
                                <li><a class="dropdown-item" href="../teacher/view_students.php">My Students</a></li>
                            </ul>
                        </li>
                        <?php endif; ?>
                        
                        <!-- Student Menu -->
                        <?php if ($userRole == 'student'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="studentDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-graduate me-1"></i> My Academics
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="../student/view_profile.php">My Profile</a></li>
                                <li><a class="dropdown-item" href="../student/view_report_cards.php">Report Cards</a></li>
                                <li><a class="dropdown-item" href="../student/view_transcripts.php">Transcripts</a></li>
                                <li><a class="dropdown-item" href="../student/view_class_section.php">Class & Section</a></li>
                                <li><a class="dropdown-item" href="../student/view_attendance.php">Attendance</a></li>
                                <li><a class="dropdown-item" href="../student/view_grades.php">Grades</a></li>
                            </ul>
                        </li>
                        <?php endif; ?>
                        
                        <!-- Reports Menu -->
                        <?php if (in_array($userRole, [ 'director', 'record_officer', 'teacher'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-chart-bar me-1"></i> Reports
                            </a>
                            <ul class="dropdown-menu">
                                <?php if (in_array($userRole, [ 'director', 'record_officer'])): ?>
                                <li><a class="dropdown-item" href="../reports/attendance_report.php">Attendance Reports</a></li>
                                <li><a class="dropdown-item" href="../reports/grades_report.php">Grade Reports</a></li>
                                <?php endif; ?>
                                
                                <?php if ($userRole == 'teacher'): ?>
                                <li><a class="dropdown-item" href="../reports/attendance_report.php"> Attendance Reports</a></li>
                               <!-- <li><a class="dropdown-item" href="../reports/grades_report.php">My Grade Reports</a></li>
                                <li><a class="dropdown-item" href="../teacher/view_students.php">My Student Performance</a></li> -->
                                <?php endif; ?>
                                
                                <!-- <?php if (in_array($userRole, ['director'])): ?>
                                <li><a class="dropdown-item" href="../reports/performance_analytics.php">Performance Analytics</a></li>
                                <?php endif; ?> -->
                                
                                <?php if ($userRole == 'record_officer'): ?>
                                <li><a class="dropdown-item" href="../record_officer/generate_report_cards.php">Report Cards</a></li>
                                 <li><a class="dropdown-item" href="../record_officer/generate_transcripts.php">Transcripts</a></li>
                              
                                <?php endif; ?>
                            </ul>
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <!-- Right-side Navigation Items -->
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <!-- Notifications -->
                       <!-- In header.php, replace the notifications dropdown -->
<li class="nav-item dropdown">
    <a class="nav-link position-relative" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown">
        <i class="fas fa-bell"></i>
        <?php if ($unreadNotificationsCount > 0): ?>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            <?php echo $unreadNotificationsCount; ?>
        </span>
        <?php endif; ?>
    </a>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
        <li><h6 class="dropdown-header">Notifications</h6></li>
        
        <?php if (!empty($recentNotifications)): ?>
            <?php foreach ($recentNotifications as $notification): ?>
                <li>
                    <a class="dropdown-item <?php echo !$notification['is_read'] ? 'fw-bold' : ''; ?>" 
                       href="<?php echo !empty($notification['related_url']) ? $notification['related_url'] : '#'; ?>">
                        <div class="d-flex align-items-start">
                            <div class="me-2">
                                <i class="fas fa-<?php 
                                    echo $notification['type'] === 'success' ? 'check' : 
                                         ($notification['type'] === 'warning' ? 'exclamation-triangle' : 
                                         ($notification['type'] === 'danger' ? 'exclamation-circle' : 'info-circle')); 
                                ?> text-<?php echo $notification['type']; ?>"></i>
                            </div>
                            <div>
                                <div class="small"><?php echo htmlspecialchars($notification['title']); ?></div>
                                <div class="text-muted" style="font-size: 0.8rem;">
                                    <?php echo htmlspecialchars(substr($notification['message'], 0, 50)); ?>
                                    <?php if (strlen($notification['message']) > 50): ?>...<?php endif; ?>
                                </div>
                                <div class="text-muted" style="font-size: 0.7rem;">
                                    <?php 
                                    $now = new DateTime();
                                    $notificationTime = new DateTime($notification['created_at']);
                                    $interval = $now->diff($notificationTime);
                                    
                                    if ($interval->h > 0) {
                                        echo $interval->h . 'h ago';
                                    } elseif ($interval->i > 0) {
                                        echo $interval->i . 'm ago';
                                    } else {
                                        echo 'Just now';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li><a class="dropdown-item text-muted" href="#">No new notifications</a></li>
        <?php endif; ?>
        
        <li><hr class="dropdown-divider"></li>
        <li>
            <?php
            // Determine the correct notification page based on user role
            $notificationPage = 'student/notifications.php';
            if ($_SESSION['user_role'] === 'teacher') {
                $notificationPage = 'teacher/notifications.php';
            } elseif (in_array($_SESSION['user_role'], ['admin', 'director', 'record_officer'])) {
                $notificationPage = 'admin/notifications.php';
            }
            ?>
            <a class="dropdown-item text-center text-primary" href="../<?php echo $notificationPage; ?>">
                <i class="fas fa-eye me-1"></i> View All Notifications
            </a>
        </li>
        <?php if (!empty($recentNotifications)): ?>
        <li>
            <form method="POST" action="../<?php echo $notificationPage; ?>" class="text-center">
                <button type="submit" name="mark_all_read" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-check-double me-1"></i> Mark All as Read
                </button>
            </form>
        </li>
        <?php endif; ?>
    </ul>
</li>
                        
                        <!-- User Profile -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <img src="<?php echo $profilePicture; ?>" alt="Profile" class="rounded-circle profile-img me-1">
                                <?php echo $userName; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><span class="dropdown-item-text">Logged in as <strong><?php echo $roleDisplay; ?></strong></span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="../auth/profile.php"><i class="fas fa-user me-2"></i> My Profile</a></li>
                                <li><a class="dropdown-item" href="../auth/change_password.php"><i class="fas fa-key me-2"></i> Change Password</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                    <?php else: ?>
                    <!-- Navigation for Guests -->
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="/visionAcademy/auth/login.php"><i class="fas fa-sign-in-alt me-1"></i> Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/visionAcademy/about.php"><i class="fas fa-info-circle me-1"></i> About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/visionAcademy/contact.php"><i class="fas fa-envelope me-1"></i> Contact</a>
                        </li>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content Container -->
    <main class="container-fluid py-4">
        <!-- Page Title and Breadcrumbs (if applicable) -->
      

        <!-- Alerts/Notifications Area -->
        <div id="alertArea">
            <?php
            // Display session messages if they exist
            if (isset($_SESSION['message'])) {
                $alertType = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'info';
                echo '
                <div class="alert alert-' . $alertType . ' alert-dismissible fade show" role="alert">
                    ' . $_SESSION['message'] . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
                
                // Clear the message after displaying
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
            }
            ?>
        </div>
        
<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>