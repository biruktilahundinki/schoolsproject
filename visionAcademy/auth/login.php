<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Helper function to get dashboard URL based on role
function getDashboardURL($role) {
    switch ($role) {
        case 'admin':
            return '../admin/dashboard.php';
        case 'director':
            return '../director/dashboard.php';
        case 'record_officer':
            return '../record_officer/dashboard.php';
        case 'teacher':
            return '../teacher/dashboard.php';
        case 'student':
            return '../student/dashboard.php';
        case 'parent':
            return '../parent/dashboard.php';
        default:
            return '../index.php';
    }
}

// Redirect if already logged in
if (isLoggedIn()) {
    $dashboardUrl = getDashboardURL($_SESSION['user_role']);
    header("Location: " . $dashboardUrl);
    exit();
}

// Initialize variables
$email = $password = '';
$error = '';

// Process login form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    // Validate input
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        try {
            // Initialize database connection
            $database = new Database();
            $pdo = $database->getConnection();
            
            // Prepare SQL statement - simplified to just check users table first
            $stmt = $pdo->prepare("
                SELECT * FROM users 
                WHERE email = ? AND status = 'active'
            ");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            // Verify user exists and password is correct
            if ($user && password_verify($password, $user['password'])) {
                // Now get role-specific information if needed
                if ($user['role'] == 'student') {
                    $studentStmt = $pdo->prepare("SELECT id as student_id FROM students WHERE user_id = ?");
                    $studentStmt->execute([$user['id']]);
                    $studentData = $studentStmt->fetch();
                } elseif ($user['role'] == 'teacher') {
                    $teacherStmt = $pdo->prepare("SELECT id as teacher_id FROM teachers WHERE user_id = ?");
                    $teacherStmt->execute([$user['id']]);
                    $teacherData = $teacherStmt->fetch();
                }
                
                
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['profile_picture'] = $user['profile_picture'];
                
                // Set additional role-specific IDs if available
                if ($user['role'] == 'student' && isset($studentData) && $studentData) {
                    $_SESSION['student_id'] = $studentData['student_id'];
                }
                if ($user['role'] == 'teacher' && isset($teacherData) && $teacherData) {
                    $_SESSION['teacher_id'] = $teacherData['teacher_id'];
                }
                if ($user['role'] == 'parent') {
    $parentStmt = $pdo->prepare("SELECT id as parent_id FROM parents WHERE user_id = ?");
    $parentStmt->execute([$user['id']]);
    $parentData = $parentStmt->fetch();
    
    if ($parentData) {
        $_SESSION['parent_id'] = $parentData['parent_id'];
    }
}
                
                // Update last login
                $updateStmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $updateStmt->execute([$user['id']]);
                
                // Log the login activity
                logActivity('login', 'users', $user['id'], null, null);
                
                // Redirect to appropriate dashboard
                $dashboardUrl = getDashboardURL($user['role']);
                header("Location: " . $dashboardUrl);
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } catch (PDOException $e) {
            $error = "Login error. Please try again later.";
            error_log("Login error: " . $e->getMessage());
        }
    }
}

// Set page title
$pageTitle = "Login";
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
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .login-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            overflow: hidden;
        }
        .login-header {
            background-color: #3072d6ff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .login-header img {
            width: 80px;
            margin-bottom: 15px;
        }
        .login-form {
            padding: 25px;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 10px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        .login-footer {
            text-align: center;
            padding: 15px;
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }
        .password-toggle {
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <img src="/visionAcademy/assets/img/logoVisionn.png" alt="School Logo">
            <h4>Vision Academy</h4>
            <p class="mb-0">Sign in to your account</p>
        </div>
        
        <div class="login-form">
            <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($email); ?>" 
                               placeholder="Enter your email" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Enter your password" required>
                        <span class="input-group-text password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye" id="password-icon"></i>
                        </span>
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 mb-3">Sign In</button>
                
                <div class="text-center">
                    <a href="forgot_password.php" class="text-decoration-none">Forgot your password?</a>
                </div>
            </form>
        </div>
        
        <div class="login-footer">
            <p class="mb-0">Don't have an account? <a href="../contact.php" class="text-decoration-none">Contact administrator</a></p>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('password-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }
        
        // Clear error message when user starts typing
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input');
            const errorAlert = document.querySelector('.alert');
            
            if (errorAlert) {
                inputs.forEach(input => {
                    input.addEventListener('input', function() {
                        errorAlert.style.display = 'none';
                    });
                });
            }
        });
    </script>
</body>
</html>