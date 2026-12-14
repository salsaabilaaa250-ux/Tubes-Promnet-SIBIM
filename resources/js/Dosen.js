document.addEventListener('DOMContentLoaded', function () {
    // Menampilkan ikon dari Lucide
    if (window.lucide) {
        window.lucide.createIcons();
    }

    // Menampilkan tanggal hari ini
    const tanggal = document.getElementById('current-date');

    if (tanggal) {
        tanggal.textContent = new Date().toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }

    // Mengatur slideshow pada dashboard
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slider-dot');

    let slideAktif = 0;

    function tampilkanSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });

        slideAktif = index;
    }

    if (slides.length > 0) {
        setInterval(() => {
            slideAktif = (slideAktif + 1) % slides.length;
            tampilkanSlide(slideAktif);
        }, 5000);
    }
});