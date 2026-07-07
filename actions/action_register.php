<?php

/**
 * Registers a new member account.
 * 
 * Validates registration data and creates a new user
 * account in the platform.
 */

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
$db = getDatabaseConnection();

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$full_name = $_POST['full_name'] ?? '';

if (empty($username) || empty($email) || empty($password) || empty($confirm_password) || empty($full_name)) {
   $session->add_message('error', 'All fields are required.');
   header('Location: ../pages/register.php');
   exit;
}

if ($password !== $confirm_password) {
   $session->add_message('error', 'Passwords do not match.');
   header('Location: ../pages/register.php');
   exit();
}

if (strlen($password) < 8) {
   $session->add_message('error', 'Password must be at least 8 characters long.');
   header('Location: ../pages/register.php');
   exit();
}

$userId = User::register($db, $username, $password, $email, $full_name);

if ($userId) {
    $session->add_message('success', 'Registration successful.');
    header('Location: ../pages/auth.php');
    exit();
} else {
    $session->add_message('error', 'Registration failed.');
    header('Location: ../pages/register.php');
}
?>
