<?php

/**
 * Creates or updates a class session.
 *
 * This action is restricted to administrators and manages
 * trainer assignments, schedules and room allocation.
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
$isEdit = $sessionId > 0;

$classId = isset($_POST['class_id']) ? (int)$_POST['class_id'] : 0;
$trainerId = isset($_POST['trainer_id']) ? (int)$_POST['trainer_id'] : 0;
$dayOfWeek = $_POST['day_of_week'] ?? '';
$startTime = $_POST['start_time'] ?? '';
$endTime = $_POST['end_time'] ?? '';
$room = trim($_POST['room'] ?? '');

$maxCapacity = isset($_POST['max_capacity']) && $_POST['max_capacity'] !== '' ? (int)$_POST['max_capacity'] : null;

$redirectUrl = $isEdit 
    ? '../pages/admin_session_form.php?id=' . $sessionId 
    : '../pages/admin_session_form.php';
    
if ($classId <= 0 || $trainerId <= 0 || empty($dayOfWeek) || empty($startTime) || empty($endTime)) {
    $session->add_message('error', 'All required fields must be filled.');
    header('Location: ' . $redirectUrl);
    exit();
}

$validDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
if (!in_array($dayOfWeek, $validDays)) {
    $session->add_message('error', 'Invalid day of week.');
    header('Location: ' . $redirectUrl);
    exit();
}

if (strtotime($endTime) <= strtotime($startTime)) {
    $session->add_message('error', 'End time must be after start time.');
    header('Location: ' . $redirectUrl);
    exit();
}

$stmt = $db->prepare('SELECT id FROM users WHERE id = ? AND role = "trainer"');
$stmt->execute([$trainerId]);
if (!$stmt->fetch()) {
    $session->add_message('error', 'Invalid trainer selected.');
    header('Location: ' . $redirectUrl);
    exit();
}

$stmt = $db->prepare('SELECT id FROM classes WHERE id = ?');
$stmt->execute([$classId]);
if (!$stmt->fetch()) {
    $session->add_message('error', 'Invalid class selected.');
    header('Location: ' . $redirectUrl);
    exit();
}

// check for room conflicts (teacher idea)
if (!empty($room)) {
    $stmt = $db->prepare('
        SELECT id FROM class_sessions
        WHERE room = ?
        AND day_of_week = ?
        AND id != ?
        AND start_time < ?
        AND end_time > ?
    ');
    $stmt->execute([$room, $dayOfWeek, $sessionId, $endTime, $startTime]);
    if ($stmt->fetch()) {
        $session->add_message('error', 'Another session is already scheduled in ' . $room . ' during that time.');
        header('Location: ' . $redirectUrl);
        exit();
    }
}

try {
    if ($isEdit) {
        $stmt = $db->prepare('
            UPDATE class_sessions
            SET class_id = ?, trainer_id = ?, day_of_week = ?, start_time = ?, end_time = ?, room = ?, max_capacity = ?
            WHERE id = ?
        ');

        $stmt->execute([
            $classId,
            $trainerId,
            $dayOfWeek,
            $startTime,
            $endTime,
            $room ?: null,
            $maxCapacity,
            $sessionId
        ]);
        
        $session->add_message('success', 'Session updated successfully.');
    } else {
        $stmt = $db->prepare('
            INSERT INTO class_sessions (class_id, trainer_id, day_of_week, start_time, end_time, room, max_capacity)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ');

        $stmt->execute([
            $classId,
            $trainerId,
            $dayOfWeek,
            $startTime,
            $endTime,
            $room ?: null,
            $maxCapacity
        ]);
        
        $session->add_message('success', 'Session added successfully.');
    }
    
    header('Location: ../pages/admin_schedule.php');
    exit();
    
} catch (PDOException $e) {
    $session->add_message('error', 'Failed to save session. Database error.');
    header('Location: ' . $redirectUrl);
    exit();
}
?>