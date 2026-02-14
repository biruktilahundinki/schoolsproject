<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

$pageTitle = "Registration Application";

$database = new Database();
$pdo = $database->getConnection();

$studentDetails = [];
$existingApplication = null;
$parentApplication = null;
$message = '';
$messageType = '';

try {
    $stmt = $pdo->prepare("
        SELECT s.*, u.first_name, u.last_name, u.email, u.profile_picture,
               c.class_name, sec.section_name
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        WHERE s.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $studentDetails = $stmt->fetch();
    
    $stmt = $pdo->prepare("
        SELECT * FROM registration_applications 
        WHERE student_id = ? AND status IN ('pending', 'under_review', 'approved')
        ORDER BY created_at DESC LIMIT 1
    ");
    $stmt->execute([$_SESSION['student_id']]);
    $existingApplication = $stmt->fetch();
    
    if (!$existingApplication && isset($_SESSION['student_id'])) {
        $stmt = $pdo->prepare("
            SELECT ra.*, u.first_name as parent_first_name, u.last_name as parent_last_name
            FROM registration_applications ra
            JOIN parent_students ps ON ra.student_id = ps.student_id
            JOIN parents p ON ps.parent_id = p.id
            JOIN users u ON p.user_id = u.id
            WHERE ra.student_id = ? 
            AND ra.status IN ('pending', 'under_review', 'approved')
            AND ra.user_id != ?
            ORDER BY ra.created_at DESC 
            LIMIT 1
        ");
        $stmt->execute([$_SESSION['student_id'], $_SESSION['user_id']]);
        $parentApplication = $stmt->fetch();
    }
    
} catch (PDOException $e) {
    error_log("Error fetching student data: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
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
        
        if (empty($fullName)) $errors[] = "Full name is required";
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
        if (empty($phone)) $errors[] = "Phone number is required";
        if (empty($dateOfBirth)) $errors[] = "Date of birth is required";
        if (empty($gender)) $errors[] = "Gender is required";
        if (empty($address)) $errors[] = "Address is required";
        if (empty($guardianName)) $errors[] = "Guardian name is required";
        if (empty($guardianPhone)) $errors[] = "Guardian phone is required";
        if (empty($reasonForApplication)) $errors[] = "Reason for application is required";
        
        $paymentPhotoPath = null;
        if (isset($_FILES['payment_photo']) && $_FILES['payment_photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/payment_receipts/';
            
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = strtolower(pathinfo($_FILES['payment_photo']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                $fileName = 'payment_student_' . $_SESSION['student_id'] . '_' . time() . '.' . $fileExtension;
                $uploadPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['payment_photo']['tmp_name'], $uploadPath)) {
                    $paymentPhotoPath = 'uploads/payment_receipts/' . $fileName;
                } else {
                    $errors[] = "Failed to upload payment photo.";
                }
            } else {
                $errors[] = "Invalid file type. Only JPG, PNG, and GIF are allowed.";
            }
        } else {
            $errors[] = "Payment receipt is required.";
        }
        
        if (!empty($errors)) {
            $message = implode("<br>", $errors);
            $messageType = "danger";
        } else {
            $stmt = $pdo->prepare("
                SELECT id, user_id FROM registration_applications 
                WHERE student_id = ? AND status IN ('pending', 'under_review', 'approved')
            ");
            $stmt->execute([$_SESSION['student_id']]);
            $duplicate = $stmt->fetch();
            
            if ($duplicate) {
                if ($duplicate['user_id'] == $_SESSION['user_id']) {
                    $message = "You already have a pending application. Please wait for the record officer to review it.";
                } else {
                    $message = "An application for your registration has already been submitted by your parent/guardian. Please contact them for more information.";
                }
                $messageType = "warning";
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO registration_applications (
                        student_id, user_id, full_name, email, phone, date_of_birth, 
                        gender, address, guardian_name, guardian_phone, guardian_email,
                        previous_class, reason_for_application, 
                        payment_photo, payment_uploaded_at, status
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'pending')
                ");
                
                $stmt->execute([
                    $_SESSION['student_id'],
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
            }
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
        
        /* Added file upload styles */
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
        /* Add this to your existing CSS */
.is-invalid {
    border-color: #dc3545 !important;
}

.invalid-feedback {
    display: block;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #dc3545;
}

.form-control:invalid, .form-select:invalid {
    border-color: #dc3545;
}
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container-fluid py-4">
        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-file-alt me-2"></i>Registration Application</h2>
                <p>Submit your application for record officer review</p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($existingApplication): ?>
                <div class="alert alert-info">
                    <strong>Application Status:</strong>
                    <span class="status-badge status-<?php echo $existingApplication['status']; ?>">
                        <?php echo ucfirst($existingApplication['status']); ?>
                    </span>
                    <p class="mt-2 mb-0">Submitted: <?php echo date('M j, Y g:i A', strtotime($existingApplication['created_at'])); ?></p>
                </div>
            <?php endif; ?>

            <!-- Added alert for parent-submitted applications -->
            <?php if ($parentApplication && !$existingApplication): ?>
                <div class="alert alert-info">
                    <h5 class="alert-heading"><i class="fas fa-info-circle me-2"></i>Application Already Submitted</h5>
                    <p><strong>Your parent/guardian has already submitted a registration application on your behalf.</strong></p>
                    <hr>
                    <p class="mb-0">
                        <strong>Status:</strong> 
                        <span class="status-badge status-<?php echo $parentApplication['status']; ?>">
                            <?php echo ucfirst($parentApplication['status']); ?>
                        </span>
                    </p>
                    <p class="mb-0 mt-2">
                        <strong>Submitted by:</strong> 
                        <?php echo htmlspecialchars($parentApplication['parent_first_name'] . ' ' . $parentApplication['parent_last_name']); ?>
                    </p>
                    <p class="mb-0">
                        <strong>Submitted on:</strong> 
                        <?php echo date('M j, Y g:i A', strtotime($parentApplication['created_at'])); ?>
                    </p>
                    <div class="mt-3">
                        <a href="dashboard.php" class="btn btn-primary"><i class="fas fa-arrow-left me-2"></i>Back to Dashboard</a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!$existingApplication && !$parentApplication): ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-user me-2"></i>Personal Information</h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Full Name</label>
                                    <input type="text" class="form-control" name="full_name" 
                                           value="<?php echo htmlspecialchars(($studentDetails['first_name'] ?? '') . ' ' . ($studentDetails['last_name'] ?? '')); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Email</label>
                                    <input type="email" class="form-control" name="email" 
                                           value="<?php echo htmlspecialchars($studentDetails['email'] ?? ''); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Phone</label>
                                    <input type="tel" class="form-control" name="phone" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Date of Birth</label>
                                    <input type="date" class="form-control" name="date_of_birth" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Gender</label>
                                    <select class="form-select" name="gender" required>
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                   
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Address</label>
                                    <input type="text" class="form-control" name="address" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-user-tie me-2"></i>Guardian Information</h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Guardian Name</label>
                                    <input type="text" class="form-control" name="guardian_name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Guardian Phone</label>
                                    <input type="tel" class="form-control" name="guardian_phone" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Guardian Email</label>
                            <input type="email" class="form-control" name="guardian_email">
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-graduation-cap me-2"></i>Educational Background</h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Previous Class</label>
                                    <input type="text" class="form-control" name="previous_class">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-money-bill-wave me-2"></i>Registration Payment</h3>
                        
                        <div class="mb-3">
                            <label class="form-label required-field">Upload Payment Receipt/Proof</label>
                            <p class="text-muted small">Please upload a clear photo of your registration payment receipt. Accepted formats: JPG, PNG, GIF (Max 5MB)</p>
                            
                            <div class="file-upload-wrapper">
                                <input type="file" 
                                       class="file-upload-input" 
                                       name="payment_photo" 
                                       id="payment_photo" 
                                       accept="image/*" 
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
                                      placeholder="Please explain the reason for this registration application..." required></textarea>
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
            <?php elseif ($existingApplication && $existingApplication['status'] === 'rejected'): ?>
                <div class="alert alert-warning mb-3">
                    <strong><i class="fas fa-exclamation-triangle me-2"></i>Previous Application Rejected</strong>
                    <p class="mb-0 mt-2">You may submit a new application addressing the feedback provided.</p>
                </div>
                <!-- Added full form for resubmission after rejection -->
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-user me-2"></i>Personal Information</h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Full Name</label>
                                    <input type="text" class="form-control" name="full_name" 
                                           value="<?php echo htmlspecialchars(($studentDetails['first_name'] ?? '') . ' ' . ($studentDetails['last_name'] ?? '')); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Email</label>
                                    <input type="email" class="form-control" name="email" 
                                           value="<?php echo htmlspecialchars($studentDetails['email'] ?? ''); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Phone</label>
                                    <input type="tel" class="form-control" name="phone" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Date of Birth</label>
                                    <input type="date" class="form-control" name="date_of_birth" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Gender</label>
                                    <select class="form-select" name="gender" required>
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Address</label>
                                    <input type="text" class="form-control" name="address" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-user-tie me-2"></i>Guardian Information</h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Guardian Name</label>
                                    <input type="text" class="form-control" name="guardian_name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required-field">Guardian Phone</label>
                                    <input type="tel" class="form-control" name="guardian_phone" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Guardian Email</label>
                            <input type="email" class="form-control" name="guardian_email">
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-graduation-cap me-2"></i>Educational Background</h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Previous Class</label>
                                    <input type="text" class="form-control" name="previous_class">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-money-bill-wave me-2"></i>Registration Payment</h3>
                        
                        <div class="mb-3">
                            <label class="form-label required-field">Upload Payment Receipt/Proof</label>
                            <p class="text-muted small">Please upload a clear photo of your registration payment receipt. Accepted formats: JPG, PNG, GIF (Max 5MB)</p>
                            
                            <div class="file-upload-wrapper">
                                <input type="file" 
                                       class="file-upload-input" 
                                       name="payment_photo" 
                                       id="payment_photo_rejected" 
                                       accept="image/*" 
                                       required
                                       onchange="previewImage(this)">
                                <label for="payment_photo_rejected" class="file-upload-label" id="upload-label-rejected">
                                    <div class="text-center">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                        <p class="mb-0 fw-bold">Click to upload payment receipt</p>
                                        <p class="text-muted small mb-0">or drag and drop</p>
                                    </div>
                                </label>
                            </div>
                            
                            <div id="preview-container-rejected" style="display: none;">
                                <img id="image-preview-rejected" class="image-preview" alt="Payment receipt preview">
                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImageRejected()">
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
                                      placeholder="Please explain the reason for this registration application..." required></textarea>
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-paper-plane me-2"></i>Resubmit Application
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
                    <p>You have already submitted an application. Please wait for the record officer to review it.</p>
                    <a href="dashboard.php" class="btn btn-primary mt-3">Back to Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Added JavaScript for image preview functionality -->
    <script>
        function previewImage(input) {
            const isRejected = input.id.includes('rejected');
            const preview = document.getElementById(isRejected ? 'image-preview-rejected' : 'image-preview');
            const previewContainer = document.getElementById(isRejected ? 'preview-container-rejected' : 'preview-container');
            const uploadLabel = document.getElementById(isRejected ? 'upload-label-rejected' : 'upload-label');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                    uploadLabel.classList.add('has-file');
                    uploadLabel.innerHTML = '<div class="text-center"><i class="fas fa-check-circle fa-2x text-success mb-2"></i><p class="mb-0 fw-bold text-success">Payment receipt uploaded</p><p class="text-muted small mb-0">Click to change</p></div>';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function removeImage() {
            const input = document.getElementById('payment_photo');
            const preview = document.getElementById('image-preview');
            const previewContainer = document.getElementById('preview-container');
            const uploadLabel = document.getElementById('upload-label');
            
            input.value = '';
            preview.src = '';
            previewContainer.style.display = 'none';
            uploadLabel.classList.remove('has-file');
            uploadLabel.innerHTML = '<div class="text-center"><i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i><p class="mb-0 fw-bold">Click to upload payment receipt</p><p class="text-muted small mb-0">or drag and drop</p></div>';
        }
        
        function removeImageRejected() {
            const input = document.getElementById('payment_photo_rejected');
            const preview = document.getElementById('image-preview-rejected');
            const previewContainer = document.getElementById('preview-container-rejected');
            const uploadLabel = document.getElementById('upload-label-rejected');
            
            input.value = '';
            preview.src = '';
            previewContainer.style.display = 'none';
            uploadLabel.classList.remove('has-file');
            uploadLabel.innerHTML = '<div class="text-center"><i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i><p class="mb-0 fw-bold">Click to upload payment receipt</p><p class="text-muted small mb-0">or drag and drop</p></div>';
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Ethiopian phone number validation
    function isValidEthiopianPhone(phone) {
        const ethiopianPhoneRegex = /^(?:(?:\+251|251|0)?9\d{8})$/;
        return ethiopianPhoneRegex.test(phone.replace(/\s+/g, ''));
    }

    // Previous class validation
    function isValidPreviousClass(previousClass) {
        if (!previousClass) return true; // Optional field
        
        // Extract numeric part from class string (e.g., "Grade 10" -> 10)
        const match = previousClass.match(/\d+/);
        if (!match) return false;
        
        const classNumber = parseInt(match[0]);
        return classNumber >= 1 && classNumber <= 12;
    }

    // Age validation (minimum 5 years old)
    function isValidAge(dateOfBirth) {
        const birthDate = new Date(dateOfBirth);
        const today = new Date();
        const age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            return age - 1 >= 5;
        }
        return age >= 5;
    }

    // Email validation
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // File validation
    function isValidFile(file) {
        if (!file) return false;
        
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        // Check file type
        if (!allowedTypes.includes(file.type)) {
            return { valid: false, message: 'Only JPG, PNG, and GIF images are allowed.' };
        }
        
        // Check file size
        if (file.size > maxSize) {
            return { valid: false, message: 'File size must be less than 5MB.' };
        }
        
        return { valid: true };
    }

    // Form validation function
    function validateForm(form) {
        let isValid = true;
        let errorMessages = [];
        
        // Reset previous error states
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.remove();
        });
        
        // 1. Phone number validation (Student)
        const phone = form.querySelector('[name="phone"]');
        if (phone && phone.value.trim()) {
            if (!isValidEthiopianPhone(phone.value.trim())) {
                phone.classList.add('is-invalid');
                showError(phone, 'Please enter a valid Ethiopian phone number (e.g., 0912345678 or +251912345678)');
                isValid = false;
            }
        }
        
        // 2. Guardian phone validation
        const guardianPhone = form.querySelector('[name="guardian_phone"]');
        if (guardianPhone && guardianPhone.value.trim()) {
            if (!isValidEthiopianPhone(guardianPhone.value.trim())) {
                guardianPhone.classList.add('is-invalid');
                showError(guardianPhone, 'Please enter a valid Ethiopian phone number for guardian');
                isValid = false;
            }
        }
        
        // 3. Previous class validation
        const previousClass = form.querySelector('[name="previous_class"]');
        if (previousClass && previousClass.value.trim()) {
            if (!isValidPreviousClass(previousClass.value.trim())) {
                previousClass.classList.add('is-invalid');
                showError(previousClass, 'Previous class must be between Grade 1 and Grade 12');
                isValid = false;
            }
        }
        
        // 4. Email validation (if editable)
        const email = form.querySelector('[name="email"]');
        if (email && !email.readOnly && email.value.trim()) {
            if (!isValidEmail(email.value.trim())) {
                email.classList.add('is-invalid');
                showError(email, 'Please enter a valid email address');
                isValid = false;
            }
        }
        
        // 5. Guardian email validation
        const guardianEmail = form.querySelector('[name="guardian_email"]');
        if (guardianEmail && guardianEmail.value.trim()) {
            if (!isValidEmail(guardianEmail.value.trim())) {
                guardianEmail.classList.add('is-invalid');
                showError(guardianEmail, 'Please enter a valid email address for guardian');
                isValid = false;
            }
        }
        
        // 6. Date of birth validation (minimum age 5)
        const dateOfBirth = form.querySelector('[name="date_of_birth"]');
        if (dateOfBirth && dateOfBirth.value) {
            if (!isValidAge(dateOfBirth.value)) {
                dateOfBirth.classList.add('is-invalid');
                showError(dateOfBirth, 'Student must be at least 5 years old');
                isValid = false;
            }
            
            // Additional: Date shouldn't be in future
            const birthDate = new Date(dateOfBirth.value);
            const today = new Date();
            if (birthDate > today) {
                dateOfBirth.classList.add('is-invalid');
                showError(dateOfBirth, 'Date of birth cannot be in the future');
                isValid = false;
            }
        }
        
        // 7. File validation
        const fileInput = form.querySelector('input[type="file"][name="payment_photo"]');
        if (fileInput && fileInput.files.length > 0) {
            const file = fileInput.files[0];
            const fileValidation = isValidFile(file);
            if (!fileValidation.valid) {
                fileInput.classList.add('is-invalid');
                showError(fileInput, fileValidation.message);
                isValid = false;
            }
        }
        
        // 8. Required fields validation
        const requiredFields = form.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                const fieldName = field.name.replace(/_/g, ' ');
                showError(field, `${fieldName.charAt(0).toUpperCase() + fieldName.slice(1)} is required`);
                isValid = false;
            }
        });
        
        // 9. Textarea length validation
        const reasonTextarea = form.querySelector('[name="reason_for_application"]');
        if (reasonTextarea && reasonTextarea.value.trim()) {
            if (reasonTextarea.value.trim().length < 10) {
                reasonTextarea.classList.add('is-invalid');
                showError(reasonTextarea, 'Please provide a more detailed reason (minimum 10 characters)');
                isValid = false;
            }
            
            if (reasonTextarea.value.trim().length > 500) {
                reasonTextarea.classList.add('is-invalid');
                showError(reasonTextarea, 'Reason should not exceed 500 characters');
                isValid = false;
            }
        }
        
        // 10. Address length validation
        const address = form.querySelector('[name="address"]');
        if (address && address.value.trim()) {
            if (address.value.trim().length < 10) {
                address.classList.add('is-invalid');
                showError(address, 'Please provide a complete address (minimum 10 characters)');
                isValid = false;
            }
        }
        
        if (!isValid) {
            // Scroll to first error
            const firstError = form.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
            
            // Show summary alert
            alert('Please fix the errors in the form before submitting.');
        }
        
        return isValid;
    }
    
    // Helper function to show error messages
    function showError(inputElement, message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        inputElement.parentNode.appendChild(errorDiv);
    }
    
    // Real-time validation for phone fields
    document.addEventListener('DOMContentLoaded', function() {
        // Add real-time validation for Ethiopian phone numbers
        const phoneInputs = document.querySelectorAll('input[name="phone"], input[name="guardian_phone"]');
        phoneInputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() && !isValidEthiopianPhone(this.value.trim())) {
                    this.classList.add('is-invalid');
                    showError(this, 'Enter Ethiopian number (09... or +251...)');
                } else {
                    this.classList.remove('is-invalid');
                    const errorDiv = this.parentNode.querySelector('.invalid-feedback');
                    if (errorDiv) errorDiv.remove();
                }
            });
            
            // Format phone number as user types
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                
                if (value.startsWith('0')) {
                    value = value.substring(1);
                }
                
                if (value.length > 0) {
                    if (!value.startsWith('9')) {
                        value = '9' + value;
                    }
                    
                    if (value.length > 9) {
                        value = value.substring(0, 9);
                    }
                    
                    // Format as 09XX XXX XXX
                    if (value.length >= 3) {
                        value = value.replace(/(\d{2})(\d{3})(\d{4})/, '$1 $2 $3');
                    }
                    
                    e.target.value = value;
                }
            });
        });
        
        // Real-time validation for previous class
        const previousClassInput = document.querySelector('input[name="previous_class"]');
        if (previousClassInput) {
            previousClassInput.addEventListener('blur', function() {
                if (this.value.trim() && !isValidPreviousClass(this.value.trim())) {
                    this.classList.add('is-invalid');
                    showError(this, 'Enter Grade 1-12 (e.g., Grade 10)');
                } else {
                    this.classList.remove('is-invalid');
                    const errorDiv = this.parentNode.querySelector('.invalid-feedback');
                    if (errorDiv) errorDiv.remove();
                }
            });
            
            // Auto-format previous class input
            previousClassInput.addEventListener('input', function(e) {
                let value = e.target.value;
                const match = value.match(/\d+/);
                if (match && match[0]) {
                    const num = parseInt(match[0]);
                    if (num >= 1 && num <= 12) {
                        e.target.value = `Grade ${num}`;
                    }
                }
            });
        }
        
        // Real-time validation for guardian email
        const guardianEmailInput = document.querySelector('input[name="guardian_email"]');
        if (guardianEmailInput) {
            guardianEmailInput.addEventListener('blur', function() {
                if (this.value.trim() && !isValidEmail(this.value.trim())) {
                    this.classList.add('is-invalid');
                    showError(this, 'Enter a valid email address');
                } else {
                    this.classList.remove('is-invalid');
                    const errorDiv = this.parentNode.querySelector('.invalid-feedback');
                    if (errorDiv) errorDiv.remove();
                }
            });
        }
        
        // Form submission handler
        const forms = document.querySelectorAll('form[method="POST"]');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!validateForm(this)) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }
                
                // Show loading state
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                    submitBtn.disabled = true;
                }
                
                return true;
            });
        });
    });

    // Existing image preview functions (unchanged)
    function previewImage(input) {
        const isRejected = input.id.includes('rejected');
        const preview = document.getElementById(isRejected ? 'image-preview-rejected' : 'image-preview');
        const previewContainer = document.getElementById(isRejected ? 'preview-container-rejected' : 'preview-container');
        const uploadLabel = document.getElementById(isRejected ? 'upload-label-rejected' : 'upload-label');
        
        if (input.files && input.files[0]) {
            const fileValidation = isValidFile(input.files[0]);
            if (!fileValidation.valid) {
                alert(fileValidation.message);
                input.value = '';
                return;
            }
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.style.display = 'block';
                uploadLabel.classList.add('has-file');
                uploadLabel.innerHTML = '<div class="text-center"><i class="fas fa-check-circle fa-2x text-success mb-2"></i><p class="mb-0 fw-bold text-success">Payment receipt uploaded</p><p class="text-muted small mb-0">Click to change</p></div>';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    function removeImage() {
        const input = document.getElementById('payment_photo');
        const preview = document.getElementById('image-preview');
        const previewContainer = document.getElementById('preview-container');
        const uploadLabel = document.getElementById('upload-label');
        
        input.value = '';
        preview.src = '';
        previewContainer.style.display = 'none';
        uploadLabel.classList.remove('has-file');
        uploadLabel.innerHTML = '<div class="text-center"><i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i><p class="mb-0 fw-bold">Click to upload payment receipt</p><p class="text-muted small mb-0">or drag and drop</p></div>';
    }
    
    function removeImageRejected() {
        const input = document.getElementById('payment_photo_rejected');
        const preview = document.getElementById('image-preview-rejected');
        const previewContainer = document.getElementById('preview-container-rejected');
        const uploadLabel = document.getElementById('upload-label-rejected');
        
        input.value = '';
        preview.src = '';
        previewContainer.style.display = 'none';
        uploadLabel.classList.remove('has-file');
        uploadLabel.innerHTML = '<div class="text-center"><i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i><p class="mb-0 fw-bold">Click to upload payment receipt</p><p class="text-muted small mb-0">or drag and drop</p></div>';
    }
</script>
</body>
</html>
