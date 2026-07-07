<?php
declare(strict_types=1);

require_once __DIR__ . "/../utils/session.php";
$session = new Session();

require_once __DIR__ . "/../database/connection.db.php";
require_once __DIR__ . "/../database/user.class.php";
require_once __DIR__ . "/../database/member.class.php";
require_once __DIR__ . "/../database/gymclass.class.php";

$db = getDatabaseConnection();

$classTypes = GymClass::getClasses($db);
$classRatings = Member::getClassRatings($db);

$classReviews = [];
foreach ($classTypes as $ct) {
    $classReviews[$ct["id"]] = Member::getReviews($db, (int) $ct["id"]);
}

require_once __DIR__ . "/../templates/common.tpl.php";
require_once __DIR__ . "/../templates/classes.tpl.php";

drawHeader($session);
?>

<link rel="stylesheet" href="../css/classes.css">
<link rel="stylesheet" href="../css/m_dashboard.css">

<main class="member-dashboard">

    <section class="dashboard-section">
        <div class="section-header">
            <h2><i class="fa-solid fa-comments"></i> Member Feedback</h2>
            <p>See what our members are saying about each class</p>
        </div>
    </section>

    <?php
    $hasReviews = false;
    foreach ($classReviews as $r) {
        if (!empty($r)) {
            $hasReviews = true;
            break;
        }
    }
    ?>

    <?php if ($hasReviews): ?>
        <?php drawClassReviews($classTypes, $classReviews); ?>
    <?php else: ?>
        <section class="dashboard-section">
            <div class="no-results">
                <i class="fa-regular fa-comment-dots" style="font-size: 3rem; color: #ccc;"></i>
                <h3>No reviews yet</h3>
                <p>Be the first to leave feedback after attending a class!</p>
            </div>
        </section>
    <?php endif; ?>

</main>

<?php drawFooter(); ?>
