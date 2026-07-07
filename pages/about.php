<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../templates/common.tpl.php');

$session = new Session();

drawHeader($session);
?>

<link rel="stylesheet" href="/../css/about.css">
<main>
    <section class="about-main">
        <h1>About FitnessHub</h1>
        <p>Train smarter. Live stronger.</p>
    </section>

    <section class="about-story">
        <img src="../assets/training2.jpg" alt="Gym Interior">
        <article>
            <h2>Who We Are</h2>
            <p>At FitnessHub, we believe fitness
                is more than just training -
                it's a lifestyle.
            </p>
            <p>
                Our mission is to create an
                inclusive environment where
                everyone can achieve their goals.
            </p>
        </article>
    </section>

    <section class="about-features">
        <article class="feature-card">
            <i class="fa-solid fa-dumbbell"></i>
            <h3>Modern Equipment</h3>
            <p>
                High-quality machines and
                free weights for every workout.
            </p>
        </article>
        <article class="feature-card">
            <i class="fa-solid fa-user-group"></i>
            <h3>Expert Trainers</h3>
            <p>
                Professional trainers ready
                to help you improve.
            </p>
        </article>
        <article class="feature-card">
            <i class="fa-solid fa-clock"></i>
            <h3>Flexible Schedule</h3>
            <p>
                Classes designed to fit
                your daily routine.
            </p>
        </article>
    </section>
    <section class="about-cta">
        <h2>
            Ready to start your journey?
        </h2>
        <a href="classes.php">View Classes</a>
    </section>
</main>

<?php drawFooter(); ?>