<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has student role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

// Set page title
$pageTitle = "My Grades";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student details
$studentDetails = [];
$gradesData = [];
$subjects = [];
$terms = ['term1', 'term2', 'term3'];
$selectedTerm = isset($_GET['term']) ? $_GET['term'] : '';
$selectedSubject = isset($_GET['subject']) ? $_GET['subject'] : '';
$academicYears = [];
$selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');

try {
    // Get student details
    $stmt = $pdo->prepare("
        SELECT s.*, u.first_name, u.last_name, u.email, u.profile_picture,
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
        WHERE g.student_id = ? 
        ORDER BY academic_year DESC
    ");
    $stmt->execute([$_SESSION['student_id']]);
    $academicYears = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // If no specific year found, use current year
    if (empty($academicYears)) {
        $academicYears = [date('Y')];
    }
    
    // Get all subjects the student has grades for
    $stmt = $pdo->prepare("
        SELECT DISTINCT s.id, s.subject_name, s.subject_code
        FROM grades g 
        JOIN subjects s ON g.subject_id = s.id 
        WHERE g.student_id = ? 
        ORDER BY s.subject_name
    ");
    $stmt->execute([$_SESSION['student_id']]);
    $subjects = $stmt->fetchAll();
    
    // Build query for grades based on filters
    $query = "
        SELECT g.*, s.subject_name, s.subject_code, 
               t.first_name as teacher_first_name, t.last_name as teacher_last_name,
               c.class_name, c.class_numeric
        FROM grades g 
        JOIN subjects s ON g.subject_id = s.id 
        JOIN classes c ON g.class_id = c.id 
        LEFT JOIN teachers te ON g.recorded_by = te.id 
        LEFT JOIN users t ON te.user_id = t.id 
        WHERE g.student_id = ? 
    ";
    
    $params = [$_SESSION['student_id']];
    
    // Add academic year filter
    $query .= " AND YEAR(g.recorded_at) = ?";
    $params[] = $selectedYear;
    
    // Add term filter if selected
    if (!empty($selectedTerm)) {
        $query .= " AND g.term = ?";
        $params[] = $selectedTerm;
    }
    
    // Add subject filter if selected
    if (!empty($selectedSubject)) {
        $query .= " AND g.subject_id = ?";
        $params[] = $selectedSubject;
    }
    
    $query .= " ORDER BY g.term, s.subject_name";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $gradesData = $stmt->fetchAll();
    
    // Calculate statistics
    $termStats = [
        'term1' => ['count' => 0, 'average' => 0, 'total' => 0],
        'term2' => ['count' => 0, 'average' => 0, 'total' => 0],
        'term3' => ['count' => 0, 'average' => 0, 'total' => 0]
    ];
    
    $overallAverage = 0;
    $totalGrades = 0;
    $gradeCount = 0;
    
    foreach ($gradesData as $grade) {
        $term = $grade['term'];
        $score = $grade['total_score'];
        
        if ($score > 0) {
            $termStats[$term]['count']++;
            $termStats[$term]['total'] += $score;
            $termStats[$term]['average'] = $termStats[$term]['count'] > 0 ? 
                $termStats[$term]['total'] / $termStats[$term]['count'] : 0;
            
            $overallAverage += $score;
            $gradeCount++;
        }
    }
    
    if ($gradeCount > 0) {
        $overallAverage = round($overallAverage / $gradeCount, 2);
    }
    
} catch (PDOException $e) {
    error_log("Error fetching grades data: " . $e->getMessage());
    $_SESSION['message'] = "Error loading grades. Please try again later.";
    $_SESSION['message_type'] = "danger";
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

// Function to get grade points
function getGradePoints($grade) {
    foreach (GRADE_SCALE as $letter => $scale) {
        if ($grade === $letter) {
            return $scale['points'];
        }
    }
    return 0.0;
}

// Function to get term display name
function getTermDisplay($term) {
    $termNames = [
        'term1' => 'Term 1',
        'term2' => 'Term 2',
        'term3' => 'Term 3'
    ];
    return $termNames[$term] ?? $term;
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
        
        .filter-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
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
        
        .term-section {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .term-header {
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--secondary-color);
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .subject-card {
            border-left: 4px solid var(--primary-color);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }
        
        .subject-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .progress {
            height: 8px;
            margin-bottom: 10px;
        }
        
        @media (max-width: 768px) {
            .stats-number {
                font-size: 1.5rem;
            }
            
            .chart-container {
                height: 250px;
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
                <h2 class="h3 mb-4">My Grades</h2>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $_SESSION['message_type'] === 'success' ? 'check' : 'info'; ?>-circle me-2"></i>
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>

        <div class="grades-container">
            <div class="grades-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-0"><i class="fas fa-chart-line me-2"></i>Academic Performance</h4>
                        <p class="mb-0">
                            <?php echo htmlspecialchars($studentDetails['first_name'] . ' ' . $studentDetails['last_name']); ?> • 
                            <?php if (!empty($studentDetails['class_name'])): ?>
                                <?php echo htmlspecialchars($studentDetails['class_name']); ?>
                                <?php if (!empty($studentDetails['section_name'])): ?>
                                    - Section <?php echo htmlspecialchars($studentDetails['section_name']); ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="../student/view_report_cards.php" class="btn btn-light me-2">
                            <i class="fas fa-file-alt me-1"></i> Report Cards
                        </a>
                        <a href="../student/view_transcripts.php" class="btn btn-light">
                            <i class="fas fa-scroll me-1"></i> Transcripts
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-4">
                <!-- Filters -->
                <div class="filter-card">
                    <h5 class="mb-3">Filter Grades</h5>
                    <form method="GET" action="view_grades.php" class="row g-3">
                        <div class="col-md-3">
                            <label for="year" class="form-label">Academic Year</label>
                            <select class="form-select" id="year" name="year">
                                <?php foreach ($academicYears as $year): ?>
                                    <option value="<?php echo $year; ?>" <?php echo ($selectedYear == $year) ? 'selected' : ''; ?>>
                                        <?php echo $year; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="term" class="form-label">Term</label>
                            <select class="form-select" id="term" name="term">
                                <option value="">All Terms</option>
                                <option value="term1" <?php echo ($selectedTerm == 'term1') ? 'selected' : ''; ?>>Term 1</option>
                                <option value="term2" <?php echo ($selectedTerm == 'term2') ? 'selected' : ''; ?>>Term 2</option>
                               
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="subject" class="form-label">Subject</label>
                            <select class="form-select" id="subject" name="subject">
                                <option value="">All Subjects</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject['id']; ?>" <?php echo ($selectedSubject == $subject['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($subject['subject_name'] . ' (' . $subject['subject_code'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-1"></i> Apply
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card border-primary">
                            <div class="stats-number text-primary">
                                <?php echo $overallAverage; ?>%
                            </div>
                            <div class="stats-label">Overall Average</div>
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" 
                                     style="width: <?php echo $overallAverage; ?>%" 
                                     aria-valuenow="<?php echo $overallAverage; ?>" 
                                     aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card border-success">
                            <div class="stats-number text-success">
                                <?php echo count($gradesData); ?>
                            </div>
                            <div class="stats-label">Total Grades</div>
                            <i class="fas fa-tasks fa-2x text-success"></i>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card border-info">
                            <div class="stats-number text-info">
                                <?php echo count($subjects); ?>
                            </div>
                            <div class="stats-label">Subjects</div>
                            <i class="fas fa-book fa-2x text-info"></i>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card border-warning">
                            <div class="stats-number text-warning">
                                <?php 
                                $gpa = 0;
                                $count = 0;
                                foreach ($gradesData as $grade) {
                                    $gpa += getGradePoints($grade['grade']);
                                    $count++;
                                }
                                echo $count > 0 ? number_format($gpa / $count, 2) : '0.00';
                                ?>
                            </div>
                            <div class="stats-label">GPA</div>
                            <i class="fas fa-star fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>

                <?php if (!empty($gradesData)): ?>
                    <!-- Performance Chart -->
                  

                    <!-- Grades by Term -->
                    <div class="row">
                        <?php 
                        $gradesByTerm = [];
                        foreach ($gradesData as $grade) {
                            $gradesByTerm[$grade['term']][] = $grade;
                        }
                        
                        foreach ($terms as $term):
                            if (isset($gradesByTerm[$term]) && !empty($gradesByTerm[$term])):
                                $termGrades = $gradesByTerm[$term];
                                $termAverage = $termStats[$term]['average'];
                        ?>
                            <div class="col-lg-6 mb-4">
                                <div class="term-section">
                                    <div class="term-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">
                                            <i class="fas fa-calendar-alt me-2"></i>
                                            <?php echo getTermDisplay($term); ?>
                                        </h5>
                                        <span class="badge bg-primary">
                                            Average: <?php echo round($termAverage, 2); ?>%
                                        </span>
                                    </div>
                                    
                                    <?php foreach ($termGrades as $grade): ?>
                                        <div class="subject-card">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <div>
                                                    <h6 class="mb-0"><?php echo htmlspecialchars($grade['subject_name']); ?></h6>
                                                    <small class="text-muted"><?php echo htmlspecialchars($grade['subject_code']); ?></small>
                                                </div>
                                                <span class="badge bg-<?php echo getGradeColor($grade['grade']); ?> grade-badge">
                                                    <?php echo $grade['grade']; ?>
                                                </span>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-4">
                                                    <small class="text-muted">CA: <?php echo $grade['continuous_assessment']; ?>%</small>
                                                </div>
                                                <div class="col-4">
                                                    <small class="text-muted">Mid-Exam: <?php echo $grade['mid_exam']; ?>%</small>
                                                </div>
                                                <div class="col-4">
                                                    <small class="text-muted">Final: <?php echo $grade['final_exam']; ?>%</small>
                                                </div>
                                            </div>
                                            
                                            <div class="progress">
                                                <div class="progress-bar bg-<?php echo getGradeColor($grade['grade']); ?>" 
                                                     role="progressbar" 
                                                     style="width: <?php echo $grade['total_score']; ?>%" 
                                                     aria-valuenow="<?php echo $grade['total_score']; ?>" 
                                                     aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            
                                            <?php if (!empty($grade['teacher_first_name'])): ?>
                                                <small class="text-muted">
                                                    Graded by: <?php echo htmlspecialchars($grade['teacher_first_name'] . ' ' . $grade['teacher_last_name']); ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>

                    <!-- Detailed Grades Table -->
                    <div class="card">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Detailed Grades</h5>
                            <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                                <i class="fas fa-print me-1"></i> Print
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover grades-table">
                                    <thead>
                                        <tr>
                                            <th>Subject</th>
                                            <th>Term</th>
                                            <th>CA (30%)</th>
                                            <th>Mid-Exam (20%)</th>
                                            <th>Final (50%)</th>
                                            <th>Total Score</th>
                                            <th>Grade</th>
                                            <th>Grade Points</th>
                                            <th>Graded On</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($gradesData as $grade): ?>
                                            <tr>
                                                <td>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($grade['subject_name']); ?></div>
                                                    <small class="text-muted"><?php echo htmlspecialchars($grade['subject_code']); ?></small>
                                                </td>
                                                <td><?php echo getTermDisplay($grade['term']); ?></td>
                                                <td><?php echo $grade['continuous_assessment']; ?></td>
                                                <td><?php echo $grade['mid_exam']; ?></td>
                                                <td><?php echo $grade['final_exam']; ?></td>
                                                <td class="fw-bold"><?php echo $grade['total_score']; ?>%</td>
                                                <td>
                                                    <span class="badge bg-<?php echo getGradeColor($grade['grade']); ?> grade-badge">
                                                        <?php echo $grade['grade']; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo getGradePoints($grade['grade']); ?></td>
                                                <td><?php echo date('M j, Y', strtotime($grade['recorded_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-book-open"></i>
                        <h5>No Grades Available</h5>
                        <p>
                            <?php if (!empty($selectedTerm) || !empty($selectedSubject) || !empty($selectedYear)): ?>
                                No grades found for the selected filters. 
                                <a href="view_grades.php">View all grades</a>
                            <?php else: ?>
                                You don't have any grades recorded yet. Grades will appear here once your teachers enter them.
                            <?php endif; ?>
                        </p>
                        <a href="../student/dashboard.php" class="btn btn-primary mt-3">
                            <i class="fas fa-tachometer-alt me-1"></i> Back to Dashboard
                        </a>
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
    
    <!-- Chart.js Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($gradesData)): ?>
            // Performance Chart
            const performanceCtx = document.getElementById('performanceChart').getContext('2d');
            
            // Group grades by subject and term for the chart
            const subjectData = {};
            const terms = ['term1', 'term2', 'term3'];
            
            <?php foreach ($gradesData as $grade): ?>
                const subjectName = '<?php echo $grade['subject_name']; ?>';
                const term = '<?php echo $grade['term']; ?>';
                const score = <?php echo $grade['total_score']; ?>;
                
                if (!subjectData[subjectName]) {
                    subjectData[subjectName] = {term1: null, term2: null, term3: null};
                }
                
                subjectData[subjectName][term] = score;
            <?php endforeach; ?>
            
            const subjects = Object.keys(subjectData);
            const datasets = [];
            
            // Colors for each term
            const termColors = {
                term1: '#0d6efd',
                term2: '#198754',
                term3: '#ffc107'
            };
            
            terms.forEach(term => {
                const data = subjects.map(subject => subjectData[subject][term]);
                
                datasets.push({
                    label: term.charAt(0).toUpperCase() + term.slice(1).replace('term', 'Term '),
                    data: data,
                    backgroundColor: termColors[term],
                    borderColor: termColors[term],
                    borderWidth: 2,
                    fill: false
                });
            });
            
            const performanceChart = new Chart(performanceCtx, {
                type: 'bar',
                data: {
                    labels: subjects,
                    datasets: datasets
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
                                text: 'Score (%)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Subjects'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y + '%';
                                }
                            }
                        }
                    }
                }
            });
            <?php endif; ?>
        });
    </script>
</body>
</html>
