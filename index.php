<?php
// index.php
require_once 'includes/header.php';

?>

<!DOCTYPE html>
<html lang="de">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baubora.de</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:'Inter',sans-serif;
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            overflow-x:hidden;
            background:#fff;
        }

        .hero-container{
            position:relative;
            width:100%;
            height:100vh;
            min-height:700px;
            overflow:hidden;
        }

        .hero-img{
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            object-fit:cover;
            object-position:center;
            will-change:transform,opacity;
        }

        .hero-overlay{
            position:absolute;
            inset:0;
            background:linear-gradient(
                110deg,
                rgba(0,0,0,0.70) 0%,
                rgba(0,0,0,0.45) 45%,
                rgba(0,0,0,0.20) 100%
            );
            z-index:20;
        }

        .blue-card{
            background:#12227E;
            border:1px solid rgba(255,255,255,0.12);
            box-shadow:0 25px 50px rgba(0,0,0,0.35);
            backdrop-filter:blur(10px);
        }

        .btn-white{
            background:#fff;
            color:#12227E;
            font-weight:700;
            transition:0.3s ease;
        }

        .btn-white:hover{
            transform:translateY(-3px);
            background:#f3f4f6;
        }

        .dot-active{
            background:#f59e0b !important;
            transform:scale(1.3);
            box-shadow:0 0 10px rgba(245,158,11,.7);
        }


        @media(max-width:768px){

            .hero-container{
                min-height:100vh;
            }

            .blue-card{
                width:100%;
            }
        }

    </style>
</head>

<body>

<?php

$images = [
    '/assets/hero1.webp',
    '/assets/hero2.webp'
];

$image1 = $images[0];
$image2 = $images[1];

$logo_svg = '/assets/sllogan.svg';

?>

<div class="hero-container">

    <!-- IMAGES -->
    <img
        id="heroImg1"
        class="hero-img"
        src="<?php echo htmlspecialchars($image1); ?>"
        alt="Hero Image 1"
    >

    <img
        id="heroImg2"
        class="hero-img"
        src="<?php echo htmlspecialchars($image2); ?>"
        alt="Hero Image 2"
        style="opacity:0; transform:translateX(100%);"
    >

    <!-- OVERLAY -->
    <div class="hero-overlay"></div>

    <!-- CONTENT -->
    <div class="relative z-30 h-full flex flex-col justify-between">

        <!-- TOP -->
        <div class="flex justify-end px-6 md:px-12 pt-6 mb-5 md:mb-0">

            <div class="right-logo max-w-[100px] md:max-w-[130px]">
                <img
                    src="<?php echo htmlspecialchars($logo_svg); ?>"
                    alt="Logo"
                    class="w-full h-auto"
                >
            </div>

        </div>

        <!-- CENTER -->
        <div class="flex-1 flex items-center px-6 md:px-12 lg:px-20 pb-20 md:-translate-y-60 ">

            <div class="blue-card rounded-2xl p-7  max-w-md">

                <h1 class="text-white text-xl md:text-3xl font-bold leading-tight mb-8">
                    Ihr Spezialist für Sanierung & Gebäudeservice in München und Umgebung
                </h1>

                <div class="space-y-4 mb-8">

                    <div class="flex items-start gap-1 text-white">

                        <svg class="w-6 h-6 mt-0.5 flex-shrink-0"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2.5"
                                d="M5 13l4 4L19 7">
                            </path>

                        </svg>

                        <span class="text-md">
                            Kostenlose Beratung durch zertifizierte Sachverständige
                        </span>

                    </div>

                    <div class="flex items-start gap-3 text-white">

                        <svg class="w-6 h-6 mt-0.5 flex-shrink-0"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2.5"
                                d="M5 13l4 4L19 7">
                            </path>

                        </svg>

                        <span class="text-md">
                            Realistische 3D-Visualisierung kostenlos
                        </span>

                    </div>

                    <div class="flex items-start gap-3 text-white">

                        <svg class="w-6 h-6 mt-0.5 flex-shrink-0"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2.5"
                                d="M5 13l4 4L19 7">
                            </path>

                        </svg>

                        <span class="text-md">
                            Faire Festpreise statt Überraschungskosten
                        </span>

                    </div>

                    <div class="flex items-start gap-3 text-white">

                        <svg class="w-6 h-6 mt-0.5 flex-shrink-0"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2.5"
                                d="M5 13l4 4L19 7">
                            </path>

                        </svg>

                        <span class="text-md">
                            Alles aus einer Hand in München & Umgebung
                        </span>

                    </div>

                </div>

                <a href="kontakt.php" 
                   class="btn-white inline-flex items-center justify-center px-8 py-4 rounded-md text-md shadow-xl">
                    Kontaktiere uns
                </a>

            </div>

        </div>

        <!-- DOTS -->
        <div class="absolute bottom-8 left-0 right-0 flex justify-center gap-3 z-40">

            <div
                id="dotFirst"
                class="w-3 h-3 hidden rounded-full bg-white/80 transition-all duration-300 cursor-pointer">
            </div>

            <div
                id="dotSecond"
                class="w-3 h-3 hidden rounded-full bg-white/40 transition-all duration-300 cursor-pointer">
            </div>

        </div>

    </div>

</div>

<script>

(function () {

    const img1 = document.getElementById("heroImg1");
    const img2 = document.getElementById("heroImg2");

    const dot1 = document.getElementById("dotFirst");
    const dot2 = document.getElementById("dotSecond");

    let current = 1;
    let isAnimating = false;

    function updateDots() {

        if (current === 1) {

            dot1.classList.add("dot-active");
            dot2.classList.remove("dot-active");

        } else {

            dot2.classList.add("dot-active");
            dot1.classList.remove("dot-active");
        }
    }

    function resetImage(img) {

        img.style.transition = "none";
        img.style.transform = "translateX(0) scale(1)";
    }

    function zoomImage(img) {

        img.style.transition = "transform 1s ease";
        img.style.transform = "translateX(0) scale(1.12)";
    }

    function switchImages() {

        if (isAnimating) return;

        isAnimating = true;

        const activeImg = current === 1 ? img1 : img2;
        const nextImg = current === 1 ? img2 : img1;

        // PREPARE NEXT IMAGE
        nextImg.style.transition = "none";
        nextImg.style.opacity = "1";
        nextImg.style.transform = "translateX(100%) scale(1)";
        nextImg.style.zIndex = "20";

        activeImg.style.zIndex = "10";

        // REFLOW
        void nextImg.offsetWidth;

        // ANIMATION
        nextImg.style.transition = "transform 0.8s ease, opacity 0.8s ease";
        activeImg.style.transition = "transform 0.8s ease, opacity 0.8s ease";

        nextImg.style.transform = "translateX(0) scale(1)";
        activeImg.style.transform = "translateX(-100%) scale(1)";
        activeImg.style.opacity = "0";

        setTimeout(() => {

            activeImg.style.transition = "none";
            activeImg.style.transform = "translateX(100%) scale(1)";
            activeImg.style.opacity = "0";

            nextImg.style.zIndex = "10";

            current = current === 1 ? 2 : 1;

            updateDots();

            isAnimating = false;

            startLoop();

        }, 850);
    }

    function startLoop() {

        const activeImg = current === 1 ? img1 : img2;

        resetImage(activeImg);

        // 1 second normal
        setTimeout(() => {

            // zoom in
            zoomImage(activeImg);

            // stay zoomed 1 second
            setTimeout(() => {

                switchImages();

            }, 1000);

        }, 1000);
    }

    // DOT CONTROLS
    dot1.addEventListener("click", () => {

        if (current !== 1 && !isAnimating) {

            switchImages();
        }
    });

    dot2.addEventListener("click", () => {

        if (current !== 2 && !isAnimating) {

            switchImages();
        }
    });

    // INITIAL STATE
    img1.style.opacity = "1";
    img1.style.transform = "translateX(0)";
    img1.style.zIndex = "10";

    img2.style.opacity = "0";
    img2.style.transform = "translateX(100%)";
    img2.style.zIndex = "5";

    updateDots();

    startLoop();

})();

</script>
 <!-- SECTION 2 - PARTNER LOGOS (SLIDER QE PUNON NE TE GJITHA PAJISJET) -->
<section class="partner-section py-8 md:py-10 bg-white overflow-hidden -mt-6">

    <div class="w-[90%] mx-auto relative">

        <!-- SLIDER WRAPPER -->
        <div class="overflow-hidden relative">

            <!-- LEFT ARROW -->
            <button
                class="partner-arrow absolute left-0 top-1/2 -translate-y-1/2 z-10
                w-10 h-10 md:w-12 md:h-12 rounded-full bg-white
                shadow-lg text-[#12227E] text-xl transition hover:bg-[#12227E] hover:text-white"
                id="partnerPrev">
                &#10094;
            </button>

            <!-- SLIDER -->
            <div
                class="partner-slider flex transition-all duration-500 ease-in-out"
                id="partnerSlider">

                <?php for($i = 1; $i <= 9; $i++): ?>
                    <div class="partner-slide flex justify-center items-center p-2">
                        <img
                            src="/assets/section2<?php echo $i; ?>.webp"
                            alt="Partner Logo <?php echo $i; ?>"
                            class="w-full max-w-[170px] md:max-w-[230px] lg:max-w-[280px]
                            h-[90px] md:h-[130px] lg:h-[170px]
                            object-contain transition duration-300 hover:scale-105"
                        >
                    </div>
                <?php endfor; ?>

            </div>

            <!-- RIGHT ARROW -->
            <button
                class="partner-arrow absolute right-0 top-1/2 -translate-y-1/2 z-10
                w-10 h-10 md:w-12 md:h-12 rounded-full bg-white
                shadow-lg text-[#12227E] text-xl transition hover:bg-[#12227E] hover:text-white"
                id="partnerNext">
                &#10095;
            </button>

        </div>

        <!-- DOTS -->
        <div class="partner-dots flex justify-center items-center gap-1.5 mt-3" id="partnerDots"></div>

    </div>

</section>

<style>

.partner-section {
    width: 95%;
    margin: auto;
    padding: 25px 0; /* Reduced padding */
    background: #fff;
    overflow: hidden;
}

.partner-slider {
    display: flex;
    transition: transform .5s linear;
    align-items: center;
}

.partner-slide {
    flex-shrink: 0;
    padding: 0 4px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.partner-slide img {
    width: 100%;
    max-width: 170px;
    height: 95px;
    object-fit: contain;
    transition: .3s ease;
}

.partner-slide img:hover {
    transform: scale(1.05);
}

/* ARROWS */
.partner-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 42px;
    height: 42px;
    border: none;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 5px 15px rgba(0,0,0,.12);
    cursor: pointer;
    z-index: 20;
    font-size: 20px;
    color: #12227E;
    transition: .3s;
}

.partner-arrow:hover {
    background: #12227E;
    color: #fff;
}

/* DOTS */
.partner-dots {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 8px; /* Reduced margin */
}

.partner-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #d1d5db;
    transition: .3s;
    cursor: pointer;
}

.partner-dot.active {
    background: #12227E;
    transform: scale(1.2);
}

/* ========== RESPONSIVE - I NJËJTI SLIDER POR ME MË PAK LOGO NGA NJË HERË ========== */

/* Desktop i madh - 7 logo njëherë */
@media (min-width: 1201px) {
    .partner-slide {
        min-width: 14.285%; /* 100% / 7 = 14.285% */
    }
}

/* Desktop i mesëm - 5 logo njëherë */
@media (max-width: 1200px) and (min-width: 993px) {
    .partner-slide {
        min-width: 20%; /* 100% / 5 = 20% */
    }
}

/* Tablet - 4 logo njëherë */
@media (max-width: 992px) and (min-width: 769px) {
    .partner-slide {
        min-width: 25%; /* 100% / 4 = 25% */
    }
}

/* Mobile Landscape / Tablet i vogël - 3 logo njëherë */
@media (max-width: 768px) and (min-width: 481px) {
    .partner-slide {
        min-width: 33.333%; /* 100% / 3 = 33.333% */
    }
    
    .partner-slide img {
        max-width: 130px;
        height: 80px;
    }
    
    .partner-arrow {
        width: 35px;
        height: 35px;
        font-size: 16px;
    }
}

/* Mobile Portrait - 2 logo njëherë */
@media (max-width: 480px) {
    .partner-slide {
        min-width: 50%; /* 100% / 2 = 50% */
        padding: 0 6px;
    }
    
    .partner-slide img {
        max-width: 100px;
        height: 70px;
    }
    
    .partner-arrow {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }
    
    .partner-section {
        padding: 20px 2%; /* Reduced padding */
        width: 100%;
    }
    
    .partner-dots {
        gap: 6px;
        margin-top: 8px; /* Reduced margin */
    }
    
    .partner-dot {
        width: 6px;
        height: 6px;
    }
}

</style>

<script>
document.addEventListener("DOMContentLoaded", () => {

    const slider = document.getElementById("partnerSlider");
    const prevBtn = document.getElementById("partnerPrev");
    const nextBtn = document.getElementById("partnerNext");
    const dotsContainer = document.getElementById("partnerDots");

    if (!slider) return;

    // DUPLICATE LOGOS PËR INFINITE SCROLL
    const originalSlides = slider.innerHTML;
    slider.innerHTML = originalSlides + originalSlides;

    const slides = document.querySelectorAll(".partner-slide");
    let currentIndex = 0;
    let autoSlide;
    let slidesPerView = 7; // default

    function getSlidesPerView() {
        if (window.innerWidth <= 480) return 2;
        if (window.innerWidth <= 768) return 3;
        if (window.innerWidth <= 992) return 4;
        if (window.innerWidth <= 1200) return 5;
        return 7;
    }

    function getSlideWidth() {
        const container = slider.parentElement;
        const containerWidth = container.clientWidth;
        return containerWidth / slidesPerView;
    }

    function updateSlider(animate = true) {
        slidesPerView = getSlidesPerView();
        const slideWidth = getSlideWidth();
        
        if (!animate) {
            slider.style.transition = "none";
        } else {
            slider.style.transition = "transform .5s linear";
        }
        
        slider.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
        updateDots();
    }

    function updateDots() {
        const dots = document.querySelectorAll(".partner-dot");
        const activeIndex = currentIndex % 9;
        
        dots.forEach((dot, index) => {
            dot.classList.remove("active");
            if (index === activeIndex) {
                dot.classList.add("active");
            }
        });
    }

    function createDots() {
        if (!dotsContainer) return;
        dotsContainer.innerHTML = "";
        
        for (let i = 0; i < 9; i++) {
            const dot = document.createElement("div");
            dot.classList.add("partner-dot");
            if (i === 0) dot.classList.add("active");
            
            dot.addEventListener("click", () => {
                currentIndex = i;
                updateSlider();
                resetAutoSlide();
            });
            
            dotsContainer.appendChild(dot);
        }
    }

    function nextSlide() {
        currentIndex++;
        updateSlider();
        
        // Reset kur arrin në fund (pas 9 logo-ve origjinale)
        if (currentIndex >= 9) {
            setTimeout(() => {
                currentIndex = 0;
                updateSlider(false);
            }, 500);
        }
    }

    function prevSlide() {
        if (currentIndex <= 0) {
            currentIndex = 8;
        } else {
            currentIndex--;
        }
        updateSlider();
    }

    function resetAutoSlide() {
        if (autoSlide) {
            clearInterval(autoSlide);
            startAutoSlide();
        }
    }

    function startAutoSlide() {
        autoSlide = setInterval(() => {
            nextSlide();
        }, 1200);
    }

    // Event listeners
    if (nextBtn) nextBtn.addEventListener("click", () => { nextSlide(); resetAutoSlide(); });
    if (prevBtn) prevBtn.addEventListener("click", () => { prevSlide(); resetAutoSlide(); });

    createDots();
    updateSlider(false);
    startAutoSlide();

    // Rregullo slider-in kur ndryshon madhësia e dritares
    let resizeTimeout;
    window.addEventListener("resize", () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            slidesPerView = getSlidesPerView();
            updateSlider(false);
        }, 100);
    });

});
</script>
  
<!-- SIMPLE CALCULATOR BUTTON SECTION -->
<section style="padding: 40px 20px; background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%); text-align: center;"> <!-- Reduced padding -->
    <div style="max-width: 600px; margin: 0 auto;">
        <div style="margin-bottom: 15px;"> <!-- Reduced margin -->
            <i class="fas fa-calculator" style="font-size: 48px; color: #12227E;"></i>
        </div>
        <h2 style="font-size: 28px; color: #1a2a3a; margin-bottom: 12px; font-weight: 700;">🏠 Sanierung Kalkulator</h2> <!-- Reduced font and margin -->
        <p style="color: #6c757d; font-size: 16px; margin-bottom: 25px;">Finden Sie heraus, welche Modernisierung sich für Ihr Haus lohnt</p> <!-- Reduced margin -->
        <a href="https://baubora.de/kostenrechner.php" 
           style="display: inline-block; background: #12227E; color: #fff; padding: 14px 35px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 16px; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(18, 34, 126, 0.3);">
            Jetzt kostenlos berechnen →
        </a>
    </div>
</section>

<!-- SERVICES SECTION - 4 Cards -->
<section class="services-section" style="padding: 50px 5%;"> <!-- Inline style to reduce padding -->
    <div class="container-custom">
        <div class="services-grid">
            <!-- Card 1 - Wohnungssanierung / Haussanierung -->
             <div>
            <div class="service-card">
                <div class="service-image">
                    <img src="/assets/foto2.webp" alt="Wohnungssanierung / Haussanierung">
                </div>
                <div class="service-content">
                    <h3>Wohnungssanierung / Haussanierung</h3>
                    <p>Langjährige Erfahrung, umfassendes Know-How und hochwertiger Service machen uns zu Ihrem Ansprechpartner für alle Fragen rund um Bausanierung.</p>
               </div>
               </div>
               <br> 
                     <a href="/sanierung.php" class="service-btn">Kostenloses Angebot</a>
               
            </div>
            <div>
            <!-- Card 2 - Teil-Sanierung oder Renovierung -->
            <div class="service-card">
                <div class="service-image">
                    <img src="/assets/foto3.webp" alt="Teil-Sanierung oder Renovierung">
                </div>
                <div class="service-content">
                    <h3>Teil-Sanierung oder Renovierung</h3>
                    <p>Wir modernisieren einzelne Bereiche Ihres Zuhauses gezielt und professionell – präzise geplant und hochwertig umgesetzt, ganz nach Ihren Wünschen.</p>
             </div>
                </div>
               <br> 
                       <a href="/renovierung.php" class="service-btn">Kostenloses Angebot</a>
               
            </div>
                <div>
            <!-- Card 3 - Badsanierung -->
            <div class="service-card">
                <div class="service-image">
                    <img src="/assets/foto5.webp" alt="Badsanierung">
                </div>
                <div class="service-content">
                    <h3>Badsanierung</h3>
                    <p>Wir bieten Ihnen eine kostenlose 3D-Visualisierung an, um Ihre Vorstellungen lebendig werden zu lassen – bevor die Arbeiten beginnen!</p>
         </div>
                </div>
                <br>
                       <a href="/badsanierung.php" class="service-btn">Kostenloses Angebot</a>
               
            </div>
<div>
            <!-- Card 4 - Baugutachten, Architektur, Statik und Bauplanung -->
            <div class="service-card">
                <div class="service-image">
                    <img src="/assets/foto4.webp" alt="Baugutachten, Architektur, Statik und Bauplanung">
                </div>
                <div class="service-content">
                    <h3>Baugutachten, Architektur, Statik und Bauplanung</h3>
                    <p>Wir modernisieren einzelne Bereiche Ihres Zuhauses gezielt und professionell – präzise geplant und hochwertig umgesetzt, ganz nach Ihren Wünschen.</p>
            </div>
                </div>
                <br>
                        <a href="/planung.php" class="service-btn">Kostenloses Angebot</a>
               
            </div>
        </div>
    </div>
</section>

<style>
/* Services Section */
.services-section {
    padding: 50px 5%; /* Reduced padding */
    background: #fff;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    max-width: 70%;
    margin: 0 auto;
}

.service-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    position: relative;
    display: flex;
    flex-direction: column;
    height: 90%;
}

/* Efekti i vijës blu në fund */
.service-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: #12227E;
    transform: scaleX(0);
    transition: transform 0.3s ease;
    transform-origin: center;
}

.service-card:hover::after {
    transform: scaleX(1);
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.service-image {
    width: 100%;
    height: 220px;
    overflow: hidden;
}

.service-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

/* Zoom i fotos */
.service-card:hover .service-image img {
    transform: scale(1.08);
}

.service-content {
    padding: 25px 20px 30px;
    text-align: center;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

/* Ndryshimi i ngjyrës së titullit */
.service-content h3 {
    color: #12227E;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 15px;
    line-height: 1.3;
    min-height: 52px;
    transition: color 0.3s ease;
}

.service-card:hover .service-content h3 {
    color: #1e3a8a;
}

.service-content p {
    color: #6b7280;
    font-size: 16px;
    line-height: 1.7;
   
    flex-grow: 1;
}

/* Butoni - tani normal pa wrapper shtesë */
.service-btn {
    display: inline-block;
    background: #12227E;
    color: #fff;
    padding: 12px 24px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
    text-align: center;
    box-sizing: border-box;
    margin-top: auto;
}

.service-btn:hover {
    background: #1e3a8a;
    transform: translateY(-2px);
}

/* Desktop Large */
@media (max-width: 1200px) {
    .services-grid {
        gap: 25px;
    }
    
    .service-content h3 {
        font-size: 18px;
        min-height: 48px;
    }
}

/* Tablet */
@media (max-width: 1024px) {
    .services-section {
        padding: 40px 5%; /* Reduced padding */
    }
    
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }
    
    .service-image {
        height: 200px;
    }
    
    .service-content {
        padding: 20px 18px 25px;
    }
    
    .service-content h3 {
        font-size: 18px;
        min-height: auto;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .services-section {
        padding: 40px 4%; /* Reduced padding */
    }
    
    .services-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .service-image {
        height: 200px;
    }
    
    .service-content {
        padding: 20px 15px 25px;
    }
    
    .service-content h3 {
        font-size: 18px;
    }
    
    .service-content p {
        font-size: 13px;
    }
    
    .service-btn {
        padding: 10px 20px;
        font-size: 13px;
    }
}

/* Small Mobile */
@media (max-width: 480px) {
    .services-section {
        padding: 30px 4%; /* Reduced padding */
    }
    
    .service-image {
        height: 180px;
    }
    
    .service-content {
        padding: 18px 12px 20px;
    }
    
    .service-content h3 {
        font-size: 16px;
    }
}
</style>
<br><br>
<!-- SECTION 3 -->
<section class="why-us-section" style="padding: 80px 5%;"> <!-- Inline style to reduce padding -->

    <!-- OVERLAY -->
    <div class="why-overlay"></div>

    <div class="why-container">

        <!-- CARD 1 -->
        <div class="why-card">

            <div class="why-icon">
                <i class="fas fa-people-arrows"></i>
            </div>

            <h3>PERSÖNLICHER PROJEKTLEITER</h3>

            <p>
                Ein persönlicher Projektleiter, der immer erreichbar ist wird Ihnen von der Planungphase bis zum Bauende zur Verfügung stehen. Er hilft Ihnen bei der Auswahl des Materials, berät Sie in Bezug auf die Gestaltung und Raumplanung und koordiniert das Team und prüft die Qualität für jedes Gewerk. So müssen Sie sich um nichts kümmern!
            </p>

        </div>

        <!-- CARD 2 -->
        <div class="why-card">

            <div class="why-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>

            <h3>SANIERUNG ZUM FESTPREIS</h3>

            <p>
              Unsere Angebote sind sehr genau und detailiert kalkuliert. Jegliche Zusatzkosten für angebotene Leistungen sind ausgeschlossen. Ausgenommen davon sind unvorhersehbare Nachträge oder zusätliche Leistungen auf Wunsch.
            </p>

        </div>

        <!-- CARD 3 -->
        <div class="why-card">

            <div class="why-icon">
                <i class="fas fa-laptop-house"></i>
            </div>

            <h3>3D-BADPLANUNG INKLUSIVE</h3>

            <p>
              Damit Sie genau wissen, wie Ihr neues Bad in Zukunft aussehen wird, werden wir für Sie eine fotorealistische 3D Planung machen. Auf Wunsch und gegen Aufpreis können wir für Sie eine 3D-Planung der kompletten Wohnung oder des Hauses machen. Dabei können wir die gewünschten Farben und Materialien berücksichtigen.
            </p>

        </div>

        <!-- CARD 4 -->
        <div class="why-card">

            <div class="why-icon">
                <i class="far fa-calendar-alt"></i>
            </div>

            <h3>KURZFRISTIGE BESICHTIGUNGSTERMINE</h3>

            <p>
              Wir haben ein großes Team und stehen Ihnen täglich von 08:00 – 19:00 Uhr zur Verfügung. Gerne auch an einem Samstag! Besichtigungstermine können sehr kurzfristig gebucht werden.
            </p>

        </div>

        <!-- CARD 5 -->
        <div class="why-card">

            <div class="why-icon">
                <i class="fas fa-tools"></i>
            </div>

            <h3>ALLES AUS EINER HAND</h3>

            <p>
              Egal ob Böden, Fenster, Türen oder Sanitärinstallation – wir kümmern uns um alle Belange rund um die Ihre Sanierung: von der Demontage bis zur Endreinigung!
            </p>

        </div>

        <!-- CARD 6 -->
        <div class="why-card">

            <div class="why-icon">
                <i class="fas fa-user-clock"></i>
            </div>

            <h3>KURZFRISTIGER BAUBEGIN & SCHNELLE AUSFÜHRUNG</h3>

            <p>
               Spätesten zwei Wochen nach Vertragsunterschrift ist die Planung Ihrer Sanierung fertig und unser Team ist bereit mit den Bauarbeiten zu beginnen.
            </p>

        </div>

    </div>

</section>

<style>
.why-us-section{
    position:relative;
    padding:80px 5%; /* Reduced padding */
    background-image:url('/baubora.de/assets/section4.webp');
    background-size:cover;
    background-position:center;
    overflow:hidden;
    min-height:auto; /* Changed from 1200px to auto */
}

.why-container{
    position:relative;
    z-index:2;

    width:83%;
    margin:auto;

    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}



.why-card{
    background:#fff;
    border-radius:5px;

    padding:24px 18px;

    transition:.35s ease;

    box-shadow:0 10px 30px rgba(0,0,0,.12);

    text-align:center;
}

.why-icon{
    width:100px;
    height:100px;

    border-radius:50%;

    background:#12227E;

    display:flex;
    align-items:center;
    justify-content:center;

    margin:0 auto 24px auto;

    transition:0.35s ease;
}

.why-icon i{
    color:#fff;
    font-size:48px;
}

.why-card:hover .why-icon{
    background:#2f49db;
}
.why-icon{
    width:100px;
    height:100px;

    border-radius:50%;

    background:#12227E;

    display:flex;
    align-items:center;
    justify-content:center;

    margin:0 auto 24px auto;
}

.why-icon i{
    color:#fff;
    font-size:48px;
}

.why-card h3{
    color:#12227E;
    font-size:20px;
    line-height:1.3;
    font-weight:200;
    margin-bottom:14px;
}

.why-card p{
    color:#6b7280;
    font-size:14px;
    line-height:1.8;
}

/* TABLET */

@media(max-width:992px){

    .why-container{
        grid-template-columns:repeat(2,1fr);
        width:95%;
    }
}

/* MOBILE */

@media(max-width:768px){

    .why-us-section{
        padding:60px 4%; /* Reduced padding */
        min-height:auto;
    }

    .why-container{
        grid-template-columns:1fr;
        gap:20px;
        width:100%;
    }

    .why-card{
        padding:24px 18px;
    }

    .why-card h3{
        font-size:18px;
    }

    .why-card p{
        font-size:14px;
    }

    .why-icon{
        width:90px;
        height:90px;
    }

    .why-icon i{
        font-size:38px;
    }
}

</style>
<!-- SECTION 5 - TESTIMONIALS -->
<section class="testimonial-section" style="padding: 60px 5%; margin-top: 20px;"> <!-- Reduced padding and margin -->

    <div class="testimonial-container">

        <!-- CARD 1 -->
        <div class="testimonial-card">

            <!-- QUOTE -->
            <div class="quote-box">
                <i class="fas fa-quote-right"></i>
            </div>

            <h3>Sören Berger</h3>

            <!-- STARS -->
            <div class="testimonial-stars">

                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>

            </div>

            <p>
                Wir haben unsere Sanierung über das Vergleichsportal abwickeln lassen.
                Man hat uns von Anfang an persönlich betreut.
                Während der Sanierungsphase war der Bauleiter immer für uns da.
            </p>

        </div>

        <!-- CARD 2 -->
        <div class="testimonial-card">

            <!-- QUOTE -->
            <div class="quote-box">
                <i class="fas fa-quote-right"></i>
            </div>

            <h3>Katrin Reuther</h3>

            <!-- STARS -->
            <div class="testimonial-stars">

                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>

            </div>

            <p>
                Sehr professionell und zuverlässig!
                Schnelles Angebot, schnelle Terminvereinbarung,
                kompetente Reinigung, freundliches und höfliches Personal.
                Auch kurzfristige Anfragen werden ernstgenommen und problemlos umgesetzt.
                Ich bin sehr zufrieden und definitiv weiterempfehlen
            </p>

        </div>

        <!-- CARD 3 -->
        <div class="testimonial-card">

            <!-- QUOTE -->
            <div class="quote-box">
                <i class="fas fa-quote-right"></i>
            </div>

            <h3>Markus Erzgreifer</h3>

            <!-- STARS -->
            <div class="testimonial-stars">

                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>

            </div>

            <p>
                Ich habe meine gekaufte 2 Zimmer Wohnung Sanieren lassen.
                Die waren in 7 Wochen komplett fertig.
                Danke
            </p>

        </div>

    </div>

</section>

<style>

.testimonial-section{
    padding:60px 5%; /* Reduced padding */
    
    background:linear-gradient(
        to bottom,
        #dbeafe 0%,
        #f8fbff 25%,
        #ffffff 75%
    );

    overflow:hidden;
    margin-top:20px; /* Reduced margin */
}

.testimonial-container{
    max-width:1120px;
    margin:auto;

    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
}

.testimonial-card{
    position:relative;

    background:#fff;

    border-radius:16px;

    padding:32px 22px 26px;

    overflow:hidden;

    text-align:center;

  

    transition:.3s ease;

    min-height:330px;
}



/* NAME */

.testimonial-card h3{
    color:#12227E;
    font-size:20px;
    font-weight:700;
    margin-bottom:15px;
}

/* STARS */

.testimonial-stars{
    display:flex;
    justify-content:center;
    gap:7px;

    margin-bottom:18px;
}

.testimonial-stars i{
    color:#12227E;
    font-size:14px;
}

/* TEXT */

.testimonial-card p{
    color:#6b7280;

    font-size:15px;
    line-height:1.8;

    font-weight:300;
}

/* QUOTE */

.quote-box{
    position:absolute;
    top:-28px;
    right:-28px;

    width:90px;
    height:90px;

    background:#2563eb;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;
}

.quote-box i{
    color:#fff;
    font-size:24px;

    transform:translate(-10px,10px);
}

/* MOBILE */

@media(max-width:768px){

    .testimonial-section{
        padding:40px 4%; /* Reduced padding */
        margin-top:15px; /* Reduced margin */
    }

    .testimonial-container{
        display:flex;
        gap:14px;

        overflow-x:auto;

        scroll-snap-type:x mandatory;

        -ms-overflow-style:none;
        scrollbar-width:none;
    }

    .testimonial-container::-webkit-scrollbar{
        display:none;
    }

    .testimonial-card{
        min-width:100%;
        scroll-snap-align:center;

        min-height:auto;

        padding:30px 20px 24px;
    }

    .testimonial-card h3{
        font-size:18px;
    }

    .testimonial-card p{
        font-size:14px;
        line-height:1.7;
    }
}

</style>
<!-- SECTION 6 -->
<section class="about-section" style="padding: 60px 5%;"> <!-- Reduced padding -->

    <div class="about-container">

        <!-- LEFT IMAGE -->
        <div class="about-image">

            <img src="/assets/section8.webp" alt="Sanierung">

        </div>

        <!-- RIGHT CONTENT -->
        <div class="about-content">

            <p class="paragraf">
                Das macht unsere Erfahrung aus
                </p>

            <h2>
               Spezialisiert auf Ihr Bauvorhaben
            </h2>

            <p>
               Sie stehen im Mittelpunkt unserer Arbeit. Mit frischen Ideen, hoher Baukompetenz und der Erfahrung aus über 15 Jahren entwickeln und realisieren wir Ihr individuelles Bauvorhaben – kostenbewusst, qualitätsgerecht und vertragskonform.
            </p>

           <button class="about-btn" onclick="window.location.href='kontakt.php'">
    Jetzt mehr erfahren
    <i class="fas fa-arrow-right"></i>
</button>

        </div>

    </div>

</section>
<!-- BLUE CTA SECTION -->
<section class="cta-section" style="padding: 80px 0;"> <!-- Reduced padding -->

    <div class="cta-container">

        <!-- IMAGE -->
        <div class="cta-image">
            <img src="/assets/section5.webp" alt="Kontakt">
        </div>

        <!-- BUTTON -->
        <div class="cta-content" onclick="window.location.href='dienstleistungen.php'">

            <a href="#kontakt" class="cta-btn">
                Jetzt Angebot anfragen
            </a>

        </div>

    </div>

</section>
<!-- SECTION 6 -->
<section class="about-section" style="padding: 60px 5%;"> <!-- Reduced padding -->

    <div class="about-container">

        <!-- LEFT IMAGE -->
        <div class="about-image">

            <img src="/assets/section9.webp" alt="Sanierung">

        </div>

        <!-- RIGHT CONTENT -->
        <div class="about-content">

          
            <h2>
              Bei Baubora übernehmen wir die komplette Sanierung
            </h2>

            <p>Sie stehen im Mittelpunkt unserer Arbeit. Mit frischen Ideen, hoher Baukompetenz und der Erfahrung aus über 15 Jahren entwickeln und realisieren wir Ihr individuelles Bauvorhaben – kostenbewusst, qualitätsgerecht und vertragskonform. </p>

        <button class="about-btn"
onclick="window.location.href='kontakt.php'">
    Jetzt mehr erfahren
    <i class="fas fa-arrow-right"></i>
</button>

        </div>

    </div>

</section>
<style>

/* SECTION 6 */
            
.about-btn{
    display:inline-flex;
    align-items:center;
    gap:10px;

    background:#12227E;
    color:#fff;

    padding:16px 30px;

    border:none;
    border-radius:5px;

    font-size:15px;
    font-weight:600;

    cursor:pointer;

    transition:0.3s ease;

}

.about-btn i{
    font-size:14px;
    transition:0.3s ease;
}

.about-btn:hover{
   
    transform:translateY(-3px);
}

.about-btn:hover i{
    transform:translateX(5px);
}
.about-section{
    padding:60px 5%; /* Reduced padding */
    background:#fff;
}

.about-container{
    max-width:1250px;
    margin:auto;

    display:flex;
    align-items:center;
    gap:70px;
}

.about-image{
    flex:1;
}

.about-image img{
    width:100%;
    height:400px;
    object-fit:cover;

    border-radius:24px;

    box-shadow:0 20px 50px rgba(0,0,0,.12);
}

.about-content{
    flex:1;
}

.about-content .paragraf{
      color: #12227E;
       font-weight:600;
}

.about-content h2{
    color:#12227E;

    font-size:40px;
    line-height:1;

    font-weight:700;

    margin-bottom:24px;
}

.about-content p{
    color:#6b7280;

    font-size:17px;
    line-height:1.9;

    margin-bottom:20px;
}
/* CTA SECTION */

.cta-section{
    position:relative;
    padding:80px 0; /* Reduced padding */
    overflow:hidden;
    background:#fff;
}

/* BLUE FULL BAR */

.cta-container{
    width:100%;
    height:90px;

    background:#12227E;

    position:relative;

    display:flex;
    align-items:center;
    justify-content:flex-end;

    overflow:visible;
}

/* IMAGE */

.cta-image{
    position:absolute;

    left:7%;
  

    width:400px;
    z-index:5;
}

.cta-image img{
    width:100%;
    height:auto;

    object-fit:cover;

    border-radius:14px;
}

/* RIGHT CONTENT */

.cta-content{
    width:50%;

    padding-right:8%;

    display:flex;
    justify-content:center;
    align-items:flex-start;
    flex-direction:column;
}

/* BUTTON */

.cta-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;

    background:#fff;
    color:#12227E;

    padding:18px 34px;

    border-radius:5px;

    font-size:16px;
    font-weight:700;

    text-decoration:none;

    transition:.3s ease;
}

.cta-btn:hover{
    background:#f3f4f6;
    transform:translateY(-3px);
}
/* MOBILE */

@media(max-width:768px){

    .cta-section{
        padding:60px 0 160px; /* Adjusted padding */
        background:#fff;
    }

    .cta-container{
        position:relative;

        width:100%;
        height:200px; /* Slightly reduced height */

        background:#12227E;

        overflow:visible;

        display:flex;
        justify-content:center;
        align-items:flex-start;
    }

    /* FOTO */

    .cta-image{
        position:absolute;

        top:-55px;
        left:50%;

        transform:translateX(-50%);

        width:90%;
        max-width:340px;

        z-index:5;
    }

    .cta-image img{
        width:100%;
        height:auto;

        display:block;

        border-radius:14px;

    }

    /* BUTTON */

    .cta-content{
    position:absolute;

    top:210px; /* Adjusted position */

    width:100%;

    display:flex;
    justify-content:center;
    align-items:center;

    z-index:10;
}

    .cta-btn{
        background:#fff;
        color:#12227E;

        padding:14px 25px; /* Reduced padding */

        border-radius:6px;

        font-size:15px;
        font-weight:700;

        text-decoration:none;

        box-shadow:0 10px 25px rgba(0,0,0,.14);
    }
}
  /* =========================================================
   GLOBAL RESPONSIVE FIX
========================================================= */

/* Tablet */
@media (max-width: 1024px){

    .hero-container{
        height:auto;
        min-height:850px;
    }

    .blue-card{
        max-width:520px;
    }

    .services-grid{
        grid-template-columns:repeat(2,1fr);
        max-width:95%;
    }

    .why-container{
        width:95%;
        grid-template-columns:repeat(2,1fr);
    }

    .about-container{
        gap:40px;
    }

    .about-content h2{
        font-size:34px;
        line-height:1.1;
    }

    .about-image img{
        height:320px;
    }

    .cta-image{
        width:320px;
        left:4%;
    }

    .cta-content{
        width:55%;
    }

    .testimonial-container{
        grid-template-columns:repeat(2,1fr);
    }
}

/* Mobile */
@media (max-width: 768px){

    body{
        overflow-x:hidden;
    }

    /* HERO */

    .hero-container{
        min-height:100vh;
        height:auto;
    }

    .hero-overlay{
        background:linear-gradient(
            180deg,
            rgba(0,0,0,.75) 0%,
            rgba(0,0,0,.55) 100%
        );
    }

    .right-logo{
        max-width:90px !important;
    }

    .blue-card{
        width:100%;
        max-width:100%;
        padding:22px !important;
        border-radius:18px;
    }

    .blue-card h1{
        font-size:24px !important;
        line-height:1.3;
        margin-bottom:25px;
    }

    .blue-card span{
        font-size:14px;
        line-height:1.5;
    }

    .btn-white{
        width:100%;
        text-align:center;
        padding:14px 20px !important;
    }

    /* PARTNER */

    .partner-section{
        width:100%;
        padding:20px 0; /* Adjusted padding */
    }

    .partner-arrow{
        display:none;
    }

    /* SERVICES */

    .services-section{
        padding:40px 4%; /* Adjusted padding */
    }

    .services-grid{
        grid-template-columns:1fr;
        max-width:100%;
        gap:22px;
    }

    .service-card{
        height:auto;
    }

    .service-image{
        height:220px;
    }

    .service-content{
        padding:22px 18px;
    }

    .service-content h3{
        font-size:18px;
        min-height:auto;
    }

    .service-content p{
        font-size:14px;
        line-height:1.7;
    }

    .service-btn{
        font-size:14px;
        padding:12px 20px;
    }

    /* WHY SECTION */

    .why-us-section{
        padding:60px 4%; /* Adjusted padding */
        min-height:auto;
        background-position:center;
    }

    .why-container{
        width:100%;
        grid-template-columns:1fr;
        gap:22px;
    }

    .why-card{
        padding:24px 18px;
    }

    .why-card h3{
        font-size:17px;
    }

    .why-card p{
        font-size:14px;
        line-height:1.7;
    }

    .why-icon{
        width:85px;
        height:85px;
    }

    .why-icon i{
        font-size:36px;
    }

    /* TESTIMONIALS */

    .testimonial-section{
        padding:40px 4%; /* Adjusted padding */
    }

    .testimonial-container{
        display:flex;
        overflow-x:auto;
        gap:16px;

        scroll-snap-type:x mandatory;

        -ms-overflow-style:none;
        scrollbar-width:none;
    }

    .testimonial-container::-webkit-scrollbar{
        display:none;
    }

    .testimonial-card{
        min-width:92%;
        scroll-snap-align:center;
        min-height:auto;
    }

    /* ABOUT */

    .about-section{
        padding:40px 4%; /* Adjusted padding */
    }

    .about-container{
        flex-direction:column;
        gap:30px;
    }

    .about-image,
    .about-content{
        width:100%;
    }

    .about-image img{
        height:250px;
    }

    .about-content h2{
        font-size:28px;
        line-height:1.15;
    }

    .about-content p{
        font-size:15px;
        line-height:1.8;
    }

    .about-btn{
        width:100%;
        justify-content:center;
    }

    /* CTA */

    .cta-section{
        padding:50px 0 160px; /* Adjusted padding */
    }

    .cta-container{
        height:200px; /* Adjusted height */
    }

    .cta-image{
        width:90%;
        max-width:340px;

        left:50%;
        top:-55px;

        transform:translateX(-50%);
    }

    .cta-content{
        width:100%;
        padding-right:0;

        position:absolute;
        top:200px; /* Adjusted position */
        left:0;

        justify-content:center;
        align-items:center;
    }

    .cta-btn{
        width:90%;
        max-width:320px;
        text-align:center;
    }
}

/* Small Mobile */
@media (max-width: 480px){

    .blue-card{
        padding:20px !important;
    }

    .blue-card h1{
        font-size:20px !important;
    }

    .blue-card span{
        font-size:13px;
    }

    .service-image{
        height:190px;
    }

    .service-content{
        padding:18px 14px;
    }

    .service-content h3{
        font-size:16px;
    }

    .service-content p{
        font-size:13px;
    }

    .why-card{
        padding:22px 15px;
    }

    .why-icon{
        width:75px;
        height:75px;
    }

    .why-icon i{
        font-size:30px;
    }

    .about-content h2{
        font-size:24px;
    }

    .about-content p{
        font-size:14px;
    }

    .cta-btn{
        font-size:14px;
        padding:12px 18px;
    }
}
</style>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "HomeAndConstructionBusiness",
  "name": "Baubora",
  "url": "https://baubora.de/",
  "logo": "https://baubora.de/assets/Baubora-1.svg",
  "image": "https://baubora.de/assets/Baubora-1.svg",
  "description": "Baubora ofron Wohnungssanierung, Haussanierung, Badsanierung dhe mikrozement në München. 3D-Visualisierung falas dhe oferta falas.",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Bäckerstr. 14b",
    "addressLocality": "München",
    "postalCode": "81241",
    "addressCountry": "DE"
  },
  "telephone": "+49 176 70320383",
  "email": "info@baubora.de",
  "openingHours": [
    "Mo 08:00-17:00",
    "Tu 08:00-17:00",
    "We 08:00-17:00",
    "Th 08:00-17:00",
    "Fr 08:00-17:00",
    "Sa 09:00-14:00"
  ],
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
      "opens": "08:00",
      "closes": "17:00"
    },
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": "Saturday",
      "opens": "09:00",
      "closes": "14:00"
    }
  ],
  "priceRange": "€€",
  "areaServed": {
    "@type": "City",
    "name": "München"
  },
  "makesOffer": [
    {
      "@type": "Service",
      "name": "Wohnungssanierung",
      "description": "Langjährige Erfahrung, umfassendes Know-How und hochwertiger Service für Wohnungssanierung.",
      "url": "https://baubora.de/#sanierung"
    },
    {
      "@type": "Service",
      "name": "Haussanierung",
      "description": "Professionelle Haussanierung mit kostenlosem Angebot.",
      "url": "https://baubora.de/#sanierung"
    },
    {
      "@type": "Service",
      "name": "Badsanierung",
      "description": "Badsanierung mit kostenloser 3D-Visualisierung – bevor die Arbeiten beginnen.",
      "url": "https://baubora.de/#badsanierung"
    },
    {
      "@type": "Service",
      "name": "Mikrozement",
      "description": "Mikrozement für Wände, Böden und Bäder – hochwertige Oberflächen in München.",
      "url": "https://baubora.de/#mikrozement"
    },
    {
      "@type": "Service",
      "name": "Baugutachten und Statik",
      "description": "Baugutachten, Architektur, Statik und Bauplanung aus einer Hand.",
      "url": "https://baubora.de/#gutachten"
    }
  ],
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "Sanierungsleistungen",
    "itemListElement": [
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "Kostenloses Angebot"
        }
      },
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "3D-Visualisierung (kostenlos)"
        }
      }
    ]
  },
  "sameAs": [
    "https://baubora.de/"
  ]
}
</script>

</body>
</html>

<?php require_once 'includes/footer.php'; ?>