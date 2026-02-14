<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has record officer role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_RECORD_OFFICER);

// Set page title
$pageTitle = "Generate Transcripts";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$classOptions = [];
$selectedClass = $_GET['class_id'] ?? '';
$selectedStudent = $_GET['student_id'] ?? '';
$academicYear = $_GET['academic_year'] ?? date('Y');
$searchTerm = $_GET['search'] ?? '';
$transcripts = [];
$errorMessage = '';
$successMessage = '';

try {
    // Get all classes
    $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric, class_name");
    $classOptions = $stmt->fetchAll();

    // Generate transcripts if student is selected
    if (!empty($selectedStudent)) {
        // Get student details
        $stmt = $pdo->prepare("
            SELECT 
                s.id, s.date_of_birth, s.gender, s.address, s.phone,
                s.guardian_name, s.guardian_phone, s.guardian_relation,
                s.enrollment_date,
                u.first_name, u.last_name, u.profile_picture,
                c.class_name, c.class_numeric,
                sec.section_name
            FROM students s
            JOIN users u ON s.user_id = u.id
            JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE s.id = ?
        ");
        $stmt->execute([$selectedStudent]);
        $student = $stmt->fetch();

        if (!$student) {
            $errorMessage = "Student not found.";
        } else {
            // Get all grades for the student across all terms and classes
            $stmt = $pdo->prepare("
                SELECT 
                    g.*, 
                    s.subject_name, s.subject_code,
                    c.class_name, c.class_numeric,
                    u.first_name as teacher_first_name, 
                    u.last_name as teacher_last_name
                FROM grades g
                JOIN subjects s ON g.subject_id = s.id
                JOIN classes c ON g.class_id = c.id
                LEFT JOIN teachers t ON g.recorded_by = t.id
                LEFT JOIN users u ON t.user_id = u.id
                WHERE g.student_id = ?
                ORDER BY c.class_numeric, g.term, s.subject_name
            ");
            $stmt->execute([$selectedStudent]);
            $allGrades = $stmt->fetchAll();

            if (empty($allGrades)) {
                $errorMessage = "No grade records found for this student.";
            } else {
                // Organize grades by class and term
                $gradesByClassTerm = [];
                $classHistory = [];
                
                foreach ($allGrades as $grade) {
                    $classId = $grade['class_id'];
                    $term = $grade['term'];
                    
                    if (!isset($gradesByClassTerm[$classId])) {
                        $gradesByClassTerm[$classId] = [];
                        $classHistory[$classId] = [
                            'class_name' => $grade['class_name'],
                            'class_numeric' => $grade['class_numeric']
                        ];
                    }
                    
                    if (!isset($gradesByClassTerm[$classId][$term])) {
                        $gradesByClassTerm[$classId][$term] = [];
                    }
                    
                    $gradesByClassTerm[$classId][$term][] = $grade;
                }

                // Calculate GPA and statistics for each term
                $termStats = [];
                $overallStats = [
                    'total_credits' => 0,
                    'total_grade_points' => 0,
                    'total_subjects' => 0
                ];

                foreach ($gradesByClassTerm as $classId => $terms) {
                    foreach ($terms as $term => $grades) {
                        $termTotalPoints = 0;
                        $termTotalCredits = 0;
                        $termTotalSubjects = count($grades);
                        
                        foreach ($grades as $grade) {
                            // Safely get grade points
                            $gradeLetter = $grade['grade'] ?? 'F';
                            $gradePoints = isset(GRADE_SCALE[$gradeLetter]) ? GRADE_SCALE[$gradeLetter]['points'] : 0;
                            $credits = 1; // Assuming each subject is 1 credit
                            
                            $termTotalPoints += $gradePoints * $credits;
                            $termTotalCredits += $credits;
                        }
                        
                        $termGPA = $termTotalCredits > 0 ? round($termTotalPoints / $termTotalCredits, 2) : 0;
                        
                        $termStats[$classId][$term] = [
                            'gpa' => $termGPA,
                            'total_subjects' => $termTotalSubjects,
                            'total_credits' => $termTotalCredits,
                            'total_points' => $termTotalPoints
                        ];
                        
                        $overallStats['total_credits'] += $termTotalCredits;
                        $overallStats['total_grade_points'] += $termTotalPoints;
                        $overallStats['total_subjects'] += $termTotalSubjects;
                    }
                }

                // Calculate cumulative GPA
                $cumulativeGPA = $overallStats['total_credits'] > 0 ? 
                    round($overallStats['total_grade_points'] / $overallStats['total_credits'], 2) : 0;

                // Get principal/director info
                $stmt = $pdo->prepare("
                    SELECT u.first_name, u.last_name 
                    FROM users u
                    WHERE u.role = 'director' AND u.status = 'active'
                    LIMIT 1
                ");
                $stmt->execute();
                $principal = $stmt->fetch();

                // Get registrar info (current user)
                $registrar = [
                    'first_name' => $_SESSION['first_name'] ?? 'Record',
                    'last_name' => $_SESSION['last_name'] ?? 'Officer'
                ];

                // Prepare transcript data
                $transcripts[] = [
                    'student' => $student,
                    'grades_by_class_term' => $gradesByClassTerm,
                    'class_history' => $classHistory,
                    'term_stats' => $termStats,
                    'overall_stats' => $overallStats,
                    'cumulative_gpa' => $cumulativeGPA,
                    'principal' => $principal,
                    'registrar' => $registrar
                ];
                
                $successMessage = "Transcript generated successfully for " . htmlspecialchars($student['first_name'] . ' ' . $student['last_name']);
            }
        }
    }

    // Get students for search and selection
    $students = [];
    if (!empty($selectedClass) || !empty($searchTerm)) {
        $query = "
            SELECT s.id, u.first_name, u.last_name, c.class_name
            FROM students s
            JOIN users u ON s.user_id = u.id
            JOIN classes c ON s.class_id = c.id
            WHERE u.status = 'active'
        ";
        
        $params = [];
        
        if (!empty($selectedClass)) {
            $query .= " AND s.class_id = ?";
            $params[] = $selectedClass;
        }
        
        if (!empty($searchTerm)) {
            $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ?)";
            $searchParam = "%$searchTerm%";
            $params[] = $searchParam;
            $params[] = $searchParam;

        }
        
        $query .= " ORDER BY u.first_name, u.last_name";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $students = $stmt->fetchAll();
    }

} catch (PDOException $e) {
    error_log("Error in generate_transcripts: " . $e->getMessage());
    $errorMessage = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    error_log("Error in generate_transcripts: " . $e->getMessage());
    $errorMessage = "An error occurred while generating transcripts. Please try again.";
}

// Function to get grade color
function getGradeColor($grade) {
    if (empty($grade)) return 'secondary';
    
    switch ($grade) {
        case 'A+': case 'A': return 'success';
        case 'B+': case 'B': return 'primary';
        case 'C+': case 'C': return 'info';
        case 'D': return 'warning';
        case 'F': return 'danger';
        default: return 'secondary';
    }
}

// Function to get academic standing based on GPA
function getAcademicStanding($gpa) {
    if ($gpa >= 3.5) return 'First Class Honors';
    if ($gpa >= 3.0) return 'Second Class Upper';
    if ($gpa >= 2.5) return 'Second Class Lower';
    if ($gpa >= 2.0) return 'Pass';
    return 'Probation';
}

// Function to safely get grade points
function getGradePoints($grade) {
    return isset(GRADE_SCALE[$grade]) ? GRADE_SCALE[$grade]['points'] : 0;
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
        
        .transcript-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .transcript-header {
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
        
        .transcript-card {
            border: 2px solid #dee2e6;
            border-radius: 10px;
            margin-bottom: 30px;
            background: white;
            page-break-inside: avoid;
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
        
        .transcript-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .academic-summary {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .gpa-badge {
            font-size: 1.2rem;
            padding: 0.5em 1em;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            
            .transcript-container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .transcript-card {
                border: 1px solid #000;
                page-break-inside: avoid;
            }
            
            .school-header {
                background: white !important;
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
                <h2 class="h3 mb-4">Generate Transcripts</h2>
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

        <div class="transcript-container">
            <div class="transcript-header">
                <h4 class="mb-0"><i class="fas fa-scroll me-2"></i>Academic Transcript Generation</h4>
                <p class="mb-0">Generate official academic transcripts for students</p>
            </div>

            <div class="p-4">
                <!-- Transcript Filters -->
                <div class="filter-card no-print">
                    <h5 class="mb-3">Transcript Filters</h5>
                    <form method="GET" action="generate_transcripts.php" class="row g-3">
                        <div class="col-md-3">
                            <label for="class_id" class="form-label">Filter by Class</label>
                            <select class="form-select" id="class_id" name="class_id">
                                <option value="">All Classes</option>
                                <?php foreach ($classOptions as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" 
                                        <?php echo ($selectedClass == $class['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name'] . ' (Grade ' . $class['class_numeric'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="academic_year" class="form-label">Academic Year</label>
                            <input type="number" class="form-control" id="academic_year" name="academic_year" 
                                   value="<?php echo $academicYear; ?>" min="2020" max="2030">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search Students</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   placeholder="Search by name or ID" value="<?php echo htmlspecialchars($searchTerm); ?>">
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Search
                            </button>
                        </div>
                    </form>
                    
                    <!-- Student Selector -->
                    <?php if (!empty($students)): ?>
                        <div class="mt-3">
                            <label class="form-label">Select a student to generate transcript:</label>
                            <div class="student-selector border rounded">
                                <?php foreach ($students as $student): ?>
                                    <div class="student-option <?php echo ($selectedStudent == $student['id']) ? 'selected' : ''; ?>"
                                         onclick="selectStudent(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>')">
                                        <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                        <small class="text-muted">
                                            ID: <?php echo htmlspecialchars($student['id']); ?> | 
                                            <!-- Changed from student_id to id -->
                                            Class: <?php echo htmlspecialchars($student['class_name']); ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php elseif (!empty($selectedClass) || !empty($searchTerm)): ?>
                        <div class="mt-3">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                No students found matching your criteria.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($transcripts)): ?>
                    <!-- Search Results Info -->
                    <?php if (!empty($searchTerm)): ?>
                        <div class="search-results-info no-print">
                            <i class="fas fa-info-circle me-2"></i>
                            Showing transcript for selected student
                            <a href="generate_transcripts.php" 
                               class="btn btn-sm btn-outline-secondary ms-2">
                                <i class="fas fa-times me-1"></i> Clear filters
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Export Buttons -->
                    <div class="export-buttons no-print">
                        <button onclick="window.print()" class="btn btn-outline-primary">
                            <i class="fas fa-print me-2"></i> Print Transcript
                        </button>
                       <!-- <a href="export.php?type=transcript&student_id=<?php echo $selectedStudent; ?>&academic_year=<?php echo $academicYear; ?>" 
                           class="btn btn-outline-success ms-2">
                            <i class="fas fa-file-excel me-2"></i> Export to Excel
                        </a>
                        <a href="export.php?type=transcript_pdf&student_id=<?php echo $selectedStudent; ?>&academic_year=<?php echo $academicYear; ?>" 
                           class="btn btn-outline-danger ms-2">
                            <i class="fas fa-file-pdf me-2"></i> Export to PDF
                        </a>-->
                    </div>

                    <!-- Transcripts -->
                    <?php foreach ($transcripts as $index => $transcript): ?>
                        <?php 
                        $student = $transcript['student'];
                        $gradesByClassTerm = $transcript['grades_by_class_term'];
                        $classHistory = $transcript['class_history'];
                        $termStats = $transcript['term_stats'];
                        $overallStats = $transcript['overall_stats'];
                        $cumulativeGPA = $transcript['cumulative_gpa'];
                        $principal = $transcript['principal'];
                        $registrar = $transcript['registrar'];
                        ?>
                        
                        <div class="transcript-card">
                            <!-- School Header -->
                            <div class="school-header">
                              <img src="/visionAcademy/assets/img/logoVisionn.png" alt="School Logo" height="75" class="d-inline-block align-text-top me-2">
                                <h2>Vision Academy</h2>
                                <p class="mb-0">Hossana, Ethiopia | Official Academic Transcript</p>
                                <h4 class="mt-3">ACADEMIC TRANSCRIPT</h4>
                                <p>Academic Year: <?php echo htmlspecialchars($academicYear); ?></p>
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
                                                        <td><?php echo htmlspecialchars($student['id']); ?></td>
                                                        <!-- Changed from student_id to id -->
                                                    </tr>
                                                    <tr>
                                                        <th>Date of Birth:</th>
                                                        <td><?php echo !empty($student['date_of_birth']) ? date('M j, Y', strtotime($student['date_of_birth'])) : 'N/A'; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Gender:</th>
                                                        <td><?php echo !empty($student['gender']) ? ucfirst($student['gender']) : 'N/A'; ?></td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-sm">
                                                    <tr>
                                                        <th>Enrollment Date:</th>
                                                        <td><?php echo !empty($student['enrollment_date']) ? date('M j, Y', strtotime($student['enrollment_date'])) : 'N/A'; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Status:</th>
                                                        <td>Currently Enrolled</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Current Class:</th>
                                                        <td><?php echo htmlspecialchars($student['class_name']); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Section:</th>
                                                        <td><?php echo !empty($student['section_name']) ? htmlspecialchars($student['section_name']) : 'N/A'; ?></td>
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
                                
                                <!-- Academic Summary -->
                                <div class="academic-summary">
                                    <div class="row text-center">
                                        <div class="col-md-3 mb-3">
                                            <div class="stats-number"><?php echo $overallStats['total_subjects']; ?></div>
                                            <div class="stats-label">Total Subjects</div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="stats-number"><?php echo $overallStats['total_credits']; ?></div>
                                            <div class="stats-label">Total Credits</div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="stats-number"><?php echo $cumulativeGPA; ?></div>
                                            <div class="stats-label">Cumulative GPA</div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="stats-number">
                                                <span class="badge bg-success gpa-badge">
                                                    <?php echo getAcademicStanding($cumulativeGPA); ?>
                                                </span>
                                            </div>
                                            <div class="stats-label">Academic Standing</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Academic Performance by Class and Term -->
                                <?php foreach ($gradesByClassTerm as $classId => $terms): ?>
                                    <div class="row mb-4">
                                        <div class="col-12">
                                            <h5 class="mb-3">
                                                <i class="fas fa-graduation-cap me-2"></i>
                                                <?php echo htmlspecialchars($classHistory[$classId]['class_name']); ?>
                                            </h5>
                                            
                                            <?php foreach ($terms as $term => $grades): ?>
                                                <h6 class="text-primary mb-2">
                                                    <?php echo ucfirst(str_replace('term', 'Term ', $term)); ?>
                                                    <?php if (isset($termStats[$classId][$term])): ?>
                                                        <small class="text-muted">
                                                            (GPA: <?php echo $termStats[$classId][$term]['gpa']; ?>)
                                                        </small>
                                                    <?php endif; ?>
                                                </h6>
                                                
                                                <div class="table-responsive mb-4">
                                                    <table class="table table-bordered table-hover transcript-table">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Subject</th>
                                                                <th>Subject Code</th>
                                                                <!-- Updated table headers to show all three grade components -->
                                                                <th>CA (30%)</th>
                                                                <th>Mid-Exam (20%)</th>
                                                                <th>Final (50%)</th>
                                                                <th>Total Score</th>
                                                                <th>Grade</th>
                                                                <th>Grade Points</th>
                                                                <th>Teacher</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($grades as $grade): ?>
                                                                <tr>
                                                                    <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                                                    <td><?php echo htmlspecialchars($grade['subject_code']); ?></td>
                                                                    <!-- Added mid_exam column between CA and final_exam -->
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
                                                                    <td>
                                                                        <?php echo getGradePoints($grade['grade'] ?? 'F'); ?>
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
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                
                             
                                
                                <!-- Signatures -->
                                <div class="row signature-area">
                                    <div class="col-md-4 text-center">
                                        <div class="mb-2" style="border-bottom: 1px solid #000; width: 200px; display: inline-block;"></div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($registrar['first_name'] . ' ' . $registrar['last_name']); ?></div>
                                        <div class="text-muted">Registrar</div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="mb-2" style="border-bottom: 1px solid #000; width: 200px; display: inline-block;"></div>
                                        <div class="fw-bold">Date Issued</div>
                                        <div class="text-muted"><?php echo date('F j, Y'); ?></div>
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
                                        This is an official transcript issued by   Vision Academy . | 
                                        Generated on: <?php echo date('F j, Y, g:i a'); ?> | 
                                        Vision Academy School Management System
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <i class="fas fa-scroll"></i>
                        <h5><?php echo empty($selectedStudent) ? 'No Transcript Generated' : 'Select a Student'; ?></h5>
                        <p>
                            <?php if (empty($selectedStudent)): ?>
                                Please search for and select a student to generate their academic transcript.
                            <?php else: ?>
                                Unable to generate transcript for the selected student. Please try another student.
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
        function selectStudent(studentId, studentName) {
            // Create a hidden form to submit the student selection
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = 'generate_transcripts.php';
            
            // Add current parameters
            const classId = document.getElementById('class_id').value;
            const academicYear = document.getElementById('academic_year').value;
            const search = document.getElementById('search').value;
            
            addHiddenField(form, 'class_id', classId);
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
    </script>
</body>
</html>
