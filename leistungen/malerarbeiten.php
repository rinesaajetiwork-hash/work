<?php
// malerarbeiten.php
// Malerarbeiten München - Professionelle Malerleistungen

$serviceData = [
    'slug' => 'malerarbeiten',
    'short_name' => 'Malerarbeiten',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Malerarbeiten in München - Professionelle Malerleistungen | Baubora',
    'description' => '✅ Professionelle Malerarbeiten in München ✅ Wände streichen ✅ Tapezieren ✅ Putzarbeiten ✅ Fassadenanstriche ✅ Qualität zum Festpreis.',
    'keywords' => 'Malerarbeiten München, Maler München, Wände streichen München, Tapezieren München, Putzarbeiten München, Baubora München',

    'og_image' => 'assets/og/malerarbeiten1.png',
    'hero_image' => '/public/assets/referenzen/malerarbeiten1.png',

    'badge_icon' => 'fa-solid fa-paint-roller',
    'badge_text' => 'Malerarbeiten München | Seit 2010 Ihr Partner',
    'hero_title' => 'Malerarbeiten in München – Perfekte Oberflächen für Ihr Zuhause',
    'hero_description' => 'Ob Neubau, Renovierung oder Modernisierung – wir verleihen Ihren Wänden und Decken den perfekten Anstrich. Qualität, Sauberkeit und termingerechte Umsetzung sind unsere Stärke. Über 800 zufriedene Kunden in München vertrauen uns.',

    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung in München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '800+', 'label' => 'Zufriedene Kunden'],
        ['icon' => 'fa-solid fa-paint-roller', 'value' => '50.000+ m²', 'label' => 'Gestrichene Fläche'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihre Malerarbeiten – Drei Wege',
        'title' => '<span>Malerarbeiten München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihre Malerarbeiten. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist – abhängig vom Zustand Ihrer Wände und Ihren Wünschen.',
        'cards' => [
            [
                'title' => 'Malerarbeiten Sanierung',
                'url' => '/public/leistungen/malerarbeiten/malerarbeiten-sanierung.php',
                'icon' => 'fa-solid fa-paint-roller',
                'description' => 'Professionelle Malerarbeiten – Untergrundvorbereitung, Spachtelung, Grundierung, Anstrich. Für eine makellose, langlebige Oberfläche.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Malerarbeiten Renovierung',
                'url' => '/public/leistungen/malerarbeiten/malerarbeiten-renovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Auffrischung – neue Farben, frische Tapeten, moderne Akzente. Für mehr Wohlfühlatmosphäre.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Malerarbeiten Modernisierung',
                'url' => '/public/leistungen/malerarbeiten/malerarbeiten-modernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Moderne Lösungen – Effektfarben, Strukturputze, hochwertige Beschichtungen, smarte Farbkonzepte.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile bei Malerarbeiten in München',
    'benefits_description' => 'Wir machen Ihre Räume schöner – mit hochwertigen Materialien, sauberer Ausführung und fairen Preisen.',

    'benefits' => [
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Saubere Ausführung', 'description' => 'Wir arbeiten sauber und schützen Ihre Möbel und Böden professionell ab.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Farbberatung', 'description' => 'Professionelle Beratung bei der Farb- und Materialauswahl – kein Risiko.'],
        ['icon' => 'fa-solid fa-gauge-high', 'title' => 'Termintreue', 'description' => 'Pünktliche Fertigstellung nach Plan – wir halten unsere Versprechen.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Festpreisgarantie', 'description' => 'Transparente Kosten ohne böse Überraschungen – was wir versprechen, halten wir.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Wertsteigerung', 'description' => 'Professionelle Malerarbeiten steigern den Wert Ihrer Immobilie in München.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Malerarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Wände & Decken streichen'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Tapezieren'],
        ['icon' => 'fa-solid fa-brush', 'name' => 'Putzarbeiten'],
        ['icon' => 'fa-solid fa-fill-drip', 'name' => 'Spachtelarbeiten'],
        ['icon' => 'fa-solid fa-palette', 'name' => 'Farbberatung'],
        ['icon' => 'fa-solid fa-building', 'name' => 'Fassadenanstriche'],
        ['icon' => 'fa-solid fa-tree', 'name' => 'Lackierarbeiten (Holz, Metall)'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Keller- & Garagenanstriche'],
    ],

    'sub_services_title' => 'Unsere Malerleistungen in München im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-paint-roller',
            'title' => 'Wände & Decken streichen',
            'description' => '<strong>Professionelle Wand- und Deckenanstriche in München – Für makellose Oberflächen</strong><br><br>Wir streichen Wände und Decken in Wohnungen, Häusern, Büros und Gewerberäumen. Ein frischer Anstrich verwandelt jeden Raum.<br><br><strong>Leistungen:</strong><br>• Untergrundvorbereitung (Schleifen, Spachteln, Grundieren)<br>• Ausbesserung von Rissen und Löchern<br>• Decken- und Wandanstrich in allen Farben<br>• Silikat-, Dispersions- oder Kalkfarben<br>• Strukturputze und Edelputze<br>• Farbtonberatung und Musterflächen<br><br><strong>Vorteile:</strong><br>✓ Streifenfrei und gleichmäßig<br>✓ Hochwertige, langlebige Farben<br>✓ Saubere Abklebearbeiten',
            'price' => '15 – 35 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-border-all',
            'title' => 'Tapezieren',
            'description' => '<strong>Professionelles Tapezieren in München – Perfekte Bahnen für Ihr Zuhause</strong><br><br>Ob klassische Raufaser, edle Vliestapete oder moderne Fototapete – wir tapezieren fachgerecht. Eine neue Tapete kann Wunder bewirken.<br><br><strong>Tapetenarten:</strong><br>• Raufasertapete (klassisch und robust)<br>• Vliestapete (einfach zu verarbeiten, atmungsaktiv)<br>• Glasvliestapete (besonders robust, überstreichbar)<br>• Strukturtapete (für individuelle Optik)<br>• Fototapete (individuell gestaltbar)<br><br><strong>Vorteile:</strong><br>✓ Stoßfrei und blasenfrei verarbeitet<br>✓ Fachgerechte Untergrundvorbereitung<br>✓ Sauberes Abkleben',
            'price' => '20 – 50 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-brush',
            'title' => 'Putzarbeiten',
            'description' => '<strong>Professionelle Putzarbeiten in München – Der perfekte Untergrund für jeden Anstrich</strong><br><br>Ein glatter, ebener Untergrund ist die Basis für perfekte Malerarbeiten. Wir schaffen die perfekte Grundlage.<br><br><strong>Putzarten:</strong><br>• Glattputz (für moderne, ebene Oberflächen)<br>• Maschinengrundputz (günstig und effizient)<br>• Handputz (für kleinere Flächen und Reparaturen)<br>• Sanierputz (bei Feuchtigkeitsproblemen)<br>• Lehmputz (für ein gesundes Raumklima)<br><br><strong>Vorteile:</strong><br>✓ Ebene, glatte Oberflächen<br>✓ Rissfreie Ausführung<br>✓ Ideal als Grundlage für Tapeten oder Farbe',
            'price' => '30 – 80 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-fill-drip',
            'title' => 'Spachtelarbeiten',
            'description' => '<strong>Professionelle Spachtelarbeiten in München – Perfekte Vorbereitung für Ihre Wände</strong><br><br>Spachtelarbeiten sind die Grundlage für perfekte Malerarbeiten. Wir schaffen ebene, glatte Flächen für ein makelloses Ergebnis.<br><br><strong>Unsere Spachtelarbeiten:</strong><br>• Ausbesserung von Rissen und Löchern<br>• Grob- und Feinspachtelung<br>• Q4-Oberfläche (höchste Qualitätsstufe)<br>• Trockenbauverspachtelung<br>• Sanierung von Altputz<br><br><strong>Vorteile:</strong><br>✓ Ebene, glatte Oberflächen<br>✓ Perfekte Basis für Tapeten oder Farbe<br>✓ Langlebiges Ergebnis',
            'price' => '30 – 60 €/m²'
        ],
    ],

    'intro_title' => 'Malerarbeiten in München – Perfekte Oberflächen für Ihr Zuhause',
    'intro_text' => 'Ein frischer Anstrich oder eine neue Tapete können einen Raum komplett verwandeln. Doch die Qualität der Malerarbeiten entscheidet über das Endergebnis. Nur ein fachgerecht vorbereiteter Untergrund, hochwertige Materialien und saubere Ausführung sorgen für ein makelloses, langlebiges Ergebnis. Unsere Maler in München bringen die nötige Erfahrung und das handwerkliche Geschick mit, um Ihre Räume in neuem Glanz erstrahlen zu lassen. Über 800 zufriedene Kunden vertrauen auf Baubora.',

    'content_sections' => [
        [
            'title' => 'Die richtige Farbauswahl für Ihre Räume in München',
            'text' => 'Die Wahl der richtigen Farbe ist entscheidend für die Wirkung eines Raumes. Baubora berät Sie professionell:',
            'items' => [
                'Weiße Töne – zeitlos, hellt Räume optisch auf, ideal für kleine oder dunkle Räume',
                'Pastelltöne – sanft, beruhigend, perfekt für Schlaf- und Wohnzimmer',
                'Kräftige Akzentfarben – setzt Highlights, ideal für eine Wand als Gestaltungselement',
                'Erdtöne – warm, gemütlich, perfekt für Wohn- und Esszimmer',
                'Kühle Blautöne – frisch, modern, ideal für Bäder oder Arbeitszimmer'
            ]
        ],
        [
            'title' => 'Unser Ablauf bei Malerarbeiten in München',
            'text' => 'Wir arbeiten strukturiert und sauber, um optimale Ergebnisse zu erzielen:',
            'items' => [
                'Schutz Ihrer Möbel und Böden durch professionelle Abklebung',
                'Untergrundvorbereitung (Schleifen, Spachteln, Grundieren)',
                'Ausbesserung von Rissen, Löchern und Unebenheiten',
                'Farbtonabstimmung und ggf. Erstellung einer Musterfläche',
                'Fachgerechtes Streichen oder Tapezieren',
                'Saubere Nacharbeiten und Entfernung der Abklebung',
                'Gemeinsame Abnahme und Übergabe'
            ]
        ],
        [
            'title' => 'Warum professionelle Malerarbeiten sich lohnen',
            'text' => 'Professionelle Malerarbeiten sind eine Investition in Ihr Zuhause. Ein frischer Anstrich oder eine neue Tapete wertet Ihre Immobilie auf und schafft ein angenehmes Wohngefühl. Baubora verwendet hochwertige Materialien, arbeitet sauber und termingerecht – und gibt Ihnen 5 Jahre Garantie. Sparen Sie nicht an der Qualität – Ihr Zuhause wird es Ihnen danken.'
        ],
    ],

    'comparison_title' => 'Vergleich der Farbarten für Ihr Zuhause in München',
    'comparison' => [
        ['renovierung' => 'Dispersionsfarbe', 'sanierung' => 'Wasserbasiert, deckend', 'modernisierung' => 'Für Innenräume, auch für Feuchträume'],
        ['renovierung' => 'Silikatfarbe', 'sanierung' => 'Mineralisch, diffusionsoffen', 'modernisierung' => 'Für Feuchträume, schimmelhemmend'],
        ['renovierung' => 'Kalkfarbe', 'sanierung' => 'Natürlich, atmungsaktiv', 'modernisierung' => 'Für Altbauten, gesundes Raumklima'],
    ],

    'process_steps' => [
        ['title' => 'Beratung & Farbauswahl', 'description' => 'Wir beraten Sie zu Farben, Materialien und Techniken – kostenlos.'],
        ['title' => 'Kostenloses Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot ohne versteckte Kosten.'],
        ['title' => 'Abkleben & Schutz', 'description' => 'Wir schützen Ihre Möbel, Böden und Fenster professionell ab.'],
        ['title' => 'Untergrundvorbereitung', 'description' => 'Schleifen, Spachteln und Grundieren der Flächen – für perfekten Halt.'],
        ['title' => 'Ausführung', 'description' => 'Fachgerechtes Streichen oder Tapezieren – sauber und termingerecht.'],
        ['title' => 'Abnahme', 'description' => 'Gemeinsame Kontrolle des Ergebnisses – erst wenn Sie zufrieden sind.'],
    ],

    'pricing_title' => 'Was kosten Malerarbeiten in München?',
    'pricing_description' => 'Die Kosten hängen von Fläche, Untergrund, Material und gewünschter Qualität ab.',

    'pricing' => [
        ['service' => 'Wandanstrich (einfach)', 'price' => '15 – 25 €/m²', 'details' => 'Inkl. Material und einfacher Untergrundvorbereitung'],
        ['service' => 'Wandanstrich (hochwertig)', 'price' => '25 – 40 €/m²', 'details' => 'Mit Spachtelung und hochwertigen Farben'],
        ['service' => 'Deckenanstrich', 'price' => '20 – 35 €/m²', 'details' => 'Aufwändiger als Wandanstrich'],
        ['service' => 'Raufasertapezieren', 'price' => '20 – 35 €/m²', 'details' => 'Inkl. Material und Einkleisterung'],
        ['service' => 'Vliestapezieren', 'price' => '25 – 45 €/m²', 'details' => 'Inkl. Material und Verarbeitung'],
        ['service' => 'Spachtelarbeiten', 'price' => '30 – 60 €/m²', 'details' => 'Je nach Untergrund und gewünschter Qualität'],
    ],

    'pricing_note' => 'Die genannten Preise sind Richtwerte. Nach einer Besichtigung erhalten Sie ein detailliertes Festpreisangebot.',

    'faqs' => [
        ['question' => 'Wie lange dauern Malerarbeiten für eine 70m² Wohnung in München?', 'answer' => 'Eine komplette Renovierung einer 70m² Wohnung (Wände und Decken) dauert je nach Zustand 3-7 Tage. Bei zusätzlichen Spachtelarbeiten oder Tapezierungen kann es etwas länger dauern. Baubora erstellt Ihnen einen realistischen Zeitplan.'],
        ['question' => 'Welche Farbe ist die richtige für mein Schlafzimmer?', 'answer' => 'Für das Schlafzimmer empfehlen wir beruhigende, warme Töne wie Beige, Hellgrau oder sanfte Pastelltöne. Kräftige Farben wirken oft zu aufdringlich. Baubora berät Sie gerne individuell.'],
        ['question' => 'Muss ich vor den Malerarbeiten meine Möbel ausräumen?', 'answer' => 'Nein, Baubora schützt Ihre Möbel professionell mit Folien ab und rückt sie bei Bedarf in die Raummitte. Sie müssen nichts ausräumen – wir kümmern uns um alles.'],
        ['question' => 'Wie oft sollte man in München streichen?', 'answer' => 'In Wohnräumen empfiehlt sich ein neuer Anstrich alle 5-8 Jahre. In stark genutzten Räumen wie Fluren, Kinderzimmern oder Küchen kann eine häufigere Auffrischung sinnvoll sein (alle 3-5 Jahre).'],
        ['question' => 'Kann ich über meine alte Tapete streichen?', 'answer' => 'Das ist nicht immer empfehlenswert. Alte Tapeten können sich lösen oder Blasen werfen. Baubora prüft den Untergrund und empfiehlt Ihnen die beste Vorgehensweise. Oft ist ein Überstreichen möglich, manchmal ist ein Tapetenwechsel sinnvoller.'],
        ['question' => 'Wie trocknet Farbe am schnellsten?', 'answer' => 'Gute Belüftung (Stoßlüften), moderate Raumtemperatur (18-22°C) und nicht zu hohe Luftfeuchtigkeit fördern die Trocknung. Heizlüfter können die Trocknung beschleunigen, sollten aber nicht direkt auf frisch gestrichene Flächen gerichtet werden.'],
        ['question' => 'Machen Sie auch Malerarbeiten in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat umfangreiche Erfahrung mit Malerarbeiten in Altbauten in ganz München (Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing). Besonders bei Altbauten sind professionelle Untergrundvorbereitung und die richtige Farbwahl wichtig.'],
    ],

    'faqs_title' => 'Häufige Fragen zu Malerarbeiten in München',

    'gallery_title' => 'Malerarbeiten München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/malerarbeiten1.png', 'alt' => 'Wandanstrich vorher nachher München', 'caption' => 'Wandanstrich in München – Vorher/Nachher'],
        ['url' => 'assets/referenzen/malerarbeiten2.png', 'alt' => 'Tapezieren einer Wand München', 'caption' => 'Tapezieren in München – Professionelle Ausführung'],
        ['url' => 'assets/referenzen/malerarbeiten3.png', 'alt' => 'Deckenanstrich München', 'caption' => 'Deckenanstrich in München – Makelloses Ergebnis'],
    ],

    'service_areas_title' => 'Unsere Servicegebiete für Malerarbeiten in München',
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Frischer Anstrich für Ihr Zuhause in München?',
    'cta_text' => 'Vereinbaren Sie einen Termin für ein unverbindliches Beratungsgespräch. Baubora erstellt Ihnen ein transparentes Festpreisangebot. Über 800 zufriedene Kunden vertrauen uns bereits.',
    'cta_button' => 'Jetzt Angebot anfragen',
    
    'calculator_link' => '/malerarbeiten-kostenrechner.php',
    'calculator_text' => 'Malerarbeiten Kostenrechner',
];

include __DIR__ . '/service-template.php';
?>