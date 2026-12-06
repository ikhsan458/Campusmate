<?php
/**
 * CampusMate - ProfileController
 * Pengelolaan Informasi Akun Mahasiswa & Pembaruan Kata Sandi
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Schedule.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Validator.php';

class ProfileController {
    private User $userModel;
    private Schedule $scheduleModel;
    private Task $taskModel;

    public function __construct() {
        Auth::requireAuth();
        $this->userModel = new User();
        $this->scheduleModel = new Schedule();
        $this->taskModel = new Task();
    }

    public function index(): void {
        $userId = Auth::id();
        $user = $this->userModel->findById($userId);

        if (!$user) {
            Auth::logout();
            header('Location: index.php?page=login');
            exit;
        }

        $totalSchedules = $this->scheduleModel->countByUser($userId);
        $taskStats = $this->taskModel->getStatsByUser($userId);

        require_once __DIR__ . '/../../views/profile/index.php';
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=profile');
            exit;
        }

        $userId       = Auth::id();
        $name         = Validator::sanitize($_POST['name'] ?? '');
        $nim          = Validator::sanitize($_POST['nim'] ?? '');
        $studyProgram = Validator::sanitize($_POST['study_program'] ?? '');
        $semester     = (int)($_POST['semester'] ?? 1);

        if (empty($name)) {
            Session::setFlash('danger', 'Nama lengkap tidak boleh kosong.');
            header('Location: index.php?page=profile');
            exit;
        }

        $this->userModel->updateProfile($userId, [
            'name'          => $name,
            'nim'           => $nim,
            'study_program' => $studyProgram,
            'semester'      => $semester,
        ]);

        // Perbarui data di session
        $_SESSION['user_name']          = $name;
        $_SESSION['user_nim']           = $nim;
        $_SESSION['user_study_program'] = $studyProgram;
        $_SESSION['user_semester']      = $semester;

        Session::setFlash('success', 'Profil akademik berhasil diperbarui!');
        header('Location: index.php?page=profile');
        exit;
    }

    public function changePassword(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=profile');
            exit;
        }

        $userId          = Auth::id();
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $user = $this->userModel->findByEmail($_SESSION['user_email'] ?? '');
        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            Session::setFlash('danger', 'Kata sandi saat ini (lama) tidak sesuai.');
            header('Location: index.php?page=profile');
            exit;
        }

        if (strlen($newPassword) < 6) {
            Session::setFlash('danger', 'Kata sandi baru minimal 6 karakter.');
            header('Location: index.php?page=profile');
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            Session::setFlash('danger', 'Konfirmasi kata sandi baru tidak cocok.');
            header('Location: index.php?page=profile');
            exit;
        }

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->userModel->updatePassword($userId, $hash);

        Session::setFlash('success', 'Kata sandi berhasil diubah! Silakan gunakan kata sandi baru untuk masuk berikutnya.');
        header('Location: index.php?page=profile');
        exit;
    }
}
