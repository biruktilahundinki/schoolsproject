<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_DIRECTOR);

$pageTitle = "View Schedules";

$database = new Database();
$pdo = $database->getConnection();

$classes = [];
$sections = [];
$schedules = [];
$message = '';
$messageType = '';

// Get all classes
try {
    $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric");
    $classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error: " . $e->getMessage());
}

$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;
$section_id = isset($_GET['section_id']) ? intval($_GET['section_id']) : 0;

if ($class_id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT id, section_name, room_number FROM sections WHERE class_id = ? ORDER BY section_name");
        $stmt->execute([$class_id]);
        $sections = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
    }
    
    // Get schedules for specific section
    if ($section_id > 0) {
        try {
            $query = "
                SELECT cs.*, s.subject_name, s.subject_code, 
                       u.first_name, u.last_name, t.teacher_id,
                       c.class_name, sec.section_name
                FROM class_schedules cs
                JOIN subjects s ON cs.subject_id = s.id
                JOIN teachers t ON cs.teacher_id = t.id
                JOIN users u ON t.user_id = u.id
                JOIN classes c ON cs.class_id = c.id
                LEFT JOIN sections sec ON cs.section_id = sec.id
                WHERE cs.class_id = ? AND cs.section_id = ?
                ORDER BY FIELD(cs.day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'), cs.period_number
            ";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute([$class_id, $section_id]);
            $schedules = $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error: " . $e->getMessage());
        }
    }
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['schedule_id'])) {
    try {
        $schedule_id = intval($_GET['schedule_id']);
        $stmt = $pdo->prepare("DELETE FROM class_schedules WHERE id = ?");
        $stmt->execute([$schedule_id]);
        
        $message = "Schedule deleted successfully!";
        $messageType = "success";
        
        logActivity("delete_schedule", "class_schedules", $schedule_id, null, []);
        
        // Reload schedules
        if ($class_id > 0 && $section_id > 0) {
            $query = "
                SELECT cs.*, s.subject_name, s.subject_code, u.first_name, u.last_name, t.teacher_id, c.class_name, sec.section_name
                FROM class_schedules cs
                JOIN subjects s ON cs.subject_id = s.id
                JOIN teachers t ON cs.teacher_id = t.id
                JOIN users u ON t.user_id = u.id
                JOIN classes c ON cs.class_id = c.id
                LEFT JOIN sections sec ON cs.section_id = sec.id
                WHERE cs.class_id = ? AND cs.section_id = ?
                ORDER BY FIELD(cs.day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'), cs.period_number
            ";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute([$class_id, $section_id]);
            $schedules = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
        $messageType = "danger";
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
        .schedule-table th { background-color: #f8f9fa; font-weight: 600; text-align: center; }
        .period-header { background-color: #e9ecef; font-weight: 600; text-align: center; }
        .day-header { background-color: #0d6efd; color: white; text-align: center; }
        .schedule-cell { min-height: 100px; padding: 8px; border: 1px solid #dee2e6; position: relative; }
        .schedule-cell:hover .action-buttons { opacity: 1; }
        .action-buttons { opacity: 0; transition: opacity 0.3s; position: absolute; top: 5px; right: 5px; }
        .subject-info { font-weight: 600; margin-bottom: 2px; }
        .teacher-info { font-size: 0.8rem; color: #6c757d; }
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
                        <li class="breadcrumb-item active">View Schedules</li>
                    </ol>
                </nav>
                <h2 class="h3">View Class Schedules</h2>
            </div>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="schedule-container">
            <div class="schedule-header">
                <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Schedule Viewer</h4>
            </div>

            <div class="p-4">
                <div class="selection-card">
                    <h5 class="mb-3">Select Grade and Section</h5>
                    <form method="GET" class="row g-3">
                        <div class="col-md-5">
                            <label for="class_id" class="form-label">Grade Level</label>
                            <select class="form-select" id="class_id" name="class_id" required onchange="this.form.submit()">
                                <option value="">Select Grade</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" <?php echo $class_id == $class['id'] ? 'selected' : ''; ?>>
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
                                    <option value="<?php echo $section['id']; ?>" <?php echo $section_id == $section['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($section['section_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                </div>

                <?php if (!empty($class_id) && !empty($section_id)): ?>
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
                                        <td class="period-header" style="font-size: 0.8rem;">
                                            <?php
                                            echo $default_times[$period]['start'] . ' - ' . $default_times[$period]['end'];
                                            ?>
                                        </td>
                                        <?php foreach ($days_of_week as $day): ?>
                                            <td class="schedule-cell">
                                                <?php
                                                $found = null;
                                                foreach ($schedules as $s) {
                                                    if ($s['day_of_week'] === $day && $s['period_number'] == $period) {
                                                        $found = $s;
                                                        break;
                                                    }
                                                }
                                                ?>
                                                <?php if ($found): ?>
                                                    <div class="subject-info"><?php echo htmlspecialchars($found['subject_name']); ?></div>
                                                    <div class="teacher-info"><i class="fas fa-user me-1"></i><?php echo htmlspecialchars($found['first_name'] . ' ' . $found['last_name']); ?></div>
                                                    <div style="font-size: 0.75rem; color: #6c757d;">
                                                        <i class="fas fa-door-open me-1"></i><?php echo htmlspecialchars($found['room_number'] ?? 'TBA'); ?>
                                                    </div>
                                                    <div class="action-buttons">
                                                        <a href="?class_id=<?php echo $class_id; ?>&section_id=<?php echo $section_id; ?>&action=delete&schedule_id=<?php echo $found['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this schedule?')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                <?php else: ?>
                                                    <div style="text-align: center; color: #6c757d; height: 100%; display: flex; align-items: center; justify-content: center;">Free</div>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <a href="add_schedule.php?class_id=<?php echo $class_id; ?>&section_id=<?php echo $section_id; ?>" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i> Edit Schedule
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            <i class="fas fa-print me-2"></i> Print
                        </button>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-calendar-alt fa-4x mb-3"></i>
                        <h5>Select Grade and Section</h5>
                        <p>Choose both a grade level and section to view its schedule.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
