<?php

/**
 * Cancel a member's enrollment in a class.
 * 
 * Only authenticated members may perform this action.
 * The enrollment status is updated from 'enrolled' to
 * 'cancelled' an the user is redirected back to the
 * previous page.
 */
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in()) {
    $session->add_message('error', 'You must be logged in to cancel a prediction.');
    header('Location: ../pages/auth.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/member.class.php');

$db = getDatabaseConnection();
$user = User::getUserById($db, $session->getId());

if (!($user instanceof Member)) {
    $session->add_message('error', 'You must be a member to cancel a prediction.');
    header('Location: ../pages/index.php');
    exit();
}

$sessionId = isset($_POST['session_id']) ? (int)$_POST['session_id'] : 0;

if ($sessionId <= 0) {
    $session->add_message('error', 'Invalid session ID.');
    header('Location: ../pages/my_classes.php');
    exit();
}

if ($user->cancelEnroll($db, $sessionId)) {
    $session->add_message('success', 'enrollment cancelled successfully.');
} else {
    $session->add_message('error', 'Failed to cancel enrollment.');
}

header('Location: ' . $_SERVER['HTTP_REFERER'] ?? '../pages/my_classes.php');
?>