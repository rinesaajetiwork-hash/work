<?php
// rohrbruch.php
// Rohrbruch Sanierung München - Professionelle Rohrreparatur & Leckageortung

$serviceData = [
    'slug' => 'rohrbruch',
    'short_name' => 'Rohrbruch Sanierung',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Rohrbruch Sanierung - Professionelle Rohrreparatur & Leckageortung | Baubora',
    'description' => '✅ Professionelle Rohrbruch Sanierung in München ✅ 24h Notdienst ✅ Leckageortung ✅ Rohrreparatur ✅ Wasserschadensanierung ✅ Versicherungsabwicklung.',
    'keywords' => 'Rohrbruch Sanierung München, Rohrreparatur München, Leckageortung München, Rohrbruch München, Wasserrohrbruch München, Baubora München',

    'og_image' => 'assets/og/rohrbruch1.png',
    'hero_image' => '/public/assets/referenzen/rohrbruch1.png',

    'badge_icon' => 'fa-solid fa-bolt',
    'badge_text' => 'Rohrbruch Sanierung | 24h Notdienst München',
    'hero_title' => 'Rohrbruch Sanierung – Schnelle Hilfe bei Wasserrohrbruch',
    'hero_description' => 'Ein Rohrbruch ist ein Notfall. Wir orten die Leckage präzise, reparieren das beschädigte Rohr und sanieren alle Wasserschäden – 24 Stunden am Tag. Über 300 erfolgreich reparierte Rohrbrüche in München.',

    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '24/7', 'label' => 'Notdienst München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '300+', 'label' => 'Reparierte Rohrbrüche'],
        ['icon' => 'fa-solid fa-microscope', 'value' => '99%', 'label' => 'Erfolgsquote Ortung'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-bolt', 'value' => '1-3 Std.', 'label' => 'Reaktionszeit'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihr Rohrbruch – Drei Wege',
        'title' => '<span>Rohrbruch Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihren Rohrbruch. Wir helfen Ihnen schnell, professionell und zuverlässig – mit 24h Notdienst in München.',
        'cards' => [
            [
                'title' => 'Rohrbruch Sanierung',
                'url' => '/public/leistungen/rohrbruch-leckage/rohrbruch-leckage-sanierung.php',
                'icon' => 'fa-solid fa-bolt',
                'description' => 'Professionelle Rohrbruch Sanierung – Leckageortung, Rohrreparatur, Wasserschadensanierung. Für eine schnelle und vollständige Wiederherstellung.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Rohrbruch Renovierung',
                'url' => '/public/leistungen/rohrbruch-leckage/rohrbruch-leckage-renovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Wiederherstellung – Putzreparatur, Malerarbeiten, neue Bodenbeläge nach dem Wasserschaden.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Rohrbruch Modernisierung',
                'url' => '/public/leistungen/rohrbruch-leckage/rohrbruch-leckage-modernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Präventive Modernisierung – Leckagesensoren, automatische Absperrventile, moderne Rohrmaterialien für mehr Sicherheit.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile bei der Rohrbruch Sanierung in München',
    'benefits_description' => 'Wir handeln schnell, präzise und zuverlässig – von der Ortung bis zur vollständigen Sanierung.',

    'benefits' => [
        ['icon' => 'fa-solid fa-microscope', 'title' => 'Präzise Leckageortung', 'description' => 'Minimalinvasive Ortung mit modernster Technik – ohne großen Aufriss.'],
        ['icon' => 'fa-solid fa-wrench', 'title' => 'Fachgerechte Reparatur', 'description' => 'Dauerhafte Instandsetzung des beschädigten Rohrs – moderne Verbindungstechnik.'],
        ['icon' => 'fa-solid fa-fan', 'title' => 'Wasserschadensanierung', 'description' => 'Professionelle Trocknung und Wiederherstellung – alles aus einer Hand.'],
        ['icon' => 'fa-solid fa-file-signature', 'title' => 'Versicherungsabwicklung', 'description' => 'Unterstützung bei der Schadensmeldung und Abwicklung – wir kümmern uns um alles.'],
        ['icon' => 'fa-solid fa-bolt', 'title' => '24h Notdienst', 'description' => 'Rund um die Uhr erreichbar – auch an Wochenenden und Feiertagen in München.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Reparatur- und Sanierungsarbeiten – für Ihre Sicherheit.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-microscope', 'name' => 'Leckageortung'],
        ['icon' => 'fa-solid fa-wrench', 'name' => 'Rohrreparatur'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Wasserabsaugung'],
        ['icon' => 'fa-solid fa-fan', 'name' => 'Bautrocknung'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Renovierung'],
        ['icon' => 'fa-solid fa-biohazard', 'name' => 'Schimmelbekämpfung'],
        ['icon' => 'fa-solid fa-file-signature', 'name' => 'Versicherungsabwicklung'],
        ['icon' => 'fa-solid fa-chart-line', 'name' => 'Druckprüfung'],
    ],

    'sub_services_title' => 'Unsere Rohrbruch-Sanierungsleistungen in München im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-microscope',
            'title' => 'Leckageortung',
            'description' => '<strong>Moderne Leckageortung in München – Wo ist das Leck?</strong><br><br>Moderne Verfahren orten undichte Stellen präzise, ohne große Zerstörung. So finden wir das Leck schnell und gezielt.<br><br><strong>Ortungsverfahren:</strong><br>• Akustische Ortung (Horchkasten, Bodenmikrofon)<br>• Thermografie (Wärmebildkamera)<br>• Korrelation (Lärmvergleich zwischen zwei Messpunkten)<br>• Tracergasverfahren (Füllung mit Spürgas)<br>• Endoskopie (Kamerabefahrung des Rohrs)<br><br><strong>Vorteile:</strong><br>✓ Präzise Ortung ohne großen Aufriss<br>✓ Schnelle Schadensursachenfindung<br>✓ Kostengünstiger durch gezielte Reparatur',
            'price' => '150 – 500 €'
        ],
        [
            'icon' => 'fa-solid fa-wrench',
            'title' => 'Rohrreparatur',
            'description' => '<strong>Rohrreparatur in München – Schäden dauerhaft beheben</strong><br><br>Je nach Schadensbild reparieren wir das Rohr minimalinvasiv oder tauschen es aus. Wir verwenden moderne Materialien und Verbindungstechniken.<br><br><strong>Reparaturmethoden:</strong><br>• Punktuelle Reparatur mit Rohrkupplung<br>• Austausch des defekten Rohrabschnitts<br>• Schlauchlining (berührungslose Sanierung)<br>• Pressverbindungen (moderne Verbindungstechnik)<br><br><strong>Vorteile:</strong><br>✓ Dauerhafte Reparatur<br>✓ Minimalinvasive Methoden<br>✓ Fachgerechte Ausführung',
            'price' => '200 – 1.500 €'
        ],
        [
            'icon' => 'fa-solid fa-water',
            'title' => 'Wasserabsaugung',
            'description' => '<strong>Professionelle Wasserabsaugung in München – Schnelle Schadensbegrenzung</strong><br><br>Nach einem Rohrbruch ist schnelle Wasserabsaugung entscheidend, um größere Schäden zu vermeiden. Wir nutzen leistungsstarke Nasssauger und Pumpen.<br><br><strong>Unser Vorgehen:</strong><br>• Sofortige Wasserabsaugung nach Ortung<br>• Entfernung von stehendem Wasser<br>• Vorbereitung für die Trocknung<br>• Schutz von nicht betroffenen Bereichen<br><br><strong>Vorteile:</strong><br>✓ Schnelle Schadensbegrenzung<br>✓ Verhinderung von Folgeschäden<br>✓ Professionelle Geräte',
            'price' => '100 – 300 €'
        ],
        [
            'icon' => 'fa-solid fa-fan',
            'title' => 'Bautrocknung',
            'description' => '<strong>Professionelle Bautrocknung in München – Schnell und effizient</strong><br><br>Nach einem Rohrbruch ist schnelle Trocknung entscheidend, um Folgeschäden wie Schimmel oder Baufäule zu vermeiden.<br><br><strong>Trocknungsverfahren:</strong><br>• Kondensationstrocknung<br>• Adsorptionstrocknung<br>• Heißlufttrocknung<br>• Infrarottrocknung<br>• Unterdrucktrocknung<br><br><strong>Vorteile:</strong><br>✓ Reduzierung der Trocknungszeit auf Tage statt Wochen<br>✓ Vermeidung von Schimmelbildung<br>✓ Dokumentation für die Versicherung',
            'price' => '50 – 150 €/Tag'
        ],
    ],

    'intro_title' => 'Rohrbruch in München – Was tun im Notfall?',
    'intro_text' => 'Ein Rohrbruch ist ein Wasserschaden der besonderen Art. Das austretende Wasser kann innerhalb kurzer Zeit große Schäden anrichten – von durchnässten Wänden über beschädigte Böden bis hin zu Kurzschlüssen in der Elektrik. Schnelles Handeln und eine professionelle Sanierung sind entscheidend, um Folgeschäden zu vermeiden. BAUBORA ist Ihr 24h Notdienst in München für Rohrbrüche aller Art.',

    'content_sections' => [
        [
            'title' => 'Sofortmaßnahmen bei Rohrbruch in München',
            'text' => 'Bei einem akuten Rohrbruch zählt jede Minute. So handeln Sie richtig:',
            'items' => [
                'Hauptwasserhahn sofort schließen (meist im Keller oder an der Straße)',
                'Strom im betroffenen Bereich abschalten (Sicherung raus!)',
                'Wasser mit Eimer, Lappen oder Nasssauger aufnehmen',
                'Wertgegenstände und Möbel aus der Gefahrenzone bringen',
                'Alle Schäden fotografieren (für die Versicherung)',
                'Unsere 24h-Notrufnummer wählen – wir kommen sofort'
            ]
        ],
        [
            'title' => 'Mögliche Ursachen für einen Rohrbruch in München',
            'text' => 'Rohrbrüche haben verschiedene Ursachen. Die häufigsten sind:',
            'items' => [
                'Altersbedingte Materialermüdung (besonders bei alten Wasserleitungen)',
                'Frostschäden (bei unzureichend isolierten Leitungen im Außenbereich)',
                'Mechanische Beschädigungen (z.B. durch Bohr- oder Stemmarbeiten)',
                'Rost und Korrosion (bei verzinkten Stahlrohren)',
                'Hoher Wasserdruck in der Leitung',
                'Bodenbewegungen oder Setzungsrisse (bei erdverlegten Leitungen)'
            ]
        ],
        [
            'title' => 'Unser professioneller Sanierungsprozess bei Rohrbruch',
            'text' => 'Nach Ihrem Notruf starten wir umgehend mit unserer bewährten Schadensabwicklung:',
            'items' => [
                'Soforteinsatz durch unseren 24h-Notdienst in München',
                'Schadensaufnahme und Dokumentation (für Versicherung)',
                'Leckageortung mit modernster Messtechnik',
                'Fachgerechte Rohrreparatur',
                'Wasserabsaugung und Trocknungsvorbereitung',
                'Hochleistungstrocknung der betroffenen Bereiche',
                'Beseitigung von Schimmel und Bauschäden',
                'Komplette Renovierung und Instandsetzung'
            ]
        ],
    ],

    'comparison_title' => 'Rohrmaterialien im Vergleich für Ihr Haus in München',
    'comparison' => [
        ['renovierung' => 'Kupferrohr', 'sanierung' => 'Langlebig, korrosionsbeständig', 'modernisierung' => 'Teuer, aber sehr robust'],
        ['renovierung' => 'Verbundrohr', 'sanierung' => 'Flexibel, korrosionsbeständig', 'modernisierung' => 'Moderne Standardlösung'],
        ['renovierung' => 'Stahlrohr (verzinkt)', 'sanierung' => 'Ältere Bauart, rostgefährdet', 'modernisierung' => 'Sollte heute ersetzt werden'],
    ],

    'process_steps' => [
        ['title' => 'Notruf & Soforteinsatz', 'description' => '24h erreichbar – wir kommen sofort vor Ort in München.'],
        ['title' => 'Wasser abstellen', 'description' => 'Hauptwasserhahn schließen, Druck aus der Leitung nehmen.'],
        ['title' => 'Leckageortung', 'description' => 'Präzise Ortung der undichten Stelle – minimalinvasiv.'],
        ['title' => 'Rohrreparatur', 'description' => 'Fachgerechte Instandsetzung des Schadens – moderne Methoden.'],
        ['title' => 'Trocknung', 'description' => 'Hochleistungstrocknung der betroffenen Bereiche – mit täglicher Messung.'],
        ['title' => 'Wiederherstellung', 'description' => 'Renovierung und Instandsetzung der Bausubstanz – alles aus einer Hand.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie 100% zufrieden sind.'],
    ],

    'faqs' => [
        ['question' => 'Was kostet eine Rohrbruch Reparatur in München?', 'answer' => 'Die Kosten hängen von der Leckageart, dem Rohrmaterial und der Zugänglichkeit ab. Eine einfache Reparatur an einer zugänglichen Stelle kostet 200-500 €. Bei aufwendigen Ortungen oder schwer zugänglichen Leitungen können die Kosten auf 1.500 € steigen. Baubora erstellt Ihnen ein transparentes Angebot.'],
        ['question' => 'Wie erkenne ich einen Rohrbruch in der Wand?', 'answer' => 'Typische Anzeichen sind: feuchte Stellen an Wand oder Decke, abblätternde Farbe, Stockflecken, plötzlich erhöhte Wasserrechnung, rauschende Geräusche in der Leitung oder ein plötzlicher Druckabfall. Baubora kann mit seiner Messtechnik auch verdeckte Lecks orten.'],
        ['question' => 'Wer zahlt die Rohrbruch Sanierung in München?', 'answer' => 'In der Regel übernimmt die Gebäudeversicherung die Kosten für die Leckageortung, Rohrreparatur und Trocknung. Auch die Sanierung von Folgeschäden (z.B. Putz, Mauerwerk) ist versichert. Baubora unterstützt Sie bei der Abwicklung mit Ihrer Versicherung.'],
        ['question' => 'Kann ich einen Rohrbruch selbst reparieren?', 'answer' => 'Kleinere Undichtigkeiten an zugänglichen Stellen können Sie mit einer Rohrschelle provisorisch abdichten. Eine dauerhafte Reparatur sollte jedoch immer von einem Fachbetrieb durchgeführt werden, da sonst Folgeschäden drohen. Bei verdeckten Leckagen ist eine professionelle Ortung unerlässlich.'],
        ['question' => 'Wie kann ich einem Rohrbruch vorbeugen?', 'answer' => 'Lassen Sie Ihre Wasserleitungen regelmäßig prüfen (alle 10-15 Jahre). Achten Sie auf erste Anzeichen wie Druckabfall oder rauschende Geräusche. Schützen Sie Leitungen im Außenbereich vor Frost. Moderne Rohrmaterialien wie Verbundrohre sind weniger anfällig für Korrosion.'],
        ['question' => 'Wie lange dauert eine Rohrbruch Sanierung in München?', 'answer' => 'Die Leckageortung dauert wenige Stunden, die reine Rohrreparatur 1-2 Stunden. Die anschließende Trocknung kann je nach Ausmaß 3-14 Tage dauern. Die Wiederherstellung der Bausubstanz (Putz, Malerarbeiten) erfolgt nach vollständiger Trocknung.'],
        ['question' => 'Sanieren Sie auch Rohrbrüche in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat umfangreiche Erfahrung mit Rohrbrüchen in Altbauten in ganz München (Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing). Besonders bei alten Leitungen ist schnelles Handeln wichtig.'],
    ],

    'faqs_title' => 'Häufige Fragen zur Rohrbruch Sanierung in München',

    'gallery_title' => 'Rohrbruch Sanierung München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/rohrbruch1.png', 'alt' => 'Rohrbruch Reparatur München', 'caption' => 'Rohrbruch Reparatur in München – Fachgerecht ausgeführt'],
        ['url' => 'assets/referenzen/rohrbruch2.png', 'alt' => 'Leckageortung mit Wärmebildkamera München', 'caption' => 'Leckageortung in München – Präzise mit Wärmebildkamera'],
        ['url' => 'assets/referenzen/rohrbruch3.png', 'alt' => 'Rohrreparatur mit Pressfitting München', 'caption' => 'Rohrreparatur in München – Moderne Pressfitting-Technik'],
    ],

    'service_areas_title' => 'Unsere Servicegebiete für Rohrbruch Sanierung in München',
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Rohrbruch in München? Wir helfen sofort!',
    'cta_text' => 'Rufen Sie uns an – unser 24h Notdienst ortet die Leckage, repariert das Rohr und saniert alle Wasserschäden. Schnell, professionell und zuverlässig. Über 300 erfolgreich reparierte Rohrbrüche in München.',
    'cta_button' => 'Notruf: Jetzt anrufen',
    
    'calculator_link' => '/rohrbruch-kostenrechner.php',
    'calculator_text' => 'Rohrbruch Kostenrechner',
];

include __DIR__ . '/service-template.php';
?>