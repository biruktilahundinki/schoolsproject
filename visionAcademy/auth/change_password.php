<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in
redirectIfNotLoggedIn();

// Set page title
$pageTitle = "Change Password";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$current_password = $new_password = $confirm_password = "";
$current_password_err = $new_password_err = $confirm_password_err = "";
$success_message = "";

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validate current password
    if (empty(trim($_POST["current_password"]))) {
        $current_password_err = "Please enter your current password.";
    } else {
        $current_password = trim($_POST["current_password"]);
        
        // Check if current password is correct
        try {
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            
            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch();
                if (!password_verify($current_password, $user['password'])) {
                    $current_password_err = "Current password is incorrect.";
                }
            }
        } catch (PDOException $e) {
            error_log("Error verifying current password: " . $e->getMessage());
            $current_password_err = "An error occurred. Please try again.";
        }
    }
    
    // Validate new password
    if (empty(trim($_POST["new_password"]))) {
        $new_password_err = "Please enter a new password.";
    } elseif (strlen(trim($_POST["new_password"])) < 8) {
        $new_password_err = "Password must have at least 8 characters.";
    } else {
        $new_password = trim($_POST["new_password"]);
        
        // Check if new password is different from current password
        if (!empty($current_password) && $current_password === $new_password) {
            $new_password_err = "New password cannot be the same as current password.";
        }
    }
    
    // Validate confirm password
    if (empty(trim($_POST["confirm_password"]))) {
        $confirm_password_err = "Please confirm the password.";
    } else {
        $confirm_password = trim($_POST["confirm_password"]);
        if (empty($new_password_err) && ($new_password != $confirm_password)) {
            $confirm_password_err = "Passwords did not match.";
        }
    }
    
    // Check input errors before updating the database
    if (empty($current_password_err) && empty($new_password_err) && empty($confirm_password_err)) {
        
        // Prepare an update statement
        try {
            $stmt = $pdo->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
            
            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Execute the statement
            if ($stmt->execute([$hashed_password, $_SESSION['user_id']])) {
                // Password updated successfully
                $success_message = "Password changed successfully!";
                
                // Log the activity
                logActivity("change_password", "users", $_SESSION['user_id'], null, null);
                
                // Clear form fields
                $current_password = $new_password = $confirm_password = "";
            } else {
                throw new Exception("Failed to update password.");
            }
        } catch (PDOException $e) {
            error_log("Error updating password: " . $e->getMessage());
            $new_password_err = "An error occurred. Please try again.";
        } catch (Exception $e) {
            error_log("Error: " . $e->getMessage());
            $new_password_err = "An error occurred. Please try again.";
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
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #0dcaf0;
        }
        
        .password-card {
            max-width: 500px;
            margin: 0 auto;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .password-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }
        
        .password-body {
            padding: 30px;
        }
        
        .form-icon {
            color: var(--primary-color);
            font-size: 1.2rem;
            margin-right: 10px;
        }
        
        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .strength-weak {
            background-color: var(--danger-color);
            width: 33%;
        }
        
        .strength-medium {
            background-color: var(--warning-color);
            width: 66%;
        }
        
        .strength-strong {
            background-color: var(--success-color);
            width: 100%;
        }
        
        .password-criteria {
            font-size: 0.85rem;
            color: var(--secondary-color);
            margin-top: 5px;
        }
        
        .criteria-met {
            color: var(--success-color);
        }
        
        .toggle-password {
            cursor: pointer;
            color: var(--secondary-color);
            transition: color 0.3s;
        }
        
        .toggle-password:hover {
            color: var(--primary-color);
        }
        
        .btn-change-password {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            border: none;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-change-password:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .success-alert {
            border-left: 4px solid var(--success-color);
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card password-card">
                    <div class="password-header">
                        <h3><i class="fas fa-key me-2"></i> Change Password</h3>
                        <p class="mb-0">Update your account password</p>
                    </div>
                    
                    <div class="password-body">
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success success-alert" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo $success_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="passwordForm">
                            <!-- Current Password -->
                            <div class="mb-3">
                                <label for="current_password" class="form-label">
                                    <i class="fas fa-lock form-icon"></i>Current Password
                                </label>
                                <div class="input-group">
                                    <input type="password" name="current_password" id="current_password" 
                                           class="form-control <?php echo (!empty($current_password_err)) ? 'is-invalid' : ''; ?>" 
                                           value="<?php echo $current_password; ?>" 
                                           placeholder="Enter your current password">
                                    <span class="input-group-text toggle-password" data-target="current_password">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                    <div class="invalid-feedback">
                                        <?php echo $current_password_err; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- New Password -->
                            <div class="mb-3">
                                <label for="new_password" class="form-label">
                                    <i class="fas fa-key form-icon"></i>New Password
                                </label>
                                <div class="input-group">
                                    <input type="password" name="new_password" id="new_password" 
                                           class="form-control <?php echo (!empty($new_password_err)) ? 'is-invalid' : ''; ?>" 
                                           value="<?php echo $new_password; ?>" 
                                           placeholder="Enter your new password"
                                           onkeyup="checkPasswordStrength(this.value)">
                                    <span class="input-group-text toggle-password" data-target="new_password">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                    <div class="invalid-feedback">
                                        <?php echo $new_password_err; ?>
                                    </div>
                                </div>
                                
                                <!-- Password Strength Meter -->
                                <div class="password-strength" id="passwordStrength"></div>
                                
                                <!-- Password Criteria -->
                                <div class="password-criteria">
                                    <div id="lengthCriteria">✓ At least 8 characters</div>
                                    <div id="complexityCriteria">✓ Include letters, numbers, and symbols</div>
                                </div>
                            </div>
                            
                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label for="confirm_password" class="form-label">
                                    <i class="fas fa-check-circle form-icon"></i>Confirm New Password
                                </label>
                                <div class="input-group">
                                    <input type="password" name="confirm_password" id="confirm_password" 
                                           class="form-control <?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>" 
                                           value="<?php echo $confirm_password; ?>" 
                                           placeholder="Confirm your new password">
                                    <span class="input-group-text toggle-password" data-target="confirm_password">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                    <div class="invalid-feedback">
                                        <?php echo $confirm_password_err; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-change-password btn-lg">
                                    <i class="fas fa-sync-alt me-2"></i>Change Password
                                </button>
                            </div>
                        </form>
                        
                        <!-- Security Tips -->
                        <div class="mt-4 p-3 bg-light rounded">
                            <h6><i class="fas fa-shield-alt me-2"></i>Password Security Tips</h6>
                            <ul class="small mb-0">
                                <li>Use at least 8 characters with a mix of letters, numbers, and symbols</li>
                                <li>Avoid using personal information like your name or birthdate</li>
                                <li>Don't reuse passwords across different accounts</li>
                                <li>Consider using a password manager for better security</li>
                            </ul>
                        </div>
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
    
    <!-- Password Strength Checker -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(function(element) {
                element.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const passwordInput = document.getElementById(targetId);
                    const icon = this.querySelector('i');
                    
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });
            
            // Form validation
            document.getElementById('passwordForm').addEventListener('submit', function(e) {
                const newPassword = document.getElementById('new_password').value;
                const confirmPassword = document.getElementById('confirm_password').value;
                
                if (newPassword.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters long.');
                    return false;
                }
                
                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match.');
                    return false;
                }
            });
        });
        
        function checkPasswordStrength(password) {
            const strengthBar = document.getElementById('passwordStrength');
            const lengthCriteria = document.getElementById('lengthCriteria');
            const complexityCriteria = document.getElementById('complexityCriteria');
            
            // Reset styles
            strengthBar.className = 'password-strength';
            lengthCriteria.className = '';
            complexityCriteria.className = '';
            
            // Check length
            const hasLength = password.length >= 8;
            if (hasLength) {
                lengthCriteria.classList.add('criteria-met');
            }
            
            // Check complexity (at least one letter, one number, and one special character)
            const hasLetter = /[a-zA-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecial = /[^a-zA-Z0-9]/.test(password);
            const hasComplexity = hasLetter && hasNumber && hasSpecial;
            
            if (hasComplexity) {
                complexityCriteria.classList.add('criteria-met');
            }
            
            // Determine strength
            let strength = 0;
            if (hasLength) strength++;
            if (hasLetter) strength++;
            if (hasNumber) strength++;
            if (hasSpecial) strength++;
            
            // Update strength bar
            if (password.length === 0) {
                strengthBar.style.width = '0%';
                strengthBar.style.backgroundColor = 'transparent';
            } else if (strength <= 2) {
                strengthBar.className = 'password-strength strength-weak';
            } else if (strength === 3) {
                strengthBar.className = 'password-strength strength-medium';
            } else {
                strengthBar.className = 'password-strength strength-strong';
            }
        }
    </script>
</body>
</html>