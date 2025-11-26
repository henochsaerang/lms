<?php

namespace App\Controllers;

use App\Models\User;

class AuthController {

    public function showLogin() {
        // This method just shows the view
        render('auth/login');
    }

    public function handleLogin() {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: " . route('login'));
            exit();
        }

        // Tuama (CSRF) token validation
        if (!isset($_POST['tuama_token']) || !isset($_SESSION['tuama_token']) || !hash_equals($_SESSION['tuama_token'], $_POST['tuama_token'])) {
            // Token is invalid, destroy session and redirect
            session_unset();
            session_destroy();
            header("Location: " . route('login', ['error' => 'invalid_tuama_token']));
            exit();
        }

        // Invalidate the token after use to prevent replay attacks
        unset($_SESSION['tuama_token']);

        $email = $_POST['email'];
        $password = $_POST['password'];

        if (empty($email) || empty($password)) {
            // In a real app, you'd pass error messages back to the view
            header("Location: " . route('login', ['error' => 'empty']));
            exit();
        }

        $user = User::findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            // Login success, create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_picture'] = $user['profile_picture'];
            
            // Redirect based on role
            if ($user['role'] == 'Dosen') {
                header("Location: " . route('dosen.dashboard'));
            } else {
                header("Location: " . route('student.dashboard'));
            }
            exit();
        } else {
            // Login failed
            header("Location: " . route('login', ['error' => 'wrongcredentials']));
            exit();
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . route('login'));
        exit();
    }

    // --- Registration Methods ---

    public function showStudentRegisterForm() {
        render('auth/register_student');
    }

    public function registerStudent() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . route('register.student')); exit(); }

        // Tuama (CSRF) token validation
        if (!isset($_POST['tuama_token']) || !isset($_SESSION['tuama_token']) || !hash_equals($_SESSION['tuama_token'], $_POST['tuama_token'])) {
            // Token is invalid, destroy session and redirect
            session_unset();
            session_destroy();
            header("Location: " . route('register.student', ['error' => 'invalid_tuama_token']));
            exit();
        }

        // Invalidate the token after use to prevent replay attacks
        unset($_SESSION['tuama_token']);

        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (empty($fullname) || empty($email) || empty($password) || strlen($password) < 6) {
            header('Location: ' . route('register.student', ['error' => 'invalid_input']));
            exit();
        }

        if (User::findByEmail($email)) {
            header('Location: ' . route('register.student', ['error' => 'email_exists']));
            exit();
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        if (User::create([
            'nama' => $fullname,
            'email' => $email,
            'password' => $hashedPassword,
            'role' => 'Student'
        ])) {
            header('Location: ' . route('login', ['status' => 'registered']));
        } else {
            header('Location: ' . route('register.student', ['error' => 'db_error']));
        }
        exit();
    }

    public function showDosenRegisterForm() {
        render('auth/register_dosen');
    }

    public function registerDosen() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . route('register.dosen')); exit(); }

        // Tuama (CSRF) token validation
        if (!isset($_POST['tuama_token']) || !isset($_SESSION['tuama_token']) || !hash_equals($_SESSION['tuama_token'], $_POST['tuama_token'])) {
            // Token is invalid, destroy session and redirect
            session_unset();
            session_destroy();
            header("Location: " . route('register.dosen', ['error' => 'invalid_tuama_token']));
            exit();
        }

        // Invalidate the token after use to prevent replay attacks
        unset($_SESSION['tuama_token']);

        $secret_code = "DOSEN123";
        if ($_POST['registration_code'] !== $secret_code) {
            header('Location: ' . route('register.dosen', ['error' => 'invalid_code']));
            exit();
        }

        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (empty($fullname) || empty($email) || empty($password)) {
            header('Location: ' . route('register.dosen', ['error' => 'invalid_input']));
            exit();
        }

        if (User::findByEmail($email)) {
            header('Location: ' . route('register.dosen', ['error' => 'email_exists']));
            exit();
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        if (User::create([
            'nama' => $fullname,
            'email' => $email,
            'password' => $hashedPassword,
            'role' => 'Dosen'
        ])) {
            header('Location: ' . route('login', ['status' => 'registered']));
        } else {
            header('Location: ' . route('register.dosen', ['error' => 'db_error']));
        }
        exit();
    }

    // --- Forgot Password Methods ---

    public function showForgotPasswordForm() {
        render('auth/forgot_password_form');
    }

    public function handleForgotPasswordRequest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['email'])) {
            header('Location: ' . route('password.forgot'));
            exit();
        }

        // Tuama (CSRF) token validation
        if (!isset($_POST['tuama_token']) || !isset($_SESSION['tuama_token']) || !hash_equals($_SESSION['tuama_token'], $_POST['tuama_token'])) {
            // Token is invalid, destroy session and redirect
            session_unset();
            session_destroy();
            header("Location: " . route('password.forgot', ['error' => 'invalid_tuama_token']));
            exit();
        }

        // Invalidate the token after use to prevent replay attacks
        unset($_SESSION['tuama_token']);

        $email = $_POST['email'];
        $user = User::findByEmail($email);

        if ($user) {
            $token = bin2hex(random_bytes(32));
            User::savePasswordResetToken($email, $token);
            
            // In a real app, you would email this link.
            // Here, we will display it for demonstration.
            $reset_link = route('password.reset', ['token' => $token]);
            render('auth/forgot_password_link', ['reset_link' => $reset_link]);
        } else {
            // Show the same message for security reasons
            $message = "Jika email Anda terdaftar, Anda akan menerima link untuk reset password.";
            render('auth/forgot_password_form', ['message' => $message]);
        }
    }

    public function showResetPasswordForm() {
        if (!isset($_GET['token'])) { header('Location: ' . route('login')); exit(); }
        
        $token = $_GET['token'];
        $user = User::findUserByResetToken($token);

        if (!$user) {
            // Token is invalid or expired
            header('Location: ' . route('password.forgot', ['error' => 'invalid_token']));
            exit();
        }
        
        render('auth/reset_password_form', ['token' => $token]);
    }

    public function handleResetPassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['token']) || empty($_POST['password'])) {
            header('Location: ' . route('login'));
            exit();
        }

        // Tuama (CSRF) token validation
        if (!isset($_POST['tuama_token']) || !isset($_SESSION['tuama_token']) || !hash_equals($_SESSION['tuama_token'], $_POST['tuama_token'])) {
            // Token is invalid, destroy session and redirect
            session_unset();
            session_destroy();
            header("Location: " . route('password.forgot', ['error' => 'invalid_tuama_token']));
            exit();
        }

        // Invalidate the token after use to prevent replay attacks
        unset($_SESSION['tuama_token']);

        $token = $_POST['token'];
        $newPassword = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        if ($newPassword !== $confirmPassword) {
            header("Location: " . route('password.reset', ['token' => $token, 'error' => 'mismatch']));
            exit();
        }

        $user = User::findUserByResetToken($token);
        if (!$user) {
            header('Location: ' . route('password.forgot', ['error' => 'invalid_token']));
            exit();
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        User::updatePasswordById($user['id'], $hashedPassword);
        
        // Invalidate the token after use
        User::savePasswordResetToken($user['email'], null);

        header('Location: ' . route('login', ['status' => 'password_reset']));
        exit();
    }
}