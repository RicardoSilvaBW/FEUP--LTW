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

$db = getDatabaseConnection();

$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($userId <= 0) {
    $session->add_message('error', 'Invalid user ID.');
    header('Location: admin_users.php');
    exit();
}

$stmt = $db->prepare('SELECT id, username, email, full_name, role, bio, specializations, is_active FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    $session->add_message('error', 'User not found.');
    header('Location: admin_users.php');
    exit();
}

$classTypes = GymClass::getClasses($db);

$userSpecializations = [];
if (!empty($user['specializations'])) {
    $userSpecializations = explode(',', $user['specializations']);
}

require_once(__DIR__ . '/../templates/common.tpl.php');
drawHeader($session);
?>

<link rel="stylesheet" href="../css/admin_forms.css">

<main class="admin-form-page">
    
    <section class="form-header">
        <a href="admin_users.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Users
        </a>
        <h1><i class="fa-solid fa-user-pen"></i> Edit User</h1>
        <p>Update user account details</p>
    </section>

    <section class="form-container">
        <form action="../actions/action_update_user.php" method="POST" class="user-form">
            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
            
            <fieldset>
                <legend>Account Information</legend>
                
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           value="<?= htmlspecialchars($user['username']) ?>"
                           required 
                           minlength="3"
                           maxlength="50"
                           pattern="[a-zA-Z0-9_]+"
                           title="Only letters, numbers, and underscores">
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="<?= htmlspecialchars($user['email']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" 
                           id="full_name" 
                           name="full_name" 
                           value="<?= htmlspecialchars($user['full_name']) ?>"
                           required
                           maxlength="100">
                </div>

                <div class="form-group">
                    <label for="role">Role *</label>
                    <select id="role" name="role" required onchange="toggleSpecializations()">
                        <option value="member" <?= $user['role'] === 'member' ? 'selected' : '' ?>>Member</option>
                        <option value="trainer" <?= $user['role'] === 'trainer' ? 'selected' : '' ?>>Trainer</option>
                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Account Status</label>
                    <select id="status" name="is_active">
                        <option value="1" <?= $user['is_active'] ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= !$user['is_active'] ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </fieldset>

            <fieldset id="specializations-fieldset" style="display: <?= $user['role'] === 'trainer' ? 'block' : 'none' ?>">
                <legend>Trainer Specializations</legend>
                <p class="help-text">Select the class types this trainer can teach</p>
                
                <div class="checkbox-grid">
                    <?php foreach ($classTypes as $type): ?>
                        <label class="checkbox-label">
                            <input type="checkbox" 
                                   name="specializations[]" 
                                   value="<?= htmlspecialchars($type['abbreviation']) ?>"
                                   <?= in_array($type['abbreviation'], $userSpecializations) ? 'checked' : '' ?>>
                            <span><?= htmlspecialchars($type['name']) ?> (<?= htmlspecialchars($type['abbreviation']) ?>)</span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Optional Information</legend>
                
                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" 
                              name="bio" 
                              rows="4"
                              maxlength="500"
                              placeholder="Short biography or description..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                </div>
            </fieldset>

            <fieldset>
                <legend>Change Password (Optional)</legend>
                <p class="help-text">Leave blank to keep current password</p>
                
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" 
                           id="new_password" 
                           name="new_password"
                           minlength="8">
                    <small>Minimum 8 characters</small>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-check"></i> Update User
                </button>
                <a href="admin_users.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </section>

</main>


<?php drawFooter(); ?>