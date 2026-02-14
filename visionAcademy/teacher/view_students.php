<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has teacher role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_TEACHER);

// Set page title
$pageTitle = "View Students";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get teacher details
$teacherDetails = [];
$assignedClasses = [];
$students = [];
$selectedClass = '';
$selectedSection = '';
$searchTerm = '';

try {
    // Get teacher details
    $stmt = $pdo->prepare("
        SELECT t.*, u.first_name, u.last_name 
        FROM teachers t 
        JOIN users u ON t.user_id = u.id 
        WHERE t.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $teacherDetails = $stmt->fetch();

    // Get assigned classes
    $stmt = $pdo->prepare("
        SELECT DISTINCT c.id, c.class_name, c.class_numeric, c.academic_year
        FROM classes c 
        JOIN class_subjects cs ON c.id = cs.class_id
        WHERE cs.teacher_id = ?
        ORDER BY c.class_numeric, c.class_name
    ");
    $stmt->execute([$_SESSION['teacher_id']]);
    $assignedClasses = $stmt->fetchAll();

    // Handle class selection and search
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $selectedClass = isset($_GET['class_id']) ? $_GET['class_id'] : '';
        $selectedSection = isset($_GET['section_id']) ? $_GET['section_id'] : '';
        $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
        
        // Get students based on selection
        if (!empty($selectedClass)) {
            $query = "
                SELECT s.id, s.id as student_id, u.first_name, u.last_name, u.profile_picture,
                       c.class_name, c.class_numeric, sec.section_name,
                       (SELECT COUNT(*) FROM grades g WHERE g.student_id = s.id) as grade_count,
                       (SELECT COUNT(*) FROM attendance a WHERE a.student_id = s.id AND a.status = 'present') as attendance_count
                FROM students s 
                JOIN users u ON s.user_id = u.id 
                JOIN classes c ON s.class_id = c.id 
                LEFT JOIN sections sec ON s.section_id = sec.id 
                WHERE s.class_id = ?
            ";
            
            $params = [$selectedClass];
            
            // Add section filter if selected
            if (!empty($selectedSection)) {
                $query .= " AND s.section_id = ?";
                $params[] = $selectedSection;
            }
            
            // Add search filter if provided
            if (!empty($searchTerm)) {
                $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR s.student_id LIKE ?)";
                $searchParam = "%$searchTerm%";
                $params[] = $searchParam;
                $params[] = $searchParam;
                $params[] = $searchParam;
            }
            
            $query .= " ORDER BY u.first_name, u.last_name";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            $students = $stmt->fetchAll();
        }
    }

} catch (PDOException $e) {
    error_log("Error in view_students: " . $e->getMessage());
    $_SESSION['message'] = "An error occurred while loading student data.";
    $_SESSION['message_type'] = "danger";
}

// Get sections for the selected class
$sections = [];
if (!empty($selectedClass)) {
    try {
        $stmt = $pdo->prepare("
            SELECT id, section_name 
            FROM sections 
            WHERE class_id = ? 
            ORDER BY section_name
        ");
        $stmt->execute([$selectedClass]);
        $sections = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching sections: " . $e->getMessage());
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
        
        .students-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .students-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .filter-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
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
        
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-top: none;
        }
        
        .student-row:hover {
            background-color: #f8f9fa;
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
                <h2 class="h3 mb-4">View Students</h2>
            </div>
        </div>

        <div class="students-container">
            <div class="students-header">
                <h4 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Student Management</h4>
                <p class="mb-0">View and manage students in your assigned classes</p>
            </div>

            <div class="p-4">
                <!-- Filter Section -->
                <div class="filter-card">
                    <h5 class="mb-3">Filter Students</h5>
                    <form method="GET" action="view_students.php" class="row g-3">
                        <div class="col-md-4">
                            <label for="class_id" class="form-label">Class</label>
                            <select class="form-select" id="class_id" name="class_id" onchange="this.form.submit()">
                                <option value="">Select Class</option>
                                <?php foreach ($assignedClasses as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" 
                                        <?php echo ($selectedClass == $class['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name'] . ' (Grade ' . $class['class_numeric'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="section_id" class="form-label">Section</label>
                            <select class="form-select" id="section_id" name="section_id" onchange="this.form.submit()">
                                <option value="">All Sections</option>
                                <?php foreach ($sections as $section): ?>
                                    <option value="<?php echo $section['id']; ?>" 
                                        <?php echo ($selectedSection == $section['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($section['section_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search Students</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   placeholder="Name or ID..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                        </div>
                        
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Table View -->
                <div id="table-view">
                    <?php if (!empty($students)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover" id="students-table">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Student ID</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Grades</th>
                                        <th>Attendance</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                        <tr class="student-row">
                                            <td>
                                                <img src="<?php echo !empty($student['profile_picture']) ? '../' . PROFILE_PIC_PATH . $student['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                                     alt="Student" class="student-photo" style="width: 40px; height: 40px;">
                                            </td>
                                            <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                            <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                            <td><?php echo htmlspecialchars($student['class_name']); ?></td>
                                            <td><?php echo !empty($student['section_name']) ? htmlspecialchars($student['section_name']) : 'N/A'; ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $student['grade_count'] > 0 ? 'success' : 'secondary'; ?>">
                                                    <?php echo $student['grade_count']; ?> records
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo $student['attendance_count'] > 0 ? 'info' : 'secondary'; ?>">
                                                    <?php echo $student['attendance_count']; ?> days
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="../teacher/manage_grades.php?class_id=<?php echo $selectedClass; ?>&subject_id=&term=&student_id=<?php echo $student['id']; ?>" 
                                                       class="btn btn-outline-primary" title="View Grades">
                                                        <i class="fas fa-chart-line"></i>
                                                    </a>
                                                    <a href="../teacher/manage_attendance.php?class_id=<?php echo $selectedClass; ?>&student_id=<?php echo $student['id']; ?>" 
                                                       class="btn btn-outline-info" title="View Attendance">
                                                        <i class="fas fa-calendar-check"></i>
                                                    </a>
                                                    <a href="../teacher/add_comments.php?student_id=<?php echo $student['id']; ?>" 
                                                       class="btn btn-outline-warning" title="Add Comments">
                                                        <i class="fas fa-comment"></i>
                                                    </a>
                                                    <a href="../record_officer/student_profile.php?id=<?php echo $student['id']; ?>" 
                                                       class="btn btn-outline-secondary" title="View Profile">
                                                        <i class="fas fa-user"></i>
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
                            <i class="fas fa-user-graduate"></i>
                            <h5>No Students Found</h5>
                            <p>No students match your current filters.</p>
                        </div>
                    <?php endif; ?>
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
        // Initialize DataTables
        if (!$.fn.DataTable.isDataTable('#students-table')) {
            $('#students-table').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[1, 'asc']],
                language: {
                    search: "Search students:",
                    lengthMenu: "Show _MENU_ students per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ students",
                    infoEmpty: "No students available",
                    infoFiltered: "(filtered from _MAX_ total students)"
                }
            });
        }
        
        // Update section dropdown when class changes
        document.getElementById('class_id').addEventListener('change', function() {
            const classId = this.value;
            const sectionSelect = document.getElementById('section_id');
            
            // Clear existing options
            sectionSelect.innerHTML = '<option value="">All Sections</option>';
            
            if (classId) {
                // Fetch sections for the selected class
                fetch(`../includes/get_sections.php?class_id=${classId}`)
                    .then(response => response.json())
                    .then(sections => {
                        sections.forEach(section => {
                            const option = document.createElement('option');
                            option.value = section.id;
                            option.textContent = section.section_name;
                            sectionSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching sections:', error);
                    });
            }
        });
    </script>
</body>
</html>
