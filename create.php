<?php
$pageTitle = 'Tambah Tugas Baru';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';
$flash = Session::getFlash();
$old = $oldData ?? [];
?>

<div class="container container-content py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="h2 mb-1">Tambah Tugas Akademik</h1>
                    <p class="text-secondary mb-0">Catat tugas, tenggat waktu, dan tingkat prioritas pengerjaan.</p>
                </div>
                <a href="index.php?page=tasks" class="btn btn-cm-outline btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-cm p-4 p-md-5">
                <?php if ($flash): ?>
                    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show mb-4" role="alert">
                        <?= $flash['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="index.php?page=tasks-create" method="POST">
                    <div class="mb-3">
                        <label for="course_name" class="form-label fw-semibold">Mata Kuliah <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input list="courses_list" class="form-control" id="course_name" name="course_name" 
                                   placeholder="Pilih atau ketik nama mata kuliah..." 
                                   value="<?= htmlspecialchars($old['courseName'] ?? $prefilledCourse) ?>" required autofocus>
                            <datalist id="courses_list">
                                <?php foreach ($courses as $c): ?>
                                    <option value="<?= htmlspecialchars($c['course_name']) ?>"><?= htmlspecialchars($c['lecturer']) ?></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        <div class="form-text small">Anda dapat memilih dari jadwal yang sudah ada atau mengetikkan mata kuliah baru.</div>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Judul / Nama Tugas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Misal: Makalah Bab 3 atau Laporan Praktikum" value="<?= htmlspecialchars($old['title'] ?? '') ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="deadline" class="form-label fw-semibold">Tenggat Waktu (Deadline) <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="deadline" name="deadline" value="<?= htmlspecialchars($old['deadline'] ?? $defaultDeadline) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="priority" class="form-label fw-semibold">Prioritas <span class="text-danger">*</span></label>
                            <select class="form-select" id="priority" name="priority" required>
                                <option value="Tinggi" <?= ($old['priority'] ?? '') === 'Tinggi' ? 'selected' : '' ?>>Tinggi 🔴</option>
                                <option value="Sedang" <?= ($old['priority'] ?? 'Sedang') === 'Sedang' ? 'selected' : '' ?>>Sedang 🟡</option>
                                <option value="Rendah" <?= ($old['priority'] ?? '') === 'Rendah' ? 'selected' : '' ?>>Rendah 🟢</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="status" class="form-label fw-semibold">Status Awal</label>
                            <select class="form-select" id="status" name="status">
                                <option value="Belum dikerjakan" <?= ($old['status'] ?? 'Belum dikerjakan') === 'Belum dikerjakan' ? 'selected' : '' ?>>Belum dikerjakan</option>
                                <option value="Sedang dikerjakan" <?= ($old['status'] ?? '') === 'Sedang dikerjakan' ? 'selected' : '' ?>>Sedang dikerjakan</option>
                                <option value="Selesai" <?= ($old['status'] ?? '') === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Deskripsi / Petunjuk Pengerjaan</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Format pengumpulan (PDF/Docx), batas halaman, link referensi, dll..."><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php?page=tasks" class="btn btn-cm-outline">Batal</a>
                        <button type="submit" class="btn btn-cm-primary px-4 shadow-sm">
                            <i class="bi bi-save me-1"></i> Simpan Tugas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
require_once __DIR__ . '/../layouts/bottom_nav.php'; 
require_once __DIR__ . '/../layouts/footer.php'; 
?>
