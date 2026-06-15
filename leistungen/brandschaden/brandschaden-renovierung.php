<?php
// brandschaden/brandschaden-renovierung.php
// Brandschaden Renovierung München - Optische Wiederherstellung

$serviceData = [
    'slug' => 'brandschaden-renovierung',
    'short_name' => 'Brandschaden Renovierung',
    'service_type' => 'renovierung',
    
    'title' => 'Brandschaden Renovierung München - Optische Wiederherstellung | Baubora',
    'description' => '✅ Brandschaden Renovierung in München ✅ Putzreparatur ✅ Malerarbeiten ✅ Neue Bodenbeläge ✅ Wiederherstellung nach Brandschaden.',
    'keywords' => 'Brandschaden Renovierung München, Renovierung nach Brandschaden, Putzreparatur München, Malerarbeiten nach Brand, Baubora München',
    
    'og_image' => 'assets/og/brandschaden-renovierung-og.jpg',
    'hero_image' => 'assets/referenzen/brandschaden-renovierung-hero.jpg',
    
    'badge_icon' => 'fa-solid fa-brush',
    'badge_text' => 'Brandschaden Renovierung | Wiederherstellung',
    'hero_description' => 'Nach der Brandreinigung folgt die Wiederherstellung. Baubora renoviert Wände, Böden und Decken – schnell, sauber und zu fairen Preisen.',
    
    'calculator_link' => '/brandschaden-renovierung-kostenrechner.php',
    'calculator_text' => 'Renovierung Kostenrechner',
    
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '24/7', 'label' => 'Notdienst'],
        ['icon' => 'fa-regular fa-smile', 'value' => '150+', 'label' => 'Renovierte Schäden'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '2-5 Tage', 'label' => 'Renovierungsdauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie']
    ],
    
    'three_links' => [
        'badge_text' => 'Ihr Brandschaden – Drei Wege',
        'title' => '<span>Brandschaden Renovierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zur Behebung Ihres Brandschadens. Die Renovierung stellt die optische Wiederherstellung sicher.',
        'cards' => [
            ['title' => 'Brandschaden Sanierung', 'url' => '/brandschaden/brandschaden-sanierung.php', 'icon' => 'fa-solid fa-fire-extinguisher', 'description' => 'Professionelle Brandschaden Sanierung – Rußentfernung, Geruchsbeseitigung.', 'active' => false, 'delay_class' => 'delay-1'],
            ['title' => 'Brandschaden Renovierung', 'url' => '/brandschaden/brandschaden-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Wiederherstellung – Putzreparatur, Malerarbeiten, neue Bodenbeläge.', 'active' => true, 'delay_class' => 'delay-2'],
            ['title' => 'Brandschaden Modernisierung', 'url' => '/brandschaden/brandschaden-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Präventive Modernisierung – Rauchmelder, Brandschutzsysteme.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    'gallery_title' => 'Brandschaden Renovierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Brandschaden Renovierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/brandschaden-renovierung-1.jpg', 'alt' => 'Renovierung nach Brandschaden München', 'caption' => 'Renovierung nach Brandschaden in München – Vorher/Nachher'],
        ['url' => 'assets/referenzen/brandschaden-renovierung-2.jpg', 'alt' => 'Putzreparatur nach Brandschaden München', 'caption' => 'Putzreparatur nach Brandschaden in München'],
        ['url' => 'assets/referenzen/brandschaden-renovierung-3.jpg', 'alt' => 'Malerarbeiten nach Brandschaden München', 'caption' => 'Malerarbeiten nach Brandschaden in München']
    ],
    
    'benefits_title' => 'Baubora Vorteile für Ihre Brandschaden Renovierung',
    'benefits_description' => 'Wir stellen Ihr Zuhause wieder her – schnell, sauber und zuverlässig.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-brush', 'title' => 'Schnelle Umsetzung', 'description' => 'Renovierung in nur 2-5 Tagen.'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Saubere Ausführung', 'description' => 'Minimale Staubentwicklung & saubere Arbeit.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Individuelle Gestaltung', 'description' => 'Farben und Materialien nach Ihren Wünschen.'],
        ['icon' => 'fa-solid fa-file-signature', 'title' => 'Versicherungsabwicklung', 'description' => 'Wir helfen bei der Abwicklung mit Ihrer Versicherung.'],
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für Putz, Maler, Boden.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Für Ihre Sicherheit bei Baubora.']
    ],
    
    'intro_title' => 'Baubora – Ihre Brandschaden Renovierung in München',
    'intro_text' => 'Nach einem Brandschaden ist die optische Wiederherstellung entscheidend. Baubora renoviert Wände, Böden und Decken – fachgerecht, sauber und termingerecht. Von der Putzreparatur über Malerarbeiten bis zu neuen Bodenbelägen – alles aus einer Hand.',
    
    'sub_services_title' => 'Unsere Brandschaden Renovierungsleistungen',
    'sub_services' => [
        ['icon' => 'fa-solid fa-brush', 'title' => 'Putzreparatur', 'description' => 'Fachgerechte Reparatur von Putzschäden nach Brandschaden. Glätten, Spachteln, Grundieren – perfekte Basis für Anstrich oder Tapete.', 'price' => '30 – 80 €/m²'],
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Malerarbeiten', 'description' => 'Wände und Decken streichen oder tapezieren nach Brandschaden. Große Farbauswahl, schimmelresistente Farben.', 'price' => '15 – 35 €/m²'],
        ['icon' => 'fa-solid fa-border-all', 'title' => 'Neue Bodenbeläge', 'description' => 'Laminat, Vinyl, Parkett oder Teppich – wir verlegen Ihren neuen Boden nach Brandschaden.', 'price' => '25 – 60 €/m²'],
        ['icon' => 'fa-solid fa-door-open', 'title' => 'Trockenbau', 'description' => 'Trockenbauarbeiten nach Brandschaden – neue Wände, Deckenverkleidungen, Vorsatzschalen.', 'price' => '40 – 100 €/m²']
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-brush', 'name' => 'Putzreparatur'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Malerarbeiten'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Bodenbeläge'],
        ['icon' => 'fa-solid fa-door-open', 'name' => 'Trockenbau'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Elektroarbeiten'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'name' => 'Endreinigung']
    ],
    
    'process_steps' => [
        ['title' => 'Schadensanalyse', 'description' => 'Wir analysieren die Schäden nach der Brandreinigung.'],
        ['title' => 'Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot.'],
        ['title' => 'Putzreparatur', 'description' => 'Fachgerechte Reparatur der Putzschäden.'],
        ['title' => 'Malerarbeiten', 'description' => 'Wände und Decken werden gestrichen oder tapeziert.'],
        ['title' => 'Bodenbelag', 'description' => 'Neuer Bodenbelag wird verlegt.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Brandschaden Renovierung in 6 Schritten',
    
    'faqs' => [
        ['question' => 'Wie lange dauert eine Renovierung nach Brandschaden?', 'answer' => '2-5 Tage nach abgeschlossener Brandreinigung. Baubora erstellt realistischen Zeitplan.'],
        ['question' => 'Was kostet eine Renovierung nach Brandschaden?', 'answer' => '1.000-5.000€ je nach Umfang. Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Übernimmt die Versicherung die Renovierungskosten?', 'answer' => 'Ja, bei versicherten Brandschäden. Baubora hilft bei der Abwicklung.'],
        ['question' => 'Kann ich während der Renovierung in der Wohnung bleiben?', 'answer' => 'Bei Teilrenovierung oft möglich. Bei Komplettrenovierung empfehlen wir Auszug.']
    ],
    
    'cta_title' => 'Renovierung nach Brandschaden – Jetzt Angebot einholen',
    'cta_text' => 'Vereinbaren Sie einen Termin für eine unverbindliche Besichtigung. Baubora renoviert schnell und sauber.',
    'cta_button' => 'Kostenloses Angebot anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="brandschaden-renovierung-page">', $html);
echo $html;
?>