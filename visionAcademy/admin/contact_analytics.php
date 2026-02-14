<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_ADMIN);

// Set page title
$pageTitle = "Contact Analytics";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get analytics data
$analytics = [];
try {
    // Monthly message counts
    $stmt = $pdo->query("
        SELECT 
            DATE_FORMAT(created_at, '%Y-%m') as month,
            COUNT(*) as total,
            COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending,
            COUNT(CASE WHEN status = 'replied' THEN 1 END) as replied,
            COUNT(CASE WHEN status = 'resolved' THEN 1 END) as resolved
        FROM contact_messages 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY month DESC
    ");
    $analytics['monthly'] = $stmt->fetchAll();

    // Message sources
    $stmt = $pdo->query("
        SELECT 
            CASE WHEN user_id IS NULL THEN 'Guest' ELSE 'Registered User' END as source,
            COUNT(*) as count
        FROM contact_messages 
        GROUP BY source
    ");
    $analytics['sources'] = $stmt->fetchAll();

    // Common subjects
    $stmt = $pdo->query("
        SELECT subject, COUNT(*) as count 
        FROM contact_messages 
        GROUP BY subject 
        ORDER BY count DESC 
        LIMIT 10
    ");
    $analytics['subjects'] = $stmt->fetchAll();

    // Response time analysis
    $stmt = $pdo->query("
        SELECT 
            AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_response_hours,
            MAX(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as max_response_hours,
            MIN(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as min_response_hours
        FROM contact_messages 
        WHERE status IN ('replied', 'resolved')
    ");
    $analytics['response_times'] = $stmt->fetch();

} catch (PDOException $e) {
    error_log("Error fetching contact analytics: " . $e->getMessage());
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
    
    <style>
        .analytics-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            color: white;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h2 class="h3 mb-4">Contact Messages Analytics</h2>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card bg-primary">
                    <div class="h4"><?php echo $analytics['response_times']['avg_response_hours'] ?? 'N/A'; ?>h</div>
                    <small>Avg Response Time</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-info">
                    <div class="h4"><?php echo $analytics['sources'][0]['count'] ?? 0; ?></div>
                    <small>Guest Messages</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-success">
                    <div class="h4"><?php echo $analytics['sources'][1]['count'] ?? 0; ?></div>
                    <small>User Messages</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-warning">
                    <div class="h4"><?php echo count($analytics['subjects']); ?></div>
                    <small>Unique Subjects</small>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card analytics-card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Monthly Message Trends</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="card analytics-card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Message Sources</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="sourcesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card analytics-card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Common Subjects</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Count</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($analytics['subjects'] as $subject): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($subject['subject']); ?></td>
                                            <td><?php echo $subject['count']; ?></td>
                                            <td>
                                                <?php 
                                                $total = array_sum(array_column($analytics['subjects'], 'count'));
                                                $percentage = $total > 0 ? round(($subject['count'] / $total) * 100, 1) : 0;
                                                echo $percentage . '%';
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Monthly Trends Chart
            const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
            const monthlyChart = new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode(array_column(array_reverse($analytics['monthly']), 'month')); ?>,
                    datasets: [
                        {
                            label: 'Total Messages',
                            data: <?php echo json_encode(array_column(array_reverse($analytics['monthly']), 'total')); ?>,
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            fill: true
                        },
                        {
                            label: 'Pending',
                            data: <?php echo json_encode(array_column(array_reverse($analytics['monthly']), 'pending')); ?>,
                            borderColor: '#ffc107',
                            backgroundColor: 'rgba(255, 193, 7, 0.1)',
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Sources Chart
            const sourcesCtx = document.getElementById('sourcesChart').getContext('2d');
            const sourcesChart = new Chart(sourcesCtx, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode(array_column($analytics['sources'], 'source')); ?>,
                    datasets: [{
                        data: <?php echo json_encode(array_column($analytics['sources'], 'count')); ?>,
                        backgroundColor: ['#0dcaf0', '#198754']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
    </script>
</body>
</html>