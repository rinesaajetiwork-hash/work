<?php
// malerarbeiten/malerarbeiten-renovierung.php
// Malerarbeiten Renovierung München - Optische Auffrischung

$serviceData = [
    'slug' => 'malerarbeiten-renovierung',
    'short_name' => 'Malerarbeiten Renovierung',
    'service_type' => 'renovierung',
    
    'title' => 'Malerarbeiten Renovierung München - Optische Auffrischung | Baubora',
    'description' => '✅ Malerarbeiten Renovierung in München ✅ Wände streichen ✅ Neue Tapeten ✅ Frische Farben ✅ Moderne Akzente ✅ Festpreisgarantie.',
    'keywords' => 'Malerarbeiten Renovierung München, Renovierung Maler, Wände streichen München, neue Tapeten München, Baubora München',
    
    'og_image' => 'assets/og/malerarbeiten-renovierung-og.jpg',
    'hero_image' => 'assets/referenzen/malerarbeiten-renovierung-hero.jpg',
    
    'badge_icon' => 'fa-solid fa-brush',
    'badge_text' => 'Malerarbeiten Renovierung | Frische Farben',
    'hero_description' => 'Ihre Wände in München verdienen eine optische Auffrischung. Baubora renoviert mit neuen Farben, modernen Tapeten und frischen Akzenten – schnell, sauber & fair.',
    
    'calculator_link' => '/malerarbeiten-renovierung-kostenrechner.php',
    'calculator_text' => 'Renovierung Kostenrechner',
    
    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung'],
        ['icon' => 'fa-regular fa-smile', 'value' => '500+', 'label' => 'Renovierte Projekte'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '1-3 Tage', 'label' => 'Renovierungsdauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie']
    ],
    
    'three_links' => [
        'badge_text' => 'Ihre Malerarbeiten – Drei Wege',
        'title' => '<span>Malerarbeiten Renovierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu perfekten Oberflächen. Die Renovierung ist die schnelle, kostengünstige Lösung für mehr Wohlfühlatmosphäre.',
        'cards' => [
            ['title' => 'Malerarbeiten Sanierung', 'url' => '/malerarbeiten/malerarbeiten-sanierung.php', 'icon' => 'fa-solid fa-paint-roller', 'description' => 'Professionelle Malerarbeiten – Untergrundvorbereitung, Spachtelung.', 'active' => false, 'delay_class' => 'delay-1'],
            ['title' => 'Malerarbeiten Renovierung', 'url' => '/malerarbeiten/malerarbeiten-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Auffrischung – neue Farben, frische Tapeten, moderne Akzente.', 'active' => true, 'delay_class' => 'delay-2'],
            ['title' => 'Malerarbeiten Modernisierung', 'url' => '/malerarbeiten/malerarbeiten-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen – Effektfarben, Strukturputze, smarte Farbkonzepte.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    'gallery_title' => 'Malerarbeiten Renovierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Malerarbeiten Renovierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/malerarbeiten-renovierung-1.jpg', 'alt' => 'Wandanstrich Renovierung München', 'caption' => 'Wandanstrich Renovierung in München – Frische Farben'],
        ['url' => 'assets/referenzen/malerarbeiten-renovierung-2.jpg', 'alt' => 'Tapetenwechsel München', 'caption' => 'Tapetenwechsel in München – Moderne Optik'],
        ['url' => 'assets/referenzen/malerarbeiten-renovierung-3.jpg', 'alt' => 'Akzentwand München', 'caption' => 'Akzentwand in München – Farbige Highlights']
    ],
    
    'benefits_title' => 'Baubora Vorteile für Ihre Malerarbeiten Renovierung',
    'benefits_description' => 'Frische Farben für Ihre Wände – schnell, sauber und zuverlässig.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-brush', 'title' => 'Schnelle Umsetzung', 'description' => 'Renovierung in nur 1-3 Tagen.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Günstiger als Sanierung', 'description' => 'Sparen Sie bis zu 60% bei Baubora.'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Wenig Schmutz', 'description' => 'Minimale Staubentwicklung & saubere Arbeit.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Farbberatung', 'description' => 'Wir finden den perfekten Look für Ihre Räume.'],
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für Maler- und Tapezierarbeiten.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Für Ihre Sicherheit bei Baubora.']
    ],
    
    'intro_title' => 'Baubora – Ihre Malerarbeiten Renovierung in München',
    'intro_text' => 'Eine Malerarbeiten Renovierung mit Baubora ist die ideale Lösung, wenn Ihre Wände in München technisch in Ordnung sind, aber optisch nicht mehr gefallen. Neue Farben, moderne Tapeten, frische Akzente – ohne Kosten einer Komplettsanierung. Über 500 Räume in München renoviert.',
    
    'sub_services_title' => 'Unsere Malerarbeiten Renovierungsleistungen',
    'sub_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Wände streichen', 'description' => 'Frische Farben für Ihre Wände in München. Moderne Farbkonzepte, schimmelresistente Qualität.', 'price' => '15 – 30 €/m²'],
        ['icon' => 'fa-solid fa-border-all', 'title' => 'Tapetenwechsel', 'description' => 'Neue Tapeten für Ihre Räume – Raufaser, Vliestapete, Strukturtapete oder Fototapete.', 'price' => '20 – 45 €/m²'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Akzentwände', 'description' => 'Setzen Sie Highlights mit einer farbigen Akzentwand. Moderne Farben, perfekte Ausführung.', 'price' => 'ab 200 €'],
        ['icon' => 'fa-solid fa-lightbulb', 'title' => 'Decken streichen', 'description' => 'Frische Deckenanstriche für mehr Helligkeit und Weite in Ihren Räumen.', 'price' => '20 – 35 €/m²']
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Wände streichen'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Tapetenwechsel'],
        ['icon' => 'fa-solid fa-palette', 'name' => 'Akzentwände'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Decken streichen'],
        ['icon' => 'fa-solid fa-door-open', 'name' => 'Türen lackieren'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'name' => 'Endreinigung']
    ],
    
    'process_steps' => [
        ['title' => 'Beratung & Farbauswahl', 'description' => 'Wir beraten Sie zu Farben und Materialien.'],
        ['title' => 'Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot.'],
        ['title' => 'Abkleben & Schutz', 'description' => 'Wir schützen Ihre Möbel und Böden.'],
        ['title' => 'Renovierung', 'description' => 'Fachgerechtes Streichen oder Tapezieren.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Malerarbeiten Renovierung in 5 Schritten',
    
    'faqs' => [
        ['question' => 'Wie lange dauert eine Malerarbeiten Renovierung?', 'answer' => '1-3 Tage, abhängig von der Raumgröße.'],
        ['question' => 'Was kostet eine Malerarbeiten Renovierung?', 'answer' => '500-3.000€ je nach Umfang. Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Welche Farben sind modern?', 'answer' => 'Natürliche Erdtöne, sanfte Pastelltöne, elegante Grautöne oder kräftige Akzentfarben. Baubora berät Sie.'],
        ['question' => 'Kann ich während der Renovierung in der Wohnung bleiben?', 'answer' => 'Ja, bei Malerarbeiten ist das in der Regel problemlos möglich.']
    ],
    
    'cta_title' => 'Frische Farben für Ihre Wände – Jetzt Angebot einholen',
    'cta_text' => 'Vereinbaren Sie einen Termin für eine unverbindliche Farbberatung. Baubora renoviert schnell und sauber.',
    'cta_button' => 'Kostenloses Angebot anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="malerarbeiten-renovierung-page">', $html);
echo $html;
?>