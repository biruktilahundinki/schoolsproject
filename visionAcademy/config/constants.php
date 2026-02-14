<?php
// Define application constants
define('APP_NAME', 'Vision Academy');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/visionAcademy/');

// File upload paths
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/visionAcademy/assets/img/uploads/');
define('PROFILE_PIC_PATH', BASE_URL . 'assets/img/uploads/profiles/');
define('ANNOUNCEMENT_IMG_PATH', BASE_URL . 'assets/img/uploads/announcements/');

// User roles
define('ROLE_ADMIN', 'admin');
define('ROLE_DIRECTOR', 'director');
define('ROLE_RECORD_OFFICER', 'record_officer');
define('ROLE_TEACHER', 'teacher');
define('ROLE_STUDENT', 'student');
define('ROLE_PARENT', 'parent');

// Email Configuration
define('EMAIL_HOST', 'smtp.gmail.com'); // Your SMTP host
define('EMAIL_PORT', 465); // SMTP port
define('EMAIL_USERNAME', 'ephremeriso8@gmail.com'); // Your email
define('EMAIL_PASSWORD', 'xlvydbszlrtfbdwz'); // Your email password or app password
define('EMAIL_FROM', 'ephremeriso8@gmail.com');
define('EMAIL_FROM_NAME', 'Vision Academy');
define('EMAIL_SECURE', 'ssl'); // tls or ssl
define('SMTP_DEBUG', 2); 


// Grade scale
define('GRADE_SCALE', [
    'A+' => ['min' => 90, 'max' => 100, 'points' => 4.0],
    'A'  => ['min' => 80, 'max' => 89, 'points' => 4.0],
    'B+' => ['min' => 75, 'max' => 79, 'points' => 3.5],
    'B'  => ['min' => 70, 'max' => 74, 'points' => 3.0],
    'C+' => ['min' => 65, 'max' => 69, 'points' => 2.5],
    'C'  => ['min' => 60, 'max' => 64, 'points' => 2.0],
    'D'  => ['min' => 50, 'max' => 59, 'points' => 1.5],
    'F'  => ['min' => 0, 'max' => 49, 'points' => 0.0]
]);

// Academic terms
define('TERMS', ['term1', 'term2']);
?>
