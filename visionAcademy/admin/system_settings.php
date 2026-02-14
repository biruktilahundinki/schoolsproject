<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has admin role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_ADMIN);

// Set page title
$pageTitle = "System Settings";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Handle form submission
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Begin transaction
        $pdo->beginTransaction();
        
        // Process each setting
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'setting_') === 0) {
                $settingKey = substr($key, 8); // Remove 'setting_' prefix
                $settingValue = sanitizeInput($value);
                
                // Check if setting exists
                $checkStmt = $pdo->prepare("SELECT id FROM settings WHERE setting_key = ?");
                $checkStmt->execute([$settingKey]);
                
                if ($checkStmt->rowCount() > 0) {
                    // Update existing setting
                    $updateStmt = $pdo->prepare("UPDATE settings SET setting_value = ?, updated_at = NOW() WHERE setting_key = ?");
                    $updateStmt->execute([$settingValue, $settingKey]);
                } else {
                    // Insert new setting
                    $insertStmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value, description) VALUES (?, ?, ?)");
                    $insertStmt->execute([$settingKey, $settingValue, 'System setting']);
                }
            }
        }
        
        // Commit transaction
        $pdo->commit();
        
        $message = "Settings updated successfully!";
        $messageType = "success";
        
        // Log the activity
        logActivity("updated_system_settings", "settings", null, null, $_POST);
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        
        $message = "Error updating settings: " . $e->getMessage();
        $messageType = "danger";
        
        error_log("System settings update error: " . $e->getMessage());
    }
}

// Get all current settings
$settings = [];
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value, description FROM settings ORDER BY setting_key");
    $settings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching settings: " . $e->getMessage());
}

// Group settings by category for better organization
$groupedSettings = [
    'General' => [],
    'Academic' => [],
    'Email' => [],
    'Security' => [],
    'Appearance' => []
];

foreach ($settings as $setting) {
    $key = $setting['setting_key'];
    
    if (strpos($key, 'school_') === 0) {
        $groupedSettings['General'][] = $setting;
    } elseif (strpos($key, 'academic_') === 0) {
        $groupedSettings['Academic'][] = $setting;
    } elseif (strpos($key, 'email_') === 0) {
        $groupedSettings['Email'][] = $setting;
    } elseif (strpos($key, 'security_') === 0) {
        $groupedSettings['Security'][] = $setting;
    } elseif (strpos($key, 'theme_') === 0) {
        $groupedSettings['Appearance'][] = $setting;
    } else {
        $groupedSettings['General'][] = $setting;
    }
}

// Default settings if none exist
$defaultSettings = [
    'school_name' => 'Ambicho High School',
    'school_address' => 'Addis Ababa, Ethiopia',
    'school_phone' => '+251 11 123 4567',
    'school_email' => 'info@ambichohigh.edu.et',
    'academic_year' => date('Y'),
    'grade_scale' => 'A+:90-100,A:80-89,B+:75-79,B:70-74,C+:65-69,C:60-64,D:50-59,F:0-49',
    'email_enabled' => '1',
    'email_from' => 'noreply@ambichohigh.edu.et',
    'security_session_timeout' => '30',
    'theme_primary_color' => '#0d6efd',
    'theme_secondary_color' => '#6c757d'
];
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
        .settings-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .settings-card .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            font-weight: 600;
        }
        
        .setting-item {
            padding: 15px;
            border-bottom: 1px solid #f1f1f1;
        }
        
        .setting-item:last-child {
            border-bottom: none;
        }
        
        .setting-label {
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .setting-description {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 8px;
        }
        
        .color-preview {
            width: 30px;
            height: 30px;
            border-radius: 4px;
            display: inline-block;
            margin-left: 10px;
            vertical-align: middle;
            border: 1px solid #dee2e6;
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
                <h2 class="h3 mb-4">System Settings</h2>
                
                <!-- Display message if exists -->
                <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <form method="POST" id="settingsForm">
            <!-- General Settings -->
            <div class="card settings-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>General Settings</span>
                    <i class="fas fa-cog"></i>
                </div>
                <div class="card-body">
                    <!-- School Name -->
                    <div class="setting-item">
                        <div class="setting-label">School Name</div>
                        <div class="setting-description">The official name of your school</div>
                        <input type="text" class="form-control" name="setting_school_name" 
                               value="<?php echo getSettingValue('school_name', $settings, $defaultSettings); ?>">
                    </div>
                    
                    <!-- School Address -->
                    <div class="setting-item">
                        <div class="setting-label">School Address</div>
                        <div class="setting-description">Physical address of the school</div>
                        <textarea class="form-control" name="setting_school_address" rows="2"><?php 
                            echo getSettingValue('school_address', $settings, $defaultSettings); 
                        ?></textarea>
                    </div>
                    
                    <!-- School Phone -->
                    <div class="setting-item">
                        <div class="setting-label">School Phone</div>
                        <div class="setting-description">Contact phone number</div>
                        <input type="text" class="form-control" name="setting_school_phone" 
                               value="<?php echo getSettingValue('school_phone', $settings, $defaultSettings); ?>">
                    </div>
                    
                    <!-- School Email -->
                    <div class="setting-item">
                        <div class="setting-label">School Email</div>
                        <div class="setting-description">Official email address for communications</div>
                        <input type="email" class="form-control" name="setting_school_email" 
                               value="<?php echo getSettingValue('school_email', $settings, $defaultSettings); ?>">
                    </div>
                </div>
            </div>
            
            <!-- Academic Settings -->
            <div class="card settings-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Academic Settings</span>
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="card-body">
                    <!-- Academic Year -->
                    <div class="setting-item">
                        <div class="setting-label">Current Academic Year</div>
                        <div class="setting-description">The current school year</div>
                        <input type="number" class="form-control" name="setting_academic_year" 
                               value="<?php echo getSettingValue('academic_year', $settings, $defaultSettings); ?>" 
                               min="2000" max="2100">
                    </div>
                    
                    <!-- Grade Scale -->
                    <div class="setting-item">
                        <div class="setting-label">Grade Scale</div>
                        <div class="setting-description">Grade ranges in format: A+:90-100,A:80-89,...</div>
                        <input type="text" class="form-control" name="setting_grade_scale" 
                               value="<?php echo getSettingValue('grade_scale', $settings, $defaultSettings); ?>">
                    </div>
                </div>
            </div>
            
            <!-- Email Settings -->
            <div class="card settings-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Email Settings</span>
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="card-body">
                    <!-- Email Enabled -->
                    <div class="setting-item">
                        <div class="setting-label">Email Notifications</div>
                        <div class="setting-description">Enable or disable email notifications system-wide</div>
                        <select class="form-select" name="setting_email_enabled">
                            <option value="1" <?php echo getSettingValue('email_enabled', $settings, $defaultSettings) == '1' ? 'selected' : ''; ?>>Enabled</option>
                            <option value="0" <?php echo getSettingValue('email_enabled', $settings, $defaultSettings) == '0' ? 'selected' : ''; ?>>Disabled</option>
                        </select>
                    </div>
                    
                    <!-- From Email -->
                    <div class="setting-item">
                        <div class="setting-label">From Email Address</div>
                        <div class="setting-description">Email address that appears as the sender</div>
                        <input type="email" class="form-control" name="setting_email_from" 
                               value="<?php echo getSettingValue('email_from', $settings, $defaultSettings); ?>">
                    </div>
                </div>
            </div>
            
            <!-- Security Settings -->
            <div class="card settings-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Security Settings</span>
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="card-body">
                    <!-- Session Timeout -->
                    <div class="setting-item">
                        <div class="setting-label">Session Timeout (minutes)</div>
                        <div class="setting-description">After how many minutes of inactivity users are automatically logged out</div>
                        <input type="number" class="form-control" name="setting_security_session_timeout" 
                               value="<?php echo getSettingValue('security_session_timeout', $settings, $defaultSettings); ?>" 
                               min="5" max="240">
                    </div>
                </div>
            </div>
            
            <!-- Appearance Settings -->
            <div class="card settings-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Appearance Settings</span>
                    <i class="fas fa-paint-brush"></i>
                </div>
                <div class="card-body">
                    <!-- Primary Color -->
                    <div class="setting-item">
                        <div class="setting-label">Primary Color</div>
                        <div class="setting-description">Main color used throughout the application</div>
                        <div class="input-group">
                            <input type="color" class="form-control form-control-color" name="setting_theme_primary_color" 
                                   value="<?php echo getSettingValue('theme_primary_color', $settings, $defaultSettings); ?>">
                            <span class="color-preview" style="background-color: <?php 
                                echo getSettingValue('theme_primary_color', $settings, $defaultSettings); 
                            ?>"></span>
                        </div>
                    </div>
                    
                    <!-- Secondary Color -->
                    <div class="setting-item">
                        <div class="setting-label">Secondary Color</div>
                        <div class="setting-description">Secondary color used throughout the application</div>
                        <div class="input-group">
                            <input type="color" class="form-control form-control-color" name="setting_theme_secondary_color" 
                                   value="<?php echo getSettingValue('theme_secondary_color', $settings, $defaultSettings); ?>">
                            <span class="color-preview" style="background-color: <?php 
                                echo getSettingValue('theme_secondary_color', $settings, $defaultSettings); 
                            ?>"></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="row mt-4">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Settings
                    </button>
                    <button type="reset" class="btn btn-outline-secondary ms-2">
                        <i class="fas fa-undo me-2"></i>Reset Changes
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Include Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Custom Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Update color previews when color inputs change
            document.querySelectorAll('input[type="color"]').forEach(function(input) {
                input.addEventListener('input', function() {
                    const preview = this.nextElementSibling;
                    if (preview && preview.classList.contains('color-preview')) {
                        preview.style.backgroundColor = this.value;
                    }
                });
            });
            
            // Confirm before resetting form
            document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to reset all changes?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>

<?php
// Helper function to get setting value
function getSettingValue($key, $settings, $defaults) {
    foreach ($settings as $setting) {
        if ($setting['setting_key'] === $key) {
            return htmlspecialchars($setting['setting_value']);
        }
    }
    
    return isset($defaults[$key]) ? htmlspecialchars($defaults[$key]) : '';
}
?>