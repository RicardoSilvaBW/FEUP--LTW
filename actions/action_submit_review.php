<?php

/**
 * Submits a class review.
 *
 * Members may review classes they have attended by
 * providing a rating and optional written feedback.
 */

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in()) {
    $session->add_message('error', 'Please login to leave a review.');
    header('Location: ../pages/auth.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/member.class.php');

$db = getDatabaseConnection();
$user = User::getUserById($db, $session->getId());

if (!($user instanceof Member)) {
    $session->add_message('error', 'Only members can leave reviews.');
    header('Location: ../pages/index.php');
    exit();
}

$classId = isset($_POST['class_id']) ? (int)$_POST['class_id'] : 0;
$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$comment = trim($_POST['comment'] ?? '');

if ($classId <= 0 || $rating < 1 || $rating > 5) {
    $session->add_message('error', 'Please select a valid rating.');
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../pages/classes.php'));
    exit();
}

if ($user->submitReview($db, $classId, $rating, $comment)) {
    $session->add_message('success', 'Thanks for your review!');
} else {
    $session->add_message('error', 'Could not submit review. You may have already reviewed this class.');
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../pages/classes.php'));
?>
