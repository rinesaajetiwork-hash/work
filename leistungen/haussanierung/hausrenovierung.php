<?php
// haussanierung/hausrenovierung.php
// Hausrenovierung München - Optische Aufwertung

$serviceData = [
    'slug' => 'hausrenovierung',
    'short_name' => 'Hausrenovierung',
    'service_type' => 'renovierung',
    
    'title' => 'Hausrenovierung München - Optische Auffrischung | Baubora',
    'description' => '✅ Professionelle Hausrenovierung in München ✅ Wände streichen ✅ Neue Bodenbeläge ✅ Moderne Akzente ✅ Festpreisgarantie.',
    'keywords' => 'Hausrenovierung München, Haus renovieren München, Wände streichen München, neue Bodenbeläge München, Baubora München',
    
    'og_image' => 'assets/og/hausrenovierung-og.jpg',
    'hero_image' => 'assets/referenzen/hausrenovierung-hero.jpg',
    
    'badge_icon' => 'fa-solid fa-brush',
    'badge_text' => 'Hausrenovierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ihr Haus in München verdient eine optische Auffrischung. Baubora renoviert Wände, Böden und Decken – schnell, sauber & fair. Über 300 zufriedene Kunden vertrauen uns.',
    
    'calculator_link' => '/hausrenovierung-kostenrechner.php',
    'calculator_text' => 'Hausrenovierung Kostenrechner',
    
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '300+', 'label' => 'Renovierte Häuser'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '2-5 Wochen', 'label' => 'Renovierungsdauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'ab 10.000€', 'label' => 'Flexibel'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie']
    ],
    
    'three_links' => [
        'badge_text' => 'Ihr Haus – Drei Wege',
        'title' => '<span>Hausrenovierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrem perfekten Haus in München. Die Renovierung ist die schnelle, kostengünstige Lösung.',
        'cards' => [
            ['title' => 'Haussanierung', 'url' => '/haussanierung/haussanierung.php', 'icon' => 'fa-solid fa-hammer', 'description' => 'Professionelle Sanierung in München.', 'active' => false, 'delay_class' => 'delay-1'],
            ['title' => 'Hausrenovierung', 'url' => '/haussanierung/hausrenovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Aufwertung in München – schnell & sauber.', 'active' => true, 'delay_class' => 'delay-2'],
            ['title' => 'Hausmodernisierung', 'url' => '/haussanierung/hausmodernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen für Ihr Haus in München.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    'gallery_title' => 'Hausrenovierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Hausrenovierungen von Baubora in München. Frische Optik für Ihr Haus.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/hausrenovierung-1.jpg', 'alt' => 'Hausrenovierung München Schwabing - Neue Farben', 'caption' => 'Hausrenovierung in Schwabing – Frische Farben'],
        ['url' => 'assets/referenzen/hausrenovierung-2.jpg', 'alt' => 'Hausrenovierung München Sendling - Neue Böden', 'caption' => 'Hausrenovierung in Sendling – Neue Bodenbeläge'],
        ['url' => 'assets/referenzen/hausrenovierung-3.jpg', 'alt' => 'Hausrenovierung München Bogenhausen - Komplett', 'caption' => 'Hausrenovierung in Bogenhausen – Komplett erneuert']
    ],
    
    'benefits_title' => 'Baubora Vorteile für Ihre Hausrenovierung in München',
    'benefits_description' => 'Wir machen Ihr Haus optisch rundum erneuert – schnell & zuverlässig.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-brush', 'title' => 'Schnelle Umsetzung', 'description' => 'Renovierung in nur 2-5 Wochen in München.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Günstiger als Sanierung', 'description' => 'Sparen Sie bis zu 60% bei Baubora.'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Wenig Schmutz', 'description' => 'Minimale Staubentwicklung & saubere Arbeit.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Farbberatung', 'description' => 'Wir finden den perfekten Look für Ihr Haus.'],
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für alle Gewerke.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Für Ihre Sicherheit bei Baubora.']
    ],
    
    'intro_title' => 'Baubora – Ihre Hausrenovierung in München seit über 15 Jahren',
    'intro_text' => 'Eine Hausrenovierung mit Baubora ist die ideale Lösung, wenn Ihr Haus in München technisch in Ordnung ist, aber optisch nicht mehr gefällt. Neue Farben, moderne Bodenbeläge, frische Akzente – ohne Kosten einer Komplettsanierung. Über 300 Häuser in München renoviert. Von Beratung bis Übergabe – kompetent & zuverlässig.',
    
    'sub_services_title' => 'Unsere Hausrenovierung Leistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Wände & Decken streichen', 'description' => 'Frische Farben für Ihr Haus in München. Moderne Farbkonzepte, schimmelresistente Qualität.', 'price' => 'ab 3.000 €'],
        ['icon' => 'fa-solid fa-border-all', 'title' => 'Neue Bodenbeläge', 'description' => 'Laminat, Vinyl, Parkett oder Teppich – wir verlegen Ihren neuen Boden in München.', 'price' => 'ab 4.000 €'],
        ['icon' => 'fa-solid fa-door-open', 'title' => 'Türen erneuern', 'description' => 'Moderne Innentüren für Ihr Haus in München – zeitgemäßes Design, bessere Raumwirkung.', 'price' => 'ab 1.500 €'],
        ['icon' => 'fa-solid fa-lightbulb', 'title' => 'Neue Beleuchtung', 'description' => 'Moderne Beleuchtung für Ihr Haus in München – LED-Spots, Deckenleuchten.', 'price' => 'ab 1.000 €']
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Wände streichen'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Bodenbeläge'],
        ['icon' => 'fa-solid fa-door-open', 'name' => 'Türen erneuern'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Beleuchtung'],
        ['icon' => 'fa-solid fa-couch', 'name' => 'Möbel aufbauen'],
        ['icon' => 'fa-solid fa-window-maximize', 'name' => 'Fenster aufarbeiten']
    ],
    
    'content_sections' => [
        ['title' => 'Baubora Hausrenovierung – So läuft Ihre Renovierung in München ab', 'text' => 'Ihre Hausrenovierung mit Baubora in nur 2-5 Wochen. Beratung, Materialauswahl, Renovierung, Übergabe – alles aus einer Hand.'],
        ['title' => 'Hausrenovierung auf Budget – Große Wirkung in München', 'text' => 'Nicht immer muss alles neu. Baubora berät Sie, welche Maßnahmen den größten Effekt erzielen.', 'items' => ['Neue Farben: ab 3.000€', 'Neue Böden: ab 4.000€', 'Neue Türen: ab 1.500€', 'Komplettrenovierung: ab 10.000€']]
    ],
    
    'process_steps' => [
        ['title' => 'Kostenlose Beratung', 'description' => 'Wir besuchen Sie in München, besprechen Wünsche & Budget.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen wir Farben & Materialien.'],
        ['title' => 'Renovierung', 'description' => 'Wir erneuern Farben, Böden & Türen.'],
        ['title' => 'Übergabe & Abnahme', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Hausrenovierung mit Baubora in 4 Schritten',
    
    'faqs' => [
        ['question' => 'Wie lange dauert eine Hausrenovierung in München?', 'answer' => 'Bei Baubora 2-5 Wochen. Bei Teilrenovierung 1-2 Wochen.'],
        ['question' => 'Was kostet eine Hausrenovierung in München?', 'answer' => '3.000-20.000€. Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Muss ich während der Renovierung ausziehen?', 'answer' => 'Nein, Baubora renoviert Ihr Haus, ohne dass Sie ausziehen müssen.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Hausrenovierung in München',
    
    'cta_title' => 'Ihre Hausrenovierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Über 300 Kunden vertrauen uns.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="hausrenovierung-page">', $html);
echo $html;
?>