<?php

/**
 * Enrolls a member in a class session.
 * 
 * Members may enroll directly or be placed on a waitlist
 * if the selected class has reached maximum capacity.
 */
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in()) {
    $session->add_message('error', 'Please login to enroll');
    header('Location: ../pages/auth.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/member.class.php');

$db = getDatabaseConnection();

$user = User::getUserById($db, $session->getId());

// only members can enroll, trainers and admins shouldnt be doing this
if (!($user instanceof Member)) {
    $session->add_message('error', 'You are not a member');
    header('Location: ../pages/classes.php');
    exit();
}

$sessionId = isset($_POST['session_id']) ? (int)$_POST['session_id'] : 0;

if ($sessionId <= 0) {
    $session->add_message('error', 'Invalid session ID');
    header('Location: ../pages/classes.php');
    exit();
}

$result = $user->enroll($db, $sessionId);

if ($result === 'enrolled') {
    $session->add_message('success', 'Enrolled successfully');
} else if ($result === 'waitlisted') {
    $session->add_message('success', 'Class is full - you have been added to the waitlist.');
} else {
    $session->add_message('error', 'Failed to enroll. You may already be enrolled or on the waitlist.');
}

// go back to wherever the user came from
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../pages/classes.php'));
?>
