<?php

/**
 * Creates or updates an equipment record.
 *
 * This action is restricted to administrators and manages
 * equipment inventory and maintenance information.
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

$equipmentId = isset($_POST['equipment_id']) ? (int)$_POST['equipment_id'] : 0;
$isEdit = $equipmentId > 0;

$name = trim($_POST['name'] ?? '');
$type = $_POST['type'] ?? '';
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
$available = isset($_POST['available']) ? (int)$_POST['available'] : 0;
$status = $_POST['status'] ?? '';
$lastMaintenance = trim($_POST['last_maintenance'] ?? '');

$redirectUrl = $isEdit 
    ? '../pages/admin_equipment_form.php?id=' . $equipmentId 
    : '../pages/admin_equipment_form.php';

if (empty($name) || empty($type) || $quantity <= 0 || $available < 0 || empty($status)) {
    $session->add_message('error', 'All required fields must be filled correctly.');
    header('Location: ' . $redirectUrl);
    exit();
}

if (!in_array($type, ['Cardio', 'Strength', 'Flexibility'])) {
    $session->add_message('error', 'Invalid equipment type.');
    header('Location: ' . $redirectUrl);
    exit();
}

if (!in_array($status, ['available', 'maintenance', 'out_of_service'])) {
    $session->add_message('error', 'Invalid status.');
    header('Location: ' . $redirectUrl);
    exit();
}

if ($available > $quantity) {
    $session->add_message('error', 'Available quantity cannot exceed total quantity.');
    header('Location: ' . $redirectUrl);
    exit();
}

try {
    if ($isEdit) {
        $stmt = $db->prepare('
            UPDATE equipment 
            SET name = ?, type = ?, quantity = ?, available = ?, status = ?, last_maintenance = ?
            WHERE id = ?
        ');
        
        $stmt->execute([
            $name,
            $type,
            $quantity,
            $available,
            $status,
            $lastMaintenance ?: null,
            $equipmentId
        ]);
        
        $session->add_message('success', 'Equipment updated successfully.');
    } else {
        $stmt = $db->prepare('
            INSERT INTO equipment (name, type, quantity, available, status, last_maintenance)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        
        $stmt->execute([
            $name,
            $type,
            $quantity,
            $available,
            $status,
            $lastMaintenance ?: null
        ]);
        
        $session->add_message('success', 'Equipment added successfully.');
    }
    
    header('Location: ../pages/admin_equipment.php');
    exit();
    
} catch (PDOException $e) {
    $session->add_message('error', 'Failed to save equipment. Database error.');
    header('Location: ' . $redirectUrl);
    exit();
}
?>