@echo off
title CampusMate - Academic Assistant
echo ===================================================
echo     CAMPUSMATE - ASISTEN AKADEMIK MAHASISWA
echo ===================================================
echo.

cd /d "%~dp0"

:: 1. Cek apakah PHP tersedia di sistem
where php >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    echo [OK] PHP 8.3 terdeteksi di sistem.
    echo Memuat konfigurasi database pdo_sqlite dan pdo_mysql...
    echo Menjalankan PHP Server di http://localhost:8000...
    echo.
    echo Jangan tutup jendela ini selama menggunakan aplikasi.
    echo.
    start http://localhost:8000
    php -c php.ini -S localhost:8000 -t public
    goto end
)

:: 2. Jika PHP belum terdeteksi, gunakan Node.js runner otomatis
where node >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    echo [OK] Node.js terdeteksi di sistem.
    echo Menjalankan CampusMate Local Server di port 8000...
    start http://localhost:8000
    node server.js
    goto end
)

:: 3. Jika keduanya belum ada
echo [PERINGATAN] PHP dan Node.js belum terdeteksi di PATH sistem Anda.
echo Silakan pasang XAMPP dari https://www.apachefriends.org
echo.
pause

:end
