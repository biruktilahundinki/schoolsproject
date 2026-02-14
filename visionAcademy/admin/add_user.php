<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR]);

// Set page title
$pageTitle = "Add New User";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$formData = [
    'username' => '',
    'email' => '',
    'first_name' => '',
    'last_name' => '',
    'role' => '',
    'date_of_birth' => '',
    'gender' => '',
    'address' => '',
    'phone' => '',
    'class_id' => '',
    'section_id' => '',
    'enrollment_date' => date('Y-m-d'),
    'qualifications' => '',
    'date_of_hire' => date('Y-m-d'),
    'guardian_name' => '',
    'guardian_phone' => '',
    'guardian_relation' => '',
    'profile_picture' => ''
];

$errors = [];
$message = '';
$message_type = '';
$temp_password = ''; // Store temp password to display on screen
$created_username = ''; // Store username to display on screen

// Get classes and sections for student form
$classes = [];
$sections = [];
try {
    $stmt = $pdo->query("SELECT id, class_name FROM classes ORDER BY class_numeric");
    $classes = $stmt->fetchAll();
    
    $stmt = $pdo->query("SELECT id, section_name FROM sections ORDER BY section_name");
    $sections = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes/sections: " . $e->getMessage());
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input data
    foreach ($formData as $key => $value) {
        if (isset($_POST[$key])) {
            $formData[$key] = sanitizeInput($_POST[$key]);
        }
    }
    
    // Handle role-specific field names
    if ($_POST['role'] === 'student') {
        if (isset($_POST['student_dob'])) $formData['date_of_birth'] = sanitizeInput($_POST['student_dob']);
        if (isset($_POST['student_gender'])) $formData['gender'] = sanitizeInput($_POST['student_gender']);
        if (isset($_POST['student_address'])) $formData['address'] = sanitizeInput($_POST['student_address']);
        if (isset($_POST['student_phone'])) $formData['phone'] = sanitizeInput($_POST['student_phone']);
    } elseif ($_POST['role'] === 'teacher') {
        if (isset($_POST['teacher_dob'])) $formData['date_of_birth'] = sanitizeInput($_POST['teacher_dob']);
        if (isset($_POST['teacher_gender'])) $formData['gender'] = sanitizeInput($_POST['teacher_gender']);
        if (isset($_POST['teacher_address'])) $formData['address'] = sanitizeInput($_POST['teacher_address']);
        if (isset($_POST['teacher_phone'])) $formData['phone'] = sanitizeInput($_POST['teacher_phone']);
    } elseif ($_POST['role'] === 'parent') {
        if (isset($_POST['parent_phone'])) $formData['phone'] = sanitizeInput($_POST['parent_phone']);
        if (isset($_POST['parent_address'])) $formData['address'] = sanitizeInput($_POST['parent_address']);
    }
    
    // Validate required fields
    if (empty($formData['username'])) {
        $errors['username'] = 'Username is required';
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $formData['username'])) {
        $errors['username'] = 'Username must be 3-20 characters (letters, numbers, underscores only)';
    }
    
    if (empty($formData['email'])) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    if (empty($formData['first_name'])) {
        $errors['first_name'] = 'First name is required';
    }
    
    if (empty($formData['last_name'])) {
        $errors['last_name'] = 'Last name is required';
    }
    
    if (empty($formData['role'])) {
        $errors['role'] = 'Role is required';
    } elseif (!in_array($formData['role'], [ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER, ROLE_TEACHER, ROLE_STUDENT, ROLE_PARENT])) {
        $errors['role'] = 'Invalid role selected';
    }
    
    // Role-specific validations
    if ($formData['role'] === ROLE_STUDENT) {
        if (empty($formData['date_of_birth'])) {
            $errors['date_of_birth'] = 'Date of birth is required';
        }
        if (empty($formData['gender'])) {
            $errors['gender'] = 'Gender is required';
        }
    }
    
    if ($formData['role'] === ROLE_TEACHER) {
    }
    
    if ($formData['role'] === ROLE_PARENT) {
        if (empty($formData['phone'])) {
            $errors['phone'] = 'Phone number is required for parent';
        }
    }
    
    // Check for duplicate username and email
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$formData['username'], $formData['email']]);
        if ($stmt->rowCount() > 0) {
            $errors['general'] = 'Username or email already exists';
        }
    } catch (PDOException $e) {
        $errors['general'] = 'Error checking user existence: ' . $e->getMessage();
    }
    
    // If no errors, proceed with user creation
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Generate temporary password (first 6 chars of email + random number)
            $temp_password = substr($formData['email'], 0, 6) . rand(100, 999);
            $hashed_password = password_hash($temp_password, PASSWORD_DEFAULT);
            
            // Insert into users table
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password, first_name, last_name, role, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'active')
            ");
            $stmt->execute([
                $formData['username'],
                $formData['email'],
                $hashed_password,
                $formData['first_name'],
                $formData['last_name'],
                $formData['role']
            ]);
            
            $user_id = $pdo->lastInsertId();
            
            // Insert into role-specific table
            if ($formData['role'] === ROLE_STUDENT) {
                $stmt = $pdo->prepare("
                    INSERT INTO students (user_id, date_of_birth, gender, address, phone, 
                                         guardian_name, guardian_phone, guardian_relation, 
                                         class_id, section_id, enrollment_date)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $user_id,
                    $formData['date_of_birth'],
                    $formData['gender'],
                    $formData['address'],
                    $formData['phone'],
                    $formData['guardian_name'],
                    $formData['guardian_phone'],
                    $formData['guardian_relation'],
                    $formData['class_id'] ?: null,
                    $formData['section_id'] ?: null,
                    $formData['enrollment_date']
                ]);
            } elseif ($formData['role'] === ROLE_TEACHER) {
                $stmt = $pdo->prepare("
                    INSERT INTO teachers (user_id, date_of_birth, gender, address, phone, 
                                         qualifications, date_of_hire)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $user_id,
                    $formData['date_of_birth'],
                    $formData['gender'],
                    $formData['address'],
                    $formData['phone'],
                    $formData['qualifications'],
                    $formData['date_of_hire']
                ]);
            } elseif ($formData['role'] === ROLE_PARENT) {
                $stmt = $pdo->prepare("
                    INSERT INTO parents (user_id, first_name, last_name, phone, email, occupation, address, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'active')
                ");
                $stmt->execute([
                    $user_id,
                    $formData['first_name'],
                    $formData['last_name'],
                    $formData['phone'],
                    $formData['email'],
                    isset($_POST['parent_occupation']) ? sanitizeInput($_POST['parent_occupation']) : '',
                    $formData['address']
                ]);
            }
            
            // Commit database transaction
            $pdo->commit();
            
            $created_username = $formData['username'];
            
            // Log activity
            logActivity('create_user', 'users', $user_id, null, [
                'username' => $formData['username'],
                'email' => $formData['email'],
                'role' => $formData['role']
            ]);
            
            $message = "User created successfully! Please share these credentials with the user:<br>
                       <strong>Username:</strong> " . htmlspecialchars($formData['username']) . "<br>
                       <strong>Temporary Password:</strong> " . htmlspecialchars($temp_password) . "<br>
                       <strong>Email:</strong> " . htmlspecialchars($formData['email']);
            $message_type = "success";
            
            // Clear form data
            $formData = array_fill_keys(array_keys($formData), '');
            $formData['role'] = ''; // Keep role empty to reset form
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors['general'] = "Error creating user: " . $e->getMessage();
            error_log("User creation error: " . $e->getMessage());
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors['general'] = "Error creating user: " . $e->getMessage();
            error_log("User creation error: " . $e->getMessage());
        }
    }
    
    if (!empty($errors)) {
        $message = isset($errors['general']) ? $errors['general'] : 'Please correct the errors below.';
        $message_type = "danger";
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
        .form-section {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .section-title {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #0d6efd;
        }
        
        .required-field::after {
            content: " *";
            color: #dc3545;
        }
        
        .role-specific {
            display: none;
        }
        
        .password-note {
            background-color: #e7f3ff;
            border-left: 4px solid #0d6efd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .card {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            border: none;
        }
        
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
        
        .is-invalid {
            border-color: #dc3545;
        }
        
        .invalid-feedback {
            display: block;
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">Add New User</h2>
                    <a href="manage_users.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Users
                    </a>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($message)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                    <?php if ($message_type == 'success'): ?>
                        <h5><i class="fas fa-check-circle me-2"></i>User Created Successfully!</h5>
                    <?php else: ?>
                        <h5><i class="fas fa-exclamation-triangle me-2"></i>Error</h5>
                    <?php endif; ?>
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <div class="password-note">
                            <h6><i class="fas fa-info-circle me-2"></i>Demo Mode - Credentials Display</h6>
                            <p class="mb-0">After successful user creation, login credentials will be displayed on screen. Please share these credentials with the user. They can change their password after first login.</p>
                        </div>

                        <form method="POST" action="" id="userForm" enctype="multipart/form-data">
                            <!-- Basic Information Section -->
                            <div class="form-section">
                                <h4 class="section-title">Basic Information</h4>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="username" class="form-label required-field">Username</label>
                                        <input type="text" class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>" 
                                               id="username" name="username" value="<?php echo htmlspecialchars($formData['username']); ?>" 
                                               required pattern="[a-zA-Z0-9_]{3,20}">
                                        <?php if (isset($errors['username'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['username']; ?></div>
                                        <?php else: ?>
                                            <div class="form-text">3-20 characters, letters, numbers, and underscores only</div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="email" class="form-label required-field">Email Address</label>
                                        <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                               id="email" name="email" value="<?php echo htmlspecialchars($formData['email']); ?>" required>
                                        <?php if (isset($errors['email'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="first_name" class="form-label required-field">First Name</label>
                                        <input type="text" class="form-control <?php echo isset($errors['first_name']) ? 'is-invalid' : ''; ?>" 
                                               id="first_name" name="first_name" value="<?php echo htmlspecialchars($formData['first_name']); ?>" required>
                                        <?php if (isset($errors['first_name'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['first_name']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="last_name" class="form-label required-field">Last Name</label>
                                        <input type="text" class="form-control <?php echo isset($errors['last_name']) ? 'is-invalid' : ''; ?>" 
                                               id="last_name" name="last_name" value="<?php echo htmlspecialchars($formData['last_name']); ?>" required>
                                        <?php if (isset($errors['last_name'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['last_name']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="role" class="form-label required-field">Role</label>
                                        <select class="form-select <?php echo isset($errors['role']) ? 'is-invalid' : ''; ?>" 
                                                id="role" name="role" required>
                                            <option value="">Select Role</option>
                                            <option value="admin" <?php echo $formData['role'] === 'admin' ? 'selected' : ''; ?>>Administrator</option>
                                            <option value="director" <?php echo $formData['role'] === 'director' ? 'selected' : ''; ?>>Director</option>
                                            <option value="record_officer" <?php echo $formData['role'] === 'record_officer' ? 'selected' : ''; ?>>Record Officer</option>
                                            <option value="teacher" <?php echo $formData['role'] === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                                            <option value="student" <?php echo $formData['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                                            <option value="parent" <?php echo $formData['role'] === 'parent' ? 'selected' : ''; ?>>Parent</option>
                                        </select>
                                        <?php if (isset($errors['role'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['role']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="profile_picture" class="form-label">Profile Picture</label>
                                        <input type="file" class="form-control" id="profile_picture" name="profile_picture" 
                                               accept="image/*">
                                    </div>
                                </div>
                            </div>

                            <!-- Student Specific Fields -->
                            <div class="form-section role-specific" id="studentFields">
                                <h4 class="section-title">Student Information</h4>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="student_dob" class="form-label required-field">Date of Birth</label>
                                        <input type="date" class="form-control <?php echo isset($errors['date_of_birth']) ? 'is-invalid' : ''; ?>" 
                                               id="student_dob" name="student_dob" value="<?php echo htmlspecialchars($formData['date_of_birth']); ?>">
                                        <?php if (isset($errors['date_of_birth'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['date_of_birth']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="student_gender" class="form-label required-field">Gender</label>
                                        <select class="form-select <?php echo isset($errors['gender']) ? 'is-invalid' : ''; ?>" 
                                                id="student_gender" name="student_gender">
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo $formData['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo $formData['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                        <?php if (isset($errors['gender'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['gender']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="enrollment_date" class="form-label">Enrollment Date</label>
                                        <input type="date" class="form-control" 
                                               id="enrollment_date" name="enrollment_date" value="<?php echo htmlspecialchars($formData['enrollment_date']); ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="class_id" class="form-label">Class</label>
                                        <select class="form-select" id="class_id" name="class_id">
                                            <option value="">Select Class</option>
                                            <?php foreach ($classes as $class): ?>
                                            <option value="<?php echo $class['id']; ?>" 
                                                <?php echo $formData['class_id'] == $class['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($class['class_name']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="section_id" class="form-label">Section</label>
                                        <select class="form-select" id="section_id" name="section_id">
                                            <option value="">Select Section</option>
                                            <?php foreach ($sections as $section): ?>
                                            <option value="<?php echo $section['id']; ?>" 
                                                <?php echo $formData['section_id'] == $section['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($section['section_name']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="student_address" class="form-label">Address</label>
                                        <textarea class="form-control" id="student_address" name="student_address" 
                                                  rows="2"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="student_phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="student_phone" name="student_phone" 
                                               value="<?php echo htmlspecialchars($formData['phone']); ?>">
                                    </div>
                                </div>
                                
                                <h5 class="mt-4 mb-3">Guardian Information</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="guardian_name" class="form-label">Guardian Name</label>
                                        <input type="text" class="form-control" id="guardian_name" name="guardian_name" 
                                               value="<?php echo htmlspecialchars($formData['guardian_name']); ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="guardian_phone" class="form-label">Guardian Phone</label>
                                        <input type="tel" class="form-control" id="guardian_phone" name="guardian_phone" 
                                               value="<?php echo htmlspecialchars($formData['guardian_phone']); ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="guardian_relation" class="form-label">Relationship</label>
                                        <input type="text" class="form-control" id="guardian_relation" name="guardian_relation" 
                                               value="<?php echo htmlspecialchars($formData['guardian_relation']); ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="guardian_email" class="form-label">Guardian Email</label>
                                        <input type="email" class="form-control" id="guardian_email" name="guardian_email" 
                                               placeholder="Optional">
                                    </div>
                                </div>
                            </div>

                            <!-- Teacher Specific Fields -->
                            <div class="form-section role-specific" id="teacherFields">
                                <h4 class="section-title">Teacher Information</h4>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="teacher_dob" class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" 
                                               id="teacher_dob" name="teacher_dob" value="<?php echo htmlspecialchars($formData['date_of_birth']); ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="teacher_gender" class="form-label">Gender</label>
                                        <select class="form-select" id="teacher_gender" name="teacher_gender">
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo $formData['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo $formData['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="date_of_hire" class="form-label">Date of Hire</label>
                                        <input type="date" class="form-control" 
                                               id="date_of_hire" name="date_of_hire" value="<?php echo htmlspecialchars($formData['date_of_hire']); ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="teacher_department" class="form-label">Department/Subject</label>
                                        <input type="text" class="form-control" id="teacher_department" name="teacher_department" 
                                               placeholder="e.g., Mathematics, English, Science">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="teacher_experience" class="form-label">Years of Experience</label>
                                        <input type="number" class="form-control" id="teacher_experience" name="teacher_experience" 
                                               min="0" placeholder="e.g., 5">
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="qualifications" class="form-label">Qualifications</label>
                                        <textarea class="form-control" id="qualifications" name="qualifications" 
                                                  rows="3" placeholder="e.g., B.Sc in Mathematics, M.Ed"><?php echo htmlspecialchars($formData['qualifications']); ?></textarea>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="teacher_address" class="form-label">Address</label>
                                        <textarea class="form-control" id="teacher_address" name="teacher_address" 
                                                  rows="2"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="teacher_phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="teacher_phone" name="teacher_phone" 
                                               value="<?php echo htmlspecialchars($formData['phone']); ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="teacher_emergency_contact" class="form-label">Emergency Contact</label>
                                        <input type="tel" class="form-control" id="teacher_emergency_contact" name="teacher_emergency_contact" 
                                               placeholder="Optional">
                                    </div>
                                </div>
                            </div>

                            <!-- Parent Specific Fields -->
                            <div class="form-section role-specific" id="parentFields">
                                <h4 class="section-title">Parent Information</h4>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="parent_phone" class="form-label required-field">Phone Number</label>
                                        <input type="tel" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" 
                                               id="parent_phone" name="parent_phone" 
                                               value="<?php echo htmlspecialchars($formData['phone']); ?>"
                                               placeholder="+251911223344">
                                        <?php if (isset($errors['phone'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['phone']; ?></div>
                                        <?php endif; ?>
                                        <div class="form-text">Include country code (e.g., +251 for Ethiopia)</div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="parent_occupation" class="form-label">Occupation</label>
                                        <input type="text" class="form-control" id="parent_occupation" name="parent_occupation" 
                                               placeholder="e.g., Engineer, Teacher, Business Owner">
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="parent_address" class="form-label">Address</label>
                                        <textarea class="form-control" id="parent_address" name="parent_address" 
                                                  rows="2"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-user-plus me-2"></i> Create User
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary btn-lg ms-2">
                                        <i class="fas fa-undo me-2"></i> Reset Form
                                    </button>
                                </div>
                            </div>
                        </form>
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
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const studentFields = document.getElementById('studentFields');
            const teacherFields = document.getElementById('teacherFields');
            const parentFields = document.getElementById('parentFields');
            
            // Function to toggle role-specific fields
            function toggleRoleFields() {
                const role = roleSelect.value;
                
                // Hide all role-specific fields first
                studentFields.style.display = 'none';
                teacherFields.style.display = 'none';
                parentFields.style.display = 'none';
                
                // Remove required attributes from all role-specific fields
                document.querySelectorAll('#studentFields [required], #teacherFields [required], #parentFields [required]').forEach(field => {
                    field.removeAttribute('required');
                });
                
                // Show fields based on selected role and set required attributes
                if (role === 'student') {
                    studentFields.style.display = 'block';
                    document.getElementById('student_dob').setAttribute('required', 'required');
                    document.getElementById('student_gender').setAttribute('required', 'required');
                } else if (role === 'teacher') {
                    teacherFields.style.display = 'block';
                } else if (role === 'parent') {
                    parentFields.style.display = 'block';
                    document.getElementById('parent_phone').setAttribute('required', 'required');
                }
            }
            
            // Initial toggle based on current role
            toggleRoleFields();
            
            // Add event listener for role change
            roleSelect.addEventListener('change', toggleRoleFields);
            
            // Form validation
            document.getElementById('userForm').addEventListener('submit', function(e) {
                let isValid = true;
                const role = roleSelect.value;
                
                // Basic field validation
                const requiredFields = this.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    // Scroll to first error
                    const firstError = this.querySelector('.is-invalid');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
            
            // Remove validation styles when user starts typing
            document.querySelectorAll('input, select, textarea').forEach(field => {
                field.addEventListener('input', function() {
                    this.classList.remove('is-invalid');
                });
            });
        });
    </script>
    <script>
    // Ethiopian phone validation function
    function validateEthiopianPhoneJS(phone) {
        // Remove all non-digit characters except +
        const cleaned = phone.replace(/[^\d+]/g, '');
        
        // Check international format (+251 followed by 9 digits)
        if (/^\+251[1-59]\d{8}$/.test(cleaned)) {
            return true;
        }
        
        // Check local format (0 followed by 9 digits)
        if (/^0[1-59]\d{8}$/.test(cleaned)) {
            return true;
        }
        
        // Check for landline format variations
        if (/^\+251(11|22|33|44|55|66|77|88|99)\d{7}$/.test(cleaned)) {
            return true;
        }
        
        if (/^0(11|22|33|44|55|66|77|88|99)\d{7}$/.test(cleaned)) {
            return true;
        }
        
        return false;
    }
    
    // Date validation function
    function isValidDate(dateString) {
        const date = new Date(dateString);
        return date instanceof Date && !isNaN(date);
    }
    
    // Calculate age from date of birth
    function calculateAge(dateString) {
        const today = new Date();
        const birthDate = new Date(dateString);
        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        return age;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('role');
        const studentFields = document.getElementById('studentFields');
        const teacherFields = document.getElementById('teacherFields');
        const parentFields = document.getElementById('parentFields');
        
        // Function to toggle role-specific fields
        function toggleRoleFields() {
            const role = roleSelect.value;
            
            // Hide all role-specific fields first
            studentFields.style.display = 'none';
            teacherFields.style.display = 'none';
            parentFields.style.display = 'none';
            
            // Remove required attributes from all role-specific fields
            document.querySelectorAll('#studentFields [required], #teacherFields [required], #parentFields [required]').forEach(field => {
                field.removeAttribute('required');
            });
            
            // Show fields based on selected role and set required attributes
            if (role === 'student') {
                studentFields.style.display = 'block';
                document.getElementById('student_dob').setAttribute('required', 'required');
                document.getElementById('student_gender').setAttribute('required', 'required');
            } else if (role === 'teacher') {
                teacherFields.style.display = 'block';
            } else if (role === 'parent') {
                parentFields.style.display = 'block';
                document.getElementById('parent_phone').setAttribute('required', 'required');
            }
        }
        
        // Initial toggle based on current role
        toggleRoleFields();
        
        // Add event listener for role change
        roleSelect.addEventListener('change', toggleRoleFields);
        
        // Real-time validation for phone fields
        const phoneFields = ['student_phone', 'teacher_phone', 'parent_phone', 'guardian_phone'];
        phoneFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                field.addEventListener('blur', function() {
                    if (this.value.trim()) {
                        if (!validateEthiopianPhoneJS(this.value)) {
                            this.classList.add('is-invalid');
                            // Create or update feedback message
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'Please enter a valid Ethiopian phone number (e.g., +251911223344 or 0911223344)';
                        } else {
                            this.classList.remove('is-invalid');
                            const feedback = this.nextElementSibling;
                            if (feedback && feedback.classList.contains('invalid-feedback')) {
                                feedback.remove();
                            }
                        }
                    }
                });
            }
        });
        
        // Real-time validation for date of birth (student)
        const studentDobField = document.getElementById('student_dob');
        if (studentDobField) {
            studentDobField.addEventListener('change', function() {
                if (this.value) {
                    if (!isValidDate(this.value)) {
                        this.classList.add('is-invalid');
                        let feedback = this.nextElementSibling;
                        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            this.parentNode.appendChild(feedback);
                        }
                        feedback.textContent = 'Please enter a valid date';
                    } else {
                        const age = calculateAge(this.value);
                        if (age < 4) {
                            this.classList.add('is-invalid');
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'Student must be at least 4 years old';
                        } else if (age > 150) {
                            this.classList.add('is-invalid');
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'Date of birth seems invalid (exceeds 150 years)';
                        } else {
                            this.classList.remove('is-invalid');
                            const feedback = this.nextElementSibling;
                            if (feedback && feedback.classList.contains('invalid-feedback')) {
                                feedback.remove();
                            }
                        }
                    }
                }
            });
        }
        
        // Real-time validation for email
        const emailField = document.getElementById('email');
        if (emailField) {
            emailField.addEventListener('blur', function() {
                if (this.value.trim()) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(this.value)) {
                        this.classList.add('is-invalid');
                        let feedback = this.nextElementSibling;
                        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            this.parentNode.appendChild(feedback);
                        }
                        feedback.textContent = 'Please enter a valid email address';
                    } else {
                        this.classList.remove('is-invalid');
                        const feedback = this.nextElementSibling;
                        if (feedback && feedback.classList.contains('invalid-feedback')) {
                            feedback.remove();
                        }
                    }
                }
            });
        }
        
        // Form validation on submit
        document.getElementById('userForm').addEventListener('submit', function(e) {
            let isValid = true;
            const role = roleSelect.value;
            const today = new Date();
            
            // Basic required field validation
            const requiredFields = this.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                    let feedback = field.nextElementSibling;
                    if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                        feedback = document.createElement('div');
                        feedback.className = 'invalid-feedback';
                        field.parentNode.appendChild(feedback);
                    }
                    feedback.textContent = 'This field is required';
                }
            });
            
            // Additional validation based on role
            if (role === 'student') {
                const dobField = document.getElementById('student_dob');
                if (dobField && dobField.value) {
                    const age = calculateAge(dobField.value);
                    if (age < 4 || age > 150) {
                        isValid = false;
                        dobField.classList.add('is-invalid');
                    }
                }
                
                const phoneField = document.getElementById('student_phone');
                if (phoneField && phoneField.value && !validateEthiopianPhoneJS(phoneField.value)) {
                    isValid = false;
                    phoneField.classList.add('is-invalid');
                }
            }
            
            if (role === 'parent') {
                const parentPhoneField = document.getElementById('parent_phone');
                if (parentPhoneField && parentPhoneField.value && !validateEthiopianPhoneJS(parentPhoneField.value)) {
                    isValid = false;
                    parentPhoneField.classList.add('is-invalid');
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = this.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                
                // Show general error message
                if (!document.querySelector('.alert-danger')) {
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                    alertDiv.innerHTML = `
                        <h5><i class="fas fa-exclamation-triangle me-2"></i>Validation Error</h5>
                        Please correct the errors in the form before submitting.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    this.parentNode.insertBefore(alertDiv, this);
                }
            }
        });
        
        // Remove validation styles when user starts typing
        document.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('input', function() {
                this.classList.remove('is-invalid');
                const feedback = this.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.remove();
                }
            });
        });
    });
</script>
    
</body>
</html>
