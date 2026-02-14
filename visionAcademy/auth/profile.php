<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in
redirectIfNotLoggedIn();

// Set page title
$pageTitle = "My Profile";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get user details
$userDetails = [];
$profileData = [];
$isStudent = ($_SESSION['user_role'] === ROLE_STUDENT);
$isTeacher = ($_SESSION['user_role'] === ROLE_TEACHER);

try {
    // Get basic user information
    $stmt = $pdo->prepare("
        SELECT u.*, 
               s.id as student_id, s.date_of_birth as s_dob, s.gender as s_gender, 
               s.address as s_address, s.phone as s_phone, 
               s.guardian_name, s.guardian_phone, s.guardian_relation,
               s.class_id, s.section_id, s.enrollment_date,
               t.id as teacher_id, t.date_of_birth as t_dob, t.gender as t_gender,
               t.address as t_address, t.phone as t_phone,
               t.qualifications, t.date_of_hire,
               c.class_name, sec.section_name
        FROM users u 
        LEFT JOIN students s ON u.id = s.user_id 
        LEFT JOIN teachers t ON u.id = t.user_id
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN sections sec ON s.section_id = sec.id
        WHERE u.id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $userDetails = $stmt->fetch();
    
    // Get class information for teachers
    if ($isTeacher) {
        $stmt = $pdo->prepare("
            SELECT c.class_name, c.class_numeric, c.academic_year
            FROM classes c 
            WHERE c.class_teacher_id = ?
        ");
        // Use $userDetails['teacher_id'] instead of $_SESSION['teacher_id']
        $stmt->execute([$userDetails['teacher_id']]);
        $teacherClasses = $stmt->fetchAll();
    }
    
} catch (PDOException $e) {
    error_log("Error fetching profile data: " . $e->getMessage());
    $_SESSION['message'] = "Error loading profile information. Please try again later.";
    $_SESSION['message_type'] = "danger";
}

// Handle profile picture upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["profile_picture"])) {
    $uploadOk = 1;
    $target_dir = UPLOAD_PATH . "profiles/";
    $imageFileType = strtolower(pathinfo($_FILES["profile_picture"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . "profile_" . $_SESSION['user_id'] . "." . $imageFileType;
    
    // Check if image file is an actual image
    $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
    if ($check === false) {
        $_SESSION['message'] = "File is not an image.";
        $_SESSION['message_type'] = "danger";
        $uploadOk = 0;
    }
    
    // Check file size (max 2MB)
    if ($_FILES["profile_picture"]["size"] > 2000000) {
        $_SESSION['message'] = "Sorry, your file is too large. Maximum size is 2MB.";
        $_SESSION['message_type'] = "danger";
        $uploadOk = 0;
    }
    
    // Allow certain file formats
    if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        $_SESSION['message'] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $_SESSION['message_type'] = "danger";
        $uploadOk = 0;
    }
    
    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 1) {
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Try to upload file
        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            // Update database with new profile picture path
            $profile_picture_path = "profile_" . $_SESSION['user_id'] . "." . $imageFileType;
            try {
                $stmt = $pdo->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
                $stmt->execute([$profile_picture_path, $_SESSION['user_id']]);
                
                // Update session variable
                $_SESSION['profile_picture'] = $profile_picture_path;
                
                $_SESSION['message'] = "Profile picture updated successfully!";
                $_SESSION['message_type'] = "success";
                
                // Log the activity
                logActivity("update_profile_picture", "users", $_SESSION['user_id'], null, null);
                
                // Refresh page to show new image
                header("Location: profile.php");
                exit();
                
            } catch (PDOException $e) {
                error_log("Error updating profile picture: " . $e->getMessage());
                $_SESSION['message'] = "Error updating profile. Please try again.";
                $_SESSION['message_type'] = "danger";
            }
        } else {
            $_SESSION['message'] = "Sorry, there was an error uploading your file.";
            $_SESSION['message_type'] = "danger";
        }
    }
}

// Determine which data to use based on role
$date_of_birth = $isStudent ? $userDetails['s_dob'] : $userDetails['t_dob'];
$gender = $isStudent ? $userDetails['s_gender'] : $userDetails['t_gender'];
$address = $isStudent ? $userDetails['s_address'] : $userDetails['t_address'];
$phone = $isStudent ? $userDetails['s_phone'] : $userDetails['t_phone'];

// Format dates
$formatted_dob = $date_of_birth ? date('F j, Y', strtotime($date_of_birth)) : 'Not set';
$formatted_enrollment = $userDetails['enrollment_date'] ? date('F j, Y', strtotime($userDetails['enrollment_date'])) : 'Not set';
$formatted_hire = $userDetails['date_of_hire'] ? date('F j, Y', strtotime($userDetails['date_of_hire'])) : 'Not set';
$formatted_created = $userDetails['created_at'] ? date('F j, Y', strtotime($userDetails['created_at'])) : 'Not set';
$formatted_last_login = $userDetails['last_login'] ? date('F j, Y g:i A', strtotime($userDetails['last_login'])) : 'Never';

// Get profile picture path
$profilePicture = !empty($userDetails['profile_picture']) ? 
    PROFILE_PIC_PATH . $userDetails['profile_picture'] : 
    'https://cdn-icons-png.flaticon.com/512/847/847969.png';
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
        
        .profile-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 30px;
            position: relative;
        }
        
        .profile-image-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto 20px;
        }
        
        .profile-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: 4px solid white;
            border-radius: 50%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .profile-change-btn {
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid white;
        }
        
        .profile-change-btn:hover {
            background: var(--success-color);
            transform: scale(1.1);
        }
        
        .profile-body {
            padding: 30px;
        }
        
        .profile-section {
            margin-bottom: 30px;
        }
        
        .profile-section-title {
            color: var(--primary-color);
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: var(--secondary-color);
            min-width: 120px;
        }
        
        .info-value {
            color: var(--dark);
            text-align: right;
            flex: 1;
        }
        
        .role-badge {
            font-size: 0.8rem;
            padding: 0.5em 1em;
            border-radius: 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .modal-content {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .upload-preview {
            width: 200px;
            height: 200px;
            border: 2px dashed #dee2e6;
            border-radius: 50%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .upload-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }
        
        @media (max-width: 768px) {
            .profile-header {
                padding: 20px;
            }
            
            .profile-image-container {
                width: 120px;
                height: 120px;
            }
            
            .info-item {
                flex-direction: column;
            }
            
            .info-label {
                margin-bottom: 5px;
            }
            
            .info-value {
                text-align: left;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="profile-container">
                    <!-- Profile Header -->
                    <div class="profile-header text-center">
                        <div class="profile-image-container">
                            <img src="<?php echo $profilePicture; ?>" alt="Profile" class="profile-image" id="profileImage">
                            <div class="profile-change-btn" data-bs-toggle="modal" data-bs-target="#profilePictureModal">
                                <i class="fas fa-camera"></i>
                            </div>
                        </div>
                        
                        <h2 class="mb-1"><?php echo htmlspecialchars($userDetails['first_name'] . ' ' . $userDetails['last_name']); ?></h2>
                        <p class="mb-2">
                            <span class="badge role-badge bg-light text-dark">
                                <?php echo ucwords(str_replace('_', ' ', $_SESSION['user_role'])); ?>
                            </span>
                        </p>
                        <p class="mb-0 opacity-75">
                            <i class="fas fa-envelope me-1"></i> <?php echo htmlspecialchars($userDetails['email']); ?> • 
                            <i class="fas fa-user me-1"></i> @<?php echo htmlspecialchars($userDetails['username']); ?>
                        </p>
                    </div>
                    
                    <!-- Profile Body -->
                    <div class="profile-body">
                        <!-- Personal Information Section -->
                        <div class="profile-section">
                            <h4 class="profile-section-title">
                                <i class="fas fa-user-circle me-2"></i>Personal Information
                            </h4>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-card">
                                        <div class="info-item">
                                            <span class="info-label">Full Name:</span>
                                            <span class="info-value"><?php echo htmlspecialchars($userDetails['first_name'] . ' ' . $userDetails['last_name']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Email:</span>
                                            <span class="info-value"><?php echo htmlspecialchars($userDetails['email']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Username:</span>
                                            <span class="info-value">@<?php echo htmlspecialchars($userDetails['username']); ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="info-card">
                                        <div class="info-item">
                                            <span class="info-label">Date of Birth:</span>
                                            <span class="info-value"><?php echo $formatted_dob; ?></span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Gender:</span>
                                            <span class="info-value"><?php echo $gender ? ucfirst($gender) : 'Not set'; ?></span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Phone:</span>
                                            <span class="info-value"><?php echo $phone ? htmlspecialchars($phone) : 'Not set'; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if ($address): ?>
                            <div class="info-card">
                                <div class="info-item">
                                    <span class="info-label">Address:</span>
                                    <span class="info-value"><?php echo htmlspecialchars($address); ?></span>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Academic/Professional Information -->
                        <?php if ($isStudent || $isTeacher): ?>
                        <div class="profile-section">
                            <h4 class="profile-section-title">
                                <i class="fas fa-graduation-cap me-2"></i>
                                <?php echo $isStudent ? 'Academic Information' : 'Professional Information'; ?>
                            </h4>
                            
                            <?php if ($isStudent): ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-card">
                                            <div class="info-item">
                                                <span class="info-label">Student ID:</span>
                                                <span class="info-value"><?php echo isset($userDetails['student_id']) && $userDetails['student_id'] ? htmlspecialchars($userDetails['student_id']) : 'N/A'; ?></span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-label">Enrollment Date:</span>
                                                <span class="info-value"><?php echo $formatted_enrollment; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="info-card">
                                            <div class="info-item">
                                                <span class="info-label">Class:</span>
                                                <span class="info-value">
                                                    <?php echo $userDetails['class_name'] ? htmlspecialchars($userDetails['class_name']) : 'Not assigned'; ?>
                                                </span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-label">Section:</span>
                                                <span class="info-value">
                                                    <?php echo $userDetails['section_name'] ? 'Section ' . htmlspecialchars($userDetails['section_name']) : 'Not assigned'; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if ($userDetails['guardian_name']): ?>
                                <div class="info-card">
                                    <h6 class="mb-3">Guardian Information</h6>
                                    <div class="info-item">
                                        <span class="info-label">Name:</span>
                                        <span class="info-value"><?php echo htmlspecialchars($userDetails['guardian_name']); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Phone:</span>
                                        <span class="info-value"><?php echo htmlspecialchars($userDetails['guardian_phone']); ?></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Relationship:</span>
                                        <span class="info-value"><?php echo htmlspecialchars($userDetails['guardian_relation']); ?></span>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                            <?php elseif ($isTeacher): ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-card">
                                            <div class="info-item">
                                                <span class="info-label">Teacher ID:</span>
                                                <span class="info-value"><?php echo isset($userDetails['teacher_id']) && $userDetails['teacher_id'] ? htmlspecialchars($userDetails['teacher_id']) : 'N/A'; ?></span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-label">Date of Hire:</span>
                                                <span class="info-value"><?php echo $formatted_hire; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="info-card">
                                            <div class="info-item">
                                                <span class="info-label">Qualifications:</span>
                                                <span class="info-value">
                                                    <?php echo $userDetails['qualifications'] ? htmlspecialchars($userDetails['qualifications']) : 'Not specified'; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if (!empty($teacherClasses)): ?>
                                <div class="info-card">
                                    <h6 class="mb-3">Assigned Classes</h6>
                                    <?php foreach ($teacherClasses as $class): ?>
                                        <div class="info-item">
                                            <span class="info-label">Class:</span>
                                            <span class="info-value">
                                                <?php echo htmlspecialchars($class['class_name']); ?> 
                                                (Grade <?php echo $class['class_numeric']; ?>)
                                                - <?php echo $class['academic_year']; ?>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Account Information -->
                        <div class="profile-section">
                            <h4 class="profile-section-title">
                                <i class="fas fa-cog me-2"></i>Account Information
                            </h4>
                            
                            <div class="stats-grid">
                                <div class="stat-card">
                                    <div class="stat-number">
                                        <?php echo date('Y') - date('Y', strtotime($userDetails['created_at'])); ?>
                                    </div>
                                    <div class="stat-label">Years with us</div>
                                </div>
                                
                                <div class="stat-card">
                                    <div class="stat-number">
                                        <?php echo $userDetails['last_login'] ? 'Active' : 'Never'; ?>
                                    </div>
                                    <div class="stat-label">Login Status</div>
                                </div>
                                
                                <div class="stat-card">
                                    <div class="stat-number">
                                        <?php echo ucfirst($userDetails['status']); ?>
                                    </div>
                                    <div class="stat-label">Account Status</div>
                                </div>
                            </div>
                            
                            <div class="info-card">
                                <div class="info-item">
                                    <span class="info-label">Account Created:</span>
                                    <span class="info-value"><?php echo $formatted_created; ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Last Login:</span>
                                    <span class="info-value"><?php echo $formatted_last_login; ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Account Status:</span>
                                    <span class="info-value">
                                        <span class="badge bg-<?php echo $userDetails['status'] === 'active' ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($userDetails['status']); ?>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="text-center mt-4">
                            <a href="change_password.php" class="btn btn-primary me-2">
                                <i class="fas fa-key me-1"></i> Change Password
                            </a>
                            <?php if ($isStudent): ?>
                                <a href="../student/view_profile.php" class="btn btn-outline-primary me-2">
                                    <i class="fas fa-eye me-1"></i> View Public Profile
                                </a>
                            <?php endif; ?>
                            <a href="../contact.php" class="btn btn-outline-secondary">
                                <i class="fas fa-question-circle me-1"></i> Get Help
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Picture Modal -->
    <div class="modal fade" id="profilePictureModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Profile Picture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <div class="upload-preview mb-3" id="imagePreview">
                                <img src="<?php echo $profilePicture; ?>" alt="Preview" class="img-fluid" id="previewImage">
                            </div>
                            <div class="form-group">
                                <input type="file" class="form-control" id="profilePictureInput" name="profile_picture" accept="image/*" required>
                                <div class="form-text">Select an image (JPG, PNG, GIF, max 2MB)</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Upload Picture</button>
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
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Image preview functionality
            const profilePictureInput = document.getElementById('profilePictureInput');
            const previewImage = document.getElementById('previewImage');
            const imagePreview = document.getElementById('imagePreview');
            
            profilePictureInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    
                    reader.addEventListener('load', function() {
                        previewImage.src = reader.result;
                        imagePreview.classList.add('has-image');
                    });
                    
                    reader.readAsDataURL(file);
                }
            });
            
            // Show modal if there's a message about profile picture upload
            <?php if (isset($_SESSION['message']) && strpos($_SESSION['message'], 'profile picture') !== false): ?>
                const modal = new bootstrap.Modal(document.getElementById('profilePictureModal'));
                modal.show();
            <?php endif; ?>
        });
    </script>
</body>
</html>
