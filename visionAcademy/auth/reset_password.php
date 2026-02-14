<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Set page title
$pageTitle = "Reset Password";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$token = $_GET['token'] ?? '';
$successMessage = '';
$errorMessage = '';
$showForm = false;
$tokenValid = false;
$user_id = null;

// Validate token
if (!empty($token)) {
    try {
        $stmt = $pdo->prepare("
            SELECT id, first_name, last_name, reset_token_expiry 
            FROM users 
            WHERE reset_token = ? AND status = 'active'
        ");
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Check if token is still valid
            $currentTime = date('Y-m-d H:i:s');
            if ($user['reset_token_expiry'] > $currentTime) {
                $tokenValid = true;
                $user_id = $user['id'];
                $showForm = true;
            } else {
                $errorMessage = "This password reset link has expired. Please request a new one.";
            }
        } else {
            $errorMessage = "Invalid password reset link. Please check the URL or request a new reset link.";
        }
        
    } catch (PDOException $e) {
        error_log("Error validating reset token: " . $e->getMessage());
        $errorMessage = "An error occurred while validating your reset link. Please try again.";
    }
} else {
    $errorMessage = "No reset token provided. Please use the link from your email.";
}

// Handle password reset form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate passwords
    if (empty($password) || empty($confirm_password)) {
        $errorMessage = "Please fill in all password fields.";
    } elseif (strlen($password) < 8) {
        $errorMessage = "Password must be at least 8 characters long.";
    } elseif ($password !== $confirm_password) {
        $errorMessage = "Passwords do not match. Please try again.";
    } elseif ($tokenValid && $user_id) {
        try {
            // Hash the new password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Update user password and clear reset token
            $stmt = $pdo->prepare("
                UPDATE users 
                SET password = ?, reset_token = NULL, reset_token_expiry = NULL, 
                    updated_at = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$hashedPassword, $user_id]);
            
            $successMessage = "Your password has been reset successfully!";
            $showForm = false;
            
            // Log the activity
            logActivity("password_reset_complete", "users", $user_id, null, [
                'reset_token_used' => $token
            ]);
            
        } catch (PDOException $e) {
            error_log("Error resetting password: " . $e->getMessage());
            $errorMessage = "An error occurred while resetting your password. Please try again.";
        }
    } else {
        $errorMessage = "Invalid reset token. Please request a new password reset link.";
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
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #0dcaf0;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .auth-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }
        
        .auth-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .auth-body {
            padding: 25px;
        }
        
        .auth-logo {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        
        .auth-logo i {
            font-size: 2rem;
            color: white;
        }
        
        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3);
        }
        
        .auth-footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }
        
        .back-to-login {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .back-to-login:hover {
            color: #0b5ed7;
            text-decoration: underline;
        }
        
        .instruction-text {
            color: var(--secondary-color);
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        
        .success-icon {
            font-size: 3rem;
            color: var(--success-color);
            margin-bottom: 15px;
        }
        
        .password-strength {
            height: 5px;
            border-radius: 5px;
            margin-top: 5px;
            transition: all 0.3s;
        }
        
        .password-requirements {
            font-size: 0.8rem;
            color: var(--secondary-color);
            margin-top: 5px;
        }
        
        .requirement {
            margin-bottom: 3px;
        }
        
        .requirement.met {
            color: var(--success-color);
        }
        
        .requirement.unmet {
            color: var(--secondary-color);
        }
        
        .requirement i {
            margin-right: 5px;
        }
        
        .token-info {
            background-color: #f8f9fa;
            border-left: 4px solid var(--info-color);
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <div class="auth-logo">
                <i class="fas fa-key"></i>
            </div>
            <h4>Reset Your Password</h4>
            <p class="mb-0">Create a new password for your account</p>
        </div>
        
        <div class="auth-body">
            <!-- Alert Messages -->
            <?php if ($successMessage): ?>
                <div class="text-center">
                    <i class="fas fa-check-circle success-icon"></i>
                    <h5 class="text-success"><?php echo $successMessage; ?></h5>
                    <p class="instruction-text">
                        Your password has been successfully reset. You can now log in with your new password.
                    </p>
                    <div class="d-grid gap-2 mt-4">
                        <a href="login.php" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i> Go to Login
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($errorMessage): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo $errorMessage; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                
                <?php if (strpos($errorMessage, 'expired') !== false || strpos($errorMessage, 'Invalid') !== false): ?>
                    <div class="d-grid gap-2 mt-3">
                        <a href="forgot_password.php" class="btn btn-outline-primary">
                            <i class="fas fa-link me-2"></i> Request New Reset Link
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php if ($showForm && $tokenValid): ?>
                <div class="token-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Security Notice:</strong> You are resetting the password for your account. 
                    This link will expire after use.
                </div>
                
                <form method="POST" action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>" id="resetForm">
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Enter new password" required minlength="8">
                            <button type="button" class="input-group-text toggle-password" data-target="password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength" id="passwordStrength"></div>
                        <div class="password-requirements" id="passwordRequirements">
                            <div class="requirement unmet" id="reqLength">
                                <i class="fas fa-circle"></i> At least 8 characters
                            </div>
                            <div class="requirement unmet" id="reqLowercase">
                                <i class="fas fa-circle"></i> One lowercase letter
                            </div>
                            <div class="requirement unmet" id="reqUppercase">
                                <i class="fas fa-circle"></i> One uppercase letter
                            </div>
                            <div class="requirement unmet" id="reqNumber">
                                <i class="fas fa-circle"></i> One number
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="Confirm new password" required minlength="8">
                            <button type="button" class="input-group-text toggle-password" data-target="confirm_password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback" id="confirmPasswordFeedback">
                            Passwords do not match.
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="reset_password" class="btn btn-primary" id="submitButton" disabled>
                            <i class="fas fa-key me-2"></i> Reset Password
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
        
        <div class="auth-footer">
            <a href="login.php" class="back-to-login">
                <i class="fas fa-arrow-left me-1"></i> Back to Login
            </a>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirm_password');
            const passwordStrength = document.getElementById('passwordStrength');
            const submitButton = document.getElementById('submitButton');
            const requirements = {
                length: document.getElementById('reqLength'),
                lowercase: document.getElementById('reqLowercase'),
                uppercase: document.getElementById('reqUppercase'),
                number: document.getElementById('reqNumber')
            };
            
            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const targetInput = document.getElementById(targetId);
                    const icon = this.querySelector('i');
                    
                    if (targetInput.type === 'password') {
                        targetInput.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        targetInput.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });
            
            // Password strength checker
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                let meetsRequirements = true;
                
                // Check length
                if (password.length >= 8) {
                    requirements.length.classList.remove('unmet');
                    requirements.length.classList.add('met');
                    requirements.length.querySelector('i').className = 'fas fa-check-circle';
                    strength += 25;
                } else {
                    requirements.length.classList.remove('met');
                    requirements.length.classList.add('unmet');
                    requirements.length.querySelector('i').className = 'fas fa-circle';
                    meetsRequirements = false;
                }
                
                // Check lowercase
                if (/[a-z]/.test(password)) {
                    requirements.lowercase.classList.remove('unmet');
                    requirements.lowercase.classList.add('met');
                    requirements.lowercase.querySelector('i').className = 'fas fa-check-circle';
                    strength += 25;
                } else {
                    requirements.lowercase.classList.remove('met');
                    requirements.lowercase.classList.add('unmet');
                    requirements.lowercase.querySelector('i').className = 'fas fa-circle';
                    meetsRequirements = false;
                }
                
                // Check uppercase
                if (/[A-Z]/.test(password)) {
                    requirements.uppercase.classList.remove('unmet');
                    requirements.uppercase.classList.add('met');
                    requirements.uppercase.querySelector('i').className = 'fas fa-check-circle';
                    strength += 25;
                } else {
                    requirements.uppercase.classList.remove('met');
                    requirements.uppercase.classList.add('unmet');
                    requirements.uppercase.querySelector('i').className = 'fas fa-circle';
                    meetsRequirements = false;
                }
                
                // Check number
                if (/[0-9]/.test(password)) {
                    requirements.number.classList.remove('unmet');
                    requirements.number.classList.add('met');
                    requirements.number.querySelector('i').className = 'fas fa-check-circle';
                    strength += 25;
                } else {
                    requirements.number.classList.remove('met');
                    requirements.number.classList.add('unmet');
                    requirements.number.querySelector('i').className = 'fas fa-circle';
                    meetsRequirements = false;
                }
                
                // Update strength bar
                if (password.length === 0) {
                    passwordStrength.style.width = '0%';
                    passwordStrength.style.backgroundColor = '#e9ecef';
                } else if (strength <= 25) {
                    passwordStrength.style.width = '25%';
                    passwordStrength.style.backgroundColor = '#dc3545';
                } else if (strength <= 50) {
                    passwordStrength.style.width = '50%';
                    passwordStrength.style.backgroundColor = '#fd7e14';
                } else if (strength <= 75) {
                    passwordStrength.style.width = '75%';
                    passwordStrength.style.backgroundColor = '#ffc107';
                } else {
                    passwordStrength.style.width = '100%';
                    passwordStrength.style.backgroundColor = '#198754';
                }
                
                // Enable/disable submit button based on requirements
                validateForm();
            });
            
            // Confirm password validation
            confirmPasswordInput.addEventListener('input', function() {
                validateForm();
            });
            
            function validateForm() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                const passwordValid = password.length >= 8 && 
                                     /[a-z]/.test(password) && 
                                     /[A-Z]/.test(password) && 
                                     /[0-9]/.test(password);
                const passwordsMatch = password === confirmPassword && password.length > 0;
                
                // Update confirm password validation
                if (confirmPassword.length > 0) {
                    if (passwordsMatch) {
                        confirmPasswordInput.classList.remove('is-invalid');
                        confirmPasswordInput.classList.add('is-valid');
                    } else {
                        confirmPasswordInput.classList.remove('is-valid');
                        confirmPasswordInput.classList.add('is-invalid');
                    }
                } else {
                    confirmPasswordInput.classList.remove('is-valid', 'is-invalid');
                }
                
                // Enable/disable submit button
                submitButton.disabled = !(passwordValid && passwordsMatch);
            }
            
            // Form submission validation
            document.getElementById('resetForm').addEventListener('submit', function(e) {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                
                if (password !== confirmPassword) {
                    e.preventDefault();
                    confirmPasswordInput.classList.add('is-invalid');
                    confirmPasswordInput.focus();
                }
            });
            
            // Add animation to the form
            const formElements = document.querySelectorAll('.form-control, .btn');
            formElements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(10px)';
                element.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, 100 + (index * 100));
            });
        });
    </script>
</body>
</html>