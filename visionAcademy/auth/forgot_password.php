<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Set page title
$pageTitle = "Forgot Password";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$email = '';
$successMessage = '';
$errorMessage = '';
$showForm = true;
$resetLink = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $email = sanitizeInput($_POST['email']);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Please enter a valid email address.";
    } else {
        try {
            // Check if email exists in the system
            $stmt = $pdo->prepare("SELECT id, first_name, last_name FROM users WHERE email = ? AND status = 'active'");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Generate a unique reset token
                $resetToken = bin2hex(random_bytes(32));
                $expiryTime = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token valid for 1 hour
                
                // Store the token in the database
                $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
                $stmt->execute([$resetToken, $expiryTime, $user['id']]);
                
                // Generate the reset link
                $resetLink = BASE_URL . "auth/reset_password.php?token=" . $resetToken;
                
                $successMessage = "Password reset link has been generated successfully.";
                $showForm = false;
                
                // Log the activity (with error handling)
                try {
                    if (function_exists('logActivity')) {
                        logActivity("password_reset_request", "users", $user['id'], null, [
                            'email' => $email,
                            'reset_token' => $resetToken
                        ]);
                    }
                } catch (Exception $e) {
                    // Silently fail logging - don't disrupt user experience
                    error_log("Logging error in forgot_password: " . $e->getMessage());
                }
                
            } else {
                $errorMessage = "No account found with that email address.";
            }
            
        } catch (PDOException $e) {
            error_log("Error in forgot_password: " . $e->getMessage());
            $errorMessage = "An error occurred while processing your request. Please try again.";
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
        
        .reset-link-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            position: relative;
        }
        
        .reset-link {
            font-family: monospace;
            word-break: break-all;
            color: var(--primary-color);
            font-size: 0.9rem;
        }
        
        .copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 5px 10px;
            font-size: 0.8rem;
            cursor: pointer;
        }
        
        .copy-btn:hover {
            background: #0b5ed7;
        }
        
        .demo-note {
            background-color: #e9ecef;
            border-left: 4px solid var(--info-color);
            padding: 12px;
            margin-top: 20px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <div class="auth-logo">
                <i class="fas fa-lock"></i>
            </div>
            <h4>Forgot Your Password?</h4>
            <p class="mb-0">We'll help you reset it</p>
        </div>
        
        <div class="auth-body">
            <!-- Alert Messages -->
            <?php if ($successMessage): ?>
                <div class="text-center">
                    <i class="fas fa-check-circle success-icon"></i>
                    <h5 class="text-success"><?php echo $successMessage; ?></h5>
                    
                    <div class="reset-link-box">
                        <button class="copy-btn" onclick="copyToClipboard()">
                            <i class="fas fa-copy me-1"></i> Copy
                        </button>
                        <p class="reset-link" id="resetLink"><?php echo $resetLink; ?></p>
                    </div>
                    
                    <p class="instruction-text">
                        Click the link above to reset your password. This link will expire in 1 hour.
                    </p>
                    
                    <div class="mt-4">
                        <a href="reset_password.php?token=<?php echo $resetToken; ?>" class="btn btn-success">
                            <i class="fas fa-key me-2"></i> Go to Reset Password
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
            <?php endif; ?>
            
            <?php if ($showForm): ?>
                <p class="instruction-text">
                    Enter your email address to generate a password reset link.
                </p>
                
                <form method="POST" action="forgot_password.php">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="Enter your email address" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="reset_password" class="btn btn-primary">
                            <i class="fas fa-link me-2"></i> Generate Reset Link
                        </button>
                    </div>
                </form>
                
                <div class="demo-note">
                    <h6><i class="fas fa-info-circle me-2"></i>Demo Note</h6>
                    <p class="small mb-0">This is a demo application. The reset link will be displayed on this page instead of being sent via email.</p>
                </div>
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
        function copyToClipboard() {
            const resetLink = document.getElementById('resetLink');
            const textArea = document.createElement('textarea');
            textArea.value = resetLink.textContent;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            
            // Show feedback
            const copyBtn = document.querySelector('.copy-btn');
            const originalHtml = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check me-1"></i> Copied!';
            copyBtn.style.background = '#198754';
            
            setTimeout(() => {
                copyBtn.innerHTML = originalHtml;
                copyBtn.style.background = '';
            }, 2000);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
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
            
            // Auto-focus email field
            const emailField = document.getElementById('email');
            if (emailField) {
                emailField.focus();
            }
        });
    </script>
</body>
</html>