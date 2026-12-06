<?php
$currentPage = $_GET['page'] ?? 'dashboard';
?>
<!-- Mobile Bottom Navigation (Proposal Bab IV 4.4) -->
<nav class="bottom-nav no-print">
    <div class="bottom-nav-inner">
        <a href="index.php?page=dashboard" class="bottom-nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-fill"></i>
            <span>Beranda</span>
        </a>
        <a href="index.php?page=schedules" class="bottom-nav-item <?= strpos($currentPage, 'schedules') === 0 ? 'active' : '' ?>">
            <i class="bi bi-calendar-event-fill"></i>
            <span>Jadwal</span>
        </a>
        <a href="index.php?page=tasks" class="bottom-nav-item <?= strpos($currentPage, 'tasks') === 0 ? 'active' : '' ?>">
            <i class="bi bi-check2-square"></i>
            <span>Tugas</span>
        </a>
        <a href="index.php?page=profile" class="bottom-nav-item <?= $currentPage === 'profile' ? 'active' : '' ?>">
            <i class="bi bi-person-fill"></i>
            <span>Profil</span>
        </a>
    </div>
</nav>
