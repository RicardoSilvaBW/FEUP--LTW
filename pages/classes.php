<?php
declare(strict_types=1);

require_once __DIR__ . "/../utils/session.php";
$session = new Session();

if (!$session->logged_in()) {
    header("Location: auth.php");
    exit();
}

require_once __DIR__ . "/../database/connection.db.php";
require_once __DIR__ . "/../database/user.class.php";
require_once __DIR__ . "/../database/member.class.php";
require_once __DIR__ . "/../database/class_session.class.php";
require_once __DIR__ . "/../database/gymclass.class.php";

$db = getDatabaseConnection();
$user = User::getUserById($db, $session->getId());

if (!($user instanceof Member)) {
    $session->add_message("error", "Access denied. Members only.");
    header("Location: index.php");
    exit();
}

$equipment = $db->query('
    SELECT
        id, name, type, quantity, available, status
    FROM equipment
    ORDER BY type, name
')->fetchAll();

$enrollments = $user->getEnrollments($db);
$enrolledSessionIds = array_column($enrollments, "session_id");
$waitlist = $user->getWaitlist($db);
$waitlistedSessionIds = array_column($waitlist, "session_id");
$allSessions = ClassSession::getSession($db);
$classTypes = GymClass::getClasses($db);
$allTrainers = Member::getAllTrainers($db);
$classRatings = Member::getClassRatings($db);

$day_into_ints = [
    "Monday" => 1, "Tuesday" => 2, "Wednesday" => 3, "Thursday" => 4,
    "Friday" => 5, "Saturday" => 6, "Sunday" => 7,
];
$today = (int) date("N");
$currenttime = date("H:i");
$reviewable_Classes = [];
foreach ($user->get_reviewable_sessions($db) as $rs) {
    if (!empty($rs["already_reviewed"])) {
        continue;
    }
    $d = $day_into_ints[$rs["day_of_week"]] ?? 8;
    $passed =
        $d < $today ||
        ($d === $today && $rs["end_time"] < $currenttime);
    if ($passed && !isset($reviewable_Classes[$rs["class_id"]])) {
        $reviewable_Classes[$rs["class_id"]] = $rs;
    }
}

$availableSessions = array_filter($allSessions, function ($session) use (
    $enrolledSessionIds,
    $waitlistedSessionIds,
) {
    return !in_array($session["id"], $enrolledSessionIds) &&
        !in_array($session["id"], $waitlistedSessionIds);
});

$filterType = $_GET["class_type"] ?? "all";
$filterTrainer = $_GET["trainer"] ?? "all";
$filterDay = $_GET["day"] ?? "all";
$filterTime = $_GET["time"] ?? "all";

if ($filterType !== "all") {
    $availableSessions = array_filter($availableSessions, function (
        $session,
    ) use ($filterType) {
        return $session["abbreviation"] === $filterType;
    });
}

if ($filterTrainer !== "all") {
    $availableSessions = array_filter($availableSessions, function (
        $session,
    ) use ($filterTrainer) {
        return $session["trainer_id"] == $filterTrainer;
    });
}

if ($filterDay !== "all") {
    $availableSessions = array_filter($availableSessions, function (
        $session,
    ) use ($filterDay) {
        return $session["day_of_week"] === $filterDay;
    });
}

if ($filterTime !== "all") {
    $availableSessions = array_filter($availableSessions, function (
        $session,
    ) use ($filterTime) {
        $hour = (int) substr($session["start_time"], 0, 2);
        if ($filterTime === "morning" && $hour >= 12) {
            return false;
        }
        if ($filterTime === "afternoon" && ($hour < 12 || $hour >= 17)) {
            return false;
        }
        if ($filterTime === "evening" && $hour < 17) {
            return false;
        }
        return true;
    });
}

$days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"];

require_once __DIR__ . "/../templates/common.tpl.php";
require_once __DIR__ . "/../templates/schedule.tpl.php";
require_once __DIR__ . "/../templates/classes.tpl.php";
require_once __DIR__ . "/../templates/equipment.tpl.php";


drawHeader($session);
?>

<link rel="stylesheet" href="../css/classes.css">
<link rel="stylesheet" href="../css/m_dashboard.css">

<main class="member-dashboard">

    <?php drawWeeklySchedule(
        $enrollments,
        $days,
        "My Weekly Schedule",
        "Your enrolled classes at a glance",
        "Your schedule is empty - enroll in classes below!",
    ); ?>

    <?php drawMemberUpcomingClasses($enrollments); ?>
    <?php drawWaitlistSection($waitlist); ?>
    <?php draw_reviewable_classes($reviewable_Classes); ?>
    <?php drawEquipmentAvailability($equipment); ?>

    <section class="dashboard-section">
        <header class="section-header">
            <h2><i class="fa-solid fa-magnifying-glass"></i> Browse Available Classes</h2>
            <p>Find and enroll in new classes</p>
        </header>

        <?php drawClassFilters(
            $classTypes,
            $allTrainers,
            $days,
            $filterType,
            $filterTrainer,
            $filterDay,
            $filterTime,
        ); ?>

        <?php drawAvailableClasses($availableSessions, $days, $classRatings); ?>
    </section>

    <?php drawClassLegend($classTypes); ?>

</main>

<?php drawFooter(); ?>
