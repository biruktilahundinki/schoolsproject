<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has teacher role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_TEACHER);

// Set page title
$pageTitle = "My Full Schedule";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get teacher details
$teacherDetails = [];
$teachingSchedule = [];
$upcomingClasses = [];
$currentDay = strtolower(date('l')); // Get current day name in lowercase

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

    // Get teacher's full schedule
    // Get teacher's full schedule
    $stmt = $pdo->prepare("
        SELECT 
            cs.*,
            s.subject_name, 
            s.subject_code,
            c.class_name,
            c.class_numeric,
            sec.section_name,
            COUNT(DISTINCT st.id) as student_count
        FROM class_schedules cs
        JOIN subjects s ON cs.subject_id = s.id
        JOIN classes c ON cs.class_id = c.id
        LEFT JOIN sections sec ON cs.section_id = sec.id
        LEFT JOIN students st ON c.id = st.class_id
        WHERE cs.teacher_id = ?
        GROUP BY cs.id, cs.class_id, cs.day_of_week, cs.period_number
        ORDER BY 
            FIELD(cs.day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'),
            cs.period_number
    ");

    $stmt->execute([$_SESSION['teacher_id']]);
    $teachingSchedule = $stmt->fetchAll();


    // Get today's classes for quick overview
    $stmt = $pdo->prepare("
        SELECT 
            cs.*,
            s.subject_name, 
            s.subject_code,
            c.class_name,
            c.class_numeric,
            sec.section_name
        FROM class_schedules cs
        JOIN subjects s ON cs.subject_id = s.id
        JOIN classes c ON cs.class_id = c.id
        LEFT JOIN sections sec ON cs.section_id = sec.id
        WHERE cs.teacher_id = ? 
        AND cs.day_of_week = ?
        ORDER BY cs.period_number
    ");

    $stmt->execute([$_SESSION['teacher_id'], $currentDay]);
    $upcomingClasses = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Error fetching teacher schedule: " . $e->getMessage());
}

// Organize schedule by day
$scheduleByDay = [
    'monday' => [],
    'tuesday' => [],
    'wednesday' => [],
    'thursday' => [],
    'friday' => []
];

foreach ($teachingSchedule as $class) {
    $scheduleByDay[$class['day_of_week']][] = $class;
}

// Define periods for display
$periods = range(1, 8);
$periodTimes = [
    1 => '08:00 - 08:45',
    2 => '08:45 - 09:30',
    3 => '09:30 - 10:15',
    4 => '10:15 - 11:00',
    5 => '11:00 - 11:45',
    6 => '11:45 - 12:30',
    7 => '13:30 - 14:15',
    8 => '14:15 - 15:00'
];

// Calculate teaching statistics
$totalClasses = count($teachingSchedule);
$classesPerDay = [];
$subjectsTaught = [];

foreach ($teachingSchedule as $class) {
    // Count classes per day
    $day = $class['day_of_week'];
    if (!isset($classesPerDay[$day])) {
        $classesPerDay[$day] = 0;
    }
    $classesPerDay[$day]++;
    
    // Track subjects taught
    $subjectKey = $class['subject_id'];
    if (!isset($subjectsTaught[$subjectKey])) {
        $subjectsTaught[$subjectKey] = [
            'name' => $class['subject_name'],
            'code' => $class['subject_code'],
            'count' => 0
        ];
    }
    $subjectsTaught[$subjectKey]['count']++;
}

// Get current period based on time
function getCurrentPeriod() {
    $currentHour = (int)date('H');
    $currentMinute = (int)date('i');
    $currentTime = $currentHour * 100 + $currentMinute;
    
    if ($currentTime >= 800 && $currentTime < 845) return 1;
    if ($currentTime >= 845 && $currentTime < 930) return 2;
    if ($currentTime >= 930 && $currentTime < 1015) return 3;
    if ($currentTime >= 1015 && $currentTime < 1100) return 4;
    if ($currentTime >= 1100 && $currentTime < 1145) return 5;
    if ($currentTime >= 1145 && $currentTime < 1230) return 6;
    if ($currentTime >= 1330 && $currentTime < 1415) return 7;
    if ($currentTime >= 1415 && $currentTime < 1500) return 8;
    
    return null;
}

$currentPeriod = getCurrentPeriod();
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
        
        .schedule-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .schedule-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .schedule-table {
            margin-bottom: 0;
        }
        
        .schedule-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
        }
        
        .schedule-table td {
            vertical-align: middle;
        }
        
        .period-header {
            background-color: #e9ecef;
            font-weight: 600;
            text-align: center;
            width: 80px;
        }
        
        .day-header {
            background-color: #0d6efd;
            color: white;
            text-align: center;
            font-weight: 600;
        }
        
        .current-day {
            background-color: #ffc107 !important;
            color: #000 !important;
            font-weight: bold;
        }
        
        .current-period {
            background-color: #d1edff !important;
            border: 2px solid #0d6efd !important;
        }
        
        .schedule-cell {
            min-height: 100px;
            padding: 10px;
            border: 1px solid #dee2e6;
            transition: all 0.3s;
        }
        
        .schedule-cell:hover {
            background-color: #f8f9fa;
            transform: scale(1.02);
        }
        
        .class-info {
            text-align: center;
        }
        
        .subject-name {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 3px;
        }
        
        .class-name {
            font-size: 0.8rem;
            color: #495057;
            margin-bottom: 3px;
        }
        
        .time-room {
            font-size: 0.75rem;
            color: #6c757d;
        }
        
        .room-badge {
            background-color: #e9ecef;
            color: #495057;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.7rem;
        }
        
        .empty-slot {
            background-color: #f8f9fa;
            color: #6c757d;
            text-align: center;
            font-style: italic;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100px;
        }
        
        .today-classes {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .class-card {
            border-left: 4px solid #0d6efd;
            padding: 15px;
            margin-bottom: 10px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .class-card.current {
            border-left-color: #ffc107;
            background: #fff3cd;
        }
        
        .subject-badge {
            background-color: #0d6efd;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            margin-right: 5px;
        }
        
        @media (max-width: 768px) {
            .schedule-table {
                font-size: 0.8rem;
            }
            
            .schedule-cell {
                min-height: 80px;
                padding: 5px;
            }
            
            .subject-name {
                font-size: 0.8rem;
            }
            
            .class-name {
                font-size: 0.7rem;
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
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">My Schedule</li>
                    </ol>
                </nav>
                
                <h2 class="h3 mb-4">My Teaching Schedule</h2>
            </div>
        </div>

        <!-- Teacher Info Header -->
        <div class="schedule-container mb-4">
            <div class="schedule-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="mb-2">
                            <i class="fas fa-chalkboard-teacher me-2"></i>
                            <?php echo htmlspecialchars($teacherDetails['first_name'] . ' ' . $teacherDetails['last_name']); ?>
                        </h3>
                        <p class="mb-0">
                            Teacher ID: <?php echo htmlspecialchars($teacherDetails['id']); ?> | 
                            Total Classes: <?php echo $totalClasses; ?> | 
                            Subjects: <?php echo count($subjectsTaught); ?>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="bg-white text-dark rounded p-3 d-inline-block">
                            <div class="fw-bold">Today: <?php echo ucfirst($currentDay); ?></div>
                            <div class="small">Current Period: <?php echo $currentPeriod ? "Period $currentPeriod" : 'No class'; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $totalClasses; ?></div>
                    <div class="stats-label">Total Weekly Classes</div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo count($subjectsTaught); ?></div>
                    <div class="stats-label">Subjects Taught</div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stats-card">
                    <div class="stats-number">
                        <?php
                        $uniqueClasses = [];
                        foreach ($teachingSchedule as $class) {
                            $uniqueClasses[$class['class_id']] = true;
                        }
                        echo count($uniqueClasses);
                        ?>
                    </div>
                    <div class="stats-label">Different Classes</div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stats-card">
                    <div class="stats-number">
                        <?php
                        $busiestDay = '';
                        $maxClasses = 0;
                        foreach ($classesPerDay as $day => $count) {
                            if ($count > $maxClasses) {
                                $maxClasses = $count;
                                $busiestDay = $day;
                            }
                        }
                        echo $maxClasses;
                        ?>
                    </div>
                    <div class="stats-label">Busiest Day (<?php echo ucfirst($busiestDay); ?>)</div>
                </div>
            </div>
        </div>

        <!-- Today's Classes -->
        <?php if (!empty($upcomingClasses)): ?>
            <div class="today-classes">
                <h5 class="mb-3">
                    <i class="fas fa-calendar-day me-2"></i>
                    Today's Classes (<?php echo ucfirst($currentDay); ?>)
                </h5>
                <div class="row">
                    <?php foreach ($upcomingClasses as $class): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="class-card <?php echo ($currentPeriod == $class['period_number']) ? 'current' : ''; ?>">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="subject-badge"><?php echo htmlspecialchars($class['subject_code']); ?></span>
                                    <strong>Period <?php echo $class['period_number']; ?></strong>
                                </div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($class['subject_name']); ?></h6>
                                <p class="mb-1 small">
                                    <?php echo htmlspecialchars($class['class_name']); ?>
                                    <?php if (!empty($class['section_name'])): ?>
                                        - Section <?php echo htmlspecialchars($class['section_name']); ?>
                                    <?php endif; ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="time-room">
                                        <?php echo date('g:i A', strtotime($class['start_time'])); ?> - 
                                        <?php echo date('g:i A', strtotime($class['end_time'])); ?>
                                    </span>
                                    <span class="room-badge"><?php echo htmlspecialchars($class['room_number']); ?></span>
                                </div>
                                <?php if ($currentPeriod == $class['period_number']): ?>
                                    <div class="mt-2">
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-clock me-1"></i> Current Class
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                No classes scheduled for today (<?php echo ucfirst($currentDay); ?>).
            </div>
        <?php endif; ?>

        <!-- Full Weekly Schedule -->
        <div class="schedule-container">
            <div class="p-4">
                <h5 class="mb-3">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Full Weekly Schedule
                </h5>

                <div class="table-responsive">
                    <table class="table table-bordered schedule-table">
                        <thead>
                            <tr>
                                <th class="period-header">Period</th>
                                <th class="period-header">Time</th>
                                <?php foreach (array_keys($scheduleByDay) as $day): ?>
                                    <th class="day-header <?php echo ($day === $currentDay) ? 'current-day' : ''; ?>">
                                        <?php echo ucfirst($day); ?>
                                        <?php if ($day === $currentDay): ?>
                                            <br><small class="fw-normal">Today</small>
                                        <?php endif; ?>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($periods as $period): ?>
                                <tr>
                                    <td class="period-header"><?php echo $period; ?></td>
                                    <td class="period-header">
                                        <small><?php echo $periodTimes[$period]; ?></small>
                                    </td>
                                    
                                    <?php foreach (array_keys($scheduleByDay) as $day): ?>
                                        <?php
                                        $class = null;
                                        foreach ($scheduleByDay[$day] as $scheduleItem) {
                                            if ($scheduleItem['period_number'] == $period) {
                                                $class = $scheduleItem;
                                                break;
                                            }
                                        }
                                        ?>
                                        
                                        <td class="schedule-cell <?php echo ($day === $currentDay && $period === $currentPeriod) ? 'current-period' : ''; ?>">
                                            <?php if ($class): ?>
                                                <div class="class-info">
                                                    <div class="subject-name">
                                                        <?php echo htmlspecialchars($class['subject_name']); ?>
                                                    </div>
                                                    <div class="class-name">
                                                        <?php echo htmlspecialchars($class['class_name']); ?>
                                                        <?php if (!empty($class['section_name'])): ?>
                                                            - Sec <?php echo htmlspecialchars($class['section_name']); ?>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="time-room mt-2">
                                                        <div>
                                                            <?php echo date('g:i A', strtotime($class['start_time'])); ?> - 
                                                            <?php echo date('g:i A', strtotime($class['end_time'])); ?>
                                                        </div>
                                                        <div class="mt-1">
                                                            <span class="room-badge">
                                                                <i class="fas fa-door-open me-1"></i>
                                                                <?php echo htmlspecialchars($class['room_number']); ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <?php if ($class['student_count'] > 0): ?>
                                                        <div class="mt-2">
                                                            <small class="text-muted">
                                                                <i class="fas fa-users me-1"></i>
                                                                <?php echo $class['student_count']; ?> students
                                                            </small>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="empty-slot">
                                                    <span class="text-muted">Free Period</span>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Subjects Taught -->
        <div class="card mt-4">
            <div class="card-header bg-white">
                <h6 class="card-title mb-0">
                    <i class="fas fa-book me-2"></i>Subjects I Teach
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($subjectsTaught as $subject): ?>
                        <div class="col-md-4 col-lg-3 mb-3">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div>
                                    <div class="fw-bold"><?php echo htmlspecialchars($subject['name']); ?></div>
                                    <small class="text-muted"><?php echo $subject['count']; ?> classes/week</small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white">
                        <h6 class="card-title mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="manage_attendance.php" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-clipboard-check me-2"></i> Take Attendance
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="manage_grades.php" class="btn btn-outline-success w-100">
                                    <i class="fas fa-tasks me-2"></i> Manage Grades
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="view_students.php" class="btn btn-outline-info w-100">
                                    <i class="fas fa-user-graduate me-2"></i> View Students
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="dashboard.php" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                                </a>
                            </div>
                        </div>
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
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-refresh the page every 5 minutes to update current period
            setTimeout(function() {
                window.location.reload();
            }, 5 * 60 * 1000); // 5 minutes
            
            // Highlight current period with animation
            const currentPeriodCells = document.querySelectorAll('.current-period');
            currentPeriodCells.forEach(cell => {
                cell.style.animation = 'pulse 2s infinite';
            });
            
            // Add CSS for pulse animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes pulse {
                    0% { background-color: #d1edff; }
                    50% { background-color: #e3f2fd; }
                    100% { background-color: #d1edff; }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>