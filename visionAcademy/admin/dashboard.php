<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_ADMIN);

// Set page title
$pageTitle = "Admin Dashboard";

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
    
    // Total users
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $stats['total_users'] = $stmt->fetch()['total'];
    
    // Recent logins (last 7 days)
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE last_login >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $stats['recent_logins'] = $stmt->fetch()['total'];
    
    // Pending announcements
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM announcements WHERE start_date > CURDATE()");
    $stats['pending_announcements'] = $stmt->fetch()['total'];
    
} catch (PDOException $e) {
    error_log("Error fetching statistics: " . $e->getMessage());
}

// Get recent activities
$recentActivities = [];
try {
    $stmt = $pdo->prepare("
        SELECT al.*, u.first_name, u.last_name 
        FROM audit_logs al 
        JOIN users u ON al.user_id = u.id 
        ORDER BY al.created_at DESC 
        LIMIT 10
    ");
    $stmt->execute();
    $recentActivities = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching recent activities: " . $e->getMessage());
}

// Get user distribution by role
$userDistribution = [];
try {
    $stmt = $pdo->query("
        SELECT role, COUNT(*) as count 
        FROM users 
        WHERE status = 'active' 
        GROUP BY role
    ");
    $userDistribution = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching user distribution: " . $e->getMessage());
}

// Get recent registered users
$recentUsers = [];
try {
    $stmt = $pdo->query("
        SELECT u.*, 
               s.student_id, 
               t.teacher_id 
        FROM users u 
        LEFT JOIN students s ON u.id = s.user_id 
        LEFT JOIN teachers t ON u.id = t.user_id 
        ORDER BY u.created_at DESC 
        LIMIT 5
    ");
    $recentUsers = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching recent users: " . $e->getMessage());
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
            color: white;
            text-decoration: none;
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
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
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
                <h2 class="h3 mb-4">Admin Dashboard</h2>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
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
            
            <div class="col-xl-3 col-md-6 mb-4">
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
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card border-0 bg-warning text-dark">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-school"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_classes'] ?? 0; ?></div>
                        <div class="stat-label">Total Classes</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card border-0 bg-info text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_users'] ?? 0; ?></div>
                        <div class="stat-label">Total Users</div>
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
                                <h5 class="card-title mb-0">User Distribution</h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="userDistributionChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card dashboard-card h-100">
                            <div class="card-header bg-white">
                                <h5 class="card-title mb-0">System Statistics</h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="systemStatsChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activities -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Recent Activities</h5>
                        <a href="../admin/audit_logs.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentActivities)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recentActivities as $activity): ?>
                                    <div class="activity-item">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong><?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']); ?></strong>
                                                <?php echo htmlspecialchars($activity['action']); ?>
                                                <?php if (!empty($activity['table_name'])): ?>
                                                    in <strong><?php echo htmlspecialchars($activity['table_name']); ?></strong>
                                                <?php endif; ?>
                                            </div>
                                            <small class="text-muted">
                                                <?php echo date('M j, g:i A', strtotime($activity['created_at'])); ?>
                                            </small>
                                        </div>
                                        <?php if (!empty($activity['ip_address'])): ?>
                                            <small class="text-muted">IP: <?php echo htmlspecialchars($activity['ip_address']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No recent activities found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Quick Actions and Recent Users -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body quick-action-card">
                        <a href="../admin/manage_users.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <div>Manage Users</div>
                        </a>
                        
                        <a href="../admin/manage_contact_messages.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-message"></i>
                            </div>
                            <div>Manage Contact</div>
                        </a>
                          <a href="../admin/manage_parents.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>Manage Parent</div>
                        </a>
                        
                        <a href="../admin/audit_logs.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div>Audit logs</div>
                        </a>
                   
                        <a href="../admin/backup_restore.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <div>Backup & Restore</div>
                        </a>
                        
                        <!--<a href="../director/manage_announcements.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-bullhorn"></i>
                            </div>
                            <div>Manage Announcements</div>

                            
                        <a href="../admin/system_settings.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-cog"></i>
                            </div>
                            <div>System Settings</div>
                        </a>
                        
                        </a>-->
                    </div>
                </div>
                
                <!-- Recent Users -->
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Recently Registered Users</h5>
                        <a href="../admin/manage_users.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentUsers)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recentUsers as $user): ?>
                                    <div class="activity-item">
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo !empty($user['profile_picture']) ? '../' . PROFILE_PIC_PATH . $user['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                                 alt="User" class="user-avatar me-3">
                                            <div class="flex-grow-1">
                                                <div class="fw-bold"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></div>
                                                <div class="text-muted"><?php echo htmlspecialchars($user['role']); ?></div>
                                            </div>
                                            <div class="text-end">
                                                <small class="text-muted"><?php echo date('M j', strtotime($user['created_at'])); ?></small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No recent users found.</p>
                        <?php endif; ?>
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
            // User Distribution Chart
            const userDistributionCtx = document.getElementById('userDistributionChart').getContext('2d');
            const userDistributionChart = new Chart(userDistributionCtx, {
                type: 'doughnut',
                data: {
                    labels: [
                        <?php 
                        if (!empty($userDistribution)) {
                            foreach ($userDistribution as $dist) {
                                echo "'" . ucfirst(str_replace('_', ' ', $dist['role'])) . "',";
                            }
                        }
                        ?>
                    ],
                    datasets: [{
                        data: [
                            <?php 
                            if (!empty($userDistribution)) {
                                foreach ($userDistribution as $dist) {
                                    echo $dist['count'] . ",";
                                }
                            }
                            ?>
                        ],
                        backgroundColor: [
                            '#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0', '#6f42c1'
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
            
            // System Statistics Chart
            const systemStatsCtx = document.getElementById('systemStatsChart').getContext('2d');
            const systemStatsChart = new Chart(systemStatsCtx, {
                type: 'bar',
                data: {
                    labels: ['Students', 'Teachers', 'Classes', 'Recent Logins', 'Pending Announcements'],
                    datasets: [{
                        label: 'Count',
                        data: [
                            <?php echo $stats['total_students'] ?? 0; ?>,
                            <?php echo $stats['total_teachers'] ?? 0; ?>,
                            <?php echo $stats['total_classes'] ?? 0; ?>,
                            <?php echo $stats['recent_logins'] ?? 0; ?>,
                            <?php echo $stats['pending_announcements'] ?? 0; ?>
                        ],
                        backgroundColor: [
                            '#0d6efd', '#198754', '#ffc107', '#0dcaf0', '#6f42c1'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>