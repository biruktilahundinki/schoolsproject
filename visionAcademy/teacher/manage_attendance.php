<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has teacher role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_TEACHER);

// Set page title
$pageTitle = "Manage Attendance";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$selectedClass = $selectedSubject = $selectedDate = $selectedSection = '';
$attendanceData = [];
$students = [];
$subjects = [];
$classes = [];
$sections = [];
$successMessage = '';
$errorMessage = '';

// Get teacher's assigned classes
try {
    $stmt = $pdo->prepare("
        SELECT c.id, c.class_name, c.class_numeric 
        FROM classes c 
        WHERE c.class_teacher_id = ?
        ORDER BY c.class_numeric, c.class_name
    ");
    $stmt->execute([$_SESSION['teacher_id']]);
    $classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
    $errorMessage = "Error loading classes. Please try again.";
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selectedClass = $_POST['class_id'] ?? '';
    $selectedSubject = $_POST['subject_id'] ?? '';
    $selectedDate = $_POST['attendance_date'] ?? date('Y-m-d');
    $selectedSection = $_POST['section_id'] ?? '';
    $attendanceRecords = $_POST['attendance'] ?? [];

    try {
        // Begin transaction
        $pdo->beginTransaction();

        foreach ($attendanceRecords as $studentId => $status) {
            // Check if attendance already exists for this student, subject, and date
            $checkStmt = $pdo->prepare("
                SELECT id FROM attendance 
                WHERE student_id = ? AND subject_id = ? AND date = ? AND class_id = ?
            ");
            $checkStmt->execute([$studentId, $selectedSubject, $selectedDate, $selectedClass]);
            
            if ($checkStmt->rowCount() > 0) {
                // Update existing record
                $updateStmt = $pdo->prepare("
                    UPDATE attendance 
                    SET status = ?, recorded_by = ?, recorded_at = NOW()
                    WHERE student_id = ? AND subject_id = ? AND date = ? AND class_id = ?
                ");
                $updateStmt->execute([
                    $status, 
                    $_SESSION['teacher_id'],
                    $studentId, 
                    $selectedSubject, 
                    $selectedDate,
                    $selectedClass
                ]);
            } else {
                // Insert new record
                $insertStmt = $pdo->prepare("
                    INSERT INTO attendance 
                    (student_id, class_id, subject_id, date, status, recorded_by, recorded_at)
                    VALUES (?, ?, ?, ?, ?, ?, NOW())
                ");
                $insertStmt->execute([
                    $studentId,
                    $selectedClass,
                    $selectedSubject,
                    $selectedDate,
                    $status,
                    $_SESSION['teacher_id']
                ]);
            }
        }

        $pdo->commit();
        $successMessage = "Attendance recorded successfully!";
        
        // Log the activity
        logActivity("record_attendance", "attendance", null, null, [
            'class_id' => $selectedClass,
            'subject_id' => $selectedSubject,
            'date' => $selectedDate,
            'records_count' => count($attendanceRecords)
        ]);

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error saving attendance: " . $e->getMessage());
        $errorMessage = "Error saving attendance. Please try again.";
    }
}

// Get subjects for selected class
if (isset($_GET['class_id']) || isset($_POST['class_id'])) {
    $classId = $_GET['class_id'] ?? $_POST['class_id'] ?? '';
    $selectedClass = $classId;
    
    try {
        $stmt = $pdo->prepare("
            SELECT DISTINCT s.id, s.subject_name, s.subject_code
            FROM class_subjects cs
            JOIN subjects s ON cs.subject_id = s.id
            WHERE cs.class_id = ? AND cs.teacher_id = ?
            ORDER BY s.subject_name
        ");
        $stmt->execute([$classId, $_SESSION['teacher_id']]);
        $subjects = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching subjects: " . $e->getMessage());
        $errorMessage = "Error loading subjects. Please try again.";
    }
}

if (isset($_GET['class_id']) || isset($_POST['class_id'])) {
    $classId = $_GET['class_id'] ?? $_POST['class_id'] ?? '';
    
    try {
        $stmt = $pdo->prepare("
            SELECT id, section_name 
            FROM sections 
            WHERE class_id = ? 
            ORDER BY section_name
        ");
        $stmt->execute([$classId]);
        $sections = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching sections: " . $e->getMessage());
    }
}

// Get students and attendance data when class and subject are selected
if ((isset($_GET['class_id']) && isset($_GET['subject_id']) && isset($_GET['date'])) || 
    (isset($_POST['class_id']) && isset($_POST['subject_id']) && isset($_POST['attendance_date']))) {
    
    $classId = $_GET['class_id'] ?? $_POST['class_id'] ?? '';
    $subjectId = $_GET['subject_id'] ?? $_POST['subject_id'] ?? '';
    $date = $_GET['date'] ?? $_POST['attendance_date'] ?? date('Y-m-d');
    $sectionId = $_GET['section_id'] ?? $_POST['section_id'] ?? '';
    
    $selectedClass = $classId;
    $selectedSubject = $subjectId;
    $selectedDate = $date;
    $selectedSection = $sectionId;

    try {
        $studentQuery = "
            SELECT s.id, s.id as student_id, u.first_name, u.last_name, u.profile_picture
            FROM students s
            JOIN users u ON s.user_id = u.id
            WHERE s.class_id = ?
        ";
        $studentParams = [$classId];
        
        if (!empty($sectionId)) {
            $studentQuery .= " AND s.section_id = ?";
            $studentParams[] = $sectionId;
        }
        
        $studentQuery .= " ORDER BY u.first_name, u.last_name";
        
        $stmt = $pdo->prepare($studentQuery);
        $stmt->execute($studentParams);
        $students = $stmt->fetchAll();

        // Get existing attendance records for the selected date, class, and subject
        $stmt = $pdo->prepare("
            SELECT student_id, status
            FROM attendance
            WHERE class_id = ? AND subject_id = ? AND date = ?
        ");
        $stmt->execute([$classId, $subjectId, $date]);
        $existingAttendance = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        // Prepare attendance data with existing statuses
        foreach ($students as $student) {
            $attendanceData[$student['id']] = $existingAttendance[$student['id']] ?? 'present';
        }

    } catch (PDOException $e) {
        error_log("Error fetching attendance data: " . $e->getMessage());
        $errorMessage = "Error loading attendance data. Please try again.";
    }
}

// Get attendance summary for the selected class and subject
$attendanceSummary = [];
if ($selectedClass && $selectedSubject) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                DATE_FORMAT(date, '%Y-%m') as month,
                COUNT(CASE WHEN status = 'present' THEN 1 END) as present,
                COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent,
                COUNT(CASE WHEN status = 'late' THEN 1 END) as late,
                COUNT(CASE WHEN status = 'excused' THEN 1 END) as excused,
                COUNT(*) as total
            FROM attendance
            WHERE class_id = ? AND subject_id = ?
            GROUP BY DATE_FORMAT(date, '%Y-%m')
            ORDER BY month DESC
            LIMIT 6
        ");
        $stmt->execute([$selectedClass, $selectedSubject]);
        $attendanceSummary = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching attendance summary: " . $e->getMessage());
    }
}

// Attendance status options
$attendanceStatuses = [
    'present' => ['label' => 'Present', 'class' => 'success', 'icon' => 'fa-check'],
    'absent' => ['label' => 'Absent', 'class' => 'danger', 'icon' => 'fa-times'],
    'late' => ['label' => 'Late', 'class' => 'warning', 'icon' => 'fa-clock'],
    'excused' => ['label' => 'Excused', 'class' => 'info', 'icon' => 'fa-user-md']
];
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
        
        .attendance-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .attendance-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }
        
        .student-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .attendance-status-btn {
            width: 100%;
            padding: 8px 12px;
            border: 2px solid transparent;
            border-radius: 6px;
            transition: all 0.3s;
            text-align: center;
            cursor: pointer;
        }
        
        .attendance-status-btn.active {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .status-present { background-color: #d1e7dd; color: #0f5132; border-color: #badbcc; }
        .status-absent { background-color: #f8d7da; color: #842029; border-color: #f5c2c7; }
        .status-late { background-color: #fff3cd; color: #664d03; border-color: #ffecb5; }
        .status-excused { background-color: #cff4fc; color: #055160; border-color: #9eeaf9; }
        
        .status-present.active { background-color: var(--success-color); color: white; }
        .status-absent.active { background-color: var(--danger-color); color: white; }
        .status-late.active { background-color: var(--warning-color); color: black; }
        .status-excused.active { background-color: var(--info-color); color: white; }
        
        .summary-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .summary-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .summary-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            border: none;
            padding: 10px 20px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .student-row {
            transition: background-color 0.3s;
            border-radius: 5px;
        }
        
        .student-row:hover {
            background-color: #f8f9fa;
        }
        
        .attendance-table {
            border-radius: 8px;
            overflow: hidden;
        }
        
        .attendance-table th {
            background-color: #e9ecef;
            font-weight: 600;
        }
        
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .stat-item {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        @media (max-width: 768px) {
            .attendance-status-btn {
                padding: 6px 8px;
                font-size: 0.8rem;
            }
            
            .student-img {
                width: 32px;
                height: 32px;
            }
            
            .quick-stats {
                grid-template-columns: repeat(2, 1fr);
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
                <h2 class="h3 mb-4">Manage Attendance</h2>
            </div>
        </div>

        <!-- Selection Form -->
        <div class="card attendance-card mb-4">
            <div class="attendance-header">
                <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Select Class and Date</h5>
            </div>
            <div class="card-body">
                <?php if ($errorMessage): ?>
                    <div class="alert alert-danger"><?php echo $errorMessage; ?></div>
                <?php endif; ?>
                
                <?php if ($successMessage): ?>
                    <div class="alert alert-success"><?php echo $successMessage; ?></div>
                <?php endif; ?>
                
                <form method="get" action="" class="row g-3">
                    <div class="col-md-3">
                        <label for="class_id" class="form-label">Select Class</label>
                        <select class="form-select" id="class_id" name="class_id" required onchange="this.form.submit()">
                            <option value="">Choose class...</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?php echo $class['id']; ?>" <?php echo $selectedClass == $class['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($class['class_name'] . ' (Grade ' . $class['class_numeric'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <?php if ($selectedClass): ?>
                    <!-- Added section filter dropdown -->
                    <div class="col-md-3">
                        <label for="section_id" class="form-label">Select Section (Optional)</label>
                        <select class="form-select" id="section_id" name="section_id" onchange="this.form.submit()">
                            <option value="">All Sections</option>
                            <?php foreach ($sections as $section): ?>
                                <option value="<?php echo $section['id']; ?>" <?php echo $selectedSection == $section['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($section['section_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="subject_id" class="form-label">Select Subject</label>
                        <select class="form-select" id="subject_id" name="subject_id" required onchange="this.form.submit()">
                            <option value="">Choose subject...</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>" <?php echo $selectedSubject == $subject['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($subject['subject_name'] . ' (' . $subject['subject_code'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="date" class="form-label">Select Date</label>
                        <input type="date" class="form-control" id="date" name="date" 
                               value="<?php echo $selectedDate ?: date('Y-m-d'); ?>" 
                               max="<?php echo date('Y-m-d'); ?>" 
                               onchange="this.form.submit()">
                    </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <?php if ($selectedClass && $selectedSubject && $selectedDate): ?>
        <!-- Attendance Summary -->
        <div class="card attendance-card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Attendance Summary</h5>
            </div>
            <div class="card-body">
                <div class="quick-stats">
                    <div class="stat-item">
                        <div class="summary-number"><?php echo count($students); ?></div>
                        <div class="summary-label">Total Students</div>
                    </div>
                    <?php if (!empty($attendanceData)): ?>
                        <div class="stat-item">
                            <div class="summary-number text-success">
                                <?php echo count(array_filter($attendanceData, function($status) { return $status === 'present'; })); ?>
                            </div>
                            <div class="summary-label">Present</div>
                        </div>
                        <div class="stat-item">
                            <div class="summary-number text-danger">
                                <?php echo count(array_filter($attendanceData, function($status) { return $status === 'absent'; })); ?>
                            </div>
                            <div class="summary-label">Absent</div>
                        </div>
                        <div class="stat-item">
                            <div class="summary-number text-warning">
                                <?php echo count(array_filter($attendanceData, function($status) { return $status === 'late'; })); ?>
                            </div>
                            <div class="summary-label">Late</div>
                        </div>
                        <div class="stat-item">
                            <div class="summary-number text-info">
                                <?php echo count(array_filter($attendanceData, function($status) { return $status === 'excused'; })); ?>
                            </div>
                            <div class="summary-label">Excused</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Attendance Form -->
        <div class="card attendance-card">
            <div class="attendance-header">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    Mark Attendance for <?php echo date('F j, Y', strtotime($selectedDate)); ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="post" action="">
                    <input type="hidden" name="class_id" value="<?php echo $selectedClass; ?>">
                    <input type="hidden" name="subject_id" value="<?php echo $selectedSubject; ?>">
                    <input type="hidden" name="attendance_date" value="<?php echo $selectedDate; ?>">
                    <!-- Added hidden section_id field to preserve section filter on form submission -->
                    <input type="hidden" name="section_id" value="<?php echo $selectedSection; ?>">
                    
                    <div class="table-responsive">
                        <table class="table table-hover attendance-table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Student ID</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <?php $currentStatus = $attendanceData[$student['id']] ?? 'present'; ?>
                                    <tr class="student-row" data-student-id="<?php echo $student['id']; ?>">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo !empty($student['profile_picture']) ? '../' . PROFILE_PIC_PATH . $student['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                                     alt="Student" class="student-img me-3">
                                                <div>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle"><?php echo htmlspecialchars($student['student_id']); ?></td>
                                        <td class="align-middle" id="status-display-<?php echo $student['id']; ?>">
                                            <input type="hidden" name="attendance[<?php echo $student['id']; ?>]" 
                                                   id="status-input-<?php echo $student['id']; ?>" 
                                                   value="<?php echo $currentStatus; ?>">
                                            <span class="badge bg-<?php echo $attendanceStatuses[$currentStatus]['class']; ?>">
                                                <i class="fas <?php echo $attendanceStatuses[$currentStatus]['icon']; ?> me-1"></i>
                                                <?php echo $attendanceStatuses[$currentStatus]['label']; ?>
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <?php foreach ($attendanceStatuses as $status => $info): ?>
                                                    <button type="button" 
                                                            class="btn btn-outline-<?php echo $info['class']; ?> attendance-status-btn <?php echo $status; ?> <?php echo $currentStatus === $status ? 'active' : ''; ?>"
                                                            onclick="setAttendanceStatus(<?php echo $student['id']; ?>, '<?php echo $status; ?>')"
                                                            data-bs-toggle="tooltip" title="<?php echo $info['label']; ?>">
                                                        <i class="fas <?php echo $info['icon']; ?>"></i>
                                                    </button>
                                                <?php endforeach; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i>Save Attendance
                        </button>
                        <button type="button" class="btn btn-outline-secondary ms-2" onclick="markAllPresent()">
                            <i class="fas fa-check-circle me-2"></i>Mark All Present
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Attendance History -->
        <?php if (!empty($attendanceSummary)): ?>
        <div class="card attendance-card mt-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Attendance History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Present</th>
                                <th>Absent</th>
                                <th>Late</th>
                                <th>Excused</th>
                                <th>Total</th>
                                <th>Attendance Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendanceSummary as $summary): ?>
                                <?php
                                $attendanceRate = $summary['total'] > 0 ? 
                                    round(($summary['present'] + $summary['excused']) / $summary['total'] * 100, 1) : 0;
                                $rateClass = $attendanceRate >= 90 ? 'text-success' : 
                                            ($attendanceRate >= 75 ? 'text-warning' : 'text-danger');
                                ?>
                                <tr>
                                    <td><?php echo date('F Y', strtotime($summary['month'] . '-01')); ?></td>
                                    <td class="text-success"><?php echo $summary['present']; ?></td>
                                    <td class="text-danger"><?php echo $summary['absent']; ?></td>
                                    <td class="text-warning"><?php echo $summary['late']; ?></td>
                                    <td class="text-info"><?php echo $summary['excused']; ?></td>
                                    <td><?php echo $summary['total']; ?></td>
                                    <td class="fw-bold <?php echo $rateClass; ?>"><?php echo $attendanceRate; ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php elseif ($selectedClass && empty($students)): ?>
        <!-- No Students Message -->
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>
            No students found in the selected class<?php echo !empty($selectedSection) ? ' and section' : ''; ?>. Please contact administration.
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
        // Status information for reference
        const statusInfo = {
            'present': { class: 'success', icon: 'fa-check', label: 'Present' },
            'absent': { class: 'danger', icon: 'fa-times', label: 'Absent' },
            'late': { class: 'warning', icon: 'fa-clock', label: 'Late' },
            'excused': { class: 'info', icon: 'fa-user-md', label: 'Excused' }
        };
        
        function setAttendanceStatus(studentId, status) {
            // Update the hidden input value
            document.getElementById('status-input-' + studentId).value = status;
            
            // Update the visual status display
            const statusDisplay = document.getElementById('status-display-' + studentId);
            statusDisplay.innerHTML = `
                <input type="hidden" name="attendance[${studentId}]" id="status-input-${studentId}" value="${status}">
                <span class="badge bg-${statusInfo[status].class}">
                    <i class="fas ${statusInfo[status].icon} me-1"></i>
                    ${statusInfo[status].label}
                </span>
            `;
            
            // Update button states for this student
            const row = document.querySelector(`tr[data-student-id="${studentId}"]`);
            const buttons = row.querySelectorAll('.attendance-status-btn');
            
            buttons.forEach(btn => {
                btn.classList.remove('active');
                if (btn.classList.contains(status)) {
                    btn.classList.add('active');
                }
            });
            
            // Update summary counts
            updateSummaryCounts();
        }
        
        function markAllPresent() {
            if (confirm('Mark all students as present?')) {
                // Update all hidden inputs
                const statusInputs = document.querySelectorAll('input[name^="attendance["]');
                statusInputs.forEach(input => {
                    input.value = 'present';
                });
                
                // Update all visual status displays
                const students = document.querySelectorAll('.student-row');
                students.forEach(row => {
                    const studentId = row.getAttribute('data-student-id');
                    const statusDisplay = document.getElementById('status-display-' + studentId);
                    
                    statusDisplay.innerHTML = `
                        <input type="hidden" name="attendance[${studentId}]" id="status-input-${studentId}" value="present">
                        <span class="badge bg-success">
                            <i class="fas fa-check me-1"></i>
                            Present
                        </span>
                    `;
                    
                    // Update all buttons for this student
                    const buttons = row.querySelectorAll('.attendance-status-btn');
                    buttons.forEach(btn => {
                        btn.classList.remove('active');
                        if (btn.classList.contains('present')) {
                            btn.classList.add('active');
                        }
                    });
                });
                
                updateSummaryCounts();
            }
        }
        
        function updateSummaryCounts() {
            // Get all status values
            const statusInputs = document.querySelectorAll('input[name^="attendance["]');
            const statusCounts = {
                present: 0,
                absent: 0,
                late: 0,
                excused: 0
            };
            
            statusInputs.forEach(input => {
                statusCounts[input.value]++;
            });
            
            // Update the summary display if it exists
            const summaryPresent = document.querySelector('.stat-item:nth-child(2) .summary-number');
            const summaryAbsent = document.querySelector('.stat-item:nth-child(3) .summary-number');
            const summaryLate = document.querySelector('.stat-item:nth-child(4) .summary-number');
            const summaryExcused = document.querySelector('.stat-item:nth-child(5) .summary-number');
            
            if (summaryPresent) summaryPresent.textContent = statusCounts.present;
            if (summaryAbsent) summaryAbsent.textContent = statusCounts.absent;
            if (summaryLate) summaryLate.textContent = statusCounts.late;
            if (summaryExcused) summaryExcused.textContent = statusCounts.excused;
        }
        
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>
