<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has director role
redirectIfNotLoggedIn();
redirectIfNotPermitted([ROLE_DIRECTOR, ROLE_ADMIN]);

// Set page title
$pageTitle = "Manage Academic Calendar";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Handle form actions
$action = $_GET['action'] ?? '';
$event_id = $_GET['id'] ?? '';
$message = '';
$message_type = '';

// Delete event
if ($action === 'delete' && !empty($event_id)) {
    try {
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $stmt->execute([$event_id]);
        
        logActivity('delete_event', 'events', $event_id, null, null);
        $message = "Event deleted successfully.";
        $message_type = "success";
    } catch (PDOException $e) {
        $message = "Error deleting event: " . $e->getMessage();
        $message_type = "danger";
    }
}

// Handle form submission for add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'] ?? null;
    $event_type = $_POST['event_type'];
    
    if (empty($title) || empty($event_date) || empty($event_type)) {
        $message = "Please fill in all required fields.";
        $message_type = "danger";
    } else {
        try {
            if (!empty($_POST['event_id'])) {
                // Update existing event
                $stmt = $pdo->prepare("
                    UPDATE events 
                    SET title = ?, description = ?, event_date = ?, event_time = ?, event_type = ?
                    WHERE id = ?
                ");
                $stmt->execute([$title, $description, $event_date, $event_time, $event_type, $_POST['event_id']]);
                
                logActivity('update_event', 'events', $_POST['event_id'], null, null);
                $message = "Event updated successfully.";
            } else {
                // Create new event
                $stmt = $pdo->prepare("
                    INSERT INTO events (title, description, event_date, event_time, event_type, created_by)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$title, $description, $event_date, $event_time, $event_type, $_SESSION['user_id']]);
                
                logActivity('create_event', 'events', $pdo->lastInsertId(), null, null);
                $message = "Event created successfully.";
            }
            $message_type = "success";
        } catch (PDOException $e) {
            $message = "Error saving event: " . $e->getMessage();
            $message_type = "danger";
        }
    }
}

// Get event for editing
$edit_event = null;
if ($action === 'edit' && !empty($event_id)) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$event_id]);
        $edit_event = $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching event: " . $e->getMessage());
    }
}

// Get filter parameters
$month_filter = $_GET['month'] ?? date('m');
$year_filter = $_GET['year'] ?? date('Y');
$type_filter = $_GET['type_filter'] ?? '';

// Build query for events
$query = "
    SELECT e.*, u.first_name, u.last_name 
    FROM events e 
    JOIN users u ON e.created_by = u.id 
    WHERE MONTH(e.event_date) = ? AND YEAR(e.event_date) = ?
";

$params = [$month_filter, $year_filter];

if (!empty($type_filter)) {
    $query .= " AND e.event_type = ?";
    $params[] = $type_filter;
}

$query .= " ORDER BY e.event_date, e.event_time";

// Get events
$events = [];
try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $events = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching events: " . $e->getMessage());
}

// Get events for calendar view
$calendar_events = [];
try {
    $stmt = $pdo->prepare("
        SELECT id, title, event_date, event_time, event_type 
        FROM events 
        WHERE event_date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH) 
        ORDER BY event_date
    ");
    $stmt->execute();
    $calendar_events = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching calendar events: " . $e->getMessage());
}

// Generate month options
$months = [
    '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
    '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
    '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'
];

// Generate year options (current year ± 2)
$current_year = date('Y');
$years = range($current_year - 2, $current_year + 2);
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
    
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        .calendar-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .event-card {
            border-left: 4px solid;
            transition: transform 0.2s;
        }
        
        .event-card:hover {
            transform: translateY(-2px);
        }
        
        .event-holiday {
            border-left-color: #dc3545;
        }
        
        .event-exam {
            border-left-color: #0d6efd;
        }
        
        .event-meeting {
            border-left-color: #ffc107;
        }
        
        .event-activity {
            border-left-color: #198754;
        }
        
        .event-other {
            border-left-color: #6c757d;
        }
        
        .event-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
        }
        
        .fc-event {
            cursor: pointer;
        }
        
        .filter-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .event-type-color {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h3 mb-0">Academic Calendar Management</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#eventModal">
                        <i class="fas fa-plus me-1"></i> Add New Event
                    </button>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($message)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Calendar View -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="calendar-container">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="filter-card">
                    <h5 class="mb-3">Filter Events</h5>
                    <form method="GET" action="">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <select class="form-select" name="month">
                                    <?php foreach ($months as $num => $name): ?>
                                    <option value="<?php echo $num; ?>" 
                                        <?php echo ($month_filter == $num) ? 'selected' : ''; ?>>
                                        <?php echo $name; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="year">
                                    <?php foreach ($years as $year): ?>
                                    <option value="<?php echo $year; ?>" 
                                        <?php echo ($year_filter == $year) ? 'selected' : ''; ?>>
                                        <?php echo $year; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="type_filter">
                                    <option value="">All Event Types</option>
                                    <option value="holiday" <?php echo ($type_filter == 'holiday') ? 'selected' : ''; ?>>Holiday</option>
                                    <option value="exam" <?php echo ($type_filter == 'exam') ? 'selected' : ''; ?>>Exam</option>
                                    <option value="meeting" <?php echo ($type_filter == 'meeting') ? 'selected' : ''; ?>>Meeting</option>
                                    <option value="activity" <?php echo ($type_filter == 'activity') ? 'selected' : ''; ?>>Activity</option>
                                    <option value="other" <?php echo ($type_filter == 'other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Events List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            Events for <?php echo $months[$month_filter] . ' ' . $year_filter; ?>
                            <?php if (!empty($type_filter)) echo ' - ' . ucfirst($type_filter); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($events)): ?>
                            <div class="row">
                                <?php foreach ($events as $event): ?>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card event-card event-<?php echo $event['event_type']; ?> h-100">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="card-title mb-0"><?php echo htmlspecialchars($event['title']); ?></h6>
                                                    <span class="badge event-badge bg-<?php echo getEventTypeColor($event['event_type']); ?>">
                                                        <?php echo ucfirst($event['event_type']); ?>
                                                    </span>
                                                </div>
                                                <p class="card-text text-muted small mb-2">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    <?php echo date('M j, Y', strtotime($event['event_date'])); ?>
                                                    <?php if (!empty($event['event_time'])): ?>
                                                        <i class="fas fa-clock ms-2 me-1"></i>
                                                        <?php echo date('g:i A', strtotime($event['event_time'])); ?>
                                                    <?php endif; ?>
                                                </p>
                                                <?php if (!empty($event['description'])): ?>
                                                    <p class="card-text"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                                                <?php endif; ?>
                                                <p class="card-text">
                                                    <small class="text-muted">
                                                        Created by: <?php echo htmlspecialchars($event['first_name'] . ' ' . $event['last_name']); ?>
                                                    </small>
                                                </p>
                                            </div>
                                            <div class="card-footer bg-transparent">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button class="btn btn-outline-primary" 
                                                            onclick="editEvent(<?php echo $event['id']; ?>)">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button class="btn btn-outline-danger" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#deleteModal<?php echo $event['id']; ?>">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Delete Confirmation Modal -->
                                        <div class="modal fade" id="deleteModal<?php echo $event['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Confirm Delete</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to delete the event "<strong><?php echo htmlspecialchars($event['title']); ?></strong>"?</p>
                                                        <p class="text-muted">Date: <?php echo date('M j, Y', strtotime($event['event_date'])); ?></p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <a href="manage_calendar.php?action=delete&id=<?php echo $event['id']; ?>" 
                                                           class="btn btn-danger">Delete</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <h5>No events found</h5>
                                <p class="text-muted">No events match your current filters. Try adjusting your search criteria.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $edit_event ? 'Edit Event' : 'Add New Event'; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <?php if ($edit_event): ?>
                            <input type="hidden" name="event_id" value="<?php echo $edit_event['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Event Title *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo $edit_event ? htmlspecialchars($edit_event['title']) : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="event_type" class="form-label">Event Type *</label>
                                <select class="form-select" id="event_type" name="event_type" required>
                                    <option value="">Select Type</option>
                                    <option value="holiday" <?php echo ($edit_event && $edit_event['event_type'] == 'holiday') ? 'selected' : ''; ?>>Holiday</option>
                                    <option value="exam" <?php echo ($edit_event && $edit_event['event_type'] == 'exam') ? 'selected' : ''; ?>>Exam</option>
                                    <option value="meeting" <?php echo ($edit_event && $edit_event['event_type'] == 'meeting') ? 'selected' : ''; ?>>Meeting</option>
                                    <option value="activity" <?php echo ($edit_event && $edit_event['event_type'] == 'activity') ? 'selected' : ''; ?>>Activity</option>
                                    <option value="other" <?php echo ($edit_event && $edit_event['event_type'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="event_date" class="form-label">Event Date *</label>
                                <input type="date" class="form-control" id="event_date" name="event_date" 
                                       value="<?php echo $edit_event ? $edit_event['event_date'] : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="event_time" class="form-label">Event Time (Optional)</label>
                                <input type="time" class="form-control" id="event_time" name="event_time" 
                                       value="<?php echo $edit_event ? $edit_event['event_time'] : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?php echo $edit_event ? htmlspecialchars($edit_event['description']) : ''; ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><?php echo $edit_event ? 'Update Event' : 'Create Event'; ?></button>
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
    
    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    
    <script>
        // Initialize FullCalendar
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: [
                    <?php foreach ($calendar_events as $event): ?>
                    {
                        id: '<?php echo $event['id']; ?>',
                        title: '<?php echo addslashes($event['title']); ?>',
                        start: '<?php echo $event['event_date'] . ($event['event_time'] ? 'T' . $event['event_time'] : ''); ?>',
                        color: getEventColor('<?php echo $event['event_type']; ?>'),
                        extendedProps: {
                            type: '<?php echo $event['event_type']; ?>'
                        }
                    },
                    <?php endforeach; ?>
                ],
                eventClick: function(info) {
                    window.location.href = 'manage_calendar.php?action=edit&id=' + info.event.id;
                }
            });
            calendar.render();
        });

        // Function to get event color
        function getEventColor(type) {
            switch(type) {
                case 'holiday': return '#dc3545';
                case 'exam': return '#0d6efd';
                case 'meeting': return '#ffc107';
                case 'activity': return '#198754';
                default: return '#6c757d';
            }
        }

        // Function to edit event
        function editEvent(eventId) {
            window.location.href = 'manage_calendar.php?action=edit&id=' + eventId;
        }

        // Open modal if editing
        <?php if ($action === 'edit' && $edit_event): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var eventModal = new bootstrap.Modal(document.getElementById('eventModal'));
            eventModal.show();
        });
        <?php endif; ?>
    </script>
</body>
</html>

<?php
// Helper function to get event type color
function getEventTypeColor($type) {
    switch($type) {
        case 'holiday': return 'danger';
        case 'exam': return 'primary';
        case 'meeting': return 'warning';
        case 'activity': return 'success';
        default: return 'secondary';
    }
}
?>