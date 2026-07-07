<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');

$session = new Session();

if (!$session->logged_in() || !$session->is_admin()) {
    $session->add_message('error', 'Access denied. Admins only.');
    header('Location: ../pages/index.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/gymclass.class.php');

$db = getDatabaseConnection();
$classTypes = GymClass::getClasses($db);

require_once(__DIR__ . '/../templates/common.tpl.php');

drawHeader($session);
?>

<link rel="stylesheet" href="../css/admin_forms.css">

<main class="admin-form-page">
    <section class="form-header">
        <a href="admin_users.php" class="back-link"> <i class="fa-solid fa-arrow-left"></i> Back to Users</a>
        <h1><i class="fa-solid fa-user-plus"></i> Create User</h1>
        <p>Add a new user</p>
    </section>

    <section class="form-container">
        <form action="../actions/action_create_user.php" method="POST" class="user-form">
            <fieldset>
                <legend>Account Information</legend>
                
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           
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
                           required>
                </div>

                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" 
                           id="full_name" 
                           name="full_name" 
                           required
                           maxlength="100">
                </div>

                <div class="form-group">
                    <label for="role">Role *</label>
                    <select id="role" name="role" required onchange="toggleSpecializations()">
                        <option value="">Select a role</option>
                        <option value="member">Member</option>
                        <option value="trainer">Trainer</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Account Status</label>
                    <select id="status" name="is_active">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </fieldset>

            <fieldset id="specializations-fieldset" style="display: none;">
                <legend>Trainer Specializations</legend>
                <p class="help-text">Select the class types this trainer can teach</p>
                
                <div class="checkbox-grid">
                    <?php foreach ($classTypes as $type): ?>
                        <label class="checkbox-label">
                            <input type="checkbox" 
                                   name="specializations[]" 
                                   value="<?= htmlspecialchars($type['abbreviation']) ?>">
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
                              placeholder="Short biography or description..."></textarea>
                </div>
            </fieldset>

            <fieldset>
                <legend>Password</legend>
                <p class="help-text">Type in your desired password</p>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password"
                           required
                           minlength="8">
                    <small>Minimum 8 characters</small>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-check"></i> Create User
                </button>
                <a href="admin_users.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </section>

</main>  


<?php drawFooter(); ?>