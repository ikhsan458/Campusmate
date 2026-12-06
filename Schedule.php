<?php
/**
 * CampusMate - Schedule Model
 * Menangani operasi CRUD dan filter jadwal perkuliahan
 */

require_once __DIR__ . '/../config/database.php';

class Schedule {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAllByUser(int $userId, ?string $dayFilter = null, ?string $search = null): array {
        $sql = "SELECT * FROM schedules WHERE user_id = :user_id";
        $params = ['user_id' => $userId];

        if (!empty($dayFilter) && $dayFilter !== 'Semua') {
            $sql .= " AND day_of_week = :day";
            $params['day'] = $dayFilter;
        }

        if (!empty($search)) {
            $sql .= " AND (course_name LIKE :search OR lecturer LIKE :search OR room LIKE :search)";
            $params['search'] = "%{$search}%";
        }

        // Urutkan berdasarkan urutan hari dalam seminggu lalu jam mulai
        $sql .= " ORDER BY 
            CASE day_of_week 
                WHEN 'Senin' THEN 1 
                WHEN 'Selasa' THEN 2 
                WHEN 'Rabu' THEN 3 
                WHEN 'Kamis' THEN 4 
                WHEN 'Jumat' THEN 5 
                WHEN 'Sabtu' THEN 6 
                WHEN 'Minggu' THEN 7 
                ELSE 8 
            END ASC, 
            start_time ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getTodayByUser(int $userId, string $dayOfWeek, string $currentDate): array {
        // Cek berdasarkan hari yang sama atau tanggal spesifik
        $sql = "SELECT * FROM schedules 
                WHERE user_id = :user_id 
                AND (day_of_week = :day_of_week OR schedule_date = :current_date)
                ORDER BY start_time ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id'      => $userId,
            'day_of_week'  => $dayOfWeek,
            'current_date' => $currentDate
        ]);
        return $stmt->fetchAll();
    }

    public function getByIdAndUser(int $id, int $userId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM schedules WHERE id = :id AND user_id = :user_id LIMIT 1");
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare("INSERT INTO schedules 
            (user_id, course_name, lecturer, schedule_date, day_of_week, start_time, end_time, room, description) 
            VALUES (:user_id, :course_name, :lecturer, :schedule_date, :day_of_week, :start_time, :end_time, :room, :description)");
        
        $stmt->execute([
            'user_id'       => $data['user_id'],
            'course_name'   => $data['course_name'],
            'lecturer'      => $data['lecturer'],
            'schedule_date' => $data['schedule_date'],
            'day_of_week'   => $data['day_of_week'],
            'start_time'    => $data['start_time'],
            'end_time'      => $data['end_time'],
            'room'          => $data['room'],
            'description'   => $data['description'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $data): bool {
        $stmt = $this->db->prepare("UPDATE schedules SET 
            course_name = :course_name,
            lecturer = :lecturer,
            schedule_date = :schedule_date,
            day_of_week = :day_of_week,
            start_time = :start_time,
            end_time = :end_time,
            room = :room,
            description = :description
            WHERE id = :id AND user_id = :user_id");

        return $stmt->execute([
            'id'            => $id,
            'user_id'       => $userId,
            'course_name'   => $data['course_name'],
            'lecturer'      => $data['lecturer'],
            'schedule_date' => $data['schedule_date'],
            'day_of_week'   => $data['day_of_week'],
            'start_time'    => $data['start_time'],
            'end_time'      => $data['end_time'],
            'room'          => $data['room'],
            'description'   => $data['description'] ?? null,
        ]);
    }

    public function delete(int $id, int $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM schedules WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function countByUser(int $userId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM schedules WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        return (int)$stmt->fetchColumn();
    }
}
