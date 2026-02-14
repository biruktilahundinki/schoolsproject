
<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER]);

// Set page title
$pageTitle = "Edit User";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

$referrer = $_GET['referrer'] ?? 'manage_users.php';
// Validate referrer to prevent open redirect
$allowed_referrers = ['manage_users.php', 'manage_students.php', '../record_officer/manage_students.php'];
if (!in_array($referrer, $allowed_referrers)) {
    $referrer = 'manage_users.php';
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
$teacher_data = [];
$classes = [];
$sections = [];
$errorMessage = '';
$successMessage = '';

// Get user data
try {
    $stmt = $pdo->prepare("SELECT u.* FROM users u WHERE u.id = ? LIMIT 1");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header("Location: $referrer");
        exit();
    }
    
    // Get student data if user is a student
    if ($user['role'] === 'student') {
        $stmt = $pdo->prepare("SELECT id, date_of_birth, gender, address, phone, guardian_name, guardian_phone, guardian_relation, class_id, section_id, enrollment_date FROM students WHERE user_id = ? LIMIT 1");
        $stmt->execute([$user_id]);
        $student_record = $stmt->fetch();
        
        if ($student_record) {
            $student_data = [
                // 'student_id' => $student_record['student_number'], // removed as per change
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
    }
    
    // Get teacher data if user is a teacher
    if ($user['role'] === 'teacher') {
        $stmt = $pdo->prepare("SELECT id, date_of_birth, gender, address, phone, qualifications, date_of_hire FROM teachers WHERE user_id = ? LIMIT 1");
        $stmt->execute([$user_id]);
        $teacher_record = $stmt->fetch();
        
        if ($teacher_record) {
            $teacher_data = [
                // 'teacher_id' => $teacher_record['teacher_number'], // removed as per change
                'date_of_birth' => $teacher_record['date_of_birth'],
                'gender' => $teacher_record['gender'],
                'address' => $teacher_record['address'],
                'phone' => $teacher_record['phone'],
                'qualifications' => $teacher_record['qualifications'],
                'date_of_hire' => $teacher_record['date_of_hire']
            ];
        }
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
    error_log("Error fetching user data: " . $e->getMessage());
    $errorMessage = "Error loading user data. Please try again.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitizeInput($_POST['first_name']);
    $last_name = sanitizeInput($_POST['last_name']);
    $email = sanitizeInput($_POST['email']);
    $username = sanitizeInput($_POST['username']);
    $role = sanitizeInput($_POST['role']);
    
    if (empty($first_name) || empty($last_name) || empty($email) || empty($username)) {
        $errorMessage = "All required fields must be filled out.";
    } else {
        try {
            // Begin transaction
            $pdo->beginTransaction();
            
            // Update user basic info - REMOVED status field
            $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, username = ?, role = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$first_name, $last_name, $email, $username, $role, $user_id]);
            
            // Handle password update if provided
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$password, $user_id]);
            }
            
            // Handle role-specific data
            if ($role === 'student') {
                // $student_id = sanitizeInput($_POST['student_id'] ?? ''); // removed as per change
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
                
                // All student fields marked with * are required. (student_id was removed from this list)
                if (empty($date_of_birth) || empty($gender) || empty($class_id) || empty($section_id) || empty($enrollment_date)) {
                    throw new Exception("All student fields marked with * are required.");
                }
                
                $checkStmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ? LIMIT 1");
                $checkStmt->execute([$user_id]);
                $studentExists = $checkStmt->fetch();
                
                if ($studentExists) {
                    // Update existing student record - removed student_id from update
                    $stmt = $pdo->prepare("UPDATE students SET date_of_birth = ?, gender = ?, address = ?, phone = ?, guardian_name = ?, guardian_phone = ?, guardian_relation = ?, class_id = ?, section_id = ?, enrollment_date = ? WHERE user_id = ?");
                    $stmt->execute([
                        $date_of_birth, $gender, $address, $phone, 
                        $guardian_name, $guardian_phone, $guardian_relation, 
                        $class_id, $section_id, $enrollment_date, $user_id
                    ]);
                } else {
                    // Insert new student record - removed student_id from insert
                    $stmt = $pdo->prepare("INSERT INTO students (user_id, date_of_birth, gender, address, phone, guardian_name, guardian_phone, guardian_relation, class_id, section_id, enrollment_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $user_id, $date_of_birth, $gender, $address, $phone, 
                        $guardian_name, $guardian_phone, $guardian_relation, 
                        $class_id, $section_id, $enrollment_date
                    ]);
                }
                
                // Remove teacher record if it exists
                if (!empty($teacher_data)) {
                    $stmt = $pdo->prepare("DELETE FROM teachers WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                }
                
            } elseif ($role === 'teacher') {
                // $teacher_id = sanitizeInput($_POST['teacher_id'] ?? ''); // removed as per change
                $date_of_birth = sanitizeInput($_POST['teacher_dob']);
                $gender = sanitizeInput($_POST['teacher_gender']);
                $address = sanitizeInput($_POST['teacher_address']);
                $phone = sanitizeInput($_POST['teacher_phone']);
                $qualifications = sanitizeInput($_POST['qualifications']);
                $date_of_hire = sanitizeInput($_POST['date_of_hire']);
                
                if (!empty($teacher_data)) {
                    // Update existing teacher record - removed teacher_id from update
                    $stmt = $pdo->prepare("UPDATE teachers SET date_of_birth = ?, gender = ?, address = ?, phone = ?, qualifications = ?, date_of_hire = ? WHERE user_id = ?");
                    $stmt->execute([
                        $date_of_birth, $gender, $address, $phone, 
                        $qualifications, $date_of_hire, $user_id
                    ]);
                } else {
                    // Insert new teacher record - removed teacher_id from insert
                    $stmt = $pdo->prepare("INSERT INTO teachers (user_id, date_of_birth, gender, address, phone, qualifications, date_of_hire) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $user_id, $date_of_birth, $gender, $address, $phone, 
                        $qualifications, $date_of_hire
                    ]);
                }
                
                // Remove student record if it exists
                if (!empty($student_data)) {
                    $stmt = $pdo->prepare("DELETE FROM students WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                }
                
            } else {
                // For non-student/teacher roles, remove any existing student/teacher records
                if (!empty($student_data)) {
                    $stmt = $pdo->prepare("DELETE FROM students WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                }
                if (!empty($teacher_data)) {
                    $stmt = $pdo->prepare("DELETE FROM teachers WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                }
            }
            
            // Commit transaction
            $pdo->commit();
            
            // Log the activity
            logActivity('update_user', 'users', $user_id, null, $_POST);
            
            $successMessage = "User updated successfully!";
            
            // Refresh user data
            $stmt = $pdo->prepare("SELECT u.* FROM users u WHERE u.id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Error updating user: " . $e->getMessage());
            $errorMessage = "Error updating user. Please check all required fields are filled correctly.";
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
        
        .upload-btn {
            margin-top: 10px;
        }
        
        .role-badge {
            font-size: 0.8rem;
            padding: 0.35rem 0.65rem;
        }
        
        .role-admin { background-color: #dc3545; }
        .role-director { background-color: #fd7e14; }
        .role-record_officer { background-color: #0dcaf0; }
        .role-teacher { background-color: #198754; }
        .role-student { background-color: #6f42c1; }
        
        /* Validation styles */
        .is-invalid {
            border-color: #dc3545 !important;
        }
        
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }
        
        .is-invalid ~ .invalid-feedback {
            display: block;
        }
        
        .form-text.validation-error {
            color: #dc3545;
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
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo htmlspecialchars($referrer); ?>">Back</a></li>
                        <li class="breadcrumb-item active">Edit User</li>
                    </ol>
                </nav>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">Edit User</h2>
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
                            <span class="badge role-badge text-white role-<?php echo $user['role']; ?>">
                                <?php echo ucwords(str_replace('_', ' ', $user['role'])); ?>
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
                <form method="POST" action="" enctype="multipart/form-data" id="editUserForm">
                    <ul class="nav nav-tabs mb-4" id="userTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button" role="tab">
                                <i class="fas fa-user me-1"></i> Basic Info
                            </button>
                        </li>
                        <?php if ($user['role'] === 'student' || $user['role'] === 'teacher'): ?>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">
                                <i class="fas fa-info-circle me-1"></i> 
                                <?php echo $user['role'] === 'student' ? 'Student Details' : 'Teacher Details'; ?>
                            </button>
                        </li>
                        <?php endif; ?>
                       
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
                                        <div class="invalid-feedback">Please enter first name.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                               value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                        <div class="invalid-feedback">Please enter last name.</div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                        <div class="invalid-feedback" id="email-error">Please enter a valid email address.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="username" class="form-label">Username *</label>
                                        <input type="text" class="form-control" id="username" name="username" 
                                               value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                        <div class="invalid-feedback" id="username-error">Please enter username.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h5>Account Settings</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="role" class="form-label">Role *</label>
                                        <select class="form-select" id="role" name="role" required>
                                            <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Administrator</option>
                                            <option value="director" <?php echo $user['role'] === 'director' ? 'selected' : ''; ?>>Director</option>
                                            <option value="record_officer" <?php echo $user['role'] === 'record_officer' ? 'selected' : ''; ?>>Record Officer</option>
                                            <option value="teacher" <?php echo $user['role'] === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                                            <option value="student" <?php echo $user['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a role.</div>
                                    </div>
                                  
                                </div>
                            </div>
                        </div>

                        <!-- Role-specific Details Tab -->
                        <?php if ($user['role'] === 'student' || $user['role'] === 'teacher'): ?>
                        <div class="tab-pane fade" id="details" role="tabpanel">
                            <?php if ($user['role'] === 'student'): ?>
                            <div class="form-section">
                                <h5>Student Information</h5>
                                <div class="row">
                                    <!-- Removed student_id input as it's not stored anymore -->
                                    <!-- <div class="col-md-6 mb-3">
                                        <label for="student_id" class="form-label">Student ID *</label>
                                        <input type="text" class="form-control" id="student_id" name="student_id" 
                                               value="<?php echo htmlspecialchars($student_data['student_id'] ?? ''); ?>" required>
                                    </div> -->
                                    <div class="col-md-6 mb-3">
                                        <label for="enrollment_date" class="form-label">Enrollment Date *</label>
                                        <input type="date" class="form-control" id="enrollment_date" name="enrollment_date" 
                                               value="<?php echo htmlspecialchars($student_data['enrollment_date'] ?? ''); ?>" required>
                                        <div class="invalid-feedback">Please select enrollment date.</div>
                                    </div>
                                     <div class="col-md-6 mb-3">
                                        <label for="date_of_birth" class="form-label">Date of Birth *</label>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                                               value="<?php echo htmlspecialchars($student_data['date_of_birth'] ?? ''); ?>" required>
                                        <div class="invalid-feedback" id="dob-error">Student must be at least 4 years old.</div>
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
                                        <div class="invalid-feedback">Please select gender.</div>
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
                                        <div class="invalid-feedback">Please select class.</div>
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
                                        <div class="invalid-feedback">Please select section.</div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($student_data['address'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="<?php echo htmlspecialchars($student_data['phone'] ?? ''); ?>"
                                               placeholder="09XXXXXXXX or +2519XXXXXXXX">
                                        <div class="invalid-feedback" id="phone-error">Please enter a valid Ethiopian phone number (09XXXXXXXX or +2519XXXXXXXX).</div>
                                        <div class="form-text">Format: 09XXXXXXXX or +2519XXXXXXXX</div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h5>Guardian Information</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="guardian_name" class="form-label">Guardian Name</label>
                                        <input type="text" class="form-control" id="guardian_name" name="guardian_name" 
                                               value="<?php echo htmlspecialchars($student_data['guardian_name'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="guardian_relation" class="form-label">Relationship</label>
                                        <input type="text" class="form-control" id="guardian_relation" name="guardian_relation" 
                                               value="<?php echo htmlspecialchars($student_data['guardian_relation'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="guardian_phone" class="form-label">Guardian Phone</label>
                                    <input type="tel" class="form-control" id="guardian_phone" name="guardian_phone" 
                                           value="<?php echo htmlspecialchars($student_data['guardian_phone'] ?? ''); ?>"
                                           placeholder="09XXXXXXXX or +2519XXXXXXXX">
                                    <div class="invalid-feedback" id="guardian-phone-error">Please enter a valid Ethiopian phone number (09XXXXXXXX or +2519XXXXXXXX).</div>
                                    <div class="form-text">Format: 09XXXXXXXX or +2519XXXXXXXX</div>
                                </div>
                            </div>
                            
                            <?php elseif ($user['role'] === 'teacher'): ?>
                            <div class="form-section">
                                <h5>Teacher Information</h5>
                                <div class="row">
                                    <!-- Removed teacher_id input as it's not stored anymore -->
                                    <!-- <div class="col-md-6 mb-3">
                                        <label for="teacher_id" class="form-label">Teacher ID *</label>
                                        <input type="text" class="form-control" id="teacher_id" name="teacher_id" 
                                               value="<?php echo htmlspecialchars($teacher_data['teacher_id'] ?? ''); ?>" required>
                                    </div> -->
                                    <div class="col-md-6 mb-3">
                                        <label for="date_of_hire" class="form-label">Date of Hire *</label>
                                        <input type="date" class="form-control" id="date_of_hire" name="date_of_hire" 
                                               value="<?php echo htmlspecialchars($teacher_data['date_of_hire'] ?? ''); ?>" required>
                                        <div class="invalid-feedback">Please select date of hire.</div>
                                    </div>
                                     <div class="col-md-6 mb-3">
                                        <label for="teacher_dob" class="form-label">Date of Birth *</label>
                                        <input type="date" class="form-control" id="teacher_dob" name="teacher_dob" 
                                               value="<?php echo htmlspecialchars($teacher_data['date_of_birth'] ?? ''); ?>" required>
                                        <div class="invalid-feedback">Please select date of birth.</div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="teacher_gender" class="form-label">Gender *</label>
                                        <select class="form-select" id="teacher_gender" name="teacher_gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo ($teacher_data['gender'] ?? '') === 'male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo ($teacher_data['gender'] ?? '') === 'female' ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                        <div class="invalid-feedback">Please select gender.</div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="teacher_address" class="form-label">Address</label>
                                    <textarea class="form-control" id="teacher_address" name="teacher_address" rows="2"><?php echo htmlspecialchars($teacher_data['address'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="teacher_phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="teacher_phone" name="teacher_phone" 
                                               value="<?php echo htmlspecialchars($teacher_data['phone'] ?? ''); ?>"
                                               placeholder="09XXXXXXXX or +2519XXXXXXXX">
                                        <div class="invalid-feedback" id="teacher-phone-error">Please enter a valid Ethiopian phone number (09XXXXXXXX or +2519XXXXXXXX).</div>
                                        <div class="form-text">Format: 09XXXXXXXX or +2519XXXXXXXX</div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="qualifications" class="form-label">Qualifications</label>
                                    <textarea class="form-control" id="qualifications" name="qualifications" rows="3"><?php echo htmlspecialchars($teacher_data['qualifications'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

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
                                        <div class="invalid-feedback" id="password-error">Password must be at least 8 characters with letters and numbers.</div>
                                        <div class="form-text validation-error" id="password-hint">Minimum 8 characters with letters and numbers</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="confirm_password" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                        <div class="invalid-feedback" id="confirm-password-error">Passwords do not match.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <!-- Updated cancel button to use dynamic referrer -->
                        <a href="<?php echo htmlspecialchars($referrer); ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-1"></i> Update User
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
            
            // Validation functions
            function validateEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
            
            function validateEthiopianPhone(phone) {
    if (!phone) return true; // Phone is optional
    
    // Clean the phone number by removing spaces and dashes
    const cleanedPhone = phone.replace(/[\s\-]/g, '');
    
    // Ethiopian phone regex: 
    // 09XXXXXXXX (10 digits starting with 09)
    // +2519XXXXXXXX (13 digits starting with +2519)
    const re = /^(09\d{8}|\+2519\d{8})$/;
    return re.test(cleanedPhone);
}
            
            function validateStudentAge(dateOfBirth) {
                if (!dateOfBirth) return false;
                
                const dob = new Date(dateOfBirth);
                const today = new Date();
                const age = today.getFullYear() - dob.getFullYear();
                const monthDiff = today.getMonth() - dob.getMonth();
                
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                    return age - 1 >= 4;
                }
                return age >= 4;
            }
            
            function validatePassword(password) {
                if (!password) return true; // Password is optional
                return password.length >= 8 && /\d/.test(password) && /[a-zA-Z]/.test(password);
            }
            
            // Check username uniqueness via AJAX
            function checkUsernameUnique(username, userId) {
                return new Promise((resolve) => {
                    $.ajax({
                        url: '../includes/check_username.php',
                        type: 'POST',
                        data: {
                            username: username,
                            user_id: userId,
                            action: 'edit'
                        },
                        success: function(response) {
                            resolve(response === 'available');
                        },
                        error: function() {
                            resolve(true); // If server error, allow submission
                        }
                    });
                });
            }
            
            // Real-time validation
            $('#username').on('blur', function() {
                const username = $(this).val().trim();
                const userId = <?php echo $user_id; ?>;
                
                if (username) {
                    $(this).removeClass('is-invalid');
                    $('#username-error').text('Please enter username.');
                    
                    // Check uniqueness
                    checkUsernameUnique(username, userId).then(isAvailable => {
                        if (!isAvailable) {
                            $(this).addClass('is-invalid');
                            $('#username-error').text('Username already exists. Please choose a different username.');
                        }
                    });
                }
            });
            
            $('#email').on('blur', function() {
                const email = $(this).val().trim();
                if (email && !validateEmail(email)) {
                    $(this).addClass('is-invalid');
                    $('#email-error').text('Please enter a valid email address.');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            
            $('#date_of_birth').on('change', function() {
                const dob = $(this).val();
                if (dob && !validateStudentAge(dob)) {
                    $(this).addClass('is-invalid');
                    $('#dob-error').text('Student must be at least 4 years old.');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            
            // Phone validation for student
            $('#phone, #guardian_phone').on('blur', function() {
                const phone = $(this).val().trim();
                const fieldId = $(this).attr('id');
                const errorId = fieldId === 'phone' ? 'phone-error' : 'guardian-phone-error';
                
                if (phone && !validateEthiopianPhone(phone)) {
                    $(this).addClass('is-invalid');
                    $(`#${errorId}`).text('Please enter a valid Ethiopian phone number (09XXXXXXXX or +2519XXXXXXXX).');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            
            // Phone validation for teacher
            $('#teacher_phone').on('blur', function() {
                const phone = $(this).val().trim();
                if (phone && !validateEthiopianPhone(phone)) {
                    $(this).addClass('is-invalid');
                    $('#teacher-phone-error').text('Please enter a valid Ethiopian phone number (09XXXXXXXX or +2519XXXXXXXX).');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            
            // Password validation
            $('#password').on('input', function() {
                const password = $(this).val();
                if (password) {
                    if (!validatePassword(password)) {
                        $(this).addClass('is-invalid');
                        $('#password-hint').addClass('validation-error');
                    } else {
                        $(this).removeClass('is-invalid');
                        $('#password-hint').removeClass('validation-error');
                        
                        // Check if confirm password matches
                        const confirmPassword = $('#confirm_password').val();
                        if (confirmPassword && password !== confirmPassword) {
                            $('#confirm_password').addClass('is-invalid');
                        } else {
                            $('#confirm_password').removeClass('is-invalid');
                        }
                    }
                } else {
                    $(this).removeClass('is-invalid');
                    $('#password-hint').removeClass('validation-error');
                }
            });
            
            $('#confirm_password').on('input', function() {
                const password = $('#password').val();
                const confirmPassword = $(this).val();
                
                if (password && confirmPassword && password !== confirmPassword) {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            
            // Form submission validation
            $('#editUserForm').submit(async function(e) {
                e.preventDefault();
                
                let isValid = true;
                const userId = <?php echo $user_id; ?>;
                
                // Check required fields
                $('input[required], select[required]').each(function() {
                    const value = $(this).val();
                    if (!value || value === '') {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });
                
                // Validate email
                const email = $('#email').val().trim();
                if (email && !validateEmail(email)) {
                    $('#email').addClass('is-invalid');
                    $('#email-error').text('Please enter a valid email address.');
                    isValid = false;
                }
                
                // Check username uniqueness
                const username = $('#username').val().trim();
                if (username) {
                    const isUnique = await checkUsernameUnique(username, userId);
                    if (!isUnique) {
                        $('#username').addClass('is-invalid');
                        $('#username-error').text('Username already exists. Please choose a different username.');
                        isValid = false;
                    }
                }
                
                // Validate student age if student
                const role = $('#role').val();
                if (role === 'student') {
                    const dob = $('#date_of_birth').val();
                    if (dob && !validateStudentAge(dob)) {
                        $('#date_of_birth').addClass('is-invalid');
                        $('#dob-error').text('Student must be at least 4 years old.');
                        isValid = false;
                    }
                }
                
                // Validate Ethiopian phone numbers
                if (role === 'student') {
                    const phone = $('#phone').val().trim();
                    const guardianPhone = $('#guardian_phone').val().trim();
                    
                    if (phone && !validateEthiopianPhone(phone)) {
                        $('#phone').addClass('is-invalid');
                        isValid = false;
                    }
                    
                    if (guardianPhone && !validateEthiopianPhone(guardianPhone)) {
                        $('#guardian_phone').addClass('is-invalid');
                        isValid = false;
                    }
                } else if (role === 'teacher') {
                    const teacherPhone = $('#teacher_phone').val().trim();
                    if (teacherPhone && !validateEthiopianPhone(teacherPhone)) {
                        $('#teacher_phone').addClass('is-invalid');
                        isValid = false;
                    }
                }
                
                // Validate password if provided
                const password = $('#password').val();
                const confirmPassword = $('#confirm_password').val();
                
                if (password) {
                    if (!validatePassword(password)) {
                        $('#password').addClass('is-invalid');
                        $('#password-hint').addClass('validation-error');
                        isValid = false;
                    }
                    
                    if (password !== confirmPassword) {
                        $('#confirm_password').addClass('is-invalid');
                        isValid = false;
                    }
                }
                
                if (isValid) {
                    // Show loading state
                    $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Updating...');
                    
                    // Submit the form
                    this.submit();
                } else {
                    // Scroll to first error
                    $('html, body').animate({
                        scrollTop: $('.is-invalid').first().offset().top - 100
                    }, 500);
                }
            });
            
            // Real-time validation on input
            $('input[required], select[required]').on('input change', function() {
                if ($(this).val()) {
                    $(this).removeClass('is-invalid');
                }
            });
        });
    </script>
</body>
</html>
