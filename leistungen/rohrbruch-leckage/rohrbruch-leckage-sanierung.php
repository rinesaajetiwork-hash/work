<?php
// rohrbruch-leckage/rohrbruch-leckage-sanierung.php
// Rohrbruch & Leckage Sanierung München - Professionelle Reparatur

$serviceData = [
    'slug' => 'rohrbruch-leckage-sanierung',
    'short_name' => 'Rohrbruch Sanierung',
    'service_type' => 'sanierung',
    
    // SEO
    'title' => 'Rohrbruch Sanierung München - 24h Notdienst | Baubora',
    'description' => '✅ Professionelle Rohrbruch Sanierung in München ✅ 24h Notdienst ✅ Leckageortung ✅ Rohrreparatur ✅ Wasserschadensanierung ✅ Versicherungsabwicklung.',
    'keywords' => 'Rohrbruch Sanierung München, Rohrreparatur München, Leckageortung München, Rohrbruch München, Wasserrohrbruch München, 24h Notdienst München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/rohrbruch-og.jpg',
    'hero_image' => 'assets/referenzen/rohrbruch-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-bolt',
    'badge_text' => 'Rohrbruch Sanierung | 24h Notdienst München',
    'hero_description' => 'Ein Rohrbruch ist ein Notfall. Wir orten die Leckage präzise, reparieren das beschädigte Rohr und sanieren alle Wasserschäden – 24 Stunden am Tag. Über 300 erfolgreich reparierte Rohrbrüche in München.',
    
    // Calculator
    'calculator_link' => '/rohrbruch-kostenrechner.php',
    'calculator_text' => 'Rohrbruch Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '24/7', 'label' => 'Notdienst München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '300+', 'label' => 'Reparierte Rohrbrüche'],
        ['icon' => 'fa-solid fa-microscope', 'value' => '99%', 'label' => 'Erfolgsquote Ortung'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-bolt', 'value' => '1-3 Std.', 'label' => 'Reaktionszeit'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihr Rohrbruch – Drei Wege',
        'title' => '<span>Rohrbruch Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zur Behebung Ihres Rohrbruchs in München. Ob Sanierung, Renovierung oder Modernisierung – wir helfen schnell und professionell mit 24h Notdienst.',
        'cards' => [
            ['title' => 'Rohrbruch Sanierung', 'url' => '/rohrbruch-leckage/rohrbruch-leckage-sanierung.php', 'icon' => 'fa-solid fa-bolt', 'description' => 'Professionelle Rohrbruch Sanierung – Leckageortung, Rohrreparatur, Wasserschadensanierung. Für eine schnelle und vollständige Wiederherstellung.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Rohrbruch Renovierung', 'url' => '/rohrbruch-leckage/rohrbruch-leckage-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Wiederherstellung – Putzreparatur, Malerarbeiten, neue Bodenbeläge nach dem Wasserschaden.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Rohrbruch Modernisierung', 'url' => '/rohrbruch-leckage/rohrbruch-leckage-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Präventive Modernisierung – Leckagesensoren, automatische Absperrventile, moderne Rohrmaterialien für mehr Sicherheit.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Rohrbruch Sanierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Rohrbruch Sanierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/rohrbruch-1.jpg', 'alt' => 'Rohrbruch Reparatur München', 'caption' => 'Rohrbruch Reparatur in München – Fachgerecht ausgeführt'],
        ['url' => 'assets/referenzen/rohrbruch-2.jpg', 'alt' => 'Leckageortung mit Wärmebildkamera München', 'caption' => 'Leckageortung in München – Präzise mit Wärmebildkamera'],
        ['url' => 'assets/referenzen/rohrbruch-3.jpg', 'alt' => 'Rohrreparatur mit Pressfitting München', 'caption' => 'Rohrreparatur in München – Moderne Pressfitting-Technik']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile bei der Rohrbruch Sanierung in München',
    'benefits_description' => 'Wir handeln schnell, präzise und zuverlässig – von der Ortung bis zur vollständigen Sanierung.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-microscope', 'title' => 'Präzise Leckageortung', 'description' => 'Minimalinvasive Ortung mit modernster Technik – ohne großen Aufriss.'],
        ['icon' => 'fa-solid fa-wrench', 'title' => 'Fachgerechte Reparatur', 'description' => 'Dauerhafte Instandsetzung des beschädigten Rohrs – moderne Verbindungstechnik.'],
        ['icon' => 'fa-solid fa-fan', 'title' => 'Wasserschadensanierung', 'description' => 'Professionelle Trocknung und Wiederherstellung – alles aus einer Hand.'],
        ['icon' => 'fa-solid fa-file-signature', 'title' => 'Versicherungsabwicklung', 'description' => 'Unterstützung bei der Schadensmeldung und Abwicklung – wir kümmern uns um alles.'],
        ['icon' => 'fa-solid fa-bolt', 'title' => '24h Notdienst', 'description' => 'Rund um die Uhr erreichbar – auch an Wochenenden und Feiertagen.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Reparatur- und Sanierungsarbeiten – für Ihre Sicherheit.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Rohrbruch Sanierung in München mit 24h Notdienst',
    'intro_text' => 'Ein Rohrbruch ist ein Wasserschaden der besonderen Art. Das austretende Wasser kann innerhalb kurzer Zeit große Schäden anrichten – von durchnässten Wänden über beschädigte Böden bis hin zu Kurzschlüssen in der Elektrik. Schnelles Handeln und eine professionelle Sanierung sind entscheidend, um Folgeschäden zu vermeiden. BAUBORA ist Ihr 24h Notdienst in München für Rohrbrüche aller Art. Über 300 erfolgreich reparierte Rohrbrüche.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Rohrbruch Sanierungsleistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-microscope', 'title' => 'Leckageortung', 'description' => 'Moderne Leckageortung: akustisch, thermografisch, mit Tracergas oder Kamera. Präzise Ortung ohne großen Aufriss.', 'price' => '150 – 500 €'],
        ['icon' => 'fa-solid fa-wrench', 'title' => 'Rohrreparatur', 'description' => 'Punktuelle Reparatur, Rohraustausch oder Schlauchlining – moderne Methoden für dauerhafte Lösung.', 'price' => '200 – 1.500 €'],
        ['icon' => 'fa-solid fa-water', 'title' => 'Wasserabsaugung', 'description' => 'Sofortige Wasserabsaugung mit leistungsstarken Nasssaugern und Pumpen. Verhinderung von Folgeschäden.', 'price' => '100 – 300 €'],
        ['icon' => 'fa-solid fa-fan', 'title' => 'Bautrocknung', 'description' => 'Hochleistungstrocknung mit Kondensations-, Adsorptions- oder Heißlufttrocknern. Mit täglicher Feuchtemessung.', 'price' => '50 – 150 €/Tag']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-microscope', 'name' => 'Leckageortung'],
        ['icon' => 'fa-solid fa-wrench', 'name' => 'Rohrreparatur'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Wasserabsaugung'],
        ['icon' => 'fa-solid fa-fan', 'name' => 'Bautrocknung'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Renovierung'],
        ['icon' => 'fa-solid fa-biohazard', 'name' => 'Schimmelbekämpfung'],
        ['icon' => 'fa-solid fa-file-signature', 'name' => 'Versicherungsabwicklung'],
        ['icon' => 'fa-solid fa-chart-line', 'name' => 'Druckprüfung']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Sofortmaßnahmen bei Rohrbruch in München', 'text' => 'Bei akutem Rohrbruch: Hauptwasserhahn schließen, Strom abschalten, Wasser entfernen, Gegenstände in Sicherheit bringen, Fotos machen (für Versicherung), Baubora 24h Notruf wählen.'],
        ['title' => 'Mögliche Ursachen für einen Rohrbruch in München', 'text' => 'Altersbedingte Materialermüdung, Frostschäden, mechanische Beschädigungen, Rost und Korrosion, hoher Wasserdruck, Bodenbewegungen oder Setzungsrisse. Baubora findet die Ursache.'],
        ['title' => 'Unser professioneller Sanierungsprozess bei Rohrbruch', 'text' => 'Soforteinsatz (1-3 Std.), Schadensaufnahme & Dokumentation, Leckageortung, Rohrreparatur, Wasserabsaugung, Trocknung, Schimmelbekämpfung, Renovierung – alles aus einer Hand.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Notruf & Soforteinsatz', 'description' => '24h erreichbar – wir kommen sofort vor Ort in München.'],
        ['title' => 'Wasser abstellen', 'description' => 'Hauptwasserhahn schließen, Druck aus der Leitung nehmen.'],
        ['title' => 'Leckageortung', 'description' => 'Präzise Ortung der undichten Stelle – minimalinvasiv.'],
        ['title' => 'Rohrreparatur', 'description' => 'Fachgerechte Instandsetzung des Schadens – moderne Methoden.'],
        ['title' => 'Trocknung', 'description' => 'Hochleistungstrocknung der betroffenen Bereiche – mit täglicher Messung.'],
        ['title' => 'Wiederherstellung', 'description' => 'Renovierung und Instandsetzung der Bausubstanz – alles aus einer Hand.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie 100% zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Rohrbruch Sanierung mit Baubora in 7 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Was kostet eine Rohrbruch Reparatur in München?', 'answer' => '200-1.500€. Baubora erstellt transparentes Festpreisangebot.'],
        ['question' => 'Wie erkenne ich einen Rohrbruch in der Wand?', 'answer' => 'Feuchte Stellen, abblätternde Farbe, Stockflecken, erhöhte Wasserrechnung, rauschende Geräusche, Druckabfall. Baubora ortet auch verdeckte Lecks.'],
        ['question' => 'Wer zahlt die Rohrbruch Sanierung?', 'answer' => 'Gebäudeversicherung übernimmt Leckageortung, Rohrreparatur, Trocknung und Folgeschäden. Baubora hilft bei der Abwicklung.'],
        ['question' => 'Kann ich einen Rohrbruch selbst reparieren?', 'answer' => 'Kleinere Undichtigkeiten provisorisch mit Rohrschelle. Dauerhafte Reparatur immer durch Fachbetrieb. Bei verdeckten Leckagen ist professionelle Ortung unerlässlich.'],
        ['question' => 'Wie kann ich einem Rohrbruch vorbeugen?', 'answer' => 'Regelmäßige Prüfung der Leitungen (alle 10-15 Jahre), auf Druckabfall achten, Leitungen vor Frost schützen, moderne Rohrmaterialien verwenden.'],
        ['question' => 'Wie lange dauert eine Rohrbruch Sanierung?', 'answer' => 'Leckageortung: wenige Stunden, Rohrreparatur: 1-2 Stunden, Trocknung: 3-14 Tage, Wiederherstellung nach Trocknung. Baubora erstellt realistischen Zeitplan.'],
        ['question' => 'Sanieren Sie auch Rohrbrüche in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat Erfahrung mit Rohrbrüchen in Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Rohrbruch Sanierung in München',
    
    // CTA
    'cta_title' => 'Rohrbruch in München? Wir helfen sofort!',
    'cta_text' => 'Rufen Sie uns an – unser 24h Notdienst ortet die Leckage, repariert das Rohr und saniert alle Wasserschäden. Schnell, professionell und zuverlässig. Über 300 erfolgreich reparierte Rohrbrüche.',
    'cta_button' => 'Notruf: Jetzt anrufen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="rohrbruch-sanierung-page">', $html);
echo $html;
?>