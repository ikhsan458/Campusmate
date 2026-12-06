<?php
$pageTitle = 'Daftar Akun Baru';
require_once __DIR__ . '/../layouts/header.php';
$flash = Session::getFlash();
$old = $oldData ?? [];
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="text-center mb-4">
                <a class="navbar-brand justify-content-center mb-2" href="index.php?page=landing">
                    <span class="brand-badge"><i class="bi bi-mortarboard-fill"></i></span>
                    <span class="fs-3">Campus<strong style="color: var(--primary-blue);">Mate</strong></span>
                </a>
                <p class="text-secondary small">Buat akun asisten akademik pribadimu</p>
            </div>

            <div class="card-cm p-4 p-md-5">
                <?php if ($flash): ?>
                    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
                        <?= $flash['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="index.php?page=register" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Misal: Ahmad Fauzi" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="nama@mahasiswa.ac.id" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                        <div class="form-text">Gunakan email yang valid untuk identifikasi akun.</div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="nim" class="form-label fw-medium">NIM (Nomor Induk Mahasiswa)</label>
                            <input type="text" class="form-control" id="nim" name="nim" placeholder="Misal: 2201010199" value="<?= htmlspecialchars($old['nim'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="semester" class="form-label fw-medium">Semester Saat Ini</label>
                            <select class="form-select" id="semester" name="semester">
                                <?php for ($s = 1; $s <= 14; $s++): ?>
                                    <option value="<?= $s ?>" <?= ($old['semester'] ?? 1) == $s ? 'selected' : '' ?>>Semester <?= $s ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="study_program" class="form-label fw-medium">Program Studi / Jurusan</label>
                        <input type="text" class="form-control" id="study_program" name="study_program" placeholder="Misal: Teknik Informatika" value="<?= htmlspecialchars($old['study_program'] ?? '') ?>">
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-medium">Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control border-end-0" id="password" name="password" placeholder="Min. 6 karakter" required minlength="6">
                                <button class="btn btn-outline-secondary border-start-0 toggle-password" type="button" data-target="password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_password" class="form-label fw-medium">Ulangi Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control border-end-0" id="confirm_password" name="confirm_password" placeholder="Ulangi kata sandi" required minlength="6">
                                <button class="btn btn-outline-secondary border-start-0 toggle-password" type="button" data-target="confirm_password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cm-primary w-100 py-2 mb-3 shadow-sm">
                        Daftar Akun CampusMate <i class="bi bi-person-plus ms-1"></i>
                    </button>
                </form>

                <div class="text-center pt-2 border-top">
                    <p class="text-muted small mb-0">
                        Sudah punya akun? <a href="index.php?page=login" class="fw-semibold text-primary text-decoration-none">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
