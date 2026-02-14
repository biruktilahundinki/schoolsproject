<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has student role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

// Set page title
$pageTitle = "My Attendance";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student details
$studentId = null;
$classId = null;
$sectionId = null;

try {
    $stmt = $pdo->prepare("
        SELECT s.id, s.class_id, s.section_id, u.first_name, u.last_name
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        WHERE s.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $studentData = $stmt->fetch();
    
    if (!$studentData) {
        $_SESSION['error'] = 'Student record not found.';
        header('Location: dashboard.php');
        exit;
    }
    
    $studentId = $studentData['id'];
    $classId = $studentData['class_id'];
    $sectionId = $studentData['section_id'];
} catch (PDOException $e) {
    error_log("Error fetching student data: " . $e->getMessage());
    $_SESSION['error'] = 'Error loading student information.';
    header('Location: dashboard.php');
    exit;
}

// Filter options
$selectedSubject = $_GET['subject_id'] ?? null;
$selectedMonth = $_GET['month'] ?? date('Y-m');

// Get all subjects for the student's class
$subjects = [];
try {
    $stmt = $pdo->prepare("
        SELECT DISTINCT s.id, s.subject_name, s.subject_code
        FROM subjects s
        JOIN class_subjects cs ON s.id = cs.subject_id
        WHERE cs.class_id = ? AND (cs.section_id = ? OR cs.section_id IS NULL)
        ORDER BY s.subject_name
    ");
    $stmt->execute([$classId, $sectionId]);
    $subjects = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching subjects: " . $e->getMessage());
}

// Get attendance records
$attendanceRecords = [];
$attendanceStats = [
    'total' => 0,
    'present' => 0,
    'absent' => 0,
    'late' => 0,
    'excused' => 0,
    'percentage' => 0
];

try {
    $query = "
        SELECT 
            a.date,
            a.status,
            s.subject_name,
            s.subject_code,
            CONCAT(u.first_name, ' ', u.last_name) as recorded_by_name
        FROM attendance a
        JOIN subjects s ON a.subject_id = s.id
        LEFT JOIN teachers t ON a.recorded_by = t.id
        LEFT JOIN users u ON t.user_id = u.id
        WHERE a.student_id = ?
        AND DATE_FORMAT(a.date, '%Y-%m') = ?
    ";
    
    $params = [$studentId, $selectedMonth];
    
    if ($selectedSubject) {
        $query .= " AND a.subject_id = ?";
        $params[] = $selectedSubject;
    }
    
    $query .= " ORDER BY a.date DESC, s.subject_name";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $attendanceRecords = $stmt->fetchAll();
    
    // Calculate statistics
    foreach ($attendanceRecords as $record) {
        $attendanceStats['total']++;
        $attendanceStats[$record['status']]++;
    }
    
    if ($attendanceStats['total'] > 0) {
        $attendanceStats['percentage'] = round(
            ($attendanceStats['present'] / $attendanceStats['total']) * 100, 
            1
        );
    }
    
} catch (PDOException $e) {
    error_log("Error fetching attendance records: " . $e->getMessage());
}

// Get attendance summary by subject
$subjectSummary = [];
try {
    $stmt = $pdo->prepare("
        SELECT 
            s.subject_name,
            s.subject_code,
            COUNT(*) as total,
            COUNT(CASE WHEN a.status = 'present' THEN 1 END) as present,
            COUNT(CASE WHEN a.status = 'absent' THEN 1 END) as absent,
            COUNT(CASE WHEN a.status = 'late' THEN 1 END) as late,
            COUNT(CASE WHEN a.status = 'excused' THEN 1 END) as excused
        FROM attendance a
        JOIN subjects s ON a.subject_id = s.id
        WHERE a.student_id = ?
        AND DATE_FORMAT(a.date, '%Y-%m') = ?
        GROUP BY s.id, s.subject_name, s.subject_code
        ORDER BY s.subject_name
    ");
    $stmt->execute([$studentId, $selectedMonth]);
    $subjectSummary = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching subject summary: " . $e->getMessage());
}

// Attendance status info
$statusInfo = [
    'present' => ['label' => 'Present', 'class' => 'success', 'icon' => 'fa-circle-check'],
    'absent' => ['label' => 'Absent', 'class' => 'danger', 'icon' => 'fa-circle-xmark'],
    'late' => ['label' => 'Late', 'class' => 'warning', 'icon' => 'fa-clock'],
    'excused' => ['label' => 'Excused', 'class' => 'info', 'icon' => 'fa-circle-info']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' | ' . APP_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Modern redesigned styles with clean aesthetic -->
    <style>
        :root {
            --primary: #2563eb;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-700: #374151;
            --gray-900: #111827;
        }
        
        body { background: var(--gray-50); font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
        
        .page-header { background: white; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; border: 1px solid var(--gray-200); }
        .page-header h1 { font-size: 1.75rem; font-weight: 700; color: var(--gray-900); margin: 0; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .stat-card { background: white; border-radius: 12px; padding: 1.25rem; border: 1px solid var(--gray-200); }
        .stat-label { font-size: 0.875rem; color: var(--gray-700); margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; }
        .stat-value { font-size: 2rem; font-weight: 700; margin: 0; }
        .stat-card.present { border-left: 4px solid var(--success); }
        .stat-card.present .stat-value { color: var(--success); }
        .stat-card.absent { border-left: 4px solid var(--danger); }
        .stat-card.absent .stat-value { color: var(--danger); }
        .stat-card.late { border-left: 4px solid var(--warning); }
        .stat-card.late .stat-value { color: var(--warning); }
        .stat-card.total { border-left: 4px solid var(--primary); }
        .stat-card.total .stat-value { color: var(--primary); }
        
        .filter-card, .records-card { background: white; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; border: 1px solid var(--gray-200); }
        .records-card h5 { font-size: 1.25rem; font-weight: 600; margin-bottom: 1.25rem; }
        
        .table thead th { background: var(--gray-50); color: var(--gray-700); font-weight: 600; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid var(--gray-200); }
        .table tbody tr { transition: background 0.2s; }
        .table tbody tr:hover { background: var(--gray-50); }
        
        .badge { padding: 0.375rem 0.75rem; font-weight: 500; border-radius: 6px; }
        .badge.bg-success { background: #d1fae5 !important; color: #065f46; }
        .badge.bg-danger { background: #fee2e2 !important; color: #991b1b; }
        .badge.bg-warning { background: #fef3c7 !important; color: #92400e; }
        .badge.bg-info { background: #dbeafe !important; color: #1e40af; }
        
        .progress { height: 8px; border-radius: 4px; background: var(--gray-200); }
        .progress-bar { background: linear-gradient(90deg, var(--success), #34d399); }
        
        .empty-state { text-align: center; padding: 3rem; color: var(--gray-700); }
        .empty-state i { font-size: 3rem; color: var(--gray-200); margin-bottom: 1rem; }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main>
        <div class="container-fluid py-4">
            <div class="page-header">
                <h1><i class="fas fa-calendar-check me-2"></i>My Attendance</h1>
            </div>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card total">
                    <div class="stat-label"><i class="fas fa-calendar"></i> Total Days</div>
                    <p class="stat-value"><?php echo $attendanceStats['total']; ?></p>
                </div>
                <div class="stat-card present">
                    <div class="stat-label"><i class="fas fa-check-circle"></i> Present</div>
                    <p class="stat-value"><?php echo $attendanceStats['present']; ?></p>
                </div>
                <div class="stat-card absent">
                    <div class="stat-label"><i class="fas fa-times-circle"></i> Absent</div>
                    <p class="stat-value"><?php echo $attendanceStats['absent']; ?></p>
                </div>
                <div class="stat-card late">
                    <div class="stat-label"><i class="fas fa-clock"></i> Late</div>
                    <p class="stat-value"><?php echo $attendanceStats['late']; ?></p>
                </div>
            </div>

            <!-- Attendance Percentage -->
            <?php if ($attendanceStats['total'] > 0): ?>
            <div class="filter-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-semibold">Attendance Rate</span>
                    <span class="fw-bold" style="color: var(--success);"><?php echo $attendanceStats['percentage']; ?>%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: <?php echo $attendanceStats['percentage']; ?>%"></div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Filters -->
            <div class="filter-card">
                <form method="GET" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="fas fa-book me-2"></i>Subject</label>
                        <select name="subject_id" class="form-select" onchange="this.form.submit()">
                            <option value="">All Subjects</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>" <?php echo $selectedSubject == $subject['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($subject['subject_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="fas fa-calendar me-2"></i>Month</label>
                        <input type="month" name="month" class="form-control" value="<?php echo htmlspecialchars($selectedMonth); ?>" onchange="this.form.submit()">
                    </div>
                </form>
            </div>

            <!-- Subject Summary -->
            <?php if (!empty($subjectSummary)): ?>
            <div class="records-card">
                <h5><i class="fas fa-chart-bar me-2"></i>Subject-wise Summary</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Total</th>
                                <th>Present</th>
                                <th>Absent</th>
                                <th>Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subjectSummary as $summary): 
                                $rate = ($summary['total'] > 0) ? ($summary['present'] / $summary['total'] * 100) : 0;
                            ?>
                            <tr>
                                <td class="fw-semibold"><?php echo htmlspecialchars($summary['subject_name']); ?></td>
                                <td><?php echo $summary['total']; ?></td>
                                <td><span class="badge bg-success"><?php echo $summary['present']; ?></span></td>
                                <td><span class="badge bg-danger"><?php echo $summary['absent']; ?></span></td>
                                <td><?php echo number_format($rate, 1); ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- Attendance Records -->
            <div class="records-card">
                <h5><i class="fas fa-list me-2"></i>Attendance Records</h5>
                <?php if (!empty($attendanceRecords)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Recorded By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendanceRecords as $record): 
                                $statusClass = $record['status'] === 'present' ? 'success' : 
                                             ($record['status'] === 'absent' ? 'danger' : 
                                             ($record['status'] === 'late' ? 'warning' : 'info'));
                            ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                <td><?php echo htmlspecialchars($record['subject_name']); ?></td>
                                <td><span class="badge bg-<?php echo $statusClass; ?>"><?php echo ucfirst($record['status']); ?></span></td>
                                <td><?php echo htmlspecialchars($record['recorded_by_name'] ?? 'N/A'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>No attendance records found for the selected period.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
