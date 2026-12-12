<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest | SIBIM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/Guest.css'])
</head>

<body>

    @include('Partials.Guest.Navbar')

    <main>

        <!-- HERO -->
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
                    Kelola pengajuan, konsultasi, dan perjalanan
                    bimbingan skripsimu dalam satu ruang digital
                    yang lebih terarah, terstruktur, dan transparan.
                </p>

                <div class="hero-buttons">
                    <a href="{{ route('login') }}" class="btn-hero">
                        Mulai Sekarang <span>↗</span>
                    </a>

                    <a href="#tentang" class="btn-outline">
                        Kenali SIBIM <span>↓</span>
                    </a>
                </div>

                <div class="hero-note">
                    <span class="note-line"></span>
                    <span>One platform for a better academic journey.</span>
                </div>
            </div>

            <!-- SLIDESHOW -->
            <div class="hero-visual">

                <div class="visual-orbit orbit-one"></div>
                <div class="visual-orbit orbit-two"></div>

                <div class="hero-image">

                    <div class="hero-slides">

                        <div class="hero-slide active">
                            <img
                                src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1100&auto=format&fit=crop&q=85"
                                alt="Mahasiswa belajar bersama">
                        </div>

                        <div class="hero-slide">
                            <img
                                src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=1100&auto=format&fit=crop&q=85"
                                alt="Diskusi dan konsultasi akademik">
                        </div>

                        <div class="hero-slide">
                            <img
                                src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=1100&auto=format&fit=crop&q=85"
                                alt="Mahasiswa berdiskusi">
                        </div>

                    </div>

                    <div class="image-overlay"></div>

                    <div class="image-caption">
                        <span class="caption-label">ACADEMIC COMPANION</span>
                        <h3>Every Progress<br>Matters.</h3>
                        <p>Make every guidance session count.</p>
                    </div>

                    <div class="slide-indicators">
                        <button class="slide-dot active" data-slide="0" aria-label="Slide 1"></button>
                        <button class="slide-dot" data-slide="1" aria-label="Slide 2"></button>
                        <button class="slide-dot" data-slide="2" aria-label="Slide 3"></button>
                    </div>

                </div>

                <div class="floating-note">
                    <span class="floating-icon">✦</span>
                    <div>
                        <strong>Stay on Track</strong>
                        <small>Your journey, organized.</small>
                    </div>
                </div>

                <div class="visual-decoration">SIBIM.</div>

            </div>

            <div class="hero-bottom">
                <span>SCROLL TO EXPLORE</span>
                <span class="scroll-line"></span>
            </div>

        </section>


        <!-- ABOUT -->
        <section class="guest-about" id="tentang">

            <div class="about-content">
                <span class="section-label">01 — ABOUT SIBIM</span>

                <h2>
                    A Better Way to
                    <span>Guide Your Journey.</span>
                </h2>

                <p>
                    SIBIM (Sistem Informasi Bimbingan Skripsi)
                    merupakan platform yang dirancang untuk membantu
                    mahasiswa dan dosen dalam mengelola proses
                    bimbingan skripsi secara terstruktur.
                </p>

                <p>
                    Melalui SIBIM, proses pengajuan, konsultasi,
                    verifikasi, hingga pemantauan riwayat bimbingan
                    dapat dilakukan dalam satu sistem.
                </p>
            </div>

            <div class="about-highlight">
                <div class="highlight-top">
                    <span>OUR PURPOSE</span>
                    <span>✦</span>
                </div>

                <div class="highlight-icon">✧</div>

                <h3>One System.<br>One Clear Direction.</h3>

                <p>
                    Mewujudkan proses bimbingan skripsi yang
                    lebih mudah, tertata, dan transparan.
                </p>

                <div class="highlight-bottom">SIBIM — ACADEMIC COMPANION</div>
            </div>

        </section>


        <!-- FEATURES -->
        <section class="guest-features" id="fitur">

            <div class="features-heading">
                <span class="section-label">02 — WHAT WE OFFER</span>

                <h2>
                    Everything You Need,
                    <span>In One Place.</span>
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
                        Ajukan permohonan bimbingan skripsi
                        kepada dosen pembimbing dengan mudah.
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
                        Dosen dapat memeriksa dan memberikan
                        persetujuan terhadap pengajuan.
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
                        Simpan hasil konsultasi dan perkembangan
                        bimbingan skripsi secara terorganisir.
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
                        Pantau riwayat dan perkembangan
                        bimbingan secara lebih terstruktur.
                    </p>
                </div>

            </div>

        </section>


        <!-- FLOW -->
        <section class="guest-flow" id="alur">

            <div class="flow-heading">
                <span class="section-label">03 — HOW IT WORKS</span>

                <h2>
                    Four Steps.
                    <span>One Better Journey.</span>
                </h2>

                <p>
                    Proses bimbingan skripsi yang lebih terarah
                    melalui empat tahapan utama.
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


        <!-- ROLES -->
        <section class="guest-roles" id="role">

            <div class="roles-heading">
                <span class="section-label">04 — WHO IT'S FOR</span>

                <h2>
                    One Platform,
                    <span>Different Roles.</span>
                </h2>

                <p>
                    Dirancang untuk mendukung kebutuhan
                    setiap pengguna dalam proses bimbingan.
                </p>
            </div>

            <div class="roles-container">

                <div class="role-card">
                    <div class="role-icon">✦</div>
                    <span>01 / MANAGEMENT</span>
                    <h3>Admin</h3>
                    <p>
                        Mengelola data pengguna, data akademik,
                        serta memantau aktivitas bimbingan.
                    </p>
                </div>

                <div class="role-card">
                    <div class="role-icon">✧</div>
                    <span>02 / SUPERVISOR</span>
                    <h3>Dosen</h3>
                    <p>
                        Memverifikasi pengajuan, memberikan
                        bimbingan, dan mencatat hasil konsultasi.
                    </p>
                </div>

                <div class="role-card">
                    <div class="role-icon">◇</div>
                    <span>03 / STUDENT</span>
                    <h3>Mahasiswa</h3>
                    <p>
                        Mengajukan bimbingan, melihat catatan
                        konsultasi, dan memantau perkembangan.
                    </p>
                </div>

            </div>

        </section>


        <!-- CTA -->
        <section class="guest-cta">

            <div class="cta-glow"></div>

            <span class="section-label">YOUR JOURNEY STARTS HERE</span>

            <h2>
                Make Your Thesis Journey
                <span>Count.</span>
            </h2>

            <p>
                Kelola perjalanan skripsimu dengan lebih
                terarah bersama SIBIM.
            </p>

            <a href="{{ route('login') }}" class="btn-hero">
                Masuk ke SIBIM <span>↗</span>
            </a>

        </section>

    </main>

    @include('Partials.Guest.Footer')


    <!-- JAVASCRIPT -->
    <script>
        // Smooth scrolling
        document.querySelectorAll('.guest-menu a, .btn-outline').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');

                if (href && href.startsWith('#')) {
                    const target = document.querySelector(href);

                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });

        // Hero slideshow
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.slide-dot');

        let currentSlide = 0;
        let slideTimer;

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            currentSlide = index;

            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        function nextSlide() {
            const next = (currentSlide + 1) % slides.length;
            showSlide(next);
        }

        function startSlideshow() {
            clearInterval(slideTimer);
            slideTimer = setInterval(nextSlide, 4500);
        }

        dots.forEach(dot => {
            dot.addEventListener('click', function() {
                showSlide(Number(this.dataset.slide));
                startSlideshow();
            });
        });

        if (slides.length > 0) {
            startSlideshow();
        }
    </script>

</body>
</html>
