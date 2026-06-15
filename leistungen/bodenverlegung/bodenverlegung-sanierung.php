<?php
// bodenverlegung/bodenverlegung-sanierung.php
// Bodenverlegung Sanierung München - Parkett, Laminat, Vinyl

$serviceData = [
    'slug' => 'bodenverlegung-sanierung',
    'short_name' => 'Bodenverlegung',
    'service_type' => 'sanierung',
    
    // SEO
    'title' => 'Bodenverlegung München - Parkett, Laminat, Vinyl | Baubora',
    'description' => '✅ Professionelle Bodenverlegung in München ✅ Parkett ✅ Laminat ✅ Vinyl ✅ Teppich ✅ 40.000+ m² verlegt ✅ Festpreisgarantie.',
    'keywords' => 'Bodenverlegung München, Parkett verlegen München, Laminat verlegen München, Vinylboden München, Teppichboden München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/bodenverlegung-og.jpg',
    'hero_image' => 'assets/referenzen/bodenverlegung-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-square',
    'badge_text' => 'Bodenverlegung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ob edles Parkett, pflegeleichtes Laminat oder moderner Vinylboden – wir verlegen Ihren neuen Bodenbelag professionell, sauber und termingerecht. Über 700 zufriedene Kunden in München vertrauen uns.',
    
    // Calculator
    'calculator_link' => '/bodenverlegung-kostenrechner.php',
    'calculator_text' => 'Bodenverlegung Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '700+', 'label' => 'Zufriedene Kunden'],
        ['icon' => 'fa-solid fa-square', 'value' => '40.000+ m²', 'label' => 'Verlegte Böden'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihr Boden – Drei Wege',
        'title' => '<span>Bodenverlegung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrem perfekten Boden in München. Ob Sanierung, Renovierung oder Modernisierung – wir finden die optimale Lösung.',
        'cards' => [
            ['title' => 'Bodenverlegung Sanierung', 'url' => '/bodenverlegung/bodenverlegung-sanierung.php', 'icon' => 'fa-solid fa-square', 'description' => 'Professionelle Bodenverlegung – Untergrundvorbereitung, Trittschalldämmung, präzise Verlegung, Fußleistenmontage. Für einen langlebigen, perfekten Boden.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Bodenverlegung Renovierung', 'url' => '/bodenverlegung/bodenverlegung-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Auffrischung – neuer Bodenbelag, moderne Designs, frische Farbakzente.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Bodenverlegung Modernisierung', 'url' => '/bodenverlegung/bodenverlegung-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen – Designböden, Fußbodenheizung, smarte Untergründe, hochwertige Materialien.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Bodenverlegung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Bodenverlegungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/bodenverlegung-1.jpg', 'alt' => 'Parkettverlegung München', 'caption' => 'Parkettverlegung in München – Edles Fischgrätmuster'],
        ['url' => 'assets/referenzen/bodenverlegung-2.jpg', 'alt' => 'Laminat verlegt München', 'caption' => 'Laminat verlegt in München – Schnell und sauber'],
        ['url' => 'assets/referenzen/bodenverlegung-3.jpg', 'alt' => 'Vinylboden Bad München', 'caption' => 'Vinylboden Bad in München – 100% wasserfest']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile bei der Bodenverlegung in München',
    'benefits_description' => 'Ein neuer Boden verwandelt Ihren Raum komplett – wir machen es richtig.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Saubere Verlegung', 'description' => 'Wir arbeiten sauber und schützen Ihre Räume professionell ab.'],
        ['icon' => 'fa-solid fa-couch', 'title' => 'Möbelservice', 'description' => 'Wir räumen Möbel und bauen sie wieder auf – Sie müssen nichts tun.'],
        ['icon' => 'fa-solid fa-trash', 'title' => 'Alten Boden entfernen', 'description' => 'Wir entsorgen Ihren alten Bodenbelag fachgerecht – kompletter Service.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Festpreisgarantie', 'description' => 'Transparente Kosten ohne böse Überraschungen – was wir versprechen, halten wir.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Wertsteigerung', 'description' => 'Ein neuer Boden steigert den Wert Ihrer Immobilie in München.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Bodenverlegearbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Bodenverlegung in München seit über 15 Jahren',
    'intro_text' => 'Der Bodenbelag prägt maßgeblich die Atmosphäre eines Raumes. Ob edles Parkett, moderner Vinylboden oder klassisches Laminat – die Wahl des richtigen Bodenbelags und vor allem die fachgerechte Verlegung entscheiden über Langlebigkeit, Optik und Wohnkomfort. Unsere Bodenleger in München sorgen für einen planebenen, sauber verlegten Boden, der Freude macht. Über 700 zufriedene Kunden vertrauen auf Baubora.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Bodenverlege-Leistungen in München im Detail',
    'sub_services' => [
        ['icon' => 'fa-solid fa-tree', 'title' => 'Parkettverlegung', 'description' => 'Professionelle Parkettverlegung in München – Fertigparkett, Landhausdiele, Fischgrätparkett, Stabparkett. Natürlich, warm, wertsteigernd, langlebig (20-30 Jahre).', 'price' => '60 – 150 €/m²'],
        ['icon' => 'fa-solid fa-border-all', 'title' => 'Laminat verlegen', 'description' => 'Professionelle Laminatverlegung in München – Klick-Laminat, Wohnraum-Laminat, Objekt-Laminat. Preiswert, pflegeleicht, kratzfest, große Designauswahl.', 'price' => '30 – 80 €/m²'],
        ['icon' => 'fa-solid fa-grip', 'title' => 'Vinylboden', 'description' => 'Professionelle Vinylverlegung in München – Klick-Vinyl, Klebe-Vinyl, Design-Vinyl, Feuchtraum-Vinyl. 100% wasserfest, trittschalldämmend, warmes Barfußgefühl.', 'price' => '40 – 100 €/m²'],
        ['icon' => 'fa-solid fa-rug', 'title' => 'Teppichboden', 'description' => 'Professionelle Teppichverlegung in München – Schlingenware, Velours, Hoch-/Tiefflor, Naturfaserteppiche. Warm, weich, gute Trittschalldämmung, große Designauswahl.', 'price' => '20 – 40 €/m²']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-tree', 'name' => 'Parkettverlegung'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Laminat verlegen'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Vinylboden'],
        ['icon' => 'fa-solid fa-rug', 'name' => 'Teppichboden'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Feuchtraum-Vinyl'],
        ['icon' => 'fa-solid fa-hard-hat', 'name' => 'Untergrundvorbereitung'],
        ['icon' => 'fa-solid fa-chalkboard-user', 'name' => 'Trittschalldämmung'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'name' => 'Versiegelung & Pflege']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Der richtige Bodenbelag für jeden Raum in München', 'text' => 'Nicht jeder Bodenbelag ist für jeden Raum geeignet. Baubora berät Sie professionell.', 'items' => [
            'Wohnzimmer – Parkett oder hochwertiges Laminat (warme, gemütliche Atmosphäre)',
            'Schlafzimmer – Parkett, Vinyl oder Teppich (angenehmes Barfußgefühl, Wärme)',
            'Küche – Vinyl (wasserdicht, pflegeleicht) oder Fliesen',
            'Badezimmer – Vinyl (100% wasserdicht) oder Fliesen',
            'Flur & Diele – Laminat oder Vinyl (robust, pflegeleicht)',
            'Kinderzimmer – Vinyl oder Kork (weich, warm, nachgiebig)'
        ]],
        ['title' => 'Unser Ablauf bei der Bodenverlegung in München', 'text' => 'Wir arbeiten systematisch, um ein perfektes Ergebnis zu erzielen.', 'items' => [
            'Beratung zur Auswahl des passenden Bodenbelags – kostenlos',
            'Untergrundprüfung (Ebenheit, Feuchtigkeit, Festigkeit)',
            'Ggf. Ausgleichsmasse oder Grundierung des Untergrunds',
            'Verlegung der Trittschalldämmung für besseren Schallschutz',
            'Fachgerechte Verlegung des Bodenbelags – präzise und sauber',
            'Montage von Fußleisten und Übergangsprofilen – perfekter Abschluss',
            'Alten Boden entsorgen (auf Wunsch) – kompletter Service'
        ]],
        ['title' => 'Warum professionelle Bodenverlegung sich lohnt', 'text' => 'Professionelle Bodenverlegung ist eine Investition in Ihr Zuhause. Ein falsch verlegter Boden kann zu Knarzen, welligen Stellen oder sogar Schäden führen. Baubora verwendet hochwertige Materialien, arbeitet sauber und termingerecht – und gibt Ihnen 5 Jahre Garantie.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Beratung & Materialauswahl', 'description' => 'Wir beraten Sie bei Bodenbelag, Farbe, Stärke und Qualität – kostenlos.'],
        ['title' => 'Kostenloses Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot ohne versteckte Kosten.'],
        ['title' => 'Untergrundvorbereitung', 'description' => 'Ausgleich, Grundierung, Trittschalldämmung – für perfekte Basis.'],
        ['title' => 'Bodenverlegung', 'description' => 'Fachgerechte Verlegung nach Herstellervorgaben – präzise und sauber.'],
        ['title' => 'Fußleisten & Profile', 'description' => 'Montage von Sockelleisten und Übergangsprofilen – perfekter Abschluss.'],
        ['title' => 'Reinigung & Übergabe', 'description' => 'Abschließende Reinigung und gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Bodenverlegung mit Baubora in 6 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange dauert die Bodenverlegung in München für einen Raum?', 'answer' => '1 Tag für Laminat/Vinyl (25m²), 1-2 Tage für Parkett. Baubora erstellt realistischen Zeitplan.'],
        ['question' => 'Was ist besser – Laminat oder Vinyl?', 'answer' => 'Laminat: günstiger, kratzfester. Vinyl: wasserfest, komfortabler, ideal für Feuchträume. Baubora berät neutral.'],
        ['question' => 'Welcher Bodenbelag ist am pflegeleichtesten?', 'answer' => 'Laminat und Vinyl – regelmäßiges Staubsaugen und feuchtes Wischen genügt. Parkett ist pflegeintensiver.'],
        ['question' => 'Kann man Vinyl auf alten Fliesen verlegen?', 'answer' => 'Ja, oft möglich. Untergrund muss sauber, fest und eben sein. Baubora prüft vorab.'],
        ['question' => 'Verlegen Sie auch Böden in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat Erfahrung mit Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Bodenverlegung in München',
    
    // CTA
    'cta_title' => 'Neuen Boden in München verlegen lassen?',
    'cta_text' => 'Vereinbaren Sie einen Termin für ein unverbindliches Beratungsgespräch. Baubora erstellt Ihnen ein transparentes Festpreisangebot. Über 700 zufriedene Kunden vertrauen uns bereits.',
    'cta_button' => 'Jetzt Angebot anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="bodenverlegung-sanierung-page">', $html);
echo $html;
?>