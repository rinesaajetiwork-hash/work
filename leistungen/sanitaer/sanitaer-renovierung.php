<?php
// sanitaer/sanitaer-renovierung.php
// Sanitär Renovierung München - Optische Auffrischung

$serviceData = [
    'slug' => 'sanitaer-renovierung',
    'short_name' => 'Sanitär Renovierung',
    'service_type' => 'renovierung',
    
    'title' => 'Sanitär Renovierung München - Optische Auffrischung | Baubora',
    'description' => '✅ Sanitär Renovierung in München ✅ Austausch von Armaturen ✅ WC ✅ Waschbecken ✅ Modernes Design ✅ Kostengünstige Lösung.',
    'keywords' => 'Sanitär Renovierung München, Bad renovieren München, Armaturen tauschen, WC austauschen, Waschbecken erneuern, Baubora München',
    
    'og_image' => 'assets/og/sanitaer-renovierung-og.jpg',
    'hero_image' => 'assets/referenzen/sanitaer-renovierung-hero.jpg',
    
    'badge_icon' => 'fa-solid fa-brush',
    'badge_text' => 'Sanitär Renovierung | Frische Optik',
    'hero_description' => 'Ihr Bad in München verdient eine optische Auffrischung. Baubora renoviert mit neuen Armaturen, modernem WC und stylischem Waschbecken – schnell & kostengünstig.',
    
    'calculator_link' => '/sanitaer-renovierung-kostenrechner.php',
    'calculator_text' => 'Renovierung Kostenrechner',
    
    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung'],
        ['icon' => 'fa-regular fa-smile', 'value' => '500+', 'label' => 'Renovierte Bäder'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '1-3 Tage', 'label' => 'Renovierungsdauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie']
    ],
    
    'three_links' => [
        'badge_text' => 'Ihre Sanitärinstallation – Drei Wege',
        'title' => '<span>Sanitär Renovierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrer perfekten Sanitärinstallation. Die Renovierung ist die schnelle, kostengünstige Lösung.',
        'cards' => [
            ['title' => 'Sanitär Sanierung', 'url' => '/sanitaer/sanitaer-sanierung.php', 'icon' => 'fa-solid fa-water', 'description' => 'Professionelle Sanitär Sanierung – Rohrverlegung, Abdichtung.', 'active' => false, 'delay_class' => 'delay-1'],
            ['title' => 'Sanitär Renovierung', 'url' => '/sanitaer/sanitaer-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Auffrischung – Austausch von Armaturen, WC, Waschbecken.', 'active' => true, 'delay_class' => 'delay-2'],
            ['title' => 'Sanitär Modernisierung', 'url' => '/sanitaer/sanitaer-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen – smarte Armaturen, wassersparende Technik.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    'gallery_title' => 'Sanitär Renovierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Sanitär Renovierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/sanitaer-renovierung-1.jpg', 'alt' => 'Bad Renovierung München', 'caption' => 'Bad Renovierung in München – Neue Armaturen, modernes WC'],
        ['url' => 'assets/referenzen/sanitaer-renovierung-2.jpg', 'alt' => 'Armaturen tauschen München', 'caption' => 'Armaturen tauschen in München – Wassersparende Technik'],
        ['url' => 'assets/referenzen/sanitaer-renovierung-3.jpg', 'alt' => 'WC austauschen München', 'caption' => 'WC austauschen in München – Moderne Optik']
    ],
    
    'benefits_title' => 'Baubora Vorteile für Ihre Sanitär Renovierung',
    'benefits_description' => 'Frisches Design für Ihr Bad – schnell, sauber und kostengünstig.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-brush', 'title' => 'Schnelle Umsetzung', 'description' => 'Renovierung in nur 1-3 Tagen.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Günstiger als Sanierung', 'description' => 'Sparen Sie bis zu 70% bei Baubora.'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Wenig Schmutz', 'description' => 'Minimale Staubentwicklung & saubere Arbeit.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Große Auswahl', 'description' => 'Viele Designs, Farben und Materialien.'],
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für Armaturen, WC, Waschbecken.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Für Ihre Sicherheit bei Baubora.']
    ],
    
    'intro_title' => 'Baubora – Ihre Sanitär Renovierung in München',
    'intro_text' => 'Eine Sanitär Renovierung mit Baubora ist die ideale Lösung, wenn Ihre Sanitärobjekte in München technisch in Ordnung sind, aber optisch nicht mehr gefallen. Neue Armaturen, modernes WC, stylisches Waschbecken – ohne Kosten einer Komplettsanierung. Über 500 Bäder in München renoviert.',
    
    'sub_services_title' => 'Unsere Sanitär Renovierungsleistungen',
    'sub_services' => [
        ['icon' => 'fa-solid fa-faucet', 'title' => 'Armaturen tauschen', 'description' => 'Neue Armaturen für Waschbecken, Dusche oder Badewanne. Bis zu 50% Wasserersparnis, moderne Designs, dichte Montage.', 'price' => '50 – 150 €/Stück'],
        ['icon' => 'fa-solid fa-toilet', 'title' => 'WC austauschen', 'description' => 'Modernes WC für Ihr Bad – Stand-WC, Vorwand-WC, Wand-WC. Sparsam im Wasserverbrauch (3/6 Liter), moderne Optik.', 'price' => '150 – 500 €'],
        ['icon' => 'fa-solid fa-sink', 'title' => 'Waschbecken erneuern', 'description' => 'Neues Waschbecken in Ihrer Wunschoptik – Aufsatzwaschbecken, Unterbauwaschbecken, halbhoch oder tief. Inkl. Armatur.', 'price' => '100 – 300 €'],
        ['icon' => 'fa-solid fa-water', 'title' => 'Duschkopf tauschen', 'description' => 'Neuer Duschkopf mit Sparfunktion. Regenbrause, Handbrause, Duschsystem – mehr Komfort, weniger Wasserverbrauch.', 'price' => '50 – 200 €']
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-faucet', 'name' => 'Armaturen tauschen'],
        ['icon' => 'fa-solid fa-toilet', 'name' => 'WC austauschen'],
        ['icon' => 'fa-solid fa-sink', 'name' => 'Waschbecken erneuern'],
        ['icon' => 'fa-solid fa-shower', 'name' => 'Duschkopf tauschen'],
        ['icon' => 'fa-solid fa-bath', 'name' => 'Armaturen'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'name' => 'Endreinigung']
    ],
    
    'process_steps' => [
        ['title' => 'Beratung', 'description' => 'Wir beraten Sie zu neuen Sanitärobjekten.'],
        ['title' => 'Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot.'],
        ['title' => 'Demontage', 'description' => 'Fachgerechter Ausbau der alten Sanitärobjekte.'],
        ['title' => 'Montage', 'description' => 'Professionelle Montage der neuen Armaturen, WC, Waschbecken.'],
        ['title' => 'Prüfung', 'description' => 'Dichtheitsprüfung aller Anschlüsse.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Sanitär Renovierung in 6 Schritten',
    
    'faqs' => [
        ['question' => 'Wie lange dauert eine Sanitär Renovierung?', 'answer' => '1-3 Tage, abhängig vom Umfang.'],
        ['question' => 'Was kostet eine Sanitär Renovierung?', 'answer' => '200-1.000€ je nach Umfang. Baubora erstellt individuelles Angebot.'],
        ['question' => 'Welche Armaturen sind modern?', 'answer' => 'Mattschwarz, Edelstahl, Chrom, Messing-Optik. Baubora berät Sie.'],
        ['question' => 'Kann ich mein Bad selbst renovieren?', 'answer' => 'Kleinere Arbeiten sind möglich. Bei Armaturen- oder WC-Montage empfehlen wir einen Fachmann.']
    ],
    
    'cta_title' => 'Frisches Design für Ihr Bad – Jetzt Angebot einholen',
    'cta_text' => 'Vereinbaren Sie einen Termin für eine unverbindliche Beratung. Baubora renoviert schnell und sauber.',
    'cta_button' => 'Kostenloses Angebot anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="sanitaer-renovierung-page">', $html);
echo $html;
?>