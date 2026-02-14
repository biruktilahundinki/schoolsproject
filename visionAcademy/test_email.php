<?php
session_start();
require_once 'config/db.php';
require_once 'config/constants.php';
require_once 'config/security.php';

// Set page title
$pageTitle = "Email Configuration Test";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

$testResults = [];
$emailConstants = [];

// Check if user is logged in and has admin role
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die("Access denied. Admin privileges required.");
}

// Test email configuration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_email'])) {
    $recipient = sanitizeInput($_POST['recipient'] ?? '');
    
    if (empty($recipient)) {
        $testResults[] = [
            'type' => 'error',
            'message' => 'Please enter a recipient email address'
        ];
    } else {
        $testResults = performEmailTests($recipient, $pdo);
    }
}

// Function to perform all email tests
function performEmailTests($recipient, $pdo) {
    $results = [];
    
    // Test 1: Check if constants are defined
    $results[] = testEmailConstants();
    
    // Test 2: Test email connection
    $results[] = testEmailConnection();
    
    // Test 3: Test sending actual email
    $results[] = testSendEmail($recipient, $pdo);
    
    // Test 4: Test database operations
    $results[] = testDatabaseOperations($pdo);
    
    // Test 5: Test file permissions
    $results[] = testFilePermissions();
    
    return $results;
}

// Test 1: Check email constants
function testEmailConstants() {
    global $emailConstants;
    
    $requiredConstants = [
        'EMAIL_HOST',
        'EMAIL_USERNAME', 
        'EMAIL_PASSWORD',
        'EMAIL_PORT',
        'EMAIL_SECURE',
        'EMAIL_FROM',
        'EMAIL_FROM_NAME'
    ];
    
    $missing = [];
    $defined = [];
    
    foreach ($requiredConstants as $constant) {
        if (defined($constant)) {
            $value = constant($constant);
            $defined[$constant] = $value;
            
            // Mask password for security
            if ($constant === 'EMAIL_PASSWORD') {
                $defined[$constant] = str_repeat('*', min(8, strlen($value))) . '...';
            }
        } else {
            $missing[] = $constant;
        }
    }
    
    $emailConstants = $defined;
    
    if (empty($missing)) {
        return [
            'type' => 'success',
            'message' => 'All email constants are properly defined',
            'details' => $defined
        ];
    } else {
        return [
            'type' => 'error', 
            'message' => 'Missing email constants: ' . implode(', ', $missing),
            'details' => $defined
        ];
    }
}

// Test 2: Test email connection
function testEmailConnection() {
    try {
        if (!file_exists('vendor/autoload.php')) {
            return [
                'type' => 'warning',
                'message' => 'PHPMailer not installed (vendor/autoload.php not found)'
            ];
        }
        
        require_once 'vendor/autoload.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = EMAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = EMAIL_USERNAME;
        $mail->Password = EMAIL_PASSWORD;
        $mail->SMTPSecure = EMAIL_SECURE;
        $mail->Port = EMAIL_PORT;
        $mail->Timeout = 10;
        $mail->SMTPDebug = 0;
        
        if ($mail->smtpConnect()) {
            $mail->smtpClose();
            return [
                'type' => 'success',
                'message' => 'Successfully connected to email server: ' . EMAIL_HOST
            ];
        } else {
            return [
                'type' => 'error',
                'message' => 'Failed to connect to email server: ' . EMAIL_HOST
            ];
        }
    } catch (Exception $e) {
        return [
            'type' => 'error',
            'message' => 'Email connection error: ' . $e->getMessage()
        ];
    }
}

// Test 3: Test sending actual email
function testSendEmail($recipient, $pdo) {
    try {
        require_once 'vendor/autoload.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = EMAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = EMAIL_USERNAME;
        $mail->Password = EMAIL_PASSWORD;
        $mail->SMTPSecure = EMAIL_SECURE;
        $mail->Port = EMAIL_PORT;
        
        // Recipients
        $mail->setFrom(EMAIL_FROM, EMAIL_FROM_NAME);
        $mail->addAddress($recipient);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Test Email from Ambicho High School SIMS';
        
        $htmlMessage = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #0d6efd; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 20px; border-radius: 0 0 10px 10px; }
                .success { color: #198754; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Ambicho High School SIMS</h1>
                    <p>Email Configuration Test</p>
                </div>
                <div class='content'>
                    <h2 class='success'>✓ Test Email Successful!</h2>
                    <p>This is a test email sent from your Ambicho High School Student Information Management System.</p>
                    <p><strong>Timestamp:</strong> " . date('Y-m-d H:i:s') . "</p>
                    <p><strong>Server:</strong> " . EMAIL_HOST . "</p>
                    <p><strong>From:</strong> " . EMAIL_FROM . "</p>
                    <hr>
                    <p>If you received this email, your email configuration is working correctly.</p>
                </div>
            </div>
        </body>
        </html>";
        
        $mail->Body = $htmlMessage;
        $mail->AltBody = "Test Email from Ambicho High School SIMS\n\nThis is a test email sent from your student information management system.\n\nTimestamp: " . date('Y-m-d H:i:s') . "\nServer: " . EMAIL_HOST . "\nFrom: " . EMAIL_FROM;
        
        // Send email
        $mail->send();
        
        // Log the test in database
        $stmt = $pdo->prepare("
            INSERT INTO email_test_log 
            (recipient, subject, status, sent_at, error_message) 
            VALUES (?, ?, 'success', NOW(), NULL)
        ");
        $stmt->execute([
            $recipient,
            'Test Email from Ambicho High School SIMS'
        ]);
        
        return [
            'type' => 'success',
            'message' => 'Test email sent successfully to: ' . $recipient
        ];
        
    } catch (Exception $e) {
        // Log the failure
        $stmt = $pdo->prepare("
            INSERT INTO email_test_log 
            (recipient, subject, status, sent_at, error_message) 
            VALUES (?, ?, 'failed', NOW(), ?)
        ");
        $stmt->execute([
            $recipient,
            'Test Email from Ambicho High School SIMS',
            $e->getMessage()
        ]);
        
        return [
            'type' => 'error',
            'message' => 'Failed to send test email: ' . $e->getMessage()
        ];
    }
}

// Test 4: Test database operations
function testDatabaseOperations($pdo) {
    try {
        // Check if contact_messages table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'contact_messages'");
        $contactTableExists = $stmt->rowCount() > 0;
        
        // Check if contact_replies table exists  
        $stmt = $pdo->query("SHOW TABLES LIKE 'contact_replies'");
        $repliesTableExists = $stmt->rowCount() > 0;
        
        // Check if email_test_log table exists, create if not
        $stmt = $pdo->query("SHOW TABLES LIKE 'email_test_log'");
        $testLogExists = $stmt->rowCount() > 0;
        
        if (!$testLogExists) {
            $pdo->exec("
                CREATE TABLE email_test_log (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    recipient VARCHAR(255) NOT NULL,
                    subject VARCHAR(255) NOT NULL,
                    status ENUM('success', 'failed') NOT NULL,
                    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    error_message TEXT NULL
                )
            ");
            $testLogExists = true;
        }
        
        $details = [
            'contact_messages table' => $contactTableExists ? 'Exists' : 'Missing',
            'contact_replies table' => $repliesTableExists ? 'Exists' : 'Missing', 
            'email_test_log table' => $testLogExists ? 'Exists' : 'Missing'
        ];
        
        return [
            'type' => $contactTableExists && $repliesTableExists ? 'success' : 'warning',
            'message' => 'Database tables check completed',
            'details' => $details
        ];
        
    } catch (PDOException $e) {
        return [
            'type' => 'error',
            'message' => 'Database operation test failed: ' . $e->getMessage()
        ];
    }
}

// Test 5: Test file permissions
function testFilePermissions() {
    $requiredFiles = [
        'vendor/autoload.php' => 'PHPMailer autoloader',
        'config/constants.php' => 'Configuration file',
        'uploads/' => 'Uploads directory'
    ];
    
    $results = [];
    
    foreach ($requiredFiles as $file => $description) {
        if (file_exists($file)) {
            $writable = is_writable($file);
            $results[$description] = $writable ? 'Writable' : 'Not writable';
        } else {
            $results[$description] = 'Not found';
        }
    }
    
    $allWritable = !in_array('Not writable', $results) && !in_array('Not found', $results);
    
    return [
        'type' => $allWritable ? 'success' : 'warning',
        'message' => 'File permissions check completed',
        'details' => $results
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' | ' . APP_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .test-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .test-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }
        
        .result-success {
            border-left: 4px solid #198754;
            background-color: #d1e7dd;
        }
        
        .result-error {
            border-left: 4px solid #dc3545;
            background-color: #f8d7da;
        }
        
        .result-warning {
            border-left: 4px solid #ffc107;
            background-color: #fff3cd;
        }
        
        .constant-badge {
            font-family: monospace;
            background: #6c757d;
            color: white;
        }
        
        .details-table {
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include 'includes/header.php'; ?>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="admin/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Email Test</li>
                    </ol>
                </nav>
                
                <h2 class="h3 mb-4">Email Configuration Test</h2>
            </div>
        </div>

        <!-- Test Form -->
        <div class="row mb-4">
            <div class="col-lg-6">
                <div class="card test-card">
                    <div class="test-header">
                        <h4 class="mb-0"><i class="fas fa-envelope me-2"></i>Send Test Email</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="recipient" class="form-label">Recipient Email Address</label>
                                <input type="email" class="form-control" id="recipient" name="recipient" 
                                       placeholder="Enter email address to send test to" required
                                       value="<?php echo isset($_POST['recipient']) ? htmlspecialchars($_POST['recipient']) : ''; ?>">
                                <div class="form-text">Enter a valid email address where the test email will be sent.</div>
                            </div>
                            <button type="submit" name="test_email" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i> Run Email Tests
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card test-card">
                    <div class="test-header">
                        <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>Current Configuration</h4>
                    </div>
                    <div class="card-body">
                        <h6>Email Constants Status:</h6>
                        <?php if (!empty($emailConstants)): ?>
                            <div class="mb-3">
                                <?php foreach ($emailConstants as $constant => $value): ?>
                                    <span class="badge constant-badge me-2 mb-2">
                                        <?php echo $constant . ': ' . $value; ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Email constants not loaded. Run tests to check configuration.
                            </div>
                        <?php endif; ?>
                        
                        <h6>Quick Checks:</h6>
                        <ul class="list-unstyled">
                            <li>
                                <i class="fas <?php echo file_exists('vendor/autoload.php') ? 'fa-check text-success' : 'fa-times text-danger'; ?> me-2"></i>
                                PHPMailer: <?php echo file_exists('vendor/autoload.php') ? 'Installed' : 'Not Found'; ?>
                            </li>
                            <li>
                                <i class="fas <?php echo defined('EMAIL_HOST') ? 'fa-check text-success' : 'fa-times text-danger'; ?> me-2"></i>
                                Email Host: <?php echo defined('EMAIL_HOST') ? 'Configured' : 'Not Configured'; ?>
                            </li>
                            <li>
                                <i class="fas <?php echo is_writable('uploads/') ? 'fa-check text-success' : 'fa-times text-danger'; ?> me-2"></i>
                                Uploads Directory: <?php echo is_writable('uploads/') ? 'Writable' : 'Not Writable'; ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test Results -->
        <?php if (!empty($testResults)): ?>
            <div class="row">
                <div class="col-12">
                    <div class="card test-card">
                        <div class="test-header">
                            <h4 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>Test Results</h4>
                        </div>
                        <div class="card-body">
                            <?php foreach ($testResults as $result): ?>
                                <div class="result-<?php echo $result['type']; ?> p-3 mb-3 rounded">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="mb-1">
                                                <i class="fas 
                                                    <?php echo $result['type'] === 'success' ? 'fa-check-circle text-success' : ''; ?>
                                                    <?php echo $result['type'] === 'error' ? 'fa-times-circle text-danger' : ''; ?>
                                                    <?php echo $result['type'] === 'warning' ? 'fa-exclamation-triangle text-warning' : ''; ?>
                                                    me-2">
                                                </i>
                                                <?php echo $result['message']; ?>
                                            </h5>
                                            
                                            <?php if (isset($result['details']) && is_array($result['details'])): ?>
                                                <div class="mt-2">
                                                    <table class="table table-sm details-table">
                                                        <tbody>
                                                            <?php foreach ($result['details'] as $key => $value): ?>
                                                                <tr>
                                                                    <td width="30%"><strong><?php echo $key; ?></strong></td>
                                                                    <td>
                                                                        <?php if ($value === 'Exists' || $value === 'Writable'): ?>
                                                                            <span class="badge bg-success"><?php echo $value; ?></span>
                                                                        <?php elseif ($value === 'Missing' || $value === 'Not writable'): ?>
                                                                            <span class="badge bg-danger"><?php echo $value; ?></span>
                                                                        <?php else: ?>
                                                                            <?php echo $value; ?>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <span class="badge bg-<?php echo $result['type']; ?>">
                                            <?php echo strtoupper($result['type']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            
                            <!-- Summary -->
                            <div class="mt-4 p-3 bg-light rounded">
                                <h5>Test Summary</h5>
                                <?php
                                $successCount = count(array_filter($testResults, fn($r) => $r['type'] === 'success'));
                                $errorCount = count(array_filter($testResults, fn($r) => $r['type'] === 'error'));
                                $warningCount = count(array_filter($testResults, fn($r) => $r['type'] === 'warning'));
                                $totalTests = count($testResults);
                                ?>
                                <p>
                                    <strong>Total Tests:</strong> <?php echo $totalTests; ?> |
                                    <strong class="text-success">Success:</strong> <?php echo $successCount; ?> |
                                    <strong class="text-danger">Errors:</strong> <?php echo $errorCount; ?> |
                                    <strong class="text-warning">Warnings:</strong> <?php echo $warningCount; ?>
                                </p>
                                
                                <?php if ($errorCount === 0): ?>
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <strong>All tests passed!</strong> Your email configuration appears to be working correctly.
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-danger">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <strong>Some tests failed.</strong> Please check the error messages above and fix the configuration.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Troubleshooting Guide -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card test-card">
                    <div class="test-header">
                        <h4 class="mb-0"><i class="fas fa-wrench me-2"></i>Troubleshooting Guide</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Common Gmail Setup Issues:</h6>
                                <ul>
                                    <li>Enable 2-factor authentication in your Google account</li>
                                    <li>Generate an App Password (not your regular password)</li>
                                    <li>Use <code>smtp.gmail.com</code> as host</li>
                                    <li>Use port <code>587</code> and encryption <code>tls</code></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Other Email Providers:</h6>
                                <ul>
                                    <li><strong>Outlook/Hotmail:</strong> smtp-mail.outlook.com:587</li>
                                    <li><strong>Yahoo:</strong> smtp.mail.yahoo.com:587</li>
                                    <li><strong>iCloud:</strong> smtp.mail.me.com:587</li>
                                    <li><strong>Custom SMTP:</strong> Check with your hosting provider</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-lightbulb me-2"></i>
                            <strong>Tip:</strong> If you continue having issues, consider using a dedicated email service like 
                            <a href="https://sendgrid.com" target="_blank">SendGrid</a> or 
                            <a href="https://mailgun.com" target="_blank">Mailgun</a> for better deliverability.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>