<?php
// badsanierung/badrenovierung.php
// Badrenovierung München - Optische Auffrischung

$serviceData = [
    'slug' => 'badrenovierung',
    'short_name' => 'Badrenovierung',
    'service_type' => 'renovierung',
    
    'title' => 'Badrenovierung München | Baubora - Ihr Experte für Bad Renovierung',
    'description' => '✅ 15+ Jahre Erfahrung ✅ 500+ renovierte Bäder ✅ Festpreisgarantie ✅ Schnelle Umsetzung in 3-7 Tagen. Jetzt Ihr Bad in München renovieren lassen!',
    'keywords' => 'Badrenovierung München, Bad Renovierung München, Badezimmer Renovierung München, Bad verschönern München, Fliesen erneuern München, Baubora München',
    
    'og_image' => 'assets/og/badrenovierung-og.jpg',
    'hero_image' => 'assets/referenzen/badrenovierung-hero.jpg',
    
    'badge_icon' => 'fa-solid fa-paint-roller',
    'badge_text' => 'Badrenovierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ihr Bad in München verdient eine optische Auffrischung. Baubora renoviert Ihr Bad – neue Fliesen, moderne Armaturen, frische Farben. Schnell, sauber und fair. Über 500 Kunden vertrauen uns.',
    
    'calculator_link' => '/badrenovierung-kostenrechner.php',
    'calculator_text' => 'Badrenovierung Kostenrechner',
    
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '500+ Bäder', 'label' => 'Renoviert in München'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '3-7 Tage', 'label' => 'Renovierungsdauer'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'ab 3.900€', 'label' => 'Flexible Preise'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie']
    ],
    
    'three_links' => [
        'badge_text' => 'Ihr Bad – Drei Wege',
        'title' => '<span>Badrenovierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrem Traumbad in München. Die Badrenovierung ist die schnelle, kostengünstige Lösung für mehr Wohlfühlatmosphäre.',
        'cards' => [
            ['title' => 'Badsanierung', 'url' => '/badsanierung/badsanierung.php', 'icon' => 'fa-solid fa-screwdriver-wrench', 'description' => 'Professionelle Sanierung in München.', 'active' => false, 'delay_class' => 'delay-1'],
            ['title' => 'Badrenovierung', 'url' => '/badsanierung/badrenovierung.php', 'icon' => 'fa-solid fa-paint-roller', 'description' => 'Optische Auffrischung in München – schnell & sauber.', 'active' => true, 'delay_class' => 'delay-2'],
            ['title' => 'Badmodernisierung', 'url' => '/badsanierung/badmodernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Smarte Technik für Ihr Bad in München.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    'gallery_title' => 'Badrenovierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Badrenovierungen von Baubora in München. Frische Optik für Ihr Badezimmer.',
    'gallery_images' => [
        ['url' => '/assets/referenzen/bad-renovierung-1.jpg', 'alt' => 'Badrenovierung München Giesing - Neue Fliesen', 'caption' => 'Badrenovierung in Giesing – Neue Fliesen & Armaturen'],
        ['url' => '/assets/referenzen/bad-renovierung-2.jpg', 'alt' => 'Badrenovierung München Neuhausen - Neue Möbel', 'caption' => 'Badrenovierung in Neuhausen – Neue Badmöbel & Spiegel'],
        ['url' => '/assets/referenzen/bad-renovierung-3.jpg', 'alt' => 'Badrenovierung München Au - Neue Dusche', 'caption' => 'Badrenovierung in Au – Dusche modernisiert'],
        ['url' => '/assets/referenzen/bad-renovierung-4.jpg', 'alt' => 'Badrenovierung München Laim - Neue Beleuchtung', 'caption' => 'Badrenovierung in Laim – Neue Beleuchtung'],
        ['url' => '/assets/referenzen/bad-renovierung-5.jpg', 'alt' => 'Badrenovierung München Hadern - Komplett', 'caption' => 'Badrenovierung in Hadern – In nur 5 Tagen'],
        ['url' => '/assets/referenzen/bad-renovierung-6.jpg', 'alt' => 'Badrenovierung München Schwabing - Stilvoll', 'caption' => 'Badrenovierung in Schwabing – Stilvolle Optik']
    ],
    
    'benefits_title' => 'Baubora Vorteile für Ihre Badrenovierung in München',
    'benefits_description' => 'Wir machen Ihr Bad optisch rundum erneuert – schnell, sauber, fair.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-brush', 'title' => 'Schnelle Umsetzung', 'description' => 'Renovierung in nur 3-7 Tagen in München.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Günstiger als Sanierung', 'description' => 'Sparen Sie bis zu 60% bei Baubora.'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Wenig Schmutz', 'description' => 'Minimale Staubentwicklung & saubere Arbeit.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Farbberatung', 'description' => 'Wir finden den perfekten Look für Ihr Bad.'],
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für alle Gewerke.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Für Ihre Sicherheit bei Baubora.']
    ],
    
    'intro_title' => 'Baubora – Ihre Badrenovierung in München seit 2010',
    'intro_text' => 'Eine Badrenovierung mit Baubora ist die ideale Lösung, wenn Ihr Bad in München technisch noch in Ordnung ist, aber optisch nicht mehr gefällt. Neue Fliesen, moderne Armaturen, frische Farben – ohne Kosten einer Komplettsanierung. Über 500 Bäder in München renoviert. Unsere Kunden schätzen schnelle, saubere Arbeitsweise und transparente Festpreise. Von Beratung bis Übergabe – kompetent & zuverlässig.',
    
    'sub_services_title' => 'Unsere Badrenovierung Leistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-border-all', 'title' => 'Fliesen renovieren', 'description' => 'Neue Fliesen für Ihr Bad in München. Alte Fliesen entfernen, neue verlegen – moderner Look in wenigen Tagen.', 'price' => 'ab 2.500 €'],
        ['icon' => 'fa-solid fa-faucet', 'title' => 'Armaturen tauschen', 'description' => 'Moderne Armaturen für Ihr Bad in München. Neue Wasserhähne, Duschsysteme, wassersparende Technik.', 'price' => 'ab 500 €'],
        ['icon' => 'fa-solid fa-lightbulb', 'title' => 'Neue Beleuchtung', 'description' => 'Moderne Badbeleuchtung in München. LED-Spots, Spiegelbeleuchtung, Bewegungsmelder.', 'price' => 'ab 400 €'],
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Farbgestaltung', 'description' => 'Frische Farben für Ihr Bad in München. Schimmelresistente Qualität, moderne Farbkonzepte.', 'price' => 'ab 600 €']
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Fliesen erneuern'],
        ['icon' => 'fa-solid fa-faucet', 'name' => 'Armaturen tauschen'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Beleuchtung modernisieren'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Wände streichen'],
        ['icon' => 'fa-solid fa-couch', 'name' => 'Badmöbel erneuern'],
        ['icon' => 'fa-solid fa-shower', 'name' => 'Duschkabine tauschen'],
        ['icon' => 'fa-solid fa-toilet', 'name' => 'WC austauschen'],
        ['icon' => 'fa-solid fa-mirror', 'name' => 'Spiegel erneuern']
    ],
    
    'content_sections' => [
        ['title' => 'Baubora Badrenovierung – So läuft Ihre Renovierung in München ab', 'text' => 'Ihre Badrenovierung mit Baubora in München in nur 3-7 Tagen. Beratung, Materialauswahl, Renovierung, Übergabe – alles aus einer Hand. Sie haben einen festen Bauleiter.'],
        ['title' => 'Badrenovierung auf Budget – Große Wirkung in München', 'text' => 'Nicht immer muss alles neu. Baubora berät Sie, welche Maßnahmen den größten Effekt erzielen.', 'items' => ['Neue Fliesen + Dusche: ab 4.500€', 'WC + Waschtisch + Armaturen: ab 2.500€', 'Armaturen + Beleuchtung: ab 1.200€', 'Badmöbel + Spiegel: ab 1.800€', 'Komplettrenovierung: ab 7.900€']],
        ['title' => 'Badrenovierung München – Kosten & Ersparnis', 'text' => 'Teilrenovierung: 4.500-7.500€, Komplettrenovierung: 7.900-15.900€. Im Vergleich zur Sanierung sparen Sie bis zu 60% bei Baubora.']
    ],
    
    'process_steps' => [
        ['title' => 'Kostenlose Beratung', 'description' => 'Wir besuchen Sie in München, besprechen Wünsche & Budget.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen wir Fliesen & Armaturen.'],
        ['title' => 'Renovierung', 'description' => 'Wir erneuern Fliesen, Armaturen & Beleuchtung.'],
        ['title' => 'Übergabe & Abnahme', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Badrenovierung mit Baubora in 4 Schritten',
    
    'faqs' => [
        ['question' => 'Wie lange dauert eine Badrenovierung in München?', 'answer' => 'Bei Baubora 3-7 Tage. Bei Teilrenovierung nur 1-2 Tage.'],
        ['question' => 'Was kostet eine Badrenovierung in München?', 'answer' => '1.200-15.900€. Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Muss ich ausziehen?', 'answer' => 'Nein, Baubora renoviert Ihr Bad, ohne dass Sie ausziehen müssen.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Badrenovierung in München',
    
    'cta_title' => 'Ihre Badrenovierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Über 500 Kunden vertrauen uns.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="badrenovierung-page">', $html);
echo $html;
?>