<?php
$pageTitle = 'Detail Jadwal: ' . htmlspecialchars($schedule['course_name']);
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';
$flash = Session::getFlash();
?>

<div class="container container-content py-4">
    <!-- Flash Messages -->
    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show mb-4" role="alert">
            <?= $flash['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="course-tag"><?= htmlspecialchars($schedule['day_of_week']) ?></span>
                <span class="badge bg-light text-dark border"><i class="bi bi-calendar-event me-1"></i> <?= Validator::formatIndonesianDate($schedule['schedule_date']) ?></span>
            </div>
            <h1 class="h2 mb-0 fw-bold"><?= htmlspecialchars($schedule['course_name']) ?></h1>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="index.php?page=schedules-edit&id=<?= $schedule['id'] ?>" class="btn btn-cm-outline btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit Jadwal
            </a>
            <a href="index.php?page=tasks-create&course_name=<?= urlencode($schedule['course_name']) ?>" class="btn btn-cm-primary btn-sm shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> + Buat Tugas
            </a>
            <a href="index.php?page=schedules" class="btn btn-light btn-sm border">
                <i class="bi bi-arrow-left"></i>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Details Card -->
        <div class="col-lg-7">
            <div class="card-cm p-4 mb-4">
                <h5 class="fw-bold mb-3 pb-2 border-bottom text-primary">
                    <i class="bi bi-info-circle me-2"></i> Informasi Perkuliahan
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <small class="text-secondary d-block">Dosen Pengampu</small>
                        <strong class="fs-6 text-dark"><i class="bi bi-person-badge text-primary me-1"></i> <?= htmlspecialchars($schedule['lecturer']) ?></strong>
                    </div>

                    <div class="col-sm-6">
                        <small class="text-secondary d-block">Ruang Kuliah / Lab</small>
                        <strong class="fs-6 text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= htmlspecialchars($schedule['room']) ?></strong>
                    </div>

                    <div class="col-sm-6">
                        <small class="text-secondary d-block">Waktu Perkuliahan</small>
                        <strong class="fs-6 text-dark"><i class="bi bi-clock-fill text-warning me-1"></i> <?= substr($schedule['start_time'], 0, 5) ?> - <?= substr($schedule['end_time'], 0, 5) ?> WIB</strong>
                    </div>

                    <div class="col-sm-6">
                        <small class="text-secondary d-block">Hari Kuliah</small>
                        <strong class="fs-6 text-dark"><i class="bi bi-calendar3 text-success me-1"></i> <?= htmlspecialchars($schedule['day_of_week']) ?></strong>
                    </div>
                </div>

                <div class="pt-3 border-top">
                    <h6 class="fw-semibold text-secondary mb-2">Catatan / Silabus Perkuliahan:</h6>
                    <?php if (!empty($schedule['description'])): ?>
                        <div class="p-3 rounded-3 bg-light border text-dark" style="white-space: pre-line;">
                            <?= htmlspecialchars($schedule['description']) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small fst-italic mb-0">Belum ada catatan tambahan untuk mata kuliah ini.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Related Tasks for this Course -->
        <div class="col-lg-5">
            <div class="card-cm h-100">
                <div class="card-header-cm">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check2-square text-primary fs-5"></i>
                        <span>Tugas Terkait (<?= count($relatedTasks) ?>)</span>
                    </div>
                    <a href="index.php?page=tasks-create&course_name=<?= urlencode($schedule['course_name']) ?>" class="btn btn-sm btn-outline-primary py-0 px-2 rounded small">
                        + Tambah
                    </a>
                </div>

                <div class="p-3">
                    <?php if (empty($relatedTasks)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-clipboard-check text-muted fs-1"></i>
                            <p class="small text-secondary mt-2 mb-0">Belum ada tugas untuk mata kuliah ini.</p>
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($relatedTasks as $t): ?>
                                <div class="p-3 rounded-3 border bg-light">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="fw-semibold mb-0 text-dark"><?= htmlspecialchars($t['title']) ?></h6>
                                        <span class="badge-status-<?= $t['status'] === 'Selesai' ? 'selesai' : ($t['status'] === 'Sedang dikerjakan' ? 'sedang' : 'belum') ?> small">
                                            <?= htmlspecialchars($t['status']) ?>
                                        </span>
                                    </div>
                                    <small class="text-muted d-block mb-2">
                                        <i class="bi bi-alarm me-1"></i> <?= date('d M Y, H:i', strtotime($t['deadline'])) ?> WIB
                                    </small>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge-priority-<?= strtolower($t['priority']) ?> small">
                                            Prioritas <?= htmlspecialchars($t['priority']) ?>
                                        </span>
                                        <a href="index.php?page=tasks-edit&id=<?= $t['id'] ?>" class="text-primary small text-decoration-none">
                                            Edit &rarr;
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
require_once __DIR__ . '/../layouts/bottom_nav.php'; 
require_once __DIR__ . '/../layouts/footer.php'; 
?>
