<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has record officer role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_RECORD_OFFICER, ROLE_ADMIN, ROLE_DIRECTOR, ROLE_TEACHER]);

// Set page title
$pageTitle = "Student Profile";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student ID from URL
$student_id = $_GET['id'] ?? '';
if (empty($student_id)) {
    header("Location: view_students.php");
    exit();
}

// Get student details
$student = [];
$grades = [];
$attendance = [];
$comments = [];
$overallPerformance = [];
$errorMessage = '';

try {
    // Get student basic information
    $stmt = $pdo->prepare("
        SELECT s.*, u.username, u.email, u.first_name, u.last_name, u.status as user_status, 
               u.profile_picture, u.last_login, u.created_at as user_created,
               c.class_name, c.class_numeric, sec.section_name,
               tu.first_name as teacher_first, tu.last_name as teacher_last
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        LEFT JOIN teachers t ON c.class_teacher_id = t.id
        LEFT JOIN users tu ON t.user_id = tu.id
        WHERE s.id = ?
    ");
    $stmt->execute([$student_id]);
    $student = $stmt->fetch();
    
    if (!$student) {
        header("Location: view_students.php");
        exit();
    }
    
    // Get academic records for all terms
    $stmt = $pdo->prepare("
        SELECT g.*, sub.subject_name, sub.subject_code, 
               tu.first_name as teacher_first, tu.last_name as teacher_last
        FROM grades g
        JOIN subjects sub ON g.subject_id = sub.id
        LEFT JOIN teachers t ON g.recorded_by = t.id
        LEFT JOIN users tu ON t.user_id = tu.id
        WHERE g.student_id = ?
        ORDER BY g.term, sub.subject_name
    ");
    $stmt->execute([$student_id]);
    $grades = $stmt->fetchAll();
    
    // Organize grades by term
    $gradesByTerm = [
        'term1' => [],
        'term2' => [],
        'term3' => []
    ];
    
    foreach ($grades as $grade) {
        $gradesByTerm[$grade['term']][] = $grade;
    }
    
    // Calculate overall performance
    $stmt = $pdo->prepare("
        SELECT term, 
               AVG(total_score) as average_score,
               COUNT(*) as subjects_count
        FROM grades 
        WHERE student_id = ?
        GROUP BY term
        ORDER BY term
    ");
    $stmt->execute([$student_id]);
    $overallPerformance = $stmt->fetchAll();
    
    // Get attendance summary
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_days,
            SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
            SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days,
            SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days,
            SUM(CASE WHEN status = 'excused' THEN 1 ELSE 0 END) as excused_days,
            MONTH(date) as month,
            YEAR(date) as year
        FROM attendance 
        WHERE student_id = ?
        GROUP BY YEAR(date), MONTH(date)
        ORDER BY year DESC, month DESC
        LIMIT 6
    ");
    $stmt->execute([$student_id]);
    $attendance = $stmt->fetchAll();
    
    // Calculate overall attendance percentage
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_days,
            SUM(CASE WHEN status IN ('present', 'excused') THEN 1 ELSE 0 END) as attended_days
        FROM attendance 
        WHERE student_id = ?
    ");
    $stmt->execute([$student_id]);
    $overallAttendance = $stmt->fetch();
    
    $attendancePercentage = 0;
    if ($overallAttendance && $overallAttendance['total_days'] > 0) {
        $attendancePercentage = round(($overallAttendance['attended_days'] / $overallAttendance['total_days']) * 100);
    }
    
    // Get teacher comments - FIXED: Removed subject join
    $stmt = $pdo->prepare("
        SELECT tc.*, tu.first_name, tu.last_name
        FROM teacher_comments tc
        JOIN teachers t ON tc.teacher_id = t.id
        JOIN users tu ON t.user_id = tu.id
        WHERE tc.student_id = ?
        ORDER BY tc.term, tc.created_at DESC
    ");
    $stmt->execute([$student_id]);
    $comments = $stmt->fetchAll();
    
    // Get recent activities (last 5)
    $stmt = $pdo->prepare("
        SELECT al.*, u.first_name, u.last_name 
        FROM audit_logs al 
        JOIN users u ON al.user_id = u.id 
        WHERE (al.table_name = 'students' AND al.record_id = ?) OR 
              (al.table_name = 'grades' AND al.record_id IN (
                  SELECT id FROM grades WHERE student_id = ?
              ))
        ORDER BY al.created_at DESC 
        LIMIT 10
    ");
    $stmt->execute([$student_id, $student_id]);
    $recentActivities = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error fetching student profile: " . $e->getMessage());
    $errorMessage = "An error occurred while loading the student profile: " . $e->getMessage();
}

// Function to get grade color
function getGradeColor($grade) {
    switch ($grade) {
        case 'A+': case 'A': return 'success';
        case 'B+': case 'B': return 'primary';
        case 'C+': case 'C': return 'info';
        case 'D': return 'warning';
        case 'F': return 'danger';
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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom Styles -->
    <style>
        .student-profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .student-profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .info-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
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
            font-size: 1.8rem;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .grade-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }
        
        .nav-tabs .nav-link.active {
            font-weight: 600;
            border-bottom: 3px solid #0d6efd;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .term-performance {
            border-left: 4px solid #0d6efd;
            padding-left: 15px;
            margin-bottom: 20px;
        }
        
        .print-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .subject-grade-card {
            border-left: 4px solid #0d6efd;
            padding: 15px;
            margin-bottom: 15px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        @media print {
            .print-btn, .nav-tabs {
                display: none !important;
            }
            
            .tab-pane {
                display: block !important;
                opacity: 1 !important;
            }
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <!-- Breadcrumb -->
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="view_students.php">All Students</a></li>
                        <li class="breadcrumb-item active"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Error Message -->
        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $errorMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Student Profile Header -->
        <div class="student-profile-header">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    <img src="<?php echo !empty($student['profile_picture']) ? '../' . PROFILE_PIC_PATH . $student['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                         alt="Student Photo" class="student-profile-img mb-3">
                </div>
                <div class="col-md-6">
                    <h2><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h2>
                    <p class="mb-1">
                        <strong>Student ID:</strong> <?php echo htmlspecialchars($student['id']); ?> | 
                        <strong>Status:</strong> 
                        <span class="badge bg-<?php echo $student['user_status'] == 'active' ? 'success' : ($student['user_status'] == 'suspended' ? 'danger' : 'secondary'); ?>">
                            <?php echo ucfirst($student['user_status']); ?>
                        </span>
                    </p>
                    <p class="mb-1">
                        <strong>Class:</strong> 
                        <?php echo !empty($student['class_name']) ? htmlspecialchars($student['class_name']) : 'Not assigned'; ?>
                        <?php if (!empty($student['section_name'])): ?>
                            - Section <?php echo htmlspecialchars($student['section_name']); ?>
                        <?php endif; ?>
                    </p>
                    <p class="mb-0">
                        <strong>Class Teacher:</strong> 
                        <?php echo !empty($student['teacher_first']) ? htmlspecialchars($student['teacher_first'] . ' ' . $student['teacher_last']) : 'Not assigned'; ?>
                    </p>
                </div>
                <div class="col-md-3 text-md-end">
                    <div class="btn-group">
                        <a href="generate_report_cards.php?student_id=<?php echo $student_id; ?>" class="btn btn-light">
                            <i class="fas fa-file-pdf me-1"></i> Report Card
                        </a>
                        <a href="generate_transcripts.php?student_id=<?php echo $student_id; ?>" class="btn btn-light">
                            <i class="fas fa-scroll me-1"></i> Transcript
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $attendancePercentage; ?>%</div>
                    <div class="stats-label">Overall Attendance</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number"><?php echo count($grades); ?></div>
                    <div class="stats-label">Graded Subjects</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number"><?php echo count($comments); ?></div>
                    <div class="stats-label">Teacher Comments</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">
                        <?php
                        $avgScore = 0;
                        if (!empty($overallPerformance)) {
                            $total = 0;
                            foreach ($overallPerformance as $term) {
                                $total += $term['average_score'];
                            }
                            $avgScore = round($total / count($overallPerformance), 1);
                        }
                        echo $avgScore;
                        ?>
                    </div>
                    <div class="stats-label">Average Score</div>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs mb-4" id="studentProfileTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">
                    <i class="fas fa-user me-1"></i> Personal Info
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="academic-tab" data-bs-toggle="tab" data-bs-target="#academic" type="button" role="tab">
                    <i class="fas fa-graduation-cap me-1"></i> Academic
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance" type="button" role="tab">
                    <i class="fas fa-calendar-check me-1"></i> Attendance
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="comments-tab" data-bs-toggle="tab" data-bs-target="#comments" type="button" role="tab">
                    <i class="fas fa-comments me-1"></i> Comments
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity" type="button" role="tab">
                    <i class="fas fa-history me-1"></i> Activity Log
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="studentProfileTabContent">
            <!-- Personal Information Tab -->
            <div class="tab-pane fade show active" id="personal" role="tabpanel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-card">
                            <h4 class="mb-4">Personal Information</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>First Name:</strong> <?php echo htmlspecialchars($student['first_name']); ?></p>
                                    <p><strong>Last Name:</strong> <?php echo htmlspecialchars($student['last_name']); ?></p>
                                    <p><strong>Username:</strong> <?php echo htmlspecialchars($student['username']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Date of Birth:</strong> <?php echo !empty($student['date_of_birth']) ? date('M j, Y', strtotime($student['date_of_birth'])) : 'Not provided'; ?></p>
                                    <p><strong>Gender:</strong> <?php echo !empty($student['gender']) ? ucfirst($student['gender']) : 'Not provided'; ?></p>
                                    <p><strong>Phone:</strong> <?php echo !empty($student['phone']) ? htmlspecialchars($student['phone']) : 'Not provided'; ?></p>
                                </div>
                            </div>
                            
                            <?php if (!empty($student['address'])): ?>
                            <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($student['address'])); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="info-card">
                            <h4 class="mb-4">Academic Information</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['id']); ?></p>
                                    <p><strong>Class:</strong> <?php echo !empty($student['class_name']) ? htmlspecialchars($student['class_name']) : 'Not assigned'; ?></p>
                                    <p><strong>Section:</strong> <?php echo !empty($student['section_name']) ? htmlspecialchars($student['section_name']) : 'Not assigned'; ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Enrollment Date:</strong> <?php echo !empty($student['enrollment_date']) ? date('M j, Y', strtotime($student['enrollment_date'])) : 'Not provided'; ?></p>
                                    <p><strong>Status:</strong> 
                                        <span class="badge bg-<?php echo $student['user_status'] == 'active' ? 'success' : ($student['user_status'] == 'suspended' ? 'danger' : 'secondary'); ?>">
                                            <?php echo ucfirst($student['user_status']); ?>
                                        </span>
                                    </p>
                                    <p><strong>Last Login:</strong> <?php echo !empty($student['last_login']) ? date('M j, Y g:i A', strtotime($student['last_login'])) : 'Never'; ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="info-card">
                            <h4 class="mb-4">Guardian Information</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Name:</strong> <?php echo !empty($student['guardian_name']) ? htmlspecialchars($student['guardian_name']) : 'Not provided'; ?></p>
                                    <p><strong>Relationship:</strong> <?php echo !empty($student['guardian_relation']) ? htmlspecialchars($student['guardian_relation']) : 'Not specified'; ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Phone:</strong> <?php echo !empty($student['guardian_phone']) ? htmlspecialchars($student['guardian_phone']) : 'Not provided'; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Information Tab -->
            <div class="tab-pane fade" id="academic" role="tabpanel">
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="info-card">
                            <h4 class="mb-4">Overall Academic Performance</h4>
                            <div class="chart-container">
                                <canvas id="performanceChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <?php foreach (['term1', 'term2', 'term3'] as $term): ?>
                        <?php if (!empty($gradesByTerm[$term])): ?>
                        <div class="col-lg-6 mb-4">
                            <div class="info-card">
                                <h4 class="mb-4"><?php echo ucfirst(str_replace('term', 'Term ', $term)); ?> Grades</h4>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Subject</th>
                                                <th>CA</th>
                                                <th>Exam</th>
                                                <th>Total</th>
                                                <th>Grade</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $termTotal = 0;
                                            $subjectCount = 0;
                                            ?>
                                            <?php foreach ($gradesByTerm[$term] as $grade): ?>
                                                <?php
                                                $totalScore = $grade['continuous_assessment'] + $grade['final_exam'];
                                                $termTotal += $totalScore;
                                                $subjectCount++;
                                                ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                                    <td><?php echo $grade['continuous_assessment']; ?></td>
                                                    <td><?php echo $grade['final_exam']; ?></td>
                                                    <td><strong><?php echo $totalScore; ?></strong></td>
                                                    <td>
                                                        <?php
                                                        $gradeClass = getGradeColor($grade['grade']);
                                                        ?>
                                                        <span class="badge bg-<?php echo $gradeClass; ?> grade-badge"><?php echo $grade['grade']; ?></span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-light">
                                                <td colspan="3"><strong>Term Average</strong></td>
                                                <td colspan="2">
                                                    <strong><?php echo $subjectCount > 0 ? round($termTotal / $subjectCount, 1) : 0; ?>%</strong>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                
                <?php if (empty($grades)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i> No academic records found for this student.
                </div>
                <?php endif; ?>
            </div>

            <!-- Attendance Tab -->
            <div class="tab-pane fade" id="attendance" role="tabpanel">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="info-card">
                            <h4 class="mb-4">Attendance Overview</h4>
                            <div class="chart-container">
                                <canvas id="attendanceChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-card">
                            <h4 class="mb-4">Attendance Summary</h4>
                            <div class="stats-card bg-success text-white">
                                <div class="stats-number"><?php echo $attendancePercentage; ?>%</div>
                                <div class="stats-label">Overall Attendance Rate</div>
                            </div>
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $overallAttendance['attended_days'] ?? 0; ?></div>
                                <div class="stats-label">Days Attended</div>
                            </div>
                            <div class="stats-card bg-danger text-white">
                                <div class="stats-number"><?php echo $overallAttendance['absent_days'] ?? 0; ?></div>
                                <div class="stats-label">Days Absent</div>
                            </div>
                            <div class="stats-card bg-warning text-dark">
                                <div class="stats-number"><?php echo ($overallAttendance['late_days'] ?? 0) + ($overallAttendance['excused_days'] ?? 0); ?></div>
                                <div class="stats-label">Late/Excused</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if (!empty($attendance)): ?>
                <div class="info-card">
                    <h4 class="mb-4">Recent Attendance (Last 6 Months)</h4>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Present</th>
                                    <th>Absent</th>
                                    <th>Late</th>
                                    <th>Excused</th>
                                    <th>Total Days</th>
                                    <th>Attendance Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($attendance as $record): ?>
                                    <?php
                                    $monthName = date('F', mktime(0, 0, 0, $record['month'], 1));
                                    $attended = $record['present_days'] + $record['excused_days'];
                                    $rate = round(($attended / $record['total_days']) * 100);
                                    ?>
                                    <tr>
                                        <td><?php echo $monthName . ' ' . $record['year']; ?></td>
                                        <td><?php echo $record['present_days']; ?></td>
                                        <td><?php echo $record['absent_days']; ?></td>
                                        <td><?php echo $record['late_days']; ?></td>
                                        <td><?php echo $record['excused_days']; ?></td>
                                        <td><?php echo $record['total_days']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $rate >= 90 ? 'success' : ($rate >= 80 ? 'warning' : 'danger'); ?>">
                                                <?php echo $rate; ?>%
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i> No attendance records found for this student.
                </div>
                <?php endif; ?>
            </div>

            <!-- Comments Tab -->
            <div class="tab-pane fade" id="comments" role="tabpanel">
                <?php if (!empty($comments)): ?>
                    <div class="row">
                        <?php foreach ($comments as $comment): ?>
                        <div class="col-md-6 mb-4">
                            <div class="info-card">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5><?php echo htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']); ?></h5>
                                    <span class="badge bg-info"><?php echo ucfirst($comment['term']); ?></span>
                                </div>
                                
                                <?php if (!empty($comment['academic_comment'])): ?>
                                <div class="mb-3">
                                    <h6>Academic Feedback:</h6>
                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($comment['academic_comment'])); ?></p>
                                </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($comment['behavioral_comment'])): ?>
                                <div>
                                    <h6>Behavioral Feedback:</h6>
                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($comment['behavioral_comment'])); ?></p>
                                </div>
                                <?php endif; ?>
                                
                                <div class="mt-3 text-end">
                                    <small class="text-muted">
                                        <?php echo date('M j, Y g:i A', strtotime($comment['created_at'])); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No teacher comments found for this student.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Activity Log Tab -->
            <div class="tab-pane fade" id="activity" role="tabpanel">
                <?php if (!empty($recentActivities)): ?>
                    <div class="info-card">
                        <h4 class="mb-4">Recent Activities</h4>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recentActivities as $activity): ?>
                                <div class="activity-item">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong><?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']); ?></strong>
                                            <?php echo htmlspecialchars($activity['action']); ?>
                                            <?php echo htmlspecialchars($activity['table_name']); ?> record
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
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No activity records found for this student.
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Print Button -->
        <button onclick="window.print()" class="btn btn-primary print-btn">
            <i class="fas fa-print me-1"></i> Print Profile
        </button>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Chart.js Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Performance Chart
            const performanceCtx = document.getElementById('performanceChart').getContext('2d');
            
            // Prepare term data
            const termData = {
                'term1': 0,
                'term2': 0,
                'term3': 0
            };
            
            // Populate term data from PHP
            <?php foreach ($overallPerformance as $term): ?>
                termData['<?php echo $term['term']; ?>'] = <?php echo round($term['average_score'], 1); ?>;
            <?php endforeach; ?>
            
            const performanceChart = new Chart(performanceCtx, {
                type: 'bar',
                data: {
                    labels: ['Term 1', 'Term 2', 'Term 3'],
                    datasets: [{
                        label: 'Average Score (%)',
                        data: [termData.term1, termData.term2, termData.term3],
                        backgroundColor: [
                            'rgba(13, 110, 253, 0.7)',
                            'rgba(13, 110, 253, 0.5)',
                            'rgba(13, 110, 253, 0.3)'
                        ],
                        borderColor: [
                            'rgb(13, 110, 253)',
                            'rgb(13, 110, 253)',
                            'rgb(13, 110, 253)'
                        ],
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
                        title: {
                            display: true,
                            text: 'Average Score (%)'
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Academic Performance by Term'
                    }
                }
            }
        });
        
        // Attendance Chart
        const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
        
        // Prepare attendance data
        const attendanceLabels = [];
        const attendanceData = [];
        
        <?php 
        // Reverse the array to show chronological order
        $reversedAttendance = array_reverse($attendance);
        foreach ($reversedAttendance as $record): 
            $monthName = date('M', mktime(0, 0, 0, $record['month'], 1));
            $attended = $record['present_days'] + $record['excused_days'];
            $rate = ($record['total_days'] > 0) ? round(($attended / $record['total_days']) * 100) : 0;
        ?>
            attendanceLabels.push('<?php echo $monthName . " " . $record['year']; ?>');
            attendanceData.push(<?php echo $rate; ?>);
        <?php endforeach; ?>
        
        const attendanceChart = new Chart(attendanceCtx, {
            type: 'line',
            data: {
                labels: attendanceLabels,
                datasets: [{
                    label: 'Attendance Rate (%)',
                    data: attendanceData,
                    backgroundColor: 'rgba(25, 135, 84, 0.2)',
                    borderColor: 'rgb(25, 135, 84)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 0,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Attendance Rate (%)'
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Monthly Attendance Trend'
                    }
                }
            }
        });
        
        // Initialize tab functionality
        const triggerTabList = document.querySelectorAll('#studentProfileTabs button');
        triggerTabList.forEach(triggerEl => {
            new bootstrap.Tab(triggerEl);
        });
    });
    
    // Function to export student data
    function exportStudentData(format) {
        const studentName = '<?php echo $student["first_name"] . "_" . $student["last_name"]; ?>';
        const filename = `${studentName}_Profile.${format}`;
        
        if (format === 'pdf') {
            window.print();
        } else {
            alert(`Exporting ${filename} would be implemented here.`);
            // In a real implementation, this would trigger a server-side export
        }
    }
    </script>
</body>
</html>