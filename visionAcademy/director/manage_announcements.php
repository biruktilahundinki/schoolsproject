<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';
require_once '../includes/announcement_notifications.php';

// Check if user is logged in and has director role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_DIRECTOR);

// Set page title
$pageTitle = "Manage Announcements";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Handle form actions
$message = '';
$messageType = '';

// Add new announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_announcement'])) {
    try {
        $title = sanitizeInput($_POST['title']);
        $content = sanitizeInput($_POST['content']);
        $priority = sanitizeInput($_POST['priority']);
        $start_date = sanitizeInput($_POST['start_date']);
        $end_date = !empty($_POST['end_date']) ? sanitizeInput($_POST['end_date']) : null;
        $target_role = sanitizeInput($_POST['target_role']);
        
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/ambicho_sims/assets/img/uploads/announcements/';
            
            // Create directory if it doesn't exist
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $file_extension;
            $target_path = $upload_dir . $filename;
            
            // Validate file type
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array(strtolower($file_extension), $allowed_types)) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image_path = 'assets/img/uploads/announcements/' . $filename;
                }
            }
        }
        
        $stmt = $pdo->prepare("
            INSERT INTO announcements (title, content, author_id, image_path, priority, start_date, end_date, target_role) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $content, $_SESSION['user_id'], $image_path, $priority, $start_date, $end_date, $target_role]);
        
        $announcement_id = $pdo->lastInsertId();
        
        $notificationCount = createAnnouncementNotifications($pdo, $announcement_id, $target_role, $title, $content, $_SESSION['user_id']);
        
        $message = "Announcement added successfully! Notifications sent to $notificationCount users.";
        $messageType = "success";
        
        logActivity("added_announcement", "announcements", $announcement_id, null, [
            'title' => $title,
            'priority' => $priority,
            'target_role' => $target_role,
            'notifications_sent' => $notificationCount
        ]);
        
    } catch (Exception $e) {
        $message = "Error adding announcement: " . $e->getMessage();
        $messageType = "danger";
        error_log("Announcement add error: " . $e->getMessage());
    }
}

// Edit announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_announcement'])) {
    try {
        $id = sanitizeInput($_POST['id']);
        $title = sanitizeInput($_POST['title']);
        $content = sanitizeInput($_POST['content']);
        $priority = sanitizeInput($_POST['priority']);
        $start_date = sanitizeInput($_POST['start_date']);
        $end_date = !empty($_POST['end_date']) ? sanitizeInput($_POST['end_date']) : null;
        $target_role = sanitizeInput($_POST['target_role']);
        
        // Get current announcement data for logging
        $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
        $stmt->execute([$id]);
        $oldData = $stmt->fetch();
        
        // Handle image upload
        $image_path = $oldData['image_path'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/ambicho_sims/assets/img/uploads/announcements/';
            
            // Create directory if it doesn't exist
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $file_extension;
            $target_path = $upload_dir . $filename;
            
            // Validate file type
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array(strtolower($file_extension), $allowed_types)) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    // Delete old image if exists
                    if ($image_path && file_exists($_SERVER['DOCUMENT_ROOT'] . '/ambicho_sims/' . $image_path)) {
                        unlink($_SERVER['DOCUMENT_ROOT'] . '/ambicho_sims/' . $image_path);
                    }
                    $image_path = 'assets/img/uploads/announcements/' . $filename;
                }
            }
        }
        
        $stmt = $pdo->prepare("
            UPDATE announcements 
            SET title = ?, content = ?, image_path = ?, priority = ?, start_date = ?, end_date = ?, target_role = ? 
            WHERE id = ?
        ");
        $stmt->execute([$title, $content, $image_path, $priority, $start_date, $end_date, $target_role, $id]);
        
        if ($oldData['target_role'] !== $target_role) {
            deleteAnnouncementNotifications($pdo, $id);
            $notificationCount = createAnnouncementNotifications($pdo, $id, $target_role, $title, $content, $_SESSION['user_id']);
            $message = "Announcement updated successfully! Notifications updated for $notificationCount users.";
        } else {
            $message = "Announcement updated successfully!";
        }
        $messageType = "success";
        
        logActivity("updated_announcement", "announcements", $id, $oldData, [
            'title' => $title,
            'priority' => $priority,
            'target_role' => $target_role
        ]);
        
    } catch (Exception $e) {
        $message = "Error updating announcement: " . $e->getMessage();
        $messageType = "danger";
        error_log("Announcement update error: " . $e->getMessage());
    }
}

// Delete announcement
if (isset($_GET['delete'])) {
    try {
        $id = sanitizeInput($_GET['delete']);
        
        // Get announcement data for logging and image deletion
        $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
        $stmt->execute([$id]);
        $announcement = $stmt->fetch();
        
        if ($announcement) {
            // Delete image if exists
            if ($announcement['image_path'] && file_exists($_SERVER['DOCUMENT_ROOT'] . '/ambicho_sims/' . $announcement['image_path'])) {
                unlink($_SERVER['DOCUMENT_ROOT'] . '/ambicho_sims/' . $announcement['image_path']);
            }
            
            // Delete notifications
            deleteAnnouncementNotifications($pdo, $id);
            
            $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
            $stmt->execute([$id]);
            
            $message = "Announcement deleted successfully!";
            $messageType = "success";
            
            logActivity("deleted_announcement", "announcements", $id, $announcement, null);
        }
        
    } catch (Exception $e) {
        $message = "Error deleting announcement: " . $e->getMessage();
        $messageType = "danger";
        error_log("Announcement delete error: " . $e->getMessage());
    }
}

// Get all announcements
$announcements = [];
try {
    $stmt = $pdo->prepare("
        SELECT a.*, u.first_name, u.last_name 
        FROM announcements a 
        JOIN users u ON a.author_id = u.id 
        ORDER BY a.created_at DESC
    ");
    $stmt->execute();
    $announcements = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching announcements: " . $e->getMessage());
}

// Get announcement for editing if requested
$editAnnouncement = null;
if (isset($_GET['edit'])) {
    $id = sanitizeInput($_GET['edit']);
    try {
        $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
        $stmt->execute([$id]);
        $editAnnouncement = $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching announcement for edit: " . $e->getMessage());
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
        .announcement-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        
        .announcement-card:hover {
            transform: translateY(-5px);
        }
        
        .announcement-image {
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        
        .priority-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 0.75rem;
            padding: 0.5em 0.75em;
        }
        
        .priority-normal {
            background-color: #e9ecef;
            color: #495057;
        }
        
        .priority-important {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .priority-urgent {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .status-badge {
            font-size: 0.75rem;
            padding: 0.5em 0.75em;
        }
        
        .status-active {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-upcoming {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-expired {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons .btn {
            margin-right: 5px;
        }
        
        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        /* Add role badge styling */
        .role-badge {
            font-size: 0.75rem;
            padding: 0.5em 0.75em;
            margin-left: 5px;
        }
        
        .role-all {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .role-student {
            background-color: #d4edda;
            color: #155724;
        }
        
        .role-teacher {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .role-parent {
            background-color: #fff3cd;
            color: #856404;
        }

        .role-public {
            background-color: #e2e3e5;
            color: #383d41;
        }

        .role-admin {
            background-color: #f8d7da;
            color: #721c24;
        }

        .role-record_officer {
            background-color: #d1ecf1;
            color: #0c5460;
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
                <h2 class="h3 mb-4">Manage Announcements</h2>
                
                <!-- Display message if exists -->
                <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <!-- Announcement Form -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-plus-circle me-2"></i>
                            <?php echo $editAnnouncement ? 'Edit Announcement' : 'Add New Announcement'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" id="announcementForm">
                            <?php if ($editAnnouncement): ?>
                                <input type="hidden" name="id" value="<?php echo $editAnnouncement['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Title *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo $editAnnouncement ? htmlspecialchars($editAnnouncement['title']) : ''; ?>" 
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="content" class="form-label">Content *</label>
                                <textarea class="form-control" id="content" name="content" rows="5" 
                                          required><?php echo $editAnnouncement ? htmlspecialchars($editAnnouncement['content']) : ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="priority" class="form-label">Priority</label>
                                <select class="form-select" id="priority" name="priority">
                                    <option value="normal" <?php echo ($editAnnouncement && $editAnnouncement['priority'] == 'normal') ? 'selected' : ''; ?>>Normal</option>
                                    <option value="important" <?php echo ($editAnnouncement && $editAnnouncement['priority'] == 'important') ? 'selected' : ''; ?>>Important</option>
                                    <option value="urgent" <?php echo ($editAnnouncement && $editAnnouncement['priority'] == 'urgent') ? 'selected' : ''; ?>>Urgent</option>
                                </select>
                            </div>
                            
                            <!-- Add target role dropdown -->
                            <div class="mb-3">
                                <label for="target_role" class="form-label">Target Role *</label>
                                <select class="form-select" id="target_role" name="target_role" required>
                                    <option value="">-- Select Role --</option>
                                    <option value="public" <?php echo ($editAnnouncement && $editAnnouncement['target_role'] == 'public') ? 'selected' : ''; ?>>Public (Home Page)</option>
                                    <option value="all" <?php echo ($editAnnouncement && $editAnnouncement['target_role'] == 'all') ? 'selected' : ''; ?>>All Users</option>
                                    <option value="admin" <?php echo ($editAnnouncement && $editAnnouncement['target_role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                    <option value="record_officer" <?php echo ($editAnnouncement && $editAnnouncement['target_role'] == 'record_officer') ? 'selected' : ''; ?>>Record Officer</option>
                                    <option value="student" <?php echo ($editAnnouncement && $editAnnouncement['target_role'] == 'student') ? 'selected' : ''; ?>>Students</option>
                                    <option value="teacher" <?php echo ($editAnnouncement && $editAnnouncement['target_role'] == 'teacher') ? 'selected' : ''; ?>>Teachers</option>
                                    <option value="parent" <?php echo ($editAnnouncement && $editAnnouncement['target_role'] == 'parent') ? 'selected' : ''; ?>>Parents</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date *</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                       value="<?php echo $editAnnouncement ? $editAnnouncement['start_date'] : date('Y-m-d'); ?>" 
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date (Optional)</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                       value="<?php echo $editAnnouncement ? $editAnnouncement['end_date'] : ''; ?>">
                                <div class="form-text">Leave empty if the announcement has no expiration.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="image" class="form-label">Image (Optional)</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                
                                <?php if ($editAnnouncement && $editAnnouncement['image_path']): ?>
                                    <div class="mt-2">
                                        <label class="form-label">Current Image:</label>
                                        <img src="/<?php echo $editAnnouncement['image_path']; ?>" 
                                             alt="Current announcement image" class="preview-image">
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <?php if ($editAnnouncement): ?>
                                    <button type="submit" name="edit_announcement" class="btn btn-warning">
                                        <i class="fas fa-edit me-2"></i>Update Announcement
                                    </button>
                                    <a href="manage_announcements.php" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel Edit
                                    </a>
                                <?php else: ?>
                                    <button type="submit" name="add_announcement" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Add Announcement
                                    </button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Announcements List -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">All Announcements</h5>
                        <span class="badge bg-primary"><?php echo count($announcements); ?> total</span>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($announcements)): ?>
                            <div class="row">
                                <?php foreach ($announcements as $announcement): 
                                    // Determine status
                                    $current_date = date('Y-m-d');
                                    $status = '';
                                    if ($announcement['start_date'] > $current_date) {
                                        $status = 'upcoming';
                                    } elseif ($announcement['end_date'] && $announcement['end_date'] < $current_date) {
                                        $status = 'expired';
                                    } else {
                                        $status = 'active';
                                    }
                                ?>
                                <div class="col-md-6 mb-4">
                                    <div class="card announcement-card h-100">
                                        <?php if ($announcement['image_path']): ?>
                                            <img src="/<?php echo $announcement['image_path']; ?>" 
                                                 class="card-img-top announcement-image" 
                                                 alt="<?php echo htmlspecialchars($announcement['title']); ?>">
                                        <?php else: ?>
                                            <div class="card-img-top announcement-image bg-light d-flex align-items-center justify-content-center">
                                                <i class="fas fa-bullhorn fa-3x text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <span class="priority-badge priority-<?php echo $announcement['priority']; ?>">
                                            <?php echo ucfirst($announcement['priority']); ?>
                                        </span>
                                        
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo htmlspecialchars($announcement['title']); ?></h5>
                                            <p class="card-text">
                                                <?php 
                                                    echo strlen($announcement['content']) > 100 
                                                    ? substr(htmlspecialchars($announcement['content']), 0, 100) . '...' 
                                                    : htmlspecialchars($announcement['content']); 
                                                ?>
                                            </p>
                                        </div>
                                        
                                        <div class="card-footer bg-white">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="status-badge status-<?php echo $status; ?>">
                                                    <?php echo ucfirst($status); ?>
                                                </span>
                                                <!-- Display target role badge -->
                                                <span class="role-badge role-<?php echo $announcement['target_role'] ?? 'all'; ?>">
                                                    <?php 
                                                        $roleDisplay = [
                                                            'public' => 'Public',
                                                            'all' => 'All Users',
                                                            'admin' => 'Admin',
                                                            'record_officer' => 'Record Officer',
                                                            'student' => 'Students',
                                                            'teacher' => 'Teachers',
                                                            'parent' => 'Parents'
                                                        ];
                                                        echo $roleDisplay[$announcement['target_role'] ?? 'all'] ?? 'All Users';
                                                    ?>
                                                </span>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <small class="text-muted">
                                                    By <?php echo htmlspecialchars($announcement['first_name'] . ' ' . $announcement['last_name']); ?>
                                                </small>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <?php echo date('M j, Y', strtotime($announcement['start_date'])); ?>
                                                    <?php if ($announcement['end_date']): ?>
                                                        - <?php echo date('M j, Y', strtotime($announcement['end_date'])); ?>
                                                    <?php endif; ?>
                                                </small>
                                                
                                                <div class="action-buttons">
                                                    <a href="?edit=<?php echo $announcement['id']; ?>" 
                                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#deleteModal<?php echo $announcement['id']; ?>"
                                                            title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="deleteModal<?php echo $announcement['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Confirm Delete</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete the announcement "<strong><?php echo htmlspecialchars($announcement['title']); ?></strong>"?</p>
                                                    <p class="text-danger">This action cannot be undone.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <a href="?delete=<?php echo $announcement['id']; ?>" class="btn btn-danger">Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                                <h5>No announcements found</h5>
                                <p class="text-muted">Get started by creating your first announcement.</p>
                            </div>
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
    
    <!-- Custom Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation
            const form = document.getElementById('announcementForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const title = document.getElementById('title').value.trim();
                    const content = document.getElementById('content').value.trim();
                    const startDate = document.getElementById('start_date').value;
                    const targetRole = document.getElementById('target_role').value;
                    
                    if (!title) {
                        e.preventDefault();
                        alert('Please enter a title for the announcement.');
                        return false;
                    }
                    
                    if (!content) {
                        e.preventDefault();
                        alert('Please enter content for the announcement.');
                        return false;
                    }
                    
                    if (!startDate) {
                        e.preventDefault();
                        alert('Please select a start date.');
                        return false;
                    }
                    
                    if (!targetRole) {
                        e.preventDefault();
                        alert('Please select a target role for the announcement.');
                        return false;
                    }
                });
            }
            
            // Image preview
            const imageInput = document.getElementById('image');
            if (imageInput) {
                imageInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            // Remove existing preview if any
                            const existingPreview = document.querySelector('.image-preview');
                            if (existingPreview) {
                                existingPreview.remove();
                            }
                            
                            // Create new preview
                            const preview = document.createElement('img');
                            preview.src = e.target.result;
                            preview.className = 'preview-image image-preview mt-2';
                            preview.alt = 'Image preview';
                            
                            // Insert after file input
                            imageInput.parentNode.appendChild(preview);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
</body>
</html>
