<?php 
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');

require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/member.class.php');
require_once(__DIR__ . '/../database/trainer.class.php');
require_once(__DIR__ . '/../database/admin.class.php');

require_once(__DIR__ . '/../templates/common.tpl.php');

$session = new Session();

if (!$session->logged_in()) {
    header('Location: auth.php');
    exit();
}

$db = getDatabaseConnection();
$user = User::getUserById($db, $session->getId());
drawHeader($session);
?>

<link rel="stylesheet" href="../css/edit_profile.css">
<section class="edit_profile_container">
    <article class="edit_profile_card">
       <form class="edit_profile_form" action="../actions/action_edit_profile.php" method="post" enctype="multipart/form-data">
            <h1>Edit Profile</h1>

            <fieldset>    
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" value="<?=$user->fullName?>" required>
            </fieldset>

            <fieldset>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?=$user->username?>" required>
            </fieldset>

            <fieldset>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?=$user->email?>" required>
            </fieldset>

            <fieldset>
            <label for="bio">Bio</label>
            <textarea id="bio" name="bio" rows="5"><?= $user->bio?></textarea>
            </fieldset>

            <fieldset>
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password">
            </fieldset>

            <fieldset>
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password">
            </fieldset>

            <fieldset>
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password">
            </fieldset>

            <fieldset>
                <label for="profile_picture">Profile Picture</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
            </fieldset>

            <button class="save_profile" type="submit">Save Changes</button>
        </form>
    </article>
</section>

<?php drawFooter(); ?>