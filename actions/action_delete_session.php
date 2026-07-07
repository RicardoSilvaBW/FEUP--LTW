<?php
/*
Delete a scheduled class session.

This action is restricted to administrators and removes
the selected session from the weekly schedule.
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

$db = getDatabaseConnection();

$sessionId = isset($_POST['session_id']) ? (int)$_POST['session_id'] : 0;

if ($sessionId <= 0) {
    $session->add_message('error', 'Invalid session ID.');
    header('Location: ../pages/admin_schedule.php');
    exit();
}

try {
    $stmt = $db->prepare('DELETE FROM class_sessions WHERE id = ?');
    $stmt->execute([$sessionId]);
    
    if ($stmt->rowCount() > 0) {
        $session->add_message('success', 'Session deleted successfully.');
    } else {
        $session->add_message('error', 'Session not found.');
    }
    
    header('Location: ../pages/admin_schedule.php');
    exit();
    
} catch (PDOException $e) {
    $session->add_message('error', 'Failed to delete session. Database error.');
    header('Location: ../pages/admin_schedule.php');
    exit();
}
?>