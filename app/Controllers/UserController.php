<?php

namespace App\Controllers;

use App\Models\User;

class UserController {

    public function showProfile() {
        if (!isset($_SESSION['user_id'])) { header('Location: ' . route('login')); exit(); }

        $user = User::findById($_SESSION['user_id']);
        render('profile/show', ['user' => $user, 'page_title' => 'Profil Pengguna']);
    }

    public function showEditForm() {
        if (!isset($_SESSION['user_id'])) { header('Location: ' . route('login')); exit(); }

        $user = User::findById($_SESSION['user_id']);
        render('profile/edit', ['user' => $user, 'page_title' => 'Edit Profil']);
    }

    public function updateProfile() {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . route('login')); exit(); }

        $userId = $_SESSION['user_id'];
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        
        $user = User::findById($userId);
        $newPictureFilename = $user['profile_picture'];

        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
            $uploadDir = __DIR__ . '/../../public/assets/img/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true); // Create directory if it doesn't exist
            } // Relative to public/
            $fileExtension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $newPictureFilename = 'user_' . $userId . '_' . time() . '.' . $fileExtension;
            $targetFile = $uploadDir . $newPictureFilename;

            if (!move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetFile)) {
                $newPictureFilename = $user['profile_picture']; // Revert if upload fails
            }
        }

        if (User::updateDetails($userId, $nama, $email, $newPictureFilename)) {
            $_SESSION['user_nama'] = $nama;
            $_SESSION['user_picture'] = $newPictureFilename;
            header("Location: " . route('profile.show', ['status' => 'profile_updated']));
        } else {
            header("Location: " . route('profile.edit', ['status' => 'error']));
        }
        exit();
    }

    public function showChangePasswordForm() {
        if (!isset($_SESSION['user_id'])) { header('Location: ' . route('login')); exit(); }
        render('profile/change_password', ['page_title' => 'Ganti Kata Sandi']);
    }

    public function updatePassword() {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . route('login')); exit(); }

        $userId = $_SESSION['user_id'];
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        $hashedPasswordFromDb = User::getCurrentPasswordHash($userId);

        if (!password_verify($currentPassword, $hashedPasswordFromDb)) {
            header("Location: " . route('profile.password.change', ['error' => 'current_password']));
            exit();
        }

        if ($newPassword !== $confirmPassword) {
            header("Location: " . route('profile.password.change', ['error' => 'mismatch']));
            exit();
        }

        $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        if (User::updatePasswordById($userId, $newHashedPassword)) {
            header("Location: " . route('profile.show', ['status' => 'password_updated']));
        } else {
            header("Location: " . route('profile.password.change', ['status' => 'error']));
        }
        exit();
    }
}