<?php
/**
 * CampusMate - TaskController
 * Manajemen Tugas Mahasiswa (CRUD, Filter Status & Prioritas, Deadline Tracking, Quick Toggle)
 */

require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Schedule.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Validator.php';

class TaskController {
    private Task $taskModel;
    private Schedule $scheduleModel;

    public function __construct() {
        Auth::requireAuth();
        $this->taskModel = new Task();
        $this->scheduleModel = new Schedule();
    }

    public function index(): void {
        $userId = Auth::id();
        $statusFilter   = $_GET['status'] ?? 'Semua';
        $priorityFilter = $_GET['priority'] ?? 'Semua';
        $search         = trim($_GET['search'] ?? '');
        $sort           = $_GET['sort'] ?? 'deadline_asc';

        $tasks = $this->taskModel->getAllByUser($userId, $statusFilter, $priorityFilter, $search, $sort);
        $taskStats = $this->taskModel->getStatsByUser($userId);

        require_once __DIR__ . '/../../views/tasks/index.php';
    }

    public function showCreate(): void {
        $userId = Auth::id();
        $courses = $this->scheduleModel->getAllByUser($userId);
        $prefilledCourse = Validator::sanitize($_GET['course_name'] ?? '');

        // Default deadline: besok jam 23:59
        $defaultDeadline = date('Y-m-d\TH:i', strtotime('+1 day 23:59'));

        require_once __DIR__ . '/../../views/tasks/create.php';
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=tasks');
            exit;
        }

        $userId      = Auth::id();
        $courseName  = Validator::sanitize($_POST['course_name'] ?? '');
        $title       = Validator::sanitize($_POST['title'] ?? '');
        $description = Validator::sanitize($_POST['description'] ?? '');
        $deadline    = $_POST['deadline'] ?? '';
        $priority    = $_POST['priority'] ?? 'Sedang';
        $status      = $_POST['status'] ?? 'Belum dikerjakan';

        $errors = [];
        if (empty($title)) $errors[] = 'Judul tugas wajib diisi.';
        if (empty($courseName)) $errors[] = 'Mata kuliah wajib dipilih atau diisi.';
        if (empty($deadline) || !Validator::validateDateTime($deadline)) {
            $errors[] = 'Format tenggat waktu (deadline) tidak valid.';
        }
        if (!Validator::validatePriority($priority)) {
            $errors[] = 'Pilihan prioritas tugas tidak valid.';
        }
        if (!Validator::validateStatus($status)) {
            $errors[] = 'Pilihan status tugas tidak valid.';
        }

        if (!empty($errors)) {
            Session::setFlash('danger', implode('<br>', $errors));
            $courses = $this->scheduleModel->getAllByUser($userId);
            $oldData = compact('courseName', 'title', 'description', 'deadline', 'priority', 'status');
            require_once __DIR__ . '/../../views/tasks/create.php';
            return;
        }

        // Format deadline to standard SQL datetime
        $formattedDeadline = date('Y-m-d H:i:s', strtotime($deadline));

        $id = $this->taskModel->create([
            'user_id'     => $userId,
            'course_name' => $courseName,
            'title'       => $title,
            'description' => $description,
            'deadline'    => $formattedDeadline,
            'priority'    => $priority,
            'status'      => $status,
        ]);

        if ($id) {
            Session::setFlash('success', 'Tugas berhasil ditambahkan ke daftar!');
            header('Location: index.php?page=tasks');
            exit;
        } else {
            Session::setFlash('danger', 'Gagal menyimpan tugas.');
            require_once __DIR__ . '/../../views/tasks/create.php';
        }
    }

    public function showEdit(): void {
        $userId = Auth::id();
        $id = (int)($_GET['id'] ?? 0);

        $task = $this->taskModel->getByIdAndUser($id, $userId);
        if (!$task) {
            Session::setFlash('danger', 'Tugas tidak ditemukan atau bukan milik akun Anda.');
            header('Location: index.php?page=tasks');
            exit;
        }

        $courses = $this->scheduleModel->getAllByUser($userId);
        require_once __DIR__ . '/../../views/tasks/edit.php';
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=tasks');
            exit;
        }

        $userId      = Auth::id();
        $id          = (int)($_POST['id'] ?? 0);
        $courseName  = Validator::sanitize($_POST['course_name'] ?? '');
        $title       = Validator::sanitize($_POST['title'] ?? '');
        $description = Validator::sanitize($_POST['description'] ?? '');
        $deadline    = $_POST['deadline'] ?? '';
        $priority    = $_POST['priority'] ?? 'Sedang';
        $status      = $_POST['status'] ?? 'Belum dikerjakan';

        // Validasi kepemilikan
        $task = $this->taskModel->getByIdAndUser($id, $userId);
        if (!$task) {
            Session::setFlash('danger', 'Akses ditolak. Tugas tidak valid.');
            header('Location: index.php?page=tasks');
            exit;
        }

        $errors = [];
        if (empty($title)) $errors[] = 'Judul tugas wajib diisi.';
        if (empty($courseName)) $errors[] = 'Mata kuliah wajib dipilih atau diisi.';
        if (empty($deadline) || !Validator::validateDateTime($deadline)) {
            $errors[] = 'Format tenggat waktu (deadline) tidak valid.';
        }
        if (!Validator::validatePriority($priority)) {
            $errors[] = 'Pilihan prioritas tugas tidak valid.';
        }
        if (!Validator::validateStatus($status)) {
            $errors[] = 'Pilihan status tugas tidak valid.';
        }

        if (!empty($errors)) {
            Session::setFlash('danger', implode('<br>', $errors));
            $courses = $this->scheduleModel->getAllByUser($userId);
            $task = array_merge($task, compact('courseName', 'title', 'description', 'deadline', 'priority', 'status'));
            require_once __DIR__ . '/../../views/tasks/edit.php';
            return;
        }

        $formattedDeadline = date('Y-m-d H:i:s', strtotime($deadline));

        $success = $this->taskModel->update($id, $userId, [
            'course_name' => $courseName,
            'title'       => $title,
            'description' => $description,
            'deadline'    => $formattedDeadline,
            'priority'    => $priority,
            'status'      => $status,
        ]);

        if ($success) {
            Session::setFlash('success', 'Tugas berhasil diperbarui!');
            header('Location: index.php?page=tasks');
            exit;
        } else {
            Session::setFlash('danger', 'Gagal memperbarui data tugas.');
            require_once __DIR__ . '/../../views/tasks/edit.php';
        }
    }

    public function toggleStatus(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=tasks');
            exit;
        }

        $userId = Auth::id();
        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if (!Validator::validateStatus($status)) {
            Session::setFlash('danger', 'Status tidak valid.');
            header('Location: index.php?page=tasks');
            exit;
        }

        $task = $this->taskModel->getByIdAndUser($id, $userId);
        if (!$task) {
            Session::setFlash('danger', 'Tugas tidak ditemukan.');
            header('Location: index.php?page=tasks');
            exit;
        }

        $this->taskModel->updateStatus($id, $userId, $status);
        Session::setFlash('success', 'Status tugas "' . htmlspecialchars($task['title']) . '" diubah menjadi ' . htmlspecialchars($status));

        $redirect = $_POST['redirect'] ?? 'tasks';
        if ($redirect === 'dashboard') {
            header('Location: index.php?page=dashboard');
        } else {
            header('Location: index.php?page=tasks');
        }
        exit;
    }

    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=tasks');
            exit;
        }

        $userId = Auth::id();
        $id = (int)($_POST['id'] ?? 0);

        $task = $this->taskModel->getByIdAndUser($id, $userId);
        if (!$task) {
            Session::setFlash('danger', 'Tugas tidak ditemukan atau akses ditolak.');
            header('Location: index.php?page=tasks');
            exit;
        }

        $this->taskModel->delete($id, $userId);
        Session::setFlash('success', 'Tugas berhasil dihapus dari daftar.');
        header('Location: index.php?page=tasks');
        exit;
    }
}
