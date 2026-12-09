<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIBIM | Sistem Informasi Bimbingan Skripsi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="logo">
            SI<span>BIM</span>
        </div>

        <div>
            <a href="/">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#fitur">Fitur</a>
            <a href="#alur">Alur Bimbingan</a>
            <a href="/login" class="login-btn">Login</a>
        </div>

    </nav>

    <!-- HERO -->
    <section class="hero">

        <h1>Sistem Informasi Bimbingan Skripsi</h1>

        <p>
            Selamat datang di SIBIM, sistem informasi berbasis web
            untuk membantu proses pencatatan dan monitoring
            bimbingan skripsi antara mahasiswa dan dosen pembimbing.
        </p>

        <a href="/login">Mulai Sekarang</a>

    </section>

    <!-- TENTANG -->
    <section class="section" id="tentang">

        <h2>Tentang SIBIM</h2>

        <p class="section-desc">
            SIBIM merupakan sistem yang dirancang untuk mempermudah
            mahasiswa dalam mengajukan bimbingan, mencatat hasil
            konsultasi, serta memantau perkembangan bimbingan skripsi
            secara terstruktur dan terintegrasi.
        </p>

    </section>

    <!-- FITUR -->
    <section class="section" id="fitur">

        <h2>Fitur Sistem</h2>

        <p class="section-desc">
            Berbagai fitur yang mendukung proses bimbingan skripsi.
        </p>

        <div class="feature-container">

            <div class="feature-card">
                <h3>Pengajuan Bimbingan</h3>
                <p>
                    Mahasiswa dapat mengajukan jadwal dan topik
                    konsultasi kepada dosen pembimbing.
                </p>
            </div>

            <div class="feature-card">
                <h3>Catatan Konsultasi</h3>
                <p>
                    Mencatat hasil konsultasi dan arahan revisi
                    dari dosen pembimbing.
                </p>
            </div>

            <div class="feature-card">
                <h3>Verifikasi Bimbingan</h3>
                <p>
                    Dosen dapat memeriksa dan memberikan
                    persetujuan terhadap aktivitas bimbingan.
                </p>
            </div>

            <div class="feature-card">
                <h3>Monitoring Bimbingan</h3>
                <p>
                    Memantau perkembangan dan status
                    bimbingan skripsi.
                </p>
            </div>

            <div class="feature-card">
                <h3>Riwayat Bimbingan</h3>
                <p>
                    Melihat catatan seluruh aktivitas
                    bimbingan yang telah dilakukan.
                </p>
            </div>

            <div class="feature-card">
                <h3>Rekapitulasi</h3>
                <p>
                    Menyediakan laporan dan rekapitulasi
                    aktivitas bimbingan skripsi.
                </p>
            </div>

        </div>

    </section>

    <!-- ALUR -->
    <section class="section" id="alur">

        <h2>Alur Bimbingan</h2>

        <p class="section-desc">
            Berikut tahapan proses bimbingan skripsi melalui SIBIM.
        </p>

        <div class="flow-container">

            <div class="flow-item">
                <h3>01. Pengajuan Bimbingan</h3>
                <p>Mahasiswa mengajukan bimbingan kepada dosen pembimbing.</p>
            </div>

            <div class="flow-item">
                <h3>02. Konsultasi</h3>
                <p>Mahasiswa melakukan konsultasi bersama dosen pembimbing.</p>
            </div>

            <div class="flow-item">
                <h3>03. Pencatatan</h3>
                <p>Mahasiswa mencatat hasil konsultasi dan arahan revisi.</p>
            </div>

            <div class="flow-item">
                <h3>04. Verifikasi</h3>
                <p>Dosen memeriksa dan memverifikasi catatan bimbingan.</p>
            </div>

            <div class="flow-item">
                <h3>05. Monitoring</h3>
                <p>Mahasiswa dapat melihat riwayat dan perkembangan bimbingan.</p>
            </div>

        </div>

    </section>

    <!-- INFORMASI -->
    <section class="information">

        <h2>Mulai Bimbingan Skripsimu</h2>

        <p>
            Silakan masuk menggunakan akun yang telah terdaftar
            untuk mengakses seluruh fitur SIBIM.
        </p>

        <a href="/login">Login Sekarang</a>

    </section>
    <div class="min-h-screen bg-purple-600 flex items-center justify-center">
    <h1 class="text-4xl font-bold text-white">
        SIBIM BERHASIL! 💜
    </h1>
    </div>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 SIBIM - Sistem Informasi Bimbingan Skripsi</p>
    </footer>

</body>
</html>
