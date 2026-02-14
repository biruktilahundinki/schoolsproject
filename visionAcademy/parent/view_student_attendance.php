<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has parent role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_PARENT);

// Set page title
$pageTitle = "Student Attendance";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student_id from query parameter
$student_id = $_GET['student_id'] ?? '';
$selectedStudent = null;
$attendanceData = [];
$attendanceStats = [];
$monthlyStats = [];
$selectedMonth = $_GET['month'] ?? date('Y-m');
$selectedTerm = $_GET['term'] ?? '';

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

// Get selected student details and attendance data
if (!empty($student_id)) {
    try {
        $stmt = $pdo->prepare("
            SELECT s.*, u.first_name, u.last_name, c.class_name, c.id as class_id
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
            // Build attendance query based on filters
            $query = "
                SELECT a.*, s.subject_name, c.class_name, 
                       u.first_name as teacher_first_name, u.last_name as teacher_last_name
                FROM attendance a
                LEFT JOIN subjects s ON a.subject_id = s.id
                LEFT JOIN classes c ON a.class_id = c.id
                LEFT JOIN teachers t ON a.recorded_by = t.id
                LEFT JOIN users u ON t.user_id = u.id
                WHERE a.student_id = ?
            ";
            
            $params = [$student_id];
            
            if (!empty($selectedMonth)) {
                $query .= " AND DATE_FORMAT(a.date, '%Y-%m') = ?";
                $params[] = $selectedMonth;
            }
            
            if (!empty($selectedTerm)) {
                $query .= " AND a.term = ?";
                $params[] = $selectedTerm;
            }
            
            $query .= " ORDER BY a.date DESC, s.subject_name";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            $attendanceData = $stmt->fetchAll();
            
            // Get overall attendance statistics
            $stmt = $pdo->prepare("
                SELECT 
                    COUNT(CASE WHEN status = 'present' THEN 1 END) as present_count,
                    COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent_count,
                    COUNT(CASE WHEN status = 'late' THEN 1 END) as late_count,
                    COUNT(CASE WHEN status = 'excused' THEN 1 END) as excused_count,
                    COUNT(*) as total_days
                FROM attendance 
                WHERE student_id = ?
            ");
            $stmt->execute([$student_id]);
            $attendanceStats = $stmt->fetch();
            
            // Get monthly statistics for the last 6 months
            $stmt = $pdo->prepare("
                SELECT 
                    DATE_FORMAT(date, '%Y-%m') as month,
                    COUNT(CASE WHEN status = 'present' THEN 1 END) as present_count,
                    COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent_count,
                    COUNT(*) as total_days
                FROM attendance 
                WHERE student_id = ? 
                AND date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(date, '%Y-%m')
                ORDER BY month DESC
            ");
            $stmt->execute([$student_id]);
            $monthlyStats = $stmt->fetchAll();
            
            // Get term-wise statistics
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
                ORDER BY FIELD(term, 'term1', 'term2', 'term3')
            ");
            $stmt->execute([$student_id]);
            $termStats = $stmt->fetchAll();
            
        }
    } catch (PDOException $e) {
        error_log("Error fetching student attendance: " . $e->getMessage());
    }
}

// Generate month options for filter
$monthOptions = [];
for ($i = 0; $i < 12; $i++) {
    $month = date('Y-m', strtotime("-$i months"));
    $monthOptions[$month] = date('F Y', strtotime($month));
}

function getStatusBadgeClass($status) {
    switch ($status) {
        case 'present': return 'success';
        case 'absent': return 'danger';
        case 'late': return 'warning';
        case 'excused': return 'info';
        default: return 'secondary';
    }
}

function getStatusIcon($status) {
    switch ($status) {
        case 'present': return 'fa-check-circle';
        case 'absent': return 'fa-times-circle';
        case 'late': return 'fa-clock';
        case 'excused': return 'fa-user-clock';
        default: return 'fa-question-circle';
    }
}

function calculateAttendanceRate($present, $total) {
    return $total > 0 ? round(($present / $total) * 100, 1) : 0;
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
        .attendance-card {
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
        
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
            color: #6c757d;
        }
        
        .attendance-chart {
            height: 200px;
        }
        
        .filter-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .attendance-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .status-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.8em;
        }
        
        .monthly-trend {
            height: 300px;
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
        
        .term-stats {
            border-left: 4px solid #0d6efd;
            padding-left: 15px;
            margin-bottom: 15px;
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
                <h2 class="h3 mb-4">Student Attendance</h2>
            </div>
        </div>

        <!-- Student Selector -->
        <?php if (!empty($linkedStudents)): ?>
            <div class="student-selector">
                <h5 class="mb-3">Select Student</h5>
                <div class="row g-2">
                    <?php foreach ($linkedStudents as $student): ?>
                        <div class="col-md-3 col-sm-6">
                            <a href="?student_id=<?php echo $student['id']; ?>&month=<?php echo $selectedMonth; ?>&term=<?php echo $selectedTerm; ?>" 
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
            <div class="card attendance-card">
                <div class="card-header bg-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="mb-1">
                                <i class="fas fa-user-graduate me-2"></i>
                                <?php echo htmlspecialchars($selectedStudent['first_name'] . ' ' . $selectedStudent['last_name']); ?>
                            </h4>
                            <p class="mb-0 text-muted">
                                Student ID: <?php echo htmlspecialchars($selectedStudent['id']); ?> |
                                Class: <?php echo htmlspecialchars($selectedStudent['class_name'] ?? 'Not assigned'); ?> |
                                Academic Year: 2025
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="btn-group">
                                <a href="view_student_reports.php?student_id=<?php echo $student_id; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-chart-bar me-1"></i> Academic Reports
                                </a>
                                <a href="view_student_grades.php?student_id=<?php echo $student_id; ?>" class="btn btn-outline-success">
                                    <i class="fas fa-book me-1"></i> Grades
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Overall Statistics -->
            <div class="row mb-4">
                <?php
                $presentCount = $attendanceStats['present_count'] ?? 0;
                $absentCount = $attendanceStats['absent_count'] ?? 0;
                $lateCount = $attendanceStats['late_count'] ?? 0;
                $excusedCount = $attendanceStats['excused_count'] ?? 0;
                $totalDays = $attendanceStats['total_days'] ?? 0;
                $attendanceRate = calculateAttendanceRate($presentCount + $excusedCount, $totalDays);
                ?>
                
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card border-0 bg-success text-white">
                        <div class="stats-number"><?php echo $attendanceRate; ?>%</div>
                        <div class="stats-label">Overall Attendance Rate</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card border-0 bg-primary text-white">
                        <div class="stats-number"><?php echo $presentCount + $excusedCount; ?></div>
                        <div class="stats-label">Days Present/Excused</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card border-0 bg-danger text-white">
                        <div class="stats-number"><?php echo $absentCount; ?></div>
                        <div class="stats-label">Days Absent</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card border-0 bg-warning text-dark">
                        <div class="stats-number"><?php echo $lateCount; ?></div>
                        <div class="stats-label">Days Late</div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="filter-card">
                <h5 class="mb-3">Filter Attendance Records</h5>
                <form method="GET" action="" class="row g-3">
                    <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                    
                    <div class="col-md-4">
                        <label for="month" class="form-label">Select Month</label>
                        <select class="form-select" id="month" name="month">
                            <option value="">All Months</option>
                            <?php foreach ($monthOptions as $value => $label): ?>
                                <option value="<?php echo $value; ?>" <?php echo $selectedMonth == $value ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="term" class="form-label">Select Term</label>
                        <select class="form-select" id="term" name="term">
                            <option value="">All Terms</option>
                            <option value="term1" <?php echo $selectedTerm == 'term1' ? 'selected' : ''; ?>>Term 1</option>
                            <option value="term2" <?php echo $selectedTerm == 'term2' ? 'selected' : ''; ?>>Term 2</option>
                           
                        </select>
                    </div>
                    
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 me-2">
                            <i class="fas fa-filter me-1"></i> Apply Filters
                        </button>
                        <a href="?student_id=<?php echo $student_id; ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Clear
                        </a>
                    </div>
                </form>
            </div>

            <div class="row">
                <!-- Attendance Charts -->
                <div class="col-lg-4">
                    <!-- Overall Attendance Distribution -->
                    <div class="card attendance-card mb-4">
                        <div class="card-header bg-white">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-chart-pie me-2"></i>
                                Attendance Distribution
                            </h6>
                        </div>
                        <div class="card-body">
                            <?php if ($totalDays > 0): ?>
                                <div class="attendance-chart">
                                    <canvas id="attendanceChart"></canvas>
                                </div>
                                <div class="row text-center mt-3">
                                    <div class="col-3">
                                        <div class="fw-bold text-success"><?php echo $presentCount; ?></div>
                                        <small class="text-muted">Present</small>
                                    </div>
                                    <div class="col-3">
                                        <div class="fw-bold text-danger"><?php echo $absentCount; ?></div>
                                        <small class="text-muted">Absent</small>
                                    </div>
                                    <div class="col-3">
                                        <div class="fw-bold text-warning"><?php echo $lateCount; ?></div>
                                        <small class="text-muted">Late</small>
                                    </div>
                                    <div class="col-3">
                                        <div class="fw-bold text-info"><?php echo $excusedCount; ?></div>
                                        <small class="text-muted">Excused</small>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="empty-state py-3">
                                    <i class="fas fa-chart-pie"></i>
                                    <p class="mb-0">No attendance data available</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Monthly Trend -->
                    <div class="card attendance-card">
                        <div class="card-header bg-white">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-chart-line me-2"></i>
                                6-Month Trend
                            </h6>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($monthlyStats)): ?>
                                <div class="monthly-trend">
                                    <canvas id="monthlyTrendChart"></canvas>
                                </div>
                            <?php else: ?>
                                <div class="empty-state py-3">
                                    <i class="fas fa-chart-line"></i>
                                    <p class="mb-0">No trend data available</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Term-wise Statistics -->
                <div class="col-lg-8">
                    <div class="card attendance-card">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-calendar-alt me-2"></i>
                                Term-wise Attendance Summary
                            </h5>
                            <span class="badge bg-primary"><?php echo count($attendanceData); ?> records</span>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($termStats)): ?>
                                <div class="row mb-4">
                                    <?php foreach ($termStats as $term): ?>
                                        <div class="col-md-4 mb-3">
                                            <div class="term-stats">
                                                <h6 class="fw-bold text-primary">
                                                    <?php echo ucfirst(str_replace('term', 'Term ', $term['term'])); ?>
                                                </h6>
                                                <div class="row text-center">
                                                    <div class="col-6">
                                                        <div class="fw-bold text-success">
                                                            <?php echo calculateAttendanceRate($term['present_count'] + $term['excused_count'], $term['total_days']); ?>%
                                                        </div>
                                                        <small class="text-muted">Rate</small>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="fw-bold"><?php echo $term['total_days']; ?></div>
                                                        <small class="text-muted">Total Days</small>
                                                    </div>
                                                </div>
                                                <div class="mt-2">
                                                    <small class="text-muted">
                                                        Present: <?php echo $term['present_count']; ?> | 
                                                        Absent: <?php echo $term['absent_count']; ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Detailed Attendance Records -->
                            <h6 class="mb-3">Detailed Attendance Records</h6>
                            <?php if (!empty($attendanceData)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover attendance-table">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Day</th>
                                                <th>Subject</th>
                                                <th>Status</th>
                                                <th>Recorded By</th>
                                                <th>Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($attendanceData as $record): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo date('M j, Y', strtotime($record['date'])); ?></strong>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted"><?php echo date('l', strtotime($record['date'])); ?></small>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($record['subject_name'])): ?>
                                                            <?php echo htmlspecialchars($record['subject_name']); ?>
                                                        <?php else: ?>
                                                            <span class="text-muted">General</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?php echo getStatusBadgeClass($record['status']); ?> status-badge">
                                                            <i class="fas <?php echo getStatusIcon($record['status']); ?> me-1"></i>
                                                            <?php echo ucfirst($record['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <small>
                                                            <?php if (!empty($record['teacher_first_name'])): ?>
                                                                <?php echo htmlspecialchars($record['teacher_first_name'] . ' ' . $record['teacher_last_name']); ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">System</span>
                                                            <?php endif; ?>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">
                                                            <?php echo date('g:i A', strtotime($record['recorded_at'])); ?>
                                                        </small>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Attendance Summary for filtered results -->
                                <?php if (!empty($selectedMonth) || !empty($selectedTerm)): ?>
                                    <div class="alert alert-info mt-3">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Showing <?php echo count($attendanceData); ?> attendance records 
                                        <?php if (!empty($selectedMonth)): ?>
                                            for <?php echo date('F Y', strtotime($selectedMonth)); ?>
                                        <?php endif; ?>
                                        <?php if (!empty($selectedTerm)): ?>
                                            in <?php echo ucfirst(str_replace('term', 'Term ', $selectedTerm)); ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-calendar-times"></i>
                                    <h5>No Attendance Records</h5>
                                    <p>
                                        <?php if (!empty($selectedMonth) || !empty($selectedTerm)): ?>
                                            No attendance records found for the selected filters.
                                            <a href="?student_id=<?php echo $student_id; ?>" class="text-decoration-none">View all records</a>
                                        <?php else: ?>
                                            No attendance records available for this student yet.
                                        <?php endif; ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif (!empty($linkedStudents)): ?>
            <div class="alert alert-warning text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                <h4>No Student Selected</h4>
                <p class="mb-3">Please select a student from the list above to view their attendance records.</p>
                <a href="?student_id=<?php echo $linkedStudents[0]['id']; ?>" class="btn btn-primary">
                    View <?php echo htmlspecialchars($linkedStudents[0]['first_name']); ?>'s Attendance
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
            // Overall Attendance Distribution Chart
            <?php if ($totalDays > 0): ?>
                const attendanceCtx = document.getElementById('attendanceChart');
                if (attendanceCtx) {
                    new Chart(attendanceCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Present', 'Absent', 'Late', 'Excused'],
                            datasets: [{
                                data: [
                                    <?php echo $presentCount; ?>,
                                    <?php echo $absentCount; ?>,
                                    <?php echo $lateCount; ?>,
                                    <?php echo $excusedCount; ?>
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
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                }
            <?php endif; ?>

            // Monthly Trend Chart
            <?php if (!empty($monthlyStats)): ?>
                const trendCtx = document.getElementById('monthlyTrendChart');
                if (trendCtx) {
                    const monthlyData = <?php echo json_encode($monthlyStats); ?>;
                    const labels = monthlyData.map(item => {
                        const date = new Date(item.month + '-01');
                        return date.toLocaleDateString('en-US', { month: 'short', year: '2-digit' });
                    }).reverse();
                    
                    const rates = monthlyData.map(item => {
                        return item.total_days > 0 ? 
                            Math.round(((item.present_count + (item.excused_count || 0)) / item.total_days) * 100) : 0;
                    }).reverse();

                    new Chart(trendCtx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Attendance Rate (%)',
                                data: rates,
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
                                        text: 'Attendance Rate (%)'
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Month'
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top'
                                }
                            }
                        }
                    });
                }
            <?php endif; ?>
        });
    </script>
</body>
</html>
