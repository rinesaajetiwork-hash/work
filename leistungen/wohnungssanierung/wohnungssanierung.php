<?php
// wohnungssanierung/wohnungssanierung.php
// Wohnungssanierung München - Professionelle Sanierung

$serviceData = [
    'slug' => 'wohnungssanierung',
    'short_name' => 'Wohnungssanierung',
    'service_type' => 'sanierung', // sanierung, renovierung, modernisierung
    
    // SEO
    'title' => 'Wohnungssanierung München - Professionelle Sanierung | Baubora',
    'description' => '✅ Professionelle Wohnungssanierung in München ✅ Komplettsanierung ✅ Teilsanierung ✅ Altbausanierung ✅ Festpreisgarantie. Jetzt Ihre Wohnung in München sanieren lassen!',
    'keywords' => 'Wohnungssanierung München, Wohnung sanieren München, Wohnungsmodernisierung München, Altbausanierung München, Wohnungsrenovierung München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/wohnungssanierung-og.jpg',
    'hero_image' => 'assets/referenzen/wohnungssanierung-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-building',
    'badge_text' => 'Wohnungssanierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ihre Wohnung in München verdient das Beste. Baubora saniert Ihre Wohnung komplett oder teilweise – von der Altbausanierung bis zur Luxusmodernisierung. Über 500 zufriedene Kunden vertrauen uns.',
    
    // Calculator
    'calculator_link' => '/wohnungssanierung-kostenrechner.php',
    'calculator_text' => 'Wohnungssanierung Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '500+', 'label' => 'Sanierte Wohnungen'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '4-8 Wochen', 'label' => 'Sanierungsdauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihre Wohnung – Drei Wege',
        'title' => '<span>Wohnungssanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrer perfekten Wohnung in München. Ob Sanierung, Renovierung oder Modernisierung – wir finden die optimale Lösung.',
        'cards' => [
            ['title' => 'Wohnungssanierung', 'url' => '/wohnungssanierung/wohnungssanierung.php', 'icon' => 'fa-solid fa-hammer', 'description' => 'Professionelle Sanierung in München – Beseitigung von Schäden und Mängeln.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Wohnungsrenovierung', 'url' => '/wohnungssanierung/wohnungsrenovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Aufwertung Ihrer Wohnung in München – schnell & sauber.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Wohnungsmodernisierung', 'url' => '/wohnungssanierung/wohnungsmodernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen für Ihre Wohnung in München – Smart-Home, energiesparende Technik.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Wohnungssanierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Wohnungssanierungen von Baubora in München. Qualität die man sieht.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/wohnung-sanierung-1.jpg', 'alt' => 'Wohnungssanierung München Schwabing - Komplett', 'caption' => 'Wohnungssanierung in Schwabing – Komplett modernisiert'],
        ['url' => 'assets/referenzen/wohnung-sanierung-2.jpg', 'alt' => 'Altbausanierung München Maxvorstadt - Charakter erhalten', 'caption' => 'Altbausanierung in Maxvorstadt – Charakter erhalten'],
        ['url' => 'assets/referenzen/wohnung-sanierung-3.jpg', 'alt' => 'Wohnungsmodernisierung München Bogenhausen - Luxus', 'caption' => 'Wohnungsmodernisierung in Bogenhausen – Luxusausstattung']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile für Ihre Wohnungssanierung in München',
    'benefits_description' => 'Wir machen Ihre Wohnung wieder sicher, modern und schön – fachgerecht & zuverlässig.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für alle Gewerke – spart Zeit & Nerven.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Festpreisgarantie', 'description' => 'Keine versteckten Kosten – transparent kalkuliert & garantiert.'],
        ['icon' => 'fa-solid fa-clock', 'title' => 'Termintreu & sauber', 'description' => 'Pünktliche Fertigstellung & saubere Baustelle in München.'],
        ['icon' => 'fa-solid fa-building', 'title' => 'Bauleitung vor Ort', 'description' => 'Persönlicher Projektleiter für maximale Qualität.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Förderberatung', 'description' => 'Wir prüfen mögliche Förderungen für Ihre Wohnung.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Wohnungssanierung in München seit über 15 Jahren',
    'intro_text' => 'Eine professionelle Wohnungssanierung mit Baubora in München schützt Ihre Investition und steigert den Wert Ihrer Immobilie. Wir prüfen den Zustand Ihrer Wohnung, priorisieren die richtigen Schritte und setzen die Sanierung sauber, termingerecht und aus einer Hand um. Über 500 zufriedene Kunden vertrauen auf unsere transparente Festpreisgarantie. Von der ersten Beratung bis zur Schlüsselübergabe – kompetent & zuverlässig.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Wohnungssanierung Leistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-puzzle-piece', 'title' => 'Teilsanierung', 'description' => 'Gezielte Sanierung einzelner Räume oder Bereiche – Bad, Küche, Boden, Wände. Ideal bei begrenztem Budget.', 'price' => '15.000 – 35.000 €'],
        ['icon' => 'fa-solid fa-house-circle-check', 'title' => 'Komplettsanierung', 'description' => 'Die gesamte Wohnung neu – von der Demontage bis zur schlüsselfertigen Übergabe. Alles aus einer Hand.', 'price' => '40.000 – 80.000 €'],
        ['icon' => 'fa-solid fa-landmark', 'title' => 'Altbausanierung', 'description' => 'Sanierung von Altbauwohnungen in München – Charakter erhalten, Technik modernisieren. Für mehr Wohnkomfort.', 'price' => 'individuelles Angebot'],
        ['icon' => 'fa-solid fa-bath', 'title' => 'Bad- & Küchensanierung', 'description' => 'Die wichtigsten Räume Ihrer Wohnung – modern, funktional und hygienisch. Für mehr Lebensqualität.', 'price' => '8.000 – 25.000 €']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-bath', 'name' => 'Badsanierung'],
        ['icon' => 'fa-solid fa-utensils', 'name' => 'Küchenmodernisierung'],
        ['icon' => 'fa-solid fa-square', 'name' => 'Bodenbeläge & Wände'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Elektroinstallation'],
        ['icon' => 'fa-solid fa-faucet', 'name' => 'Sanitärinstallation'],
        ['icon' => 'fa-solid fa-door-open', 'name' => 'Türen & Fenster'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Malerarbeiten'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Trockenbau'],
        ['icon' => 'fa-solid fa-vector-square', 'name' => 'Grundrissoptimierung'],
        ['icon' => 'fa-solid fa-key', 'name' => 'Sanierung vor Vermietung'],
        ['icon' => 'fa-solid fa-chart-line', 'name' => 'Wertsteigerung'],
        ['icon' => 'fa-solid fa-shield', 'name' => '5 Jahre Garantie'],
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Baubora Wohnungssanierung – So läuft Ihre Sanierung in München ab', 'text' => 'Ihre Wohnungssanierung mit Baubora in München folgt einem bewährten Prozess: Beratung, Besichtigung, Konzept, Angebot, Sanierung, Qualitätskontrolle, Übergabe – alles aus einer Hand. Sie haben einen festen Bauleiter.'],
        ['title' => 'Wann reicht eine Renovierung aus?', 'text' => 'Eine Renovierung ist sinnvoll, wenn die Wohnung technisch intakt ist, aber optisch nicht mehr zeitgemäß wirkt. Typische Beispiele sind vergilbte Wände, abgenutzte Bodenbeläge oder alte Innentüren. Baubora berät Sie neutral.'],
        ['title' => 'Wann ist eine echte Sanierung notwendig?', 'text' => 'Eine Sanierung wird notwendig, wenn technische, funktionale oder bauliche Probleme vorliegen: veraltete Elektroinstallationen, alte Sanitäranschlüsse, Feuchtigkeit oder beschädigte Untergründe. Dann reicht reine Kosmetik nicht aus.'],
        ['title' => 'Baubora – Ihre Wahl für Wohnungssanierung in München', 'text' => 'Baubora steht für Qualität, Transparenz und Termintreue. Über 15 Jahre Erfahrung, 500+ sanierte Wohnungen, Festpreisgarantie – überzeugen Sie sich selbst. Wir koordinieren alle Gewerke aus einer Hand.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Kostenlose Erstberatung', 'description' => 'Wir besprechen Ihre Ziele, den Zustand der Wohnung, Ihr Budget.'],
        ['title' => 'Vor-Ort-Besichtigung', 'description' => 'Wir prüfen Räume, Oberflächen, Anschlüsse und Untergründe.'],
        ['title' => 'Konzept & Angebot', 'description' => 'Sie erhalten einen detaillierten Plan mit transparenten Kosten.'],
        ['title' => 'Sanierung & Modernisierung', 'description' => 'Professionelle Umsetzung – sauber & termingerecht.'],
        ['title' => 'Abnahme & Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Wohnungssanierung mit Baubora in 5 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange dauert eine Wohnungssanierung in München?', 'answer' => 'Bei Baubora 4-8 Wochen, abhängig vom Umfang. Teilsanierung 2-4 Wochen.'],
        ['question' => 'Was kostet eine Wohnungssanierung in München?', 'answer' => '15.000-80.000€. Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Kann ich während der Sanierung in der Wohnung bleiben?', 'answer' => 'Bei Teilsanierung oft möglich. Bei Komplettsanierung empfehlen wir Auszug.'],
        ['question' => 'Gibt es Förderungen für die Wohnungssanierung?', 'answer' => 'Ja, für energetische Maßnahmen gibt es KfW-Förderung. Baubora berät kostenlos.'],
        ['question' => 'Sanieren Sie auch Altbauwohnungen in München?', 'answer' => 'Ja, Baubora hat Erfahrung mit Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Wohnungssanierung in München',
    
    // CTA
    'cta_title' => 'Ihre Wohnungssanierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Über 500 zufriedene Kunden vertrauen uns.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="wohnungssanierung-page">', $html);
echo $html;
?>