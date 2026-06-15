<?php
// index.php
require_once 'includes/header.php';

?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
   <title>Mikrozement München | Baubora Meisterbetrieb für Bad, Boden & Wand in Betonoptik</title>
    <meta name="description" content="Baubora.de - Ihr Meisterbetrieb für Mikrozement in Deutschland. Fugenlose Oberflächen für Bad, Dusche, Küche, Boden und Wand. ✓ 15+ Jahre Erfahrung ✓ Kostenlose Beratung">
    <meta name="keywords" content="Mikrozement, Mikrozement Bad, Mikrozement Boden, Mikrozement Wand, Mikrozement Küche, Baubora, Betonoptik">
    <meta name="author" content="Baubora.de">
    <meta name="robots" content="index, follow">
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "HomeAndConstructionBusiness",
  "name": "Baubora",
  "url": "https://baubora.de/",
  "logo": "https://baubora.de/assets/Baubora-1.svg",
  "image": "https://baubora.de/assets/Baubora-1.svg",
  "description": "Baubora - Ihr Meisterbetrieb für Mikrozement in München. Badsanierung, Wohnungssanierung, Haussanierung mit kostenloser 3D-Visualisierung.",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Bäckerstr. 14b",
    "addressLocality": "München",
    "postalCode": "81241",
    "addressCountry": "DE"
  },
  "telephone": "+49 176 70320383",
  "email": "info@baubora.de",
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
      "name": "Mikrozement München",
      "description": "Mikrozement für Bäder, Böden, Wände und Küchen in München - fugenlos und wasserdicht",
      "url": "https://baubora.de/"
    },
    {
      "@type": "Service",
      "name": "Badsanierung München",
      "description": "Badsanierung mit kostenloser 3D-Visualisierung und Mikrozement",
      "url": "https://baubora.de/"
    },
    {
      "@type": "Service",
      "name": "Wohnungssanierung München",
      "description": "Professionelle Wohnungssanierung mit Mikrozement in München",
      "url": "https://baubora.de/"
    }
  ],
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "5.0",
    "reviewCount": "3"
  },
  "sameAs": [
    "https://baubora.de/"
  ]
}
</script>
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Startseite",
      "item": "https://baubora.de/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Mikrozement München",
      "item": "https://baubora.de/"
    }
  ]
}
</script>
    <style>
        /* ========== RESET & BASICS ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            line-height: 1.5;
            color: #1A1A1A;
            background: #FFFFFF;
            width: 100%;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        h1 { font-size: clamp(2rem, 6vw, 3.8rem); font-weight: 700; line-height: 1.2; margin-bottom: 20px; color: #1A1A1A; }
        h2 { font-size: clamp(1.6rem, 5vw, 2.3rem); font-weight: 600; margin-bottom: 20px; color: #1A1A1A; }
        h3 { font-size: clamp(1.2rem, 4vw, 1.4rem); font-weight: 600; margin-bottom: 12px; color: #1A1A1A; }

        .baubora-accent { color: #0073aa; }
        .baubora-gold { color: #C6A43F; }

        .section { padding: clamp(40px, 8vw, 80px) 0; }
        .section-gray { background: #F5F5F5; }
        .section-white { background: #FFFFFF; }

        .btn {
            display: inline-block;
            padding: 14px 35px;
            background: #0073aa;
            color: #FFFFFF;
            text-decoration: none;
            border-radius: 40px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-align: center;
        }
        .btn:hover { background: #005a8a; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0, 115, 170, 0.3); }
        .btn-large { padding: 16px 45px; font-size: 1.1rem; }
        .btn-detail {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 20px;
            font-size: 0.85rem;
            background: transparent;
            border: 2px solid #0073aa;
            color: white;
            background:#1d2a8c;
            border-radius: 40px;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-detail:hover { background: #0073aa; color: #FFFFFF; transform: translateY(-2px); }
        
 .btn-modal-kontakt {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 30px;
    background: #0073aa;
    color: white;
    border-radius: 40px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    float: right;  /* Kjo e shtyn butonin në të djathtë */
}

/* Pastroni float-in në fund të modal-content */
.modal-content:after {
    content: "";
    display: table;
    clear: both;
}
        .btn-modal-kontakt:hover { background: #005a8a; transform: translateY(-2px); }

        /* Grids */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .feature-card {
            background: #FFFFFF;
            padding: 35px 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 8px 30px rgba(0,0,0,0.06);
            transition: all 0.35s ease;
            border: 1px solid #E8E8E8;
        }
        .feature-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); border-color: #0073aa; }
        .feature-icon { font-size: 2.8rem; margin-bottom: 20px; }

        .grid-6 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .use-case-card {
            background: #FFFFFF;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.35s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .use-case-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.15); }
        .image-wrapper { width: 100%; height: 220px; overflow: hidden; background: #e8e8e8; }
        .use-case-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .use-case-card:hover .use-case-img { transform: scale(1.05); }
        .use-case-content { padding: 22px; flex: 1; display: flex; flex-direction: column; }
        .use-case-card h3 { color: #0073aa; margin-bottom: 12px; font-size: 1.25rem; }
        .use-case-card p { color: #666; line-height: 1.55; font-size: 0.9rem; flex: 1; }

        .process-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .process-step {
            text-align: center;
            background: #FFFFFF;
            padding: 35px 20px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .process-step:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,115,170,0.1); }
        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0073aa, #005a8a);
            color: #FFFFFF;
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 60px;
            border-radius: 50%;
            margin: 0 auto 20px;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .testimonial-card { background: #FFFFFF; padding: 28px; border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.06); border: 1px solid #E8F0F8; }
        .testimonial-stars { font-size: 1.3rem; margin-bottom: 15px; color: #FFB800; letter-spacing: 3px; }
        .testimonial-text { font-size: 0.98rem; line-height: 1.55; color: #444; margin-bottom: 18px; font-style: italic; }
        .testimonial-author { font-weight: 700; color: #0073aa; }

        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
        .about-text p { color: #555; line-height: 1.65; margin-bottom: 18px; }
        .about-list { list-style: none; margin-top: 25px; }
        .about-list li { padding: 10px 0; display: flex; align-items: center; gap: 12px; color: #444; }
        .about-list li:before { content: "✓"; color: #0073aa; font-weight: bold; font-size: 1.2rem; }
        .about-image {
            background: linear-gradient(135deg, #E8F0F8, #D6E6F0);
            border-radius: 24px;
            height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .cta-bottom {
            background: linear-gradient(135deg, #001F33 0%, #003366 100%);
            color: white;
            text-align: center;
            padding: clamp(50px, 8vw, 70px) 20px;
            border-radius: 30px 30px 0 0;
            width: 75%;
            margin: 40px auto 0 auto;
            box-sizing: border-box;
        }
        .cta-bottom h2 { color: #FFFFFF; }
        .cta-bottom p { font-size: 1.1rem; max-width: 650px; margin: 0 auto 25px; color: #DDD; }
        .cta-bottom .btn { background: #FFFFFF; color: #003366; }
        .cta-bottom .btn:hover { background: #C6A43F; color: #001F33; }

        .description-box { max-width: 950px; margin: 0 auto; text-align: center; background: white; padding: 45px; border-radius: 24px; box-shadow: 0 10px 35px rgba(0,0,0,0.05); }

        /* MODAL STYLES */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.85);
            z-index: 10000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }
        .modal-content {
            background: #FFFFFF;
            max-width: 550px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            border-radius: 24px;
            padding: 35px;
            position: relative;
            animation: modalFadeIn 0.3s ease;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .modal-close {
            position: absolute;
            top: 20px;
            right: 25px;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: #999;
            transition: color 0.2s;
        }
        .modal-close:hover { color: #0073aa; }
        .modal-icon { font-size: 3rem; margin-bottom: 15px; }
        .modal h3 { color: #0073aa; margin-bottom: 20px; font-size: 1.6rem; }
        .modal p { color: #555; line-height: 1.6; margin-bottom: 15px; }
        .modal ul { margin: 15px 0 20px 20px; color: #555; }
        .modal li { margin: 8px 0; }

        @media (max-width: 768px) {
            .about-grid { grid-template-columns: 1fr; gap: 35px; }
            .grid-6 { grid-template-columns: 1fr; }
            .cta-bottom { width: 90%; border-radius: 30px 30px 0 0; }
            .modal-content { padding: 25px; }
        }
        @media (min-width: 769px) and (max-width: 1024px) {
            .grid-6 { grid-template-columns: repeat(2, 1fr); }
            .cta-bottom { width: 85%; }
        }
    </style>
</head>
<body>

<div class="mikrozement-landing">

    <!-- ========== EINSATZBEREICHE - 6 KARTEN ========== -->
    <div class="section section-white">
        <div class="container">
            <h2 style="text-align: center;">Ihre <span class="baubora-accent">Vorteile mit Baubora</span> Mikrozement</h2>
            <p style="text-align: center; max-width: 700px; margin: 0 auto 40px auto; color: #666;">Ob Badezimmer, Wohnzimmer oder Gewerbefläche – Mikrozement verleiht jedem Raum eine exklusive, zeitlose Ästhetik.</p>

            <div class="grid-6">
                <div class="use-case-card" data-modal="modal-bad">
                    <div class="image-wrapper"><img class="use-case-img" src="https://www.epodex.com/uploads/epodex/images/maximum/2024/12/mikrozement-mikrozement-badezimmer-epodex.webp" alt="Badezimmer"></div>
                    <div class="use-case-content">
                        <h3>🛁 Badezimmer &amp; Duschen mit Mikrozement</h3>
                        <p>Mikrozement ist die perfekte Lösung für Badezimmer und Duschen. Die fugenlose Oberfläche verhindert Schimmelbildung und ist zu 100% wasserdicht.</p>
                        <button class="btn-detail modal-trigger" data-modal="modal-bad">Mehr erfahren →</button>
                    </div>
                </div>
                <div class="use-case-card" data-modal="modal-boden">
                    <div class="image-wrapper"><img class="use-case-img" src="https://www.epodex.com/uploads/epodex/images/maximum/2024/12/beton-cire-microcement-chrome-floor-3-1.webp" alt="Boden"></div>
                    <div class="use-case-content">
                        <h3>🏠 Böden &amp; Wände in Betonoptik</h3>
                        <p>Ob Wohnzimmer, Flur oder Schlafzimmer – Mikrozement Böden und Wände schaffen ein modernes, offenes Raumgefühl ohne störende Übergänge.</p>
                        <button class="btn-detail modal-trigger" data-modal="modal-boden">Mehr erfahren →</button>
                    </div>
                </div>
                <div class="use-case-card" data-modal="modal-kueche">
                    <div class="image-wrapper"><img class="use-case-img" src="https://www.luxuryconcrete.eu/en/img/blog/microcemento-madera/microcement-wood-kitchen.webp" alt="Küche"></div>
                    <div class="use-case-content">
                        <h3>🍳 Küchen mit Mikrozement</h3>
                        <p>In der Küche muss alles hygienisch, pflegeleicht und robust sein – Mikrozement erfüllt all diese Anforderungen mit Stil.</p>
                        <button class="btn-detail modal-trigger" data-modal="modal-kueche">Mehr erfahren →</button>
                    </div>
                </div>
                <div class="use-case-card" data-modal="modal-treppe">
                    <div class="image-wrapper"><img class="use-case-img" src="https://tse4.mm.bing.net/th/id/OIP.MEkiTD1MS5PthCmmZacQvAHaE8?pid=Api&amp;h=220&amp;P=0" alt="Treppe"></div>
                    <div class="use-case-content">
                        <h3>🪜 Treppen &amp; Möbel mit Mikrozement</h3>
                        <p>Mikrozement eignet sich hervorragend für Treppen und individuelle Möbelstücke – für ein harmonisches Gesamtkonzept.</p>
                        <button class="btn-detail modal-trigger" data-modal="modal-treppe">Mehr erfahren →</button>
                    </div>
                </div>
                <div class="use-case-card" data-modal="modal-wohnzimmer">
                    <div class="image-wrapper"><img class="use-case-img" src="https://fugenlos.de/wp-content/uploads/wohnzimmer-microtopping.jpg" alt="Wohnzimmer"></div>
                    <div class="use-case-content">
                        <h3>🛋️ Wohnzimmer &amp; Wohnraum mit Mikrozement</h3>
                        <p>Mikrozement im Wohnzimmer schafft eine einzigartige, moderne Atmosphäre.</p>
                        <button class="btn-detail modal-trigger" data-modal="modal-wohnzimmer">Mehr erfahren →</button>
                    </div>
                </div>
                <div class="use-case-card" data-modal="modal-buero">
                    <div class="image-wrapper"><img class="use-case-img" src="https://www.myrevest.com/de-ch/img/microcemento-epoxi/buro-boden-mikrozement-epoxy.webp" alt="Büro"></div>
                    <div class="use-case-content">
                        <h3>🏢 Büro &amp; Gewerbeflächen mit Mikrozement</h3>
                        <p>Im gewerblichen Bereich überzeugt Mikrozement durch seine Robustheit und repräsentative Optik.</p>
                        <button class="btn-detail modal-trigger" data-modal="modal-buero">Mehr erfahren →</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== BESCHREIBUNG BAUBORA ========== -->
    <div class="section section-gray">
        <div class="container">
            <div class="description-box">
                <p style="font-size: 1.08rem; line-height: 1.65;">
                    <strong style="color: #0073aa;">Baubora.de</strong> – Ihr Spezialist für hochwertigen <strong>Mikrozement in München</strong>. Wir verwandeln Bäder, Duschen, Böden, Wände, Küchen und Treppen in elegante, fugenlose Kunstwerke. Mit über 15 Jahren Erfahrung, erstklassigen Materialien und einem Auge fürs Detail schaffen wir zeitlose Oberflächen.
                </p>
                <p style="margin-top: 25px;">📍 <strong>Besuchen Sie uns:</strong> <a href="https://maps.google.com/?q=Bäckerstraße+14b+81241+München" target="_blank" style="color:#0073aa;">Bäckerstraße 14b, 81241 München</a></p>
            </div>
        </div>
    </div>

    <!-- ========== WARUM MIKROZEMENT? ========== -->
    <div class="section section-white">
        <div class="container">
            <h2 style="text-align: center;">Warum <span class="baubora-accent">Mikrozement von Baubora</span> die richtige Wahl ist</h2>
            <div class="features-grid">
                <div class="feature-card"><div class="feature-icon">✨</div><h3>Nahtlose Eleganz</h3><p>Fugenlose Oberflächen schaffen eine ruhige, großzügige Atmosphäre.</p><button class="btn-detail modal-trigger" data-modal="modal-fugenlos">Mehr erfahren →</button></div>
                <div class="feature-card"><div class="feature-icon">🛡️</div><h3>Unverwüstlich & Langlebig</h3><p>Mikrozement ist extrem belastbar, kratzfest und wasserabweisend.</p><button class="btn-detail modal-trigger" data-modal="modal-robust">Mehr erfahren →</button></div>
                <div class="feature-card"><div class="feature-icon">🧼</div><h3>Mühelose Pflege</h3><p>Ein feuchtes Tuch mit mildem Reinigungsmittel genügt für die tägliche Reinigung.</p><button class="btn-detail modal-trigger" data-modal="modal-pflege">Mehr erfahren →</button></div>
                <div class="feature-card"><div class="feature-icon">🎨</div><h3>Individuelle Gestaltung</h3><p>Von zarten Pastelltönen bis zu kräftigen Farbakzenten – wir realisieren Ihre persönliche Wunschoptik.</p><button class="btn-detail modal-trigger" data-modal="modal-gestaltung">Mehr erfahren →</button></div>
                <div class="feature-card"><div class="feature-icon">📏</div><h3>Dünnschichttechnologie</h3><p>Nur 2-3 mm Aufbauhöhe – ideal für Renovierungen.</p><button class="btn-detail modal-trigger" data-modal="modal-duennschicht">Mehr erfahren →</button></div>
                <div class="feature-card"><div class="feature-icon"><svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M4 8L12 3L20 8L12 13L4 8Z" stroke="#0073aa" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="#f0f7fc"></path>
    <path d="M4 16L12 21L20 16" stroke="#0073aa" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="#f0f7fc"></path>
    <path d="M4 12L12 17L20 12" stroke="#0073aa" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path>
    <path d="M12 3V13" stroke="#0073aa" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
    <path d="M20 8V18" stroke="#0073aa" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
    <path d="M4 8V18" stroke="#0073aa" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
</svg></div><h3>Echtes Beton-Feeling</h3><p>Die puristische Betonoptik verleiht Ihren Räumen einen authentischen, urbanen Charakter.</p><button class="btn-detail modal-trigger" data-modal="modal-betonoptik">Mehr erfahren →</button></div>
            </div>
        </div>
    </div>

    <!-- ========== UNSER ABLAUF ========== -->
    <div class="section section-gray">
        <div class="container">
            <h2 style="text-align: center;">Ihr Weg zu <span class="baubora-accent">perfektem Mikrozement</span> mit Baubora</h2>
            <div class="process-grid">
                <div class="process-step"><div class="step-number">1</div><h3>Kostenlose Erstberatung</h3><p>Wir besprechen Ihre Vision, Farbwünsche und technischen Anforderungen – unverbindlich und kompetent.</p><button class="btn-detail modal-trigger" data-modal="modal-beratung">Mehr erfahren →</button></div>
                <div class="process-step"><div class="step-number">2</div><h3>Präzise Untergrundanalyse</h3><p>Wir prüfen auf Risse, Unebenheiten und Feuchtigkeit – und optimieren den Untergrund professionell.</p><button class="btn-detail modal-trigger" data-modal="modal-untergrund">Mehr erfahren →</button></div>
                <div class="process-step"><div class="step-number">3</div><h3>Meisterhafte Verarbeitung</h3><p>Mehrere Schichten Mikrozement werden fachmännisch aufgetragen – für eine makellose Oberfläche.</p><button class="btn-detail modal-trigger" data-modal="modal-verarbeitung">Mehr erfahren →</button></div>
                <div class="process-step"><div class="step-number">4</div><h3>Versiegelung & Übergabe</h3><p>Eine hochwertige Versiegelung schützt Ihre Fläche vor Wasser, Flecken und Abrieb.</p><button class="btn-detail modal-trigger" data-modal="modal-versiegelung">Mehr erfahren →</button></div>
            </div>
        </div>
    </div>

    <!-- ========== TESTIMONIALS ========== -->
    <div class="section section-gray">
        <div class="container">
            <h2 style="text-align: center;">Das sagen <span class="baubora-accent">unsere Kunden</span></h2>
            <div class="testimonials-grid">
                <div class="testimonial-card"><div class="testimonial-stars">★★★★★</div><p class="testimonial-text">"Baubora hat unser Bad in eine Wohlfühloase verwandelt. Absolute Empfehlung!"</p><p class="testimonial-author">– Maria S. aus München</p></div>
                <div class="testimonial-card"><div class="testimonial-stars">★★★★★</div><p class="testimonial-text">"Professionell, pünktlich, sauber – das Ergebnis ist spektakulär!"</p><p class="testimonial-author">– Thomas K. aus Nürnberg</p></div>
                <div class="testimonial-card"><div class="testimonial-stars">★★★★★</div><p class="testimonial-text">"Die Beratung war kompetent, die Umsetzung perfekt. Baubora ist erste Wahl!"</p><p class="testimonial-author">– Sabine & Michael W.</p></div>
            </div>
        </div>
    </div>

    <!-- ========== ÜBER UNS ========== -->
    <div class="section section-white">
        <div class="container">
            <div class="about-grid">
                <div class="about-text">
                    <h2>Ihr Profi für <span class="baubora-accent">Mikrozement</span> aus Leidenschaft</h2>
                    <p>Baubora steht für deutsche Handwerkskunst, kombiniert mit modernster Mikrozement-Technologie. Wir lieben, was wir tun – und das sieht man jedem Quadratzentimeter an.</p>
                    <ul class="about-list">
                        <li>15+ Jahre Erfahrung im anspruchsvollen Handwerk</li>
                        <li>100% Qualitätsgarantie & transparente Abwicklung</li>
                        <li>Kostenlose, kreative Beratung für Ihre Räume</li>
                        <li>Schnelle, saubere und staubarme Ausführung</li>
                        <li>Unendliche Farb- und Strukturmöglichkeiten</li>
                    </ul>
                </div>
                <div class="about-image">
                    <div><div style="font-size:1.2rem; letter-spacing:3px; color:#005a8a;">MÜNCHNER</div><div style="font-size:1.8rem; font-weight:bold; color:#0073aa;">BAUKUNST</div><div style="font-size:1rem;">für Ihr</div><div style="font-size:1.6rem; font-weight:bold; color:#c6a43f;">Z U H A U S E</div></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== CTA BOTTOM ========== -->
    <div class="cta-bottom">
        <div class="container" style="max-width:100%; padding:0;">
            <h2>Bereit für Ihren <span style="color:#c6a43f;">Mikrozement-Traum</span>?</h2>
            <p>Kontaktieren Sie uns noch heute für ein unverbindliches Angebot. Wir beraten Sie gerne und erstellen ein maßgeschneidertes Konzept für Ihr Zuhause.</p>
            <a class="btn btn-large" href="kontakt.php">Jetzt kostenlose Beratung anfragen</a>
        </div>
    </div>

</div>

<!-- ========== MODALS (POPUPS) MIT TEXT UND BUTTON ZU KONTAKT.PHP ========== -->

<!-- Badezimmer Modal -->
<div id="modal-bad" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🛁</div>
        <h3>Badezimmer &amp; Duschen mit Mikrozement</h3>
        <p>Mikrozement ist die perfekte Lösung für Badezimmer und Duschen. Die fugenlose Oberfläche verhindert Schimmelbildung und ist zu 100% wasserdicht.</p>
        <ul>
            <li>✓ 100% wasserdicht dank spezieller Versiegelung</li>
            <li>✓ Keine Fugen – kein Schimmel, keine Schmutzränder</li>
            <li>✓ Rutschhemmende Oberflächen möglich (R9, R10)</li>
            <li>✓ Perfekt für Fußbodenheizung geeignet</li>
            <li>✓ Moderne, elegante Betonoptik</li>
        </ul>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>

<!-- Böden & Wände Modal -->
<div id="modal-boden" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🏠</div>
        <h3>Böden &amp; Wände in Betonoptik</h3>
        <p>Ob Wohnzimmer, Flur oder Schlafzimmer – Mikrozement Böden und Wände schaffen ein modernes, offenes Raumgefühl ohne störende Übergänge.</p>
        <ul>
            <li>✓ Kratzfeste Oberfläche mit hoher Abriebfestigkeit</li>
            <li>✓ Ideal für stark frequentierte Bereiche</li>
            <li>✓ Wand- und Boden aus einem Guss – perfektes Design</li>
            <li>✓ Große Farbauswahl: von Weiß bis Anthrazit</li>
            <li>✓ Nachhaltig und langlebig</li>
        </ul>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>

<!-- Küche Modal -->
<div id="modal-kueche" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🍳</div>
        <h3>Küchen mit Mikrozement</h3>
        <p>In der Küche muss alles hygienisch, pflegeleicht und robust sein – Mikrozement erfüllt all diese Anforderungen mit Stil.</p>
        <ul>
            <li>✓ Fleckenresistente Oberfläche</li>
            <li>✓ Hitzebeständig – ideal neben Herd und Ofen</li>
            <li>✓ Leicht zu reinigen – keine Fugen, kein Schmutz</li>
            <li>✓ Perfekt für Arbeitsplatten, Rückwände und Böden</li>
            <li>✓ Individuelle Farbgestaltung möglich</li>
        </ul>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>

<!-- Treppen & Möbel Modal -->
<div id="modal-treppe" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🪜</div>
        <h3>Treppen &amp; Möbel mit Mikrozement</h3>
        <p>Mikrozement eignet sich hervorragend für Treppen und individuelle Möbelstücke – für ein harmonisches Gesamtkonzept.</p>
        <ul>
            <li>✓ Rutschhemmende Oberfläche für mehr Sicherheit</li>
            <li>✓ Stoß- und kratzfest für hohe Beanspruchung</li>
            <li>✓ Perfekt für Theken, Tische und Regale</li>
            <li>✓ Einheitliche Optik im gesamten Raum</li>
            <li>✓ Individuelle Strukturen möglich</li>
        </ul>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>

<!-- Wohnzimmer Modal -->
<div id="modal-wohnzimmer" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🛋️</div>
        <h3>Wohnzimmer &amp; Wohnraum mit Mikrozement</h3>
        <p>Mikrozement im Wohnzimmer schafft eine einzigartige, moderne Atmosphäre. Die fugenlose Optik lässt Räume größer und eleganter wirken.</p>
        <ul>
            <li>✓ Perfekt für Fußbodenheizung geeignet</li>
            <li>✓ Kratzfeste Oberfläche für den Alltag</li>
            <li>✓ Große Farbauswahl für jeden Einrichtungsstil</li>
            <li>✓ Einheitliches Design ohne störende Übergänge</li>
            <li>✓ Angenehme Raumakustik durch spezielle Oberflächen</li>
        </ul>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>

<!-- Büro & Gewerbe Modal -->
<div id="modal-buero" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🏢</div>
        <h3>Büro &amp; Gewerbeflächen mit Mikrozement</h3>
        <p>Im gewerblichen Bereich überzeugt Mikrozement durch seine Robustheit und repräsentative Optik.</p>
        <ul>
            <li>✓ Extrem belastbar für stark frequentierte Flächen</li>
            <li>✓ Leichte Reinigung – ideal für Empfangsbereiche</li>
            <li>✓ Moderne, professionelle Ausstrahlung</li>
            <li>✓ Nahtlose Übergänge für barrierefreies Design</li>
            <li>✓ Nachhaltig und langlebig – geringe Unterhaltskosten</li>
        </ul>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>

<!-- Feature Modals -->
<div id="modal-fugenlos" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">✨</div>
        <h3>Nahtlose Eleganz</h3>
        <p>Fugenlose Oberflächen schaffen eine ruhige, großzügige Atmosphäre. Keine Schmutzfugen, keine Übergänge – ein perfektes Gesamtbild.</p>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>
<div id="modal-robust" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🛡️</div>
        <h3>Unverwüstlich &amp; Langlebig</h3>
        <p>Mikrozement ist extrem belastbar, kratzfest und wasserabweisend. Perfekt für stark frequentierte Bereiche wie Flure, Küchen und Gewerbeflächen.</p>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>
<div id="modal-pflege" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🧼</div>
        <h3>Mühelose Pflege</h3>
        <p>Ein feuchtes Tuch mit mildem Reinigungsmittel genügt für die tägliche Reinigung. Die spezielle Versiegelung macht die Oberfläche schmutzabweisend.</p>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>
<div id="modal-gestaltung" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🎨</div>
        <h3>Individuelle Gestaltung</h3>
        <p>Von zarten Pastelltönen bis zu kräftigen Farbakzenten – wir realisieren Ihre persönliche Wunschoptik. Auch Strukturen und Glanzgrade sind frei wählbar.</p>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>
<div id="modal-duennschicht" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">📏</div>
        <h3>Dünnschichttechnologie</h3>
        <p>Nur 2-3 mm Aufbauhöhe – ideal für Renovierungen. Sie können Mikrozement problemlos über bestehende Fliesen oder Estriche verlegen.</p>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>
<div id="modal-betonoptik" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🏗️</div>
        <h3>Echtes Beton-Feeling</h3>
        <p>Die puristische Betonoptik verleiht Ihren Räumen einen authentischen, urbanen Charakter. Modern, zeitlos und einzigartig.</p>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>

<!-- Prozess Modals -->
<div id="modal-beratung" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">📞</div>
        <h3>Kostenlose Erstberatung</h3>
        <p>Wir besprechen Ihre Vision, Farbwünsche und technischen Anforderungen – unverbindlich und kompetent. Gemeinsam entwickeln wir das perfekte Konzept für Ihr Zuhause.</p>
        <a href="kontakt.php" class="btn-modal-kontakt">Jetzt Termin vereinbaren →</a>
    </div>
</div>
<div id="modal-untergrund" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🔍</div>
        <h3>Präzise Untergrundanalyse</h3>
        <p>Wir prüfen auf Risse, Unebenheiten und Feuchtigkeit – und optimieren den Untergrund professionell. Ein perfektes Ergebnis beginnt mit einem ideal vorbereiteten Untergrund.</p>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>
<div id="modal-verarbeitung" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🛠️</div>
        <h3>Meisterhafte Verarbeitung</h3>
        <p>Mehrere Schichten Mikrozement werden fachmännisch aufgetragen – für eine makellose Oberfläche. Jede Schicht wird präzise gearbeitet und getrocknet.</p>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>
<div id="modal-versiegelung" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-icon">🛡️</div>
        <h3>Versiegelung &amp; Übergabe</h3>
        <p>Eine hochwertige Versiegelung schützt Ihre Fläche vor Wasser, Flecken und Abrieb. Zum Abschluss übergeben wir Ihnen Ihr Meisterstück mit Qualitätsgarantie.</p>
        <a href="kontakt.php" class="btn-modal-kontakt">Mehr erfahren →</a>
    </div>
</div>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Baubora",
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "5.0",
    "reviewCount": "3",
    "bestRating": "5",
    "worstRating": "1"
  },
  "review": [
    {
      "@type": "Review",
      "author": "Maria S.",
      "datePublished": "2025-01-15",
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": "5"
      },
      "reviewBody": "Baubora hat unser Bad in eine Wohlfühloase verwandelt. Absolute Empfehlung!"
    },
    {
      "@type": "Review",
      "author": "Thomas K.",
      "datePublished": "2025-02-10",
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": "5"
      },
      "reviewBody": "Professionell, pünktlich, sauber – das Ergebnis ist spektakulär!"
    },
    {
      "@type": "Review",
      "author": "Sabine & Michael W.",
      "datePublished": "2025-03-05",
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": "5"
      },
      "reviewBody": "Die Beratung war kompetent, die Umsetzung perfekt. Baubora ist erste Wahl!"
    }
  ]
}
</script>
</body>
</html>

<?php
// index.php
require_once 'includes/footer.php';
?>