<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

$pageTitle = "My Application";
$database = new Database();
$pdo = $database->getConnection();

$application = null;
$message = '';
$messageType = '';

try {
    $stmt = $pdo->prepare("
        SELECT ra.*, 
               current_class.class_name as current_class,
               requested_class.class_name as requested_class,
               sec.section_name as current_section,
               req_sec.section_name as requested_section,
               officer.first_name as officer_first_name, 
               officer.last_name as officer_last_name
        FROM registration_applications ra
        JOIN students s ON ra.student_id = s.id
        LEFT JOIN classes current_class ON s.class_id = current_class.id
        LEFT JOIN classes requested_class ON ra.requested_class_id = requested_class.id
        LEFT JOIN sections sec ON s.section_id = sec.id
        LEFT JOIN sections req_sec ON ra.section_id = req_sec.id
        LEFT JOIN users officer ON ra.officer_id = officer.id
        WHERE s.user_id = ?
        ORDER BY ra.created_at DESC
        LIMIT 1
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $application = $stmt->fetch();
    
} catch (PDOException $e) {
    error_log("Error fetching application: " . $e->getMessage());
    $message = "Error loading application.";
    $messageType = "danger";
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
            --warning-color: #ffc107;
            --info-color: #0dcaf0;
        }
        
        .app-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .app-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
        }
        
        .section-header {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-color);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .info-item {
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 6px;
        }
        
        .info-label {
            font-size: 0.85rem;
            color: #666;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1rem;
            color: #333;
            font-weight: 500;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-under-review { background-color: #cfe2ff; color: #084298; }
        .status-approved { background-color: #d4edda; color: #155724; }
        .status-rejected { background-color: #f8d7da; color: #721c24; }
        
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -36px;
            top: 0;
            width: 12px;
            height: 12px;
            background: var(--primary-color);
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 0 0 2px var(--primary-color);
        }
        
        .no-application {
            text-align: center;
            padding: 40px 20px;
        }
        
        .no-application i {
            font-size: 3rem;
            color: #dee2e6;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container-fluid py-4">
        <div class="app-header">
            <h2><i class="fas fa-graduation-cap me-2"></i>My Application</h2>
            <p class="mb-0">View your class promotion application status</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($application): ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="app-card">
                        <h3 class="section-header"><i class="fas fa-info-circle me-2"></i>Application Status</h3>
                        
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Status</div>
                                <div>
                                    <span class="status-badge status-<?php echo str_replace('_', '-', $application['status']); ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $application['status'])); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Submitted Date</div>
                                <div class="info-value"><?php echo date('M j, Y g:i A', strtotime($application['created_at'])); ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="app-card">
                        <h3 class="section-header"><i class="fas fa-book me-2"></i>Current & Requested Class</h3>
                        
                        <div class="info-grid">
                            <div class="info-item" style="background: #e7f3ff;">
                                <div class="info-label">Current Class</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['current_class'] ?? 'Not Assigned'); ?></div>
                            </div>
                            <div class="info-item" style="background: #d4edda;">
                                <div class="info-label">Requested Class</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['requested_class'] ?? 'Not Specified'); ?></div>
                            </div>
                        </div>

                        <?php if ($application['current_section'] || $application['requested_section']): ?>
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Current Section</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['current_section'] ?? 'None'); ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Requested Section</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['requested_section'] ?? 'None'); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="app-card">
                        <h3 class="section-header"><i class="fas fa-comment me-2"></i>Application Details</h3>
                        
                        <div class="info-item">
                            <div class="info-label">Reason for Promotion</div>
                            <div class="info-value"><?php echo nl2br(htmlspecialchars($application['reason_for_application'])); ?></div>
                        </div>

                        <?php if (!empty($application['officer_comments'])): ?>
                        <div class="info-item mt-3">
                            <div class="info-label">Officer Comments</div>
                            <div class="info-value"><?php echo nl2br(htmlspecialchars($application['officer_comments'])); ?></div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($application['officer_first_name']): ?>
                    <div class="app-card">
                        <h3 class="section-header"><i class="fas fa-user-check me-2"></i>Review Officer</h3>
                        
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Reviewed By</div>
                                <div class="info-value">
                                    <?php echo htmlspecialchars($application['officer_first_name'] . ' ' . $application['officer_last_name']); ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Review Date</div>
                                <div class="info-value">
                                    <?php echo $application['reviewed_at'] ? date('M j, Y g:i A', strtotime($application['reviewed_at'])) : 'Pending'; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="col-lg-4">
                    <div class="app-card">
                        <h3 class="section-header"><i class="fas fa-tasks me-2"></i>Quick Info</h3>
                        
                        <div class="info-item mb-3">
                            <div class="info-label">Application ID</div>
                            <div class="info-value">#<?php echo str_pad($application['id'], 5, '0', STR_PAD_LEFT); ?></div>
                        </div>
                        
                        <?php if ($application['status'] === 'approved'): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Congratulations!</strong> Your application has been approved. You have been promoted to the new class.
                            </div>
                        <?php elseif ($application['status'] === 'rejected'): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-times-circle me-2"></i>
                                <strong>Application Rejected</strong> Your promotion request has been denied. You can submit a new application if needed.
                            </div>
                        <?php elseif ($application['status'] === 'under_review'): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-hourglass-half me-2"></i>
                                <strong>Under Review</strong> Your application is being reviewed by the record officer. Please wait for a decision.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-clock me-2"></i>
                                <strong>Pending Review</strong> Your application has been submitted and is waiting for review.
                            </div>
                        <?php endif; ?>
                        
                        <a href="dashboard.php" class="btn btn-primary w-100 mt-3">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="app-card">
                <div class="no-application">
                    <i class="fas fa-inbox"></i>
                    <h4>No Application Found</h4>
                    <p class="text-muted mb-3">You haven't submitted any promotion application yet.</p>
                    <a href="apply_registration.php" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Submit Application
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
