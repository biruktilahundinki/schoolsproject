<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has record officer role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_RECORD_OFFICER);

// Set page title
$pageTitle = "Generate Report Cards";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$classOptions = [];
$termOptions = TERMS;
$selectedClass = $_GET['class_id'] ?? '';
$selectedTerm = $_GET['term'] ?? '';
$academicYear = $_GET['academic_year'] ?? date('Y');
$searchTerm = $_GET['search'] ?? '';
$studentId = $_GET['student_id'] ?? '';
$reportCards = [];
$errorMessage = '';
$successMessage = '';

try {
    // Get all classes
    $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric, class_name");
    $classOptions = $stmt->fetchAll();

    // Generate report cards if class and term are selected
    if (!empty($selectedClass) && !empty($selectedTerm)) {
        // Build query for students
        $query = "
            SELECT 
                s.id, s.id as student_id, s.date_of_birth, s.gender, s.address, s.phone,
                s.guardian_name, s.guardian_phone, s.guardian_relation,
                u.first_name, u.last_name, u.profile_picture,
                c.class_name, c.class_numeric,
                sec.section_name
            FROM students s
            JOIN users u ON s.user_id = u.id
            JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE s.class_id = ?
        ";
        
        $params = [$selectedClass];
        
        if (!empty($searchTerm)) {
            $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR s.id LIKE ?)";
            $searchParam = "%$searchTerm%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
        }
        
        // Add specific student filter if provided
        if (!empty($studentId)) {
            // Note: studentId here refers to the internal student record ID (s.id)
            $query .= " AND s.id = ?";
            $params[] = $studentId;
        }
        
        $query .= " ORDER BY u.first_name, u.last_name";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $students = $stmt->fetchAll();

        if (empty($students)) {
            $errorMessage = "No students found matching your criteria.";
        } else {
            // Get grades for each student
            foreach ($students as $student) {
                $stmt = $pdo->prepare("
                    SELECT 
                        g.*, 
                        s.subject_name, s.subject_code,
                        u.first_name as teacher_first_name, 
                        u.last_name as teacher_last_name
                    FROM grades g
                    JOIN subjects s ON g.subject_id = s.id
                    LEFT JOIN teachers t ON g.recorded_by = t.id
                    LEFT JOIN users u ON t.user_id = u.id
                    WHERE g.student_id = ? AND g.term = ? AND g.class_id = ?
                    ORDER BY s.subject_name
                ");
                $stmt->execute([$student['id'], $selectedTerm, $selectedClass]);
                $grades = $stmt->fetchAll();

                // Calculate statistics
                $totalSubjects = count($grades);
                $totalScore = 0;
                $passedSubjects = 0;
                $failedSubjects = 0;
                
                foreach ($grades as $grade) {
                    $totalScore += $grade['total_score'];
                    if ($grade['grade'] != 'F') {
                        $passedSubjects++;
                    } else {
                        $failedSubjects++;
                    }
                }
                
                $averageScore = $totalSubjects > 0 ? round($totalScore / $totalSubjects, 2) : 0;
                
                // Determine overall performance
                $overallGrade = 'F';
                $overallRemarks = 'Needs Improvement';
                
                if ($averageScore >= 90) {
                    $overallGrade = 'A+';
                    $overallRemarks = 'Outstanding';
                } elseif ($averageScore >= 80) {
                    $overallGrade = 'A';
                    $overallRemarks = 'Excellent';
                } elseif ($averageScore >= 75) {
                    $overallGrade = 'B+';
                    $overallRemarks = 'Very Good';
                } elseif ($averageScore >= 70) {
                    $overallGrade = 'B';
                    $overallRemarks = 'Good';
                } elseif ($averageScore >= 65) {
                    $overallGrade = 'C+';
                    $overallRemarks = 'Satisfactory';
                } elseif ($averageScore >= 60) {
                    $overallGrade = 'C';
                    $overallRemarks = 'Average';
                } elseif ($averageScore >= 50) {
                    $overallGrade = 'D';
                    $overallRemarks = 'Below Average';
                }

                // Get teacher comments
                $stmt = $pdo->prepare("
                    SELECT tc.*, 
                           u.first_name as teacher_first_name, 
                           u.last_name as teacher_last_name
                    FROM teacher_comments tc
                    JOIN teachers t ON tc.teacher_id = t.id
                    JOIN users u ON t.user_id = u.id
                    WHERE tc.student_id = ? AND tc.term = ?
                ");
                $stmt->execute([$student['id'], $selectedTerm]);
                $comments = $stmt->fetchAll();

                // Get class teacher
                $stmt = $pdo->prepare("
                    SELECT t.*, u.first_name, u.last_name 
                    FROM teachers t
                    JOIN users u ON t.user_id = u.id
                    JOIN classes c ON t.id = c.class_teacher_id
                    WHERE c.id = ?
                ");
                $stmt->execute([$selectedClass]);
                $classTeacher = $stmt->fetch();

                // Get principal/director info
                $stmt = $pdo->prepare("
                    SELECT u.first_name, u.last_name 
                    FROM users u
                    WHERE u.role = 'director' AND u.status = 'active'
                    LIMIT 1
                ");
                $stmt->execute();
                $principal = $stmt->fetch();

                // Add to report cards
                $reportCards[] = [
                    'student' => $student,
                    'grades' => $grades,
                    'statistics' => [
                        'total_subjects' => $totalSubjects,
                        'total_score' => $totalScore,
                        'average_score' => $averageScore,
                        'passed_subjects' => $passedSubjects,
                        'failed_subjects' => $failedSubjects,
                        'overall_grade' => $overallGrade,
                        'overall_remarks' => $overallRemarks
                    ],
                    'comments' => $comments,
                    'class_teacher' => $classTeacher,
                    'principal' => $principal
                ];
            }
        }
    }

} catch (PDOException $e) {
    error_log("Error in generate_report_cards: " . $e->getMessage());
    $errorMessage = "An error occurred while generating report cards. Please try again.";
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
        
        .report-card {
            border: 2px solid #dee2e6;
            border-radius: 10px;
            margin-bottom: 30px;
            background: white;
            page-break-inside: avoid;
        }
        
        .report-card-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 15px;
            border-radius: 8px 8px 0 0;
        }
        
        .school-header {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }
        
        .school-logo {
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        
        .student-photo {
            width: 120px;
            height: 120px;
            border-radius: 5px;
            object-fit: cover;
            border: 3px solid #dee2e6;
        }
        
        .grade-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
            min-width: 35px;
            text-align: center;
        }
        
        .performance-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .stats-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .signature-area {
            border-top: 1px dashed #dee2e6;
            padding-top: 15px;
            margin-top: 20px;
        }
        
        .comments-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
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
        
        .search-results-info {
            background-color: #e9ecef;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .student-selector {
            max-height: 200px;
            overflow-y: auto;
        }
        
        .student-option {
            padding: 8px 12px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .student-option:hover {
            background-color: #f8f9fa;
        }
        
        .student-option.selected {
            background-color: #e3f2fd;
            border-left: 3px solid var(--primary-color);
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            
            .report-container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .report-card {
                border: 1px solid #000;
                page-break-inside: avoid;
            }
            
            .school-header {
                background: white !important;
                -webkit-print-color-adjust: exact;
            }
            
            .report-card-header {
                background: #0d6efd !important;
                -webkit-print-color-adjust: exact;
            }
            
            .btn {
                display: none !important;
            }
            
            .container-fluid {
                padding: 0 !important;
            }
            
            body {
                background: white !important;
            }
        }
        
        @page {
            size: portrait;
            margin: 0.5in;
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
                <h2 class="h3 mb-4">Generate Report Cards</h2>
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
                <h4 class="mb-0"><i class="fas fa-file-pdf me-2"></i>Report Card Generation</h4>
                <p class="mb-0">Generate professional report cards for students</p>
            </div>

            <div class="p-4">
                <!-- Report Filters -->
                <div class="filter-card no-print">
                    <h5 class="mb-3">Report Card Filters</h5>
                    <form method="GET" action="generate_report_cards.php" class="row g-3">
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
                        
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search Students</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   placeholder="Search by name or ID" value="<?php echo htmlspecialchars($searchTerm); ?>">
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Generate
                            </button>
                        </div>
                    </form>
                    
                    <!-- Student Selector (only shown when class is selected) -->
                    <?php if ($selectedClass && !$studentId): ?>
                        <?php
                        // Get all students for the selected class for the selector
                        $stmt = $pdo->prepare("
                            SELECT s.id, u.first_name, u.last_name
                            FROM students s
                            JOIN users u ON s.user_id = u.id
                            WHERE s.class_id = ?
                            ORDER BY u.first_name, u.last_name
                        ");
                        $stmt->execute([$selectedClass]);
                        $allStudents = $stmt->fetchAll();
                        ?>
                        
                        <?php if (!empty($allStudents)): ?>
                            <div class="mt-3">
                                <label class="form-label">Or select a specific student:</label>
                                <div class="student-selector border rounded">
                                    <?php foreach ($allStudents as $student): ?>
                                        <div class="student-option <?php echo ($studentId == $student['id']) ? 'selected' : ''; ?>"
                                             onclick="selectStudent(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>')">
                                            <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                            <!-- Removed s.student_id column reference and just display student id -->
                                            <small class="text-muted">ID: <?php echo htmlspecialchars($student['id']); ?></small>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <?php if (!empty($reportCards)): ?>
                    <!-- Search Results Info -->
                    <?php if (!empty($searchTerm) || !empty($studentId)): ?>
                        <div class="search-results-info no-print">
                            <i class="fas fa-info-circle me-2"></i>
                            Showing <?php echo count($reportCards); ?> student(s) 
                            <?php if (!empty($searchTerm)): ?>
                                matching "<strong><?php echo htmlspecialchars($searchTerm); ?></strong>"
                            <?php endif; ?>
                            <?php if (!empty($studentId)): ?>
                                for the selected student
                            <?php endif; ?>
                            <a href="generate_report_cards.php?class_id=<?php echo $selectedClass; ?>&term=<?php echo $selectedTerm; ?>&academic_year=<?php echo $academicYear; ?>" 
                               class="btn btn-sm btn-outline-secondary ms-2">
                                <i class="fas fa-times me-1"></i> Clear filters
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Export Buttons -->
                    <div class="export-buttons no-print">
                        <button onclick="window.print()" class="btn btn-outline-primary">
                            <i class="fas fa-print me-2"></i> Print All Report Cards
                        </button>
                        <!--<a href="export.php?type=report_cards&class_id=<?php echo $selectedClass; ?>&term=<?php echo $selectedTerm; ?>&academic_year=<?php echo $academicYear; ?>&search=<?php echo urlencode($searchTerm); ?>&student_id=<?php echo $studentId; ?>" 
                           class="btn btn-outline-success ms-2">
                            <i class="fas fa-file-excel me-2"></i> Export to Excel
                        </a>
                        <a href="export.php?type=report_cards_pdf&class_id=<?php echo $selectedClass; ?>&term=<?php echo $selectedTerm; ?>&academic_year=<?php echo $academicYear; ?>&search=<?php echo urlencode($searchTerm); ?>&student_id=<?php echo $studentId; ?>" 
                           class="btn btn-outline-danger ms-2">
                            <i class="fas fa-file-pdf me-2"></i> Export to PDF
                        </a>-->
                    </div>

                    <!-- Report Cards -->
                    <?php foreach ($reportCards as $index => $report): ?>
                        <?php 
                        $student = $report['student'];
                        $grades = $report['grades'];
                        $stats = $report['statistics'];
                        $comments = $report['comments'];
                        $classTeacher = $report['class_teacher'];
                        $principal = $report['principal'];
                        ?>
                        
                        <div class="report-card">
                            <!-- School Header -->
                            <div class="school-header">
                               <img src="/visionAcademy/assets/img/logoVisionn.png" alt="School Logo" height="75" class="d-inline-block align-text-top me-2">
                                <h2>Vision Academy</h2>
                                <p class="mb-0">Hossana, Ethiopia</p>
                                <h4 class="mt-3">STUDENT REPORT CARD</h4>
                                <p>
                                    <?php 
                                    $termDisplay = ucfirst(str_replace('term', 'Term ', $selectedTerm));
                                    echo htmlspecialchars("$termDisplay $academicYear");
                                    ?>
                                </p>
                            </div>
                            
                            <div class="p-4">
                                <!-- Student Information -->
                                <div class="row mb-4">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-sm">
                                                    <tr>
                                                        <th>Student Name:</th>
                                                        <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Student ID:</th>
                                                        <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Class:</th>
                                                        <td>
                                                            <?php echo htmlspecialchars($student['class_name']); ?>
                                                            <?php if (!empty($student['section_name'])): ?>
                                                                - Section <?php echo htmlspecialchars($student['section_name']); ?>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-sm">
                                                    <tr>
                                                        <th>Date of Birth:</th>
                                                        <td><?php echo !empty($student['date_of_birth']) ? date('M j, Y', strtotime($student['date_of_birth'])) : 'N/A'; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Gender:</th>
                                                        <td><?php echo !empty($student['gender']) ? ucfirst($student['gender']) : 'N/A'; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Guardian:</th>
                                                        <td><?php echo !empty($student['guardian_name']) ? htmlspecialchars($student['guardian_name']) : 'N/A'; ?></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <img src="<?php echo !empty($student['profile_picture']) ? '../' . PROFILE_PIC_PATH . $student['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                             alt="Student Photo" class="student-photo mb-2">
                                        <div class="small text-muted">Student Photo</div>
                                    </div>
                                </div>
                                
                                <!-- Academic Performance -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <h5 class="mb-3"><i class="fas fa-graduation-cap me-2"></i>Academic Performance</h5>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Subject</th>
                                                        <th>Subject Code</th>
                                                        <th>CA (30%)</th>
                                                        <th>Mid-Exam (20%)</th>
                                                        <th>Final (50%)</th>
                                                        <th>Total Score</th>
                                                        <th>Grade</th>
                                                        <th>Teacher</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($grades)): ?>
                                                        <?php foreach ($grades as $grade): ?>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                                                <td><?php echo htmlspecialchars($grade['subject_code']); ?></td>
                                                                <td><?php echo !empty($grade['continuous_assessment']) ? htmlspecialchars($grade['continuous_assessment']) : 'N/A'; ?></td>
                                                                <td><?php echo !empty($grade['mid_exam']) ? htmlspecialchars($grade['mid_exam']) : 'N/A'; ?></td>
                                                                <td><?php echo !empty($grade['final_exam']) ? htmlspecialchars($grade['final_exam']) : 'N/A'; ?></td>
                                                                <td class="fw-bold"><?php echo !empty($grade['total_score']) ? htmlspecialchars($grade['total_score']) : 'N/A'; ?></td>
                                                                <td>
                                                                    <?php if (!empty($grade['grade'])): ?>
                                                                        <?php $gradeColor = getGradeColor($grade['grade']); ?>
                                                                        <span class="badge bg-<?php echo $gradeColor; ?> grade-badge">
                                                                            <?php echo htmlspecialchars($grade['grade']); ?>
                                                                        </span>
                                                                    <?php else: ?>
                                                                        <span class="text-muted">N/A</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td class="small">
                                                                    <?php if (!empty($grade['teacher_first_name'])): ?>
                                                                        <?php echo htmlspecialchars($grade['teacher_first_name'] . ' ' . $grade['teacher_last_name']); ?>
                                                                    <?php else: ?>
                                                                        <span class="text-muted">N/A</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="8" class="text-center text-muted py-3">
                                                                No grade data available for this term.
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Performance Summary -->
                                <div class="row mb-4">
                                    <div class="col-md-8">
                                        <h5 class="mb-3"><i class="fas fa-chart-line me-2"></i>Performance Summary</h5>
                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <div class="performance-card text-center">
                                                    <div class="stats-number"><?php echo $stats['total_subjects']; ?></div>
                                                    <div class="stats-label">Total Subjects</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="performance-card text-center">
                                                    <div class="stats-number"><?php echo $stats['passed_subjects']; ?></div>
                                                    <div class="stats-label">Subjects Passed</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="performance-card text-center">
                                                    <div class="stats-number"><?php echo $stats['failed_subjects']; ?></div>
                                                    <div class="stats-label">Subjects Failed</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="performance-card text-center">
                                                    <div class="stats-number"><?php echo $stats['average_score']; ?>%</div>
                                                    <div class="stats-label">Average Score</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Overall Grade -->
                                        <div class="performance-card">
                                            <div class="row align-items-center">
                                                <div class="col-md-6">
                                                    <h6 class="mb-1">Overall Performance</h6>
                                                    <p class="mb-0 text-muted">Based on all subjects</p>
                                                </div>
                                                <div class="col-md-6 text-center">
                                                    <?php $overallGradeColor = getGradeColor($stats['overall_grade']); ?>
                                                    <span class="badge bg-<?php echo $overallGradeColor; ?>" style="font-size: 1.2rem; padding: 0.5em 1em;">
                                                        <?php echo htmlspecialchars($stats['overall_grade']); ?>
                                                    </span>
                                                    <div class="mt-1 fw-bold"><?php echo htmlspecialchars($stats['overall_remarks']); ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Grading Scale</h5>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Grade</th>
                                                        <th>Score Range</th>
                                                        <th>Points</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach (GRADE_SCALE as $grade => $scale): ?>
                                                        <tr>
                                                            <td>
                                                                <span class="badge bg-<?php echo getGradeColor($grade); ?>">
                                                                    <?php echo $grade; ?>
                                                                </span>
                                                            </td>
                                                            <td><?php echo $scale['min']; ?> - <?php echo $scale['max']; ?>%</td>
                                                            <td><?php echo $scale['points']; ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Teacher Comments -->
                                <?php if (!empty($comments)): ?>
                                    <div class="comments-section">
                                        <h5 class="mb-3"><i class="fas fa-comment me-2"></i>Teacher Comments</h5>
                                        <?php foreach ($comments as $comment): ?>
                                            <div class="mb-3">
                                                <div class="fw-bold">
                                                    <?php echo htmlspecialchars($comment['teacher_first_name'] . ' ' . $comment['teacher_last_name']); ?>
                                                </div>
                                                <?php if (!empty($comment['behavioral_comment'])): ?>
                                                    <div class="mb-1">
                                                        <span class="text-muted">Behavior: </span>
                                                        <?php echo htmlspecialchars($comment['behavioral_comment']); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (!empty($comment['academic_comment'])): ?>
                                                    <div>
                                                        <span class="text-muted">Academic: </span>
                                                        <?php echo htmlspecialchars($comment['academic_comment']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Signatures -->
                                <div class="row signature-area">
                                    <div class="col-md-4 text-center">
                                        <?php if (!empty($classTeacher)): ?>
                                            <div class="mb-2" style="border-bottom: 1px solid #000; width: 200px; display: inline-block;"></div>
                                            <div class="fw-bold"><?php echo htmlspecialchars($classTeacher['first_name'] . ' ' . $classTeacher['last_name']); ?></div>
                                            <div class="text-muted">Class Teacher</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="mb-2" style="border-bottom: 1px solid #000; width: 200px; display: inline-block;"></div>
                                        <div class="fw-bold">Parent/Guardian Signature</div>
                                        <div class="text-muted">Date: ________________</div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <?php if (!empty($principal)): ?>
                                            <div class="mb-2" style="border-bottom: 1px solid #000; width: 200px; display: inline-block;"></div>
                                            <div class="fw-bold"><?php echo htmlspecialchars($principal['first_name'] . ' ' . $principal['last_name']); ?></div>
                                            <div class="text-muted">School Principal</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Footer -->
                                <div class="text-center mt-4">
                                    <p class="text-muted small">
                                        Generated on: <?php echo date('F j, Y, g:i a'); ?> | 
                                        Vision Academy School  Management System
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Print break after each report card -->
                        <div class="no-print" style="border-bottom: 2px dashed #dee2e6; margin: 20px 0;"></div>
                    <?php endforeach; ?>
                    
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <i class="fas fa-file-alt"></i>
                        <h5><?php echo empty($selectedClass) ? 'No Report Cards Generated' : 'Select Class and Term'; ?></h5>
                        <p>
                            <?php if (empty($selectedClass)): ?>
                                Please select a class and term to generate report cards.
                            <?php else: ?>
                                No students found matching your criteria. Please try different search terms or select a different class.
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
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Update the page title when printing
            const originalTitle = document.title;
            window.addEventListener('beforeprint', function() {
                document.title = "Report Cards - <?php echo htmlspecialchars("Term $selectedTerm $academicYear"); ?> - Vision Academy";
            });
            
            window.addEventListener('afterprint', function() {
                document.title = originalTitle;
            });
            
            // Add page breaks for printing
            const style = document.createElement('style');
            style.innerHTML = `
                @media print {
                    .report-card {
                        page-break-after: always;
                    }
                    .report-card:last-child {
                        page-break-after: avoid;
                    }
                }
            `;
            document.head.appendChild(style);
        });
        
        function selectStudent(studentId, studentName) {
            // Create a hidden form to submit the student selection
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = 'generate_report_cards.php';
            
            // Add current parameters
            const classId = document.getElementById('class_id').value;
            const term = document.getElementById('term').value;
            const academicYear = document.getElementById('academic_year').value;
            const search = document.getElementById('search').value;
            
            addHiddenField(form, 'class_id', classId);
            addHiddenField(form, 'term', term);
            addHiddenField(form, 'academic_year', academicYear);
            addHiddenField(form, 'search', search);
            addHiddenField(form, 'student_id', studentId);
            
            document.body.appendChild(form);
            form.submit();
        }
        
        function addHiddenField(form, name, value) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            form.appendChild(input);
        }
        
        // Clear student selection when search is used
        document.getElementById('search').addEventListener('input', function() {
            if (this.value.trim() !== '') {
                // Remove student_id from URL if search is being used
                const url = new URL(window.location);
                url.searchParams.delete('student_id');
                window.history.replaceState({}, '', url);
            }
        });
    </script>
</body>
</html>
