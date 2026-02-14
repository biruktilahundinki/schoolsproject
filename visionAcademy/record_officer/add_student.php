<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has record officer role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_RECORD_OFFICER, ROLE_ADMIN]);

// Set page title
$pageTitle = "Add New Student";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$formData = [
    'username' => '',
    'email' => '',
    'first_name' => '',
    'last_name' => '',
    'date_of_birth' => '',
    'gender' => '',
    'address' => '',
    'phone' => '',
    'guardian_name' => '',
    'guardian_phone' => '',
    'guardian_relation' => '',
    'class_id' => '',
    'section_id' => '',
    'enrollment_date' => date('Y-m-d')
];

$errors = [];
$message = '';
$message_type = '';

// Get classes and sections for dropdowns
$classes = [];
$sections = [];

try {
    // Get all classes
    $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric");
    $classes = $stmt->fetchAll();
    
    // Get all sections
    $stmt = $pdo->query("SELECT id, section_name, class_id FROM sections ORDER BY class_id, section_name");
    $sections = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes/sections: " . $e->getMessage());
    $message = "Error loading form data. Please try again.";
    $message_type = "danger";
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input data
    foreach ($formData as $key => $value) {
        if (isset($_POST[$key])) {
            $formData[$key] = sanitizeInput($_POST[$key]);
        }
    }
    
    // Validate required fields
    $requiredFields = ['username', 'email', 'first_name', 'last_name', 
                      'date_of_birth', 'gender', 'class_id', 'enrollment_date'];
    
    foreach ($requiredFields as $field) {
        if (empty($formData[$field])) {
            $errors[$field] = "This field is required.";
        }
    }
    
    // Validate email format
    if (!empty($formData['email']) && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address.";
    }
    
    // Validate date format
    if (!empty($formData['date_of_birth']) && !strtotime($formData['date_of_birth'])) {
        $errors['date_of_birth'] = "Please enter a valid date.";
    }
    
    if (!empty($formData['enrollment_date']) && !strtotime($formData['enrollment_date'])) {
        $errors['enrollment_date'] = "Please enter a valid date.";
    }
    
    // Check if username already exists
    if (empty($errors['username'])) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$formData['username']]);
            if ($stmt->fetch()) {
                $errors['username'] = "This username already exists.";
            }
        } catch (PDOException $e) {
            error_log("Error checking username: " . $e->getMessage());
        }
    }
    
    // Check if email already exists
    if (empty($errors['email'])) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$formData['email']]);
            if ($stmt->fetch()) {
                $errors['email'] = "This email already exists.";
            }
        } catch (PDOException $e) {
            error_log("Error checking email: " . $e->getMessage());
        }
    }
    
    // If no errors, proceed with registration
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Generate a temporary password (first 6 chars of username + last 4 digits of phone)
            $temp_password = substr($formData['username'], 0, 6) . substr(preg_replace('/\D/', '', $formData['phone']), -4);
            $hashed_password = password_hash($temp_password, PASSWORD_DEFAULT);
            
            // Insert into users table
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password, role, first_name, last_name, status, created_at)
                VALUES (?, ?, ?, 'student', ?, ?, 'active', NOW())
            ");
            
            $stmt->execute([
                $formData['username'],
                $formData['email'],
                $hashed_password,
                $formData['first_name'],
                $formData['last_name']
            ]);
            
            $user_id = $pdo->lastInsertId();
            
            // Insert into students table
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
                $formData['class_id'],
                $formData['section_id'],
                $formData['enrollment_date']
            ]);

            $student_id = $pdo->lastInsertId();
            
            $pdo->commit();
            
            // Log activity
            logActivity('add_student', 'students', $student_id, null, json_encode($formData));
            
            // Success message with student details
            $message = "Student registered successfully!<br>";
            $message .= "<strong>Username:</strong> " . $formData['username'] . "<br>";
            $message .= "<strong>Temporary Password:</strong> " . $temp_password . "<br>";
            $message .= "<small class='text-danger'>Please advise the student to change their password after first login.</small>";
            $message_type = "success";
            
            // Clear form data
            $formData = array_fill_keys(array_keys($formData), '');
            $formData['enrollment_date'] = date('Y-m-d');
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Error adding student: " . $e->getMessage());
            $message = "Error registering student: " . $e->getMessage();
            $message_type = "danger";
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
        .form-section {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
        }
        
        .section-title {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .required-field::after {
            content: " *";
            color: #dc3545;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background-color: #0b5ed7;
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
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i> Add New Student</h4>
                    </div>
                    <div class="card-body">
                        <!-- Messages -->
                        <?php if (!empty($message)): ?>
                        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="" id="studentForm">
                            <!-- Student Information Section -->
                            <div class="form-section">
                                <h5 class="section-title"><i class="fas fa-user-graduate me-2"></i>Student Information</h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="enrollment_date" class="form-label required-field">Enrollment Date</label>
                                        <input type="date" class="form-control <?php echo isset($errors['enrollment_date']) ? 'is-invalid' : ''; ?>" 
                                               id="enrollment_date" name="enrollment_date" 
                                               value="<?php echo htmlspecialchars($formData['enrollment_date']); ?>" required>
                                        <?php if (isset($errors['enrollment_date'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['enrollment_date']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="date_of_birth" class="form-label required-field">Date of Birth</label>
                                        <input type="date" class="form-control <?php echo isset($errors['date_of_birth']) ? 'is-invalid' : ''; ?>" 
                                               id="date_of_birth" name="date_of_birth" 
                                               value="<?php echo htmlspecialchars($formData['date_of_birth']); ?>" required>
                                        <?php if (isset($errors['date_of_birth'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['date_of_birth']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="first_name" class="form-label required-field">First Name</label>
                                        <input type="text" class="form-control <?php echo isset($errors['first_name']) ? 'is-invalid' : ''; ?>" 
                                               id="first_name" name="first_name" 
                                               value="<?php echo htmlspecialchars($formData['first_name']); ?>" 
                                               placeholder="Enter first name" required>
                                        <?php if (isset($errors['first_name'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['first_name']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="last_name" class="form-label required-field">Last Name</label>
                                        <input type="text" class="form-control <?php echo isset($errors['last_name']) ? 'is-invalid' : ''; ?>" 
                                               id="last_name" name="last_name" 
                                               value="<?php echo htmlspecialchars($formData['last_name']); ?>" 
                                               placeholder="Enter last name" required>
                                        <?php if (isset($errors['last_name'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['last_name']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="gender" class="form-label required-field">Gender</label>
                                        <select class="form-select <?php echo isset($errors['gender']) ? 'is-invalid' : ''; ?>" 
                                                id="gender" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo $formData['gender'] == 'male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo $formData['gender'] == 'female' ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                        <?php if (isset($errors['gender'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['gender']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="class_id" class="form-label required-field">Class</label>
                                        <select class="form-select <?php echo isset($errors['class_id']) ? 'is-invalid' : ''; ?>" 
                                                id="class_id" name="class_id" required>
                                            <option value="">Select Class</option>
                                            <?php foreach ($classes as $class): ?>
                                            <option value="<?php echo $class['id']; ?>" 
                                                <?php echo $formData['class_id'] == $class['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($class['class_name']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <?php if (isset($errors['class_id'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['class_id']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="section_id" class="form-label">Section</label>
                                        <select class="form-select" id="section_id" name="section_id">
                                            <option value="">Select Section</option>
                                            <?php foreach ($sections as $section): ?>
                                            <option value="<?php echo $section['id']; ?>" 
                                                <?php echo $formData['section_id'] == $section['id'] ? 'selected' : ''; ?>
                                                data-class="<?php echo $section['class_id']; ?>">
                                                <?php echo htmlspecialchars($section['section_name']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information Section -->
                            <div class="form-section">
                                <h5 class="section-title"><i class="fas fa-address-book me-2"></i>Contact Information</h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="address" class="form-label">Address</label>
                                        <textarea class="form-control" id="address" name="address" 
                                                  rows="3" placeholder="Enter full address"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="<?php echo htmlspecialchars($formData['phone']); ?>" 
                                               placeholder="Enter phone number">
                                    </div>
                                </div>
                            </div>

                            <!-- Guardian Information Section -->
                            <div class="form-section">
                                <h5 class="section-title"><i class="fas fa-users me-2"></i>Guardian Information</h5>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="guardian_name" class="form-label">Guardian Name</label>
                                        <input type="text" class="form-control" id="guardian_name" name="guardian_name" 
                                               value="<?php echo htmlspecialchars($formData['guardian_name']); ?>" 
                                               placeholder="Enter guardian's name">
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="guardian_phone" class="form-label">Guardian Phone</label>
                                        <input type="tel" class="form-control" id="guardian_phone" name="guardian_phone" 
                                               value="<?php echo htmlspecialchars($formData['guardian_phone']); ?>" 
                                               placeholder="Enter guardian's phone">
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="guardian_relation" class="form-label">Relationship</label>
                                        <input type="text" class="form-control" id="guardian_relation" name="guardian_relation" 
                                               value="<?php echo htmlspecialchars($formData['guardian_relation']); ?>" 
                                               placeholder="e.g., Parent, Guardian">
                                    </div>
                                </div>
                            </div>

                            <!-- Login Information Section -->
                            <div class="form-section">
                                <h5 class="section-title"><i class="fas fa-key me-2"></i>Login Information</h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="username" class="form-label required-field">Username</label>
                                        <input type="text" class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>" 
                                               id="username" name="username" 
                                               value="<?php echo htmlspecialchars($formData['username']); ?>" 
                                               placeholder="Enter username" required>
                                        <?php if (isset($errors['username'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['username']; ?></div>
                                        <?php endif; ?>
                                        <div class="form-text">Username must be unique.</div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label required-field">Email Address</label>
                                        <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                               id="email" name="email" 
                                               value="<?php echo htmlspecialchars($formData['email']); ?>" 
                                               placeholder="Enter email address" required>
                                        <?php if (isset($errors['email'])): ?>
                                            <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                        <?php endif; ?>
                                        <div class="form-text">Email must be unique.</div>
                                    </div>
                                </div>
                                
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    A temporary password will be automatically generated for the student. 
                                    The student should change their password after first login.
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="manage_students.php" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left me-1"></i> Back to Students
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i> Register Student
                                        </button>
                                    </div>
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
        // Filter sections based on selected class
        document.addEventListener('DOMContentLoaded', function() {
            const classSelect = document.getElementById('class_id');
            const sectionSelect = document.getElementById('section_id');
            
            function filterSections() {
                const selectedClass = classSelect.value;
                const options = sectionSelect.options;
                
                for (let i = 0; i < options.length; i++) {
                    const option = options[i];
                    if (option.value === '') {
                        continue;
                    }
                    
                    const classId = option.getAttribute('data-class');
                    if (classId === selectedClass) {
                        option.style.display = '';
                        option.disabled = false;
                    } else {
                        option.style.display = 'none';
                        option.disabled = true;
                    }
                }
                
                // Reset section selection if it's not available for the selected class
                if (sectionSelect.value) {
                    const selectedOption = sectionSelect.options[sectionSelect.selectedIndex];
                    if (selectedOption.disabled) {
                        sectionSelect.value = '';
                    }
                }
            }
            
            classSelect.addEventListener('change', filterSections);
            filterSections(); // Initial filter on page load
        });
    </script>
    
    <!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

<!-- jQuery for easier DOM manipulation -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter sections based on selected class
        const classSelect = document.getElementById('class_id');
        const sectionSelect = document.getElementById('section_id');
        
        function filterSections() {
            const selectedClass = classSelect.value;
            const options = sectionSelect.options;
            
            for (let i = 0; i < options.length; i++) {
                const option = options[i];
                if (option.value === '') {
                    continue;
                }
                
                const classId = option.getAttribute('data-class');
                if (classId === selectedClass) {
                    option.style.display = '';
                    option.disabled = false;
                } else {
                    option.style.display = 'none';
                    option.disabled = true;
                }
            }
            
            // Reset section selection if it's not available for the selected class
            if (sectionSelect.value) {
                const selectedOption = sectionSelect.options[sectionSelect.selectedIndex];
                if (selectedOption.disabled) {
                    sectionSelect.value = '';
                }
            }
        }
        
        classSelect.addEventListener('change', filterSections);
        filterSections(); // Initial filter on page load

        // Validation functions
        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        function validateEthiopianPhone(phone) {
            if (!phone || phone.trim() === '') return true; // Allow empty phone numbers
            // Ethiopian phone number patterns:
            // Mobile: +2519XXXXXXXX, 2519XXXXXXXX, 09XXXXXXXX, 9XXXXXXXX
            // Landline: +2511XXXXXXXX, 2511XXXXXXXX, 011XXXXXXXX, 11XXXXXXXX
            const phoneRegex = /^(?:\+251|251|0)?(9\d{8}|1\d{8})$/;
            return phoneRegex.test(phone.replace(/\s+/g, ''));
        }
        
        function validateStudentAge(dob) {
            if (!dob) return false;
            
            const dobDate = new Date(dob);
            const today = new Date();
            
            // Calculate age
            let age = today.getFullYear() - dobDate.getFullYear();
            const monthDiff = today.getMonth() - dobDate.getMonth();
            
            // Adjust age if birthday hasn't occurred this year yet
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dobDate.getDate())) {
                age--;
            }
            
            return age >= 4;
        }
        
        function validateEnrollmentDate(enrollmentDate, dob) {
            if (!enrollmentDate || !dob) return true;
            
            const enrollment = new Date(enrollmentDate);
            const birth = new Date(dob);
            
            return enrollment >= birth;
        }
        
        function validateName(name) {
            if (!name) return false;
            // Name should only contain letters, spaces, and hyphens
            const nameRegex = /^[A-Za-z\s\-']+$/;
            return nameRegex.test(name.trim());
        }

        // Real-time validation for email
        $('#email').on('blur', function() {
            const email = $(this).val().trim();
            if (email && !validateEmail(email)) {
                $(this).addClass('is-invalid');
                if (!$(this).next('.invalid-feedback').length) {
                    $(this).after('<div class="invalid-feedback">Please enter a valid email address</div>');
                }
            } else {
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').remove();
            }
        });

        // Real-time validation for phone numbers
        $('#phone, #guardian_phone').on('blur', function() {
            const phone = $(this).val().trim();
            if (phone && !validateEthiopianPhone(phone)) {
                $(this).addClass('is-invalid');
                if (!$(this).next('.invalid-feedback').length) {
                    $(this).after('<div class="invalid-feedback">Please enter a valid Ethiopian phone number (e.g., 0912345678 )</div>');
                }
            } else {
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').remove();
            }
        });

        // Real-time validation for student date of birth
        $('#date_of_birth').on('blur', function() {
            const dob = $(this).val();
            if (dob && !validateStudentAge(dob)) {
                $(this).addClass('is-invalid');
                if (!$(this).next('.invalid-feedback').length) {
                    $(this).after('<div class="invalid-feedback">Student must be at least 4 years old</div>');
                }
            } else {
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').remove();
            }
        });

        // Real-time validation for enrollment date
        $('#enrollment_date').on('blur', function() {
            const enrollmentDate = $(this).val();
            const dob = $('#date_of_birth').val();
            
            if (enrollmentDate && dob && !validateEnrollmentDate(enrollmentDate, dob)) {
                $(this).addClass('is-invalid');
                if (!$(this).next('.invalid-feedback').length) {
                    $(this).after('<div class="invalid-feedback">Enrollment date cannot be before date of birth</div>');
                }
            } else {
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').remove();
            }
        });

        // Real-time validation for names
        $('#first_name, #last_name, #guardian_name').on('blur', function() {
            const name = $(this).val().trim();
            if (name && !validateName(name)) {
                $(this).addClass('is-invalid');
                if (!$(this).next('.invalid-feedback').length) {
                    $(this).after('<div class="invalid-feedback">Please enter a valid name (letters, spaces, hyphens only)</div>');
                }
            } else {
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').remove();
            }
        });

        // Form submission validation
        $('#studentForm').submit(function(e) {
            let hasErrors = false;
            
            // Clear previous error states
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            
            // Check all required fields
            const requiredFields = [
                '#username', '#email', '#first_name', '#last_name',
                '#date_of_birth', '#gender', '#class_id', '#enrollment_date'
            ];
            
            requiredFields.forEach(selector => {
                const field = $(selector);
                if (!field.val().trim()) {
                    field.addClass('is-invalid');
                    const fieldName = field.attr('name') || 'This field';
                    field.after(`<div class="invalid-feedback">${fieldName} is required</div>`);
                    hasErrors = true;
                }
            });
            
            // Validate email
            const email = $('#email').val().trim();
            if (email && !validateEmail(email)) {
                $('#email').addClass('is-invalid');
                $('#email').after('<div class="invalid-feedback">Please enter a valid email address</div>');
                hasErrors = true;
            }
            
            // Validate Ethiopian phone numbers
            const phones = ['#phone', '#guardian_phone'];
            phones.forEach(selector => {
                const phone = $(selector).val().trim();
                if (phone && !validateEthiopianPhone(phone)) {
                    $(selector).addClass('is-invalid');
                    $(selector).after('<div class="invalid-feedback">Please enter a valid Ethiopian phone number</div>');
                    hasErrors = true;
                }
            });
            
            // Validate student date of birth
            const dob = $('#date_of_birth').val();
            if (dob && !validateStudentAge(dob)) {
                $('#date_of_birth').addClass('is-invalid');
                $('#date_of_birth').after('<div class="invalid-feedback">Student must be at least 4 years old</div>');
                hasErrors = true;
            }
            
            // Validate enrollment date
            const enrollmentDate = $('#enrollment_date').val();
            if (enrollmentDate && dob && !validateEnrollmentDate(enrollmentDate, dob)) {
                $('#enrollment_date').addClass('is-invalid');
                $('#enrollment_date').after('<div class="invalid-feedback">Enrollment date cannot be before date of birth</div>');
                hasErrors = true;
            }
            
            // Validate names
            const names = ['#first_name', '#last_name', '#guardian_name'];
            names.forEach(selector => {
                const name = $(selector).val().trim();
                if (name && !validateName(name)) {
                    $(selector).addClass('is-invalid');
                    $(selector).after('<div class="invalid-feedback">Please enter a valid name</div>');
                    hasErrors = true;
                }
            });
            
            // Validate username format (no spaces, special characters)
            const username = $('#username').val().trim();
            if (username) {
                const usernameRegex = /^[a-zA-Z0-9_]+$/;
                if (!usernameRegex.test(username)) {
                    $('#username').addClass('is-invalid');
                    $('#username').after('<div class="invalid-feedback">Username can only contain letters, numbers, and underscores</div>');
                    hasErrors = true;
                }
                
                if (username.length < 3) {
                    $('#username').addClass('is-invalid');
                    $('#username').after('<div class="invalid-feedback">Username must be at least 3 characters long</div>');
                    hasErrors = true;
                }
            }
            
            // Validate guardian phone if guardian name is provided
            const guardianName = $('#guardian_name').val().trim();
            const guardianPhone = $('#guardian_phone').val().trim();
            if (guardianName && !guardianPhone) {
                $('#guardian_phone').addClass('is-invalid');
                $('#guardian_phone').after('<div class="invalid-feedback">Phone number is required when guardian name is provided</div>');
                hasErrors = true;
            }
            
            // If there are errors, prevent form submission
            if (hasErrors) {
                e.preventDefault();
                
                // Scroll to first error
                const firstError = $('.is-invalid').first();
                if (firstError.length) {
                    $('html, body').animate({
                        scrollTop: firstError.offset().top - 100
                    }, 500);
                }
                
                // Show alert
                alert('Please fix the errors in the form before submitting.');
                return false;
            }
            
            // Additional confirmation for successful validation
            const studentName = $('#first_name').val() + ' ' + $('#last_name').val();
            return confirm(`Are you sure you want to register ${studentName} as a student?`);
        });
        
        // Clear error when user starts typing
        $('input, select, textarea').on('input change', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').remove();
        });
        
        // Auto-format Ethiopian phone numbers
        $('#phone, #guardian_phone').on('blur', function() {
            let phone = $(this).val().trim();
            if (phone && validateEthiopianPhone(phone)) {
                // Format phone number for display
                phone = phone.replace(/\D/g, ''); // Remove non-digits
                
                if (phone.startsWith('251')) {
                    phone = phone.substring(3);
                } else if (phone.startsWith('0')) {
                    phone = phone.substring(1);
                }
                
                // Add Ethiopian country code format
                if (phone.length === 10) {
                    if (phone.startsWith('9')) {
                        $(this).val('09' + phone); // Format as 09xxxxxxxx
                    } else if (phone.startsWith('1')) {
                        $(this).val('07' + phone); // Format as 011xxxxxxx
                    }
                }
            }
        });
    });
</script>

</body>
</html>
