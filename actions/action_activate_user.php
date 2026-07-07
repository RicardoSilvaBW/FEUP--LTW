<?php

/**
 * Activates a user account.
 * 
 * This action can only be performed by admins.
 * After validating a request, the selected user is
 * marked as actvie and can access the platform normally.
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

if (UserManager::activateUser($db, $userId)) {
    $session->add_message('success', 'User activated successfully');
} else {
    $session->add_message('error', 'Failed to activate user');
}

header('Location: ../pages/admin_users.php');
exit();
?>