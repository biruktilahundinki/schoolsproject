<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
// MODIFIED: Removed ROLE_RECORD_OFFICER as it's not in constants.php from previous context
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR,]);

// Set page title
$pageTitle = "Manage Teachers";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
// MODIFIED: Removed initial assignments for teachers, classes, successMessage, errorMessage
$action = $_GET['action'] ?? '';
$editId = $_GET['id'] ?? '';
// ADDED: Search functionality
$search = $_GET['search'] ?? '';
// ADDED: Pagination
$page = $_GET['page'] ?? 1;
$limit = 10; // Items per page
$offset = ($page - 1) * $limit;

$successMessage = '';
$errorMessage = '';
$editTeacher = null;
$teachers = []; // Moved here for clarity
$allTeachers = []; // For dropdowns
$classes = []; // For assignment tab

// ADD NEW TEACHER
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $dateOfBirth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $qualifications = trim($_POST['qualifications']);
    $dateOfHire = $_POST['date_of_hire'];
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->rowCount() > 0) {
            $errorMessage = "Username or email already exists.";
            $pdo->rollBack();
        } else {
            $hashedPassword = password_hash('teacher123', PASSWORD_DEFAULT); // Default password
            
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password, role, first_name, last_name, status)
                VALUES (?, ?, ?, 'teacher', ?, ?, 'active')
            ");
            $stmt->execute([$username, $email, $hashedPassword, $firstName, $lastName]);
            
            $userId = $pdo->lastInsertId();
            
            // Removed teacher_id column - now only using id from 'teachers' table
            $stmt = $pdo->prepare("
                INSERT INTO teachers (user_id, date_of_birth, gender, address, phone, qualifications, date_of_hire)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$userId, $dateOfBirth, $gender, $address, $phone, $qualifications, $dateOfHire]);
            
            $pdo->commit();
            $successMessage = "Teacher added successfully! Default password: teacher123";
            
            // Log the activity
            logActivity("add_teacher", "teachers", null, null, [
                'first_name' => $firstName,
                'last_name' => $lastName
            ]);
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error adding teacher: " . $e->getMessage());
        $errorMessage = "Error adding teacher. Please try again.";
    }
} 
// UPDATE TEACHER
elseif ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // MODIFIED: Changed POST variable name from 'teacher_id' to 'id' for consistency with editId
    $id = $_POST['id']; 
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    // MODIFIED: Removed teacher_code from the update form processing
    $dateOfBirth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $qualifications = trim($_POST['qualifications']);
    $dateOfHire = $_POST['date_of_hire'];
    $status = $_POST['status'];
    
    try {
        $pdo->beginTransaction();
        
        // Get user ID for this teacher
        $stmt = $pdo->prepare("SELECT user_id FROM teachers WHERE id = ?");
        $stmt->execute([$id]);
        $teacher = $stmt->fetch();
        
        if ($teacher) {
            $userId = $teacher['user_id'];
            
            // Update user account
            $stmt = $pdo->prepare("
                UPDATE users 
                SET first_name = ?, last_name = ?, email = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([$firstName, $lastName, $email, $status, $userId]);
            
            // Update teacher profile
            $stmt = $pdo->prepare("
                UPDATE teachers 
                SET date_of_birth = ?, gender = ?, address = ?, 
                    phone = ?, qualifications = ?, date_of_hire = ?
                WHERE id = ?
            ");
            $stmt->execute([$dateOfBirth, $gender, $address, $phone, $qualifications, $dateOfHire, $id]);
            
            $pdo->commit();
            $successMessage = "Teacher updated successfully!";
            
            // Set the action and editId to stay in edit mode
            $action = 'edit';
            $editId = $id;
            
            // Log the activity
            logActivity("update_teacher", "teachers", $id, null, [
                'first_name' => $firstName,
                'last_name' => $lastName
            ]);
        } else {
            $errorMessage = "Teacher not found.";
            $pdo->rollBack();
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error updating teacher: " . $e->getMessage());
        $errorMessage = "Error updating teacher. Please try again.";
    }
}
// DELETE TEACHER
elseif (isset($_POST['delete_teacher'])) { // Moved delete logic here
    // DELETE TEACHER (soft delete by setting status to inactive)
    $id = $_POST['teacher_id'];
    
    try {
        // Get user ID for this teacher
        $stmt = $pdo->prepare("SELECT user_id FROM teachers WHERE id = ?");
        $stmt->execute([$id]);
        $teacher = $stmt->fetch();
        
        if ($teacher) {
            $userId = $teacher['user_id'];
            
            // Set user status to inactive
            $stmt = $pdo->prepare("UPDATE users SET status = 'inactive' WHERE id = ?");
            $stmt->execute([$userId]);
            
            $successMessage = "Teacher deleted successfully!";
            
            // Log the activity
            logActivity("delete_teacher", "teachers", $id, null, null);
        } else {
            $errorMessage = "Teacher not found.";
        }
    } catch (PDOException $e) {
        error_log("Error deleting teacher: " . $e->getMessage());
        $errorMessage = "Error deleting teacher. Please try again.";
    }
}
// ASSIGN CLASS TO TEACHER
elseif (isset($_POST['assign_class'])) { // Changed from action === 'assign_class' to check POST
    // Assign class to teacher
    $teacherId = $_POST['teacher_id'];
    $classId = $_POST['class_id'];
    
    try {
        $stmt = $pdo->prepare("UPDATE classes SET class_teacher_id = ? WHERE id = ?");
        $stmt->execute([$teacherId, $classId]);
        
        $successMessage = "Class assigned to teacher successfully!";
        
        // Log the activity
        logActivity("assign_class", "classes", $classId, null, [
            'teacher_id' => $teacherId,
            'class_id' => $classId
        ]);
    } catch (PDOException $e) {
        error_log("Error assigning class: " . $e->getMessage());
        $errorMessage = "Error assigning class. Please try again.";
    }
}

// GET TEACHERS LIST (with search and pagination)
try {
    $query = "
        SELECT t.id, u.first_name, u.last_name, u.email, u.status, u.username, t.phone,
               t.qualifications, c.class_name, c.class_numeric
        FROM teachers t
        LEFT JOIN users u ON t.user_id = u.id
        LEFT JOIN classes c ON c.class_teacher_id = t.id
    ";
    
    $params = [];
    if (!empty($search)) {
        $query .= " WHERE u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.username LIKE ?";
        $searchParam = "%$search%";
        $params = [$searchParam, $searchParam, $searchParam, $searchParam];
    }
    
    $query .= " ORDER BY u.last_name, u.first_name LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $teachers = $stmt->fetchAll();
    
    // Get total count for pagination
    $countQuery = "SELECT COUNT(*) FROM teachers t LEFT JOIN users u ON t.user_id = u.id";
    if (!empty($search)) {
        $countQuery .= " WHERE u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.username LIKE ?";
    }
    
    $stmt = $pdo->prepare($countQuery);
    $stmt->execute(!empty($search) ? [$searchParam, $searchParam, $searchParam, $searchParam] : []);
    $totalTeachers = $stmt->fetchColumn();
    $totalPages = ceil($totalTeachers / $limit);

} catch (PDOException $e) {
    error_log("Error fetching teachers: " . $e->getMessage());
    $errorMessage = "Error loading teachers. Please try again.";
}

// GET TEACHER FOR EDIT
if (($action === 'edit' && !empty($editId)) || (isset($_POST['update_teacher']) && !empty($editId))) {
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, u.username, u.email, u.first_name, u.last_name, u.status
            FROM teachers t
            LEFT JOIN users u ON t.user_id = u.id
            WHERE t.id = ?
        ");
        $stmt->execute([$editId]);
        $editTeacher = $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching teacher data: " . $e->getMessage());
        $errorMessage = "Error loading teacher data. Please try again.";
    }
}

// FETCH ALL CLASSES FOR ASSIGNMENT TAB (REMOVED FROM ORIGINAL AND PLACED HERE)
try {
    // MODIFIED: Changed query to fetch only necessary columns for the assignment modal and form
    $stmt = $pdo->query("
        SELECT c.id, c.class_name, c.class_numeric,
               t.id AS assigned_teacher_id, u.first_name, u.last_name
        FROM classes c
        LEFT JOIN teachers t ON c.class_teacher_id = t.id
        LEFT JOIN users u ON t.user_id = u.id
        ORDER BY c.class_numeric, c.class_name
    ");
    $classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
    // No $errorMessage here as this is not critical for the page to load
}

// GET ALL TEACHERS FOR DROPDOWN (REMOVED FROM ORIGINAL AND PLACED HERE)
$allTeachers = [];
try {
    $stmt = $pdo->prepare("
        SELECT t.id, t.id as teacher_id, u.first_name, u.last_name, u.status, t.phone
        FROM teachers t
        LEFT JOIN users u ON t.user_id = u.id
        WHERE u.status = 'active'
        ORDER BY u.first_name, u.last_name
    ");
    $stmt->execute();
    $allTeachers = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching all teachers: " . $e->getMessage());
}

// Function to get status badge class
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'active': return 'success';
        case 'inactive': return 'secondary';
        case 'suspended': return 'danger';
        default: return 'secondary';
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
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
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
        
        .management-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .management-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .teacher-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
        }
        
        .teacher-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }
        
        .teacher-photo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #f8f9fa;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .status-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }
        
        .action-buttons .btn {
            margin-right: 5px;
            margin-bottom: 5px;
        }
        
        .form-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .teacher-table {
            margin-bottom: 0;
        }
        
        .teacher-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-top: none;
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
        
        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: var(--secondary-color);
            font-weight: 500;
            padding: 0.75rem 1.25rem;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
            background: transparent;
        }
        
        .nav-tabs .nav-link:hover {
            border-bottom-color: #dee2e6;
        }
        
        .pagination-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        
        @media (max-width: 768px) {
            .action-buttons .btn {
                width: 100%;
                margin-right: 0;
            }
            
            .teacher-photo {
                width: 80px;
                height: 80px;
            }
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
                <h2 class="h3 mb-4">Teacher Management</h2>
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

        <div class="management-container">
            <div class="management-header">
                <h4 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Teacher Management</h4>
                <p class="mb-0">Manage teacher profiles, assignments, and information</p>
            </div>

            <div class="p-4">
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo $totalTeachers ?? 0; ?></div>
                            <div class="stats-label">Total Teachers</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card">
                            <div class="stats-number">
                                <?php echo count(array_filter($teachers, function($t) { return $t['status'] === 'active'; })); ?>
                            </div>
                            <div class="stats-label">Active Teachers</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card">
                            <div class="stats-number">
                                <?php echo count(array_filter($classes, function($c) { return !empty($c['class_teacher_id']); })); ?>
                            </div>
                            <div class="stats-label">Assigned Classes</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stats-card">
                            <div class="stats-number">
                                <?php echo count(array_filter($classes, function($c) { return empty($c['class_teacher_id']); })); ?>
                            </div>
                            <div class="stats-label">Unassigned Classes</div>
                        </div>
                    </div>
                </div>

                <!-- Tabs for different management sections -->
                <ul class="nav nav-tabs mb-4" id="teacherTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo ($action !== 'edit' && !isset($_POST['update_teacher']) && $action !== 'add') ? 'active' : ''; ?>" 
                                id="teachers-tab" data-bs-toggle="tab" data-bs-target="#teachers" type="button" role="tab">
                            <i class="fas fa-list me-1"></i> All Teachers
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo ($action === 'edit' || isset($_POST['update_teacher']) || $action === 'add') ? 'active' : ''; ?>" 
                                id="add-teacher-tab" data-bs-toggle="tab" data-bs-target="#add-teacher" type="button" role="tab">
                            <i class="fas <?php echo ($action === 'edit' || isset($_POST['update_teacher'])) ? 'fa-edit' : 'fa-plus'; ?> me-1"></i> 
                            <?php echo ($action === 'edit' || isset($_POST['update_teacher'])) ? 'Edit Teacher' : 'Add New Teacher'; ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="assign-class-tab" data-bs-toggle="tab" data-bs-target="#assign-class" type="button" role="tab">
                            <i class="fas fa-tasks me-1"></i> Assign Classes
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="teacherTabsContent">
                    <!-- All Teachers Tab -->
                    <div class="tab-pane fade <?php echo ($action !== 'edit' && !isset($_POST['update_teacher']) && $action !== 'add') ? 'show active' : ''; ?>" 
                         id="teachers" role="tabpanel">
                        <!-- ADDED: Search bar -->
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <form method="GET" action="">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="search" placeholder="Search teachers by name, email, or username..." value="<?php echo htmlspecialchars($search); ?>">
                                        <button class="btn btn-outline-primary" type="submit">Search</button>
                                        <a href="manage_teachers.php" class="btn btn-outline-secondary">Clear</a>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="?action=add" class="btn btn-primary" data-bs-toggle="tab" data-bs-target="#add-teacher">
                                    <i class="fas fa-plus me-1"></i> Add New Teacher
                                </a>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover teacher-table" id="teachersTable">
                                <thead>
                                    <tr>
                                        <th>Teacher</th>
                                        <!-- MODIFIED: Removed Teacher ID from table header -->
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Assigned Class</th>
                                        <th>Status</th>
                                        <th class="no-print">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($teachers)): ?>
                                        <?php foreach ($teachers as $teacher): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
                                                             alt="Teacher" class="teacher-photo me-3">
                                                        <div>
                                                            <div class="fw-bold"><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?></div>
                                                            <div class="small text-muted">
                                                                <?php echo !empty($teacher['qualifications']) ? htmlspecialchars($teacher['qualifications']) : 'No qualifications specified'; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <!-- MODIFIED: Removed Teacher ID column -->
                                                <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                                                <td><?php echo !empty($teacher['phone']) ? htmlspecialchars($teacher['phone']) : 'N/A'; ?></td>
                                                <td>
                                                    <?php if (!empty($teacher['class_name'])): ?>
                                                        <?php echo htmlspecialchars($teacher['class_name'] . ' (Grade ' . $teacher['class_numeric'] . ')'); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">Not assigned</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo getStatusBadgeClass($teacher['status']); ?> status-badge">
                                                        <?php echo ucfirst($teacher['status']); ?>
                                                    </span>
                                                </td>
                                                <td class="action-buttons">
                                                    <a href="?action=edit&id=<?php echo $teacher['id']; ?>" class="btn btn-sm btn-outline-primary" data-bs-toggle="tab" data-bs-target="#add-teacher">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $teacher['id']; ?>">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </td>
                                            </tr>
                                            
                                            <!-- Delete Confirmation Modal -->
                                            <div class="modal fade" id="deleteModal<?php echo $teacher['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Confirm Delete</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Are you sure you want to delete <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>?</p>
                                                            <p class="text-danger"><small>This action cannot be undone. The teacher account will be deactivated.</small></p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <form method="POST" style="display: inline;">
                                                                <input type="hidden" name="teacher_id" value="<?php echo $teacher['id']; ?>">
                                                                <button type="submit" name="delete_teacher" class="btn btn-danger">Delete</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4"> <!-- Adjusted colspan -->
                                                <div class="empty-state">
                                                    <i class="fas fa-chalkboard-teacher"></i>
                                                    <h5>No Teachers Found</h5>
                                                    <p>There are no teachers in the system yet.</p>
                                                    <a href="#add-teacher" class="btn btn-primary" data-bs-toggle="tab">
                                                        <i class="fas fa-plus me-1"></i> Add First Teacher
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- ADDED: Pagination -->
                        <?php if ($totalTeachers > $limit): ?>
                            <div class="pagination-container">
                                <ul class="pagination">
                                    <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">Previous</a>
                                    </li>
                                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                        <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">Next</a>
                                    </li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Add/Edit Teacher Tab -->
                    <div class="tab-pane fade <?php echo ($action === 'edit' || isset($_POST['update_teacher']) || $action === 'add') ? 'show active' : ''; ?>" 
                         id="add-teacher" role="tabpanel">
                        <div class="form-section">
                            <h5 class="mb-4"><?php echo ($action === 'edit' || isset($_POST['update_teacher'])) ? 'Edit Teacher' : 'Add New Teacher'; ?></h5>
                            
                            <?php if ($action === 'edit' || isset($_POST['update_teacher'])): ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    You are currently editing: <strong><?php echo htmlspecialchars($editTeacher['first_name'] . ' ' . $editTeacher['last_name']); ?></strong>
                                    <a href="manage_teachers.php" class="btn btn-sm btn-outline-primary ms-3">
                                        <i class="fas fa-plus me-1"></i> Add New Teacher Instead
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="?action=<?php echo ($action === 'edit' || isset($_POST['update_teacher'])) ? 'edit' : 'add'; ?>">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label">First Name *</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" 
                                               value="<?php echo htmlspecialchars($editTeacher['first_name'] ?? ''); ?>" required>
                                    </div>
                                    <!-- MODIFIED: Removed Teacher ID input -->
                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                               value="<?php echo htmlspecialchars($editTeacher['last_name'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="username" class="form-label">Username *</label>
                                        <input type="text" class="form-control" id="username" name="username" 
                                               value="<?php echo htmlspecialchars($editTeacher['username'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($editTeacher['email'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="<?php echo htmlspecialchars($editTeacher['phone'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                                               value="<?php echo htmlspecialchars($editTeacher['date_of_birth'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="gender" class="form-label">Gender</label>
                                        <select class="form-select" id="gender" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo (isset($editTeacher['gender']) && $editTeacher['gender'] === 'male') ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo (isset($editTeacher['gender']) && $editTeacher['gender'] === 'female') ? 'selected' : ''; ?>>Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="date_of_hire" class="form-label">Date of Hire</label>
                                        <input type="date" class="form-control" id="date_of_hire" name="date_of_hire" 
                                               value="<?php echo htmlspecialchars($editTeacher['date_of_hire'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($editTeacher['address'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="qualifications" class="form-label">Qualifications</label>
                                    <textarea class="form-control" id="qualifications" name="qualifications" rows="2"><?php echo htmlspecialchars($editTeacher['qualifications'] ?? ''); ?></textarea>
                                </div>
                                
                                <?php if ($action === 'edit' || isset($_POST['update_teacher'])): ?>
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="active" <?php echo ($editTeacher['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                            <option value="inactive" <?php echo ($editTeacher['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                            <option value="suspended" <?php echo ($editTeacher['status'] === 'suspended') ? 'selected' : ''; ?>>Suspended</option>
                                        </select>
                                    </div>
                                    
                                    <input type="hidden" name="id" value="<?php echo $editId; ?>">
                                    <button type="submit" name="update_teacher" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Update Teacher
                                    </button>
                                    <a href="manage_teachers.php" class="btn btn-secondary" data-bs-toggle="tab" data-bs-target="#teachers">
                                        <i class="fas fa-times me-1"></i> Cancel Edit
                                    </a>
                                <?php else: ?>
                                    <button type="submit" name="add_teacher" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i> Add Teacher
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>

                    <!-- Assign Classes Tab -->
                    <div class="tab-pane fade" id="assign-class" role="tabpanel">
                        <div class="form-section">
                            <h5 class="mb-4">Assign Classes to Teachers</h5>
                            
                            <?php if (!empty($classes)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Class</th>
                                                <th>Current Teacher</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($classes as $class): ?>
                                                <tr>
                                                    <td>
                                                        <div class="fw-bold"><?php echo htmlspecialchars($class['class_name']); ?></div>
                                                        <div class="small text-muted">Grade <?php echo htmlspecialchars($class['class_numeric']); ?></div>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($class['first_name'])): ?>
                                                            <?php echo htmlspecialchars($class['first_name'] . ' ' . $class['last_name']); ?>
                                                            <small class="text-muted">ID: <?php echo htmlspecialchars($class['assigned_teacher_id']); ?></small>
                                                        <?php else: ?>
                                                            <span class="text-muted">Not assigned</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#assignModal<?php echo $class['id']; ?>">
                                                            <i class="fas fa-user-edit"></i> Assign Teacher
                                                        </button>
                                                    </td>
                                                </tr>
                                                
                                                <!-- Assign Teacher Modal -->
                                                <div class="modal fade" id="assignModal<?php echo $class['id']; ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Assign Teacher to <?php echo htmlspecialchars($class['class_name']); ?></h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form method="POST">
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label for="teacher_id_<?php echo $class['id']; ?>" class="form-label">Select Teacher</label>
                                                                        <select class="form-select" id="teacher_id_<?php echo $class['id']; ?>" name="teacher_id" required>
                                                                            <option value="">Select a teacher...</option>
                                                                            <?php foreach ($allTeachers as $teacher): // Use $allTeachers for dropdown ?>
                                                                                <?php if ($teacher['status'] === 'active'): ?>
                                                                                    <option value="<?php echo $teacher['id']; ?>" <?php echo ($class['class_teacher_id'] == $teacher['id']) ? 'selected' : ''; ?>>
                                                                                        <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>
                                                                                        <!-- MODIFIED: Displaying teacher id from allTeachers -->
                                                                                        (ID: <?php echo htmlspecialchars($teacher['id']); ?>) 
                                                                                    </option>
                                                                                <?php endif; ?>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <input type="hidden" name="class_id" value="<?php echo $class['id']; ?>">
                                                                    <button type="submit" name="assign_class" class="btn btn-primary">Assign</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-school"></i>
                                    <h5>No Classes Found</h5>
                                    <p>There are no classes in the system yet.</p>
                                    <a href="manage_classes.php" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i> Add Classes
                                    </a>
                                </div>
                            <?php endif; ?>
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
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize DataTable
            $('#teachersTable').DataTable({
                responsive: true,
                // MODIFIED: Removed pageLength and lengthMenu options to rely on custom pagination
                // pageLength: 10,
                // lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                searching: false, // Disable DataTables search, use custom search
                info: false, // Hide info about showing X entries
                paging: false, // Disable DataTables pagination
                ordering: false, // Disable DataTables sorting
                columnDefs: [
                    { targets: 'no-print', orderable: false } // Ensure actions column is not sortable
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search teachers..."
                }
            });
            
            // Auto-generate username from first and last name
            const firstNameInput = document.getElementById('first_name');
            const lastNameInput = document.getElementById('last_name');
            const usernameInput = document.getElementById('username');
            
            if (firstNameInput && lastNameInput && usernameInput) {
                function generateUsername() {
                    // Only auto-generate if the username field is empty or matches the original one for editing
                    // MODIFIED: Simplified condition to check if username input is empty
                    if (!usernameInput.value) { 
                        const firstName = firstNameInput.value.toLowerCase().trim().replace(/\s+/g, '');
                        const lastName = lastNameInput.value.toLowerCase().trim().replace(/\s+/g, '');
                        
                        if (firstName && lastName) {
                            usernameInput.value = firstName.charAt(0) + lastName;
                        }
                    }
                }
                
                firstNameInput.addEventListener('blur', generateUsername);
                lastNameInput.addEventListener('blur', generateUsername);
                // Also trigger on input to provide real-time suggestion
                firstNameInput.addEventListener('input', generateUsername);
                lastNameInput.addEventListener('input', generateUsername);
            }
            
            // Show appropriate tab based on URL parameters or form submission
            <?php if (($action === 'edit' || isset($_POST['update_teacher'])) && !empty($editId)): ?>
                // Switch to edit tab if editing
                const editTab = new bootstrap.Tab(document.getElementById('add-teacher-tab'));
                editTab.show();
            <?php elseif ($action === 'add'): ?>
                // Switch to add tab if adding
                const addTab = new bootstrap.Tab(document.getElementById('add-teacher-tab'));
                addTab.show();
            <?php endif; ?>
        });
    </script>
</body>
</html>
