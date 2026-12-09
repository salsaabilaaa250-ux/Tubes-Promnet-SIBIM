
@extends('layouts.dosen')

@section('title', 'Dashboard Dosen')

@section('content')

    <!-- JUDUL HALAMAN -->
    <section class="page-heading">
        <div>
            <div class="welcome-label">
                <span class="live-dot"></span>
                YOUR ACADEMIC WORKSPACE
            </div>

            <h1>Good day, <span>Lecturer!</span> 👋</h1>

            <p>
                Mari pantau perjalanan akademik dan perkembangan
                mahasiswa bimbinganmu.
            </p>
        </div>

        <div class="heading-decoration">
            <div class="heading-orb"></div>
            <div class="heading-orb second-orb"></div>
        </div>
    </section>


    <!-- HERO SLIDESHOW -->
    <section class="hero-slider">

        <!-- SLIDE 1 -->
        <div class="hero-slide active"
            style="background-image: linear-gradient(90deg, rgba(28,35,91,.96), rgba(47,52,123,.70), rgba(30,30,60,.12)), url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=85');">

            <div class="hero-content">
                <span class="hero-tag">✦ YOUR ACADEMIC JOURNEY</span>

                <h2>
                    Membimbing Hari Ini,<br>
                    <span>Menginspirasi Masa Depan.</span>
                </h2>

                <p>
                    Pantau progres mahasiswa, kelola konsultasi,
                    dan jadikan setiap bimbingan lebih bermakna.
                </p>

                <a href="#" class="hero-button">
                    Mulai Bimbingan <span>→</span>
                </a>
            </div>

            <div class="hero-number">01</div>
        </div>


        <!-- SLIDE 2 -->
        <div class="hero-slide"
            style="background-image: linear-gradient(90deg, rgba(82,39,116,.96), rgba(117,54,133,.70), rgba(30,30,60,.12)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=85');">

            <div class="hero-content">
                <span class="hero-tag">✦ STUDENT DEVELOPMENT</span>

                <h2>
                    Setiap Progres Kecil,<br>
                    <span>Adalah Langkah Besar.</span>
                </h2>

                <p>
                    Kenali perkembangan mahasiswa dan dukung
                    perjalanan mereka menyelesaikan skripsi.
                </p>

                <a href="#" class="hero-button">
                    Lihat Mahasiswa <span>→</span>
                </a>
            </div>

            <div class="hero-number">02</div>
        </div>


        <!-- SLIDE 3 -->
        <div class="hero-slide"
            style="background-image: linear-gradient(90deg, rgba(25,81,111,.96), rgba(34,114,139,.70), rgba(30,30,60,.12)), url('https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=1600&q=85');">

            <div class="hero-content">
                <span class="hero-tag">✦ BETTER COLLABORATION</span>

                <h2>
                    Kolaborasi yang Baik,<br>
                    <span>Hasil yang Terbaik.</span>
                </h2>

                <p>
                    Kelola komunikasi dan proses konsultasi
                    akademik mahasiswa dengan lebih mudah.
                </p>

                <a href="#" class="hero-button">
                    Lihat Pengajuan <span>→</span>
                </a>
            </div>

            <div class="hero-number">03</div>
        </div>


        <!-- TOMBOL SLIDESHOW -->
        <div class="slider-controls">

            <button class="slider-arrow prev-slide"
                aria-label="Slide sebelumnya">←</button>

            <div class="slider-dots">
                <button class="slider-dot active" data-slide="0"></button>
                <button class="slider-dot" data-slide="1"></button>
                <button class="slider-dot" data-slide="2"></button>
            </div>

            <button class="slider-arrow next-slide"
                aria-label="Slide selanjutnya">→</button>

        </div>

        <div class="slider-progress">
            <div class="slider-progress-bar"></div>
        </div>

    </section>


    <!-- STATISTIK DASHBOARD -->
    <section class="stats-grid">

        <!-- TOTAL MAHASISWA -->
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


        <!-- MENUNGGU VERIFIKASI -->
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


        <!-- BIMBINGAN DISETUJUI -->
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


        <!-- SESI BIMBINGAN -->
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


    <!-- KONTEN DASHBOARD -->
    <section class="dashboard-grid">

        <!-- TABEL PENGAJUAN BIMBINGAN -->
        <div class="content-card submissions-card">

            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">LATEST ACTIVITY</span>

                    <h2>Pengajuan Bimbingan</h2>

                    <p>
                        Periksa perkembangan pengajuan terbaru mahasiswa.
                    </p>
                </div>

                <a href="#" class="view-all">
                    Lihat Semua <span>→</span>
                </a>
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

                        <!-- MAHASISWA A -->
                        <tr>
                            <td>
                                <div class="student-cell">
                                    <div class="student-avatar avatar-purple">
                                        A
                                    </div>

                                    <div>
                                        <strong>Mahasiswa A</strong>
                                        <span>2210001</span>
                                    </div>
                                </div>
                            </td>

                            <td>Revisi Bab I</td>
                            <td>02 Des 2026</td>

                            <td>
                                <span class="status pending">
                                    ● Menunggu
                                </span>
                            </td>

                            <td>
                                <a href="#" class="action-button">
                                    Periksa →
                                </a>
                            </td>
                        </tr>


                        <!-- MAHASISWA B -->
                        <tr>
                            <td>
                                <div class="student-cell">
                                    <div class="student-avatar avatar-orange">
                                        B
                                    </div>

                                    <div>
                                        <strong>Mahasiswa B</strong>
                                        <span>2210002</span>
                                    </div>
                                </div>
                            </td>

                            <td>Konsultasi Bab II</td>
                            <td>04 Des 2026</td>

                            <td>
                                <span class="status approved">
                                    ● Disetujui
                                </span>
                            </td>

                            <td>
                                <a href="#" class="action-button">
                                    Detail →
                                </a>
                            </td>
                        </tr>


                        <!-- MAHASISWA C -->
                        <tr>
                            <td>
                                <div class="student-cell">
                                    <div class="student-avatar avatar-blue">
                                        C
                                    </div>

                                    <div>
                                        <strong>Mahasiswa C</strong>
                                        <span>2210003</span>
                                    </div>
                                </div>
                            </td>

                            <td>Revisi Metodologi</td>
                            <td>05 Des 2026</td>

                            <td>
                                <span class="status pending">
                                    ● Menunggu
                                </span>
                            </td>

                            <td>
                                <a href="#" class="action-button">
                                    Periksa →
                                </a>
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>


        <!-- RINGKASAN -->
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


            <!-- BIMBINGAN DISETUJUI -->
            <div class="progress-item">

                <div class="progress-heading">
                    <span>Bimbingan disetujui</span>
                    <strong>67%</strong>
                </div>

                <div class="progress-track">
                    <div class="progress-fill purple-fill"
                        style="width: 67%">
                    </div>
                </div>

            </div>


            <!-- MENUNGGU VERIFIKASI -->
            <div class="progress-item">

                <div class="progress-heading">
                    <span>Menunggu verifikasi</span>
                    <strong>33%</strong>
                </div>

                <div class="progress-track">
                    <div class="progress-fill orange-fill"
                        style="width: 33%">
                    </div>
                </div>

            </div>


            <!-- INFORMASI PENGINGAT -->
            <div class="quick-info">

                <div class="quick-info-icon">
                    <i data-lucide="lightbulb"></i>
                </div>

                <div>
                    <strong>Academic Reminder</strong>

                    <p>
                        Periksa pengajuan bimbingan secara berkala
                        agar proses konsultasi mahasiswa berjalan lancar.
                    </p>
                </div>

            </div>


            <a href="#" class="quick-link">
                Lihat Rekapitulasi <span>→</span>
            </a>

        </div>

    </section>


    <!-- INFORMASI -->
    <section class="information-banner">

        <div class="information-symbol">✦</div>

        <div>
            <span>GROW TOGETHER WITH SIBIM</span>

            <h2>
                Setiap bimbingan membawa mahasiswa lebih dekat pada impiannya.
            </h2>

            <p>
                Terima kasih telah menjadi bagian dari perjalanan akademik mereka.
            </p>
        </div>

        <div class="information-decoration">SIBIM</div>

    </section>

@endsection
