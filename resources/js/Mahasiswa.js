/*TANGGAL DASHBOARD MAHASISWA*/
const tanggal = document.getElementById('current-date');

if (tanggal) {
    const hariIni = new Date();

    tanggal.innerText = hariIni.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
}

/* slideshow di dashboard */
const slides = document.querySelectorAll('.welcome-slide');
const dots = document.querySelectorAll('.welcome-dots button');

let currentSlide = 0;
let slideInterval;

function showSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));

    slides[index].classList.add('active');
    dots[index].classList.add('active');

    currentSlide = index;
}

function nextSlide() {
    let next = (currentSlide + 1) % slides.length;
    showSlide(next);
}

if (slides.length > 0) {
    slideInterval = setInterval(nextSlide, 2000);

    dots.forEach(dot => {
        dot.addEventListener('click', function () {
            clearInterval(slideInterval);
            showSlide(Number(this.dataset.slide));
            slideInterval = setInterval(nextSlide, 2000);
        });
    });
}


/* konfir simpan profil */
const formProfil = document.querySelector('#form-profil');

if (formProfil) {
    formProfil.addEventListener('submit', function (event) {
        const yakin = confirm(
            'Apakah kamu yakin ingin menyimpan perubahan profil?'
        );

        if (!yakin) {
            event.preventDefault();
        }
    });
}

/* ANIMASI ANGKA DASHBOARD */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.counter').forEach(function (counter) {
        const target = Number(counter.dataset.target);
        counter.textContent = target;
    });
});