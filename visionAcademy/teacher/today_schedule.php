<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has teacher role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_TEACHER);

// Set page title
$pageTitle = "Today's Schedule";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get teacher details
$teacherDetails = [];
$todaySchedule = [];
$upcomingClasses = [];
$completedClasses = [];

// Current day and time
$currentDay = strtolower(date('l')); // monday, tuesday, etc.
$currentTime = date('H:i:s');
$currentDate = date('Y-m-d');
$currentDateTime = date('Y-m-d H:i:s');

try {
    // Get teacher details
    $stmt = $pdo->prepare("
        SELECT t.id as teacher_id, t.*, u.first_name, u.last_name, u.email, u.profile_picture
        FROM teachers t 
        JOIN users u ON t.user_id = u.id 
        WHERE t.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $teacherDetails = $stmt->fetch();
    
    // Make sure teacher_id is set in session
    if (!isset($_SESSION['teacher_id']) && $teacherDetails) {
        $_SESSION['teacher_id'] = $teacherDetails['teacher_id'];
    }

    // Get today's schedule for this teacher
    if (isset($_SESSION['teacher_id'])) {
        $stmt = $pdo->prepare("
            SELECT 
                cs.*,
                s.subject_name,
                s.subject_code,
                c.class_name,
                c.class_numeric,
                sec.section_name,
                CASE 
                    WHEN cs.start_time <= ? AND cs.end_time >= ? THEN 'current'
                    WHEN cs.start_time > ? THEN 'upcoming'
                    ELSE 'completed'
                END as class_status
            FROM class_schedules cs
            JOIN subjects s ON cs.subject_id = s.id
            JOIN classes c ON cs.class_id = c.id
            LEFT JOIN sections sec ON c.id = sec.class_id
            WHERE cs.teacher_id = ? 
            AND cs.day_of_week = ?
            ORDER BY cs.start_time
        ");
        $stmt->execute([
            $currentTime, $currentTime, $currentTime,
            $_SESSION['teacher_id'], $currentDay
        ]);
        $todaySchedule = $stmt->fetchAll();
        
        // Separate classes by status
        foreach ($todaySchedule as $class) {
            if ($class['class_status'] === 'current') {
                $currentClasses[] = $class;
            } elseif ($class['class_status'] === 'upcoming') {
                $upcomingClasses[] = $class;
            } else {
                $completedClasses[] = $class;
            }
        }
        
        // Get next class (first upcoming class)
        $nextClass = !empty($upcomingClasses) ? $upcomingClasses[0] : null;
        
        // Get remaining classes for this week (rest of today + remaining days)
        $stmt = $pdo->prepare("
            SELECT 
                cs.*,
                s.subject_name,
                s.subject_code,
                c.class_name,
                c.class_numeric,
                sec.section_name,
                cs.day_of_week
            FROM class_schedules cs
            JOIN subjects s ON cs.subject_id = s.id
            JOIN classes c ON cs.class_id = c.id
            LEFT JOIN sections sec ON cs.section_id = sec.id
            WHERE cs.teacher_id = ? 
            AND (
                (cs.day_of_week = ? AND cs.start_time > ?) 
                OR cs.day_of_week IN ('tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')
            )
            ORDER BY 
                FIELD(cs.day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'),
                cs.start_time
        ");

        $stmt->execute([
            $_SESSION['teacher_id'], 
            $currentDay, $currentTime
        ]);
        $nextWeekClasses = $stmt->fetchAll();
        
    }
} catch (PDOException $e) {
    error_log("Error fetching teacher schedule: " . $e->getMessage());
}

// Calculate time until next class
$timeUntilNextClass = null;
if (!empty($upcomingClasses)) {
    $nextClassTime = strtotime($upcomingClasses[0]['start_time']);
    $currentTimestamp = strtotime($currentTime);
    $timeDiff = $nextClassTime - $currentTimestamp;
    
    if ($timeDiff > 0) {
        $hours = floor($timeDiff / 3600);
        $minutes = floor(($timeDiff % 3600) / 60);
        $timeUntilNextClass = [];
        if ($hours > 0) $timeUntilNextClass[] = $hours . 'h';
        if ($minutes > 0) $timeUntilNextClass[] = $minutes . 'm';
        $timeUntilNextClass = implode(' ', $timeUntilNextClass);
    }
}

// Get day name for display
$dayDisplay = date('l, F j, Y');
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
            --success-color: #198754;
            --warning-color: #ffc107;
            --secondary-color: #6c757d;
            --info-color: #0dcaf0;
        }
        
        .schedule-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        
        .schedule-card:hover {
            transform: translateY(-2px);
        }
        
        .teacher-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        
        .class-card {
            border-left: 4px solid var(--primary-color);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            background: white;
            transition: all 0.3s;
        }
        
        .class-card.current {
            border-left-color: var(--success-color);
            background: linear-gradient(135deg, #d1edff 0%, #f8f9fa 100%);
            transform: scale(1.02);
        }
        
        .class-card.upcoming {
            border-left-color: var(--info-color);
        }
        
        .class-card.completed {
            border-left-color: var(--secondary-color);
            opacity: 0.8;
        }
        
        .status-badge {
            font-size: 0.7rem;
            padding: 0.4em 0.8em;
            border-radius: 20px;
        }
        
        .time-badge {
            background-color: #6c757d;
            color: white;
            font-size: 0.8rem;
            padding: 0.4em 0.8em;
            border-radius: 6px;
        }
        
        .subject-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.8em;
        }
        
        .next-class-card {
            background: linear-gradient(135deg, #fff3cd 0%, #f8f9fa 100%);
            border: 2px solid var(--warning-color);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .empty-schedule {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px dashed #dee2e6;
        }
        
        .schedule-section {
            margin-bottom: 30px;
        }
        
        .section-header {
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: var(--primary-color);
        }
        
        .class-time {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }
        
        .class-duration {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .room-info {
            background-color: var(--info-color);
            color: white;
            font-size: 0.7rem;
            padding: 0.3em 0.6em;
            border-radius: 4px;
        }
        
        .countdown-timer {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--warning-color);
            text-align: center;
            padding: 10px;
            background: #fff3cd;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .teacher-header {
                padding: 20px 15px;
            }
            
            .class-card {
                padding: 15px;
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
                <h2 class="h3 mb-4">
                    <i class="fas fa-calendar-day me-2"></i>Today's Schedule
                </h2>
            </div>
        </div>

        <!-- Teacher Header -->
        <div class="teacher-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="mb-2">Good <?php echo (date('H') < 12) ? 'Morning' : ((date('H') < 17) ? 'Afternoon' : 'Evening'); ?>, <?php echo htmlspecialchars($teacherDetails['first_name']); ?>!</h3>
                    <p class="mb-0">
                        <i class="fas fa-calendar me-1"></i>
                        <?php echo $dayDisplay; ?> |
                        <i class="fas fa-clock me-1 ms-2"></i>
                        <?php echo date('g:i A'); ?>
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <img src="<?php echo !empty($teacherDetails['profile_picture']) ? '../' . PROFILE_PIC_PATH . $teacherDetails['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                             alt="Profile" class="rounded-circle me-3" style="width: 60px; height: 60px; object-fit: cover;">
                        <div class="text-start">
                            <div class="fw-bold"><?php echo htmlspecialchars($teacherDetails['first_name'] . ' ' . $teacherDetails['last_name']); ?></div>
                            <small>Teacher ID: <?php echo htmlspecialchars($teacherDetails['teacher_id'] ?? 'N/A'); ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Next Class Countdown -->
        <?php if (!empty($upcomingClasses) && $timeUntilNextClass): ?>
            <div class="countdown-timer">
                <i class="fas fa-clock me-2"></i>
                Next class in: <?php echo $timeUntilNextClass; ?>
            </div>
        <?php endif; ?>

        <!-- Current Class (if any) -->
        <?php if (!empty($currentClasses)): ?>
            <div class="schedule-section">
                <h4 class="section-header">
                    <i class="fas fa-play-circle text-success me-2"></i>
                    Currently Teaching
                </h4>
                <?php foreach ($currentClasses as $class): ?>
                    <div class="class-card current">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-success status-badge me-2">
                                        <i class="fas fa-play me-1"></i>IN PROGRESS
                                    </span>
                                    <span class="badge bg-primary subject-badge">
                                        <?php echo htmlspecialchars($class['subject_code']); ?>
                                    </span>
                                </div>
                                <h5 class="mb-1"><?php echo htmlspecialchars($class['subject_name']); ?></h5>
                                <p class="mb-1">
                                    <i class="fas fa-users me-1"></i>
                                    <?php echo htmlspecialchars($class['class_name']); ?>
                                    <?php if (!empty($class['section_name'])): ?>
                                        - Section <?php echo htmlspecialchars($class['section_name']); ?>
                                    <?php endif; ?>
                                </p>
                                <div class="class-time">
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo date('g:i A', strtotime($class['start_time'])); ?> - 
                                    <?php echo date('g:i A', strtotime($class['end_time'])); ?>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <?php if (!empty($class['room_number'])): ?>
                                    <span class="room-info me-2">
                                        <i class="fas fa-door-open me-1"></i>
                                        <?php echo htmlspecialchars($class['room_number']); ?>
                                    </span>
                                <?php endif; ?>
                                <div class="mt-2">
                                    <a href="../teacher/manage_attendance.php?class_id=<?php echo $class['class_id']; ?>&subject_id=<?php echo $class['subject_id']; ?>" 
                                       class="btn btn-success btn-sm">
                                        <i class="fas fa-clipboard-check me-1"></i>Take Attendance
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Upcoming Classes -->
        <?php if (!empty($upcomingClasses)): ?>
            <div class="schedule-section">
                <h4 class="section-header">
                    <i class="fas fa-arrow-right text-info me-2"></i>
                    Upcoming Classes
                </h4>
                <?php foreach ($upcomingClasses as $class): ?>
                    <div class="class-card upcoming">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-info status-badge me-2">
                                        <i class="fas fa-clock me-1"></i>UPCOMING
                                    </span>
                                    <span class="badge bg-primary subject-badge">
                                        <?php echo htmlspecialchars($class['subject_code']); ?>
                                    </span>
                                </div>
                                <h5 class="mb-1"><?php echo htmlspecialchars($class['subject_name']); ?></h5>
                                <p class="mb-1">
                                    <i class="fas fa-users me-1"></i>
                                    <?php echo htmlspecialchars($class['class_name']); ?>
                                    <?php if (!empty($class['section_name'])): ?>
                                        - Section <?php echo htmlspecialchars($class['section_name']); ?>
                                    <?php endif; ?>
                                </p>
                                <div class="class-time">
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo date('g:i A', strtotime($class['start_time'])); ?> - 
                                    <?php echo date('g:i A', strtotime($class['end_time'])); ?>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <?php if (!empty($class['room_number'])): ?>
                                    <span class="room-info">
                                        <i class="fas fa-door-open me-1"></i>
                                        <?php echo htmlspecialchars($class['room_number']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Completed Classes -->
        <?php if (!empty($completedClasses)): ?>
            <div class="schedule-section">
                <h4 class="section-header">
                    <i class="fas fa-check-circle text-secondary me-2"></i>
                    Completed Today
                </h4>
                <?php foreach ($completedClasses as $class): ?>
                    <div class="class-card completed">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-secondary status-badge me-2">
                                        <i class="fas fa-check me-1"></i>COMPLETED
                                    </span>
                                    <span class="badge bg-primary subject-badge">
                                        <?php echo htmlspecialchars($class['subject_code']); ?>
                                    </span>
                                </div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($class['subject_name']); ?></h6>
                                <p class="mb-1 text-muted">
                                    <i class="fas fa-users me-1"></i>
                                    <?php echo htmlspecialchars($class['class_name']); ?>
                                    <?php if (!empty($class['section_name'])): ?>
                                        - Section <?php echo htmlspecialchars($class['section_name']); ?>
                                    <?php endif; ?>
                                </p>
                                <div class="class-time text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo date('g:i A', strtotime($class['start_time'])); ?> - 
                                    <?php echo date('g:i A', strtotime($class['end_time'])); ?>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <?php if (!empty($class['room_number'])): ?>
                                    <span class="room-info">
                                        <i class="fas fa-door-open me-1"></i>
                                        <?php echo htmlspecialchars($class['room_number']); ?>
                                    </span>
                                <?php endif; ?>
                                <div class="mt-2">
                                    <a href="../teacher/manage_grades.php?class_id=<?php echo $class['class_id']; ?>&subject_id=<?php echo $class['subject_id']; ?>" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-edit me-1"></i>Enter Grades
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- No Classes Today -->
        <?php if (empty($todaySchedule)): ?>
            <div class="empty-schedule">
                <i class="fas fa-calendar-times fa-3x mb-3 text-muted"></i>
                <h4>No Classes Scheduled Today</h4>
                <p class="mb-3">You don't have any classes scheduled for <?php echo $dayDisplay; ?>.</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="view_schedule.php" class="btn btn-primary">
                        <i class="fas fa-calendar-alt me-2"></i>View Weekly Schedule
                    </a>
                    <a href="dashboard.php" class="btn btn-outline-secondary">
                        <i class="fas fa-tachometer-alt me-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Next Week Classes Preview -->
        <?php if (!empty($nextWeekClasses)): ?>
            <div class="schedule-card mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-week me-2"></i>
                        Upcoming This Week
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($nextWeekClasses as $class): ?>
                            <div class="col-lg-6 mb-3">
                                <div class="d-flex align-items-center p-3 border rounded">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($class['subject_name']); ?></h6>
                                        <p class="mb-1 small text-muted">
                                            <?php echo htmlspecialchars($class['class_name']); ?>
                                            <?php if (!empty($class['section_name'])): ?>
                                                - Section <?php echo htmlspecialchars($class['section_name']); ?>
                                            <?php endif; ?>
                                        </p>
                                        <div class="small">
                                            <span class="text-primary">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?php echo ucfirst($class['day_of_week']); ?>
                                            </span>
                                            <span class="text-muted ms-2">
                                                <i class="fas fa-clock me-1"></i>
                                                <?php echo date('g:i A', strtotime($class['start_time'])); ?> - 
                                                <?php echo date('g:i A', strtotime($class['end_time'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <?php if (!empty($class['room_number'])): ?>
                                        <span class="room-info ms-2">
                                            <?php echo htmlspecialchars($class['room_number']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="schedule-card">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">
                            <i class="fas fa-bolt me-2"></i>
                            Quick Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3 col-sm-6">
                                <a href="view_schedule.php" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-calendar-alt me-2"></i>Full Schedule
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="manage_attendance.php" class="btn btn-outline-success w-100">
                                    <i class="fas fa-clipboard-check me-2"></i>Take Attendance
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="manage_grades.php" class="btn btn-outline-info w-100">
                                    <i class="fas fa-edit me-2"></i>Enter Grades
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="dashboard.php" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-arrow-left me-2"></i>Dashboard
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
            // Auto-refresh the page every 5 minutes to update class status
            setTimeout(() => {
                window.location.reload();
            }, 5 * 60 * 1000); // 5 minutes
            
            // Add click handlers for class cards
            const classCards = document.querySelectorAll('.class-card');
            classCards.forEach(card => {
                card.style.cursor = 'pointer';
                card.addEventListener('click', function() {
                    const attendanceBtn = this.querySelector('a.btn-success');
                    if (attendanceBtn) {
                        attendanceBtn.click();
                    }
                });
            });
            
            // Update time display every minute
            function updateTime() {
                const timeElements = document.querySelectorAll('.current-time');
                const now = new Date();
                timeElements.forEach(el => {
                    el.textContent = now.toLocaleTimeString('en-US', { 
                        hour: 'numeric', 
                        minute: '2-digit',
                        hour12: true 
                    });
                });
            }
            
            setInterval(updateTime, 60000); // Update every minute
        });
    </script>
</body>
</html>
