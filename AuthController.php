<?php
/**
 * CampusMate - AuthController
 * Menangani Registrasi, Login, Logout, dan Session Security
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Validator.php';

class AuthController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin(): void {
        Auth::requireGuest();
        require_once __DIR__ . '/../../views/auth/login.php';
    }

    public function login(): void {
        Auth::requireGuest();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            Session::setFlash('danger', 'Email dan kata sandi wajib diisi.');
            require_once __DIR__ . '/../../views/auth/login.php';
            return;
        }

        if (!Validator::validateEmail($email)) {
            Session::setFlash('danger', 'Format alamat email tidak valid.');
            require_once __DIR__ . '/../../views/auth/login.php';
            return;
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            Session::setFlash('danger', 'Email atau kata sandi salah. Silakan coba lagi.');
            require_once __DIR__ . '/../../views/auth/login.php';
            return;
        }

        // Sukses login
        Auth::login($user);
        Session::setFlash('success', 'Selamat datang kembali, ' . htmlspecialchars($user['name']) . '!');
        header('Location: index.php?page=dashboard');
        exit;
    }

    public function showRegister(): void {
        Auth::requireGuest();
        require_once __DIR__ . '/../../views/auth/register.php';
    }

    public function register(): void {
        Auth::requireGuest();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=register');
            exit;
        }

        $name          = Validator::sanitize($_POST['name'] ?? '');
        $email         = trim($_POST['email'] ?? '');
        $nim           = Validator::sanitize($_POST['nim'] ?? '');
        $studyProgram  = Validator::sanitize($_POST['study_program'] ?? '');
        $semester      = (int)($_POST['semester'] ?? 1);
        $password      = $_POST['password'] ?? '';
        $confirmPass   = $_POST['confirm_password'] ?? '';

        $errors = [];

        if (empty($name)) {
            $errors[] = 'Nama lengkap wajib diisi.';
        }

        if (empty($email) || !Validator::validateEmail($email)) {
            $errors[] = 'Alamat email wajib diisi dengan format valid.';
        } elseif ($this->userModel->emailExists($email)) {
            $errors[] = 'Alamat email sudah terdaftar. Silakan gunakan email lain atau masuk.';
        }

        if (strlen($password) < 6) {
            $errors[] = 'Kata sandi minimal 6 karakter.';
        }

        if ($password !== $confirmPass) {
            $errors[] = 'Konfirmasi kata sandi tidak cocok.';
        }

        if (!empty($errors)) {
            Session::setFlash('danger', implode('<br>', $errors));
            $oldData = [
                'name'          => $name,
                'email'         => $email,
                'nim'           => $nim,
                'study_program' => $studyProgram,
                'semester'      => $semester
            ];
            require_once __DIR__ . '/../../views/auth/register.php';
            return;
        }

        // Hash password dengan algoritma BCRYPT (standar PHP modern)
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $userId = $this->userModel->create([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => $passwordHash,
            'nim'           => $nim,
            'study_program' => $studyProgram,
            'semester'      => $semester,
        ]);

        if ($userId) {
            $newUser = $this->userModel->findById($userId);
            Auth::login($newUser);
            Session::setFlash('success', 'Akun berhasil dibuat! Selamat datang di CampusMate.');
            header('Location: index.php?page=dashboard');
            exit;
        } else {
            Session::setFlash('danger', 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.');
            require_once __DIR__ . '/../../views/auth/register.php';
        }
    }

    public function logout(): void {
        Auth::logout();
        Session::start();
        Session::setFlash('info', 'Anda telah berhasil keluar dari akun.');
        header('Location: index.php?page=login');
        exit;
    }
}
