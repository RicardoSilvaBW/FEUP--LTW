<?php
declare(strict_types = 1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in() || !$session->is_admin()) {
    $session->add_message('error', 'Access denied. Admins only.');
    header('Location: index.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');

$db = getDatabaseConnection();

$equipment = $db->query('
    SELECT 
        id, name, type, quantity, available, status, last_maintenance
    FROM equipment
    ORDER BY type, name
')->fetchAll();

$totalEquipment = array_sum(array_column($equipment, 'quantity'));
$availableCount = array_sum(array_column($equipment, 'available'));
$maintenanceCount = count(array_filter($equipment, fn($e) => $e['status'] === 'maintenance'));

require_once(__DIR__ . '/../templates/common.tpl.php');
drawHeader($session);
?>

<link rel="stylesheet" href="../css/admin_equipment.css">

<main class="admin-equipment">
    
    <section class="page-header">
        <div class="header-content">
            <a href="admin_dash.php" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1><i class="fa-solid fa-toolbox"></i> Manage Equipment</h1>
            <p>Track and update gym equipment</p>
        </div>
        <a href="admin_equipment_form.php" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Add Equipment
        </a>
    </section>

    <section class="equipment-stats">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-dumbbell"></i>
            </div>
            <div class="stat-info">
                <h3><?= $totalEquipment ?></h3>
                <p>Total Items</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon available">
                <i class="fa-solid fa-check"></i>
            </div>
            <div class="stat-info">
                <h3><?= $availableCount ?></h3>
                <p>Available</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon maintenance">
                <i class="fa-solid fa-wrench"></i>
            </div>
            <div class="stat-info">
                <h3><?= $maintenanceCount ?></h3>
                <p>In Maintenance</p>
            </div>
        </div>
    </section>
    <section class="equipment-table-section">
        <div class="table-container">
            <table class="equipment-table">
                <thead>
                    <tr>
                        <th>Equipment</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Available</th>
                        <th>Status</th>
                        <th>Last Maintenance</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($equipment)): ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                No equipment found. Add your first equipment item!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($equipment as $item): ?>
                            <tr>
                                <td data-label="Equipment">
                                    <strong><?= htmlspecialchars($item['name']) ?></strong>
                                </td>
                                <td data-label="Type">
                                    <span class="type-badge"><?= htmlspecialchars($item['type']) ?></span>
                                </td>
                                <td data-label="Quantity">
                                    <?= $item['quantity'] ?>
                                </td>
                                <td data-label="Available">
                                    <span class="availability-count">
                                        <?= $item['available'] ?>
                                    </span>
                                </td>
                                <td data-label="Status">
                                    <span class="status-badge <?= $item['status'] ?>">
                                        <?php
                                        $statusText = [
                                            'available' => 'Available',
                                            'maintenance' => 'Maintenance',
                                            'out_of_service' => 'Out of Service'
                                        ];
                                        echo $statusText[$item['status']] ?? 'Unknown';
                                        ?>
                                    </span>
                                </td>
                                <td data-label="Last Maintenance" class="date-cell">
                                    <?= $item['last_maintenance'] ? date('M j, Y', strtotime($item['last_maintenance'])) : 'Never' ?>
                                </td>
                                <td data-label="Actions" class="actions-cell">
                                    <div class="action-buttons">
                                        <a href="admin_equipment_form.php?id=<?= $item['id'] ?>" 
                                           class="btn-icon" 
                                           title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        
                                        <form action="../actions/action_delete_equipment.php" method="POST" 
                                              class="inline-form"
                                              onsubmit="return confirm('Delete this equipment? This cannot be undone.')">
                                            <input type="hidden" name="equipment_id" value="<?= $item['id'] ?>">
                                            <button type="submit" class="btn-icon btn-danger" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<?php drawFooter(); ?>