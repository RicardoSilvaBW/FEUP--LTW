<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in() || !$session->is_admin()) {
    $session->add_message('error', 'Access denied');
    header('Location: /auth.php');
    exit;
}

require_once(__DIR__ . '/../database/connection.db.php');

$db = getDatabaseConnection();

$stats = [
    'total_members' => $db->query('SELECT COUNT(*) FROM users WHERE role = "member" and is_active = 1')->fetchColumn(),
    'total_trainers' => $db->query('SELECT COUNT(*) FROM users WHERE role = "trainer" and is_active = 1')->fetchColumn(),
    'total_classes' => $db->query('SELECT COUNT(*) FROM classes')->fetchColumn(),
    'total_sessions' => $db->query('SELECT COUNT(*) FROM class_sessions')->fetchColumn(),
    'total_enrollments' => $db->query('SELECT COUNT(*) FROM class_enrollments WHERE status = "enrolled"')->fetchColumn(),
    'total_equipment' => $db->query('SELECT SUM(quantity) FROM equipment')->fetchColumn(),
];

$recent_enrollments = $db->query('
    SELECT
        u.full_name as member_name,
        c.name as class_name,
        ce.enrolled_at
    FROM class_enrollments ce
    JOIN users u ON ce.member_id = u.id
    JOIN class_sessions cs ON ce.session_id = cs.id
    JOIN classes c ON cs.class_id = c.id
    ORDER BY ce.enrolled_at DESC
    LIMIT 5
')->fetchAll();

require_once(__DIR__ . '/../templates/common.tpl.php');
drawHeader($session);
?>


<link rel="stylesheet" href="../css/admin_dash.css">

<main class="admin-dashboard">
    <section class="dashboard-header">
        <h1><i class="fa-solid fa-shield"></i>Admin Dashboard</h1>
        <p> Manage Fitness Hub's system</p>
    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['total_members'] ?></h3>
                <p>Active Members</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['total_trainers'] ?></h3>
                <p>Active Trainers</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-dumbbell"></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['total_classes'] ?></h3>
                <p>Classes</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['total_sessions'] ?></h3>
                <p>Sessions</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-clipboard-check"></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['total_enrollments'] ?></h3>
                <p>Enrollments</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-toolbox"></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['total_equipment'] ?></h3>
                <p>Equipment</p>
            </div>
        </div>
    </section>

    <section class="quick-actions">
        <h2>Management</h2>
        <div class="action-grid">
            <a href="admin_users.php" class="action-card">
                <i class="fa-solid fa-user-gear"></i>
                <h3>Manage Users</h3>
                <p>Create, edit, and deactivate users</p>
            </a>
            <a href="admin_schedule.php" class="action-card">
                <i class="fa-solid fa-calendar"></i>
                <h3>Manage Schedule</h3>
                <p>Create, edit, and delete schedule entries</p>
            </a>
            <a href="admin_equipment.php" class="action-card">
                <i class="fa-solid fa-toolbox"></i>
                <h3>Manage Equipment</h3>
                <p>Track and update equipment status</p>
            </a>
        </div>
    </section>

    <section class="recent-activity">
        <h2><i class="fa-solid fa-clock-rotate-left"></i> Recent Enrollments</h2>
        <?php if (empty($recent_enrollments)): ?>
            <p class="muted">No recent enrollments.</p>
        <?php else: ?>
            <div class="activity-list">
                <?php foreach ($recent_enrollments as $enrollment): ?>
                    <div class="activity-item">
                        <i class="fa-solid fa-user-plus"></i>
                        <div class="activity-details">
                            <strong><?= htmlspecialchars($enrollment['member_name']) ?></strong>
                            <strong><?= htmlspecialchars($enrollment['class_name']) ?></strong>
                        </div>
                        <span class="activity-time"><?= date('M j, g:i A', strtotime($enrollment['enrolled_at'])) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php drawFooter(); ?>
