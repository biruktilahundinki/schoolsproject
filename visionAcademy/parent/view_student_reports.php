<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has parent role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_PARENT);

// Set page title
$pageTitle = "Student Reports";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student_id from query parameter
$student_id = $_GET['student_id'] ?? '';
$selectedStudent = null;
$reportData = [];
$terms = ['term1', 'term2']; // Removed term3 from the terms array, keeping only term1 and term2
$currentTerm = getCurrentTerm();

$teacherComments = [];
$attendanceSummary = [];

// Get parent's linked students
$linkedStudents = [];
try {
    $stmt = $pdo->prepare("
        SELECT s.id, s.id as student_id, u.first_name, u.last_name, c.class_name, c.id as class_id
        FROM parent_students ps
        JOIN parents p ON ps.parent_id = p.id
        JOIN students s ON ps.student_id = s.id
        JOIN users u ON s.user_id = u.id
        LEFT JOIN classes c ON s.class_id = c.id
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

// Get selected student details and reports
if (!empty($student_id)) {
    try {
        $stmt = $pdo->prepare("
            SELECT s.*, s.id as student_id, u.first_name, u.last_name, c.class_name, c.id as class_id
            FROM parent_students ps
            JOIN parents p ON ps.parent_id = p.id
            JOIN students s ON ps.student_id = s.id
            JOIN users u ON s.user_id = u.id
            LEFT JOIN classes c ON s.class_id = c.id
            WHERE p.user_id = ? AND s.id = ?
        ");
        $stmt->execute([$_SESSION['user_id'], $student_id]);
        $selectedStudent = $stmt->fetch();
        
        if ($selectedStudent) {
            // Get grades for all terms
            foreach ($terms as $term) {
                $stmt = $pdo->prepare("
                    SELECT g.*, s.subject_name, s.subject_code
                    FROM grades g
                    JOIN subjects s ON g.subject_id = s.id
                    WHERE g.student_id = ? AND g.term = ?
                    ORDER BY s.subject_name
                ");
                $stmt->execute([$student_id, $term]);
                $reportData[$term] = $stmt->fetchAll();
            }
            
            // Get attendance summary - FIXED: Ensure we're getting correct term data
            $stmt = $pdo->prepare("
                SELECT 
                    term,
                    COUNT(CASE WHEN status = 'present' THEN 1 END) as present_count,
                    COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent_count,
                    COUNT(CASE WHEN status = 'late' THEN 1 END) as late_count,
                    COUNT(CASE WHEN status = 'excused' THEN 1 END) as excused_count,
                    COUNT(*) as total_days
                FROM attendance 
                WHERE student_id = ?
                GROUP BY term
            ");
            $stmt->execute([$student_id]);
            $attendanceData = $stmt->fetchAll();
            
            // Organize attendance by term
            $attendanceSummary = [];
            foreach ($attendanceData as $attendance) {
                $attendanceSummary[$attendance['term']] = $attendance;
            }
            
            // Fill in missing terms with zero data
            foreach ($terms as $term) {
                if (!isset($attendanceSummary[$term])) {
                    $attendanceSummary[$term] = [
                        'term' => $term,
                        'present_count' => 0,
                        'absent_count' => 0,
                        'late_count' => 0,
                        'excused_count' => 0,
                        'total_days' => 0
                    ];
                }
            }
            
            // Get teacher comments - Ensure proper error handling and array initialization
            try {
                $stmt = $pdo->prepare("
                    SELECT tc.*, t.first_name, t.last_name, s.subject_name
                    FROM teacher_comments tc
                    JOIN teachers t ON tc.teacher_id = t.id
                    JOIN subjects s ON tc.subject_id = s.id
                    WHERE tc.student_id = ?
                    ORDER BY tc.term, tc.created_at DESC
                ");
                $stmt->execute([$student_id]);
                $result = $stmt->fetchAll();
                $teacherComments = $result ? $result : [];
            } catch (PDOException $e) {
                error_log("Error fetching teacher comments: " . $e->getMessage());
                $teacherComments = [];
            }
            
            // Get overall academic statistics
            $stmt = $pdo->prepare("
                SELECT 
                    term,
                    AVG(total_score) as term_average,
                    COUNT(*) as subject_count
                FROM grades 
                WHERE student_id = ?
                GROUP BY term
                ORDER BY FIELD(term, 'term1', 'term2')
            ");
            $stmt->execute([$student_id]);
            $academicStats = $stmt->fetchAll();
            
        }
    } catch (PDOException $e) {
        error_log("Error fetching student reports: " . $e->getMessage());
    }
}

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

function calculateGPA($grades) {
    $totalPoints = 0;
    $totalSubjects = 0;
    
    foreach ($grades as $grade) {
        if (isset(GRADE_SCALE[$grade['grade']])) {
            $totalPoints += GRADE_SCALE[$grade['grade']]['points'];
            $totalSubjects++;
        }
    }
    
    return $totalSubjects > 0 ? round($totalPoints / $totalSubjects, 2) : 0;
}

function getPerformanceLevel($gpa) {
    if ($gpa >= 3.5) return ['class' => 'excellent', 'label' => 'Excellent'];
    elseif ($gpa >= 2.5) return ['class' => 'good', 'label' => 'Good'];
    elseif ($gpa >= 1.5) return ['class' => 'average', 'label' => 'Average'];
    else return ['class' => 'poor', 'label' => 'Needs Improvement'];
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
        .report-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .student-selector {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .term-tabs .nav-link {
            border: none;
            padding: 12px 20px;
            font-weight: 500;
        }
        
        .term-tabs .nav-link.active {
            background: #0d6efd;
            color: white;
            border-radius: 8px;
        }
        
        .grade-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
            min-width: 35px;
            text-align: center;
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
            font-size: 1.5rem;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .attendance-chart {
            height: 200px;
        }
        
        .comment-card {
            border-left: 4px solid #0d6efd;
            background: #f8f9fa;
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 5px;
        }
        
        .performance-indicator {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.4rem;
            margin: 0 auto;
            flex-direction: column;
        }
        
        .performance-excellent { 
            background: linear-gradient(135deg, #d1edff 0%, #0d6efd 100%); 
            color: white; 
            border: 4px solid #0d6efd;
        }
        .performance-good { 
            background: linear-gradient(135deg, #d1f2eb 0%, #198754 100%); 
            color: white;
            border: 4px solid #198754;
        }
        .performance-average { 
            background: linear-gradient(135deg, #fff3cd 0%, #ffc107 100%); 
            color: #212529;
            border: 4px solid #ffc107;
        }
        .performance-poor { 
            background: linear-gradient(135deg, #f8d7da 0%, #dc3545 100%); 
            color: white;
            border: 4px solid #dc3545;
        }
        
        .subject-row:hover {
            background-color: #f8f9fa;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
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
                <h2 class="h3 mb-4">Student Reports</h2>
            </div>
        </div>

        <!-- Student Selector -->
        <?php if (!empty($linkedStudents)): ?>
            <div class="student-selector">
                <h5 class="mb-3">Select Student</h5>
                <div class="row g-2">
                    <?php foreach ($linkedStudents as $student): ?>
                        <div class="col-md-3 col-sm-6">
                            <a href="?student_id=<?php echo $student['id']; ?>" 
                               class="btn btn-outline-primary w-100 text-start <?php echo $student['id'] == $student_id ? 'active' : ''; ?>">
                                <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($student['class_name'] ?? 'No Class'); ?> | 
                                    ID: <?php echo htmlspecialchars($student['student_id']); ?>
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
            <!-- Student Info Header -->
            <div class="card report-card">
                <div class="card-header bg-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="mb-1">
                                <i class="fas fa-user-graduate me-2"></i>
                                <?php echo htmlspecialchars($selectedStudent['first_name'] . ' ' . $selectedStudent['last_name']); ?>
                            </h4>
                            <p class="mb-0 text-muted">
                                Student ID: <?php echo htmlspecialchars($selectedStudent['student_id']); ?> |
                                Class: <?php echo htmlspecialchars($selectedStudent['class_name'] ?? 'Not assigned'); ?> |
                                Academic Year: 2025
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="btn-group">
                                <a href="view_student_grades.php?student_id=<?php echo $student_id; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-chart-bar me-1"></i> Detailed Grades
                                </a>
                                <a href="view_student_attendance.php?student_id=<?php echo $student_id; ?>" class="btn btn-outline-success">
                                    <i class="fas fa-calendar-check me-1"></i> Attendance
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Overview -->
            <div class="row mb-4">
                <?php
                // Calculate overall statistics
                $totalSubjects = 0;
                $overallAverage = 0;
                $overallGPA = 0;
                $termCount = 0;
                
                foreach ($terms as $term) {
                    $termGrades = $reportData[$term] ?? [];
                    if (!empty($termGrades)) {
                        $totalSubjects += count($termGrades);
                        $termAverage = 0;
                        foreach ($termGrades as $grade) {
                            $termAverage += $grade['total_score'];
                        }
                        $termAverage = round($termAverage / count($termGrades), 1);
                        $overallAverage += $termAverage;
                        $overallGPA += calculateGPA($termGrades);
                        $termCount++;
                    }
                }
                
                $overallAverage = $termCount > 0 ? round($overallAverage / $termCount, 1) : 0;
                $overallGPA = $termCount > 0 ? round($overallGPA / $termCount, 2) : 0;
                $performance = getPerformanceLevel($overallGPA);
                ?>
                
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo $totalSubjects; ?></div>
                        <div class="stats-label">Total Subjects</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo $overallAverage; ?>%</div>
                        <div class="stats-label">Overall Average</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo $overallGPA; ?></div>
                        <div class="stats-label">Cumulative GPA</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card">
                        <div class="stats-number text-<?php 
                            if ($performance['class'] === 'excellent') echo 'success';
                            elseif ($performance['class'] === 'good') echo 'primary';
                            elseif ($performance['class'] === 'average') echo 'warning';
                            else echo 'danger';
                        ?>">
                            <?php echo $performance['label']; ?>
                        </div>
                        <div class="stats-label">Performance Level</div>
                    </div>
                </div>
            </div>

            <!-- Term Navigation -->
            <ul class="nav nav-pills term-tabs mb-4" id="termTabs" role="tablist">
                <?php foreach ($terms as $term): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo $term === $currentTerm ? 'active' : ''; ?>" 
                                id="<?php echo $term; ?>-tab" data-bs-toggle="tab" 
                                data-bs-target="#<?php echo $term; ?>" type="button" role="tab">
                            <i class="fas fa-calendar me-1"></i>
                            <?php echo ucfirst(str_replace('term', 'Term ', $term)); ?>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>

            <!-- Term Content -->
            <div class="tab-content" id="termTabsContent">
                <?php foreach ($terms as $term): ?>
                    <div class="tab-pane fade <?php echo $term === $currentTerm ? 'show active' : ''; ?>" 
                         id="<?php echo $term; ?>" role="tabpanel">
                         
                        <!-- Term Statistics -->
                        <div class="row mb-4">
                            <?php
                            $termGrades = $reportData[$term] ?? [];
                            $termAttendance = $attendanceSummary[$term] ?? null;
                            $gpa = calculateGPA($termGrades);
                            $averageScore = 0;
                            $subjectCount = count($termGrades);
                            
                            if (!empty($termGrades)) {
                                $totalScore = 0;
                                foreach ($termGrades as $grade) {
                                    $totalScore += $grade['total_score'];
                                }
                                $averageScore = round($totalScore / $subjectCount, 1);
                            }
                            
                            $attendanceRate = $termAttendance && $termAttendance['total_days'] > 0 ? 
                                round(($termAttendance['present_count'] / $termAttendance['total_days']) * 100) : 0;
                            ?>
                            
                            <div class="col-xl-3 col-md-6">
                                <div class="stats-card">
                                    <div class="stats-number"><?php echo $subjectCount; ?></div>
                                    <div class="stats-label">Subjects</div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="stats-card">
                                    <div class="stats-number"><?php echo $averageScore; ?>%</div>
                                    <div class="stats-label">Average Score</div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="stats-card">
                                    <div class="stats-number"><?php echo $gpa; ?></div>
                                    <div class="stats-label">Term GPA</div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="stats-card">
                                    <div class="stats-number"><?php echo $attendanceRate; ?>%</div>
                                    <div class="stats-label">Attendance Rate</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Grades Table -->
                            <div class="col-lg-8">
                                <div class="card report-card">
                                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-book me-2"></i>
                                            Subject Grades - <?php echo ucfirst(str_replace('term', 'Term ', $term)); ?>
                                        </h5>
                                        <span class="badge bg-primary"><?php echo $subjectCount; ?> subjects</span>
                                    </div>
                                    <div class="card-body">
                                        <?php if (!empty($termGrades)): ?>
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Subject</th>
                                                            <th>Code</th>
                                                            <th>CA (30%)</th>
                                                            <th>Mid-Exam (20%)</th>
                                                            <th>Final (50%)</th>
                                                            <th>Total</th>
                                                            <th>Grade</th>
                                                            <th>Points</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($termGrades as $grade): ?>
                                                            <tr class="subject-row">
                                                                <td>
                                                                    <div class="fw-bold"><?php echo htmlspecialchars($grade['subject_name']); ?></div>
                                                                </td>
                                                                <td>
                                                                    <small class="text-muted"><?php echo htmlspecialchars($grade['subject_code']); ?></small>
                                                                </td>
                                                                <td><?php echo htmlspecialchars($grade['continuous_assessment']); ?></td>
                                                                <td><?php echo htmlspecialchars($grade['mid_exam']); ?></td>
                                                                <td><?php echo htmlspecialchars($grade['final_exam']); ?></td>
                                                                <td class="fw-bold"><?php echo htmlspecialchars($grade['total_score']); ?></td>
                                                                <td>
                                                                    <span class="badge bg-<?php echo getGradeColor($grade['grade']); ?> grade-badge">
                                                                        <?php echo htmlspecialchars($grade['grade']); ?>
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <strong><?php echo GRADE_SCALE[$grade['grade']]['points'] ?? '0.0'; ?></strong>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <div class="empty-state">
                                                <i class="fas fa-book-open"></i>
                                                <h5>No Grades Available</h5>
                                                <p>No grades have been recorded for <?php echo ucfirst(str_replace('term', 'Term ', $term)); ?> yet.</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Sidebar - Attendance and Comments -->
                            <div class="col-lg-4">
                                <!-- Attendance Summary -->
                                <div class="card report-card mb-4">
                                    <div class="card-header bg-white">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-calendar-check me-2"></i>
                                            Attendance Summary
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <?php if ($termAttendance && $termAttendance['total_days'] > 0): ?>
                                            <div class="attendance-chart mb-3">
                                                <canvas id="attendanceChart<?php echo ucfirst($term); ?>"></canvas>
                                            </div>
                                            <div class="row text-center">
                                                <div class="col-3">
                                                    <div class="fw-bold text-success"><?php echo $termAttendance['present_count']; ?></div>
                                                    <small class="text-muted">Present</small>
                                                </div>
                                                <div class="col-3">
                                                    <div class="fw-bold text-danger"><?php echo $termAttendance['absent_count']; ?></div>
                                                    <small class="text-muted">Absent</small>
                                                </div>
                                                <div class="col-3">
                                                    <div class="fw-bold text-warning"><?php echo $termAttendance['late_count']; ?></div>
                                                    <small class="text-muted">Late</small>
                                                </div>
                                                <div class="col-3">
                                                    <div class="fw-bold text-info"><?php echo $termAttendance['excused_count']; ?></div>
                                                    <small class="text-muted">Excused</small>
                                                </div>
                                            </div>
                                            <div class="mt-3 text-center">
                                                <small class="text-muted">
                                                    Total School Days: <?php echo $termAttendance['total_days']; ?>
                                                </small>
                                            </div>
                                        <?php else: ?>
                                            <div class="empty-state py-3">
                                                <i class="fas fa-calendar-times"></i>
                                                <p class="mb-0">No attendance data</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Teacher Comments -->
                                <div class="card report-card">
                                    <div class="card-header bg-white">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-comment me-2"></i>
                                            Teacher Comments
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                        $termComments = array_filter($teacherComments, function($comment) use ($term) {
                                            return $comment['term'] === $term;
                                        });
                                        ?>
                                        
                                        <?php if (!empty($termComments)): ?>
                                            <?php foreach (array_slice($termComments, 0, 3) as $comment): ?>
                                                <div class="comment-card">
                                                    <div class="fw-bold mb-1">
                                                        <i class="fas fa-book me-1"></i>
                                                        <?php echo htmlspecialchars($comment['subject_name']); ?>
                                                    </div>
                                                    <p class="mb-2"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small class="text-muted">
                                                            By: <?php echo htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']); ?>
                                                        </small>
                                                        <small class="text-muted">
                                                            <?php echo date('M j, Y', strtotime($comment['created_at'])); ?>
                                                        </small>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php if (count($termComments) > 3): ?>
                                                <div class="text-center mt-2">
                                                    <small class="text-muted">
                                                        +<?php echo count($termComments) - 3; ?> more comments
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div class="empty-state py-3">
                                                <i class="fas fa-comment-slash"></i>
                                                <p class="mb-0">No comments yet</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Performance Summary -->
            <div class="card report-card mt-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Academic Performance Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <canvas id="performanceChart" height="250"></canvas>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <?php
                                $overallGPA = 0;
                                $termCount = 0;
                                $termAverages = [];
                                
                                foreach ($terms as $term) {
                                    $termGrades = $reportData[$term] ?? [];
                                    $termGPA = calculateGPA($termGrades);
                                    if (!empty($termGrades)) {
                                        $totalScore = 0;
                                        foreach ($termGrades as $grade) {
                                            $totalScore += $grade['total_score'];
                                        }
                                        $termAverage = round($totalScore / count($termGrades), 1);
                                        $termAverages[] = $termAverage;
                                        $overallGPA += $termGPA;
                                        $termCount++;
                                    } else {
                                        $termAverages[] = 0;
                                    }
                                }
                                
                                $overallGPA = $termCount > 0 ? $overallGPA / $termCount : 0;
                                $performance = getPerformanceLevel($overallGPA);
                                ?>
                                
                                <div class="performance-indicator performance-<?php echo $performance['class']; ?> mb-3">
                                    <div class="fw-bold"><?php echo number_format($overallGPA, 2); ?></div>
                                    <div style="font-size: 0.8rem;">GPA</div>
                                </div>
                                <h5 class="mb-2"><?php echo $performance['label']; ?> Performance</h5>
                                <p class="text-muted mb-3">
                                    Based on cumulative academic performance across all terms.
                                </p>
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="fw-bold text-primary"><?php echo $totalSubjects; ?></div>
                                        <small class="text-muted">Total Subjects</small>
                                    </div>
                                    <div class="col-6">
                                        <div class="fw-bold text-success"><?php echo $overallAverage; ?>%</div>
                                        <small class="text-muted">Overall Average</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif (!empty($linkedStudents)): ?>
            <div class="alert alert-warning text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                <h4>No Student Selected</h4>
                <p class="mb-3">Please select a student from the list above to view their academic reports.</p>
                <a href="?student_id=<?php echo $linkedStudents[0]['id']; ?>" class="btn btn-primary">
                    View <?php echo htmlspecialchars($linkedStudents[0]['first_name']); ?>'s Reports
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Chart.js Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all attendance charts
            <?php foreach ($terms as $term): ?>
                <?php if (isset($attendanceSummary[$term]) && $attendanceSummary[$term]['total_days'] > 0): ?>
                    const ctx<?php echo ucfirst($term); ?> = document.getElementById('attendanceChart<?php echo ucfirst($term); ?>');
                    if (ctx<?php echo ucfirst($term); ?>) {
                        new Chart(ctx<?php echo ucfirst($term); ?>, {
                            type: 'doughnut',
                            data: {
                                labels: ['Present', 'Absent', 'Late', 'Excused'],
                                datasets: [{
                                    data: [
                                        <?php echo $attendanceSummary[$term]['present_count']; ?>,
                                        <?php echo $attendanceSummary[$term]['absent_count']; ?>,
                                        <?php echo $attendanceSummary[$term]['late_count']; ?>,
                                        <?php echo $attendanceSummary[$term]['excused_count']; ?>
                                    ],
                                    backgroundColor: ['#198754', '#dc3545', '#ffc107', '#0dcaf0'],
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                }
                            }
                        });
                    }
                <?php endif; ?>
            <?php endforeach; ?>

            // Performance trend chart
            const performanceCtx = document.getElementById('performanceChart');
            if (performanceCtx) {
                new Chart(performanceCtx, {
                    type: 'line',
                    data: {
                        labels: ['Term 1', 'Term 2'],
                        datasets: [{
                            label: 'Average Score (%)',
                            data: [
                                <?php
                                $averages = [];
                                foreach ($terms as $term) {
                                    $termGrades = $reportData[$term] ?? [];
                                    $average = 0;
                                    if (!empty($termGrades)) {
                                        $total = 0;
                                        foreach ($termGrades as $grade) {
                                            $total += $grade['total_score'];
                                        }
                                        $average = round($total / count($termGrades), 1);
                                    }
                                    $averages[] = $average;
                                }
                                echo implode(', ', $averages);
                                ?>
                            ],
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            tension: 0.4,
                            fill: true,
                            borderWidth: 3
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
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Academic Terms'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `Average Score: ${context.parsed.y}%`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>

</body>
</html>
