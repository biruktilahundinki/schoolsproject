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
            
            // Content settings
            $this->mail->isHTML(true);
            $this->mail->CharSet = 'UTF-8';
            
            // From address
            $this->mail->setFrom(EMAIL_FROM, EMAIL_FROM_NAME);
            
        } catch (Exception $e) {
            error_log("Email configuration error: " . $e->getMessage());
            throw new Exception("Email configuration failed: " . $e->getMessage());
        }
    }
    
    public function sendContactReply($toEmail, $toName, $subject, $message, $originalMessage = null) {
        try {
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
            $result = $this->mail->send();
            
            return [
                'success' => true,
                'message' => 'Email sent successfully'
            ];
            
        } catch (Exception $e) {
            error_log("Email send error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }
    
    private function buildEmailTemplate($subject, $replyMessage, $originalMessage = null) {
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
    
    public function testConnection() {
        try {
            $this->mail->smtpConnect();
            $this->mail->smtpClose();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>