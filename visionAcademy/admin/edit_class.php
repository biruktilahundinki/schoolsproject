<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR]);

// Set page title
$pageTitle = "Edit Class";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$classId = isset($_GET['id']) ? $_GET['id'] : 0;
$classData = [];
$teachers = [];
$successMessage = '';
$errorMessage = '';

// Get class data
try {
    $stmt = $pdo->prepare("
        SELECT c.*, t.id as teacher_id, u.first_name, u.last_name 
        FROM classes c 
        LEFT JOIN teachers t ON c.class_teacher_id = t.id 
        LEFT JOIN users u ON t.user_id = u.id 
        WHERE c.id = ?
    ");
    $stmt->execute([$classId]);
    $classData = $stmt->fetch();
    
    if (!$classData) {
        $errorMessage = "Class not found.";
    }
} catch (PDOException $e) {
    error_log("Error fetching class data: " . $e->getMessage());
    $errorMessage = "An error occurred while fetching class data.";
}

// Get all teachers
try {
    $stmt = $pdo->query("
        SELECT t.id, u.first_name, u.last_name, t.id as teacher_id 
        FROM teachers t 
        JOIN users u ON t.user_id = u.id 
        ORDER BY u.first_name, u.last_name
    ");
    $teachers = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching teachers: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $className = sanitizeInput($_POST['class_name']);
    $classNumeric = sanitizeInput($_POST['class_numeric']);
    $classTeacherId = !empty($_POST['class_teacher_id']) ? $_POST['class_teacher_id'] : null;
    $academicYear = sanitizeInput($_POST['academic_year']);
    
    // Validate inputs
    if (empty($className) || empty($classNumeric) || empty($academicYear)) {
        $errorMessage = "Please fill in all required fields.";
    } else {
        try {
            // Update class
            $stmt = $pdo->prepare("
                UPDATE classes 
                SET class_name = ?, class_numeric = ?, class_teacher_id = ?, academic_year = ? 
                WHERE id = ?
            ");
            $stmt->execute([$className, $classNumeric, $classTeacherId, $academicYear, $classId]);
            
            // Log the activity
            logActivity("update_class", "classes", $classId, $classData, [
                'class_name' => $className,
                'class_numeric' => $classNumeric,
                'class_teacher_id' => $classTeacherId,
                'academic_year' => $academicYear
            ]);
            
            $successMessage = "Class updated successfully!";
            
            // Refresh class data
            $stmt = $pdo->prepare("
                SELECT c.*, t.id as teacher_id, u.first_name, u.last_name 
                FROM classes c 
                LEFT JOIN teachers t ON c.class_teacher_id = t.id 
                LEFT JOIN users u ON t.user_id = u.id 
                WHERE c.id = ?
            ");
            $stmt->execute([$classId]);
            $classData = $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Error updating class: " . $e->getMessage());
            $errorMessage = "An error occurred while updating the class.";
        }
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
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #0dcaf0;
        }
        
        .page-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .page-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .form-container {
            padding: 25px;
        }
        
        .form-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .teacher-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .teacher-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e9ecef;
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
        
        .back-link {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        
        .back-link:hover {
            color: white;
            opacity: 0.8;
        }
        
        @media (max-width: 768px) {
            .teacher-avatar {
                width: 50px;
                height: 50px;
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
                <h2 class="h3 mb-4">Edit Class</h2>
            </div>
        </div>

        <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $errorMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $successMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($classData): ?>
        <div class="page-container">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Class</h4>
                        <p class="mb-0">Update class information and assign a class teacher</p>
                    </div>
                    <a href="manage_classes.php" class="back-link">
                        <i class="fas fa-arrow-left me-1"></i> Back to Classes
                    </a>
                </div>
            </div>

            <div class="form-container">
                <div class="row">
                    <!-- Class Form -->
                    <div class="col-lg-8">
                        <div class="form-card">
                            <h5 class="mb-3">Class Information</h5>
                            <form method="POST" action="edit_class.php?id=<?php echo $classId; ?>">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="class_name" class="form-label">Class Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="class_name" name="class_name" 
                                               value="<?php echo htmlspecialchars($classData['class_name']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="class_numeric" class="form-label">Class Grade <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="class_numeric" name="class_numeric" 
                                               value="<?php echo htmlspecialchars($classData['class_numeric']); ?>" min="1" max="12" required>
                                        <div class="form-text">Grade level (1-12)</div>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="academic_year" class="form-label">Academic Year <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="academic_year" name="academic_year" 
                                               value="<?php echo htmlspecialchars($classData['academic_year']); ?>" min="2020" max="2030" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="class_teacher_id" class="form-label">Class Teacher</label>
                                        <select class="form-select" id="class_teacher_id" name="class_teacher_id">
                                            <option value="">-- No Class Teacher --</option>
                                            <?php foreach ($teachers as $teacher): ?>
                                                <option value="<?php echo $teacher['id']; ?>" 
                                                    <?php echo ($classData['class_teacher_id'] == $teacher['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name'] . ' (' . $teacher['teacher_id'] . ')'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Update Class
                                    </button>
                                    <a href="manage_classes.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-1"></i> Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Class Statistics -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stats-card">
                                    <div class="stats-number">
                                        <?php
                                        // Get student count
                                        $studentCount = 0;
                                        try {
                                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class_id = ?");
                                            $stmt->execute([$classId]);
                                            $studentCount = $stmt->fetchColumn();
                                        } catch (PDOException $e) {
                                            error_log("Error fetching student count: " . $e->getMessage());
                                        }
                                        echo $studentCount;
                                        ?>
                                    </div>
                                    <div class="stats-label">Students</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stats-card">
                                    <div class="stats-number">
                                        <?php
                                        // Get sections count
                                        $sectionsCount = 0;
                                        try {
                                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM sections WHERE class_id = ?");
                                            $stmt->execute([$classId]);
                                            $sectionsCount = $stmt->fetchColumn();
                                        } catch (PDOException $e) {
                                            error_log("Error fetching sections count: " . $e->getMessage());
                                        }
                                        echo $sectionsCount;
                                        ?>
                                    </div>
                                    <div class="stats-label">Sections</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stats-card">
                                    <div class="stats-number">
                                        <?php
                                        // Get subjects count
                                        $subjectsCount = 0;
                                        try {
                                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM class_subjects WHERE class_id = ?");
                                            $stmt->execute([$classId]);
                                            $subjectsCount = $stmt->fetchColumn();
                                        } catch (PDOException $e) {
                                            error_log("Error fetching subjects count: " . $e->getMessage());
                                        }
                                        echo $subjectsCount;
                                        ?>
                                    </div>
                                    <div class="stats-label">Subjects</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Class Teacher Info -->
                    <div class="col-lg-4">
                        <?php if ($classData['class_teacher_id']): ?>
                            <div class="teacher-card">
                                <h5 class="mb-3">Current Class Teacher</h5>
                                <div class="d-flex align-items-center mb-3">
                                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
                                         alt="Teacher" class="teacher-avatar me-3">
                                    <div>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($classData['first_name'] . ' ' . $classData['last_name']); ?></h6>
                                        <p class="text-muted mb-0">ID: <?php echo htmlspecialchars($classData['teacher_id']); ?></p>
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <a href="../admin/manage_users.php?teacher_id=<?php echo $classData['teacher_id']; ?>" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i> View Teacher Profile
                                    </a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="teacher-card text-center">
                                <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                                <h5>No Class Teacher Assigned</h5>
                                <p class="text-muted">Select a teacher from the dropdown to assign as class teacher.</p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Quick Actions -->
                        <div class="teacher-card">
                            <h5 class="mb-3">Quick Actions</h5>
                            <div class="d-grid gap-2">
                                <a href="manage_sections.php?class_id=<?php echo $classId; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-layer-group me-1"></i> Manage Sections
                                </a>
                                <a href="manage_subjects.php?class_id=<?php echo $classId; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-book me-1"></i> Manage Subjects
                                </a>
                                <a href="../record_officer/view_students.php?class_id=<?php echo $classId; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-user-graduate me-1"></i> View Students
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Class not found. Please check the class ID and try again.
            </div>
            <div class="text-center mt-4">
                <a href="manage_classes.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Classes
                </a>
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
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const className = document.getElementById('class_name').value.trim();
                const classNumeric = document.getElementById('class_numeric').value;
                const academicYear = document.getElementById('academic_year').value;
                
                if (!className) {
                    isValid = false;
                    document.getElementById('class_name').classList.add('is-invalid');
                } else {
                    document.getElementById('class_name').classList.remove('is-invalid');
                }
                
                if (!classNumeric || classNumeric < 1 || classNumeric > 12) {
                    isValid = false;
                    document.getElementById('class_numeric').classList.add('is-invalid');
                } else {
                    document.getElementById('class_numeric').classList.remove('is-invalid');
                }
                
                if (!academicYear || academicYear < 2020 || academicYear > 2030) {
                    isValid = false;
                    document.getElementById('academic_year').classList.add('is-invalid');
                } else {
                    document.getElementById('academic_year').classList.remove('is-invalid');
                }
                
                if (!isValid) {
                    e.preventDefault();
                    // Show alert if not already shown
                    if (!document.querySelector('.alert-danger:not(.alert-dismissible)')) {
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-danger mt-3';
                        alertDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> Please fix the errors in the form.';
                        form.parentNode.insertBefore(alertDiv, form.nextSibling);
                    }
                }
            });
            
            // Real-time validation
            document.getElementById('class_name').addEventListener('input', function() {
                if (this.value.trim()) {
                    this.classList.remove('is-invalid');
                }
            });
            
            document.getElementById('class_numeric').addEventListener('input', function() {
                if (this.value && this.value >= 1 && this.value <= 12) {
                    this.classList.remove('is-invalid');
                }
            });
            
            document.getElementById('academic_year').addEventListener('input', function() {
                if (this.value && this.value >= 2020 && this.value <= 2030) {
                    this.classList.remove('is-invalid');
                }
            });
        });
    </script>
</body>
</html>
