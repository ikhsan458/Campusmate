<?php
/**
 * CampusMate - Authentication Helper
 */

require_once __DIR__ . '/Session.php';

class Auth {
    public static function check(): bool {
        Session::start();
        return !empty($_SESSION['user_id']);
    }

    public static function user(): ?array {
        Session::start();
        if (!self::check()) {
            return null;
        }
        return [
            'id'            => $_SESSION['user_id'] ?? null,
            'name'          => $_SESSION['user_name'] ?? 'Mahasiswa',
            'email'         => $_SESSION['user_email'] ?? '',
            'nim'           => $_SESSION['user_nim'] ?? '',
            'study_program' => $_SESSION['user_study_program'] ?? '',
            'semester'      => $_SESSION['user_semester'] ?? 1,
        ];
    }

    public static function id(): ?int {
        Session::start();
        return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    }

    public static function login(array $user): void {
        Session::start();
        session_regenerate_id(true); // Hindari session fixation (BAB VII)
        $_SESSION['user_id']            = (int)$user['id'];
        $_SESSION['user_name']          = $user['name'];
        $_SESSION['user_email']         = $user['email'];
        $_SESSION['user_nim']           = $user['nim'] ?? '';
        $_SESSION['user_study_program'] = $user['study_program'] ?? '';
        $_SESSION['user_semester']      = $user['semester'] ?? 1;
    }

    public static function logout(): void {
        Session::destroy();
    }

    public static function requireAuth(): void {
        if (!self::check()) {
            Session::setFlash('warning', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
            header('Location: index.php?page=login');
            exit;
        }
    }

    public static function requireGuest(): void {
        if (self::check()) {
            header('Location: index.php?page=dashboard');
            exit;
        }
    }
}
