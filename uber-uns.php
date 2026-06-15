<?php
// uber-uns.php
require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Über uns - Bau- und Sanierungsservices in München | Baubora</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            overflow-x: hidden;
            background: #fff;
        }

        .uber-hero {
            position: relative;
            width: 100%;
            height: 65vh;
            min-height: 500px;
            overflow: hidden;
        }

        .uber-hero-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .uber-hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 10;
        }

        .blue-card-section {
            padding: 0 5%;
            margin-top: 40px;
            position: relative;
            z-index: 30;
            text-align: center;
        }

        .blue-card-container {
            max-width: 1200px;
            margin: 0 auto;
            background: #12227E;
            border-radius: 24px;
            padding: 45px 50px 35px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .blue-card-text p {
            color: white;
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .btn-white {
            margin-top: 55px;
            display: inline-block;
            background: #12227E;
            color: white;
            padding: 14px 36px;
            border-radius: 3px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            transition: 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-white:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .section-padding {
            padding: 80px 5%;
        }

        .container-custom {
            max-width: 1280px;
            margin: 0 auto;
        }

        .two-columns {
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .two-columns.reverse {
            flex-direction: row-reverse;
        }

        .content-col,
        .image-col {
            flex: 1;
        }

        .image-col img {
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .content-col h2 {
            color: #12227E;
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .content-col p {
            color: #4b5563;
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .stats-section {
            padding: 70px 5%;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .stat-card {
            background: white;
            padding: 45px 20px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 20px 35px -10px rgba(0,0,0,0.15);
            transition: 0.3s ease;
        }

        .stat-number {
            display: block;
            font-size: 56px;
            font-weight: 800;
            color: #12227E;
            margin-bottom: 10px;
            line-height: 1;
        }

        .stat-label {
            display: block;
            font-size: 18px;
            color: #6b7280;
            line-height: 1.4;
        }

        .difference-section {
            padding: 80px 5%;
            background: darkblue;
        }

        .difference-section .two-columns {
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .difference-section .two-columns.reverse {
            flex-direction: row-reverse;
        }

        .difference-section .values-col,
        .difference-section .content-col {
            flex: 1;
        }

        .difference-section .values-col h3 {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-bottom: 30px;
        }

        .difference-section .values-list {
            list-style: none;
            padding: 0;
        }

        .difference-section .values-list li {
            padding: 14px 0;
            font-size: 16px;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .difference-section .values-list li i {
            color: white;
            font-size: 20px;
            width: 28px;
            flex-shrink: 0;
        }

        .difference-section .content-col h2 {
            font-size: 42px;
            font-weight: 700;
            color: white;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .difference-section .content-col p {
            font-size: 16px;
            line-height: 1.8;
            color: white;
        }

        .testimonial-section {
            padding: 70px 5%;
            background: linear-gradient(to bottom, #dbeafe 0%, #f8fbff 25%, #ffffff 75%);
            overflow: hidden;
        }

        .testimonial-container {
            max-width: 1120px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .testimonial-card {
            position: relative;
            background: #fff;
            border-radius: 16px;
            padding: 32px 22px 26px;
            overflow: hidden;
            text-align: center;
            transition: .3s ease;
            min-height: 330px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .testimonial-card h3 {
            color: #12227E;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .testimonial-stars {
            display: flex;
            justify-content: center;
            gap: 7px;
            margin-bottom: 18px;
        }

        .testimonial-stars i {
            color: #12227E;
            font-size: 14px;
        }

        .testimonial-card p {
            color: #6b7280;
            font-size: 15px;
            line-height: 1.8;
            font-weight: 300;
        }

        .quote-box {
            position: absolute;
            top: -28px;
            right: -28px;
            width: 90px;
            height: 90px;
            background: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quote-box i {
            color: #fff;
            font-size: 24px;
            transform: translate(-10px, 10px);
        }

        .location-section {
            background: #f5f7fb;
            padding: 70px 5%;
        }

        .location-content {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .location-text,
        .location-image {
            flex: 1;
        }

        .location-text h2 {
            color: #12227E;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 25px;
            line-height: 1.3;
        }

        .location-image img {
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .btn-primary {
            display: inline-block;
            background: #12227E;
            color: white;
            padding: 14px 32px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }

        @media (max-width: 1024px) {
            .stats-section {
                padding: 60px 4%;
            }

            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
                max-width: 900px;
            }

            .stat-card {
                padding: 35px 15px;
                border-radius: 18px;
            }

            .stat-number {
                font-size: 46px;
            }

            .stat-label {
                font-size: 16px;
            }

            .two-columns,
            .two-columns.reverse,
            .difference-section .two-columns,
            .difference-section .two-columns.reverse,
            .location-content {
                gap: 40px;
            }

            .content-col h2 {
                font-size: 34px;
            }

            .difference-section .content-col h2 {
                font-size: 36px;
            }

            .location-text h2 {
                font-size: 32px;
            }
        }

        @media (max-width: 768px) {
            .uber-hero {
                height: 42vh;
                min-height: 330px;
            }

            .blue-card-section {
                padding: 0 4%;
                margin-top: 25px;
            }

            .blue-card-container {
                padding: 28px 22px;
                border-radius: 18px;
            }

            .blue-card-text p {
                font-size: 15px;
                line-height: 1.65;
                margin-bottom: 0;
            }

            .btn-white {
                width: 100%;
                max-width: 260px;
                margin-top: 28px;
                text-align: center;
                padding: 13px 24px;
            }

            .section-padding {
                padding: 55px 4%;
            }

            .two-columns,
            .two-columns.reverse,
            .difference-section .two-columns,
            .difference-section .two-columns.reverse,
            .location-content {
                flex-direction: column;
                gap: 32px;
            }

            .content-col,
            .image-col,
            .difference-section .values-col,
            .difference-section .content-col,
            .location-text,
            .location-image {
                width: 100%;
                flex: unset;
            }

            .content-col h2,
            .difference-section .content-col h2,
            .location-text h2 {
                font-size: 27px;
                line-height: 1.18;
            }

            .content-col p,
            .difference-section .content-col p {
                font-size: 15px;
                line-height: 1.75;
            }

            .image-col img,
            .location-image img {
                width: 100%;
                height: 250px;
                object-fit: cover;
            }

            .stats-section {
                padding: 45px 4%;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: 1fr;
                gap: 18px;
                max-width: 420px;
                width: 100%;
            }

            .stat-card {
                width: 100%;
                padding: 30px 18px;
                border-radius: 18px;
                box-shadow: 0 12px 28px -12px rgba(0,0,0,0.22);
            }

            .stat-number {
                font-size: 44px;
                line-height: 1;
                margin-bottom: 8px;
            }

            .stat-label {
                font-size: 16px;
                line-height: 1.35;
            }

            .difference-section {
                padding: 55px 4%;
            }

            .difference-section .values-col h3 {
                font-size: 25px;
            }

            .difference-section .values-list li {
                align-items: flex-start;
                font-size: 15px;
                line-height: 1.55;
            }

            .testimonial-section {
                padding: 55px 4%;
            }

            .testimonial-container {
                display: flex;
                gap: 14px;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                -ms-overflow-style: none;
                scrollbar-width: none;
                padding-bottom: 8px;
            }

            .testimonial-container::-webkit-scrollbar {
                display: none;
            }

            .testimonial-card {
                min-width: 92%;
                scroll-snap-align: center;
                min-height: auto;
                padding: 30px 20px 24px;
            }

            .testimonial-card h3 {
                font-size: 18px;
            }

            .testimonial-card p {
                font-size: 14px;
                line-height: 1.7;
            }

            .location-section {
                padding: 55px 4%;
            }

            .location-text .btn-primary {
                width: 100%;
                text-align: center;
                border-radius: 8px;
            }
        }

        @media (max-width: 480px) {
            .uber-hero {
                min-height: 290px;
            }

            .blue-card-container {
                padding: 24px 18px;
            }

            .blue-card-text p {
                font-size: 14px;
            }

            .stats-section {
                padding: 38px 4%;
            }

            .stats-grid {
                gap: 15px;
            }

            .stat-card {
                padding: 26px 15px;
            }

            .stat-number {
                font-size: 38px;
            }

            .stat-label {
                font-size: 15px;
            }

            .content-col h2,
            .difference-section .content-col h2,
            .location-text h2 {
                font-size: 24px;
            }

            .image-col img,
            .location-image img {
                height: 220px;
            }

            .testimonial-card {
                min-width: 94%;
            }
        }
    </style>
</head>

<body>

<section>
    <div class="uber-hero">
        <img class="uber-hero-img" src="/assets/section11.webp" alt="Über Baubora">
        <div class="uber-hero-overlay"></div>
    </div>
</section>

<section class="blue-card-section">
    <div class="blue-card-container">
        <div class="blue-card-text">
            <p>Die Baubora realisiert vom Rohbau bis hin zur schlüsselfertigen Sanierung sämtliche Projekte. Sie erhalten einen festen Ansprechpartner über die gesamte Bauphase und profitieren von Fachkräften in jedem Segment.</p>
        </div>
    </div>
    <a href="dienstleistungen.php" class="btn-white">Unsere Leistungen</a>
</section>

<section class="stats-section">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">17</div>
            <div class="stat-label">Jahre Erfahrung</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">29</div>
            <div class="stat-label">Experten</div>
        </div>

        <div class="stat-card">
            <div class="stat-number">187</div>
            <div class="stat-label">Projekte im Jahr</div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container-custom">
        <div class="two-columns">
            <div class="content-col">
                <h2>Wie ist unsere Herangehensweise?</h2>
                <p>Wir besichtigen das Projekt, so dass alle Fragen direkt besprochen und keine unvorhersehbaren Problematiken entstehen.</p>
                <p>Anschließend erhalten Sie von uns ein maßgeschneidertes, kostenloses Angebot. Schon zu Beginn werden alle Materialien in Bestellung gegeben, sowie dem Kunden einen Bauzeitplan ausgehändigt. Somit ist ein Bauen nach Plan und ohne viel Kommunikation fehlerfrei möglich.</p>
            </div>

            <div class="image-col">
                <img src="/assets/section9.webp" alt="Baubora Herangehensweise">
            </div>
        </div>
    </div>
</section>

<section class="difference-section">
    <div class="container-custom">
        <div class="two-columns reverse">
            <div class="values-col">
                <h3>Unsere Werte</h3>

                <ul class="values-list">
                    <li><i class="fas fa-check-circle"></i> Ihr Bau-Partner auf Augenhöhe</li>
                    <li><i class="fas fa-check-circle"></i> Bewusster Umgang mit Materialien</li>
                    <li><i class="fas fa-check-circle"></i> Exzellenter Arbeitgeber mit einem starken Team</li>
                    <li><i class="fas fa-check-circle"></i> 100% Weiterempfehlung durch Kolleg*innen</li>
                    <li><i class="fas fa-check-circle"></i> Zertifizierter Bauunternehmer</li>
                </ul>
            </div>

            <div class="content-col">
                <h2>Was unterscheidet uns von unseren Mitbewerbern?</h2>
                <p>Sie erhalten ein transparentes Angebot, wodurch Sie als Kunde finanzielle Planungssicherheiten haben. In Meisterpflichtigen Gewerken arbeiten selbstverständlich nur Fachkräfte, die für diese Arbeiten zugelassen sind. Die Koordination zwischen den einzelnen Gewerken findet autark statt. Sie müssen sich also um nichts kümmern und können sich problemlos um die wichtigeren Dinge im Leben kümmern.</p>
            </div>
        </div>
    </div>
</section>

<section class="testimonial-section">
    <div class="testimonial-container">
        <div class="testimonial-card">
            <div class="quote-box">
                <i class="fas fa-quote-right"></i>
            </div>

            <h3>Sören Berger</h3>

            <div class="testimonial-stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>

            <p>Wir haben unsere Sanierung über das Vergleichsportal abwickeln lassen. Man hat uns von Anfang an persönlich betreut. Während der Sanierungsphase war der Bauleiter immer für uns da.</p>
        </div>

        <div class="testimonial-card">
            <div class="quote-box">
                <i class="fas fa-quote-right"></i>
            </div>

            <h3>Katrin Reuther</h3>

            <div class="testimonial-stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>

            <p>Sehr professionell und zuverlässig! Schnelles Angebot, schnelle Terminvereinbarung, kompetente Reinigung, freundliches und höfliches Personal. Auch kurzfristige Anfragen werden ernstgenommen und problemlos umgesetzt. Ich bin sehr zufrieden und definitiv weiterempfehlen.</p>
        </div>

        <div class="testimonial-card">
            <div class="quote-box">
                <i class="fas fa-quote-right"></i>
            </div>

            <h3>Markus Erzgreifer</h3>

            <div class="testimonial-stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>

            <p>Ich habe meine gekaufte 2 Zimmer Wohnung Sanieren lassen. Die waren in 7 Wochen komplett fertig. Danke!</p>
        </div>
    </div>
</section>

<section class="location-section">
    <div class="location-content">
        <div class="location-image">
            <img src="/assets/section51.webp" alt="Projekte im Raum München">
        </div>

        <div class="location-text">
            <h2>Baubora plant, entwickelt und realisiert Projekte im Raum MÜNCHEN und der Region</h2>
            <a href="dienstleistungen.php" class="btn-primary">Jetzt kostenlos und unverbindlich anfragen →</a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const statNumbers = document.querySelectorAll('.stat-number');
    const statsSection = document.querySelector('.stats-section');
    let hasAnimated = false;

    statNumbers.forEach(stat => {
        const targetValue = parseInt(stat.textContent, 10);
        stat.setAttribute('data-target', targetValue);
        stat.textContent = '0';
    });

    function animateCounter(element, start, end, duration) {
        let startTimestamp = null;

        function step(timestamp) {
            if (!startTimestamp) startTimestamp = timestamp;

            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const currentValue = Math.floor(progress * (end - start) + start);

            element.textContent = currentValue;

            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                element.textContent = end;
            }
        }

        window.requestAnimationFrame(step);
    }

    function runStatsAnimation() {
        if (hasAnimated) return;

        hasAnimated = true;

        statNumbers.forEach(stat => {
            const target = parseInt(stat.getAttribute('data-target'), 10);
            animateCounter(stat, 0, target, 1600);
        });
    }

    if ('IntersectionObserver' in window && statsSection) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    runStatsAnimation();
                    observer.disconnect();
                }
            });
        }, {
            root: null,
            threshold: 0.25,
            rootMargin: '0px 0px -40px 0px'
        });

        observer.observe(statsSection);
    } else {
        window.addEventListener('scroll', function () {
            if (!statsSection || hasAnimated) return;

            const rect = statsSection.getBoundingClientRect();

            if (rect.top < window.innerHeight * 0.85 && rect.bottom > 0) {
                runStatsAnimation();
            }
        });

        setTimeout(runStatsAnimation, 700);
    }
});
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Baubora",
  "url": "https://baubora.de/",
  "logo": "https://baubora.de/assets/Baubora-1.svg",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Bäckerstr. 14b",
    "addressLocality": "München",
    "postalCode": "81241",
    "addressCountry": "DE"
  },
  "telephone": "+49 89 44439536",
  "email": "info@baubora.de",
  "openingHours": "Mo-Fr 08:00-17:00, Sa 09:00-14:00",
  "paymentAccepted": "Bar, Überweisung, Rechnung",
  "priceRange": "€€",
  "description": "Langjährige Erfahrung in Wohnungs- und Haussanierung. Kostenloses Angebot und 3D-Visualisierung für Badsanierung."
}
</script>

</body>
</html>

<?php require_once 'includes/footer.php'; ?>