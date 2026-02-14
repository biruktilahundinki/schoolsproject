<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_RECORD_OFFICER);

$pageTitle = "View Application";
$database = new Database();
$pdo = $database->getConnection();

$applicationId = (int)($_GET['id'] ?? 0);
if ($applicationId === 0) {
    header("Location: manage_applications.php");
    exit;
}

$application = null;
$message = '';
$messageType = '';
$error = null;
$availableClasses = [];
$availableSections = [];

try {
    $stmt = $pdo->query("SELECT id, class_name FROM classes ORDER BY class_name");
    $availableClasses = $stmt->fetchAll();
    
    $stmt = $pdo->query("SELECT id, section_name FROM sections ORDER BY section_name");
    $availableSections = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes/sections: " . $e->getMessage());
}

try {
    $stmt = $pdo->prepare("
        SELECT ra.*, u.first_name, u.last_name, u.email, s.id as student_id, s.class_id, s.section_id,
               officer.first_name as officer_first_name, officer.last_name as officer_last_name,
               current_class.class_name as current_class,
               requested_class.class_name as requested_class,
               sec.section_name as current_section,
               ra.payment_photo, ra.payment_uploaded_at
        FROM registration_applications ra
        JOIN students s ON ra.student_id = s.id
        JOIN users u ON ra.user_id = u.id
        LEFT JOIN users officer ON ra.officer_id = officer.id
        LEFT JOIN classes current_class ON s.class_id = current_class.id
        LEFT JOIN classes requested_class ON ra.requested_class_id = requested_class.id
        LEFT JOIN sections sec ON s.section_id = sec.id
        WHERE ra.id = ?
    ");
    $stmt->execute([$applicationId]);
    $application = $stmt->fetch();
    
    if (!$application) {
        header("Location: manage_applications.php");
        exit;
    }
    
    $stmt = $pdo->prepare("
        SELECT g.*, sub.subject_name, sub.subject_code
        FROM grades g
        JOIN subjects sub ON g.subject_id = sub.id
        WHERE g.student_id = ? AND g.academic_year = YEAR(CURDATE())
        ORDER BY sub.subject_name
    ");
    $stmt->execute([$application['student_id']]);
    $studentGrades = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error fetching application: " . $e->getMessage());
    $error = $e->getMessage();
    $message = "Error loading application.";
    $messageType = "danger";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'update') {
            $stmt = $pdo->prepare("
                UPDATE registration_applications 
                SET full_name = ?, email = ?, phone = ?, date_of_birth = ?, 
                    gender = ?, address = ?, guardian_name = ?, guardian_phone = ?, 
                    guardian_email = ?, previous_school = ?, previous_class = ?, 
                    reason_for_application = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                trim($_POST['full_name'] ?? ''),
                trim($_POST['email'] ?? ''),
                trim($_POST['phone'] ?? ''),
                trim($_POST['date_of_birth'] ?? ''),
                trim($_POST['gender'] ?? ''),
                trim($_POST['address'] ?? ''),
                trim($_POST['guardian_name'] ?? ''),
                trim($_POST['guardian_phone'] ?? ''),
                trim($_POST['guardian_email'] ?? ''),
                trim($_POST['previous_school'] ?? ''),
                trim($_POST['previous_class'] ?? ''),
                trim($_POST['reason_for_application'] ?? ''),
                $applicationId
            ]);
            
            $message = "Application information updated successfully!";
            $messageType = "success";
            
        } elseif ($action === 'update_grade_section') {
            $newClassId = (int)($_POST['new_class_id'] ?? 0);
            $newSectionId = (int)($_POST['new_section_id'] ?? 0);
            
            if ($newClassId > 0) {
                $stmt = $pdo->prepare("
                    UPDATE students 
                    SET class_id = ?, section_id = ?
                    WHERE id = ?
                ");
                $stmt->execute([$newClassId, $newSectionId > 0 ? $newSectionId : null, $application['student_id']]);
                
                $stmt = $pdo->prepare("
                    UPDATE registration_applications 
                    SET requested_class_id = ?
                    WHERE id = ?
                ");
                $stmt->execute([$newClassId, $applicationId]);
                
                $message = "Student grade and section updated successfully!";
                $messageType = "success";
            } else {
                $message = "Please select a valid class.";
                $messageType = "danger";
            }
            
        } else {
            $comments = trim($_POST['comments'] ?? '');
            
            if (empty($action) || !in_array($action, ['approve', 'reject', 'under_review'])) {
                $message = "Invalid action.";
                $messageType = "danger";
            } else {
                $statusMap = [
                    'approve' => 'approved',
                    'reject' => 'rejected',
                    'under_review' => 'under_review'
                ];
                $newStatus = $statusMap[$action];
                
                $stmt = $pdo->prepare("
                    UPDATE registration_applications 
                    SET status = ?, officer_comments = ?, officer_id = ?, reviewed_at = NOW()
                    WHERE id = ?
                ");
                
                $stmt->execute([$newStatus, $comments, $_SESSION['user_id'], $applicationId]);
                
                if ($newStatus === 'approved') {
                    // Get the latest assigned class and section from the update_grade_section action
                    $stmt = $pdo->prepare("
                        SELECT class_id, section_id FROM students WHERE id = ?
                    ");
                    $stmt->execute([$application['student_id']]);
                    $updatedStudent = $stmt->fetch();
                    
                    if ($updatedStudent && $updatedStudent['class_id']) {
                        $stmt = $pdo->prepare("
                            UPDATE students 
                            SET class_id = ?, section_id = ?
                            WHERE id = ?
                        ");
                        $stmt->execute([
                            $updatedStudent['class_id'], 
                            $updatedStudent['section_id'], 
                            $application['student_id']
                        ]);
                    }
                }
                
                $message = "Application " . $newStatus . " successfully!" . 
                          ($newStatus === 'approved' ? " Student promoted to new class." : "");
                $messageType = "success";
            }
        }
        
        // Refresh data
        $stmt = $pdo->prepare("
            SELECT ra.*, u.first_name, u.last_name, u.email, s.id as student_id, s.class_id, s.section_id,
                   officer.first_name as officer_first_name, officer.last_name as officer_last_name,
                   current_class.class_name as current_class,
                   requested_class.class_name as requested_class,
                   sec.section_name as current_section,
                   ra.payment_photo, ra.payment_uploaded_at
            FROM registration_applications ra
            JOIN students s ON ra.student_id = s.id
            JOIN users u ON ra.user_id = u.id
            LEFT JOIN users officer ON ra.officer_id = officer.id
            LEFT JOIN classes current_class ON s.class_id = current_class.id
            LEFT JOIN classes requested_class ON ra.requested_class_id = requested_class.id
            LEFT JOIN sections sec ON s.section_id = sec.id
            WHERE ra.id = ?
        ");
        $stmt->execute([$applicationId]);
        $application = $stmt->fetch();
        
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        $message = "Error processing request. Please try again.";
        $messageType = "danger";
    }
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
        .app-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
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
            color: #0d6efd;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #0d6efd;
        }
        
        .info-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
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
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-approved { background-color: #d4edda; color: #155724; }
        .status-rejected { background-color: #f8d7da; color: #721c24; }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        
        .btn-action {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 500;
        }
        
        .btn-approve { background-color: #198754; color: white; }
        .btn-reject { background-color: #dc3545; color: white; }
        .btn-review { background-color: #0dcaf0; color: white; }
        
        /* Add payment photo display styles */
        .payment-photo-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .payment-photo {
            max-width: 100%;
            max-height: 400px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .payment-photo:hover {
            transform: scale(1.02);
        }
        
        .no-payment-photo {
            padding: 40px;
            color: #dc3545;
            font-weight: 500;
        }
        
        .photo-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        /* Modal for full image view */
        .modal-img {
            max-width: 100%;
            max-height: 80vh;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container-fluid py-4">
        <div class="app-header">
            <h2><i class="fas fa-graduation-cap me-2"></i>Class Promotion Application</h2>
            <p class="mb-0">Review student promotion request</p>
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
                <!-- Add Payment Photo Section at the top for visibility -->
                <div class="app-card">
                    <h3 class="section-header"><i class="fas fa-receipt me-2"></i>Payment Receipt</h3>
                    
                    <div class="payment-photo-container">
                        <?php if (!empty($application['payment_photo']) && file_exists('../' . $application['payment_photo'])): ?>
                            <div>
                                <img src="../<?php echo htmlspecialchars($application['payment_photo']); ?>" 
                                     alt="Payment Receipt" 
                                     class="payment-photo"
                                     data-bs-toggle="modal" 
                                     data-bs-target="#photoModal">
                                
                                <div class="photo-actions">
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#photoModal">
                                        <i class="fas fa-search-plus me-1"></i>View Full Size
                                    </button>
                                    <a href="../<?php echo htmlspecialchars($application['payment_photo']); ?>" 
                                       download 
                                       class="btn btn-sm btn-secondary">
                                        <i class="fas fa-download me-1"></i>Download
                                    </a>
                                </div>
                                
                                <?php if (!empty($application['payment_uploaded_at'])): ?>
                                    <p class="text-muted small mt-3 mb-0">
                                        <i class="fas fa-clock me-1"></i>
                                        Uploaded: <?php echo date('M j, Y g:i A', strtotime($application['payment_uploaded_at'])); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="no-payment-photo">
                                <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                                <p class="mb-0">No payment receipt uploaded</p>
                                <small class="text-muted">The applicant did not upload a payment receipt</small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <form method="POST">
                    <div class="app-card">
                        <h3 class="section-header"><i class="fas fa-level-up me-2"></i>Promotion Request</h3>
                        
                        <div class="info-row">
                            <div class="info-item" style="background: #e7f3ff;">
                                <div class="info-label">Current Class</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['current_class'] ?? 'Not Assigned'); ?></div>
                            </div>
                            <div class="info-item" style="background: #d4edda;">
                                <div class="info-label">Requested Class</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['requested_class'] ?? 'Not Specified'); ?></div>
                            </div>
                        </div>
                        
                        <?php if (!empty($application['current_section'])): ?>
                        <div class="info-row">
                            <div class="info-item">
                                <div class="info-label">Current Section</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['current_section']); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="app-card">
                        <h3 class="section-header"><i class="fas fa-chart-bar me-2"></i>Academic Performance</h3>
                        
                        <div class="info-row">
                            <div class="info-item">
                                <div class="info-label">Current GPA</div>
                                <div class="info-value"><?php echo number_format($application['current_gpa'] ?? 0, 2); ?> / 4.0</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Average Grade</div>
                                <div class="info-value"><?php echo number_format($application['average_grade'] ?? 0, 1); ?>%</div>
                            </div>
                        </div>

                        <?php if (!empty($studentGrades)): ?>
                            <h5 style="margin-top: 20px; color: #0d6efd;">Subject Grades</h5>
                            <table class="table table-sm table-bordered">
                                <thead style="background: #f8f9fa;">
                                    <tr>
                                        <th>Subject</th>
                                        <th>Code</th>
                                        <th>Marks</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($studentGrades as $grade): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                            <td><?php echo htmlspecialchars($grade['subject_code']); ?></td>
                                            <td><?php echo number_format($grade['marks'], 1); ?></td>
                                            <td><?php echo ($grade['marks'] >= 90 ? 'A+' : ($grade['marks'] >= 80 ? 'A' : ($grade['marks'] >= 70 ? 'B' : ($grade['marks'] >= 60 ? 'C' : ($grade['marks'] >= 50 ? 'D' : 'F'))))); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>

                    <div class="app-card">
                        <h3 class="section-header"><i class="fas fa-user me-2"></i>Student Information</h3>
                        
                        <div class="info-row">
                            <div class="info-item">
                                <div class="info-label">Full Name</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['full_name']); ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Student ID</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['student_id']); ?></div>
                            </div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-item">
                                <div class="info-label">Email</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['email']); ?></div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Phone</div>
                                <div class="info-value"><?php echo htmlspecialchars($application['phone']); ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="app-card">
                        <h3 class="section-header"><i class="fas fa-comment me-2"></i>Application Details</h3>
                        <div class="info-item">
                            <div class="info-label">Reason for Promotion</div>
                            <div class="info-value"><?php echo nl2br(htmlspecialchars($application['reason_for_application'])); ?></div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <?php if ($application['status'] === 'pending' || $application['status'] === 'under_review'): ?>
                <div class="app-card">
                    <h3 class="section-header"><i class="fas fa-edit me-2"></i>Edit Grade & Section</h3>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Assign New Grade/Class</label>
                            <select class="form-select" name="new_class_id" required>
                                <option value="">Select Class...</option>
                                <?php foreach ($availableClasses as $class): ?>
                                    <option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['class_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Assign Section</label>
                            <select class="form-select" name="new_section_id">
                                <option value="">No Section</option>
                                <?php foreach ($availableSections as $section): ?>
                                    <option value="<?php echo $section['id']; ?>">Section <?php echo htmlspecialchars($section['section_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button type="submit" name="action" value="update_grade_section" class="btn btn-warning w-100">
                            <i class="fas fa-save me-2"></i>Update
                        </button>
                    </form>
                </div>

                <div class="app-card">
                    <h3 class="section-header"><i class="fas fa-tasks me-2"></i>Actions</h3>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Comments</label>
                            <textarea class="form-control" name="comments" rows="4" placeholder="Add your review comments here..."></textarea>
                        </div>
                        
                        <div class="action-buttons flex-column">
                            <button type="submit" name="action" value="approve" class="btn-action btn-approve w-100" onclick="return confirm('Are you sure you want to approve this application?')">
                                <i class="fas fa-check me-2"></i>Approve Application
                            </button>
                            
                            <button type="submit" name="action" value="under_review" class="btn-action btn-review w-100">
                                <i class="fas fa-eye me-2"></i>Mark Under Review
                            </button>
                            
                            <button type="submit" name="action" value="reject" class="btn-action btn-reject w-100" onclick="return confirm('Are you sure you want to reject this application?')">
                                <i class="fas fa-times me-2"></i>Reject Application
                            </button>
                        </div>
                    </form>
                </div>
                <?php else: ?>
                <div class="app-card">
                    <h3 class="section-header"><i class="fas fa-info-circle me-2"></i>Status</h3>
                    
                    <div class="text-center py-3">
                        <span class="status-badge status-<?php echo $application['status']; ?> fs-5">
                            <?php echo ucfirst($application['status']); ?>
                        </span>
                        
                        <?php if (!empty($application['reviewed_at'])): ?>
                            <p class="mt-3 mb-0 text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                Reviewed: <?php echo date('M j, Y g:i A', strtotime($application['reviewed_at'])); ?>
                            </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($application['officer_first_name'])): ?>
                            <p class="mb-0 text-muted">
                                <i class="fas fa-user me-1"></i>
                                By: <?php echo htmlspecialchars($application['officer_first_name'] . ' ' . $application['officer_last_name']); ?>
                            </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($application['officer_comments'])): ?>
                            <div class="mt-3 p-3 bg-light rounded text-start">
                                <strong>Comments:</strong>
                                <p class="mb-0 mt-2"><?php echo nl2br(htmlspecialchars($application['officer_comments'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="app-card">
                    <a href="manage_applications.php" class="btn btn-secondary w-100">
                        <i class="fas fa-arrow-left me-2"></i>Back to Applications
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Add modal for full-size photo view -->
    <div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="photoModalLabel">
                        <i class="fas fa-receipt me-2"></i>Payment Receipt
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <?php if (!empty($application['payment_photo']) && file_exists('../' . $application['payment_photo'])): ?>
                        <img src="../<?php echo htmlspecialchars($application['payment_photo']); ?>" 
                             alt="Payment Receipt" 
                             class="modal-img">
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <a href="../<?php echo htmlspecialchars($application['payment_photo']); ?>" 
                       download 
                       class="btn btn-primary">
                        <i class="fas fa-download me-1"></i>Download
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
