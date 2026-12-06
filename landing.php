<?php
$pageTitle = 'Teman Terbaik Untuk Perjalanan Akademikmu';
require_once __DIR__ . '/layouts/header.php';
?>

<!-- Landing Navbar -->
<nav class="navbar navbar-expand-lg navbar-campusmate py-3">
    <div class="container">
        <a class="navbar-brand" href="index.php?page=landing">
            <span class="brand-badge"><i class="bi bi-mortarboard-fill"></i></span>
            <span>Campus<strong style="color: var(--primary-blue);">Mate</strong></span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="index.php?page=login" class="btn btn-cm-outline btn-sm px-3">Masuk</a>
            <a href="index.php?page=register" class="btn btn-cm-primary btn-sm px-3">Daftar Akun</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(180deg, #FFFFFF 0%, #F1F5F9 100%);">
    <div class="container py-lg-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <span class="badge px-3 py-2 rounded-pill mb-3" style="background-color: rgba(37, 99, 235, 0.1); color: var(--primary-blue); font-weight: 600;">
                    <i class="bi bi-stars me-1"></i> Asisten Akademik Mahasiswa
                </span>
                <h1 class="display-5 fw-bold mb-3" style="color: var(--dark-blue);">
                    Teman Terbaik untuk Perjalanan Akademikmu.
                </h1>
                <p class="lead text-secondary mb-4" style="font-size: 1.15rem;">
                    Satu platform terpusat untuk mengelola jadwal kuliah, mencatat tugas, memantau tenggat waktu, dan menerima pengingat pintar dalam satu dashboard.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="index.php?page=register" class="btn btn-cm-primary btn-lg px-4 shadow-sm">
                        Mulai Sekarang <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="index.php?page=login" class="btn btn-cm-outline btn-lg px-4">
                        Masuk ke Akun
                    </a>
                </div>
                <div class="mt-4 pt-2 text-muted small d-flex align-items-center gap-3">
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i> Responsif Desktop & Ponsel</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i> Pengingat Otomatis</span>
                </div>
            </div>
            <div class="col-lg-6">
                <!-- Preview Visual Dashboard Mockup Card -->
                <div class="card-cm p-3 shadow-lg" style="border-radius: 20px; background: #FFFFFF; transform: rotate(-1deg);">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary rounded-circle p-2"></span>
                            <span class="badge bg-warning rounded-circle p-2"></span>
                            <span class="badge bg-success rounded-circle p-2"></span>
                            <span class="fw-semibold small ms-2 text-muted">Preview Dashboard CampusMate</span>
                        </div>
                        <span class="badge bg-light text-primary border">MVP v1.0</span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background-color: #EFF6FF;">
                                <small class="text-primary fw-medium">Kuliah Hari Ini</small>
                                <h4 class="fw-bold mb-0 text-dark">2 Kelas</h4>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background-color: #FFFBEB;">
                                <small class="text-warning fw-medium">Tenggat Mendekati</small>
                                <h4 class="fw-bold mb-0 text-dark">3 Tugas</h4>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 mb-2 border" style="background-color: #F8FAFC;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="course-tag mb-1">Teknik Informatika</span>
                                <h6 class="mb-0 fw-semibold">Pemrograman Berbasis Web</h6>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i> 08:00 - 10:30 &bull; Lab Komputer 3</small>
                            </div>
                            <span class="badge-status-sedang px-2 py-1 small">Aktif</span>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 border" style="background-color: #F8FAFC;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-semibold">Desain Skema ERD & Normalisasi</h6>
                                <small class="text-danger"><i class="bi bi-exclamation-circle me-1"></i> Deadline besok, 23:59</small>
                            </div>
                            <span class="badge-priority-tinggi px-2 py-1 small">Prioritas Tinggi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features MVP Grid Section -->
<section class="py-5 bg-white">
    <div class="container py-lg-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <h2 class="fw-bold">Fitur Inti CampusMate</h2>
            <p class="text-secondary">Dirancang spesifik untuk mengatasi masalah jadwal dan tugas yang tersebar di berbagai media.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-cm p-4 h-100">
                    <div class="stat-icon blue mb-3">
                        <i class="bi bi-grid-1x2-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Dashboard Terpusat</h5>
                    <p class="text-secondary mb-0">Lihat rangkuman agenda harian, perkuliahan terdekat, dan daftar tugas penting dalam satu tampilan visual yang bersih.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-cm p-4 h-100">
                    <div class="stat-icon purple mb-3">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Manajemen Jadwal Kuliah</h5>
                    <p class="text-secondary mb-0">Catat dan atur mata kuliah, ruang kelas, nama dosen, serta jam perkuliahan dengan filter hari yang fleksibel.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-cm p-4 h-100">
                    <div class="stat-icon orange mb-3">
                        <i class="bi bi-list-task"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Pelacak Tugas & Deadline</h5>
                    <p class="text-secondary mb-0">Pantau progres pekerjaan akademik dengan filter status (Belum, Sedang, Selesai) dan tingkat prioritas (Tinggi, Sedang, Rendah).</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-cm p-4 h-100">
                    <div class="stat-icon green mb-3">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Pengingat Cerdas (In-App)</h5>
                    <p class="text-secondary mb-0">Dapatkan peringatan otomatis ketika ada perkuliahan hari ini atau tugas dengan tenggat waktu mendesak (< 48 jam).</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-cm p-4 h-100">
                    <div class="stat-icon blue mb-3">
                        <i class="bi bi-phone-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Responsif Mobile & Desktop</h5>
                    <p class="text-secondary mb-0">Antarmuka beradaptasi sempurna dengan bottom navigation di ponsel dan 2-kolom layout di layar laptop/PC.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-cm p-4 h-100">
                    <div class="stat-icon purple mb-3">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Aman & Terisolasi</h5>
                    <p class="text-secondary mb-0">Data akun terlindungi dengan enkripsi password hash dan pemisahan data per user menggunakan prepared statements PDO.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-5" style="background-color: var(--dark-blue); color: #FFFFFF;">
    <div class="container text-center py-4">
        <h2 class="fw-bold text-white mb-3">Siap Mengatur Aktivitas Akademikmu Lebih Rapi?</h2>
        <p class="text-light opacity-75 mb-4" style="max-width: 600px; margin: 0 auto;">
            Daftar sekarang dan nikmati kemudahan mencatat jadwal serta memantau tenggat waktu tugas kuliahmu bersama CampusMate.
        </p>
        <a href="index.php?page=register" class="btn btn-light btn-lg px-4 fw-semibold text-primary rounded-pill shadow">
            Buat Akun Gratis Sekarang
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
