<?php
$pageTitle = 'Ubah Tugas: ' . htmlspecialchars($task['title']);
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';
$flash = Session::getFlash();

// Convert format datetime-local for input
$deadlineValue = date('Y-m-d\TH:i', strtotime($task['deadline']));
?>

<div class="container container-content py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="h2 mb-1">Ubah Data Tugas</h1>
                    <p class="text-secondary mb-0">Perbarui rincian, status, atau tenggat waktu tugas akademik.</p>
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

                <form action="index.php?page=tasks-edit" method="POST">
                    <input type="hidden" name="id" value="<?= $task['id'] ?>">

                    <div class="mb-3">
                        <label for="course_name" class="form-label fw-semibold">Mata Kuliah <span class="text-danger">*</span></label>
                        <input list="courses_list" class="form-control" id="course_name" name="course_name" value="<?= htmlspecialchars($task['course_name']) ?>" required autofocus>
                        <datalist id="courses_list">
                            <?php foreach ($courses as $c): ?>
                                <option value="<?= htmlspecialchars($c['course_name']) ?>"><?= htmlspecialchars($c['lecturer']) ?></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Judul / Nama Tugas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="deadline" class="form-label fw-semibold">Tenggat Waktu (Deadline) <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="deadline" name="deadline" value="<?= $deadlineValue ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="priority" class="form-label fw-semibold">Prioritas <span class="text-danger">*</span></label>
                            <select class="form-select" id="priority" name="priority" required>
                                <option value="Tinggi" <?= $task['priority'] === 'Tinggi' ? 'selected' : '' ?>>Tinggi 🔴</option>
                                <option value="Sedang" <?= $task['priority'] === 'Sedang' ? 'selected' : '' ?>>Sedang 🟡</option>
                                <option value="Rendah" <?= $task['priority'] === 'Rendah' ? 'selected' : '' ?>>Rendah 🟢</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="status" class="form-label fw-semibold">Status Pengerjaan <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Belum dikerjakan" <?= $task['status'] === 'Belum dikerjakan' ? 'selected' : '' ?>>Belum dikerjakan</option>
                                <option value="Sedang dikerjakan" <?= $task['status'] === 'Sedang dikerjakan' ? 'selected' : '' ?>>Sedang dikerjakan</option>
                                <option value="Selesai" <?= $task['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Deskripsi / Petunjuk Pengerjaan</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php?page=tasks" class="btn btn-cm-outline">Batal</a>
                        <button type="submit" class="btn btn-cm-primary px-4 shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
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
