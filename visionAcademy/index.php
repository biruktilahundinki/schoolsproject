<?php
session_start();
require_once 'config/db.php';
require_once 'config/constants.php';
require_once 'config/security.php';

// Set page title
$pageTitle = "Home";

// Check if user is logged in
$isLoggedIn = isLoggedIn();

// Redirect to dashboard if already logged in

// Get latest PUBLIC announcements for home page
$publicAnnouncements = [];
try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    $stmt = $pdo->prepare("
        SELECT a.*, u.first_name, u.last_name 
        FROM announcements a 
        JOIN users u ON a.author_id = u.id 
        WHERE a.start_date <= CURDATE() 
        AND (a.end_date IS NULL OR a.end_date >= CURDATE())
        AND (a.target_role = 'public' OR a.target_role = 'all')
        ORDER BY 
            CASE 
                WHEN a.priority = 'urgent' THEN 1
                WHEN a.priority = 'important' THEN 2
                ELSE 3
            END,
            a.created_at DESC 
        LIMIT 3
    ");
    $stmt->execute();
    $publicAnnouncements = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching announcements: " . $e->getMessage());
}

// Get upcoming events
$events = [];
try {
    $stmt = $pdo->prepare("
        SELECT e.*, u.first_name, u.last_name 
        FROM events e 
        JOIN users u ON e.created_by = u.id 
        WHERE e.event_date >= CURDATE() 
        ORDER BY e.event_date ASC, e.event_time ASC 
        LIMIT 3
    ");
    $stmt->execute();
    $events = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching events: " . $e->getMessage());
}

// Get feedback/testimonials
$feedback = [];
try {
    $stmt = $pdo->prepare("
        SELECT f.*, 
               u.first_name, u.last_name, u.profile_picture,
               CASE 
                   WHEN u.role = 'parent' THEN 'Parent'
                   WHEN u.role = 'student' THEN 'Student'
                   WHEN u.role = 'teacher' THEN 'Teacher'
                   ELSE 'User'
               END as user_type
        FROM feedback f 
        JOIN users u ON f.user_id = u.id 
        WHERE f.status = 'approved'
        ORDER BY f.created_at DESC 
        LIMIT 6
    ");
    $stmt->execute();
    $feedback = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching feedback: " . $e->getMessage());
}

// If no feedback in database, use sample data
if (empty($feedback)) {
    $feedback = [
        [
            'first_name' => 'Abebe',
            'last_name' => 'Kebede',
            'user_type' => 'Parent',
            'rating' => 5,
            'comment' => 'The Vision Academy SIMS has made it so easy to track my child\'s progress. I can see their grades, attendance, and communicate with teachers all in one place.',
            'profile_picture' => null,
            'created_at' => '2025-01-15 10:30:00'
        ],
        [
            'first_name' => 'Tigist',
            'last_name' => 'Mulugeta',
            'user_type' => 'Student',
            'rating' => 5,
            'comment' => 'I love being able to check my grades and assignments online. The system is easy to use and helps me stay organized with my studies.',
            'profile_picture' => null,
            'created_at' => '2025-01-10 14:20:00'
        ],
        [
            'first_name' => 'Hana',
            'last_name' => 'Tesfaye',
            'user_type' => 'Teacher',
            'rating' => 4,
            'comment' => 'As a teacher, this system has streamlined my workflow significantly. Grading and attendance tracking is now much more efficient.',
            'profile_picture' => null,
            'created_at' => '2025-01-08 09:15:00'
        ],
        [
            'first_name' => 'Samuel',
            'last_name' => 'Girma',
            'user_type' => 'Parent',
            'rating' => 5,
            'comment' => 'The communication features are excellent. I receive timely updates about school events and my child\'s performance.',
            'profile_picture' => null,
            'created_at' => '2025-01-05 16:45:00'
        ],
        [
            'first_name' => 'Liya',
            'last_name' => 'Assefa',
            'user_type' => 'Student',
            'rating' => 4,
            'comment' => 'The mobile-friendly design means I can check my schedule and assignments from anywhere. Very convenient!',
            'profile_picture' => null,
            'created_at' => '2025-01-03 11:30:00'
        ],
        [
            'first_name' => 'Mekonnen',
            'last_name' => 'Berhanu',
            'user_type' => 'Parent',
            'rating' => 5,
            'comment' => 'The report card generation feature is fantastic. I can download and print my child\'s reports anytime without waiting.',
            'profile_picture' => null,
            'created_at' => '2024-12-28 13:20:00'
        ]
    ];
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
            --accent-color: #ffc107;
        }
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
        background-color: rgba(13, 110, 253, 0.98) ;
        backdrop-filter: blur(10px);
    }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            padding-top: 67px ;
        }
        
        .hero-section {
            background: linear-gradient(rgba(114, 152, 255, 0.8), rgba(0, 0, 0, 0.9)), url('/visionAcademy/assets/img/about.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        
        .feature-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stat-label {
            font-size: 1rem;
            color: var(--secondary-color);
        }
        
        .announcement-card, .event-card {
            transition: transform 0.3s;
            border-left: 4px solid var(--primary-color);
        }
        
        .announcement-card:hover, .event-card:hover {
            transform: translateX(5px);
        }
        
        .priority-urgent {
            border-left-color: #dc3545;
        }
        
        .priority-important {
            border-left-color: #fd7e14;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 12px 25px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .testimonial-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            margin: 20px 0;
            transition: transform 0.3s;
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .testimonial-img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }
        
        .rating-stars {
            color: #ffc107;
            margin-bottom: 10px;
        }
        
        .feedback-section {
            background-color: #f8f9fa;
        }
        
        .feedback-author {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .feedback-role {
            color: var(--secondary-color);
            font-size: 0.9rem;
        }
        
        .feedback-date {
            color: var(--secondary-color);
            font-size: 0.8rem;
        }
        
        .cta-section {
            background: linear-gradient(rgba(189, 215, 253, 0.9), rgba(0, 0, 0, 0.9)), url('/visionAcademy/assets/img/lo.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .carousel-control-prev, .carousel-control-next {
            width: 5%;
        }
        
        .carousel-indicators {
            bottom: -50px;
        }
        
        .carousel-indicators button {
            background-color: var(--primary-color);
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        /* Added styles for public announcements section */
        .public-announcements-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin: 40px 0;
        }

        .public-announcements-section h2 {
            color: white;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .public-announcement-card {
            background-color: rgba(255, 255, 255, 0.95);
            color: #333;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 5px solid var(--primary-color);
        }

        .public-announcement-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .public-announcement-card.urgent {
            border-left-color: #dc3545;
        }

        .public-announcement-card.important {
            border-left-color: #fd7e14;
        }

        .announcement-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 10px;
        }

        .badge-urgent {
            background-color: #dc3545;
            color: white;
        }

        .badge-important {
            background-color: #fd7e14;
            color: white;
        }

        .badge-normal {
            background-color: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="/visionAcademy/assets/img/logoVisionn.png" alt="School Logo" height="40" class="d-inline-block align-text-top me-2">
                <?php echo APP_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="auth/login.php"><i class="fas fa-sign-in-alt me-1"></i> Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h1 class="display-4 fw-bold mb-3">Welcome to Vision Academy</h1>
                    <p class="lead mb-4">Excellence in Education Since 1995</p>
                    <p class="mb-5">Our School  Management System helps streamline academic processes, enhance communication, and improve educational outcomes for our students.</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="auth/login.php" class="btn btn-light btn-lg px-4">Login to Portal</a>
                        <a href="about.php" class="btn btn-outline-light btn-lg px-4">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Added Public Announcements Section -->
    <!--<?php if (!empty($publicAnnouncements)): ?>
    <section class="public-announcements-section">
        <div class="container">
            <h2 class="text-center mb-5">
                <i class="fas fa-bullhorn me-2"></i> Important Announcements
            </h2>
            
            <div class="row">
                <?php foreach ($publicAnnouncements as $announcement): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="public-announcement-card <?php echo strtolower($announcement['priority']); ?>">
                            <h5 class="card-title mb-3">
                                <?php echo htmlspecialchars($announcement['title']); ?>
                            </h5>
                            
                            <p class="card-text mb-3">
                                <?php echo nl2br(htmlspecialchars(substr($announcement['content'], 0, 120) . '...')); ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    <?php echo date('M j, Y', strtotime($announcement['created_at'])); ?>
                                </small>
                                <span class="announcement-badge badge-<?php echo strtolower($announcement['priority']); ?>">
                                    <?php echo ucfirst($announcement['priority']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
-->
    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="fw-bold mb-3">Why Choose Our SMS?</h2>
                    <p class="lead text-muted">Our platform offers comprehensive tools for managing all aspects of school administration and academics.</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            <h4 class="card-title">Role-Based Dashboards</h4>
                            <p class="card-text">Customized interfaces for administrators, teachers, students, and parents with relevant information and tools.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <h4 class="card-title">Academic Management</h4>
                            <p class="card-text">Comprehensive tools for managing classes, subjects, grades, and academic records efficiently.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4 class="card-title">Performance Analytics</h4>
                            <p class="card-text">Detailed reports and analytics to track student performance and identify areas for improvement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-number">1,200+</div>
                    <div class="stat-label">Students</div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-number">65+</div>
                    <div class="stat-label">Teachers</div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-number">25+</div>
                    <div class="stat-label">Years</div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Success Rate</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Announcements & Events Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Announcements -->
                <div class="col-lg-6 mb-4">
                    <h3 class="mb-4">Latest Announcements</h3>
                    
                    <?php if (!empty($publicAnnouncements)): ?>
                        <?php foreach ($publicAnnouncements as $announcement): ?>
                            <div class="card announcement-card mb-3 <?php echo 'priority-' . $announcement['priority']; ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($announcement['title']); ?></h5>
                                    <p class="card-text"><?php echo nl2br(htmlspecialchars(substr($announcement['content'], 0, 150) . '...')); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            By: <?php echo htmlspecialchars($announcement['first_name'] . ' ' . $announcement['last_name']); ?> | 
                                            <?php echo date('M j, Y', strtotime($announcement['created_at'])); ?>
                                        </small>
                                        <span class="badge bg-<?php 
                                            echo $announcement['priority'] == 'urgent' ? 'danger' : 
                                                 ($announcement['priority'] == 'important' ? 'warning' : 'primary'); 
                                        ?>">
                                            <?php echo ucfirst($announcement['priority']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-info">
                            No current announcements at this time.
                        </div>
                    <?php endif; ?>
                    
                    <a href="about.php" class="btn btn-outline-primary mt-3">View All Announcements</a>
                </div>
                
                <!-- Events -->
                <div class="col-lg-6">
                    <h3 class="mb-4">Upcoming Events</h3>
                    
                    <?php if (!empty($events)): ?>
                        <?php foreach ($events as $event): ?>
                            <div class="card event-card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                    <p class="card-text"><?php echo nl2br(htmlspecialchars(substr($event['description'], 0, 150) . '...')); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?php echo date('M j, Y', strtotime($event['event_date'])); ?>
                                            <?php if (!empty($event['event_time'])): ?>
                                                | <i class="fas fa-clock me-1"></i>
                                                <?php echo date('g:i A', strtotime($event['event_time'])); ?>
                                            <?php endif; ?>
                                        </small>
                                        <span class="badge bg-info">
                                            <?php echo ucfirst($event['event_type']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-info">
                            No upcoming events at this time.
                        </div>
                    <?php endif; ?>
                    
                    <a href="about.php" class="btn btn-outline-primary mt-3">View All Events</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Feedback/Testimonials Section -->
    <section class="py-5 feedback-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="fw-bold mb-3">What Our Community Says</h2>
                    <p class="lead text-muted">Hear from parents, students, and teachers about their experience with our Student Information Management System.</p>
                </div>
            </div>
            
            <div id="feedbackCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#feedbackCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#feedbackCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#feedbackCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                
                <div class="carousel-inner">
                    <?php 
                    $chunkedFeedback = array_chunk($feedback, 2);
                    foreach ($chunkedFeedback as $index => $feedbackChunk): 
                    ?>
                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                            <div class="row g-4">
                                <?php foreach ($feedbackChunk as $testimonial): ?>
                                    <div class="col-md-6">
                                        <div class="testimonial-card h-100">
                                            <div class="rating-stars">
                                                <?php
                                                $rating = isset($testimonial['rating']) ? $testimonial['rating'] : 5;
                                                for ($i = 1; $i <= 5; $i++) {
                                                    if ($i <= $rating) {
                                                        echo '<i class="fas fa-star"></i> ';
                                                    } else {
                                                        echo '<i class="far fa-star"></i> ';
                                                    }
                                                }
                                                ?>
                                            </div>
                                            <p class="mb-4">"<?php echo htmlspecialchars($testimonial['comment']); ?>"</p>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php 
                                                    echo !empty($testimonial['profile_picture']) ? 
                                                    '/visionAcademy/' . PROFILE_PIC_PATH . $testimonial['profile_picture'] : 
                                                    'https://cdn-icons-png.flaticon.com/512/847/847969.png'; 
                                                ?>" alt="User" class="testimonial-img">
                                                <div>
                                                    <div class="feedback-author">
                                                        <?php echo htmlspecialchars($testimonial['first_name'] . ' ' . $testimonial['last_name']); ?>
                                                    </div>
                                                    <div class="feedback-role">
                                                        <?php echo htmlspecialchars($testimonial['user_type']); ?>
                                                    </div>
                                                    <?php if (isset($testimonial['created_at'])): ?>
                                                        <div class="feedback-date">
                                                            <?php echo date('M j, Y', strtotime($testimonial['created_at'])); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <button class="carousel-control-prev" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            
            <div class="text-center mt-5">
                <a href="contact.php" class="btn btn-primary btn-lg px-5">
                    <i class="fas fa-comment me-2"></i> Share Your Feedback
                </a>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="fw-bold mb-3">Ready to Get Started?</h2>
                    <p class="lead mb-4">Join our educational community and experience the difference our Sch Management System can make.</p>
                    <a href="auth/login.php" class="btn btn-light btn-lg px-5">Access Your Account</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><?php echo APP_NAME; ?></h5>
                    <p>Excellence in Education Since 1995</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="about.php" class="text-white text-decoration-none">About</a></li>
                        <li><a href="contact.php" class="text-white text-decoration-none">Contact</a></li>
                        <li><a href="auth/login.php" class="text-white text-decoration-none">Login</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Addis Ababa, Ethiopia</li>
                        <li><i class="fas fa-phone me-2"></i> +251 11 123 4567</li>
                        <li><i class="fas fa-envelope me-2"></i> info@visionacademy.edu.et</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <script>
        // Initialize carousel with auto-rotation
        document.addEventListener('DOMContentLoaded', function() {
            var feedbackCarousel = document.getElementById('feedbackCarousel');
            if (feedbackCarousel) {
                var carousel = new bootstrap.Carousel(feedbackCarousel, {
                    interval: 5000, // Rotate every 5 seconds
                    wrap: true
                });
            }
        });
    </script>
</body>
</html>
