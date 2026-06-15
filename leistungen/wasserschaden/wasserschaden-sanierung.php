<?php
// wasserschaden/wasserschaden-sanierung.php
// Wasserschaden Sanierung München - Professionelle Trockenlegung & Reparatur

$serviceData = [
    'slug' => 'wasserschaden-sanierung',
    'short_name' => 'Wasserschaden Sanierung',
    'service_type' => 'sanierung',
    
    // SEO
    'title' => 'Wasserschaden Sanierung München - 24h Notdienst | Baubora',
    'description' => '✅ Professionelle Wasserschaden Sanierung in München ✅ 24h Notdienst ✅ Trockenlegung ✅ Bautrocknung ✅ Schimmelbekämpfung ✅ Rohrreparatur ✅ Versicherungsabwicklung.',
    'keywords' => 'Wasserschaden Sanierung München, Wasserschaden München, Bautrocknung München, Leckage Ortung München, Rohrbruch Reparatur München, 24h Notdienst München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/wasserschaden-og.jpg',
    'hero_image' => 'assets/referenzen/wasserschaden-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-water',
    'badge_text' => 'Wasserschaden Sanierung | 24h Notdienst München',
    'hero_description' => 'Ein Wasserschaden erfordert sofortiges Handeln. Wir leiten umgehend Maßnahmen zur Trockenlegung, Schadensbegrenzung und fachgerechten Sanierung ein – 24 Stunden erreichbar. Über 500 erfolgreich sanierte Schäden in München.',
    
    // Calculator
    'calculator_link' => '/wasserschaden-kostenrechner.php',
    'calculator_text' => 'Wasserschaden Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '24/7', 'label' => 'Notdienst München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '500+', 'label' => 'Sanierte Schäden'],
        ['icon' => 'fa-solid fa-bolt', 'value' => '1-4 Std.', 'label' => 'Reaktionszeit'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'value' => 'Versicherung', 'label' => 'Abwicklung'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihr Wasserschaden – Drei Wege',
        'title' => '<span>Wasserschaden Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zur Behebung Ihres Wasserschadens in München. Ob Sanierung, Renovierung oder Modernisierung – wir helfen Ihnen schnell und professionell mit 24h Notdienst.',
        'cards' => [
            ['title' => 'Wasserschaden Sanierung', 'url' => '/wasserschaden/wasserschaden-sanierung.php', 'icon' => 'fa-solid fa-water', 'description' => 'Professionelle Wasserschaden Sanierung – Trockenlegung, Bautrocknung, Leckageortung, Rohrreparatur. Für eine schnelle und sichere Schadensbehebung.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Wasserschaden Renovierung', 'url' => '/wasserschaden/wasserschaden-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Wiederherstellung – Putzreparatur, Malerarbeiten, neue Bodenbeläge, Renovierung nach dem Wasserschaden.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Wasserschaden Modernisierung', 'url' => '/wasserschaden/wasserschaden-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Präventive Modernisierung – Feuchtigkeitssensoren, smarte Leckagesensoren, automatische Absperrventile für mehr Sicherheit.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Wasserschaden Sanierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Wasserschaden Sanierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/wasserschaden-1.jpg', 'alt' => 'Wasserschaden Trocknung München', 'caption' => 'Wasserschaden Trocknung in München – Hochleistungsgeräte im Einsatz'],
        ['url' => 'assets/referenzen/wasserschaden-2.jpg', 'alt' => 'Leckageortung mit Wärmebildkamera München', 'caption' => 'Leckageortung in München – Präzise mit Wärmebildkamera'],
        ['url' => 'assets/referenzen/wasserschaden-3.jpg', 'alt' => 'Bautrocknung München - Professionelle Geräte', 'caption' => 'Bautrocknung in München – Professionelle Geräte für schnelle Trocknung']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile bei der Wasserschaden Sanierung in München',
    'benefits_description' => 'Wir handeln schnell, professionell und zuverlässig – damit Ihr Zuhause schnell wieder trocken und sicher wird.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-bolt', 'title' => '24h Notdienst München', 'description' => 'Schnelle Hilfe bei akuten Wasserschäden – auch am Wochenende und an Feiertagen.'],
        ['icon' => 'fa-solid fa-microscope', 'title' => 'Professionelle Leckageortung', 'description' => 'Moderne Messtechnik für präzise Ortung der Schadensursache – minimalinvasiv.'],
        ['icon' => 'fa-solid fa-fan', 'title' => 'Hochleistungstrocknung', 'description' => 'Spezialgeräte für schnelle und gründliche Trocknung – mit täglicher Messung.'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'title' => 'Versicherungsabwicklung', 'description' => 'Hilfe bei der Schadensmeldung und Abwicklung – wir kümmern uns um alles.'],
        ['icon' => 'fa-solid fa-biohazard', 'title' => 'Schimmelbekämpfung', 'description' => 'Fachgerechte Entfernung von Schimmel und dauerhafte Ursachenbeseitigung.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Wasserschaden Sanierung in München mit 24h Notdienst',
    'intro_text' => 'Ein Wasserschaden ist ein Albtraum für jeden Hausbesitzer in München. Ob durch Rohrbruch, undichte Leitungen, eindringendes Grundwasser oder Überschwemmung – die Folgen können verheerend sein: durchnässte Wände, aufgequollene Böden, beschädigte Elektrik und Schimmelbildung. Schnelles und professionelles Handeln ist entscheidend. BAUBORA ist Ihr 24h Notdienst in München für Wasserschäden aller Art. Über 500 erfolgreich sanierte Schäden.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Wasserschaden Sanierungsleistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-microscope', 'title' => 'Leckageortung', 'description' => 'Präzise Ortung von undichten Stellen mit modernster Messtechnik – akustisch, thermografisch oder mit Tracergas. Minimalinvasiv, ohne großen Aufriss.', 'price' => '150 – 500 €'],
        ['icon' => 'fa-solid fa-fan', 'title' => 'Bautrocknung', 'description' => 'Hochleistungstrocknung mit Kondensations-, Adsorptions- oder Heißlufttrocknern. Mit täglicher Feuchtemessung und Dokumentation für die Versicherung.', 'price' => '50 – 150 €/Tag'],
        ['icon' => 'fa-solid fa-biohazard', 'title' => 'Schimmelbekämpfung', 'description' => 'Fachgerechte Entfernung von Schimmel nach Wasserschaden. Mechanisch, chemisch oder thermisch – mit Ursachenbeseitigung.', 'price' => '200 – 600 €/m²'],
        ['icon' => 'fa-solid fa-wrench', 'title' => 'Rohrreparatur', 'description' => 'Professionelle Reparatur beschädigter Wasserleitungen – punktuell, Austausch oder Schlauchlining. Dauerhafte Lösung.', 'price' => '200 – 1.200 €']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-microscope', 'name' => 'Leckageortung'],
        ['icon' => 'fa-solid fa-fan', 'name' => 'Bautrocknung'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Wasserabsaugung'],
        ['icon' => 'fa-solid fa-biohazard', 'name' => 'Schimmelbekämpfung'],
        ['icon' => 'fa-solid fa-wrench', 'name' => 'Rohrreparatur'],
        ['icon' => 'fa-solid fa-house-flood', 'name' => 'Trockenbau'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Renovierung'],
        ['icon' => 'fa-solid fa-file-signature', 'name' => 'Versicherungsabwicklung']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Sofortmaßnahmen bei Wasserschaden in München', 'text' => 'Bei einem akuten Wasserschaden zählt jede Minute: Hauptwasserhahn schließen, Strom abschalten, Wasser entfernen, Gegenstände in Sicherheit bringen, Fotos machen (für Versicherung), Baubora 24h Notruf wählen.'],
        ['title' => 'Unser professioneller Sanierungsprozess bei Wasserschäden', 'text' => 'Soforteinsatz (1-4 Std.), Schadensaufnahme & Dokumentation, Leckageortung, Wasserabsaugung, Hochleistungstrocknung, Schimmelbekämpfung, Renovierung – alles aus einer Hand.'],
        ['title' => 'Warum eine professionelle Trocknung entscheidend ist', 'text' => 'Scheinbar trockene Oberflächen können noch Restfeuchte in der Bausubstanz enthalten – ideale Bedingungen für Schimmel. Baubora trocknet mit Spezialgeräten bis zur vollständigen Trockenheit (dokumentierte Messungen).']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => '24h Notruf', 'description' => 'Rufen Sie uns an – wir sind rund um die Uhr für Sie erreichbar in München.'],
        ['title' => 'Soforteinsatz', 'description' => 'Wir kommen schnellstmöglich vor Ort und sichern den Schaden – 1-4 Stunden Reaktionszeit.'],
        ['title' => 'Schadensaufnahme', 'description' => 'Dokumentation des Schadens für die Versicherung – detailliert und professionell.'],
        ['title' => 'Leckageortung', 'description' => 'Präzise Ortung der undichten Stelle mit modernster Messtechnik.'],
        ['title' => 'Trocknung', 'description' => 'Hochleistungstrocknung der betroffenen Bereiche – mit täglicher Messung.'],
        ['title' => 'Sanierung & Renovierung', 'description' => 'Beseitigung von Schäden und Wiederherstellung – alles aus einer Hand.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme und Übergabe des sanierten Bereichs – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Wasserschaden Sanierung mit Baubora in 7 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Was kostet eine Wasserschaden Sanierung in München?', 'answer' => '500-5.000€ je nach Ausmaß. Baubora erstellt individuelles Angebot. Gebäudeversicherung übernimmt oft die Kosten.'],
        ['question' => 'Wer zahlt die Wasserschaden Sanierung?', 'answer' => 'Leitungswasserschäden übernimmt die Gebäudeversicherung. Baubora hilft bei der Abwicklung.'],
        ['question' => 'Wie lange dauert die Trocknung?', 'answer' => '3-14 Tage, abhängig von der Feuchtemenge. Baubora überwacht den Prozess täglich.'],
        ['question' => 'Kann Schimmel nach einem Wasserschaden entstehen?', 'answer' => 'Ja, wenn nicht schnell und gründlich getrocknet wird. Baubora verhindert Schimmel durch professionelle Trocknung.'],
        ['question' => 'Wie erkenne ich einen versteckten Wasserschaden?', 'answer' => 'Erhöhte Wasserrechnung, feuchte Stellen, abblätternde Farbe, Stockflecken, muffiger Geruch. Baubora ortet versteckte Lecks.'],
        ['question' => 'Sind Sie auch außerhalb der Geschäftszeiten erreichbar?', 'answer' => 'Ja, Baubora bietet 24h Notdienst in München – 365 Tage im Jahr, auch an Wochenenden und Feiertagen.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Wasserschaden Sanierung in München',
    
    // CTA
    'cta_title' => 'Wasserschaden in München? Wir helfen sofort!',
    'cta_text' => 'Rufen Sie uns an – unser 24h Notdienst ist sofort für Sie da. Wir sichern den Schaden, trocknen professionell und kümmern uns um die Abwicklung mit Ihrer Versicherung. Über 500 erfolgreich sanierte Schäden in München.',
    'cta_button' => 'Notruf: Jetzt anrufen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="wasserschaden-sanierung-page">', $html);
echo $html;
?>