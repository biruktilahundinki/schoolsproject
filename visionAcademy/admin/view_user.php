<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_ADMIN);

// Set page title
$pageTitle = "View User Details";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get user ID from URL
$userId = $_GET['id'] ?? '';
$userData = null;
$errorMessage = '';

try {
    // Get user basic information
    $stmt = $pdo->prepare("
        SELECT u.*, 
               s.date_of_birth as student_dob, s.gender as student_gender, 
               s.address as student_address, s.phone as student_phone, 
               s.guardian_name, s.guardian_phone, s.guardian_relation,
               s.class_id, s.section_id, s.enrollment_date,
               t.date_of_birth as teacher_dob, t.gender as teacher_gender,
               t.address as teacher_address, t.phone as teacher_phone,
               t.qualifications, t.date_of_hire,
               c.class_name, sec.section_name
        FROM users u 
        LEFT JOIN students s ON u.id = s.user_id 
        LEFT JOIN teachers t ON u.id = t.user_id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        WHERE u.id = ? AND u.status != 'deleted'
    ");
    $stmt->execute([$userId]);
    $userData = $stmt->fetch();
    
    if (!$userData) {
        $errorMessage = "User not found!";
    }
} catch (PDOException $e) {
    error_log("Error fetching user: " . $e->getMessage());
    $errorMessage = "Error fetching user data!";
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = sanitizeInput($_POST['status']);
    
    try {
        $stmt = $pdo->prepare("UPDATE users SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$newStatus, $userId]);
        
        // Log the activity
        logActivity("update_user_status", "users", $userId, $userData['status'], $newStatus);
        
        $message = "User status updated successfully!";
        $messageType = "success";
        
        // Refresh user data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $userData = array_merge($userData, $stmt->fetch());
        
    } catch (PDOException $e) {
        error_log("Error updating user status: " . $e->getMessage());
        $message = "Error updating status: " . $e->getMessage();
        $messageType = "danger";
    }
}

// Handle user deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    try {
        $pdo->beginTransaction();
        
        // Get user info for logging before deletion
        $userInfo = $userData;
        
        // Delete role-specific data first
        if ($userData['role'] === ROLE_STUDENT) {
            $stmt = $pdo->prepare("DELETE FROM students WHERE user_id = ?");
            $stmt->execute([$userId]);
        } elseif ($userData['role'] === ROLE_TEACHER) {
            $stmt = $pdo->prepare("DELETE FROM teachers WHERE user_id = ?");
            $stmt->execute([$userId]);
        }
        
        // Delete user
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        
        $pdo->commit();
        
        // Log the activity
        logActivity("delete_user", "users", $userId, $userInfo, null);
        
        header("Location: manage_users.php?success=User deleted successfully");
        exit();
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error deleting user: " . $e->getMessage());
        $message = "Error deleting user: " . $e->getMessage();
        $messageType = "danger";
    }
}

// Format role for display
function formatRole($role) {
    $roleNames = [
        ROLE_ADMIN => 'Administrator',
        ROLE_DIRECTOR => 'Director',
        ROLE_RECORD_OFFICER => 'Record Officer',
        ROLE_TEACHER => 'Teacher',
        ROLE_STUDENT => 'Student'
    ];
    return $roleNames[$role] ?? ucfirst($role);
}

// Get status badge color
function getStatusBadge($status) {
    switch ($status) {
        case 'active': return 'success';
        case 'inactive': return 'secondary';
        case 'suspended': return 'warning';
        case 'pending': return 'info';
        default: return 'secondary';
    }
}

// Get gender display text
function getGenderText($gender) {
    switch ($gender) {
        case 'male': return 'Male';
        case 'female': return 'Female';
        default: return 'Not specified';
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
        .user-profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid rgba(255, 255, 255, 0.3);
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #0d6efd;
        }
        
        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .stats-card {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .stats-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .tab-content {
            background: white;
            padding: 20px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .nav-tabs .nav-link.active {
            background: white;
            border-bottom-color: white;
            font-weight: 600;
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
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="manage_users.php">User Management</a></li>
                        <li class="breadcrumb-item active">View User</li>
                    </ol>
                </nav>
                
                <h2 class="h3 mb-4">User Details</h2>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $errorMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($userData): ?>
        <div class="card">
            <!-- Profile Header -->
            <div class="user-profile-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <img src="<?php echo !empty($userData['profile_picture']) ? PROFILE_PIC_PATH . $userData['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                 alt="Profile" class="profile-avatar me-4">
                            <div>
                                <h1 class="h2 mb-2"><?php echo htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']); ?></h1>
                                <p class="mb-1">
                                    <span class="badge bg-<?php echo getStatusBadge($userData['status']); ?> me-2">
                                        <?php echo ucfirst($userData['status']); ?>
                                    </span>
                                    <span class="badge bg-light text-dark">
                                        <?php echo formatRole($userData['role']); ?>
                                    </span>
                                </p>
                                <p class="mb-0">
                                    <i class="fas fa-envelope me-1"></i>
                                    <?php echo htmlspecialchars($userData['email']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="btn-group">
                            <a href="edit_user.php?id=<?php echo $userId; ?>" class="btn btn-light">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <button type="button" class="btn btn-light dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                                <span class="visually-hidden">Toggle Dropdown</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="status" value="<?php echo $userData['status'] === 'active' ? 'inactive' : 'active'; ?>">
                                        <button type="submit" name="update_status" class="dropdown-item">
                                            <i class="fas fa-power-off me-2"></i>
                                            <?php echo $userData['status'] === 'active' ? 'Deactivate' : 'Activate'; ?>
                                        </button>
                                    </form>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button type="button" class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                        <i class="fas fa-trash me-2"></i> Delete User
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="card-body p-0">
                <ul class="nav nav-tabs" id="userTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
                            <i class="fas fa-user me-1"></i> Profile
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity" type="button" role="tab">
                            <i class="fas fa-history me-1"></i> Activity
                        </button>
                    </li>
                    <?php if ($userData['role'] === ROLE_STUDENT): ?>
                    
                    <?php elseif ($userData['role'] === ROLE_TEACHER): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="professional-tab" data-bs-toggle="tab" data-bs-target="#professional" type="button" role="tab">
                            <i class="fas fa-chalkboard-teacher me-1"></i> Professional
                        </button>
                    </li>
                    <?php endif; ?>
                </ul>

                <div class="tab-content" id="userTabsContent">
                    <!-- Profile Tab -->
                    <div class="tab-pane fade show active" id="profile" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <h5><i class="fas fa-id-card me-2"></i>Basic Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="40%"><strong>Username:</strong></td>
                                            <td><?php echo htmlspecialchars($userData['username']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Email:</strong></td>
                                            <td><?php echo htmlspecialchars($userData['email']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Full Name:</strong></td>
                                            <td><?php echo htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Role:</strong></td>
                                            <td><?php echo formatRole($userData['role']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge bg-<?php echo getStatusBadge($userData['status']); ?>">
                                                    <?php echo ucfirst($userData['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Last Login:</strong></td>
                                            <td>
                                                <?php echo $userData['last_login'] ? date('M j, Y g:i A', strtotime($userData['last_login'])) : 'Never'; ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="info-card">
                                    <h5><i class="fas fa-calendar-alt me-2"></i>Account Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="40%"><strong>Created:</strong></td>
                                            <td><?php echo date('M j, Y g:i A', strtotime($userData['created_at'])); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Last Updated:</strong></td>
                                            <td><?php echo date('M j, Y g:i A', strtotime($userData['updated_at'])); ?></td>
                                        </tr>
                                    </table>
                                </div>

                                <!-- Status Management -->
                                <div class="info-card">
                                    <h5><i class="fas fa-cog me-2"></i>Status Management</h5>
                                    <form method="POST" class="row g-3">
                                        <div class="col-8">
                                            <select class="form-select" name="status">
                                                <option value="active" <?php echo $userData['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                <option value="inactive" <?php echo $userData['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                                <option value="suspended" <?php echo $userData['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                                <option value="pending" <?php echo $userData['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <button type="submit" name="update_status" class="btn btn-primary w-100">
                                                Update
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activity Tab -->
                    <div class="tab-pane fade" id="activity" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Recent Activities</h5>
                                <?php if (!empty($recentActivities)): ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($recentActivities as $activity): ?>
                                            <div class="activity-item">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($activity['action']); ?></strong>
                                                        <?php if (!empty($activity['table_name'])): ?>
                                                            in <em><?php echo htmlspecialchars($activity['table_name']); ?></em>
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
                                    <p class="text-muted">No recent activities found.</p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <h5>Login History</h5>
                                <?php if (!empty($loginHistory)): ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($loginHistory as $login): ?>
                                            <div class="activity-item">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <i class="fas fa-sign-in-alt text-success me-2"></i>
                                                        Successful Login
                                                    </div>
                                                    <small class="text-muted">
                                                        <?php echo date('M j, g:i A', strtotime($login['created_at'])); ?>
                                                    </small>
                                                </div>
                                                <small class="text-muted">
                                                    IP: <?php echo htmlspecialchars($login['ip_address']); ?>
                                                </small>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted">No login history found.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                   
                    <!-- Teacher Professional Tab -->
                    <?php if ($userData['role'] === ROLE_TEACHER): ?>
                    <div class="tab-pane fade" id="professional" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <h5><i class="fas fa-chalkboard-teacher me-2"></i>Professional Information</h5>
                                    <table class="table table-borderless">
                                        <!-- Removed Teacher ID row - teacher_id column no longer exists -->
                                        <tr>
                                            <td width="40%"><strong>Date of Birth:</strong></td>
                                            <td><?php echo $userData['teacher_dob'] ? date('M j, Y', strtotime($userData['teacher_dob'])) : 'N/A'; ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Gender:</strong></td>
                                            <td><?php echo getGenderText($userData['teacher_gender'] ?? ''); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Date of Hire:</strong></td>
                                            <td><?php echo $userData['date_of_hire'] ? date('M j, Y', strtotime($userData['date_of_hire'])) : 'N/A'; ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="info-card">
                                    <h5><i class="fas fa-phone me-2"></i>Contact Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="40%"><strong>Phone:</strong></td>
                                            <td><?php echo htmlspecialchars($userData['teacher_phone'] ?? 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Address:</strong></td>
                                            <td><?php echo nl2br(htmlspecialchars($userData['teacher_address'] ?? 'N/A')); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Qualifications -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="info-card">
                                    <h5><i class="fas fa-graduation-cap me-2"></i>Qualifications</h5>
                                    <p><?php echo nl2br(htmlspecialchars($userData['qualifications'] ?? 'No qualifications listed')); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> This action cannot be undone!
                    </div>
                    <p>Are you sure you want to delete the user <strong><?php echo htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']); ?></strong>?</p>
                    <p class="text-muted">This will permanently remove all user data including profile information and related records.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST">
                        <button type="submit" name="delete_user" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i> Delete User
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tabs
            const triggerTabList = [].slice.call(document.querySelectorAll('#userTabs button'));
            triggerTabList.forEach(function (triggerEl) {
                const tabTrigger = new bootstrap.Tab(triggerEl);
                triggerEl.addEventListener('click', function (event) {
                    event.preventDefault();
                    tabTrigger.show();
                });
            });
        });
    </script>
</body>
</html>
