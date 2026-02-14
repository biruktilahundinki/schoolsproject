<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has parent role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_PARENT);

// Set page title
$pageTitle = "Student Grades";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student ID from URL parameter
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

// Initialize variables
$parentDetails = [];
$studentDetails = [];
$gradesData = [];
$selectedTerm = $_GET['term'] ?? '';
$selectedSubject = $_GET['subject'] ?? '';
$message = '';
$messageType = '';

try {
    // Get parent details
    $stmt = $pdo->prepare("
        SELECT p.*, u.first_name, u.last_name, u.email, u.profile_picture
        FROM parents p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $parentDetails = $stmt->fetch();
    
    // Check if parent_id is set in session
    if (!isset($_SESSION['parent_id']) && $parentDetails) {
        $_SESSION['parent_id'] = $parentDetails['id'];
    }
    
    // Check if parent has access to this student
    if ($student_id > 0 && isset($_SESSION['parent_id'])) {
        $stmt = $pdo->prepare("
            SELECT ps.*, s.*, u.first_name, u.last_name, 
                   c.class_name, c.class_numeric, sec.section_name
            FROM parent_students ps
            JOIN students s ON ps.student_id = s.id
            JOIN users u ON s.user_id = u.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE ps.parent_id = ? AND ps.student_id = ?
        ");
        $stmt->execute([$_SESSION['parent_id'], $student_id]);
        $studentDetails = $stmt->fetch();
        
        if (!$studentDetails) {
            $message = "You don't have permission to view this student's grades.";
            $messageType = "danger";
        }
    }
    
    // If no student specified or invalid access, get first linked student
    if (($student_id === 0 || !$studentDetails) && isset($_SESSION['parent_id'])) {
        $stmt = $pdo->prepare("
            SELECT ps.student_id, s.*, u.first_name, u.last_name,
                   c.class_name, c.class_numeric, sec.section_name
            FROM parent_students ps
            JOIN students s ON ps.student_id = s.id
            JOIN users u ON s.user_id = u.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE ps.parent_id = ?
            ORDER BY ps.is_primary DESC, u.first_name, u.last_name
            LIMIT 1
        ");
        $stmt->execute([$_SESSION['parent_id']]);
        $studentDetails = $stmt->fetch();
        
        if ($studentDetails) {
            $student_id = $studentDetails['student_id'];
            // Redirect to include student_id in URL
            header("Location: view_student_grades.php?student_id=" . $student_id . 
                  ($selectedTerm ? "&term=" . $selectedTerm : "") . 
                  ($selectedSubject ? "&subject=" . $selectedSubject : ""));
            exit();
        }
    }
    
    // Get all linked students for dropdown
    if (isset($_SESSION['parent_id'])) {
        $stmt = $pdo->prepare("
            SELECT ps.student_id, s.*, u.first_name, u.last_name,
                   c.class_name, c.class_numeric, sec.section_name,
                   ps.relationship, ps.is_primary
            FROM parent_students ps
            JOIN students s ON ps.student_id = s.id
            JOIN users u ON s.user_id = u.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE ps.parent_id = ?
            ORDER BY ps.is_primary DESC, u.first_name, u.last_name
        ");
        $stmt->execute([$_SESSION['parent_id']]);
        $linkedStudents = $stmt->fetchAll();
    } else {
        $linkedStudents = [];
    }
    
    // Get grades data if student is selected
    if ($studentDetails) {
        // Build query for grades - FIXED: Get teacher from class_subjects instead of subjects table
        $query = "
            SELECT g.*, s.subject_name, s.subject_code, 
                   u_teacher.first_name as teacher_first_name, 
                   u_teacher.last_name as teacher_last_name,
                   c.class_name
            FROM grades g 
            JOIN subjects s ON g.subject_id = s.id 
            LEFT JOIN class_subjects cs ON g.subject_id = cs.subject_id AND g.class_id = cs.class_id
            LEFT JOIN teachers t ON cs.teacher_id = t.id
            LEFT JOIN users u_teacher ON t.user_id = u_teacher.id
            LEFT JOIN classes c ON g.class_id = c.id
            WHERE g.student_id = ?
        ";
        
        $params = [$student_id];
        
        // Add filters
        if (!empty($selectedTerm)) {
            $query .= " AND g.term = ?";
            $params[] = $selectedTerm;
        }
        
        if (!empty($selectedSubject)) {
            $query .= " AND g.subject_id = ?";
            $params[] = $selectedSubject;
        }
        
        $query .= " ORDER BY g.term DESC, s.subject_name";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $gradesData = $stmt->fetchAll();
        
        // Get available terms and subjects for filters
        $stmt = $pdo->prepare("
            SELECT DISTINCT term FROM grades 
            WHERE student_id = ? 
            ORDER BY term DESC
        ");
        $stmt->execute([$student_id]);
        $availableTerms = $stmt->fetchAll();
        
        $stmt = $pdo->prepare("
            SELECT DISTINCT s.id, s.subject_name, s.subject_code
            FROM grades g 
            JOIN subjects s ON g.subject_id = s.id 
            WHERE g.student_id = ? 
            ORDER BY s.subject_name
        ");
        $stmt->execute([$student_id]);
        $availableSubjects = $stmt->fetchAll();
        
    }
    
} catch (PDOException $e) {
    error_log("Error fetching parent/student data: " . $e->getMessage());
    $message = "Error loading student data: " . $e->getMessage();
    $messageType = "danger";
}

// Calculate statistics
$termStats = [];
$overallStats = [
    'total_subjects' => 0,
    'average_score' => 0,
    'highest_score' => 0,
    'lowest_score' => 0
];

if (!empty($gradesData)) {
    // Group by term
    foreach ($gradesData as $grade) {
        $term = $grade['term'];
        if (!isset($termStats[$term])) {
            $termStats[$term] = [
                'subjects' => 0,
                'total_score' => 0,
                'grades' => []
            ];
        }
        
        $termStats[$term]['subjects']++;
        $termStats[$term]['total_score'] += $grade['total_score'];
        $termStats[$term]['grades'][] = $grade;
    }
    
    // Calculate averages
    foreach ($termStats as $term => &$stats) {
        $stats['average_score'] = $stats['subjects'] > 0 ? 
            round($stats['total_score'] / $stats['subjects'], 1) : 0;
    }
    
    // Overall stats
    $overallStats['total_subjects'] = count(array_unique(array_column($gradesData, 'subject_id')));
    
    $totalScore = 0;
    $totalGrades = 0;
    $allScores = [];
    
    foreach ($gradesData as $grade) {
        $totalScore += $grade['total_score'];
        $totalGrades++;
        $allScores[] = $grade['total_score'];
    }
    
    $overallStats['average_score'] = $totalGrades > 0 ? round($totalScore / $totalGrades, 1) : 0;
    
    if (!empty($allScores)) {
        $overallStats['highest_score'] = max($allScores);
        $overallStats['lowest_score'] = min($allScores);
    }
}

// Get current term
$currentTerm = getCurrentTerm();
if (empty($selectedTerm)) {
    $selectedTerm = $currentTerm;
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

function getTermDisplayName($term) {
    $termNames = [
        'term1' => 'Term 1',
        'term2' => 'Term 2', 
        'term3' => 'Term 3'
    ];
    return $termNames[$term] ?? ucfirst($term);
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
        
        .dashboard-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .dashboard-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .student-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .student-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
        }
        
        .stat-card {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.85rem;
            color: var(--secondary-color);
        }
        
        .grade-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
            min-width: 35px;
            text-align: center;
        }
        
        .filter-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .term-section {
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .term-header {
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .subject-card {
            border-left: 4px solid var(--primary-color);
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        
        .subject-card:hover {
            border-left-color: var(--success-color);
            transform: translateX(5px);
        }
        
        .progress-grade {
            height: 8px;
            margin-top: 5px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .student-selector {
            max-width: 300px;
        }
        
        @media (max-width: 768px) {
            .student-avatar {
                width: 60px;
                height: 60px;
            }
            
            .stat-number {
                font-size: 1.5rem;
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
                        <li class="breadcrumb-item"><a href="dashboard.php">Parent Dashboard</a></li>
                        <li class="breadcrumb-item active">Student Grades</li>
                    </ol>
                </nav>
                
                <h2 class="h3 mb-4">Student Academic Performance</h2>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Student Header -->
        <?php if ($studentDetails): ?>
            <div class="student-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" 
                                 alt="Student" class="student-avatar me-3">
                            <div>
                                <h3 class="mb-1"><?php echo htmlspecialchars($studentDetails['first_name'] . ' ' . $studentDetails['last_name']); ?></h3>
                                <p class="mb-1">
                                    Student ID: <?php echo htmlspecialchars($studentDetails['student_id']); ?> |
                                    <?php if (!empty($studentDetails['class_name'])): ?>
                                        Class: <?php echo htmlspecialchars($studentDetails['class_name']); ?>
                                        <?php if (!empty($studentDetails['section_name'])): ?>
                                            - Section <?php echo htmlspecialchars($studentDetails['section_name']); ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </p>
                                <p class="mb-0">
                                    Relationship: <?php echo htmlspecialchars($studentDetails['relationship']); ?>
                                    <?php if ($studentDetails['is_primary']): ?>
                                        <span class="badge bg-success ms-1">Primary Guardian</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <!-- Student Selector -->
                        <?php if (count($linkedStudents) > 1): ?>
                            <div class="student-selector ms-auto">
                                <label for="studentSelect" class="form-label text-white">View Another Student:</label>
                                <select class="form-select" id="studentSelect" onchange="switchStudent(this.value)">
                                    <?php foreach ($linkedStudents as $student): ?>
                                        <option value="<?php echo $student['student_id']; ?>" 
                                            <?php echo $student['student_id'] == $student_id ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                            <?php if ($student['is_primary']): ?> (Primary)<?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <?php if ($studentDetails): ?>
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card dashboard-card border-0 bg-primary text-white">
                        <div class="card-body stat-card">
                            <div class="stat-number"><?php echo $overallStats['average_score']; ?>%</div>
                            <div class="stat-label">Overall Average</div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card dashboard-card border-0 bg-success text-white">
                        <div class="card-body stat-card">
                            <div class="stat-number"><?php echo $overallStats['total_subjects']; ?></div>
                            <div class="stat-label">Subjects Taken</div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card dashboard-card border-0 bg-info text-white">
                        <div class="card-body stat-card">
                            <div class="stat-number"><?php echo $overallStats['highest_score'] ?? 'N/A'; ?>%</div>
                            <div class="stat-label">Highest Score</div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card dashboard-card border-0 bg-warning text-dark">
                        <div class="card-body stat-card">
                            <div class="stat-number"><?php echo count($availableTerms ?? []); ?></div>
                            <div class="stat-label">Terms Available</div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <?php if ($studentDetails): ?>
            <div class="filter-card">
                <h5 class="mb-3"><i class="fas fa-filter me-2"></i>Filter Grades</h5>
                <form method="GET" action="">
                    <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="term" class="form-label">Term</label>
                            <select class="form-select" id="term" name="term">
                                <option value="">All Terms</option>
                                <?php if (!empty($availableTerms)): ?>
                                    <?php foreach ($availableTerms as $term): ?>
                                        <option value="<?php echo $term['term']; ?>" 
                                            <?php echo $selectedTerm === $term['term'] ? 'selected' : ''; ?>>
                                            <?php echo getTermDisplayName($term['term']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="subject" class="form-label">Subject</label>
                            <select class="form-select" id="subject" name="subject">
                                <option value="">All Subjects</option>
                                <?php if (!empty($availableSubjects)): ?>
                                    <?php foreach ($availableSubjects as $subject): ?>
                                        <option value="<?php echo $subject['id']; ?>" 
                                            <?php echo $selectedSubject == $subject['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($subject['subject_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Apply
                            </button>
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="view_student_grades.php?student_id=<?php echo $student_id; ?>" 
                               class="btn btn-outline-secondary w-100">
                                <i class="fas fa-times me-1"></i> Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <!-- Grades Display -->
        <div class="row">
            <div class="col-12">
                <?php if ($studentDetails && !empty($gradesData)): ?>
                    <!-- Group by Term -->
                    <?php 
                    $groupedGrades = [];
                    foreach ($gradesData as $grade) {
                        $groupedGrades[$grade['term']][] = $grade;
                    }
                    
                    foreach ($groupedGrades as $term => $termGrades): 
                        $termAverage = $termStats[$term]['average_score'] ?? 0;
                    ?>
                        <div class="term-section">
                            <div class="term-header d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    <?php echo getTermDisplayName($term); ?>
                                </h4>
                                <div class="text-end">
                                    <span class="badge bg-primary fs-6">Average: <?php echo $termAverage; ?>%</span>
                                    <span class="badge bg-secondary ms-2"><?php echo count($termGrades); ?> subjects</span>
                                </div>
                            </div>
                            
                            <div class="row">
                                <?php foreach ($termGrades as $grade): ?>
                                    <div class="col-lg-6 mb-3">
                                        <div class="card subject-card h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h5 class="card-title mb-0">
                                                        <?php echo htmlspecialchars($grade['subject_name']); ?>
                                                    </h5>
                                                    <span class="badge bg-<?php echo getGradeColor($grade['grade']); ?> grade-badge">
                                                        <?php echo htmlspecialchars($grade['grade']); ?>
                                                    </span>
                                                </div>
                                                
                                                <p class="card-text text-muted small mb-2">
                                                    Code: <?php echo htmlspecialchars($grade['subject_code']); ?>
                                                    <?php if (!empty($grade['teacher_first_name'])): ?>
                                                        | Teacher: <?php echo htmlspecialchars($grade['teacher_first_name'] . ' ' . $grade['teacher_last_name']); ?>
                                                    <?php endif; ?>
                                                </p>
                                                
                                                <div class="row text-center">
                                                    <div class="col-4">
                                                        <small class="text-muted">CA Score</small>
                                                        <div class="fw-bold text-primary"><?php echo $grade['continuous_assessment']; ?>%</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-muted">Exam Score</small>
                                                        <div class="fw-bold text-info"><?php echo $grade['final_exam']; ?>%</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-muted">Total</small>
                                                        <div class="fw-bold text-success"><?php echo $grade['total_score']; ?>%</div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Progress bar for visual representation -->
                                                <div class="progress progress-grade mt-2">
                                                    <div class="progress-bar bg-success" 
                                                         role="progressbar" 
                                                         style="width: <?php echo $grade['total_score']; ?>%"
                                                         aria-valuenow="<?php echo $grade['total_score']; ?>" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                    </div>
                                                </div>
                                                
                                                <?php if (!empty($grade['comments'])): ?>
                                                    <div class="mt-2">
                                                        <small class="text-muted">Teacher Comments:</small>
                                                        <p class="mb-0 small"><?php echo nl2br(htmlspecialchars($grade['comments'])); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                <?php elseif ($studentDetails): ?>
                    <div class="empty-state">
                        <i class="fas fa-book-open"></i>
                        <h5>No Grades Available</h5>
                        <p>
                            <?php if (!empty($selectedTerm) || !empty($selectedSubject)): ?>
                                No grades found matching your filters. 
                                <a href="view_student_grades.php?student_id=<?php echo $student_id; ?>" class="text-decoration-none">
                                    Clear filters
                                </a> to see all grades.
                            <?php else: ?>
                                No grades have been recorded for this student yet.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-user-graduate"></i>
                        <h5>No Students Linked</h5>
                        <p>You haven't been linked to any students yet. Please contact the school administration.</p>
                        <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Grading Scale Reference -->
        <?php if ($studentDetails && !empty($gradesData)): ?>
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Grading Scale Reference</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Grade</th>
                                    <th>Score Range</th>
                                    <th>Grade Points</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (GRADE_SCALE as $grade => $scale): ?>
                                    <tr>
                                        <td><span class="badge bg-<?php echo getGradeColor($grade); ?>"><?php echo $grade; ?></span></td>
                                        <td><?php echo $scale['min']; ?> - <?php echo $scale['max']; ?>%</td>
                                        <td><?php echo $scale['points']; ?></td>
                                        <td>
                                            <?php
                                            $descriptions = [
                                                'A+' => 'Excellent', 'A' => 'Very Good',
                                                'B+' => 'Good', 'B' => 'Satisfactory',
                                                'C+' => 'Fair', 'C' => 'Average',
                                                'D' => 'Below Average', 'F' => 'Fail'
                                            ];
                                            echo $descriptions[$grade] ?? 'N/A';
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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
        function switchStudent(studentId) {
            window.location.href = 'view_student_grades.php?student_id=' + studentId;
        }
        
        // Auto-update progress bars on page load
        document.addEventListener('DOMContentLoaded', function() {
            const progressBars = document.querySelectorAll('.progress-grade .progress-bar');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        });
    </script>
</body>
</html>
