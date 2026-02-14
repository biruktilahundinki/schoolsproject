<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has director role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_DIRECTOR);

// Set page title
$pageTitle = "Director Dashboard";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get statistics
$stats = [];
try {
    // Total students
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
    $stats['total_students'] = $stmt->fetch()['total'];
    
    // Total teachers
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM teachers");
    $stats['total_teachers'] = $stmt->fetch()['total'];
    
    // Total classes
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM classes");
    $stats['total_classes'] = $stmt->fetch()['total'];
    
    // Total active announcements
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM announcements WHERE start_date <= CURDATE() AND (end_date IS NULL OR end_date >= CURDATE())");
    $stats['active_announcements'] = $stmt->fetch()['total'];
    
    // Upcoming events (next 7 days)
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM events WHERE event_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)");
    $stats['upcoming_events'] = $stmt->fetch()['total'];
    
} catch (PDOException $e) {
    error_log("Error fetching statistics: " . $e->getMessage());
}

// Get recent announcements
$recentAnnouncements = [];
try {
    $stmt = $pdo->prepare("
        SELECT a.*, u.first_name, u.last_name 
        FROM announcements a 
        JOIN users u ON a.author_id = u.id 
        WHERE a.start_date <= CURDATE() AND (a.end_date IS NULL OR a.end_date >= CURDATE())
        ORDER BY a.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $recentAnnouncements = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching recent announcements: " . $e->getMessage());
}

// Get upcoming events
$upcomingEvents = [];
try {
    $stmt = $pdo->prepare("
        SELECT e.*, u.first_name, u.last_name 
        FROM events e 
        JOIN users u ON e.created_by = u.id 
        WHERE e.event_date >= CURDATE() 
        ORDER BY e.event_date ASC, e.event_time ASC 
        LIMIT 5
    ");
    $stmt->execute();
    $upcomingEvents = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching upcoming events: " . $e->getMessage());
}

// Get class distribution
$classDistribution = [];
try {
    $stmt = $pdo->query("
        SELECT c.class_name, c.class_numeric, COUNT(s.id) as student_count 
        FROM classes c 
        LEFT JOIN students s ON c.id = s.class_id 
        GROUP BY c.id 
        ORDER BY c.class_numeric
    ");
    $classDistribution = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching class distribution: " . $e->getMessage());
}

// Get gender distribution
$genderDistribution = [];
try {
    $stmt = $pdo->query("
        SELECT 
            CASE 
                WHEN gender = 'male' THEN 'Male'
                WHEN gender = 'female' THEN 'Female'
                ELSE gender
            END as gender, 
            COUNT(*) as count 
        FROM students 
        WHERE gender IS NOT NULL
        GROUP BY gender
        ORDER BY gender
    ");
    $genderDistribution = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching gender distribution: " . $e->getMessage());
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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom Styles -->
    <style>
       
        
        .dashboard-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .quick-action-card {
            padding: 20px;
            height: 100%;
        }
        
        .quick-action-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            background-color: #f8f9fa;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
        }
        
        .quick-action-item:hover {
            background-color: var(--primary-color);
            color: darkslategray;
            text-decoration: none;
        }
        
        .quick-action-icon {
            font-size: 1.2rem;
            width: 30px;
            color: darkslategray;
        }
        
        .quick-action-item:hover .quick-action-icon {
            color: darkslategray;
        }
        
        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }
        
        .announcement-priority {
            font-size: 0.75rem;
            padding: 0.25em 0.5em;
            border-radius: 4px;
        }
        
        .priority-important {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .priority-urgent {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .event-badge {
            font-size: 0.75rem;
            padding: 0.25em 0.5em;
            border-radius: 4px;
        }
        
        .event-holiday {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .event-exam {
            background-color: #d4edda;
            color: #155724;
        }
        
        .event-meeting {
            background-color: #e2e3e5;
            color: #383d41;
        }
        
        .event-activity {
            background-color: #cce5ff;
            color: #004085;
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
                <h2 class="h3 mb-4">Director Dashboard</h2>
                <p class="text-muted">Welcome, <?php echo $_SESSION['first_name'] . ' ' . $_SESSION['last_name']; ?>. Here's an overview of school activities and statistics.</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                <div class="card dashboard-card border-0 bg-primary text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_students'] ?? 0; ?></div>
                        <div class="stat-label">Total Students</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                <div class="card dashboard-card border-0 bg-success text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_teachers'] ?? 0; ?></div>
                        <div class="stat-label">Total Teachers</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                <div class="card dashboard-card border-0 bg-info text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-school"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_classes'] ?? 0; ?></div>
                        <div class="stat-label">Total Classes</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                <div class="card dashboard-card border-0 bg-warning text-dark">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['active_announcements'] ?? 0; ?></div>
                        <div class="stat-label">Active Announcements</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column - Charts and Activities -->
            <div class="col-lg-8 mb-4">
                <!-- Charts Row -->
                <div class="row mb-4">
                    <div class="col-md-6 mb-4">
                        <div class="card dashboard-card h-100">
                            <div class="card-header bg-white">
                                <h5 class="card-title mb-0">Student Distribution by Class</h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="classDistributionChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card dashboard-card h-100">
                            <div class="card-header bg-white">
                                <h5 class="card-title mb-0">Gender Distribution</h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="genderDistributionChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Announcements -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Active Announcements</h5>
                        <a href="manage_announcements.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentAnnouncements)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recentAnnouncements as $announcement): ?>
                                    <div class="activity-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($announcement['title']); ?></h6>
                                                <p class="mb-1 text-muted"><?php 
                                                    echo strlen($announcement['content']) > 100 
                                                    ? substr(htmlspecialchars($announcement['content']), 0, 100) . '...' 
                                                    : htmlspecialchars($announcement['content']); 
                                                ?></p>
                                                <small class="text-muted">
                                                    By <?php echo htmlspecialchars($announcement['first_name'] . ' ' . $announcement['last_name']); ?> • 
                                                    <?php echo date('M j, Y', strtotime($announcement['start_date'])); ?>
                                                    <?php if ($announcement['end_date']): ?>
                                                        to <?php echo date('M j, Y', strtotime($announcement['end_date'])); ?>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                            <?php if ($announcement['priority'] != 'normal'): ?>
                                            <span class="announcement-priority ms-2 priority-<?php echo $announcement['priority']; ?>">
                                                <?php echo ucfirst($announcement['priority']); ?>
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No active announcements found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Quick Actions and Upcoming Events -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body quick-action-card">
                        <a href="manage_announcements.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-bullhorn"></i>
                            </div>
                            <div>Manage Announcements</div>
                        </a>
                        
                        <a href="manage_calendar.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div>Academic Calendar</div>
                        </a>
                        
                        <a href="assign_sections.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>Assign Sections</div>
                        </a>
                        
                        <a href="add_schedule.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-user-clock"></i>
                            </div>
                            <div>Schedules</div>
                        </a>
                        
                        <a href="../reports/attendance_report.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <div>Attendance Reports</div>
                        </a>
                        
                      <!--  <a href="../reports/performance_analytics.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div>Performance Analytics</div>
                        </a>
                    </div>
                </div>  -->
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Chart.js Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Class Distribution Chart
            const classDistributionCtx = document.getElementById('classDistributionChart').getContext('2d');
            const classDistributionChart = new Chart(classDistributionCtx, {
                type: 'bar',
                data: {
                    labels: [
                        <?php 
                        if (!empty($classDistribution)) {
                            foreach ($classDistribution as $class) {
                                echo "'Grade " . $class['class_numeric'] . "',";
                            }
                        }
                        ?>
                    ],
                    datasets: [{
                        label: 'Number of Students',
                        data: [
                            <?php 
                            if (!empty($classDistribution)) {
                                foreach ($classDistribution as $class) {
                                    echo $class['student_count'] . ",";
                                }
                            }
                            ?>
                        ],
                        backgroundColor: '#0d6efd',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Number of Students'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Class Grade'
                            }
                        }
                    }
                }
            });
            
            // Gender Distribution Chart
            const genderDistributionCtx = document.getElementById('genderDistributionChart').getContext('2d');
            const genderDistributionChart = new Chart(genderDistributionCtx, {
                type: 'pie',
                data: {
                    labels: [
                        <?php 
                        if (!empty($genderDistribution)) {
                            foreach ($genderDistribution as $gender) {
                                echo "'" . $gender['gender'] . "',";
                            }
                        }
                        ?>
                    ],
                    datasets: [{
                        data: [
                            <?php 
                            if (!empty($genderDistribution)) {
                                foreach ($genderDistribution as $gender) {
                                    echo $gender['count'] . ",";
                                }
                            }
                            ?>
                        ],
                        backgroundColor: ['#0d6efd', '#dc3545', '#198754'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
