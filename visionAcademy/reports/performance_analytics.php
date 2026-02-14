<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin or director role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR]);

// Set page title
$pageTitle = "Performance Analytics";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$selectedClass = isset($_GET['class_id']) ? $_GET['class_id'] : '';
$selectedSection = isset($_GET['section_id']) ? $_GET['section_id'] : '';
$selectedSubject = isset($_GET['subject_id']) ? $_GET['subject_id'] : '';
$selectedTerm = isset($_GET['term']) ? $_GET['term'] : getCurrentTerm();
$selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
$chartType = isset($_GET['chart_type']) ? $_GET['chart_type'] : 'bar';

// Get classes
$classes = [];
try {
    $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric");
    $classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
}

// Get subjects
$subjects = [];
try {
    $stmt = $pdo->query("SELECT id, subject_name, subject_code FROM subjects ORDER BY subject_name");
    $subjects = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching subjects: " . $e->getMessage());
}

// Get academic years
$years = [];
try {
    $stmt = $pdo->query("SELECT DISTINCT academic_year FROM classes ORDER BY academic_year DESC");
    $years = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    error_log("Error fetching academic years: " . $e->getMessage());
}

// Get sections for the selected class
$sections = [];
if ($selectedClass) {
    try {
        $stmt = $pdo->prepare("SELECT id, section_name FROM sections WHERE class_id = ? ORDER BY section_name");
        $stmt->execute([$selectedClass]);
        $sections = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching sections: " . $e->getMessage());
    }
}

// Get performance data based on filters
$performanceData = [];
$chartLabels = [];
$chartData = [];
$chartColors = [];

try {
    if ($selectedClass && $selectedSubject && $selectedTerm && $selectedYear) {
        // Get subject name for display
        $stmt = $pdo->prepare("SELECT subject_name FROM subjects WHERE id = ?");
        $stmt->execute([$selectedSubject]);
        $subjectName = $stmt->fetchColumn();
        
        // Get class name for display
        $stmt = $pdo->prepare("SELECT class_name FROM classes WHERE id = ?");
        $stmt->execute([$selectedClass]);
        $className = $stmt->fetchColumn();
        
        // Get performance data by student - now includes section filter
        $query = "
            SELECT s.id, s.student_id, u.first_name, u.last_name, 
                   g.continuous_assessment, g.final_exam, g.total_score, g.grade
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN grades g ON s.id = g.student_id 
                AND g.subject_id = ? 
                AND g.class_id = ? 
                AND g.term = ?
            WHERE s.class_id = ?
        ";
        
        $params = [$selectedSubject, $selectedClass, $selectedTerm, $selectedClass];
        
        if ($selectedSection) {
            $query .= " AND s.section_id = ?";
            $params[] = $selectedSection;
        }
        
        $query .= " ORDER BY u.first_name, u.last_name";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $performanceData = $stmt->fetchAll();
        
        // Prepare chart data
        foreach ($performanceData as $student) {
            $chartLabels[] = $student['first_name'] . ' ' . $student['last_name'];
            $chartData[] = $student['total_score'] ? (float)$student['total_score'] : 0;
            
            // Assign colors based on performance
            if ($student['total_score'] >= 80) {
                $chartColors[] = '#28a745'; // Green for high performers
            } elseif ($student['total_score'] >= 60) {
                $chartColors[] = '#ffc107'; // Yellow for average performers
            } else {
                $chartColors[] = '#dc3545'; // Red for low performers
            }
        }
    }
} catch (PDOException $e) {
    error_log("Error fetching performance data: " . $e->getMessage());
}

// Get class comparison data
$classComparisonData = [];
if ($selectedSubject && $selectedTerm && $selectedYear) {
    try {
        $stmt = $pdo->prepare("
            SELECT c.id, c.class_name, 
                   AVG(g.total_score) as avg_score,
                   COUNT(g.id) as student_count
            FROM classes c
            LEFT JOIN students s ON c.id = s.class_id
            LEFT JOIN grades g ON s.id = g.student_id 
                AND g.subject_id = ? 
                AND g.term = ?
            WHERE c.academic_year = ?
            GROUP BY c.id, c.class_name
            ORDER BY c.class_numeric
        ");
        $stmt->execute([$selectedSubject, $selectedTerm, $selectedYear]);
        $classComparisonData = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching class comparison data: " . $e->getMessage());
    }
}

// Get term comparison data
$termComparisonData = [];
if ($selectedClass && $selectedSubject && $selectedYear) {
    try {
        $stmt = $pdo->prepare("
            SELECT g.term, 
                   AVG(g.total_score) as avg_score,
                   COUNT(g.id) as student_count
            FROM grades g
            JOIN students s ON g.student_id = s.id
            WHERE g.subject_id = ? 
            AND g.class_id = ?
            AND s.class_id = ?
            GROUP BY g.term
            ORDER BY FIELD(g.term, 'term1', 'term2', 'term3')
        ");
        $stmt->execute([$selectedSubject, $selectedClass, $selectedClass]);
        $termComparisonData = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching term comparison data: " . $e->getMessage());
    }
}

// Get grade distribution
$gradeDistribution = [];
if ($selectedClass && $selectedSubject && $selectedTerm) {
    try {
        $stmt = $pdo->prepare("
            SELECT g.grade, COUNT(*) as count
            FROM grades g
            WHERE g.subject_id = ? 
            AND g.class_id = ? 
            AND g.term = ?
            GROUP BY g.grade
            ORDER BY FIELD(g.grade, 'A+', 'A', 'B+', 'B', 'C+', 'C', 'D', 'F')
        ");
        $stmt->execute([$selectedSubject, $selectedClass, $selectedTerm]);
        $gradeDistribution = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching grade distribution: " . $e->getMessage());
    }
}

// Function to determine current term based on month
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
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #0dcaf0;
        }
        
        .analytics-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .analytics-header {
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
        
        .chart-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 20px;
            margin-bottom: 20px;
            height: 100%;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        .stats-card {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
        }
        
        .stats-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .performance-table {
            font-size: 0.9rem;
        }
        
        .performance-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .grade-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
            min-width: 35px;
            text-align: center;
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
        
        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: var(--secondary-color);
            font-weight: 500;
            padding: 0.75rem 1rem;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
            background: transparent;
        }
        
        .nav-tabs .nav-link:hover {
            border-bottom-color: #dee2e6;
        }
        
        @media (max-width: 768px) {
            .chart-container {
                height: 250px;
            }
            
            .stats-number {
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
                <h2 class="h3 mb-4">Performance Analytics</h2>
            </div>
        </div>

        <div class="analytics-container">
            <div class="analytics-header">
                <h4 class="mb-0"><i class="fas fa-chart-line me-2"></i>Academic Performance Analysis</h4>
                <p class="mb-0">Analyze and compare student performance across classes, subjects, and terms</p>
            </div>

            <div class="p-4">
                <!-- Filters -->
                <div class="filter-card">
                    <h5 class="mb-3">Filter Data</h5>
                    <form method="GET" action="performance_analytics.php" class="row g-3">
                        <div class="col-md-3">
                            <label for="class_id" class="form-label">Class</label>
                            <select class="form-select" id="class_id" name="class_id">
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" 
                                        <?php echo ($selectedClass == $class['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name'] . ' (Grade ' . $class['class_numeric'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <!-- Add section dropdown that appears when class is selected -->
                        <div class="col-md-3">
                            <label for="section_id" class="form-label">Section</label>
                            <select class="form-select" id="section_id" name="section_id" <?php echo empty($sections) ? 'disabled' : ''; ?>>
                                <option value="">All Sections</option>
                                <?php foreach ($sections as $section): ?>
                                    <option value="<?php echo $section['id']; ?>" 
                                        <?php echo ($selectedSection == $section['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($section['section_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="subject_id" class="form-label">Subject</label>
                            <select class="form-select" id="subject_id" name="subject_id">
                                <option value="">Select Subject</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject['id']; ?>" 
                                        <?php echo ($selectedSubject == $subject['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($subject['subject_name'] . ' (' . $subject['subject_code'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="term" class="form-label">Term</label>
                            <select class="form-select" id="term" name="term">
                                <option value="term1" <?php echo ($selectedTerm == 'term1') ? 'selected' : ''; ?>>Term 1</option>
                                <option value="term2" <?php echo ($selectedTerm == 'term2') ? 'selected' : ''; ?>>Term 2</option>
                                <option value="term3" <?php echo ($selectedTerm == 'term3') ? 'selected' : ''; ?>>Term 3</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="year" class="form-label">Academic Year</label>
                            <select class="form-select" id="year" name="year">
                                <?php foreach ($years as $year): ?>
                                    <option value="<?php echo $year; ?>" 
                                        <?php echo ($selectedYear == $year) ? 'selected' : ''; ?>>
                                        <?php echo $year; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="chart_type" class="form-label">Chart Type</label>
                            <select class="form-select" id="chart_type" name="chart_type">
                                <option value="bar" <?php echo ($chartType == 'bar') ? 'selected' : ''; ?>>Bar Chart</option>
                                <option value="line" <?php echo ($chartType == 'line') ? 'selected' : ''; ?>>Line Chart</option>
                                <option value="pie" <?php echo ($chartType == 'pie') ? 'selected' : ''; ?>>Pie Chart</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i> Apply Filters
                            </button>
                            <a href="performance_analytics.php" class="btn btn-outline-secondary ms-2">
                                <i class="fas fa-sync me-1"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <?php if ($selectedClass && $selectedSubject && $selectedTerm && $selectedYear): ?>
                    <!-- Performance Overview -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-number">
                                    <?php
                                    $avgScore = 0;
                                    if (!empty($performanceData)) {
                                        $sum = 0;
                                        $count = 0;
                                        foreach ($performanceData as $student) {
                                            if ($student['total_score']) {
                                                $sum += $student['total_score'];
                                                $count++;
                                            }
                                        }
                                        $avgScore = $count > 0 ? round($sum / $count, 1) : 0;
                                    }
                                    echo $avgScore;
                                    ?>
                                </div>
                                <div class="stats-label">Average Score</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-number">
                                    <?php
                                    $passRate = 0;
                                    if (!empty($performanceData)) {
                                        $passed = 0;
                                        $total = 0;
                                        foreach ($performanceData as $student) {
                                            if ($student['total_score']) {
                                                $total++;
                                                if ($student['total_score'] >= 50) {
                                                    $passed++;
                                                }
                                            }
                                        }
                                        $passRate = $total > 0 ? round(($passed / $total) * 100, 1) : 0;
                                    }
                                    echo $passRate . '%';
                                    ?>
                                </div>
                                <div class="stats-label">Pass Rate</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-number">
                                    <?php
                                    $highAchievers = 0;
                                    if (!empty($performanceData)) {
                                        foreach ($performanceData as $student) {
                                            if ($student['total_score'] && $student['total_score'] >= 80) {
                                                $highAchievers++;
                                            }
                                        }
                                    }
                                    echo $highAchievers;
                                    ?>
                                </div>
                                <div class="stats-label">High Achievers (80%+)</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card">
                                <div class="stats-number">
                                    <?php
                                    $needImprovement = 0;
                                    if (!empty($performanceData)) {
                                        foreach ($performanceData as $student) {
                                            if ($student['total_score'] && $student['total_score'] < 50) {
                                                $needImprovement++;
                                            }
                                        }
                                    }
                                    echo $needImprovement;
                                    ?>
                                </div>
                                <div class="stats-label">Need Improvement (<50%)</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs for different views -->
                    <ul class="nav nav-tabs mb-4" id="analyticsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="student-tab" data-bs-toggle="tab" data-bs-target="#student" type="button" role="tab">
                                <i class="fas fa-user-graduate me-1"></i> Student Performance
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="class-tab" data-bs-toggle="tab" data-bs-target="#class" type="button" role="tab">
                                <i class="fas fa-chalkboard me-1"></i> Class Comparison
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="term-tab" data-bs-toggle="tab" data-bs-target="#term" type="button" role="tab">
                                <i class="fas fa-calendar-alt me-1"></i> Term Comparison
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="distribution-tab" data-bs-toggle="tab" data-bs-target="#distribution" type="button" role="tab">
                                <i class="fas fa-chart-pie me-1"></i> Grade Distribution
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="analyticsTabsContent">
                        <!-- Student Performance Tab -->
                        <div class="tab-pane fade show active" id="student" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-8 mb-4">
                                    <div class="chart-card">
                                        <h5 class="mb-3">Student Performance: <?php echo htmlspecialchars($subjectName); ?></h5>
                                        <div class="chart-container">
                                            <canvas id="studentPerformanceChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="chart-card">
                                        <h5 class="mb-3">Performance Summary</h5>
                                        <?php if (!empty($performanceData)): ?>
                                            <div class="table-responsive">
                                                <table class="table table-sm performance-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Student</th>
                                                            <th>Score</th>
                                                            <th>Grade</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($performanceData as $student): ?>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                                                <td>
                                                                    <?php echo $student['total_score'] ? $student['total_score'] : 'N/A'; ?>
                                                                </td>
                                                                <td>
                                                                    <?php if ($student['grade']): ?>
                                                                        <span class="badge bg-<?php echo getGradeColor($student['grade']); ?> grade-badge">
                                                                            <?php echo $student['grade']; ?>
                                                                        </span>
                                                                    <?php else: ?>
                                                                        N/A
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <div class="empty-state">
                                                <i class="fas fa-exclamation-circle"></i>
                                                <p>No performance data available</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Class Comparison Tab -->
                        <div class="tab-pane fade" id="class" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="chart-card">
                                        <h5 class="mb-3">Class Comparison: <?php echo htmlspecialchars($subjectName); ?> (Term <?php echo substr($selectedTerm, -1); ?>)</h5>
                                        <div class="chart-container">
                                            <canvas id="classComparisonChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php if (!empty($classComparisonData)): ?>
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="chart-card">
                                            <h5 class="mb-3">Class Performance Details</h5>
                                            <div class="table-responsive">
                                                <table class="table table-striped performance-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Class</th>
                                                            <th>Average Score</th>
                                                            <th>Number of Students</th>
                                                            <th>Performance Level</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($classComparisonData as $class): ?>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($class['class_name']); ?></td>
                                                                <td><?php echo round($class['avg_score'], 1); ?></td>
                                                                <td><?php echo $class['student_count']; ?></td>
                                                                <td>
                                                                    <?php
                                                                    $level = 'Low';
                                                                    $color = 'danger';
                                                                    if ($class['avg_score'] >= 70) {
                                                                        $level = 'High';
                                                                        $color = 'success';
                                                                    } elseif ($class['avg_score'] >= 50) {
                                                                        $level = 'Medium';
                                                                        $color = 'warning';
                                                                    }
                                                                    ?>
                                                                    <span class="badge bg-<?php echo $color; ?>"><?php echo $level; ?></span>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Term Comparison Tab -->
                        <div class="tab-pane fade" id="term" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="chart-card">
                                        <h5 class="mb-3">Term Comparison: <?php echo htmlspecialchars($className); ?> - <?php echo htmlspecialchars($subjectName); ?></h5>
                                        <div class="chart-container">
                                            <canvas id="termComparisonChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php if (!empty($termComparisonData)): ?>
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="chart-card">
                                            <h5 class="mb-3">Term Performance Details</h5>
                                            <div class="table-responsive">
                                                <table class="table table-striped performance-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Term</th>
                                                            <th>Average Score</th>
                                                            <th>Number of Students</th>
                                                            <th>Trend</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $previousScore = null;
                                                        foreach ($termComparisonData as $term): 
                                                            $trend = 'stable';
                                                            $trendIcon = 'minus';
                                                            $trendColor = 'secondary';
                                                            
                                                            if ($previousScore !== null) {
                                                                if ($term['avg_score'] > $previousScore) {
                                                                    $trend = 'improving';
                                                                    $trendIcon = 'arrow-up';
                                                                    $trendColor = 'success';
                                                                } elseif ($term['avg_score'] < $previousScore) {
                                                                    $trend = 'declining';
                                                                    $trendIcon = 'arrow-down';
                                                                    $trendColor = 'danger';
                                                                }
                                                            }
                                                            $previousScore = $term['avg_score'];
                                                        ?>
                                                            <tr>
                                                                <td><?php echo ucfirst($term['term']); ?></td>
                                                                <td><?php echo round($term['avg_score'], 1); ?></td>
                                                                <td><?php echo $term['student_count']; ?></td>
                                                                <td>
                                                                    <span class="badge bg-<?php echo $trendColor; ?>">
                                                                        <i class="fas fa-<?php echo $trendIcon; ?> me-1"></i>
                                                                        <?php echo ucfirst($trend); ?>
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Grade Distribution Tab -->
                        <div class="tab-pane fade" id="distribution" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <div class="chart-card">
                                        <h5 class="mb-3">Grade Distribution: <?php echo htmlspecialchars($className); ?> - <?php echo htmlspecialchars($subjectName); ?></h5>
                                        <div class="chart-container">
                                            <canvas id="gradeDistributionChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="chart-card">
                                        <h5 class="mb-3">Distribution Details</h5>
                                        <?php if (!empty($gradeDistribution)): ?>
                                            <div class="table-responsive">
                                                <table class="table table-striped performance-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Grade</th>
                                                            <th>Number of Students</th>
                                                            <th>Percentage</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $totalStudents = 0;
                                                        foreach ($gradeDistribution as $grade) {
                                                            $totalStudents += $grade['count'];
                                                        }
                                                        foreach ($gradeDistribution as $grade):
                                                            $percentage = $totalStudents > 0 ? round(($grade['count'] / $totalStudents) * 100, 1) : 0;
                                                        ?>
                                                            <tr>
                                                                <td>
                                                                    <span class="badge bg-<?php echo getGradeColor($grade['grade']); ?> grade-badge">
                                                                        <?php echo $grade['grade']; ?>
                                                                    </span>
                                                                </td>
                                                                <td><?php echo $grade['count']; ?></td>
                                                                <td><?php echo $percentage; ?>%</td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                        <tr class="table-primary">
                                                            <td><strong>Total</strong></td>
                                                            <td><strong><?php echo $totalStudents; ?></strong></td>
                                                            <td><strong>100%</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <div class="empty-state">
                                                <i class="fas fa-exclamation-circle"></i>
                                                <p>No grade distribution data available</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <i class="fas fa-chart-bar"></i>
                        <h5>Select Filters to View Analytics</h5>
                        <p>Please select a class, subject, term, and academic year to view performance analytics.</p>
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
            document.getElementById('class_id').addEventListener('change', function() {
                const classId = this.value;
                const sectionSelect = document.getElementById('section_id');
                
                if (classId) {
                    // Fetch sections for the selected class
                    fetch('get_sections.php?class_id=' + classId)
                        .then(response => response.json())
                        .then(data => {
                            sectionSelect.innerHTML = '<option value="">All Sections</option>';
                            data.forEach(section => {
                                const option = document.createElement('option');
                                option.value = section.id;
                                option.textContent = section.section_name;
                                sectionSelect.appendChild(option);
                            });
                            sectionSelect.disabled = false;
                        })
                        .catch(error => console.error('Error loading sections:', error));
                } else {
                    sectionSelect.innerHTML = '<option value="">All Sections</option>';
                    sectionSelect.disabled = true;
                }
            });
            
            <?php if ($selectedClass && $selectedSubject && $selectedTerm && $selectedYear): ?>
                // Student Performance Chart
                const studentCtx = document.getElementById('studentPerformanceChart').getContext('2d');
                const studentChart = new Chart(studentCtx, {
                    type: '<?php echo $chartType; ?>',
                    data: {
                        labels: <?php echo json_encode($chartLabels); ?>,
                        datasets: [{
                            label: 'Score (%)',
                            data: <?php echo json_encode($chartData); ?>,
                            backgroundColor: <?php echo json_encode($chartColors); ?>,
                            borderColor: '#0d6efd',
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
                                    text: 'Score (%)'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Students'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Score: ' + context.raw + '%';
                                    }
                                }
                            }
                        }
                    }
                });
                
                // Class Comparison Chart
                <?php if (!empty($classComparisonData)): ?>
                    const classCtx = document.getElementById('classComparisonChart').getContext('2d');
                    const classChart = new Chart(classCtx, {
                        type: 'bar',
                        data: {
                            labels: <?php echo json_encode(array_column($classComparisonData, 'class_name')); ?>,
                            datasets: [{
                                label: 'Average Score (%)',
                                data: <?php echo json_encode(array_column($classComparisonData, 'avg_score')); ?>,
                                backgroundColor: [
                                    '#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0',
                                    '#6f42c1', '#fd7e14', '#20c997', '#e83e8c', '#6c757d'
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
                            }
                        }
                    });
                <?php endif; ?>
                
                // Term Comparison Chart
                <?php if (!empty($termComparisonData)): ?>
                    const termCtx = document.getElementById('termComparisonChart').getContext('2d');
                    const termChart = new Chart(termCtx, {
                        type: 'line',
                        data: {
                            labels: <?php echo json_encode(array_map(function($term) { 
                                return term['term'].charAt(0).toUpperCase() + term['term'].slice(1); 
                            }, $termComparisonData)); ?>,
                            datasets: [{
                                label: 'Average Score (%)',
                                data: <?php echo json_encode(array_column($termComparisonData, 'avg_score')); ?>,
                                backgroundColor: 'rgba(13, 110, 253, 0.2)',
                                borderColor: '#0d6efd',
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
                                    beginAtZero: true,
                                    max: 100,
                                    title: {
                                        display: true,
                                        text: 'Average Score (%)'
                                    }
                                }
                            }
                        }
                    });
                <?php endif; ?>
                
                // Grade Distribution Chart
                <?php if (!empty($gradeDistribution)): ?>
                    const gradeCtx = document.getElementById('gradeDistributionChart').getContext('2d');
                    const gradeChart = new Chart(gradeCtx, {
                        type: 'doughnut',
                        data: {
                            labels: <?php echo json_encode(array_column($gradeDistribution, 'grade')); ?>,
                            datasets: [{
                                data: <?php echo json_encode(array_column($gradeDistribution, 'count')); ?>,
                                backgroundColor: [
                                    '#198754', '#28a745', '#20c997', '#0dcaf0', 
                                    '#0d6efd', '#6f42c1', '#ffc107', '#dc3545'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                <?php endif; ?>
            <?php endif; ?>
            
            // Update subject dropdown when class changes
            document.getElementById('class_id').addEventListener('change', function() {
                document.getElementById('subject_id').innerHTML = '<option value="">Select Subject</option>';
                document.getElementById('section_id').innerHTML = '<option value="">All Sections</option>';
            });
        });
    </script>
</body>
</html>
