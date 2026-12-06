/**
 * CampusMate - Zero-Dependency Node.js Local Runner
 * Dibuat sebagai runner lokal instan jika PHP belum terpasang di komputer.
 * Menggunakan modul bawaan Node.js (http, fs, path, url).
 */

const http = require('http');
const fs = require('fs');
const path = require('path');
const url = require('url');

const PORT = 8000;
const DB_FILE = path.join(__dirname, 'database', 'local_storage.json');

// Inisialisasi Data Default
const defaultData = {
    user: {
        id: 1,
        name: 'Ahmad Fauzi',
        email: 'mahasiswa@campusmate.id',
        nim: '2201010199',
        study_program: 'Teknik Informatika',
        semester: 5
    },
    schedules: [
        {
            id: 1,
            course_name: 'Pemrograman Berbasis Web',
            lecturer: 'Dr. Ir. Budi Santoso, M.Kom.',
            day_of_week: 'Senin',
            start_time: '08:00',
            end_time: '10:30',
            room: 'Lab Komputer 3',
            description: 'Membahas integrasi arsitektur PHP 8, MySQL, MVC, dan UI responsif.'
        },
        {
            id: 2,
            course_name: 'Basis Data Lanjut',
            lecturer: 'Siti Rahma, S.Kom., M.T.',
            day_of_week: 'Senin',
            start_time: '13:00',
            end_time: '15:30',
            room: 'Gedung A R.204',
            description: 'Query Optimization, Indexing, dan Foreign Key Integrity.'
        },
        {
            id: 3,
            course_name: 'Rekayasa Perangkat Lunak',
            lecturer: 'Hendro Wicaksono, Ph.D.',
            day_of_week: 'Selasa',
            start_time: '09:00',
            end_time: '11:30',
            room: 'Gedung C R.301',
            description: 'Perancangan Scrum framework & SRS CampusMate.'
        },
        {
            id: 4,
            course_name: 'Kecerdasan Buatan',
            lecturer: 'Prof. Dr. Agus Prasetyo, M.T.',
            day_of_week: 'Rabu',
            start_time: '10:00',
            end_time: '12:30',
            room: 'Lab AI & Data Science',
            description: 'Materi machine learning algorithms & classification.'
        },
        {
            id: 5,
            course_name: 'Interaksi Manusia dan Komputer',
            lecturer: 'Dewi Lestari, M.Ds.',
            day_of_week: 'Kamis',
            start_time: '08:00',
            end_time: '10:00',
            room: 'Studio Desain 2',
            description: 'Prinsip UX, affordance, dan perancangan prototipe web.'
        }
    ],
    tasks: [
        {
            id: 1,
            course_name: 'Pemrograman Berbasis Web',
            title: 'Implementasi Modul Autentikasi & Dashboard',
            description: 'Membuat form login, registrasi, session guard, dan tampilan responsive dashboard.',
            deadline: new Date(Date.now() + 24 * 3600 * 1000).toISOString().slice(0, 16),
            priority: 'Tinggi',
            status: 'Sedang dikerjakan'
        },
        {
            id: 2,
            course_name: 'Basis Data Lanjut',
            title: 'Desain Skema ERD & Normalisasi 3NF',
            description: 'Menyusun laporan relasi antar tabel users, schedules, dan tasks beserta foreign key constraints.',
            deadline: new Date(Date.now() + 48 * 3600 * 1000).toISOString().slice(0, 16),
            priority: 'Tinggi',
            status: 'Belum dikerjakan'
        },
        {
            id: 3,
            course_name: 'Rekayasa Perangkat Lunak',
            title: 'Penyusunan Proposal Proyek CampusMate',
            description: 'Menyelesaikan dokumen konsep, rancangan produk, dan estimasi waktu pengerjaan.',
            deadline: new Date(Date.now() - 24 * 3600 * 1000).toISOString().slice(0, 16),
            priority: 'Sedang',
            status: 'Selesai'
        },
        {
            id: 4,
            course_name: 'Interaksi Manusia dan Komputer',
            title: 'Evaluasi Heuristik UI Mobile',
            description: 'Menguji navigasi bottom bar dan color accessibility sesuai pedoman WCAG.',
            deadline: new Date(Date.now() + 96 * 3600 * 1000).toISOString().slice(0, 16),
            priority: 'Sedang',
            status: 'Belum dikerjakan'
        }
    ]
};

function loadData() {
    try {
        if (fs.existsSync(DB_FILE)) {
            return JSON.parse(fs.readFileSync(DB_FILE, 'utf8'));
        }
    } catch (e) {}
    saveData(defaultData);
    return defaultData;
}

function saveData(data) {
    try {
        fs.writeFileSync(DB_FILE, JSON.stringify(data, null, 2), 'utf8');
    } catch (e) {}
}

let appData = loadData();

// Template HTML Layout Header
function renderHeader(title) {
    return `<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>${title} - CampusMate | Asisten Akademik Mahasiswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>`;
}

// Template Top Navbar
function renderNavbar(activePage, user) {
    return `
<nav class="navbar navbar-expand-lg navbar-campusmate sticky-top no-print">
    <div class="container-fluid container-lg">
        <a class="navbar-brand" href="/?page=dashboard">
            <span class="brand-badge"><i class="bi bi-mortarboard-fill"></i></span>
            <span>Campus<strong style="color: var(--primary-blue);">Mate</strong></span>
        </a>
        <div class="collapse navbar-collapse desktop-nav-links" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link ${activePage === 'dashboard' ? 'active' : ''}" href="/?page=dashboard">
                        <i class="bi bi-grid-fill me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ${activePage === 'schedules' ? 'active' : ''}" href="/?page=schedules">
                        <i class="bi bi-calendar3 me-1"></i> Jadwal Kuliah
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ${activePage === 'tasks' ? 'active' : ''}" href="/?page=tasks">
                        <i class="bi bi-check2-square me-1"></i> Tugas & Deadline
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <a href="/?page=profile" class="nav-link ${activePage === 'profile' ? 'active' : ''} d-flex align-items-center gap-2">
                    <div style="width: 34px; height: 34px; border-radius: 50%; background-color: rgba(37, 99, 235, 0.15); color: var(--primary-blue); display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.9rem;">
                        ${(user.name || 'M').charAt(0).toUpperCase()}
                    </div>
                    <span class="d-none d-xl-inline text-dark fw-medium">${user.name || 'Mahasiswa'}</span>
                </a>
                <a href="/?page=landing" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</nav>`;
}

// Template Bottom Nav (Mobile)
function renderBottomNav(activePage) {
    return `
<nav class="bottom-nav no-print">
    <div class="bottom-nav-inner">
        <a href="/?page=dashboard" class="bottom-nav-item ${activePage === 'dashboard' ? 'active' : ''}">
            <i class="bi bi-grid-fill"></i>
            <span>Beranda</span>
        </a>
        <a href="/?page=schedules" class="bottom-nav-item ${activePage === 'schedules' ? 'active' : ''}">
            <i class="bi bi-calendar-event-fill"></i>
            <span>Jadwal</span>
        </a>
        <a href="/?page=tasks" class="bottom-nav-item ${activePage === 'tasks' ? 'active' : ''}">
            <i class="bi bi-check2-square"></i>
            <span>Tugas</span>
        </a>
        <a href="/?page=profile" class="bottom-nav-item ${activePage === 'profile' ? 'active' : ''}">
            <i class="bi bi-person-fill"></i>
            <span>Profil</span>
        </a>
    </div>
</nav>`;
}

function renderFooter() {
    return `
    <footer class="py-4 text-center text-muted no-print mt-5" style="border-top: 1px solid var(--border-color); font-size: 0.85rem;">
        <div class="container">
            <p class="mb-1"><strong>CampusMate</strong> &mdash; Platform Asisten Akademik Mahasiswa Berbasis Web</p>
            <p class="mb-0 text-secondary">Versi 1.0 (MVP) &bull; Mode Runner Lokal Node.js / PHP</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/app.js"></script>
</body>
</html>`;
}

// Handler HTTP Server
const server = http.createServer((req, res) => {
    const parsedUrl = url.parse(req.url, true);
    const pathname = parsedUrl.pathname;

    // Static Assets
    if (pathname.startsWith('/assets/')) {
        const filePath = path.join(__dirname, 'public', pathname);
        if (fs.existsSync(filePath)) {
            const ext = path.extname(filePath).toLowerCase();
            const mimeTypes = {
                '.css': 'text/css',
                '.js': 'application/javascript',
                '.svg': 'image/svg+xml',
                '.png': 'image/png',
                '.jpg': 'image/jpeg'
            };
            res.writeHead(200, { 'Content-Type': mimeTypes[ext] || 'application/octet-stream' });
            return fs.createReadStream(filePath).pipe(res);
        }
    }

    const page = parsedUrl.query.page || 'landing';

    // Router POST Requests
    if (req.method === 'POST') {
        let body = '';
        req.on('data', chunk => { body += chunk.toString(); });
        req.on('end', () => {
            const params = new URLSearchParams(body);

            if (page === 'login' || page === 'register') {
                if (params.get('name')) {
                    appData.user.name = params.get('name');
                    appData.user.nim = params.get('nim') || appData.user.nim;
                    appData.user.study_program = params.get('study_program') || appData.user.study_program;
                    appData.user.semester = parseInt(params.get('semester')) || appData.user.semester;
                }
                saveData(appData);
                res.writeHead(302, { 'Location': '/?page=dashboard' });
                return res.end();
            }

            if (page === 'tasks-toggle') {
                const id = parseInt(params.get('id'));
                const newStatus = params.get('status');
                const task = appData.tasks.find(t => t.id === id);
                if (task) {
                    task.status = newStatus;
                    saveData(appData);
                }
                const redirect = params.get('redirect') === 'dashboard' ? 'dashboard' : 'tasks';
                res.writeHead(302, { 'Location': `/?page=${redirect}` });
                return res.end();
            }

            if (page === 'tasks-create') {
                const newTask = {
                    id: Date.now(),
                    course_name: params.get('course_name') || 'Mata Kuliah',
                    title: params.get('title') || 'Tugas Baru',
                    description: params.get('description') || '',
                    deadline: params.get('deadline') || new Date().toISOString().slice(0, 16),
                    priority: params.get('priority') || 'Sedang',
                    status: params.get('status') || 'Belum dikerjakan'
                };
                appData.tasks.push(newTask);
                saveData(appData);
                res.writeHead(302, { 'Location': '/?page=tasks' });
                return res.end();
            }

            if (page === 'tasks-delete') {
                const id = parseInt(params.get('id'));
                appData.tasks = appData.tasks.filter(t => t.id !== id);
                saveData(appData);
                res.writeHead(302, { 'Location': '/?page=tasks' });
                return res.end();
            }

            if (page === 'schedules-create') {
                const newSched = {
                    id: Date.now(),
                    course_name: params.get('course_name') || 'Mata Kuliah',
                    lecturer: params.get('lecturer') || 'Dosen Pengampu',
                    day_of_week: params.get('day_of_week') || 'Senin',
                    start_time: params.get('start_time') || '08:00',
                    end_time: params.get('end_time') || '10:00',
                    room: params.get('room') || 'Ruang 101',
                    description: params.get('description') || ''
                };
                appData.schedules.push(newSched);
                saveData(appData);
                res.writeHead(302, { 'Location': '/?page=schedules' });
                return res.end();
            }

            if (page === 'schedules-delete') {
                const id = parseInt(params.get('id'));
                appData.schedules = appData.schedules.filter(s => s.id !== id);
                saveData(appData);
                res.writeHead(302, { 'Location': '/?page=schedules' });
                return res.end();
            }

            if (page === 'profile') {
                appData.user.name = params.get('name') || appData.user.name;
                appData.user.nim = params.get('nim') || appData.user.nim;
                appData.user.study_program = params.get('study_program') || appData.user.study_program;
                appData.user.semester = parseInt(params.get('semester')) || appData.user.semester;
                saveData(appData);
                res.writeHead(302, { 'Location': '/?page=profile' });
                return res.end();
            }

            res.writeHead(302, { 'Location': '/?page=dashboard' });
            res.end();
        });
        return;
    }

    // Router GET Pages
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });

    if (page === 'landing') {
        const landingHtml = `${renderHeader('Teman Terbaik Akademik')}
<nav class="navbar navbar-expand-lg navbar-campusmate py-3">
    <div class="container">
        <a class="navbar-brand" href="/?page=landing">
            <span class="brand-badge"><i class="bi bi-mortarboard-fill"></i></span>
            <span>Campus<strong style="color: var(--primary-blue);">Mate</strong></span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="/?page=login" class="btn btn-cm-outline btn-sm px-3">Masuk</a>
            <a href="/?page=register" class="btn btn-cm-primary btn-sm px-3">Daftar Akun</a>
        </div>
    </div>
</nav>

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
                <p class="lead text-secondary mb-4">
                    Satu platform terpusat untuk mengelola jadwal kuliah, mencatat tugas, memantau tenggat waktu, dan menerima pengingat pintar dalam satu dashboard.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="/?page=dashboard" class="btn btn-cm-primary btn-lg px-4 shadow-sm">
                        Buka Dashboard <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="/?page=login" class="btn btn-cm-outline btn-lg px-4">
                        Masuk ke Akun
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-cm p-4 shadow-lg" style="border-radius: 20px;">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                        <span class="fw-bold text-primary"><i class="bi bi-check2-circle me-1"></i> Status Server Aktif</span>
                        <span class="badge bg-success">Online :8000</span>
                    </div>
                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <h6 class="fw-bold mb-1">Aplikasi Siap Digunakan!</h6>
                        <small class="text-secondary">Anda dapat menjelajahi seluruh fitur Dashboard, Manajemen Jadwal Kuliah, Pelacak Tugas, dan Profil Mahasiswa.</small>
                    </div>
                    <a href="/?page=dashboard" class="btn btn-cm-primary w-100 py-2">Mulai Sekarang &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>
${renderFooter()}`;
        return res.end(landingHtml);
    }

    if (page === 'login') {
        const loginHtml = `${renderHeader('Masuk ke Akun')}
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="text-center mb-4">
                <a class="navbar-brand justify-content-center mb-2" href="/?page=landing">
                    <span class="brand-badge"><i class="bi bi-mortarboard-fill"></i></span>
                    <span class="fs-3">Campus<strong style="color: var(--primary-blue);">Mate</strong></span>
                </a>
                <p class="text-secondary small">Masukkan email dan kata sandi akun akademikmu</p>
            </div>
            <div class="card-cm p-4 p-md-5">
                <form action="/?page=login" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="mahasiswa@campusmate.id" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-medium">Kata Sandi</label>
                        <input type="password" class="form-control" id="password" name="password" value="password123" required>
                    </div>
                    <button type="submit" class="btn btn-cm-primary w-100 py-2 mb-3 shadow-sm">
                        Masuk ke Dashboard <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>
                    <div class="p-3 bg-light rounded-3 text-center mb-3 border">
                        <small class="text-muted d-block mb-1">Akun Demo Mahasiswa Tersedia</small>
                        <span class="badge bg-primary">mahasiswa@campusmate.id / password123</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
${renderFooter()}`;
        return res.end(loginHtml);
    }

    if (page === 'register') {
        const regHtml = `${renderHeader('Daftar Akun Baru')}
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="text-center mb-4">
                <a class="navbar-brand justify-content-center mb-2" href="/?page=landing">
                    <span class="brand-badge"><i class="bi bi-mortarboard-fill"></i></span>
                    <span class="fs-3">Campus<strong style="color: var(--primary-blue);">Mate</strong></span>
                </a>
                <p class="text-secondary small">Buat akun asisten akademik pribadimu</p>
            </div>
            <div class="card-cm p-4 p-md-5">
                <form action="/?page=register" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Lengkap *</label>
                        <input type="text" class="form-control" name="name" placeholder="Ahmad Fauzi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Alamat Email *</label>
                        <input type="email" class="form-control" name="email" placeholder="mahasiswa@campusmate.id" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-medium">NIM</label>
                            <input type="text" class="form-control" name="nim" placeholder="2201010199">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-medium">Semester</label>
                            <input type="number" class="form-control" name="semester" value="5" min="1" max="14">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Program Studi</label>
                        <input type="text" class="form-control" name="study_program" placeholder="Teknik Informatika">
                    </div>
                    <button type="submit" class="btn btn-cm-primary w-100 py-2 shadow-sm">Daftar Akun &rarr;</button>
                </form>
            </div>
        </div>
    </div>
</div>
${renderFooter()}`;
        return res.end(regHtml);
    }

    if (page === 'dashboard') {
        const todaySchedules = appData.schedules.filter(s => s.day_of_week === 'Senin');
        const upcomingTasks = appData.tasks.filter(t => t.status !== 'Selesai');
        const completedTasks = appData.tasks.filter(t => t.status === 'Selesai');

        const schedRows = todaySchedules.map(s => `
            <div class="p-3 rounded-3 border card-cm shadow-none mb-3" style="background-color: #FAFAFA;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="course-tag mb-1">${s.day_of_week}</span>
                        <h5 class="fw-bold mb-1 text-dark">${s.course_name}</h5>
                        <p class="text-secondary small mb-0"><i class="bi bi-person me-1"></i> ${s.lecturer}</p>
                    </div>
                    <span class="time-pill"><i class="bi bi-clock me-1 text-primary"></i> ${s.start_time} - ${s.end_time}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                    <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Ruang: <strong>${s.room}</strong></small>
                    <a href="/?page=schedules-detail&id=${s.id}" class="btn btn-sm btn-outline-primary py-0 px-2 rounded">Detail &rarr;</a>
                </div>
            </div>
        `).join('');

        const taskRows = upcomingTasks.map(t => `
            <div class="p-3 rounded-3 border card-cm shadow-none mb-3" style="background-color: #FAFAFA;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="course-tag mb-1">${t.course_name}</span>
                        <h6 class="fw-bold mb-1 text-dark">${t.title}</h6>
                    </div>
                    <span class="badge-priority-${t.priority.toLowerCase()} small">${t.priority}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                    <small class="text-muted"><i class="bi bi-alarm me-1"></i> Deadline: ${t.deadline}</small>
                    <form action="/?page=tasks-toggle" method="POST" class="d-inline">
                        <input type="hidden" name="id" value="${t.id}">
                        <input type="hidden" name="status" value="Selesai">
                        <input type="hidden" name="redirect" value="dashboard">
                        <button type="submit" class="btn btn-sm btn-outline-success py-0 px-2 rounded"><i class="bi bi-check-lg me-1"></i> Selesai</button>
                    </form>
                </div>
            </div>
        `).join('');

        const dashHtml = `${renderHeader('Dashboard Akademik')}
${renderNavbar('dashboard', appData.user)}
<div class="container container-content py-4">
    <!-- In-App Reminders (Bab III & IV) -->
    <div class="mb-4 d-flex flex-column gap-2 no-print">
        <div class="cm-alert cm-alert-info">
            <i class="bi bi-info-circle-fill fs-5"></i>
            <div>
                <strong class="d-block mb-1">Jadwal Kuliah Hari Ini</strong>
                <span class="small">Kamu memiliki ${todaySchedules.length} perkuliahan hari ini (Senin). Persiapkan modul perkuliahanmu!</span>
            </div>
        </div>
        ${upcomingTasks.length > 0 ? `
        <div class="cm-alert cm-alert-warning">
            <i class="bi bi-bell-fill fs-5"></i>
            <div>
                <strong class="d-block mb-1">Tenggat Waktu Mendekati!</strong>
                <span class="small">Terdapat ${upcomingTasks.length} tugas yang perlu diselesaikan dalam daftar tugas aktif.</span>
            </div>
        </div>` : ''}
    </div>

    <!-- Header Sapaan & Tanggal -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h2 mb-1">Selamat Datang, <span style="color: var(--primary-blue);">${appData.user.name}</span>! 👋</h1>
            <p class="text-secondary mb-0">
                <i class="bi bi-calendar-event me-1 text-primary"></i> ${new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })} &bull; 
                <span class="badge bg-light text-dark border">${appData.user.study_program} - Sem. ${appData.user.semester}</span>
            </p>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="/?page=schedules-create" class="btn btn-cm-outline btn-sm"><i class="bi bi-calendar-plus me-1"></i> + Jadwal</a>
            <a href="/?page=tasks-create" class="btn btn-cm-primary btn-sm shadow-sm"><i class="bi bi-plus-circle me-1"></i> + Tugas Baru</a>
            <button id="btnPrintReport" class="btn btn-light btn-sm border"><i class="bi bi-printer"></i></button>
        </div>
    </div>

    <!-- Stat Metric Cards (Bab IV) -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-journal-bookmark-fill"></i></div>
                <div><div class="stat-value">${todaySchedules.length}</div><p class="stat-label">Kuliah Hari Ini</p></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon orange"><i class="bi bi-hourglass-split"></i></div>
                <div><div class="stat-value">${upcomingTasks.length}</div><p class="stat-label">Tugas Aktif</p></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
                <div><div class="stat-value">${completedTasks.length}</div><p class="stat-label">Tugas Selesai</p></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon purple"><i class="bi bi-alarm-fill"></i></div>
                <div><div class="stat-value">${appData.schedules.length}</div><p class="stat-label">Total Matkul</p></div>
            </div>
        </div>
    </div>

    <!-- 2-Kolom Layout Responsif -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card-cm h-100">
                <div class="card-header-cm">
                    <div class="d-flex align-items-center gap-2"><i class="bi bi-calendar-day text-primary fs-5"></i><span>Jadwal Kuliah Hari Ini</span></div>
                    <a href="/?page=schedules" class="btn btn-link text-decoration-none p-0 small fw-semibold">Lihat Semua (${appData.schedules.length}) &rarr;</a>
                </div>
                <div class="p-3 p-md-4">${schedRows || '<p class="text-muted text-center py-4">Tidak ada kuliah hari ini.</p>'}</div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card-cm h-100">
                <div class="card-header-cm">
                    <div class="d-flex align-items-center gap-2"><i class="bi bi-clock-history text-warning fs-5"></i><span>Tugas Terdekat & Prioritas</span></div>
                    <a href="/?page=tasks" class="btn btn-link text-decoration-none p-0 small fw-semibold">Semua Tugas (${appData.tasks.length}) &rarr;</a>
                </div>
                <div class="p-3 p-md-4">${taskRows || '<p class="text-success text-center py-4">Semua tugas beres!</p>'}</div>
            </div>
        </div>
    </div>
</div>
${renderBottomNav('dashboard')}
${renderFooter()}`;
        return res.end(dashHtml);
    }

    if (page === 'schedules') {
        const filterDay = parsedUrl.query.day || 'Semua';
        const filtered = filterDay === 'Semua' ? appData.schedules : appData.schedules.filter(s => s.day_of_week === filterDay);
        const days = ['Semua', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        const schedGrid = filtered.map(s => `
            <div class="col-md-6 col-lg-4 searchable-item">
                <div class="card-cm p-3 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="course-tag">${s.day_of_week}</span>
                            <span class="time-pill"><i class="bi bi-clock me-1 text-primary"></i> ${s.start_time} - ${s.end_time}</span>
                        </div>
                        <h5 class="fw-bold mb-1 text-dark">${s.course_name}</h5>
                        <p class="text-secondary small mb-2"><i class="bi bi-person-badge me-1"></i> ${s.lecturer}</p>
                        <div class="small text-muted mb-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Ruang: <strong>${s.room}</strong></div>
                        <p class="small text-secondary mb-3">${s.description || ''}</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-3 no-print">
                        <a href="/?page=schedules-detail&id=${s.id}" class="btn btn-sm btn-outline-primary py-1 px-2 rounded">Detail &rarr;</a>
                        <form action="/?page=schedules-delete" method="POST" onsubmit="return confirm('Hapus jadwal kuliah ini?')">
                            <input type="hidden" name="id" value="${s.id}">
                            <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        `).join('');

        const schedHtml = `${renderHeader('Jadwal Perkuliahan')}
${renderNavbar('schedules', appData.user)}
<div class="container container-content py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h2 mb-1">Jadwal Perkuliahan 📚</h1>
            <p class="text-secondary mb-0">Kelola mata kuliah, dosen, ruang kelas, dan jam perkuliahanmu.</p>
        </div>
        <div class="d-flex gap-2 no-print">
            <button id="btnPrintReport" class="btn btn-cm-outline btn-sm"><i class="bi bi-printer me-1"></i> Cetak / PDF</button>
            <a href="/?page=schedules-create" class="btn btn-cm-primary btn-sm shadow-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Jadwal</a>
        </div>
    </div>
    <div class="card-cm p-3 mb-4 no-print">
        <div class="d-flex flex-wrap gap-1">
            ${days.map(d => `<a href="/?page=schedules&day=${d}" class="btn btn-sm ${filterDay === d ? 'btn-primary' : 'btn-outline-secondary border-0'} rounded-pill px-3">${d}</a>`).join('')}
        </div>
    </div>
    <div class="row g-3">${schedGrid || '<p class="text-center py-4">Tidak ada jadwal.</p>'}</div>
</div>
${renderBottomNav('schedules')}
${renderFooter()}`;
        return res.end(schedHtml);
    }

    if (page === 'schedules-create') {
        const createHtml = `${renderHeader('Tambah Jadwal')}
${renderNavbar('schedules', appData.user)}
<div class="container container-content py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h1 class="h2 mb-0">Tambah Jadwal Perkuliahan</h1>
                <a href="/?page=schedules" class="btn btn-cm-outline btn-sm">&larr; Kembali</a>
            </div>
            <div class="card-cm p-4 p-md-5">
                <form action="/?page=schedules-create" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Mata Kuliah *</label>
                        <input type="text" class="form-control" name="course_name" placeholder="Misal: Pemrograman Berbasis Web" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Dosen Pengampu *</label>
                        <input type="text" class="form-control" name="lecturer" placeholder="Misal: Dr. Ir. Budi Santoso, M.Kom." required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Hari Kuliah *</label>
                            <select class="form-select" name="day_of_week">
                                <option value="Senin">Senin</option><option value="Selasa">Selasa</option><option value="Rabu">Rabu</option><option value="Kamis">Kamis</option><option value="Jumat">Jumat</option><option value="Sabtu">Sabtu</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ruang Kuliah *</label>
                            <input type="text" class="form-control" name="room" placeholder="Lab Komputer 3" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Waktu Mulai *</label>
                            <input type="time" class="form-control" name="start_time" value="08:00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Waktu Selesai *</label>
                            <input type="time" class="form-control" name="end_time" value="10:30" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan / Silabus</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-cm-primary w-100 py-2 shadow-sm">Simpan Jadwal</button>
                </form>
            </div>
        </div>
    </div>
</div>
${renderBottomNav('schedules')}
${renderFooter()}`;
        return res.end(createHtml);
    }

    if (page === 'schedules-detail') {
        const id = parseInt(parsedUrl.query.id);
        const sched = appData.schedules.find(s => s.id === id) || appData.schedules[0];
        const related = appData.tasks.filter(t => t.course_name.toLowerCase() === sched.course_name.toLowerCase());

        const detailHtml = `${renderHeader('Detail ' + sched.course_name)}
${renderNavbar('schedules', appData.user)}
<div class="container container-content py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="course-tag mb-1">${sched.day_of_week}</span>
            <h1 class="h2 mb-0">${sched.course_name}</h1>
        </div>
        <a href="/?page=schedules" class="btn btn-cm-outline btn-sm">&larr; Kembali</a>
    </div>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-cm p-4 mb-4">
                <h5 class="fw-bold mb-3 pb-2 border-bottom text-primary">Informasi Perkuliahan</h5>
                <div class="row g-3 mb-3">
                    <div class="col-6"><small class="text-muted d-block">Dosen Pengampu</small><strong>${sched.lecturer}</strong></div>
                    <div class="col-6"><small class="text-muted d-block">Ruang Kuliah</small><strong>${sched.room}</strong></div>
                    <div class="col-6"><small class="text-muted d-block">Waktu</small><strong>${sched.start_time} - ${sched.end_time} WIB</strong></div>
                    <div class="col-6"><small class="text-muted d-block">Hari</small><strong>${sched.day_of_week}</strong></div>
                </div>
                <div class="pt-3 border-top"><h6 class="text-muted mb-2">Catatan:</h6><p class="p-3 bg-light rounded">${sched.description || 'Tidak ada catatan.'}</p></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card-cm p-4">
                <h5 class="fw-bold mb-3 pb-2 border-bottom text-dark">Tugas Terkait (${related.length})</h5>
                ${related.map(t => `<div class="p-3 bg-light rounded mb-2"><h6 class="fw-bold mb-1">${t.title}</h6><small class="badge bg-primary">${t.status}</small></div>`).join('') || '<p class="text-muted small">Belum ada tugas untuk mata kuliah ini.</p>'}
            </div>
        </div>
    </div>
</div>
${renderBottomNav('schedules')}
${renderFooter()}`;
        return res.end(detailHtml);
    }

    if (page === 'tasks') {
        const filterStatus = parsedUrl.query.status || 'Semua';
        const filteredTasks = filterStatus === 'Semua' ? appData.tasks : appData.tasks.filter(t => t.status === filterStatus);
        const statusFilters = ['Semua', 'Belum dikerjakan', 'Sedang dikerjakan', 'Selesai'];

        const taskCards = filteredTasks.map(t => `
            <div class="col-md-6 col-lg-4 searchable-item">
                <div class="card-cm p-3 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="course-tag">${t.course_name}</span>
                            <span class="badge-priority-${t.priority.toLowerCase()} small">${t.priority}</span>
                        </div>
                        <h5 class="fw-bold mb-2 text-dark">${t.title}</h5>
                        <p class="small text-secondary mb-3">${t.description || ''}</p>
                        <small class="text-muted d-block mb-3"><i class="bi bi-alarm-fill me-1"></i> Deadline: ${t.deadline}</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="badge-status-${t.status === 'Selesai' ? 'selesai' : (t.status === 'Sedang dikerjakan' ? 'sedang' : 'belum')} small">${t.status}</span>
                        <div class="d-flex gap-1">
                            <form action="/?page=tasks-toggle" method="POST">
                                <input type="hidden" name="id" value="${t.id}">
                                <input type="hidden" name="status" value="${t.status === 'Selesai' ? 'Belum dikerjakan' : 'Selesai'}">
                                <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2" title="Toggle Selesai"><i class="bi bi-check2"></i></button>
                            </form>
                            <form action="/?page=tasks-delete" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                <input type="hidden" name="id" value="${t.id}">
                                <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');

        const taskHtml = `${renderHeader('Tugas & Deadline')}
${renderNavbar('tasks', appData.user)}
<div class="container container-content py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h2 mb-1">Tugas & Tenggat Waktu 📝</h1>
            <p class="text-secondary mb-0">Pantau progres pekerjaan akademikmu dan hindari tugas terlewat.</p>
        </div>
        <div class="d-flex gap-2 no-print">
            <button id="btnPrintReport" class="btn btn-cm-outline btn-sm"><i class="bi bi-printer me-1"></i> Cetak / PDF</button>
            <a href="/?page=tasks-create" class="btn btn-cm-primary btn-sm shadow-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Tugas</a>
        </div>
    </div>
    <div class="card-cm p-3 mb-4 no-print">
        <div class="d-flex flex-wrap gap-1">
            ${statusFilters.map(st => `<a href="/?page=tasks&status=${encodeURIComponent(st)}" class="btn btn-sm ${filterStatus === st ? 'btn-primary' : 'btn-outline-secondary border-0'} rounded-pill px-3">${st}</a>`).join('')}
        </div>
    </div>
    <div class="row g-3">${taskCards || '<p class="text-center py-4">Tidak ada tugas.</p>'}</div>
</div>
${renderBottomNav('tasks')}
${renderFooter()}`;
        return res.end(taskHtml);
    }

    if (page === 'tasks-create') {
        const createHtml = `${renderHeader('Tambah Tugas')}
${renderNavbar('tasks', appData.user)}
<div class="container container-content py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h1 class="h2 mb-0">Tambah Tugas Akademik</h1>
                <a href="/?page=tasks" class="btn btn-cm-outline btn-sm">&larr; Kembali</a>
            </div>
            <div class="card-cm p-4 p-md-5">
                <form action="/?page=tasks-create" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mata Kuliah *</label>
                        <input type="text" class="form-control" name="course_name" placeholder="Misal: Pemrograman Berbasis Web" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Tugas *</label>
                        <input type="text" class="form-control" name="title" placeholder="Misal: Makalah Bab 3" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tenggat Waktu *</label>
                            <input type="datetime-local" class="form-control" name="deadline" value="${new Date(Date.now() + 24*3600*1000).toISOString().slice(0,16)}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Prioritas</label>
                            <select class="form-select" name="priority">
                                <option value="Tinggi">Tinggi</option><option value="Sedang" selected>Sedang</option><option value="Rendah">Rendah</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select" name="status">
                                <option value="Belum dikerjakan">Belum dikerjakan</option><option value="Sedang dikerjakan">Sedang dikerjakan</option><option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi Tugas</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-cm-primary w-100 py-2 shadow-sm">Simpan Tugas</button>
                </form>
            </div>
        </div>
    </div>
</div>
${renderBottomNav('tasks')}
${renderFooter()}`;
        return res.end(createHtml);
    }

    if (page === 'profile') {
        const profHtml = `${renderHeader('Profil Mahasiswa')}
${renderNavbar('profile', appData.user)}
<div class="container container-content py-4">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-cm p-4 text-center mb-4">
                <div class="mx-auto mb-3" style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue)); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 2.2rem; font-weight: 700;">
                    ${appData.user.name.charAt(0)}
                </div>
                <h4 class="fw-bold mb-1">${appData.user.name}</h4>
                <p class="text-muted small mb-3">${appData.user.email}</p>
                <div class="badge bg-light text-primary border mb-3">NIM: ${appData.user.nim}</div>
                <p class="small text-secondary mb-0"><i class="bi bi-mortarboard me-1 text-primary"></i> ${appData.user.study_program} - Sem. ${appData.user.semester}</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card-cm p-4">
                <h5 class="fw-bold mb-3 pb-2 border-bottom">Perbarui Profil</h5>
                <form action="/?page=profile" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" name="name" value="${appData.user.name}" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">NIM</label>
                            <input type="text" class="form-control" name="nim" value="${appData.user.nim}">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Semester</label>
                            <input type="number" class="form-control" name="semester" value="${appData.user.semester}">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Program Studi</label>
                        <input type="text" class="form-control" name="study_program" value="${appData.user.study_program}">
                    </div>
                    <button type="submit" class="btn btn-cm-primary btn-sm px-4 shadow-sm">Simpan Profil</button>
                </form>
            </div>
        </div>
    </div>
</div>
${renderBottomNav('profile')}
${renderFooter()}`;
        return res.end(profHtml);
    }

    res.writeHead(404, { 'Content-Type': 'text/plain' });
    res.end('Halaman tidak ditemukan');
});

server.listen(PORT, '0.0.0.0', () => {
    console.log(`=======================================================`);
    console.log(` CampusMate Web Server is RUNNING at:`);
    console.log(` http://localhost:${PORT}`);
    console.log(`=======================================================`);
});
