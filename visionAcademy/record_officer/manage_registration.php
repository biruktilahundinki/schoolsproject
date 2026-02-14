<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_RECORD_OFFICER);

$pageTitle = "Manage Registration";
$database = new Database();
$pdo = $database->getConnection();

$message = '';
$messageType = '';
$registrationStatus = null;

// Fetch current registration status
try {
    $stmt = $pdo->query("SELECT * FROM registration_settings LIMIT 1");
    $registrationStatus = $stmt->fetch();
    
    if (!$registrationStatus) {
        // Initialize default settings if not exists
        $stmt = $pdo->prepare("
            INSERT INTO registration_settings (is_open, updated_by, updated_at)
            VALUES (0, ?, NOW())
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $registrationStatus = ['is_open' => 0, 'updated_at' => date('Y-m-d H:i:s')];
    }
} catch (PDOException $e) {
    error_log("Error fetching registration status: " . $e->getMessage());
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'toggle_registration') {
            $newStatus = $_POST['status'] === 'open' ? 1 : 0;
            
            $stmt = $pdo->prepare("
                UPDATE registration_settings 
                SET is_open = ?, updated_by = ?, updated_at = NOW()
                WHERE id = 1
            ");
            $stmt->execute([$newStatus, $_SESSION['user_id']]);
            
            $message = $newStatus ? "Registration opened successfully!" : "Registration closed successfully!";
            $messageType = "success";
            
            // Refresh status
            $stmt = $pdo->query("SELECT * FROM registration_settings LIMIT 1");
            $registrationStatus = $stmt->fetch();
        }
    } catch (PDOException $e) {
        error_log("Error updating registration: " . $e->getMessage());
        $message = "Error updating registration status.";
        $messageType = "danger";
    }
}

// Get application statistics
$stats = [
    'total' => 0,
    'pending' => 0,
    'under_review' => 0,
    'approved' => 0,
    'rejected' => 0
];

try {
    $stmt = $pdo->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'under_review' THEN 1 ELSE 0 END) as under_review,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
        FROM registration_applications
    ");
    $statsData = $stmt->fetch();
    $stats = [
        'total' => $statsData['total'] ?? 0,
        'pending' => $statsData['pending'] ?? 0,
        'under_review' => $statsData['under_review'] ?? 0,
        'approved' => $statsData['approved'] ?? 0,
        'rejected' => $statsData['rejected'] ?? 0
    ];
} catch (PDOException $e) {
    error_log("Error fetching stats: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' | ' . APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0d6efd;
            --success-color: #198754;
            --danger-color: #dc3545;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .status-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
        }
        
        .status-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .toggle-switch {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }
        
        .status-open {
            background-color: var(--success-color);
        }
        
        .status-closed {
            background-color: var(--danger-color);
        }
        
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .stat-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container-fluid py-4">
        <div class="page-header">
            <h2><i class="fas fa-cogs me-2"></i>Registration Management</h2>
            <p class="mb-0">Manage student registration and promotion applications</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-6">
                <div class="status-card">
                    <h3 style="color: #0d6efd; margin-bottom: 20px;">
                        <i class="fas fa-power-off me-2"></i>Registration Control
                    </h3>
                    
                    <div class="status-toggle">
                        <div class="toggle-switch">
                            <span class="status-indicator <?php echo $registrationStatus && $registrationStatus['is_open'] ? 'status-open' : 'status-closed'; ?>"></span>
                            <strong>
                                Current Status: 
                                <span class="<?php echo $registrationStatus && $registrationStatus['is_open'] ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $registrationStatus && $registrationStatus['is_open'] ? 'OPEN' : 'CLOSED'; ?>
                                </span>
                            </strong>
                        </div>
                    </div>

                    <form method="POST" style="margin-top: 15px;">
                        <?php if ($registrationStatus && $registrationStatus['is_open']): ?>
                            <button type="submit" name="action" value="toggle_registration" class="btn btn-danger w-100">
                                <i class="fas fa-lock me-2"></i>Close Registration
                            </button>
                            <input type="hidden" name="status" value="closed">
                        <?php else: ?>
                            <button type="submit" name="action" value="toggle_registration" class="btn btn-success w-100">
                                <i class="fas fa-unlock me-2"></i>Open Registration
                            </button>
                            <input type="hidden" name="status" value="open">
                        <?php endif; ?>
                    </form>

                    <?php if ($registrationStatus && $registrationStatus['updated_at']): ?>
                    <div style="margin-top: 15px; padding: 10px; background: #f0f0f0; border-radius: 6px; font-size: 0.9rem;">
                        <i class="fas fa-clock me-2"></i>
                        Last updated: <?php echo date('M j, Y g:i A', strtotime($registrationStatus['updated_at'])); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="status-card">
                    <h3 style="color: #0d6efd; margin-bottom: 20px;">
                        <i class="fas fa-chart-bar me-2"></i>Application Statistics
                    </h3>
                    
                    <div class="stat-grid">
                        <div class="stat-box">
                            <div class="stat-number"><?php echo $stats['total']; ?></div>
                            <div class="stat-label">Total Applications</div>
                        </div>
                        <div class="stat-box" style="border-left: 4px solid #ffc107;">
                            <div class="stat-number"><?php echo $stats['pending']; ?></div>
                            <div class="stat-label">Pending</div>
                        </div>
                        <div class="stat-box" style="border-left: 4px solid #0dcaf0;">
                            <div class="stat-number"><?php echo $stats['under_review']; ?></div>
                            <div class="stat-label">Under Review</div>
                        </div>
                        <div class="stat-box" style="border-left: 4px solid var(--success-color);">
                            <div class="stat-number"><?php echo $stats['approved']; ?></div>
                            <div class="stat-label">Approved</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="status-card">
                    <h3 style="color: #0d6efd; margin-bottom: 20px;">
                        <i class="fas fa-list me-2"></i>Quick Actions
                    </h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
                        <a href="manage_applications.php" class="btn btn-outline-primary">
                            <i class="fas fa-folder-open me-2"></i>View All Applications
                        </a>
                        <a href="manage_applications.php?filter=pending" class="btn btn-outline-warning">
                            <i class="fas fa-clock me-2"></i>Pending Applications
                        </a>
                        <a href="manage_applications.php?filter=approved" class="btn btn-outline-success">
                            <i class="fas fa-check-circle me-2"></i>Approved Applications
                        </a>
                        <a href="../dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
