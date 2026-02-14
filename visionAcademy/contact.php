<?php
session_start();
require_once 'config/db.php';
require_once 'config/constants.php';
require_once 'config/security.php';

// Set page title
$pageTitle = "Contact Us";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Form submission handling
$successMessage = '';
$errorMessage = '';
$formData = [
    'name' => '',
    'email' => '',
    'subject' => '',
    'message' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input data
    $formData['name'] = sanitizeInput($_POST['name'] ?? '');
    $formData['email'] = sanitizeInput($_POST['email'] ?? '');
    $formData['subject'] = sanitizeInput($_POST['subject'] ?? '');
    $formData['message'] = sanitizeInput($_POST['message'] ?? '');
    
    // Validate form data
    $errors = [];
    
    if (empty($formData['name'])) {
        $errors[] = "Name is required";
    }
    
    if (empty($formData['email'])) {
        $errors[] = "Email is required";
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }
    
    if (empty($formData['subject'])) {
        $errors[] = "Subject is required";
    }
    
    if (empty($formData['message'])) {
        $errors[] = "Message is required";
    } elseif (strlen($formData['message']) < 10) {
        $errors[] = "Message should be at least 10 characters long";
    }
    
    // If no errors, process the contact form
    if (empty($errors)) {
        try {
            // Save contact message to database
            $stmt = $pdo->prepare("
                INSERT INTO contact_messages 
                (name, email, subject, message, user_id, status, created_at) 
                VALUES (?, ?, ?, ?, ?, 'pending', NOW())
            ");
            
            $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            $stmt->execute([
                $formData['name'],
                $formData['email'],
                $formData['subject'],
                $formData['message'],
                $userId
            ]);
            
            // Log activity if user is logged in
            if (isset($_SESSION['user_id'])) {
                logActivity("contact_admin", "contact_messages", $pdo->lastInsertId(), null, [
                    'name' => $formData['name'],
                    'email' => $formData['email'],
                    'subject' => $formData['subject']
                ]);
            }
            
            $successMessage = "Thank you for your message! We'll get back to you as soon as possible.";
            
            // Clear form data
            $formData = [
                'name' => '',
                'email' => '',
                'subject' => '',
                'message' => ''
            ];
            
        } catch (PDOException $e) {
            error_log("Error saving contact message: " . $e->getMessage());
            $errorMessage = "Sorry, there was an error sending your message. Please try again later.";
        }
    } else {
        $errorMessage = implode("<br>", $errors);
    }
}

// Get school contact information
$schoolInfo = [];
try {
    $stmt = $pdo->query("
        SELECT setting_school_name, setting_school_address, 
               setting_school_phone, setting_school_email 
        FROM settings 
        LIMIT 1
    ");
    $schoolInfo = $stmt->fetch();
} catch (PDOException $e) {
    error_log("Error fetching school info: " . $e->getMessage());
}

// Default values if settings not found
if (!$schoolInfo) {
    $schoolInfo = [
        'setting_school_name' => 'Vision Academy',
        'setting_school_address' => ' Hossana, Ethiopia',
        'setting_school_phone' => '+251 11 123 4567',
        'setting_school_email' => 'info@VisionAcademy.edu.et'
    ];
}

// School coordinates
$schoolCoordinates = [
    'lat' => 7.563522134381318,
    'lng' => 37.864595253644424
];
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
         .navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1050;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    .navbar.scrolled {
        background-color: rgba(13, 110, 253, 0.98) !important;
        backdrop-filter: blur(10px);
    }

        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #0dcaf0;
        }
        
        .contact-hero {
            background: linear-gradient(135deg, #5599ffff 0%, #000000ff 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        
        .contact-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .contact-card-header {
            background: var(--primary-color);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .contact-info-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            height: 100%;
            transition: transform 0.3s;
        }
        
        .contact-info-card:hover {
            transform: translateY(-5px);
        }
        
        .contact-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0b5ed7;
            transform: translateY(-2px);
        }
        
        .contact-map {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            height: 400px;
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .feature-icon i {
            font-size: 1.5rem;
            color: white;
        }
        
        .contact-feature {
            text-align: center;
            padding: 30px 20px;
            transition: all 0.3s;
        }
        
        .contact-feature:hover {
            background-color: #f8f9fa;
            border-radius: 10px;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .social-link:hover {
            background: #0b5ed7;
            color: white;
            transform: translateY(-3px);
        }
        
        .response-time {
            background: linear-gradient(45deg, #198754, #20c997);
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-top: 20px;
        }
        
        .map-container {
            position: relative;
            width: 100%;
            height: 100%;
        }
        
        .school-marker {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: var(--primary-color);
            color: white;
            padding: 10px 15px;
            border-radius: 25px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            white-space: nowrap;
        }
        
        .school-marker i {
            margin-right: 5px;
        }
        
        @media (max-width: 768px) {
            .contact-hero {
                padding: 40px 0;
            }
            
            .contact-hero h1 {
                font-size: 2rem;
            }
            
            .contact-map {
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold">Get In Touch With Us</h1>
                    <p class="lead mb-0">We're here to help with any questions about our Student Information Management System</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <i class="fas fa-headset" style="font-size: 6rem; opacity: 0.8;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container py-5">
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

        <div class="row mb-5">
            <div class="col-lg-8 mb-4">
                <!-- Contact Form -->
                <div class="card contact-card">
                    <div class="contact-card-header">
                        <h3 class="mb-0"><i class="fas fa-envelope me-2"></i>Send Us a Message</h3>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="contact.php" id="contactForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo htmlspecialchars($formData['name']); ?>" 
                                           required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($formData['email']); ?>" 
                                           required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                <select class="form-select" id="subject" name="subject" required>
                                    <option value="">Select a subject</option>
                                    <option value="Technical Support" <?php echo ($formData['subject'] == 'Technical Support') ? 'selected' : ''; ?>>Technical Support</option>
                                    <option value="Account Issues" <?php echo ($formData['subject'] == 'Account Issues') ? 'selected' : ''; ?>>Account Issues</option>
                                    <option value="Feature Request" <?php echo ($formData['subject'] == 'Feature Request') ? 'selected' : ''; ?>>Feature Request</option>
                                    <option value="Registration" <?php echo ($formData['subject'] == 'Registration') ? 'selected' : ''; ?>>Registration</option>
                                    <option value="General Inquiry" <?php echo ($formData['subject'] == 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                                    <option value="Other" <?php echo ($formData['subject'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" name="message" rows="6" 
                                          placeholder="Please describe your inquiry in detail..." 
                                          required><?php echo htmlspecialchars($formData['message']); ?></textarea>
                                <div class="form-text">Minimum 10 characters required</div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i> Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Contact Information -->
                <div class="card contact-card">
                    <div class="contact-card-header">
                        <h3 class="mb-0"><i class="fas fa-info-circle me-2"></i>Contact Information</h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="contact-info-card mb-4">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h5>Our Location</h5>
                            <p class="mb-0"><?php echo htmlspecialchars($schoolInfo['setting_school_address']); ?></p>
                            <small class="text-muted">Coordinates: <?php echo $schoolCoordinates['lat']; ?>, <?php echo $schoolCoordinates['lng']; ?></small>
                        </div>
                        
                        <div class="contact-info-card mb-4">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <h5>Phone Number</h5>
                            <p class="mb-0"><?php echo htmlspecialchars($schoolInfo['setting_school_phone']); ?></p>
                        </div>
                        
                        <div class="contact-info-card mb-4">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h5>Email Address</h5>
                            <p class="mb-0"><?php echo htmlspecialchars($schoolInfo['setting_school_email']); ?></p>
                        </div>
                        
                        <div class="response-time">
                            <h6><i class="fas fa-clock me-2"></i>Response Time</h6>
                            <p class="mb-0">We typically respond within 24-48 hours</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="row mb-5">
            <div class="col-12 text-center mb-4">
                <h2>How Can We Help You?</h2>
                <p class="lead">Choose from our common support categories</p>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="contact-feature">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h4>Technical Support</h4>
                    <p>Having issues with the system? Our technical team is here to help you resolve any problems.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="contact-feature">
                    <div class="feature-icon">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <h4>Account Help</h4>
                    <p>Need help with your account? Password reset, access issues, or profile updates.</p>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="contact-feature">
                    <div class="feature-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Suggestions</h4>
                    <p>Have ideas to improve our system? We'd love to hear your feedback and suggestions.</p>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="row">
            <div class="col-12">
                <div class="card contact-card">
                    <div class="contact-card-header">
                        <h3 class="mb-0"><i class="fas fa-map-marked-alt me-2"></i>Find Our School</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="contact-map">
                            <!-- Embedded Google Map with exact coordinates -->
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.238284553644!2d37.864595253644424!3d7.563522134381318!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMzMnNDguNyJOIDM3wrA1MSc1Mi41IkU!5e0!3m2!1sen!2set!4v1620000000000!5m2!1sen!2set" 
                                width="100%" 
                                height="400" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy"
                                title="Ambicho High School Location - Exact Coordinates">
                            </iframe>
                            <div class="school-marker">
                                <i class="fas fa-school"></i> Vision Academy
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Location Info -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card contact-card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4><i class="fas fa-directions me-2"></i>How to Reach Us</h4>
                                <p class="mb-2"><strong>From Hossana Town Center:</strong></p>
                                <ul class="mb-3">
                                    <li>Take the main road towards Ambicho</li>
                                    <li>Continue for approximately 15 kilometers</li>
                                    <li>Look for the Vision Academy signboard on your right</li>
                                    <li>The school is located in a peaceful, educational environment</li>
                                </ul>
                                <p class="mb-0"><strong>Public Transport:</strong> Available from Hossana bus station to Ambicho route</p>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="feature-icon" style="width: 80px; height: 80px;">
                                    <i class="fas fa-map-signs"></i>
                                </div>
                                <h5>Easy to Find</h5>
                                <p class="text-muted mb-0">Well-marked location with clear signage</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation
            const contactForm = document.getElementById('contactForm');
            const messageTextarea = document.getElementById('message');
            
            contactForm.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Validate message length
                if (messageTextarea.value.length < 10) {
                    messageTextarea.classList.add('is-invalid');
                    isValid = false;
                } else {
                    messageTextarea.classList.remove('is-invalid');
                }
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please ensure your message is at least 10 characters long.');
                }
            });
            
            // Real-time message length validation
            messageTextarea.addEventListener('input', function() {
                if (this.value.length < 10) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
            
            // Add animation to feature cards
            const featureCards = document.querySelectorAll('.contact-feature');
            featureCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });
            
            // Initialize cards with hidden state
            featureCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease';
            });

            // Add coordinates copy functionality
            const coordinates = document.querySelector('.text-muted');
            if (coordinates) {
                coordinates.style.cursor = 'pointer';
                coordinates.title = 'Click to copy coordinates';
                
                coordinates.addEventListener('click', function() {
                    const coords = '<?php echo $schoolCoordinates['lat']; ?>, <?php echo $schoolCoordinates['lng']; ?>';
                    navigator.clipboard.writeText(coords).then(function() {
                        const originalText = coordinates.textContent;
                        coordinates.textContent = 'Coordinates copied!';
                        coordinates.style.color = 'var(--success-color)';
                        
                        setTimeout(() => {
                            coordinates.textContent = originalText;
                            coordinates.style.color = '';
                        }, 2000);
                    });
                });
            }
        });
    </script>
</body>
</html>