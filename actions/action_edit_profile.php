<?php

/**
 * Updates a user's profile information.
 * 
 * Users may modify their personal information, upload
 * a new profile picture and optionally change their password.
 */

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/member.class.php');
require_once(__DIR__ . '/../database/trainer.class.php');
require_once(__DIR__ . '/../database/admin.class.php');

$session = new Session();

if (!$session->logged_in()) {
    header('Location: ../pages/auth.php');
    exit();
}

$db = getDatabaseConnection();
$user = User::getUserById($db, $session->getId());
if ($user == null) {
    header('Location: ../pages/auth.php');
    exit();
}

$fullName = trim($_POST['fullname'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$bio = trim($_POST['bio'] ?? '');
$currentPassword = trim($_POST['current_password'] ?? '');
$newPassword = trim($_POST['new_password'] ?? '');
$confirmPassword = trim($_POST['confirm_password'] ?? '');

if ($fullName === '' || $username === '' || $email === '') {
    header('Location: ../pages/edit_profile.php');
    exit();
}

$user->updateProfile($db, $fullName, $username, $email, $bio);


if ($newPassword !== '' || $confirmPassword !== '') {

    if ($currentPassword === '') {

        $session->add_message(
            'error',
            'Please enter your current password.'
        );

        header('Location: ../pages/edit_profile.php');

        exit();
    }

    if ($newPassword === '' || $confirmPassword === '') {

        $session->add_message(
            'error',
            'Please fill both new password fields.'
        );

        header('Location: ../pages/edit_profile.php');

        exit();
    }

    if ($newPassword !== $confirmPassword) {

        $session->add_message(
            'error',
            'Passwords do not match.'
        );

        header('Location: ../pages/edit_profile.php');

        exit();
    }

    if (!$user->changePassword($db, $currentPassword, $newPassword)) {

        $session->add_message(
            'error',
            'Current password is incorrect.'
        );

        header('Location: ../pages/edit_profile.php');

        exit();
    }

    $session->add_message(
        'success',
        'Password updated successfully.'
    );
}

if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
    $allowedExtension = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
    if (in_array($extension, $allowedExtension)) {
        $newFileName = 'user_' . $user->id . '_' . time() . '.' . $extension;
        $uploadDirectory = __DIR__ . '/../assets/';
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadDirectory . $newFileName)) {
            $user->update_pfp($db, $newFileName);
        }
    }
}
header('Location: ../pages/profile.php');
exit();
?>