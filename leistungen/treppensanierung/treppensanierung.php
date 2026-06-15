<?php
// treppensanierung/treppensanierung.php
// Treppensanierung München - Professionelle Sanierung

$serviceData = [
    'slug' => 'treppensanierung',
    'short_name' => 'Treppensanierung',
    'service_type' => 'sanierung',
    
    // SEO
    'title' => 'Treppensanierung München - Professionelle Sanierung | Baubora',
    'description' => '✅ Professionelle Treppensanierung in München ✅ Betontreppe sanieren ✅ Holztreppe restaurieren ✅ Geländer erneuern ✅ Stufenbeläge ✅ Festpreisgarantie.',
    'keywords' => 'Treppensanierung München, Betontreppe sanieren München, Holztreppe restaurieren München, Treppengeländer erneuern, Stufenbelag München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/treppensanierung-og.jpg',
    'hero_image' => 'assets/referenzen/treppensanierung-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-stairs',
    'badge_text' => 'Treppensanierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Knirschende Stufen, wackelige Geländer oder abgenutzte Beläge – eine Treppensanierung stellt Sicherheit und Optik wieder her. Wir sanieren Beton-, Holz- und Metalltreppen professionell. Über 200 zufriedene Kunden in München vertrauen uns.',
    
    // Calculator
    'calculator_link' => '/treppensanierung-kostenrechner.php',
    'calculator_text' => 'Treppensanierung Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '200+', 'label' => 'Sanierte Treppen'],
        ['icon' => 'fa-solid fa-clock', 'value' => '3-10 Tage', 'label' => 'Sanierungsdauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihre Treppe – Drei Wege',
        'title' => '<span>Treppensanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrer perfekten Treppe in München. Ob Sanierung, Renovierung oder Modernisierung – wir finden die optimale Lösung.',
        'cards' => [
            ['title' => 'Treppensanierung', 'url' => '/treppensanierung/treppensanierung.php', 'icon' => 'fa-solid fa-hammer', 'description' => 'Professionelle Sanierung in München – Reparatur von Rissen, Austausch defekter Stufen, Wiederherstellung der Statik.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Treppenrenovierung', 'url' => '/treppensanierung/treppenrenovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Aufwertung Ihrer Treppe in München – neue Beläge, frischer Anstrich, moderne Akzente.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Treppenmodernisierung', 'url' => '/treppensanierung/treppenmodernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen für Ihre Treppe in München – Geländererneuerung, LED-Beleuchtung, Design-Upgrades.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Treppensanierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Treppensanierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/treppensanierung-1.jpg', 'alt' => 'Treppensanierung München - Holztreppe vorher nachher', 'caption' => 'Treppensanierung in München – Holztreppe restauriert'],
        ['url' => 'assets/referenzen/treppensanierung-2.jpg', 'alt' => 'Betontreppe saniert München', 'caption' => 'Betontreppe saniert in München – Risse repariert'],
        ['url' => 'assets/referenzen/treppensanierung-3.jpg', 'alt' => 'Neues Treppengeländer München', 'caption' => 'Neues Treppengeländer in München – Edelstahl']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile für Ihre Treppensanierung in München',
    'benefits_description' => 'Wir machen Ihre Treppe wieder sicher, stabil und optisch ansprechend – mit hochwertigen Materialien und präziser Handwerkskunst.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-shield-alt', 'title' => 'Sicherheit zuerst', 'description' => 'Beseitigung von Stolperfallen und wackeligen Geländern.'],
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Optische Aufwertung', 'description' => 'Neue Beläge, Farben oder Holzverkleidungen.'],
        ['icon' => 'fa-solid fa-couch', 'title' => 'Komfortverbesserung', 'description' => 'Rutschhemmende Beläge und trittschalldämmende Maßnahmen.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Werterhalt', 'description' => 'Schützen Sie Ihre Immobilie vor weiteren Schäden.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Wertsteigerung', 'description' => 'Eine schöne Treppe steigert den Wert Ihrer Immobilie.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Treppensanierung in München seit über 15 Jahren',
    'intro_text' => 'Die Treppe ist eines der am stärksten beanspruchten Bauteile in Ihrem Haus. Abgenutzte Stufen, knarrende Holz- oder rissige Betontreppen sind nicht nur optisch störend, sondern können auch zur Sicherheitsfalle werden. Eine fachgerechte Treppensanierung mit Baubora in München stellt die Standsicherheit wieder her, beseitigt Mängel und wertet Ihr Zuhause optisch auf. Über 200 zufriedene Kunden vertrauen uns.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Treppensanierung Leistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-hard-hat', 'title' => 'Betontreppe sanieren', 'description' => 'Reparatur von Rissen und Abplatzungen bei Betontreppen. Wiederherstellung der Statik.', 'price' => '120 – 300 €/Stufe'],
        ['icon' => 'fa-solid fa-tree', 'title' => 'Holztreppe restaurieren', 'description' => 'Abschleifen, Versiegelung, Austausch einzelner Stufen, Fixierung von Knarrgeräuschen.', 'price' => '80 – 200 €/Stufe'],
        ['icon' => 'fa-solid fa-grip', 'title' => 'Stufenbelag erneuern', 'description' => 'Teppich, Laminat, Parkett, Vinyl oder Fliesen – wir verlegen Ihren neuen Stufenbelag.', 'price' => '60 – 150 €/Stufe'],
        ['icon' => 'fa-solid fa-fence', 'title' => 'Treppengeländer erneuern', 'description' => 'Edelstahl, Glas, Holz oder Schmiedeeisen – wir montieren Ihr neues Geländer.', 'price' => '150 – 400 €/lfm']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-hard-hat', 'name' => 'Betontreppe sanieren'],
        ['icon' => 'fa-solid fa-tree', 'name' => 'Holztreppe restaurieren'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Stufenbelag erneuern'],
        ['icon' => 'fa-solid fa-fence', 'name' => 'Treppengeländer erneuern'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Treppenanstriche'],
        ['icon' => 'fa-solid fa-volume-up', 'name' => 'Trittschalldämmung'],
        ['icon' => 'fa-solid fa-chalkboard-user', 'name' => 'Setzstufen erneuern'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Treppenbeleuchtung']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Baubora Treppensanierung – So läuft Ihre Sanierung in München ab', 'text' => 'Ihre Treppensanierung mit Baubora in München: Beratung, Besichtigung, Konzept, Angebot, Materialauswahl, Sanierung, Übergabe – alles aus einer Hand. Sie haben einen festen Bauleiter.'],
        ['title' => 'Wann ist eine Treppensanierung notwendig?', 'text' => 'Typische Warnsignale: Knarrende oder quietschende Stufen, Risse oder Abplatzungen bei Betontreppen, Verfärbungen oder Fäulnis bei Holztreppen, wackeliges oder rostendes Geländer, abgenutzte oder lose Beläge, unsichere Stufenkanten. Baubora prüft Ihre Treppe kostenlos.'],
        ['title' => 'Baubora – Ihre Wahl für Treppensanierung in München', 'text' => 'Baubora steht für Qualität, Transparenz und Termintreue. Über 15 Jahre Erfahrung, 200+ sanierte Treppen, Festpreisgarantie – überzeugen Sie sich selbst. Wir koordinieren alle Gewerke aus einer Hand.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Kostenlose Erstberatung', 'description' => 'Wir besprechen Ihre Wünsche, das Material Ihrer Treppe und erste Ideen.'],
        ['title' => 'Vor-Ort-Besichtigung', 'description' => 'Wir analysieren den Zustand Ihrer Treppe, prüfen Statik, Stufen, Geländer und Beläge.'],
        ['title' => 'Sanierungskonzept & Angebot', 'description' => 'Sie erhalten einen detaillierten Plan mit allen Maßnahmen und transparenten Kosten.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen Sie Beläge, Farben, Geländerdesigns oder Beleuchtung aus.'],
        ['title' => 'Professionelle Ausführung', 'description' => 'Unsere Fachkräfte sanieren Ihre Treppe sauber, sicher und termingerecht.'],
        ['title' => 'Abnahme & Übergabe', 'description' => 'Wir prüfen gemeinsam das Ergebnis – Ihre Treppe ist sicher und schön.']
    ],
    
    'process_steps_title' => 'Ihre Treppensanierung mit Baubora in 6 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange dauert eine Treppensanierung in München?', 'answer' => 'Bei Baubora 3-10 Tage. Oberflächenbehandlung (Schleifen, Versiegeln) 2-3 Tage, umfangreiche Reparaturen 5-10 Tage.'],
        ['question' => 'Was kostet eine Treppensanierung in München?', 'answer' => '80-350 €/Stufe je nach Umfang. Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Kann ich meine Treppe während der Sanierung nutzen?', 'answer' => 'Während der Trocknungs- und Aushärtezeiten ist die Treppe gesperrt. Baubora informiert Sie rechtzeitig.'],
        ['question' => 'Wie kann ich knarrende Holztreppen beheben?', 'answer' => 'Baubora untersucht die Ursache (lose Schrauben, trockenes Holz, nachgebende Unterkonstruktion) und behebt sie professionell.'],
        ['question' => 'Sanieren Sie auch Treppen in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat Erfahrung mit Treppen in Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Treppensanierung in München',
    
    // CTA
    'cta_title' => 'Ihre Treppensanierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Über 200 zufriedene Kunden vertrauen uns.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="treppensanierung-page">', $html);
echo $html;
?>