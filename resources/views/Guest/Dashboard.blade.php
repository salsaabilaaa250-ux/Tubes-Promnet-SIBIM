<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest | SIBIM</title>

    @vite(['resources/css/Guest.css', 'resources/js/Guest.js'])
</head>

<body>

    @include('Partials.Guest.Navbar')

    <main>
        <!-- Hero bosh -->
        <section class="guest-hero" id="beranda">

            <div class="hero-glow hero-glow-one"></div>
            <div class="hero-glow hero-glow-two"></div>

            <div class="hero-content">

                <span class="hero-label">
                    <span class="label-dot"></span>
                    SISTEM INFORMASI BIMBINGAN SKRIPSI
                </span>

                <h1>
                    Dari Judul Hingga ACC,
                    <span>Semua Terpantau Rapi.</span>
                </h1>

                <p>
                    Ucapkan selamat tinggal pada proses bimbingan yang ribet dan bikin pusing.
                    Pantau setiap progres, bereskan revisi,
                    dan selangkah lebih dekat menuju toga impianmu!
                </p>

                <div class="hero-buttons">
                    <a href="{{ route('login') }}" class="btn-hero">
                        Mulai Sekarang <span>↗</span>
                    </a>

                    <a href="#tentang" class="btn-outline">
                        Kenali SIBIM <span>↓</span>
                    </a>
                </div>
            </div>
            
            <div class="hero-visual">

                <div class="hero-image">
                    <div class="hero-slides">
                        <div class="hero-slide active">
                            <img src="{{ asset('images/Guest1.jpeg') }}" alt="Bimbingan Skripsi">
                        </div>

                        <div class="hero-slide">
                            <img src="{{ asset('images/Guest2.jpeg') }}" alt="Konsultasi Skripsi">
                        </div>

                        <div class="hero-slide">
                            <img src="{{ asset('images/Guest3.jpeg') }}" alt="Mahasiswa dan Dosen">
                        </div>
                    </div>

                    <div class="image-overlay"></div>
                    <!-- caption foto -->
                    <div class="image-caption">
                        <span class="caption-label">ACADEMIC COMPANION</span>
                        <h4>
                            Every Process<br>
                            Is a Gift.
                        </h4>
                    </div>
                </div>
            </div>
        </section>

        <!-- About -->
        <section class="guest-about" id="tentang">

            <div class="about-content">

                <span class="section-label">01 — ABOUT SIBIM</span>

                <h2>
                    Satu Ruang Digital untuk Bimbingan
                    <span>Tanpa Hambatan.</span>
                </h2>

                <p>
                    SIBIM (Sistem Informasi Bimbingan Skripsi) hadir sebagai jembatan digital
                    yang mempermudah koordinasi antara mahasiswa dan dosen pembimbing selama masa
                    penyusunan tugas akhir. Mulai dari pengaturan jadwal konsultasi, pengiriman draf,
                    hingga pencatatan riwayat revisi, semuanya terdokumentasi otomatis dan transparan
                    dalam satu tempat hingga siap sidang.
                </p>

            </div>

            <div class="about-highlight">

                <div class="highlight-top">
                    <span>OUR PURPOSE</span>
                    <span>✦</span>
                </div>

                <div class="highlight-icon">✧</div>

                <h3>
                    One System.<br>
                    One Clear Direction.
                </h3>

                <p>
                    Dirancang untuk menghilangkan hambatan komunikasi antara mahasiswa dan dosen pembimbing di era digital.
                    Mulai dari pengajuan jadwal bimbingan hingga evaluasi tiap bab,
                    seluruh tahapan terdokumentasi secara real-time agar
                    proses bimbingan berjalan lebih efisien, terukur, dan bebas miskomunikasi.
                </p>

                <div class="highlight-bottom">
                    SIBIM — ACADEMIC COMPANION
                </div>

            </div>

        </section>

        <!-- Fitur -->
        <section class="guest-features" id="fitur">

            <div class="features-heading">

                <span class="section-label">02 — WHAT WE OFFER</span>

                <h2>
                    Semua Kebutuhan Bimbingan,
                    <span>Dalam Satu Tempat.</span>
                </h2>

                <p>
                    Berbagai fitur untuk membantu setiap tahap
                    perjalanan bimbingan skripsi.
                </p>

            </div>

            <div class="features-container">

                <div class="feature-card">
                    <div class="feature-top">
                        <span>01</span>
                        <span class="feature-icon">↗</span>
                    </div>
                    <div class="feature-symbol">✎</div>
                    <h3>Pengajuan Bimbingan</h3>
                    <p>
                        Ajukan jadwal bimbingan dan kirim topik konsultasi
                        ke dosen pembimbing hanya dalam beberapa klik,
                        tanpa perlu antre atau menunggu balasan pesan yang tenggelam.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-top">
                        <span>02</span>
                        <span class="feature-icon">↗</span>
                    </div>
                    <div class="feature-symbol">✓</div>
                    <h3>Verifikasi Bimbingan</h3>
                    <p>
                        Dosen dapat langsung meninjau permohonan,
                        menyesuaikan jadwal, dan memberikan persetujuan (ACC)
                        secara cepat dan transparan.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-top">
                        <span>03</span>
                        <span class="feature-icon">↗</span>
                    </div>
                    <div class="feature-symbol">▤</div>
                    <h3>Catatan Konsultasi</h3>
                    <p>
                        Simpan seluruh arahan, poin revisi, dan hasil diskusi
                        tiap sesi bimbingan dengan rapi agar mudah dibuka
                        kembali kapan pun dibutuhkan.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-top">
                        <span>04</span>
                        <span class="feature-icon">↗</span>
                    </div>
                    <div class="feature-symbol">⌁</div>
                    <h3>Monitoring Bimbingan</h3>
                    <p>
                        Pantau sejauh mana progres skripsimu berjalan
                        lewat riwayat bimbingan yang terstruktur
                        dari bab awal hingga siap maju sidang.
                    </p>
                </div>

            </div>

        </section>

        <!-- Alur -->
        <section class="guest-flow" id="alur">

            <div class="flow-heading">

                <span class="section-label">03 — HOW IT WORKS</span>

                <h2>
                    Empat Langkah Mudah,
                    <span>Perjalanan Lebih Terarah.</span>
                </h2>

                <p>
                    Alur bimbingan skripsi yang dirancang simpel agar setiap
                    tahap berjalan lancar tanpa kebingungan.
                </p>

            </div>

            <div class="flow-container">

                <div class="flow-card">
                    <div class="flow-number">01</div>
                    <h3>Pengajuan</h3>
                    <p>
                        Mahasiswa mengajukan permohonan
                        bimbingan melalui sistem.
                    </p>
                </div>

                <div class="flow-card">
                    <div class="flow-number">02</div>
                    <h3>Verifikasi</h3>
                    <p>
                        Dosen memeriksa dan menyetujui
                        pengajuan bimbingan.
                    </p>
                </div>

                <div class="flow-card">
                    <div class="flow-number">03</div>
                    <h3>Konsultasi</h3>
                    <p>
                        Mahasiswa melakukan bimbingan
                        dan mencatat hasil konsultasi.
                    </p>
                </div>

                <div class="flow-card">
                    <div class="flow-number">04</div>
                    <h3>Monitoring</h3>
                    <p>
                        Perkembangan dan riwayat bimbingan
                        dapat dipantau melalui sistem.
                    </p>
                </div>

            </div>

        </section>


        <!-- Detik detik footer -->
        <section class="guest-cta">

            <div class="cta-glow"></div>

            <span class="section-label">YOUR JOURNEY STARTS HERE</span>

            <h2>
                Siap Kawal Skripsimu Sampai
                <span>Sah di-ACC</span>
            </h2>

            <p>
                Pantau setiap progres kecilmu hari ini
                menuju hari kelulusan yang sudah menanti.
            </p>

            <a href="{{ route('login') }}" class="btn-hero">
                Masuk ke SIBIM <span>↗</span>
            </a>

        </section>

    </main>

    {{-- manggil si footer --}}
    @include('Partials.Guest.Footer')

</body>
</html>