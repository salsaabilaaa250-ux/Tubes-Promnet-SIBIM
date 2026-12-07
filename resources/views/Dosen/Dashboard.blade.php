<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen | SIBIM</title>
    @vite(['resources/css/Dosen.css'])
</head>
<body>

<div class="app-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">S</div>
            <div>
                <h2>SIBIM<span>.</span></h2>
                <p>Academic Companion</p>
            </div>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <nav class="sidebar-menu">
            <a href="/dosen/dashboard" class="menu-link active">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>

            <a href="#" class="menu-link">
                <i data-lucide="users"></i>
                <span>Mahasiswa Bimbingan</span>
                <span class="menu-count">12</span>
            </a>

            <a href="#" class="menu-link">
                <i data-lucide="file-text"></i>
                <span>Pengajuan Bimbingan</span>
                <span class="menu-count warning-count">4</span>
            </a>

            <a href="#" class="menu-link">
                <i data-lucide="clipboard-check"></i>
                <span>Verifikasi Bimbingan</span>
            </a>

            <a href="#" class="menu-link">
                <i data-lucide="history"></i>
                <span>Riwayat Bimbingan</span>
            </a>

            <a href="#" class="menu-link">
                <i data-lucide="chart-no-axes-combined"></i>
                <span>Rekapitulasi</span>
            </a>
        </nav>

        <div class="sidebar-label secondary-label">LAINNYA</div>

        <nav class="sidebar-menu">
            <a href="#" class="menu-link">
                <i data-lucide="megaphone"></i>
                <span>Informasi</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="help-card">
                <div class="help-icon">✦</div>
                <h4>Butuh Bantuan?</h4>
                <p>Temukan panduan penggunaan SIBIM di sini.</p>
                <a href="#">Lihat Panduan →</a>
            </div>

            <a href="/login" class="logout-link">
                <i data-lucide="log-out"></i>
                Keluar
            </a>
        </div>

        <div class="sidebar-decoration decoration-one"></div>
        <div class="sidebar-decoration decoration-two"></div>
    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <div class="mobile-brand">SIBIM<span>.</span></div>
                <div class="breadcrumb">Workspace <span>/</span> Dashboard</div>
            </div>

            <div class="topbar-right">
                <div class="date-info">
                    <i data-lucide="calendar-days"></i>
                    <span id="current-date"></span>
                </div>

                <button class="notification-btn" aria-label="Notifikasi">
                    <i data-lucide="bell"></i>
                    <span class="notification-dot"></span>
                </button>

                <div class="profile">
                    <div class="profile-avatar">D</div>
                    <div class="profile-info">
                        <h4>Dosen</h4>
                        <span>Lecturer Account</span>
                    </div>
                    <i data-lucide="chevron-down"></i>
                </div>
            </div>
        </header>


        <!-- PAGE HEADING -->
        <section class="page-heading">
            <div>
                <div class="welcome-label">
                    <span class="live-dot"></span>
                    YOUR ACADEMIC WORKSPACE
                </div>
                <h1>Good day, <span>Lecturer!</span> 👋</h1>
                <p>Mari pantau perjalanan akademik dan perkembangan mahasiswa bimbinganmu.</p>
            </div>

            <div class="heading-decoration">
                <div class="heading-orb"></div>
                <div class="heading-orb second-orb"></div>
            </div>
        </section>


        <!-- HERO SLIDESHOW -->
        <section class="hero-slider">

            <div class="hero-slide active"
                style="background-image: linear-gradient(90deg, rgba(28,35,91,.96), rgba(47,52,123,.70), rgba(30,30,60,.12)), url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=85');">

                <div class="hero-content">
                    <span class="hero-tag">✦ YOUR ACADEMIC JOURNEY</span>
                    <h2>Membimbing Hari Ini,<br><span>Menginspirasi Masa Depan.</span></h2>
                    <p>Pantau progres mahasiswa, kelola konsultasi, dan jadikan setiap bimbingan lebih bermakna.</p>
                    <a href="#" class="hero-button">Mulai Bimbingan <span>→</span></a>
                </div>
                <div class="hero-number">01</div>
            </div>

            <div class="hero-slide"
                style="background-image: linear-gradient(90deg, rgba(82,39,116,.96), rgba(117,54,133,.70), rgba(30,30,60,.12)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=85');">

                <div class="hero-content">
                    <span class="hero-tag">✦ STUDENT DEVELOPMENT</span>
                    <h2>Setiap Progres Kecil,<br><span>Adalah Langkah Besar.</span></h2>
                    <p>Kenali perkembangan mahasiswa dan dukung perjalanan mereka menyelesaikan skripsi.</p>
                    <a href="#" class="hero-button">Lihat Mahasiswa <span>→</span></a>
                </div>
                <div class="hero-number">02</div>
            </div>

            <div class="hero-slide"
                style="background-image: linear-gradient(90deg, rgba(25,81,111,.96), rgba(34,114,139,.70), rgba(30,30,60,.12)), url('https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=1600&q=85');">

                <div class="hero-content">
                    <span class="hero-tag">✦ BETTER COLLABORATION</span>
                    <h2>Kolaborasi yang Baik,<br><span>Hasil yang Terbaik.</span></h2>
                    <p>Kelola komunikasi dan proses konsultasi akademik mahasiswa dengan lebih mudah.</p>
                    <a href="#" class="hero-button">Lihat Pengajuan <span>→</span></a>
                </div>
                <div class="hero-number">03</div>
            </div>

            <div class="slider-controls">
                <button class="slider-arrow prev-slide" aria-label="Slide sebelumnya">←</button>
                <div class="slider-dots">
                    <button class="slider-dot active" data-slide="0"></button>
                    <button class="slider-dot" data-slide="1"></button>
                    <button class="slider-dot" data-slide="2"></button>
                </div>
                <button class="slider-arrow next-slide" aria-label="Slide selanjutnya">→</button>
            </div>

            <div class="slider-progress">
                <div class="slider-progress-bar"></div>
            </div>
        </section>


        <!-- STATISTICS -->
        <section class="stats-grid">

            <div class="stat-card stat-purple">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i data-lucide="users"></i>
                    </div>
                    <span class="stat-label">TOTAL MAHASISWA</span>
                </div>
                <h2 class="counter" data-target="12">0</h2>
                <p>Mahasiswa dalam bimbinganmu</p>
                <div class="stat-bottom">
                    <span>✦ Data mahasiswa aktif</span>
                    <i data-lucide="arrow-up-right"></i>
                </div>
                <div class="stat-decoration">12</div>
            </div>

            <div class="stat-card stat-orange">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i data-lucide="clock-3"></i>
                    </div>
                    <span class="stat-label">MENUNGGU VERIFIKASI</span>
                </div>
                <h2 class="counter" data-target="4">0</h2>
                <p>Pengajuan perlu diperiksa</p>
                <div class="stat-bottom">
                    <span>✦ Perlu tindakanmu</span>
                    <i data-lucide="arrow-up-right"></i>
                </div>
                <div class="stat-decoration">04</div>
            </div>

            <div class="stat-card stat-green">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i data-lucide="badge-check"></i>
                    </div>
                    <span class="stat-label">BIMBINGAN DISETUJUI</span>
                </div>
                <h2 class="counter" data-target="8">0</h2>
                <p>Pengajuan berhasil disetujui</p>
                <div class="stat-bottom">
                    <span>✦ Keep up the good work!</span>
                    <i data-lucide="arrow-up-right"></i>
                </div>
                <div class="stat-decoration">08</div>
            </div>

            <div class="stat-card stat-blue">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i data-lucide="calendar-check"></i>
                    </div>
                    <span class="stat-label">SESI BIMBINGAN</span>
                </div>
                <h2 class="counter" data-target="24">0</h2>
                <p>Total sesi bimbingan tercatat</p>
                <div class="stat-bottom">
                    <span>✦ Aktivitas bimbingan</span>
                    <i data-lucide="arrow-up-right"></i>
                </div>
                <div class="stat-decoration">24</div>
            </div>

        </section>


        <!-- CONTENT GRID -->
        <section class="dashboard-grid">

            <!-- RECENT SUBMISSIONS -->
            <div class="content-card submissions-card">
                <div class="section-heading">
                    <div>
                        <span class="section-eyebrow">LATEST ACTIVITY</span>
                        <h2>Pengajuan Bimbingan</h2>
                        <p>Periksa perkembangan pengajuan terbaru mahasiswa.</p>
                    </div>
                    <a href="#" class="view-all">Lihat Semua <span>→</span></a>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>MAHASISWA</th>
                                <th>TOPIK BIMBINGAN</th>
                                <th>TANGGAL</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="student-cell">
                                        <div class="student-avatar avatar-purple">A</div>
                                        <div>
                                            <strong>Mahasiswa A</strong>
                                            <span>2210001</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Revisi Bab I</td>
                                <td>02 Des 2026</td>
                                <td><span class="status pending">● Menunggu</span></td>
                                <td><a href="#" class="action-button">Periksa →</a></td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="student-cell">
                                        <div class="student-avatar avatar-orange">B</div>
                                        <div>
                                            <strong>Mahasiswa B</strong>
                                            <span>2210002</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Konsultasi Bab II</td>
                                <td>04 Des 2026</td>
                                <td><span class="status approved">● Disetujui</span></td>
                                <td><a href="#" class="action-button">Detail →</a></td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="student-cell">
                                        <div class="student-avatar avatar-blue">C</div>
                                        <div>
                                            <strong>Mahasiswa C</strong>
                                            <span>2210003</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Revisi Metodologi</td>
                                <td>05 Des 2026</td>
                                <td><span class="status pending">● Menunggu</span></td>
                                <td><a href="#" class="action-button">Periksa →</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>


            <!-- QUICK INFORMATION -->
            <div class="content-card quick-card">
                <div class="section-heading">
                    <div>
                        <span class="section-eyebrow">QUICK OVERVIEW</span>
                        <h2>Ringkasan</h2>
                    </div>
                    <div class="overview-icon">
                        <i data-lucide="chart-pie"></i>
                    </div>
                </div>

                <div class="progress-item">
                    <div class="progress-heading">
                        <span>Bimbingan disetujui</span>
                        <strong>67%</strong>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill purple-fill" style="width: 67%"></div>
                    </div>
                </div>

                <div class="progress-item">
                    <div class="progress-heading">
                        <span>Menunggu verifikasi</span>
                        <strong>33%</strong>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill orange-fill" style="width: 33%"></div>
                    </div>
                </div>

                <div class="quick-info">
                    <div class="quick-info-icon">
                        <i data-lucide="lightbulb"></i>
                    </div>
                    <div>
                        <strong>Academic Reminder</strong>
                        <p>Periksa pengajuan bimbingan secara berkala agar proses konsultasi mahasiswa berjalan lancar.</p>
                    </div>
                </div>

                <a href="#" class="quick-link">Lihat Rekapitulasi <span>→</span></a>
            </div>

        </section>


        <!-- INFORMATION BANNER -->
        <section class="information-banner">
            <div class="information-symbol">✦</div>
            <div>
                <span>GROW TOGETHER WITH SIBIM</span>
                <h2>Setiap bimbingan membawa mahasiswa lebih dekat pada impiannya.</h2>
                <p>Terima kasih telah menjadi bagian dari perjalanan akademik mereka.</p>
            </div>
            <div class="information-decoration">SIBIM</div>
        </section>


        <footer class="footer">
            <p>© 2026 <strong>SIBIM</strong> · Sistem Informasi Bimbingan Skripsi</p>
            <span>Made for a better academic journey ✦</span>
        </footer>

    </main>
</div>


<!-- ICON LIBRARY -->
<script src="https://unpkg.com/lucide@latest"></script>

<script>
    // Menampilkan ikon
    lucide.createIcons();

    // Tanggal saat ini
    const dateElement = document.getElementById('current-date');

    dateElement.textContent = new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(new Date());


    // HERO SLIDESHOW
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slider-dot');
    const progressBar = document.querySelector('.slider-progress-bar');

    let currentSlide = 0;
    let slideInterval;
    const slideDuration = 5000;

    function showSlide(index) {
        currentSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === currentSlide);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === currentSlide);
        });

        progressBar.classList.remove('running');
        void progressBar.offsetWidth;
        progressBar.classList.add('running');
    }

    function startSlideshow() {
        clearInterval(slideInterval);
        slideInterval = setInterval(() => {
            showSlide(currentSlide + 1);
        }, slideDuration);
    }

    document.querySelector('.next-slide').addEventListener('click', () => {
        showSlide(currentSlide + 1);
        startSlideshow();
    });

    document.querySelector('.prev-slide').addEventListener('click', () => {
        showSlide(currentSlide - 1);
        startSlideshow();
    });

    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            showSlide(Number(dot.dataset.slide));
            startSlideshow();
        });
    });

    startSlideshow();


    // ANIMASI ANGKA STATISTIK
    const counters = document.querySelectorAll('.counter');

    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = Number(counter.dataset.target);
                const duration = 1200;
                const start = performance.now();

                function updateCounter(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);

                    counter.textContent = Math.floor(target * eased);

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    }
                }

                requestAnimationFrame(updateCounter);
                observer.unobserve(counter);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => counterObserver.observe(counter));


    // ANIMASI SAAT SCROLL
    const revealElements = document.querySelectorAll(
        '.stat-card, .content-card, .information-banner'
    );

    revealElements.forEach(element => element.classList.add('reveal'));

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    revealElements.forEach(element => revealObserver.observe(element));
</script>

</body>
</html>
