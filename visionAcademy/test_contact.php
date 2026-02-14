<?php
session_start();
require_once 'config/db.php';
require_once 'config/constants.php';
require_once 'config/security.php';

// Set page title  
$pageTitle = "Contact System Test";

// Check if user is logged in and has admin role
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die("Access denied. Admin privileges required.");
}

$database = new Database();
$pdo = $database->getConnection();

$testResults = [];

// Test contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['test_contact_form'])) {
        $testResults = testContactForm($pdo);
    }
    
    if (isset($_POST['cleanup_test_data'])) {
        $testResults = cleanupTestData($pdo);
    }
}

function testContactForm($pdo) {
    $results = [];
    
    // Simulate contact form submission
    $testData = [
        'name' => 'Test User ' . rand(1000, 9999),
        'email' => 'test' . rand(1000, 9999) . '@example.com',
        'subject' => 'Test Contact Message',
        'message' => 'This is a test message from the contact system test. Timestamp: ' . date('Y-m-d H:i:s')
    ];
    
    try {
        // Insert test contact message
        $stmt = $pdo->prepare("
            INSERT INTO contact_messages 
            (name, email, subject, message, status, created_at, updated_at) 
            VALUES (?, ?, ?, ?, 'pending', NOW(), NOW())
        ");
        
        $stmt->execute([
            $testData['name'],
            $testData['email'], 
            $testData['subject'],
            $testData['message']
        ]);
        
        $messageId = $pdo->lastInsertId();
        
        $results[] = [
            'type' => 'success',
            'message' => 'Contact form submission test passed',
            'details' => [
                'Message ID' => $messageId,
                'Name' => $testData['name'],
                'Email' => $testData['email'],
                'Subject' => $testData['subject']
            ]
        ];
        
        // Test retrieving the message
        $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
        $stmt->execute([$messageId]);
        $retrievedMessage = $stmt->fetch();
        
        if ($retrievedMessage) {
            $results[] = [
                'type' => 'success', 
                'message' => 'Message retrieval test passed',
                'details' => ['Retrieved ID' => $retrievedMessage['id']]
            ];
        } else {
            $results[] = [
                'type' => 'error',
                'message' => 'Failed to retrieve test message'
            ];
        }
        
    } catch (PDOException $e) {
        $results[] = [
            'type' => 'error',
            'message' => 'Contact form test failed: ' . $e->getMessage()
        ];
    }
    
    return $results;
}

function cleanupTestData($pdo) {
    $results = [];
    
    try {
        // Delete test contact messages
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE email LIKE 'test%@example.com'");
        $deletedCount = $stmt->execute();
        
        $results[] = [
            'type' => 'success',
            'message' => 'Cleaned up test data',
            'details' => ['Deleted records' => $stmt->rowCount()]
        ];
        
    } catch (PDOException $e) {
        $results[] = [
            'type' => 'error', 
            'message' => 'Cleanup failed: ' . $e->getMessage()
        ];
    }
    
    return $results;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' | ' . APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-4">
        <h2 class="mb-4">Contact System Test</h2>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Test Actions</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" class="mb-3">
                            <button type="submit" name="test_contact_form" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-play me-2"></i>Run Contact System Test
                            </button>
                        </form>
                        
                        <form method="POST">
                            <button type="submit" name="cleanup_test_data" class="btn btn-warning w-100">
                                <i class="fas fa-broom me-2"></i>Cleanup Test Data
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Test Results</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($testResults)): ?>
                            <?php foreach ($testResults as $result): ?>
                                <div class="alert alert-<?php echo $result['type']; ?>">
                                    <i class="fas 
                                        <?php echo $result['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>
                                        me-2">
                                    </i>
                                    <?php echo $result['message']; ?>
                                    
                                    <?php if (isset($result['details'])): ?>
                                        <div class="mt-2">
                                            <?php foreach ($result['details'] as $key => $value): ?>
                                                <small><strong><?php echo $key; ?>:</strong> <?php echo $value; ?></small><br>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">No tests run yet. Click the button to start testing.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>