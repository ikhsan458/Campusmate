<?php
/**
 * CampusMate - Front Controller & Application Router
 * Entry point untuk seluruh permintaan web
 */

require_once __DIR__ . '/../app/helpers/Session.php';
require_once __DIR__ . '/../app/helpers/Auth.php';
require_once __DIR__ . '/../app/helpers/Validator.php';

// Inisialisasi Session
Session::start();

// Inisialisasi Controllers
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/DashboardController.php';
require_once __DIR__ . '/../app/controllers/ScheduleController.php';
require_once __DIR__ . '/../app/controllers/TaskController.php';
require_once __DIR__ . '/../app/controllers/ProfileController.php';

// Baca parameter halaman, default ke landing jika belum login, atau dashboard jika sudah login
$defaultPage = Auth::check() ? 'dashboard' : 'landing';
$page = $_GET['page'] ?? $defaultPage;
$action = $_GET['action'] ?? null;

switch ($page) {
    case 'landing':
        if (Auth::check()) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        require_once __DIR__ . '/../views/landing.php';
        break;

    // --- AUTENTIKASI ---
    case 'login':
        $authController = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->login();
        } else {
            $authController->showLogin();
        }
        break;

    case 'register':
        $authController = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->register();
        } else {
            $authController->showRegister();
        }
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    // --- DASHBOARD ---
    case 'dashboard':
        (new DashboardController())->index();
        break;

    // --- JADWAL PERKULIAHAN ---
    case 'schedules':
        (new ScheduleController())->index();
        break;

    case 'schedules-create':
        $scheduleController = new ScheduleController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $scheduleController->store();
        } else {
            $scheduleController->showCreate();
        }
        break;

    case 'schedules-detail':
        (new ScheduleController())->detail();
        break;

    case 'schedules-edit':
        $scheduleController = new ScheduleController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $scheduleController->update();
        } else {
            $scheduleController->showEdit();
        }
        break;

    case 'schedules-delete':
        (new ScheduleController())->delete();
        break;

    // --- TUGAS AKADEMIK ---
    case 'tasks':
        (new TaskController())->index();
        break;

    case 'tasks-create':
        $taskController = new TaskController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $taskController->store();
        } else {
            $taskController->showCreate();
        }
        break;

    case 'tasks-edit':
        $taskController = new TaskController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $taskController->update();
        } else {
            $taskController->showEdit();
        }
        break;

    case 'tasks-toggle':
        (new TaskController())->toggleStatus();
        break;

    case 'tasks-delete':
        (new TaskController())->delete();
        break;

    // --- PROFIL ---
    case 'profile':
        $profileController = new ProfileController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'change_password') {
                $profileController->changePassword();
            } else {
                $profileController->update();
            }
        } else {
            $profileController->index();
        }
        break;

    default:
        // 404 Not Found fallback
        http_response_code(404);
        require_once __DIR__ . '/../views/landing.php';
        break;
}
