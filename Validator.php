<?php
/**
 * CampusMate - Input Validation & Sanitization Helper
 * Sesuai kebutuhan Bab VI (6.2 Validasi) dan Bab VII (Keamanan & Privasi)
 */

class Validator {
    public static function sanitize(string $data): string {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public static function validateEmail(string $email): bool {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function validateTimeOrder(string $startTime, string $endTime): bool {
        return strtotime($endTime) > strtotime($startTime);
    }

    public static function validatePriority(string $priority): bool {
        return in_array($priority, ['Rendah', 'Sedang', 'Tinggi'], true);
    }

    public static function validateStatus(string $status): bool {
        return in_array($status, ['Belum dikerjakan', 'Sedang dikerjakan', 'Selesai'], true);
    }

    public static function validateDate(string $date): bool {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    public static function validateDateTime(string $datetime): bool {
        // Accepts both 'Y-m-d\TH:i' and 'Y-m-d H:i:s'
        return (bool) strtotime($datetime);
    }

    public static function dayFromDate(string $date): string {
        $days = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu'
        ];
        $timestamp = strtotime($date);
        $englishDay = date('l', $timestamp);
        return $days[$englishDay] ?? 'Senin';
    }

    public static function formatIndonesianDate(string $dateStr, bool $includeTime = false): string {
        $timestamp = strtotime($dateStr);
        if (!$timestamp) return $dateStr;

        $days = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu'
        ];

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $dayName = $days[date('l', $timestamp)] ?? '';
        $dayNum = date('j', $timestamp);
        $monthName = $months[(int)date('n', $timestamp)] ?? '';
        $year = date('Y', $timestamp);

        if ($includeTime) {
            $time = date('H:i', $timestamp);
            return "{$dayName}, {$dayNum} {$monthName} {$year} - {$time} WIB";
        }

        return "{$dayName}, {$dayNum} {$monthName} {$year}";
    }
}
