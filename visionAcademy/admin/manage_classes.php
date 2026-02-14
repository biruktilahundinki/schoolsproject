<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR]);

// Set page title
$pageTitle = "Manage Classes";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Handle form actions
$action = $_POST['action'] ?? '';
$class_id = $_POST['class_id'] ?? $_GET['id'] ?? '';
$message = '';
$message_type = '';

// Add/Edit class
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($action === 'add' || $action === 'edit')) {
    $class_name = sanitizeInput($_POST['class_name']);
    $class_numeric = sanitizeInput($_POST['class_numeric']);
    $class_teacher_id = !empty($_POST['class_teacher_id']) ? sanitizeInput($_POST['class_teacher_id']) : null;
    $academic_year = sanitizeInput($_POST['academic_year']);

    // Validate input
    if (empty($class_name) || empty($class_numeric) || empty($academic_year)) {
        $message = "Please fill in all required fields.";
        $message_type = "danger";
    } else {
        try {
            if ($action === 'add') {
                // Add new class
                $stmt = $pdo->prepare("INSERT INTO classes (class_name, class_numeric, class_teacher_id, academic_year) VALUES (?, ?, ?, ?)");
                $stmt->execute([$class_name, $class_numeric, $class_teacher_id, $academic_year]);
                
                logActivity('add_class', 'classes', $pdo->lastInsertId(), null, [
                    'class_name' => $class_name,
                    'class_numeric' => $class_numeric,
                    'academic_year' => $academic_year
                ]);
                
                $message = "Class added successfully.";
                $message_type = "success";
            } else {
                // Update existing class
                $stmt = $pdo->prepare("UPDATE classes SET class_name = ?, class_numeric = ?, class_teacher_id = ?, academic_year = ? WHERE id = ?");
                $stmt->execute([$class_name, $class_numeric, $class_teacher_id, $academic_year, $class_id]);
                
                logActivity('update_class', 'classes', $class_id, null, [
                    'class_name' => $class_name,
                    'class_numeric' => $class_numeric,
                    'academic_year' => $academic_year
                ]);
                
                $message = "Class updated successfully.";
                $message_type = "success";
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "A class with this name or numeric value already exists for this academic year.";
            } else {
                $message = "Error saving class: " . $e->getMessage();
            }
            $message_type = "danger";
        }
    }
}

// Delete class
if ($action === 'delete' && !empty($class_id)) {
    try {
        // Check if class has students
        $stmt = $pdo->prepare("SELECT COUNT(*) as student_count FROM students WHERE class_id = ?");
        $stmt->execute([$class_id]);
        $result = $stmt->fetch();
        
        if ($result['student_count'] > 0) {
            $message = "Cannot delete class. There are students assigned to this class.";
            $message_type = "danger";
        } else {
            // Delete class
            $stmt = $pdo->prepare("DELETE FROM classes WHERE id = ?");
            $stmt->execute([$class_id]);
            
            logActivity('delete_class', 'classes', $class_id, null, null);
            $message = "Class deleted successfully.";
            $message_type = "success";
        }
    } catch (PDOException $e) {
        $message = "Error deleting class: " . $e->getMessage();
        $message_type = "danger";
    }
}

// Get class for editing
$edit_class = null;
if (!empty($class_id) && $action === 'edit') {
    try {
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE id = ?");
        $stmt->execute([$class_id]);
        $edit_class = $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching class: " . $e->getMessage());
    }
}

// Get all classes with teacher information
$classes = [];
try {
    $query = "
        SELECT c.*, u.first_name, u.last_name, 
               (SELECT COUNT(*) FROM students WHERE class_id = c.id) as student_count,
               (SELECT COUNT(*) FROM sections WHERE class_id = c.id) as section_count
        FROM classes c 
        LEFT JOIN teachers t ON c.class_teacher_id = t.id 
        LEFT JOIN users u ON t.user_id = u.id 
        ORDER BY c.class_numeric, c.academic_year DESC
    ";
    $stmt = $pdo->query($query);
    $classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
}

// Get teachers for dropdown
$teachers = [];
try {
    $stmt = $pdo->query("
        SELECT t.id, u.first_name, u.last_name 
        FROM teachers t 
        JOIN users u ON t.user_id = u.id 
        WHERE u.status = 'active' 
        ORDER BY u.first_name, u.last_name
    ");
    $teachers = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching teachers: " . $e->getMessage());
}

// Get current academic year
$current_year = date('Y');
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
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- Custom Styles -->
    <style>
        .class-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .class-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .class-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .class-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stats-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: #0d6efd;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        
        .form-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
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
                    <h2 class="h3 mb-0">Manage Classes</h2>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($message)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Add/Edit Class Form -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card form-card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">
                            <i class="fas <?php echo $edit_class ? 'fa-edit' : 'fa-plus'; ?> me-2"></i>
                            <?php echo $edit_class ? 'Edit Class' : 'Add New Class'; ?>
                        </h4>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="<?php echo $edit_class ? 'edit' : 'add'; ?>">
                            <?php if ($edit_class): ?>
                                <input type="hidden" name="class_id" value="<?php echo $edit_class['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="class_name" class="form-label">Class Name *</label>
                                    <input type="text" class="form-control" id="class_name" name="class_name" 
                                           value="<?php echo $edit_class['class_name'] ?? ''; ?>" required>
                                </div>
                                
                                <div class="col-md-2">
                                    <label for="class_numeric" class="form-label">Class Numeric *</label>
                                    <input type="number" class="form-control" id="class_numeric" name="class_numeric" 
                                           min="1" max="12" value="<?php echo $edit_class['class_numeric'] ?? ''; ?>" required>
                                    <div class="form-text">Grade level (1-12)</div>
                                </div>
                                
                                <div class="col-md-3">
                                    <label for="academic_year" class="form-label">Academic Year *</label>
                                    <input type="number" class="form-control" id="academic_year" name="academic_year" 
                                           min="2000" max="2030" value="<?php echo $edit_class['academic_year'] ?? $current_year; ?>" required>
                                </div>
                                
                                <div class="col-md-3">
                                    <label for="class_teacher_id" class="form-label">Class Teacher</label>
                                    <select class="form-select" id="class_teacher_id" name="class_teacher_id">
                                        <option value="">Select Class Teacher</option>
                                        <?php foreach ($teachers as $teacher): ?>
                                            <option value="<?php echo $teacher['id']; ?>"
                                                <?php echo ($edit_class && $edit_class['class_teacher_id'] == $teacher['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i>
                                        <?php echo $edit_class ? 'Update Class' : 'Add Class'; ?>
                                    </button>
                                    
                                    <?php if ($edit_class): ?>
                                        <a href="manage_classes.php" class="btn btn-secondary">
                                            <i class="fas fa-times me-1"></i> Cancel
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Classes Statistics -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="stats-number"><?php echo count($classes); ?></div>
                        <div class="stats-label">Total Classes</div>
                    </div>
                </div>
            </div>
            
            <?php
            // Calculate total students
            $total_students = 0;
            foreach ($classes as $class) {
                $total_students += $class['student_count'];
            }
            ?>
            
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="stats-number"><?php echo $total_students; ?></div>
                        <div class="stats-label">Total Students</div>
                    </div>
                </div>
            </div>
            
            <?php
            // Calculate average students per class
            $avg_students = count($classes) > 0 ? round($total_students / count($classes), 1) : 0;
            ?>
            
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="stats-number"><?php echo $avg_students; ?></div>
                        <div class="stats-label">Avg. Students per Class</div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="stats-number"><?php echo count($teachers); ?></div>
                        <div class="stats-label">Available Teachers</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Classes Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">All Classes</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="classesTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Class Name</th>
                                        <th>Grade</th>
                                        <th>Academic Year</th>
                                        <th>Class Teacher</th>
                                        <th>Students</th>
                                        <th>Sections</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($classes)): ?>
                                        <?php foreach ($classes as $class): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($class['class_name']); ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">Grade <?php echo $class['class_numeric']; ?></span>
                                                </td>
                                                <td>
                                                    <?php echo $class['academic_year']; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($class['first_name'])): ?>
                                                        <?php echo htmlspecialchars($class['first_name'] . ' ' . $class['last_name']); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">Not assigned</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo $class['student_count']; ?> students</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary"><?php echo $class['section_count']; ?> sections</span>
                                                </td>
                                                <td class="action-buttons">
                                                    <div class="btn-group" role="group">
                                                        <a href="../admin/manage_sections.php?class_id=<?php echo $class['id']; ?>" 
                                                           class="btn btn-sm btn-info" title="Manage Sections">
                                                            <i class="fas fa-layer-group"></i>
                                                        </a>
                                                        <a href="edit_class.php?id=<?php echo $class['id']; ?>" 
                                                           class="btn btn-sm btn-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-danger" 
                                                                title="Delete" data-bs-toggle="modal" 
                                                                data-bs-target="#deleteModal<?php echo $class['id']; ?>">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                    
                                                    <!-- Delete Confirmation Modal -->
                                                    <div class="modal fade" id="deleteModal<?php echo $class['id']; ?>" tabindex="-1">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Confirm Delete</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Are you sure you want to delete the class <strong><?php echo htmlspecialchars($class['class_name']); ?></strong>?</p>
                                                                    
                                                                    <?php if ($class['student_count'] > 0): ?>
                                                                        <div class="alert alert-warning">
                                                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                                                            This class has <?php echo $class['student_count']; ?> students. 
                                                                            You must reassign or remove these students before deleting the class.
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <?php if ($class['section_count'] > 0): ?>
                                                                        <div class="alert alert-warning">
                                                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                                                            This class has <?php echo $class['section_count']; ?> sections. 
                                                                            You must delete these sections first.
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    
                                                                    <?php if ($class['student_count'] == 0 && $class['section_count'] == 0): ?>
                                                                        <form method="POST" action="" class="d-inline">
                                                                            <input type="hidden" name="action" value="delete">
                                                                            <input type="hidden" name="class_id" value="<?php echo $class['id']; ?>">
                                                                            <button type="submit" class="btn btn-danger">Delete</button>
                                                                        </form>
                                                                    <?php else: ?>
                                                                        <button type="button" class="btn btn-danger" disabled>Delete</button>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fas fa-school fa-3x mb-3"></i>
                                                    <h5>No classes found</h5>
                                                    <p>Start by adding your first class using the form above.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Initialize DataTables
        document.addEventListener('DOMContentLoaded', function() {
            $('#classesTable').DataTable({
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search classes..."
                },
                pageLength: 25,
                order: [[2, 'desc'], [1, 'asc']] // Sort by academic year desc, then grade asc
            });
        });
    </script>
</body>
</html>