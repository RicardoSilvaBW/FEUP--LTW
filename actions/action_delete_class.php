<?php

/**
 * Deletes a class from the system.
 * 
 * This action is restricted to admins and removes
 * the selected class from the class catalogue.
 */

declare(strict_types = 1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in() || !$session->is_admin()) {
    $session->add_message('error', 'Access denied. Admins only.');
    header('Location: ../pages/index.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/admin.class.php');

$db = getDatabaseConnection();
$admin = User::getUserById($db, $session->getId());

$classId = isset($_POST['class_id']) ? (int)$_POST['class_id'] : 0;

if ($classId <= 0) {
    $session->add_message('error', 'Invalid class.');
    header('Location: ../pages/admin_schedule.php');
    exit();
}

if ($admin->deleteClass($db, $classId)) {
    $session->add_message('success', 'Class deleted successfully.');
} else {
    $session->add_message('error', 'Failed to delete class.');
}

header('Location: ../pages/admin_schedule.php');
exit();
?>
