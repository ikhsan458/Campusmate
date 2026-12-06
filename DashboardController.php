<?php
/**
 * CampusMate - DashboardController
 * Menampilkan ringkasan jadwal hari ini, tugas terdekat, metrik akademik, dan pengingat
 */

require_once __DIR__ . '/../models/Schedule.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Validator.php';

class DashboardController {
    private Schedule $scheduleModel;
    private Task $taskModel;

    public function __construct() {
        Auth::requireAuth();
        $this->scheduleModel = new Schedule();
        $this->taskModel = new Task();
    }

    public function index(): void {
        $userId = Auth::id();
        $user = Auth::user();

        $todayDate = date('Y-m-d');
        $dayOfWeek = Validator::dayFromDate($todayDate);

        // Ambil jadwal hari ini
        $todaySchedules = $this->scheduleModel->getTodayByUser($userId, $dayOfWeek, $todayDate);

        // Ambil tugas terdekat (belum selesai)
        $upcomingTasks = $this->taskModel->getUpcomingByUser($userId, 5);

        // Statistik tugas
        $taskStats = $this->taskModel->getStatsByUser($userId);

        // Total jadwal aktif
        $totalSchedules = $this->scheduleModel->countByUser($userId);

        // Notifikasi / Pengingat In-App (BAB III 3.1 & BAB IV 4.2)
        $reminders = [];

        if (!empty($todaySchedules)) {
            $reminders[] = [
                'type' => 'info',
                'title' => 'Jadwal Kuliah Hari Ini',
                'message' => 'Kamu memiliki ' . count($todaySchedules) . ' perkuliahan hari ini (' . $dayOfWeek . '). Jangan lupa persiapkan materi!'
            ];
        }

        if ($taskStats['due_soon'] > 0) {
            $reminders[] = [
                'type' => 'warning',
                'title' => 'Tenggat Waktu Mendekati!',
                'message' => 'Ada ' . $taskStats['due_soon'] . ' tugas yang harus diselesaikan dalam waktu kurang dari 48 jam.'
            ];
        }

        if ($taskStats['overdue'] > 0) {
            $reminders[] = [
                'type' => 'danger',
                'title' => 'Tugas Terlambat!',
                'message' => 'Terdapat ' . $taskStats['overdue'] . ' tugas yang telah melewati tenggat waktu (deadline).'
            ];
        }

        // Tentukan salam waktu (Pagi/Siang/Sore/Malam)
        $hour = (int)date('H');
        if ($hour >= 5 && $hour < 11) {
            $greeting = 'Selamat Pagi';
        } elseif ($hour >= 11 && $hour < 15) {
            $greeting = 'Selamat Siang';
        } elseif ($hour >= 15 && $hour < 18) {
            $greeting = 'Selamat Sore';
        } else {
            $greeting = 'Selamat Malam';
        }

        $formattedToday = Validator::formatIndonesianDate($todayDate);

        require_once __DIR__ . '/../../views/dashboard/index.php';
    }
}
