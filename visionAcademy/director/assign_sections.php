<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has director role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR]);

// Set page title
$pageTitle = "Assign Sections to Students";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$classes = [];
$sections = [];
$students = [];
$selectedClass = '';
$selectedSection = '';
$successMessage = '';
$errorMessage = '';

try {
    // Get all classes
    $stmt = $pdo->query("SELECT id, class_name, class_numeric FROM classes ORDER BY class_numeric");
    $classes = $stmt->fetchAll();

    // Handle form submissions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['assign_section'])) {
            $studentId = $_POST['student_id'];
            $sectionId = $_POST['section_id'];
            
            // Validate that the section belongs to the student's class
            $stmt = $pdo->prepare("
                SELECT s.class_id, sec.class_id as section_class_id 
                FROM students s 
                JOIN sections sec ON sec.id = ? 
                WHERE s.id = ?
            ");
            $stmt->execute([$sectionId, $studentId]);
            $validation = $stmt->fetch();
            
            if ($validation && $validation['class_id'] == $validation['section_class_id']) {
                // Update student's section
                $stmt = $pdo->prepare("UPDATE students SET section_id = ? WHERE id = ?");
                $stmt->execute([$sectionId, $studentId]);
                
                // Log the activity
                logActivity("assign_section", "students", $studentId, null, [
                    'section_id' => $sectionId
                ]);
                
                $successMessage = "Section assigned successfully!";
            } else {
                $errorMessage = "Invalid section assignment. The section must belong to the student's class.";
            }
        }
    }

    // Handle GET requests for class/section selection
    if (isset($_GET['class_id'])) {
        $selectedClass = $_GET['class_id'];
        
        // Get sections for the selected class
        $stmt = $pdo->prepare("SELECT id, section_name, room_number, capacity FROM sections WHERE class_id = ? ORDER BY section_name");
        $stmt->execute([$selectedClass]);
        $sections = $stmt->fetchAll();
        
        // Get students for the selected class (ALL students, not filtered by section)
        

// Get students for the selected class (ALL students, not filtered by section)
        $stmt = $pdo->prepare("
            SELECT s.id, s.id as student_id, u.first_name, u.last_name, s.section_id, sec.section_name
            FROM students s 
            JOIN users u ON s.user_id = u.id 
            LEFT JOIN sections sec ON s.section_id = sec.id 
            WHERE s.class_id = ? 
            ORDER BY u.first_name, u.last_name
        ");
        $stmt->execute([$selectedClass]);
        $students = $stmt->fetchAll();








    }

} catch (PDOException $e) {
    error_log("Error in assign_sections: " . $e->getMessage());
    $errorMessage = "An error occurred while processing your request. Please try again.";
}

// Get section capacity usage
$sectionUsage = [];
if ($selectedClass) {
    try {
        $stmt = $pdo->prepare("
            SELECT s.id as section_id, s.section_name, s.capacity, 
                   COUNT(st.id) as current_count
            FROM sections s 
            LEFT JOIN students st ON s.id = st.section_id 
            WHERE s.class_id = ? 
            GROUP BY s.id 
            ORDER BY s.section_name
        ");
        $stmt->execute([$selectedClass]);
        $sectionUsage = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching section usage: " . $e->getMessage());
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
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #0dcaf0;
        }
        
        .assignment-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .assignment-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .selection-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .student-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        
        .student-card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        
        .student-photo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .section-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background: white;
        }
        
        .progress {
            height: 8px;
            margin-top: 5px;
        }
        
        .capacity-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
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
        
        .student-list {
            max-height: 600px;
            overflow-y: auto;
        }
        
        .section-select {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ced4da;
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
        
        @media (max-width: 768px) {
            .student-photo {
                width: 40px;
                height: 40px;
            }
            
            .student-info {
                min-width: 150px;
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
                <h2 class="h3 mb-4">Assign Sections to Students</h2>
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

        <div class="assignment-container">
            <div class="assignment-header">
                <h4 class="mb-0"><i class="fas fa-users-cog me-2"></i>Section Assignment</h4>
                <p class="mb-0">Assign students to sections within their classes</p>
            </div>

            <div class="p-4">
                <!-- Class and Section Selection -->
                <div class="selection-card">
                    <h5 class="mb-3">Select Class and Section</h5>
                    <form method="GET" action="assign_sections.php" class="row g-3">
                        <div class="col-md-5">
                            <label for="class_id" class="form-label">Class</label>
                            <select class="form-select" id="class_id" name="class_id" required onchange="this.form.submit()">
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" 
                                        <?php echo ($selectedClass == $class['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name'] . ' (Grade ' . $class['class_numeric'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label for="section_id" class="form-label">Section (Pre-select)</label>
                            <select class="form-select" id="section_id" name="section_id">
                                <option value="">Select Section to Pre-fill</option>
                                <?php foreach ($sections as $section): ?>
                                    <option value="<?php echo $section['id']; ?>" 
                                        <?php echo ($selectedSection == $section['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($section['section_name'] . ' (Room: ' . $section['room_number'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <a href="assign_sections.php" class="btn btn-outline-secondary d-block">Clear Filters</a>
                        </div>
                    </form>
                </div>

                <?php if ($selectedClass): ?>
                    <!-- Section Capacity Overview -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="mb-3">Section Capacity Overview</h5>
                            <div class="row">
                                <?php foreach ($sectionUsage as $section): ?>
                                    <?php
                                    $usagePercentage = $section['capacity'] > 0 ? 
                                        round(($section['current_count'] / $section['capacity']) * 100) : 0;
                                    
                                    $progressColor = 'bg-success';
                                    if ($usagePercentage >= 90) $progressColor = 'bg-danger';
                                    elseif ($usagePercentage >= 75) $progressColor = 'bg-warning';
                                    ?>
                                    
                                    <div class="col-md-3 col-6 mb-3">
                                        <div class="section-card">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="mb-0"><?php echo htmlspecialchars($section['section_name']); ?></h6>
                                                <span class="badge <?php echo $usagePercentage >= 90 ? 'bg-danger' : 'bg-primary'; ?> capacity-badge">
                                                    <?php echo $section['current_count'] . '/' . $section['capacity']; ?>
                                                </span>
                                            </div>
                                            <div class="progress">
                                                <div class="progress-bar <?php echo $progressColor; ?>" 
                                                     role="progressbar" 
                                                     style="width: <?php echo $usagePercentage; ?>%"
                                                     aria-valuenow="<?php echo $usagePercentage; ?>" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                            <small class="text-muted"><?php echo $usagePercentage; ?>% full</small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Students List -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>Students</h5>
                                <span class="badge bg-primary"><?php echo count($students); ?> students</span>
                            </div>
                            
                            <?php if (!empty($students)): ?>
                                <div class="student-list">
                                    <?php foreach ($students as $student): ?>
                                        <div class="student-card">
                                            <div class="row align-items-center">
                                                <div class="col-md-1 text-center">
                                                    <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" 
                                                         alt="Student" class="student-photo">
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                                    <small class="text-muted">ID: <?php echo htmlspecialchars($student['student_id']); ?></small>
                                                </div>
                                                <div class="col-md-4">
                                                    <form method="POST" action="assign_sections.php" class="row g-2">
                                                        <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                                        <div class="col-8">
                                                            <select class="form-select section-select" name="section_id" required>
                                                                <option value="">Select Section</option>
                                                                <?php foreach ($sections as $section): ?>
                                                                    <option value="<?php echo $section['id']; ?>" 
                                                                        <?php 
                                                                        $isCurrentSection = ($student['section_id'] == $section['id']);
                                                                        $isPreSelected = ($selectedSection == $section['id'] && !$student['section_id']);
                                                                        echo ($isCurrentSection || $isPreSelected) ? 'selected' : ''; 
                                                                        ?>>
                                                                        <?php echo htmlspecialchars($section['section_name'] . ' (Room: ' . $section['room_number'] . ')'); ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-4">
                                                            <button type="submit" name="assign_section" class="btn btn-primary btn-sm">
                                                                <i class="fas fa-save me-1"></i> Assign
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="col-md-2">
                                                    <span class="badge <?php echo $student['section_id'] ? 'bg-success' : 'bg-warning'; ?>">
                                                        <?php echo $student['section_id'] ? 'Assigned' : 'Not Assigned'; ?>
                                                    </span>
                                                </div>
                                                <div class="col-md-2 text-end">
                                                    <small class="text-muted">
                                                        <?php echo $student['section_name'] ? htmlspecialchars($student['section_name']) : 'No section'; ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-user-graduate"></i>
                                    <h5>No Students Found</h5>
                                    <p>
                                        <?php if ($selectedSection): ?>
                                            No students found in the selected section.
                                        <?php else: ?>
                                            No students found in the selected class.
                                        <?php endif; ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                  
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-school"></i>
                        <h5>Select a Class</h5>
                        <p>Please select a class to view and assign sections to students.</p>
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
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form').forEach(form => {
                const submitBtn = form.querySelector('button[name="assign_section"]');
                const sectionSelect = form.querySelector('select[name="section_id"]');
                
                if (submitBtn && sectionSelect) {
                    // Handle submit button click
                    submitBtn.addEventListener('click', function(e) {
                        if (!sectionSelect.value) {
                            e.preventDefault();
                            alert('Please select a section before assigning.');
                            return false;
                        }
                    });
                    
                    // Allow form submission when section is selected
                    form.addEventListener('submit', function(e) {
                        if (!sectionSelect.value) {
                            e.preventDefault();
                            alert('Please select a section before assigning.');
                            return false;
                        }
                        // Form will submit normally if section is selected
                    });
                }
            });
        });
    </script>
</body>
</html>
