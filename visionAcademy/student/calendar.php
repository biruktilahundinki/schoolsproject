<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has student role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_STUDENT);

// Set page title
$pageTitle = "Academic Calendar";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get current date information
$currentYear = date('Y');
$currentMonth = date('n');
$currentDay = date('j');

// Handle month navigation
$viewYear = isset($_GET['year']) ? (int)$_GET['year'] : $currentYear;
$viewMonth = isset($_GET['month']) ? (int)$_GET['month'] : $currentMonth;

// Validate month and year
if ($viewMonth < 1) {
    $viewMonth = 12;
    $viewYear--;
} elseif ($viewMonth > 12) {
    $viewMonth = 1;
    $viewYear++;
}

// Get events for the viewed month
$events = [];
try {
    $firstDayOfMonth = date('Y-m-01', strtotime("$viewYear-$viewMonth-01"));
    $lastDayOfMonth = date('Y-m-t', strtotime($firstDayOfMonth));
    
    $stmt = $pdo->prepare("
        SELECT e.*, u.first_name, u.last_name 
        FROM events e 
        JOIN users u ON e.created_by = u.id 
        WHERE e.event_date BETWEEN ? AND ? 
        ORDER BY e.event_date, e.event_time
    ");
    $stmt->execute([$firstDayOfMonth, $lastDayOfMonth]);
    $events = $stmt->fetchAll();
    
    // Group events by date for easier display
    $eventsByDate = [];
    foreach ($events as $event) {
        $eventDate = $event['event_date'];
        $eventsByDate[$eventDate][] = $event;
    }
    
} catch (PDOException $e) {
    error_log("Error fetching calendar events: " . $e->getMessage());
    $_SESSION['message'] = "Error loading calendar events. Please try again later.";
    $_SESSION['message_type'] = "danger";
}

// Get today's events
$todayEvents = [];
try {
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("
        SELECT e.*, u.first_name, u.last_name 
        FROM events e 
        JOIN users u ON e.created_by = u.id 
        WHERE e.event_date = ? 
        ORDER BY e.event_time
    ");
    $stmt->execute([$today]);
    $todayEvents = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching today's events: " . $e->getMessage());
}

// Get upcoming events (next 7 days)
$upcomingEvents = [];
try {
    $nextWeek = date('Y-m-d', strtotime('+7 days'));
    $stmt = $pdo->prepare("
        SELECT e.*, u.first_name, u.last_name 
        FROM events e 
        JOIN users u ON e.created_by = u.id 
        WHERE e.event_date BETWEEN ? AND ? 
        AND e.event_date != ?
        ORDER BY e.event_date, e.event_time 
        LIMIT 10
    ");
    $stmt->execute([$today, $nextWeek, $today]);
    $upcomingEvents = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching upcoming events: " . $e->getMessage());
}

// Calculate calendar dates
$firstDay = date('N', strtotime("$viewYear-$viewMonth-01")); // 1 (Monday) through 7 (Sunday)
$daysInMonth = date('t', strtotime("$viewYear-$viewMonth-01"));
$weeksInMonth = ceil(($firstDay + $daysInMonth) / 7);

// Event type colors
$eventTypeColors = [
    'holiday' => 'danger',
    'exam' => 'warning',
    'meeting' => 'info',
    'activity' => 'success',
    'other' => 'secondary'
];

// Event type icons
$eventTypeIcons = [
    'holiday' => 'fas fa-calendar-day',
    'exam' => 'fas fa-file-alt',
    'meeting' => 'fas fa-users',
    'activity' => 'fas fa-running',
    'other' => 'fas fa-calendar'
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
    
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    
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
        
        .calendar-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .calendar-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 20px;
        }
        
        .calendar-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .calendar-title {
            margin: 0;
            font-weight: 600;
        }
        
        .nav-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-1px);
        }
        
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            background-color: #dee2e6;
        }
        
        .calendar-day-header {
            background-color: #f8f9fa;
            padding: 10px;
            text-align: center;
            font-weight: 600;
            color: var(--secondary-color);
        }
        
        .calendar-day {
            background-color: white;
            padding: 10px;
            min-height: 120px;
            position: relative;
            transition: all 0.3s;
        }
        
        .calendar-day:hover {
            background-color: #f8f9fa;
            transform: translateY(-1px);
            z-index: 1;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .day-number {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .today .day-number {
            background-color: var(--primary-color);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .other-month {
            background-color: #f8f9fa;
            color: #adb5bd;
        }
        
        .has-events {
            border-bottom: 3px solid var(--primary-color);
        }
        
        .event-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 3px;
        }
        
        .event-item {
            font-size: 0.75rem;
            margin-bottom: 2px;
            padding: 2px 5px;
            border-radius: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .event-list {
            max-height: 80px;
            overflow-y: auto;
            margin-top: 5px;
        }
        
        .event-list::-webkit-scrollbar {
            width: 4px;
        }
        
        .event-list::-webkit-scrollbar-thumb {
            background-color: #adb5bd;
            border-radius: 2px;
        }
        
        .events-sidebar {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            height: 100%;
        }
        
        .event-card {
            background: white;
            border-left: 4px solid var(--primary-color);
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }
        
        .event-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .event-type-badge {
            font-size: 0.7rem;
            padding: 0.3em 0.6em;
        }
        
        .event-date-badge {
            background-color: #e9ecef;
            color: var(--secondary-color);
            padding: 0.3em 0.6em;
            border-radius: 4px;
            font-size: 0.8rem;
        }
        
        .fc .fc-toolbar-title {
            font-size: 1.5rem;
            color: var(--primary-color);
        }
        
        .fc .fc-button {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .fc .fc-button:hover {
            background-color: #0b5ed7;
            border-color: #0b5ed7;
        }
        
        @media (max-width: 768px) {
            .calendar-day {
                min-height: 80px;
                padding: 5px;
            }
            
            .day-number {
                font-size: 1rem;
            }
            
            .event-item {
                font-size: 0.6rem;
                padding: 1px 3px;
            }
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
                <h2 class="h3 mb-4">Academic Calendar</h2>
            </div>
        </div>

        <div class="row">
            <!-- Main Calendar -->
            <div class="col-lg-8 mb-4">
                <div class="calendar-container">
                    <div class="calendar-header">
                        <div class="calendar-nav">
                            <a href="?month=<?php echo $viewMonth - 1; ?>&year=<?php echo $viewYear; ?>" class="nav-btn">
                                <i class="fas fa-chevron-left me-1"></i> Previous
                            </a>
                            <h3 class="calendar-title">
                                <?php echo date('F Y', strtotime("$viewYear-$viewMonth-01")); ?>
                            </h3>
                            <a href="?month=<?php echo $viewMonth + 1; ?>&year=<?php echo $viewYear; ?>" class="nav-btn">
                                Next <i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        </div>
                        
                        <div class="row text-center">
                            <div class="col">
                                <a href="?month=<?php echo $currentMonth; ?>&year=<?php echo $currentYear; ?>" class="btn btn-sm btn-light">
                                    <i class="fas fa-calendar-day me-1"></i> Today
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="calendar-grid">
                        <!-- Day headers -->
                        <div class="calendar-day-header">Mon</div>
                        <div class="calendar-day-header">Tue</div>
                        <div class="calendar-day-header">Wed</div>
                        <div class="calendar-day-header">Thu</div>
                        <div class="calendar-day-header">Fri</div>
                        <div class="calendar-day-header">Sat</div>
                        <div class="calendar-day-header">Sun</div>
                        
                        <!-- Empty days at the start -->
                        <?php for ($i = 1; $i < $firstDay; $i++): ?>
                            <div class="calendar-day other-month"></div>
                        <?php endfor; ?>
                        
                        <!-- Days of the month -->
                        <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                            <?php
                            $currentDate = date('Y-m-d', strtotime("$viewYear-$viewMonth-$day"));
                            $isToday = ($viewYear == $currentYear && $viewMonth == $currentMonth && $day == $currentDay);
                            $hasEvents = isset($eventsByDate[$currentDate]);
                            $dayClass = $isToday ? 'today' : '';
                            $dayClass .= $hasEvents ? ' has-events' : '';
                            ?>
                            <div class="calendar-day <?php echo $dayClass; ?>">
                                <div class="day-number"><?php echo $day; ?></div>
                                
                                <?php if ($hasEvents): ?>
                                    <div class="event-list">
                                        <?php foreach ($eventsByDate[$currentDate] as $event): ?>
                                            <?php
                                            $eventColor = $eventTypeColors[$event['event_type']] ?? 'secondary';
                                            $eventIcon = $eventTypeIcons[$event['event_type']] ?? 'fas fa-calendar';
                                            ?>
                                            <div class="event-item bg-<?php echo $eventColor; ?>-subtle text-<?php echo $eventColor; ?>">
                                                <i class="<?php echo $eventIcon; ?> me-1"></i>
                                                <?php echo htmlspecialchars($event['title']); ?>
                                                <?php if (!empty($event['event_time'])): ?>
                                                    <small>(<?php echo date('g:i a', strtotime($event['event_time'])); ?>)</small>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>
                        
                        <!-- Empty days at the end -->
                        <?php
                        $lastDay = date('N', strtotime("$viewYear-$viewMonth-$daysInMonth"));
                        $emptyDays = 7 - $lastDay;
                        if ($emptyDays > 0) {
                            for ($i = 0; $i < $emptyDays; $i++) {
                                echo '<div class="calendar-day other-month"></div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <!-- Events Sidebar -->
            <div class="col-lg-4">
                <div class="events-sidebar">
                    <!-- Today's Events -->
                    <h5 class="mb-3"><i class="fas fa-calendar-day me-2 text-primary"></i> Today's Events</h5>
                    
                    <?php if (!empty($todayEvents)): ?>
                        <?php foreach ($todayEvents as $event): ?>
                            <?php
                            $eventColor = $eventTypeColors[$event['event_type']] ?? 'secondary';
                            $eventIcon = $eventTypeIcons[$event['event_type']] ?? 'fas fa-calendar';
                            ?>
                            <div class="event-card" style="border-left-color: var(--<?php echo $eventColor; ?>-color)">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-<?php echo $eventColor; ?> event-type-badge">
                                        <i class="<?php echo $eventIcon; ?> me-1"></i>
                                        <?php echo ucfirst($event['event_type']); ?>
                                    </span>
                                    <?php if (!empty($event['event_time'])): ?>
                                        <span class="event-date-badge">
                                            <?php echo date('g:i a', strtotime($event['event_time'])); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($event['title']); ?></h6>
                                <?php if (!empty($event['description'])): ?>
                                    <p class="small text-muted mb-1"><?php echo htmlspecialchars(substr($event['description'], 0, 100)); ?>...</p>
                                <?php endif; ?>
                                <small class="text-muted">
                                    Added by: <?php echo htmlspecialchars($event['first_name'] . ' ' . $event['last_name']); ?>
                                </small>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            No events scheduled for today.
                        </div>
                    <?php endif; ?>
                    
                    <!-- Upcoming Events -->
                    <h5 class="mb-3 mt-4"><i class="fas fa-calendar-alt me-2 text-primary"></i> Upcoming Events</h5>
                    
                    <?php if (!empty($upcomingEvents)): ?>
                        <?php foreach ($upcomingEvents as $event): ?>
                            <?php
                            $eventColor = $eventTypeColors[$event['event_type']] ?? 'secondary';
                            $eventIcon = $eventTypeIcons[$event['event_type']] ?? 'fas fa-calendar';
                            $eventDate = date('M j', strtotime($event['event_date']));
                            ?>
                            <div class="event-card" style="border-left-color: var(--<?php echo $eventColor; ?>-color)">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-<?php echo $eventColor; ?> event-type-badge">
                                        <i class="<?php echo $eventIcon; ?> me-1"></i>
                                        <?php echo ucfirst($event['event_type']); ?>
                                    </span>
                                    <span class="event-date-badge">
                                        <?php echo $eventDate; ?>
                                        <?php if (!empty($event['event_time'])): ?>
                                            <?php echo date('g:i a', strtotime($event['event_time'])); ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($event['title']); ?></h6>
                                <?php if (!empty($event['description'])): ?>
                                    <p class="small text-muted mb-1"><?php echo htmlspecialchars(substr($event['description'], 0, 80)); ?>...</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            No upcoming events in the next 7 days.
                        </div>
                    <?php endif; ?>
                    
                    <!-- Event Legend -->
                    <h5 class="mb-3 mt-4"><i class="fas fa-key me-2 text-primary"></i> Event Types</h5>
                    <div class="row">
                        <?php foreach ($eventTypeColors as $type => $color): ?>
                            <div class="col-6 mb-2">
                                <span class="badge bg-<?php echo $color; ?> me-1">•</span>
                                <small><?php echo ucfirst($type); ?></small>
                            </div>
                        <?php endforeach; ?>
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
            // Add click event to calendar days
            document.querySelectorAll('.calendar-day:not(.other-month)').forEach(function(day) {
                day.addEventListener('click', function() {
                    const dayNumber = this.querySelector('.day-number').textContent;
                    const month = <?php echo $viewMonth; ?>;
                    const year = <?php echo $viewYear; ?>;
                    const date = new Date(year, month - 1, dayNumber);
                    
                    // You could implement a modal showing events for this specific day
                    console.log('Clicked on:', date.toDateString());
                    
                    // Show alert if there are events
                    if (this.classList.contains('has-events')) {
                        const eventCount = this.querySelectorAll('.event-item').length;
                        alert(`There are ${eventCount} events on ${date.toDateString()}`);
                    }
                });
            });
            
            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                const currentMonth = <?php echo $viewMonth; ?>;
                const currentYear = <?php echo $viewYear; ?>;
                
                if (e.key === 'ArrowLeft') {
                    // Previous month
                    window.location.href = `?month=${currentMonth - 1}&year=${currentYear}`;
                } else if (e.key === 'ArrowRight') {
                    // Next month
                    window.location.href = `?month=${currentMonth + 1}&year=${currentYear}`;
                } else if (e.key === 't' || e.key === 'T') {
                    // Today
                    window.location.href = `?month=<?php echo $currentMonth; ?>&year=<?php echo $currentYear; ?>`;
                }
            });
        });
    </script>
</body>
</html>