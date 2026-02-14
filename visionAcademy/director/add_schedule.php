<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR]);

$pageTitle = "Add Schedule";

$database = new Database();
$pdo = $database->getConnection();

$classes = [];
$sections = [];
$subjects = [];
$teachers = [];
$schedules = [];
$message = '';
$messageType = '';

try {
    $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric");
    $classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
}

// Get all subjects
try {
    $stmt = $pdo->query("SELECT id, subject_name, subject_code FROM subjects ORDER BY subject_name");
    $subjects = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching subjects: " . $e->getMessage());
}

// Get all teachers
try {
    $stmt = $pdo->query("
        SELECT t.id, u.first_name, u.last_name, t.id as teacher_id 
        FROM teachers t 
        JOIN users u ON t.user_id = u.id 
        WHERE u.status = 'active'
        ORDER BY u.first_name, u.last_name
    ");
    $teachers = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching teachers: " . $e->getMessage());
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['schedule_id'])) {
    try {
        $schedule_id = intval($_GET['schedule_id']);
        $stmt = $pdo->prepare("DELETE FROM class_schedules WHERE id = ?");
        $stmt->execute([$schedule_id]);
        
        $message = "Schedule deleted successfully!";
        $messageType = "success";
        
        if (isset($_GET['class_id'])) {
            $class_id = intval($_GET['class_id']);
            try {
                $schedStmt = $pdo->prepare("
                    SELECT cs.*, s.subject_name, s.subject_code, u.first_name, u.last_name,
                           c.class_name, sec.section_name
                    FROM class_schedules cs
                    JOIN subjects s ON cs.subject_id = s.id
                    JOIN teachers t ON cs.teacher_id = t.id
                    JOIN users u ON t.user_id = u.id
                    JOIN classes c ON cs.class_id = c.id
                    LEFT JOIN sections sec ON cs.section_id = sec.id
                    WHERE cs.class_id = ?
                    ORDER BY FIELD(cs.day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'), cs.period_number
                ");
                $schedStmt->execute([$class_id]);
                $schedules = $schedStmt->fetchAll();
            } catch (PDOException $e) {
                error_log("Error fetching schedules: " . $e->getMessage());
            }
        }
    } catch (PDOException $e) {
        $message = "Error deleting schedule: " . $e->getMessage();
        $messageType = "danger";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_individual') {
    $class_id = intval($_POST['class_id'] ?? 0);
    $section_id = intval($_POST['section_id'] ?? 0);
    $day_of_week = trim($_POST['day_of_week'] ?? '');
    $period_number = intval($_POST['period_number'] ?? 0);
    $subject_id = intval($_POST['subject_id'] ?? 0);
    $teacher_id = intval($_POST['teacher_id'] ?? 0);
    $start_time = trim($_POST['start_time'] ?? '');
    $end_time = trim($_POST['end_time'] ?? '');
    $room_number = trim($_POST['room_number'] ?? '');

    // Validation
    if ($class_id <= 0 || $section_id <= 0 || $day_of_week === '' || $period_number <= 0 || $subject_id <= 0 || $teacher_id <= 0) {
        $message = "All fields are required!";
        $messageType = "warning";
    } else {
        try {
            // Check for conflict with this teacher at this time
            $checkStmt = $pdo->prepare("
                SELECT cs.id, cs.class_id, cs.section_id, sec.section_name, c.class_name
                FROM class_schedules cs
                JOIN sections sec ON cs.section_id = sec.id
                JOIN classes c ON cs.class_id = c.id
                WHERE cs.teacher_id = ? 
                AND cs.day_of_week = ? 
                AND (
                    (cs.start_time < ? AND cs.end_time > ?) OR
                    (cs.start_time < ? AND cs.end_time > ?) OR
                    (cs.start_time >= ? AND cs.end_time <= ?)
                )
                AND cs.id != ?
            ");
            $checkStmt->execute([$teacher_id, $day_of_week, $end_time, $start_time, $end_time, $start_time, $start_time, $end_time, 0]);
            $conflict = $checkStmt->fetch();

            if ($conflict) {
                $message = "Teacher conflict! This teacher is already scheduled for {$conflict['class_name']} {$conflict['section_name']} at this time.";
                $messageType = "warning";
            } else {
                // Check if schedule already exists for this class/section
                $existStmt = $pdo->prepare("
                    SELECT id FROM class_schedules 
                    WHERE class_id = ? AND section_id = ? AND day_of_week = ? AND period_number = ?
                    LIMIT 1
                ");
                $existStmt->execute([$class_id, $section_id, $day_of_week, $period_number]);

                if ($existStmt->rowCount() > 0) {
                    // Update existing
                    $updateStmt = $pdo->prepare("
                        UPDATE class_schedules 
                        SET subject_id = ?, teacher_id = ?, start_time = ?, end_time = ?, room_number = ?
                        WHERE class_id = ? AND section_id = ? AND day_of_week = ? AND period_number = ?
                    ");
                    $updateStmt->execute([$subject_id, $teacher_id, $start_time, $end_time, $room_number, $class_id, $section_id, $day_of_week, $period_number]);
                    $message = "Schedule updated successfully!";
                } else {
                    // Insert new
                    $insertStmt = $pdo->prepare("
                        INSERT INTO class_schedules 
                        (class_id, section_id, day_of_week, period_number, subject_id, teacher_id, start_time, end_time, room_number, created_by)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $insertStmt->execute([$class_id, $section_id, $day_of_week, $period_number, $subject_id, $teacher_id, $start_time, $end_time, $room_number, $_SESSION['user_id']]);
                    $message = "Schedule added successfully!";
                }
                
                $messageType = "success";
                logActivity("add_schedule", "class_schedules", null, null, ['class_id' => $class_id, 'section_id' => $section_id]);
            }
        } catch (PDOException $e) {
            error_log("Error: " . $e->getMessage());
            $message = "Error: " . $e->getMessage();
            $messageType = "danger";
        }
    }
}

// Handle edit schedule
$edit_schedule = null;
if (isset($_POST['action']) && $_POST['action'] === 'edit_schedule') {
    $schedule_id = intval($_POST['schedule_id'] ?? 0);
    $subject_id = intval($_POST['subject_id'] ?? 0);
    $teacher_id = intval($_POST['teacher_id'] ?? 0);
    $start_time = trim($_POST['start_time'] ?? '');
    $end_time = trim($_POST['end_time'] ?? '');
    $room_number = trim($_POST['room_number'] ?? '');

    // Validation
    if ($schedule_id <= 0 || $subject_id <= 0 || $teacher_id <= 0) {
        $message = "All fields are required!";
        $messageType = "warning";
    } else {
        try {
            $currentStmt = $pdo->prepare("SELECT day_of_week FROM class_schedules WHERE id = ? LIMIT 1");
            $currentStmt->execute([$schedule_id]);
            $currentSchedule = $currentStmt->fetch();
            
            if ($currentSchedule) {
                $checkStmt = $pdo->prepare("
                    SELECT cs.id, cs.class_id, cs.section_id, sec.section_name, c.class_name
                    FROM class_schedules cs
                    JOIN sections sec ON cs.section_id = sec.id
                    JOIN classes c ON cs.class_id = c.id
                    WHERE cs.teacher_id = ? 
                    AND cs.day_of_week = ? 
                    AND (
                        (cs.start_time < ? AND cs.end_time > ?) OR
                        (cs.start_time < ? AND cs.end_time > ?) OR
                        (cs.start_time >= ? AND cs.end_time <= ?)
                    )
                    AND cs.id != ?
                ");
                $checkStmt->execute([$teacher_id, $currentSchedule['day_of_week'], $end_time, $start_time, $end_time, $start_time, $start_time, $end_time, $schedule_id]);
                $conflict = $checkStmt->fetch();
                
                if ($conflict) {
                    $message = "Teacher conflict! This teacher is already scheduled for {$conflict['class_name']} {$conflict['section_name']} at this time.";
                    $messageType = "warning";
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE class_schedules 
                        SET subject_id = ?, teacher_id = ?, start_time = ?, end_time = ?, room_number = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$subject_id, $teacher_id, $start_time, $end_time, $room_number, $schedule_id]);
                    
                    $message = "Schedule updated successfully!";
                    $messageType = "success";
                }
            }
            
            // Refresh schedules
            if (isset($_GET['class_id'])) {
                $class_id = intval($_GET['class_id']);
                try {
                    $schedStmt = $pdo->prepare("
                        SELECT cs.*, s.subject_name, s.subject_code, u.first_name, u.last_name,
                               c.class_name, sec.section_name
                        FROM class_schedules cs
                        JOIN subjects s ON cs.subject_id = s.id
                        JOIN teachers t ON cs.teacher_id = t.id
                        JOIN users u ON t.user_id = u.id
                        JOIN classes c ON cs.class_id = c.id
                        LEFT JOIN sections sec ON cs.section_id = sec.id
                        WHERE cs.class_id = ?
                        ORDER BY FIELD(cs.day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'), cs.period_number
                    ");
                    $schedStmt->execute([$class_id]);
                    $schedules = $schedStmt->fetchAll();
                } catch (PDOException $e) {
                    error_log("Error fetching schedules: " . $e->getMessage());
                }
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
            $messageType = "danger";
        }
    }
}

$selected_class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : null;
if ($selected_class_id && $selected_class_id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT id, section_name, room_number FROM sections WHERE class_id = ? ORDER BY section_name");
        $stmt->execute([$selected_class_id]);
        $sections = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching sections: " . $e->getMessage());
    }
}

// Get existing schedules for selected class/section
$selected_section_id = isset($_GET['section_id']) ? intval($_GET['section_id']) : null;
if ($selected_class_id && $selected_class_id > 0 && $selected_section_id && $selected_section_id > 0) {
    try {
        $query = "
            SELECT cs.*, s.subject_name, s.subject_code, 
                   u.first_name, u.last_name, t.id as teacher_id
            FROM class_schedules cs
            JOIN subjects s ON cs.subject_id = s.id
            JOIN teachers t ON cs.teacher_id = t.id
            JOIN users u ON t.user_id = u.id
            WHERE cs.class_id = ? AND cs.section_id = ?
            ORDER BY FIELD(cs.day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'), cs.period_number
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute([$selected_class_id, $selected_section_id]);
        $schedules = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching schedules: " . $e->getMessage());
    }
}

$days_of_week = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
$periods = range(1, 8);

$default_times = [
    1 => ['start' => '08:00', 'end' => '08:45'],
    2 => ['start' => '08:45', 'end' => '09:30'],
    3 => ['start' => '09:30', 'end' => '10:15'],
    4 => ['start' => '10:15', 'end' => '11:00'],
    5 => ['start' => '11:00', 'end' => '11:45'],
    6 => ['start' => '11:45', 'end' => '12:30'],
    7 => ['start' => '13:30', 'end' => '14:15'],
    8 => ['start' => '14:15', 'end' => '15:00']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' | ' . APP_NAME; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .schedule-container { background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); overflow: hidden; }
        .schedule-header { background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%); color: white; padding: 20px; }
        .schedule-table { margin-bottom: 0; }
        .schedule-table th { background-color: #f8f9fa; font-weight: 600; text-align: center; vertical-align: middle; }
        .period-header { background-color: #e9ecef; font-weight: 600; text-align: center; }
        .day-header { background-color: #0d6efd; color: white; text-align: center; font-weight: 600; }
        .schedule-cell { min-height: 100px; padding: 8px; border: 1px solid #dee2e6; }
        .form-card { background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; border: 1px solid #dee2e6; }
        .selection-card { background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Add Schedule</li>
                    </ol>
                </nav>
                <h2 class="h3">Manage Class Schedules</h2>
            </div>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="schedule-container">
            <div class="schedule-header">
                <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Schedule Management</h4>
            </div>

            <div class="p-4">
                <!-- Class and Section Selection -->
                <div class="selection-card">
                    <h5 class="mb-3">Select Grade and Section</h5>
                    <form method="GET" action="" class="row g-3">
                        <div class="col-md-5">
                            <label for="class_id" class="form-label">Grade Level</label>
                            <select class="form-select" id="class_id" name="class_id" required onchange="this.form.submit()">
                                <option value="">Select Grade</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" <?php echo (isset($_GET['class_id']) && $_GET['class_id'] == $class['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label for="section_id" class="form-label">Section</label>
                            <select class="form-select" id="section_id" name="section_id" required onchange="this.form.submit()">
                                <option value="">Select Section</option>
                                <?php foreach ($sections as $section): ?>
                                    <option value="<?php echo $section['id']; ?>" <?php echo (isset($_GET['section_id']) && $_GET['section_id'] == $section['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($section['section_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                </div>

                <?php if ($selected_class_id && $selected_class_id > 0 && $selected_section_id && $selected_section_id > 0): ?>
                    <?php
                    $selected_class = null;
                    $selected_section = null;
                    foreach ($classes as $class) {
                        if ($class['id'] == $selected_class_id) {
                            $selected_class = $class;
                            break;
                        }
                    }
                    foreach ($sections as $section) {
                        if ($section['id'] == $selected_section_id) {
                            $selected_section = $section;
                            break;
                        }
                    }
                    
                    if (!$selected_class || !$selected_section) {
                        echo '<div class="alert alert-warning">Please select both a valid grade level and section.</div>';
                    } else {
                    ?>

                    <!-- Add Individual Schedule Form -->
                    <div class="form-card">
                        <h5 class="mb-3"><i class="fas fa-plus me-2"></i>Add Schedule Entry</h5>
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="add_individual">
                            <input type="hidden" name="class_id" value="<?php echo $selected_class_id; ?>">
                            <input type="hidden" name="section_id" value="<?php echo $selected_section_id; ?>">
                            
                            <div class="row g-3">
                                <div class="col-md-2">
                                    <label for="day_of_week" class="form-label">Day</label>
                                    <select class="form-select" id="day_of_week" name="day_of_week" required>
                                        <option value="">Select Day</option>
                                        <?php foreach ($days_of_week as $day): ?>
                                            <option value="<?php echo $day; ?>"><?php echo ucfirst($day); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="period_number" class="form-label">Period</label>
                                    <select class="form-select" id="period_number" name="period_number" required onchange="updateTimes()">
                                        <option value="">Select Period</option>
                                        <?php foreach ($periods as $p): ?>
                                            <option value="<?php echo $p; ?>"><?php echo $p; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="subject_id" class="form-label">Subject</label>
                                    <select class="form-select" id="subject_id" name="subject_id" required>
                                        <option value="">Select Subject</option>
                                        <?php foreach ($subjects as $s): ?>
                                            <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['subject_code'] . ' - ' . $s['subject_name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="teacher_id" class="form-label">Teacher</label>
                                    <select class="form-select" id="teacher_id" name="teacher_id" required>
                                        <option value="">Select Teacher</option>
                                        <?php foreach ($teachers as $t): ?>
                                            <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['first_name'] . ' ' . $t['last_name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mt-2">
                                <div class="col-md-2">
                                    <label for="start_time" class="form-label">Start Time</label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" required>
                                </div>
                                <div class="col-md-2">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" required>
                                </div>
                                <div class="col-md-2">
                                    <label for="room_number" class="form-label">Room</label>
                                    <input type="text" class="form-control" id="room_number" name="room_number">
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-save me-2"></i> Save Schedule
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Bulk View Table -->
                    <div class="form-card">
                        <h5 class="mb-3"><i class="fas fa-table me-2"></i>Schedule Table - <?php echo htmlspecialchars($selected_class['class_name']) . ' - ' . htmlspecialchars($selected_section['section_name']); ?></h5>
                        <div class="table-responsive">
                            <table class="table table-bordered schedule-table">
                                <thead>
                                    <tr>
                                        <th class="period-header">Period</th>
                                        <th class="period-header">Time</th>
                                        <?php foreach ($days_of_week as $day): ?>
                                            <th class="day-header"><?php echo ucfirst($day); ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($periods as $period): ?>
                                        <tr>
                                            <td class="period-header"><?php echo $period; ?></td>
                                            <td class="period-header"><?php echo $default_times[$period]['start'] . ' - ' . $default_times[$period]['end']; ?></td>
                                            
                                            <?php foreach ($days_of_week as $day): ?>
                                                <?php
                                                $existing = null;
                                                foreach ($schedules as $s) {
                                                    if ($s['day_of_week'] === $day && $s['period_number'] == $period) {
                                                        $existing = $s;
                                                        break;
                                                    }
                                                }
                                                ?>
                                                <td class="schedule-cell">
                                                    <?php if ($existing): ?>
                                                        <div><strong><?php echo htmlspecialchars($existing['subject_code']); ?></strong></div>
                                                        <small><?php echo htmlspecialchars($existing['first_name'] . ' ' . $existing['last_name']); ?></small><br>
                                                        <small class="text-muted"><?php echo htmlspecialchars($existing['start_time'] . ' - ' . $existing['end_time']); ?></small><br>
                                                        <?php if (!empty($existing['room_number'])): ?>
                                                            <small class="text-muted">Room: <?php echo htmlspecialchars($existing['room_number']); ?></small>
                                                        <?php endif; ?>
                                                        <div class="mt-2 d-flex gap-2">
                                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editScheduleModal" 
                                                                onclick="populateEditForm(<?php echo htmlspecialchars(json_encode($existing)); ?>)">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <a href="?class_id=<?php echo $selected_class['id']; ?>&section_id=<?php echo $selected_section['id']; ?>&action=delete&schedule_id=<?php echo $existing['id']; ?>" 
                                                               class="btn btn-sm btn-danger" onclick="return confirm('Delete this schedule?')">
                                                                <i class="fas fa-trash"></i>
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php } ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        const defaultTimes = {
            1: { start: '08:00', end: '08:45' },
            2: { start: '08:45', end: '09:30' },
            3: { start: '09:30', end: '10:15' },
            4: { start: '10:15', end: '11:00' },
            5: { start: '11:00', end: '11:45' },
            6: { start: '11:45', end: '12:30' },
            7: { start: '13:30', end: '14:15' },
            8: { start: '14:15', end: '15:00' }
        };

        function updateTimes() {
            const period = document.getElementById('period_number').value;
            if (period && defaultTimes[period]) {
                document.getElementById('start_time').value = defaultTimes[period].start;
                document.getElementById('end_time').value = defaultTimes[period].end;
            }
        }

        function populateEditForm(schedule) {
            document.getElementById('edit_schedule_id').value = schedule.id;
            document.getElementById('edit_subject_id').value = schedule.subject_id;
            document.getElementById('edit_teacher_id').value = schedule.teacher_id;
            document.getElementById('edit_start_time').value = schedule.start_time;
            document.getElementById('edit_end_time').value = schedule.end_time;
            document.getElementById('edit_room_number').value = schedule.room_number || '';
        }
    </script>

    <!-- Edit Schedule Modal -->
    <div class="modal fade" id="editScheduleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit_schedule">
                        <input type="hidden" name="schedule_id" id="edit_schedule_id">
                        
                        <div class="mb-3">
                            <label for="edit_subject_id" class="form-label">Subject</label>
                            <select class="form-select" id="edit_subject_id" name="subject_id" required>
                                <option value="">Select Subject</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject['id']; ?>">
                                        <?php echo htmlspecialchars($subject['subject_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_teacher_id" class="form-label">Teacher</label>
                            <select class="form-select" id="edit_teacher_id" name="teacher_id" required>
                                <option value="">Select Teacher</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>">
                                        <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_start_time" class="form-label">Start Time</label>
                                    <input type="time" class="form-control" id="edit_start_time" name="start_time">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_end_time" class="form-label">End Time</label>
                                    <input type="time" class="form-control" id="edit_end_time" name="end_time">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_room_number" class="form-label">Room Number</label>
                            <input type="text" class="form-control" id="edit_room_number" name="room_number">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
