<?php
// check_constants.php
session_start();

echo "<h3>Constants Diagnostic</h3>";
echo "<pre>";

// Check if constants.php exists
if (file_exists('config/constants.php')) {
    echo "✓ constants.php file exists\n";
    
    // Include the constants file
    require_once 'config/constants.php';
    
    // List of required email constants
    $requiredConstants = [
        'EMAIL_HOST',
        'EMAIL_USERNAME', 
        'EMAIL_PASSWORD',
        'EMAIL_PORT',
        'EMAIL_SECURE',
        'EMAIL_FROM',
        'EMAIL_FROM_NAME'
    ];
    
    echo "\n=== Checking Constants ===\n";
    foreach ($requiredConstants as $constant) {
        if (defined($constant)) {
            $value = constant($constant);
            // Mask password for security
            if ($constant === 'EMAIL_PASSWORD') {
                $value = str_repeat('*', min(8, strlen($value))) . '...';
            }
            echo "✓ $constant: $value\n";
        } else {
            echo "✗ $constant: NOT DEFINED\n";
        }
    }
    
} else {
    echo "✗ constants.php file NOT FOUND\n";
}

echo "\n=== File Permissions ===\n";
echo "config/constants.php readable: " . (is_readable('config/constants.php') ? 'Yes' : 'No') . "\n";
echo "uploads/ directory writable: " . (is_writable('uploads/') ? 'Yes' : 'No') . "\n";

echo "</pre>";
?>