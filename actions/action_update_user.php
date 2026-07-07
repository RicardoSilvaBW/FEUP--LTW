<?php

/**
 * Updates an existing user account.
 *
 * This action is restricted to administrators and allows
 * modification of user information, roles and account status.
 */

declare(strict_types = 1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if (!$session->logged_in() || !$session->is_admin()) {
    $session->add_message('error', 'Access denied. Admins only.');
    header('Location: ../pages/index.php');
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');

$db = getDatabaseConnection();

$userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$fullName = trim($_POST['full_name'] ?? '');
$role = $_POST['role'] ?? '';
$isActive = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;
$bio = trim($_POST['bio'] ?? '');
$specializations = $_POST['specializations'] ?? [];
$newPassword = $_POST['new_password'] ?? '';

if ($userId <= 0) {
    $session->add_message('error', 'Invalid user ID.');
    header('Location: ../pages/admin_users.php');
    exit();
}

if (empty($username) || empty($email) || empty($fullName) || empty($role)) {
    $session->add_message('error', 'All required fields must be filled.');
    header('Location: ../pages/admin_user_edit.php?id=' . $userId);
    exit();
}

if (!in_array($role, ['member', 'trainer', 'admin'])) {
    $session->add_message('error', 'Invalid role selected.');
    header('Location: ../pages/admin_user_edit.php?id=' . $userId);
    exit();
}

$stmt = $db->prepare('SELECT id FROM users WHERE username = ? AND id != ?');
$stmt->execute([$username, $userId]);
if ($stmt->fetch()) {
    $session->add_message('error', 'Username already exists.');
    header('Location: ../pages/admin_user_edit.php?id=' . $userId);
    exit();
}

$stmt = $db->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
$stmt->execute([$email, $userId]);
if ($stmt->fetch()) {
    $session->add_message('error', 'Email already exists.');
    header('Location: ../pages/admin_user_edit.php?id=' . $userId);
    exit();
}


$specializationsString = null;
if ($role === 'trainer' && !empty($specializations)) {
    $specializationsString = implode(',', $specializations);
}

try {
    if (!empty($newPassword)) {
        if (strlen($newPassword) < 8) {
            $session->add_message('error', 'Password must be at least 8 characters.');
            header('Location: ../pages/admin_user_edit.php?id=' . $userId);
            exit();
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare('
            UPDATE users 
            SET username = ?, email = ?, full_name = ?, role = ?, is_active = ?, bio = ?, specializations = ?, password = ?
            WHERE id = ?
        ');
        
        $stmt->execute([
            $username,
            $email,
            $fullName,
            $role,
            $isActive,
            $bio ?: null,
            $specializationsString,
            $hashedPassword,
            $userId
        ]);
    } else {
        $stmt = $db->prepare('
            UPDATE users 
            SET username = ?, email = ?, full_name = ?, role = ?, is_active = ?, bio = ?, specializations = ?
            WHERE id = ?
        ');
        
        $stmt->execute([
            $username,
            $email,
            $fullName,
            $role,
            $isActive,
            $bio ?: null,
            $specializationsString,
            $userId
        ]);
    }
    
    $session->add_message('success', 'User updated successfully.');
    header('Location: ../pages/admin_users.php');
    exit();
    
} catch (PDOException $e) {
    $session->add_message('error', 'Failed to update user. Database error.');
    header('Location: ../pages/admin_user_edit.php?id=' . $userId);
    exit();
}
?>