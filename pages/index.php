<?php
declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();
require_once(__DIR__ . '/../templates/common.tpl.php');
drawHeader($session);
?>
<link rel="stylesheet" href="../css/homepage.css">
<section class="welcome-section">
    <figure class="welcome-image">
        <img src="../assets/training4.png" alt="Welcome" />
    </figure>
    <article class="welcome-text">
        <h2>Welcome to FitnessHub</h2>
        <p>Your journey to a stronger, healthier you starts here</p>
    </article>
</section>

<section class="about-preview">
    <h2>About Us</h2>
    <article class="about-content">
        <img src="../assets/about2.jpg" alt="About" />
        <p>Learn more about our mission, facilities and community!</p>
        <a href="about.php">Read More</a>
    </article>
</section>

<section class="schedule-preview">
    <figure class="schedule-image">
        <i class="fa-regular fa-calendar"></i>
    </figure>
    <article class="schedule-text">
        <h4>Schedule Your Classes</h4>
        <p>Explore our timetable and book your next workout.</p>
        <a href="classes.php">View Timetable</a>
    </article>

</section>

<section class="feedback-preview">
    <figure class="feedback-image">
        <i class="fa-regular fa-comment"></i>
    </figure>
    <article class="feedback-text">
        <h4>Give Us Your Feedback!</h4>
        <p>Help us improve our experience.</p>
        <a href="feedback.php">Leave Feedback</a>
    </article>
</section>
<?php drawFooter(); ?>
