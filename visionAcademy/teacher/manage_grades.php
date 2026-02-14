<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has teacher role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_TEACHER);

// Set page title
$pageTitle = "Manage Grades";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get teacher details
$teacherDetails = [];
$assignedClasses = [];
$assignedSubjects = [];
$students = [];
$selectedClass = '';
$selectedSubject = '';
$selectedTerm = '';
$searchTerm = '';
$gradesData = [];
$successMessage = '';
$errorMessage = '';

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

    // Get assigned classes and subjects
    $stmt = $pdo->prepare("
        SELECT c.id as class_id, c.class_name, c.class_numeric,
               s.id as subject_id, s.subject_name, s.subject_code
        FROM class_subjects cs
        JOIN classes c ON cs.class_id = c.id
        JOIN subjects s ON cs.subject_id = s.id
        WHERE cs.teacher_id = ?
        ORDER BY c.class_numeric, s.subject_name
    ");
    $stmt->execute([$_SESSION['teacher_id']]);
    $assignedSubjects = $stmt->fetchAll();

    // Organize by class
    foreach ($assignedSubjects as $subject) {
        $classId = $subject['class_id'];
        if (!isset($assignedClasses[$classId])) {
            $assignedClasses[$classId] = [
                'class_id' => $subject['class_id'],
                'class_name' => $subject['class_name'],
                'class_numeric' => $subject['class_numeric'],
                'subjects' => []
            ];
        }
        $assignedClasses[$classId]['subjects'][] = [
            'subject_id' => $subject['subject_id'],
            'subject_name' => $subject['subject_name'],
            'subject_code' => $subject['subject_code']
        ];
    }

    // Handle form submissions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['save_grades'])) {
            // Save grades
            $classId = $_POST['class_id'];
            $subjectId = $_POST['subject_id'];
            $term = $_POST['term'];
            
            // Get subject name for notification
            $stmt = $pdo->prepare("SELECT subject_name FROM subjects WHERE id = ?");
            $stmt->execute([$subjectId]);
            $subject = $stmt->fetch();
            $subjectName = $subject['subject_name'];
            
            foreach ($_POST['grades'] as $studentId => $gradeData) {
                $continuousAssessment = floatval($gradeData['ca']);
                $midExam = floatval($gradeData['mid']);
                $finalExam = floatval($gradeData['exam']);
                
                $totalScore = $continuousAssessment + $midExam + $finalExam;
                
                // Determine grade based on total score
                $grade = 'F';
                foreach (GRADE_SCALE as $letter => $scale) {
                    if ($totalScore >= $scale['min'] && $totalScore <= $scale['max']) {
                        $grade = $letter;
                        break;
                    }
                }
                
                // Check if grade already exists
                $stmt = $pdo->prepare("
                    SELECT id FROM grades 
                    WHERE student_id = ? AND subject_id = ? AND class_id = ? AND term = ?
                ");
                $stmt->execute([$studentId, $subjectId, $classId, $term]);
                
                $isUpdate = false;
                
                if ($stmt->rowCount() > 0) {
                    // Update existing grade
                    $isUpdate = true;
                    $stmt = $pdo->prepare("
                        UPDATE grades 
                        SET continuous_assessment = ?, mid_exam = ?, final_exam = ?, total_score = ?, grade = ?, 
                            recorded_by = ?, recorded_at = NOW()
                        WHERE student_id = ? AND subject_id = ? AND class_id = ? AND term = ?
                    ");
                    $result = $stmt->execute([
                        $continuousAssessment, $midExam, $finalExam, $totalScore, $grade,
                        $_SESSION['teacher_id'], $studentId, $subjectId, $classId, $term
                    ]);
                } else {
                    // Insert new grade
                    $stmt = $pdo->prepare("
                        INSERT INTO grades 
                        (student_id, subject_id, class_id, term, continuous_assessment, mid_exam,
                         final_exam, total_score, grade, recorded_by, recorded_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                    ");
                    $result = $stmt->execute([
                        $studentId, $subjectId, $classId, $term,
                        $continuousAssessment, $midExam, $finalExam, $totalScore, $grade,
                        $_SESSION['teacher_id']
                    ]);
                }
                
                // Create notification for student
                if ($result) {
                    try {
                        // Get student user_id
                        $stmt = $pdo->prepare("SELECT user_id FROM students WHERE id = ?");
                        $stmt->execute([$studentId]);
                        $student = $stmt->fetch();
                        
                        if ($student) {
                            $notificationTitle = $isUpdate ? "Grade Updated" : "Grade Added";
                            $notificationMessage = $isUpdate 
                                ? "Your $subjectName grade has been updated for $term. New grade: $grade"
                                : "Your $subjectName grade has been added for $term. Grade: $grade";
                            
                            $stmt = $pdo->prepare("
                                INSERT INTO notifications (user_id, title, message, type, related_url)
                                VALUES (?, ?, ?, 'info', ?)
                            ");
                            $relatedUrl = "../student/view_grades.php";
                            $stmt->execute([
                                $student['user_id'],
                                $notificationTitle,
                                $notificationMessage,
                                $relatedUrl
                            ]);
                        }
                    } catch (PDOException $e) {
                        error_log("Failed to create notification for student $studentId: " . $e->getMessage());
                    }
                }
                
                // Log the activity
                logActivity("update_grade", "grades", null, null, [
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                    'class_id' => $classId,
                    'term' => $term,
                    'scores' => [$continuousAssessment, $midExam, $finalExam, $totalScore, $grade]
                ]);
            }
            
            $successMessage = "Grades saved successfully!";
            
            // Refresh the page to show updated grades
            header("Location: manage_grades.php?class_id=$classId&subject_id=$subjectId&term=$term&success=1");
            exit();
        }
    }

    // Handle GET requests for class/subject selection
    $selectedClass = isset($_GET['class_id']) ? $_GET['class_id'] : '';
    $selectedSubject = isset($_GET['subject_id']) ? $_GET['subject_id'] : '';
    $selectedTerm = isset($_GET['term']) ? $_GET['term'] : '';
    $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
    
    // Check for success message
    if (isset($_GET['success']) && $_GET['success'] == 1) {
        $successMessage = "Grades saved successfully!";
    }
    
    if (!empty($selectedClass) && !empty($selectedSubject) && !empty($selectedTerm)) {
        // Validate that the teacher is assigned to this class and subject
        $validAssignment = false;
        foreach ($assignedClasses as $class) {
            if ($class['class_id'] == $selectedClass) {
                foreach ($class['subjects'] as $subject) {
                    if ($subject['subject_id'] == $selectedSubject) {
                        $validAssignment = true;
                        break 2;
                    }
                }
            }
        }
        
        if ($validAssignment) {
            // Get students for the selected class with search filter
            $query = "
                SELECT s.id, s.id as student_id, u.first_name, u.last_name
                FROM students s
                JOIN users u ON s.user_id = u.id
                WHERE s.class_id = ?
            ";
            
            $params = [$selectedClass];
            
            // Add search filter if provided
            if (!empty($searchTerm)) {
                $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR s.id LIKE ?)";
                $searchParam = "%$searchTerm%";
                $params[] = $searchParam;
                $params[] = $searchParam;
                $params[] = $searchParam;
            }
            
            $query .= " ORDER BY u.first_name, u.last_name";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            $students = $stmt->fetchAll();
            
            $stmt = $pdo->prepare("
                SELECT g.*, 
                       (g.continuous_assessment + g.mid_exam + g.final_exam) as calculated_total,
                       CASE WHEN (g.continuous_assessment + g.mid_exam + g.final_exam) >= 50 THEN 'Passed' ELSE 'Failed' END as status
                FROM grades g
                WHERE g.class_id = ? AND g.subject_id = ? AND g.term = ?
            ");
            $stmt->execute([$selectedClass, $selectedSubject, $selectedTerm]);
            $existingGrades = $stmt->fetchAll();
            
            // Organize grades by student ID
            $gradesData = [];
            foreach ($existingGrades as $grade) {
                $gradesData[$grade['student_id']] = $grade;
            }
        } else {
            $errorMessage = "You are not assigned to teach this subject for the selected class.";
        }
    }

} catch (PDOException $e) {
    error_log("Error in manage_grades: " . $e->getMessage());
    $errorMessage = "An error occurred while processing your request: " . $e->getMessage();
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
        
        .grades-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .grades-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .selection-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .search-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .grades-table {
            margin-bottom: 0;
        }
        
        .grades-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-top: none;
        }
        
        .grades-table input {
            max-width: 80px;
            text-align: center;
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
        
        .total-score {
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .grade-preview {
            min-width: 35px;
            text-align: center;
            font-weight: bold;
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
        
        .term-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .term-btn {
            flex: 1;
            padding: 10px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            background: white;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .term-btn.active {
            border-color: var(--primary-color);
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .term-btn:hover:not(.active) {
            border-color: var(--primary-color);
            background-color: #f8f9ff;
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
        
        .is-invalid {
            border-color: #dc3545 !important;
            background-color: #fff5f5;
        }
        
        @media (max-width: 768px) {
            .grades-table input {
                max-width: 60px;
            }
            
            .student-info {
                min-width: 150px;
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
                <h2 class="h3 mb-4">Manage Grades</h2>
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

        <div class="grades-container">
            <div class="grades-header">
                <h4 class="mb-0"><i class="fas fa-tasks me-2"></i>Grade Management</h4>
                <p class="mb-0">Enter and manage student grades for your subjects</p>
            </div>

            <div class="p-4">
                <!-- Class and Subject Selection -->
                <div class="selection-card">
                    <h5 class="mb-3">Select Class and Subject</h5>
                    <form method="GET" action="manage_grades.php" class="row g-3">
                        <div class="col-md-4">
                            <label for="class_id" class="form-label">Class</label>
                            <select class="form-select" id="class_id" name="class_id" required>
                                <option value="">Select Class</option>
                                <?php foreach ($assignedClasses as $class): ?>
                                    <option value="<?php echo $class['class_id']; ?>" 
                                        <?php echo ($selectedClass == $class['class_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name'] . ' (Grade ' . $class['class_numeric'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="subject_id" class="form-label">Subject</label>
                            <select class="form-select" id="subject_id" name="subject_id" required>
                                <option value="">Select Subject</option>
                                <?php if ($selectedClass): ?>
                                    <?php foreach ($assignedClasses as $class): ?>
                                        <?php if ($class['class_id'] == $selectedClass): ?>
                                            <?php foreach ($class['subjects'] as $subject): ?>
                                                <option value="<?php echo $subject['subject_id']; ?>" 
                                                    <?php echo ($selectedSubject == $subject['subject_id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($subject['subject_name'] . ' (' . $subject['subject_code'] . ')'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="term" class="form-label">Term</label>
                            <select class="form-select" id="term" name="term" required>
                                <option value="term1" <?php echo ($selectedTerm == 'term1') ? 'selected' : ''; ?>>Term 1</option>
                                <option value="term2" <?php echo ($selectedTerm == 'term2') ? 'selected' : ''; ?>>Term 2</option>
                                
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Load
                            </button>
                        </div>
                    </form>
                </div>

                <?php if ($selectedClass && $selectedSubject && $selectedTerm): ?>
                    <!-- Search and Filter Section -->
                    <div class="search-card">
                        <h6 class="mb-3">Search Students</h6>
                        <form method="GET" action="manage_grades.php" class="row g-3">
                            <input type="hidden" name="class_id" value="<?php echo $selectedClass; ?>">
                            <input type="hidden" name="subject_id" value="<?php echo $selectedSubject; ?>">
                            <input type="hidden" name="term" value="<?php echo $selectedTerm; ?>">
                            
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Search by student name or ID..." 
                                       value="<?php echo htmlspecialchars($searchTerm); ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-1"></i> Search
                                </button>
                            </div>
                            <div class="col-md-2">
                                <a href="manage_grades.php?class_id=<?php echo $selectedClass; ?>&subject_id=<?php echo $selectedSubject; ?>&term=<?php echo $selectedTerm; ?>" 
                                   class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-times me-1"></i> Clear
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Search Results Info -->
                    <?php if (!empty($searchTerm)): ?>
                        <div class="search-results-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Showing <?php echo count($students); ?> student(s) matching "<strong><?php echo htmlspecialchars($searchTerm); ?></strong>"
                            <a href="manage_grades.php?class_id=<?php echo $selectedClass; ?>&subject_id=<?php echo $selectedSubject; ?>&term=<?php echo $selectedTerm; ?>" 
                               class="btn btn-sm btn-outline-secondary ms-2">
                                <i class="fas fa-times me-1"></i> Clear search
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Grades Management Form -->
                    <?php if (!empty($students)): ?>
                        <?php
                        // Calculate statistics
                        $totalStudents = count($students);
                        $gradedStudents = 0;
                        $averageCA = 0;
                        $averageMid = 0;
                        $averageFinal = 0;
                        $averageTotal = 0;
                        
                        foreach ($students as $student) {
                            if (isset($gradesData[$student['id']])) {
                                $gradedStudents++;
                                $averageCA += $gradesData[$student['id']]['continuous_assessment'];
                                $averageMid += $gradesData[$student['id']]['mid_exam'];
                                $averageFinal += $gradesData[$student['id']]['final_exam'];
                                $averageTotal += $gradesData[$student['id']]['calculated_total'];
                            }
                        }
                        
                        if ($gradedStudents > 0) {
                            $averageCA = round($averageCA / $gradedStudents, 1);
                            $averageMid = round($averageMid / $gradedStudents, 1);
                            $averageFinal = round($averageFinal / $gradedStudents, 1);
                            $averageTotal = round($averageTotal / $gradedStudents, 1);
                        }
                        ?>
                        
                        <!-- Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <div class="stats-number"><?php echo $totalStudents; ?></div>
                                    <div class="stats-label">Total Students</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <div class="stats-number"><?php echo $gradedStudents; ?></div>
                                    <div class="stats-label">Graded Students</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <div class="stats-number"><?php echo $averageMid; ?></div>
                                    <div class="stats-label">Avg Mid-Exam</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stats-card">
                                    <div class="stats-number"><?php echo $averageTotal; ?></div>
                                    <div class="stats-label">Avg Total Score</div>
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="manage_grades.php" id="gradesForm">
                            <input type="hidden" name="class_id" value="<?php echo $selectedClass; ?>">
                            <input type="hidden" name="subject_id" value="<?php echo $selectedSubject; ?>">
                            <input type="hidden" name="term" value="<?php echo $selectedTerm; ?>">
                            
                            <div class="table-responsive">
                                <table class="table table-hover grades-table">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Student ID</th>
                                            <th>CA (30%)</th>
                                            <th>Mid-Exam (20%)</th>
                                            <th>Final Exam (50%)</th>
                                            <th>Total Score</th>
                                            <th>Grade</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($students as $student): ?>
                                            <?php
                                            $grade = isset($gradesData[$student['id']]) ? $gradesData[$student['id']] : null;
                                            $caScore = $grade ? $grade['continuous_assessment'] : '';
                                            $midScore = $grade ? $grade['mid_exam'] : '';
                                            $finalScore = $grade ? $grade['final_exam'] : '';
                                            $totalScore = $grade ? $grade['calculated_total'] : '';
                                            $gradeLetter = $grade ? $grade['grade'] : '';
                                            $gradeColor = $grade ? getGradeColor($gradeLetter) : 'secondary';
                                            $status = $grade ? $grade['status'] : '';
                                            ?>
                                            <tr>
                                                <td class="student-info">
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" 
                                                             alt="Student" class="student-photo me-2">
                                                        <div>
                                                            <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo htmlspecialchars($student['id']); ?></td>
                                                <td>
                                                    <input type="number" 
                                                           name="grades[<?php echo $student['id']; ?>][ca]" 
                                                           class="form-control ca-score" 
                                                           min="0" max="35" step="0.1"
                                                           title="Max 35 (30 + 5 bonus)"
                                                           value="<?php echo $caScore; ?>"
                                                           oninput="calculateTotal(this)">
                                                </td>
                                                <td>
                                                    <input type="number" 
                                                           name="grades[<?php echo $student['id']; ?>][mid]" 
                                                           class="form-control mid-score" 
                                                           min="0" max="25" step="0.1"
                                                           title="Max 25 (20 + 5 bonus)"
                                                           value="<?php echo $midScore; ?>"
                                                           oninput="calculateTotal(this)">
                                                </td>
                                                <td>
                                                    <input type="number" 
                                                           name="grades[<?php echo $student['id']; ?>][exam]" 
                                                           class="form-control exam-score" 
                                                           min="0" max="55" step="0.1"
                                                           title="Max 55 (50 + 5 bonus)"
                                                           value="<?php echo $finalScore; ?>"
                                                           oninput="calculateTotal(this)">
                                                </td>
                                                <td>
                                                    <span class="total-score" id="total-<?php echo $student['id']; ?>">
                                                        <?php 
                                                        if ($grade && isset($grade['calculated_total'])) {
                                                            echo number_format($grade['calculated_total'], 1);
                                                        }
                                                        ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="grade-preview" id="grade-<?php echo $student['id']; ?>">
                                                        <?php if ($gradeLetter): ?>
                                                            <span class="badge bg-<?php echo $gradeColor; ?> grade-badge">
                                                                <?php echo $gradeLetter; ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php 
                                                    if ($grade): ?>
                                                        <?php if (($grade['calculated_total'] ?? 0) >= 50): ?>
                                                            <span class="badge bg-success">Passed</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger">Failed</span>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning">Pending</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="mt-4">
                                <button type="submit" name="save_grades" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i> Save All Grades
                                </button>
                                <a href="../reports/grades_report.php?class_id=<?php echo $selectedClass; ?>&subject_id=<?php echo $selectedSubject; ?>&term=<?php echo $selectedTerm; ?>" 
                                   class="btn btn-outline-primary btn-lg ms-2">
                                    <i class="fas fa-download me-2"></i> Generate Report
                                </a>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-user-graduate"></i>
                            <h5>No Students Found</h5>
                            <p>
                                <?php if (!empty($searchTerm)): ?>
                                    No students found matching "<?php echo htmlspecialchars($searchTerm); ?>". 
                                    <a href="manage_grades.php?class_id=<?php echo $selectedClass; ?>&subject_id=<?php echo $selectedSubject; ?>&term=<?php echo $selectedTerm; ?>">
                                        View all students
                                    </a>
                                <?php else: ?>
                                    There are no students enrolled in the selected class.
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-book-open"></i>
                        <h5>Select a Class and Subject</h5>
                        <p>Please select a class and subject to begin managing grades.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Grading Scale Reference -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Grading Scale Reference</h6>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3"><strong>Calculation Formula:</strong> Total Score = CA + Mid-Exam + Final (max 100)</p>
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
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Update subject dropdown when class changes
            document.getElementById('class_id').addEventListener('change', function() {
                const classId = this.value;
                const subjectSelect = document.getElementById('subject_id');
                
                // Clear existing options
                subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                
                // Add subjects for the selected class
                <?php foreach ($assignedClasses as $class): ?>
                    if (classId == '<?php echo $class['class_id']; ?>') {
                        <?php foreach ($class['subjects'] as $subject): ?>
                            const option = document.createElement('option');
                            option.value = '<?php echo $subject['subject_id']; ?>';
                            option.textContent = '<?php echo $subject['subject_name'] . ' (' . $subject['subject_code'] . ')'; ?>';
                            subjectSelect.appendChild(option);
                        <?php endforeach; ?>
                    }
                <?php endforeach; ?>
            });
            
            // Add input validation for score fields
            document.querySelectorAll('.ca-score, .mid-score, .exam-score').forEach(input => {
                input.addEventListener('input', function() {
                    validateNumberInput(this);
                    calculateTotal(this);
                });
            });
            
            // Auto-calculate totals when page loads for existing grades
            document.querySelectorAll('.ca-score, .mid-score, .exam-score').forEach(input => {
                calculateTotal(input);
            });
        });
        
        function validateNumberInput(input) {
            let maxValue = 35; // CA max 30 + 5 bonus
            
            if (input.classList.contains('mid-score')) {
                maxValue = 25; // Mid-Exam max 20 + 5 bonus
            } else if (input.classList.contains('exam-score')) {
                maxValue = 55; // Final max 50 + 5 bonus
            }
            
            input.value = input.value.replace(/[^0-9.]/g, '');
            
            // Ensure only one decimal point
            const decimalCount = (input.value.match(/\./g) || []).length;
            if (decimalCount > 1) {
                input.value = input.value.substring(0, input.value.lastIndexOf('.'));
            }
            
            // Enforce max limit
            const numValue = parseFloat(input.value) || 0;
            if (numValue > maxValue) {
                input.value = maxValue;
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }
            
            // Prevent negative values
            if (numValue < 0) {
                input.value = 0;
            }
        }
        
        function calculateTotal(input) {
            const row = input.closest('tr');
            const studentId = input.name.match(/\[(\d+)\]/)[1];
            const caInput = row.querySelector('.ca-score');
            const midInput = row.querySelector('.mid-score');
            const examInput = row.querySelector('.exam-score');
            const totalSpan = document.getElementById('total-' + studentId);
            const gradeSpan = document.getElementById('grade-' + studentId);
            
            const caScore = parseFloat(caInput.value.replace(',', '.')) || 0;
            const midScore = parseFloat(midInput.value.replace(',', '.')) || 0;
            const examScore = parseFloat(examInput.value.replace(',', '.')) || 0;
            
            // Calculate total: CA + Mid-exam + Final
            const totalScore = caScore + midScore + examScore;
            
            // Update total score with proper decimal formatting
            totalSpan.textContent = totalScore.toFixed(1);
            
            // Determine and update grade
            let grade = 'F';
            let gradeColor = 'secondary';
            
            if (totalScore >= 90) grade = 'A+';
            else if (totalScore >= 80) grade = 'A';
            else if (totalScore >= 75) grade = 'B+';
            else if (totalScore >= 70) grade = 'B';
            else if (totalScore >= 65) grade = 'C+';
            else if (totalScore >= 60) grade = 'C';
            else if (totalScore >= 50) grade = 'D';
            else grade = 'F';
            
            // Set color based on grade
            switch (grade) {
                case 'A+': case 'A': gradeColor = 'success'; break;
                case 'B+': case 'B': gradeColor = 'primary'; break;
                case 'C+': case 'C': gradeColor = 'info'; break;
                case 'D': gradeColor = 'warning'; break;
                case 'F': gradeColor = 'danger'; break;
            }
            
            // Update grade display
            gradeSpan.innerHTML = `<span class="badge bg-${gradeColor} grade-badge">${grade}</span>`;
        }
        
        // Form validation on submit
        document.getElementById('gradesForm').addEventListener('submit', function(e) {
            let hasErrors = false;
            
            document.querySelectorAll('.ca-score, .mid-score, .exam-score').forEach(input => {
                const value = parseFloat(input.value.replace(',', '.')) || 0;
                let maxValue = 35;
                
                if (input.classList.contains('mid-score')) {
                    maxValue = 25;
                } else if (input.classList.contains('exam-score')) {
                    maxValue = 55;
                }
                
                if (value > maxValue || value < 0) {
                    input.classList.add('is-invalid');
                    hasErrors = true;
                } else {
                    input.classList.remove('is-invalid');
                }
            });
            
            if (hasErrors) {
                e.preventDefault();
                alert('Please fix the highlighted errors. Limits: CA max 35, Mid-Exam max 25, Final max 55.');
            }
        });
    </script>
    
</body>
</html>
