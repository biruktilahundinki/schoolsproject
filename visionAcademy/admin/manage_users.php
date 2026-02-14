<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR]);

// Set page title
$pageTitle = "Manage Users";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Handle form actions
$action = $_GET['action'] ?? '';
$user_id = $_GET['id'] ?? '';
$message = '';
$message_type = '';

// Delete user
if ($action === 'delete' && !empty($user_id)) {
    try {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Check if user is trying to delete themselves
            if ($user_id == $_SESSION['user_id']) {
                $message = "You cannot delete your own account.";
                $message_type = "danger";
            } else {
                // Delete user record (cascading deletes should handle student/teacher records)
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                
                logActivity('delete_user', 'users', $user_id, json_encode($user), null);
                $message = "User deleted successfully.";
                $message_type = "success";
            }
        }
    } catch (PDOException $e) {
        $message = "Error deleting user: " . $e->getMessage();
        $message_type = "danger";
    }
}

// Update user status
if ($action === 'update_status' && !empty($user_id)) {
    $status = $_GET['status'] ?? '';
    if (in_array($status, ['active', 'inactive', 'suspended'])) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->execute([$status, $user_id]);
            
            logActivity('update_user_status', 'users', $user_id, null, json_encode(['status' => $status]));
            $message = "User status updated successfully.";
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Error updating user status: " . $e->getMessage();
            $message_type = "danger";
        }
    }
}

// Get search parameters
$search = $_GET['search'] ?? '';
$role_filter = $_GET['role_filter'] ?? '';
$status_filter = $_GET['status_filter'] ?? '';

$query = "
    SELECT u.*, 
           c.class_name,
           sec.section_name
    FROM users u 
    LEFT JOIN students s ON u.id = s.user_id 
    LEFT JOIN teachers t ON u.id = t.user_id
    LEFT JOIN classes c ON s.class_id = c.id 
    LEFT JOIN sections sec ON s.section_id = sec.id 
    WHERE 1=1
";

$params = [];

if (!empty($search)) {
    $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.username LIKE ? OR u.email LIKE ?)";
    $search_term = "%$search%";
    $params = array_merge($params, [$search_term, $search_term, $search_term, $search_term]);
}

if (!empty($role_filter)) {
    $query .= " AND u.role = ?";
    $params[] = $role_filter;
}

if (!empty($status_filter)) {
    $query .= " AND u.status = ?";
    $params[] = $status_filter;
}

$query .= " ORDER BY u.role, u.first_name, u.last_name";

// Get users
$users = [];
try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching users: " . $e->getMessage());
    $message = "Error fetching users: " . $e->getMessage();
    $message_type = "danger";
}

// Get user roles for filter dropdown
$user_roles = [ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER, ROLE_TEACHER, ROLE_STUDENT, ROLE_PARENT];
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
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- Custom Styles -->
    <style>
        .user-table img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .status-active {
            color: #198754;
        }
        
        .status-inactive {
            color: #6c757d;
        }
        
        .status-suspended {
            color: #dc3545;
        }
        
        .role-badge {
            font-size: 0.8rem;
            padding: 0.35rem 0.65rem;
        }
        
        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        
        .filter-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .role-admin { background-color: #dc3545; color: white; }
        .role-director { background-color: #fd7e14; color: white; }
        .role-record_officer { background-color: #0dcaf0; color: black; }
        .role-teacher { background-color: #198754; color: white; }
        .role-student { background-color: #6f42c1; color: white; }
        .role-parent { background-color: #20c997; color: white; }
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
                    <h2 class="h3 mb-0">Manage Users</h2>
                    <a href="add_user.php" class="btn btn-primary">
                        <i class="fas fa-user-plus me-1"></i> Add New User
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

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="filter-card">
                    <h5 class="mb-3">Filter Users</h5>
                    <form method="GET" action="">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="search" placeholder="Search by name, username, or email..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="role_filter">
                                    <option value="">All Roles</option>
                                    <?php foreach ($user_roles as $role): ?>
                                    <option value="<?php echo $role; ?>" 
                                        <?php echo ($role_filter == $role) ? 'selected' : ''; ?>>
                                        <?php echo ucwords(str_replace('_', ' ', $role)); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="status_filter">
                                    <option value="">All Statuses</option>
                                    <option value="active" <?php echo ($status_filter == 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo ($status_filter == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    <option value="suspended" <?php echo ($status_filter == 'suspended') ? 'selected' : ''; ?>>Suspended</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover user-table" id="usersTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Photo</th>
                                        <th>Username</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Class/Section</th>
                                        <th>Status</th>
                                        <th>Last Login</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($users)): ?>
                                        <?php foreach ($users as $user): ?>
                                            <tr>
                                                <td>
                                                    <!-- Fixed photo path - removed '../' prefix since PROFILE_PIC_PATH already has correct path -->
                                                    <img src="<?php echo !empty($user['profile_picture']) ? PROFILE_PIC_PATH . $user['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                                         alt="<?php echo htmlspecialchars($user['first_name']); ?>" 
                                                         class="img-thumbnail">
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($user['email']); ?>
                                                </td>
                                                <td>
                                                    <span class="badge role-badge role-<?php echo $user['role']; ?>">
                                                        <?php echo ucwords(str_replace('_', ' ', $user['role'])); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php 
                                                    if ($user['role'] === 'student') {
                                                        echo !empty($user['class_name']) ? htmlspecialchars($user['class_name']) : '<span class="text-muted">Not assigned</span>';
                                                        echo !empty($user['section_name']) ? ' / ' . htmlspecialchars($user['section_name']) : '';
                                                    } else {
                                                        echo '<span class="text-muted">N/A</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <span class="status-<?php echo $user['status']; ?>">
                                                        <i class="fas fa-circle me-1"></i>
                                                        <?php echo ucfirst($user['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php echo !empty($user['last_login']) ? date('M j, Y g:i A', strtotime($user['last_login'])) : '<span class="text-muted">Never</span>'; ?>
                                                </td>
                                                <td class="action-buttons">
                                                    <div class="btn-group" role="group">
                                                        <a href="view_user.php?id=<?php echo $user['id']; ?>" 
                                                           class="btn btn-sm btn-info" title="View Profile">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" 
                                                           class="btn btn-sm btn-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                            <button type="button" class="btn btn-sm btn-danger" 
                                                                    title="Delete" data-bs-toggle="modal" 
                                                                    data-bs-target="#deleteModal<?php echo $user['id']; ?>">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <!-- Status Dropdown -->
                                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                    <div class="dropdown mt-1">
                                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                            Status
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item <?php echo $user['status'] == 'active' ? 'active' : ''; ?>" 
                                                                   href="manage_users.php?action=update_status&id=<?php echo $user['id']; ?>&status=active">
                                                                    <i class="fas fa-check-circle text-success me-1"></i> Active
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item <?php echo $user['status'] == 'inactive' ? 'active' : ''; ?>" 
                                                                   href="manage_users.php?action=update_status&id=<?php echo $user['id']; ?>&status=inactive">
                                                                    <i class="fas fa-minus-circle text-secondary me-1"></i> Inactive
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item <?php echo $user['status'] == 'suspended' ? 'active' : ''; ?>" 
                                                                   href="manage_users.php?action=update_status&id=<?php echo $user['id']; ?>&status=suspended">
                                                                    <i class="fas fa-ban text-danger me-1"></i> Suspended
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <?php endif; ?>
                                                    
                                                    <!-- Delete Confirmation Modal -->
                                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                    <div class="modal fade" id="deleteModal<?php echo $user['id']; ?>" tabindex="-1">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Confirm Delete</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Are you sure you want to delete this user?</p>
                                                                    <p class="text-muted"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?> (<?php echo htmlspecialchars($user['email']); ?>)</p>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <a href="manage_users.php?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-danger">Delete</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">
                                                No users found.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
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

    <!-- Bootstrap JS from CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('#usersTable').DataTable({
                "pageLength": 25,
                "ordering": true,
                "searching": false
            });
        });
    </script>
</body>
</html>
