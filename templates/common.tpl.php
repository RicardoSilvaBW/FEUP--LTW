<?php
declare(strict_types=1);
?>

<?php function drawHeader(Session $session) { ?>
<!-- [CHINOOK] drawHeader() / drawFooter() pattern, Font Awesome CDN inclusion, and the
     messages <section> loop are taken from chinook-master/templates/common.tpl.php. -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/main.css">
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <title>FitnessHub</title>

</head>

<body>
  <header>
    <nav class="main-nav">
      <button class="nav-hamburger" onclick="toggleMenu()">
        <i class="fa-solid fa-bars"></i>
      </button>
      <a  class='nav-logo' href="/index.php"><img src="../assets/logofinal.png" width="200" /></a>
      <a href="<?= $session->logged_in() ? '../pages/profile.php' : '../pages/auth.php' ?>" class="nav-profile">
        <?php if ($session->logged_in()): ?>
          <span class="nav-username"><?= htmlspecialchars($session->get_name()) ?? 'User' ?></span>
        <?php else: ?>
          <i class="fa-solid fa-user"></i>
        <?php endif; ?>
      </a>
      <menu class="nav-menu">
        <li><a href="../pages/about.php">About</a></li>
        <?php if ($session->logged_in()): ?>
          <?php if ($session->is_admin()): ?>
            <li><a href="../pages/admin_dash.php">Dashboard</a></li>
          <?php elseif ($session->isTrainer()): ?>
            <li><a href="../pages/trainer.php">Dashboard</a></li>
          <?php else: ?>
            <li><a href="../pages/classes.php">Dashboard</a></li>
          <?php endif; ?>
        <li>
            <a href="../actions/action_logout.php">Logout</a>
        </li>
        <?php endif; ?>
      </menu>
    </nav>
  </header>

  <!-- [CHINOOK] Messages section pattern taken from chinook -->
  <section class="messages">
  <?php foreach ($session->get_messages() as $message){ ?>
    <article class="message-<?= htmlspecialchars($message['type']) ?>">
      <?= htmlspecialchars($message['message']) ?>
    </article>
  <?php } ?>
  </section>

  <script src="../javascript/script.js" defer></script>

  <main>
      <?php } ?>
<?php function drawFooter() { ?>
    </main>
    <footer class="site-footer">
        <section class="footer-content">
            <article class="footer-brand">
                <strong>FitnessHub</strong>
                <p>
                    Your journey to a stronger,<br />healthier you starts
                    here.
                </p>
            </article>
            <nav class="footer-links">
                <a href="about.php">About</a>
                <a href="classes.php">Classes</a>
                <a href="profile.php">Profile</a>
                <a href="feedback.php">Feedback</a>
            </nav>
        </section>
        <aside class="footer-bottom">
            <p>
                &copy; 2026 FitnessHub &nbsp;|&nbsp; Contact &nbsp;|&nbsp;
                Privacy Policy &nbsp;|&nbsp; Terms
            </p>
        </aside>
    </footer>
  </body>
</html>
<?php } ?>


}
