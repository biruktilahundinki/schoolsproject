<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has record officer role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_RECORD_OFFICER, ROLE_ADMIN, ROLE_DIRECTOR, ROLE_TEACHER]);

// Set page title
$pageTitle = "Student Profile";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student ID from URL
$student_id = $_GET['id'] ?? '';
if (empty($student_id)) {
    header("Location: view_students.php");
    exit();
}

// Get student details
$student = [];
$grades = [];
$attendance = [];
$comments = [];

try {
    // Get student details
    $stmt = $pdo->prepare("
        SELECT s.*, u.username, u.email, u.first_name, u.last_name, u.status as user_status, 
               u.profile_picture, u.last_login, u.created_at as user_created,
               c.class_name, c.class_numeric, sec.section_name
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        WHERE s.id = ?
    ");
    $stmt->execute([$student_id]);
    $student = $stmt->fetch();
    
    if (!$student) {
        $_SESSION['message'] = "Student not found with ID: $student_id";
        $_SESSION['message_type'] = 'danger';
        header("Location: view_students.php");
        exit();
    }
    
    // Get academic records - simplified query without teacher name
    $stmt = $pdo->prepare("
        SELECT g.*, sub.subject_name, sub.subject_code
        FROM grades g
        LEFT JOIN subjects sub ON g.subject_id = sub.id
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
    
    // Get teacher comments - simplified without subject name
    $stmt = $pdo->prepare("
        SELECT tc.*, u.first_name, u.last_name
        FROM teacher_comments tc
        JOIN teachers t ON tc.teacher_id = t.id
        JOIN users u ON t.user_id = u.id
        WHERE tc.student_id = ?
        ORDER BY tc.term, tc.created_at DESC
    ");
    $stmt->execute([$student_id]);
    $comments = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error fetching student details: " . $e->getMessage());
    $_SESSION['message'] = "Error loading student data: " . $e->getMessage();
    $_SESSION['message_type'] = 'danger';
    header("Location: view_students.php");
    exit();
}

// Function to determine grade color
function getGradeColor($grade) {
    switch ($grade) {
        case 'A+': case 'A': return 'success';
        case 'B+': case 'B': return 'primary';
        case 'C+': case 'C': return 'info';
        case 'D': return 'warning';
        case 'F': return 'danger';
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
    
    <!-- Custom Styles -->
    <style>
        .student-profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #0d6efd;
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
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .attendance-number {
            font-size: 2rem;
            font-weight: bold;
        }
        
        .nav-tabs .nav-link.active {
            font-weight: 600;
            border-bottom: 3px solid #0d6efd;
        }
        
        .comment-card {
            border-left: 4px solid #28a745;
            margin-bottom: 15px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .empty-data {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-data i {
            font-size: 3rem;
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
                <p class="text-muted"><?php echo htmlspecialchars($student['student_id']); ?></p>
                <span class="badge bg-<?php echo $student['user_status'] == 'active' ? 'success' : ($student['user_status'] == 'suspended' ? 'danger' : 'secondary'); ?>">
                    <?php echo ucfirst($student['user_status']); ?>
                </span>
                
                <div class="mt-4">
                    <a href="../record_officer/generate_report_cards.php?student_id=<?php echo $student_id; ?>" 
                       class="btn btn-outline-primary btn-sm me-2">
                        <i class="fas fa-file-pdf me-1"></i> Report Card
                    </a>
                    <a href="../record_officer/generate_transcripts.php?student_id=<?php echo $student_id; ?>" 
                       class="btn btn-outline-info btn-sm">
                        <i class="fas fa-scroll me-1"></i> Transcript
                    </a>
                </div>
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

        <!-- Quick Stats -->
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value"><?php echo count($grades); ?></div>
                <div class="stat-label">Graded Subjects</div>
            </div>
            <div class="stat-item">
                <div class="stat-value"><?php echo $attendance && $attendance['total_days'] > 0 ? round(($attendance['present_days'] / $attendance['total_days']) * 100) : 0; ?>%</div>
                <div class="stat-label">Attendance Rate</div>
            </div>
            <div class="stat-item">
                <div class="stat-value"><?php echo count($comments); ?></div>
                <div class="stat-label">Teacher Comments</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">
                    <?php
                    $avgGrade = 'N/A';
                    if (!empty($grades)) {
                        $total = 0;
                        $count = 0;
                        foreach ($grades as $grade) {
                            $total += ($grade['continuous_assessment'] + $grade['final_exam']);
                            $count++;
                        }
                        $avgGrade = $count > 0 ? round($total / $count, 1) : 'N/A';
                    }
                    echo $avgGrade;
                    ?>
                </div>
                <div class="stat-label">Average Score</div>
            </div>
        </div>

        <!-- Academic Information Tabs -->
        <ul class="nav nav-tabs mb-4" id="studentTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="grades-tab" data-bs-toggle="tab" data-bs-target="#grades" type="button" role="tab">Academic Records</button>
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
                                                    <td>
                                                        <div><?php echo htmlspecialchars($grade['subject_name'] ?? 'N/A'); ?></div>
                                                        <small class="text-muted"><?php echo htmlspecialchars($grade['subject_code'] ?? ''); ?></small>
                                                    </td>
                                                    <td><?php echo $grade['continuous_assessment']; ?></td>
                                                    <td><?php echo $grade['final_exam']; ?></td>
                                                    <td><strong><?php echo $grade['continuous_assessment'] + $grade['final_exam']; ?></strong></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo getGradeColor($grade['grade']); ?>">
                                                            <?php echo $grade['grade']; ?>
                                                        </span>
                                                    </td>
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
                    <div class="empty-data">
                        <i class="fas fa-book-open"></i>
                        <h5>No Academic Records</h5>
                        <p>This student doesn't have any grade records yet.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Attendance Tab -->
            <div class="tab-pane fade" id="attendance" role="tabpanel">
                <?php if ($attendance && $attendance['total_days'] > 0): ?>
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="attendance-card bg-success text-white">
                                <div class="attendance-number"><?php echo round(($attendance['present_days'] / $attendance['total_days']) * 100); ?>%</div>
                                <div>Attendance Rate</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="attendance-card bg-primary text-white">
                                <div class="attendance-number"><?php echo $attendance['present_days']; ?></div>
                                <div>Present Days</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="attendance-card bg-danger text-white">
                                <div class="attendance-number"><?php echo $attendance['absent_days']; ?></div>
                                <div>Absent Days</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="attendance-card bg-warning text-dark">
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
                    <div class="empty-data">
                        <i class="fas fa-calendar-times"></i>
                        <h5>No Attendance Records</h5>
                        <p>This student doesn't have any attendance records yet.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Comments Tab -->
            <div class="tab-pane fade" id="comments" role="tabpanel">
                <?php if (!empty($comments)): ?>
                    <div class="row">
                        <?php foreach ($comments as $comment): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card comment-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title mb-0">
                                            <?php echo htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']); ?>
                                        </h6>
                                        <div>
                                            <span class="badge bg-info"><?php echo ucfirst($comment['term']); ?></span>
                                            <small class="text-muted"><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></small>
                                        </div>
                                    </div>
                                    
                                    <?php if (!empty($comment['academic_comment'])): ?>
                                    <p class="mb-2"><strong>Academic Performance:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($comment['academic_comment'])); ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($comment['behavioral_comment'])): ?>
                                    <p class="mb-0"><strong>Behavioral Notes:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($comment['behavioral_comment'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-data">
                        <i class="fas fa-comments"></i>
                        <h5>No Teacher Comments</h5>
                        <p>This student doesn't have any teacher comments yet.</p>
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
    
    <script>
        // Initialize tabs
        document.addEventListener('DOMContentLoaded', function() {
            const triggerTabList = document.querySelectorAll('#studentTabs button');
            triggerTabList.forEach(triggerEl => {
                new bootstrap.Tab(triggerEl);
            });
        });
    </script>
</body>
</html>