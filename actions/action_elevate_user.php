<?php

/**
 * Promotes a user to administrator.
 * 
 * This action is restricted to administrators and grants
 * the selected user full administrative privileges. 
 */
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');

$session = new Session();

if (!$session->logged_in() || !$session->is_admin()) {
    $session->add_message('error', 'You are not authorized to perform this action.');
    header('Location: ../pages/index.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/usermanager.class.php');

$db = getDatabaseConnection();

$userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;

if ($userId <= 0) {
    $session->add_message('error', 'Invalid user ID.');
    header('Location: ../pages/admin_users.php');
    exit();
}

$result = UserManager::elevateToAdmin($db, $userId);

if ($result['success']) {
    $session->add_message('success', $result['message']);
} else {
    $session->add_message('error', $result['message']);
}

header('Location: ../pages/admin_users.php');
exit();
?>