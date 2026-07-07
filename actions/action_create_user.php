<?php

/**
 * Create a new user account.
 * 
 * Allows the creation of member, trainer and admin accounts.
 */
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');

$session = new Session();

if (!$session->logged_in() || !$session->is_admin()) {
    $session->add_message('error', 'Access denied. Admins only.');
    header('Location: ../pages/index.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
$db = getDatabaseConnection();

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$fullName = trim($_POST['full_name'] ?? '');
$password = trim($_POST['password'] ?? '');
$role = trim($_POST['role'] ?? '');
$bio = trim($_POST['bio'] ?? '');
$specializations = trim($_POST['specializations'] ?? '');

if (empty($username) || empty($email) || empty($fullName) || empty($password) || empty($role)) {
    $session->add_message('error', 'All fields are required.');
    header('Location: ../pages/admin_user_create.php');
    exit();
}

if (!in_array($role, ['member', 'trainer', 'admin'])) {
    $session->add_message('error', 'Invalid role.');
    header('Location: ../pages/admin_user_create.php');
    exit();
}

if (strlen($password) < 8) {
    $session->add_message('error', 'Password must be at least 8 characters.');
    header('Location: ../pages/admin_user_create.php');
    exit();
}

$stmt = $db->prepare('SELECT id FROM users WHERE username = ?');
$stmt->execute([$username]);
if ($stmt->fetch()) {
    $session->add_message('error', 'Username already exists.');
    header('Location: ../pages/admin_user_create.php');
    exit();
}

$stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $session->add_message('error', 'Email already exists.');
    header('Location: ../pages/admin_user_create.php');
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$specializations_text = null;
if ($role == 'trainer' && !empty($specializations)) {
    $specializations_text = implode(', ', $specializations);
}

try {
    $stmt = $db->prepare('INSERT INTO users (username, email, full_name, password, role, bio, specializations) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $username,
        $email,
        $fullName,
        $hashedPassword,
        $role,
        $bio ?: null,
        $specializations_text
    ]);
    $session->add_message('success', 'User created successfully.');
    header('Location: ../pages/admin_users.php');
    exit();
} catch (Exception $e) {
    $session->add_message('error', 'Failed to create user.');
    header('Location: ../pages/admin_user_create.php');
    exit();
}
?>
