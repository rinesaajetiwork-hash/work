<?php
// treppensanierung/treppenrenovierung.php
// Treppenrenovierung München - Optische Aufwertung

$serviceData = [
    'slug' => 'treppenrenovierung',
    'short_name' => 'Treppenrenovierung',
    'service_type' => 'renovierung',
    
    'title' => 'Treppenrenovierung München - Optische Aufwertung | Baubora',
    'description' => '✅ Professionelle Treppenrenovierung in München ✅ Neue Beläge ✅ Frischer Anstrich ✅ Moderne Akzente ✅ Festpreisgarantie.',
    'keywords' => 'Treppenrenovierung München, Treppe renovieren München, neue Stufenbeläge München, Treppenanstrich München, Baubora München',
    
    'og_image' => 'assets/og/treppenrenovierung-og.jpg',
    'hero_image' => 'assets/referenzen/treppenrenovierung-hero.jpg',
    
    'badge_icon' => 'fa-solid fa-brush',
    'badge_text' => 'Treppenrenovierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ihre Treppe in München verdient eine optische Aufwertung. Baubora renoviert Beläge, Oberflächen und Geländer – schnell, sauber & fair.',
    
    'calculator_link' => '/treppenrenovierung-kostenrechner.php',
    'calculator_text' => 'Treppenrenovierung Kostenrechner',
    
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '150+', 'label' => 'Renovierte Treppen'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '2-5 Tage', 'label' => 'Renovierungsdauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'ab 500€', 'label' => 'Flexibel'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie']
    ],
    
    'three_links' => [
        'badge_text' => 'Ihre Treppe – Drei Wege',
        'title' => '<span>Treppenrenovierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrer perfekten Treppe in München. Die Renovierung ist die schnelle, kostengünstige Lösung.',
        'cards' => [
            ['title' => 'Treppensanierung', 'url' => '/treppensanierung/treppensanierung.php', 'icon' => 'fa-solid fa-hammer', 'description' => 'Professionelle Sanierung in München.', 'active' => false, 'delay_class' => 'delay-1'],
            ['title' => 'Treppenrenovierung', 'url' => '/treppensanierung/treppenrenovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Aufwertung in München – schnell & sauber.', 'active' => true, 'delay_class' => 'delay-2'],
            ['title' => 'Treppenmodernisierung', 'url' => '/treppensanierung/treppenmodernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen für Ihre Treppe in München.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    'gallery_title' => 'Treppenrenovierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Treppenrenovierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/treppenrenovierung-1.jpg', 'alt' => 'Treppenrenovierung München - Neue Beläge', 'caption' => 'Treppenrenovierung in München – Neue Stufenbeläge'],
        ['url' => 'assets/referenzen/treppenrenovierung-2.jpg', 'alt' => 'Treppenrenovierung München - Neuer Anstrich', 'caption' => 'Treppenrenovierung in München – Frischer Anstrich'],
        ['url' => 'assets/referenzen/treppenrenovierung-3.jpg', 'alt' => 'Treppenrenovierung München - Geländer', 'caption' => 'Treppenrenovierung in München – Geländer aufgearbeitet']
    ],
    
    'benefits_title' => 'Baubora Vorteile für Ihre Treppenrenovierung in München',
    'benefits_description' => 'Wir machen Ihre Treppe optisch rundum erneuert – schnell & zuverlässig.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-brush', 'title' => 'Schnelle Umsetzung', 'description' => 'Renovierung in nur 2-5 Tagen in München.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Günstiger als Sanierung', 'description' => 'Sparen Sie bis zu 60% bei Baubora.'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Wenig Schmutz', 'description' => 'Minimale Staubentwicklung & saubere Arbeit.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Farbberatung', 'description' => 'Wir finden den perfekten Look für Ihre Treppe.'],
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für Beläge & Geländer.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Für Ihre Sicherheit bei Baubora.']
    ],
    
    'intro_title' => 'Baubora – Ihre Treppenrenovierung in München seit über 15 Jahren',
    'intro_text' => 'Eine Treppenrenovierung mit Baubora ist die ideale Lösung, wenn Ihre Treppe in München technisch in Ordnung ist, aber optisch nicht mehr gefällt. Neue Beläge, frische Farben, moderne Akzente – ohne Kosten einer Komplettsanierung. Über 150 Treppen in München renoviert.',
    
    'sub_services_title' => 'Unsere Treppenrenovierung Leistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-grip', 'title' => 'Stufenbelag erneuern', 'description' => 'Teppich, Laminat, Parkett, Vinyl – wir verlegen Ihren neuen Stufenbelag. Große Auswahl an Designs.', 'price' => '60 – 120 €/Stufe'],
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Treppenanstrich', 'description' => 'Frische Farben für Ihre Treppe in München. Moderne Farbkonzepte, schimmelresistente Qualität.', 'price' => '30 – 60 €/Stufe'],
        ['icon' => 'fa-solid fa-fence', 'title' => 'Geländer aufarbeiten', 'description' => 'Reinigen, schleifen, streichen – Ihr Geländer in neuem Glanz. Oder komplett erneuern.', 'price' => '80 – 200 €/lfm'],
        ['icon' => 'fa-solid fa-lightbulb', 'title' => 'Treppenbeleuchtung', 'description' => 'Moderne Beleuchtung für Ihre Treppe in München – LED-Stufenbeleuchtung für mehr Sicherheit.', 'price' => 'ab 300 €']
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-grip', 'name' => 'Stufenbelag erneuern'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Treppenanstrich'],
        ['icon' => 'fa-solid fa-fence', 'name' => 'Geländer aufarbeiten'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Treppenbeleuchtung'],
        ['icon' => 'fa-solid fa-tree', 'name' => 'Holz aufarbeiten'],
        ['icon' => 'fa-solid fa-volume-up', 'name' => 'Trittschalldämmung']
    ],
    
    'content_sections' => [
        ['title' => 'Baubora Treppenrenovierung – So läuft Ihre Renovierung in München ab', 'text' => 'Ihre Treppenrenovierung mit Baubora in nur 2-5 Tagen. Beratung, Materialauswahl, Renovierung, Übergabe – alles aus einer Hand.'],
        ['title' => 'Treppenrenovierung auf Budget – Große Wirkung in München', 'text' => 'Nicht immer muss alles neu. Baubora berät Sie, welche Maßnahmen den größten Effekt erzielen.', 'items' => ['Neue Beläge: ab 60 €/Stufe', 'Treppenanstrich: ab 30 €/Stufe', 'Geländer aufarbeiten: ab 80 €/lfm', 'Komplettrenovierung: ab 2.000 €']]
    ],
    
    'process_steps' => [
        ['title' => 'Kostenlose Beratung', 'description' => 'Wir besuchen Sie in München, besprechen Wünsche & Budget.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen wir Beläge & Farben.'],
        ['title' => 'Renovierung', 'description' => 'Wir erneuern Beläge, Anstrich & Geländer.'],
        ['title' => 'Übergabe & Abnahme', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Treppenrenovierung mit Baubora in 4 Schritten',
    
    'faqs' => [
        ['question' => 'Wie lange dauert eine Treppenrenovierung in München?', 'answer' => 'Bei Baubora 2-5 Tage. Bei Teilrenovierung 1-2 Tage.'],
        ['question' => 'Was kostet eine Treppenrenovierung in München?', 'answer' => '500-5.000€. Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Kann ich meine Treppe während der Renovierung nutzen?', 'answer' => 'Bei Teilrenovierung oft möglich. Bei Komplettrenovierung ist die Treppe für einige Tage gesperrt.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Treppenrenovierung in München',
    
    'cta_title' => 'Ihre Treppenrenovierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Frische Optik für Ihre Treppe.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="treppenrenovierung-page">', $html);
echo $html;
?>