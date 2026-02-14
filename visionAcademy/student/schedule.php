<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has student role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

// Set page title
$pageTitle = "My Class Schedule";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student details and timetable
$studentDetails = [];
$timetable = [];
$weekDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];

try {
    // Get student details
    $stmt = $pdo->prepare("
        SELECT s.*, u.first_name, u.last_name, c.class_name, c.id as class_id,
               s.id as student_id,
               sec.section_name
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        WHERE s.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $studentDetails = $stmt->fetch();
    
    if ($studentDetails && !empty($studentDetails['class_id'])) {
        // Get class timetable from class_schedules table
        $stmt = $pdo->prepare("
            SELECT cs.*, s.subject_name, s.subject_code, 
                   u.first_name as teacher_first_name, u.last_name as teacher_last_name,
                   t.id as teacher_id
            FROM class_schedules cs
            JOIN subjects s ON cs.subject_id = s.id
            JOIN teachers t ON cs.teacher_id = t.id
            JOIN users u ON t.user_id = u.id
            WHERE cs.class_id = ?
            AND (cs.section_id IS NULL OR cs.section_id = ?)
            ORDER BY 
                FIELD(cs.day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'),
                cs.start_time
        ");
        $stmt->execute([$studentDetails['class_id'], $studentDetails['section_id']]);
        $timetableData = $stmt->fetchAll();
        
        // Organize timetable by day and period
        foreach ($timetableData as $period) {
            $timetable[$period['day_of_week']][] = $period;
        }
        
        // Sort periods by start time for each day
        foreach ($timetable as $day => $periods) {
            usort($timetable[$day], function($a, $b) {
                return strtotime($a['start_time']) - strtotime($b['start_time']);
            });
        }
    }
} catch (PDOException $e) {
    error_log("Error fetching student timetable: " . $e->getMessage());
}

// Get current week information
$currentWeek = date('W');
$currentYear = date('Y');
$weekStart = date('Y-m-d', strtotime('monday this week'));
$weekEnd = date('Y-m-d', strtotime('friday this week'));

// Get today's schedule
$today = strtolower(date('l'));
$todaySchedule = $timetable[$today] ?? [];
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
            margin-bottom: 20px;
        }
        
        .schedule-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
        }
        
        .student-info-card {
            background: linear-gradient(135deg, #198754 0%, #157347 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .today-highlight {
            border: 3px solid var(--warning-color);
            box-shadow: 0 0 15px rgba(255, 193, 7, 0.3);
        }
        
        .period-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 12px;
            transition: all 0.3s;
            background: white;
        }
        
        .period-card:hover {
            background-color: #f8f9fa;
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .period-card.current {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border-color: var(--warning-color);
        }
        
        .day-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 15px;
            border-radius: 8px 8px 0 0;
            margin-bottom: 15px;
        }
        
        .day-header.today {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        }
        
        .subject-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }
        
        .time-badge {
            background-color: #6c757d;
            color: white;
            font-size: 0.7rem;
            padding: 0.3em 0.5em;
            border-radius: 4px;
        }
        
        .time-badge.current {
            background-color: var(--warning-color);
            color: #000;
        }
        
        .empty-period {
            text-align: center;
            padding: 30px 20px;
            color: #6c757d;
            font-style: italic;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px dashed #dee2e6;
        }
        
        .teacher-info {
            font-size: 0.8rem;
            color: #6c757d;
            margin-bottom: 3px;
        }
        
        .room-badge {
            background-color: var(--info-color);
            color: white;
            font-size: 0.7rem;
            padding: 0.3em 0.5em;
            border-radius: 4px;
        }
        
        .period-time {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }
        
        .week-navigation {
            background: #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .today-schedule {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .current-period-indicator {
            background: var(--warning-color);
            color: #000;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 10px;
        }
        
        @media (max-width: 768px) {
            .period-card {
                padding: 10px;
            }
            
            .schedule-header {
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
                    <i class="fas fa-calendar-alt me-2"></i>My Class Schedule
                </h2>
            </div>
        </div>

        <!-- Student Information -->
        <?php if ($studentDetails): ?>
            <div class="student-info-card">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-2">
                            <i class="fas fa-user-graduate me-2"></i>
                            <?php echo htmlspecialchars($studentDetails['first_name'] . ' ' . $studentDetails['last_name']); ?>
                        </h4>
                        <p class="mb-0">
                            <i class="fas fa-id-card me-1"></i>
                            Student ID: <?php echo htmlspecialchars($studentDetails['student_id']); ?> |
                            <i class="fas fa-school me-1 ms-2"></i>
                            Class: <?php echo htmlspecialchars($studentDetails['class_name'] ?? 'Not assigned'); ?>
                            <?php if (!empty($studentDetails['section_name'])): ?>
                                - Section <?php echo htmlspecialchars($studentDetails['section_name']); ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <span class="badge bg-light text-dark fs-6">
                            <i class="fas fa-calendar-week me-2"></i>
                            Weekly Timetable
                        </span>
                    </div>
                </div>
            </div>

            <!-- Week Information -->
            <div class="week-navigation">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h6 class="mb-1">
                            <i class="fas fa-calendar me-2"></i>
                            Week <?php echo $currentWeek; ?> of <?php echo $currentYear; ?>
                        </h6>
                        <p class="mb-0 text-muted">
                            <?php echo date('F j', strtotime($weekStart)); ?> - <?php echo date('F j, Y', strtotime($weekEnd)); ?>
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            Last updated: <?php echo date('F j, Y g:i A'); ?>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Today's Schedule Highlight -->
            <?php if (!empty($todaySchedule)): ?>
                <div class="today-schedule">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 text-warning">
                            <i class="fas fa-sun me-2"></i>
                            Today's Schedule (<?php echo ucfirst($today); ?>)
                        </h5>
                        <span class="badge bg-warning text-dark">
                            <?php echo count($todaySchedule); ?> Classes
                        </span>
                    </div>
                    
                    <div class="row g-3">
                        <?php 
                        $currentTime = date('H:i:s');
                        $hasCurrentClass = false;
                        ?>
                        
                        <?php foreach ($todaySchedule as $period): ?>
                            <?php
                            $isCurrent = ($currentTime >= $period['start_time'] && $currentTime <= $period['end_time']);
                            $hasCurrentClass = $hasCurrentClass || $isCurrent;
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="period-card <?php echo $isCurrent ? 'current' : ''; ?>">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="flex-grow-1">
                                            <div class="period-time">
                                                <i class="fas fa-clock me-1"></i>
                                                <?php echo date('g:i A', strtotime($period['start_time'])); ?> - 
                                                <?php echo date('g:i A', strtotime($period['end_time'])); ?>
                                                <?php if ($isCurrent): ?>
                                                    <span class="current-period-indicator">
                                                        <i class="fas fa-play me-1"></i>NOW
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="badge bg-primary subject-badge me-2">
                                                    <?php echo htmlspecialchars($period['subject_code']); ?>
                                                </span>
                                                <h6 class="mb-0"><?php echo htmlspecialchars($period['subject_name']); ?></h6>
                                            </div>
                                        </div>
                                        <?php if (!empty($period['room_number'])): ?>
                                            <span class="room-badge ms-2">
                                                <i class="fas fa-door-open me-1"></i>
                                                <?php echo htmlspecialchars($period['room_number']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if (!empty($period['teacher_first_name'])): ?>
                                        <div class="teacher-info">
                                            <i class="fas fa-chalkboard-teacher me-1"></i>
                                            <?php echo htmlspecialchars($period['teacher_first_name'] . ' ' . $period['teacher_last_name']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if (!$hasCurrentClass && $currentTime < end($todaySchedule)['end_time']): ?>
                        <div class="text-center mt-3">
                            <p class="text-muted mb-0">
                                <i class="fas fa-info-circle me-1"></i>
                                <?php
                                $nextClass = null;
                                foreach ($todaySchedule as $period) {
                                    if ($currentTime < $period['start_time']) {
                                        $nextClass = $period;
                                        break;
                                    }
                                }
                                if ($nextClass): ?>
                                    Next class: <strong><?php echo htmlspecialchars($nextClass['subject_name']); ?></strong> 
                                    at <?php echo date('g:i A', strtotime($nextClass['start_time'])); ?>
                                <?php else: ?>
                                    No more classes today
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center py-4">
                    <i class="fas fa-calendar-times fa-2x mb-3"></i>
                    <h5>No Classes Today</h5>
                    <p class="mb-0">You have no classes scheduled for today (<?php echo ucfirst($today); ?>).</p>
                </div>
            <?php endif; ?>

            <!-- Weekly Timetable -->
            <div class="schedule-container">
                <div class="schedule-header">
                    <h4 class="mb-0">
                        <i class="fas fa-calendar-week me-2"></i>
                        Weekly Timetable
                    </h4>
                    <p class="mb-0">Complete schedule for the week</p>
                </div>
                
                <div class="p-4">
                    <div class="row">
                        <?php foreach ($weekDays as $day): ?>
                            <div class="col-xxl-4 col-lg-6 col-md-12 mb-4">
                                <div class="card h-100 <?php echo $day === $today ? 'today-highlight' : ''; ?>">
                                    <div class="day-header <?php echo $day === $today ? 'today' : ''; ?>">
                                        <h5 class="mb-0 text-center">
                                            <i class="fas fa-calendar-day me-2"></i>
                                            <?php echo ucfirst($day); ?>
                                            <?php if ($day === $today): ?>
                                                <span class="badge bg-warning text-dark ms-2">TODAY</span>
                                            <?php endif; ?>
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <?php if (!empty($timetable[$day])): ?>
                                            <?php foreach ($timetable[$day] as $period): ?>
                                                <div class="period-card">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <div class="flex-grow-1">
                                                            <div class="period-time">
                                                                <i class="fas fa-clock me-1"></i>
                                                                <?php echo date('g:i A', strtotime($period['start_time'])); ?> - 
                                                                <?php echo date('g:i A', strtotime($period['end_time'])); ?>
                                                            </div>
                                                            <div class="d-flex align-items-center mb-2">
                                                                <span class="badge bg-primary subject-badge me-2">
                                                                    <?php echo htmlspecialchars($period['subject_code']); ?>
                                                                </span>
                                                                <h6 class="mb-0"><?php echo htmlspecialchars($period['subject_name']); ?></h6>
                                                            </div>
                                                        </div>
                                                        <?php if (!empty($period['room_number'])): ?>
                                                            <span class="room-badge ms-2">
                                                                <i class="fas fa-door-open me-1"></i>
                                                                <?php echo htmlspecialchars($period['room_number']); ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <?php if (!empty($period['teacher_first_name'])): ?>
                                                        <div class="teacher-info">
                                                            <i class="fas fa-chalkboard-teacher me-1"></i>
                                                            <?php echo htmlspecialchars($period['teacher_first_name'] . ' ' . $period['teacher_last_name']); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="empty-period">
                                                <i class="fas fa-calendar-times fa-2x mb-3"></i>
                                                <h6>No Classes</h6>
                                                <p class="mb-0">No classes scheduled</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Schedule Information -->
            <div class="card mt-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Schedule Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-clock me-2"></i>Daily Routine
                            </h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <strong>Morning Sessions:</strong> 8:00 AM - 12:30 PM
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-utensils text-info me-2"></i>
                                    <strong>Lunch Break:</strong> 12:30 PM - 1:30 PM
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <strong>Afternoon Sessions:</strong> 1:30 PM - 3:00 PM
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>Important Notes
                            </h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-info-circle text-info me-2"></i>
                                    Arrive 5 minutes before class starts
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-info-circle text-info me-2"></i>
                                    Bring required materials for each class
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-info-circle text-info me-2"></i>
                                    Check for schedule updates regularly
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="alert alert-warning text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
                <h4>Student Information Not Found</h4>
                <p class="mb-3">Unable to retrieve your student information. Please contact the administration.</p>
                <a href="dashboard.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-refresh the page every 15 minutes to get updated schedules
            setTimeout(() => {
                window.location.reload();
            }, 15 * 60 * 1000); // 15 minutes
            
            // Highlight current period with animation
            const currentPeriods = document.querySelectorAll('.period-card.current');
            currentPeriods.forEach(period => {
                setInterval(() => {
                    period.style.boxShadow = '0 0 10px rgba(255, 193, 7, 0.5)';
                    setTimeout(() => {
                        period.style.boxShadow = '';
                    }, 1000);
                }, 2000);
            });
            
            // Add click effect to period cards
            const periodCards = document.querySelectorAll('.period-card');
            periodCards.forEach(card => {
                card.style.cursor = 'pointer';
                card.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });
        });
    </script>
</body>
</html>
