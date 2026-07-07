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

$equipmentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $equipmentId > 0;

$equipment = null;

if ($isEdit) {
    $stmt = $db->prepare('SELECT id, name, type, quantity, available, status, last_maintenance FROM equipment WHERE id = ?');
    $stmt->execute([$equipmentId]);
    $equipment = $stmt->fetch();
    
    if (!$equipment) {
        $session->add_message('error', 'Equipment not found.');
        header('Location: admin_equipment.php');
        exit();
    }
}

require_once(__DIR__ . '/../templates/common.tpl.php');
drawHeader($session);
?>

<link rel="stylesheet" href="../css/admin_forms.css">

<main class="admin-form-page">
    
    <section class="form-header">
        <a href="admin_equipment.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Equipment
        </a>
        <h1>
            <i class="fa-solid fa-<?= $isEdit ? 'pen' : 'plus' ?>"></i>
            <?= $isEdit ? 'Edit Equipment' : 'Add Equipment' ?>
        </h1>
        <p><?= $isEdit ? 'Update equipment details' : 'Add a new equipment item to the gym' ?></p>
    </section>

    <section class="form-container">
        <form action="../actions/action_save_equipment.php" method="POST" class="user-form">
            <?php if ($isEdit): ?>
                <input type="hidden" name="equipment_id" value="<?= $equipment['id'] ?>">
            <?php endif; ?>
            
            <fieldset>
                <legend>Equipment Information</legend>
                
                <div class="form-group">
                    <label for="name">Equipment Name *</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="<?= $isEdit ? htmlspecialchars($equipment['name']) : '' ?>"
                           required 
                           maxlength="100"
                           placeholder="e.g., Treadmill, Dumbbells">
                </div>

                <div class="form-group">
                    <label for="type">Type *</label>
                    <select id="type" name="type" required>
                        <option value="">Select type...</option>
                        <option value="Cardio" <?= $isEdit && $equipment['type'] === 'Cardio' ? 'selected' : '' ?>>Cardio</option>
                        <option value="Strength" <?= $isEdit && $equipment['type'] === 'Strength' ? 'selected' : '' ?>>Strength</option>
                        <option value="Flexibility" <?= $isEdit && $equipment['type'] === 'Flexibility' ? 'selected' : '' ?>>Flexibility</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Total Quantity *</label>
                    <input type="number" 
                           id="quantity" 
                           name="quantity" 
                           value="<?= $isEdit ? $equipment['quantity'] : '' ?>"
                           required 
                           min="1"
                           max="999"
                           placeholder="How many units?">
                </div>

                <div class="form-group">
                    <label for="available">Available Now *</label>
                    <input type="number" 
                           id="available" 
                           name="available" 
                           value="<?= $isEdit ? $equipment['available'] : '' ?>"
                           required 
                           min="0"
                           max="999"
                           placeholder="How many are available?">
                    <small>Must be less than or equal to total quantity</small>
                </div>

                <div class="form-group">
                    <label for="status">Status *</label>
                    <select id="status" name="status" required>
                        <option value="available" <?= $isEdit && $equipment['status'] === 'available' ? 'selected' : '' ?><?= !$isEdit ? 'selected' : '' ?>>Available</option>
                        <option value="maintenance" <?= $isEdit && $equipment['status'] === 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
                        <option value="out_of_service" <?= $isEdit && $equipment['status'] === 'out_of_service' ? 'selected' : '' ?>>Out of Service</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="last_maintenance">Last Maintenance Date</label>
                    <input type="date" 
                           id="last_maintenance" 
                           name="last_maintenance"
                           value="<?= $isEdit && $equipment['last_maintenance'] ? $equipment['last_maintenance'] : '' ?>"
                           max="<?= date('Y-m-d') ?>">
                    <small>Leave blank if never maintained</small>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-check"></i>
                    <?= $isEdit ? 'Update Equipment' : 'Add Equipment' ?>
                </button>
                <a href="admin_equipment.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </section>

</main>

<?php drawFooter(); ?>