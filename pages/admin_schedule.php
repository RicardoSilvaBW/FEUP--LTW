<?php
declare(strict_types = 1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in() || !$session->is_admin()) {
    $session->add_message('error', 'Access denied. Admins only.');
    header('Location: index.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/class_session.class.php');
require_once(__DIR__ . '/../database/gymclass.class.php');

$db = getDatabaseConnection();

$allSessions = ClassSession::getSession($db);
$classTypes = GymClass::getClasses($db);

$totalSessions = count($allSessions);
$totalEnrollments = $db->query('SELECT COUNT(*) FROM class_enrollments WHERE status = "enrolled"')->fetchColumn();

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

require_once(__DIR__ . '/../templates/common.tpl.php');
drawHeader($session);
?>

<link rel="stylesheet" href="../css/admin_schedule.css">
<link rel="stylesheet" href="../css/classes.css">

<main class="admin-schedule">
    
    <section class="page-header">
        <div class="header-content">
            <a href="admin_dash.php" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1><i class="fa-solid fa-calendar-days"></i> Manage Schedule</h1>
            <p>Manage weekly class sessions and trainer assignments</p>
        </div>
        <div class="header-actions">
            <a href="admin_classes_form.php" class="btn-secondary">
                <i class="fa-solid fa-plus"></i> New Class Type
            </a>
            <a href="admin_session_form.php" class="btn-primary">
                <i class="fa-solid fa-plus"></i> Add Session
            </a>
        </div>
    </section>

    <section class="schedule-stats">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-calendar"></i>
            </div>
            <div class="stat-info">
                <h3><?= $totalSessions ?></h3>
                <p>Weekly Sessions</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="stat-info">
                <h3><?= $totalEnrollments ?></h3>
                <p>Active Enrollments</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-dumbbell"></i>
            </div>
            <div class="stat-info">
                <h3><?= count($classTypes) ?></h3>
                <p>Class Types</p>
            </div>
        </div>
    </section>

    <section class="schedule-grid-section">
        <h2>Weekly Schedule</h2>
        
        <div class="schedule-grid">
            <?php foreach ($days as $day): ?>
                <div class="day-column">
                    <h3 class="day-header"><?= $day ?></h3>
                    
                    <?php
                    $daySessions = array_filter($allSessions, fn($s) => $s['day_of_week'] === $day);
                    usort($daySessions, fn($a, $b) => strcmp($a['start_time'], $b['start_time']));
                    ?>
                    
                    <?php if (empty($daySessions)): ?>
                        <p class="no-sessions">No sessions</p>
                    <?php else: ?>
                        <?php foreach ($daySessions as $sess): ?>
                            <article class="session-card" style="border-left: 4px solid <?= htmlspecialchars($sess['color_code']) ?>">
                                <div class="session-header">
                                    <span class="session-time">
                                        <?= date('g:i A', strtotime($sess['start_time'])) ?>
                                    </span>
                                    <span class="class-badge" style="background-color: <?= htmlspecialchars($sess['color_code']) ?>">
                                        <?= htmlspecialchars($sess['abbreviation']) ?>
                                    </span>
                                </div>
                                
                                <h4><?= htmlspecialchars($sess['class_name']) ?></h4>
                                
                                <p class="trainer-name">
                                    <i class="fa-solid fa-user"></i>
                                    <?= htmlspecialchars($sess['trainer_name']) ?>
                                </p>
                                
                                <p class="session-duration">
                                    <i class="fa-solid fa-clock"></i>
                                    <?= (strtotime($sess['end_time']) - strtotime($sess['start_time'])) / 60 ?> min
                                </p>

                                <p class="session-capacity">
                                    <i class="fa-solid fa-users"></i>
                                    <?= $sess['enrolled_count'] ?> / <?= $sess['max_capacity'] ?>
                                </p>
                                
                                <div class="session-actions">
                                    <a href="admin_session_form.php?id=<?= $sess['id'] ?>" 
                                       class="btn-icon-small" 
                                       title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    
                                    <form action="../actions/action_delete_session.php" method="POST" 
                                          class="inline-form"
                                          onsubmit="return confirm('Delete this session? Enrolled members will lose their spot.')">
                                        <input type="hidden" name="session_id" value="<?= $sess['id'] ?>">
                                        <button type="submit" class="btn-icon-small btn-danger" title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="legend-section">
        <h3>Class Types</h3>
        <div class="legend-grid">
            <?php foreach ($classTypes as $type): ?>
                <div class="legend-item">
                    <span class="class-badge" style="background-color: <?= htmlspecialchars($type['color_code']) ?>">
                        <?= htmlspecialchars($type['abbreviation']) ?>
                    </span>
                    <span><?= htmlspecialchars($type['name']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

</main>

<?php drawFooter(); ?>