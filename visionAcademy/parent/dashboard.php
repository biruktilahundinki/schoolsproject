<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has parent role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_PARENT);

// Set page title
$pageTitle = "Parent Dashboard";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get parent details and linked students
$parentDetails = [];
$linkedStudents = [];
$recentAnnouncements = [];
$upcomingEvents = [];

try {
    // Get parent details
    $stmt = $pdo->prepare("
        SELECT p.*, u.first_name, u.last_name, u.email, u.profile_picture, u.username
        FROM parents p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $parentDetails = $stmt->fetch();
    
    // Get linked students only if parent_id is available
    if ($parentDetails) {
        $stmt = $pdo->prepare("
            SELECT s.*, s.id as student_id, u.first_name, u.last_name, 
                   c.class_name, c.class_numeric, sec.section_name,
                   ps.relationship, ps.is_primary
            FROM parent_students ps
            JOIN students s ON ps.student_id = s.id
            JOIN users u ON s.user_id = u.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE ps.parent_id = ?
            ORDER BY ps.is_primary DESC, u.first_name, u.last_name
        ");
        $stmt->execute([$parentDetails['id']]);
        $linkedStudents = $stmt->fetchAll();
    }
    
    // Get recent announcements (last 5)
    $stmt = $pdo->prepare("
        SELECT a.*, u.first_name, u.last_name 
        FROM announcements a 
        JOIN users u ON a.author_id = u.id 
        WHERE (a.end_date IS NULL OR a.end_date >= CURDATE())
        AND a.start_date <= CURDATE()
        ORDER BY a.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $recentAnnouncements = $stmt->fetchAll();
    
    // Get upcoming events (next 7 days)
    $stmt = $pdo->prepare("
        SELECT * FROM events 
        WHERE event_date >= CURDATE() 
        AND event_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        ORDER BY event_date, event_time 
        LIMIT 5
    ");
    $stmt->execute();
    $upcomingEvents = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error fetching parent data: " . $e->getMessage());
}

// Get student statistics
$studentStats = [];
foreach ($linkedStudents as $student) {
    try {
        // Get recent grades average
        $stmt = $pdo->prepare("
            SELECT AVG(total_score) as avg_score, COUNT(*) as grade_count
            FROM grades 
            WHERE student_id = ? 
            AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        ");
        $stmt->execute([$student['id']]);
        $gradeStats = $stmt->fetch();
        
        // Get attendance for current month
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(CASE WHEN status = 'present' THEN 1 END) as present_count,
                COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent_count,
                COUNT(*) as total
            FROM attendance 
            WHERE student_id = ? 
            AND DATE_FORMAT(date, '%Y-%m') = DATE_FORMAT(NOW(), '%Y-%m')
        ");
        $stmt->execute([$student['id']]);
        $attendanceStats = $stmt->fetch();
        
        $attendancePercentage = 0;
        if ($attendanceStats && $attendanceStats['total'] > 0) {
            $attendancePercentage = round(($attendanceStats['present_count'] / $attendanceStats['total']) * 100);
        }
        
        $studentStats[$student['id']] = [
            'avg_score' => $gradeStats['avg_score'] ? round($gradeStats['avg_score'], 1) : 'N/A',
            'grade_count' => $gradeStats['grade_count'],
            'attendance_percentage' => $attendancePercentage
        ];
        
    } catch (PDOException $e) {
        error_log("Error fetching student stats: " . $e->getMessage());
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
        
        .dashboard-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
        }
        
        .student-card {
            border-left: 4px solid var(--primary-color);
        }
        
        .student-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .quick-action-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            background-color: #f8f9fa;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
        }
        
        .quick-action-item:hover {
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
        }
        
        .quick-action-icon {
            font-size: 1.2rem;
            width: 30px;
            color: var(--primary-color);
        }
        
        .quick-action-item:hover .quick-action-icon {
            color: white;
        }
        
        .announcement-item {
            padding: 15px;
            border-left: 3px solid var(--primary-color);
            margin-bottom: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .announcement-priority-important {
            border-left-color: var(--warning-color);
        }
        
        .announcement-priority-urgent {
            border-left-color: var(--danger-color);
        }
        
        .event-date {
            width: 50px;
            height: 50px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        .event-day {
            font-size: 1.2rem;
            font-weight: bold;
            line-height: 1;
        }
        
        .event-month {
            font-size: 0.7rem;
            text-transform: uppercase;
        }
        
        .badge-primary-guardian {
            background-color: var(--success-color);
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
                <h2 class="h3 mb-4">Parent Dashboard</h2>
            </div>
        </div>

        <!-- Profile Header -->
        <div class="row">
            <div class="col-12">
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3>Welcome, <?php echo htmlspecialchars($parentDetails['first_name'] . ' ' . $parentDetails['last_name']); ?>!</h3>
                            <p class="mb-0">
                                Parent Account | 
                                <?php echo count($linkedStudents); ?> linked student(s) |
                                Username: <?php echo htmlspecialchars($parentDetails['username']); ?>
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <img src="<?php echo !empty($parentDetails['profile_picture']) ? '../' . PROFILE_PIC_PATH . $parentDetails['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                 alt="Profile" class="profile-img">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card dashboard-card border-0 bg-primary text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="stat-number"><?php echo count($linkedStudents); ?></div>
                        <div class="stat-label">Linked Students</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card dashboard-card border-0 bg-success text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <div class="stat-number"><?php echo count($recentAnnouncements); ?></div>
                        <div class="stat-label">Recent Announcements</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card dashboard-card border-0 bg-info text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-number"><?php echo count($upcomingEvents); ?></div>
                        <div class="stat-label">Upcoming Events</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column - Students and Quick Actions -->
            <div class="col-lg-8 mb-4">
                <!-- Linked Students -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="fas fa-user-graduate me-2"></i>My Students</h5>
                        <span class="badge bg-primary"><?php echo count($linkedStudents); ?> student(s)</span>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($linkedStudents)): ?>
                            <div class="row">
                                <?php foreach ($linkedStudents as $student): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card student-card h-100">
                                            <div class="card-body">
                                                <div class="d-flex align-items-start">
                                                    <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" 
                                                         alt="Student" class="student-avatar me-3">
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <h6 class="card-title mb-1">
                                                                <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                                                <?php if ($student['is_primary']): ?>
                                                                    <span class="badge badge-primary-guardian ms-1" title="Primary Guardian">PG</span>
                                                                <?php endif; ?>
                                                            </h6>
                                                        </div>
                                                        <p class="card-text mb-1">
                                                            <small class="text-muted">
                                                                ID: <?php echo htmlspecialchars($student['student_id']); ?>
                                                            </small>
                                                        </p>
                                                        <p class="card-text mb-1">
                                                            <small>
                                                                Class: <?php echo !empty($student['class_name']) ? htmlspecialchars($student['class_name']) : 'Not assigned'; ?>
                                                                <?php if (!empty($student['section_name'])): ?>
                                                                    - Section <?php echo htmlspecialchars($student['section_name']); ?>
                                                                <?php endif; ?>
                                                            </small>
                                                        </p>
                                                        <p class="card-text mb-2">
                                                            <small>
                                                                Relationship: <?php echo htmlspecialchars($student['relationship']); ?>
                                                            </small>
                                                        </p>
                                                        
                                                        <!-- Student Stats -->
                                                        <?php if (isset($studentStats[$student['id']])): ?>
                                                            <div class="row text-center">
                                                                <div class="col-6">
                                                                    <small class="text-muted">Avg Score</small>
                                                                    <div class="fw-bold text-primary">
                                                                        <?php echo $studentStats[$student['id']]['avg_score']; ?>%
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <small class="text-muted">Attendance</small>
                                                                    <div class="fw-bold text-success">
                                                                        <?php echo $studentStats[$student['id']]['attendance_percentage']; ?>%
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-transparent">
                                                <div class="btn-group w-100" role="group">
                                                    <a href="view_student_schedule.php?student_id=<?php echo $student['student_id']; ?>" 
                                                       class="btn btn-sm btn-outline-primary">Schedule</a>
                                                    <a href="view_student_reports.php?student_id=<?php echo $student['student_id']; ?>" 
                                                       class="btn btn-sm btn-outline-success">Reports</a>
                                                    <a href="view_student_grades.php?student_id=<?php echo $student['student_id']; ?>" 
                                                       class="btn btn-sm btn-outline-info">Grades</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-user-graduate fa-3x text-muted mb-3"></i>
                                <h5>No Students Linked</h5>
                                <p class="text-muted">You haven't been linked to any students yet.</p>
                                <a href="../contact.php" class="btn btn-primary">Register Student</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Announcements -->
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="fas fa-bullhorn me-2"></i>Recent Announcements</h5>
                        <a href="notifications.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentAnnouncements)): ?>
                            <?php foreach ($recentAnnouncements as $announcement): ?>
                                <div class="announcement-item <?php echo $announcement['priority'] !== 'normal' ? 'announcement-priority-' . $announcement['priority'] : ''; ?>">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="mb-0"><?php echo htmlspecialchars($announcement['title']); ?></h6>
                                        <?php if ($announcement['priority'] !== 'normal'): ?>
                                            <span class="badge bg-<?php echo $announcement['priority'] === 'important' ? 'warning' : 'danger'; ?>">
                                                <?php echo ucfirst($announcement['priority']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="mb-2"><?php echo nl2br(htmlspecialchars(substr($announcement['content'], 0, 150) . (strlen($announcement['content']) > 150 ? '...' : ''))); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            By: <?php echo htmlspecialchars($announcement['first_name'] . ' ' . $announcement['last_name']); ?>
                                        </small>
                                        <small class="text-muted">
                                            <?php echo date('M j, Y', strtotime($announcement['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No recent announcements.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Quick Actions and Upcoming Events -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                       
                        <a href="../auth/profile.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>My Profile</div>
                        </a>

                        <a href="view_student_reports.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div>Student Reports</div>
                        </a>
                        
                    
                        
                        <a href="apply_registration.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-file-contract"></i>
                            </div>
                            <div>Apply Registration</div>
                        </a>
                        
                        <a href="notifications.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div>View Notifications</div>
                        </a>
                        
                        <a href="../auth/change_password.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <div>Change Password</div>
                        </a>
                        
                    </div>
                </div>
                
                <!-- Upcoming Events -->
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="fas fa-calendar-alt me-2"></i>Upcoming Events</h5>
                        <a href="notifications.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($upcomingEvents)): ?>
                            <?php foreach ($upcomingEvents as $event): ?>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="event-date">
                                        <div class="event-day"><?php echo date('j', strtotime($event['event_date'])); ?></div>
                                        <div class="event-month"><?php echo date('M', strtotime($event['event_date'])); ?></div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold"><?php echo htmlspecialchars($event['title']); ?></div>
                                        <small class="text-muted">
                                            <?php if (!empty($event['event_time'])): ?>
                                                <?php echo date('g:i A', strtotime($event['event_time'])); ?> •
                                            <?php endif; ?>
                                            <?php echo htmlspecialchars(ucfirst($event['event_type'])); ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No upcoming events.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
