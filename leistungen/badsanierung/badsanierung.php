<?php
// badsanierung/badsanierung.php
// Badsanierung München - Professionelle Sanierung

$serviceData = [
    'slug' => 'badsanierung',
    'short_name' => 'Badsanierung',
    'service_type' => 'sanierung',
    
    // SEO optimiert
    'title' => 'Badsanierung München | Baubora - Ihr Experte für Bad Sanierung',
    'description' => '✅ 15+ Jahre Erfahrung ✅ 450+ sanierte Bäder ✅ Festpreisgarantie ✅ Kostenlose 3D-Planung. Jetzt Ihr Traumbad in München sanieren lassen - Baubora Ihr Partner.',
    'keywords' => 'Badsanierung München, Bad Sanierung München, Badezimmer Sanierung München, Badumbau München, barrierefreies Bad München, Luxusbad München, KfW Förderung Bad München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/badsanierung-og.jpg',
    'hero_image' => 'assets/referenzen/badsanierung-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-bath',
    'badge_text' => 'Badsanierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ihr Bad in München verdient das Beste. Baubora verwandelt Ihr Badezimmer in eine moderne Wohlfühloase – mit hochwertigen Materialien, präziser Planung und transparenter Festpreisgarantie. Über 450 Kunden in München vertrauen uns bereits.',
    
    // Calculator
    'calculator_link' => '/badsanierung-kostenrechner.php',
    'calculator_text' => 'Badsanierung Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '450+ Bäder', 'label' => 'Saniert in München'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '7-14 Tage', 'label' => 'Sanierungsdauer'],
        ['icon' => 'fa-solid fa-hand-holding-euro', 'value' => 'bis 4.000€', 'label' => 'KfW-Förderung'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihr Bad – Drei Wege',
        'title' => '<span>Badsanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrem Traumbad in München. Ob Sanierung, Renovierung oder Modernisierung – wir finden die optimale Lösung für Ihr Badezimmer.',
        'cards' => [
            ['title' => 'Badsanierung', 'url' => '/badsanierung/badsanierung.php', 'icon' => 'fa-solid fa-screwdriver-wrench', 'description' => 'Professionelle Sanierung in München – Schäden beseitigen, Werte erhalten.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Badrenovierung', 'url' => '/badsanierung/badrenovierung.php', 'icon' => 'fa-solid fa-paint-roller', 'description' => 'Optische Auffrischung für Ihr Bad in München – schnell & sauber.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Badmodernisierung', 'url' => '/badsanierung/badmodernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Smarte Technik für Ihr Bad in München – zukunftssicher & effizient.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Badsanierung München – Unsere Referenzen',
    'gallery_description' => 'Sehen Sie sich erfolgreiche Badsanierungen von Baubora in München an. Echte Projekte, zufriedene Kunden.',
    'gallery_images' => [
        ['url' => '/assets/referenzen/bad-sanierung-1.jpg', 'alt' => 'Badsanierung München Schwabing - Modernes Bad mit Naturstein', 'caption' => 'Badsanierung in Schwabing – Helle Fliesen, bodentiefe Dusche'],
        ['url' => '/assets/referenzen/bad-sanierung-2.jpg', 'alt' => 'Barrierefreies Bad München Sendling - DIN 18040', 'caption' => 'Barrierefreies Bad in Sendling – Bodengleiche Dusche'],
        ['url' => '/assets/referenzen/bad-sanierung-3.jpg', 'alt' => 'Luxusbad München Bogenhausen - Whirlpool', 'caption' => 'Luxusbad in Bogenhausen – Whirlpool & Designer-Armaturen'],
        ['url' => '/assets/referenzen/bad-sanierung-4.jpg', 'alt' => 'Kleine Badsanierung München Haidhausen - 4m²', 'caption' => 'Kleine Badsanierung in Haidhausen – Optimiert auf 4m²'],
        ['url' => '/assets/referenzen/bad-sanierung-5.jpg', 'alt' => 'Familienbad München Pasing - Kindergerecht', 'caption' => 'Familienbad in Pasing – Kindergerecht mit Dusche & Wanne'],
        ['url' => '/assets/referenzen/bad-sanierung-6.jpg', 'alt' => 'Designer Bad München Maxvorstadt - Schwarze Armaturen', 'caption' => 'Designer Bad in Maxvorstadt – Schwarze Armaturen, Marmorfliesen']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile für Ihre Badsanierung in München',
    'benefits_description' => 'Wir machen Ihr Traumbad wahr – stressfrei, sauber und termingerecht. Ihr Partner in München.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-laptop', 'title' => 'Kostenlose 3D-Planung', 'description' => 'Sehen Sie Ihr neues Bad vor Baubeginn – fotorealistisch & kostenlos.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Festpreisgarantie', 'description' => 'Keine versteckten Kosten – transparent kalkuliert & garantiert.'],
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für alle Gewerke – spart Zeit & Nerven.'],
        ['icon' => 'fa-solid fa-clock', 'title' => 'Termintreu & sauber', 'description' => 'Pünktliche Fertigstellung & saubere Baustelle in München.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'KfW-Förderberatung', 'description' => 'Wir holen das Beste aus Ihrer Förderung für Sie raus.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanitärarbeiten – für Ihre Sicherheit bei Baubora.']
    ],
    
    // Intro
    'intro_title' => 'Baubora – Ihre Badsanierung in München seit 2010',
    'intro_text' => 'Baubora ist Ihr vertrauensvoller Partner für Badsanierung in München. Seit über 15 Jahren realisieren wir Traumbäder in Schwabing, Sendling, Giesing, Pasing, Bogenhausen und ganz München. Über 450 zufriedene Kunden vertrauen auf unsere transparente Festpreisgarantie, kostenlose 3D-Visualisierung und termingerechte Umsetzung. Wir begleiten Sie von der ersten Idee bis zur Schlüsselübergabe – kompetent, zuverlässig und mit Leidenschaft. Eine Badsanierung in München ist mehr als Fliesen und Armaturen. Es geht um Lebensqualität, Sicherheit und Werterhalt Ihrer Immobilie. Moderne Sanitäranlagen sparen Wasser und Energie, bodengleiche Duschen bieten Sicherheit für Jung und Alt. Baubora berät neutral ohne Verkaufsdruck und koordiniert alle Gewerke. Investieren Sie in Ihr Zuhause – wir machen es möglich!',
    
    // Sub Services
    'sub_services_title' => 'Unsere Badsanierung Leistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-bath', 'title' => 'Komplettsanierung', 'description' => 'Rundum-Sorglos-Paket für Ihr Bad in München. Demontage, Entsorgung, neue Fliesen, Sanitärobjekte, Elektroinstallation – alles aus einer Hand.', 'price' => 'ab 8.900 €'],
        ['icon' => 'fa-solid fa-wheelchair', 'title' => 'Barrierefreies Bad', 'description' => 'Mehr Sicherheit in Ihrem Münchner Bad. Bodengleiche Dusche, Haltegriffe nach DIN 18040, Türverbreiterung – mit KfW-Förderung bis 4.000€.', 'price' => 'ab 12.900 €'],
        ['icon' => 'fa-solid fa-gem', 'title' => 'Luxusbad München', 'description' => 'Wellness-Oase für Ihr Zuhause in München. Designer-Armaturen, Whirlpool, Dampfdusche, Fußbodenheizung – exklusiv von Baubora.', 'price' => 'ab 19.900 €'],
        ['icon' => 'fa-solid fa-droplet', 'title' => 'Teilsanierung', 'description' => 'Budgetfreundliche Lösung für Ihr Bad in München. Neue Fliesen plus Dusche, WC plus Waschtisch oder neue Armaturen mit Beleuchtung.', 'price' => 'ab 3.900 €']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-shower', 'name' => 'Dusche & Badewanne'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Sanitärinstallation'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Fliesenverlegung'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Badbeleuchtung'],
        ['icon' => 'fa-solid fa-draw-polygon', 'name' => 'Badmöbel'],
        ['icon' => 'fa-solid fa-universal-access', 'name' => 'Barrierefreies Bad'],
        ['icon' => 'fa-solid fa-fan', 'name' => 'Badlüftung'],
        ['icon' => 'fa-solid fa-temperature-high', 'name' => 'Fußbodenheizung'],
        ['icon' => 'fa-solid fa-water-ladder', 'name' => 'Whirlpool'],
        ['icon' => 'fa-solid fa-microchip', 'name' => 'Smart-Home'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Malerarbeiten'],
        ['icon' => 'fa-solid fa-hammer', 'name' => 'Trockenbau']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Baubora Badsanierung – So läuft Ihre Sanierung in München ab', 'text' => 'Ihre Badsanierung mit Baubora in München folgt einem bewährten 6-Schritte-Prozess. Von der Erstberatung vor Ort bis zur schlüsselfertigen Übergabe sind wir Ihr Partner. Die Sanierungsdauer beträgt 7-14 Tage für ein Standardbad (6-8m²). Alle Gewerke werden von uns koordiniert – Sie haben einen festen Bauleiter.'],
        ['title' => 'Barrierefreies Bad München – Förderung & DIN 18040', 'text' => 'Ein barrierefreies Bad in München ist eine wertvolle Investition. Die KfW fördert mit bis zu 4.000€. Baubora berät kostenlos und kümmert sich um die Antragstellung. Ihr Bad wird nach DIN 18040 umgesetzt.', 'items' => ['Bodengleiche Dusche', 'Haltegriffe nach DIN 18040', 'Türverbreiterung (min. 90cm)', 'Unterputz-Waschtisch', 'Bodenebener Zugang', 'Notrufsystem', 'Unterfahrbare Waschtische']],
        ['title' => 'Badsanierung München – Kosten & KfW-Förderung', 'text' => 'Die Kosten für Ihre Badsanierung in München mit Baubora: Standardbad (6-8m²): 8.900-15.900€, Luxusbad: 19.900-35.900€, barrierefreies Bad: 12.900-25.900€, Teilsanierung: 3.900-9.900€. KfW-Förderung bis 4.000€ möglich.', 'items' => ['Standardbad: 8.900-15.900€', 'Luxusbad: 19.900-35.900€', 'Barrierefrei: 12.900-25.900€', 'Teilsanierung: 3.900-9.900€', 'KfW-Förderung bis 4.000€']],
        ['title' => 'Baubora – Ihre Wahl für Badsanierung in München', 'text' => 'Baubora steht für Qualität, Transparenz und Termintreue in München. Über 15 Jahre Erfahrung, 450+ sanierte Bäder, Festpreisgarantie, kostenlose 3D-Visualisierung – überzeugen Sie sich selbst.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Kostenlose Erstberatung', 'description' => 'Wir besuchen Sie in München, besprechen Wünsche & Budget.'],
        ['title' => 'Kostenlose 3D-Planung', 'description' => 'Sie erhalten eine fotorealistische 3D-Visualisierung.'],
        ['title' => 'Festpreisangebot', 'description' => 'Transparentes Angebot ohne versteckte Kosten.'],
        ['title' => 'Demontage & Vorbereitung', 'description' => 'Alte Fliesen & Objekte werden fachgerecht entfernt.'],
        ['title' => 'Fachgerechte Installation', 'description' => 'Fliesen, Sanitär, Elektrik – alles aus einer Hand.'],
        ['title' => 'Abnahme & Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Badsanierung mit Baubora in 6 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange dauert eine Badsanierung in München?', 'answer' => 'Bei Baubora dauert eine Badsanierung 7-14 Tage. Wir halten Termine ein und informieren Sie täglich.'],
        ['question' => 'Was kostet eine Badsanierung in München?', 'answer' => '8.900-15.900€ für ein Standardbad. Baubora erstellt Ihnen ein Festpreisangebot – kostenlos.'],
        ['question' => 'Gibt es Förderungen für Badsanierung?', 'answer' => 'Ja, KfW fördert barrierefreie Bäder mit bis zu 4.000€. Baubora berät kostenlos.'],
        ['question' => 'Ist die 3D-Planung wirklich kostenlos?', 'answer' => 'Ja, Baubora bietet Ihnen eine fotorealistische 3D-Visualisierung kostenlos an.'],
        ['question' => 'Welche Marken verwendet Baubora?', 'answer' => 'Duravit, Villeroy & Boch, Hansgrohe, Grohe und viele mehr.'],
        ['question' => 'Gibt es Garantie?', 'answer' => 'Ja, Baubora gibt 5 Jahre Garantie auf alle Sanitärarbeiten.'],
        ['question' => 'Sanieren Sie auch in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat Erfahrung mit Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Badsanierung in München',
    
    // CTA
    'cta_title' => 'Ihre Badsanierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Wir zeigen Ihnen Ihr Traumbad in 3D – bevor es gebaut wird. Über 450 Kunden vertrauen uns.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="badsanierung-page">', $html);
echo $html;
?>