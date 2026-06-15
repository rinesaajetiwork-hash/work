<?php
// wasserschaden.php
// Wasserschaden Sanierung München - Professionelle Trockenlegung & Reparatur

$serviceData = [
    'slug' => 'wasserschaden',
    'short_name' => 'Wasserschaden Sanierung',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Wasserschaden Sanierung - Professionelle Trockenlegung & Reparatur | Baubora',
    'description' => '✅ Professionelle Wasserschaden Sanierung in München ✅ 24h Notdienst ✅ Trockenlegung ✅ Bautrocknung ✅ Schimmelbekämpfung ✅ Rohrreparatur ✅ Versicherungsabwicklung.',
    'keywords' => 'Wasserschaden Sanierung München, Wasserschaden München, Bautrocknung, Leckage Ortung, Rohrbruch Reparatur, 24h Notdienst München, Baubora München',

    'og_image' => 'assets/og/wasserschaden1.png',
    'hero_image' => '/public/assets/referenzen/wasserschaden1.png',

    'badge_icon' => 'fa-solid fa-water',
    'badge_text' => 'Wasserschaden Sanierung | 24h Notdienst München',
    'hero_title' => 'Wasserschaden Sanierung – Schnelle Hilfe bei Wasser- und Leitungsschäden ',
    'hero_description' => 'Ein Wasserschaden erfordert sofortiges Handeln. Wir leiten umgehend Maßnahmen zur Trockenlegung, Schadensbegrenzung und fachgerechten Sanierung ein – 24 Stunden erreichbar. Über 500 erfolgreich sanierte Schäden.',

    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '24/7', 'label' => 'Notdienst München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '500+', 'label' => 'Sanierte Schäden'],
        ['icon' => 'fa-solid fa-bolt', 'value' => '1-4 Std.', 'label' => 'Reaktionszeit'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'value' => 'Versicherung', 'label' => 'Abwicklung'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihr Wasserschaden – Drei Wege',
        'title' => '<span>Wasserschaden Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihren Wasserschaden. Wir helfen Ihnen schnell, professionell und zuverlässig – mit 24h Notdienst.',
        'cards' => [
            [
                'title' => 'Wasserschaden Sanierung',
                'url' => '/public/leistungen/wasserschaden/wasserschaden-sanierung.php',
                'icon' => 'fa-solid fa-water',
                'description' => 'Professionelle Wasserschaden Sanierung – Trockenlegung, Bautrocknung, Leckageortung, Rohrreparatur. Für eine schnelle und sichere Schadensbehebung.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Wasserschaden Renovierung',
                'url' => '/public/leistungen/wasserschaden/wasserschaden-renovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Wiederherstellung – Putzreparatur, Malerarbeiten, neue Bodenbeläge, Renovierung nach dem Wasserschaden.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Wasserschaden Modernisierung',
                'url' => '/public/leistungen/wasserschaden/wasserschaden-modernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Präventive Modernisierung – Feuchtigkeitssensoren, smarte Leckagesensoren, automatische Absperrventile für mehr Sicherheit.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile bei der Wasserschaden Sanierung in München',
    'benefits_description' => 'Wir handeln schnell, professionell und zuverlässig – damit Ihr Zuhause schnell wieder trocken und sicher wird.',

    'benefits' => [
        ['icon' => 'fa-solid fa-bolt', 'title' => '24h Notdienst München', 'description' => 'Schnelle Hilfe bei akuten Wasserschäden – auch am Wochenende und an Feiertagen.'],
        ['icon' => 'fa-solid fa-microscope', 'title' => 'Professionelle Leckageortung', 'description' => 'Moderne Messtechnik für präzise Ortung der Schadensursache – minimalinvasiv.'],
        ['icon' => 'fa-solid fa-fan', 'title' => 'Hochleistungstrocknung', 'description' => 'Spezialgeräte für schnelle und gründliche Trocknung – bis zu 14 Tage überwacht.'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'title' => 'Schadensabwicklung', 'description' => 'Hilfe bei der Versicherungsabwicklung und Dokumentation – wir kümmern uns um alles.'],
        ['icon' => 'fa-solid fa-biohazard', 'title' => 'Schimmelbekämpfung', 'description' => 'Fachgerechte Entfernung von Schimmel und dauerhafte Ursachenbeseitigung.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-microscope', 'name' => 'Leckageortung'],
        ['icon' => 'fa-solid fa-fan', 'name' => 'Bautrocknung'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Wasserabsaugung'],
        ['icon' => 'fa-solid fa-biohazard', 'name' => 'Schimmelbekämpfung'],
        ['icon' => 'fa-solid fa-wrench', 'name' => 'Rohrreparatur'],
        ['icon' => 'fa-solid fa-house-flood', 'name' => 'Trockenbau nach Wasserschaden'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Renovierung nach Wasserschaden'],
        ['icon' => 'fa-solid fa-file-signature', 'name' => 'Versicherungsabwicklung'],
    ],

    'sub_services_title' => 'Unsere Wasserschaden-Sanierungsleistungen in München im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-microscope',
            'title' => 'Leckageortung',
            'description' => '<strong>Professionelle Leckageortung in München – Präzise Schadensursachenfindung</strong><br><br>Bevor ein Wasserschaden behoben werden kann, muss die Ursache gefunden werden. Unsere modernen Ortungsgeräte orten undichte Stellen zuverlässig – ohne große Zerstörung.<br><br><strong>Ortungsmethoden:</strong><br>• Akustische Ortung (Geräusche unter Druck)<br>• Thermografie (Wärmebildkamera)<br>• Feuchtemessgeräte<br>• Tracergasverfahren<br>• Endoskopie (Kamerauntersuchung)<br><br><strong>Vorteile:</strong><br>✓ Genaue Ortung ohne großen Aufriss<br>✓ Schnelle Schadensursachenfindung<br>✓ Kostengünstiger durch gezielte Reparatur',
            'price' => '150 – 400 €'
        ],
        [
            'icon' => 'fa-solid fa-fan',
            'title' => 'Bautrocknung',
            'description' => '<strong>Professionelle Bautrocknung in München – Schnell und effizient</strong><br><br>Nach einem Wasserschaden ist schnelle Trocknung entscheidend, um Folgeschäden wie Schimmel oder Baufäule zu vermeiden.<br><br><strong>Trocknungsverfahren:</strong><br>• Kondensationstrocknung<br>• Adsorptionstrocknung<br>• Heißlufttrocknung<br>• Infrarottrocknung<br>• Unterdrucktrocknung<br><br><strong>Vorteile:</strong><br>✓ Reduzierung der Trocknungszeit auf Tage statt Wochen<br>✓ Vermeidung von Schimmelbildung<br>✓ Dokumentation für die Versicherung',
            'price' => '50 – 150 €/Tag'
        ],
        [
            'icon' => 'fa-solid fa-biohazard',
            'title' => 'Schimmelbekämpfung',
            'description' => '<strong>Schimmelbekämpfung in München – Gesundheitsschutz und Ursachenbeseitigung</strong><br><br>Wasserschäden führen oft zu Schimmelbildung. Wir entfernen Schimmel fachgerecht und beseitigen die Ursachen dauerhaft.<br><br><strong>Unser Vorgehen:</strong><br>• Schadensanalyse und Ursachenfindung<br>• Einkapselung des betroffenen Bereichs<br>• Mechanische Entfernung des Schimmels<br>• Chemische Behandlung<br>• Thermische Behandlung (bei starkem Befall)<br>• Sanierung der Bausubstanz<br><br><strong>Vorteile:</strong><br>✓ Schutz Ihrer Gesundheit<br>✓ Dauerhafte Lösung durch Ursachenbeseitigung<br>✓ Fachgerechte Entsorgung',
            'price' => '200 – 600 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-wrench',
            'title' => 'Rohrreparatur',
            'description' => '<strong>Rohrreparatur in München – Professionelle Instandsetzung von Wasserleitungen</strong><br><br>Nach der Leckageortung reparieren wir die beschädigte Leitung fachgerecht – egal ob Wasser-, Abwasser- oder Heizungsrohr.<br><br><strong>Reparaturmethoden:</strong><br>• Punktuelle Reparatur (bei kleinem Schaden)<br>• Rohraustausch (bei stark beschädigten Leitungen)<br>• Schlauchlining (berührungslose Reparatur)<br>• Pressverbindungen (moderne Verbindungstechnik)<br><br><strong>Vorteile:</strong><br>✓ Dauerhafte Reparatur<br>✓ Minimalinvasive Methoden<br>✓ Fachgerechte Ausführung',
            'price' => '200 – 1.200 €'
        ],
    ],

    'intro_title' => 'Wasserschaden Sanierung in München – Was tun bei einem Wasserschaden?',
    'intro_text' => 'Ein Wasserschaden ist ein Albtraum für jeden Hausbesitzer in München. Ob durch Rohrbruch, undichte Leitungen, eindringendes Grundwasser oder Überschwemmung – die Folgen können verheerend sein: durchnässte Wände, aufgequollene Böden, beschädigte Elektrik und nicht zuletzt Schimmelbildung. Schnelles und professionelles Handeln ist entscheidend, um die Schäden zu begrenzen und hohe Folgekosten zu vermeiden. BAUBORA ist Ihr 24h Notdienst in München für Wasserschäden aller Art.',

    'content_sections' => [
        [
            'title' => 'Sofortmaßnahmen bei einem Wasserschaden in München',
            'text' => 'Bei einem akuten Wasserschaden zählt jede Minute. Folgende Sofortmaßnahmen sollten Sie ergreifen:',
            'items' => [
                'Hauptwasserhahn sofort schließen',
                'Strom in betroffenen Bereichen abschalten (Sicherung raus!)',
                'Werte Gegenstände in Sicherheit bringen',
                'Wasser mit Eimer oder Nasssauger entfernen',
                'Alle betroffenen Stellen fotografieren (für die Versicherung)',
                'Unsere 24h-Notrufnummer wählen'
            ]
        ],
        [
            'title' => 'Unser professioneller Sanierungsprozess bei Wasserschäden',
            'text' => 'Nach Ihrem Notruf starten wir umgehend mit unserer bewährten Schadensabwicklung:',
            'items' => [
                'Soforteinsatz durch unseren 24h-Notdienst in München',
                'Schadensaufnahme und Dokumentation (für Versicherung)',
                'Leckageortung mit modernster Messtechnik',
                'Wasserabsaugung und Trocknungsvorbereitung',
                'Hochleistungstrocknung der betroffenen Bereiche',
                'Beseitigung von Schimmel und Bauschäden',
                'Komplette Renovierung und Instandsetzung'
            ]
        ],
        [
            'title' => 'Warum eine professionelle Trocknung entscheidend ist',
            'text' => 'Viele unterschätzen die Zeit, die Baufeuchtigkeit benötigt, um vollständig zu trocknen. Ein Wasserschaden hinterlässt Feuchtigkeit tief in Wänden, Böden und Decken. Selbst wenn die Oberfläche trocken erscheint, kann die Restfeuchte in der Bausubstanz verbleiben und langfristig zu Schimmelbildung, Stockflecken oder Baufäule führen. Baubora setzt auf leistungsstarke Trocknungsgeräte und überwacht den Trocknungsprozess mit hochpräzisen Messgeräten, bis die vollständige Trockenheit erreicht ist.'
        ],
    ],

    'comparison_title' => 'Vergleich der Wasserschaden-Arten in München',
    'comparison' => [
        ['renovierung' => 'Leitungswasserschaden', 'sanierung' => 'Tritt meist unerwartet auf', 'modernisierung' => 'Versicherung deckt oft Schäden'],
        ['renovierung' => 'Grundwasserschaden', 'sanierung' => 'Tritt bei Starkregen oder Hochwasser auf', 'modernisierung' => 'Oft nicht versichert (Elementar)'],
        ['renovierung' => 'Rohrbruch', 'sanierung' => 'Altersbedingt oder durch Frost', 'modernisierung' => 'Prüfung durch Leckageortung'],
    ],

    'process_steps' => [
        ['title' => '24h Notruf', 'description' => 'Rufen Sie uns an – wir sind rund um die Uhr für Sie erreichbar in München.'],
        ['title' => 'Soforteinsatz', 'description' => 'Wir kommen schnellstmöglich vor Ort und sichern den Schaden – 1-4 Stunden Reaktionszeit.'],
        ['title' => 'Schadensaufnahme', 'description' => 'Dokumentation des Schadens für die Versicherung – detailliert und professionell.'],
        ['title' => 'Leckageortung', 'description' => 'Präzise Ortung der undichten Stelle mit modernster Messtechnik.'],
        ['title' => 'Trocknung', 'description' => 'Hochleistungstrocknung der betroffenen Bereiche – mit täglicher Messung.'],
        ['title' => 'Sanierung & Renovierung', 'description' => 'Beseitigung von Schäden und Wiederherstellung – alles aus einer Hand.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme und Übergabe des sanierten Bereichs – erst wenn Sie zufrieden sind.'],
    ],

    'pricing_title' => 'Was kostet eine Wasserschaden Sanierung in München?',
    'pricing_description' => 'Die Kosten hängen stark vom Ausmaß des Schadens, der Ursache und dem betroffenen Bereich ab.',

    'pricing' => [
        ['service' => 'Leckageortung', 'price' => '150 – 400 €', 'details' => 'Je nach Aufwand und Ortungsmethode'],
        ['service' => 'Wasserabsaugung', 'price' => '100 – 300 €', 'details' => 'Pauschal oder nach Aufwand'],
        ['service' => 'Bautrocknung', 'price' => '50 – 150 €/Tag', 'details' => 'Pro Gerät, abhängig von der Trocknungsdauer'],
        ['service' => 'Rohrreparatur', 'price' => '200 – 1.200 €', 'details' => 'Je nach Schadensbild und Zugänglichkeit'],
        ['service' => 'Schimmelbekämpfung', 'price' => '200 – 600 €/m²', 'details' => 'Je nach Befall und Sanierungsmethode'],
        ['service' => 'Trockenbau & Renovierung', 'price' => 'nach Aufwand', 'details' => 'Individuelles Angebot'],
    ],

    'pricing_note' => 'Die genannten Preise sind Richtwerte. Nach einer Besichtigung erhalten Sie ein detailliertes Angebot. Die Kosten für die Trocknung werden in vielen Fällen von der Gebäudeversicherung übernommen – wir unterstützen Sie bei der Abwicklung.',

    'faqs' => [
        ['question' => 'Was kostet eine Wasserschaden Sanierung in München?', 'answer' => 'Die Kosten variieren stark je nach Schadensausmaß. Eine einfache Trocknung kann bei 500 € liegen, umfangreiche Sanierungen mit Trockenbau und Renovierung können mehrere tausend Euro kosten. Die Gebäudeversicherung übernimmt in vielen Fällen die Kosten.'],
        ['question' => 'Wer zahlt die Wasserschaden Sanierung in München?', 'answer' => 'Bei Leitungswasserschäden übernimmt in der Regel die Gebäudeversicherung die Kosten. Bei Elementarschäden (Überschwemmung, Starkregen) ist eine spezielle Elementarversicherung erforderlich. Baubora hilft Ihnen bei der Abwicklung mit Ihrer Versicherung.'],
        ['question' => 'Wie lange dauert die Trocknung nach einem Wasserschaden?', 'answer' => 'Die Trocknungsdauer hängt von der Feuchtemenge, der Bausubstanz und den Umgebungsbedingungen ab. In der Regel dauert die professionelle Trocknung 3 bis 14 Tage. Bei massiven Schäden kann es auch länger dauern.'],
        ['question' => 'Kann Schimmel nach einem Wasserschaden entstehen?', 'answer' => 'Ja, wenn die Feuchtigkeit nicht vollständig und schnell entfernt wird, kann sich innerhalb weniger Tage Schimmel bilden. Deshalb ist eine professionelle Trocknung mit Spezialgeräten so wichtig.'],
        ['question' => 'Wie erkenne ich einen versteckten Wasserschaden in meiner Wohnung?', 'answer' => 'Achten Sie auf: erhöhte Wasserrechnung, feuchte Stellen an Wänden oder Decken, abblätternde Farbe, Stockflecken, muffiger Geruch oder plötzlich auftretende Schimmelbildung. Baubora kann mit seiner Messtechnik auch versteckte Lecks orten.'],
        ['question' => 'Wie läuft die Leckageortung ab?', 'answer' => 'Baubora setzt verschiedene Verfahren ein: akustische Ortung (Geräusche unter Druck), Thermografie (Wärmebildkamera) oder Tracergasverfahren. Die Ortung ist minimalinvasiv und verursacht kaum Schäden.'],
        ['question' => 'Sind Sie auch außerhalb der Geschäftszeiten erreichbar?', 'answer' => 'Ja, Baubora bietet einen 24h Notdienst in München – 365 Tage im Jahr, auch an Wochenenden und Feiertagen. Rufen Sie uns einfach an!'],
    ],

    'faqs_title' => 'Häufige Fragen zur Wasserschaden Sanierung in München',

    'gallery_title' => 'Wasserschaden Sanierung München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/wasserschaden1.png', 'alt' => 'Wasserschaden Trocknung München', 'caption' => 'Wasserschaden Trocknung in München – Hochleistungsgeräte im Einsatz'],
        ['url' => 'assets/referenzen/wasserschaden2.png', 'alt' => 'Leckageortung mit Wärmebildkamera München', 'caption' => 'Leckageortung in München – Präzise mit Wärmebildkamera'],
        ['url' => 'assets/referenzen/wasserschaden3.png', 'alt' => 'Trocknungsgeräte im Einsatz München', 'caption' => 'Bautrocknung in München – Professionelle Geräte für schnelle Trocknung'],
    ],

    'service_areas_title' => 'Unsere Servicegebiete für Wasserschaden Sanierung in München',
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Wasserschaden in München? Wir helfen sofort!',
    'cta_text' => 'Rufen Sie uns an – unser 24h Notdienst ist sofort für Sie da. Wir sichern den Schaden, trocknen professionell und kümmern uns um die Abwicklung mit Ihrer Versicherung. Über 500 erfolgreich sanierte Schäden in München.',
    'cta_button' => 'Notruf: Jetzt anrufen',
    
    'calculator_link' => '/wasserschaden-kostenrechner.php',
    'calculator_text' => 'Wasserschaden Kostenrechner',
];

include __DIR__ . '/service-template.php';
?>