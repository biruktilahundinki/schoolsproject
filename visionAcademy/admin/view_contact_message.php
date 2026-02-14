<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_ADMIN);

// Set page title
$pageTitle = "View Contact Message";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get message ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_contact_messages.php");
    exit();
}

$messageId = intval($_GET['id']);
$successMessage = '';
$errorMessage = '';

// Fetch message details
try {
    $stmt = $pdo->prepare("
        SELECT cm.*, u.first_name, u.last_name, u.username, u.profile_picture 
        FROM contact_messages cm 
        LEFT JOIN users u ON cm.user_id = u.id 
        WHERE cm.id = ?
    ");
    $stmt->execute([$messageId]);
    $message = $stmt->fetch();
    
    if (!$message) {
        header("Location: manage_contact_messages.php?error=Message not found");
        exit();
    }
    
    // Mark as read if it's pending
    if ($message['status'] === 'pending') {
        $updateStmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        $updateStmt->execute([$messageId]);
        logActivity("view_contact_message", "contact_messages", $messageId, null, null);
    }
    
} catch (PDOException $e) {
    error_log("Error fetching contact message: " . $e->getMessage());
    header("Location: manage_contact_messages.php?error=Error loading message");
    exit();
}

// Handle admin notes update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_notes'])) {
    $adminNotes = sanitizeInput($_POST['admin_notes'] ?? '');
    
    try {
        $stmt = $pdo->prepare("UPDATE contact_messages SET admin_notes = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$adminNotes, $messageId]);
        $successMessage = "Admin notes updated successfully!";
        logActivity("update_contact_notes", "contact_messages", $messageId, null, ['notes_length' => strlen($adminNotes)]);
        
        // Refresh message data
        $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
        $stmt->execute([$messageId]);
        $message = $stmt->fetch();
        
    } catch (PDOException $e) {
        error_log("Error updating admin notes: " . $e->getMessage());
        $errorMessage = "Error updating notes: " . $e->getMessage();
    }
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = sanitizeInput($_POST['status'] ?? '');
    $validStatuses = ['pending', 'read', 'replied', 'resolved'];
    
    if (in_array($newStatus, $validStatuses)) {
        try {
            $stmt = $pdo->prepare("UPDATE contact_messages SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$newStatus, $messageId]);
            $successMessage = "Status updated to " . ucfirst($newStatus) . "!";
            logActivity("update_contact_status", "contact_messages", $messageId, $message['status'], $newStatus);
            
            // Refresh message data
            $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
            $stmt->execute([$messageId]);
            $message = $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Error updating message status: " . $e->getMessage());
            $errorMessage = "Error updating status: " . $e->getMessage();
        }
    }
}

// Handle email reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_reply'])) {
    $replySubject = sanitizeInput($_POST['reply_subject'] ?? '');
    $replyMessage = sanitizeInput($_POST['reply_message'] ?? '');
    $includeOriginal = isset($_POST['include_original']);
    
    if (empty($replySubject) || empty($replyMessage)) {
        $errorMessage = "Please fill in both subject and message for the reply.";
    } else {
        try {
            // Send email using PHPMailer
            require_once '../vendor/autoload.php';
            
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            
            try {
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
                $mail->addAddress($message['email'], $message['name']);
                
                // Content
                $mail->isHTML(true);
                $mail->Subject = $replySubject;
                
                // Build HTML email template
                $htmlMessage = buildEmailTemplate($replySubject, $replyMessage, $includeOriginal ? $message['message'] : null);
                $mail->Body = $htmlMessage;
                $mail->AltBody = strip_tags($replyMessage);
                
                // Send email
                $mail->send();
                
                // Mark as replied
                $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'replied', updated_at = NOW() WHERE id = ?");
                $stmt->execute([$messageId]);
                
                // Save reply in database
                $stmt = $pdo->prepare("
                    INSERT INTO contact_replies 
                    (contact_message_id, subject, message, replied_by, sent_at, status) 
                    VALUES (?, ?, ?, ?, NOW(), 'sent')
                ");
                $stmt->execute([
                    $messageId,
                    $replySubject,
                    $replyMessage,
                    $_SESSION['user_id']
                ]);
                
                $replyId = $pdo->lastInsertId();
                
                $successMessage = "Reply sent successfully to " . htmlspecialchars($message['email']) . "!";
                logActivity("send_contact_reply", "contact_messages", $messageId, null, [
                    'subject' => $replySubject,
                    'message_length' => strlen($replyMessage),
                    'reply_id' => $replyId,
                    'recipient' => $message['email']
                ]);
                
                // Refresh message data
                $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
                $stmt->execute([$messageId]);
                $message = $stmt->fetch();
                
            } catch (Exception $e) {
                // Save failed attempt
                $stmt = $pdo->prepare("
                    INSERT INTO contact_replies 
                    (contact_message_id, subject, message, replied_by, sent_at, status, error_message) 
                    VALUES (?, ?, ?, ?, NOW(), 'failed', ?)
                ");
                $stmt->execute([
                    $messageId,
                    $replySubject,
                    $replyMessage,
                    $_SESSION['user_id'],
                    $mail->ErrorInfo
                ]);
                
                $errorMessage = "Failed to send email: " . $mail->ErrorInfo;
                logActivity("send_contact_reply_failed", "contact_messages", $messageId, null, [
                    'error' => $mail->ErrorInfo,
                    'recipient' => $message['email']
                ]);
            }
            
        } catch (PDOException $e) {
            error_log("Error sending reply: " . $e->getMessage());
            $errorMessage = "Error sending reply: " . $e->getMessage();
        }
    }
}

// Fetch reply history
$replyHistory = [];
try {
    $stmt = $pdo->prepare("
        SELECT cr.*, u.first_name, u.last_name 
        FROM contact_replies cr 
        JOIN users u ON cr.replied_by = u.id 
        WHERE cr.contact_message_id = ? 
        ORDER BY cr.sent_at DESC
    ");
    $stmt->execute([$messageId]);
    $replyHistory = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching reply history: " . $e->getMessage());
}

// Email connection test
$emailConnectionTest = true; // Default to true, will be tested on actual send

// Status badge colors and icons
$statusColors = [
    'pending' => 'warning',
    'read' => 'info',
    'replied' => 'primary',
    'resolved' => 'success'
];

$statusIcons = [
    'pending' => 'fas fa-clock',
    'read' => 'fas fa-eye',
    'replied' => 'fas fa-reply',
    'resolved' => 'fas fa-check-circle'
];

// Helper function to build email template
function buildEmailTemplate($subject, $replyMessage, $originalMessage = null) {
    $schoolName = "Ambicho High School";
    $schoolAddress = "Hossana, Ethiopia";
    $schoolPhone = "+251 11 123 4567";
    $schoolEmail = "info@ambichohigh.edu.et";
    
    $template = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { 
                font-family: Arial, sans-serif; 
                line-height: 1.6; 
                color: #333; 
                margin: 0; 
                padding: 0; 
                background-color: #f4f4f4;
            }
            .container { 
                max-width: 600px; 
                margin: 0 auto; 
                padding: 20px; 
                background: white;
            }
            .header { 
                background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%); 
                color: white; 
                padding: 30px; 
                text-align: center; 
                border-radius: 10px 10px 0 0;
            }
            .content { 
                padding: 30px; 
                border-radius: 0 0 10px 10px;
            }
            .reply-message { 
                background: #f8f9fa; 
                padding: 20px; 
                border-radius: 8px; 
                border-left: 4px solid #0d6efd; 
                margin: 20px 0; 
            }
            .original-message { 
                background: #e9ecef; 
                padding: 15px; 
                border-radius: 5px; 
                margin: 20px 0; 
                font-size: 0.9em; 
            }
            .footer { 
                text-align: center; 
                margin-top: 30px; 
                padding-top: 20px; 
                border-top: 1px solid #dee2e6; 
                color: #6c757d; 
                font-size: 0.9em; 
            }
            .signature { 
                margin-top: 20px; 
                padding-top: 20px; 
                border-top: 1px solid #dee2e6; 
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Ambicho High School</h1>
                <p>Student Information Management System</p>
            </div>
            
            <div class='content'>
                <h2>{$subject}</h2>
                
                <div class='reply-message'>
                    " . nl2br(htmlspecialchars($replyMessage)) . "
                </div>";
    
    if ($originalMessage) {
        $template .= "
                <div class='original-message'>
                    <strong>Original Message:</strong><br>
                    " . nl2br(htmlspecialchars($originalMessage)) . "
                </div>";
    }
    
    $template .= "
                <div class='signature'>
                    <p><strong>Best regards,</strong><br>
                    Ambicho High School Administration<br>
                    {$schoolAddress}<br>
                    Phone: {$schoolPhone}<br>
                    Email: {$schoolEmail}</p>
                </div>
            </div>
            
            <div class='footer'>
                <p>This is an automated message from Ambicho High School SIMS.<br>
                Please do not reply to this email directly.</p>
            </div>
        </div>
    </body>
    </html>";
    
    return $template;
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
        .message-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
        }
        
        .user-avatar-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.3);
        }
        
        .message-content {
            background: white;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .message-body {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid var(--primary-color);
            white-space: pre-wrap;
            line-height: 1.6;
        }
        
        .admin-notes {
            background: #fff3cd;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid var(--warning-color);
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .reply-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .reply-history-item {
            border-left: 4px solid #28a745;
            padding: 15px;
            margin-bottom: 15px;
            background: #f8f9fa;
            border-radius: 0 5px 5px 0;
        }
        
        .reply-history-item.failed {
            border-left-color: #dc3545;
            background: #f8d7da;
        }
        
        .email-status-badge {
            font-size: 0.7em;
            margin-left: 10px;
        }
        
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
            }
            
            .action-buttons .btn {
                width: 100%;
            }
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
                        <li class="breadcrumb-item"><a href="manage_contact_messages.php">Contact Messages</a></li>
                        <li class="breadcrumb-item active">View Message</li>
                    </ol>
                </nav>
                
                <h2 class="h3 mb-4">Contact Message Details</h2>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $successMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $errorMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Email Connection Status -->
        <?php if (!$emailConnectionTest): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Email Service Warning:</strong> Unable to connect to email server. 
                Email replies may not work. Please check your email configuration.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Main Message Content -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="message-header">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="mb-2"><?php echo htmlspecialchars($message['subject']); ?></h3>
                                <p class="mb-0">
                                    From: <strong><?php echo htmlspecialchars($message['name']); ?></strong>
                                    &lt;<?php echo htmlspecialchars($message['email']); ?>&gt;
                                </p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <span class="badge bg-<?php echo $statusColors[$message['status']]; ?> fs-6">
                                    <i class="<?php echo $statusIcons[$message['status']]; ?> me-1"></i>
                                    <?php echo ucfirst($message['status']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="message-content">
                        <!-- Message Metadata -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <h6><i class="fas fa-calendar me-2"></i>Received</h6>
                                    <p class="mb-0">
                                        <?php echo date('F j, Y \a\t g:i A', strtotime($message['created_at'])); ?>
                                    </p>
                                    <small class="text-muted">
                                        (<?php echo time_elapsed_string($message['created_at']); ?>)
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <h6><i class="fas fa-sync me-2"></i>Last Updated</h6>
                                    <p class="mb-0">
                                        <?php echo date('F j, Y \a\t g:i A', strtotime($message['updated_at'])); ?>
                                    </p>
                                    <small class="text-muted">
                                        (<?php echo time_elapsed_string($message['updated_at']); ?>)
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Message Body -->
                        <div class="mb-4">
                            <h5 class="mb-3">Message Content</h5>
                            <div class="message-body">
                                <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="action-buttons mb-4">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#replyModal">
                                <i class="fas fa-reply me-2"></i> Send Email Reply
                            </button>
                            
                            <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>?subject=Re: <?php echo urlencode($message['subject']); ?>&body=Dear <?php echo urlencode($message['name']); ?>," 
                               class="btn btn-outline-primary">
                                <i class="fas fa-envelope me-2"></i> Reply via Email Client
                            </a>
                            
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="status" value="replied">
                                <button type="submit" name="update_status" class="btn btn-outline-primary">
                                    <i class="fas fa-check me-2"></i> Mark as Replied
                                </button>
                            </form>
                            
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="status" value="resolved">
                                <button type="submit" name="update_status" class="btn btn-outline-success">
                                    <i class="fas fa-check-circle me-2"></i> Mark as Resolved
                                </button>
                            </form>
                            
                            <a href="manage_contact_messages.php?action=delete&id=<?php echo $message['id']; ?>" 
                               class="btn btn-outline-danger"
                               onclick="return confirm('Are you sure you want to delete this message?')">
                                <i class="fas fa-trash me-2"></i> Delete
                            </a>
                            
                            <a href="manage_contact_messages.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to List
                            </a>
                        </div>

                        <!-- Reply History -->
                        <?php if (!empty($replyHistory)): ?>
                            <div class="mt-4">
                                <h5><i class="fas fa-history me-2"></i>Reply History</h5>
                                <?php foreach ($replyHistory as $reply): ?>
                                    <div class="reply-history-item <?php echo $reply['status'] === 'failed' ? 'failed' : ''; ?>">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong><?php echo htmlspecialchars($reply['subject']); ?></strong>
                                                <span class="badge bg-<?php echo $reply['status'] === 'sent' ? 'success' : 'danger'; ?> email-status-badge">
                                                    <?php echo ucfirst($reply['status']); ?>
                                                </span>
                                                <br>
                                                <small class="text-muted">
                                                    Sent by <?php echo htmlspecialchars($reply['first_name'] . ' ' . $reply['last_name']); ?>
                                                    on <?php echo date('M j, Y g:i A', strtotime($reply['sent_at'])); ?>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <?php echo nl2br(htmlspecialchars($reply['message'])); ?>
                                        </div>
                                        <?php if ($reply['status'] === 'failed' && !empty($reply['error_message'])): ?>
                                            <div class="alert alert-danger mt-2 mb-0 p-2">
                                                <small><strong>Error:</strong> <?php echo htmlspecialchars($reply['error_message']); ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar - User Info and Admin Tools -->
            <div class="col-lg-4">
                <!-- Sender Information -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="fas fa-user me-2"></i>Sender Information</h5>
                    </div>
                    <div class="card-body text-center">
                        <img src="<?php echo !empty($message['profile_picture']) ? '../' . PROFILE_PIC_PATH . $message['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                             alt="User" class="user-avatar-large mb-3">
                        
                        <h5><?php echo htmlspecialchars($message['name']); ?></h5>
                        <p class="text-muted mb-2">
                            <i class="fas fa-envelope me-1"></i>
                            <?php echo htmlspecialchars($message['email']); ?>
                        </p>
                        
                        <?php if ($message['user_id']): ?>
                            <div class="alert alert-info mt-3">
                                <i class="fas fa-user-check me-2"></i>
                                <strong>Registered User</strong><br>
                                <?php echo htmlspecialchars($message['first_name'] . ' ' . $message['last_name']); ?><br>
                                <small>Username: <?php echo htmlspecialchars($message['username']); ?></small>
                            </div>
                        <?php else: ?>
                            
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Status Management -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="fas fa-cog me-2"></i>Status Management</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="status" class="form-label">Update Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="pending" <?php echo $message['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="read" <?php echo $message['status'] === 'read' ? 'selected' : ''; ?>>Read</option>
                                    <option value="replied" <?php echo $message['status'] === 'replied' ? 'selected' : ''; ?>>Replied</option>
                                    <option value="resolved" <?php echo $message['status'] === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                </select>
                            </div>
                            <button type="submit" name="update_status" class="btn btn-primary w-100">
                                <i class="fas fa-save me-2"></i> Update Status
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Admin Notes -->
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0"><i class="fas fa-sticky-note me-2"></i>Admin Notes</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <textarea class="form-control" name="admin_notes" rows="6" 
                                          placeholder="Add internal notes about this message..."><?php echo htmlspecialchars($message['admin_notes'] ?? ''); ?></textarea>
                            </div>
                            <button type="submit" name="update_notes" class="btn btn-primary w-100">
                                <i class="fas fa-save me-2"></i> Save Notes
                            </button>
                        </form>
                        
                        <?php if (!empty($message['admin_notes'])): ?>
                            <hr>
                            <div class="admin-notes mt-3">
                                <h6>Current Notes:</h6>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($message['admin_notes'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reply Modal -->
    <div class="modal fade" id="replyModal" tabindex="-1" aria-labelledby="replyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="replyModalLabel">
                        <i class="fas fa-reply me-2"></i>
                        Send Email Reply to <?php echo htmlspecialchars($message['name']); ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="modalReplyForm">
                        <div class="mb-3">
                            <label for="modal_reply_subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="modal_reply_subject" name="reply_subject" 
                                   value="Re: <?php echo htmlspecialchars($message['subject']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="modal_reply_message" class="form-label">Message</label>
                            <textarea class="form-control" id="modal_reply_message" name="reply_message" rows="8" 
                                      placeholder="Type your reply message here..." required></textarea>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="include_original" name="include_original" checked>
                            <label class="form-check-label" for="include_original">
                                Include original message in reply
                            </label>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            This reply will be sent to: <strong><?php echo htmlspecialchars($message['email']); ?></strong>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="modalReplyForm" name="send_reply" class="btn btn-success">
                        <i class="fas fa-paper-plane me-2"></i> Send Email Reply
                    </button>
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
            // Auto-save admin notes (optional feature)
            const notesTextarea = document.querySelector('textarea[name="admin_notes"]');
            let saveTimeout;
            
            notesTextarea.addEventListener('input', function() {
                clearTimeout(saveTimeout);
                saveTimeout = setTimeout(() => {
                    // You could implement auto-save here if desired
                }, 2000);
            });

            // Pre-fill reply message with template
            const modalReplyMessage = document.getElementById('modal_reply_message');
            
            const replyTemplate = `Dear <?php echo htmlspecialchars($message['name']); ?>,

Thank you for contacting Vision Academy Hossana regarding your inquiry about "<?php echo htmlspecialchars($message['subject']); ?>".

We appreciate you reaching out to us and will address your concerns promptly.

If you have any further questions, please don't hesitate to contact us.

Best regards,
Vision Academy Hossana
Student Information Management System`;

            if (modalReplyMessage) {
                modalReplyMessage.value = replyTemplate;
            }
        });
    </script>
</body>
</html>

<?php
// Helper function to display relative time
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
?>
