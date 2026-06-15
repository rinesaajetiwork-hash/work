<?php
// sanitaer/sanitaer-sanierung.php
// Sanitär Sanierung München - Professionelle Sanitärinstallation

$serviceData = [
    'slug' => 'sanitaer-sanierung',
    'short_name' => 'Sanitär Sanierung',
    'service_type' => 'sanierung',
    
    // SEO
    'title' => 'Sanitär Sanierung München - Professionelle Sanitärinstallation | Baubora',
    'description' => '✅ Professionelle Sanitär Sanierung in München ✅ Badinstallation ✅ WC Montage ✅ Armaturen ✅ Rohrleitungen ✅ 900+ zufriedene Kunden ✅ Festpreisgarantie.',
    'keywords' => 'Sanitär Sanierung München, Sanitär München, Badinstallation München, WC Montage München, Armaturen montieren München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/sanitaer-og.jpg',
    'hero_image' => 'assets/referenzen/sanitaer-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-water',
    'badge_text' => 'Sanitär Sanierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Von der Montage neuer Armaturen bis zur kompletten Badinstallation – wir übernehmen alle Sanitärarbeiten fachgerecht, sauber und zum Festpreis. Über 900 zufriedene Kunden in München vertrauen uns.',
    
    // Calculator
    'calculator_link' => '/sanitaer-kostenrechner.php',
    'calculator_text' => 'Sanitär Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '900+', 'label' => 'Zufriedene Kunden'],
        ['icon' => 'fa-solid fa-bath', 'value' => '500+', 'label' => 'Installierte Bäder'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihre Sanitärinstallation – Drei Wege',
        'title' => '<span>Sanitär Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrer perfekten Sanitärinstallation in München. Ob Sanierung, Renovierung oder Modernisierung – wir finden die optimale Lösung.',
        'cards' => [
            ['title' => 'Sanitär Sanierung', 'url' => '/sanitaer/sanitaer-sanierung.php', 'icon' => 'fa-solid fa-water', 'description' => 'Professionelle Sanitär Sanierung – Rohrverlegung, Abdichtung, Montage von Sanitärobjekten. Für eine sichere, dichte und langlebige Installation.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Sanitär Renovierung', 'url' => '/sanitaer/sanitaer-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Auffrischung – Austausch von Armaturen, WC, Waschbecken, modernes Design.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Sanitär Modernisierung', 'url' => '/sanitaer/sanitaer-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen – smarte Armaturen, wassersparende Technik, Fußbodenheizung, Vorwandinstallationen.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Sanitär Sanierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Sanitär Sanierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/sanitaer-1.jpg', 'alt' => 'Badinstallation München', 'caption' => 'Badinstallation in München – Komplett aus einer Hand'],
        ['url' => 'assets/referenzen/sanitaer-2.jpg', 'alt' => 'WC Montage München', 'caption' => 'WC Montage in München – Fachgerecht installiert'],
        ['url' => 'assets/referenzen/sanitaer-3.jpg', 'alt' => 'Armaturen Montage München', 'caption' => 'Armaturen Montage in München – Moderne, wassersparende Technik']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile bei der Sanitär Sanierung in München',
    'benefits_description' => 'Wir sorgen dafür, dass Ihr Bad funktioniert – zuverlässig, sicher und schön.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Saubere Montage', 'description' => 'Wir arbeiten sauber und hinterlassen eine aufgeräumte Baustelle.'],
        ['icon' => 'fa-solid fa-shield-alt', 'title' => 'Dichtheitsprüfung', 'description' => 'Wir prüfen alle Anschlüsse auf Dichtheit – 100% Sicherheit vor Wasserschäden.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Zukunftsorientiert', 'description' => 'Wir beraten zu modernen, wassersparenden Lösungen.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Festpreisgarantie', 'description' => 'Transparente Kosten ohne böse Überraschungen – was wir versprechen, halten wir.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Wassersparend', 'description' => 'Moderne Armaturen reduzieren den Wasserverbrauch um bis zu 50%.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanitärinstallationen – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Sanitär Sanierung in München seit über 15 Jahren',
    'intro_text' => 'Eine fachgerechte Sanitär Sanierung ist die Grundlage für ein komfortables, sicheres und langlebiges Bad. Fehler bei der Rohrverlegung, undichte Anschlüsse oder falsch dimensionierte Leitungen können zu teuren Folgeschäden führen. Unsere Sanitärinstallateure in München bringen die notwendige Erfahrung und Qualifikation mit, um Ihr Bad professionell auszustatten – von der Wasser- und Abwasserinstallation bis zur Montage von Badewanne, Dusche und WC. Über 900 zufriedene Kunden vertrauen auf Baubora.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Sanitär Sanierungsleistungen in München im Detail',
    'sub_services' => [
        ['icon' => 'fa-solid fa-bath', 'title' => 'Badinstallation', 'description' => 'Komplette Badinstallation in München – Montage von Badewanne, Dusche, Waschbecken, WC, Armaturen. Rohrverlegung, Dichtheitsprüfung – alles aus einer Hand.', 'price' => 'nach Aufwand'],
        ['icon' => 'fa-solid fa-toilet', 'title' => 'WC Montage', 'description' => 'WC Montage in München – Stand-WC, Vorwandinstallation, Wand-WC, barrierefreies WC. Dichte und sichere Montage, optimale Positionierung.', 'price' => '150 – 500 €'],
        ['icon' => 'fa-solid fa-shower', 'title' => 'Duschinstallation', 'description' => 'Duschinstallation in München – bodengleiche Dusche, Duschwanne, Duschkabine, Duschsysteme mit Thermostat. Fachgerechte Abdichtung.', 'price' => '200 – 800 €'],
        ['icon' => 'fa-solid fa-faucet', 'title' => 'Armaturen montieren', 'description' => 'Armaturen montieren in München – Einhebelmischer, Thermostatarmatur, berührungslose Armaturen. Bis zu 50% Wasserersparnis.', 'price' => '50 – 150 €']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-bath', 'name' => 'Badinstallation'],
        ['icon' => 'fa-solid fa-toilet', 'name' => 'WC Montage'],
        ['icon' => 'fa-solid fa-shower', 'name' => 'Duschinstallation'],
        ['icon' => 'fa-solid fa-faucet', 'name' => 'Armaturen montieren'],
        ['icon' => 'fa-solid fa-sink', 'name' => 'Waschbecken montieren'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Rohrleitungen'],
        ['icon' => 'fa-solid fa-truck', 'name' => 'Spülmaschine anschließen'],
        ['icon' => 'fa-solid fa-tint', 'name' => 'Warmwassergeräte']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Sanitär Sanierung in München – Neubau, Renovierung und Modernisierung', 'text' => 'Ob Neubau, Renovierung oder Modernisierung – wir übernehmen alle Sanitärarbeiten in München.', 'items' => [
            'Neubau – komplette Rohrverlegung, Installation von Bädern und Gäste-WCs',
            'Badsanierung – Demontage alter Sanitärobjekte, neue Rohrleitungen, Montage neuer Armaturen',
            'Modernisierung – Austausch alter Armaturen, WC, Badewanne gegen moderne, wassersparende Modelle',
            'Notfälle – Rohrbruch-Reparatur, undichte Anschlüsse, verstopfte Leitungen'
        ]],
        ['title' => 'Unser Ablauf bei der Sanitär Sanierung in München', 'text' => 'Wir arbeiten systematisch, um ein perfektes Ergebnis zu erzielen.', 'items' => [
            'Beratung zu Sanitärobjekten, Armaturen und Materialien – kostenlos',
            'Demontage alter Sanitärobjekte (bei Renovierung) – fachgerecht',
            'Rohrverlegung und Anschluss der Wasserleitungen – nach aktuellen Normen',
            'Abflussrohre mit Gefälle verlegen – für optimalen Wasserabfluss',
            'Montage von Badewanne, Dusche, WC, Waschbecken – präzise und sicher',
            'Montage von Armaturen und Thermostaten – moderne Technik',
            'Dichtheitsprüfung aller Leitungen und Anschlüsse – 100% Sicherheit',
            'Einweisung in die Bedienung und Pflege – damit Sie Bescheid wissen'
        ]],
        ['title' => 'Warum professionelle Sanitär Sanierung sich lohnt', 'text' => 'Professionelle Sanitär Sanierung ist eine Investition in Ihr Zuhause. Falsch verlegte Leitungen können zu Wasserschäden, Schimmel oder sogar statischen Problemen führen. Baubora verwendet hochwertige Materialien, arbeitet sauber und termingerecht – und gibt Ihnen 5 Jahre Garantie.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Beratung & Planung', 'description' => 'Wir beraten Sie zu Sanitärobjekten, Armaturen und Installationstechnik – kostenlos.'],
        ['title' => 'Kostenloses Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot ohne versteckte Kosten.'],
        ['title' => 'Demontage (bei Renovierung)', 'description' => 'Fachgerechter Ausbau alter Sanitärobjekte – sauber und termingerecht.'],
        ['title' => 'Rohrinstallation', 'description' => 'Verlegung von Wasser- und Abwasserleitungen – nach aktuellen Normen.'],
        ['title' => 'Montage', 'description' => 'Montage von Badewanne, WC, Waschbecken, Armaturen – präzise und sicher.'],
        ['title' => 'Dichtheitsprüfung', 'description' => 'Prüfung aller Leitungen auf Dichtheit – 100% Sicherheit vor Wasserschäden.'],
        ['title' => 'Einweisung & Übergabe', 'description' => 'Einweisung in die Bedienung und gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Sanitär Sanierung mit Baubora in 7 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange hält eine Sanitär Sanierung in München?', 'answer' => '20-30 Jahre. Baubora gibt 5 Jahre Garantie.'],
        ['question' => 'Was kostet eine komplette Badinstallation in München?', 'answer' => '2.000-5.000€ Installationskosten + Material. Baubora erstellt transparentes Angebot.'],
        ['question' => 'Kann ich eine Spülmaschine selbst anschließen?', 'answer' => 'Ja, bei vorhandenen Anschlüssen. Bei Unsicherheit beauftragen Sie Baubora.'],
        ['question' => 'Wie oft sollte man Armaturen austauschen?', 'answer' => '10-15 Jahre. Bei Kalkablagerungen oder Undichtigkeiten früher.'],
        ['question' => 'Was kostet eine Vorwandinstallation in München?', 'answer' => '500-1.200€ inkl. WC und Spülkasten. Baubora erstellt individuelles Angebot.'],
        ['question' => 'Wie erkenne ich eine undichte Stelle in der Wand?', 'answer' => 'Feuchte Stellen, abblätternde Farbe, Stockflecken, erhöhte Wasserrechnung. Baubora ortet Lecks professionell.'],
        ['question' => 'Führen Sie auch Sanitär Sanierungen in Münchner Altbauten durch?', 'answer' => 'Ja, Baubora hat Erfahrung mit Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Sanitär Sanierung in München',
    
    // CTA
    'cta_title' => 'Sanitär Sanierung für Ihr Bad in München?',
    'cta_text' => 'Vereinbaren Sie einen Termin für ein unverbindliches Beratungsgespräch. Baubora erstellt Ihnen ein transparentes Festpreisangebot. Über 900 zufriedene Kunden vertrauen uns bereits.',
    'cta_button' => 'Jetzt Angebot anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="sanitaer-sanierung-page">', $html);
echo $html;
?>