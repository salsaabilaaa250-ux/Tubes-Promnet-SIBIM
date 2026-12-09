<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIBIM | Sistem Informasi Bimbingan Skripsi</title>

    @vite([
        'resources/css/app.css',
        'resources/css/Guest.css',
        'resources/js/app.js',
        'resources/js/Guest.js'
    ])
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <a href="/" class="logo">
            SI<span>BIM.</span>
        </a>

        <div class="nav-menu">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#fitur">Fitur</a>
            <a href="#alur">Alur Bimbingan</a>
            <a href="/login" class="login-btn">Masuk ↗</a>
        </div>

    </nav>


    <!-- HERO -->
    <section class="hero" id="beranda">

        <div class="hero-content">

            <span class="hero-label">
                ✦ SISTEM INFORMASI BIMBINGAN SKRIPSI
            </span>

            <h1>
                Bimbingan Skripsi
                <span>Jadi Lebih Terarah.</span>
            </h1>

            <p>
                Kelola proses bimbingan skripsi dengan lebih mudah.
                Mulai dari pengajuan, konsultasi, hingga pemantauan
                perkembangan dalam satu sistem.
            </p>

            <div class="hero-buttons">
                <a href="/login" class="primary-btn">
                    Mulai Sekarang →
                </a>

                <a href="#tentang" class="secondary-btn">
                    Kenali SIBIM
                </a>
            </div>

        </div>


        <!-- MOCKUP ALUR BIMBINGAN -->
        <div class="hero-visual">

            <div class="visual-decoration"></div>

            <div class="preview-card">

                <div class="preview-header">
                    <div>
                        <span>SIBIM</span>
                        <h3>Alur Bimbingan</h3>
                    </div>

                    <div class="preview-icon">✦</div>
                </div>

                <div class="preview-item">
                    <div class="preview-number">01</div>
                    <div>
                        <h4>Pengajuan Bimbingan</h4>
                        <p>Mahasiswa mengajukan konsultasi</p>
                    </div>
                </div>

                <div class="preview-item">
                    <div class="preview-number">02</div>
                    <div>
                        <h4>Verifikasi Dosen</h4>
                        <p>Dosen memeriksa pengajuan</p>
                    </div>
                </div>

                <div class="preview-item">
                    <div class="preview-number">03</div>
                    <div>
                        <h4>Catatan Bimbingan</h4>
                        <p>Hasil konsultasi tercatat</p>
                    </div>
                </div>

                <div class="preview-item">
                    <div class="preview-number">04</div>
                    <div>
                        <h4>Monitoring</h4>
                        <p>Perkembangan dapat dipantau</p>
                    </div>
                </div>

            </div>

            <div class="floating-note">
                ✨ Bimbingan lebih terorganisir
            </div>

        </div>

    </section>


    <!-- TENTANG -->
    <section class="section" id="tentang">

        <span class="section-label">TENTANG SIBIM</span>

        <h2>
            Satu tempat untuk
            mengelola bimbingan skripsi.
        </h2>

        <p class="section-desc">
            SIBIM merupakan sistem informasi berbasis web yang
            membantu mahasiswa dan dosen dalam mengelola proses
            bimbingan skripsi secara terstruktur dan terintegrasi.
        </p>

    </section>


    <!-- FITUR -->
    <section class="section feature-section" id="fitur">

        <span class="section-label">FITUR SISTEM</span>

        <h2>Semua kebutuhan bimbingan dalam satu sistem.</h2>

        <p class="section-desc">
            Fitur yang membantu setiap tahap proses bimbingan skripsi.
        </p>

        <div class="feature-container">

            <div class="feature-card">
                <div class="feature-icon">📝</div>
                <h3>Pengajuan Bimbingan</h3>
                <p>Mahasiswa dapat mengajukan jadwal dan topik konsultasi kepada dosen.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📚</div>
                <h3>Catatan Konsultasi</h3>
                <p>Mencatat hasil konsultasi dan arahan revisi dari dosen pembimbing.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">✓</div>
                <h3>Verifikasi Bimbingan</h3>
                <p>Dosen dapat memeriksa dan menyetujui aktivitas bimbingan.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Monitoring Bimbingan</h3>
                <p>Memantau perkembangan dan status bimbingan skripsi.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🗂️</div>
                <h3>Riwayat Bimbingan</h3>
                <p>Melihat catatan seluruh aktivitas bimbingan yang telah dilakukan.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Rekapitulasi</h3>
                <p>Menyediakan laporan aktivitas bimbingan skripsi.</p>
            </div>

        </div>

    </section>


    <!-- ALUR BIMBINGAN -->
    <section class="section flow-section" id="alur">

        <span class="section-label">TAHAPAN BIMBINGAN</span>

        <h2>Bagaimana SIBIM bekerja?</h2>

        <p class="section-desc">
            Proses bimbingan skripsi melalui beberapa tahapan berikut.
        </p>

        <div class="flow-container">

            <div class="flow-item">
                <span>01</span>
                <h3>Pengajuan</h3>
                <p>Mahasiswa mengajukan bimbingan.</p>
            </div>

            <div class="flow-item">
                <span>02</span>
                <h3>Konsultasi</h3>
                <p>Mahasiswa melakukan konsultasi dengan dosen.</p>
            </div>

            <div class="flow-item">
                <span>03</span>
                <h3>Pencatatan</h3>
                <p>Hasil konsultasi dicatat dalam sistem.</p>
            </div>

            <div class="flow-item">
                <span>04</span>
                <h3>Verifikasi</h3>
                <p>Dosen memeriksa catatan bimbingan.</p>
            </div>

            <div class="flow-item">
                <span>05</span>
                <h3>Monitoring</h3>
                <p>Perkembangan bimbingan dapat dipantau.</p>
            </div>

        </div>

    </section>


    <!-- AJAKAN LOGIN -->
    <section class="information">

        <h2>Siap memulai bimbingan skripsi?</h2>

        <p>
            Masuk ke SIBIM untuk mengakses seluruh fitur
            bimbingan skripsi.
        </p>

        <a href="/login">Masuk ke SIBIM ↗</a>

    </section>


    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 SIBIM - Sistem Informasi Bimbingan Skripsi</p>
    </footer>

</body>
</html>
