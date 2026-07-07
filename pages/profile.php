<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in()) {
    header('Location: auth.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/trainer.class.php');
require_once(__DIR__ . '/../database/admin.class.php');
require_once(__DIR__ . '/../database/member.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
$db = getDatabaseConnection();

if (isset($_GET['id'])) {
    $user = User::getUserById($db, intval($_GET['id']));
} else {
    $user = User::getUserById($db, $session->getId());
}

if (!$user) {
    header('Location: index.php');
    exit();
}

$trainerClasses = [];
if ($user->role === 'trainer') {
    $trainer = Trainer::getTrainerUsingId($db, $user->id);
    if ($trainer) {
        $schedule = $trainer->getSchedule($db);
        foreach ($schedule as $class) {
            if (!in_array($class['class_name'], $trainerClasses)) {
                $trainerClasses[] = $class['class_name'];
            }
        }
        $user = $trainer;
    }
}

drawHeader($session);
?>

<main>
    <link rel="stylesheet" href="../css/profile.css">
    <section class="profile">
        <figure class="profile-picture">

            <?php if (!empty($user->profilePicture)): ?>
                <img src="../assets/<?= $user->profilePicture?>" alt="Profile Picture" width="300" height="300">
            <?php else: ?>
                <i class="fa-solid fa-user"></i>
            <?php endif; ?>

        </figure>
    <article class="profile-info">

        <h1><?= $user->fullName?></h1>
        <p>@<?= $user->username?></p>
        <p><?= ucfirst($user->role)?></p>
        <p><?= $user->bio ?? 'Empty.'?></p>
        <?php if($user->role === 'trainer' && $user instanceof Trainer) { ?>
                <section class="trainer-extra">
                    <h2>Specializations</h2>
                    <p>
                        <?= str_replace(',', ',', $user->specialization ?? 'No specializations added yet.') ?>
                    </p>
                </section>
                <section class="trainer-extra">
                    <h2>Classes Taught</h2>
                    <?php if(!empty($trainerClasses)) { ?>
                        <ul class="trainer-classes">
                            <?php foreach($trainerClasses as $class) { ?>
                            <li><?=$class?></li>
                            <?php } ?>
                        </ul>
                    <?php } else { ?>
                        <p>No classes assigned yet.</p>
                    <?php } ?>
                </section>
            <?php } ?>
            <?php if ($user->id === $session->getId()) { ?>
                <a href="edit_profile.php">Edit Profile</a>
            <?php } ?>
    </article>
    </section>
</main>

<?php drawFooter(); ?>