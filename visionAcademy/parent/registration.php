<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has parent role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_PARENT);

// Set page title
$pageTitle = "Student Registration";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$message = '';
$messageType = '';
$formData = [
    'first_name' => '',
    'last_name' => '',
    'date_of_birth' => '',
    'gender' => '',
    'address' => '',
    'phone' => '',
    'guardian_name' => '',
    'guardian_relation' => '',
    'guardian_phone' => '',
    'guardian_email' => '',
    'emergency_contact' => '',
    'medical_conditions' => '',
    'previous_school' => '',
    'enrollment_date' => date('Y-m-d')
];

// Get available classes for selection
$availableClasses = [];
try {
    $stmt = $pdo->query("
        SELECT id, class_name, class_numeric 
        FROM classes 
        WHERE academic_year = '2025'
        ORDER BY class_numeric
    ");
    $availableClasses = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_student'])) {
    // Sanitize input data
    $formData = array_map('sanitizeInput', $_POST);
    
    // Basic validation
    $errors = [];
    
    if (empty($formData['first_name'])) $errors[] = "First name is required";
    if (empty($formData['last_name'])) $errors[] = "Last name is required";
    if (empty($formData['date_of_birth'])) $errors[] = "Date of birth is required";
    if (empty($formData['gender'])) $errors[] = "Gender is required";
    if (empty($formData['guardian_name'])) $errors[] = "Guardian name is required";
    if (empty($formData['guardian_phone'])) $errors[] = "Guardian phone is required";
    
    // Validate date of birth (student should be between 5 and 25 years old)
    if (!empty($formData['date_of_birth'])) {
        $birthDate = new DateTime($formData['date_of_birth']);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        
        if ($age < 5 || $age > 25) {
            $errors[] = "Student age must be between 5 and 25 years";
        }
    }
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Generate unique student ID
            $studentId = 'STU' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            // Check if student ID already exists
            $stmt = $pdo->prepare("SELECT id FROM students WHERE student_id = ?");
            $stmt->execute([$studentId]);
            
            if ($stmt->rowCount() > 0) {
                // Regenerate if exists
                $studentId = 'STU' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            }
            
            // Create user account for student
            $username = strtolower($formData['first_name'] . '.' . $formData['last_name'] . mt_rand(100, 999));
            $email = $username . '@ambicho.edu';
            $tempPassword = bin2hex(random_bytes(4)); // Temporary password
            
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password, first_name, last_name, role, status) 
                VALUES (?, ?, ?, ?, ?, 'student', 'active')
            ");
            $stmt->execute([
                $username,
                $email,
                password_hash($tempPassword, PASSWORD_DEFAULT),
                $formData['first_name'],
                $formData['last_name']
            ]);
            
            $userId = $pdo->lastInsertId();
            
            // Create student record
            $stmt = $pdo->prepare("
                INSERT INTO students (
                    user_id, student_id, date_of_birth, gender, address, phone,
                    guardian_name, guardian_relation, guardian_phone, guardian_email,
                    emergency_contact, medical_conditions, previous_school, enrollment_date
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $userId,
                $studentId,
                $formData['date_of_birth'],
                $formData['gender'],
                $formData['address'],
                $formData['phone'],
                $formData['guardian_name'],
                $formData['guardian_relation'],
                $formData['guardian_phone'],
                $formData['guardian_email'],
                $formData['emergency_contact'],
                $formData['medical_conditions'],
                $formData['previous_school'],
                $formData['enrollment_date']
            ]);
            
            $studentDbId = $pdo->lastInsertId();
            
            // Link student to parent
            $stmt = $pdo->prepare("
                INSERT INTO parent_students (parent_id, student_id, relationship, is_primary) 
                VALUES (?, ?, ?, 1)
            ");
            $stmt->execute([
                $_SESSION['parent_id'],
                $studentDbId,
                $formData['guardian_relation']
            ]);
            
            $pdo->commit();
            
            $message = "Student registered successfully! Student ID: <strong>$studentId</strong><br>
                       Username: <strong>$username</strong><br>
                       Temporary Password: <strong>$tempPassword</strong><br>
                       <small class='text-danger'>Please save this password and change it after first login.</small>";
            $messageType = "success";
            
            // Log activity
            logActivity("register_student", "students", $studentDbId, null, [
                'student_id' => $studentId,
                'name' => $formData['first_name'] . ' ' . $formData['last_name']
            ]);
            
            // Reset form
            $formData = [
                'first_name' => '',
                'last_name' => '',
                'date_of_birth' => '',
                'gender' => '',
                'address' => '',
                'phone' => '',
                'guardian_name' => '',
                'guardian_relation' => '',
                'guardian_phone' => '',
                'guardian_email' => '',
                'emergency_contact' => '',
                'medical_conditions' => '',
                'previous_school' => '',
                'enrollment_date' => date('Y-m-d')
            ];
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Error registering student: " . $e->getMessage());
            $message = "Error registering student: " . $e->getMessage();
            $messageType = "danger";
        }
    } else {
        $message = "Please fix the following errors:<br>" . implode('<br>', $errors);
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
        .registration-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .form-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .section-header {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #0d6efd;
        }
        
        .required-field::after {
            content: " *";
            color: #dc3545;
        }
        
        .success-alert {
            border-left: 4px solid #198754;
        }
        
        .info-box {
            background: #e7f3ff;
            border: 1px solid #b6d4fe;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="registration-card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Student Registration</h4>
                        <p class="mb-0">Register a new student for Ambicho High School</p>
                    </div>
                    <div class="card-body p-4">
                        <!-- Alert Messages -->
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show <?php echo $messageType === 'success' ? 'success-alert' : ''; ?>" role="alert">
                                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Information Box -->
                        <div class="info-box">
                            <h6><i class="fas fa-info-circle me-2"></i>Registration Information</h6>
                            <p class="mb-2">Please fill out all required fields marked with <span class="text-danger">*</span>.</p>
                            <p class="mb-0">After registration, the student will receive automatic login credentials to access their account.</p>
                        </div>

                        <form method="POST" action="" id="registrationForm">
                            <!-- Student Personal Information -->
                            <div class="form-section">
                                <h5 class="section-header">
                                    <i class="fas fa-user me-2"></i>Student Personal Information
                                </h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="first_name" class="form-label required-field">First Name</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" 
                                               value="<?php echo htmlspecialchars($formData['first_name']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="last_name" class="form-label required-field">Last Name</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                               value="<?php echo htmlspecialchars($formData['last_name']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="date_of_birth" class="form-label required-field">Date of Birth</label>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                                               value="<?php echo htmlspecialchars($formData['date_of_birth']); ?>" required>
                                        <div class="form-text">Student must be between 5 and 25 years old</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="gender" class="form-label required-field">Gender</label>
                                        <select class="form-select" id="gender" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo $formData['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo $formData['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="address" class="form-label">Address</label>
                                        <textarea class="form-control" id="address" name="address" rows="3"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="<?php echo htmlspecialchars($formData['phone']); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="enrollment_date" class="form-label">Enrollment Date</label>
                                        <input type="date" class="form-control" id="enrollment_date" name="enrollment_date" 
                                               value="<?php echo htmlspecialchars($formData['enrollment_date']); ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Guardian Information -->
                            <div class="form-section">
                                <h5 class="section-header">
                                    <i class="fas fa-users me-2"></i>Guardian Information
                                </h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="guardian_name" class="form-label required-field">Guardian Full Name</label>
                                        <input type="text" class="form-control" id="guardian_name" name="guardian_name" 
                                               value="<?php echo htmlspecialchars($formData['guardian_name']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="guardian_relation" class="form-label required-field">Relationship to Student</label>
                                        <select class="form-select" id="guardian_relation" name="guardian_relation" required>
                                            <option value="">Select Relationship</option>
                                            <option value="Father" <?php echo $formData['guardian_relation'] === 'Father' ? 'selected' : ''; ?>>Father</option>
                                            <option value="Mother" <?php echo $formData['guardian_relation'] === 'Mother' ? 'selected' : ''; ?>>Mother</option>
                                            <option value="Guardian" <?php echo $formData['guardian_relation'] === 'Guardian' ? 'selected' : ''; ?>>Guardian</option>
                                            <option value="Other" <?php echo $formData['guardian_relation'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="guardian_phone" class="form-label required-field">Guardian Phone</label>
                                        <input type="tel" class="form-control" id="guardian_phone" name="guardian_phone" 
                                               value="<?php echo htmlspecialchars($formData['guardian_phone']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="guardian_email" class="form-label">Guardian Email</label>
                                        <input type="email" class="form-control" id="guardian_email" name="guardian_email" 
                                               value="<?php echo htmlspecialchars($formData['guardian_email']); ?>">
                                    </div>
                                    <div class="col-12">
                                        <label for="emergency_contact" class="form-label">Emergency Contact (Other than Guardian)</label>
                                        <input type="text" class="form-control" id="emergency_contact" name="emergency_contact" 
                                               value="<?php echo htmlspecialchars($formData['emergency_contact']); ?>">
                                        <div class="form-text">Name and phone number of alternative emergency contact</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div class="form-section">
                                <h5 class="section-header">
                                    <i class="fas fa-file-medical me-2"></i>Additional Information
                                </h5>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="medical_conditions" class="form-label">Medical Conditions/Allergies</label>
                                        <textarea class="form-control" id="medical_conditions" name="medical_conditions" rows="3" 
                                                  placeholder="List any medical conditions, allergies, or special needs..."><?php echo htmlspecialchars($formData['medical_conditions']); ?></textarea>
                                        <div class="form-text">Please disclose any important medical information for student safety</div>
                                    </div>
                                    <div class="col-12">
                                        <label for="previous_school" class="form-label">Previous School (if any)</label>
                                        <input type="text" class="form-control" id="previous_school" name="previous_school" 
                                               value="<?php echo htmlspecialchars($formData['previous_school']); ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <a href="dashboard.php" class="btn btn-outline-secondary w-100">
                                        <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" name="register_student" class="btn btn-primary w-100">
                                        <i class="fas fa-user-plus me-2"></i> Register Student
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
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Date of birth validation
            const dobInput = document.getElementById('date_of_birth');
            if (dobInput) {
                dobInput.addEventListener('change', function() {
                    const birthDate = new Date(this.value);
                    const today = new Date();
                    const age = today.getFullYear() - birthDate.getFullYear();
                    
                    if (age < 5 || age > 25) {
                        this.setCustomValidity('Student age must be between 5 and 25 years');
                    } else {
                        this.setCustomValidity('');
                    }
                });
            }
            
            // Form submission confirmation
            const form = document.getElementById('registrationForm');
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('[required]');
                let valid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        valid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
                
                if (!valid) {
                    e.preventDefault();
                    alert('Please fill in all required fields marked with *.');
                }
            });
            
            // Auto-format phone numbers
            const phoneInputs = document.querySelectorAll('input[type="tel"]');
            phoneInputs.forEach(input => {
                input.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9+]/g, '');
                });
            });
        });
    </script>
</body>
</html>