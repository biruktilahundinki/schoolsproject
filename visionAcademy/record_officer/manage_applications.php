<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has record officer role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_RECORD_OFFICER);

// Set page title
$pageTitle = "Manage Registration Applications";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Get filter and search parameters
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';
$page = (int)($_GET['page'] ?? 1);
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Build query based on filter
$whereClause = "WHERE 1=1";
$params = [];

if ($filter === 'pending') {
    $whereClause .= " AND ra.status = 'pending'";
} elseif ($filter === 'approved') {
    $whereClause .= " AND ra.status = 'approved'";
} elseif ($filter === 'rejected') {
    $whereClause .= " AND ra.status = 'rejected'";
} elseif ($filter === 'under_review') {
    $whereClause .= " AND ra.status = 'under_review'";
}

if (!empty($search)) {
    $whereClause .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR ra.full_name LIKE ? OR s.id LIKE ?)";
    $searchTerm = "%$search%";
    $params = [$searchTerm, $searchTerm, $searchTerm, $searchTerm];
}

$applications = [];
$totalApplications = 0;
$stats = [
    'pending' => 0,
    'under_review' => 0,
    'approved' => 0,
    'rejected' => 0,
    'total' => 0
];

$tableExists = false;
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'registration_applications'");
    $tableExists = $stmt->rowCount() > 0;
} catch (PDOException $e) {
    error_log("Error checking table: " . $e->getMessage());
}

if (!$tableExists) {
    $errorMessage = "The registration_applications table does not exist. Please run the SQL script first.";
} else {
    try {
        // Get statistics
        $stmt = $pdo->query("
            SELECT 
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'under_review' THEN 1 ELSE 0 END) as under_review,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                COUNT(*) as total
            FROM registration_applications
        ");
        $statsData = $stmt->fetch();
        $stats['pending'] = $statsData['pending'] ?? 0;
        $stats['under_review'] = $statsData['under_review'] ?? 0;
        $stats['approved'] = $statsData['approved'] ?? 0;
        $stats['rejected'] = $statsData['rejected'] ?? 0;
        $stats['total'] = $statsData['total'] ?? 0;
        
        // Get total count for pagination
        $countQuery = "SELECT COUNT(*) as total FROM registration_applications ra 
                       JOIN students s ON ra.student_id = s.id 
                       JOIN users u ON ra.user_id = u.id 
                       $whereClause";
        $stmt = $pdo->prepare($countQuery);
        $stmt->execute($params);
        $totalApplications = $stmt->fetch()['total'];
        
        // Get applications
        $query = "
            SELECT ra.*, u.first_name, u.last_name, u.email, s.id as student_id,
                   officer.first_name as officer_first_name, officer.last_name as officer_last_name
            FROM registration_applications ra
            JOIN students s ON ra.student_id = s.id
            JOIN users u ON ra.user_id = u.id
            LEFT JOIN users officer ON ra.officer_id = officer.id
            $whereClause
            ORDER BY ra.created_at DESC
            LIMIT $perPage OFFSET $offset
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $applications = $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Error fetching applications: " . $e->getMessage());
        $errorMessage = "Database error: " . $e->getMessage();
    }
}

// Calculate pagination
$totalPages = ceil($totalApplications / $perPage);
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
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #0dcaf0;
        }
        
        .page-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card.pending {
            border-left-color: var(--warning-color);
        }
        
        .stat-card.under-review {
            border-left-color: var(--info-color);
        }
        
        .stat-card.approved {
            border-left-color: var(--success-color);
        }
        
        .stat-card.rejected {
            border-left-color: var(--danger-color);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
            margin-top: 5px;
        }
        
        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
        }
        
        .filter-btn {
            padding: 8px 16px;
            border-radius: 6px;
            border: 1px solid #dee2e6;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        
        .filter-btn:hover {
            background: #f8f9fa;
        }
        
        .filter-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .application-table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }
        
        .table th {
            font-weight: 600;
            color: #333;
            padding: 15px;
            vertical-align: middle;
        }
        
        .table td {
            padding: 15px;
            vertical-align: middle;
        }
        
        .table tbody tr {
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.3s;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-under-review {
            background-color: #cfe2ff;
            color: #084298;
        }
        
        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
        
        .btn-view {
            background-color: var(--info-color);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-view:hover {
            background-color: #0bb5e0;
            color: white;
            text-decoration: none;
        }
        
        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .search-box input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        
        .search-box button {
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .search-box button:hover {
            background-color: #0b5ed7;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--secondary-color);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .pagination {
            margin-top: 20px;
            justify-content: center;
        }
        
        @media (max-width: 768px) {
            .stat-card {
                margin-bottom: 15px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .table {
                font-size: 0.9rem;
            }
            
            .table th, .table td {
                padding: 10px;
            }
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
            <h2 class="mb-2">
                <i class="fas fa-file-alt me-2"></i>Registration Applications
            </h2>
            <p class="mb-0">Review and manage student registration applications</p>
        </div>

        <!-- Added error message display -->
        <?php if (isset($errorMessage)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Error:</strong> <?php echo htmlspecialchars($errorMessage); ?>
                <?php if (!$tableExists): ?>
                    <hr>
                    <p class="mb-0">
                        <strong>Solution:</strong> Please run the SQL script located at 
                        <code>database/registration_applications.sql</code> to create the required table.
                    </p>
                <?php endif; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6">
                <a href="?filter=all" class="text-decoration-none">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats['total']; ?></div>
                        <div class="stat-label">Total Applications</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="?filter=pending" class="text-decoration-none">
                    <div class="stat-card pending">
                        <div class="stat-number"><?php echo $stats['pending']; ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="?filter=under_review" class="text-decoration-none">
                    <div class="stat-card under-review">
                        <div class="stat-number"><?php echo $stats['under_review']; ?></div>
                        <div class="stat-label">Under Review</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="?filter=approved" class="text-decoration-none">
                    <div class="stat-card approved">
                        <div class="stat-number"><?php echo $stats['approved']; ?></div>
                        <div class="stat-label">Approved</div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="filter-section">
            <div class="search-box">
                <form method="GET" action="" style="display: flex; gap: 10px; width: 100%;">
                    <input type="text" name="search" placeholder="Search by name, student ID, or email..." 
                           value="<?php echo htmlspecialchars($search); ?>" style="flex: 1;">
                    <!-- Preserved filter when searching -->
                    <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                    <button type="submit">
                        <i class="fas fa-search me-1"></i>Search
                    </button>
                </form>
            </div>
            
            <div style="margin-top: 15px;">
                <strong>Filter by Status:</strong><br>
                <!-- Improved filter button styling and made them proper links -->
                <a href="?filter=all<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                   class="filter-btn <?php echo $filter === 'all' ? 'active' : ''; ?>" 
                   style="text-decoration: none; display: inline-block;">
                    All Applications
                </a>
                <a href="?filter=pending<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                   class="filter-btn <?php echo $filter === 'pending' ? 'active' : ''; ?>" 
                   style="text-decoration: none; display: inline-block;">
                    Pending
                </a>
                <a href="?filter=under_review<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                   class="filter-btn <?php echo $filter === 'under_review' ? 'active' : ''; ?>" 
                   style="text-decoration: none; display: inline-block;">
                    Under Review
                </a>
                <a href="?filter=approved<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                   class="filter-btn <?php echo $filter === 'approved' ? 'active' : ''; ?>" 
                   style="text-decoration: none; display: inline-block;">
                    Approved
                </a>
                <a href="?filter=rejected<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                   class="filter-btn <?php echo $filter === 'rejected' ? 'active' : ''; ?>" 
                   style="text-decoration: none; display: inline-block;">
                    Rejected
                </a>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="application-table">
            <?php if (!empty($applications)): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Student ID</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($app['student_id']); ?></td>
                                    <td><?php echo htmlspecialchars($app['email']); ?></td>
                                    <td><?php echo htmlspecialchars($app['phone']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo str_replace('_', '-', $app['status']); ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $app['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($app['created_at'])); ?></td>
                                    <td>
                                        <a href="view_application.php?id=<?php echo $app['id']; ?>" class="btn-view">
                                            <i class="fas fa-eye me-1"></i>View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=1&filter=<?php echo $filter; ?>&search=<?php echo urlencode($search); ?>">First</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&filter=<?php echo $filter; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&filter=<?php echo $filter; ?>&search=<?php echo urlencode($search); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&filter=<?php echo $filter; ?>&search=<?php echo urlencode($search); ?>">Next</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $totalPages; ?>&filter=<?php echo $filter; ?>&search=<?php echo urlencode($search); ?>">Last</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h5>No Applications Found</h5>
                    <p>There are no registration applications matching your criteria.</p>
                    <!-- Added helpful message when no applications exist -->
                    <?php if ($stats['total'] == 0 && $tableExists): ?>
                        <p class="text-muted">Students can submit applications from their dashboard.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
