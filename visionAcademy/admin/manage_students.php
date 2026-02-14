<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER]);

// Set page title
$pageTitle = "Manage Students";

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
                $message = "Student deleted successfully.";
                $message_type = "success";
            }
        }
    } catch (PDOException $e) {
        $message = "Error deleting student: " . $e->getMessage();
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
            $message = "Student status updated successfully.";
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Error updating student status: " . $e->getMessage();
            $message_type = "danger";
        }
    }
}

// Get search parameters
$search = $_GET['search'] ?? '';
$class_filter = $_GET['class_filter'] ?? '';
$section_filter = $_GET['section_filter'] ?? '';
$status_filter = $_GET['status_filter'] ?? '';

$query = "
    SELECT u.*, 
           c.id as class_id,
           c.class_name,
           sec.id as section_id,
           sec.section_name
    FROM users u 
    LEFT JOIN students s ON u.id = s.user_id 
    LEFT JOIN classes c ON s.class_id = c.id 
    LEFT JOIN sections sec ON s.section_id = sec.id 
    WHERE u.role = 'student'
";

$params = [];

if (!empty($search)) {
    $query .= " AND (u.id = ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR u.username LIKE ? OR u.email LIKE ?)";
    $search_term = "%$search%";
    $params = array_merge($params, [$search, $search_term, $search_term, $search_term, $search_term]);
}

if (!empty($class_filter)) {
    $query .= " AND s.class_id = ?";
    $params[] = $class_filter;
}

if (!empty($section_filter)) {
    $query .= " AND s.section_id = ?";
    $params[] = $section_filter;
}

if (!empty($status_filter)) {
    $query .= " AND u.status = ?";
    $params[] = $status_filter;
}

$query .= " ORDER BY c.class_name, sec.section_name, u.first_name, u.last_name";

// Get users
$users = [];
try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching students: " . $e->getMessage());
    $message = "Error fetching students: " . $e->getMessage();
    $message_type = "danger";
}

$classes = [];
try {
    $stmt = $pdo->prepare("SELECT id, class_name FROM classes ORDER BY class_name");
    $stmt->execute();
    $classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
}

$sections = [];
try {
    if (!empty($class_filter)) {
        $stmt = $pdo->prepare("SELECT id, section_name FROM sections WHERE class_id = ? ORDER BY section_name");
        $stmt->execute([$class_filter]);
    } else {
        $stmt = $pdo->prepare("SELECT id, section_name FROM sections ORDER BY section_name");
        $stmt->execute();
    }
    $sections = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching sections: " . $e->getMessage());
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
        
        .role-student { background-color: #6f42c1; color: white; }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <!-- Removed "Add New User" button and updated title -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">Manage Students</h2>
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
                    <h5 class="mb-3">Filter Students</h5>
                    <form method="GET" action="">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="search" placeholder="Search by name, username, or ID..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <!-- Added hidden inputs to preserve other filters when one filter changes -->
                            <div class="col-md-2">
                                <select class="form-select" name="class_filter" id="classFilter">
                                    <option value="">All Classes</option>
                                    <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" 
                                        <?php echo ($class_filter == $class['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select" name="section_filter" id="sectionFilter">
                                    <option value="">All Sections</option>
                                    <?php foreach ($sections as $section): ?>
                                    <option value="<?php echo $section['id']; ?>" 
                                        <?php echo ($section_filter == $section['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($section['section_name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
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

        <!-- Students Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover user-table" id="usersTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Photo</th>
                                        <!-- Moved ID column next to Photo -->
                                        <th>ID</th>
                                        <th>Username</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <!-- Separated class and section columns -->
                                        <th>Class</th>
                                        <th>Section</th>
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
                                                <!-- Moved ID cell next to Photo -->
                                                <td>
                                                    <strong><?php echo htmlspecialchars($user['id']); ?></strong>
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
                                                    <?php 
                                                    echo !empty($user['class_name']) ? htmlspecialchars($user['class_name']) : '<span class="text-muted">Not assigned</span>';
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    echo !empty($user['section_name']) ? htmlspecialchars($user['section_name']) : '<span class="text-muted">Not assigned</span>';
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
                                                        <a href="edit_user.php?id=<?php echo $user['id']; ?>&referrer=manage_students.php" 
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
                                                                   href="manage_students.php?action=update_status&id=<?php echo $user['id']; ?>&status=active">
                                                                    <i class="fas fa-check-circle text-success me-1"></i> Active
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item <?php echo $user['status'] == 'inactive' ? 'active' : ''; ?>" 
                                                                   href="manage_students.php?action=update_status&id=<?php echo $user['id']; ?>&status=inactive">
                                                                    <i class="fas fa-minus-circle text-secondary me-1"></i> Inactive
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item <?php echo $user['status'] == 'suspended' ? 'active' : ''; ?>" 
                                                                   href="manage_students.php?action=update_status&id=<?php echo $user['id']; ?>&status=suspended">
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
                                                                    <p>Are you sure you want to delete student <strong><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></strong>?</p>
                                                                    <p class="text-danger">This action cannot be undone. All student data will be permanently deleted.</p>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <a href="manage_students.php?action=delete&id=<?php echo $user['id']; ?>" 
                                                                       class="btn btn-danger">Delete</a>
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
                                            <td colspan="10" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fas fa-users fa-3x mb-3"></i>
                                                    <h5>No students found</h5>
                                                    <p>Try adjusting your filters.</p>
                                                </div>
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

        <!-- Statistics -->
        <div class="row mt-4">
            <div class="col-md-3 col-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <!-- Updated statistics to show only student-related data -->
                        <h5 class="card-title text-info"><?php echo count($users); ?></h5>
                        <p class="card-text">Total Students</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title text-success"><?php echo count(array_filter($users, fn($u) => $u['status'] === 'active')); ?></h5>
                        <p class="card-text">Active Students</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title text-secondary"><?php echo count(array_filter($users, fn($u) => $u['status'] === 'inactive')); ?></h5>
                        <p class="card-text">Inactive Students</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title text-danger"><?php echo count(array_filter($users, fn($u) => $u['status'] === 'suspended')); ?></h5>
                        <p class="card-text">Suspended Students</p>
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
    
    <!-- DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Initialize DataTables
        document.addEventListener('DOMContentLoaded', function() {
            $('#usersTable').DataTable({
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search students..."
                },
                pageLength: 25,
                order: [[1, 'asc']] // Sort by ID column (index 1)
            });

            document.getElementById('classFilter').addEventListener('change', function() {
                const classId = this.value;
                const sectionFilter = document.getElementById('sectionFilter');
                
                if (classId) {
                    // Reload page with selected class to update sections
                    const url = new URL(window.location);
                    url.searchParams.set('class_filter', classId);
                    url.searchParams.delete('section_filter'); // Reset section filter
                    window.location = url.toString();
                }
            });
        });
    </script>
</body>
</html>
