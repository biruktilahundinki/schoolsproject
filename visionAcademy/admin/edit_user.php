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
$allowed_referrers = ['manage_users.php', '../record_officer/manage_students.php'];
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

// Validation helper functions
function validateEthiopianPhone($phone) {
    if (empty($phone)) {
        return true; // Empty is okay for optional fields
    }
    
    // Remove all non-digit characters except +
    $cleaned = preg_replace('/[^\d+]/', '', $phone);
    
    // Ethiopian phone number patterns:
    // 1. International format: +251XXXXXXXXX (12 digits with +251)
    // 2. Local format: 0XXXXXXXXX (10 digits starting with 0)
    // 3. Mobile numbers: +2519XXXXXXXX or 09XXXXXXXX (9 after country code or 0)
    
    // Check international format (+251 followed by 9 digits)
    if (preg_match('/^\+251[1-59]\d{8}$/', $cleaned)) {
        return true;
    }
    
    // Check local format (0 followed by 9 digits)
    if (preg_match('/^0[1-59]\d{8}$/', $cleaned)) {
        return true;
    }
    
    // Check for landline format variations
    if (preg_match('/^\+251(11|22|33|44|55|66|77|88|99)\d{7}$/', $cleaned)) {
        return true;
    }
    
    if (preg_match('/^0(11|22|33|44|55|66|77|88|99)\d{7}$/', $cleaned)) {
        return true;
    }
    
    return false;
}

function validateEmailFormat($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    
    $email_parts = explode('@', $email);
    if (count($email_parts) !== 2) {
        return false;
    }
    
    // Validate local part (more strict for login)
    if (!preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._%+-]*[a-zA-Z0-9]$/', $email_parts[0])) {
        return false;
    }
    
    // Validate domain part
    if (!preg_match('/^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email_parts[1])) {
        return false;
    }
    
    // Check for consecutive dots
    if (strpos($email_parts[0], '..') !== false || strpos($email_parts[1], '..') !== false) {
        return false;
    }
    
    return true;
}

function validateName($name) {
    // Allow letters, spaces, hyphens, and apostrophes
    if (!preg_match('/^[a-zA-Z\s\'-]+$/', $name)) {
        return false;
    }
    
    // Check length
    if (strlen(trim($name)) < 2) {
        return false;
    }
    
    // Check if it's not just spaces or special characters
    if (preg_match('/^[\s\'-]+$/', $name)) {
        return false;
    }
    
    return true;
}

function calculateAge($date_of_birth) {
    if (empty($date_of_birth)) {
        return 0;
    }
    
    $dob = new DateTime($date_of_birth);
    $today = new DateTime();
    return $today->diff($dob)->y;
}

// Get user data
try {
    $stmt = $pdo->prepare("
        SELECT u.* 
        FROM users u 
        WHERE u.id = ?
        LIMIT 1
    ");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header("Location: $referrer");
        exit();
    }
    
    // Get student data if user is a student
    if ($user['role'] === 'student') {
        $stmt = $pdo->prepare("
            SELECT id, date_of_birth, gender, 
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
        $stmt = $pdo->prepare("
            SELECT id, date_of_birth, gender, 
                   address, phone, qualifications, date_of_hire
            FROM teachers 
            WHERE user_id = ?
            LIMIT 1
        ");
        $stmt->execute([$user_id]);
        $teacher_record = $stmt->fetch();
        
        if ($teacher_record) {
            $teacher_data = [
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
    $status = sanitizeInput($_POST['status']);
    $errors = [];
    
    // ========== VALIDATION START ==========
    
    // 1. Validate required fields (no empty input)
    if (empty($first_name)) {
        $errors[] = "First name is required.";
    } elseif (!validateName($first_name)) {
        $errors[] = "First name can only contain letters, spaces, hyphens, and apostrophes (minimum 2 letters).";
    }
    
    if (empty($last_name)) {
        $errors[] = "Last name is required.";
    } elseif (!validateName($last_name)) {
        $errors[] = "Last name can only contain letters, spaces, hyphens, and apostrophes (minimum 2 letters).";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!validateEmailFormat($email)) {
        $errors[] = "Please enter a valid email address.";
    } elseif (strlen($email) > 100) {
        $errors[] = "Email cannot exceed 100 characters.";
    }
    
    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters long.";
    } elseif (strlen($username) > 30) {
        $errors[] = "Username cannot exceed 30 characters.";
    }
    
    // 2. Check for duplicate email (if changed)
    if ($email !== $user['email']) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->rowCount() > 0) {
                $errors[] = "Email already exists.";
            }
        } catch (PDOException $e) {
            error_log("Error checking email: " . $e->getMessage());
        }
    }
    
    // 3. Check for duplicate username (if changed)
    if ($username !== $user['username']) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
            $stmt->execute([$username, $user_id]);
            if ($stmt->rowCount() > 0) {
                $errors[] = "Username already exists.";
            }
        } catch (PDOException $e) {
            error_log("Error checking username: " . $e->getMessage());
        }
    }
    
    // 4. Validate password if provided
    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters long.";
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $errors[] = "Password must contain at least one uppercase letter.";
        } elseif (!preg_match('/[a-z]/', $password)) {
            $errors[] = "Password must contain at least one lowercase letter.";
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors[] = "Password must contain at least one number.";
        }
        
        if ($password !== $confirm_password) {
            $errors[] = "Passwords do not match.";
        }
    }
    
    // 5. Validate role-specific data
    if ($role === 'student') {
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
        
        // Check required fields
        if (empty($date_of_birth)) {
            $errors[] = "Student date of birth is required.";
        } elseif (calculateAge($date_of_birth) < 4) {
            $errors[] = "Student must be at least 4 years old.";
        } elseif (calculateAge($date_of_birth) > 150) {
            $errors[] = "Date of birth seems invalid (exceeds 150 years).";
        }
        
        if (empty($gender)) {
            $errors[] = "Student gender is required.";
        }
        
        if (empty($class_id)) {
            $errors[] = "Student class is required.";
        }
        
        if (empty($section_id)) {
            $errors[] = "Student section is required.";
        }
        
        if (empty($enrollment_date)) {
            $errors[] = "Enrollment date is required.";
        }
        
        // Validate phone numbers (if provided)
        if (!empty($phone) && !validateEthiopianPhone($phone)) {
            $errors[] = "Please enter a valid Ethiopian phone number for student.";
        }
        
        if (!empty($guardian_phone) && !validateEthiopianPhone($guardian_phone)) {
            $errors[] = "Please enter a valid Ethiopian phone number for guardian.";
        }
        
        // Validate address length (if provided)
        if (!empty($address) && strlen($address) > 500) {
            $errors[] = "Address cannot exceed 500 characters.";
        }
        
        // Validate enrollment date is not in the future
        if (!empty($enrollment_date)) {
            $enrollmentDate = new DateTime($enrollment_date);
            $today = new DateTime();
            if ($enrollmentDate > $today) {
                $errors[] = "Enrollment date cannot be in the future.";
            }
        }
        
    } elseif ($role === 'teacher') {
        $date_of_birth = sanitizeInput($_POST['teacher_dob']);
        $gender = sanitizeInput($_POST['teacher_gender']);
        $address = sanitizeInput($_POST['teacher_address']);
        $phone = sanitizeInput($_POST['teacher_phone']);
        $qualifications = sanitizeInput($_POST['qualifications']);
        $date_of_hire = sanitizeInput($_POST['date_of_hire']);
        
        // Check required fields
        if (empty($date_of_birth)) {
            $errors[] = "Teacher date of birth is required.";
        } elseif (calculateAge($date_of_birth) < 18) {
            $errors[] = "Teacher must be at least 18 years old.";
        } elseif (calculateAge($date_of_birth) > 150) {
            $errors[] = "Date of birth seems invalid (exceeds 150 years).";
        }
        
        if (empty($gender)) {
            $errors[] = "Teacher gender is required.";
        }
        
        if (empty($date_of_hire)) {
            $errors[] = "Date of hire is required.";
        }
        
        // Validate phone number (if provided)
        if (!empty($phone) && !validateEthiopianPhone($phone)) {
            $errors[] = "Please enter a valid Ethiopian phone number for teacher.";
        }
        
        // Validate qualifications length
        if (!empty($qualifications) && strlen($qualifications) > 500) {
            $errors[] = "Qualifications cannot exceed 500 characters.";
        }
        
        // Validate hire date is not in the future
        if (!empty($date_of_hire)) {
            $hireDate = new DateTime($date_of_hire);
            $today = new DateTime();
            if ($hireDate > $today) {
                $errors[] = "Date of hire cannot be in the future.";
            }
        }
    }
    
    // ========== VALIDATION END ==========
    
    // If no validation errors, proceed with update
    if (empty($errors)) {
        try {
            // Begin transaction
            $pdo->beginTransaction();
            
            // Update user basic info
            $stmt = $pdo->prepare("
                UPDATE users 
                SET first_name = ?, last_name = ?, email = ?, username = ?, role = ?, status = ?, updated_at = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$first_name, $last_name, $email, $username, $role, $status, $user_id]);
            
            // Handle password update if provided
            if (!empty($_POST['password'])) {
                $password = $_POST['password'];
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_password, $user_id]);
            }
            
            // Handle role-specific data
            if ($role === 'student') {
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
                
                $checkStmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ? LIMIT 1");
                $checkStmt->execute([$user_id]);
                $studentExists = $checkStmt->fetch();
                
                if ($studentExists) {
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
                } else {
                    $stmt = $pdo->prepare("
                        INSERT INTO students 
                        (user_id, date_of_birth, gender, address, phone, 
                         guardian_name, guardian_phone, guardian_relation, 
                         class_id, section_id, enrollment_date)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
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
                $date_of_birth = sanitizeInput($_POST['teacher_dob']);
                $gender = sanitizeInput($_POST['teacher_gender']);
                $address = sanitizeInput($_POST['teacher_address']);
                $phone = sanitizeInput($_POST['teacher_phone']);
                $qualifications = sanitizeInput($_POST['qualifications']);
                $date_of_hire = sanitizeInput($_POST['date_of_hire']);
                
                // Check if teacher record exists before deciding to update or insert
                $checkStmt = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ? LIMIT 1");
                $checkStmt->execute([$user_id]);
                $teacherExists = $checkStmt->fetch();
                
                if ($teacherExists) {
                    $stmt = $pdo->prepare("
                        UPDATE teachers 
                        SET date_of_birth = ?, gender = ?, address = ?, phone = ?, 
                            qualifications = ?, date_of_hire = ?
                        WHERE user_id = ?
                    ");
                    $stmt->execute([
                        $date_of_birth, $gender, $address, $phone, 
                        $qualifications, $date_of_hire, $user_id
                    ]);
                } else {
                    $stmt = $pdo->prepare("
                        INSERT INTO teachers 
                        (user_id, date_of_birth, gender, address, phone, 
                         qualifications, date_of_hire)
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                    ");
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
            $stmt = $pdo->prepare("
                SELECT u.* 
                FROM users u 
                WHERE u.id = ?
            ");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
            // Refresh student/teacher data based on new role
            if ($role === 'student') {
                $stmt = $pdo->prepare("
                    SELECT id, date_of_birth, gender, 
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
            } elseif ($role === 'teacher') {
                $stmt = $pdo->prepare("
                    SELECT id, date_of_birth, gender, 
                           address, phone, qualifications, date_of_hire
                    FROM teachers 
                    WHERE user_id = ?
                    LIMIT 1
                ");
                $stmt->execute([$user_id]);
                $teacher_record = $stmt->fetch();
                
                if ($teacher_record) {
                    $teacher_data = [
                        'date_of_birth' => $teacher_record['date_of_birth'],
                        'gender' => $teacher_record['gender'],
                        'address' => $teacher_record['address'],
                        'phone' => $teacher_record['phone'],
                        'qualifications' => $teacher_record['qualifications'],
                        'date_of_hire' => $teacher_record['date_of_hire']
                    ];
                }
            }
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Error updating user: " . $e->getMessage());
            $errorMessage = "Error updating user. Please check all required fields are filled correctly.";
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("Validation error: " . $e->getMessage());
            $errorMessage = $e->getMessage();
        }
    } else {
        // Display validation errors
        $errorMessage = implode("<br>", $errors);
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
        
        .is-invalid {
            border-color: #dc3545;
        }
        
        .invalid-feedback {
            display: block;
            color: #dc3545;
        }
        
        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 2px;
            transition: all 0.3s;
        }
        
        .strength-weak { background-color: #dc3545; width: 25%; }
        .strength-fair { background-color: #fd7e14; width: 50%; }
        .strength-good { background-color: #ffc107; width: 75%; }
        .strength-strong { background-color: #198754; width: 100%; }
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
                        <img src="<?php echo !empty($user['profile_picture']) ? PROFILE_PIC_PATH . $user['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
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
                                        <label for="first_name" class="form-label required">First Name *</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" 
                                               value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label required">Last Name *</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                               value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label required">Email Address *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                        <div class="form-text">Must be a valid email address</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="username" class="form-label required">Username *</label>
                                        <input type="text" class="form-control" id="username" name="username" 
                                               value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                        <div class="form-text">3-30 characters, letters, numbers, dots, hyphens, underscores</div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h5>Account Settings</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="role" class="form-label required">Role *</label>
                                        <select class="form-select" id="role" name="role" required>
                                            <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Administrator</option>
                                            <option value="director" <?php echo $user['role'] === 'director' ? 'selected' : ''; ?>>Director</option>
                                            <option value="record_officer" <?php echo $user['role'] === 'record_officer' ? 'selected' : ''; ?>>Record Officer</option>
                                            <option value="teacher" <?php echo $user['role'] === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                                            <option value="student" <?php echo $user['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="status" class="form-label required">Status *</label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                            <option value="inactive" <?php echo $user['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                            <option value="suspended" <?php echo $user['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                        </select>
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
                                    <div class="col-md-6 mb-3">
                                        <label for="enrollment_date" class="form-label required">Enrollment Date *</label>
                                        <input type="date" class="form-control" id="enrollment_date" name="enrollment_date" 
                                               value="<?php echo htmlspecialchars($student_data['enrollment_date'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="date_of_birth" class="form-label required">Date of Birth *</label>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                                               value="<?php echo htmlspecialchars($student_data['date_of_birth'] ?? ''); ?>" required>
                                        <div class="form-text">Student must be at least 4 years old</div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="gender" class="form-label required">Gender *</label>
                                        <select class="form-select" id="gender" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo ($student_data['gender'] ?? '') === 'male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo ($student_data['gender'] ?? '') === 'female' ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="class_id" class="form-label required">Class *</label>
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
                                    <div class="col-md-6 mb-3">
                                        <label for="section_id" class="form-label required">Section *</label>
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
                                </div>
                                
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="2" 
                                              maxlength="500"><?php echo htmlspecialchars($student_data['address'] ?? ''); ?></textarea>
                                    <div class="form-text">Maximum 500 characters</div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="<?php echo htmlspecialchars($student_data['phone'] ?? ''); ?>"
                                               placeholder="+251911223344 or 0911223344">
                                        <div class="form-text">Ethiopian phone number format</div>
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
                                           placeholder="+251911223344 or 0911223344">
                                    <div class="form-text">Ethiopian phone number format</div>
                                </div>
                            </div>
                            
                            <?php elseif ($user['role'] === 'teacher'): ?>
                            <div class="form-section">
                                <h5>Teacher Information</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="date_of_hire" class="form-label required">Date of Hire *</label>
                                        <input type="date" class="form-control" id="date_of_hire" name="date_of_hire" 
                                               value="<?php echo htmlspecialchars($teacher_data['date_of_hire'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="teacher_dob" class="form-label required">Date of Birth *</label>
                                        <input type="date" class="form-control" id="teacher_dob" name="teacher_dob" 
                                               value="<?php echo htmlspecialchars($teacher_data['date_of_birth'] ?? ''); ?>" required>
                                        <div class="form-text">Teacher must be at least 18 years old</div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="teacher_gender" class="form-label required">Gender *</label>
                                        <select class="form-select" id="teacher_gender" name="teacher_gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo ($teacher_data['gender'] ?? '') === 'male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo ($teacher_data['gender'] ?? '') === 'female' ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="teacher_address" class="form-label">Address</label>
                                        <textarea class="form-control" id="teacher_address" name="teacher_address" rows="2"
                                                  maxlength="500"><?php echo htmlspecialchars($teacher_data['address'] ?? ''); ?></textarea>
                                        <div class="form-text">Maximum 500 characters</div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="teacher_phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="teacher_phone" name="teacher_phone" 
                                               value="<?php echo htmlspecialchars($teacher_data['phone'] ?? ''); ?>"
                                               placeholder="+251911223344 or 0911223344">
                                        <div class="form-text">Ethiopian phone number format</div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="qualifications" class="form-label">Qualifications</label>
                                    <textarea class="form-control" id="qualifications" name="qualifications" rows="3"
                                              maxlength="500"><?php echo htmlspecialchars($teacher_data['qualifications'] ?? ''); ?></textarea>
                                    <div class="form-text">Maximum 500 characters</div>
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
                                        <div class="password-strength" id="passwordStrength"></div>
                                        <div class="form-text">Minimum 8 characters with uppercase, lowercase, and number</div>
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
                        <!-- Updated cancel button to use dynamic referrer -->
                        <a href="<?php echo htmlspecialchars($referrer); ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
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
        // Ethiopian phone validation function
        function validateEthiopianPhoneJS(phone) {
            if (!phone.trim()) return true; // Empty is okay
            
            const cleaned = phone.replace(/[^\d+]/g, '');
            
            // Check international format (+251 followed by 9 digits)
            if (/^\+251[1-59]\d{8}$/.test(cleaned)) return true;
            
            // Check local format (0 followed by 9 digits)
            if (/^0[1-59]\d{8}$/.test(cleaned)) return true;
            
            // Check for landline format variations
            if (/^\+251(11|22|33|44|55|66|77|88|99)\d{7}$/.test(cleaned)) return true;
            if (/^0(11|22|33|44|55|66|77|88|99)\d{7}$/.test(cleaned)) return true;
            
            return false;
        }
        
        // Email validation function
        function validateEmailJS(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) return false;
            
            const emailParts = email.split('@');
            if (emailParts.length !== 2) return false;
            
            // Validate local part
            const localPartRegex = /^[a-zA-Z0-9][a-zA-Z0-9._%+-]*[a-zA-Z0-9]$/;
            if (!localPartRegex.test(emailParts[0])) return false;
            
            // Validate domain part
            const domainRegex = /^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            if (!domainRegex.test(emailParts[1])) return false;
            
            // Check for consecutive dots
            if (emailParts[0].includes('..') || emailParts[1].includes('..')) return false;
            
            return true;
        }
        
        // Name validation function
        function validateNameJS(name) {
            const nameRegex = /^[a-zA-Z\s'-]+$/;
            if (!nameRegex.test(name)) return false;
            
            if (name.trim().length < 2) return false;
            
            const invalidRegex = /^[\s'-]+$/;
            if (invalidRegex.test(name)) return false;
            
            return true;
        }
        
        // Calculate age from date of birth
        function calculateAge(dateString) {
            if (!dateString) return 0;
            const today = new Date();
            const birthDate = new Date(dateString);
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            return age;
        }
        
        // Password strength checker
        function checkPasswordStrength(password) {
            let strength = 0;
            
            // Length check
            if (password.length >= 8) strength++;
            
            // Lowercase check
            if (/[a-z]/.test(password)) strength++;
            
            // Uppercase check
            if (/[A-Z]/.test(password)) strength++;
            
            // Number check
            if (/[0-9]/.test(password)) strength++;
            
            // Special character check
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            return strength;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirm_password');
            const passwordStrength = document.getElementById('passwordStrength');
            const phoneInput = document.getElementById('phone');
            const guardianPhoneInput = document.getElementById('guardian_phone');
            const teacherPhoneInput = document.getElementById('teacher_phone');
            const emailInput = document.getElementById('email');
            const firstNameInput = document.getElementById('first_name');
            const lastNameInput = document.getElementById('last_name');
            const usernameInput = document.getElementById('username');
            const studentDobInput = document.getElementById('date_of_birth');
            const teacherDobInput = document.getElementById('teacher_dob');
            const enrollmentDateInput = document.getElementById('enrollment_date');
            const hireDateInput = document.getElementById('date_of_hire');
            const roleSelect = document.getElementById('role');
            
            // Password strength indicator
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    const strength = checkPasswordStrength(password);
                    
                    // Update strength indicator
                    passwordStrength.className = 'password-strength';
                    if (password.length === 0) {
                        passwordStrength.style.width = '0';
                    } else if (strength <= 1) {
                        passwordStrength.className += ' strength-weak';
                    } else if (strength === 2) {
                        passwordStrength.className += ' strength-fair';
                    } else if (strength === 3) {
                        passwordStrength.className += ' strength-good';
                    } else {
                        passwordStrength.className += ' strength-strong';
                    }
                });
            }
            
            // Real-time phone validation
            function setupPhoneValidation(input) {
                if (!input) return;
                
                input.addEventListener('blur', function() {
                    if (this.value.trim()) {
                        if (!validateEthiopianPhoneJS(this.value)) {
                            this.classList.add('is-invalid');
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
            
            setupPhoneValidation(phoneInput);
            setupPhoneValidation(guardianPhoneInput);
            setupPhoneValidation(teacherPhoneInput);
            
            // Real-time email validation
            if (emailInput) {
                emailInput.addEventListener('blur', function() {
                    if (this.value.trim()) {
                        if (!validateEmailJS(this.value)) {
                            this.classList.add('is-invalid');
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'Please enter a valid email address';
                        } else if (this.value.length > 100) {
                            this.classList.add('is-invalid');
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'Email cannot exceed 100 characters';
                        } else {
                            this.classList.remove('is-invalid');
                            const feedback = this.nextElementSibling;
                            if (feedback && feedback.classList.contains('invalid-feedback')) {
                                feedback.remove();
                            }
                        }
                    } else {
                        // Show error for empty required field
                        this.classList.add('is-invalid');
                        let feedback = this.nextElementSibling;
                        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            this.parentNode.appendChild(feedback);
                        }
                        feedback.textContent = 'Email is required';
                    }
                });
            }
            
            // Real-time name validation
            if (firstNameInput) {
                firstNameInput.addEventListener('blur', function() {
                    if (this.value.trim()) {
                        if (!validateNameJS(this.value)) {
                            this.classList.add('is-invalid');
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'First name can only contain letters, spaces, hyphens, and apostrophes (minimum 2 letters)';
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
            
            if (lastNameInput) {
                lastNameInput.addEventListener('blur', function() {
                    if (this.value.trim()) {
                        if (!validateNameJS(this.value)) {
                            this.classList.add('is-invalid');
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'Last name can only contain letters, spaces, hyphens, and apostrophes (minimum 2 letters)';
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
            
            // Real-time username validation
            if (usernameInput) {
                usernameInput.addEventListener('blur', function() {
                    if (this.value.trim()) {
                        if (this.value.length < 3) {
                            this.classList.add('is-invalid');
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'Username must be at least 3 characters long';
                        } else if (this.value.length > 30) {
                            this.classList.add('is-invalid');
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'Username cannot exceed 30 characters';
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
            
            // Student age validation (must be at least 4 years)
            if (studentDobInput) {
                studentDobInput.addEventListener('change', function() {
                    if (this.value) {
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
                });
            }
            
            // Teacher age validation (must be at least 18 years)
            if (teacherDobInput) {
                teacherDobInput.addEventListener('change', function() {
                    if (this.value) {
                        const age = calculateAge(this.value);
                        if (age < 18) {
                            this.classList.add('is-invalid');
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'Teacher must be at least 18 years old';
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
                });
            }
            
            // Date validation - cannot be in the future
            function validateDateNotFuture(dateInput) {
                if (!dateInput) return;
                
                dateInput.addEventListener('change', function() {
                    if (this.value) {
                        const selectedDate = new Date(this.value);
                        const today = new Date();
                        today.setHours(0, 0, 0, 0);
                        
                        if (selectedDate > today) {
                            this.classList.add('is-invalid');
                            let feedback = this.nextElementSibling;
                            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                                feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                this.parentNode.appendChild(feedback);
                            }
                            feedback.textContent = 'Date cannot be in the future';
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
            
            validateDateNotFuture(enrollmentDateInput);
            validateDateNotFuture(hireDateInput);
            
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
            
            // Form validation on submit
            document.getElementById('editUserForm').addEventListener('submit', function(e) {
                let isValid = true;
                const errorMessages = [];
                
                // Check required fields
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
                        errorMessages.push(`${field.previousElementSibling.textContent} is required`);
                    }
                });
                
                // Validate email
                if (emailInput && emailInput.value.trim()) {
                    if (!validateEmailJS(emailInput.value)) {
                        isValid = false;
                        emailInput.classList.add('is-invalid');
                        errorMessages.push('Please enter a valid email address');
                    }
                }
                
                // Validate phone numbers
                const phoneFields = [phoneInput, guardianPhoneInput, teacherPhoneInput];
                phoneFields.forEach(field => {
                    if (field && field.value.trim() && !validateEthiopianPhoneJS(field.value)) {
                        isValid = false;
                        field.classList.add('is-invalid');
                        errorMessages.push('Please enter a valid Ethiopian phone number for ' + field.previousElementSibling.textContent);
                    }
                });
                
                // Validate student age
                if (studentDobInput && studentDobInput.value) {
                    const age = calculateAge(studentDobInput.value);
                    if (age < 4) {
                        isValid = false;
                        studentDobInput.classList.add('is-invalid');
                        errorMessages.push('Student must be at least 4 years old');
                    }
                }
                
                // Validate teacher age
                if (teacherDobInput && teacherDobInput.value) {
                    const age = calculateAge(teacherDobInput.value);
                    if (age < 18) {
                        isValid = false;
                        teacherDobInput.classList.add('is-invalid');
                        errorMessages.push('Teacher must be at least 18 years old');
                    }
                }
                
                // Validate password
                const password = passwordInput ? passwordInput.value : '';
                const confirmPassword = confirmPasswordInput ? confirmPasswordInput.value : '';
                
                if (password) {
                    if (password.length < 8) {
                        isValid = false;
                        if (passwordInput) passwordInput.classList.add('is-invalid');
                        errorMessages.push('Password must be at least 8 characters long');
                    } else if (checkPasswordStrength(password) < 3) {
                        isValid = false;
                        if (passwordInput) passwordInput.classList.add('is-invalid');
                        errorMessages.push('Password must contain uppercase, lowercase, and number');
                    }
                    
                    if (password !== confirmPassword) {
                        isValid = false;
                        if (confirmPasswordInput) confirmPasswordInput.classList.add('is-invalid');
                        errorMessages.push('Passwords do not match');
                    }
                }
                
                // Validate dates not in future
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (enrollmentDateInput && enrollmentDateInput.value) {
                    const enrollmentDate = new Date(enrollmentDateInput.value);
                    if (enrollmentDate > today) {
                        isValid = false;
                        enrollmentDateInput.classList.add('is-invalid');
                        errorMessages.push('Enrollment date cannot be in the future');
                    }
                }
                
                if (hireDateInput && hireDateInput.value) {
                    const hireDate = new Date(hireDateInput.value);
                    if (hireDate > today) {
                        isValid = false;
                        hireDateInput.classList.add('is-invalid');
                        errorMessages.push('Hire date cannot be in the future');
                    }
                }
                
                if (!isValid) {
                    e.preventDefault();
                    
                    // Show summary error message
                    if (!document.querySelector('.alert-danger')) {
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-danger alert-dismissible fade show m-4';
                        alertDiv.innerHTML = `
                            <h5><i class="fas fa-exclamation-triangle me-2"></i>Validation Errors</h5>
                            <ul class="mb-0">
                                ${errorMessages.map(msg => `<li>${msg}</li>`).join('')}
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        `;
                        this.parentNode.insertBefore(alertDiv, this);
                    }
                    
                    // Scroll to first error
                    const firstError = this.querySelector('.is-invalid');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstError.focus();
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