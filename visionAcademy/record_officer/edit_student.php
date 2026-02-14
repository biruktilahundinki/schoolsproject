<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_RECORD_OFFICER]);

// Set page title
$pageTitle = "Edit Student";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

$referrer = $_GET['referrer'] ?? 'manage_students.php';
// Validate referrer to prevent open redirect
$allowed_referrers = ['manage_students.php'];
if (!in_array($referrer, $allowed_referrers)) {
    $referrer = 'manage_students.php';
}

// Get user ID from URL parameter
$user_id = $_GET['id'] ?? '';
if (empty($user_id)) {
    header("Location: $referrer");
    exit();
}

$user_id = (int)$user_id;

// Initialize variables
$user = [];
$student_data = [];
$classes = [];
$sections = [];
$errorMessage = '';
$successMessage = '';

// Get user data
try {
    $stmt = $pdo->prepare("
        SELECT u.* 
        FROM users u 
        WHERE u.id = ? AND u.role = 'student'
        LIMIT 1
    ");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header("Location: $referrer");
        exit();
    }
    
    // Get student data
    $stmt = $pdo->prepare("
        SELECT id as student_id, student_id as student_number, date_of_birth, gender, 
               address, phone, guardian_name, guardian_phone, guardian_relation,
               class_id, section_id, enrollment_date
        FROM students 
        WHERE user_id = ?
        LIMIT 1
    ");
    $stmt->execute([$user_id]);
    $student_record = $stmt->fetch();
    
    if ($student_record) {
        $student_data = [
            'student_id' => $student_record['student_number'],
            'date_of_birth' => $student_record['date_of_birth'],
            'gender' => $student_record['gender'],
            'address' => $student_record['address'],
            'phone' => $student_record['phone'],
            'guardian_name' => $student_record['guardian_name'],
            'guardian_phone' => $student_record['guardian_phone'],
            'guardian_relation' => $student_record['guardian_relation'],
            'class_id' => $student_record['class_id'],
            'section_id' => $student_record['section_id'],
            'enrollment_date' => $student_record['enrollment_date']
        ];
    }
    
    // Get classes and sections for student forms
    $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric");
    $classes = $stmt->fetchAll();
    
    if (!empty($student_data['class_id'])) {
        $stmt = $pdo->prepare("SELECT id, section_name FROM sections WHERE class_id = ? ORDER BY section_name");
        $stmt->execute([$student_data['class_id']]);
        $sections = $stmt->fetchAll();
    }
    
} catch (PDOException $e) {
    error_log("Error fetching student data: " . $e->getMessage());
    $errorMessage = "Error loading student data. Please try again.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitizeInput($_POST['first_name']);
    $last_name = sanitizeInput($_POST['last_name']);
    $email = sanitizeInput($_POST['email']);
    $username = sanitizeInput($_POST['username']);
    $status = sanitizeInput($_POST['status']);
    
    if (empty($first_name) || empty($last_name) || empty($email) || empty($username)) {
        $errorMessage = "All required fields must be filled out.";
    } else {
        try {
            // Begin transaction
            $pdo->beginTransaction();
            
            // Update user basic info
            $stmt = $pdo->prepare("
                UPDATE users 
                SET first_name = ?, last_name = ?, email = ?, username = ?, status = ?, updated_at = NOW() 
                WHERE id = ? AND role = 'student'
            ");
            $stmt->execute([$first_name, $last_name, $email, $username, $status, $user_id]);
            
            // Handle password update if provided
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ? AND role = 'student'");
                $stmt->execute([$password, $user_id]);
            }
            
            // Update student data
            $date_of_birth = sanitizeInput($_POST['date_of_birth']);
            $gender = sanitizeInput($_POST['gender']);
            $address = sanitizeInput($_POST['address']);
            $phone = sanitizeInput($_POST['phone']);
            $guardian_name = sanitizeInput($_POST['guardian_name']);
            $guardian_phone = sanitizeInput($_POST['guardian_phone']);
            $guardian_relation = sanitizeInput($_POST['guardian_relation']);
            $class_id = sanitizeInput($_POST['class_id']);
            $section_id = sanitizeInput($_POST['section_id']);
            $enrollment_date = sanitizeInput($_POST['enrollment_date']);
            
            if (empty($date_of_birth) || empty($gender) || empty($class_id) || empty($section_id) || empty($enrollment_date)) {
                throw new Exception("All student fields marked with * are required.");
            }
            
            // Update student record - removed student_id column
            $stmt = $pdo->prepare("
                UPDATE students 
                SET date_of_birth = ?, gender = ?, address = ?, phone = ?, 
                    guardian_name = ?, guardian_phone = ?, guardian_relation = ?, 
                    class_id = ?, section_id = ?, enrollment_date = ?
                WHERE user_id = ?
            ");
            $stmt->execute([
                $date_of_birth, $gender, $address, $phone, 
                $guardian_name, $guardian_phone, $guardian_relation, 
                $class_id, $section_id, $enrollment_date, $user_id
            ]);
            
            // Commit transaction
            $pdo->commit();
            
            // Log the activity
            logActivity('update_student', 'students', $user_id, null, $_POST);
            
            $successMessage = "Student updated successfully!";
            
            // Refresh user data
            $stmt = $pdo->prepare("
                SELECT u.* 
                FROM users u 
                WHERE u.id = ?
            ");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Error updating student: " . $e->getMessage());
            $errorMessage = "Error updating student. Please check all required fields are filled correctly.";
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("Validation error: " . $e->getMessage());
            $errorMessage = $e->getMessage();
        }
    }
}

// Get all classes for dropdown
try {
    $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric");
    $all_classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
    $all_classes = [];
}

// Get sections for the current class if applicable
$current_sections = [];
if (!empty($student_data['class_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT id, section_name FROM sections WHERE class_id = ? ORDER BY section_name");
        $stmt->execute([$student_data['class_id']]);
        $current_sections = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching sections: " . $e->getMessage());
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
        .user-form-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .form-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .form-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .form-section h5 {
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #6c757d;
            font-weight: 500;
            padding: 12px 20px;
        }
        
        .nav-tabs .nav-link.active {
            color: #0d6efd;
            border-bottom-color: #0d6efd;
            background: transparent;
        }
        
        .nav-tabs .nav-link:hover {
            border-bottom-color: #dee2e6;
        }
        
        .profile-image-container {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f8f9fa;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .role-badge {
            font-size: 0.8rem;
            padding: 0.35rem 0.65rem;
        }
        
        .role-student { background-color: #6f42c1; }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo htmlspecialchars($referrer); ?>">Manage Students</a></li>
                        <li class="breadcrumb-item active">Edit Student</li>
                    </ol>
                </nav>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">Edit Student</h2>
                    <a href="<?php echo htmlspecialchars($referrer); ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($errorMessage)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo $errorMessage; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($successMessage)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $successMessage; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="user-form-container">
            <div class="form-header">
                <div class="d-flex align-items-center">
                    <div class="profile-image-container me-4">
                        <img src="<?php echo !empty($user['profile_picture']) ? '../' . PROFILE_PIC_PATH . $user['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                             alt="Profile" class="profile-image">
                    </div>
                    <div>
                        <h4 class="mb-1"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h4>
                        <p class="mb-1">
                            <span class="badge role-badge text-white role-student">
                                Student
                            </span>
                            <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : ($user['status'] == 'inactive' ? 'warning' : 'danger'); ?>">
                                <?php echo ucfirst($user['status']); ?>
                            </span>
                        </p>
                        <p class="mb-0">Username: <?php echo htmlspecialchars($user['username']); ?></p>
                    </div>
                </div>
            </div>

            <div class="p-4">
                <form method="POST" action="" enctype="multipart/form-data">
                    <ul class="nav nav-tabs mb-4" id="userTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button" role="tab">
                                <i class="fas fa-user me-1"></i> Basic Info
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">
                                <i class="fas fa-info-circle me-1"></i> Student Details
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
                                <i class="fas fa-lock me-1"></i> Security
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="userTabsContent">
                        <!-- Basic Information Tab -->
                        <div class="tab-pane fade show active" id="basic" role="tabpanel">
                            <div class="form-section">
                                <h5>Personal Information</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label">First Name *</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" 
                                               value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                               value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="username" class="form-label">Username *</label>
                                        <input type="text" class="form-control" id="username" name="username" 
                                               value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h5>Account Settings</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="status" class="form-label">Status *</label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                            <option value="inactive" <?php echo $user['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                            <option value="suspended" <?php echo $user['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Student Details Tab -->
                        <div class="tab-pane fade" id="details" role="tabpanel">
                            <div class="form-section">
                                <h5>Student Information</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="enrollment_date" class="form-label">Enrollment Date *</label>
                                        <input type="date" class="form-control" id="enrollment_date" name="enrollment_date" 
                                               value="<?php echo htmlspecialchars($student_data['enrollment_date'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="date_of_birth" class="form-label">Date of Birth *</label>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                                               value="<?php echo htmlspecialchars($student_data['date_of_birth'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="gender" class="form-label">Gender *</label>
                                        <select class="form-select" id="gender" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo ($student_data['gender'] ?? '') === 'male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo ($student_data['gender'] ?? '') === 'female' ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="class_id" class="form-label">Class *</label>
                                        <select class="form-select" id="class_id" name="class_id" required>
                                            <option value="">Select Class</option>
                                            <?php foreach ($all_classes as $class): ?>
                                            <option value="<?php echo $class['id']; ?>" 
                                                <?php echo ($student_data['class_id'] ?? '') == $class['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($class['class_name']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="section_id" class="form-label">Section *</label>
                                        <select class="form-select" id="section_id" name="section_id" required>
                                            <option value="">Select Section</option>
                                            <?php foreach ($current_sections as $section): ?>
                                            <option value="<?php echo $section['id']; ?>" 
                                                <?php echo ($student_data['section_id'] ?? '') == $section['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($section['section_name']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="address" class="form-label">Address</label>
                                        <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($student_data['address'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="<?php echo htmlspecialchars($student_data['phone'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="guardian_name" class="form-label">Guardian Name</label>
                                        <input type="text" class="form-control" id="guardian_name" name="guardian_name" 
                                               value="<?php echo htmlspecialchars($student_data['guardian_name'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="guardian_relation" class="form-label">Relationship</label>
                                        <input type="text" class="form-control" id="guardian_relation" name="guardian_relation" 
                                               value="<?php echo htmlspecialchars($student_data['guardian_relation'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="guardian_phone" class="form-label">Guardian Phone</label>
                                        <input type="tel" class="form-control" id="guardian_phone" name="guardian_phone" 
                                               value="<?php echo htmlspecialchars($student_data['guardian_phone'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Security Tab -->
                        <div class="tab-pane fade" id="security" role="tabpanel">
                            <div class="form-section">
                                <h5>Password Update</h5>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Leave these fields blank if you don't want to change the password.
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">New Password</label>
                                        <input type="password" class="form-control" id="password" name="password">
                                        <div class="form-text">Minimum 8 characters with letters and numbers</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="confirm_password" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="<?php echo htmlspecialchars($referrer); ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Update sections when class changes
            $('#class_id').change(function() {
                const classId = $(this).val();
                if (classId) {
                    $.ajax({
                        url: '../includes/get_sections.php',
                        type: 'GET',
                        data: { class_id: classId },
                        success: function(data) {
                            $('#section_id').html(data);
                        },
                        error: function() {
                            $('#section_id').html('<option value="">Error loading sections</option>');
                        }
                    });
                } else {
                    $('#section_id').html('<option value="">Select Section</option>');
                }
            });
            
            // Password confirmation validation
            $('form').submit(function(e) {
                const password = $('#password').val();
                const confirmPassword = $('#confirm_password').val();
                
                if (password && password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    $('#confirm_password').focus();
                }
                
                if (password && password.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters long!');
                    $('#password').focus();
                }
            });
        });
    </script>
</body>
</html>
