<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin or director role


// Set page title
$pageTitle = "Manage Parents";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$successMessage = '';
$errorMessage = '';
$parents = [];
$totalParents = 0;

// Handle actions
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

// Handle delete action
if ($action === 'delete' && !empty($id)) {
    try {
        // Check if parent has linked students
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM parent_students WHERE parent_id = ?");
        $stmt->execute([$id]);
        $linkedStudents = $stmt->fetchColumn();
        
        if ($linkedStudents > 0) {
            $errorMessage = "Cannot delete parent with linked students. Please unlink students first.";
        } else {
            // Get user_id before deletion for logging
            $stmt = $pdo->prepare("SELECT user_id FROM parents WHERE id = ?");
            $stmt->execute([$id]);
            $parent = $stmt->fetch();
            
            if ($parent) {
                // Delete parent record
                $stmt = $pdo->prepare("DELETE FROM parents WHERE id = ?");
                $stmt->execute([$id]);
                
                // Also delete the user account
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$parent['user_id']]);
                
                $successMessage = "Parent account deleted successfully!";
                
                // Log activity
                logActivity("delete_parent", "parents", $id, null, null);
            }
        }
    } catch (PDOException $e) {
        error_log("Error deleting parent: " . $e->getMessage());
        $errorMessage = "Error deleting parent: " . $e->getMessage();
    }
}

// Handle status change
if ($action === 'toggle_status' && !empty($id)) {
    try {
        $stmt = $pdo->prepare("SELECT p.*, u.status FROM parents p JOIN users u ON p.user_id = u.id WHERE p.id = ?");
        $stmt->execute([$id]);
        $parent = $stmt->fetch();
        
        if ($parent) {
            $newStatus = $parent['status'] === 'active' ? 'inactive' : 'active';
            
            // Update user status
            $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $parent['user_id']]);
            
            $successMessage = "Parent status updated to " . $newStatus . "!";
            
            // Log activity
            logActivity("update_parent_status", "users", $parent['user_id'], null, null);
        }
    } catch (PDOException $e) {
        error_log("Error updating parent status: " . $e->getMessage());
        $errorMessage = "Error updating parent status: " . $e->getMessage();
    }
}

// Get parents data with search and filters
try {
    // Build base query
    $baseQuery = "
        SELECT p.*, u.username, u.email, u.status, u.created_at,
               COUNT(ps.student_id) as linked_students
        FROM parents p 
        LEFT JOIN users u ON p.user_id = u.id
        LEFT JOIN parent_students ps ON p.id = ps.parent_id 
    ";
    
    $whereConditions = [];
    $params = [];
    
    if (!empty($search)) {
        $whereConditions[] = "(p.first_name LIKE ? OR p.last_name LIKE ? OR p.phone LIKE ? OR u.email LIKE ? OR u.username LIKE ?)";
        $searchParam = "%$search%";
        array_push($params, $searchParam, $searchParam, $searchParam, $searchParam, $searchParam);
    }
    
    if (!empty($status_filter)) {
        $whereConditions[] = "u.status = ?";
        $params[] = $status_filter;
    }
    
    // Build WHERE clause
    $whereClause = "";
    if (!empty($whereConditions)) {
        $whereClause = " WHERE " . implode(" AND ", $whereConditions);
    }
    
    // Get total count first
    $countQuery = "SELECT COUNT(DISTINCT p.id) FROM parents p LEFT JOIN users u ON p.user_id = u.id" . $whereClause;
    $stmt = $pdo->prepare($countQuery);
    $stmt->execute($params);
    $totalParents = $stmt->fetchColumn();
    
    // Now get the paginated results
    $query = $baseQuery . $whereClause . " GROUP BY p.id ORDER BY p.first_name, p.last_name LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $parents = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error fetching parents: " . $e->getMessage());
    $errorMessage = "Error fetching parents data: " . $e->getMessage();
}

// Calculate pagination
$totalPages = ceil($totalParents / $limit);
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
        .page-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .filter-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .parent-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e9ecef;
        }
        
        .action-buttons .btn {
            margin-right: 5px;
            margin-bottom: 5px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box .form-control {
            padding-left: 40px;
        }
        
        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="h2 mb-2">Manage Parents</h1>
                    <p class="mb-0">View, manage, and monitor parent accounts in the system</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="add_parent.php" class="btn btn-light btn-lg">
                        <i class="fas fa-plus me-2"></i> Add New Parent
                    </a>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $successMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $errorMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $totalParents; ?></div>
                    <div class="stats-label">Total Parents</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-number">
                        <?php
                        $activeParents = 0;
                        foreach ($parents as $parent) {
                            if ($parent['status'] === 'active') $activeParents++;
                        }
                        echo $activeParents;
                        ?>
                    </div>
                    <div class="stats-label">Active Parents</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-number">
                        <?php
                        $linkedParents = 0;
                        foreach ($parents as $parent) {
                            if ($parent['linked_students'] > 0) $linkedParents++;
                        }
                        echo $linkedParents;
                        ?>
                    </div>
                    <div class="stats-label">Parents with Linked Students</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-number">
                        <?php
                        $totalLinked = 0;
                        foreach ($parents as $parent) {
                            $totalLinked += $parent['linked_students'];
                        }
                        echo $totalLinked;
                        ?>
                    </div>
                    <div class="stats-label">Total Student Links</div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="filter-card">
            <form method="GET" action="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" class="form-control" name="search" 
                                   value="<?php echo htmlspecialchars($search); ?>" 
                                   placeholder="Search parents by name, phone, email, or username...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i> Apply Filters
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Parents Table -->
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>Parent Accounts
                    <?php if (!empty($search) || !empty($status_filter)): ?>
                        <small class="text-muted">(Filtered results)</small>
                    <?php endif; ?>
                </h5>
                <div>
                    <span class="badge bg-primary"><?php echo $totalParents; ?> parents</span>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($parents)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Parent</th>
                                    <th>Contact Info</th>
                                    <th>Username/Email</th>
                                    <th>Linked Students</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($parents as $parent): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" 
                                                     alt="Parent" class="parent-avatar me-3">
                                                <div>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($parent['first_name'] . ' ' . $parent['last_name']); ?></div>
                                                    <small class="text-muted">ID: P<?php echo str_pad($parent['id'], 4, '0', STR_PAD_LEFT); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <div><i class="fas fa-phone me-1"></i> <?php echo htmlspecialchars($parent['phone']); ?></div>
                                                <?php if (!empty($parent['address'])): ?>
                                                    <div class="text-truncate" style="max-width: 200px;" 
                                                         title="<?php echo htmlspecialchars($parent['address']); ?>">
                                                        <i class="fas fa-map-marker-alt me-1"></i> 
                                                        <?php echo htmlspecialchars($parent['address']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <div><strong><?php echo htmlspecialchars($parent['username']); ?></strong></div>
                                                <div class="text-muted"><?php echo htmlspecialchars($parent['email']); ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $parent['linked_students'] > 0 ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo $parent['linked_students']; ?> student(s)
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $parent['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst($parent['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo date('M j, Y', strtotime($parent['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <!-- View/Edit -->
                                                <a href="edit_parent.php?parent_id=<?php echo $parent['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Edit Parent">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <!-- Link to Student -->
                                                <a href="link_parent_student.php?parent_id=<?php echo $parent['id']; ?>" 
                                                   class="btn btn-sm btn-outline-info" 
                                                   title="Link to Student">
                                                    <i class="fas fa-link"></i>
                                                </a>
                                                
                                                <!-- Toggle Status -->
                                                <a href="?action=toggle_status&id=<?php echo $parent['id']; ?>&<?php echo http_build_query($_GET); ?>" 
                                                   class="btn btn-sm btn-<?php echo $parent['status'] === 'active' ? 'warning' : 'success'; ?>" 
                                                   title="<?php echo $parent['status'] === 'active' ? 'Deactivate' : 'Activate'; ?>">
                                                    <i class="fas fa-<?php echo $parent['status'] === 'active' ? 'pause' : 'play'; ?>"></i>
                                                </a>
                                                
                                                <!-- Delete -->
                                                <?php if ($parent['linked_students'] == 0): ?>
                                                    <a href="?action=delete&id=<?php echo $parent['id']; ?>&<?php echo http_build_query($_GET); ?>" 
                                                       class="btn btn-sm btn-outline-danger" 
                                                       title="Delete Parent"
                                                       onclick="return confirm('Are you sure you want to delete this parent account? This action cannot be undone.')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <button class="btn btn-sm btn-outline-secondary" 
                                                            title="Cannot delete - has linked students" disabled>
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <h5>No Parents Found</h5>
                        <p>
                            <?php if (!empty($search) || !empty($status_filter)): ?>
                                No parents match your search criteria. 
                                <a href="manage_parents.php" class="text-decoration-none">Clear filters</a> to see all parents.
                            <?php else: ?>
                                No parent accounts have been created yet.
                                <a href="add_parent.php" class="text-decoration-none">Add the first parent</a> to get started.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Parents pagination">
                <ul class="pagination">
                    <!-- Previous Page -->
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" 
                           href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    </li>
                    
                    <!-- Page Numbers -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" 
                               href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <!-- Next Page -->
                    <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link" 
                           href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white">
                        <h6 class="card-title mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="add_parent.php" class="btn btn-primary w-100">
                                    <i class="fas fa-plus me-2"></i> Add New Parent
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="link_parent_student.php" class="btn btn-info w-100">
                                    <i class="fas fa-link me-2"></i> Link Parent to Student
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="../reports/parents_report.php" class="btn btn-success w-100">
                                    <i class="fas fa-download me-2"></i> Generate Report
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="dashboard.php" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                                </a>
                            </div>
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
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-focus search input
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.focus();
            }
        });
    </script>
</body>
</html>
