<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER]);

// Set page title
$pageTitle = "Manage Subjects";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$subjects = [];
$teachers = [];
$classes = [];
$sections = [];
$successMessage = '';
$errorMessage = '';

// Form data
$formData = [
    'subject_name' => '',
    'subject_code' => '',
    'description' => '',
    'teacher_id' => '',
    'class_id' => '',
    'section_id' => ''
];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_subject']) || isset($_POST['update_subject'])) {
        $formData = array_map('sanitizeInput', $_POST);
    }
    
    if (isset($_POST['add_subject'])) {
        // Add new subject
        try {
            // Check if subject code already exists
            $stmt = $pdo->prepare("SELECT id FROM subjects WHERE subject_code = ?");
            $stmt->execute([$formData['subject_code']]);
            
            if ($stmt->rowCount() > 0) {
                $errorMessage = "Subject code already exists. Please use a different code.";
            } else {
                // Insert new subject
                $stmt = $pdo->prepare("
                    INSERT INTO subjects (subject_name, subject_code, description) 
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([
                    $formData['subject_name'],
                    $formData['subject_code'],
                    $formData['description']
                ]);
                
                $subjectId = $pdo->lastInsertId();
                
                // If teacher is assigned, create class_subject relationship
                if (!empty($formData['teacher_id']) && !empty($formData['class_id']) && !empty($formData['section_id'])) {
                    $stmt = $pdo->prepare("
                        INSERT INTO class_subjects (class_id, section_id, subject_id, teacher_id) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $formData['class_id'],
                        $formData['section_id'],
                        $subjectId,
                        $formData['teacher_id']
                    ]);
                }
                
                $successMessage = "Subject added successfully!";
                logActivity("add_subject", "subjects", $subjectId, null, $formData);
                
                // Clear form data
                $formData = [
                    'subject_name' => '',
                    'subject_code' => '',
                    'description' => '',
                    'teacher_id' => '',
                    'class_id' => '',
                    'section_id' => ''
                ];
            }
        } catch (PDOException $e) {
            error_log("Error adding subject: " . $e->getMessage());
            $errorMessage = "An error occurred while adding the subject. Please try again.";
        }
    }
    
    if (isset($_POST['update_subject'])) {
        // Update subject
        try {
            $subjectId = $_POST['subject_id'];
            
            // Check if subject code already exists (excluding current subject)
            $stmt = $pdo->prepare("SELECT id FROM subjects WHERE subject_code = ? AND id != ?");
            $stmt->execute([$formData['subject_code'], $subjectId]);
            
            if ($stmt->rowCount() > 0) {
                $errorMessage = "Subject code already exists. Please use a different code.";
            } else {
                // Update subject
                $stmt = $pdo->prepare("
                    UPDATE subjects 
                    SET subject_name = ?, subject_code = ?, description = ? 
                    WHERE id = ?
                ");
                $stmt->execute([
                    $formData['subject_name'],
                    $formData['subject_code'],
                    $formData['description'],
                    $subjectId
                ]);
                
                $successMessage = "Subject updated successfully!";
                logActivity("update_subject", "subjects", $subjectId, null, $formData);
            }
        } catch (PDOException $e) {
            error_log("Error updating subject: " . $e->getMessage());
            $errorMessage = "An error occurred while updating the subject. Please try again.";
        }
    }
    
    if (isset($_POST['delete_subject'])) {
        // Delete subject
        try {
            $subjectId = $_POST['subject_id'];
            
            // Check if subject is used in any classes
            $stmt = $pdo->prepare("SELECT id FROM class_subjects WHERE subject_id = ?");
            $stmt->execute([$subjectId]);
            
            if ($stmt->rowCount() > 0) {
                $errorMessage = "Cannot delete subject. It is assigned to one or more classes.";
            } else {
                // Delete subject
                $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = ?");
                $stmt->execute([$subjectId]);
                
                $successMessage = "Subject deleted successfully!";
                logActivity("delete_subject", "subjects", $subjectId, null, null);
            }
        } catch (PDOException $e) {
            error_log("Error deleting subject: " . $e->getMessage());
            $errorMessage = "An error occurred while deleting the subject. Please try again.";
        }
    }
    
    if (isset($_POST['assign_teacher'])) {
        // Assign teacher to subject for a class
        try {
            $subjectId = $_POST['subject_id'];
            $classId = $_POST['class_id'];
            $sectionId = $_POST['section_id'];
            $teacherId = $_POST['teacher_id'];
            
            // Check if assignment already exists
            $stmt = $pdo->prepare("
                SELECT id FROM class_subjects 
                WHERE class_id = ? AND section_id = ? AND subject_id = ?
            ");
            $stmt->execute([$classId, $sectionId, $subjectId]);
            
            if ($stmt->rowCount() > 0) {
                // Update existing assignment
                $stmt = $pdo->prepare("
                    UPDATE class_subjects 
                    SET teacher_id = ? 
                    WHERE class_id = ? AND section_id = ? AND subject_id = ?
                ");
                $stmt->execute([$teacherId, $classId, $sectionId, $subjectId]);
                
                $successMessage = "Teacher assignment updated successfully!";
            } else {
                // Create new assignment
                $stmt = $pdo->prepare("
                    INSERT INTO class_subjects (class_id, section_id, subject_id, teacher_id) 
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$classId, $sectionId, $subjectId, $teacherId]);
                
                $successMessage = "Teacher assigned successfully!";
            }
            
            logActivity("assign_teacher_subject", "class_subjects", null, null, [
                'class_id' => $classId,
                'section_id' => $sectionId,
                'subject_id' => $subjectId,
                'teacher_id' => $teacherId
            ]);
            
            
        } catch (PDOException $e) {
            error_log("Error assigning teacher: " . $e->getMessage());
            $errorMessage = "An error occurred while assigning the teacher. Please try again.";
        }
    }
    
    if (isset($_POST['remove_assignment'])) {
        // Remove teacher assignment
        try {
            $assignmentId = $_POST['assignment_id'];
            
            $stmt = $pdo->prepare("DELETE FROM class_subjects WHERE id = ?");
            $stmt->execute([$assignmentId]);
            
            $successMessage = "Teacher assignment removed successfully!";
            logActivity("remove_teacher_assignment", "class_subjects", $assignmentId, null, null);
            
        } catch (PDOException $e) {
            error_log("Error removing assignment: " . $e->getMessage());
            $errorMessage = "An error occurred while removing the assignment. Please try again.";
        }
    }
}

// Get all subjects
try {
    $stmt = $pdo->query("
        SELECT s.*, 
               COUNT(cs.id) as class_count
        FROM subjects s
        LEFT JOIN class_subjects cs ON s.id = cs.subject_id
        GROUP BY s.id
        ORDER BY s.subject_name
    ");
    $subjects = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching subjects: " . $e->getMessage());
    $errorMessage = "An error occurred while loading subjects.";
}

// Get all teachers for dropdown
try {
    $stmt = $pdo->prepare("
        SELECT t.id, u.first_name, u.last_name 
        FROM teachers t
        JOIN users u ON t.user_id = u.id
        ORDER BY u.first_name, u.last_name
    ");
    $stmt->execute([]);
    $teachers = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching teachers: " . $e->getMessage());
}

// Get all classes for dropdown
try {
    $stmt = $pdo->query("
        SELECT id, class_name, class_numeric 
        FROM classes 
        ORDER BY class_numeric, class_name
    ");
    $stmt->execute([]);
    $classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
}

// Get all sections for dropdown
try {
    $stmt = $pdo->query("
        SELECT id, section_name 
        FROM sections 
        ORDER BY section_name
    ");
    $stmt->execute([]);
    $sections = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching sections: " . $e->getMessage());
}

// Get teacher assignments for each subject
$subjectAssignments = [];
try {
    $stmt = $pdo->query("
        SELECT cs.*, 
               c.class_name, c.class_numeric,
               s.section_name,
               t.id as teacher_id, u.first_name, u.last_name
        FROM class_subjects cs
        JOIN classes c ON cs.class_id = c.id
        JOIN sections s ON cs.section_id = s.id
        JOIN teachers t ON cs.teacher_id = t.id
        JOIN users u ON t.user_id = u.id
        ORDER BY c.class_numeric, c.class_name, s.section_name, u.first_name, u.last_name
    ");
    $assignments = $stmt->fetchAll();
    
    // Organize assignments by subject_id
    foreach ($assignments as $assignment) {
        $subjectId = $assignment['subject_id'];
        if (!isset($subjectAssignments[$subjectId])) {
            $subjectAssignments[$subjectId] = [];
        }
        $subjectAssignments[$subjectId][] = $assignment;
    }
} catch (PDOException $e) {
    error_log("Error fetching assignments: " . $e->getMessage());
}

// Handle edit request
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM subjects WHERE id = ?");
        $stmt->execute([$editId]);
        $editSubject = $stmt->fetch();
        
        if ($editSubject) {
            $formData = [
                'subject_name' => $editSubject['subject_name'],
                'subject_code' => $editSubject['subject_code'],
                'description' => $editSubject['description'],
                'teacher_id' => '',
                'class_id' => '',
                'section_id' => ''
            ];
        }
    } catch (PDOException $e) {
        error_log("Error fetching subject for edit: " . $e->getMessage());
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
        
        .subjects-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .subjects-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .form-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .subject-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            margin-bottom: 20px;
        }
        
        .subject-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .subject-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 15px;
            border-radius: 10px 10px 0 0;
        }
        
        .subject-body {
            padding: 20px;
        }
        
        .subject-footer {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 0 0 10px 10px;
        }
        
        .assignment-card {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .badge-class {
            background-color: var(--info-color);
        }
        
        .badge-teacher {
            background-color: var(--success-color);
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
        
        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }
        
        .dataTables_wrapper {
            padding: 0;
        }
        
        .card-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: var(--secondary-color);
            padding: 0.75rem 1rem;
            transition: all 0.3s;
        }
        
        .card-tabs .nav-link.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
            background: transparent;
        }
        
        .card-tabs .nav-link:hover:not(.active) {
            color: var(--primary-color);
            border-bottom-color: #dee2e6;
        }
        
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-sm {
                width: 100%;
                margin-bottom: 5px;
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
                <h2 class="h3 mb-4">Manage Subjects</h2>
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

        <div class="subjects-container">
            <div class="subjects-header">
                <h4 class="mb-0"><i class="fas fa-book me-2"></i>Subject Management</h4>
                <p class="mb-0">Add, edit, and manage subjects and teacher assignments</p>
            </div>

            <div class="p-4">
                <!-- Add/Edit Subject Form -->
                <div class="form-card">
                    <h5 class="mb-3">
                        <i class="fas fa-plus-circle me-2"></i>
                        <?php echo isset($_GET['edit']) ? 'Edit Subject' : 'Add New Subject'; ?>
                    </h5>
                    <form method="POST" action="manage_subjects.php">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="subject_name" class="form-label">Subject Name *</label>
                                <input type="text" class="form-control" id="subject_name" name="subject_name" 
                                       value="<?php echo htmlspecialchars($formData['subject_name']); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="subject_code" class="form-label">Subject Code *</label>
                                <input type="text" class="form-control" id="subject_code" name="subject_code" 
                                       value="<?php echo htmlspecialchars($formData['subject_code']); ?>" required>
                                <div class="form-text">Unique code for the subject (e.g., MATH101)</div>
                            </div>
                            <div class="col-md-5">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" 
                                          rows="1"><?php echo htmlspecialchars($formData['description']); ?></textarea>
                            </div>
                            
                            <?php if (!isset($_GET['edit'])): ?>
                            <div class="col-md-4">
                                <label for="class_id" class="form-label">Assign to Class (Optional)</label>
                                <select class="form-select" id="class_id" name="class_id">
                                    <option value="">Select Class</option>
                                    <?php foreach ($classes as $class): ?>
                                        <option value="<?php echo $class['id']; ?>" 
                                            <?php echo ($formData['class_id'] == $class['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($class['class_name'] . ' (Grade ' . $class['class_numeric'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="section_id" class="form-label">Assign to Section (Optional)</label>
                                <select class="form-select" id="section_id" name="section_id">
                                    <option value="">Select Section</option>
                                    <?php foreach ($sections as $section): ?>
                                        <option value="<?php echo $section['id']; ?>" 
                                            <?php echo ($formData['section_id'] == $section['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($section['section_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="teacher_id" class="form-label">Assign Teacher (Optional)</label>
                                <select class="form-select" id="teacher_id" name="teacher_id">
                                    <option value="">Select Teacher</option>
                                    <?php foreach ($teachers as $teacher): ?>
                                        <option value="<?php echo $teacher['id']; ?>" 
                                            <?php echo ($formData['teacher_id'] == $teacher['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name'] . ' (' . $teacher['id'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php endif; ?>
                            
                            <div class="col-md-4 d-flex align-items-end">
                                <?php if (isset($_GET['edit'])): ?>
                                    <input type="hidden" name="subject_id" value="<?php echo $_GET['edit']; ?>">
                                    <button type="submit" name="update_subject" class="btn btn-primary w-100 me-2">
                                        <i class="fas fa-save me-1"></i> Update Subject
                                    </button>
                                    <a href="manage_subjects.php" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i> Cancel
                                    </a>
                                <?php else: ?>
                                    <button type="submit" name="add_subject" class="btn btn-primary w-100">
                                        <i class="fas fa-plus me-1"></i> Add Subject
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Subjects List -->
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list me-2"></i>All Subjects
                            <span class="badge bg-primary ms-2"><?php echo count($subjects); ?></span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($subjects)): ?>
                            <div class="table-responsive">
                                <table id="subjectsTable" class="table table-hover table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Subject Code</th>
                                            <th>Subject Name</th>
                                            <th>Description</th>
                                            <th>Classes</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($subjects as $subject): ?>
                                            <tr>
                                                <td>
                                                    <span class="fw-bold"><?php echo htmlspecialchars($subject['subject_code']); ?></span>
                                                </td>
                                                <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                                <td>
                                                    <?php if (!empty($subject['description'])): ?>
                                                        <?php echo htmlspecialchars($subject['description']); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">No description</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary"><?php echo $subject['class_count']; ?> classes</span>
                                                </td>
                                                <td>
                                                    <div class="action-buttons">
                                                        <a href="manage_subjects.php?edit=<?php echo $subject['id']; ?>" 
                                                           class="btn btn-sm btn-outline-primary" title="Edit Subject">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form method="POST" action="manage_subjects.php" 
                                                              onsubmit="return confirm('Are you sure you want to delete this subject? This action cannot be undone.');">
                                                            <input type="hidden" name="subject_id" value="<?php echo $subject['id']; ?>">
                                                            <button type="submit" name="delete_subject" 
                                                                    class="btn btn-sm btn-outline-danger" title="Delete Subject">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-sm btn-outline-info" 
                                                                data-bs-toggle="modal" data-bs-target="#assignTeacherModal"
                                                                data-subject-id="<?php echo $subject['id']; ?>"
                                                                data-subject-name="<?php echo htmlspecialchars($subject['subject_name']); ?>"
                                                                title="Assign Teacher">
                                                            <i class="fas fa-chalkboard-teacher"></i>
                                                        </button>
                                                        <a href="#subject-<?php echo $subject['id']; ?>" 
                                                           class="btn btn-sm btn-outline-secondary" title="View Assignments">
                                                            <i class="fas fa-list"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-book-open"></i>
                                <h5>No Subjects Found</h5>
                                <p>Get started by adding your first subject using the form above.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Teacher Assignments Section -->
                <?php if (!empty($subjects)): ?>
                    <div class="mt-5">
                        <h5 class="mb-4"><i class="fas fa-chalkboard-teacher me-2"></i>Teacher Assignments</h5>
                        
                        <div class="row">
                            <?php foreach ($subjects as $subject): ?>
                                <div class="col-lg-6 col-xl-4 mb-4">
                                    <div class="card subject-card" id="subject-<?php echo $subject['id']; ?>">
                                        <div class="subject-header">
                                            <h6 class="mb-0">
                                                <?php echo htmlspecialchars($subject['subject_name']); ?>
                                                <small class="text-muted">(<?php echo htmlspecialchars($subject['subject_code']); ?>)</small>
                                            </h6>
                                        </div>
                                        <div class="subject-body">
                                            <?php if (isset($subjectAssignments[$subject['id']]) && !empty($subjectAssignments[$subject['id']])): ?>
                                                <?php foreach ($subjectAssignments[$subject['id']] as $assignment): ?>
                                                    <div class="assignment-card">
                                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                                            <span class="badge badge-class">
                                                                Grade <?php echo htmlspecialchars($assignment['class_numeric']); ?> - 
                                                                <?php echo htmlspecialchars($assignment['class_name']); ?> - 
                                                                <?php echo htmlspecialchars($assignment['section_name']); ?>
                                                            </span>
                                                            <form method="POST" action="manage_subjects.php"
                                                                  onsubmit="return confirm('Are you sure you want to remove this assignment?');">
                                                                <input type="hidden" name="assignment_id" value="<?php echo $assignment['id']; ?>">
                                                                <button type="submit" name="remove_assignment" 
                                                                        class="btn btn-sm btn-outline-danger" title="Remove Assignment">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <i class="fas fa-user-tie text-success me-2"></i>
                                                            <div>
                                                                <div class="fw-bold"><?php echo htmlspecialchars($assignment['first_name'] . ' ' . $assignment['last_name']); ?></div>
                                                                <small class="text-muted">ID: <?php echo htmlspecialchars($assignment['teacher_id']); ?></small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="empty-state py-3">
                                                    <i class="fas fa-user-times"></i>
                                                    <p class="mb-0">No teacher assignments</p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="subject-footer text-center">
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" data-bs-target="#assignTeacherModal"
                                                    data-subject-id="<?php echo $subject['id']; ?>"
                                                    data-subject-name="<?php echo htmlspecialchars($subject['subject_name']); ?>">
                                                <i class="fas fa-plus me-1"></i> Assign Teacher
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Assign Teacher Modal -->
    <div class="modal fade" id="assignTeacherModal" tabindex="-1" aria-labelledby="assignTeacherModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="assignTeacherModalLabel">Assign Teacher to Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="manage_subjects.php">
                    <div class="modal-body">
                        <input type="hidden" name="subject_id" id="modal_subject_id">
                        
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control" id="modal_subject_name" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label for="modal_class_id" class="form-label">Class *</label>
                            <select class="form-select" id="modal_class_id" name="class_id" required>
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>">
                                        <?php echo htmlspecialchars($class['class_name'] . ' (Grade ' . $class['class_numeric'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="modal_section_id" class="form-label">Section *</label>
                            <select class="form-select" id="modal_section_id" name="section_id" required>
                                <option value="">Select Section</option>
                                <?php foreach ($sections as $section): ?>
                                    <option value="<?php echo $section['id']; ?>">
                                        <?php echo htmlspecialchars($section['section_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="modal_teacher_id" class="form-label">Teacher *</label>
                            <select class="form-select" id="modal_teacher_id" name="teacher_id" required>
                                <option value="">Select Teacher</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>">
                                        <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name'] . ' (' . $teacher['id'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="assign_teacher" class="btn btn-primary">Assign Teacher</button>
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
    
    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize DataTable
            if (document.getElementById('subjectsTable')) {
                new DataTable('#subjectsTable', {
                    responsive: true,
                    order: [[1, 'asc']],
                    pageLength: 25
                });
            }
            
            // Initialize Assign Teacher Modal
            const assignTeacherModal = document.getElementById('assignTeacherModal');
            assignTeacherModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const subjectId = button.getAttribute('data-subject-id');
                const subjectName = button.getAttribute('data-subject-name');
                
                document.getElementById('modal_subject_name').value = subjectName;
                document.getElementById('modal_subject_id').value = subjectId;
                document.getElementById('modal_class_id').value = '';
                document.getElementById('modal_section_id').value = '';
                document.getElementById('modal_teacher_id').value = '';
            });
            
            // Add event listener to load sections when class is selected
            document.getElementById('modal_class_id').addEventListener('change', function() {
                const classId = this.value;
                const sectionSelect = document.getElementById('modal_section_id');
                
                sectionSelect.innerHTML = '<option value="">Select Section</option>';
                
                if (classId) {
                    // Fetch sections for the selected class
                    fetch(`../api/get_sections.php?class_id=${classId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                data.sections.forEach(section => {
                                    const option = document.createElement('option');
                                    option.value = section.id;
                                    option.textContent = section.section_name;
                                    sectionSelect.appendChild(option);
                                });
                            }
                        })
                        .catch(error => console.error('Error fetching sections:', error));
                }
            });
            
            assignTeacherModal.addEventListener('hidden.bs.modal', function () {
                document.getElementById('modal_subject_name').value = '';
                document.getElementById('modal_subject_id').value = '';
                document.getElementById('modal_class_id').value = '';
                document.getElementById('modal_section_id').value = '';
                document.getElementById('modal_teacher_id').value = '';
            });
            
            // Reset Add Subject Form when modal is closed
            const addSubjectModal = document.getElementById('addSubjectModal');
            if (addSubjectModal) {
                addSubjectModal.addEventListener('hidden.bs.modal', function () {
                    document.getElementById('subjectForm').reset();
                });
            }
            
            // Add smooth scrolling for view assignments links
            document.querySelectorAll('a[href^="#subject-"]').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                        
                        // Add highlight effect
                        targetElement.style.transition = 'all 0.5s ease';
                        targetElement.style.boxShadow = '0 0 0 3px rgba(13, 110, 253, 0.3)';
                        
                        setTimeout(() => {
                            targetElement.style.boxShadow = '';
                        }, 2000);
                    }
                });
            });
            
            // Add animation to subject cards
            const subjectCards = document.querySelectorAll('.subject-card');
            subjectCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>
