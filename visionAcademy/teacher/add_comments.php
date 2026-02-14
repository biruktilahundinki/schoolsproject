<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has teacher role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_TEACHER);

// Set page title
$pageTitle = "Add Student Comments";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get teacher details
$teacherDetails = [];
$assignedClasses = [];
$students = [];
$existingComments = [];
$successMessage = '';
$errorMessage = '';

// Form variables
$selectedClass = '';
$selectedStudent = '';
$selectedTerm = '';
$behavioralComment = '';
$academicComment = '';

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
        SELECT DISTINCT c.id, c.class_name, c.class_numeric
        FROM classes c 
        JOIN class_subjects cs ON c.id = cs.class_id
        WHERE cs.teacher_id = ?
        ORDER BY c.class_numeric, c.class_name
    ");
    $stmt->execute([$_SESSION['teacher_id']]);
    $assignedClasses = $stmt->fetchAll();

    // Handle form submissions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['save_comment'])) {
            $selectedStudent = $_POST['student_id'];
            $selectedTerm = $_POST['term'];
            $behavioralComment = trim($_POST['behavioral_comment']);
            $academicComment = trim($_POST['academic_comment']);
            
            // Validate inputs
            if (empty($selectedStudent) || empty($selectedTerm)) {
                $errorMessage = "Please select a student and term.";
            } elseif (empty($behavioralComment) && empty($academicComment)) {
                $errorMessage = "Please provide at least one comment.";
            } else {
                // Check if comment already exists for this student and term
                $stmt = $pdo->prepare("
                    SELECT id FROM teacher_comments 
                    WHERE student_id = ? AND teacher_id = ? AND term = ?
                ");
                $stmt->execute([$selectedStudent, $_SESSION['teacher_id'], $selectedTerm]);
                
                if ($stmt->rowCount() > 0) {
                    // Update existing comment
                    $stmt = $pdo->prepare("
                        UPDATE teacher_comments 
                        SET behavioral_comment = ?, academic_comment = ?, created_at = NOW()
                        WHERE student_id = ? AND teacher_id = ? AND term = ?
                    ");
                    $stmt->execute([
                        $behavioralComment, $academicComment,
                        $selectedStudent, $_SESSION['teacher_id'], $selectedTerm
                    ]);
                    $action = "update_comment";
                } else {
                    // Insert new comment
                    $stmt = $pdo->prepare("
                        INSERT INTO teacher_comments 
                        (student_id, teacher_id, term, behavioral_comment, academic_comment, created_at)
                        VALUES (?, ?, ?, ?, ?, NOW())
                    ");
                    $stmt->execute([
                        $selectedStudent, $_SESSION['teacher_id'], $selectedTerm,
                        $behavioralComment, $academicComment
                    ]);
                    $action = "add_comment";
                }
                
                // Log the activity
                logActivity($action, "teacher_comments", null, null, [
                    'student_id' => $selectedStudent,
                    'term' => $selectedTerm,
                    'teacher_id' => $_SESSION['teacher_id']
                ]);
                
                $successMessage = "Comment saved successfully!";
                
                // Clear form
                $behavioralComment = '';
                $academicComment = '';
            }
        }
    }

    // Handle GET requests for student selection
    if (isset($_GET['class_id'])) {
        $selectedClass = $_GET['class_id'];
        
        // Get students for the selected class
        $stmt = $pdo->prepare("
            SELECT s.id, s.id as student_id, u.first_name, u.last_name
            FROM students s
            JOIN users u ON s.user_id = u.id
            WHERE s.class_id = ?
            ORDER BY u.first_name, u.last_name
        ");
        $stmt->execute([$selectedClass]);
        $students = $stmt->fetchAll();
    }

    // If a student is selected, get existing comments
    if (isset($_GET['student_id'])) {
        $selectedStudent = $_GET['student_id'];
        
        $stmt = $pdo->prepare("
            SELECT * FROM teacher_comments 
            WHERE student_id = ? AND teacher_id = ?
            ORDER BY term, created_at DESC
        ");
        $stmt->execute([$selectedStudent, $_SESSION['teacher_id']]);
        $existingComments = $stmt->fetchAll();
    }

    // Get current term
    $currentTerm = getCurrentTerm();
    if (empty($selectedTerm)) {
        $selectedTerm = $currentTerm;
    }

} catch (PDOException $e) {
    error_log("Error in add_comments: " . $e->getMessage());
    $errorMessage = "An error occurred while processing your request. Please try again.";
}

function getCurrentTerm() {
    $currentMonth = date('n');
    if ($currentMonth >= 1 && $currentMonth <= 4) {
        return 'term1';
    } elseif ($currentMonth >= 5 && $currentMonth <= 8) {
        return 'term2';
    } else {
        return 'term3';
    }
}

function getTermDisplay($term) {
    return ucfirst(str_replace('term', 'Term ', $term));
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
        
        .comments-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .comments-header {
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
        
        .comment-form {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .comment-history {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .student-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }
        
        .student-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .student-photo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .comment-item {
            border-left: 3px solid var(--primary-color);
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        
        .term-badge {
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
        
        .character-count {
            font-size: 0.8rem;
            color: var(--secondary-color);
            text-align: right;
        }
        
        .character-count.limit {
            color: var(--danger-color);
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .student-photo {
                width: 40px;
                height: 40px;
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
                <h2 class="h3 mb-4">Add Student Comments</h2>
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

        <div class="comments-container">
            <div class="comments-header">
                <h4 class="mb-0"><i class="fas fa-comment me-2"></i>Student Comments</h4>
                <p class="mb-0">Provide feedback on student behavior and academic performance</p>
            </div>

            <div class="p-4">
                <!-- Class and Student Selection -->
                <div class="selection-card">
                    <h5 class="mb-3">Select Class and Student</h5>
                    <form method="GET" action="add_comments.php" class="row g-3">
                        <div class="col-md-6">
                            <label for="class_id" class="form-label">Class</label>
                            <select class="form-select" id="class_id" name="class_id" required 
                                    onchange="this.form.submit()">
                                <option value="">Select Class</option>
                                <?php foreach ($assignedClasses as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" 
                                        <?php echo ($selectedClass == $class['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name'] . ' (Grade ' . $class['class_numeric'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="student_id" class="form-label">Student</label>
                            <select class="form-select" id="student_id" name="student_id" required 
                                    onchange="this.form.submit()">
                                <option value="">Select Student</option>
                                <?php if ($selectedClass && !empty($students)): ?>
                                    <?php foreach ($students as $student): ?>
                                        <option value="<?php echo $student['id']; ?>" 
                                            <?php echo ($selectedStudent == $student['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'] . ' (' . $student['student_id'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </form>
                </div>

                <?php if ($selectedStudent && !empty($students)): ?>
                    <?php 
                    // Find the selected student
                    $currentStudent = null;
                    foreach ($students as $student) {
                        if ($student['id'] == $selectedStudent) {
                            $currentStudent = $student;
                            break;
                        }
                    }
                    ?>
                    
                    <!-- Student Information -->
                    <div class="student-card">
                        <div class="d-flex align-items-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" 
                                 alt="Student" class="student-photo me-3">
                            <div class="flex-grow-1">
                                <h5 class="mb-1"><?php echo htmlspecialchars($currentStudent['first_name'] . ' ' . $currentStudent['last_name']); ?></h5>
                                <p class="mb-0 text-muted">Student ID: <?php echo htmlspecialchars($currentStudent['student_id']); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Comment Form -->
                        <div class="col-lg-6 mb-4">
                            <div class="comment-form">
                                <h5 class="mb-3">Add New Comment</h5>
                                <form method="POST" action="add_comments.php">
                                    <input type="hidden" name="student_id" value="<?php echo $selectedStudent; ?>">
                                    
                                    <div class="mb-3">
                                        <label for="term" class="form-label">Term</label>
                                        <select class="form-select" id="term" name="term" required>
                                            <option value="term1" <?php echo ($selectedTerm == 'term1') ? 'selected' : ''; ?>>Term 1</option>
                                            <option value="term2" <?php echo ($selectedTerm == 'term2') ? 'selected' : ''; ?>>Term 2</option>
                                            <option value="term3" <?php echo ($selectedTerm == 'term3') ? 'selected' : ''; ?>>Term 3</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="behavioral_comment" class="form-label">Behavioral Comment</label>
                                        <textarea class="form-control" id="behavioral_comment" name="behavioral_comment" 
                                                  rows="4" placeholder="Enter comments on student behavior, attitude, participation, etc."
                                                  oninput="updateCharacterCount(this, 'behavioral-count')"><?php echo htmlspecialchars($behavioralComment); ?></textarea>
                                        <div class="character-count" id="behavioral-count">0/500 characters</div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="academic_comment" class="form-label">Academic Comment</label>
                                        <textarea class="form-control" id="academic_comment" name="academic_comment" 
                                                  rows="4" placeholder="Enter comments on academic performance, strengths, areas for improvement, etc."
                                                  oninput="updateCharacterCount(this, 'academic-count')"><?php echo htmlspecialchars($academicComment); ?></textarea>
                                        <div class="character-count" id="academic-count">0/500 characters</div>
                                    </div>
                                    
                                    <button type="submit" name="save_comment" class="btn btn-primary w-100">
                                        <i class="fas fa-save me-2"></i> Save Comment
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Comment History -->
                        <div class="col-lg-6">
                            <div class="comment-history">
                                <h5 class="mb-3">Comment History</h5>
                                
                                <?php if (!empty($existingComments)): ?>
                                    <?php foreach ($existingComments as $comment): ?>
                                        <div class="comment-item">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge bg-primary term-badge">
                                                    <?php echo getTermDisplay($comment['term']); ?>
                                                </span>
                                                <small class="text-muted">
                                                    <?php echo date('M j, Y', strtotime($comment['created_at'])); ?>
                                                </small>
                                            </div>
                                            
                                            <?php if (!empty($comment['behavioral_comment'])): ?>
                                                <div class="mb-2">
                                                    <strong>Behavioral:</strong>
                                                    <p class="mb-1"><?php echo nl2br(htmlspecialchars($comment['behavioral_comment'])); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($comment['academic_comment'])): ?>
                                                <div>
                                                    <strong>Academic:</strong>
                                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($comment['academic_comment'])); ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="empty-state">
                                        <i class="fas fa-comment-slash"></i>
                                        <p>No comments yet for this student</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-user-graduate"></i>
                        <h5>Select a Student</h5>
                        <p>Please select a class and student to add or view comments.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Comment Guidelines -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Comment Guidelines</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Behavioral Comments:</h6>
                        <ul class="small">
                            <li>Focus on specific behaviors rather than general traits</li>
                            <li>Mention positive contributions and areas for improvement</li>
                            <li>Be constructive and supportive</li>
                            <li>Note participation, attitude, and collaboration</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Academic Comments:</h6>
                        <ul class="small">
                            <li>Highlight strengths and achievements</li>
                            <li>Identify specific areas needing improvement</li>
                            <li>Suggest strategies for academic growth</li>
                            <li>Note progress over time</li>
                        </ul>
                    </div>
                </div>
                <div class="alert alert-info mt-3 mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Tip:</strong> Comments are visible to school administrators, record officers, and the student's guardians.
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
            // Initialize character counts
            document.querySelectorAll('textarea').forEach(textarea => {
                const countId = textarea.id + '-count';
                updateCharacterCount(textarea, countId);
            });
        });
        
        function updateCharacterCount(textarea, countId) {
            const countElement = document.getElementById(countId);
            const charCount = textarea.value.length;
            const maxChars = 500;
            
            countElement.textContent = `${charCount}/${maxChars} characters`;
            
            if (charCount > maxChars) {
                countElement.classList.add('limit');
                // Truncate the text if it exceeds the limit
                if (charCount > maxChars) {
                    textarea.value = textarea.value.substring(0, maxChars);
                    updateCharacterCount(textarea, countId);
                }
            } else {
                countElement.classList.remove('limit');
            }
        }
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const behavioralComment = document.getElementById('behavioral_comment').value.trim();
            const academicComment = document.getElementById('academic_comment').value.trim();
            
            if (behavioralComment === '' && academicComment === '') {
                e.preventDefault();
                alert('Please provide at least one comment (behavioral or academic).');
                return false;
            }
            
            // Check character limits
            if (behavioralComment.length > 500 || academicComment.length > 500) {
                e.preventDefault();
                alert('Comments cannot exceed 500 characters.');
                return false;
            }
        });
    </script>
</body>
</html>
