<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has record officer role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_RECORD_OFFICER, ROLE_ADMIN, ROLE_DIRECTOR, ROLE_TEACHER]);

// Set page title
$pageTitle = "View Students";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student ID from URL if viewing single student
$student_id = $_GET['id'] ?? '';
$view_single = !empty($student_id);

// Get search parameters
$search = $_GET['search'] ?? '';
$class_filter = $_GET['class_filter'] ?? '';
$section_filter = $_GET['section_filter'] ?? '';
$status_filter = $_GET['status_filter'] ?? 'active';

// Get classes for filter dropdown
$classes = [];
try {
    $stmt = $pdo->query("SELECT id, class_name FROM classes ORDER BY class_numeric");
    $classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
}

// Get sections for filter dropdown
$sections = [];
try {
    $stmt = $pdo->query("SELECT id, section_name FROM sections ORDER BY section_name");
    $sections = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching sections: " . $e->getMessage());
}

// Handle single student view
if ($view_single) {
    try {
        $stmt = $pdo->prepare("
            SELECT s.*, u.username, u.email, u.first_name, u.last_name, u.status as user_status, 
                   u.profile_picture, u.last_login, u.created_at as user_created,
                   c.class_name, c.class_numeric, sec.section_name,
                   g.guardian_name, g.guardian_phone, g.guardian_relation
            FROM students s 
            JOIN users u ON s.user_id = u.id 
            LEFT JOIN classes c ON s.class_id = c.id 
            LEFT JOIN sections sec ON s.section_id = sec.id 
            WHERE s.id = ?
        ");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();
        
        if (!$student) {
            header("Location: view_students.php");
            exit();
        }
        
        // Get academic records
        $stmt = $pdo->prepare("
            SELECT g.*, sub.subject_name, sub.subject_code, t.first_name as teacher_first, t.last_name as teacher_last
            FROM grades g
            JOIN subjects sub ON g.subject_id = sub.id
            JOIN teachers t ON g.recorded_by = t.id
            WHERE g.student_id = ?
            ORDER BY g.term, sub.subject_name
        ");
        $stmt->execute([$student_id]);
        $grades = $stmt->fetchAll();
        
        // Get attendance summary
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_days,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days,
                SUM(CASE WHEN status = 'excused' THEN 1 ELSE 0 END) as excused_days
            FROM attendance 
            WHERE student_id = ?
        ");
        $stmt->execute([$student_id]);
        $attendance = $stmt->fetch();
        
        // Get teacher comments
        $stmt = $pdo->prepare("
            SELECT tc.*, t.first_name, t.last_name, sub.subject_name
            FROM teacher_comments tc
            JOIN teachers t ON tc.teacher_id = t.id
            LEFT JOIN subjects sub ON tc.subject_id = sub.id
            WHERE tc.student_id = ?
            ORDER BY tc.term, tc.created_at DESC
        ");
        $stmt->execute([$student_id]);
        $comments = $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Error fetching student details: " . $e->getMessage());
        header("Location: view_students.php");
        exit();
    }
} else {
    // Build query for students list with filters
    $query = "
        SELECT s.*, u.username, u.email, u.first_name, u.last_name, u.status as user_status, 
               u.profile_picture, u.last_login, c.class_name, sec.section_name
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        WHERE 1=1
    ";

    $params = [];

    if (!empty($search)) {
        $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
        $search_term = "%$search%";
        $params = array_merge($params, [$search_term, $search_term, $search_term]);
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

    $query .= " ORDER BY c.class_numeric, u.first_name, u.last_name";

    // Get students
    $students = [];
    try {
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $students = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching students: " . $e->getMessage());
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
        .student-profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #0d6efd;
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
        
        .info-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .grade-card {
            border-left: 4px solid #0d6efd;
        }
        
        .attendance-card {
            text-align: center;
            padding: 15px;
        }
        
        .attendance-number {
            font-size: 2rem;
            font-weight: bold;
        }
        
        .filter-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .nav-tabs .nav-link.active {
            font-weight: 600;
            border-bottom: 3px solid #0d6efd;
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <?php if ($view_single): ?>
        <!-- Single Student View -->
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="view_students.php">All Students</a></li>
                        <li class="breadcrumb-item active"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 text-center">
                <img src="<?php echo !empty($student['profile_picture']) ? '../' . PROFILE_PIC_PATH . $student['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                     alt="Student Photo" class="student-profile-img mb-3">
                <h3><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h3>
                <p class="text-muted"><?php echo htmlspecialchars($student['id']); ?></p>
                <span class="badge bg-<?php echo $student['user_status'] == 'active' ? 'success' : ($student['user_status'] == 'suspended' ? 'danger' : 'secondary'); ?>">
                    <?php echo ucfirst($student['user_status']); ?>
                </span>
            </div>
            
            <div class="col-md-8">
                <div class="info-card">
                    <h4 class="mb-4">Student Information</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
                            <p><strong>Date of Birth:</strong> <?php echo !empty($student['date_of_birth']) ? date('M j, Y', strtotime($student['date_of_birth'])) : 'Not provided'; ?></p>
                            <p><strong>Gender:</strong> <?php echo !empty($student['gender']) ? ucfirst($student['gender']) : 'Not provided'; ?></p>
                            <p><strong>Phone:</strong> <?php echo !empty($student['phone']) ? htmlspecialchars($student['phone']) : 'Not provided'; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Class:</strong> <?php echo !empty($student['class_name']) ? htmlspecialchars($student['class_name']) : 'Not assigned'; ?></p>
                            <p><strong>Section:</strong> <?php echo !empty($student['section_name']) ? htmlspecialchars($student['section_name']) : 'Not assigned'; ?></p>
                            <p><strong>Enrollment Date:</strong> <?php echo !empty($student['enrollment_date']) ? date('M j, Y', strtotime($student['enrollment_date'])) : 'Not provided'; ?></p>
                            <p><strong>Last Login:</strong> <?php echo !empty($student['last_login']) ? date('M j, Y g:i A', strtotime($student['last_login'])) : 'Never'; ?></p>
                        </div>
                    </div>
                    
                    <?php if (!empty($student['address'])): ?>
                    <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($student['address'])); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($student['guardian_name'])): ?>
                    <hr>
                    <h5 class="mb-3">Guardian Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($student['guardian_name']); ?></p>
                            <p><strong>Relationship:</strong> <?php echo !empty($student['guardian_relation']) ? htmlspecialchars($student['guardian_relation']) : 'Not specified'; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Phone:</strong> <?php echo !empty($student['guardian_phone']) ? htmlspecialchars($student['guardian_phone']) : 'Not provided'; ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Academic Information Tabs -->
        <ul class="nav nav-tabs mb-4" id="studentTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="grades-tab" data-bs-toggle="tab" data-bs-target="#grades" type="button" role="tab">Grades</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance" type="button" role="tab">Attendance</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="comments-tab" data-bs-toggle="tab" data-bs-target="#comments" type="button" role="tab">Teacher Comments</button>
            </li>
        </ul>

        <div class="tab-content" id="studentTabContent">
            <!-- Grades Tab -->
            <div class="tab-pane fade show active" id="grades" role="tabpanel">
                <?php if (!empty($grades)): ?>
                    <div class="row">
                        <?php
                        $terms = ['term1', 'term2', 'term3'];
                        foreach ($terms as $term):
                            $term_grades = array_filter($grades, function($grade) use ($term) {
                                return $grade['term'] === $term;
                            });
                            
                            if (!empty($term_grades)):
                        ?>
                        <div class="col-lg-6 mb-4">
                            <div class="card grade-card h-100">
                                <div class="card-header">
                                    <h5 class="card-title mb-0"><?php echo ucfirst($term); ?> Grades</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Subject</th>
                                                    <th>CA</th>
                                                    <th>Exam</th>
                                                    <th>Total</th>
                                                    <th>Grade</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($term_grades as $grade): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                                    <td><?php echo $grade['continuous_assessment']; ?></td>
                                                    <td><?php echo $grade['final_exam']; ?></td>
                                                    <td><strong><?php echo $grade['continuous_assessment'] + $grade['final_exam']; ?></strong></td>
                                                    <td><span class="badge bg-info"><?php echo $grade['grade']; ?></span></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No grade records found for this student.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Attendance Tab -->
            <div class="tab-pane fade" id="attendance" role="tabpanel">
                <?php if ($attendance && $attendance['total_days'] > 0): ?>
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card attendance-card bg-success text-white">
                                <div class="attendance-number"><?php echo round(($attendance['present_days'] / $attendance['total_days']) * 100); ?>%</div>
                                <div>Attendance Rate</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card attendance-card">
                                <div class="attendance-number"><?php echo $attendance['present_days']; ?></div>
                                <div>Present</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card attendance-card bg-danger text-white">
                                <div class="attendance-number"><?php echo $attendance['absent_days']; ?></div>
                                <div>Absent</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card attendance-card bg-warning text-dark">
                                <div class="attendance-number"><?php echo $attendance['late_days'] + $attendance['excused_days']; ?></div>
                                <div>Late/Excused</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <a href="../reports/attendance_report.php?student_id=<?php echo $student_id; ?>" class="btn btn-primary">
                            <i class="fas fa-download me-1"></i> Download Full Attendance Report
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No attendance records found for this student.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Comments Tab -->
            <div class="tab-pane fade" id="comments" role="tabpanel">
                <?php if (!empty($comments)): ?>
                    <div class="row">
                        <?php foreach ($comments as $comment): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <?php echo htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']); ?>
                                        <?php if (!empty($comment['subject_name'])): ?>
                                        <small class="text-muted">(<?php echo htmlspecialchars($comment['subject_name']); ?>)</small>
                                        <?php endif; ?>
                                    </h6>
                                    <div class="mb-2">
                                        <span class="badge bg-info"><?php echo ucfirst($comment['term']); ?></span>
                                        <small class="text-muted"><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></small>
                                    </div>
                                    
                                    <?php if (!empty($comment['academic_comment'])): ?>
                                    <p><strong>Academic:</strong> <?php echo nl2br(htmlspecialchars($comment['academic_comment'])); ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($comment['behavioral_comment'])): ?>
                                    <p><strong>Behavioral:</strong> <?php echo nl2br(htmlspecialchars($comment['behavioral_comment'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No teacher comments found for this student.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php else: ?>
        <!-- All Students View -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">View Students</h2>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="filter-card">
                    <h5 class="mb-3">Filter Students</h5>
                    <form method="GET" action="">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="search" placeholder="Search by name or ID..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div class="col-md-2">
                                <select class="form-select" name="class_filter">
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
                                <select class="form-select" name="section_filter">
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
                                    <option value="active" <?php echo ($status_filter == 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo ($status_filter == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    <option value="suspended" <?php echo ($status_filter == 'suspended') ? 'selected' : ''; ?>>Suspended</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                                <a href="view_students.php" class="btn btn-outline-secondary w-100 mt-2">
                                    <i class="fas fa-sync me-1"></i> Reset
                                </a>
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
                            <table class="table table-hover" id="studentsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Photo</th>
                                        <th>Student ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($students)): ?>
                                        <?php foreach ($students as $student): ?>
                                            <tr>
                                                <td>
                                                    <img src="<?php echo !empty($student['profile_picture']) ? '../' . PROFILE_PIC_PATH . $student['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                                         alt="<?php echo htmlspecialchars($student['first_name']); ?>" 
                                                         width="40" height="40" class="rounded-circle">
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($student['id']); ?></strong>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($student['email']); ?>
                                                </td>
                                                <td>
                                                    <?php echo !empty($student['class_name']) ? htmlspecialchars($student['class_name']) : '<span class="text-muted">Not assigned</span>'; ?>
                                                </td>
                                                <td>
                                                    <?php echo !empty($student['section_name']) ? htmlspecialchars($student['section_name']) : '<span class="text-muted">Not assigned</span>'; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $student['user_status'] == 'active' ? 'success' : ($student['user_status'] == 'suspended' ? 'danger' : 'secondary'); ?>">
                                                        <?php echo ucfirst($student['user_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                      
                                                        <a href="student_profile.php?id=<?php echo $student['id']; ?>" 
                                                           class="btn btn-sm btn-outline-primary" title="Full Profile">
                                                            <i class="fas fa-user"></i> Profile
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fas fa-user-graduate fa-3x mb-3"></i>
                                                    <h5>No students found</h5>
                                                    <p>Try adjusting your filters or add new students.</p>
                                                    <a href="manage_students.php" class="btn btn-primary mt-2">
                                                        <i class="fas fa-plus me-1"></i> Manage Students
                                                    </a>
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
        <?php endif; ?>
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
            $('#studentsTable').DataTable({
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search students..."
                },
                pageLength: 25,
                order: [[2, 'asc']] // Sort by name
            });
        });
    </script>
</body>
</html>
