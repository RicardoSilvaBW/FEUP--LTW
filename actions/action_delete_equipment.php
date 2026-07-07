<?php

/**
 * Deletes a piece of equipment from the inventory.
 * 
 * This action is restricted to administrators and removes
 * the selected equipment record from the system.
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

if ($equipmentId <= 0) {
    $session->add_message('error', 'Invalid equipment ID.');
    header('Location: ../pages/admin_equipment.php');
    exit();
}

try {
    $stmt = $db->prepare('DELETE FROM equipment WHERE id = ?');
    $stmt->execute([$equipmentId]);
    
    if ($stmt->rowCount() > 0) {
        $session->add_message('success', 'Equipment deleted successfully.');
    } else {
        $session->add_message('error', 'Equipment not found.');
    }
    
    header('Location: ../pages/admin_equipment.php');
    exit();
    
} catch (PDOException $e) {
    $session->add_message('error', 'Failed to delete equipment. Database error.');
    header('Location: ../pages/admin_equipment.php');
    exit();
}
?>