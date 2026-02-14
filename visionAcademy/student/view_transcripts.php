<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has student role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

// Set page title
$pageTitle = "My Transcripts";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student details
$studentDetails = [];
$transcripts = [];
$cumulativeStats = [
    'total_subjects' => 0,
    'total_credits' => 0,
    'gpa' => 0
];

try {
    // Get student details
    $stmt = $pdo->prepare("
        SELECT s.*, u.first_name, u.last_name, u.email, u.profile_picture,
               c.class_name, c.class_numeric, sec.section_name,
               s.id as student_id
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        WHERE s.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $studentDetails = $stmt->fetch();
    
    // Get all grades for the student
    $stmt = $pdo->prepare("
        SELECT g.*, s.subject_name, s.subject_code, 
               g.continuous_assessment, g.mid_exam, g.final_exam, g.total_score, g.grade, g.term,
               g.recorded_at, t.first_name as teacher_first, t.last_name as teacher_last,
               st.id as student_id, tr.id as teacher_id
        FROM grades g 
        JOIN subjects s ON g.subject_id = s.id 
        JOIN students st ON g.student_id = st.id
        JOIN teachers tr ON g.recorded_by = tr.id
        JOIN users t ON tr.user_id = t.id
        WHERE st.user_id = ? 
        ORDER BY g.term, s.subject_name
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $allGrades = $stmt->fetchAll();
    
    // Organize grades by term
    $transcripts = [];
    foreach ($allGrades as $grade) {
        $term = $grade['term'];
        if (!isset($transcripts[$term])) {
            $transcripts[$term] = [
                'grades' => [],
                'term_stats' => [
                    'total_subjects' => 0,
                    'total_score' => 0,
                    'average_score' => 0,
                    'term_gpa' => 0
                ]
            ];
        }
        
        $transcripts[$term]['grades'][] = $grade;
        $transcripts[$term]['term_stats']['total_subjects']++;
        $transcripts[$term]['term_stats']['total_score'] += $grade['total_score'];
        
        // Calculate GPA points based on grade
        $gradePoints = 0;
        foreach (GRADE_SCALE as $letter => $scale) {
            if ($grade['total_score'] >= $scale['min'] && $grade['total_score'] <= $scale['max']) {
                $gradePoints = $scale['points'];
                break;
            }
        }
        $transcripts[$term]['term_stats']['term_gpa'] += $gradePoints;
    }
    
    // Calculate term averages and cumulative stats
    foreach ($transcripts as $term => $data) {
        if ($data['term_stats']['total_subjects'] > 0) {
            $transcripts[$term]['term_stats']['average_score'] = 
                round($data['term_stats']['total_score'] / $data['term_stats']['total_subjects'], 2);
            $transcripts[$term]['term_stats']['term_gpa'] = 
                round($data['term_stats']['term_gpa'] / $data['term_stats']['total_subjects'], 2);
            
            // Update cumulative stats
            $cumulativeStats['total_subjects'] += $data['term_stats']['total_subjects'];
            $cumulativeStats['total_credits'] += $data['term_stats']['total_subjects']; // Assuming each subject is 1 credit
            $cumulativeStats['gpa'] += $data['term_stats']['term_gpa'] * $data['term_stats']['total_subjects'];
        }
    }
    
    // Calculate cumulative GPA
    if ($cumulativeStats['total_subjects'] > 0) {
        $cumulativeStats['gpa'] = round($cumulativeStats['gpa'] / $cumulativeStats['total_subjects'], 2);
    }
    
} catch (PDOException $e) {
    error_log("Error fetching transcript data: " . $e->getMessage());
    $_SESSION['message'] = "Error loading transcripts. Please try again later.";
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
        
        .transcript-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .transcript-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }
        
        .school-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: white;
            padding: 10px;
            border-radius: 50%;
        }
        
        .term-badge {
            font-size: 0.9rem;
            padding: 0.5em 0.8em;
        }
        
        .grade-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }
        
        .stats-card {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .stats-number {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .download-btn {
            transition: all 0.3s;
        }
        
        .download-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .gpa-display {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
            text-align: center;
            margin: 15px 0;
        }
        
        .subject-row:hover {
            background-color: #f8f9fa;
        }
        
        .print-only {
            display: none;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            
            .print-only {
                display: block;
            }
            
            .transcript-card {
                box-shadow: none;
                border: 1px solid #dee2e6;
            }
            
            .container-fluid {
                padding: 0;
            }
            
            body {
                background-color: white !important;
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">My Transcripts</h2>
                    <div class="no-print">
                        <button class="btn btn-outline-primary" onclick="window.print()">
                            <i class="fas fa-print me-1"></i> Print Transcript
                        </button>
                    </div>
                </div>
                
                <!-- Cumulative Statistics -->
                <div class="row mb-4 no-print">
                    <div class="col-md-3 mb-3">
                        <div class="stats-card bg-light">
                            <div class="stats-number"><?php echo $cumulativeStats['total_subjects']; ?></div>
                            <div class="stats-label">Total Subjects</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card bg-light">
                            <div class="stats-number"><?php echo $cumulativeStats['total_credits']; ?></div>
                            <div class="stats-label">Total Credits</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card bg-light">
                            <div class="stats-number"><?php echo count($transcripts); ?></div>
                            <div class="stats-label">Terms Completed</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card bg-primary text-white">
                            <div class="stats-number"><?php echo $cumulativeStats['gpa']; ?></div>
                            <div class="stats-label">Cumulative GPA</div>
                        </div>
                    </div>
                </div>
                
                <?php if (!empty($transcripts)): ?>
                    <?php foreach ($transcripts as $term => $termData): ?>
                        <?php
                        $termDisplay = ucfirst(str_replace('term', 'Term ', $term));
                        $termStats = $termData['term_stats'];
                        ?>
                        <div class="card transcript-card mb-4">
                            <div class="transcript-header">
                                <div class="row align-items-center">
                                    <div class="col-md-2 text-center">
                                      <img src="/visionAcademy/assets/img/logoVisionn.png" alt="School Logo" height="75" class="d-inline-block align-text-top me-2">
                                    </div>
                                    <div class="col-md-8 text-center">
                                        <h3 class="mb-1">Vision Academy </h3>
                                        <p class="mb-1">Official Academic Transcript</p>
                                        <h4 class="mb-0"><?php echo $termDisplay; ?> Results</h4>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <span class="badge bg-light text-dark term-badge"><?php echo $termDisplay; ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <!-- Student Information -->
                                <div class="row mb-4">
                                    <div class="col-md-8">
                                        <h5>Student Information</h5>
                                        <table class="table table-sm">
                                            <tr>
                                                <th width="30%">Name:</th>
                                                <td><?php echo htmlspecialchars($studentDetails['first_name'] . ' ' . $studentDetails['last_name']); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Student ID:</th>
                                                <td><?php echo htmlspecialchars($studentDetails['student_id']); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Class:</th>
                                                <td>
                                                    <?php if (!empty($studentDetails['class_name'])): ?>
                                                        <?php echo htmlspecialchars($studentDetails['class_name']); ?>
                                                        <?php if (!empty($studentDetails['section_name'])): ?>
                                                            - Section <?php echo htmlspecialchars($studentDetails['section_name']); ?>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        Not assigned
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-4">
                                        <h5>Term Summary</h5>
                                        <table class="table table-sm">
                                            <tr>
                                                <th>Subjects:</th>
                                                <td><?php echo $termStats['total_subjects']; ?></td>
                                            </tr>
                                            <tr>
                                                <th>Average Score:</th>
                                                <td><?php echo $termStats['average_score']; ?>%</td>
                                            </tr>
                                            <tr>
                                                <th>Term GPA:</th>
                                                <td>
                                                    <span class="fw-bold"><?php echo $termStats['term_gpa']; ?></span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                
                                <!-- Grades Table -->
                                <h5 class="mb-3">Subject Grades</h5>
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Subject Code</th>
                                                <th>Subject Name</th>
                                                <th>CA (30%)</th>
                                                <th>Mid-Exam (20%)</th>
                                                <th>Final (50%)</th>
                                                <th>Total Score</th>
                                                <th>Grade</th>
                                                <th>Teacher</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($termData['grades'] as $grade): ?>
                                                <tr class="subject-row">
                                                    <td><?php echo htmlspecialchars($grade['subject_code']); ?></td>
                                                    <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($grade['continuous_assessment']); ?></td>
                                                    <td><?php echo htmlspecialchars($grade['mid_exam']); ?></td>
                                                    <td><?php echo htmlspecialchars($grade['final_exam']); ?></td>
                                                    <td class="fw-bold"><?php echo htmlspecialchars($grade['total_score']); ?></td>
                                                    <td>
                                                        <?php
                                                        $gradeClass = 'secondary';
                                                        if ($grade['grade'] == 'A' || $grade['grade'] == 'A+') $gradeClass = 'success';
                                                        elseif ($grade['grade'] == 'B' || $grade['grade'] == 'B+') $gradeClass = 'primary';
                                                        elseif ($grade['grade'] == 'C' || $grade['grade'] == 'C+') $gradeClass = 'warning';
                                                        elseif ($grade['grade'] == 'F') $gradeClass = 'danger';
                                                        ?>
                                                        <span class="badge bg-<?php echo $gradeClass; ?> grade-badge"><?php echo htmlspecialchars($grade['grade']); ?></span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($grade['teacher_first'] . ' ' . $grade['teacher_last']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                              
                            
                                    <div class="col-md-6">
                                        <div class="gpa-display">
                                            Term GPA: <?php echo $termStats['term_gpa']; ?>
                                        </div>
                                        <div class="text-center">
                                            <p class="text-muted">
                                                Generated on: <?php echo date('F j, Y'); ?><br>
                                                This is an official document from Vision Academy
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No transcript data available yet. Please check back after your teachers have entered grades.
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
    
    <!-- Custom JavaScript for printing -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add print functionality
            window.printTranscript = function(term) {
                const printContent = document.getElementById('transcript-' + term);
                const originalContents = document.body.innerHTML;
                
                document.body.innerHTML = printContent.innerHTML;
                window.print();
                document.body.innerHTML = originalContents;
                location.reload();
            };
        });
    </script>
</body>
</html>
