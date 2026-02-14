<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has appropriate role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_DIRECTOR, ROLE_RECORD_OFFICER]);

// Set page title
$pageTitle = "Parents Report";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$report_type = $_GET['report_type'] ?? 'summary';
$status_filter = $_GET['status'] ?? '';
$export = $_GET['export'] ?? '';
$search = $_GET['search'] ?? '';

// Get report data
$reportData = [];
$summaryStats = [
    'total_parents' => 0,
    'active_parents' => 0,
    'inactive_parents' => 0,
    'parents_with_students' => 0,
    'total_student_links' => 0,
    'average_students_per_parent' => 0
];

try {
    // Build base query based on report type
    switch ($report_type) {
        case 'detailed':
            $query = "
                SELECT p.*, u.username, u.email, u.status, u.created_at,
                       COUNT(ps.student_id) as linked_students,
                       GROUP_CONCAT(CONCAT(s.student_id, ': ', stu.first_name, ' ', stu.last_name) SEPARATOR '; ') as student_details
                FROM parents p 
                LEFT JOIN users u ON p.user_id = u.id
                LEFT JOIN parent_students ps ON p.id = ps.parent_id 
                LEFT JOIN students s ON ps.student_id = s.id
                LEFT JOIN users stu ON s.user_id = stu.id
            ";
            break;
        
        case 'linked_students':
            $query = "
                SELECT p.id as parent_id, p.first_name, p.last_name, p.phone,
                       s.id as student_id, s.student_id as student_number,
                       stu.first_name as student_first, stu.last_name as student_last,
                       c.class_name, sec.section_name,
                       ps.relationship, ps.is_primary
                FROM parent_students ps
                JOIN parents p ON ps.parent_id = p.id
                JOIN students s ON ps.student_id = s.id
                JOIN users stu ON s.user_id = stu.id
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
            ";
            break;
            
        default: // summary
            $query = "
                SELECT p.*, u.username, u.email, u.status, u.created_at,
                       COUNT(ps.student_id) as linked_students
                FROM parents p 
                LEFT JOIN users u ON p.user_id = u.id
                LEFT JOIN parent_students ps ON p.id = ps.parent_id 
            ";
    }
    
    $whereConditions = [];
    $params = [];
    
    if (!empty($search)) {
        $whereConditions[] = "(p.first_name LIKE ? OR p.last_name LIKE ? OR p.phone LIKE ? OR u.email LIKE ?)";
        $searchParam = "%$search%";
        array_push($params, $searchParam, $searchParam, $searchParam, $searchParam);
    }
    
    if (!empty($status_filter)) {
        $whereConditions[] = "u.status = ?";
        $params[] = $status_filter;
    }
    
    if (!empty($whereConditions)) {
        $query .= " WHERE " . implode(" AND ", $whereConditions);
    }
    
    // Add grouping and ordering
    if ($report_type === 'detailed') {
        $query .= " GROUP BY p.id ORDER BY p.first_name, p.last_name";
    } elseif ($report_type === 'linked_students') {
        $query .= " ORDER BY p.first_name, p.last_name, stu.first_name, stu.last_name";
    } else {
        $query .= " GROUP BY p.id ORDER BY p.first_name, p.last_name";
    }
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $reportData = $stmt->fetchAll();
    
    // Calculate summary statistics
    $statsQuery = "
        SELECT 
            COUNT(DISTINCT p.id) as total_parents,
            COUNT(DISTINCT CASE WHEN u.status = 'active' THEN p.id END) as active_parents,
            COUNT(DISTINCT CASE WHEN u.status = 'inactive' THEN p.id END) as inactive_parents,
            COUNT(DISTINCT ps.parent_id) as parents_with_students,
            COUNT(ps.student_id) as total_student_links
        FROM parents p 
        LEFT JOIN users u ON p.user_id = u.id
        LEFT JOIN parent_students ps ON p.id = ps.parent_id
    ";
    
    if (!empty($whereConditions)) {
        $statsQuery .= " WHERE " . implode(" AND ", $whereConditions);
    }
    
    $stmt = $pdo->prepare($statsQuery);
    $stmt->execute($params);
    $stats = $stmt->fetch();
    
    $summaryStats = [
        'total_parents' => $stats['total_parents'] ?? 0,
        'active_parents' => $stats['active_parents'] ?? 0,
        'inactive_parents' => $stats['inactive_parents'] ?? 0,
        'parents_with_students' => $stats['parents_with_students'] ?? 0,
        'total_student_links' => $stats['total_student_links'] ?? 0,
        'average_students_per_parent' => $stats['parents_with_students'] > 0 ? 
            round($stats['total_student_links'] / $stats['parents_with_students'], 2) : 0
    ];
    
} catch (PDOException $e) {
    error_log("Error generating parents report: " . $e->getMessage());
    $message = "Error generating report: " . $e->getMessage();
    $messageType = "danger";
}

// Handle CSV Export
if ($export === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=parents_report_' . date('Y-m-d') . '.csv');
    
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    fputs($output, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));
    
    switch ($report_type) {
        case 'detailed':
            fputcsv($output, ['Parent ID', 'Name', 'Phone', 'Email', 'Status', 'Linked Students', 'Student Details', 'Registration Date']);
            foreach ($reportData as $row) {
                fputcsv($output, [
                    'P' . str_pad($row['id'], 4, '0', STR_PAD_LEFT),
                    $row['first_name'] . ' ' . $row['last_name'],
                    $row['phone'],
                    $row['email'],
                    ucfirst($row['status']),
                    $row['linked_students'],
                    $row['student_details'] ?? 'None',
                    date('Y-m-d', strtotime($row['created_at']))
                ]);
            }
            break;
            
        case 'linked_students':
            fputcsv($output, ['Parent Name', 'Parent Phone', 'Student Name', 'Student ID', 'Class', 'Section', 'Relationship', 'Primary Guardian']);
            foreach ($reportData as $row) {
                fputcsv($output, [
                    $row['first_name'] . ' ' . $row['last_name'],
                    $row['phone'],
                    $row['student_first'] . ' ' . $row['student_last'],
                    $row['student_number'],
                    $row['class_name'] ?? 'N/A',
                    $row['section_name'] ?? 'N/A',
                    $row['relationship'],
                    $row['is_primary'] ? 'Yes' : 'No'
                ]);
            }
            break;
            
        default:
            fputcsv($output, ['Parent ID', 'Name', 'Phone', 'Email', 'Status', 'Linked Students', 'Registration Date']);
            foreach ($reportData as $row) {
                fputcsv($output, [
                    'P' . str_pad($row['id'], 4, '0', STR_PAD_LEFT),
                    $row['first_name'] . ' ' . $row['last_name'],
                    $row['phone'],
                    $row['email'],
                    ucfirst($row['status']),
                    $row['linked_students'],
                    date('Y-m-d', strtotime($row['created_at']))
                ]);
            }
    }
    
    fclose($output);
    exit();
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
        .page-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .report-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            background: #f8f9fa;
        }
        
        .stats-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .filter-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        .export-buttons .btn {
            margin-right: 5px;
            margin-bottom: 5px;
        }
        
        .report-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .badge-linked {
            background-color: #198754;
        }
        
        .badge-unlinked {
            background-color: #6c757d;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .nav-pills .nav-link {
            border-radius: 20px;
            margin-right: 5px;
            margin-bottom: 5px;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box .form-control {
            padding-left: 40px;
        }
        
        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="h2 mb-2">Parents Report</h1>
                    <p class="mb-0">Comprehensive reports and analytics for parent accounts</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="../admin/manage_parents.php" class="btn btn-light btn-lg">
                        <i class="fas fa-arrow-left me-2"></i> Back to Parents
                    </a>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo ($_SESSION['message_type'] ?? 'info') === 'success' ? 'check-circle' : 'info-circle'; ?> me-2"></i>
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
        <?php endif; ?>

        <!-- Report Type Navigation -->
        <div class="report-card">
            <ul class="nav nav-pills mb-3" id="reportTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo $report_type === 'summary' ? 'active' : ''; ?>" 
                            onclick="changeReportType('summary')">
                        <i class="fas fa-chart-bar me-2"></i>Summary Report
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo $report_type === 'detailed' ? 'active' : ''; ?>" 
                            onclick="changeReportType('detailed')">
                        <i class="fas fa-list me-2"></i>Detailed Report
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo $report_type === 'linked_students' ? 'active' : ''; ?>" 
                            onclick="changeReportType('linked_students')">
                        <i class="fas fa-link me-2"></i>Student Links
                    </button>
                </li>
            </ul>
        </div>

        <!-- Filters and Export -->
        <div class="filter-card">
            <form method="GET" action="">
                <input type="hidden" name="report_type" value="<?php echo $report_type; ?>">
                
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" class="form-control" name="search" 
                                   value="<?php echo htmlspecialchars($search); ?>" 
                                   placeholder="Search parents...">
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="col-md-5">
                        <div class="export-buttons">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i> Apply Filters
                            </button>
                            
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['export' => 'csv'])); ?>" 
                               class="btn btn-success">
                                <i class="fas fa-file-csv me-1"></i> Export CSV
                            </a>
                            
                            <!--<a href="?<?php echo http_build_query(array_merge($_GET, ['export' => 'pdf'])); ?>" 
                               class="btn btn-danger">
                                <i class="fas fa-file-pdf me-1"></i> Export PDF
                            </a>
                            
                            <a href="parents_report.php?report_type=<?php echo $report_type; ?>" 
                               class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Clear
                            </a>-->
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Statistics Summary -->
        <div class="row mb-4">
            <div class="col-xl-2 col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $summaryStats['total_parents']; ?></div>
                    <div class="stats-label">Total Parents</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $summaryStats['active_parents']; ?></div>
                    <div class="stats-label">Active Parents</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $summaryStats['inactive_parents']; ?></div>
                    <div class="stats-label">Inactive Parents</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $summaryStats['parents_with_students']; ?></div>
                    <div class="stats-label">With Students</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $summaryStats['total_student_links']; ?></div>
                    <div class="stats-label">Student Links</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $summaryStats['average_students_per_parent']; ?></div>
                    <div class="stats-label">Avg per Parent</div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <?php if ($report_type === 'summary'): ?>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="report-card">
                    <h5 class="mb-3">Parent Status Distribution</h5>
                    <div class="chart-container">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="report-card">
                    <h5 class="mb-3">Student Linking Statistics</h5>
                    <div class="chart-container">
                        <canvas id="linkingChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Report Data -->
        <div class="report-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    <?php
                    $reportTitles = [
                        'summary' => 'Parent Summary Report',
                        'detailed' => 'Detailed Parent Report',
                        'linked_students' => 'Parent-Student Links Report'
                    ];
                    echo $reportTitles[$report_type] ?? 'Parents Report';
                    ?>
                </h5>
                <div class="text-muted">
                    Generated on: <?php echo date('F j, Y g:i A'); ?>
                    <?php if (!empty($search) || !empty($status_filter)): ?>
                        <span class="badge bg-info ms-2">Filtered</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($reportData)): ?>
                <div class="table-responsive">
                    <table class="table table-hover report-table">
                        <thead>
                            <?php if ($report_type === 'detailed'): ?>
                                <tr>
                                    <th>Parent ID</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Linked Students</th>
                                    <th>Student Details</th>
                                    <th>Registered</th>
                                </tr>
                            <?php elseif ($report_type === 'linked_students'): ?>
                                <tr>
                                    <th>Parent Name</th>
                                    <th>Parent Phone</th>
                                    <th>Student Name</th>
                                    <th>Student ID</th>
                                    <th>Class</th>
                                    <th>Section</th>
                                    <th>Relationship</th>
                                    <th>Primary</th>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <th>Parent ID</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Linked Students</th>
                                    <th>Registration Date</th>
                                </tr>
                            <?php endif; ?>
                        </thead>
                        <tbody>
                            <?php if ($report_type === 'detailed'): ?>
                                <?php foreach ($reportData as $row): ?>
                                    <tr>
                                        <td>P<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                        <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $row['linked_students'] > 0 ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo $row['linked_students']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php 
                                                if (!empty($row['student_details'])) {
                                                    $students = explode('; ', $row['student_details']);
                                                    echo implode('<br>', array_slice($students, 0, 3));
                                                    if (count($students) > 3) {
                                                        echo '<br>... and ' . (count($students) - 3) . ' more';
                                                    }
                                                } else {
                                                    echo 'No students linked';
                                                }
                                                ?>
                                            </small>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                
                            <?php elseif ($report_type === 'linked_students'): ?>
                                <?php foreach ($reportData as $row): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_first'] . ' ' . $row['student_last']); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_number']); ?></td>
                                        <td><?php echo htmlspecialchars($row['class_name'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($row['section_name'] ?? 'N/A'); ?></td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($row['relationship']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($row['is_primary']): ?>
                                                <span class="badge bg-success">Yes</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">No</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                
                            <?php else: ?>
                                <?php foreach ($reportData as $row): ?>
                                    <tr>
                                        <td>P<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                        <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $row['linked_students'] > 0 ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo $row['linked_students']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Report Summary -->
                <div class="mt-4 p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Report Summary:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Total Records: <?php echo count($reportData); ?></li>
                                <li>Active Parents: <?php echo $summaryStats['active_parents']; ?></li>
                                <li>Parents with Students: <?php echo $summaryStats['parents_with_students']; ?></li>
                            </ul>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted">
                                Generated by: <?php echo $_SESSION['first_name'] . ' ' . $_SESSION['last_name']; ?><br>
                                Role: <?php echo ucfirst(str_replace('_', ' ', $_SESSION['user_role'])); ?>
                            </small>
                        </div>
                    </div>
                </div>
                
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-chart-bar"></i>
                    <h5>No Data Available</h5>
                    <p>
                        <?php if (!empty($search) || !empty($status_filter)): ?>
                            No parents match your current filters. 
                            <a href="parents_report.php?report_type=<?php echo $report_type; ?>" class="text-decoration-none">
                                Clear filters
                            </a> to see all data.
                        <?php else: ?>
                            No parent data available for the selected report type.
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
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
            // Status Distribution Chart
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                const statusChart = new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Active Parents', 'Inactive Parents'],
                        datasets: [{
                            data: [
                                <?php echo $summaryStats['active_parents']; ?>,
                                <?php echo $summaryStats['inactive_parents']; ?>
                            ],
                            backgroundColor: ['#198754', '#6c757d'],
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
            }
            
            // Linking Statistics Chart
            const linkingCtx = document.getElementById('linkingChart');
            if (linkingCtx) {
                const linkingChart = new Chart(linkingCtx, {
                    type: 'bar',
                    data: {
                        labels: ['With Students', 'Without Students'],
                        datasets: [{
                            label: 'Number of Parents',
                            data: [
                                <?php echo $summaryStats['parents_with_students']; ?>,
                                <?php echo $summaryStats['total_parents'] - $summaryStats['parents_with_students']; ?>
                            ],
                            backgroundColor: ['#0d6efd', '#ffc107'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        });
        
        function changeReportType(type) {
            const url = new URL(window.location);
            url.searchParams.set('report_type', type);
            window.location.href = url.toString();
        }
        
        // Auto-submit form on Enter key in search
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const activeElement = document.activeElement;
                if (activeElement && activeElement.name === 'search') {
                    activeElement.closest('form').submit();
                }
            }
        });
    </script>
</body>
</html>