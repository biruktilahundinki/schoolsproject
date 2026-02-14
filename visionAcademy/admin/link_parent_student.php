<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_RECORD_OFFICER]);

$pageTitle = "Link Parent to Student";

$database = new Database();
$pdo = $database->getConnection();

$parent_id = $_GET['parent_id'] ?? '';
$student_id = $_GET['student_id'] ?? '';
$student_phone = $_GET['student_phone'] ?? '';
$parent_search = $_GET['parent_search'] ?? '';
$student_search = $_GET['student_search'] ?? '';
$message = '';
$messageType = '';
$parent = null;
$student = null;
$existingLink = null;
$searchResults = [
    'parents' => [],
    'students' => []
];

// Search for parents
if (!empty($parent_search)) {
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, 
                   COUNT(ps.student_id) as linked_students,
                   u.username
            FROM parents p 
            LEFT JOIN parent_students ps ON p.id = ps.parent_id 
            LEFT JOIN users u ON p.user_id = u.id
            WHERE (p.first_name LIKE ? OR p.last_name LIKE ? OR p.phone LIKE ? OR p.email LIKE ?)
            AND p.status = 'active'
            GROUP BY p.id 
            ORDER BY p.first_name, p.last_name 
            LIMIT 10
        ");
        $searchTerm = "%$parent_search%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        $searchResults['parents'] = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error searching parents: " . $e->getMessage());
    }
}

// Search for students
if (!empty($student_search)) {
    try {
        $stmt = $pdo->prepare("
            SELECT s.id, u.first_name, u.last_name, u.email,
                   c.class_name, sec.section_name,
                   s.guardian_name, s.guardian_phone, s.guardian_relation
            FROM students s 
            JOIN users u ON s.user_id = u.id 
            LEFT JOIN classes c ON s.class_id = c.id 
            LEFT JOIN sections sec ON s.section_id = sec.id 
            WHERE (u.first_name LIKE ? OR u.last_name LIKE ? OR s.guardian_phone LIKE ? OR u.email LIKE ?)
            AND u.status = 'active'
            ORDER BY u.first_name, u.last_name 
            LIMIT 10
        ");
        $searchTerm = "%$student_search%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        $searchResults['students'] = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error searching students: " . $e->getMessage());
    }
}

// Get parent details
if (!empty($parent_id)) {
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, u.username,
                   COUNT(ps.student_id) as linked_students
            FROM parents p 
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN parent_students ps ON p.id = ps.parent_id 
            WHERE p.id = ?
            GROUP BY p.id
        ");
        $stmt->execute([$parent_id]);
        $parent = $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching parent: " . $e->getMessage());
    }
}

// Get student details
if (!empty($student_id)) {
    try {
        $stmt = $pdo->prepare("
            SELECT s.id, u.first_name, u.last_name, u.email,
                   c.class_name, sec.section_name,
                   s.guardian_name, s.guardian_phone, s.guardian_relation
            FROM students s 
            JOIN users u ON s.user_id = u.id 
            LEFT JOIN classes c ON s.class_id = c.id 
            LEFT JOIN sections sec ON s.section_id = sec.id 
            WHERE s.id = ?
        ");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();

        if ($student && $parent) {
            $stmt = $pdo->prepare("SELECT * FROM parent_students WHERE parent_id = ? AND student_id = ?");
            $stmt->execute([$parent_id, $student['id']]);
            $existingLink = $stmt->fetch();
        }
    } catch (PDOException $e) {
        error_log("Error fetching student: " . $e->getMessage());
    }
}

// Search for student by guardian phone
if (!empty($student_phone) && $parent) {
    try {
        $stmt = $pdo->prepare("
            SELECT s.id, u.first_name, u.last_name, u.email,
                   c.class_name, sec.section_name,
                   s.guardian_name, s.guardian_phone, s.guardian_relation
            FROM students s 
            JOIN users u ON s.user_id = u.id 
            LEFT JOIN classes c ON s.class_id = c.id 
            LEFT JOIN sections sec ON s.section_id = sec.id 
            WHERE s.guardian_phone = ?
            AND u.status = 'active'
        ");
        $stmt->execute([$student_phone]);
        $student = $stmt->fetch();

        if ($student) {
            $stmt = $pdo->prepare("SELECT * FROM parent_students WHERE parent_id = ? AND student_id = ?");
            $stmt->execute([$parent_id, $student['id']]);
            $existingLink = $stmt->fetch();
        }
    } catch (PDOException $e) {
        error_log("Error fetching student by phone: " . $e->getMessage());
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['link_parent_student'])) {
    $parent_id = $_POST['parent_id'];
    $student_id = $_POST['student_id'];
    $relationship = $_POST['relationship'];
    $is_primary = isset($_POST['is_primary']) ? 1 : 0;

    try {
        $stmt = $pdo->prepare("SELECT id FROM parent_students WHERE parent_id = ? AND student_id = ?");
        $stmt->execute([$parent_id, $student_id]);
        
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->prepare("
                UPDATE parent_students 
                SET relationship = ?, is_primary = ?
                WHERE parent_id = ? AND student_id = ?
            ");
            $stmt->execute([$relationship, $is_primary, $parent_id, $student_id]);
            $message = "Parent-student relationship updated successfully!";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO parent_students (parent_id, student_id, relationship, is_primary) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$parent_id, $student_id, $relationship, $is_primary]);
            $message = "Parent linked to student successfully!";
        }
        
        $messageType = "success";
        
        logActivity("link_parent_student", "parent_students", null, null, [
            'parent_id' => $parent_id,
            'student_id' => $student_id,
            'relationship' => $relationship,
            'is_primary' => $is_primary
        ]);

        // Refresh parent data
        if (!empty($parent_id)) {
            $stmt = $pdo->prepare("SELECT * FROM parents WHERE id = ?");
            $stmt->execute([$parent_id]);
            $parent = $stmt->fetch();
        }
        
        // Refresh student data
        if (!empty($student_id)) {
            $stmt = $pdo->prepare("
                SELECT s.id, u.first_name, u.last_name, u.email,
                       c.class_name, sec.section_name,
                       s.guardian_name, s.guardian_phone, s.guardian_relation
                FROM students s 
                JOIN users u ON s.user_id = u.id 
                LEFT JOIN classes c ON s.class_id = c.id 
                LEFT JOIN sections sec ON s.section_id = sec.id 
                WHERE s.id = ?
            ");
            $stmt->execute([$student_id]);
            $student = $stmt->fetch();
        }

    } catch (PDOException $e) {
        error_log("Error linking parent to student: " . $e->getMessage());
        $message = "Error linking parent to student: " . $e->getMessage();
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
    
    <!-- Bootstrap CSS from CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Styles -->
    <style>
        .search-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #0d6efd;
        }
        
        .info-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #dee2e6;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .match-card {
            background: #d1edff;
            border: 2px solid #0d6efd;
        }
        
        .search-results {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .search-item {
            padding: 10px 15px;
            border-bottom: 1px solid #e9ecef;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .search-item:hover {
            background-color: #f8f9fa;
        }
        
        .search-item.active {
            background-color: #e7f1ff;
            border-left: 3px solid #0d6efd;
        }
        
        .badge-linked {
            background-color: #198754;
        }
        
        .badge-unlinked {
            background-color: #6c757d;
        }
        
        .connection-status {
            font-size: 0.9rem;
            padding: 5px 10px;
            border-radius: 15px;
        }
        
        .phone-match {
            color: #198754;
            font-weight: bold;
        }
        
        .phone-mismatch {
            color: #dc3545;
            font-weight: bold;
        }
        
        .link-form {
            background: #e7f3ff;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #dee2e6;
            z-index: 1;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #6c757d;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .step.active .step-number {
            background: #0d6efd;
        }
        
        .step.completed .step-number {
            background: #198754;
        }
        
        .step-label {
            font-size: 0.8rem;
            color: #6c757d;
            text-align: center;
        }
        
        .step.active .step-label {
            color: #0d6efd;
            font-weight: bold;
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
                        <li class="breadcrumb-item"><a href="manage_parents.php">Manage Parents</a></li>
                        <li class="breadcrumb-item active">Link Parent to Student</li>
                    </ol>
                </nav>
                
                <h2 class="h3 mb-4">Link Parent to Student</h2>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step <?php echo $parent ? 'completed' : 'active'; ?>">
                <div class="step-number">1</div>
                <div class="step-label">Select Parent</div>
            </div>
            <div class="step <?php echo $student ? 'completed' : ($parent ? 'active' : ''); ?>">
                <div class="step-number">2</div>
                <div class="step-label">Select Student</div>
            </div>
            <div class="step <?php echo ($parent && $student) ? 'active' : ''; ?>">
                <div class="step-number">3</div>
                <div class="step-label">Confirm Link</div>
            </div>
        </div>

        <div class="row">
            <!-- Parent Selection -->
            <div class="col-md-6">
                <div class="search-card">
                    <h5 class="card-title mb-3"><i class="fas fa-user me-2"></i>Search and Select Parent</h5>
                    
                    <form method="GET" action="">
                        <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                        <input type="hidden" name="student_phone" value="<?php echo $student_phone; ?>">
                        <input type="hidden" name="student_search" value="<?php echo $student_search; ?>">
                        
                        <div class="mb-3">
                            <label for="parent_search" class="form-label">Search Parents</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="parent_search" name="parent_search" 
                                       value="<?php echo htmlspecialchars($parent_search); ?>" 
                                       placeholder="Search by name, phone, or email...">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <?php if (!empty($parent_search)): ?>
                        <div class="search-results">
                            <?php if (empty($searchResults['parents'])): ?>
                                <div class="text-center py-3 text-muted">
                                    <i class="fas fa-search me-2"></i>No parents found
                                </div>
                            <?php else: ?>
                                <?php foreach ($searchResults['parents'] as $parent_item): ?>
                                    <div class="search-item <?php echo $parent_item['id'] == $parent_id ? 'active' : ''; ?>" 
                                         onclick="selectParent(<?php echo $parent_item['id']; ?>, '<?php echo htmlspecialchars($parent_item['first_name'] . ' ' . $parent_item['last_name']); ?>')">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong><?php echo htmlspecialchars($parent_item['first_name'] . ' ' . $parent_item['last_name']); ?></strong>
                                                <div class="text-muted small">
                                                    <?php echo htmlspecialchars($parent_item['phone']); ?>
                                                    <?php if (!empty($parent_item['email'])): ?>
                                                        • <?php echo htmlspecialchars($parent_item['email']); ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <span class="badge <?php echo $parent_item['linked_students'] > 0 ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo $parent_item['linked_students']; ?> student(s)
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($parent): ?>
                        <div class="info-card mt-3">
                            <h6>Selected Parent</h6>
                            <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($parent['first_name'] . ' ' . $parent['last_name']); ?></p>
                            <p class="mb-1"><strong>Phone:</strong> <?php echo htmlspecialchars($parent['phone']); ?></p>
                            <?php if (!empty($parent['email'])): ?>
                                <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($parent['email']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($parent['username'])): ?>
                                <p class="mb-1"><strong>Username:</strong> <?php echo htmlspecialchars($parent['username']); ?></p>
                            <?php endif; ?>
                            <p class="mb-0"><strong>Linked Students:</strong> <span class="badge bg-success"><?php echo $parent['linked_students']; ?></span></p>
                            
                            <div class="mt-2">
                                <a href="?student_id=<?php echo $student_id; ?>&student_phone=<?php echo $student_phone; ?>&student_search=<?php echo urlencode($student_search); ?>" 
                                   class="btn btn-sm btn-outline-secondary">Change Parent</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Student Selection -->
            <div class="col-md-6">
                <div class="search-card">
                    <h5 class="card-title mb-3"><i class="fas fa-user-graduate me-2"></i>Search and Select Student</h5>
                    
                    <?php if ($parent): ?>
                        <form method="GET" action="">
                            <input type="hidden" name="parent_id" value="<?php echo $parent_id; ?>">
                            <input type="hidden" name="parent_search" value="<?php echo $parent_search; ?>">
                            
                            <div class="mb-3">
                                <label for="student_search" class="form-label">Search Students</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="student_search" name="student_search" 
                                           value="<?php echo htmlspecialchars($student_search); ?>" 
                                           placeholder="Search by name, student ID, or guardian phone...">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Alternative: Search by guardian phone -->
                        <form method="GET" action="" class="mt-3">
                            <input type="hidden" name="parent_id" value="<?php echo $parent_id; ?>">
                            <input type="hidden" name="parent_search" value="<?php echo $parent_search; ?>">
                            <input type="hidden" name="student_search" value="<?php echo $student_search; ?>">
                            
                            <div class="mb-3">
                                <label for="student_phone" class="form-label">Or search by guardian phone</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="student_phone" name="student_phone" 
                                           value="<?php echo htmlspecialchars($student_phone); ?>" 
                                           placeholder="Enter guardian phone number">
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="fas fa-phone"></i>
                                    </button>
                                </div>
                                <div class="form-text">This matches against the student's guardian phone number</div>
                            </div>
                        </form>

                        <?php if (!empty($student_search) || !empty($student_phone)): ?>
                            <div class="search-results">
                                <?php if (empty($searchResults['students']) && empty($student)): ?>
                                    <div class="text-center py-3 text-muted">
                                        <i class="fas fa-search me-2"></i>No students found
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($searchResults['students'] as $student_item): ?>
                                        <div class="search-item <?php echo $student_item['id'] == $student_id ? 'active' : ''; ?>" 
                                             onclick="selectStudent(<?php echo $student_item['id']; ?>, '<?php echo htmlspecialchars($student_item['first_name'] . ' ' . $student_item['last_name']); ?>')">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <strong><?php echo htmlspecialchars($student_item['first_name'] . ' ' . $student_item['last_name']); ?></strong>
                                                    <div class="text-muted small">
                                                        ID: <?php echo htmlspecialchars($student_item['student_id']); ?>
                                                        <?php if (!empty($student_item['class_name'])): ?>
                                                            • <?php echo htmlspecialchars($student_item['class_name']); ?>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="small">
                                                        Guardian: <?php echo htmlspecialchars($student_item['guardian_name']); ?> 
                                                        (<?php echo htmlspecialchars($student_item['guardian_phone']); ?>)
                                                    </div>
                                                </div>
                                                <span class="badge <?php echo $student_item['guardian_phone'] === $parent['phone'] ? 'bg-success' : 'bg-warning'; ?>">
                                                    <?php echo $student_item['guardian_phone'] === $parent['phone'] ? 'Phone Match' : 'No Match'; ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($student): ?>
                            <div class="info-card mt-3 <?php echo $student['guardian_phone'] === $parent['phone'] ? 'match-card' : ''; ?>">
                                <h6>Selected Student</h6>
                                <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
                                <p class="mb-1"><strong>Student ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
                                <?php if (!empty($student['class_name'])): ?>
                                    <p class="mb-1"><strong>Class:</strong> <?php echo htmlspecialchars($student['class_name']); ?></p>
                                <?php endif; ?>
                                <p class="mb-1"><strong>Guardian Name:</strong> <?php echo htmlspecialchars($student['guardian_name']); ?></p>
                                <p class="mb-1">
                                    <strong>Guardian Phone:</strong> 
                                    <span class="<?php echo $student['guardian_phone'] === $parent['phone'] ? 'phone-match' : 'phone-mismatch'; ?>">
                                        <?php echo htmlspecialchars($student['guardian_phone']); ?>
                                    </span>
                                </p>
                                <p class="mb-0"><strong>Relationship:</strong> <?php echo htmlspecialchars($student['guardian_relation']); ?></p>

                                <?php if ($student['guardian_phone'] === $parent['phone']): ?>
                                    <div class="alert alert-success mt-2 mb-0">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Phone numbers match! Ready to link.
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning mt-2 mb-0">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Phone numbers don't match. Please verify before linking.
                                    </div>
                                <?php endif; ?>

                                <div class="mt-2">
                                    <a href="?parent_id=<?php echo $parent_id; ?>&parent_search=<?php echo urlencode($parent_search); ?>&student_phone=<?php echo $student_phone; ?>" 
                                       class="btn btn-sm btn-outline-secondary">Change Student</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Please select a parent first to search for students.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Link Confirmation Form -->
        <?php if ($parent && $student): ?>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="link-form">
                        <h5 class="mb-3"><i class="fas fa-link me-2"></i>Confirm Parent-Student Link</h5>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="parent_id" value="<?php echo $parent_id; ?>">
                            <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="relationship" class="form-label">Relationship</label>
                                    <select class="form-select" id="relationship" name="relationship" required>
                                        <option value="">Select relationship...</option>
                                        <option value="Father" <?php echo ($existingLink && $existingLink['relationship'] === 'Father') ? 'selected' : ''; ?>>Father</option>
                                        <option value="Mother" <?php echo ($existingLink && $existingLink['relationship'] === 'Mother') ? 'selected' : ''; ?>>Mother</option>
                                        <option value="Guardian" <?php echo ($existingLink && $existingLink['relationship'] === 'Guardian') ? 'selected' : ''; ?>>Guardian</option>
                                        <option value="Other" <?php echo ($existingLink && $existingLink['relationship'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-check mt-4 pt-2">
                                        <input type="checkbox" class="form-check-input" id="is_primary" name="is_primary" 
                                               value="1" <?php echo ($existingLink && $existingLink['is_primary']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_primary">
                                            Primary guardian (receives main notifications)
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" name="link_parent_student" class="btn btn-success w-100">
                                        <i class="fas fa-link me-1"></i>
                                        <?php echo $existingLink ? 'Update Link' : 'Create Link'; ?>
                                    </button>
                                </div>
                            </div>
                            
                            <?php if ($existingLink): ?>
                                <div class="alert alert-info mt-3 mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    This parent is already linked to this student. You can update the relationship details.
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        function selectParent(parentId, parentName) {
            // Update URL with selected parent
            const url = new URL(window.location);
            url.searchParams.set('parent_id', parentId);
            url.searchParams.delete('parent_search'); // Clear search after selection
            window.location.href = url.toString();
        }
        
        function selectStudent(studentId, studentName) {
            // Update URL with selected student
            const url = new URL(window.location);
            url.searchParams.set('student_id', studentId);
            url.searchParams.delete('student_search'); // Clear search after selection
            url.searchParams.delete('student_phone'); // Clear phone search
            window.location.href = url.toString();
        }
        
        // Auto-focus search inputs
        document.addEventListener('DOMContentLoaded', function() {
            const parentSearch = document.getElementById('parent_search');
            const studentSearch = document.getElementById('student_search');
            const studentPhone = document.getElementById('student_phone');
            
            if (parentSearch && !parentSearch.value) {
                parentSearch.focus();
            } else if (studentSearch && !studentSearch.value && !studentPhone.value) {
                studentSearch.focus();
            }
        });
        
        // Auto-submit forms on Enter key in search fields
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const activeElement = document.activeElement;
                if (activeElement && (activeElement.id === 'parent_search' || activeElement.id === 'student_search' || activeElement.id === 'student_phone')) {
                    activeElement.closest('form').submit();
                }
            }
        });
    </script>
</body>
</html>
