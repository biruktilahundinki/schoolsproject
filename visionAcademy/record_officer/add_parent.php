<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role


// Set page title
$pageTitle = "Add Parent";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$formData = [
    'first_name' => '',
    'last_name' => '',
    'phone' => '',
    'email' => '',
    'username' => '',
    'occupation' => '',
    'address' => '',
    'status' => 'active'
];

$errors = [];
$successMessage = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_parent'])) {
    // Sanitize and validate input
    $formData['first_name'] = sanitizeInput($_POST['first_name'] ?? '');
    $formData['last_name'] = sanitizeInput($_POST['last_name'] ?? '');
    $formData['phone'] = sanitizeInput($_POST['phone'] ?? '');
    $formData['email'] = sanitizeInput($_POST['email'] ?? '');
    $formData['username'] = sanitizeInput($_POST['username'] ?? '');
    $formData['occupation'] = sanitizeInput($_POST['occupation'] ?? '');
    $formData['address'] = sanitizeInput($_POST['address'] ?? '');
    $formData['status'] = sanitizeInput($_POST['status'] ?? 'active');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate required fields
    if (empty($formData['first_name'])) {
        $errors['first_name'] = 'First name is required';
    }
    
    if (empty($formData['last_name'])) {
        $errors['last_name'] = 'Last name is required';
    }
    
    if (empty($formData['phone'])) {
        $errors['phone'] = 'Phone number is required';
    } elseif (!preg_match('/^\+?[0-9]{10,15}$/', $formData['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number';
    }
    
    if (empty($formData['username'])) {
        $errors['username'] = 'Username is required';
    } elseif (strlen($formData['username']) < 3) {
        $errors['username'] = 'Username must be at least 3 characters long';
    }
    
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters long';
    }
    
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }

    // Check if username already exists
    if (empty($errors['username'])) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$formData['username']]);
            if ($stmt->rowCount() > 0) {
                $errors['username'] = 'Username already exists';
            }
        } catch (PDOException $e) {
            error_log("Error checking username: " . $e->getMessage());
            $errors['general'] = 'An error occurred while checking username availability';
        }
    }

    // Check if email already exists (if provided)
    if (!empty($formData['email'])) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$formData['email']]);
            if ($stmt->rowCount() > 0) {
                $errors['email'] = 'Email already exists';
            }
        } catch (PDOException $e) {
            error_log("Error checking email: " . $e->getMessage());
            // Don't show error for email check to avoid blocking form submission
        }
    }

    // If no errors, proceed with insertion
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Create user account first
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password, first_name, last_name, role, status) 
                VALUES (?, ?, ?, ?, ?, 'parent', ?)
            ");
            $stmt->execute([
                $formData['username'],
                $formData['email'],
                $hashedPassword,
                $formData['first_name'],
                $formData['last_name'],
                $formData['status']
            ]);
            
            $userId = $pdo->lastInsertId();

            // Create parent record
            $stmt = $pdo->prepare("
                INSERT INTO parents (user_id, first_name, last_name, phone, email, occupation, address, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $userId,
                $formData['first_name'],
                $formData['last_name'],
                $formData['phone'],
                $formData['email'],
                $formData['occupation'],
                $formData['address'],
                $formData['status']
            ]);

            $parentId = $pdo->lastInsertId();

            $pdo->commit();

            // Log activity
            logActivity("add_parent", "parents", $parentId, null, $formData);

            $successMessage = "Parent added successfully! Parent ID: " . $parentId;

            // Clear form data
            $formData = [
                'first_name' => '',
                'last_name' => '',
                'phone' => '',
                'email' => '',
                'username' => '',
                'occupation' => '',
                'address' => '',
                'status' => 'active'
            ];

        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Error adding parent: " . $e->getMessage());
            $errors['general'] = 'An error occurred while adding the parent: ' . $e->getMessage();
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
        .form-container {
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
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .form-section:last-child {
            border-bottom: none;
        }
        
        .section-title {
            color: #0d6efd;
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .required::after {
            content: " *";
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
        
        .form-help {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 5px;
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
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="manage_parents.php">Manage Parents</a></li>
                        <li class="breadcrumb-item active">Add Parent</li>
                    </ol>
                </nav>
                
                <h2 class="h3 mb-4">Add New Parent</h2>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-container">
                    <div class="form-header">
                        <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Parent Information</h4>
                        <p class="mb-0">Fill in the details below to add a new parent</p>
                    </div>

                    <!-- Alert Messages -->
                    <?php if ($successMessage): ?>
                        <div class="alert alert-success alert-dismissible fade show m-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php echo $successMessage; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($errors['general'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show m-4" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php echo $errors['general']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" id="addParentForm">
                        <!-- Personal Information Section -->
                        <div class="form-section">
                            <h5 class="section-title"><i class="fas fa-user me-2"></i>Personal Information</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label required">First Name</label>
                                    <input type="text" class="form-control <?php echo isset($errors['first_name']) ? 'is-invalid' : ''; ?>" 
                                           id="first_name" name="first_name" 
                                           value="<?php echo htmlspecialchars($formData['first_name']); ?>" 
                                           required>
                                    <?php if (isset($errors['first_name'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['first_name']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label required">Last Name</label>
                                    <input type="text" class="form-control <?php echo isset($errors['last_name']) ? 'is-invalid' : ''; ?>" 
                                           id="last_name" name="last_name" 
                                           value="<?php echo htmlspecialchars($formData['last_name']); ?>" 
                                           required>
                                    <?php if (isset($errors['last_name'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['last_name']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="phone" class="form-label required">Phone Number</label>
                                    <input type="tel" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" 
                                           id="phone" name="phone" 
                                           value="<?php echo htmlspecialchars($formData['phone']); ?>" 
                                           placeholder="+251911223344" 
                                           required>
                                    <?php if (isset($errors['phone'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['phone']; ?></div>
                                    <?php endif; ?>
                                    <div class="form-help">Include country code (e.g., +251 for Ethiopia)</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                           id="email" name="email" 
                                           value="<?php echo htmlspecialchars($formData['email']); ?>">
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                    <?php endif; ?>
                                    
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="occupation" class="form-label">Occupation</label>
                                    <input type="text" class="form-control" 
                                           id="occupation" name="occupation" 
                                           value="<?php echo htmlspecialchars($formData['occupation']); ?>">
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="active" <?php echo $formData['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo $formData['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                                
                                <div class="col-12">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" name="address" 
                                              rows="3"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Account Information Section -->
                        <div class="form-section">
                            <h5 class="section-title"><i class="fas fa-key me-2"></i>Account Information</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="username" class="form-label required">Username</label>
                                    <input type="text" class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>" 
                                           id="username" name="username" 
                                           value="<?php echo htmlspecialchars($formData['username']); ?>" 
                                           required>
                                    <?php if (isset($errors['username'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['username']; ?></div>
                                    <?php endif; ?>
                                    <div class="form-help">Minimum 3 characters. Used for login.</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="password" class="form-label required">Password</label>
                                    <input type="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                                           id="password" name="password" 
                                           required>
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['password']; ?></div>
                                    <?php endif; ?>
                                    <div class="password-strength" id="passwordStrength"></div>
                                    <div class="form-help">Minimum 6 characters</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="confirm_password" class="form-label required">Confirm Password</label>
                                    <input type="password" class="form-control <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>" 
                                           id="confirm_password" name="confirm_password" 
                                           required>
                                    <?php if (isset($errors['confirm_password'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['confirm_password']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-check mt-4 pt-2">
                                        <input class="form-check-input" type="checkbox" id="generate_password" name="generate_password">
                                        <label class="form-check-label" for="generate_password">
                                            Generate random password
                                        </label>
                                    </div>
                                    <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="showPassword">
                                        <i class="fas fa-eye me-1"></i> Show Passwords
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-section">
                            <div class="d-flex justify-content-between">
                                <a href="manage_parents.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Parents
                                </a>
                                <div>
                                    <button type="reset" class="btn btn-outline-danger me-2">
                                        <i class="fas fa-redo me-1"></i> Reset
                                    </button>
                                    <button type="submit" name="add_parent" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Add Parent
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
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
        // ... existing code ...
        
        // ==================== NEW VALIDATION CODE ====================
        
        // Validation functions
        function validateEthiopianPhone(phone) {
            if (!phone || phone.trim() === '') return false;
            
            // Ethiopian phone number patterns:
            // Mobile: +2519XXXXXXXX, 2519XXXXXXXX, 09XXXXXXXX, 9XXXXXXXX
            // Landline: +2511XXXXXXXX, 2511XXXXXXXX, 011XXXXXXXX, 11XXXXXXXX
            const phoneRegex = /^(?:\+251|251|0)?(9\d{8}|1\d{8})$/;
            const cleanedPhone = phone.replace(/\s+/g, '');
            return phoneRegex.test(cleanedPhone);
        }
        
        function validateEmail(email) {
            if (!email || email.trim() === '') return true; // Email is optional
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        function validateName(name) {
            if (!name || name.trim() === '') return false;
            // Name should only contain letters, spaces, hyphens, and apostrophes
            const nameRegex = /^[A-Za-z\s\-']+$/;
            return nameRegex.test(name.trim());
        }
        
        function validateUsername(username) {
            if (!username || username.trim() === '') return false;
            // Username can only contain letters, numbers, dots, and underscores
            const usernameRegex = /^[a-zA-Z0-9._]+$/;
            return usernameRegex.test(username.trim()) && username.length >= 3;
        }
        
        // Real-time validation for phone number
        const phoneInput = document.getElementById('phone');
        phoneInput.addEventListener('blur', function() {
            const phone = this.value.trim();
            const errorElement = this.nextElementSibling;
            
            if (phone && !validateEthiopianPhone(phone)) {
                this.classList.add('is-invalid');
                if (!errorElement || !errorElement.classList.contains('invalid-feedback')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'Please enter a valid Ethiopian phone number (e.g., +251911223344, 0911223344)';
                    this.parentNode.insertBefore(errorDiv, errorElement);
                }
            } else {
                this.classList.remove('is-invalid');
                if (errorElement && errorElement.classList.contains('invalid-feedback')) {
                    errorElement.remove();
                }
                
                // Auto-format phone number
                if (phone && validateEthiopianPhone(phone)) {
                    let formattedPhone = phone.replace(/\D/g, ''); // Remove non-digits
                    
                    if (formattedPhone.startsWith('251')) {
                        formattedPhone = formattedPhone.substring(3);
                    } else if (formattedPhone.startsWith('0')) {
                        formattedPhone = formattedPhone.substring(1);
                    }
                    
                    // Add Ethiopian country code format
                    if (formattedPhone.length === 9) {
                        if (formattedPhone.startsWith('9')) {
                            this.value = '+251' + formattedPhone; // Format as +2519xxxxxxxx
                        } else if (formattedPhone.startsWith('1')) {
                            this.value = '+251' + formattedPhone; // Format as +25111xxxxxxx
                        }
                    }
                }
            }
        });
        
        // Real-time validation for email
        const emailInput = document.getElementById('email');
        emailInput.addEventListener('blur', function() {
            const email = this.value.trim();
            const errorElement = this.nextElementSibling;
            
            if (email && !validateEmail(email)) {
                this.classList.add('is-invalid');
                if (!errorElement || !errorElement.classList.contains('invalid-feedback')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'Please enter a valid email address';
                    this.parentNode.insertBefore(errorDiv, errorElement);
                }
            } else {
                this.classList.remove('is-invalid');
                if (errorElement && errorElement.classList.contains('invalid-feedback')) {
                    errorElement.remove();
                }
            }
        });
        
        // Real-time validation for first name
        const firstNameInput = document.getElementById('first_name');
        firstNameInput.addEventListener('blur', function() {
            const name = this.value.trim();
            const errorElement = this.nextElementSibling;
            
            if (name && !validateName(name)) {
                this.classList.add('is-invalid');
                if (!errorElement || !errorElement.classList.contains('invalid-feedback')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'Name can only contain letters, spaces, hyphens, and apostrophes';
                    this.parentNode.insertBefore(errorDiv, errorElement);
                }
            } else {
                this.classList.remove('is-invalid');
                if (errorElement && errorElement.classList.contains('invalid-feedback')) {
                    errorElement.remove();
                }
            }
        });
        
        // Real-time validation for last name
        const lastNameInput = document.getElementById('last_name');
        lastNameInput.addEventListener('blur', function() {
            const name = this.value.trim();
            const errorElement = this.nextElementSibling;
            
            if (name && !validateName(name)) {
                this.classList.add('is-invalid');
                if (!errorElement || !errorElement.classList.contains('invalid-feedback')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'Name can only contain letters, spaces, hyphens, and apostrophes';
                    this.parentNode.insertBefore(errorDiv, errorElement);
                }
            } else {
                this.classList.remove('is-invalid');
                if (errorElement && errorElement.classList.contains('invalid-feedback')) {
                    errorElement.remove();
                }
            }
        });
        
        // Real-time validation for username
        const usernameInput = document.getElementById('username');
        usernameInput.addEventListener('blur', function() {
            const username = this.value.trim();
            const errorElement = this.nextElementSibling;
            
            if (username && !validateUsername(username)) {
                this.classList.add('is-invalid');
                if (!errorElement || !errorElement.classList.contains('invalid-feedback')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'Username must be at least 3 characters and can only contain letters, numbers, dots, and underscores';
                    this.parentNode.insertBefore(errorDiv, errorElement);
                }
            } else {
                this.classList.remove('is-invalid');
                if (errorElement && errorElement.classList.contains('invalid-feedback')) {
                    errorElement.remove();
                }
            }
        });
        
        // Clear error when user starts typing
        const formInputs = document.querySelectorAll('input, select, textarea');
        formInputs.forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('is-invalid');
                const errorElement = this.nextElementSibling;
                if (errorElement && errorElement.classList.contains('invalid-feedback')) {
                    errorElement.remove();
                }
            });
        });
        
        // Enhanced form validation
        document.getElementById('addParentForm').addEventListener('submit', function(e) {
            let hasErrors = false;
            const errorMessages = [];
            
            // Clear previous error states
            formInputs.forEach(input => {
                input.classList.remove('is-invalid');
                const errorElement = input.nextElementSibling;
                if (errorElement && errorElement.classList.contains('invalid-feedback')) {
                    errorElement.remove();
                }
            });
            
            // Check required fields
            const requiredFields = [
                { id: 'first_name', name: 'First Name' },
                { id: 'last_name', name: 'Last Name' },
                { id: 'phone', name: 'Phone Number' },
                { id: 'username', name: 'Username' },
                { id: 'password', name: 'Password' },
                { id: 'confirm_password', name: 'Confirm Password' }
            ];
            
            requiredFields.forEach(field => {
                const input = document.getElementById(field.id);
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = `${field.name} is required`;
                    input.parentNode.insertBefore(errorDiv, input.nextElementSibling);
                    hasErrors = true;
                    errorMessages.push(`${field.name} is required`);
                }
            });
            
            // Validate Ethiopian phone number
            const phone = phoneInput.value.trim();
            if (phone && !validateEthiopianPhone(phone)) {
                phoneInput.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = 'Please enter a valid Ethiopian phone number';
                phoneInput.parentNode.insertBefore(errorDiv, phoneInput.nextElementSibling);
                hasErrors = true;
                errorMessages.push('Invalid Ethiopian phone number');
            }
            
            // Validate email if provided
            const email = emailInput.value.trim();
            if (email && !validateEmail(email)) {
                emailInput.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = 'Please enter a valid email address';
                emailInput.parentNode.insertBefore(errorDiv, emailInput.nextElementSibling);
                hasErrors = true;
                errorMessages.push('Invalid email address');
            }
            
            // Validate names
            if (firstNameInput.value.trim() && !validateName(firstNameInput.value.trim())) {
                firstNameInput.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = 'First name can only contain letters, spaces, hyphens, and apostrophes';
                firstNameInput.parentNode.insertBefore(errorDiv, firstNameInput.nextElementSibling);
                hasErrors = true;
                errorMessages.push('Invalid first name format');
            }
            
            if (lastNameInput.value.trim() && !validateName(lastNameInput.value.trim())) {
                lastNameInput.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = 'Last name can only contain letters, spaces, hyphens, and apostrophes';
                lastNameInput.parentNode.insertBefore(errorDiv, lastNameInput.nextElementSibling);
                hasErrors = true;
                errorMessages.push('Invalid last name format');
            }
            
            // Validate username
            const username = usernameInput.value.trim();
            if (username && !validateUsername(username)) {
                usernameInput.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = 'Username must be at least 3 characters and can only contain letters, numbers, dots, and underscores';
                usernameInput.parentNode.insertBefore(errorDiv, usernameInput.nextElementSibling);
                hasErrors = true;
                errorMessages.push('Invalid username format');
            }
            
            // Validate password length
            const password = passwordInput.value;
            if (password && password.length < 6) {
                passwordInput.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = 'Password must be at least 6 characters long';
                passwordInput.parentNode.insertBefore(errorDiv, passwordInput.nextElementSibling);
                hasErrors = true;
                errorMessages.push('Password too short');
            }
            
            // Validate password match
            const confirmPassword = confirmPasswordInput.value;
            if (password !== confirmPassword) {
                confirmPasswordInput.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = 'Passwords do not match';
                confirmPasswordInput.parentNode.insertBefore(errorDiv, confirmPasswordInput.nextElementSibling);
                hasErrors = true;
                errorMessages.push('Passwords do not match');
            }
            
            // If there are errors, prevent form submission
            if (hasErrors) {
                e.preventDefault();
                
                // Scroll to first error
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                
                // Show alert with errors
                const errorSummary = errorMessages.join('\n• ');
                alert(`Please fix the following errors:\n\n• ${errorSummary}`);
                return false;
            }
            
            // Additional confirmation
            const parentName = `${firstNameInput.value} ${lastNameInput.value}`;
            return confirm(`Are you sure you want to add ${parentName} as a parent?`);
        });
        
        // ... existing code continues ...
    });
</script>
</body>
</html>
