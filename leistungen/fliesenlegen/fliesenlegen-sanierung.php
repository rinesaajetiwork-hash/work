<?php
// fliesenlegen/fliesenlegen-sanierung.php
// Fliesenlegen Sanierung München - Professionelle Fliesenverlegung

$serviceData = [
    'slug' => 'fliesenlegen-sanierung',
    'short_name' => 'Fliesenlegen',
    'service_type' => 'sanierung',
    
    // SEO
    'title' => 'Fliesenlegen München - Professionelle Fliesenverlegung | Baubora',
    'description' => '✅ Professionelles Fliesenlegen in München ✅ Bodenfliesen ✅ Wandfliesen ✅ Naturstein ✅ Mosaik ✅ Qualität zum Festpreis ✅ 30.000+ m² verlegt.',
    'keywords' => 'Fliesenlegen München, Fliesenverlegung München, Fliesenleger München, Natursteinverlegung München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/fliesenlegen-og.jpg',
    'hero_image' => 'assets/referenzen/fliesenlegen-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-th',
    'badge_text' => 'Fliesenlegen München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ob Badezimmer, Küche, Flur oder Terrasse – wir verlegen Fliesen und Naturstein fachgerecht, präzise und mit Leidenschaft fürs Detail. Über 600 zufriedene Kunden in München vertrauen uns.',
    
    // Calculator
    'calculator_link' => '/fliesenlegen-kostenrechner.php',
    'calculator_text' => 'Fliesenlegen Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '600+', 'label' => 'Zufriedene Kunden'],
        ['icon' => 'fa-solid fa-grip', 'value' => '30.000+ m²', 'label' => 'Verlegte Fliesen'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihre Fliesenarbeiten – Drei Wege',
        'title' => '<span>Fliesenlegen München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu perfekten Fliesenoberflächen in München. Ob Sanierung, Renovierung oder Modernisierung – wir finden die optimale Lösung.',
        'cards' => [
            ['title' => 'Fliesenlegen Sanierung', 'url' => '/fliesenlegen/fliesenlegen-sanierung.php', 'icon' => 'fa-solid fa-th', 'description' => 'Professionelles Fliesenlegen – Untergrundvorbereitung, Abdichtung, präzise Verlegung, Verfugung. Für eine langlebige, wasserdichte Oberfläche.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Fliesenlegen Renovierung', 'url' => '/fliesenlegen/fliesenlegen-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Auffrischung – neue Fliesen auf bestehenden Untergrund, moderne Muster, frische Farbakzente.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Fliesenlegen Modernisierung', 'url' => '/fliesenlegen/fliesenlegen-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen – Großformatfliesen, Designermosaike, Naturstein, Fußbodenheizung, smarte Abdichtungssysteme.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Fliesenlegen München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Fliesenverlegungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/fliesenlegen-1.jpg', 'alt' => 'Bodenfliesen verlegt München', 'caption' => 'Bodenfliesen verlegt in München – Präzise und sauber'],
        ['url' => 'assets/referenzen/fliesenlegen-2.jpg', 'alt' => 'Wandfliesen im Bad München', 'caption' => 'Wandfliesen im Bad in München – Hygienisch und schön'],
        ['url' => 'assets/referenzen/fliesenlegen-3.jpg', 'alt' => 'Natursteinfliesen München', 'caption' => 'Natursteinfliesen in München – Einzigartige Eleganz']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile beim Fliesenlegen in München',
    'benefits_description' => 'Präzision, Qualität und Erfahrung – dafür stehen unsere Fliesenleger in München.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-grip', 'title' => 'Präzise Verlegung', 'description' => 'Planebene Fliesen ohne Stolperkanten – perfekt ausgerichtet.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Gefälleoptimierung', 'description' => 'Perfektes Gefälle für Duschen, Balkone und Terrassen – kein stehendes Wasser.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Beratung', 'description' => 'Beratung bei Fliesenarten, Formaten, Farben und Verlegemustern – professionell.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Festpreisgarantie', 'description' => 'Transparente Kosten ohne böse Überraschungen – was wir versprechen, halten wir.'],
        ['icon' => 'fa-solid fa-water', 'title' => 'Abdichtung nach DIN', 'description' => 'DIN-konforme Abdichtung im Nassbereich – sicher und wasserdicht.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Fliesenarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihr Fliesenleger in München seit über 15 Jahren',
    'intro_text' => 'Fliesenlegen ist eine der anspruchsvollsten Disziplinen im Innenausbau. Eine perfekte Fliesenverlegung erfordert Erfahrung, Geduld und eine ruhige Hand. Nur ein fachgerecht vorbereiteter Untergrund, die richtige Wahl von Fliesenkleber und Fugenmaterial sowie eine präzise Verlegung garantieren ein langlebiges, ästhetisches Ergebnis. Unsere Fliesenleger in München bringen all das mit. Über 600 zufriedene Kunden vertrauen auf Baubora.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Fliesenleger-Leistungen in München im Detail',
    'sub_services' => [
        ['icon' => 'fa-solid fa-grip', 'title' => 'Bodenfliesen verlegen', 'description' => 'Professionelle Bodenfliesenverlegung in München. Dünnbettverlegung, Verbundverlegung (für Fußbodenheizung), Außenbereich, Großformatfliesen. Planebene, rutschfeste Oberfläche.', 'price' => '60 – 120 €/m²'],
        ['icon' => 'fa-solid fa-border-all', 'title' => 'Wandfliesen verlegen', 'description' => 'Professionelle Wandfliesenverlegung in München. Abdichtung im Nassbereich (DIN 18534), Dehnungsfugen, verschiedene Verlegemuster, Fliesenschnitt für Steckdosen.', 'price' => '50 – 100 €/m²'],
        ['icon' => 'fa-solid fa-tree', 'title' => 'Natursteinverlegung', 'description' => 'Edle Natursteinverlegung in München – Marmor, Granit, Schiefer, Travertin, Sandstein. Einzigartige Optik, extrem langlebig, wertsteigernd.', 'price' => '80 – 200 €/m²'],
        ['icon' => 'fa-solid fa-gem', 'title' => 'Mosaikverlegung', 'description' => 'Kreative Mosaikverlegung in München – Glasmosaik, Natursteinmosaik, Metallmosaik, Keramikmosaik. Ideal für Duschbereiche, Spritzschutz, dekorative Elemente.', 'price' => '80 – 150 €/m²']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-grip', 'name' => 'Bodenfliesen verlegen'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Wandfliesen verlegen'],
        ['icon' => 'fa-solid fa-shower', 'name' => 'Duschfliesen'],
        ['icon' => 'fa-solid fa-fire', 'name' => 'Kaminfliesen'],
        ['icon' => 'fa-solid fa-tree', 'name' => 'Natursteinverlegung'],
        ['icon' => 'fa-solid fa-gem', 'name' => 'Mosaikverlegung'],
        ['icon' => 'fa-solid fa-bath', 'name' => 'Badsanierung Fliesen'],
        ['icon' => 'fa-solid fa-umbrella', 'name' => 'Balkonfliesen'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Abdichtung'],
        ['icon' => 'fa-solid fa-chart-line', 'name' => 'Gefälleausgleich'],
        ['icon' => 'fa-solid fa-temperature-high', 'name' => 'Fußbodenheizung'],
        ['icon' => 'fa-solid fa-shield', 'name' => '5 Jahre Garantie']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Die richtigen Fliesen für jeden Raum in München', 'text' => 'Nicht jede Fliese ist für jeden Raum geeignet. Baubora berät Sie professionell.', 'items' => [
            'Badezimmer – rutschhemmende Bodenfliesen (Rutschklasse R9 oder R10), wasserabweisende Wandfliesen',
            'Küche – pflegeleichte, fettabweisende Fliesen, idealerweise großformatig für weniger Fugen',
            'Flur & Eingangsbereich – besonders abriebfeste und kratzfeste Fliesen (Granit, Feinsteinzeug)',
            'Wohnzimmer – gemütliche Fliesen mit warmer Optik (Holzoptik, Steinoptik)',
            'Balkon & Terrasse – frostsichere und rutschhemmende Fliesen (Rutschklasse R11 oder höher)'
        ]],
        ['title' => 'Unser Ablauf beim Fliesenlegen in München', 'text' => 'Wir gehen systematisch vor, um ein perfektes Ergebnis zu erzielen.', 'items' => [
            'Untergrundprüfung auf Ebenheit, Sauberkeit und Tragfähigkeit',
            'Ggf. Ausgleichsmasse oder Grundierung des Untergrunds',
            'Abdichtung im Nassbereich (Duschbereich, Bodenablauf) – nach DIN 18534',
            'Verlegung mit präzisem Fliesenkreuz und Wasserwaage',
            'Fugenschnitt und Versiegelung der Fugen in Wunschfarbe',
            'Abschließende Reinigung und Versiegelung (bei Naturstein)'
        ]],
        ['title' => 'Warum professionelles Fliesenlegen sich lohnt', 'text' => 'Professionelles Fliesenlegen ist eine Investition in Ihr Zuhause. Falsch verlegte Fliesen können zu unebenen Böden, Stolperfallen oder sogar Wasserschäden führen. Baubora verwendet hochwertige Materialien, arbeitet sauber und termingerecht – und gibt Ihnen 5 Jahre Garantie.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Beratung & Materialauswahl', 'description' => 'Wir beraten Sie bei Fliesenart, Format, Farbe und Verlegemuster – kostenlos.'],
        ['title' => 'Kostenloses Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot ohne versteckte Kosten.'],
        ['title' => 'Untergrundvorbereitung', 'description' => 'Ausgleich, Grundierung und Abdichtung – für perfekte Basis.'],
        ['title' => 'Fliesenverlegung', 'description' => 'Präzise Verlegung mit Fliesenkreuz und Wasserwaage – sauber und gerade.'],
        ['title' => 'Verfugung', 'description' => 'Fachgerechte Verfugung in Wunschfarbe – perfekter Abschluss.'],
        ['title' => 'Reinigung & Übergabe', 'description' => 'Abschließende Reinigung und gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Fliesenverlegung mit Baubora in 6 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange dauert das Fliesenlegen für ein Badezimmer in München?', 'answer' => '2-4 Tage. Baubora erstellt realistischen Zeitplan.'],
        ['question' => 'Kann ich Fliesen auf alten Fliesen verlegen?', 'answer' => 'Unter bestimmten Voraussetzungen möglich. Baubora prüft den Untergrund.'],
        ['question' => 'Welche Fliesengröße ist die richtige?', 'answer' => 'Große Fliesen lassen Räume größer wirken, kleine sind ideal für verwinkelte Räume. Baubora berät Sie.'],
        ['question' => 'Sind Fliesen für Fußbodenheizung geeignet?', 'answer' => 'Ja, Fliesen sind ideal für Fußbodenheizungen. Baubora verwendet spezielle flexible Kleber.'],
        ['question' => 'Was kostet eine Badezimmerfliesenlegung komplett?', 'answer' => '800-2.000€ Verlegekosten + Fliesen. Baubora erstellt detailliertes Angebot.'],
        ['question' => 'Verlegen Sie auch Fliesen in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat Erfahrung mit Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.']
    ],
    
    'faqs_title' => 'Häufige Fragen zum Fliesenlegen in München',
    
    // CTA
    'cta_title' => 'Neue Fliesen für Ihr Zuhause in München?',
    'cta_text' => 'Vereinbaren Sie einen Termin für ein unverbindliches Beratungsgespräch. Baubora erstellt Ihnen ein transparentes Festpreisangebot. Über 600 zufriedene Kunden vertrauen uns bereits.',
    'cta_button' => 'Jetzt Angebot anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="fliesenlegen-sanierung-page">', $html);
echo $html;
?>