<?php
session_start();
require_once '../config/constants.php';
require_once '../config/security.php';

// Set page title
$pageTitle = "Access Denied";

// Get referring page for context
$referrer = $_SERVER['HTTP_REFERER'] ?? '../index.php';
$requestedPage = basename(parse_url($referrer, PHP_URL_PATH) ?: 'unknown page');

// Get user role for personalized message
$userRole = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'guest';
$userName = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : 'User';

// Map roles to more friendly names
$roleNames = [
    'admin' => 'Administrator',
    'director' => 'Director',
    'record_officer' => 'Record Officer',
    'teacher' => 'Teacher',
    'student' => 'Student',
    'parent' => 'Parent',
    'guest' => 'Guest'
];

$userRoleName = $roleNames[$userRole] ?? 'User';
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .access-denied-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            margin: 20px;
            animation: fadeInUp 0.6s ease-out;
        }
        
        .access-denied-header {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }
        
        .access-denied-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            animation: bounce 1s infinite alternate;
        }
        
        .access-denied-body {
            padding: 30px;
        }
        
        .user-role-badge {
            font-size: 0.9rem;
            padding: 0.5em 1em;
            border-radius: 20px;
            background-color: #f8f9fa;
            color: var(--secondary-color);
            border: 1px solid #dee2e6;
        }
        
        .action-buttons {
            display: grid;
            gap: 10px;
            margin-top: 30px;
        }
        
        .btn-custom {
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .permission-list {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .permission-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            padding: 8px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .permission-item:hover {
            background-color: #e9ecef;
        }
        
        .permission-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 0.8rem;
        }
        
        .contact-support {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes bounce {
            from {
                transform: translateY(0);
            }
            to {
                transform: translateY(-10px);
            }
        }
        
        .blink {
            animation: blink 2s infinite;
        }
        
        @keyframes blink {
            0%, 50% {
                opacity: 1;
            }
            51%, 100% {
                opacity: 0.5;
            }
        }
        
        .security-tip {
            background: linear-gradient(135deg, #fff3cd 0%, #ffecb5 100%);
            border-left: 4px solid var(--warning-color);
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="access-denied-container">
        <div class="access-denied-header">
            <div class="access-denied-icon">
                <i class="fas fa-ban"></i>
            </div>
            <h2>Access Denied</h2>
            <p class="mb-0">You don't have permission to access this resource</p>
        </div>
        
        <div class="access-denied-body">
            <div class="text-center mb-4">
                <span class="user-role-badge">
                    <i class="fas fa-user-shield me-1"></i>
                    Logged in as: <?php echo htmlspecialchars($userRoleName); ?>
                </span>
            </div>
            
            <div class="alert alert-danger" role="alert">
                <h5 class="alert-heading">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Permission Required
                </h5>
                <p class="mb-0">
                    Hello <?php echo htmlspecialchars($userName); ?>, your account 
                    (<strong><?php echo htmlspecialchars($userRoleName); ?></strong>) 
                    doesn't have sufficient permissions to access the requested page.
                </p>
            </div>
            
            <div class="security-tip">
                <h6><i class="fas fa-lightbulb me-2"></i>Security Notice</h6>
                <p class="small mb-0">
                    This incident has been logged for security purposes. Unauthorized access attempts are monitored.
                </p>
            </div>
            
            <?php if ($userRole !== 'guest'): ?>
            <div class="permission-list">
                <h6 class="mb-3">Your Current Permissions:</h6>
                
                <?php if ($userRole === 'student'): ?>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div>
                            <strong>View your grades and attendance</strong>
                            <div class="small text-muted">Access your personal academic records</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <strong>Update your profile</strong>
                            <div class="small text-muted">Manage your personal information</div>
                        </div>
                    </div>
                    
                <?php elseif ($userRole === 'teacher'): ?>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <i class="fas fa-chalkboard"></i>
                        </div>
                        <div>
                            <strong>Manage class grades</strong>
                            <div class="small text-muted">Enter and update student grades</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div>
                            <strong>Take attendance</strong>
                            <div class="small text-muted">Mark student attendance</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <i class="fas fa-comment"></i>
                        </div>
                        <div>
                            <strong>Add student comments</strong>
                            <div class="small text-muted">Provide feedback on student performance</div>
                        </div>
                    </div>
                    
                <?php elseif ($userRole === 'admin'): ?>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div>
                            <strong>Full system access</strong>
                            <div class="small text-muted">Complete control over all system features</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div>
                            <strong>User management</strong>
                            <div class="small text-muted">Create, edit, and manage all user accounts</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <div>
                            <strong>System configuration</strong>
                            <div class="small text-muted">Configure system settings and preferences</div>
                        </div>
                    </div>
                    
                <?php else: ?>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div>
                            <strong>Limited system access</strong>
                            <div class="small text-muted">Your role has specific permissions tailored to your responsibilities</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <div class="action-buttons">
                <?php if ($userRole !== 'guest'): ?>
                    <a href="<?php echo getDashboardURL($userRole); ?>" class="btn btn-primary btn-custom">
                        <i class="fas fa-tachometer-alt"></i> Return to Dashboard
                    </a>
                <?php endif; ?>
                
                <a href="../index.php" class="btn btn-outline-primary btn-custom">
                    <i class="fas fa-home"></i> Go to Homepage
                </a>
                
                <?php if ($userRole === 'guest'): ?>
                    <a href="login.php" class="btn btn-success btn-custom">
                        <i class="fas fa-sign-in-alt"></i> Login to Continue
                    </a>
                <?php else: ?>
                    <a href="../contact.php" class="btn btn-outline-secondary btn-custom">
                        <i class="fas fa-question-circle"></i> Request Access
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="contact-support">
                <p class="small text-muted mb-2">
                    If you believe this is an error, please contact the system administrator.
                </p>
                <a href="../contact.php" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-life-ring me-1"></i> Contact Support
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add some interactive elements
            const icon = document.querySelector('.access-denied-icon');
            
            // Make the icon bounce on hover
            icon.addEventListener('mouseenter', function() {
                this.style.animation = 'bounce 0.5s infinite alternate';
            });
            
            icon.addEventListener('mouseleave', function() {
                this.style.animation = 'bounce 1s infinite alternate';
            });
            
            // Log the access denied event (for analytics)
            console.log('Access denied: User role <?php echo $userRole; ?> attempted to access <?php echo $requestedPage; ?>');
            
            // Show a subtle notification after a delay
            setTimeout(() => {
                const alert = document.createElement('div');
                alert.className = 'alert alert-info mt-3';
                alert.innerHTML = `
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Need higher access? Contact your administrator to request additional permissions.
                    </small>
                `;
                document.querySelector('.access-denied-body').appendChild(alert);
                
                // Remove after 5 seconds
                setTimeout(() => {
                    alert.remove();
                }, 5000);
            }, 3000);
        });
    </script>
</body>
</html>

<?php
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
        default:
            return '../index.php';
    }
}
?>