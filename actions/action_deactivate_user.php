<?php

/**
 * Deactivates a user account.
 * 
 * Can only be performed by admins.
 * Deactivated users are prevented from accessing the platform
 * until their accounts is reactivated.
 */
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in() || !$session->is_admin()) {
    $session->add_message('error', 'Access denied');
    header('Location: ../pages/index.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/usermanager.class.php');

$db = getDatabaseConnection();
$userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;

if ($userId <= 0) {
    $session->add_message('error', 'Invalid user ID');
    header('Location: ../pages/admin_users.php');
    exit();
}

if (UserManager::deactivateUser($db, $userId, $session->getId())) {
    $session->add_message('success', 'User deactivated successfully');
} else {
    $session->add_message('error', 'Failed to deactivate user');
}

header('Location: ../pages/admin_users.php');
exit();
?>