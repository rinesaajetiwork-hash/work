<?php
// fassadensanierung/fassadensanierung.php
// Fassadensanierung München - Professionelle Sanierung

$serviceData = [
    'slug' => 'fassadensanierung',
    'short_name' => 'Fassadensanierung',
    'service_type' => 'sanierung',
    
    // SEO
    'title' => 'Fassadensanierung München - Professionelle Sanierung | Baubora',
    'description' => '✅ Professionelle Fassadensanierung in München ✅ Wärmedämmung ✅ Putzarbeiten ✅ Fassadenanstriche ✅ Riss- und Schimmelsanierung ✅ Bis zu 70% Energieeinsparung ✅ KfW/BAFA Förderung.',
    'keywords' => 'Fassadensanierung München, Wärmedämmverbundsystem München, Fassadenputz München, Fassadenanstrich München, RissSanierung, Schimmelsanierung Fassade, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/fassadensanierung-og.jpg',
    'hero_image' => 'assets/referenzen/fassadensanierung-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-building',
    'badge_text' => 'Fassadensanierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Risse, Ausblühungen, Algenbewuchs oder eine unzureichende Dämmung – eine professionelle Fassadensanierung in München schützt Ihr Haus vor Witterung, senkt Energiekosten und steigert den Immobilienwert. Über 250 zufriedene Kunden vertrauen uns.',
    
    // Calculator
    'calculator_link' => '/fassadensanierung-kostenrechner.php',
    'calculator_text' => 'Fassadensanierung Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '250+', 'label' => 'Sanierte Fassaden'],
        ['icon' => 'fa-solid fa-leaf', 'value' => 'bis 70%', 'label' => 'Energieeinsparung'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-hand-holding-euro', 'value' => 'bis 35%', 'label' => 'Förderung möglich'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihre Fassade – Drei Wege',
        'title' => '<span>Fassadensanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrer perfekten Fassade in München. Ob Sanierung, Renovierung oder Modernisierung – wir finden die optimale Lösung.',
        'cards' => [
            ['title' => 'Fassadensanierung', 'url' => '/fassadensanierung/fassadensanierung.php', 'icon' => 'fa-solid fa-hammer', 'description' => 'Professionelle Fassadensanierung – Reparatur von Putzschäden, Rissen und Witterungsschäden.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Fassadenrenovierung', 'url' => '/fassadensanierung/fassadenrenovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Aufwertung – neuer Anstrich, frische Farben, moderne Putzstrukturen.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Fassadenmodernisierung', 'url' => '/fassadensanierung/fassadenmodernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen – Wärmedämmverbundsystem (WDVS), energetische Sanierung, smarte Fassadentechnik.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Fassadensanierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Fassadensanierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/fassadensanierung-1.jpg', 'alt' => 'Fassadensanierung München - WDVS vorher nachher', 'caption' => 'Fassadensanierung in München – WDVS mit moderner Optik'],
        ['url' => 'assets/referenzen/fassadensanierung-2.jpg', 'alt' => 'Fassadenputz erneuert München', 'caption' => 'Fassadenputz erneuert in München – Frischer Look'],
        ['url' => 'assets/referenzen/fassadensanierung-3.jpg', 'alt' => 'Moderne Fassadengestaltung München', 'caption' => 'Moderne Fassadengestaltung in München – Zeitgemäß & stilvoll']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile für Ihre Fassadensanierung in München',
    'benefits_description' => 'Wir machen Ihre Fassade wieder dicht, energieeffizient und optisch ansprechend – mit nachhaltigen Materialien und fachgerechter Ausführung.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-temperature-high', 'title' => 'Energieeffizienz', 'description' => 'Senken Sie Ihre Heizkosten durch optimale Dämmung – bis zu 70% Ersparnis.'],
        ['icon' => 'fa-solid fa-water', 'title' => 'Wetterschutz', 'description' => 'Schützen Sie Ihr Haus vor Regen, Frost, Hitze und Witterungseinflüssen.'],
        ['icon' => 'fa-solid fa-brush', 'title' => 'Optische Aufwertung', 'description' => 'Neue Farben, moderne Putzstrukturen für ein frisches, zeitgemäßes Aussehen.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Wertsteigerung', 'description' => 'Steigern Sie den Marktwert Ihrer Immobilie in München nachhaltig.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Förderberatung', 'description' => 'Wir prüfen KfW- und BAFA-Fördermöglichkeiten für Ihre Fassade.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Fassadensanierung in München seit über 15 Jahren',
    'intro_text' => 'Die Fassade ist die Visitenkarte Ihres Hauses. Eine beschädigte, ungedämmte oder optisch veraltete Fassade kann zu Wärmeverlust, Feuchtigkeitsschäden, Schimmelbildung und einem sinkenden Immobilienwert führen. Eine professionelle Fassadensanierung mit Baubora in München behebt diese Mängel nachhaltig – mit bis zu 35% Förderung durch KfW und BAFA.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Fassadensanierung Leistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-layer-group', 'title' => 'Wärmedämmverbundsystem (WDVS)', 'description' => 'Die effektivste Methode zur energetischen Sanierung Ihrer Fassade. Bis zu 70% Energieeinsparung. KfW/BAFA-Förderung bis 35%.', 'price' => '120 – 250 €/m²'],
        ['icon' => 'fa-solid fa-brush', 'title' => 'Fassadenputz erneuern', 'description' => 'Alter, rissiger oder abblätternder Putz wird erneuert. Mineralputz, Kunstharzputz, Silikonharzputz oder Kalkputz.', 'price' => '60 – 120 €/m²'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'title' => 'RissSanierung', 'description' => 'Risse in der Fassade fachgerecht reparieren – dauerhafte Abdichtung, Vermeidung von Folgeschäden.', 'price' => '50 – 150 €/lfm'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Fassadenanstrich', 'description' => 'Hochwertiger Fassadenanstrich – UV-beständig, atmungsaktiv, schmutzabweisend. Große Farbauswahl.', 'price' => '30 – 70 €/m²']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-layer-group', 'name' => 'Wärmedämmverbundsystem (WDVS)'],
        ['icon' => 'fa-solid fa-brush', 'name' => 'Fassadenputz erneuern'],
        ['icon' => 'fa-solid fa-palette', 'name' => 'Fassadenanstrich'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'name' => 'RissSanierung'],
        ['icon' => 'fa-solid fa-biohazard', 'name' => 'Schimmelsanierung Fassade'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Ausblühungen entfernen'],
        ['icon' => 'fa-solid fa-microscope', 'name' => 'Fassadenanalyse & Beratung'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'name' => 'Förderberatung (KfW, BAFA)']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Baubora Fassadensanierung – So läuft Ihre Sanierung in München ab', 'text' => 'Ihre Fassadensanierung mit Baubora in München: Beratung, Analyse, Konzept, Förderberatung, Materialauswahl, Sanierung, Übergabe – alles aus einer Hand. Sie haben einen festen Bauleiter.'],
        ['title' => 'Wann ist eine Fassadensanierung in München sinnvoll?', 'text' => 'Typische Warnsignale: Risse oder Abplatzungen im Putz, ausbleichende oder abblätternde Farbe, Algen oder Moos, hohe Heizkosten, Feuchtigkeit von außen. Baubora prüft Ihre Fassade kostenlos.'],
        ['title' => 'Baubora – Ihre Wahl für Fassadensanierung in München', 'text' => 'Baubora steht für Qualität, Transparenz und Termintreue. Über 15 Jahre Erfahrung, 250+ sanierte Fassaden, Festpreisgarantie – überzeugen Sie sich selbst.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Kostenlose Erstberatung', 'description' => 'Wir besprechen Ihre Wünsche, machen erste Fotos oder kommen vor Ort vorbei.'],
        ['title' => 'Vor-Ort-Analyse', 'description' => 'Wir prüfen den Zustand des Putzes, bestehende Schäden, Feuchtigkeit und Dämmeigenschaften.'],
        ['title' => 'Sanierungskonzept & Angebot', 'description' => 'Sie erhalten einen detaillierten Plan mit allen Maßnahmen und transparenten Kosten.'],
        ['title' => 'Förderberatung', 'description' => 'Wir prüfen mögliche KfW- oder BAFA-Zuschüsse für energetische Maßnahmen.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen Sie Putzart, Farbe und Struktur Ihrer Fassade.'],
        ['title' => 'Professionelle Ausführung', 'description' => 'Unsere Fachkräfte sanieren Ihre Fassade termingerecht und sauber.'],
        ['title' => 'Abnahme & Übergabe', 'description' => 'Wir prüfen gemeinsam das Ergebnis – Ihre Fassade ist wieder dicht und schön.']
    ],
    
    'process_steps_title' => 'Ihre Fassadensanierung mit Baubora in 7 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange dauert eine Fassadensanierung in München?', 'answer' => 'Bei Baubora 2-4 Wochen für WDVS. Fassadenreinigung mit Anstrich 3-7 Tage.'],
        ['question' => 'Gibt es Förderungen für die Fassadensanierung in München?', 'answer' => 'Ja, KfW und BAFA fördern energetische Fassadensanierungen mit bis zu 35%. Baubora hilft bei der Antragstellung.'],
        ['question' => 'Was kostet eine Fassadensanierung pro Quadratmeter?', 'answer' => 'Anstrich: ab 30 €/m², WDVS: 120-250 €/m². Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Sanieren Sie auch Fassaden in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat Erfahrung mit Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.'],
        ['question' => 'Wie oft muss eine Fassade saniert werden?', 'answer' => 'WDVS hält 20-30 Jahre, Anstrich alle 8-12 Jahre. Baubora berät Sie individuell.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Fassadensanierung in München',
    
    // CTA
    'cta_title' => 'Ihre Fassadensanierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Über 250 zufriedene Kunden vertrauen uns.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="fassadensanierung-page">', $html);
echo $html;
?>