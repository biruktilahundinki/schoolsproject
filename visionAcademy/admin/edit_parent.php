<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_RECORD_OFFICER]);

// Set page title
$pageTitle = "Edit Parent";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$parent_id = $_GET['parent_id'] ?? '';
$parent = null;
$linkedStudents = [];
$message = '';
$messageType = '';

// Get parent details
if (!empty($parent_id)) {
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, u.username, u.email, u.status, u.created_at
            FROM parents p 
            JOIN users u ON p.user_id = u.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$parent_id]);
        $parent = $stmt->fetch();
        
        if (!$parent) {
            $message = "Parent not found!";
            $messageType = "danger";
        } else {
            // Get linked students
            $stmt = $pdo->prepare("
                SELECT s.id, u.first_name, u.last_name, 
                       c.class_name, sec.section_name,
                       ps.relationship, ps.is_primary
                FROM parent_students ps
                JOIN students s ON ps.student_id = s.id
                JOIN users u ON s.user_id = u.id
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                WHERE ps.parent_id = ?
                ORDER BY u.first_name, u.last_name
            ");
            $stmt->execute([$parent_id]);
            $linkedStudents = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        error_log("Error fetching parent: " . $e->getMessage());
        $message = "Error fetching parent data: " . $e->getMessage();
        $messageType = "danger";
    }
} else {
    $message = "No parent ID specified!";
    $messageType = "danger";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_parent'])) {
    $first_name = sanitizeInput($_POST['first_name']);
    $last_name = sanitizeInput($_POST['last_name']);
    $phone = sanitizeInput($_POST['phone']);
    $email = sanitizeInput($_POST['email']);
    $address = sanitizeInput($_POST['address']);
    $occupation = sanitizeInput($_POST['occupation']);
    $username = sanitizeInput($_POST['username']);
    $status = sanitizeInput($_POST['status']);
    
    // Validate required fields
    if (empty($first_name) || empty($last_name) || empty($phone) || empty($email) || empty($username)) {
        $message = "Please fill in all required fields!";
        $messageType = "danger";
    } else {
        try {
            // Begin transaction
            $pdo->beginTransaction();
            
            // Update parent table
            $stmt = $pdo->prepare("
                UPDATE parents 
                SET first_name = ?, last_name = ?, phone = ?, address = ?, occupation = ?
                WHERE id = ?
            ");
            $stmt->execute([$first_name, $last_name, $phone, $address, $occupation, $parent_id]);
            
            // Update user table
            $stmt = $pdo->prepare("
                UPDATE users 
                SET username = ?, email = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([$username, $email, $status, $parent['user_id']]);
            
            // Handle password change if provided
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$password, $parent['user_id']]);
            }
            
            // Commit transaction
            $pdo->commit();
            
            $message = "Parent information updated successfully!";
            $messageType = "success";
            
            // Refresh parent data
            $stmt = $pdo->prepare("
                SELECT p.*, u.username, u.email, u.status, u.created_at
                FROM parents p 
                JOIN users u ON p.user_id = u.id 
                WHERE p.id = ?
            ");
            $stmt->execute([$parent_id]);
            $parent = $stmt->fetch();
            
            // Log activity
            logActivity("update_parent", "parents", $parent_id, null, [
                'first_name' => $first_name,
                'last_name' => $last_name,
                'phone' => $phone,
                'email' => $email,
                'status' => $status
            ]);
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Error updating parent: " . $e->getMessage());
            $message = "Error updating parent: " . $e->getMessage();
            $messageType = "danger";
        }
    }
}

// Handle unlink student action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unlink_student'])) {
    $student_id = $_POST['student_id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM parent_students WHERE parent_id = ? AND student_id = ?");
        $stmt->execute([$parent_id, $student_id]);
        
        $message = "Student unlinked successfully!";
        $messageType = "success";
        
        // Refresh linked students
        $stmt = $pdo->prepare("
            SELECT s.id, u.first_name, u.last_name, 
                   c.class_name, sec.section_name,
                   ps.relationship, ps.is_primary
            FROM parent_students ps
            JOIN students s ON ps.student_id = s.id
            JOIN users u ON s.user_id = u.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE ps.parent_id = ?
            ORDER BY u.first_name, u.last_name
        ");
        $stmt->execute([$parent_id]);
        $linkedStudents = $stmt->fetchAll();
        
        // Log activity
        logActivity("unlink_student", "parent_students", null, null, [
            'parent_id' => $parent_id,
            'student_id' => $student_id
        ]);
        
    } catch (PDOException $e) {
        error_log("Error unlinking student: " . $e->getMessage());
        $message = "Error unlinking student: " . $e->getMessage();
        $messageType = "danger";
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
        .page-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .parent-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .info-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .linked-students-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .student-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .badge-primary-guardian {
            background-color: #198754;
        }
        
        .form-section {
            border-left: 4px solid #0d6efd;
            padding-left: 15px;
            margin-bottom: 25px;
        }
        
        .password-field {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
        }
        
        .action-buttons .btn {
            margin-right: 5px;
            margin-bottom: 5px;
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
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <!-- Alert Messages -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($parent): ?>
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" 
                                 alt="Parent" class="parent-avatar me-4">
                            <div>
                                <h1 class="h2 mb-2">Edit Parent</h1>
                                <p class="mb-1">Update information for <?php echo htmlspecialchars($parent['first_name'] . ' ' . $parent['last_name']); ?></p>
                                <p class="mb-0">
                                    <small>
                                        Parent ID: P<?php echo str_pad($parent['id'], 4, '0', STR_PAD_LEFT); ?> | 
                                        Registered: <?php echo date('M j, Y', strtotime($parent['created_at'])); ?>
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="manage_parents.php" class="btn btn-light btn-lg">
                            <i class="fas fa-arrow-left me-2"></i> Back to Parents
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Left Column - Edit Form -->
                <div class="col-lg-8">
                    <div class="info-card">
                        <h4 class="mb-4"><i class="fas fa-edit me-2"></i>Edit Parent Information</h4>
                        
                        <form method="POST" action="">
                            <div class="row g-3">
                                <!-- Personal Information Section -->
                                <div class="col-12">
                                    <div class="form-section">
                                        <h5 class="text-primary mb-3">Personal Information</h5>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" 
                                           value="<?php echo htmlspecialchars($parent['first_name']); ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" 
                                           value="<?php echo htmlspecialchars($parent['last_name']); ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo htmlspecialchars($parent['phone']); ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="occupation" class="form-label">Occupation</label>
                                    <input type="text" class="form-control" id="occupation" name="occupation" 
                                           value="<?php echo htmlspecialchars($parent['occupation'] ?? ''); ?>">
                                </div>
                                
                                <div class="col-12">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="3"><?php echo htmlspecialchars($parent['address'] ?? ''); ?></textarea>
                                </div>
                                
                                <!-- Account Information Section -->
                                <div class="col-12 mt-4">
                                    <div class="form-section">
                                        <h5 class="text-primary mb-3">Account Information</h5>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?php echo htmlspecialchars($parent['username']); ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($parent['email']); ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="password" class="form-label">New Password</label>
                                    <div class="password-field">
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder="Leave blank to keep current password">
                                        <button type="button" class="password-toggle" onclick="togglePassword()">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-text">Minimum 8 characters</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Account Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="active" <?php echo $parent['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo $parent['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                                
                                <!-- Submit Buttons -->
                                <div class="col-12 mt-4">
                                    <div class="d-flex gap-2">
                                        <button type="submit" name="update_parent" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save me-2"></i> Update Parent
                                        </button>
                                        <a href="manage_parents.php" class="btn btn-outline-secondary btn-lg">
                                            <i class="fas fa-times me-2"></i> Cancel
                                        </a>
                                        <a href="link_parent_student.php?parent_id=<?php echo $parent_id; ?>" 
                                           class="btn btn-info btn-lg">
                                            <i class="fas fa-link me-2"></i> Link Student
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Right Column - Linked Students -->
                <div class="col-lg-4">
                    <!-- Linked Students Card -->
                    <div class="info-card">
                        <h5 class="mb-3">
                            <i class="fas fa-user-graduate me-2"></i>Linked Students
                            <span class="badge bg-primary ms-2"><?php echo count($linkedStudents); ?></span>
                        </h5>
                        
                        <?php if (!empty($linkedStudents)): ?>
                            <div class="linked-students-list">
                                <?php foreach ($linkedStudents as $student): ?>
                                    <div class="linked-students-card">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" 
                                                     alt="Student" class="student-avatar me-3">
                                                <div>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                                    <div class="small text-muted">
                                                        ID: <?php echo htmlspecialchars($student['id']); ?>
                                                        <?php if (!empty($student['class_name'])): ?>
                                                            • <?php echo htmlspecialchars($student['class_name']); ?>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="small">
                                                        <span class="badge bg-secondary"><?php echo htmlspecialchars($student['relationship']); ?></span>
                                                        <?php if ($student['is_primary']): ?>
                                                            <span class="badge bg-success ms-1">Primary</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <form method="POST" action="" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to unlink this student?')">
                                                <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                                <button type="submit" name="unlink_student" class="btn btn-sm btn-outline-danger"
                                                        title="Unlink Student">
                                                    <i class="fas fa-unlink"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-user-graduate"></i>
                                <h6>No Linked Students</h6>
                                <p class="small">This parent is not linked to any students yet.</p>
                                <a href="link_parent_student.php?parent_id=<?php echo $parent_id; ?>" 
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-link me-1"></i> Link Student
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Quick Actions Card -->
                    <div class="info-card">
                        <h5 class="mb-3"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                        <div class="d-grid gap-2">
                            <a href="link_parent_student.php?parent_id=<?php echo $parent_id; ?>" 
                               class="btn btn-outline-primary">
                                <i class="fas fa-link me-2"></i> Link to Student
                            </a>
                            <a href="manage_parents.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to Parents
                            </a>
                            <?php if (count($linkedStudents) == 0): ?>
                                <a href="?action=delete&parent_id=<?php echo $parent_id; ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('Are you sure you want to delete this parent account? This action cannot be undone.')">
                                    <i class="fas fa-trash me-2"></i> Delete Parent
                                </a>
                            <?php else: ?>
                                <button class="btn btn-outline-secondary" disabled
                                        title="Cannot delete - has linked students">
                                    <i class="fas fa-trash me-2"></i> Delete Parent
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Parent Not Found -->
            <div class="page-header">
                <div class="row">
                    <div class="col-12 text-center">
                        <h1 class="h2 mb-3">Parent Not Found</h1>
                        <p class="mb-4">The parent you're looking for doesn't exist or has been deleted.</p>
                        <a href="manage_parents.php" class="btn btn-light btn-lg">
                            <i class="fas fa-arrow-left me-2"></i> Back to Parents
                        </a>
                    </div>
                </div>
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
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        
        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const passwordField = document.getElementById('password');
            
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Check required fields
                const requiredFields = form.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
                
                // Validate password length if provided
                if (passwordField.value && passwordField.value.length < 8) {
                    isValid = false;
                    passwordField.classList.add('is-invalid');
                    alert('Password must be at least 8 characters long.');
                } else if (passwordField.value) {
                    passwordField.classList.remove('is-invalid');
                }
                
                // Validate email format
                const emailField = document.getElementById('email');
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (emailField.value && !emailRegex.test(emailField.value)) {
                    isValid = false;
                    emailField.classList.add('is-invalid');
                    alert('Please enter a valid email address.');
                } else if (emailField.value) {
                    emailField.classList.remove('is-invalid');
                }
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fix the errors in the form before submitting.');
                }
            });
            
            // Real-time validation for password field
            if (passwordField) {
                passwordField.addEventListener('input', function() {
                    if (this.value && this.value.length < 8) {
                        this.classList.add('is-invalid');
                    } else {
                        this.classList.remove('is-invalid');
                    }
                });
            }
        });
    </script>
</body>
</html>
