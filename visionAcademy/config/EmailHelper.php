<?php
require_once __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailHelper {
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->configureMailer();
    }
    
    private function configureMailer() {
        try {
            // Server settings
            $this->mail->isSMTP();
            $this->mail->Host = EMAIL_HOST;
            $this->mail->SMTPAuth = true;
            $this->mail->Username = EMAIL_USERNAME;
            $this->mail->Password = EMAIL_PASSWORD;
            $this->mail->SMTPSecure = EMAIL_SECURE;
            $this->mail->Port = EMAIL_PORT;
            $this->mail->SMTPDebug = 0; // Set to 0 for production, 2 for debugging
            
            // Timeout settings
            $this->mail->Timeout = 30;
            $this->mail->SMTPKeepAlive = true;
            
            // Content settings
            $this->mail->isHTML(true);
            $this->mail->CharSet = 'UTF-8';
            $this->mail->Encoding = 'base64';
            
            // From address
            $this->mail->setFrom(EMAIL_FROM, EMAIL_FROM_NAME);
            $this->mail->addReplyTo(EMAIL_FROM, EMAIL_FROM_NAME);
            
        } catch (Exception $e) {
            error_log("Email configuration error: " . $e->getMessage());
            throw new Exception("Email configuration failed: " . $e->getMessage());
        }
    }
    
    public function sendWelcomeEmail($toEmail, $toName, $username, $tempPassword, $role) {
        try {
            // Clear all addresses and attachments for new email
            $this->mail->clearAddresses();
            $this->mail->clearAttachments();
            $this->mail->clearReplyTos();
            
            // Recipients
            $this->mail->addAddress($toEmail, $toName);
            
            // Content
            $subject = "Welcome to " . APP_NAME . " - Your Account Details";
            $this->mail->Subject = $subject;
            
            // Build HTML email template
            $htmlMessage = $this->buildWelcomeEmailTemplate($toName, $username, $tempPassword, $role);
            $this->mail->Body = $htmlMessage;
            
            // Plain text version
            $plainText = $this->buildWelcomePlainText($toName, $username, $tempPassword, $role);
            $this->mail->AltBody = $plainText;
            
            // Add important headers
            $this->mail->addCustomHeader('Importance', 'High');
            $this->mail->addCustomHeader('Priority', 'urgent');
            $this->mail->addCustomHeader('X-Priority', '1');
            $this->mail->addCustomHeader('X-MSMail-Priority', 'High');
            
            // Send email
            $this->mail->send();
            
            // Don't close connection immediately, keep it for potential multiple emails
            // $this->mail->smtpClose();
            
            return [
                'success' => true,
                'message' => 'Welcome email sent successfully to ' . $toEmail
            ];
            
        } catch (Exception $e) {
            error_log("Welcome email send error to {$toEmail}: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send welcome email: ' . $e->getMessage(),
                'error_details' => $e->getMessage()
            ];
        }
    }
    
    public function sendContactReply($toEmail, $toName, $subject, $message, $originalMessage = null) {
        try {
            // Clear previous recipients
            $this->mail->clearAddresses();
            $this->mail->clearAttachments();
            
            // Recipients
            $this->mail->addAddress($toEmail, $toName);
            
            // Content
            $this->mail->Subject = $subject;
            
            // Build HTML email template
            $htmlMessage = $this->buildEmailTemplate($subject, $message, $originalMessage);
            $this->mail->Body = $htmlMessage;
            
            // Plain text version
            $this->mail->AltBody = strip_tags($message);
            
            // Send email
            $this->mail->send();
            
            return [
                'success' => true,
                'message' => 'Email sent successfully to ' . $toEmail
            ];
            
        } catch (Exception $e) {
            error_log("Contact reply email send error to {$toEmail}: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }
    
    public function __destruct() {
        // Close SMTP connection when object is destroyed
        if ($this->mail instanceof PHPMailer) {
            $this->mail->smtpClose();
        }
    }
    
    private function buildWelcomeEmailTemplate($name, $username, $tempPassword, $role) {
        $loginUrl = BASE_URL . 'auth/login.php';
        $schoolName = APP_NAME;
        $schoolAddress = "Hossana, Ethiopia";
        $schoolPhone = "+251 11 123 4567";
        $schoolEmail = EMAIL_FROM;
        
        $roleDisplay = ucwords(str_replace('_', ' ', $role));
        
        $template = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                body { 
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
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
                .credentials-box { 
                    background: #f8f9fa; 
                    padding: 20px; 
                    border-radius: 8px; 
                    border-left: 4px solid #0d6efd; 
                    margin: 20px 0; 
                }
                .credential-item {
                    margin: 10px 0;
                    padding: 15px;
                    background: white;
                    border-radius: 5px;
                    border: 1px solid #dee2e6;
                    font-family: 'Courier New', monospace;
                }
                .login-button {
                    display: inline-block;
                    background: #0d6efd;
                    color: white;
                    padding: 12px 30px;
                    text-decoration: none;
                    border-radius: 5px;
                    margin: 20px 0;
                    font-weight: bold;
                }
                .footer { 
                    text-align: center; 
                    margin-top: 30px; 
                    padding-top: 20px; 
                    border-top: 1px solid #dee2e6; 
                    color: #6c757d; 
                    font-size: 0.9em; 
                }
                .security-notice {
                    background: #fff3cd;
                    border: 1px solid #ffc107;
                    border-radius: 5px;
                    padding: 15px;
                    margin: 20px 0;
                }
                .password-warning {
                    background: #f8d7da;
                    border: 1px solid #f5c6cb;
                    border-radius: 5px;
                    padding: 15px;
                    margin: 15px 0;
                    color: #721c24;
                }
                @media (max-width: 600px) {
                    .container {
                        padding: 10px;
                    }
                    .header {
                        padding: 20px;
                    }
                    .content {
                        padding: 20px;
                    }
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . APP_NAME . "</h1>
                    <p>Student Information Management System</p>
                </div>
                
                <div class='content'>
                    <h2>Welcome, {$name}!</h2>
                    <p>Your account has been successfully created in our system with the role of <strong>{$roleDisplay}</strong>.</p>
                    
                    <div class='credentials-box'>
                        <h3 style='color: #0d6efd; margin-top: 0;'>Your Login Credentials</h3>
                        
                        <div class='credential-item'>
                            <strong>Username:</strong> {$username}
                        </div>
                        
                        <div class='credential-item'>
                            <strong>Temporary Password:</strong> {$tempPassword}
                        </div>
                        
                        <div class='credential-item'>
                            <strong>Login URL:</strong> <a href='{$loginUrl}'>{$loginUrl}</a>
                        </div>
                    </div>
                    
                    <div class='password-warning'>
                        <strong>⚠️ Important Security Notice:</strong><br>
                        For your security, you must change your password immediately after your first login.
                    </div>
                    
                    <div style='text-align: center;'>
                        <a href='{$loginUrl}' class='login-button'>Login to Your Account Now</a>
                    </div>
                    
                    <p>If you have any questions or need assistance, please contact our support team at {$schoolEmail} or call {$schoolPhone}.</p>
                    
                    <div class='security-notice'>
                        <strong>Note:</strong> This is an automated message. Please do not reply to this email.
                    </div>
                </div>
                
                <div class='footer'>
                    <p><strong>{$schoolName}</strong><br>
                    {$schoolAddress}<br>
                    Phone: {$schoolPhone} | Email: {$schoolEmail}</p>
                </div>
            </div>
        </body>
        </html>";
        
        return $template;
    }
    
    private function buildWelcomePlainText($name, $username, $tempPassword, $role) {
        $loginUrl = BASE_URL . 'auth/login.php';
        $roleDisplay = ucwords(str_replace('_', ' ', $role));
        $schoolName = APP_NAME;
        $schoolPhone = "+251 11 123 4567";
        $schoolEmail = EMAIL_FROM;
        
        return "
Welcome to " . APP_NAME . "

Dear {$name},

Your account has been successfully created in our system with the role of {$roleDisplay}.

YOUR LOGIN CREDENTIALS:
───────────────────────
Username: {$username}
Temporary Password: {$tempPassword}
Login URL: {$loginUrl}

⚠️ IMPORTANT SECURITY NOTICE:
For your security, you MUST change your password immediately after your first login.

To access your account, please visit:
{$loginUrl}

If you have any questions or need assistance, please contact our support team:
Email: {$schoolEmail}
Phone: {$schoolPhone}

Best regards,
" . APP_NAME . " Administration

This is an automated message. Please do not reply to this email.
";
    }
    
    private function buildEmailTemplate($subject, $replyMessage, $originalMessage = null) {
        $schoolName = APP_NAME;
        $schoolAddress = "Hossana, Ethiopia";
        $schoolPhone = "+251 11 123 4567";
        $schoolEmail = EMAIL_FROM;
        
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
                }
                .container { 
                    max-width: 600px; 
                    margin: 0 auto; 
                    padding: 20px; 
                }
                .header { 
                    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%); 
                    color: white; 
                    padding: 30px; 
                    text-align: center; 
                    border-radius: 10px 10px 0 0;
                }
                .content { 
                    background: #f8f9fa; 
                    padding: 30px; 
                    border-radius: 0 0 10px 10px;
                }
                .reply-message { 
                    background: white; 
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
                    <h1>" . APP_NAME . "</h1>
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
                        " . APP_NAME . " Administration<br>
                        {$schoolAddress}<br>
                        Phone: {$schoolPhone}<br>
                        Email: {$schoolEmail}</p>
                    </div>
                </div>
                
                <div class='footer'>
                    <p>This is an automated message from " . APP_NAME . ".<br>
                    Please do not reply to this email directly.</p>
                </div>
            </div>
        </body>
        </html>";
        
        return $template;
    }
    
    public function testConnection() {
        try {
            $this->mail->smtpConnect();
            $this->mail->smtpClose();
            return true;
        } catch (Exception $e) {
            error_log("Email connection test failed: " . $e->getMessage());
            return false;
        }
    }
}
?>