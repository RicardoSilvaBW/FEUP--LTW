<?php
declare(strict_types = 1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in()) {
    header('Location: auth.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/trainer.class.php');



$db = getDatabaseConnection();
$user = User::getUserById($db, $session->getId());

if (!($user instanceof Trainer)) {
    $session->add_message('error', 'Access denied. Trainers only.');
    header('Location: index.php');
    exit();
}

$equipment = $db->query('
    SELECT
        id, name, type, quantity, available, status
    FROM equipment
    ORDER BY type, name
')->fetchAll();

$mySessions = $user->getSchedule($db);
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/schedule.tpl.php');
require_once(__DIR__ . '/../templates/equipment.tpl.php');

drawHeader($session);
?>

<link rel="stylesheet" href="../css/classes.css">
<link rel="stylesheet" href="../css/m_dashboard.css">

<main class="member-dashboard">
    
    <?php 
    drawWeeklySchedule(
        $mySessions, 
        $days, 
        'My Teaching Schedule',
        'Classes you are assigned to teach',
        'No classes assigned yet'
    ); 
    ?>    
    <?php drawTrainerUpcomingSessions($mySessions); ?>

    <?php drawEquipmentAvailability($equipment); ?>
    
    <section class="dashboard-section">
        <header class="section-header">
            <h2><i class="fa-solid fa-info-circle"></i> Quick Actions</h2>
        </header>
        <div class="quick-actions">
            <p>Click "View Roster" on any class above to see enrolled members.</p>
        </div>
    </section>

</main>

<?php drawFooter(); ?>