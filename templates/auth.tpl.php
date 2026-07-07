<?php
declare(strict_types=1);
?>

<?php function draw_login() { ?>
<link rel="stylesheet" href="../css/login.css">

<main class="login-container">
    <article class="login-card">
        <h2>Welcome Back</h2>
        <p>Sign in to your account</p>
        <form class="login-form" method="POST" action="../actions/action_login.php">
            <fieldset>
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autocomplete="username">
            </fieldset>

            <fieldset>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
            </fieldset>

            <section class="form-options">
                <button type="submit" class="login-btn">
                    Sign in
                </button>
                <a href="#" class="forgot-password">Forgot password?</a>
            </section>
        </form>
        <footer class="signup-link">
            <p>Don't have an account? <a href="register.php">Sign up</a></p>
        </footer>
    </article>
</main>
<?php } ?>

<?php function draw_register() { ?>

<link rel="stylesheet" href="../css/login.css">

<main class="register-container">
    <section class="register-card"> 
        <h1>Register</h1>
        <form method="POST" action="../actions/action_register.php" class="register-form">
            <fieldset>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autocomplete="username">
            </fieldset>
            <fieldset>
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required autocomplete="name">
            </fieldset>
            <fieldset>
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required autocomplete="email">
            </fieldset>
            <fieldset>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="new-password">
            </fieldset>
            <fieldset>
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password">
            </fieldset>
            <button type="submit" class="register-btn">Register</button>
        </form>
        <p class="login-link">Already have an account? <a href="auth.php">Log in here</a>.</p>
    </section>
</main>
<?php } ?>