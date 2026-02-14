<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has appropriate role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER, ROLE_TEACHER]);

// Set page title
$pageTitle = "Grades Report";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$reportData = [];
$classOptions = [];
$subjectOptions = [];
$termOptions = TERMS;
$selectedClass = $_GET['class_id'] ?? '';
$selectedSubject = $_GET['subject_id'] ?? '';
$selectedTerm = $_GET['term'] ?? '';
$academicYear = $_GET['academic_year'] ?? date('Y');
$errorMessage = '';
$successMessage = '';

try {
    // Get class options based on user role
    if (hasPermission([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER])) {
        // Admin, Director, Record Officer can see all classes
        $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric, class_name");
        $classOptions = $stmt->fetchAll();
    } else if (hasPermission([ROLE_TEACHER])) {
        // Teachers can only see classes they teach
        $stmt = $pdo->prepare("
            SELECT c.id, c.class_name, c.class_numeric 
            FROM classes c
            LEFT JOIN class_subjects cs ON c.id = cs.class_id
            LEFT JOIN teachers t ON cs.teacher_id = t.id
            WHERE t.id = ? 
            ORDER BY c.class_numeric, c.class_name
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $classOptions = $stmt->fetchAll();
    }

    // Get subject options if class is selected
    if (!empty($selectedClass)) {
        if (hasPermission([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER])) {
            $stmt = $pdo->prepare("
                SELECT DISTINCT s.id, s.subject_name, s.subject_code
                FROM subjects s
                LEFT JOIN class_subjects cs ON s.id = cs.subject_id
                WHERE cs.class_id = ?
                ORDER BY s.subject_name
            ");
            $stmt->execute([$selectedClass]);
            $subjectOptions = $stmt->fetchAll();
        } else if (hasPermission([ROLE_TEACHER])) {
            $stmt = $pdo->prepare("
                SELECT DISTINCT s.id, s.subject_name, s.subject_code
                FROM subjects s
                LEFT JOIN class_subjects cs ON s.id = cs.subject_id
                LEFT JOIN teachers t ON cs.teacher_id = t.id
                WHERE cs.class_id = ? AND t.id = ?
                ORDER BY s.subject_name
            ");
            $stmt->execute([$selectedClass, $_SESSION['user_id']]);
            $subjectOptions = $stmt->fetchAll();
        }
    }

    // Generate report if all required parameters are provided
    if (!empty($selectedClass) && !empty($selectedSubject) && !empty($selectedTerm)) {
        // Validate inputs
        $validClass = false;
        foreach ($classOptions as $class) {
            if ($class['id'] == $selectedClass) {
                $validClass = true;
                break;
            }
        }
        
        $validSubject = false;
        foreach ($subjectOptions as $subject) {
            if ($subject['id'] == $selectedSubject) {
                $validSubject = true;
                break;
            }
        }
        
        if (!$validClass || !$validSubject) {
            $errorMessage = "Invalid class or subject selection.";
        } else {
            // Generate report data
            $stmt = $pdo->prepare("
                SELECT 
                    s.id as student_id,
                    s.id as student_code,
                    u.first_name,
                    u.last_name,
                    g.continuous_assessment,
                    g.mid_exam,
                    g.final_exam,
                    g.total_score,
                    g.grade,
                    g.comments,
                    g.recorded_at,
                    t.id as teacher_id,
                    t_user.first_name as teacher_first_name,
                    t_user.last_name as teacher_last_name,
                    sub.subject_name,
                    sub.subject_code,
                    c.class_name,
                    c.class_numeric,
                    sec.section_name
                FROM students s
                JOIN users u ON s.user_id = u.id
                LEFT JOIN grades g ON s.id = g.student_id AND g.subject_id = ? AND g.term = ? AND g.class_id = ?
                LEFT JOIN subjects sub ON g.subject_id = sub.id
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                LEFT JOIN teachers t ON g.recorded_by = t.id
                LEFT JOIN users t_user ON t.user_id = t_user.id
                WHERE s.class_id = ?
                ORDER BY u.first_name, u.last_name
            ");
            $stmt->execute([$selectedSubject, $selectedTerm, $selectedClass, $selectedClass]);
            $reportData = $stmt->fetchAll();
            
            if (empty($reportData)) {
                $successMessage = "No grade data found for the selected criteria.";
            }
        }
    } else if (!empty($selectedClass) && (empty($selectedSubject) || empty($selectedTerm))) {
        $successMessage = "Please select a subject and term to generate the report.";
    }

} catch (PDOException $e) {
    error_log("Error in grades_report: " . $e->getMessage());
    $errorMessage = "An error occurred while generating the report. Please try again.";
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

// Function to get grade badge color
function getGradeBadgeColor($grade) {
    switch ($grade) {
        case 'A+': case 'A': return 'success';
        case 'B+': case 'B': return 'primary';
        case 'C+': case 'C': return 'info';
        case 'D': return 'warning';
        case 'F': return 'danger';
        default: return 'secondary';
    }
}

// Function to calculate statistics
function calculateStatistics($data) {
    $stats = [
        'total_students' => count($data),
        'graded_students' => 0,
        'average_ca' => 0,
        'average_exam' => 0,
        'average_total' => 0,
        'grade_distribution' => [],
        'highest_score' => 0,
        'lowest_score' => 100
    ];
    
    $caSum = 0;
    $examSum = 0;
    $totalSum = 0;
    
    foreach ($data as $student) {
        if (isset($student['continuous_assessment'])) {
            $caSum += $student['continuous_assessment'];
        }
        if (isset($student['mid_exam'])) {
            $examSum += $student['mid_exam'];
        }
        if (isset($student['final_exam'])) {
            $examSum += $student['final_exam'];
        }
        if (isset($student['total_score'])) {
            $totalSum += $student['total_score'];
        }

        // Count grade distribution
        $grade = $student['grade'] ?? 'F';
        if (!isset($stats['grade_distribution'][$grade])) {
            $stats['grade_distribution'][$grade] = 0;
        }
        $stats['grade_distribution'][$grade]++;
    }

    // Calculate averages
    if ($stats['graded_students'] > 0) {
        $stats['average_ca'] = round($caSum / $stats['graded_students'], 1);
        $stats['average_exam'] = round($examSum / $stats['graded_students'], 1);
        $stats['average_total'] = round($totalSum / $stats['graded_students'], 1);
    }
    
    return $stats;
}

// Calculate statistics if we have data
$stats = [];
if (!empty($reportData)) {
    $stats = calculateStatistics($reportData);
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
        
        .report-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .report-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .filter-card {
            background: #f8f9fa;
            border-radius: 8px;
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
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .grades-table {
            margin-bottom: 0;
        }
        
        .grades-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-top: none;
        }
        
        .grade-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
            min-width: 35px;
            text-align: center;
        }
        
        .student-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }
        
        .export-buttons {
            margin-bottom: 20px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--secondary-color);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            
            .report-container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .report-header {
                background: #0d6efd !important;
                -webkit-print-color-adjust: exact;
            }
            
            .stats-card {
                box-shadow: none;
                border: 1px solid #dee2e6;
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
                <h2 class="h3 mb-4">Grades Report</h2>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $successMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $errorMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="report-container">
            <div class="report-header">
                <h4 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Grades Report</h4>
                <p class="mb-0">Generate and view academic performance reports</p>
            </div>

            <div class="p-4">
                <!-- Report Filters -->
                <div class="filter-card no-print">
                    <h5 class="mb-3">Report Filters</h5>
                    <form method="GET" action="grades_report.php" class="row g-3">
                        <div class="col-md-3">
                            <label for="class_id" class="form-label">Class</label>
                            <select class="form-select" id="class_id" name="class_id" required>
                                <option value="">Select Class</option>
                                <?php foreach ($classOptions as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" 
                                        <?php echo ($selectedClass == $class['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name'] . ' (Grade ' . $class['class_numeric'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="subject_id" class="form-label">Subject</label>
                            <select class="form-select" id="subject_id" name="subject_id" required>
                                <option value="">Select Subject</option>
                                <?php if (!empty($subjectOptions)): ?>
                                    <?php foreach ($subjectOptions as $subject): ?>
                                        <option value="<?php echo $subject['id']; ?>" 
                                            <?php echo ($selectedSubject == $subject['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($subject['subject_name'] . ' (' . $subject['subject_code'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="term" class="form-label">Term</label>
                            <select class="form-select" id="term" name="term" required>
                                <option value="">Select Term</option>
                                <?php foreach ($termOptions as $term): ?>
                                    <option value="<?php echo $term; ?>" 
                                        <?php echo ($selectedTerm == $term) ? 'selected' : ''; ?>>
                                        <?php echo ucfirst(str_replace('term', 'Term ', $term)); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="academic_year" class="form-label">Academic Year</label>
                            <input type="number" class="form-control" id="academic_year" name="academic_year" 
                                   value="<?php echo $academicYear; ?>" min="2020" max="2030" required>
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Generate
                            </button>
                        </div>
                    </form>
                </div>

                <?php if (!empty($reportData)): ?>
                    <!-- Report Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $stats['total_students']; ?></div>
                                <div class="stats-label">Total Students</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $stats['graded_students']; ?></div>
                                <div class="stats-label">Graded Students</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $stats['average_total']; ?>%</div>
                                <div class="stats-label">Average Score</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $stats['highest_score']; ?>%</div>
                                <div class="stats-label">Highest Score</div>
                            </div>
                        </div>
                    </div>

                    <!-- Export Buttons -->
                    <div class="export-buttons no-print">
                        <button onclick="window.print()" class="btn btn-outline-primary">
                            <i class="fas fa-print me-2"></i> Print Report
                        </button>
                       <!-- <a href="export.php?type=grades&class_id=<?php echo $selectedClass; ?>&subject_id=<?php echo $selectedSubject; ?>&term=<?php echo $selectedTerm; ?>&academic_year=<?php echo $academicYear; ?>" 
                           class="btn btn-outline-success ms-2">
                            <i class="fas fa-file-excel me-2"></i> Export to Excel
                        </a>
                        <a href="export.php?type=grades_pdf&class_id=<?php echo $selectedClass; ?>&subject_id=<?php echo $selectedSubject; ?>&term=<?php echo $selectedTerm; ?>&academic_year=<?php echo $academicYear; ?>" 
                           class="btn btn-outline-danger ms-2">
                            <i class="fas fa-file-pdf me-2"></i> Export to PDF
                        </a>-->
                    </div>

                    <!-- Grades Table -->
                    <div class="card">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                Grades Report - 
                                <?php 
                                $subjectName = $reportData[0]['subject_name'] ?? 'Selected Subject';
                                $className = $reportData[0]['class_name'] ?? 'Selected Class';
                                $termDisplay = ucfirst(str_replace('term', 'Term ', $selectedTerm));
                                echo htmlspecialchars("$subjectName - $className - $termDisplay $academicYear");
                                ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover grades-table">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Student ID</th>
                                            <th>Class/Section</th>
                                            <th>CA Score (30%)</th>
                                            <th>Mid-Exam (20%)</th>
                                            <th>Final Exam (50%)</th>
                                            <th>Total Score</th>
                                            <th>Grade</th>
                                            <th>Comments</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($reportData as $student): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" 
                                                             alt="Student" class="student-photo me-2">
                                                        <div>
                                                            <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo htmlspecialchars($student['student_code']); ?></td>
                                                <td>
                                                    <?php 
                                                    $classSection = htmlspecialchars($student['class_name'] ?? 'N/A');
                                                    if (!empty($student['section_name'])) {
                                                        $classSection .= ' - ' . htmlspecialchars($student['section_name']);
                                                    }
                                                    echo $classSection;
                                                    ?>
                                                </td>
                                                <td class="<?php echo empty($student['continuous_assessment']) ? 'text-muted' : ''; ?>">
                                                    <?php echo !empty($student['continuous_assessment']) ? htmlspecialchars($student['continuous_assessment']) : 'N/A'; ?>
                                                </td>
                                                <td class="<?php echo empty($student['mid_exam']) ? 'text-muted' : ''; ?>">
                                                    <?php echo !empty($student['mid_exam']) ? htmlspecialchars($student['mid_exam']) : 'N/A'; ?>
                                                </td>
                                                <td class="<?php echo empty($student['final_exam']) ? 'text-muted' : ''; ?>">
                                                    <?php echo !empty($student['final_exam']) ? htmlspecialchars($student['final_exam']) : 'N/A'; ?>
                                                </td>
                                                <td class="<?php echo empty($student['total_score']) ? 'text-muted' : 'fw-bold'; ?>">
                                                    <?php echo !empty($student['total_score']) ? htmlspecialchars($student['total_score']) : 'N/A'; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($student['grade'])): ?>
                                                        <?php $gradeColor = getGradeColor($student['grade']); ?>
                                                        <span class="badge bg-<?php echo $gradeColor; ?> grade-badge">
                                                            <?php echo htmlspecialchars($student['grade']); ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="small">
                                                    <?php echo !empty($student['comments']) ? htmlspecialchars($student['comments']) : '—'; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <i class="fas fa-file-alt"></i>
                        <h5><?php echo empty($selectedClass) ? 'No Report Generated' : 'Select Subject and Term'; ?></h5>
                        <p>
                            <?php if (empty($selectedClass)): ?>
                                Please select a class, subject, and term to generate a grades report.
                            <?php else: ?>
                                Class <?php echo htmlspecialchars($selectedClass); ?> selected. Please choose a subject and term to generate the report.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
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
            // Update subject dropdown when class changes
            document.getElementById('class_id').addEventListener('change', function() {
                if (this.value) {
                    // Reload the page with the selected class
                    window.location.href = 'grades_report.php?class_id=' + this.value;
                }
            });
        });
    </script>
</body>
</html>
