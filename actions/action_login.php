<?php

/**
 * Authenticates a user and starts a session.
 * 
 * Upon successful authentication, users are redirected
 * according to their role within the platform. 
 */

declare(strict_types=1);

require_once __DIR__ . '/../utils/session.php';
$session = new Session();

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/user.class.php';
require_once __DIR__ . '/../database/admin.class.php';
require_once __DIR__ . '/../database/trainer.class.php';
require_once __DIR__ . '/../database/member.class.php';

$db = getDatabaseConnection();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    $session->add_message('error', "Please enter both username and password.");
    header('Location: ../pages/auth.php');
    exit();
}

$user = User::getUserWithPassword($db, $username, $password);

if ($user) {
    $session->setId($user->id);
    $session->setName($user->fullName);
    $session->setRole($user->role);
    $session->add_message('success', "Welcome, " . $user->fullName . "!");

    if ($user instanceof Admin) {
        header('Location: ../pages/index.php');
        exit();
    } else if ($user instanceof Trainer) {
        header('Location: ../pages/trainer.php');
        exit();
    } else {
        header('Location: ../pages/index.php');
        exit();
    }
} else {
    $session->add_message('error', "Invalid username or password.");
    header('Location: ../pages/auth.php');
}
?>
