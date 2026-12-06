<?php
/**
 * CampusMate - ScheduleController
 * Manajemen Jadwal Perkuliahan (CRUD, Filter Hari, Validasi Waktu, Detail Jadwal)
 */

require_once __DIR__ . '/../models/Schedule.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Validator.php';

class ScheduleController {
    private Schedule $scheduleModel;
    private Task $taskModel;

    public function __construct() {
        Auth::requireAuth();
        $this->scheduleModel = new Schedule();
        $this->taskModel = new Task();
    }

    public function index(): void {
        $userId = Auth::id();
        $dayFilter = $_GET['day'] ?? 'Semua';
        $search = trim($_GET['search'] ?? '');

        $schedules = $this->scheduleModel->getAllByUser($userId, $dayFilter, $search);

        require_once __DIR__ . '/../../views/schedules/index.php';
    }

    public function showCreate(): void {
        $defaultDate = date('Y-m-d');
        $defaultDay = Validator::dayFromDate($defaultDate);
        require_once __DIR__ . '/../../views/schedules/create.php';
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=schedules');
            exit;
        }

        $userId       = Auth::id();
        $courseName   = Validator::sanitize($_POST['course_name'] ?? '');
        $lecturer     = Validator::sanitize($_POST['lecturer'] ?? '');
        $scheduleDate = $_POST['schedule_date'] ?? date('Y-m-d');
        $dayOfWeek    = Validator::sanitize($_POST['day_of_week'] ?? Validator::dayFromDate($scheduleDate));
        $startTime    = $_POST['start_time'] ?? '';
        $endTime      = $_POST['end_time'] ?? '';
        $room         = Validator::sanitize($_POST['room'] ?? '');
        $description  = Validator::sanitize($_POST['description'] ?? '');

        $errors = [];

        if (empty($courseName)) $errors[] = 'Nama mata kuliah wajib diisi.';
        if (empty($lecturer)) $errors[] = 'Nama dosen pengampu wajib diisi.';
        if (empty($room)) $errors[] = 'Ruang kuliah / lab wajib diisi.';
        if (empty($startTime) || empty($endTime)) {
            $errors[] = 'Waktu mulai dan waktu selesai wajib diisi.';
        } elseif (!Validator::validateTimeOrder($startTime, $endTime)) {
            $errors[] = 'Waktu selesai harus lebih besar daripada waktu mulai.';
        }

        if (!empty($errors)) {
            Session::setFlash('danger', implode('<br>', $errors));
            $oldData = compact('courseName', 'lecturer', 'scheduleDate', 'dayOfWeek', 'startTime', 'endTime', 'room', 'description');
            require_once __DIR__ . '/../../views/schedules/create.php';
            return;
        }

        $id = $this->scheduleModel->create([
            'user_id'       => $userId,
            'course_name'   => $courseName,
            'lecturer'      => $lecturer,
            'schedule_date' => $scheduleDate,
            'day_of_week'   => $dayOfWeek,
            'start_time'    => $startTime,
            'end_time'      => $endTime,
            'room'          => $room,
            'description'   => $description,
        ]);

        if ($id) {
            Session::setFlash('success', 'Jadwal perkuliahan berhasil ditambahkan!');
            header('Location: index.php?page=schedules');
            exit;
        } else {
            Session::setFlash('danger', 'Gagal menyimpan jadwal perkuliahan.');
            require_once __DIR__ . '/../../views/schedules/create.php';
        }
    }

    public function detail(): void {
        $userId = Auth::id();
        $id = (int)($_GET['id'] ?? 0);

        $schedule = $this->scheduleModel->getByIdAndUser($id, $userId);
        if (!$schedule) {
            Session::setFlash('danger', 'Jadwal tidak ditemukan atau bukan milik akun Anda.');
            header('Location: index.php?page=schedules');
            exit;
        }

        // Cari tugas yang terkait dengan mata kuliah ini
        $relatedTasks = $this->taskModel->getByCourseAndUser($schedule['course_name'], $userId);

        require_once __DIR__ . '/../../views/schedules/detail.php';
    }

    public function showEdit(): void {
        $userId = Auth::id();
        $id = (int)($_GET['id'] ?? 0);

        $schedule = $this->scheduleModel->getByIdAndUser($id, $userId);
        if (!$schedule) {
            Session::setFlash('danger', 'Jadwal tidak ditemukan atau bukan milik akun Anda.');
            header('Location: index.php?page=schedules');
            exit;
        }

        require_once __DIR__ . '/../../views/schedules/edit.php';
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=schedules');
            exit;
        }

        $userId       = Auth::id();
        $id           = (int)($_POST['id'] ?? 0);
        $courseName   = Validator::sanitize($_POST['course_name'] ?? '');
        $lecturer     = Validator::sanitize($_POST['lecturer'] ?? '');
        $scheduleDate = $_POST['schedule_date'] ?? date('Y-m-d');
        $dayOfWeek    = Validator::sanitize($_POST['day_of_week'] ?? Validator::dayFromDate($scheduleDate));
        $startTime    = $_POST['start_time'] ?? '';
        $endTime      = $_POST['end_time'] ?? '';
        $room         = Validator::sanitize($_POST['room'] ?? '');
        $description  = Validator::sanitize($_POST['description'] ?? '');

        // Verifikasi kepemilikan data (Bab VII)
        $schedule = $this->scheduleModel->getByIdAndUser($id, $userId);
        if (!$schedule) {
            Session::setFlash('danger', 'Akses ditolak. Jadwal tidak valid.');
            header('Location: index.php?page=schedules');
            exit;
        }

        $errors = [];
        if (empty($courseName)) $errors[] = 'Nama mata kuliah wajib diisi.';
        if (empty($lecturer)) $errors[] = 'Nama dosen pengampu wajib diisi.';
        if (empty($room)) $errors[] = 'Ruang kuliah / lab wajib diisi.';
        if (empty($startTime) || empty($endTime)) {
            $errors[] = 'Waktu mulai dan waktu selesai wajib diisi.';
        } elseif (!Validator::validateTimeOrder($startTime, $endTime)) {
            $errors[] = 'Waktu selesai harus lebih besar daripada waktu mulai.';
        }

        if (!empty($errors)) {
            Session::setFlash('danger', implode('<br>', $errors));
            $schedule = array_merge($schedule, compact('courseName', 'lecturer', 'scheduleDate', 'dayOfWeek', 'startTime', 'endTime', 'room', 'description'));
            require_once __DIR__ . '/../../views/schedules/edit.php';
            return;
        }

        $success = $this->scheduleModel->update($id, $userId, [
            'course_name'   => $courseName,
            'lecturer'      => $lecturer,
            'schedule_date' => $scheduleDate,
            'day_of_week'   => $dayOfWeek,
            'start_time'    => $startTime,
            'end_time'      => $endTime,
            'room'          => $room,
            'description'   => $description,
        ]);

        if ($success) {
            Session::setFlash('success', 'Jadwal perkuliahan berhasil diperbarui!');
            header('Location: index.php?page=schedules-detail&id=' . $id);
            exit;
        } else {
            Session::setFlash('danger', 'Gagal memperbarui jadwal perkuliahan.');
            require_once __DIR__ . '/../../views/schedules/edit.php';
        }
    }

    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=schedules');
            exit;
        }

        $userId = Auth::id();
        $id = (int)($_POST['id'] ?? 0);

        $schedule = $this->scheduleModel->getByIdAndUser($id, $userId);
        if (!$schedule) {
            Session::setFlash('danger', 'Jadwal tidak ditemukan atau akses ditolak.');
            header('Location: index.php?page=schedules');
            exit;
        }

        $this->scheduleModel->delete($id, $userId);
        Session::setFlash('success', 'Jadwal perkuliahan berhasil dihapus.');
        header('Location: index.php?page=schedules');
        exit;
    }
}
