<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_PARENT);

$pageTitle = "Apply Student Registration";

$database = new Database();
$pdo = $database->getConnection();

$parentDetails = [];
$linkedStudents = [];
$selectedStudent = null;
$existingApplication = null;
$message = '';
$messageType = '';
$formErrors = [];

// Ethiopian phone number validation function - UPDATED with proper length validation
function isValidEthiopianPhone($phone) {
    // Remove spaces and dashes but keep plus sign for international format
    $phone = preg_replace('/[\s\-]/', '', $phone);
    
    // Check length first - Ethiopian phones have specific lengths
    $length = strlen($phone);
    
    // International mobile format: +2519xxxxxxxx (13 digits total)
    if (preg_match('/^\+2519[0-9]{8}$/', $phone)) {
        return true;
    }
    
    // Local mobile format: 09xxxxxxxx (10 digits)
    if (preg_match('/^09[0-9]{8}$/', $phone)) {
        return true;
    }
    
    // Landline formats with area codes
    // 011xxxxxxx (Addis Ababa) - 9 digits
    // 022xxxxxxx (Dire Dawa) - 9 digits
    // 0[1-9][0-9]xxxxxx (other regions) - 9 digits
    if (preg_match('/^0[1-9][0-9]{7}$/', $phone)) {
        return true;
    }
    
    // Some landlines might be 10 digits
    if (preg_match('/^0[1-9][0-9]{8}$/', $phone)) {
        return true;
    }
    
    return false;
}

// Grade validation function
function isValidPreviousGrade($grade) {
    if (empty($grade)) return true; // Optional field
    
    $grade = strtoupper(trim($grade));
    
    // Check if it's a valid grade (1-12 or K-12 format)
    if (preg_match('/^(K|KG|[1-9]|1[0-2])$/', $grade)) {
        return true;
    }
    
    // Check for common grade formats
    $validGrades = [
        'K', 'KG', 'KINDERGARTEN',
        '1', 'FIRST', 'GRADE 1',
        '2', 'SECOND', 'GRADE 2',
        '3', 'THIRD', 'GRADE 3',
        '4', 'FOURTH', 'GRADE 4',
        '5', 'FIFTH', 'GRADE 5',
        '6', 'SIXTH', 'GRADE 6',
        '7', 'SEVENTH', 'GRADE 7',
        '8', 'EIGHTH', 'GRADE 8',
        '9', 'NINTH', 'GRADE 9',
        '10', 'TENTH', 'GRADE 10',
        '11', 'ELEVENTH', 'GRADE 11',
        '12', 'TWELFTH', 'GRADE 12'
    ];
    
    return in_array($grade, $validGrades);
}

// Age validation based on date of birth
function isValidAgeForSchool($dateOfBirth) {
    if (empty($dateOfBirth)) return true;
    
    $dob = new DateTime($dateOfBirth);
    $today = new DateTime();
    $age = $today->diff($dob)->y;
    
    // Typically school age is between 4 and 22 years
    return ($age >= 4 && $age <= 22);
}

// Ethiopian address validation (basic) - UPDATED with 5 character minimum
function isValidEthiopianAddress($address) {
    if (empty($address)) return false;
    
    // Check minimum length - CHANGED FROM 10 TO 5
    if (strlen(trim($address)) < 5) {
        return false;
    }
    
    // Accept any address that has reasonable word count
    return (str_word_count($address) >= 2); // Changed from 3 to 2 words minimum
}

try {
    // Get parent details
    $stmt = $pdo->prepare("
        SELECT p.*, u.first_name, u.last_name, u.email 
        FROM parents p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $parentDetails = $stmt->fetch();
    
    // Get linked students
    if (isset($_SESSION['parent_id'])) {
        $stmt = $pdo->prepare("
            SELECT s.*, u.first_name, u.last_name, u.email,
                   c.class_name, sec.section_name
            FROM parent_students ps
            JOIN students s ON ps.student_id = s.id
            JOIN users u ON s.user_id = u.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE ps.parent_id = ?
            ORDER BY u.first_name, u.last_name
        ");
        $stmt->execute([$_SESSION['parent_id']]);
        $linkedStudents = $stmt->fetchAll();
    }
    
} catch (PDOException $e) {
    error_log("Error fetching parent data: " . $e->getMessage());
}

// Get student if selected via GET parameter
$studentId = $_GET['student_id'] ?? null;
if ($studentId && isset($_SESSION['parent_id'])) {
    try {
        // Verify the student belongs to this parent
        $stmt = $pdo->prepare("
            SELECT s.*, u.first_name, u.last_name, u.email,
                   c.class_name, sec.section_name
            FROM parent_students ps
            JOIN students s ON ps.student_id = s.id
            JOIN users u ON s.user_id = u.id
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE ps.parent_id = ? AND s.id = ?
        ");
        $stmt->execute([$_SESSION['parent_id'], $studentId]);
        $selectedStudent = $stmt->fetch();
        
        // Check for existing applications
        if ($selectedStudent) {
            $stmt = $pdo->prepare("
                SELECT * FROM registration_applications 
                WHERE student_id = ? AND status IN ('pending', 'under_review', 'approved')
                ORDER BY created_at DESC LIMIT 1
            ");
            $stmt->execute([$studentId]);
            $existingApplication = $stmt->fetch();
        }
    } catch (PDOException $e) {
        error_log("Error fetching student: " . $e->getMessage());
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $studentIdPost = intval($_POST['student_id'] ?? 0);
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $dateOfBirth = trim($_POST['date_of_birth'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $guardianName = trim($_POST['guardian_name'] ?? '');
        $guardianPhone = trim($_POST['guardian_phone'] ?? '');
        $guardianEmail = trim($_POST['guardian_email'] ?? '');
        $previousClass = trim($_POST['previous_class'] ?? '');
        $reasonForApplication = trim($_POST['reason_for_application'] ?? '');
        
        $errors = [];
        
        // 1. Validate student belongs to parent
        $stmt = $pdo->prepare("
            SELECT s.id FROM parent_students ps
            JOIN students s ON ps.student_id = s.id
            WHERE ps.parent_id = ? AND s.id = ?
        ");
        $stmt->execute([$_SESSION['parent_id'], $studentIdPost]);
        if (!$stmt->fetch()) {
            $errors[] = "Invalid student selection.";
        }
        
        // 2. Check for existing application
        if (empty($errors)) {
            $stmt = $pdo->prepare("
                SELECT id FROM registration_applications 
                WHERE student_id = ? AND status IN ('pending', 'under_review', 'approved')
            ");
            $stmt->execute([$studentIdPost]);
            
            if ($stmt->fetch()) {
                $errors[] = "An application already exists for this student with status: pending, under review, or approved.";
            }
        }
        
        // 3. Validate phone number (Ethiopian) - UPDATED error message with length info
        if (!empty($phone) && !isValidEthiopianPhone($phone)) {
            $errors[] = "Please enter a valid Ethiopian phone number. Formats: +251912345678 (13 digits), 0912345678 (10 digits), or 0111234567 (9 digits).";
        }
        
        // 4. Validate guardian phone number (Ethiopian)
        if (!empty($guardianPhone) && !isValidEthiopianPhone($guardianPhone)) {
            $errors[] = "Please enter a valid Ethiopian guardian phone number.";
        }
        
        // 5. Validate previous class/grade (not exceed 12)
        if (!empty($previousClass) && !isValidPreviousGrade($previousClass)) {
            $errors[] = "Invalid previous grade. Please enter a grade between K and 12 (e.g., K, 1, 2, ..., 12).";
        }
        
        // 6. Validate date of birth (age appropriate for school)
        if (!empty($dateOfBirth)) {
            if (!isValidAgeForSchool($dateOfBirth)) {
                $errors[] = "Student age must be between 4 and 22 years for school registration.";
            }
            
            // Ensure date is not in future
            $dobDate = new DateTime($dateOfBirth);
            $today = new DateTime();
            if ($dobDate > $today) {
                $errors[] = "Date of birth cannot be in the future.";
            }
        }
        
        // 7. Validate Ethiopian address - UPDATED validation
        if (!empty($address) && !isValidEthiopianAddress($address)) {
            $errors[] = "Please enter a complete Ethiopian address (minimum 5 characters).";
        }
        
        // 8. Validate email format
        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }
        
        // 9. Validate guardian email format
        if (!empty($guardianEmail) && !filter_var($guardianEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid guardian email address.";
        }
        
        // 10. Validate gender selection
        $validGenders = ['Male', 'Female', 'Other'];
        if (!empty($gender) && !in_array($gender, $validGenders)) {
            $errors[] = "Please select a valid gender.";
        }
        
        // 11. Validate reason for application length
        if (!empty($reasonForApplication) && strlen($reasonForApplication) < 20) {
            $errors[] = "Please provide a more detailed reason for application (minimum 20 characters).";
        }
        
        // 12. Validate full name format
        if (!empty($fullName) && str_word_count($fullName) < 2) {
            $errors[] = "Please enter both first and last name.";
        }
        
        // 13. Validate guardian name format
        if (!empty($guardianName) && str_word_count($guardianName) < 2) {
            $errors[] = "Please enter both first and last name for guardian.";
        }
        
        // Handle payment photo upload
        $paymentPhotoPath = null;
        if (isset($_FILES['payment_photo']) && $_FILES['payment_photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/payment_receipts/';
            
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['payment_photo']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
            
            // Validate file type
            if (in_array($fileExtension, $allowedExtensions)) {
                // Validate file size (max 5MB)
                $maxFileSize = 5 * 1024 * 1024; // 5MB in bytes
                if ($_FILES['payment_photo']['size'] > $maxFileSize) {
                    $errors[] = "Payment receipt file is too large. Maximum size is 5MB.";
                } else {
                    // Check if it's a valid image (for image files only)
                    if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $imageInfo = getimagesize($_FILES['payment_photo']['tmp_name']);
                        if ($imageInfo === false) {
                            $errors[] = "Uploaded file is not a valid image.";
                        }
                    }
                    
                    if (empty($errors)) {
                        $fileName = 'payment_' . $studentIdPost . '_' . time() . '.' . $fileExtension;
                        $uploadPath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($_FILES['payment_photo']['tmp_name'], $uploadPath)) {
                            $paymentPhotoPath = 'uploads/payment_receipts/' . $fileName;
                        } else {
                            $errors[] = "Failed to upload payment photo.";
                        }
                    }
                }
            } else {
                $errors[] = "Invalid file type. Only JPG, PNG, GIF, and PDF files are allowed.";
            }
        } else {
            $errors[] = "Payment receipt is required.";
            
            // Check specific upload errors
            if (isset($_FILES['payment_photo'])) {
                switch ($_FILES['payment_photo']['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $errors[] = "Payment receipt file is too large.";
                        break;
                    case UPLOAD_ERR_PARTIAL:
                        $errors[] = "Payment receipt was only partially uploaded.";
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        // Already handled above
                        break;
                    default:
                        $errors[] = "Error uploading payment receipt.";
                }
            }
        }
        
        if (empty($errors)) {
            $pdo->beginTransaction();
            
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO registration_applications (
                        student_id, user_id, full_name, email, phone, date_of_birth, 
                        gender, address, guardian_name, guardian_phone, guardian_email,
                        previous_class, reason_for_application, 
                        payment_photo, payment_uploaded_at, status
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'pending')
                ");
                
                $stmt->execute([
                    $studentIdPost,
                    $_SESSION['user_id'],
                    $fullName,
                    $email,
                    $phone,
                    $dateOfBirth,
                    $gender,
                    $address,
                    $guardianName,
                    $guardianPhone,
                    $guardianEmail,
                    $previousClass,
                    $reasonForApplication,
                    $paymentPhotoPath
                ]);
                
                $message = "Application submitted successfully! The record officer will review your application soon.";
                $messageType = "success";
                
                header("refresh:2;url=dashboard.php");
                
                $pdo->commit();
            } catch (PDOException $e) {
                $pdo->rollBack();
                error_log("Error submitting application: " . $e->getMessage());
                $message = "Error submitting application. Please try again.";
                $messageType = "danger";
            }
        } else {
            // Store errors for display
            $formErrors = $errors;
            $message = "Please correct the following errors:";
            $messageType = "danger";
        }
    } catch (PDOException $e) {
        error_log("Error submitting application: " . $e->getMessage());
        $message = "Error submitting application. Please try again.";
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --danger-color: #dc3545;
        }
        
        .form-container { max-width: 800px; margin: 0 auto; }
        .form-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
        }
        
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-color);
        }
        
        .form-control:focus { border-color: var(--primary-color); }
        .required-field::after { content: " *"; color: var(--danger-color); }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .btn-submit {
            background-color: var(--success-color);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-approved { background-color: #d4edda; color: #155724; }
        .status-rejected { background-color: #f8d7da; color: #721c24; }
        
        .student-selector {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .student-option {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
        }
        
        .student-option:hover {
            border-color: var(--primary-color);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            color: inherit;
        }
        
        .student-option.selected {
            border-color: var(--primary-color);
            background-color: rgba(13, 110, 253, 0.05);
        }
        
        /* Add file upload preview styles */
        .file-upload-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-input {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
        }
        
        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            background-color: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-upload-label:hover {
            border-color: var(--primary-color);
            background-color: #e7f3ff;
        }
        
        .file-upload-label.has-file {
            border-color: var(--success-color);
            background-color: #d4edda;
        }
        
        .image-preview {
            max-width: 300px;
            max-height: 300px;
            margin-top: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        /* Validation error styles */
        .is-invalid {
            border-color: #dc3545 !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(.375em + .1875rem) center;
            background-size: calc(.75em + .375rem) calc(.75em + .375rem);
        }
        
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: .25rem;
            font-size: .875em;
            color: #dc3545;
        }
        
        .form-text {
            font-size: 0.875em;
            margin-top: 0.25rem;
        }
        
        .error-list {
            margin: 0;
            padding-left: 20px;
        }
        
        /* Phone input specific styling */
        input[type="tel"].ethiopian-phone {
            font-family: monospace;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container-fluid py-4">
        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-file-alt me-2"></i>Apply Student Registration</h2>
                <p>Submit registration application for your child</p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                    <?php echo $message; ?>
                    
                    <?php if (!empty($formErrors)): ?>
                        <ul class="error-list mt-2 mb-0">
                            <?php foreach ($formErrors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Student Selection -->
            <?php if (empty($linkedStudents)): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    No linked students found. Please contact the administrator to link your students first.
                </div>
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            <?php else: ?>
                <?php if (!$selectedStudent): ?>
                    <!-- Show student selector -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-user-graduate me-2"></i>Select Student</h3>
                        <div class="student-selector">
                            <?php foreach ($linkedStudents as $student): ?>
                                <a href="?student_id=<?php echo $student['id']; ?>" class="student-option">
                                    <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                    <small class="text-muted d-block">ID: <?php echo htmlspecialchars($student['id']); ?></small>
                                    <small class="text-muted d-block">
                                        <?php echo !empty($student['class_name']) ? htmlspecialchars($student['class_name']) : 'Not assigned'; ?>
                                    </small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Show application form -->
                    <?php if ($existingApplication): ?>
                        <div class="alert alert-info">
                            <strong>Application Status:</strong>
                            <span class="status-badge status-<?php echo $existingApplication['status']; ?>">
                                <?php echo ucfirst($existingApplication['status']); ?>
                            </span>
                            <p class="mt-2 mb-0">Submitted: <?php echo date('M j, Y g:i A', strtotime($existingApplication['created_at'])); ?></p>
                            
                            <?php if (!empty($existingApplication['officer_comments'])): ?>
                                <div class="mt-3 p-3 bg-light rounded border-start border-4 <?php echo $existingApplication['status'] === 'approved' ? 'border-success' : 'border-danger'; ?>">
                                    <strong><i class="fas fa-comment-dots me-2"></i>Record Officer Comments:</strong>
                                    <p class="mb-0 mt-2"><?php echo nl2br(htmlspecialchars($existingApplication['officer_comments'])); ?></p>
                                    <?php if (!empty($existingApplication['reviewed_at'])): ?>
                                        <small class="text-muted d-block mt-2">
                                            <i class="fas fa-clock me-1"></i>Reviewed: <?php echo date('M j, Y g:i A', strtotime($existingApplication['reviewed_at'])); ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!$existingApplication || $existingApplication['status'] === 'rejected'): ?>
                        <form method="POST" enctype="multipart/form-data" id="registrationForm">
                            <input type="hidden" name="student_id" value="<?php echo $selectedStudent['id']; ?>">
                            
                            <div class="form-section">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Student Information</label>
                                    <div class="alert alert-light mb-0">
                                        <strong><?php echo htmlspecialchars($selectedStudent['first_name'] . ' ' . $selectedStudent['last_name']); ?></strong>
                                        <br>
                                        <small class="text-muted">ID: <?php echo htmlspecialchars($selectedStudent['id']); ?></small>
                                        <br>
                                        <small class="text-muted">
                                            Class: <?php echo !empty($selectedStudent['class_name']) ? htmlspecialchars($selectedStudent['class_name']) : 'Not assigned'; ?>
                                        </small>
                                    </div>
                                    <a href="apply_registration.php" class="btn btn-sm btn-outline-primary mt-2">Change Student</a>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3 class="section-title"><i class="fas fa-user me-2"></i>Student Details</h3>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Full Name</label>
                                            <input type="text" class="form-control" name="full_name" 
                                                   value="<?php echo htmlspecialchars($selectedStudent['first_name'] . ' ' . $selectedStudent['last_name']); ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Email</label>
                                            <input type="email" class="form-control" name="email" 
                                                   value="<?php echo htmlspecialchars($selectedStudent['email'] ?? ''); ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Phone</label>
                                            <input type="tel" class="form-control ethiopian-phone" name="phone" 
                                                   pattern="(\+2519[0-9]{8})|(09[0-9]{8})|(0[1-9][0-9]{7,8})"
                                                   placeholder="e.g., +251912345678, 0912345678, or 0111234567"
                                                   maxlength="13"
                                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                                                   required>
                                            <div class="form-text">Enter Ethiopian phone number: +251912345678 (13), 0912345678 (10), or 0111234567 (9-10)</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Date of Birth</label>
                                            <input type="date" class="form-control" name="date_of_birth" 
                                                   max="<?php echo date('Y-m-d'); ?>"
                                                   value="<?php echo isset($_POST['date_of_birth']) ? htmlspecialchars($_POST['date_of_birth']) : ''; ?>"
                                                   required>
                                            <div class="form-text">Student must be 4-22 years old</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Gender</label>
                                            <select class="form-select" name="gender" required>
                                                <option value="">Select Gender</option>
                                                <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                                <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                                <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Address</label>
                                            <input type="text" class="form-control" name="address" 
                                                   placeholder="e.g., 123, Hossana"
                                                   value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>"
                                                   required>
                                            <div class="form-text">Minimum 5 characters</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3 class="section-title"><i class="fas fa-users me-2"></i>Guardian Information</h3>
                                
                                <div class="mb-3">
                                    <label class="form-label required-field">Guardian Name</label>
                                    <input type="text" class="form-control" name="guardian_name" 
                                           value="<?php echo isset($_POST['guardian_name']) ? htmlspecialchars($_POST['guardian_name']) : htmlspecialchars($parentDetails['first_name'] . ' ' . $parentDetails['last_name']); ?>"
                                           required>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Guardian Phone</label>
                                            <input type="tel" class="form-control ethiopian-phone" name="guardian_phone" 
                                                   pattern="(\+2519[0-9]{8})|(09[0-9]{8})|(0[1-9][0-9]{7,8})"
                                                   placeholder="e.g., +251912345678 or 0912345678"
                                                   maxlength="13"
                                                   value="<?php echo isset($_POST['guardian_phone']) ? htmlspecialchars($_POST['guardian_phone']) : htmlspecialchars($parentDetails['phone'] ?? ''); ?>"
                                                   required>
                                            <div class="form-text">Enter Ethiopian phone number</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label required-field">Guardian Email</label>
                                            <input type="email" class="form-control" name="guardian_email" 
                                                   value="<?php echo isset($_POST['guardian_email']) ? htmlspecialchars($_POST['guardian_email']) : htmlspecialchars($parentDetails['email'] ?? ''); ?>"
                                                   required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3 class="section-title"><i class="fas fa-graduation-cap me-2"></i>Education Information</h3>
                                
                                <div class="mb-3">
                                    <label class="form-label">Previous Class/Grade</label>
                                    <input type="text" class="form-control" name="previous_class"
                                           placeholder="e.g., 5, Grade 6, or K"
                                           value="<?php echo isset($_POST['previous_class']) ? htmlspecialchars($_POST['previous_class']) : ''; ?>">
                                    <div class="form-text">Enter previous grade (K to 12 only)</div>
                                </div>
                            </div>

                            <!-- Add payment photo upload section -->
                            <div class="form-section">
                                <h3 class="section-title"><i class="fas fa-money-bill-wave me-2"></i>Registration Payment</h3>
                                
                                <div class="mb-3">
                                    <label class="form-label required-field">Upload Payment Receipt/Proof</label>
                                    <p class="text-muted small">Please upload a clear photo of your registration payment receipt. Accepted formats: JPG, PNG, GIF, PDF (Max 5MB)</p>
                                    
                                    <div class="file-upload-wrapper">
                                        <input type="file" 
                                               class="file-upload-input" 
                                               name="payment_photo" 
                                               id="payment_photo" 
                                               accept="image/*,.pdf" 
                                               required
                                               onchange="previewImage(this)">
                                        <label for="payment_photo" class="file-upload-label" id="upload-label">
                                            <div class="text-center">
                                                <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                                <p class="mb-0 fw-bold">Click to upload payment receipt</p>
                                                <p class="text-muted small mb-0">or drag and drop</p>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <div id="preview-container" style="display: none;">
                                        <img id="image-preview" class="image-preview" alt="Payment receipt preview">
                                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImage()">
                                            <i class="fas fa-times me-1"></i>Remove Photo
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3 class="section-title"><i class="fas fa-clipboard-list me-2"></i>Application Details</h3>
                                
                                <div class="mb-3">
                                    <label class="form-label required-field">Reason for Application</label>
                                    <textarea class="form-control" name="reason_for_application" rows="4" 
                                              placeholder="Please explain the reason for this registration application (minimum 20 characters)..."
                                              required><?php echo isset($_POST['reason_for_application']) ? htmlspecialchars($_POST['reason_for_application']) : ''; ?></textarea>
                                    <div class="form-text">Please provide detailed explanation (minimum 20 characters)</div>
                                </div>
                            </div>

                            <div class="button-group">
                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Application
                                </button>
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="form-section text-center">
                            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                            <h3>Application Already Submitted</h3>
                            <p>You have already submitted an application for this student. Please wait for the record officer to review it.</p>
                            <a href="dashboard.php" class="btn btn-primary mt-3">Back to Dashboard</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            const previewContainer = document.getElementById('preview-container');
            const uploadLabel = document.getElementById('upload-label');
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const fileName = file.name.toLowerCase();
                
                if (fileName.endsWith('.pdf')) {
                    // For PDF files, show a PDF icon instead
                    previewContainer.innerHTML = `
                        <div class="p-4 bg-light rounded text-center">
                            <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                            <p class="mb-0 fw-bold">${file.name}</p>
                            <p class="text-muted small">PDF Document</p>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImage()">
                            <i class="fas fa-times me-1"></i>Remove File
                        </button>
                    `;
                    previewContainer.style.display = 'block';
                } else {
                    // For image files, show preview
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        previewContainer.innerHTML = `
                            <img id="image-preview" class="image-preview" src="${e.target.result}" alt="Payment receipt preview">
                            <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImage()">
                                <i class="fas fa-times me-1"></i>Remove Photo
                            </button>
                        `;
                        previewContainer.style.display = 'block';
                    }
                    
                    reader.readAsDataURL(file);
                }
                
                uploadLabel.classList.add('has-file');
                uploadLabel.innerHTML = '<div class="text-center"><i class="fas fa-check-circle fa-2x text-success mb-2"></i><p class="mb-0 fw-bold text-success">Payment receipt uploaded</p><p class="text-muted small mb-0">Click to change</p></div>';
            }
        }
        
        function removeImage() {
            const input = document.getElementById('payment_photo');
            const previewContainer = document.getElementById('preview-container');
            const uploadLabel = document.getElementById('upload-label');
            
            input.value = '';
            previewContainer.style.display = 'none';
            uploadLabel.classList.remove('has-file');
            uploadLabel.innerHTML = '<div class="text-center"><i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i><p class="mb-0 fw-bold">Click to upload payment receipt</p><p class="text-muted small mb-0">or drag and drop</p></div>';
        }
        
        // Format phone number as user types
        document.querySelectorAll('input[type="tel"]').forEach(input => {
            input.addEventListener('input', function(e) {
                let value = this.value.replace(/\D/g, '');
                
                // Format based on input
                if (value.startsWith('251') && value.length > 3) {
                    this.value = '+' + value.substring(0, 3) + ' ' + value.substring(3);
                } else if (value.startsWith('0') && value.length > 1) {
                    this.value = value.substring(0, 1) + ' ' + value.substring(1);
                }
            });
        });
        
        // Form validation
        document.getElementById('registrationForm')?.addEventListener('submit', function(event) {
            let isValid = true;
            const form = event.target;
            
            // Validate Ethiopian phone numbers - UPDATED with exact length validation
            const phoneInputs = form.querySelectorAll('input[type="tel"]');
            phoneInputs.forEach(input => {
                const value = input.value.replace(/[\s\-]/g, '');
                let phoneValid = false;
                
                // Check exact Ethiopian phone formats
                if (value.match(/^\+2519[0-9]{8}$/)) {
                    phoneValid = true; // +251912345678 (13 digits)
                } else if (value.match(/^09[0-9]{8}$/)) {
                    phoneValid = true; // 0912345678 (10 digits)
                } else if (value.match(/^0[1-9][0-9]{7}$/)) {
                    phoneValid = true; // 011123456 (9 digits)
                } else if (value.match(/^0[1-9][0-9]{8}$/)) {
                    phoneValid = true; // 0111234567 (10 digits for some landlines)
                }
                
                if (value && !phoneValid) {
                    input.classList.add('is-invalid');
                    isValid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });
            
            // Validate grade (K-12)
            const gradeInput = form.querySelector('input[name="previous_class"]');
            if (gradeInput && gradeInput.value) {
                const gradeValue = gradeInput.value.toUpperCase().trim();
                const validGrades = ['K', 'KG', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'];
                
                if (!validGrades.includes(gradeValue) && !gradeValue.startsWith('GRADE ')) {
                    gradeInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    gradeInput.classList.remove('is-invalid');
                }
            }
            
            // Validate date of birth
            const dobInput = form.querySelector('input[name="date_of_birth"]');
            if (dobInput && dobInput.value) {
                const dob = new Date(dobInput.value);
                const today = new Date();
                const age = today.getFullYear() - dob.getFullYear();
                
                if (age < 4 || age > 22 || dob > today) {
                    dobInput.classList.add('is-invalid');
                    isValid = false;
                } else {
                    dobInput.classList.remove('is-invalid');
                }
            }
            
            // Validate address length (minimum 5 characters)
            const addressInput = form.querySelector('input[name="address"]');
            if (addressInput && addressInput.value.length < 5) {
                addressInput.classList.add('is-invalid');
                isValid = false;
            } else if (addressInput) {
                addressInput.classList.remove('is-invalid');
            }
            
            // Validate reason length
            const reasonInput = form.querySelector('textarea[name="reason_for_application"]');
            if (reasonInput && reasonInput.value.length < 20) {
                reasonInput.classList.add('is-invalid');
                isValid = false;
            } else {
                reasonInput.classList.remove('is-invalid');
            }
            
            // Validate file size
            const fileInput = form.querySelector('input[name="payment_photo"]');
            if (fileInput && fileInput.files[0]) {
                const maxSize = 5 * 1024 * 1024; // 5MB
                if (fileInput.files[0].size > maxSize) {
                    alert('File size exceeds 5MB limit. Please upload a smaller file.');
                    isValid = false;
                }
            }
            
            if (!isValid) {
                event.preventDefault();
                alert('Please correct the errors in the form before submitting.');
            }
        });
        
        // Real-time validation
        document.querySelectorAll('input, select, textarea').forEach(element => {
            element.addEventListener('blur', function() {
                validateField(this);
            });
            
            element.addEventListener('input', function() {
                this.classList.remove('is-invalid');
            });
        });
        
        function validateField(field) {
            if (field.name === 'phone' || field.name === 'guardian_phone') {
                const value = field.value.replace(/[\s\-]/g, '');
                let phoneValid = false;
                
                // Exact Ethiopian phone validation
                if (value.match(/^\+2519[0-9]{8}$/)) {
                    phoneValid = true; // +251912345678 (13 digits)
                } else if (value.match(/^09[0-9]{8}$/)) {
                    phoneValid = true; // 0912345678 (10 digits)
                } else if (value.match(/^0[1-9][0-9]{7}$/)) {
                    phoneValid = true; // 011123456 (9 digits)
                } else if (value.match(/^0[1-9][0-9]{8}$/)) {
                    phoneValid = true; // 0111234567 (10 digits for some landlines)
                }
                
                if (value && !phoneValid) {
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            }
            
            if (field.name === 'previous_class' && field.value) {
                const gradeValue = field.value.toUpperCase().trim();
                const validGrades = ['K', 'KG', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'];
                
                if (!validGrades.includes(gradeValue) && !gradeValue.startsWith('GRADE ')) {
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            }
            
            if (field.name === 'address' && field.value.length < 5) {
                field.classList.add('is-invalid');
            } else if (field.name === 'address') {
                field.classList.remove('is-invalid');
            }
            
            if (field.name === 'reason_for_application' && field.value.length < 20) {
                field.classList.add('is-invalid');
            } else if (field.name === 'reason_for_application') {
                field.classList.remove('is-invalid');
            }
        }
    </script>
</body>
</html>