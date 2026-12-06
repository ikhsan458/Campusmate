<?php
$pageTitle = 'Masuk ke Akun';
require_once __DIR__ . '/../layouts/header.php';
$flash = Session::getFlash();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="text-center mb-4">
                <a class="navbar-brand justify-content-center mb-2" href="index.php?page=landing">
                    <span class="brand-badge"><i class="bi bi-mortarboard-fill"></i></span>
                    <span class="fs-3">Campus<strong style="color: var(--primary-blue);">Mate</strong></span>
                </a>
                <p class="text-secondary small">Masukkan email dan kata sandi akun akademikmu</p>
            </div>

            <div class="card-cm p-4 p-md-5">
                <?php if ($flash): ?>
                    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
                        <?= $flash['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="index.php?page=login" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" class="form-control border-start-0" id="email" name="email" placeholder="nama@mahasiswa.ac.id" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label fw-medium mb-0">Kata Sandi</label>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" class="form-control border-start-0 border-end-0" id="password" name="password" placeholder="••••••••" required>
                            <button class="btn btn-outline-secondary border-start-0 toggle-password" type="button" data-target="password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cm-primary w-100 py-2 mb-3 shadow-sm">
                        Masuk ke Dashboard <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>

                    <!-- Demo 1-Click Fill Button (Sangat praktis untuk demonstrasi/evaluasi tugas) -->
                    <div class="p-3 bg-light rounded-3 text-center mb-3 border">
                        <small class="text-muted d-block mb-2">Ingin coba langsung tanpa registrasi?</small>
                        <button type="button" id="btnFillDemo" class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                            <i class="bi bi-magic me-1"></i> Isi Akun Demo Mahasiswa
                        </button>
                    </div>
                </form>

                <div class="text-center pt-2 border-top">
                    <p class="text-muted small mb-0">
                        Belum memiliki akun? <a href="index.php?page=register" class="fw-semibold text-primary text-decoration-none">Daftar sekarang</a>
                    </p>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="index.php?page=landing" class="text-secondary small text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
