<?php
session_start();
require_once '../config/db.php';
require_once '../config/constants.php';
require_once '../config/security.php';

// Check if user is logged in and has teacher role
redirectIfNotLoggedIn();
redirectIfNotPermitted(ROLE_TEACHER);

// Set page title
$pageTitle = "Academic Calendar";

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get teacher details
$teacherDetails = [];
$events = [];
$filterMonth = date('n');
$filterYear = date('Y');
$filterType = 'all';

try {
    // Get teacher details
    $stmt = $pdo->prepare("
        SELECT t.*, u.first_name, u.last_name 
        FROM teachers t 
        JOIN users u ON t.user_id = u.id 
        WHERE t.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $teacherDetails = $stmt->fetch();

    // Handle filter parameters
    if (isset($_GET['month'])) {
        $filterMonth = intval($_GET['month']);
    }
    
    if (isset($_GET['year'])) {
        $filterYear = intval($_GET['year']);
    }
    
    if (isset($_GET['type'])) {
        $filterType = $_GET['type'];
    }

    // Build query for events
    $query = "
        SELECT e.*, u.first_name, u.last_name 
        FROM events e 
        JOIN users u ON e.created_by = u.id 
        WHERE YEAR(e.event_date) = :year 
        AND MONTH(e.event_date) = :month
    ";
    
    $params = [
        'year' => $filterYear,
        'month' => $filterMonth
    ];
    
    if ($filterType !== 'all') {
        $query .= " AND e.event_type = :type";
        $params['type'] = $filterType;
    }
    
    $query .= " ORDER BY e.event_date, e.event_time";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $events = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Error fetching calendar data: " . $e->getMessage());
    $_SESSION['message'] = "Error loading calendar. Please try again later.";
    $_SESSION['message_type'] = "danger";
}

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

// Month names
$monthNames = [
    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
];

// Generate year options (current year -1 to +2)
$currentYear = date('Y');
$yearOptions = [];
for ($i = $currentYear - 1; $i <= $currentYear + 2; $i++) {
    $yearOptions[] = $i;
}

// Get events for calendar view
$calendarEvents = [];
foreach ($events as $event) {
    $day = date('j', strtotime($event['event_date']));
    $calendarEvents[$day][] = $event;
}

// Get number of days in selected month
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $filterMonth, $filterYear);

// Get first day of the month (0 = Sunday, 1 = Monday, etc.)
$firstDay = date('w', strtotime("$filterYear-$filterMonth-01"));

// Calculate days from previous month to show
$prevMonthDays = $firstDay;

// Calculate days from next month to show
$totalCells = ceil(($daysInMonth + $firstDay) / 7) * 7;
$nextMonthDays = $totalCells - ($daysInMonth + $firstDay);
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
            border-bottom: 2px solid #dee2e6;
        }
        
        .calendar-day {
            background-color: white;
            min-height: 120px;
            padding: 8px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .calendar-day:hover {
            background-color: #f8f9fa;
            transform: scale(1.02);
            z-index: 1;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .calendar-day.other-month {
            background-color: #f8f9fa;
            color: #adb5bd;
        }
        
        .day-number {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 1.1rem;
        }
        
        .calendar-event {
            font-size: 0.75rem;
            padding: 2px 4px;
            margin-bottom: 2px;
            border-radius: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: pointer;
        }
        
        .event-modal .event-type-badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }
        
        .filter-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .event-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 4px;
        }
        
        .event-list {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .event-item {
            padding: 12px 15px;
            border-left: 3px solid var(--primary-color);
            margin-bottom: 10px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }
        
        .event-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .today {
            background-color: #e8f4ff;
            border: 2px solid var(--primary-color);
        }
        
        .has-events {
            background-color: #f0f9ff;
        }
        
        @media (max-width: 768px) {
            .calendar-day {
                min-height: 80px;
                padding: 4px;
            }
            
            .day-number {
                font-size: 0.9rem;
            }
            
            .calendar-event {
                font-size: 0.65rem;
                padding: 1px 2px;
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

        <!-- Filter Section -->
        <div class="filter-card">
            <h5 class="mb-3"><i class="fas fa-filter me-2"></i>Filter Events</h5>
            <form method="GET" action="manage_calendar.php" class="row g-3">
                <div class="col-md-3">
                    <label for="month" class="form-label">Month</label>
                    <select class="form-select" id="month" name="month">
                        <?php foreach ($monthNames as $num => $name): ?>
                            <option value="<?php echo $num; ?>" <?php echo $filterMonth == $num ? 'selected' : ''; ?>>
                                <?php echo $name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="year" class="form-label">Year</label>
                    <select class="form-select" id="year" name="year">
                        <?php foreach ($yearOptions as $year): ?>
                            <option value="<?php echo $year; ?>" <?php echo $filterYear == $year ? 'selected' : ''; ?>>
                                <?php echo $year; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="type" class="form-label">Event Type</label>
                    <select class="form-select" id="type" name="type">
                        <option value="all" <?php echo $filterType == 'all' ? 'selected' : ''; ?>>All Events</option>
                        <option value="holiday" <?php echo $filterType == 'holiday' ? 'selected' : ''; ?>>Holidays</option>
                        <option value="exam" <?php echo $filterType == 'exam' ? 'selected' : ''; ?>>Exams</option>
                        <option value="meeting" <?php echo $filterType == 'meeting' ? 'selected' : ''; ?>>Meetings</option>
                        <option value="activity" <?php echo $filterType == 'activity' ? 'selected' : ''; ?>>Activities</option>
                        <option value="other" <?php echo $filterType == 'other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Apply Filters
                    </button>
                </div>
            </form>
        </div>

        <div class="row">
            <!-- Calendar View -->
            <div class="col-lg-8 mb-4">
                <div class="calendar-container">
                    <div class="calendar-header">
                        <h4 class="mb-0">
                            <i class="fas fa-calendar-alt me-2"></i>
                            <?php echo $monthNames[$filterMonth] . ' ' . $filterYear; ?>
                        </h4>
                        <p class="mb-0">Academic Calendar Overview</p>
                    </div>

                    <div class="calendar-grid">
                        <!-- Day headers -->
                        <div class="calendar-day-header">Sun</div>
                        <div class="calendar-day-header">Mon</div>
                        <div class="calendar-day-header">Tue</div>
                        <div class="calendar-day-header">Wed</div>
                        <div class="calendar-day-header">Thu</div>
                        <div class="calendar-day-header">Fri</div>
                        <div class="calendar-day-header">Sat</div>

                        <!-- Previous month days -->
                        <?php
                        $prevMonth = $filterMonth - 1;
                        $prevYear = $filterYear;
                        if ($prevMonth < 1) {
                            $prevMonth = 12;
                            $prevYear--;
                        }
                        $prevMonthDaysCount = cal_days_in_month(CAL_GREGORIAN, $prevMonth, $prevYear);
                        
                        for ($i = $prevMonthDaysCount - $prevMonthDays + 1; $i <= $prevMonthDaysCount; $i++): ?>
                            <div class="calendar-day other-month">
                                <div class="day-number"><?php echo $i; ?></div>
                            </div>
                        <?php endfor; ?>

                        <!-- Current month days -->
                        <?php for ($day = 1; $day <= $daysInMonth; $day++): 
                            $isToday = ($day == date('j') && $filterMonth == date('n') && $filterYear == date('Y'));
                            $hasEvents = isset($calendarEvents[$day]);
                            $dayClass = $isToday ? 'today' : ($hasEvents ? 'has-events' : '');
                        ?>
                            <div class="calendar-day <?php echo $dayClass; ?>" 
                                 data-bs-toggle="modal" data-bs-target="#dayEventsModal" 
                                 data-day="<?php echo $day; ?>">
                                <div class="day-number"><?php echo $day; ?></div>
                                <?php if (isset($calendarEvents[$day])): ?>
                                    <?php foreach (array_slice($calendarEvents[$day], 0, 3) as $event): 
                                        $eventColor = $eventTypeColors[$event['event_type']] ?? 'secondary';
                                    ?>
                                        <div class="calendar-event bg-<?php echo $eventColor; ?> text-white" 
                                             data-bs-toggle="tooltip" 
                                             title="<?php echo htmlspecialchars($event['title']); ?>">
                                            <i class="<?php echo $eventTypeIcons[$event['event_type']] ?? 'fas fa-calendar'; ?> me-1"></i>
                                            <?php echo htmlspecialchars(substr($event['title'], 0, 15)); ?>
                                            <?php if (strlen($event['title']) > 15): ?>...<?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if (count($calendarEvents[$day]) > 3): ?>
                                        <div class="calendar-event bg-secondary text-white">
                                            +<?php echo count($calendarEvents[$day]) - 3; ?> more
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>

                        <!-- Next month days -->
                        <?php for ($i = 1; $i <= $nextMonthDays; $i++): ?>
                            <div class="calendar-day other-month">
                                <div class="day-number"><?php echo $i; ?></div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <!-- Upcoming Events List -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list me-2"></i>Upcoming Events
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="event-list">
                            <?php if (!empty($events)): ?>
                                <?php foreach ($events as $event): 
                                    $eventColor = $eventTypeColors[$event['event_type']] ?? 'secondary';
                                    $eventIcon = $eventTypeIcons[$event['event_type']] ?? 'fas fa-calendar';
                                ?>
                                    <div class="event-item" style="border-left-color: var(--<?php echo $eventColor; ?>-color)">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <span class="badge bg-<?php echo $eventColor; ?>">
                                                <i class="<?php echo $eventIcon; ?> me-1"></i>
                                                <?php echo ucfirst($event['event_type']); ?>
                                            </span>
                                            <small class="text-muted">
                                                <?php echo date('M j', strtotime($event['event_date'])); ?>
                                                <?php if (!empty($event['event_time'])): ?>
                                                    <?php echo date('g:i a', strtotime($event['event_time'])); ?>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($event['title']); ?></h6>
                                        <?php if (!empty($event['description'])): ?>
                                            <p class="small text-muted mb-0">
                                                <?php echo htmlspecialchars(substr($event['description'], 0, 100)); ?>
                                                <?php if (strlen($event['description']) > 100): ?>...<?php endif; ?>
                                            </p>
                                        <?php endif; ?>
                                        <small class="text-muted">
                                            Added by: <?php echo htmlspecialchars($event['first_name'] . ' ' . $event['last_name']); ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No events found for the selected filters</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Event Type Legend -->
                <div class="card mt-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-key me-2"></i>Event Type Legend</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($eventTypeColors as $type => $color): ?>
                                <span class="badge bg-<?php echo $color; ?>">
                                    <i class="<?php echo $eventTypeIcons[$type]; ?> me-1"></i>
                                    <?php echo ucfirst($type); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Day Events Modal -->
    <div class="modal fade" id="dayEventsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="dayEventsModalLabel">Events for <span id="modalDayTitle"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="dayEventsContent">
                        <!-- Events will be loaded here via JavaScript -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Day Events Modal
            const dayEventsModal = document.getElementById('dayEventsModal');
            dayEventsModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const day = button.getAttribute('data-day');
                const month = <?php echo $filterMonth; ?>;
                const year = <?php echo $filterYear; ?>;
                
                // Set modal title
                document.getElementById('modalDayTitle').textContent = 
                    '<?php echo $monthNames[$filterMonth]; ?> ' + day + ', ' + year;
                
                // Load events for this day
                const events = <?php echo json_encode($calendarEvents); ?>;
                const dayEvents = events[day] || [];
                
                const eventsContent = document.getElementById('dayEventsContent');
                
                if (dayEvents.length > 0) {
                    let html = '';
                    dayEvents.forEach(event => {
                        const eventDate = new Date(event.event_date);
                        const eventColor = '<?php echo $eventTypeColors[$event['event_type']] ?? 'secondary'; ?>';
                        const eventIcon = '<?php echo $eventTypeIcons[$event['event_type']] ?? 'fas fa-calendar'; ?>';
                        
                        html += `
                            <div class="card mb-3">
                                <div class="card-header bg-${eventColor} text-white d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="${eventIcon} me-2"></i>
                                        ${event.event_type.charAt(0).toUpperCase() + event.event_type.slice(1)}
                                    </span>
                                    <span>
                                        ${event.event_time ? new Date('1970-01-01T' + event.event_time).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : 'All Day'}
                                    </span>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title">${event.title}</h5>
                                    ${event.description ? `<p class="card-text">${event.description}</p>` : ''}
                                    <small class="text-muted">
                                        Added by: ${event.first_name} ${event.last_name} on 
                                        ${new Date(event.created_at).toLocaleDateString()}
                                    </small>
                                </div>
                            </div>
                        `;
                    });
                    
                    eventsContent.innerHTML = html;
                } else {
                    eventsContent.innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No events scheduled for this day</p>
                        </div>
                    `;
                }
            });
            
            // Highlight today's date
            const today = new Date();
            if (today.getMonth() + 1 === <?php echo $filterMonth; ?> && today.getFullYear() === <?php echo $filterYear; ?>) {
                const todayElement = document.querySelector(`.calendar-day.today`);
                if (todayElement) {
                    todayElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    </script>
</body>
</html>