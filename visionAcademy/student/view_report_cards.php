<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has student role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

// Set page title
$pageTitle = "My Report Cards";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student details
$studentDetails = [];
$reportCards = [];
$selectedTerm = isset($_GET['term']) ? sanitizeInput($_GET['term']) : '';
$selectedAcademicYear = isset($_GET['academic_year']) ? sanitizeInput($_GET['academic_year']) : '';

try {
    // Get student details
    $stmt = $pdo->prepare("
        SELECT s.*, u.first_name, u.last_name, u.email,
               c.class_name, c.class_numeric, sec.section_name
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        WHERE s.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $studentDetails = $stmt->fetch();
    
    // Get available academic years from grades
    $stmt = $pdo->prepare("
        SELECT DISTINCT YEAR(g.recorded_at) as academic_year 
        FROM grades g 
        JOIN students s ON g.student_id = s.id
        WHERE s.user_id = ? 
        ORDER BY academic_year DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $academicYears = $stmt->fetchAll();
    
    // Get report cards data
    $query = "
        SELECT 
            g.*, 
            s.subject_name, 
            s.subject_code,
            c.class_name,
            t.first_name as teacher_first_name,
            t.last_name as teacher_last_name,
            YEAR(g.recorded_at) as academic_year,
            ss.id as student_id,
            tr.id as teacher_id
        FROM grades g 
        JOIN subjects s ON g.subject_id = s.id 
        JOIN classes c ON g.class_id = c.id 
        JOIN students ss ON g.student_id = ss.id
        LEFT JOIN teachers tr ON g.recorded_by = tr.id 
        LEFT JOIN users t ON tr.user_id = t.id 
        WHERE ss.user_id = ?
    ";
    
    $params = [$_SESSION['user_id']];
    
    if (!empty($selectedTerm)) {
        $query .= " AND g.term = ?";
        $params[] = $selectedTerm;
    }
    
    if (!empty($selectedAcademicYear)) {
        $query .= " AND YEAR(g.recorded_at) = ?";
        $params[] = $selectedAcademicYear;
    }
    
    $query .= " ORDER BY g.term, s.subject_name";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $grades = $stmt->fetchAll();
    
    // Organize grades by term and academic year
    $reportCards = [];
    foreach ($grades as $grade) {
        $term = $grade['term'];
        $academicYear = $grade['academic_year'];
        
        if (!isset($reportCards[$academicYear])) {
            $reportCards[$academicYear] = [];
        }
        
        if (!isset($reportCards[$academicYear][$term])) {
            $reportCards[$academicYear][$term] = [
                'grades' => [],
                'summary' => [
                    'total_subjects' => 0,
                    'total_score' => 0,
                    'average_score' => 0,
                    'average_grade' => ''
                ]
            ];
        }
        
        $reportCards[$academicYear][$term]['grades'][] = $grade;
        
        // Update summary
        if ($grade['total_score'] > 0) {
            $reportCards[$academicYear][$term]['summary']['total_subjects']++;
            $reportCards[$academicYear][$term]['summary']['total_score'] += $grade['total_score'];
        }
    }
    
    // Calculate averages
    foreach ($reportCards as $year => $terms) {
        foreach ($terms as $term => $data) {
            if ($data['summary']['total_subjects'] > 0) {
                $averageScore = $data['summary']['total_score'] / $data['summary']['total_subjects'];
                $reportCards[$year][$term]['summary']['average_score'] = round($averageScore, 1);
                $reportCards[$year][$term]['summary']['average_grade'] = calculateGrade($averageScore);
            }
        }
    }
    
} catch (PDOException $e) {
    error_log("Error fetching report cards: " . $e->getMessage());
    $error = "Error loading report cards. Please try again later.";
}

// Function to calculate grade based on score
function calculateGrade($score) {
    if ($score >= 90) return 'A+';
    if ($score >= 80) return 'A';
    if ($score >= 75) return 'B+';
    if ($score >= 70) return 'B';
    if ($score >= 65) return 'C+';
    if ($score >= 60) return 'C';
    if ($score >= 50) return 'D';
    return 'F';
}

// Function to get grade color class
function getGradeColor($grade) {
    switch ($grade) {
        case 'A+':
        case 'A':
            return 'success';
        case 'B+':
        case 'B':
            return 'primary';
        case 'C+':
        case 'C':
            return 'warning';
        case 'D':
            return 'secondary';
        case 'F':
            return 'danger';
        default:
            return 'secondary';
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
        .report-card {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        .report-card-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }
        
        .grade-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }
        
        .subject-row:hover {
            background-color: #f8f9fa;
        }
        
        .summary-card {
            background-color: #f8f9fa;
            border-left: 4px solid #0d6efd;
        }
        
        .filter-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .print-btn {
            margin-left: 10px;
        }
        
        .term-badge {
            font-size: 0.9rem;
            padding: 0.5em 0.8em;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            
            .report-card {
                box-shadow: none;
                border: 1px solid #000;
            }
            
            .table {
                font-size: 12px;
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">My Report Cards</h2>
                    <div class="no-print">
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Info -->
        <div class="row mb-4 no-print">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="card-title">Student Information</h5>
                                <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($studentDetails['first_name'] . ' ' . $studentDetails['last_name']); ?></p>
                                <p class="mb-1"><strong>Student ID:</strong> <?php echo htmlspecialchars($studentDetails['id']); ?></p>
                                <?php if (!empty($studentDetails['class_name'])): ?>
                                    <p class="mb-1"><strong>Class:</strong> <?php echo htmlspecialchars($studentDetails['class_name']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($studentDetails['section_name'])): ?>
                                    <p class="mb-0"><strong>Section:</strong> <?php echo htmlspecialchars($studentDetails['section_name']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <button onclick="window.print()" class="btn btn-primary">
                                    <i class="fas fa-print me-1"></i> Print Report
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4 no-print">
            <div class="col-12">
                <div class="filter-card">
                    <h5 class="mb-3">Filter Report Cards</h5>
                    <form method="GET" action="">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="term" class="form-label">Term</label>
                                <select class="form-select" id="term" name="term">
                                    <option value="">All Terms</option>
                                    <option value="term1" <?php echo $selectedTerm === 'term1' ? 'selected' : ''; ?>>Term 1</option>
                                    <option value="term2" <?php echo $selectedTerm === 'term2' ? 'selected' : ''; ?>>Term 2</option>
                                   
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="academic_year" class="form-label">Academic Year</label>
                                <select class="form-select" id="academic_year" name="academic_year">
                                    <option value="">All Years</option>
                                    <?php foreach ($academicYears as $year): ?>
                                        <option value="<?php echo $year['academic_year']; ?>" 
                                            <?php echo $selectedAcademicYear == $year['academic_year'] ? 'selected' : ''; ?>>
                                            <?php echo $year['academic_year']; ?>-<?php echo $year['academic_year'] + 1; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-filter me-1"></i> Apply Filters
                                </button>
                                <a href="view_report_cards.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Error Message -->
        <?php if (isset($error)): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Report Cards -->
        <?php if (!empty($reportCards)): ?>
            <?php foreach ($reportCards as $academicYear => $terms): ?>
                <?php foreach ($terms as $term => $reportData): ?>
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="report-card">
                                <!-- Report Card Header -->
                                <div class="report-card-header">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <h4 class="mb-1">Academic Report Card</h4>
                                            <p class="mb-0">
                                                <span class="badge bg-light text-dark term-badge">
                                                    <?php echo ucfirst(str_replace('term', 'Term ', $term)); ?>
                                                </span>
                                                <span class="badge bg-light text-dark term-badge">
                                                    <?php echo $academicYear; ?>-<?php echo $academicYear + 1; ?>
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                          <img src="/visionAcademy/assets/img/logoVisionn.png" alt="School Logo" height="75" class="d-inline-block align-text-top me-2">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Report Card Body -->
                                <div class="card-body">
                                    <!-- Grades Table -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Subject</th>
                                                    <th>Code</th>
                                                    <th>CA (30%)</th>
                                                    <th>Mid-Exam (20%)</th>
                                                    <th>Final (50%)</th>
                                                    <th>Total Score</th>
                                                    <th>Grade</th>
                                                    <th>Teacher</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($reportData['grades'] as $grade): ?>
                                                    <tr class="subject-row">
                                                        <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($grade['subject_code']); ?></td>
                                                        <td><?php echo htmlspecialchars($grade['continuous_assessment']); ?></td>
                                                        <td><?php echo htmlspecialchars($grade['mid_exam']); ?></td>
                                                        <td><?php echo htmlspecialchars($grade['final_exam']); ?></td>
                                                        <td class="fw-bold"><?php echo htmlspecialchars($grade['total_score']); ?></td>
                                                        <td>
                                                            <?php
                                                            $gradeClass = getGradeColor($grade['grade']);
                                                            ?>
                                                            <span class="badge bg-<?php echo $gradeClass; ?> grade-badge">
                                                                <?php echo htmlspecialchars($grade['grade']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <?php if (!empty($grade['teacher_first_name'])): ?>
                                                                <?php echo htmlspecialchars($grade['teacher_first_name'] . ' ' . $grade['teacher_last_name']); ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">Not assigned</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- Summary -->
                                    <div class="row mt-4">
                                        <div class="col-md-6">
                                            <div class="card summary-card">
                                                <div class="card-body">
                                                    <h6 class="card-title">Term Summary</h6>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <p class="mb-1"><strong>Total Subjects:</strong></p>
                                                            <p class="mb-1"><strong>Average Score:</strong></p>
                                                            <p class="mb-0"><strong>Average Grade:</strong></p>
                                                        </div>
                                                        <div class="col-6">
                                                            <p class="mb-1"><?php echo $reportData['summary']['total_subjects']; ?></p>
                                                            <p class="mb-1"><?php echo $reportData['summary']['average_score']; ?></p>
                                                            <p class="mb-0">
                                                                <span class="badge bg-<?php echo getGradeColor($reportData['summary']['average_grade']); ?> grade-badge">
                                                                    <?php echo $reportData['summary']['average_grade']; ?>
                                                                </span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="card-title">Comments</h6>
                                                    <p class="text-muted mb-0">
                                                        <?php
                                                        $averageScore = $reportData['summary']['average_score'];
                                                        if ($averageScore >= 90) {
                                                            echo "Outstanding performance! Keep up the excellent work.";
                                                        } elseif ($averageScore >= 80) {
                                                            echo "Very good performance. Continue to strive for excellence.";
                                                        } elseif ($averageScore >= 70) {
                                                            echo "Good performance. There's room for improvement.";
                                                        } elseif ($averageScore >= 60) {
                                                            echo "Satisfactory performance. Consider focusing on weaker subjects.";
                                                        } elseif ($averageScore >= 50) {
                                                            echo "Passing performance. Additional study is recommended.";
                                                        } else {
                                                            echo "Needs improvement. Please seek additional help from teachers.";
                                                        }
                                                        ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Signature Area -->
                                    <div class="row mt-4 no-print">
                                        <div class="col-12">
                                            <div class="d-flex justify-content-around">
                                                <div class="text-center">
                                                    <div style="border-bottom: 1px solid #000; width: 200px; margin-bottom: 5px;"></div>
                                                    <small>Class Teacher's Signature</small>
                                                </div>
                                                <div class="text-center">
                                                    <div style="border-bottom: 1px solid #000; width: 200px; margin-bottom: 5px;"></div>
                                                    <small>Principal's Signature</small>
                                                </div>
                                                <div class="text-center">
                                                    <div style="border-bottom: 1px solid #000; width: 200px; margin-bottom: 5px;"></div>
                                                    <small>Date</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                            <h5>No Report Cards Available</h5>
                            <p class="text-muted">You don't have any report cards yet. Grades will appear here once they are published by your teachers.</p>
                        </div>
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
    
    <script>
        // Function to print a specific report card
        function printReportCard(year, term) {
            const printContent = document.getElementById(`report-${year}-${term}`).innerHTML;
            const originalContent = document.body.innerHTML;
            
            document.body.innerHTML = printContent;
            window.print();
            document.body.innerHTML = originalContent;
            window.location.reload();
        }
        
        // Add event listeners for print buttons
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.print-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const year = this.getAttribute('data-year');
                    const term = this.getAttribute('data-term');
                    printReportCard(year, term);
                });
            });
        });
    </script>
</body>
</html>
