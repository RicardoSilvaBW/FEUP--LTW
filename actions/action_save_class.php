<?php

/**
 * Creates or updates a class definition.
 * 
 * This action is restricted to administrators and manages
 * class information such as capacity, duration and schedule color.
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

$classId = isset($_POST['class_id']) ? (int)$_POST['class_id'] : 0;
$isEdit = $classId > 0;

$name = trim($_POST['name'] ?? '');
$abbreviation = trim($_POST['abbreviation'] ?? '');
$description = trim($_POST['description'] ?? '');
$durationMinutes = isset($_POST['duration_minutes']) ? (int)$_POST['duration_minutes'] : 0;
$maxCapacity = isset($_POST['max_capacity']) ? (int)$_POST['max_capacity'] : 0;
$colorCode = trim($_POST['color_code'] ?? '');

$redirectUrl = $isEdit
    ? '../pages/admin_classes_form.php?id=' . $classId
    : '../pages/admin_classes_form.php';

if (empty($name) || empty($abbreviation) || $durationMinutes <= 0 || $maxCapacity <= 0 || empty($colorCode)) {
    $session->add_message('error', 'All required fields must be filled correctly.');
    header('Location: ' . $redirectUrl);
    exit();
}

if ($durationMinutes < 15 || $durationMinutes > 180) {
    $session->add_message('error', 'Duration must be between 15 and 180 minutes.');
    header('Location: ' . $redirectUrl);
    exit();
}

if ($maxCapacity < 1 || $maxCapacity > 100) {
    $session->add_message('error', 'Capacity must be between 1 and 100.');
    header('Location: ' . $redirectUrl);
    exit();
}

if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $colorCode)) {
    $session->add_message('error', 'Invalid color code.');
    header('Location: ' . $redirectUrl);
    exit();
}

if ($isEdit) {
    $stmt = $db->prepare('SELECT id FROM classes WHERE abbreviation = ? AND id != ?');
    $stmt->execute([$abbreviation, $classId]);
} else {
    $stmt = $db->prepare('SELECT id FROM classes WHERE abbreviation = ?');
    $stmt->execute([$abbreviation]);
}

if ($stmt->fetch()) {
    $session->add_message('error', 'Abbreviation already exists. Please choose a different one.');
    header('Location: ' . $redirectUrl);
    exit();
}

try {
    if ($isEdit) {
        $stmt = $db->prepare('
            UPDATE classes
            SET name = ?, abbreviation = ?, description = ?, duration_minutes = ?, max_capacity = ?, color_code = ?
            WHERE id = ?
        ');

        $stmt->execute([
            $name,
            $abbreviation,
            $description ?: null,
            $durationMinutes,
            $maxCapacity,
            $colorCode,
            $classId
        ]);

        $session->add_message('success', 'Class updated successfully.');
    } else {
        $stmt = $db->prepare('
            INSERT INTO classes (name, abbreviation, description, duration_minutes, max_capacity, color_code)
            VALUES (?, ?, ?, ?, ?, ?)
        ');

        $stmt->execute([
            $name,
            $abbreviation,
            $description ?: null,
            $durationMinutes,
            $maxCapacity,
            $colorCode
        ]);

        $session->add_message('success', 'Class added successfully.');
    }

    header('Location: ../pages/admin_schedule.php');
    exit();

} catch (PDOException $e) {
    $session->add_message('error', 'Failed to save class. Database error.');
    header('Location: ' . $redirectUrl);
    exit();
}
?>
