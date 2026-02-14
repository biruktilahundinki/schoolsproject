<?php
session_start();
require_once 'config/db.php';
require_once 'config/constants.php';
require_once 'config/security.php';

// Set page title
$pageTitle = "About Us";

// Check if user is logged in
$isLoggedIn = isLoggedIn();

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get actual statistics from database
$stats = [
    'total_students' => 0,
    'total_teachers' => 0,
    'total_classes' => 0,
    'success_rate' => 98 // You can calculate this based on actual data if available
];

try {
    // Get total students count
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM students WHERE status = 'active'");
    $stats['total_students'] = $stmt->fetch()['total'];
    
    // Get total teachers count
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM teachers WHERE status = 'active'");
    $stats['total_teachers'] = $stmt->fetch()['total'];
    
    // Get total classes count
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM classes WHERE academic_year = YEAR(CURDATE())");
    $stats['total_classes'] = $stmt->fetch()['total'];
    
} catch (PDOException $e) {
    error_log("Error fetching statistics: " . $e->getMessage());
    // Use default values if database query fails
    $stats['total_students'] = 850;
    $stats['total_teachers'] = 48;
    $stats['total_classes'] = 24;
}

// Helper function to get dashboard URL
function getDashboardURL($role) {
    switch ($role) {
        case 'admin':
            return 'admin/dashboard.php';
        case 'director':
            return 'director/dashboard.php';
        case 'record_officer':
            return 'record_officer/dashboard.php';
        case 'teacher':
            return 'teacher/dashboard.php';
        case 'student':
            return 'student/dashboard.php';
        default:
            return 'index.php';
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
            line-height: 1.6;
            padding-top: 67px ;
        }
        
        .hero-section {
            background: linear-gradient(rgba(114, 152, 255, 0.8), rgba(0, 0, 0, 0.9)), url('/visionAcademy/assets/img/lo.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--primary-color);
        }
        
        .feature-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            border-left: 4px solid var(--primary-color);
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
        
        .timeline {
            position: relative;
            padding: 20px 0;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--primary-color);
            transform: translateX(-50%);
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 40px;
        }
        
        .timeline-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            width: 45%;
        }
        
        .timeline-item:nth-child(odd) .timeline-content {
            left: 0;
        }
        
        .timeline-item:nth-child(even) .timeline-content {
            left: 55%;
        }
        
        .timeline-content::after {
            content: '';
            position: absolute;
            top: 20px;
            width: 20px;
            height: 20px;
            background: var(--primary-color);
            border-radius: 50%;
        }
        
        .timeline-item:nth-child(odd) .timeline-content::after {
            right: -30px;
        }
        
        .timeline-item:nth-child(even) .timeline-content::after {
            left: -30px;
        }
        
        .team-card {
            transition: transform 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            text-align: center;
        }
        
        .team-card:hover {
            transform: translateY(-5px);
        }
        
        .team-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            border: 4px solid var(--primary-color);
        }
        
        .stat-card {
            text-align: center;
            padding: 30px 20px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1rem;
            color: var(--secondary-color);
        }
        
        .mission-vision-card {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            border-radius: 15px;
            padding: 40px;
            margin: 20px 0;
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
        
        @media (max-width: 768px) {
            .timeline::before {
                left: 20px;
            }
            
            .timeline-content {
                width: calc(100% - 60px);
                left: 60px !important;
            }
            
            .timeline-content::after {
                left: -40px !important;
                right: auto !important;
            }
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
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About</a>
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
                    <h1 class="display-4 fw-bold mb-3">About Vision Academy</h1>
                    <p class="lead mb-4">Excellence in Education Since 1995</p>
                    <p class="mb-0">Discover our rich history, mission, and the innovative technology that powers our educational community.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- School Overview Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                    <h2 class="section-title">Our Story</h2>
                    <p class="lead">Founded in 1995, Vision Academy has been at the forefront of quality education in the region for over two decades.</p>
                    <p>What began as a small community school with just 50 students has grown into a premier educational institution serving over <?php echo $stats['total_students']; ?> students annually. Our commitment to academic excellence, character development, and community engagement has made us a trusted name in education.</p>
                    <p>We believe in nurturing not just academic success but also developing well-rounded individuals who are prepared to make meaningful contributions to society.</p>
                </div>
                <div class="col-lg-6">
                    <img src="/visionAcademy/assets/img/about.jpg" 
                         alt="School Campus" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="mission-vision-card h-100">
                        <div class="text-center">
                            <i class="fas fa-bullseye fa-3x mb-3"></i>
                            <h3 class="h4">Our Mission</h3>
                        </div>
                        <p class="text-center mb-0">To provide a transformative educational experience that empowers students to achieve their full potential, fosters lifelong learning, and develops responsible global citizens through innovative teaching methods and a supportive community environment.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mission-vision-card h-100">
                        <div class="text-center">
                            <i class="fas fa-eye fa-3x mb-3"></i>
                            <h3 class="h4">Our Vision</h3>
                        </div>
                        <p class="text-center mb-0">To be recognized as a leading educational institution that sets the standard for academic excellence, technological innovation, and holistic student development, creating generations of leaders who will positively impact their communities and the world.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">By The Numbers</h2>
            <div class="row">
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['total_students']; ?>+</div>
                        <div class="stat-label">Students</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['total_teachers']; ?>+</div>
                        <div class="stat-label">Teachers</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['total_classes']; ?>+</div>
                        <div class="stat-label">Classes</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['success_rate']; ?>%</div>
                        <div class="stat-label">Success Rate</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SIMS Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title">About Our School  Management System</h2>
            <p class="lead text-center mb-5">Our custom-built SMS platform revolutionizes how we manage educational processes and communication.</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body p-4">
                            <div class="feature-icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            <h4 class="card-title">Role-Based Access</h4>
                            <p class="card-text">Customized dashboards for administrators, teachers, students, and parents with relevant tools and information.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body p-4">
                            <div class="feature-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h4 class="card-title">Academic Management</h4>
                            <p class="card-text">Comprehensive tools for class management, grade tracking, attendance, and academic reporting.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body p-4">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4 class="card-title">Performance Analytics</h4>
                            <p class="card-text">Advanced reporting and analytics to track student progress and identify areas for improvement.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body p-4">
                            <div class="feature-icon">
                                <i class="fas fa-bullhorn"></i>
                            </div>
                            <h4 class="card-title">Communication Hub</h4>
                            <p class="card-text">Integrated messaging and announcement system to keep everyone informed and connected.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body p-4">
                            <div class="feature-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h4 class="card-title">Mobile Friendly</h4>
                            <p class="card-text">Responsive design that works seamlessly across all devices - desktop, tablet, and mobile.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body p-4">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h4 class="card-title">Secure & Reliable</h4>
                            <p class="card-text">Enterprise-grade security with regular backups to protect sensitive student information.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    

    <!-- Call to Action Section -->
    <section class="py-5 text-center">
        <div class="container">
            <h2 class="fw-bold mb-3">Join Our Educational Community</h2>
            <p class="lead mb-4">Experience the difference that quality education and innovative technology can make.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <?php if ($isLoggedIn): ?>
                    <a href="<?php echo getDashboardURL($_SESSION['user_role']); ?>" class="btn btn-primary btn-lg px-4">Go to Dashboard</a>
                <?php else: ?>
                    <a href="auth/login.php" class="btn btn-primary btn-lg px-4">Login to Portal</a>
                <?php endif; ?>
                <a href="contact.php" class="btn btn-outline-primary btn-lg px-4">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Vision Academy</h5>
                    <p>Excellence in Education Since 1995</p>
                    <p> Hossana City, Ethiopia</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>Phone: +251911234567</p>
                    <p>Email: info@visionacademy.edu.et</p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Vision Academy. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>