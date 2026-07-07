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


$classId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $classId > 0;

$class = null;

if ($isEdit) {
    $stmt = $db->prepare('SELECT id, name, abbreviation, description, duration_minutes, max_capacity, color_code FROM classes WHERE id = ?');
    $stmt->execute([$classId]);
    $class = $stmt->fetch();
    
    if (!$class) {
        $session->add_message('error', 'Class not found.');
        header('Location: admin_schedule.php');
        exit();
    }
}

require_once(__DIR__ . '/../templates/common.tpl.php');
drawHeader($session);
?>

<link rel="stylesheet" href="../css/admin_forms.css">

<main class="admin-form-page">
    
    <section class="form-header">
        <a href="admin_schedule.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Schedule
        </a>
        <h1>
            <i class="fa-solid fa-<?= $isEdit ? 'pen' : 'plus' ?>"></i>
            <?= $isEdit ? 'Edit Class Type' : 'Add Class Type' ?>
        </h1>
        <p><?= $isEdit ? 'Update class type details' : 'Add a new class type to the schedule' ?></p>
    </section>

    <section class="form-container">
        <form action="../actions/action_save_class.php" method="POST" class="user-form">
            <?php if ($isEdit): ?>
                <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
            <?php endif; ?>
            
            <fieldset>
                <legend>Class Information</legend>
                
                <div class="form-group">
                    <label for="name">Class Name *</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="<?= $isEdit ? htmlspecialchars($class['name']) : '' ?>"
                           required 
                           maxlength="100"
                           placeholder="e.g., High Intensity Interval Training">
                </div>

                <div class="form-group">
                    <label for="abbreviation">Abbreviation *</label>
                    <input type="text" 
                           id="abbreviation" 
                           name="abbreviation" 
                           value="<?= $isEdit ? htmlspecialchars($class['abbreviation']) : '' ?>"
                           required 
                           maxlength="10"
                           placeholder="e.g., HIIT">
                    <small>Short code for the schedule (max 10 characters)</small>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" 
                              name="description" 
                              rows="3"
                              maxlength="500"
                              placeholder="Brief description of the class..."><?= $isEdit ? htmlspecialchars($class['description'] ?? '') : '' ?></textarea>
                </div>

                <div class="form-group">
                    <label for="duration_minutes">Duration (minutes) *</label>
                    <input type="number" 
                           id="duration_minutes" 
                           name="duration_minutes" 
                           value="<?= $isEdit ? (int)$class['duration_minutes'] : '60' ?>"
                           required 
                           min="15"
                           max="180"
                           step="15">
                    <small>Class duration in 15-minute increments</small>
                </div>

                <div class="form-group">
                    <label for="max_capacity">Maximum Capacity *</label>
                    <input type="number" 
                           id="max_capacity" 
                           name="max_capacity" 
                           value="<?= $isEdit ? (int)$class['max_capacity'] : '20' ?>"
                           required 
                           min="1"
                           max="100">
                    <small>Maximum number of participants per session</small>
                </div>

                <div class="form-group">
                    <label for="color_code">Schedule Color *</label>
                    <input type="color" 
                           id="color_code" 
                           name="color_code" 
                           value="<?= $isEdit ? htmlspecialchars($class['color_code']) : '#44ab90' ?>">
                    <small>Color for this class on the schedule</small>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-check"></i>
                    <?= $isEdit ? 'Update Class' : 'Add Class' ?>
                </button>
                <a href="admin_schedule.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </section>

</main>

<?php drawFooter(); ?>