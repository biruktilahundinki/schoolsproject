<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/access_denied.php");
    exit();
}

// Set page title
$pageTitle = "Manage Contact Messages";

// Initialize database connection
try {
    $database = new Database();
    $pdo = $database->getConnection();
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Handle actions (delete, mark as read, etc.)
$successMessage = '';
$errorMessage = '';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $messageId = intval($_GET['id']);
    $action = $_GET['action'];
    
    try {
        switch ($action) {
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
                $stmt->execute([$messageId]);
                $successMessage = "Message deleted successfully!";
                break;
                
            case 'mark_read':
                $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
                $stmt->execute([$messageId]);
                $successMessage = "Message marked as read!";
                break;
                
            case 'mark_replied':
                $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'replied' WHERE id = ?");
                $stmt->execute([$messageId]);
                $successMessage = "Message marked as replied!";
                break;
                
            case 'mark_resolved':
                $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'resolved' WHERE id = ?");
                $stmt->execute([$messageId]);
                $successMessage = "Message marked as resolved!";
                break;
        }
        
        // Redirect to avoid form resubmission
        header("Location: manage_contact_messages.php?success=" . urlencode($successMessage));
        exit();
        
    } catch (PDOException $e) {
        error_log("Error processing contact message action: " . $e->getMessage());
        $errorMessage = "Error processing request: " . $e->getMessage();
    }
}

// Check for success message from redirect
if (isset($_GET['success'])) {
    $successMessage = $_GET['success'];
}

// Get filter parameters
$statusFilter = $_GET['status'] ?? 'all';
$searchTerm = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Build query with filters
$query = "SELECT cm.*, u.first_name, u.last_name, u.username 
          FROM contact_messages cm 
          LEFT JOIN users u ON cm.user_id = u.id 
          WHERE 1=1";
$params = [];

// Apply status filter
if ($statusFilter !== 'all') {
    $query .= " AND cm.status = ?";
    $params[] = $statusFilter;
}

// Apply search filter
if (!empty($searchTerm)) {
    $query .= " AND (cm.name LIKE ? OR cm.email LIKE ? OR cm.subject LIKE ? OR cm.message LIKE ?)";
    $searchParam = "%$searchTerm%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM contact_messages cm WHERE 1=1";
$countParams = [];

if ($statusFilter !== 'all') {
    $countQuery .= " AND cm.status = ?";
    $countParams[] = $statusFilter;
}

if (!empty($searchTerm)) {
    $countQuery .= " AND (cm.name LIKE ? OR cm.email LIKE ? OR cm.subject LIKE ? OR cm.message LIKE ?)";
    $searchParam = "%$searchTerm%";
    $countParams[] = $searchParam;
    $countParams[] = $searchParam;
    $countParams[] = $searchParam;
    $countParams[] = $searchParam;
}

try {
    $stmt = $pdo->prepare($countQuery);
    $stmt->execute($countParams);
    $totalMessages = $stmt->fetch()['total'];
    $totalPages = ceil($totalMessages / $limit);
} catch (PDOException $e) {
    $totalMessages = 0;
    $totalPages = 1;
    $errorMessage = "Error counting messages: " . $e->getMessage();
}

// Add ordering and pagination
$query .= " ORDER BY cm.created_at DESC LIMIT ? OFFSET ?";

// Fetch messages
try {
    $stmt = $pdo->prepare($query);
    
    // Bind all parameters with proper types
    $paramIndex = 1;
    
    // Bind status filter if applied
    if ($statusFilter !== 'all') {
        $stmt->bindValue($paramIndex++, $statusFilter, PDO::PARAM_STR);
    }
    
    // Bind search parameters if applied
    if (!empty($searchTerm)) {
        $searchParam = "%$searchTerm%";
        $stmt->bindValue($paramIndex++, $searchParam, PDO::PARAM_STR);
        $stmt->bindValue($paramIndex++, $searchParam, PDO::PARAM_STR);
        $stmt->bindValue($paramIndex++, $searchParam, PDO::PARAM_STR);
        $stmt->bindValue($paramIndex++, $searchParam, PDO::PARAM_STR);
    }
    
    // Bind LIMIT and OFFSET as integers
    $stmt->bindValue($paramIndex++, $limit, PDO::PARAM_INT);
    $stmt->bindValue($paramIndex, $offset, PDO::PARAM_INT);
    
    $stmt->execute();
    $messages = $stmt->fetchAll();
} catch (PDOException $e) {
    $messages = [];
    $errorMessage = "Error fetching messages: " . $e->getMessage();
    error_log("SQL Error: " . $e->getMessage());
    error_log("Query: " . $query);
}

// Get message statistics
$stats = [
    'total' => 0,
    'pending' => 0,
    'read_count' => 0,
    'replied' => 0,
    'resolved' => 0
];

try {
    $stmt = $pdo->query("
        SELECT 
            COUNT(*) as total,
            COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending,
            COUNT(CASE WHEN status = 'read' THEN 1 END) as read_count,
            COUNT(CASE WHEN status = 'replied' THEN 1 END) as replied,
            COUNT(CASE WHEN status = 'resolved' THEN 1 END) as resolved
        FROM contact_messages
    ");
    $stats = $stmt->fetch();
} catch (PDOException $e) {
    error_log("Error fetching contact message statistics: " . $e->getMessage());
}

// Status badge colors
$statusColors = [
    'pending' => 'warning',
    'read' => 'info',
    'replied' => 'primary',
    'resolved' => 'success'
];

// Status icons
$statusIcons = [
    'pending' => 'fas fa-clock',
    'read' => 'fas fa-eye',
    'replied' => 'fas fa-reply',
    'resolved' => 'fas fa-check-circle'
];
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
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            color: white;
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .filter-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--secondary-color);
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 15px;
            color: #dee2e6;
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
                <h2 class="h3 mb-4">Manage Contact Messages</h2>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $successMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $errorMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 col-6 mb-3">
                <div class="stats-card bg-primary">
                    <div class="stats-number"><?php echo $stats['total'] ?? 0; ?></div>
                    <div class="stats-label">Total Messages</div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-6 mb-3">
                <div class="stats-card bg-warning">
                    <div class="stats-number"><?php echo $stats['pending'] ?? 0; ?></div>
                    <div class="stats-label">Pending</div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-6 mb-3">
                <div class="stats-card bg-info">
                    <div class="stats-number"><?php echo $stats['read_count'] ?? 0; ?></div>
                    <div class="stats-label">Read</div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-6 mb-3">
                <div class="stats-card bg-primary">
                    <div class="stats-number"><?php echo $stats['replied'] ?? 0; ?></div>
                    <div class="stats-label">Replied</div>
                </div>
            </div>
            
            <div class="col-xl-2 col-md-4 col-6 mb-3">
                <div class="stats-card bg-success">
                    <div class="stats-number"><?php echo $stats['resolved'] ?? 0; ?></div>
                    <div class="stats-label">Resolved</div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="filter-card">
            <form method="GET" action="manage_contact_messages.php" class="row g-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">Filter by Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Messages</option>
                        <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="read" <?php echo $statusFilter === 'read' ? 'selected' : ''; ?>>Read</option>
                        <option value="replied" <?php echo $statusFilter === 'replied' ? 'selected' : ''; ?>>Replied</option>
                        <option value="resolved" <?php echo $statusFilter === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                    </select>
                </div>
                
                <div class="col-md-5">
                    <label for="search" class="form-label">Search Messages</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           placeholder="Search by name, email, subject, or message..." 
                           value="<?php echo htmlspecialchars($searchTerm); ?>">
                </div>
                
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i> Apply Filters
                    </button>
                    <a href="manage_contact_messages.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Messages List -->
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-envelope me-2"></i>
                    Contact Messages
                    <?php if ($statusFilter !== 'all' || !empty($searchTerm)): ?>
                        <small class="text-muted">
                            (Filtered: <?php echo count($messages); ?> of <?php echo $totalMessages; ?> messages)
                        </small>
                    <?php endif; ?>
                </h5>
                <div>
                    <span class="badge bg-primary"><?php echo $totalMessages; ?> Total</span>
                    <?php if ($stats['pending'] > 0): ?>
                        <span class="badge bg-warning"><?php echo $stats['pending']; ?> Pending</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card-body">
                <?php if (!empty($messages)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>From</th>
                                    <th>Subject</th>
                                    <th>Message Preview</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $message): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" 
                                                     alt="User" class="rounded-circle me-2" width="40" height="40">
                                                <div>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($message['name']); ?></div>
                                                    <small class="text-muted"><?php echo htmlspecialchars($message['email']); ?></small>
                                                    <?php if ($message['user_id']): ?>
                                                        <br><small class="text-info">
                                                            <i class="fas fa-user me-1"></i>
                                                            Registered User
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($message['subject']); ?></strong>
                                        </td>
                                        <td>
                                            <div class="text-muted">
                                                <?php echo htmlspecialchars(substr($message['message'], 0, 100)); ?>
                                                <?php if (strlen($message['message']) > 100): ?>...<?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $statusColors[$message['status']]; ?>">
                                                <i class="<?php echo $statusIcons[$message['status']]; ?> me-1"></i>
                                                <?php echo ucfirst($message['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo date('M j, Y', strtotime($message['created_at'])); ?><br>
                                                <?php echo date('g:i A', strtotime($message['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <!-- Added onclick handler to ensure view message link works -->
                                                <a href="view_contact_message.php?id=<?php echo $message['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="View Message"
                                                   onclick="window.location.href='view_contact_message.php?id=<?php echo $message['id']; ?>'; return false;">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                <?php if ($message['status'] === 'pending'): ?>
                                                    <a href="manage_contact_messages.php?action=mark_read&id=<?php echo $message['id']; ?>" 
                                                       class="btn btn-sm btn-outline-info" title="Mark as Read">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <a href="manage_contact_messages.php?action=delete&id=<?php echo $message['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('Are you sure you want to delete this message?')"
                                                   title="Delete Message">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav>
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                                            Previous
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($page < $totalPages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                                            Next
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h5>No Messages Found</h5>
                        <p>
                            <?php if ($statusFilter !== 'all' || !empty($searchTerm)): ?>
                                No messages match your current filters. 
                                <a href="manage_contact_messages.php">View all messages</a>
                            <?php else: ?>
                                No contact messages have been received yet.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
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
