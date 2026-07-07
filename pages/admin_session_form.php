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
require_once(__DIR__ . '/../database/gymclass.class.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/member.class.php');

$db = getDatabaseConnection();

$sessionId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $sessionId > 0;

$sessionData = null;

if ($isEdit) {
    $stmt = $db->prepare('
        SELECT id, class_id, trainer_id, day_of_week, start_time, end_time, room, max_capacity
        FROM class_sessions
        WHERE id = ?
    ');
    $stmt->execute([$sessionId]);
    $sessionData = $stmt->fetch();
    
    if (!$sessionData) {
        $session->add_message('error', 'Session not found.');
        header('Location: admin_schedule.php');
        exit();
    }
}

$classTypes = GymClass::getClasses($db);
$trainers = Member::getAllTrainers($db);

require_once(__DIR__ . '/../templates/common.tpl.php');
drawHeader($session);
?>

<link rel="stylesheet" href="../css/admin_forms.css">

<main class="admin-form-page">
    
    <section class="form-header">
        <a href="admin_schedule.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Classes
        </a>
        <h1>
            <i class="fa-solid fa-<?= $isEdit ? 'pen' : 'plus' ?>"></i>
            <?= $isEdit ? 'Edit Session' : 'Add Session' ?>
        </h1>
        <p><?= $isEdit ? 'Update session details' : 'Schedule a new class session' ?></p>
    </section>

    <section class="form-container">
        <form action="../actions/action_save_session.php" method="POST" class="user-form">
            <?php if ($isEdit): ?>
                <input type="hidden" name="session_id" value="<?= $sessionData['id'] ?>">
            <?php endif; ?>
            
            <fieldset>
                <legend>Session Details</legend>
                
                <div class="form-group">
                    <label for="class_id">Class Type *</label>
                    <select id="class_id" name="class_id" required>
                        <option value="">Select class...</option>
                        <?php foreach ($classTypes as $type): ?>
                            <option value="<?= $type['id'] ?>" 
                                    <?= $isEdit && $sessionData['class_id'] == $type['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($type['name']) ?> (<?= htmlspecialchars($type['abbreviation']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="trainer_id">Trainer *</label>
                    <select id="trainer_id" name="trainer_id" required>
                        <option value="">Select trainer...</option>
                        <?php foreach ($trainers as $trainer): ?>
                            <option value="<?= $trainer['id'] ?>" 
                                    <?= $isEdit && $sessionData['trainer_id'] == $trainer['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($trainer['full_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="day_of_week">Day of Week *</label>
                    <select id="day_of_week" name="day_of_week" required>
                        <option value="">Select day...</option>
                        <?php 
                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        foreach ($days as $day): 
                        ?>
                            <option value="<?= $day ?>" 
                                    <?= $isEdit && $sessionData['day_of_week'] === $day ? 'selected' : '' ?>>
                                <?= $day ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="start_time">Start Time *</label>
                    <input type="time" 
                           id="start_time" 
                           name="start_time" 
                           value="<?= $isEdit ? htmlspecialchars($sessionData['start_time']) : '' ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="end_time">End Time *</label>
                    <input type="time" 
                           id="end_time" 
                           name="end_time" 
                           value="<?= $isEdit ? htmlspecialchars($sessionData['end_time']) : '' ?>"
                           required>
                    <small>Must be after start time</small>
                </div>

                <div class="form-group">
                    <label for="room">Room</label>
                    <input type="text"
                           id="room"
                           name="room"
                           value="<?= $isEdit ? htmlspecialchars($sessionData['room'] ?? '') : '' ?>"
                           maxlength="50"
                           placeholder="e.g., Studio A, Room 101">
                </div>

                <div class="form-group">
                    <label for="max_capacity">Capacity</label>
                    <input type="number"
                           id="max_capacity"
                           name="max_capacity"
                           value="<?= $isEdit ? (int)($sessionData['max_capacity'] ?? 0) ?: '' : '' ?>"
                           min="1"
                           max="200"
                           placeholder="Leave blank to use class default">
                    <small>Overrides the class type's default capacity for this session only</small>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-check"></i>
                    <?= $isEdit ? 'Update Session' : 'Add Session' ?>
                </button>
                <a href="admin_schedule.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </section>

</main>

<?php drawFooter(); ?>