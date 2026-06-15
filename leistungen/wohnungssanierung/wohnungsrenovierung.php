<?php
// wohnungssanierung/wohnungsrenovierung.php
// Wohnungsrenovierung München - Optische Aufwertung

$serviceData = [
    'slug' => 'wohnungsrenovierung',
    'short_name' => 'Wohnungsrenovierung',
    'service_type' => 'renovierung',
    
    'title' => 'Wohnungsrenovierung München - Optische Auffrischung | Baubora',
    'description' => '✅ Professionelle Wohnungsrenovierung in München ✅ Wände streichen ✅ Neue Bodenbeläge ✅ Moderne Akzente ✅ Festpreisgarantie.',
    'keywords' => 'Wohnungsrenovierung München, Wohnung renovieren München, Wände streichen München, neue Bodenbeläge München, Baubora München',
    
    'og_image' => 'assets/og/wohnungsrenovierung-og.jpg',
    'hero_image' => 'assets/referenzen/wohnungsrenovierung-hero.jpg',
    
    'badge_icon' => 'fa-solid fa-brush',
    'badge_text' => 'Wohnungsrenovierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ihre Wohnung in München verdient eine optische Auffrischung. Baubora renoviert Wände, Böden und Decken – schnell, sauber & fair. Über 500 zufriedene Kunden vertrauen uns.',
    
    'calculator_link' => '/wohnungsrenovierung-kostenrechner.php',
    'calculator_text' => 'Wohnungsrenovierung Kostenrechner',
    
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '500+', 'label' => 'Renovierte Wohnungen'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '1-3 Wochen', 'label' => 'Renovierungsdauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'ab 5.000€', 'label' => 'Flexibel'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie']
    ],
    
    'three_links' => [
        'badge_text' => 'Ihre Wohnung – Drei Wege',
        'title' => '<span>Wohnungsrenovierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrer perfekten Wohnung in München. Die Renovierung ist die schnelle, kostengünstige Lösung.',
        'cards' => [
            ['title' => 'Wohnungssanierung', 'url' => '/wohnungssanierung/wohnungssanierung.php', 'icon' => 'fa-solid fa-hammer', 'description' => 'Professionelle Sanierung in München.', 'active' => false, 'delay_class' => 'delay-1'],
            ['title' => 'Wohnungsrenovierung', 'url' => '/wohnungssanierung/wohnungsrenovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Aufwertung in München – schnell & sauber.', 'active' => true, 'delay_class' => 'delay-2'],
            ['title' => 'Wohnungsmodernisierung', 'url' => '/wohnungssanierung/wohnungsmodernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen für Ihre Wohnung in München.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    'gallery_title' => 'Wohnungsrenovierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Wohnungsrenovierungen von Baubora in München. Frische Optik für Ihre Wohnung.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/wohnungsrenovierung-1.jpg', 'alt' => 'Wohnungsrenovierung München Schwabing - Neue Farben', 'caption' => 'Wohnungsrenovierung in Schwabing – Frische Farben'],
        ['url' => 'assets/referenzen/wohnungsrenovierung-2.jpg', 'alt' => 'Wohnungsrenovierung München Sendling - Neue Böden', 'caption' => 'Wohnungsrenovierung in Sendling – Neue Bodenbeläge'],
        ['url' => 'assets/referenzen/wohnungsrenovierung-3.jpg', 'alt' => 'Wohnungsrenovierung München Giesing - Komplett', 'caption' => 'Wohnungsrenovierung in Giesing – Komplett erneuert']
    ],
    
    'benefits_title' => 'Baubora Vorteile für Ihre Wohnungsrenovierung in München',
    'benefits_description' => 'Wir machen Ihre Wohnung optisch rundum erneuert – schnell & zuverlässig.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-brush', 'title' => 'Schnelle Umsetzung', 'description' => 'Renovierung in nur 1-3 Wochen in München.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Günstiger als Sanierung', 'description' => 'Sparen Sie bis zu 60% bei Baubora.'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Wenig Schmutz', 'description' => 'Minimale Staubentwicklung & saubere Arbeit.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Farbberatung', 'description' => 'Wir finden den perfekten Look für Ihre Wohnung.'],
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für alle Gewerke.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Für Ihre Sicherheit bei Baubora.']
    ],
    
    'intro_title' => 'Baubora – Ihre Wohnungsrenovierung in München seit über 15 Jahren',
    'intro_text' => 'Eine Wohnungsrenovierung mit Baubora ist die ideale Lösung, wenn Ihre Wohnung in München technisch in Ordnung ist, aber optisch nicht mehr gefällt. Neue Farben, moderne Bodenbeläge, frische Akzente – ohne Kosten einer Komplettsanierung. Über 500 Wohnungen in München renoviert. Von Beratung bis Übergabe – kompetent & zuverlässig.',
    
    'sub_services_title' => 'Unsere Wohnungsrenovierung Leistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Wände & Decken streichen', 'description' => 'Frische Farben für Ihre Wohnung in München. Moderne Farbkonzepte, schimmelresistente Qualität.', 'price' => 'ab 1.500 €'],
        ['icon' => 'fa-solid fa-border-all', 'title' => 'Neue Bodenbeläge', 'description' => 'Laminat, Vinyl, Parkett oder Teppich – wir verlegen Ihren neuen Boden in München.', 'price' => 'ab 2.000 €'],
        ['icon' => 'fa-solid fa-faucet', 'title' => 'Armaturen tauschen', 'description' => 'Moderne Armaturen für Ihre Wohnung in München – Wasser sparende Technik.', 'price' => 'ab 500 €'],
        ['icon' => 'fa-solid fa-lightbulb', 'title' => 'Neue Beleuchtung', 'description' => 'Moderne Beleuchtung für Ihre Wohnung in München – LED-Spots, Deckenleuchten.', 'price' => 'ab 400 €']
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Wände streichen'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Bodenbeläge'],
        ['icon' => 'fa-solid fa-faucet', 'name' => 'Armaturen'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Beleuchtung'],
        ['icon' => 'fa-solid fa-door-open', 'name' => 'Türen'],
        ['icon' => 'fa-solid fa-couch', 'name' => 'Möbel aufbauen']
    ],
    
    'content_sections' => [
        ['title' => 'Baubora Wohnungsrenovierung – So läuft Ihre Renovierung in München ab', 'text' => 'Ihre Wohnungsrenovierung mit Baubora in nur 1-3 Wochen. Beratung, Materialauswahl, Renovierung, Übergabe – alles aus einer Hand.'],
        ['title' => 'Wohnungsrenovierung auf Budget – Große Wirkung in München', 'text' => 'Nicht immer muss alles neu. Baubora berät Sie, welche Maßnahmen den größten Effekt erzielen.', 'items' => ['Neue Farben: ab 1.500€', 'Neue Böden: ab 2.000€', 'Neue Armaturen: ab 500€', 'Komplettrenovierung: ab 5.000€']]
    ],
    
    'process_steps' => [
        ['title' => 'Kostenlose Beratung', 'description' => 'Wir besuchen Sie in München, besprechen Wünsche & Budget.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen wir Farben & Materialien.'],
        ['title' => 'Renovierung', 'description' => 'Wir erneuern Farben, Böden & Armaturen.'],
        ['title' => 'Übergabe & Abnahme', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Wohnungsrenovierung mit Baubora in 4 Schritten',
    
    'faqs' => [
        ['question' => 'Wie lange dauert eine Wohnungsrenovierung in München?', 'answer' => 'Bei Baubora 1-3 Wochen. Bei Teilrenovierung nur wenige Tage.'],
        ['question' => 'Was kostet eine Wohnungsrenovierung in München?', 'answer' => '1.500-15.000€. Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Muss ich während der Renovierung ausziehen?', 'answer' => 'Nein, Baubora renoviert Ihre Wohnung, ohne dass Sie ausziehen müssen.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Wohnungsrenovierung in München',
    
    'cta_title' => 'Ihre Wohnungsrenovierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Über 500 Kunden vertrauen uns.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="wohnungsrenovierung-page">', $html);
echo $html;
?>