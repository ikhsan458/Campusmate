<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$user = Auth::user();
?>
<nav class="navbar navbar-expand-lg navbar-campusmate sticky-top no-print">
    <div class="container-fluid container-lg">
        <a class="navbar-brand" href="index.php?page=dashboard">
            <span class="brand-badge"><i class="bi bi-mortarboard-fill"></i></span>
            <span>Campus<strong style="color: var(--primary-blue);">Mate</strong></span>
        </a>

        <!-- Desktop Navigation Links -->
        <div class="collapse navbar-collapse desktop-nav-links" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard">
                        <i class="bi bi-grid-fill me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentPage, 'schedules') === 0 ? 'active' : '' ?>" href="index.php?page=schedules">
                        <i class="bi bi-calendar3 me-1"></i> Jadwal Kuliah
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentPage, 'tasks') === 0 ? 'active' : '' ?>" href="index.php?page=tasks">
                        <i class="bi bi-check2-square me-1"></i> Tugas & Deadline
                    </a>
                </li>
            </ul>

            <!-- User Menu & Actions -->
            <div class="d-flex align-items-center gap-3">
                <a href="index.php?page=profile" class="nav-link <?= $currentPage === 'profile' ? 'active' : '' ?> d-flex align-items-center gap-2">
                    <div style="width: 34px; height: 34px; border-radius: 50%; background-color: rgba(37, 99, 235, 0.15); color: var(--primary-blue); display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.9rem;">
                        <?= strtoupper(substr($user['name'] ?? 'M', 0, 1)) ?>
                    </div>
                    <span class="d-none d-xl-inline text-dark fw-medium"><?= htmlspecialchars($user['name'] ?? 'Mahasiswa') ?></span>
                </a>
                <a href="index.php?page=logout" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</nav>
