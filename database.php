<?php
/**
 * CampusMate - Database Configuration
 * Menggunakan PDO dengan Prepared Statements sesuai standar keamanan (BAB VII Proposal)
 */

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            // Konfigurasi MySQL default (XAMPP / Localhost)
            $dbDriver = getenv('DB_DRIVER') ?: 'mysql';
            $dbHost   = getenv('DB_HOST') ?: '127.0.0.1';
            $dbPort   = getenv('DB_PORT') ?: '3306';
            $dbName   = getenv('DB_NAME') ?: 'campusmate';
            $dbUser   = getenv('DB_USER') ?: 'root';
            $dbPass   = getenv('DB_PASS') ?: '';

            if ($dbDriver === 'mysql') {
                try {
                    $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
                    self::$instance = new PDO($dsn, $dbUser, $dbPass, [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]);
                    return self::$instance;
                } catch (PDOException $e) {
                    // Jika MySQL belum dibuat atau offline, periksa apakah database belum ada
                    try {
                        $dsnInit = "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4";
                        $initPdo = new PDO($dsnInit, $dbUser, $dbPass, [
                            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                        ]);
                        $initPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                        
                        $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
                        self::$instance = new PDO($dsn, $dbUser, $dbPass, [
                            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                            PDO::ATTR_EMULATE_PREPARES   => false,
                        ]);
                        self::autoMigrateMySQL(self::$instance);
                        return self::$instance;
                    } catch (PDOException $ex) {
                        // Jika MySQL tidak aktif sama sekali, gunakan fallback SQLite lokal agar aplikasi tetap langsung jalan
                        self::$instance = self::getSqliteConnection();
                        return self::$instance;
                    }
                }
            } else {
                self::$instance = self::getSqliteConnection();
            }
        }

        return self::$instance;
    }

    private static function getSqliteConnection(): PDO {
        $sqlitePath = __DIR__ . '/../../database/campusmate.sqlite';
        $needsMigration = !file_exists($sqlitePath) || filesize($sqlitePath) === 0;

        $pdo = new PDO("sqlite:" . $sqlitePath, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec("PRAGMA foreign_keys = ON;");

        if ($needsMigration) {
            self::autoMigrateSQLite($pdo);
        }

        return $pdo;
    }

    private static function autoMigrateMySQL(PDO $pdo): void {
        $sqlPath = __DIR__ . '/../../database/schema.sql';
        if (file_exists($sqlPath)) {
            $sql = file_get_contents($sqlPath);
            $pdo->exec($sql);
        }
    }

    private static function autoMigrateSQLite(PDO $pdo): void {
        $schemaPath = __DIR__ . '/../../database/schema_sqlite.sql';
        if (file_exists($schemaPath)) {
            $sql = file_get_contents($schemaPath);
            $pdo->exec($sql);

            // Seed user demo
            $hash = password_hash('password123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, nim, study_program, semester) 
                                   VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute(['Ahmad Fauzi', 'mahasiswa@campusmate.id', $hash, '2201010199', 'Teknik Informatika', 5]);
            $userId = (int)$pdo->lastInsertId();

            // Seed schedules
            $today = date('Y-m-d');
            $tomorrow = date('Y-m-d', strtotime('+1 day'));
            $next2 = date('Y-m-d', strtotime('+2 day'));
            $next3 = date('Y-m-d', strtotime('+3 day'));

            $schedStmt = $pdo->prepare("INSERT INTO schedules (user_id, course_name, lecturer, schedule_date, day_of_week, start_time, end_time, room, description) 
                                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $schedStmt->execute([$userId, 'Pemrograman Berbasis Web', 'Dr. Ir. Budi Santoso, M.Kom.', $today, 'Senin', '08:00:00', '10:30:00', 'Lab Komputer 3', 'Membahas integrasi arsitektur PHP 8, MySQL, MVC, dan UI responsif.']);
            $schedStmt->execute([$userId, 'Basis Data Lanjut', 'Siti Rahma, S.Kom., M.T.', $today, 'Senin', '13:00:00', '15:30:00', 'Gedung A R.204', 'Query Optimization, Indexing, dan Foreign Key Integrity.']);
            $schedStmt->execute([$userId, 'Rekayasa Perangkat Lunak', 'Hendro Wicaksono, Ph.D.', $tomorrow, 'Selasa', '09:00:00', '11:30:00', 'Gedung C R.301', 'Perancangan Scrum framework & SRS CampusMate.']);
            $schedStmt->execute([$userId, 'Kecerdasan Buatan', 'Prof. Dr. Agus Prasetyo, M.T.', $next2, 'Rabu', '10:00:00', '12:30:00', 'Lab AI & Data Science', 'Materi machine learning algorithms & classification.']);
            $schedStmt->execute([$userId, 'Interaksi Manusia dan Komputer', 'Dewi Lestari, M.Ds.', $next3, 'Kamis', '08:00:00', '10:00:00', 'Studio Desain 2', 'Prinsip UX, affordance, dan perancangan prototipe web.']);

            // Seed tasks
            $taskStmt = $pdo->prepare("INSERT INTO tasks (user_id, course_name, title, description, deadline, priority, status) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?)");
            $taskStmt->execute([$userId, 'Pemrograman Berbasis Web', 'Implementasi Modul Autentikasi & Dashboard', 'Membuat form login, registrasi, session guard, dan tampilan responsive dashboard.', date('Y-m-d H:i:s', strtotime('+1 day 23:59:59')), 'Tinggi', 'Sedang dikerjakan']);
            $taskStmt->execute([$userId, 'Basis Data Lanjut', 'Desain Skema ERD & Normalisasi 3NF', 'Menyusun laporan relasi antar tabel users, schedules, dan tasks beserta foreign key constraints.', date('Y-m-d H:i:s', strtotime('+2 day 17:00:00')), 'Tinggi', 'Belum dikerjakan']);
            $taskStmt->execute([$userId, 'Rekayasa Perangkat Lunak', 'Penyusunan Proposal Proyek CampusMate', 'Menyelesaikan dokumen konsep, rancangan produk, dan estimasi waktu pengerjaan.', date('Y-m-d H:i:s', strtotime('-1 day 12:00:00')), 'Sedang', 'Selesai']);
            $taskStmt->execute([$userId, 'Interaksi Manusia dan Komputer', 'Evaluasi Heuristik UI Mobile', 'Menguji navigasi bottom bar dan color accessibility sesuai pedoman WCAG.', date('Y-m-d H:i:s', strtotime('+4 day 23:59:59')), 'Sedang', 'Belum dikerjakan']);
            $taskStmt->execute([$userId, 'Kecerdasan Buatan', 'Resume Jurnal Paper Machine Learning', 'Membaca artikel IEEE tentang optimasi waktu belajar mahasiswa.', date('Y-m-d H:i:s', strtotime('+7 day 23:59:59')), 'Rendah', 'Belum dikerjakan']);
        }
    }
}
