document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // 1. SMOOTH SCROLL NAVIGATION
    // =========================================

    const navbar = document.querySelector('.guest-navbar');

    const navigationLinks = document.querySelectorAll(
        '.guest-menu a[href^="#"], .btn-outline[href^="#"]'
    );

    navigationLinks.forEach(link => {

        link.addEventListener('click', function (e) {

            const href = this.getAttribute('href');

            if (!href || href === '#') return;

            const target = document.getElementById(href.substring(1));

            if (!target) return;

            e.preventDefault();

            // Mengambil tinggi navbar
            const navbarHeight = navbar
                ? navbar.offsetHeight
                : 0;

            // Menghitung posisi section
            const targetPosition =
                target.getBoundingClientRect().top +
                window.pageYOffset -
                navbarHeight;

            // Scroll ke posisi section
            window.scrollTo({
                top: Math.max(0, targetPosition),
                behavior: 'smooth'
            });

        });

    });


    // =========================================
    // 2. HERO SLIDESHOW
    // =========================================

    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slide-dot');

    let currentSlide = 0;
    let slideTimer = null;

    // Menampilkan slide yang dipilih
    function showSlide(index) {

        if (slides.length === 0) return;

        slides.forEach(slide => {
            slide.classList.remove('active');
        });

        dots.forEach(dot => {
            dot.classList.remove('active');
        });

        currentSlide = index;

        slides[currentSlide].classList.add('active');

        if (dots[currentSlide]) {
            dots[currentSlide].classList.add('active');
        }

    }


    // Berpindah ke foto berikutnya
    function nextSlide() {

        if (slides.length <= 1) return;

        currentSlide = (currentSlide + 1) % slides.length;

        showSlide(currentSlide);

    }


    // Menjalankan slideshow otomatis
    function startSlideshow() {

        clearInterval(slideTimer);

        if (slides.length > 1) {
            slideTimer = setInterval(nextSlide, 4500);
        }

    }


    // Klik indikator untuk memilih foto
    dots.forEach((dot, index) => {

        dot.addEventListener('click', function () {

            if (index >= slides.length) return;

            showSlide(index);

            // Mengulang timer setelah indikator diklik
            startSlideshow();

        });

    });


    // Menampilkan foto pertama
    if (slides.length > 0) {

        showSlide(0);

        startSlideshow();

    }

});
