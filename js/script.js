
/* ================= NAVBAR MOBILE ================= */

const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");

menuToggle.addEventListener("click", () => {
    const isOpen = navMenu.classList.toggle("show");

    menuToggle.setAttribute("aria-expanded", isOpen);
});

// Tutup menu setelah link diklik
document.querySelectorAll(".nav-link").forEach(link => {
    link.addEventListener("click", () => {
        navMenu.classList.remove("show");
        menuToggle.setAttribute("aria-expanded", "false");
    });
});


/* ================= HERO CAROUSEL ================= */

const slides = document.querySelectorAll(".hero-slide");
const indicators = document.querySelectorAll(".indicator");

const prevButton = document.getElementById("prevSlide");
const nextButton = document.getElementById("nextSlide");

let currentSlide = 0;
let slideInterval;

function showSlide(index) {

    slides.forEach(slide => {
        slide.classList.remove("active");
    });

    indicators.forEach(indicator => {
        indicator.classList.remove("active");
    });

    currentSlide = (index + slides.length) % slides.length;

    slides[currentSlide].classList.add("active");
    indicators[currentSlide].classList.add("active");
}

function nextSlide() {
    showSlide(currentSlide + 1);
}

function prevSlide() {
    showSlide(currentSlide - 1);
}

// Tombol berikutnya
nextButton.addEventListener("click", () => {
    nextSlide();
    resetInterval();
});

// Tombol sebelumnya
prevButton.addEventListener("click", () => {
    prevSlide();
    resetInterval();
});

// Klik indikator
indicators.forEach((indicator, index) => {
    indicator.addEventListener("click", () => {
        showSlide(index);
        resetInterval();
    });
});

// Pergantian otomatis setiap 5 detik
function startInterval() {
    slideInterval = setInterval(nextSlide, 5000);
}

function resetInterval() {
    clearInterval(slideInterval);
    startInterval();
}

startInterval();
    