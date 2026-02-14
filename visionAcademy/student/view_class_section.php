<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has student role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

// Set page title
$pageTitle = "My Class & Section";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student details and class information
$studentDetails = [];
$classDetails = [];
$sectionDetails = [];
$classmates = [];
$classTeacher = [];
$subjectTeachers = [];

try {
    // Get student details with class and section information
    $stmt = $pdo->prepare("
        SELECT s.*, u.first_name, u.last_name, u.email, u.profile_picture,
               s.id as student_id,
               c.id as class_id, c.class_name, c.class_numeric, c.academic_year,
               sec.id as section_id, sec.section_name, sec.room_number, sec.capacity,
               t.id as teacher_id,
               ut.first_name as teacher_first, ut.last_name as teacher_last,
               ut.profile_picture as teacher_profile
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        LEFT JOIN teachers t ON c.class_teacher_id = t.id
        LEFT JOIN users ut ON t.user_id = ut.id
        WHERE s.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $studentDetails = $stmt->fetch();
    
    // Get classmates (students in the same class and section)
    if (!empty($studentDetails['class_id']) && !empty($studentDetails['section_id'])) {
        $stmt = $pdo->prepare("
            SELECT s.*, u.first_name, u.last_name, u.profile_picture
            FROM students s 
            JOIN users u ON s.user_id = u.id 
            WHERE s.class_id = ? AND s.section_id = ? AND s.id != ?
            ORDER BY u.first_name, u.last_name
        ");
        $stmt->execute([
            $studentDetails['class_id'], 
            $studentDetails['section_id'],
            $studentDetails['id']
        ]);
        $classmates = $stmt->fetchAll();
        
        // Get subject teachers for the class
        $stmt = $pdo->prepare("
            SELECT cs.*, s.subject_name, s.subject_code,
                   t.id as teacher_id, ut.first_name, ut.last_name, ut.profile_picture
            FROM class_subjects cs
            JOIN subjects s ON cs.subject_id = s.id
            JOIN teachers t ON cs.teacher_id = t.id
            JOIN users ut ON t.user_id = ut.id
            WHERE cs.class_id = ?
            ORDER BY s.subject_name
        ");
        $stmt->execute([$studentDetails['class_id']]);
        $subjectTeachers = $stmt->fetchAll();
    }
    
} catch (PDOException $e) {
    error_log("Error fetching class/section data: " . $e->getMessage());
    $_SESSION['message'] = "Error loading class information. Please try again later.";
    $_SESSION['message_type'] = "danger";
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
        
        .class-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        
        .class-card:hover {
            transform: translateY(-5px);
        }
        
        .class-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }
        
        .profile-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
        }
        
        .teacher-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .student-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .info-card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.1rem;
            color: var(--dark);
        }
        
        .stat-card {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 5px;
            color: var(--primary-color);
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .list-group-item {
            border: none;
            border-bottom: 1px solid #eee;
            padding: 12px 15px;
        }
        
        .list-group-item:last-child {
            border-bottom: none;
        }
        
        .subject-badge {
            background-color: var(--primary-color);
            color: white;
            padding: 0.3em 0.6em;
            border-radius: 4px;
            font-size: 0.8rem;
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
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h2 class="h3 mb-4">My Class & Section</h2>
                
                <?php if (!empty($studentDetails['class_id'])): ?>
                    <!-- Class Information -->
                    <div class="card class-card mb-4">
                        <div class="class-header">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h3 class="mb-1"><?php echo htmlspecialchars($studentDetails['class_name']); ?></h3>
                                    <p class="mb-0">
                                        <?php if (!empty($studentDetails['section_name'])): ?>
                                            Section <?php echo htmlspecialchars($studentDetails['section_name']); ?> • 
                                        <?php endif; ?>
                                        Academic Year: <?php echo htmlspecialchars($studentDetails['academic_year']); ?>
                                    </p>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <i class="fas fa-school fa-3x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="row">
                                <!-- Class Statistics -->
                                <div class="col-md-3 mb-4">
                                    <div class="stat-card">
                                        <div class="stat-number"><?php echo count($classmates) + 1; ?></div>
                                        <div class="stat-label">Total Students</div>
                                    </div>
                                    
                                    <div class="stat-card">
                                        <div class="stat-number"><?php echo count($subjectTeachers); ?></div>
                                        <div class="stat-label">Subjects</div>
                                    </div>
                                    
                                    <?php if (!empty($studentDetails['room_number'])): ?>
                                    <div class="stat-card">
                                        <div class="stat-number"><?php echo htmlspecialchars($studentDetails['room_number']); ?></div>
                                        <div class="stat-label">Room Number</div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Class Details -->
                                <div class="col-md-9">
                                    <div class="row">
                                        <?php if (!empty($studentDetails['teacher_first'])): ?>
                                        <div class="col-md-6 mb-3">
                                            <div class="info-card">
                                                <div class="info-label">Class Teacher</div>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo !empty($studentDetails['teacher_profile']) ? '../' . PROFILE_PIC_PATH . $studentDetails['teacher_profile'] : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png'; ?>" 
                                                         alt="Teacher" class="teacher-img me-3">
                                                    <div>
                                                        <div class="info-value"><?php echo htmlspecialchars($studentDetails['teacher_first'] . ' ' . $studentDetails['teacher_last']); ?></div>
                                                        <small class="text-muted">ID: <?php echo htmlspecialchars($studentDetails['teacher_id']); ?></small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <div class="col-md-6 mb-3">
                                            <div class="info-card">
                                                <div class="info-label">Academic Year</div>
                                                <div class="info-value"><?php echo htmlspecialchars($studentDetails['academic_year']); ?></div>
                                            </div>
                                        </div>
                                        
                                        <?php if (!empty($studentDetails['room_number'])): ?>
                                        <div class="col-md-6 mb-3">
                                            <div class="info-card">
                                                <div class="info-label">Classroom</div>
                                                <div class="info-value">Room <?php echo htmlspecialchars($studentDetails['room_number']); ?></div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($studentDetails['capacity'])): ?>
                                        <div class="col-md-6 mb-3">
                                            <div class="info-card">
                                                <div class="info-label">Class Capacity</div>
                                                <div class="info-value"><?php echo htmlspecialchars($studentDetails['capacity']); ?> students</div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Subject Teachers -->
                        <div class="col-lg-6 mb-4">
                            <div class="card class-card h-100">
                                <div class="card-header bg-white">
                                    <h5 class="card-title mb-0">Subject Teachers</h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($subjectTeachers)): ?>
                                        <div class="list-group list-group-flush">
                                            <?php foreach ($subjectTeachers as $teacher): ?>
                                                <div class="list-group-item d-flex align-items-center">
                                                    <img src="<?php echo !empty($teacher['profile_picture']) ? '../' . PROFILE_PIC_PATH . $teacher['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png'; ?>" 
                                                         alt="Teacher" class="teacher-img me-3">
                                                    <div class="flex-grow-1">
                                                        <div class="fw-bold"><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?></div>
                                                        <div class="text-muted"><?php echo htmlspecialchars($teacher['subject_name']); ?></div>
                                                    </div>
                                                    <span class="subject-badge"><?php echo htmlspecialchars($teacher['subject_code']); ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="empty-state">
                                            <i class="fas fa-chalkboard-teacher"></i>
                                            <p>No subject teachers assigned yet.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Classmates -->
                        <div class="col-lg-6 mb-4">
                            <div class="card class-card h-100">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">Classmates</h5>
                                    <span class="badge bg-primary"><?php echo count($classmates) + 1; ?> students</span>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($classmates)): ?>
                                        <div class="list-group list-group-flush">
                                            <!-- Current Student (highlighted) -->
                                            <div class="list-group-item d-flex align-items-center bg-light">
                                                <img src="<?php echo !empty($studentDetails['profile_picture']) ? '../' . PROFILE_PIC_PATH . $studentDetails['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                                     alt="You" class="student-img me-3">
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold"><?php echo htmlspecialchars($studentDetails['first_name'] . ' ' . $studentDetails['last_name']); ?> <span class="text-muted">(You)</span></div>
                                                    <small class="text-muted">ID: <?php echo htmlspecialchars($studentDetails['student_id']); ?></small>
                                                </div>
                                            </div>
                                            
                                            <!-- Other Students -->
                                            <?php foreach ($classmates as $classmate): ?>
                                                <div class="list-group-item d-flex align-items-center">
                                                    <img src="<?php echo !empty($classmate['profile_picture']) ? '../' . PROFILE_PIC_PATH . $classmate['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                                         alt="Classmate" class="student-img me-3">
                                                    <div class="flex-grow-1">
                                                        <div class="fw-bold"><?php echo htmlspecialchars($classmate['first_name'] . ' ' . $classmate['last_name']); ?></div>
                                                        <small class="text-muted">ID: <?php echo htmlspecialchars($classmate['id']); ?></small>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="empty-state">
                                            <i class="fas fa-user-friends"></i>
                                            <p>No other students in your class yet.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                <?php else: ?>
                    <!-- No Class Assigned -->
                    <div class="card class-card">
                        <div class="card-body">
                            <div class="empty-state">
                                <i class="fas fa-school"></i>
                                <h4>No Class Assigned</h4>
                                <p>You haven't been assigned to a class yet. Please contact the administration office.</p>
                                <a href="../contact.php" class="btn btn-primary mt-3">
                                    <i class="fas fa-envelope me-2"></i> Contact Administration
                                </a>
                            </div>
                        </div>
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
