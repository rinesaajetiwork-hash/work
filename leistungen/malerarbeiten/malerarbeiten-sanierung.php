<?php
// malerarbeiten/malerarbeiten-sanierung.php
// Malerarbeiten Sanierung München - Professionelle Malerleistungen

$serviceData = [
    'slug' => 'malerarbeiten-sanierung',
    'short_name' => 'Malerarbeiten',
    'service_type' => 'sanierung',
    
    // SEO
    'title' => 'Malerarbeiten München - Professionelle Malerleistungen | Baubora',
    'description' => '✅ Professionelle Malerarbeiten in München ✅ Wände streichen ✅ Tapezieren ✅ Putzarbeiten ✅ Spachtelarbeiten ✅ Fassadenanstriche ✅ Festpreisgarantie.',
    'keywords' => 'Malerarbeiten München, Maler München, Wände streichen München, Tapezieren München, Putzarbeiten München, Fassadenanstrich München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/malerarbeiten-og.jpg',
    'hero_image' => 'assets/referenzen/malerarbeiten-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-paint-roller',
    'badge_text' => 'Malerarbeiten München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ob Neubau, Renovierung oder Modernisierung – wir verleihen Ihren Wänden und Decken den perfekten Anstrich. Qualität, Sauberkeit und termingerechte Umsetzung sind unsere Stärke. Über 800 zufriedene Kunden in München vertrauen uns.',
    
    // Calculator
    'calculator_link' => '/malerarbeiten-kostenrechner.php',
    'calculator_text' => 'Malerarbeiten Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '800+', 'label' => 'Zufriedene Kunden'],
        ['icon' => 'fa-solid fa-paint-roller', 'value' => '50.000+ m²', 'label' => 'Gestrichene Fläche'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihre Malerarbeiten – Drei Wege',
        'title' => '<span>Malerarbeiten München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu perfekten Oberflächen in München. Ob Sanierung, Renovierung oder Modernisierung – wir finden die optimale Lösung für Ihre Wände und Decken.',
        'cards' => [
            ['title' => 'Malerarbeiten Sanierung', 'url' => '/malerarbeiten/malerarbeiten-sanierung.php', 'icon' => 'fa-solid fa-paint-roller', 'description' => 'Professionelle Malerarbeiten – Untergrundvorbereitung, Spachtelung, Grundierung, Anstrich. Für eine makellose, langlebige Oberfläche.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Malerarbeiten Renovierung', 'url' => '/malerarbeiten/malerarbeiten-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Auffrischung – neue Farben, frische Tapeten, moderne Akzente. Für mehr Wohlfühlatmosphäre.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Malerarbeiten Modernisierung', 'url' => '/malerarbeiten/malerarbeiten-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen – Effektfarben, Strukturputze, hochwertige Beschichtungen, smarte Farbkonzepte.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Malerarbeiten München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Malerarbeiten von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/malerarbeiten-1.jpg', 'alt' => 'Wandanstrich vorher nachher München', 'caption' => 'Wandanstrich in München – Vorher/Nachher'],
        ['url' => 'assets/referenzen/malerarbeiten-2.jpg', 'alt' => 'Tapezieren einer Wand München', 'caption' => 'Tapezieren in München – Professionelle Ausführung'],
        ['url' => 'assets/referenzen/malerarbeiten-3.jpg', 'alt' => 'Deckenanstrich München', 'caption' => 'Deckenanstrich in München – Makelloses Ergebnis']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile bei Malerarbeiten in München',
    'benefits_description' => 'Wir machen Ihre Räume schöner – mit hochwertigen Materialien, sauberer Ausführung und fairen Preisen.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Saubere Ausführung', 'description' => 'Wir arbeiten sauber und schützen Ihre Möbel und Böden professionell ab.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Farbberatung', 'description' => 'Professionelle Beratung bei der Farb- und Materialauswahl – kein Risiko.'],
        ['icon' => 'fa-solid fa-gauge-high', 'title' => 'Termintreue', 'description' => 'Pünktliche Fertigstellung nach Plan – wir halten unsere Versprechen.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Festpreisgarantie', 'description' => 'Transparente Kosten ohne böse Überraschungen – was wir versprechen, halten wir.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Wertsteigerung', 'description' => 'Professionelle Malerarbeiten steigern den Wert Ihrer Immobilie.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Malerarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Malerarbeiten in München seit über 15 Jahren',
    'intro_text' => 'Ein frischer Anstrich oder eine neue Tapete können einen Raum komplett verwandeln. Doch die Qualität der Malerarbeiten entscheidet über das Endergebnis. Nur ein fachgerecht vorbereiteter Untergrund, hochwertige Materialien und saubere Ausführung sorgen für ein makelloses, langlebiges Ergebnis. Unsere Maler in München bringen die nötige Erfahrung und das handwerkliche Geschick mit, um Ihre Räume in neuem Glanz erstrahlen zu lassen. Über 800 zufriedene Kunden vertrauen auf Baubora.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Malerleistungen in München im Detail',
    'sub_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Wände & Decken streichen', 'description' => 'Professionelle Wand- und Deckenanstriche mit Dispersions-, Silikat- oder Kalkfarben. Inkl. Untergrundvorbereitung, Spachtelung und Grundierung.', 'price' => '15 – 35 €/m²'],
        ['icon' => 'fa-solid fa-border-all', 'title' => 'Tapezieren', 'description' => 'Raufaser, Vliestapete, Glasvliestapete, Strukturtapete oder Fototapete – fachgerecht verarbeitet. Stoßfrei, blasenfrei, perfektes Ergebnis.', 'price' => '20 – 50 €/m²'],
        ['icon' => 'fa-solid fa-brush', 'title' => 'Putzarbeiten', 'description' => 'Glattputz, Maschinengrundputz, Handputz, Sanierputz oder Lehmputz – für den perfekten Untergrund.', 'price' => '30 – 80 €/m²'],
        ['icon' => 'fa-solid fa-fill-drip', 'title' => 'Spachtelarbeiten', 'description' => 'Grob- und Feinspachtelung, Q4-Oberfläche, Trockenbauverspachtelung – für ebene, glatte Flächen.', 'price' => '30 – 60 €/m²']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Wände & Decken streichen'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Tapezieren'],
        ['icon' => 'fa-solid fa-brush', 'name' => 'Putzarbeiten'],
        ['icon' => 'fa-solid fa-fill-drip', 'name' => 'Spachtelarbeiten'],
        ['icon' => 'fa-solid fa-palette', 'name' => 'Farbberatung'],
        ['icon' => 'fa-solid fa-building', 'name' => 'Fassadenanstriche'],
        ['icon' => 'fa-solid fa-tree', 'name' => 'Lackierarbeiten'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Keller- & Garagenanstriche']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Die richtige Farbauswahl für Ihre Räume in München', 'text' => 'Die Wahl der richtigen Farbe ist entscheidend für die Wirkung eines Raumes. Baubora berät Sie professionell.', 'items' => [
            'Weiße Töne – zeitlos, hellt Räume optisch auf, ideal für kleine oder dunkle Räume',
            'Pastelltöne – sanft, beruhigend, perfekt für Schlaf- und Wohnzimmer',
            'Kräftige Akzentfarben – setzt Highlights, ideal für eine Wand als Gestaltungselement',
            'Erdtöne – warm, gemütlich, perfekt für Wohn- und Esszimmer',
            'Kühle Blautöne – frisch, modern, ideal für Bäder oder Arbeitszimmer'
        ]],
        ['title' => 'Unser Ablauf bei Malerarbeiten in München', 'text' => 'Wir arbeiten strukturiert und sauber, um optimale Ergebnisse zu erzielen.', 'items' => [
            'Schutz Ihrer Möbel und Böden durch professionelle Abklebung',
            'Untergrundvorbereitung (Schleifen, Spachteln, Grundieren)',
            'Ausbesserung von Rissen, Löchern und Unebenheiten',
            'Farbtonabstimmung und ggf. Erstellung einer Musterfläche',
            'Fachgerechtes Streichen oder Tapezieren',
            'Saubere Nacharbeiten und Entfernung der Abklebung',
            'Gemeinsame Abnahme und Übergabe'
        ]],
        ['title' => 'Warum professionelle Malerarbeiten sich lohnen', 'text' => 'Professionelle Malerarbeiten sind eine Investition in Ihr Zuhause. Ein frischer Anstrich oder eine neue Tapete wertet Ihre Immobilie auf und schafft ein angenehmes Wohngefühl. Baubora verwendet hochwertige Materialien, arbeitet sauber und termingerecht – und gibt Ihnen 5 Jahre Garantie.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Beratung & Farbauswahl', 'description' => 'Wir beraten Sie zu Farben, Materialien und Techniken – kostenlos.'],
        ['title' => 'Kostenloses Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot ohne versteckte Kosten.'],
        ['title' => 'Abkleben & Schutz', 'description' => 'Wir schützen Ihre Möbel, Böden und Fenster professionell ab.'],
        ['title' => 'Untergrundvorbereitung', 'description' => 'Schleifen, Spachteln und Grundieren der Flächen – für perfekten Halt.'],
        ['title' => 'Ausführung', 'description' => 'Fachgerechtes Streichen oder Tapezieren – sauber und termingerecht.'],
        ['title' => 'Abnahme', 'description' => 'Gemeinsame Kontrolle des Ergebnisses – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Malerarbeiten mit Baubora in 6 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange dauern Malerarbeiten für eine 70m² Wohnung in München?', 'answer' => '3-7 Tage. Baubora erstellt realistischen Zeitplan.'],
        ['question' => 'Welche Farbe ist die richtige für mein Schlafzimmer?', 'answer' => 'Beruhigende, warme Töne wie Beige, Hellgrau oder sanfte Pastelltöne. Baubora berät individuell.'],
        ['question' => 'Muss ich vor den Malerarbeiten meine Möbel ausräumen?', 'answer' => 'Nein, Baubora schützt Ihre Möbel professionell mit Folien ab.'],
        ['question' => 'Wie oft sollte man in München streichen?', 'answer' => 'Alle 5-8 Jahre in Wohnräumen, stark genutzte Räume alle 3-5 Jahre.'],
        ['question' => 'Kann ich über meine alte Tapete streichen?', 'answer' => 'Nicht immer empfehlenswert. Baubora prüft den Untergrund und empfiehlt beste Vorgehensweise.'],
        ['question' => 'Machen Sie auch Malerarbeiten in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat Erfahrung mit Malerarbeiten in Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.']
    ],
    
    'faqs_title' => 'Häufige Fragen zu Malerarbeiten in München',
    
    // CTA
    'cta_title' => 'Frischer Anstrich für Ihr Zuhause in München?',
    'cta_text' => 'Vereinbaren Sie einen Termin für ein unverbindliches Beratungsgespräch. Baubora erstellt Ihnen ein transparentes Festpreisangebot. Über 800 zufriedene Kunden vertrauen uns bereits.',
    'cta_button' => 'Jetzt Angebot anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="malerarbeiten-sanierung-page">', $html);
echo $html;
?>