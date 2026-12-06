<?php
/**
 * CampusMate - User Model
 */

require_once __DIR__ . '/../config/database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT id, name, email, nim, study_program, semester, created_at FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email AND id != :exclude_id LIMIT 1");
            $stmt->execute(['email' => $email, 'exclude_id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
        }
        return (bool)$stmt->fetch();
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password_hash, nim, study_program, semester, created_at) 
                                    VALUES (:name, :email, :password_hash, :nim, :study_program, :semester, NOW())");
        $stmt->execute([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password_hash' => $data['password_hash'],
            'nim'           => $data['nim'] ?? null,
            'study_program' => $data['study_program'] ?? null,
            'semester'      => $data['semester'] ?? 1,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateProfile(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE users SET 
                                    name = :name, 
                                    nim = :nim, 
                                    study_program = :study_program, 
                                    semester = :semester 
                                    WHERE id = :id");
        return $stmt->execute([
            'id'            => $id,
            'name'          => $data['name'],
            'nim'           => $data['nim'] ?? null,
            'study_program' => $data['study_program'] ?? null,
            'semester'      => $data['semester'] ?? 1,
        ]);
    }

    public function updatePassword(int $id, string $newPasswordHash): bool {
        $stmt = $this->db->prepare("UPDATE users SET password_hash = :hash WHERE id = :id");
        return $stmt->execute([
            'id'   => $id,
            'hash' => $newPasswordHash
        ]);
    }
}
