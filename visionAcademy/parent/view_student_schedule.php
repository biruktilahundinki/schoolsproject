<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has parent role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_PARENT);

// Set page title
$pageTitle = "Student Schedule";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student_id from query parameter
$student_id = $_GET['student_id'] ?? '';
$selectedStudent = null;
$timetable = [];
$weekDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];

// Get parent's linked students
$linkedStudents = [];
try {
    $stmt = $pdo->prepare("
        SELECT s.id, s.id as student_id, u.first_name, u.last_name, c.class_name, c.id as class_id, s.section_id, sec.section_name
        FROM parent_students ps
        JOIN parents p ON ps.parent_id = p.id
        JOIN students s ON ps.student_id = s.id
        JOIN users u ON s.user_id = u.id
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN sections sec ON s.section_id = sec.id
        WHERE p.user_id = ?
        ORDER BY u.first_name, u.last_name
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $linkedStudents = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching linked students: " . $e->getMessage());
}

// If no student selected and parent has students, select the first one
if (empty($student_id) && !empty($linkedStudents)) {
    $student_id = $linkedStudents[0]['id'];
}

// Get selected student details and timetable
if (!empty($student_id)) {
    try {
        $stmt = $pdo->prepare("
            SELECT s.id as student_id, s.user_id, s.class_id, s.section_id, u.first_name, u.last_name, c.class_name, c.id as class_id, sec.section_name
            FROM parent_students ps
            JOIN parents p ON ps.parent_id = p.id
            JOIN students s ON ps.student_id = s.id
            JOIN users u ON s.user_id = u.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE p.user_id = ? AND s.id = ?
        ");
        $stmt->execute([$_SESSION['user_id'], $student_id]);
        $selectedStudent = $stmt->fetch();
        
        if ($selectedStudent && !empty($selectedStudent['class_id'])) {
            $stmt = $pdo->prepare("
                SELECT cs.*, s.subject_name, s.subject_code, 
                       u.first_name as teacher_first_name, u.last_name as teacher_last_name,
                       t.id as teacher_id, sec.section_name
                FROM class_schedules cs
                JOIN subjects s ON cs.subject_id = s.id
                JOIN teachers t ON cs.teacher_id = t.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN sections sec ON cs.section_id = sec.id
                WHERE cs.class_id = ? AND cs.section_id = ?
                ORDER BY 
                    FIELD(cs.day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'),
                    cs.start_time
            ");
            $stmt->execute([$selectedStudent['class_id'], $selectedStudent['section_id']]);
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
}

// Get current week information
$currentWeek = date('W');
$currentYear = date('Y');
$weekStart = date('Y-m-d', strtotime('monday this week'));
$weekEnd = date('Y-m-d', strtotime('friday this week'));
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
        .timetable-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        
        .timetable-card:hover {
            transform: translateY(-2px);
        }
        
        .student-selector {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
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
            border-color: #0d6efd;
        }
        
        .day-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 15px;
            border-radius: 8px 8px 0 0;
            margin-bottom: 15px;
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
        
        .student-info-card {
            background: linear-gradient(135deg, #198754 0%, #157347 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .week-navigation {
            background: #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .period-time {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }
        
        .room-badge {
            background-color: #0dcaf0;
            color: white;
            font-size: 0.7rem;
            padding: 0.3em 0.5em;
            border-radius: 4px;
        }
        
        @media (max-width: 768px) {
            .period-card {
                padding: 10px;
            }
            
            .student-selector .btn {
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
                <h2 class="h3 mb-4">
                    <i class="fas fa-calendar-alt me-2"></i>Student Schedule
                </h2>
            </div>
        </div>

        <!-- Student Selector -->
        <?php if (!empty($linkedStudents)): ?>
            <div class="student-selector">
                <h5 class="mb-3">
                    <i class="fas fa-user-graduate me-2"></i>Select Student
                </h5>
                <div class="row g-2">
                    <?php foreach ($linkedStudents as $student): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <a href="?student_id=<?php echo $student['id']; ?>" 
                               class="btn btn-outline-primary w-100 text-start <?php echo $student['id'] == $student_id ? 'active' : ''; ?>">
                                <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($student['class_name'] ?? 'No Class'); ?>
                                    <?php if (!empty($student['section_name'])): ?>
                                        - <strong><?php echo htmlspecialchars($student['section_name']); ?></strong>
                                    <?php endif; ?>
                                </small>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (empty($linkedStudents)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                You are not linked to any students. Please contact the school administration.
            </div>
        <?php elseif ($selectedStudent): ?>
            <!-- Student Information -->
            <div class="student-info-card">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-2">
                            <i class="fas fa-user-graduate me-2"></i>
                            <?php echo htmlspecialchars($selectedStudent['first_name'] . ' ' . $selectedStudent['last_name']); ?>
                        </h4>
                        <p class="mb-0">
                            <i class="fas fa-id-card me-1"></i>
                            Student ID: <?php echo htmlspecialchars($selectedStudent['student_id']); ?> |
                            <i class="fas fa-school me-1 ms-2"></i>
                            Class: <?php echo htmlspecialchars($selectedStudent['class_name'] ?? 'Not assigned'); ?>
                            <!-- Added section display in student info -->
                            <?php if (!empty($selectedStudent['section_name'])): ?>
                                | Section: <strong><?php echo htmlspecialchars($selectedStudent['section_name']); ?></strong>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <span class="badge bg-light text-dark fs-6">
                            <i class="fas fa-calendar-week me-1"></i>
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
                            Current Week: Week <?php echo $currentWeek; ?> of <?php echo $currentYear; ?>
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

            <!-- Timetable -->
            <div class="row">
                <?php foreach ($weekDays as $day): ?>
                    <div class="col-xxl-4 col-lg-6 col-md-12 mb-4">
                        <div class="card timetable-card h-100">
                            <div class="day-header">
                                <h5 class="mb-0 text-center">
                                    <i class="fas fa-calendar-day me-2"></i>
                                    <?php echo ucfirst($day); ?>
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
                                                    Teacher: <?php echo htmlspecialchars($period['teacher_first_name'] . ' ' . $period['teacher_last_name']); ?>
                                                    <?php if (!empty($period['teacher_id'])): ?>
                                                        <small class="text-muted">(<?php echo htmlspecialchars($period['teacher_id']); ?>)</small>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($period['room_number'])): ?>
                                                <div class="teacher-info">
                                                    <i class="fas fa-map-marker-alt me-1"></i>
                                                    Location: <?php echo htmlspecialchars($period['room_number']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="empty-period">
                                        <i class="fas fa-calendar-times fa-2x mb-3"></i>
                                        <h6>No Classes Scheduled</h6>
                                        <p class="mb-0">No classes are scheduled for <?php echo ucfirst($day); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Timetable Information -->
            <div class="card timetable-card mt-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Timetable Information & Notes
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-clock me-2"></i>Daily Schedule
                            </h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <strong>Morning Sessions:</strong> 8:00 AM - 12:30 PM
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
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
                                    This timetable is updated weekly
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-info-circle text-info me-2"></i>
                                    Changes may occur due to special events
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-info-circle text-info me-2"></i>
                                    Contact the school for any timetable inquiries
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-bolt me-2"></i>Quick Actions
                            </h6>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="view_student_reports.php?student_id=<?php echo $student_id; ?>" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-chart-bar me-1"></i> View Reports
                                </a>
                                <a href="view_student_grades.php?student_id=<?php echo $student_id; ?>" 
                                   class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-graduation-cap me-1"></i> View Grades
                                </a>
                                <a href="view_attendance.php?student_id=<?php echo $student_id; ?>" 
                                   class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-calendar-check me-1"></i> View Attendance
                                </a>
                                <a href="dashboard.php" 
                                   class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif (!empty($linkedStudents)): ?>
            <div class="alert alert-warning text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
                <h4>No Student Selected</h4>
                <p class="mb-3">Please select a student from the list above to view their weekly timetable.</p>
                <a href="?student_id=<?php echo $linkedStudents[0]['id']; ?>" class="btn btn-primary">
                    <i class="fas fa-user-graduate me-2"></i>View First Student's Schedule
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
            // Add smooth scrolling to timetable sections
            const timetableCards = document.querySelectorAll('.timetable-card');
            timetableCards.forEach(card => {
                card.style.cursor = 'pointer';
                card.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });
            
            // Auto-refresh page every 30 minutes to get updated schedules
            setTimeout(() => {
                window.location.reload();
            }, 30 * 60 * 1000); // 30 minutes
        });
    </script>
</body>
</html>
