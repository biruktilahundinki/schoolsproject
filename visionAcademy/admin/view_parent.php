<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_ADMIN, ROLE_RECORD_OFFICER]);

// Set page title
$pageTitle = "View Parent";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get parent ID from URL
$parent_id = $_GET['id'] ?? '';
$parent = null;
$linkedStudents = [];

// Fetch parent data with linked students
if (!empty($parent_id)) {
    try {
        // Get parent info
        $stmt = $pdo->prepare("SELECT * FROM parents WHERE id = ?");
        $stmt->execute([$parent_id]);
        $parent = $stmt->fetch();
        
        if ($parent) {
            // Get linked students
            $stmt = $pdo->prepare("
                SELECT s.*, u.first_name, u.last_name, ps.relationship, ps.is_primary
                FROM parent_students ps
                JOIN students s ON ps.student_id = s.id
                JOIN users u ON s.user_id = u.id
                WHERE ps.parent_id = ?
                ORDER BY ps.is_primary DESC, u.first_name
            ");
            $stmt->execute([$parent_id]);
            $linkedStudents = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        error_log("Error fetching parent: " . $e->getMessage());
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
        .form-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .form-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .required-field::after {
            content: " *";
            color: #dc3545;
        }
        
        .phone-input-group {
            position: relative;
        }
        
        .phone-prefix {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-weight: 500;
            z-index: 5;
        }
        
        .phone-input {
            padding-left: 45px;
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
                        <li class="breadcrumb-item"><a href="manage_parents.php">Manage Parents</a></li>
                        <li class="breadcrumb-item active">Add Parent</li>
                    </ol>
                </nav>
                
                <h2 class="h3 mb-4">Add New Parent</h2>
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

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-container">
                    <div class="form-header">
                        <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Parent Information</h4>
                        <p class="mb-0">Add a new parent to the system</p>
                    </div>

                    <div class="p-4">
                        <form method="POST" action="" id="parentForm">
                            <div class="row g-3">
                                <!-- Personal Information -->
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label required-field">First Name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" 
                                           value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>" 
                                           required maxlength="50">
                                    <div class="invalid-feedback">Please provide a valid first name.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="last_name" class="form-label required-field">Last Name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" 
                                           value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>" 
                                           required maxlength="50">
                                    <div class="invalid-feedback">Please provide a valid last name.</div>
                                </div>

                                <!-- Contact Information -->
                                <div class="col-md-6">
                                    <label for="phone" class="form-label required-field">Phone Number</label>
                                    <div class="phone-input-group">
                                        <span class="phone-prefix">+251</span>
                                        <input type="tel" class="form-control phone-input" id="phone" name="phone" 
                                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                                               pattern="[0-9]{9}" placeholder="911223344" required>
                                    </div>
                                    <div class="form-text">Enter 9-digit phone number without +251 prefix</div>
                                    <div class="invalid-feedback">Please provide a valid 9-digit phone number.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                           maxlength="100">
                                    <div class="invalid-feedback">Please provide a valid email address.</div>
                                </div>

                                <!-- Additional Information -->
                                <div class="col-md-6">
                                    <label for="occupation" class="form-label">Occupation</label>
                                    <input type="text" class="form-control" id="occupation" name="occupation" 
                                           value="<?php echo isset($_POST['occupation']) ? htmlspecialchars($_POST['occupation']) : ''; ?>" 
                                           maxlength="100">
                                </div>

                                <div class="col-md-6">
                                    <label for="status" class="form-label required-field">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="active" <?php echo (isset($_POST['status']) && $_POST['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo (isset($_POST['status']) && $_POST['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>

                                <!-- Address -->
                                <div class="col-12">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" 
                                              maxlength="255"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="manage_parents.php" class="btn btn-outline-secondary">
                                            <i class="fas fa-arrow-left me-1"></i> Back to Parents
                                        </a>
                                        <div>
                                            <button type="reset" class="btn btn-outline-danger me-2">
                                                <i class="fas fa-redo me-1"></i> Reset
                                            </button>
                                            <button type="submit" name="add_parent" class="btn btn-primary">
                                                <i class="fas fa-save me-1"></i> Add Parent
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Tips -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Quick Tips</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled mb-0">
                                    <li><i class="fas fa-check text-success me-2"></i> Phone number is used to link parents to students</li>
                                    <li><i class="fas fa-check text-success me-2"></i> Ensure phone number matches student's guardian phone</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled mb-0">
                                    <li><i class="fas fa-check text-success me-2"></i> Active parents can receive notifications</li>
                                    <li><i class="fas fa-check text-success me-2"></i> Link parents to students after creation</li>
                                </ul>
                            </div>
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
            const form = document.getElementById('parentForm');
            const phoneInput = document.getElementById('phone');
            
            // Phone number formatting
            phoneInput.addEventListener('input', function(e) {
                // Remove any non-digit characters
                let value = e.target.value.replace(/\D/g, '');
                
                // Limit to 9 digits
                if (value.length > 9) {
                    value = value.substring(0, 9);
                }
                
                e.target.value = value;
            });
            
            // Form validation
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                
                form.classList.add('was-validated');
            });
            
            // Real-time validation for phone number
            phoneInput.addEventListener('blur', function() {
                if (this.value.length !== 9 && this.value.length > 0) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
            
            // Auto-capitalize names
            document.getElementById('first_name').addEventListener('blur', function() {
                this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
            });
            
            document.getElementById('last_name').addEventListener('blur', function() {
                this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
            });
        });
    </script>
</body>
</html>