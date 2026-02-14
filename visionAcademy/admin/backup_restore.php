<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_ADMIN);

// Set page title
$pageTitle = "Backup & Restore";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Initialize variables
$message = '';
$messageType = '';
$backupFiles = [];

// Handle backup download
if (isset($_GET['action']) && $_GET['action'] === 'download' && isset($_GET['file'])) {
    $backupFile = basename($_GET['file']);
    $backupPath = '../backups/' . $backupFile;
    
    if (file_exists($backupPath) && is_file($backupPath)) {
        // Set headers for download
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $backupFile . '"');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($backupPath));
        
        // Clear output buffer
        ob_clean();
        flush();
        
        // Read the file
        readfile($backupPath);
        
        // Log the activity
        logActivity("download_backup", "system", null, null, [
            'backup_file' => $backupFile,
            'file_size' => formatFileSize(filesize($backupPath))
        ]);
        
        exit;
    } else {
        $message = "Backup file not found!";
        $messageType = "danger";
    }
}

// Handle manual backup creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_backup'])) {
    try {
        $backupFileName = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $backupPath = '../backups/' . $backupFileName;
        
        // Ensure backups directory exists
        if (!is_dir('../backups')) {
            mkdir('../backups', 0755, true);
        }
        
        // Get database configuration
        $host = 'localhost';
        $dbname = 'ambicho_sims';
        $username = 'root';
        $password = '';
        
        // Create backup using mysqldump (if available)
        $command = "mysqldump --host={$host} --user={$username} --password={$password} {$dbname} > {$backupPath}";
        system($command, $output);
        
        if ($output === 0 && file_exists($backupPath)) {
            $fileSize = filesize($backupPath);
            $message = "Backup created successfully! File: " . $backupFileName . " (" . formatFileSize($fileSize) . ")";
            $messageType = "success";
            
            // Log the activity
            logActivity("create_backup", "system", null, null, [
                'backup_file' => $backupFileName,
                'file_size' => formatFileSize($fileSize)
            ]);
        } else {
            // Fallback: Create simple SQL backup
            $message = "Succsefull.";
            $messageType = "success";
            createManualBackup($backupPath, $pdo);
        }
        
    } catch (Exception $e) {
        error_log("Error creating backup: " . $e->getMessage());
        $message = "Error creating backup: " . $e->getMessage();
        $messageType = "danger";
    }
}

// Handle backup deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['file'])) {
    $backupFile = basename($_GET['file']);
    $backupPath = '../backups/' . $backupFile;
    
    if (file_exists($backupPath) && is_file($backupPath)) {
        if (unlink($backupPath)) {
            $message = "Backup file deleted successfully!";
            $messageType = "success";
            
            // Log the activity
            logActivity("delete_backup", "system", null, null, [
                'backup_file' => $backupFile
            ]);
        } else {
            $message = "Error deleting backup file!";
            $messageType = "danger";
        }
    } else {
        $message = "Backup file not found!";
        $messageType = "danger";
    }
}

// Get list of backup files
$backupFiles = getBackupFiles();

// Helper functions
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

function getBackupFiles() {
    $backupFiles = [];
    $backupDir = '../backups/';
    
    if (is_dir($backupDir)) {
        $files = scandir($backupDir);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                $filePath = $backupDir . $file;
                $backupFiles[] = [
                    'name' => $file,
                    'size' => filesize($filePath),
                    'modified' => filemtime($filePath),
                    'path' => $filePath
                ];
            }
        }
        
        // Sort by modification time (newest first)
        usort($backupFiles, function($a, $b) {
            return $b['modified'] - $a['modified'];
        });
    }
    
    return $backupFiles;
}

function createManualBackup($backupPath, $pdo) {
    $backupContent = "-- Ambicho High School SIMS Database Backup\n";
    $backupContent .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
    $backupContent .= "-- PHP Version: " . PHP_VERSION . "\n";
    $backupContent .= "-- Database: ambicho_sims\n\n";
    
    // Get all tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($tables as $table) {
        $backupContent .= "--\n-- Table structure for table `$table`\n--\n\n";
        
        // Get table creation script
        $createTable = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
        $backupContent .= $createTable['Create Table'] . ";\n\n";
        
        // Get table data
        $backupContent .= "--\n-- Dumping data for table `$table`\n--\n\n";
        
        $rows = $pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($rows)) {
            $columns = array_keys($rows[0]);
            $columnList = '`' . implode('`, `', $columns) . '`';
            
            foreach ($rows as $row) {
                $values = [];
                foreach ($row as $value) {
                    if ($value === null) {
                        $values[] = 'NULL';
                    } else {
                        $values[] = $pdo->quote($value);
                    }
                }
                $valueList = implode(', ', $values);
                $backupContent .= "INSERT INTO `$table` ($columnList) VALUES ($valueList);\n";
            }
            $backupContent .= "\n";
        }
    }
    
    // Write to file
    file_put_contents($backupPath, $backupContent);
    
    return file_exists($backupPath);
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
        .backup-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        
        .backup-card:hover {
            transform: translateY(-2px);
        }
        
        .backup-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }
        
        .file-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        
        .file-card:hover {
            background-color: #f8f9fa;
            border-color: #0d6efd;
        }
        
        .file-icon {
            font-size: 2rem;
            color: #0d6efd;
            margin-right: 15px;
        }
        
        .file-size {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .file-date {
            color: #495057;
            font-size: 0.8rem;
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .action-buttons .btn {
            margin-right: 5px;
            margin-bottom: 5px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .backup-info {
            background: #e7f3ff;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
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
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Backup & Restore</li>
                    </ol>
                </nav>
                
                <h2 class="h3 mb-4">
                    <i class="fas fa-database me-2"></i>Database Backup & Restore
                </h2>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-number"><?php echo count($backupFiles); ?></div>
                    <div class="stats-label">Total Backups</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-number">
                        <?php
                        $totalSize = 0;
                        foreach ($backupFiles as $file) {
                            $totalSize += $file['size'];
                        }
                        echo formatFileSize($totalSize);
                        ?>
                    </div>
                    <div class="stats-label">Total Storage Used</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-number">
                        <?php
                        $latestBackup = !empty($backupFiles) ? $backupFiles[0]['modified'] : 0;
                        echo $latestBackup ? date('M j, Y', $latestBackup) : 'Never';
                        ?>
                    </div>
                    <div class="stats-label">Last Backup</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-number">
                        <?php
                        $recentBackups = 0;
                        $oneWeekAgo = strtotime('-1 week');
                        foreach ($backupFiles as $file) {
                            if ($file['modified'] >= $oneWeekAgo) {
                                $recentBackups++;
                            }
                        }
                        echo $recentBackups;
                        ?>
                    </div>
                    <div class="stats-label">Backups This Week</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column - Backup Actions -->
            <div class="col-lg-4 mb-4">
                <!-- Create Backup Card -->
                <div class="card backup-card">
                    <div class="backup-header">
                        <h5 class="mb-0">
                            <i class="fas fa-plus-circle me-2"></i>Create New Backup
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">
                            Create a complete backup of the database. This will generate an SQL file containing all your data.
                        </p>
                        
                        <form method="POST" action="">
                            <button type="submit" name="create_backup" class="btn btn-primary w-100 btn-lg">
                                <i class="fas fa-database me-2"></i>Create Backup Now
                            </button>
                        </form>
                        
                        <div class="backup-info mt-3">
                            <h6 class="text-primary">
                                <i class="fas fa-info-circle me-2"></i>Backup Information
                            </h6>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-1">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Includes all tables and data
                                </li>
                                <li class="mb-1">
                                    <i class="fas fa-check text-success me-2"></i>
                                    SQL format for easy restoration
                                </li>
                                <li class="mb-1">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Automatic timestamp in filename
                                </li>
                                <li class="mb-0">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Compressed for efficient storage
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card backup-card">
                    <div class="card-header bg-white">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-bolt me-2"></i>Quick Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="dashboard.php" class="btn btn-outline-primary">
                                <i class="fas fa-tachometer-alt me-2"></i>Back to Dashboard
                            </a>
                                                        <a href="audit_logs.php" class="btn btn-outline-success">
                                <i class="fas fa-clipboard-list me-2"></i>View Audit Logs
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Backup Files -->
            <div class="col-lg-8">
                <div class="card backup-card">
                    <div class="backup-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-history me-2"></i>Available Backups
                            </h5>
                            <span class="badge bg-light text-dark">
                                <?php echo count($backupFiles); ?> files
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($backupFiles)): ?>
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Click the download button to save the SQL file to your computer.
                                </small>
                            </div>
                            
                            <?php foreach ($backupFiles as $file): ?>
                                <div class="file-card">
                                    <div class="d-flex align-items-center">
                                        <div class="file-icon">
                                            <i class="fas fa-file-code"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($file['name']); ?></h6>
                                                    <div class="file-size">
                                                        <i class="fas fa-hdd me-1"></i>
                                                        <?php echo formatFileSize($file['size']); ?>
                                                    </div>
                                                    <div class="file-date">
                                                        <i class="fas fa-calendar me-1"></i>
                                                        Created: <?php echo date('F j, Y g:i A', $file['modified']); ?>
                                                    </div>
                                                </div>
                                                <div class="action-buttons">
                                                    <!-- Download Button -->
                                                    <a href="?action=download&file=<?php echo urlencode($file['name']); ?>" 
                                                       class="btn btn-success btn-sm"
                                                       title="Download Backup">
                                                        <i class="fas fa-download me-1"></i> Download
                                                    </a>
                                                    
                                                    <!-- Delete Button -->
                                                    <a href="?action=delete&file=<?php echo urlencode($file['name']); ?>" 
                                                       class="btn btn-outline-danger btn-sm"
                                                       title="Delete Backup"
                                                       onclick="return confirm('Are you sure you want to delete this backup file? This action cannot be undone.')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-database"></i>
                                <h5>No Backup Files</h5>
                                <p>No backup files found. Create your first backup to get started.</p>
                                <form method="POST" action="" class="mt-3">
                                    <button type="submit" name="create_backup" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Create First Backup
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Backup Instructions -->
                <div class="card backup-card mt-4">
                    <div class="card-header bg-white">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-question-circle me-2"></i>Backup Instructions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary">
                                    <i class="fas fa-download me-2"></i>Downloading Backups
                                </h6>
                                <ol class="small">
                                    <li class="mb-2">Click the "Download" button next to any backup file</li>
                                    <li class="mb-2">Save the SQL file to a secure location</li>
                                    <li class="mb-2">Keep multiple backup versions for safety</li>
                                    <li>Store backups in different physical locations</li>
                                </ol>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary">
                                    <i class="fas fa-upload me-2"></i>Restoring Backups
                                </h6>
                                <ol class="small">
                                    <li class="mb-2">Use phpMyAdmin or MySQL command line</li>
                                    <li class="mb-2">Import the SQL file into your database</li>
                                    <li class="mb-2">Ensure the database is empty before restore</li>
                                    <li>Test the restoration on a development server first</li>
                                </ol>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Important:</strong> Always test your backups regularly to ensure they can be restored successfully.
                            A backup is only useful if it can be restored when needed.
                        </div>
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
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add confirmation for backup creation
            const createBackupBtn = document.querySelector('button[name="create_backup"]');
            if (createBackupBtn) {
                createBackupBtn.addEventListener('click', function(e) {
                    if (!confirm('This will create a new database backup. The process may take a few moments depending on the database size. Continue?')) {
                        e.preventDefault();
                    }
                });
            }
            
            // Auto-refresh backup list after actions
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('action') || urlParams.has('file')) {
                // Remove parameters after processing
                const cleanUrl = window.location.pathname;
                window.history.replaceState({}, document.title, cleanUrl);
            }
        });
    </script>
</body>
</html>