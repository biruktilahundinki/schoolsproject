<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has teacher role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_TEACHER);

// Set page title
$pageTitle = "Teacher Dashboard";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get teacher and dashboard statistics
$teacherDetails = [];
$dashboardStats = [
    'total_students' => 0,
    'total_classes' => 0,
    'total_subjects' => 0,
    'pending_grades' => 0,
    'attendance_today' => 0
];
$assignedClasses = [];
$recentActivities = [];
$upcomingEvents = [];
$todaysSchedule = [];
$classPerformanceData = [];

try {
    // Get teacher details
    $stmt = $pdo->prepare("
        SELECT t.*, t.id as teacher_id, u.first_name, u.last_name, u.email, u.profile_picture
        FROM teachers t 
        JOIN users u ON t.user_id = u.id 
        WHERE t.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $teacherDetails = $stmt->fetch();

    // Get assigned classes
    $stmt = $pdo->prepare("
        SELECT c.id, c.class_name, c.class_numeric, c.academic_year
        FROM classes c 
        WHERE c.class_teacher_id = ?
        ORDER BY c.class_numeric, c.class_name
    ");
    $stmt->execute([$teacherDetails['id']]);
    $assignedClasses = $stmt->fetchAll();

    // Get assigned subjects
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT cs.subject_id) as total_subjects
        FROM class_subjects cs 
        WHERE cs.teacher_id = ?
    ");
    $stmt->execute([$teacherDetails['id']]);
    $dashboardStats['total_subjects'] = $stmt->fetch()['total_subjects'];

    // Get total students across all assigned classes
    $stmt = $pdo->prepare("
        SELECT COUNT(s.id) as total_students
        FROM students s 
        JOIN classes c ON s.class_id = c.id 
        WHERE c.class_teacher_id = ?
    ");
    $stmt->execute([$teacherDetails['id']]);
    $dashboardStats['total_students'] = $stmt->fetch()['total_students'];

    // Get total assigned classes
    $dashboardStats['total_classes'] = count($assignedClasses);

    // Get upcoming events
    $stmt = $pdo->prepare("
        SELECT e.* 
        FROM events e 
        WHERE e.event_date BETWEEN ? AND ? 
        ORDER BY e.event_date, e.event_time 
        LIMIT 5
    ");
    $stmt->execute([date('Y-m-d'), date('Y-m-d', strtotime('+7 days'))]);
    $upcomingEvents = $stmt->fetchAll();

    // Get today's schedule (class schedules for today's day of week)
    $todayDayOfWeek = strtolower(date('l')); // Gets current day name (monday, tuesday, etc.)
    
    $stmt = $pdo->prepare("
        SELECT cs.*, s.subject_name, s.subject_code, 
               c.class_name, c.class_numeric,
               cs.start_time, cs.end_time, cs.room_number
        FROM class_schedules cs
        JOIN subjects s ON cs.subject_id = s.id
        JOIN classes c ON cs.class_id = c.id
        WHERE cs.teacher_id = ? AND cs.day_of_week = ?
        ORDER BY cs.period_number, cs.start_time
    ");
    $stmt->execute([$teacherDetails['id'], $todayDayOfWeek]);
    $todaysSchedule = $stmt->fetchAll();

    // Get class performance data for the chart
    $stmt = $pdo->prepare("
        SELECT 
            s.subject_name,
            c.class_name,
            AVG(g.total_score) as average_score,
            COUNT(g.id) as grade_count
        FROM class_subjects cs
        JOIN subjects s ON cs.subject_id = s.id
        JOIN classes c ON cs.class_id = c.id
        LEFT JOIN grades g ON cs.subject_id = g.subject_id 
            AND cs.class_id = g.class_id 
            AND g.term = ?
        WHERE cs.teacher_id = ?
        GROUP BY s.subject_name, c.class_name
        ORDER BY c.class_name, s.subject_name
    ");
    $stmt->execute([getCurrentTerm(), $teacherDetails['id']]);
    $performanceData = $stmt->fetchAll();

    // Organize performance data by class
    foreach ($performanceData as $data) {
        $className = $data['class_name'];
        if (!isset($classPerformanceData[$className])) {
            $classPerformanceData[$className] = [
                'subjects' => [],
                'scores' => []
            ];
        }
        
        $classPerformanceData[$className]['subjects'][] = $data['subject_name'];
        $classPerformanceData[$className]['scores'][] = $data['average_score'] ? round($data['average_score'], 1) : 0;
    }

} catch (PDOException $e) {
    error_log("Error fetching teacher dashboard data: " . $e->getMessage());
    $_SESSION['message'] = "Error loading dashboard. Please try again later.";
    $_SESSION['message_type'] = "danger";
}

// Function to determine current term based on month
function getCurrentTerm() {
    $currentMonth = date('n');
    if ($currentMonth >= 1 && $currentMonth <= 4) {
        return 'term1';
    } elseif ($currentMonth >= 5 && $currentMonth <= 8) {
        return 'term2';
    } else {
        return 'term3';
    }
}

// Event type colors
$eventTypeColors = [
    'holiday' => 'danger',
    'exam' => 'warning',
    'meeting' => 'info',
    'activity' => 'success',
    'other' => 'secondary'
];

// Event type icons
$eventTypeIcons = [
    'holiday' => 'fas fa-calendar-day',
    'exam' => 'fas fa-file-alt',
    'meeting' => 'fas fa-users',
    'activity' => 'fas fa-running',
    'other' => 'fas fa-calendar'
];

// Chart colors for different subjects
$chartColors = [
    '#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0', 
    '#6f42c1', '#fd7e14', '#20c997', '#6610f2', '#e83e8c'
];

// Function to format time for display
function formatTime($time) {
    if (empty($time)) return '';
    return date('g:i A', strtotime($time));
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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
            color: white;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }
        
        .stat-number {
            font-size: 2.2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .stat-link {
            color: inherit;
            text-decoration: none;
        }
        
        .stat-link:hover {
            color: inherit;
            opacity: 0.8;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.3);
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
            transform: translateX(5px);
        }
        
        .quick-action-icon {
            font-size: 1.2rem;
            width: 30px;
            color: var(--primary-color);
        }
        
        .quick-action-item:hover .quick-action-icon {
            color: white;
        }
        
        .activity-item {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            transition: background-color 0.3s;
        }
        
        .activity-item:hover {
            background-color: #f8f9fa;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .event-card {
            background: white;
            border-left: 4px solid var(--primary-color);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }
        
        .event-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .schedule-item {
            padding: 12px 15px;
            border-left: 3px solid var(--primary-color);
            margin-bottom: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .schedule-item:hover {
            background-color: #e9ecef;
            transform: translateX(3px);
        }
        
        .schedule-time {
            font-size: 0.8rem;
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .schedule-period {
            font-size: 0.7rem;
            background: var(--primary-color);
            color: white;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: 5px;
        }
        
        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }
        
        .badge-notification {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.7rem;
            padding: 0.25em 0.5em;
        }
        
        .empty-state {
            text-align: center;
            padding: 30px 20px;
            color: var(--secondary-color);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .chart-selector {
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .stat-number {
                font-size: 1.8rem;
            }
            
            .stat-icon {
                font-size: 2rem;
            }
            
            .profile-img {
                width: 80px;
                height: 80px;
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
                <h2 class="h3 mb-4">Teacher Dashboard</h2>
            </div>
        </div>

        <!-- Profile Header -->
        <div class="row">
            <div class="col-12">
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3>Welcome back, <?php echo htmlspecialchars($teacherDetails['first_name'] . ' ' . $teacherDetails['last_name']); ?>!</h3>
                            <p class="mb-0">
                                Teacher ID: <?php echo htmlspecialchars($teacherDetails['id']); ?> • 
                                <?php echo count($assignedClasses); ?> Assigned Classes • 
                                <?php echo $dashboardStats['total_subjects']; ?> Subjects
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <img src="<?php echo !empty($teacherDetails['profile_picture']) ? '../' . PROFILE_PIC_PATH . $teacherDetails['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png'; ?>" 
                                 alt="Profile" class="profile-img">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-4 col-6 mb-4">
                <a href="../teacher/view_students.php" class="stat-link">
                    <div class="card dashboard-card border-0 bg-primary">
                        <div class="card-body stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="stat-number"><?php echo $dashboardStats['total_students']; ?></div>
                            <div class="stat-label">Total Students</div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-xl-3 col-md-4 col-6 mb-4">
                <a href="../teacher/view_students.php" class="stat-link">
                    <div class="card dashboard-card border-0 bg-success text-white">
                        <div class="card-body stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-chalkboard"></i>
                            </div>
                            <div class="stat-number"><?php echo $dashboardStats['total_classes']; ?></div>
                            <div class="stat-label">Assigned Classes</div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-xl-3 col-md-4 col-6 mb-4">
                <a href="../teacher/manage_grades.php" class="stat-link">
                    <div class="card dashboard-card border-0 bg-secondary text-white">
                        <div class="card-body stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-number"><?php echo $dashboardStats['total_subjects']; ?></div>
                            <div class="stat-label">Subjects</div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-xl-3 col-md-4 col-6 mb-4">
                <a href="../director/manage_calendar.php" class="stat-link">
                    <div class="card dashboard-card border-0 bg-danger text-white">
                        <div class="card-body stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="stat-number"><?php echo count($upcomingEvents); ?></div>
                            <div class="stat-label">Upcoming Events</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Left Column - Quick Actions and Schedule -->
            <div class="col-lg-4 mb-4">
                <!-- Quick Actions -->
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                        <span class="badge bg-primary"><?php echo count($upcomingEvents); ?> pending</span>
                    </div>
                    <div class="card-body">
                        <a href="../teacher/manage_attendance.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>Take Attendance</div>
                        </a>
                        
                        <a href="../teacher/manage_grades.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div>Enter Grades</div>
                        </a>
                        
                        <a href="../teacher/view_schedule.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>Today's Schedule</div>
                        </a>
                        
                        <a href="../teacher/add_comments.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-comment"></i>
                            </div>
                            <div>Add Student Comments</div>
                        </a>
                        
                        <a href="../teacher/view_students.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>View My Students</div>
                        </a>
                    </div>
                </div>
                
                <!-- Today's Schedule -->
                <div class="card dashboard-card mt-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-calendar-day me-2"></i>
                            Today's Schedule (<?php echo ucfirst($todayDayOfWeek); ?>)
                        </h5>
                        <span class="badge bg-primary"><?php echo count($todaysSchedule); ?> classes</span>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($todaysSchedule)): ?>
                            <?php foreach ($todaysSchedule as $schedule): ?>
                                <div class="schedule-item">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="fw-bold"><?php echo htmlspecialchars($schedule['subject_name']); ?></div>
                                        <span class="schedule-period">Period <?php echo $schedule['period_number']; ?></span>
                                    </div>
                                    <div class="schedule-time mb-1">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo formatTime($schedule['start_time']); ?> - <?php echo formatTime($schedule['end_time']); ?>
                                    </div>
                                    <div class="small text-muted">
                                        <div>
                                            <i class="fas fa-school me-1"></i>
                                            Class: <?php echo htmlspecialchars($schedule['class_name']); ?> 
                                            (Grade <?php echo htmlspecialchars($schedule['class_numeric']); ?>)
                                        </div>
                                        <?php if (!empty($schedule['room_number'])): ?>
                                            <div>
                                                <i class="fas fa-door-open me-1"></i>
                                                Room: <?php echo htmlspecialchars($schedule['room_number']); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-calendar-times"></i>
                                <p>No classes scheduled for today</p>
                                <small class="text-muted">Enjoy your day off!</small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Middle Column - Recent Activities -->
            <div class="col-lg-4 mb-4">
                <!-- Recent Activities -->
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Recent Activities</h5>
                        
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentActivities)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recentActivities as $activity): ?>
                                    <div class="activity-item">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong><?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']); ?></strong>
                                                <?php echo htmlspecialchars($activity['action']); ?>
                                                <?php if (!empty($activity['table_name'])): ?>
                                                    in <strong><?php echo htmlspecialchars($activity['table_name']); ?></strong>
                                                <?php endif; ?>
                                            </div>
                                            <small class="text-muted">
                                                <?php echo date('M j, g:i A', strtotime($activity['created_at'])); ?>
                                            </small>
                                        </div>
                                        <?php if (!empty($activity['ip_address'])): ?>
                                            <small class="text-muted">IP: <?php echo htmlspecialchars($activity['ip_address']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-history"></i>
                                <p>No recent activities</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Assigned Classes -->
                <div class="card dashboard-card mt-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">My Assigned Classes</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($assignedClasses)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($assignedClasses as $class): ?>
                                    <div class="activity-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-bold"><?php echo htmlspecialchars($class['class_name']); ?></div>
                                                <small class="text-muted">
                                                    Grade <?php echo htmlspecialchars($class['class_numeric']); ?> • 
                                                    <?php echo htmlspecialchars($class['academic_year']); ?>
                                                </small>
                                            </div>
                                            <a href="../teacher/view_students.php?class_id=<?php echo $class['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                View Students
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-chalkboard"></i>
                                <p>No classes assigned yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Upcoming Events -->
            <div class="col-lg-4">
                <!-- Upcoming Events -->
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Upcoming Events</h5>
                        
                    </div>
                    <div class="card-body">
                        <?php if (!empty($upcomingEvents)): ?>
                            <?php foreach ($upcomingEvents as $event): ?>
                                <?php
                                $eventColor = $eventTypeColors[$event['event_type']] ?? 'secondary';
                                $eventIcon = $eventTypeIcons[$event['event_type']] ?? 'fas fa-calendar';
                                $eventDate = date('M j', strtotime($event['event_date']));
                                ?>
                                <div class="event-card" style="border-left-color: var(--<?php echo $eventColor; ?>-color)">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-<?php echo $eventColor; ?>">
                                            <i class="<?php echo $eventIcon; ?> me-1"></i>
                                            <?php echo ucfirst($event['event_type']); ?>
                                        </span>
                                        <span class="text-muted">
                                            <?php echo $eventDate; ?>
                                            <?php if (!empty($event['event_time'])): ?>
                                                <?php echo date('g:i a', strtotime($event['event_time'])); ?>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <h6 class="mb-1"><?php echo htmlspecialchars($event['title']); ?></h6>
                                    <?php if (!empty($event['description'])): ?>
                                        <p class="small text-muted mb-0"><?php echo htmlspecialchars(substr($event['description'], 0, 80)); ?>...</p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-calendar-plus"></i>
                                <p>No upcoming events</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Performance Chart -->
                <div class="card dashboard-card mt-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Class Performance Overview</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($classPerformanceData)): ?>
                            <div class="chart-selector">
                                <select id="classSelector" class="form-select form-select-sm">
                                    <?php foreach ($classPerformanceData as $className => $data): ?>
                                        <option value="<?php echo htmlspecialchars($className); ?>">
                                            <?php echo htmlspecialchars($className); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="chart-container">
                                <canvas id="performanceChart"></canvas>
                            </div>
                            <p class="small text-muted text-center mt-2">Average grades for selected class</p>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-chart-line"></i>
                                <p>No performance data available</p>
                                <small class="text-muted">Grades need to be entered to display performance data</small>
                            </div>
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
    
    <!-- Chart.js Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($classPerformanceData)): ?>
            // Prepare performance data for JavaScript
            const classPerformanceData = <?php echo json_encode($classPerformanceData); ?>;
            const chartColors = <?php echo json_encode($chartColors); ?>;
            
            // Initialize the chart
            let performanceChart = null;
            
            // Function to update the chart based on selected class
            function updatePerformanceChart(className) {
                const data = classPerformanceData[className];
                const ctx = document.getElementById('performanceChart').getContext('2d');
                
                // Destroy previous chart if it exists
                if (performanceChart) {
                    performanceChart.destroy();
                }
                
                // Create new chart
                performanceChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.subjects,
                        datasets: [{
                            label: 'Average Score %',
                            data: data.scores,
                            backgroundColor: chartColors.slice(0, data.subjects.length),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'Average Score (%)'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Subjects'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `Average: ${context.raw}%`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
            
            // Initialize with the first class
            const firstClassName = Object.keys(classPerformanceData)[0];
            document.getElementById('classSelector').value = firstClassName;
            updatePerformanceChart(firstClassName);
            
            // Add event listener for class selector
            document.getElementById('classSelector').addEventListener('change', function() {
                updatePerformanceChart(this.value);
            });
            <?php endif; ?>
            
            // Add animation to stat cards
            document.querySelectorAll('.stat-card').forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // Initialize cards with hidden state
            document.querySelectorAll('.stat-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease';
            });
        });
    </script>
</body>
</html>
