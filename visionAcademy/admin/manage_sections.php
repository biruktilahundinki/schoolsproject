<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR]);

// Set page title
$pageTitle = "Manage Sections";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Handle form actions
$action = $_GET['action'] ?? '';
$section_id = $_GET['id'] ?? '';
$message = '';
$message_type = '';

// Delete section
if ($action === 'delete' && !empty($section_id)) {
    try {
        // Check if section has students assigned
        $stmt = $pdo->prepare("SELECT COUNT(*) as student_count FROM students WHERE section_id = ?");
        $stmt->execute([$section_id]);
        $result = $stmt->fetch();
        
        if ($result['student_count'] > 0) {
            $message = "Cannot delete section. There are students assigned to this section.";
            $message_type = "danger";
        } else {
            $stmt = $pdo->prepare("DELETE FROM sections WHERE id = ?");
            $stmt->execute([$section_id]);
            
            logActivity('delete_section', 'sections', $section_id, null, null);
            $message = "Section deleted successfully.";
            $message_type = "success";
        }
    } catch (PDOException $e) {
        $message = "Error deleting section: " . $e->getMessage();
        $message_type = "danger";
    }
}

// Get search parameters
$search = $_GET['search'] ?? '';
$class_filter = $_GET['class_filter'] ?? '';

// Build query for sections with filters
$query = "
    SELECT s.*, c.class_name, c.class_numeric, 
           (SELECT COUNT(*) FROM students WHERE section_id = s.id) as student_count
    FROM sections s 
    JOIN classes c ON s.class_id = c.id 
    WHERE 1=1
";

$params = [];

if (!empty($search)) {
    $query .= " AND (s.section_name LIKE ? OR s.room_number LIKE ?)";
    $search_term = "%$search%";
    $params = array_merge($params, [$search_term, $search_term]);
}

if (!empty($class_filter)) {
    $query .= " AND s.class_id = ?";
    $params[] = $class_filter;
}

$query .= " ORDER BY c.class_numeric, s.section_name";

// Get sections
$sections = [];
try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $sections = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching sections: " . $e->getMessage());
    $message = "Error fetching sections: " . $e->getMessage();
    $message_type = "danger";
}

// Get classes for filter dropdown and form
$classes = [];
try {
    $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric");
    $classes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching classes: " . $e->getMessage());
}

// Handle form submission for adding/editing sections
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $section_name = sanitizeInput($_POST['section_name']);
    $class_id = $_POST['class_id'];
    $room_number = sanitizeInput($_POST['room_number']);
    $capacity = $_POST['capacity'];
    
    // Validation
    if (empty($section_name) || empty($class_id)) {
        $message = "Section name and class are required.";
        $message_type = "danger";
    } else {
        try {
            if (empty($id)) {
                // Add new section
                $stmt = $pdo->prepare("INSERT INTO sections (section_name, class_id, room_number, capacity) VALUES (?, ?, ?, ?)");
                $stmt->execute([$section_name, $class_id, $room_number, $capacity]);
                $section_id = $pdo->lastInsertId();
                
                logActivity('add_section', 'sections', $section_id, null, [
                    'section_name' => $section_name,
                    'class_id' => $class_id,
                    'room_number' => $room_number,
                    'capacity' => $capacity
                ]);
                
                $message = "Section added successfully.";
                $message_type = "success";
            } else {
                // Update existing section
                // Get old values first for audit log
                $stmt = $pdo->prepare("SELECT * FROM sections WHERE id = ?");
                $stmt->execute([$id]);
                $old_section = $stmt->fetch();
                
                $stmt = $pdo->prepare("UPDATE sections SET section_name = ?, class_id = ?, room_number = ?, capacity = ? WHERE id = ?");
                $stmt->execute([$section_name, $class_id, $room_number, $capacity, $id]);
                
                logActivity('update_section', 'sections', $id, [
                    'section_name' => $old_section['section_name'],
                    'class_id' => $old_section['class_id'],
                    'room_number' => $old_section['room_number'],
                    'capacity' => $old_section['capacity']
                ], [
                    'section_name' => $section_name,
                    'class_id' => $class_id,
                    'room_number' => $room_number,
                    'capacity' => $capacity
                ]);
                
                $message = "Section updated successfully.";
                $message_type = "success";
            }
            
            // Refresh the page to show changes
            header("Location: manage_sections.php?message=" . urlencode($message) . "&message_type=" . $message_type);
            exit();
            
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "A section with this name already exists for the selected class.";
            } else {
                $message = "Error saving section: " . $e->getMessage();
            }
            $message_type = "danger";
        }
    }
}

// Get section data for editing
$edit_section = null;
if ($action === 'edit' && !empty($section_id)) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM sections WHERE id = ?");
        $stmt->execute([$section_id]);
        $edit_section = $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching section for editing: " . $e->getMessage());
        $message = "Error loading section data.";
        $message_type = "danger";
    }
}

// Check for message from URL parameters
if (isset($_GET['message']) && isset($_GET['message_type'])) {
    $message = $_GET['message'];
    $message_type = $_GET['message_type'];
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
    
    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Custom Styles -->
    <style>
        .section-card {
            transition: transform 0.3s;
            border-left: 4px solid #0d6efd;
        }
        
        .section-card:hover {
            transform: translateY(-2px);
        }
        
        .capacity-bar {
            height: 8px;
            background-color: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .capacity-fill {
            height: 100%;
            background-color: #198754;
            border-radius: 4px;
        }
        
        .capacity-high {
            background-color: #dc3545;
        }
        
        .capacity-medium {
            background-color: #ffc107;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .filter-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .action-buttons .btn {
            margin-right: 5px;
        }
        
        /* Fix for DataTables column alignment */
        #sectionsTable th, #sectionsTable td {
            vertical-align: middle;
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">Manage Sections</h2>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sectionModal">
                        <i class="fas fa-plus me-1"></i> Add New Section
                    </button>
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
                    <h5 class="mb-3">Filter Sections</h5>
                    <form method="GET" action="">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <input type="text" class="form-control" name="search" placeholder="Search by section name or room..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div class="col-md-5">
                                <select class="form-select" name="class_filter">
                                    <option value="">All Classes</option>
                                    <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" 
                                        <?php echo ($class_filter == $class['id']) ? 'selected' : ''; ?>>
                                        Grade <?php echo htmlspecialchars($class['class_numeric']); ?> - <?php echo htmlspecialchars($class['class_name']); ?>
                                    </option>
                                    <?php endforeach; ?>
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

        <!-- Sections Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped" id="sectionsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Section Name</th>
                                        <th>Class</th>
                                        <th>Room Number</th>
                                        <th>Capacity</th>
                                        <th>Students</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($sections)): ?>
                                        <?php foreach ($sections as $section): 
                                            $capacity_percent = $section['capacity'] > 0 ? 
                                                min(100, ($section['student_count'] / $section['capacity']) * 100) : 0;
                                            $capacity_class = '';
                                            if ($capacity_percent >= 90) $capacity_class = 'capacity-high';
                                            elseif ($capacity_percent >= 70) $capacity_class = 'capacity-medium';
                                        ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($section['section_name']); ?></strong>
                                                </td>
                                                <td>
                                                    Grade <?php echo htmlspecialchars($section['class_numeric']); ?> - 
                                                    <?php echo htmlspecialchars($section['class_name']); ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($section['room_number'])): ?>
                                                        <?php echo htmlspecialchars($section['room_number']); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">Not assigned</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="me-3">
                                                            <?php echo $section['student_count']; ?> / <?php echo $section['capacity']; ?>
                                                        </div>
                                                        <div class="capacity-bar" style="width: 100px;">
                                                            <div class="capacity-fill <?php echo $capacity_class; ?>" 
                                                                 style="width: <?php echo $capacity_percent; ?>%"></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $section['student_count'] > 0 ? 'primary' : 'secondary'; ?>">
                                                        <?php echo $section['student_count']; ?> students
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-warning" 
                                                                onclick="editSection(<?php echo $section['id']; ?>, '<?php echo htmlspecialchars($section['section_name'], ENT_QUOTES); ?>', <?php echo $section['class_id']; ?>, '<?php echo htmlspecialchars($section['room_number'] ?? '', ENT_QUOTES); ?>', <?php echo $section['capacity']; ?>)">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-danger" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#deleteModal<?php echo $section['id']; ?>">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </div>
                                                    
                                                    <!-- Delete Confirmation Modal -->
                                                    <div class="modal fade" id="deleteModal<?php echo $section['id']; ?>" tabindex="-1">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Confirm Delete</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Are you sure you want to delete section <strong><?php echo htmlspecialchars($section['section_name']); ?></strong>?</p>
                                                                    <?php if ($section['student_count'] > 0): ?>
                                                                    <p class="text-danger">
                                                                        <i class="fas fa-exclamation-triangle"></i> 
                                                                        This section has <?php echo $section['student_count']; ?> students assigned. 
                                                                        You must reassign these students before deleting.
                                                                    </p>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <?php if ($section['student_count'] == 0): ?>
                                                                    <a href="manage_sections.php?action=delete&id=<?php echo $section['id']; ?>" 
                                                                       class="btn btn-danger">Delete</a>
                                                                    <?php else: ?>
                                                                    <a href="../record_officer/manage_students.php?section_filter=<?php echo $section['id']; ?>" 
                                                                       class="btn btn-warning">Manage Students</a>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <!-- This row is commented out to prevent DataTables column count error -->
                                        <!-- The "No sections found" message will be handled by DataTables itself -->
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Modal -->
    <div class="modal fade" id="sectionModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="">
                    <input type="hidden" name="id" id="sectionId">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Add New Section</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="section_name" class="form-label">Section Name *</label>
                                <input type="text" class="form-control" id="section_name" name="section_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="class_id" class="form-label">Class *</label>
                                <select class="form-select" id="class_id" name="class_id" required>
                                    <option value="">Select Class</option>
                                    <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>">
                                        Grade <?php echo htmlspecialchars($class['class_numeric']); ?> - <?php echo htmlspecialchars($class['class_name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="room_number" class="form-label">Room Number</label>
                                <input type="text" class="form-control" id="room_number" name="room_number">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="capacity" class="form-label">Capacity</label>
                                <input type="number" class="form-control" id="capacity" name="capacity" value="40" min="1" max="100">
                                <div class="form-text">Maximum number of students in this section</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Section</button>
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
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Initialize DataTables
        $(document).ready(function() {
            $('#sectionsTable').DataTable({
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search sections...",
                    emptyTable: "No sections found. Try adjusting your filters or add new sections.",
                    zeroRecords: "No matching sections found."
                },
                pageLength: 25,
                order: [[1, 'asc'], [0, 'asc']], // Sort by class then section name
                columnDefs: [
                    { orderable: false, targets: 5 } // Disable sorting on actions column
                ]
            });
        });

        // Edit section function
        function editSection(id, name, classId, roomNumber, capacity) {
            document.getElementById('modalTitle').textContent = 'Edit Section';
            document.getElementById('sectionId').value = id;
            document.getElementById('section_name').value = name;
            document.getElementById('class_id').value = classId;
            document.getElementById('room_number').value = roomNumber || '';
            document.getElementById('capacity').value = capacity || '40';
            
            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('sectionModal'));
            modal.show();
        }

        // Reset modal when hidden
        document.getElementById('sectionModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('modalTitle').textContent = 'Add New Section';
            document.getElementById('sectionId').value = '';
            document.getElementById('section_name').value = '';
            document.getElementById('class_id').value = '';
            document.getElementById('room_number').value = '';
            document.getElementById('capacity').value = '40';
        });
    </script>
</body>
</html>