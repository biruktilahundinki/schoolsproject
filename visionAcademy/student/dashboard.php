<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has student role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

// Set page title
$pageTitle = "Student Dashboard";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get student details
$studentDetails = [];
$classDetails = [];
$recentGrades = [];
$attendanceStats = [];
$upcomingEvents = [];

try {
    // Get student details
    $stmt = $pdo->prepare("
        SELECT s.*, u.first_name, u.last_name, u.email, u.profile_picture,
               s.id as student_id,
               c.class_name, c.class_numeric, sec.section_name
        FROM students s 
        JOIN users u ON s.user_id = u.id 
        LEFT JOIN classes c ON s.class_id = c.id 
        LEFT JOIN sections sec ON s.section_id = sec.id 
        WHERE s.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $studentDetails = $stmt->fetch();
    
    if (!$studentDetails) {
        $_SESSION['error'] = 'Student record not found.';
        header('Location: ../auth/logout.php');
        exit;
    }

    // Get recent grades (last 5)
    $stmt = $pdo->prepare("
        SELECT g.*, s.subject_name, s.subject_code, 
               g.continuous_assessment, g.mid_exam, g.final_exam, g.total_score, g.grade, g.term
        FROM grades g 
        JOIN subjects s ON g.subject_id = s.id 
        WHERE g.student_id = ? 
        ORDER BY g.recorded_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$studentDetails['student_id']]);
    $recentGrades = $stmt->fetchAll();
    
    // Get attendance statistics for current term
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(CASE WHEN status = 'present' THEN 1 END) as present_count,
            COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent_count,
            COUNT(CASE WHEN status = 'late' THEN 1 END) as late_count,
            COUNT(CASE WHEN status = 'excused' THEN 1 END) as excused_count,
            COUNT(*) as total
        FROM attendance 
        WHERE student_id = ? 
        AND DATE_FORMAT(date, '%Y-%m') = DATE_FORMAT(NOW(), '%Y-%m')
    ");
    $stmt->execute([$studentDetails['student_id']]);
    $attendanceStats = $stmt->fetch();
    
    // Get upcoming events (next 7 days)
    $stmt = $pdo->prepare("
        SELECT * FROM events 
        WHERE event_date >= CURDATE() 
        AND event_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        ORDER BY event_date, event_time 
        LIMIT 5
    ");
    $stmt->execute();
    $upcomingEvents = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error fetching student data: " . $e->getMessage());
}

// Calculate attendance percentage
$attendancePercentage = 0;
if ($attendanceStats && $attendanceStats['total'] > 0) {
    $presentCount = $attendanceStats['present_count'] + $attendanceStats['excused_count'];
    $attendancePercentage = round(($presentCount / $attendanceStats['total']) * 100);
}

// Get current term based on month (simple implementation)
$currentMonth = date('n');
if ($currentMonth >= 1 && $currentMonth <= 4) {
    $currentTerm = 'term1';
} elseif ($currentMonth >= 5 && $currentMonth <= 8) {
    $currentTerm = 'term2';
} else {
    $currentTerm = 'term3';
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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
        
        .dashboard-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
        }
        
        .quick-action-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            background-color: #f8f9fa;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
        }
        
        .quick-action-item:hover {
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
        }
        
        .quick-action-icon {
            font-size: 1.2rem;
            width: 30px;
            color: var(--primary-color);
        }
        
        .quick-action-item:hover .quick-action-icon {
            color: white;
        }
        
        .grade-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }
        
        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }
        
        .event-date {
            width: 50px;
            height: 50px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        .event-day {
            font-size: 1.2rem;
            font-weight: bold;
            line-height: 1;
        }
        
        .event-month {
            font-size: 0.7rem;
            text-transform: uppercase;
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
                <h2 class="h3 mb-4">Student Dashboard</h2>
            </div>
        </div>

        <!-- Profile Header -->
        <div class="row">
            <div class="col-12">
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3>Welcome back, <?php echo htmlspecialchars($studentDetails['first_name'] . ' ' . $studentDetails['last_name']); ?>!</h3>
                            <p class="mb-0">
                                <?php if (!empty($studentDetails['class_name'])): ?>
                                    Class: <?php echo htmlspecialchars($studentDetails['class_name']); ?>
                                    <?php if (!empty($studentDetails['section_name'])): ?>
                                        - Section <?php echo htmlspecialchars($studentDetails['section_name']); ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                                | Student ID: <?php echo htmlspecialchars($studentDetails['student_id']); ?>
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <!-- Fixed profile image path - removed extra ../ since we're already in student folder -->
                            <img src="<?php echo !empty($studentDetails['profile_picture']) ? PROFILE_PIC_PATH . $studentDetails['profile_picture'] : 'https://cdn-icons-png.flaticon.com/512/847/847969.png'; ?>" 
                                 alt="Profile" class="profile-img" onerror="this.src='https://cdn-icons-png.flaticon.com/512/847/847969.png'">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card border-0 bg-primary text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="stat-number"><?php echo $attendancePercentage; ?>%</div>
                        <div class="stat-label">Attendance This Month</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card border-0 bg-success text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-number">
                            <?php
                            $averageGrade = 'N/A';
                            if (!empty($recentGrades)) {
                                $sum = 0;
                                $count = 0;
                                foreach ($recentGrades as $grade) {
                                    if ($grade['total_score'] > 0) {
                                        $sum += $grade['total_score'];
                                        $count++;
                                    }
                                }
                                $averageGrade = $count > 0 ? round($sum / $count, 1) : 'N/A';
                            }
                            echo $averageGrade;
                            ?>
                        </div>
                        <div class="stat-label">Average Grade</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card border-0 bg-info text-white">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-number"><?php echo count($recentGrades); ?></div>
                        <div class="stat-label">Recent Grades</div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card dashboard-card border-0 bg-warning text-dark">
                    <div class="card-body stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-number"><?php echo count($upcomingEvents); ?></div>
                        <div class="stat-label">Upcoming Events</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column - Grades and Attendance -->
            <div class="col-lg-8 mb-4">
                <!-- Recent Grades -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Recent Grades</h5>
                        <a href="view_report_cards.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentGrades)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Subject</th>
                                            <th>CA (30%)</th>
                                            <th>Mid-Exam (20%)</th>
                                            <th>Final (50%)</th>
                                            <th>Total</th>
                                            <th>Grade</th>
                                            <th>Term</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentGrades as $grade): ?>
                                            <tr>
                                                <td>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($grade['subject_name']); ?></div>
                                                    <small class="text-muted"><?php echo htmlspecialchars($grade['subject_code']); ?></small>
                                                </td>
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
                                                <td>
                                                    <?php
                                                    $termDisplay = ucfirst(str_replace('term', 'Term ', $grade['term']));
                                                    echo htmlspecialchars($termDisplay);
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No grades available yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Attendance Chart -->
                <div class="card dashboard-card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Attendance Overview</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Quick Actions and Upcoming Events -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="view_profile.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>View My Profile</div>
                        </a>
                        
                        <a href="view_report_cards.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>View Report Cards</div>
                        </a>
                        <a href="schedule.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>Class schedule</div>
                        </a>
                        
                        <a href="view_transcripts.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-scroll"></i>
                            </div>
                            <div>View Transcripts</div>
                        </a>
                        
                        <a href="view_class_section.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>View Class & Section</div>
                        </a>
                        
                        <!-- Added Apply Registration link -->
                        <a href="apply_registration.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-file-signature"></i>
                            </div>
                            <div>Apply Registration</div>
                        </a>
                        
                        <a href="../auth/change_password.php" class="quick-action-item">
                            <div class="quick-action-icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <div>Change Password</div>
                        </a>
                    </div>
                </div>
                
                <!-- Upcoming Events -->
                <div class="card dashboard-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Upcoming Events</h5>
                        <a href="../student/calendar.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($upcomingEvents)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($upcomingEvents as $event): ?>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="event-date">
                                            <div class="event-day"><?php echo date('j', strtotime($event['event_date'])); ?></div>
                                            <div class="event-month"><?php echo date('M', strtotime($event['event_date'])); ?></div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold"><?php echo htmlspecialchars($event['title']); ?></div>
                                            <small class="text-muted">
                                                <?php if (!empty($event['event_time'])): ?>
                                                    <?php echo date('g:i A', strtotime($event['event_time'])); ?> •
                                                <?php endif; ?>
                                                <?php echo htmlspecialchars(ucfirst($event['event_type'])); ?>
                                            </small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No upcoming events.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Chart.js Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Attendance Chart
            const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
            const attendanceChart = new Chart(attendanceCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Present', 'Absent', 'Late', 'Excused'],
                    datasets: [{
                        data: [
                            <?php echo $attendanceStats['present_count'] ?? 0; ?>,
                            <?php echo $attendanceStats['absent_count'] ?? 0; ?>,
                            <?php echo $attendanceStats['late_count'] ?? 0; ?>,
                            <?php echo $attendanceStats['excused_count'] ?? 0; ?>
                        ],
                        backgroundColor: [
                            '#198754', '#dc3545', '#ffc107', '#0dcaf0'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
