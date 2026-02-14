<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has student role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

// Set page title
$pageTitle = "My Profile";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$studentDetails = [];
$classDetails = [];
$guardianDetails = [];
$message = '';
$message_type = '';

// Get student details
try {
    $stmt = $pdo->prepare("
        SELECT s.*, u.first_name, u.last_name, u.email, u.username, u.profile_picture,
               c.class_name, c.class_numeric, sec.section_name, sec.room_number,
               s.id as student_id
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        WHERE s.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $studentDetails = $stmt->fetch();
    
    if (!$studentDetails) {
        $_SESSION['message'] = "Student profile not found.";
        $_SESSION['message_type'] = "danger";
        header("Location: dashboard.php");
        exit();
    }
    
} catch (PDOException $e) {
    error_log("Error fetching student data: " . $e->getMessage());
    $_SESSION['message'] = "Error loading profile information.";
    $_SESSION['message_type'] = "danger";
    header("Location: dashboard.php");
    exit();
}

// Process profile update form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    // Sanitize input data
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    
    try {
        $pdo->beginTransaction();
        
        // Update student record
        $stmt = $pdo->prepare("
            UPDATE students 
            SET phone = ?, address = ? 
            WHERE user_id = ?
        ");
        $stmt->execute([$phone, $address, $_SESSION['user_id']]);
        
        $pdo->commit();
        
        // Refresh student details
        $stmt = $pdo->prepare("
            SELECT s.*, u.first_name, u.last_name, u.email, u.username, u.profile_picture,
                   c.class_name, c.class_numeric, sec.section_name, sec.room_number,
                   s.id as student_id
            FROM students s 
            JOIN users u ON s.user_id = u.id 
            LEFT JOIN classes c ON s.class_id = c.id 
            LEFT JOIN sections sec ON s.section_id = sec.id 
            WHERE s.user_id = ?
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $studentDetails = $stmt->fetch();
        
        $message = "Profile updated successfully!";
        $message_type = "success";
        
        // Log activity
        logActivity('update_profile', 'students', $studentDetails['student_id'], null, [
            'phone' => $phone,
            'address' => $address
        ]);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        $message = "Error updating profile: " . $e->getMessage();
        $message_type = "danger";
        error_log("Profile update error: " . $e->getMessage());
    }
}

// Set breadcrumbs
$breadcrumbs = '<li class="breadcrumb-item active">My Profile</li>';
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
        .profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        
        .profile-card {
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border: none;
        }
        
        .profile-card .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .info-item {
            padding: 12px 0;
            border-bottom: 1px solid #f1f1f1;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #495057;
            min-width: 120px;
        }
        
        .info-value {
            color: #6c757d;
        }
        
        .btn-edit {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: white;
        }
        
        .btn-edit:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
            color: white;
        }
        
        .section-title {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #0d6efd;
        }
        
        .badge-status {
            font-size: 0.8rem;
            padding: 0.4em 0.8em;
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">My Profile</h2>
                    <a href="dashboard.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($message)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Profile Header -->
        <div class="row">
            <div class="col-12">
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3><?php echo htmlspecialchars($studentDetails['first_name'] . ' ' . $studentDetails['last_name']); ?></h3>
                            <p class="mb-1">
                                <i class="fas fa-user-graduate me-2"></i>
                                Student ID: <?php echo htmlspecialchars($studentDetails['student_id']); ?>
                            </p>
                            <?php if (!empty($studentDetails['class_name'])): ?>
                            <p class="mb-0">
                                <i class="fas fa-school me-2"></i>
                                <?php echo htmlspecialchars($studentDetails['class_name']); ?>
                                <?php if (!empty($studentDetails['section_name'])): ?>
                                    - Section <?php echo htmlspecialchars($studentDetails['section_name']); ?>
                                <?php endif; ?>
                            </p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <img src="<?php echo !empty($studentDetails['profile_picture']) ? '../' . PROFILE_PIC_PATH . $studentDetails['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                 alt="Profile" class="profile-img">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Personal Information -->
            <div class="col-lg-6 mb-4">
                <div class="card profile-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Personal Information</span>
                        <button type="button" class="btn btn-sm btn-edit" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit me-1"></i> Edit
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="info-item d-flex">
                            <span class="info-label">Full Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($studentDetails['first_name'] . ' ' . $studentDetails['last_name']); ?></span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Student ID:</span>
                            <span class="info-value"><?php echo htmlspecialchars($studentDetails['student_id']); ?></span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><?php echo htmlspecialchars($studentDetails['email']); ?></span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Username:</span>
                            <span class="info-value"><?php echo htmlspecialchars($studentDetails['username']); ?></span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Date of Birth:</span>
                            <span class="info-value">
                                <?php echo !empty($studentDetails['date_of_birth']) ? date('F j, Y', strtotime($studentDetails['date_of_birth'])) : 'Not specified'; ?>
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Gender:</span>
                            <span class="info-value">
                                <?php 
                                if (!empty($studentDetails['gender'])) {
                                    echo $studentDetails['gender'] == 'male' ? 'Male' : 'Female';
                                } else {
                                    echo 'Not specified';
                                }
                                ?>
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Phone:</span>
                            <span class="info-value">
                                <?php echo !empty($studentDetails['phone']) ? htmlspecialchars($studentDetails['phone']) : 'Not specified'; ?>
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Address:</span>
                            <span class="info-value">
                                <?php echo !empty($studentDetails['address']) ? htmlspecialchars($studentDetails['address']) : 'Not specified'; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="col-lg-6 mb-4">
                <div class="card profile-card">
                    <div class="card-header">
                        Academic Information
                    </div>
                    <div class="card-body">
                        <div class="info-item d-flex">
                            <span class="info-label">Class:</span>
                            <span class="info-value">
                                <?php echo !empty($studentDetails['class_name']) ? htmlspecialchars($studentDetails['class_name']) : 'Not assigned'; ?>
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Section:</span>
                            <span class="info-value">
                                <?php echo !empty($studentDetails['section_name']) ? htmlspecialchars($studentDetails['section_name']) : 'Not assigned'; ?>
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Room Number:</span>
                            <span class="info-value">
                                <?php echo !empty($studentDetails['room_number']) ? htmlspecialchars($studentDetails['room_number']) : 'Not assigned'; ?>
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Enrollment Date:</span>
                            <span class="info-value">
                                <?php echo !empty($studentDetails['enrollment_date']) ? date('F j, Y', strtotime($studentDetails['enrollment_date'])) : 'Not specified'; ?>
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Status:</span>
                            <span class="info-value">
                                <span class="badge bg-success badge-status">Active</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Guardian Information -->
                <div class="card profile-card">
                    <div class="card-header">
                        Guardian Information
                    </div>
                    <div class="card-body">
                        <div class="info-item d-flex">
                            <span class="info-label">Guardian Name:</span>
                            <span class="info-value">
                                <?php echo !empty($studentDetails['guardian_name']) ? htmlspecialchars($studentDetails['guardian_name']) : 'Not specified'; ?>
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Relationship:</span>
                            <span class="info-value">
                                <?php echo !empty($studentDetails['guardian_relation']) ? htmlspecialchars($studentDetails['guardian_relation']) : 'Not specified'; ?>
                            </span>
                        </div>
                        
                        <div class="info-item d-flex">
                            <span class="info-label">Guardian Phone:</span>
                            <span class="info-value">
                                <?php echo !empty($studentDetails['guardian_phone']) ? htmlspecialchars($studentDetails['guardian_phone']) : 'Not specified'; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">Edit Personal Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($studentDetails['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3"><?php echo htmlspecialchars($studentDetails['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Note: Only phone number and address can be updated. Contact administrator for other changes.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
