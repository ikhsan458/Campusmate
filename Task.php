<?php
/**
 * CampusMate - Task Model
 * Menangani operasi CRUD, filter status & prioritas, dan metrik tugas mahasiswa
 */

require_once __DIR__ . '/../config/database.php';

class Task {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAllByUser(
        int $userId, 
        ?string $statusFilter = null, 
        ?string $priorityFilter = null, 
        ?string $search = null,
        string $sort = 'deadline_asc'
    ): array {
        $sql = "SELECT * FROM tasks WHERE user_id = :user_id";
        $params = ['user_id' => $userId];

        if (!empty($statusFilter) && $statusFilter !== 'Semua') {
            $sql .= " AND status = :status";
            $params['status'] = $statusFilter;
        }

        if (!empty($priorityFilter) && $priorityFilter !== 'Semua') {
            $sql .= " AND priority = :priority";
            $params['priority'] = $priorityFilter;
        }

        if (!empty($search)) {
            $sql .= " AND (title LIKE :search OR course_name LIKE :search OR description LIKE :search)";
            $params['search'] = "%{$search}%";
        }

        switch ($sort) {
            case 'deadline_desc':
                $sql .= " ORDER BY deadline DESC";
                break;
            case 'priority':
                $sql .= " ORDER BY CASE priority WHEN 'Tinggi' THEN 1 WHEN 'Sedang' THEN 2 WHEN 'Rendah' THEN 3 END ASC, deadline ASC";
                break;
            case 'created':
                $sql .= " ORDER BY created_at DESC";
                break;
            case 'deadline_asc':
            default:
                $sql .= " ORDER BY deadline ASC";
                break;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getUpcomingByUser(int $userId, int $limit = 5): array {
        $sql = "SELECT * FROM tasks 
                WHERE user_id = :user_id 
                AND status != 'Selesai' 
                ORDER BY deadline ASC 
                LIMIT :lim";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByCourseAndUser(string $courseName, int $userId): array {
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE user_id = :user_id AND course_name = :course_name ORDER BY deadline ASC");
        $stmt->execute(['user_id' => $userId, 'course_name' => $courseName]);
        return $stmt->fetchAll();
    }

    public function getByIdAndUser(int $id, int $userId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = :id AND user_id = :user_id LIMIT 1");
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare("INSERT INTO tasks 
            (user_id, course_name, title, description, deadline, priority, status, created_at) 
            VALUES (:user_id, :course_name, :title, :description, :deadline, :priority, :status, NOW())");
        
        $stmt->execute([
            'user_id'     => $data['user_id'],
            'course_name' => $data['course_name'],
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'deadline'    => $data['deadline'],
            'priority'    => $data['priority'] ?? 'Sedang',
            'status'      => $data['status'] ?? 'Belum dikerjakan',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $data): bool {
        $stmt = $this->db->prepare("UPDATE tasks SET 
            course_name = :course_name,
            title = :title,
            description = :description,
            deadline = :deadline,
            priority = :priority,
            status = :status
            WHERE id = :id AND user_id = :user_id");

        return $stmt->execute([
            'id'          => $id,
            'user_id'     => $userId,
            'course_name' => $data['course_name'],
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'deadline'    => $data['deadline'],
            'priority'    => $data['priority'],
            'status'      => $data['status'],
        ]);
    }

    public function updateStatus(int $id, int $userId, string $status): bool {
        $stmt = $this->db->prepare("UPDATE tasks SET status = :status WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([
            'id'      => $id,
            'user_id' => $userId,
            'status'  => $status,
        ]);
    }

    public function delete(int $id, int $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function getStatsByUser(int $userId): array {
        $stmt = $this->db->prepare("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'Belum dikerjakan' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'Sedang dikerjakan' THEN 1 ELSE 0 END) as in_progress,
            SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status != 'Selesai' AND deadline < NOW() THEN 1 ELSE 0 END) as overdue,
            SUM(CASE WHEN status != 'Selesai' AND deadline BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 48 HOUR) THEN 1 ELSE 0 END) as due_soon
            FROM tasks WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        $res = $stmt->fetch();
        return [
            'total'       => (int)($res['total'] ?? 0),
            'pending'     => (int)($res['pending'] ?? 0),
            'in_progress' => (int)($res['in_progress'] ?? 0),
            'completed'   => (int)($res['completed'] ?? 0),
            'overdue'     => (int)($res['overdue'] ?? 0),
            'due_soon'    => (int)($res['due_soon'] ?? 0),
        ];
    }
}
