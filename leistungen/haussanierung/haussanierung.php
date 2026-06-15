<?php
// haussanierung/haussanierung.php
// Haussanierung München - Professionelle Sanierung

$serviceData = [
    'slug' => 'haussanierung',
    'short_name' => 'Haussanierung',
    'service_type' => 'sanierung', // sanierung, renovierung, modernisierung
    
    // SEO
    'title' => 'Haussanierung München - Professionelle Sanierung | Baubora',
    'description' => '✅ Professionelle Haussanierung in München ✅ Komplettsanierung ✅ Teilsanierung ✅ Kernsanierung ✅ Energetische Sanierung ✅ Festpreisgarantie. Jetzt Ihr Haus in München sanieren lassen!',
    'keywords' => 'Haussanierung München, Haus sanieren München, Hausmodernisierung München, Altbausanierung München, Komplettsanierung Haus, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/haussanierung-og.jpg',
    'hero_image' => 'assets/referenzen/haussanierung-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-house-chimney',
    'badge_text' => 'Haussanierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ihr Haus in München verdient das Beste. Baubora saniert Ihr Haus komplett oder teilweise – von der Altbausanierung bis zur energetischen Modernisierung. Über 300 zufriedene Kunden vertrauen uns.',
    
    // Calculator
    'calculator_link' => '/haussanierung-kostenrechner.php',
    'calculator_text' => 'Haussanierung Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '300+', 'label' => 'Sanierte Häuser'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '8-16 Wochen', 'label' => 'Sanierungsdauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihr Haus – Drei Wege',
        'title' => '<span>Haussanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrem perfekten Haus in München. Ob Sanierung, Renovierung oder Modernisierung – wir finden die optimale Lösung.',
        'cards' => [
            ['title' => 'Haussanierung', 'url' => '/haussanierung/haussanierung.php', 'icon' => 'fa-solid fa-hammer', 'description' => 'Professionelle Sanierung in München – Beseitigung von Schäden und Mängeln an der Bausubstanz.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Hausrenovierung', 'url' => '/haussanierung/hausrenovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Aufwertung Ihres Hauses in München – neue Farben, moderne Oberflächen.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Hausmodernisierung', 'url' => '/haussanierung/hausmodernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen für Ihr Haus in München – Smart-Home, energiesparende Technik.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Haussanierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Haussanierungen von Baubora in München. Qualität die man sieht.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/haussanierung-1.jpg', 'alt' => 'Haussanierung München Schwabing - Fassade', 'caption' => 'Haussanierung in Schwabing – Fassadenmodernisierung'],
        ['url' => 'assets/referenzen/haussanierung-2.jpg', 'alt' => 'Komplettsanierung München Sendling - Einfamilienhaus', 'caption' => 'Komplettsanierung in Sendling – Einfamilienhaus'],
        ['url' => 'assets/referenzen/haussanierung-3.jpg', 'alt' => 'Altbausanierung München Haidhausen - Charakter', 'caption' => 'Altbausanierung in Haidhausen – Charakter erhalten']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile für Ihre Haussanierung in München',
    'benefits_description' => 'Wir machen Ihr Haus fit für die Zukunft – sicher, energieeffizient, modern und wertbeständig.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für alle Gewerke – von der Fassade bis zum Keller.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Festpreisgarantie', 'description' => 'Keine versteckten Kosten – transparent kalkuliert & garantiert.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Energieeffizienz', 'description' => 'Bis zu 70% Energiekostenersparnis durch moderne Dämmung.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Förderberatung', 'description' => 'KfW & BAFA Fördermittel optimal nutzen.'],
        ['icon' => 'fa-solid fa-building', 'title' => 'Bauleitung vor Ort', 'description' => 'Persönlicher Projektleiter für maximale Qualität.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Haussanierung in München seit über 15 Jahren',
    'intro_text' => 'Eine professionelle Haussanierung mit Baubora in München schützt Ihre Investition und steigert den Wert Ihrer Immobilie. Wir prüfen Dach, Fassade, Keller, Leitungen, Heizung und Bausubstanz – und sanieren fachgerecht. Über 300 zufriedene Kunden vertrauen auf unsere transparente Festpreisgarantie. Von der ersten Beratung bis zur schlüsselfertigen Übergabe – kompetent & zuverlässig.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Haussanierung Leistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-puzzle-piece', 'title' => 'Teilsanierung', 'description' => 'Gezielte Sanierung einzelner Bereiche – Bad, Dach, Fassade, Keller, Fenster, Heizung. Ideal bei begrenztem Budget.', 'price' => '100 – 800 €/m²'],
        ['icon' => 'fa-solid fa-house-circle-check', 'title' => 'Komplettsanierung', 'description' => 'Das ganze Haus rundum erneuern – von der Elektrik bis zur Fassade. Alles aus einer Hand.', 'price' => '500 – 1.500 €/m²'],
        ['icon' => 'fa-solid fa-building', 'title' => 'Kernsanierung', 'description' => 'Komplette Entkernung und Neuaufbau – für eine völlig neue Raumaufteilung und moderne Haustechnik.', 'price' => '800 – 2.000 €/m²'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Energetische Sanierung', 'description' => 'Dämmung, Fenstertausch, Wärmepumpe – für niedrigere Heizkosten und KfW-Förderung.', 'price' => 'nach Bedarf']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Renovierung'],
        ['icon' => 'fa-solid fa-screwdriver-wrench', 'name' => 'Sanierung'],
        ['icon' => 'fa-solid fa-house-chimney', 'name' => 'Modernisierung'],
        ['icon' => 'fa-solid fa-fill-drip', 'name' => 'Fassadensanierung'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Kellersanierung'],
        ['icon' => 'fa-solid fa-home', 'name' => 'Dachsanierung'],
        ['icon' => 'fa-solid fa-temperature-high', 'name' => 'Heizungsmodernisierung'],
        ['icon' => 'fa-solid fa-bolt', 'name' => 'Elektrosanierung'],
        ['icon' => 'fa-solid fa-window-maximize', 'name' => 'Fenstertausch'],
        ['icon' => 'fa-solid fa-leaf', 'name' => 'Energetische Sanierung'],
        ['icon' => 'fa-solid fa-microchip', 'name' => 'Smart-Home'],
        ['icon' => 'fa-solid fa-shield', 'name' => '5 Jahre Garantie'],
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Baubora Haussanierung – So läuft Ihre Sanierung in München ab', 'text' => 'Ihre Haussanierung mit Baubora in München folgt einem bewährten 8-Schritte-Prozess: Beratung, Besichtigung, Analyse, Konzept, Förderberatung, Demontage, Sanierung, Übergabe – alles aus einer Hand. Sie haben einen festen Bauleiter.'],
        ['title' => 'Wann reicht eine Renovierung aus?', 'text' => 'Eine Renovierung ist sinnvoll, wenn das Haus technisch intakt ist, aber optisch nicht mehr zeitgemäß wirkt. Typische Beispiele sind vergilbte Wände, abgenutzte Bodenbeläge oder alte Innentüren. Baubora berät Sie neutral.'],
        ['title' => 'Wann ist eine echte Sanierung notwendig?', 'text' => 'Eine Sanierung wird notwendig, wenn technische, funktionale oder bauliche Probleme vorliegen: Feuchtigkeit im Keller, veraltete Elektroinstallationen, alte Sanitäranschlüsse oder ein undichtes Dach. Dann reicht reine Kosmetik nicht aus.'],
        ['title' => 'Baubora – Ihre Wahl für Haussanierung in München', 'text' => 'Baubora steht für Qualität, Transparenz und Termintreue. Über 15 Jahre Erfahrung, 300+ sanierte Häuser, Festpreisgarantie – überzeugen Sie sich selbst. Wir koordinieren alle Gewerke aus einer Hand.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Kostenlose Erstberatung', 'description' => 'Wir besprechen Ihre Ziele, den Zustand des Hauses, Ihr Budget.'],
        ['title' => 'Vor-Ort-Besichtigung', 'description' => 'Wir prüfen Dach, Fassade, Keller, Leitungen und Heizung.'],
        ['title' => 'Analyse & Empfehlung', 'description' => 'Wir klären, ob Renovierung oder Sanierung notwendig ist.'],
        ['title' => 'Sanierungskonzept', 'description' => 'Sie erhalten ein individuelles Konzept mit transparenten Kosten.'],
        ['title' => 'Förderberatung', 'description' => 'Wir prüfen KfW- und BAFA-Fördermöglichkeiten.'],
        ['title' => 'Demontage & Vorbereitung', 'description' => 'Alte Bauteile werden fachgerecht entfernt.'],
        ['title' => 'Sanierung & Modernisierung', 'description' => 'Professionelle Umsetzung – sauber & termingerecht.'],
        ['title' => 'Abnahme & Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Haussanierung mit Baubora in 8 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange dauert eine Haussanierung in München?', 'answer' => 'Bei Baubora 8-16 Wochen, abhängig vom Umfang. Teilsanierung 4-8 Wochen.'],
        ['question' => 'Was kostet eine Haussanierung in München?', 'answer' => '100-2.000€/m² je nach Umfang. Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Kann ich während der Sanierung im Haus wohnen bleiben?', 'answer' => 'Bei Teilsanierung oft möglich. Bei Kernsanierung empfehlen wir Auszug.'],
        ['question' => 'Gibt es Förderungen für die Haussanierung?', 'answer' => 'Ja, für energetische Sanierung gibt es KfW- und BAFA-Förderung. Baubora berät kostenlos.'],
        ['question' => 'Sanieren Sie auch Altbauten in München?', 'answer' => 'Ja, Baubora hat Erfahrung mit Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Haussanierung in München',
    
    // CTA
    'cta_title' => 'Ihre Haussanierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Über 300 zufriedene Kunden vertrauen uns.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="haussanierung-page">', $html);
echo $html;
?>