<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has appropriate role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER, ROLE_TEACHER]);

// Set page title
$pageTitle = "Attendance Reports";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$reportData = [];
$classOptions = [];
$studentOptions = [];
$selectedClass = $_GET['class_id'] ?? '';
$selectedStudent = $_GET['student_id'] ?? '';
$selectedMonth = $_GET['month'] ?? date('Y-m');
$selectedSubject = $_GET['subject_id'] ?? '';
$attendanceStats = [];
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
            SELECT DISTINCT c.id, c.class_name, c.class_numeric 
            FROM classes c 
            JOIN class_subjects cs ON c.id = cs.class_id 
            WHERE cs.teacher_id = ? 
            ORDER BY c.class_numeric, c.class_name
        ");
        $stmt->execute([$_SESSION['teacher_id']]);
        $classOptions = $stmt->fetchAll();
    }

    // Get subject options if class is selected
    $subjectOptions = [];
    if (!empty($selectedClass)) {
        if (hasPermission([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER])) {
            $stmt = $pdo->prepare("
                SELECT DISTINCT s.id, s.subject_name, s.subject_code 
                FROM subjects s 
                JOIN class_subjects cs ON s.id = cs.subject_id 
                WHERE cs.class_id = ? 
                ORDER BY s.subject_name
            ");
            $stmt->execute([$selectedClass]);
            $subjectOptions = $stmt->fetchAll();
        } else if (hasPermission([ROLE_TEACHER])) {
            $stmt = $pdo->prepare("
                SELECT DISTINCT s.id, s.subject_name, s.subject_code 
                FROM subjects s 
                JOIN class_subjects cs ON s.id = cs.subject_id 
                WHERE cs.class_id = ? AND cs.teacher_id = ? 
                ORDER BY s.subject_name
            ");
            $stmt->execute([$selectedClass, $_SESSION['teacher_id']]);
            $subjectOptions = $stmt->fetchAll();
        }
    }

    // Get student options if class is selected
    $studentOptions = [];
    if (!empty($selectedClass)) {
        $stmt = $pdo->prepare("
            SELECT s.id, s.id as student_id, u.first_name, u.last_name 
            FROM students s 
            JOIN users u ON s.user_id = u.id 
            WHERE s.class_id = ? 
            ORDER BY u.first_name, u.last_name
        ");
        $stmt->execute([$selectedClass]);
        $studentOptions = $stmt->fetchAll();
    }

    // Generate report if filters are provided
    if (!empty($selectedClass) && !empty($selectedMonth)) {
        // Parse month and year
        list($year, $month) = explode('-', $selectedMonth);
        $firstDay = date('Y-m-01', strtotime($selectedMonth));
        $lastDay = date('Y-m-t', strtotime($selectedMonth));
        $daysInMonth = date('t', strtotime($selectedMonth));
        
        // Build query based on filters
        $query = "
            SELECT 
                a.*,
                s.id as student_id,
                u.first_name,
                u.last_name,
                sub.subject_name,
                sub.subject_code,
                c.class_name,
                c.class_numeric,
                sec.section_name,
                t.id as teacher_id,
                t_user.first_name as teacher_first_name,
                t_user.last_name as teacher_last_name
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            JOIN users u ON s.user_id = u.id
            JOIN subjects sub ON a.subject_id = sub.id
            JOIN classes c ON a.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            LEFT JOIN teachers t ON a.recorded_by = t.id
            LEFT JOIN users t_user ON t.user_id = t_user.id
            WHERE a.class_id = ? 
            AND a.date BETWEEN ? AND ?
        ";
        
        $params = [$selectedClass, $firstDay, $lastDay];
        
        if (!empty($selectedStudent)) {
            $query .= " AND a.student_id = ?";
            $params[] = $selectedStudent;
        }
        
        if (!empty($selectedSubject)) {
            $query .= " AND a.subject_id = ?";
            $params[] = $selectedSubject;
        }
        
        $query .= " ORDER BY a.date, u.first_name, u.last_name";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $attendanceRecords = $stmt->fetchAll();
        
        // Organize data by student and date
        $reportData = [];
        foreach ($attendanceRecords as $record) {
            $studentId = $record['student_id'];
            $date = $record['date'];
            
            if (!isset($reportData[$studentId])) {
                $reportData[$studentId] = [
                    'student_info' => [
                        'student_id' => $record['student_id'],
                        'first_name' => $record['first_name'],
                        'last_name' => $record['last_name'],
                        'class_name' => $record['class_name'],
                        'class_numeric' => $record['class_numeric'],
                        'section_name' => $record['section_name']
                    ],
                    'attendance' => []
                ];
            }
            
            $reportData[$studentId]['attendance'][$date] = [
                'status' => $record['status'],
                'subject_name' => $record['subject_name'],
                'subject_code' => $record['subject_code'],
                'recorded_by' => $record['teacher_first_name'] . ' ' . $record['teacher_last_name']
            ];
        }
        
        // Calculate statistics
        $attendanceStats = calculateAttendanceStats($reportData, $daysInMonth, $firstDay);
        
        if (empty($reportData)) {
            $successMessage = "No attendance records found for the selected criteria.";
        }
    } else if (!empty($selectedClass) && empty($selectedMonth)) {
        $successMessage = "Please select a month to generate the report.";
    }

} catch (PDOException $e) {
    error_log("Error in attendance_report: " . $e->getMessage());
    $errorMessage = "An error occurred while generating the report. Please try again.";
}

// Function to calculate attendance statistics
function calculateAttendanceStats($reportData, $daysInMonth, $firstDay) {
    $stats = [
        'total_students' => count($reportData),
        'total_days' => $daysInMonth,
        'student_stats' => [],
        'daily_stats' => [],
        'overall_stats' => [
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'excused' => 0,
            'total' => 0
        ]
    ];
    
    // Initialize daily stats
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $date = date('Y-m-d', strtotime($firstDay . " + " . ($day - 1) . " days"));
        $stats['daily_stats'][$date] = [
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'excused' => 0,
            'total' => 0
        ];
    }
    
    // Calculate student and daily statistics
    foreach ($reportData as $studentId => $studentData) {
        $studentStats = [
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'excused' => 0,
            'total' => 0
        ];
        
        foreach ($studentData['attendance'] as $date => $attendance) {
            $status = $attendance['status'];
            $studentStats[$status]++;
            $studentStats['total']++;
            
            $stats['daily_stats'][$date][$status]++;
            $stats['daily_stats'][$date]['total']++;
            
            $stats['overall_stats'][$status]++;
            $stats['overall_stats']['total']++;
        }
        
        // Calculate attendance percentage
        $attendancePercentage = $studentStats['total'] > 0 ? 
            round(($studentStats['present'] + $studentStats['excused']) / $studentStats['total'] * 100, 1) : 0;
        
        $stats['student_stats'][$studentId] = array_merge($studentStats, [
            'attendance_percentage' => $attendancePercentage
        ]);
    }
    
    // Calculate daily percentages
    foreach ($stats['daily_stats'] as $date => $dailyStat) {
        $attendancePercentage = $dailyStat['total'] > 0 ? 
            round(($dailyStat['present'] + $dailyStat['excused']) / $dailyStat['total'] * 100, 1) : 0;
        
        $stats['daily_stats'][$date]['attendance_percentage'] = $attendancePercentage;
    }
    
    // Calculate overall percentage
    $overallPercentage = $stats['overall_stats']['total'] > 0 ? 
        round(($stats['overall_stats']['present'] + $stats['overall_stats']['excused']) / $stats['overall_stats']['total'] * 100, 1) : 0;
    
    $stats['overall_stats']['attendance_percentage'] = $overallPercentage;
    
    return $stats;
}

// Function to get status badge class
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'present': return 'success';
        case 'absent': return 'danger';
        case 'late': return 'warning';
        case 'excused': return 'info';
        default: return 'secondary';
    }
}

// Function to get status icon
function getStatusIcon($status) {
    switch ($status) {
        case 'present': return 'fa-check';
        case 'absent': return 'fa-times';
        case 'late': return 'fa-clock';
        case 'excused': return 'fa-user-md';
        default: return 'fa-question';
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
        
        .attendance-table {
            margin-bottom: 0;
        }
        
        .attendance-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-top: none;
        }
        
        .status-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }
        
        .calendar-day {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .attendance-status {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-block;
            margin: 0 1px;
        }
        
        .status-present { background-color: var(--success-color); }
        .status-absent { background-color: var(--danger-color); }
        .status-late { background-color: var(--warning-color); }
        .status-excused { background-color: var(--info-color); }
        .status-empty { background-color: #e9ecef; }
        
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
        
        .student-row {
            transition: background-color 0.3s;
        }
        
        .student-row:hover {
            background-color: #f8f9fa;
        }
        
        .attendance-calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            margin-bottom: 15px;
        }
        
        .calendar-header {
            font-weight: 600;
            text-align: center;
            padding: 5px;
            background-color: #f8f9fa;
            border-radius: 4px;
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
                <h2 class="h3 mb-4">Attendance Reports</h2>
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
                <h4 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Attendance Reports</h4>
                <p class="mb-0">View and analyze student attendance data</p>
            </div>

            <div class="p-4">
                <!-- Report Filters -->
                <div class="filter-card no-print">
                    <h5 class="mb-3">Report Filters</h5>
                    <form method="GET" action="attendance_report.php" class="row g-3">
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
                            <label for="student_id" class="form-label">Student (Optional)</label>
                            <select class="form-select" id="student_id" name="student_id">
                                <option value="">All Students</option>
                                <?php if (!empty($studentOptions)): ?>
                                    <?php foreach ($studentOptions as $student): ?>
                                        <option value="<?php echo $student['id']; ?>" 
                                            <?php echo ($selectedStudent == $student['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="subject_id" class="form-label">Subject (Optional)</label>
                            <select class="form-select" id="subject_id" name="subject_id">
                                <option value="">All Subjects</option>
                                <?php if (!empty($subjectOptions)): ?>
                                    <?php foreach ($subjectOptions as $subject): ?>
                                        <option value="<?php echo $subject['id']; ?>" 
                                            <?php echo ($selectedSubject == $subject['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($subject['subject_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="month" class="form-label">Month</label>
                            <input type="month" class="form-control" id="month" name="month" 
                                   value="<?php echo $selectedMonth; ?>" required>
                        </div>
                        
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Generate Report
                            </button>
                        </div>
                    </form>
                </div>

                <?php if (!empty($reportData)): ?>
                    <!-- Report Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $attendanceStats['total_students']; ?></div>
                                <div class="stats-label">Total Students</div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $attendanceStats['total_days']; ?></div>
                                <div class="stats-label">School Days</div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $attendanceStats['overall_stats']['present']; ?></div>
                                <div class="stats-label">Present</div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $attendanceStats['overall_stats']['absent']; ?></div>
                                <div class="stats-label">Absent</div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $attendanceStats['overall_stats']['late']; ?></div>
                                <div class="stats-label">Late</div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="stats-card">
                                <div class="stats-number"><?php echo $attendanceStats['overall_stats']['attendance_percentage']; ?>%</div>
                                <div class="stats-label">Attendance Rate</div>
                            </div>
                        </div>
                    </div>

                    <!-- Export Buttons -->
                    <div class="export-buttons no-print">
                        <button onclick="window.print()" class="btn btn-outline-primary">
                            <i class="fas fa-print me-2"></i> Print Report
                        </button>
                       <!-- <a href="export.php?type=attendance&class_id=<?php echo $selectedClass; ?>&month=<?php echo $selectedMonth; ?>&student_id=<?php echo $selectedStudent; ?>&subject_id=<?php echo $selectedSubject; ?>" 
                           class="btn btn-outline-success ms-2">
                            <i class="fas fa-file-excel me-2"></i> Export to Excel
                        </a>
                        <a href="export.php?type=attendance_pdf&class_id=<?php echo $selectedClass; ?>&month=<?php echo $selectedMonth; ?>&student_id=<?php echo $selectedStudent; ?>&subject_id=<?php echo $selectedSubject; ?>" 
                           class="btn btn-outline-danger ms-2">
                            <i class="fas fa-file-pdf me-2"></i> Export to PDF
                        </a>-->
                    </div>

                    <!-- Attendance Charts -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-white">
                                    <h5 class="card-title mb-0">Attendance Distribution</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="attendanceDistributionChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-white">
                                    <h5 class="card-title mb-0">Daily Attendance Trend</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="dailyAttendanceChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Report Table -->
                    <div class="card">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                Attendance Report - 
                                <?php 
                                $monthName = date('F Y', strtotime($selectedMonth));
                                $className = $reportData[array_key_first($reportData)]['student_info']['class_name'] ?? 'Selected Class';
                                echo htmlspecialchars("$className - $monthName");
                                ?>
                            </h5>
                            <span class="badge bg-primary">
                                <?php echo $attendanceStats['overall_stats']['attendance_percentage']; ?>% Overall Attendance
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover attendance-table">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Student ID</th>
                                            <th>Class/Section</th>
                                            <th>Attendance Calendar</th>
                                            <th>Present</th>
                                            <th>Absent</th>
                                            <th>Late</th>
                                            <th>Excused</th>
                                            <th>Total</th>
                                            <th>Attendance %</th>
                                            <th class="no-print">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($reportData as $studentId => $studentData): ?>
                                            <?php 
                                            $studentInfo = $studentData['student_info'];
                                            $studentStat = $attendanceStats['student_stats'][$studentId] ?? [
                                                'present' => 0, 'absent' => 0, 'late' => 0, 'excused' => 0, 'total' => 0, 'attendance_percentage' => 0
                                            ];
                                            ?>
                                            <tr class="student-row">
                                                <td>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($studentInfo['first_name'] . ' ' . $studentInfo['last_name']); ?></div>
                                                </td>
                                                <td><?php echo htmlspecialchars($studentInfo['student_id']); ?></td>
                                                <td>
                                                    <?php 
                                                    $classSection = htmlspecialchars($studentInfo['class_name'] ?? 'N/A');
                                                    if (!empty($studentInfo['section_name'])) {
                                                        $classSection .= ' - ' . htmlspecialchars($studentInfo['section_name']);
                                                    }
                                                    echo $classSection;
                                                    ?>
                                                </td>
                                                <td>
                                                    <div class="attendance-calendar">
                                                        <?php
                                                        // Calendar headers (Sun to Sat)
                                                        $weekDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                                                        foreach ($weekDays as $day) {
                                                            echo '<div class="calendar-header">' . $day . '</div>';
                                                        }
                                                        
                                                        // Get first day of the month and number of days
                                                        $firstDay = date('N', strtotime($selectedMonth . '-01')); // 1 (Mon) to 7 (Sun)
                                                        $daysInMonth = $attendanceStats['total_days'];
                                                        
                                                        // Adjust for Sunday as first day (if needed)
                                                        $firstDay = $firstDay % 7;
                                                        
                                                        // Empty cells for days before the first day of the month
                                                        for ($i = 0; $i < $firstDay; $i++) {
                                                            echo '<div class="calendar-day"></div>';
                                                        }
                                                        
                                                        // Days of the month
                                                        for ($day = 1; $day <= $daysInMonth; $day++) {
                                                            $date = date('Y-m-d', strtotime($selectedMonth . '-' . str_pad($day, 2, '0', STR_PAD_LEFT)));
                                                            $status = $studentData['attendance'][$date]['status'] ?? '';
                                                            $statusClass = $status ? 'status-' . $status : 'status-empty';
                                                            
                                                            echo '<div class="calendar-day" data-bs-toggle="tooltip" title="' . date('M j, Y', strtotime($date)) . '">';
                                                            echo '<span class="attendance-status ' . $statusClass . '"></span>';
                                                            echo '</div>';
                                                        }
                                                        ?>
                                                    </div>
                                                </td>
                                                <td class="text-success fw-bold"><?php echo $studentStat['present']; ?></td>
                                                <td class="text-danger"><?php echo $studentStat['absent']; ?></td>
                                                <td class="text-warning"><?php echo $studentStat['late']; ?></td>
                                                <td class="text-info"><?php echo $studentStat['excused']; ?></td>
                                                <td class="fw-bold"><?php echo $studentStat['total']; ?></td>
                                                <td>
                                                    <?php
                                                    $percentage = $studentStat['attendance_percentage'];
                                                    $percentageClass = 'success';
                                                    if ($percentage < 75) $percentageClass = 'danger';
                                                    elseif ($percentage < 90) $percentageClass = 'warning';
                                                    ?>
                                                    <span class="badge bg-<?php echo $percentageClass; ?>">
                                                        <?php echo $percentage; ?>%
                                                    </span>
                                                </td>
                                                <td class="no-print">
                                                    <button class="btn btn-sm btn-outline-primary" 
                                                            onclick="viewStudentDetails('<?php echo $studentId; ?>')"
                                                            data-bs-toggle="tooltip" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="mt-3">
                        <h6>Attendance Legend:</h6>
                        <div class="d-flex gap-3">
                            <div class="d-flex align-items-center">
                                <span class="attendance-status status-present me-2"></span>
                                <span>Present</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="attendance-status status-absent me-2"></span>
                                <span>Absent</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="attendance-status status-late me-2"></span>
                                <span>Late</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="attendance-status status-excused me-2"></span>
                                <span>Excused</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="attendance-status status-empty me-2"></span>
                                <span>No Record</span>
                            </div>
                        </div>
                    </div>
                    
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <h5><?php echo empty($selectedClass) ? 'No Report Generated' : 'Select Month'; ?></h5>
                        <p>
                            <?php if (empty($selectedClass)): ?>
                                Please select a class and month to generate an attendance report.
                            <?php else: ?>
                                Class <?php echo htmlspecialchars($selectedClass); ?> selected. Please choose a month to generate the report.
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
            // Update subject and student dropdowns when class changes
            document.getElementById('class_id').addEventListener('change', function() {
                if (this.value) {
                    // Reload the page with the selected class
                    window.location.href = 'attendance_report.php?class_id=' + this.value;
                }
            });
            
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            <?php if (!empty($attendanceStats)): ?>
            // Attendance Distribution Chart
            const attendanceDistributionCtx = document.getElementById('attendanceDistributionChart').getContext('2d');
            const attendanceDistributionChart = new Chart(attendanceDistributionCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Present', 'Absent', 'Late', 'Excused'],
                    datasets: [{
                        data: [
                            <?php echo $attendanceStats['overall_stats']['present']; ?>,
                            <?php echo $attendanceStats['overall_stats']['absent']; ?>,
                            <?php echo $attendanceStats['overall_stats']['late']; ?>,
                            <?php echo $attendanceStats['overall_stats']['excused']; ?>
                        ],
                        backgroundColor: [
                            '#198754', '#dc3545', '#ffc107', '#0dcaf0'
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
            
            // Daily Attendance Chart
            const dailyAttendanceCtx = document.getElementById('dailyAttendanceChart').getContext('2d');
            const dailyAttendanceChart = new Chart(dailyAttendanceCtx, {
                type: 'line',
                data: {
                    labels: [
                        <?php 
                        foreach ($attendanceStats['daily_stats'] as $date => $stats) {
                            echo "'" . date('M j', strtotime($date)) . "',";
                        }
                        ?>
                    ],
                    datasets: [{
                        label: 'Attendance Rate %',
                        data: [
                            <?php 
                            foreach ($attendanceStats['daily_stats'] as $date => $stats) {
                                echo $stats['attendance_percentage'] . ",";
                            }
                            ?>
                        ],
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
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
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
            <?php endif; ?>
        });
        
        function viewStudentDetails(studentId) {
            // This would typically open a modal or navigate to a student details page
            alert('Student details view would open for student ID: ' + studentId);
            // In a real implementation, you might use:
            // window.location.href = 'student_attendance_details.php?student_id=' + studentId + '&month=<?php echo $selectedMonth; ?>';
        }
    </script>
</body>
</html>
