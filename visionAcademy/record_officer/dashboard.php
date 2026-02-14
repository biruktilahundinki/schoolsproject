<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has record officer role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_RECORD_OFFICER);

// Set page title
$pageTitle = "Record Officer Dashboard";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get dashboard statistics
$stats = [
    'total_students' => 0,
    'total_teachers' => 0,
    'total_classes' => 0,
    'pending_documents' => 0,
    'recent_registrations' => 0
];

$recentStudents = [];
$recentActivities = [];
$upcomingEvents = [];

try {
    // Get total students
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
    $stats['total_students'] = $stmt->fetch()['total'];
    
    // Get total teachers
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM teachers");
    $stats['total_teachers'] = $stmt->fetch()['total'];
    
    // Get total classes
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM classes");
    $stats['total_classes'] = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("
        SELECT COUNT(*) as total 
        FROM registration_applications 
        WHERE status = 'pending'
    ");
    $stats['pending_documents'] = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("
        SELECT COUNT(*) as total 
        FROM registration_applications 
        WHERE status = 'approved' 
        AND reviewed_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    ");
    $stats['recent_registrations'] = $stmt->fetch()['total'];
    
    // Get recent students (last 5)
    $stmt = $pdo->query("
        SELECT s.*, u.first_name, u.last_name, c.class_name, sec.section_name
        FROM students s
        JOIN users u ON s.user_id = u.id
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN sections sec ON s.section_id = sec.id
        ORDER BY s.enrollment_date DESC 
        LIMIT 5
    ");
    $recentStudents = $stmt->fetchAll();
    
    // Get recent activities
    $stmt = $pdo->prepare("
        SELECT al.*, u.first_name, u.last_name 
        FROM audit_logs al 
        JOIN users u ON al.user_id = u.id 
        WHERE al.table_name IN ('students', 'teachers', 'users')
        ORDER BY al.created_at DESC 
        LIMIT 8
    ");
    $stmt->execute();
    $recentActivities = $stmt->fetchAll();
    
    // Get upcoming events (next 7 days)
    $stmt = $pdo->prepare("
        SELECT * FROM events 
        WHERE event_date >= CURDATE() 
        AND event_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        ORDER BY event_date, event_time 
        LIMIT 5
    ");
    $stmt->execute();
    $upcomingEvents = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Error fetching dashboard data: " . $e->getMessage());
    $_SESSION['message'] = "Error loading dashboard. Please try again later.";
    $_SESSION['message_type'] = "danger";
}

// Event type colors
$eventTypeColors = [
    'holiday' => 'danger',
    'exam' => 'warning',
    'meeting' => 'info',
    'activity' => 'success',
    'other' => 'secondary'
];

// Event type icons
$eventTypeIcons = [
    'holiday' => 'fas fa-calendar-day',
    'exam' => 'fas fa-file-alt',
    'meeting' => 'fas fa-users',
    'activity' => 'fas fa-running',
    'other' => 'fas fa-calendar'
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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
        
        .dashboard-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
            color: white;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }
        
        .stat-number {
            font-size: 2.2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .stat-link {
            color: inherit;
            text-decoration: none;
        }
        
        .stat-link:hover {
            color: inherit;
            opacity: 0.8;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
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
            color: white;
            text-decoration: none;
            transform: translateX(5px);
        }
        
        .quick-action-icon {
            font-size: 1.2rem;
            width: 30px;
            color: var(--primary-color);
        }
        
        .quick-action-item:hover .quick-action-icon {
            color: white;
        }
        
        .activity-item {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            transition: background-color 0.3s;
        }
        
        .activity-item:hover {
            background-color: #f8f9fa;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .student-card {
            padding: 12px 15px;
            border-left: 3px solid var(--primary-color);
            margin-bottom: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .student-card:hover {
            background-color: #e9ecef;
            transform: translateX(3px);
        }
        
        .event-card {
            background: white;
            border-left: 4px solid var(--primary-color);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }
        
        .event-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }
        
        .badge-notification {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.7rem;
            padding: 0.25em 0.5em;
        }
        
        .empty-state {
            text-align: center;
            padding: 30px 20px;
            color: var(--secondary-color);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        @media (max-width: 768px) {
            .stat-number {
                font-size: 1.8rem;
            }
            
            .stat-icon {
                font-size: 2rem;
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
                <h2 class="h3 mb-4">Record Officer Dashboard</h2>
            </div>
        </div>

        <!-- Profile Header -->
        <div class="row">
            <div class="col-12">
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3>Welcome back, <?php echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?>!</h3>
                            <p class="mb-0">
                                Record Officer • 
                                <?php echo $stats['total_students']; ?> Students • 
                                <?php echo $stats['total_teachers']; ?> Teachers
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <i class="fas fa-user-tie" style="font-size: 4rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <!-- Removed links from all cards -->
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card dashboard-card border-0 bg-primary">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_students']; ?></div>
                        <div class="stat-label">Total Students</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card dashboard-card border-0 bg-warning text-dark">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['pending_documents']; ?></div>
                        <div class="stat-label">Pending Documents</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card dashboard-card border-0 bg-info text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['recent_registrations']; ?></div>
                        <div class="stat-label">Recent Registrations</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card dashboard-card border-0 bg-success text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_teachers']; ?></div>
                        <div class="stat-label">Teachers</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card dashboard-card border-0 bg-secondary text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-school"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_classes']; ?></div>
                        <div class="stat-label">Classes</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6 mb-4">
                <div class="card dashboard-card border-0 bg-danger text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-number"><?php echo count($upcomingEvents); ?></div>
                        <div class="stat-label">Upcoming Events</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column - Quick Actions and Recent Students -->
            <div class="col-lg-4 mb-4">
                <!-- Quick Actions -->
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                        <span class="badge bg-primary"><?php echo $stats['pending_documents']; ?> pending</span>
                    </div>
                    <div class="card-body">
                        <a href="../record_officer/manage_students.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div>Manage Students</div>
                        </a>
                        
                        <a href="../record_officer/add_student.php?action=create" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div>Add New Student</div>
                        </a>
                        
                        <a href="../record_officer/generate_report_cards.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div>Generate Report Cards</div>
                        </a>
                        
                        <a href="../record_officer/generate_transcripts.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-scroll"></i>
                            </div>
                            <div>Generate Transcripts</div>
                        </a>

                        <a href="../record_officer/manage_parents.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>Manage Parents</div>
                        </a>
                         <a href="../record_officer/manage_t.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>Manage Teachers</div>
                        </a>
                        
                        <a href="../record_officer/manage_applications.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>Manage Applications</div>
                        </a>
                        
                        <a href="../reports/attendance_report.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div>Attendance Reports</div>
                        </a>
                    </div>
                </div>
                 <!-- Document Status Chart -->
                <div class="card dashboard-card mt-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Document Status Overview</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="documentStatusChart"></canvas>
                        </div>
                    </div>
                </div>
                <!-- Recent Students -->
               
            </div>
            
            <!-- Middle Column - Recent Activities -->
            <div class="col-lg-4 mb-4">
                <!-- Recent Activities -->
                 <div class="card dashboard-card mt-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Recently Registered Students</h5>
                        <a href="../record_officer/manage_students.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentStudents)): ?>
                            <?php foreach ($recentStudents as $student): ?>
                                <div class="student-card">
                                    <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                    <div class="small text-muted">
                                        ID: <?php echo htmlspecialchars($student['id']); ?> • 
                                        <?php if (!empty($student['class_name'])): ?>
                                            <?php echo htmlspecialchars($student['class_name']); ?>
                                            <?php if (!empty($student['section_name'])): ?>
                                                - <?php echo htmlspecialchars($student['section_name']); ?>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-warning">Not assigned</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="small text-muted">
                                        Enrolled: <?php echo date('M j, Y', strtotime($student['enrollment_date'])); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-user-graduate"></i>
                                <p>No recent students</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
               
            </div>
            
            <!-- Right Column - Upcoming Events -->
            <div class="col-lg-4">
                <!-- Upcoming Events -->
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Upcoming Events</h5>
                        <a href="../director/manage_calendar.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($upcomingEvents)): ?>
                            <?php foreach ($upcomingEvents as $event): ?>
                                <?php
                                $eventColor = $eventTypeColors[$event['event_type']] ?? 'secondary';
                                $eventIcon = $eventTypeIcons[$event['event_type']] ?? 'fas fa-calendar';
                                $eventDate = date('M j', strtotime($event['event_date']));
                                ?>
                                <div class="event-card" style="border-left-color: var(--<?php echo $eventColor; ?>-color)">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-<?php echo $eventColor; ?>">
                                            <i class="<?php echo $eventIcon; ?> me-1"></i>
                                            <?php echo ucfirst($event['event_type']); ?>
                                        </span>
                                        <span class="text-muted">
                                            <?php echo $eventDate; ?>
                                            <?php if (!empty($event['event_time'])): ?>
                                                <?php echo date('g:i a', strtotime($event['event_time'])); ?>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <h6 class="mb-1"><?php echo htmlspecialchars($event['title']); ?></h6>
                                    <?php if (!empty($event['description'])): ?>
                                        <p class="small text-muted mb-0"><?php echo htmlspecialchars(substr($event['description'], 0, 80)); ?>...</p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-calendar-plus"></i>
                                <p>No upcoming events</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Student Distribution Chart -->
                <div class="card dashboard-card mt-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Student Distribution by Class</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="studentDistributionChart"></canvas>
                        </div>
                    </div>
                </div>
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
            // Document Status Chart
            const documentStatusCtx = document.getElementById('documentStatusChart').getContext('2d');
            const documentStatusChart = new Chart(documentStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Complete Profiles', 'Pending Documents'],
                    datasets: [{
                        data: [
                            <?php echo $stats['total_students'] - $stats['pending_documents']; ?>,
                            <?php echo $stats['pending_documents']; ?>
                        ],
                        backgroundColor: [
                            '#198754', '#ffc107'
                        ],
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
            
            // Student Distribution Chart (sample data - would need actual class distribution data)
            const studentDistributionCtx = document.getElementById('studentDistributionChart').getContext('2d');
            const studentDistributionChart = new Chart(studentDistributionCtx, {
                type: 'bar',
                data: {
                    labels: ['Grade 9', 'Grade 10', 'Grade 11', 'Grade 12'],
                    datasets: [{
                        label: 'Number of Students',
                        data: [120, 115, 95, 88],
                        backgroundColor: [
                            '#0d6efd', '#198754', '#ffc107', '#dc3545'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 20
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
            
            // Add animation to stat cards
            document.querySelectorAll('.stat-card').forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // Initialize cards with hidden state
            document.querySelectorAll('.stat-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease';
            });
        });
    </script>
</body>
</html>
