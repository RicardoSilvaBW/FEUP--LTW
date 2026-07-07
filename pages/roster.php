<?php
declare(strict_types = 1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in() || $session->get_role() !== 'trainer') {
    $session->add_message('error', 'Access denied. Trainers only.');
    header('Location: index.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/class_session.class.php');
require_once(__DIR__ . '/../database/roster.class.php');

$db = getDatabaseConnection();
$sessionId = isset($_GET['session_id']) ? (int)$_GET['session_id'] : 0;

if ($sessionId <= 0) {
    $session->add_message('error', 'Invalid session.');
    header('Location: trainer_dashboard.php');
    exit();
}

$sessionDetails = Roster::getSessionTrainer($db, $sessionId, $session->getId());

if (!$sessionDetails) {
    $session->add_message('error', 'Session not found or access denied.');
    header('Location: trainer_dashboard.php');
    exit();
}

$enrolledMembers = Roster::getEnrolledMembers($db, $sessionId);
$enrolledCount = count($enrolledMembers);

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/roster.tpl.php');

drawHeader($session);
?>

<link rel="stylesheet" href="../css/roster.css">

<main class="roster-page">
    <?php drawSessionInfo($sessionDetails, $enrolledCount); ?>
    <?php drawMemberRoster($enrolledMembers); ?>
</main>

<?php drawFooter(); ?>