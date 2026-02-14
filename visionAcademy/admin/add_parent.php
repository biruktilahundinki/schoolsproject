<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_RECORD_OFFICER]);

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

// Helper functions for validation
function validateEthiopianPhone($phone) {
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
    
    // Check for common invalid patterns
    if (strpos($email_parts[0], '..') !== false) {
        return false;
    }
    
    if (strpos($email_parts[1], '..') !== false) {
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

    // ========== VALIDATION START ==========
    
    // 1. Validate required fields (don't take empty input)
    if (empty($formData['first_name'])) {
        $errors['first_name'] = 'First name is required';
    } elseif (!validateName($formData['first_name'])) {
        $errors['first_name'] = 'First name can only contain letters, spaces, hyphens, and apostrophes (minimum 2 letters)';
    }
    
    if (empty($formData['last_name'])) {
        $errors['last_name'] = 'Last name is required';
    } elseif (!validateName($formData['last_name'])) {
        $errors['last_name'] = 'Last name can only contain letters, spaces, hyphens, and apostrophes (minimum 2 letters)';
    }
    
    if (empty($formData['phone'])) {
        $errors['phone'] = 'Phone number is required';
    } elseif (!validateEthiopianPhone($formData['phone'])) {
        $errors['phone'] = 'Please enter a valid Ethiopian phone number (e.g., +251911223344 or 0911223344)';
    }
    
    // Email validation (REQUIRED field for login)
    if (empty($formData['email'])) {
        $errors['email'] = 'Email is required for login';
    } elseif (!validateEmailFormat($formData['email'])) {
        $errors['email'] = 'Please enter a valid email address';
    } elseif (strlen($formData['email']) > 100) {
        $errors['email'] = 'Email cannot exceed 100 characters';
    }
    
    if (empty($formData['username'])) {
        $errors['username'] = 'Username is required';
    } elseif (strlen($formData['username']) < 3) {
        $errors['username'] = 'Username must be at least 3 characters long';
    } elseif (!preg_match('/^[a-zA-Z0-9._-]+$/', $formData['username'])) {
        $errors['username'] = 'Username can only contain letters, numbers, dots, hyphens, and underscores';
    } elseif (strlen($formData['username']) > 30) {
        $errors['username'] = 'Username cannot exceed 30 characters';
    }
    
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters long';
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $errors['password'] = 'Password must contain at least one uppercase letter';
    } elseif (!preg_match('/[a-z]/', $password)) {
        $errors['password'] = 'Password must contain at least one lowercase letter';
    } elseif (!preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'Password must contain at least one number';
    } elseif (strlen($password) > 64) {
        $errors['password'] = 'Password cannot exceed 64 characters';
    }
    
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }
    
    // Occupation validation (if provided)
    if (!empty($formData['occupation'])) {
        if (strlen($formData['occupation']) > 100) {
            $errors['occupation'] = 'Occupation cannot exceed 100 characters';
        } elseif (!preg_match('/^[a-zA-Z\s\-\'&.,]+$/', $formData['occupation'])) {
            $errors['occupation'] = 'Occupation contains invalid characters';
        }
    }
    
    // Address validation (if provided)
    if (!empty($formData['address'])) {
        if (strlen($formData['address']) < 10) {
            $errors['address'] = 'Address should be at least 10 characters for accurate location';
        } elseif (strlen($formData['address']) > 500) {
            $errors['address'] = 'Address cannot exceed 500 characters';
        }
    }
    
    // Status validation
    if (!in_array($formData['status'], ['active', 'inactive'])) {
        $errors['status'] = 'Invalid status selected';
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

    // Check if email already exists
    if (empty($errors['email'])) {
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
    
    // Check if phone number already exists
    if (empty($errors['phone'])) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM parents WHERE phone = ?");
            $stmt->execute([$formData['phone']]);
            if ($stmt->rowCount() > 0) {
                $errors['phone'] = 'Phone number already registered to another parent';
            }
        } catch (PDOException $e) {
            error_log("Error checking phone: " . $e->getMessage());
            // Don't show error for phone check
        }
    }
    
    // ========== VALIDATION END ==========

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
        
        .password-feedback {
            font-size: 0.75rem;
            margin-top: 5px;
            color: #6c757d;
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
                                    <label for="email" class="form-label required">Email Address</label>
                                    <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                           id="email" name="email" 
                                           value="<?php echo htmlspecialchars($formData['email']); ?>"
                                           required>
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                    <?php endif; ?>
                                    <div class="form-help">Used for login and notifications</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="occupation" class="form-label">Occupation</label>
                                    <input type="text" class="form-control <?php echo isset($errors['occupation']) ? 'is-invalid' : ''; ?>" 
                                           id="occupation" name="occupation" 
                                           value="<?php echo htmlspecialchars($formData['occupation']); ?>">
                                    <?php if (isset($errors['occupation'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['occupation']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select <?php echo isset($errors['status']) ? 'is-invalid' : ''; ?>" id="status" name="status">
                                        <option value="active" <?php echo $formData['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo $formData['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                    <?php if (isset($errors['status'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['status']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-12">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control <?php echo isset($errors['address']) ? 'is-invalid' : ''; ?>" id="address" name="address" 
                                              rows="3"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                                    <?php if (isset($errors['address'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['address']; ?></div>
                                    <?php endif; ?>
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
                                    <div class="password-feedback" id="passwordFeedback"></div>
                                    <div class="form-help">Minimum 8 characters with uppercase, lowercase, number, and special character</div>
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
        
        // Email validation function (more strict for login)
        function validateEmailJS(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                return false;
            }
            
            const emailParts = email.split('@');
            if (emailParts.length !== 2) {
                return false;
            }
            
            // Validate local part (more strict for login)
            const localPartRegex = /^[a-zA-Z0-9][a-zA-Z0-9._%+-]*[a-zA-Z0-9]$/;
            if (!localPartRegex.test(emailParts[0])) {
                return false;
            }
            
            // Validate domain part
            const domainRegex = /^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            if (!domainRegex.test(emailParts[1])) {
                return false;
            }
            
            // Check for consecutive dots
            if (emailParts[0].includes('..') || emailParts[1].includes('..')) {
                return false;
            }
            
            return true;
        }
        
        // Name validation function
        function validateNameJS(name) {
            const nameRegex = /^[a-zA-Z\s'-]+$/;
            if (!nameRegex.test(name)) {
                return false;
            }
            
            if (name.trim().length < 2) {
                return false;
            }
            
            const invalidRegex = /^[\s'-]+$/;
            if (invalidRegex.test(name)) {
                return false;
            }
            
            return true;
        }
        
        // Password strength checker
        function checkPasswordStrength(password) {
            let strength = 0;
            const feedback = [];
            
            // Length check
            if (password.length >= 8) strength++;
            else feedback.push('At least 8 characters');
            
            // Lowercase check
            if (/[a-z]/.test(password)) strength++;
            else feedback.push('Lowercase letter');
            
            // Uppercase check
            if (/[A-Z]/.test(password)) strength++;
            else feedback.push('Uppercase letter');
            
            // Number check
            if (/[0-9]/.test(password)) strength++;
            else feedback.push('Number');
            
            // Special character check
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            else feedback.push('Special character');
            
            return { strength, feedback };
        }

        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirm_password');
            const passwordStrength = document.getElementById('passwordStrength');
            const passwordFeedback = document.getElementById('passwordFeedback');
            const generatePasswordCheckbox = document.getElementById('generate_password');
            const showPasswordButton = document.getElementById('showPassword');
            const phoneInput = document.getElementById('phone');
            const emailInput = document.getElementById('email');
            const firstNameInput = document.getElementById('first_name');
            const lastNameInput = document.getElementById('last_name');
            const usernameInput = document.getElementById('username');
            const occupationInput = document.getElementById('occupation');
            const addressInput = document.getElementById('address');
            let passwordsVisible = false;

            // Real-time phone validation
            phoneInput.addEventListener('blur', function() {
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

            // Real-time email validation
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
                    feedback.textContent = 'Email is required for login';
                }
            });

            // Real-time name validation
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

            // Real-time username validation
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
                    } else if (!/^[a-zA-Z0-9._-]+$/.test(this.value)) {
                        this.classList.add('is-invalid');
                        let feedback = this.nextElementSibling;
                        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            this.parentNode.appendChild(feedback);
                        }
                        feedback.textContent = 'Username can only contain letters, numbers, dots, hyphens, and underscores';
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

            // Real-time occupation validation
            occupationInput.addEventListener('blur', function() {
                if (this.value.trim()) {
                    if (this.value.length > 100) {
                        this.classList.add('is-invalid');
                        let feedback = this.nextElementSibling;
                        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            this.parentNode.appendChild(feedback);
                        }
                        feedback.textContent = 'Occupation cannot exceed 100 characters';
                    } else if (!/^[a-zA-Z\s\-'&.,]+$/.test(this.value)) {
                        this.classList.add('is-invalid');
                        let feedback = this.nextElementSibling;
                        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            this.parentNode.appendChild(feedback);
                        }
                        feedback.textContent = 'Occupation contains invalid characters';
                    } else {
                        this.classList.remove('is-invalid');
                        const feedback = this.nextElementSibling;
                        if (feedback && feedback.classList.contains('invalid-feedback')) {
                            feedback.remove();
                        }
                    }
                }
            });

            // Real-time address validation
            addressInput.addEventListener('blur', function() {
                if (this.value.trim()) {
                    if (this.value.length < 10) {
                        this.classList.add('is-invalid');
                        let feedback = this.nextElementSibling;
                        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            this.parentNode.appendChild(feedback);
                        }
                        feedback.textContent = 'Address should be at least 10 characters for accurate location';
                    } else if (this.value.length > 500) {
                        this.classList.add('is-invalid');
                        let feedback = this.nextElementSibling;
                        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                            feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            this.parentNode.appendChild(feedback);
                        }
                        feedback.textContent = 'Address cannot exceed 500 characters';
                    } else {
                        this.classList.remove('is-invalid');
                        const feedback = this.nextElementSibling;
                        if (feedback && feedback.classList.contains('invalid-feedback')) {
                            feedback.remove();
                        }
                    }
                }
            });

            // Password strength indicator with detailed feedback
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const { strength, feedback } = checkPasswordStrength(password);
                
                // Update strength indicator
                passwordStrength.className = 'password-strength';
                passwordFeedback.innerHTML = ''; // Clear previous feedback
                
                if (password.length === 0) {
                    passwordStrength.style.width = '0';
                } else {
                    // Create feedback list
                    if (feedback.length > 0) {
                        passwordFeedback.innerHTML = '<strong>Requirements:</strong><br>' + feedback.join('<br>');
                    }
                    
                    // Update strength bar
                    if (strength <= 1) {
                        passwordStrength.className += ' strength-weak';
                    } else if (strength === 2) {
                        passwordStrength.className += ' strength-fair';
                    } else if (strength === 3) {
                        passwordStrength.className += ' strength-good';
                    } else {
                        passwordStrength.className += ' strength-strong';
                    }
                }
            });

            // Generate random password with strong requirements
            generatePasswordCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    const randomPassword = generateStrongPassword(12);
                    passwordInput.value = randomPassword;
                    confirmPasswordInput.value = randomPassword;
                    
                    // Trigger strength calculation
                    const event = new Event('input');
                    passwordInput.dispatchEvent(event);
                } else {
                    passwordInput.value = '';
                    confirmPasswordInput.value = '';
                    passwordStrength.style.width = '0';
                    passwordStrength.innerHTML = '';
                    passwordFeedback.innerHTML = '';
                }
            });

            // Show/hide passwords
            showPasswordButton.addEventListener('click', function() {
                passwordsVisible = !passwordsVisible;
                const type = passwordsVisible ? 'text' : 'password';
                passwordInput.type = type;
                confirmPasswordInput.type = type;
                
                this.innerHTML = passwordsVisible ? 
                    '<i class="fas fa-eye-slash me-1"></i> Hide Passwords' : 
                    '<i class="fas fa-eye me-1"></i> Show Passwords';
            });

            // Form validation on submit
            document.getElementById('addParentForm').addEventListener('submit', function(e) {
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
                        feedback.textContent = field.id === 'email' ? 'Email is required for login' : 'This field is required';
                        errorMessages.push(`${field.previousElementSibling.textContent} is required`);
                    }
                });
                
                // Validate phone
                if (phoneInput.value.trim() && !validateEthiopianPhoneJS(phoneInput.value)) {
                    isValid = false;
                    phoneInput.classList.add('is-invalid');
                    errorMessages.push('Please enter a valid Ethiopian phone number');
                }
                
                // Validate email format if not empty
                if (emailInput.value.trim()) {
                    if (!validateEmailJS(emailInput.value)) {
                        isValid = false;
                        emailInput.classList.add('is-invalid');
                        errorMessages.push('Please enter a valid email address');
                    } else if (emailInput.value.length > 100) {
                        isValid = false;
                        emailInput.classList.add('is-invalid');
                        errorMessages.push('Email cannot exceed 100 characters');
                    }
                }
                
                // Validate names
                if (firstNameInput.value.trim() && !validateNameJS(firstNameInput.value)) {
                    isValid = false;
                    firstNameInput.classList.add('is-invalid');
                    errorMessages.push('First name must contain only letters, spaces, hyphens, and apostrophes (minimum 2 letters)');
                }
                
                if (lastNameInput.value.trim() && !validateNameJS(lastNameInput.value)) {
                    isValid = false;
                    lastNameInput.classList.add('is-invalid');
                    errorMessages.push('Last name must contain only letters, spaces, hyphens, and apostrophes (minimum 2 letters)');
                }
                
                // Validate username
                if (usernameInput.value.trim()) {
                    if (usernameInput.value.length < 3) {
                        isValid = false;
                        usernameInput.classList.add('is-invalid');
                        errorMessages.push('Username must be at least 3 characters long');
                    } else if (usernameInput.value.length > 30) {
                        isValid = false;
                        usernameInput.classList.add('is-invalid');
                        errorMessages.push('Username cannot exceed 30 characters');
                    }
                }
                
                // Validate password
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                const { strength, feedback } = checkPasswordStrength(password);
                
                if (password) {
                    if (password.length < 8) {
                        isValid = false;
                        passwordInput.classList.add('is-invalid');
                        errorMessages.push('Password must be at least 8 characters long');
                    } else if (strength < 4) {
                        isValid = false;
                        passwordInput.classList.add('is-invalid');
                        errorMessages.push('Password must contain uppercase, lowercase, number, and special character');
                    }
                }
                
                if (password !== confirmPassword) {
                    isValid = false;
                    confirmPasswordInput.classList.add('is-invalid');
                    errorMessages.push('Passwords do not match');
                }
                
                // Validate address
                if (addressInput.value.trim() && addressInput.value.length < 10) {
                    isValid = false;
                    addressInput.classList.add('is-invalid');
                    errorMessages.push('Address should be at least 10 characters for accurate location');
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

            // Helper function to generate strong random password
            function generateStrongPassword(length) {
                const lowercase = 'abcdefghijklmnopqrstuvwxyz';
                const uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                const numbers = '0123456789';
                const special = '!@#$%^&*()_+-=[]{}|;:,.<>?';
                
                let password = '';
                
                // Ensure at least one of each type
                password += lowercase.charAt(Math.floor(Math.random() * lowercase.length));
                password += uppercase.charAt(Math.floor(Math.random() * uppercase.length));
                password += numbers.charAt(Math.floor(Math.random() * numbers.length));
                password += special.charAt(Math.floor(Math.random() * special.length));
                
                // Fill the rest with random characters from all sets
                const allChars = lowercase + uppercase + numbers + special;
                for (let i = 4; i < length; i++) {
                    password += allChars.charAt(Math.floor(Math.random() * allChars.length));
                }
                
                // Shuffle the password
                return password.split('').sort(() => Math.random() - 0.5).join('');
            }

            // Auto-generate username from first and last name
            function generateUsername() {
                const firstName = firstNameInput.value.toLowerCase().replace(/[^a-z]/g, '');
                const lastName = lastNameInput.value.toLowerCase().replace(/[^a-z]/g, '');
                
                if (firstName && lastName) {
                    // Generate username as firstname.lastname
                    usernameInput.value = firstName + '.' + lastName;
                    
                    // Trigger input event to show validation
                    const event = new Event('input');
                    usernameInput.dispatchEvent(event);
                }
            }
            
            firstNameInput.addEventListener('blur', generateUsername);
            lastNameInput.addEventListener('blur', generateUsername);
        });
    </script>
</body>
</html>