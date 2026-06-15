<?php
// treppesanierung.php
// Vendose në: C:\xampp\htdocs\public\leistungen\treppesanierung.php

$serviceData = [
    'slug' => 'treppesanierung',
    'short_name' => 'Treppesanierung',
    'title' => 'Treppesanierung - Professionelle Sanierung von Treppen | Baubora',
    'description' => 'Professionelle Treppesanierung: Betontreppen sanieren, Holztreppen restaurieren, Geländer erneuern, Stufenbeläge. Ihr Experte für sichere und schöne Treppen.',
    'keywords' => 'Treppesanierung, Betontreppe sanieren, Holztreppe restaurieren, Treppengeländer erneuern, Stufenbelag',

    'og_image' => 'assets/og/treppesanierung1.png',
    'hero_image' => '/public/assets/referenzen/treppesanierung1.png',

    'badge_icon' => 'fa-solid fa-stairs',
    'badge_text' => 'Treppesanierung & Instandsetzung',

    'hero_title' => 'Treppesanierung – Sichere und schöne Treppen für Ihr Zuhause',
    'hero_description' => 'Knirschende Stufen, wackelige Geländer oder abgenutzte Beläge – eine Treppesanierung stellt Sicherheit und Optik wieder her. Wir sanieren Beton-, Holz- und Metalltreppen professionell.',

    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '12+ Jahre', 'label' => 'Erfahrung'],
        ['icon' => 'fa-regular fa-smile', 'value' => '200+', 'label' => 'Sanierte Treppen'],
        ['icon' => 'fa-solid fa-clock', 'value' => '2-10 Tage', 'label' => 'Typische Dauer'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihre Treppe – Drei Wege',
        'title' => '<span>Treppesanierung</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihre Treppe. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist – abhängig vom Zustand und Ihren Wünschen.',
        'cards' => [
            [
                'title' => 'Treppesanierung',
                'url' => '/public/leistungen/treppensanierung/treppensanierung.php',
                'icon' => 'fa-solid fa-hammer',
                'description' => 'Professionelle Sanierung – Reparatur von Rissen, Austausch defekter Stufen, Wiederherstellung der Statik.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Treppenrenovierung',
                'url' => '/public/leistungen/treppensanierung/treppenrenovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Aufwertung – neue Beläge, frischer Anstrich, moderne Akzente für Ihre Treppe.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Treppenmodernisierung',
                'url' => '/public/leistungen/treppensanierung/treppenmodernisierung.php',
                'icon' => 'fa-solid fa-wand-magic-sparkles',
                'description' => 'Moderne Lösungen – Geländererneuerung, LED-Beleuchtung, Trittschalldämmung, Design-Upgrades.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile bei der Treppesanierung',
    'benefits_description' => 'Wir machen Ihre Treppe wieder sicher, stabil und optisch ansprechend – mit hochwertigen Materialien und präziser Handwerkskunst.',

    'benefits' => [
        ['icon' => 'fa-solid fa-shield-alt', 'title' => 'Sicherheit zuerst', 'description' => 'Beseitigung von Stolperfallen und wackeligen Geländern.'],
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Optische Aufwertung', 'description' => 'Neue Beläge, Farben oder Holzverkleidungen.'],
        ['icon' => 'fa-solid fa-couch', 'title' => 'Komfortverbesserung', 'description' => 'Rutschhemmende Beläge und trittschalldämmende Maßnahmen.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Werterhalt', 'description' => 'Schützen Sie Ihre Immobilie vor weiteren Schäden.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-hard-hat', 'name' => 'Betontreppe sanieren'],
        ['icon' => 'fa-solid fa-tree', 'name' => 'Holztreppe restaurieren'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Stufenbelag erneuern'],
        ['icon' => 'fa-solid fa-fence', 'name' => 'Treppengeländer erneuern'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Treppenanstriche'],
        ['icon' => 'fa-solid fa-volume-up', 'name' => 'Trittschalldämmung'],
        ['icon' => 'fa-solid fa-chalkboard-user', 'name' => 'Setzstufen erneuern'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Treppenbeleuchtung'],
    ],

    'sub_services_title' => 'Unsere Treppesanierungs-Leistungen im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-hard-hat',
            'title' => 'Betontreppe sanieren',
            'description' => '<strong>Betontreppe sanieren – Risse und Abplatzungen reparieren</strong><br><br>Betontreppen sind robust, aber nicht unverwüstlich. Frost, Feuchtigkeit und mechanische Belastung können zu Rissen, Abplatzungen und Ausbrüchen führen.<br><br><strong>Unser Vorgehen:</strong><br>• Schadstellen freilegen<br>• Lose Teile entfernen<br>• Haftbrücke auftragen<br>• Reparaturmörtel einbringen<br>• Oberfläche glätten oder beschichten<br><br><strong>Vorteile:</strong><br>✓ Wiederherstellung der Statik<br>✓ Beseitigung von Stolperfallen<br>✓ Optisch ansprechendes Ergebnis',
            'price' => '120 – 300 €/Stufe'
        ],
        [
            'icon' => 'fa-solid fa-tree',
            'title' => 'Holztreppe restaurieren',
            'description' => '<strong>Holztreppe restaurieren – Natürliche Schönheit zurückbringen</strong><br><br>Holztreppen verleihen jedem Zuhause eine warme, einladende Atmosphäre. Mit der Zeit können sie jedoch knarren, sich verfärben oder Beschädigungen aufweisen.<br><br><strong>Unsere Restaurierungsarbeiten:</strong><br>• Alten Lack oder Öl entfernen<br>• Risse und Löcher ausbessern<br>• Knarrende Stufen fixieren<br>• Schleifen und versiegeln<br>• Neue Öl- oder Lackbeschichtung<br><br><strong>Vorteile:</strong><br>✓ Ursprüngliche Schönheit wiederhergestellt<br>✓ Angenehmes Raumklima<br>✓ Langlebigkeit erhöht',
            'price' => '80 – 200 €/Stufe'
        ],
        [
            'icon' => 'fa-solid fa-grip',
            'title' => 'Stufenbelag erneuern',
            'description' => '<strong>Stufenbelag erneuern – Komfort und Sicherheit</strong><br><br>Ein neuer Stufenbelag kann Ihre Treppe optisch komplett verwandeln und gleichzeitig die Sicherheit erhöhen.<br><br><strong>Belagsoptionen:</strong><br>• Teppich – weich und warm<br>• Laminat – pflegeleicht<br>• Parkett – edel und natürlich<br>• Vinyl – robust und wasserfest<br>• Fliesen – hygienisch und langlebig<br>• Rutschhemmende Beschichtungen<br><br><strong>Vorteile:</strong><br>✓ Erhöhte Trittsicherheit<br>✓ Verbesserte Akustik<br>✓ Individuelles Design',
            'price' => '60 – 150 €/Stufe'
        ],
        [
            'icon' => 'fa-solid fa-fence',
            'title' => 'Treppengeländer erneuern',
            'description' => '<strong>Treppengeländer erneuern – Sicherheit und Stil</strong><br><br>Ein stabiles Geländer ist nicht nur Pflicht, sondern auch Gestaltungselement Ihrer Treppe.<br><br><strong>Unsere Geländerlösungen:</strong><br>• Edelstahlgeländer – modern und pflegeleicht<br>• Holzgeländer – warm und klassisch<br>• Glasgeländer – elegant und lichtdurchlässig<br>• Schmiedeeisen – robust und kunstvoll<br><br><strong>Vorteile:</strong><br>✓ Erhöhte Absturzsicherheit<br>✓ Wertsteigerung der Immobilie<br>✓ Individuelle Gestaltung möglich',
            'price' => '150 – 400 €/lfm'
        ],
    ],

    'intro_title' => 'Treppesanierung – Sicherheit und Ästhetik für Ihr Zuhause',
    'intro_text' => 'Die Treppe ist eines der am stärksten beanspruchten Bauteile in Ihrem Haus. Tägliche Nutzung, schwere Lasten und oft auch unzureichende Wartung hinterlassen ihre Spuren. Abgenutzte Stufen, knarrende Holz- oder rissige Betontreppen sind nicht nur optisch störend, sondern können auch zur Sicherheitsfalle werden. Eine fachgerechte Treppesanierung stellt die Standsicherheit wieder her, beseitigt Mängel und wertet Ihr Zuhause optisch auf.',

    'content_sections' => [
        [
            'title' => 'Wann ist eine Treppesanierung notwendig?',
            'text' => 'Nicht jede Treppe muss komplett erneuert werden. Oft reicht eine gezielte Sanierung aus. Warnsignale sind:',
            'items' => [
                'Knarrende oder quietschende Stufen',
                'Risse oder Abplatzungen bei Betontreppen',
                'Verfärbungen, Risse oder Fäulnis bei Holztreppen',
                'Wackeliges oder rostendes Geländer',
                'Abgenutzte oder lose Beläge',
                'Unsichere Stufenkanten'
            ]
        ],
        [
            'title' => 'Treppesanierung im Überblick: Methoden und Möglichkeiten',
            'text' => 'Je nach Material und Schadensbild kommen unterschiedliche Sanierungsmethoden in Frage:',
            'items' => [
                'Bei Holztreppen: Abschleifen, Versiegelung, Austausch einzelner Stufen, Fixierung von Knarrgeräuschen',
                'Bei Betontreppen: Reparatur von Rissen und Ausbrüchen, Nivellierung, Beschichtung oder Verkleidung',
                'Bei Metalltreppen: Entrosten, Schweißarbeiten, Neubeschichtung, Austausch von Verschleißteilen'
            ]
        ],
        [
            'title' => 'Warum eine professionelle Treppesanierung sinnvoll ist',
            'text' => 'Eine Treppe ist ein hochkomplexes Bauteil. Fehler bei der Sanierung können nicht nur teuer, sondern auch gefährlich sein. Ein falsch ausgebesserter Riss in einer Betontreppe kann die Statik beeinträchtigen. Eine nicht fachgerecht fixierte Holzstufe kann brechen oder lösen. Wir verfügen über das nötige Know-how und die Erfahrung, um Ihre Treppe sicher und dauerhaft instand zu setzen.'
        ],
    ],

    'comparison_title' => 'Treppesanierung im Vergleich zu Renovierung & Modernisierung',
    'comparison' => [
        ['renovierung' => 'Optische Auffrischung', 'sanierung' => 'Reparatur von Schäden', 'modernisierung' => 'Komfort- und Design-Upgrade'],
        ['renovierung' => 'Neuer Anstrich oder Belag', 'sanierung' => 'Reparatur von Rissen, Austausch defekter Stufen', 'modernisierung' => 'Neues Geländer, Beleuchtung, Trittschalldämmung'],
        ['renovierung' => 'Keine strukturellen Eingriffe', 'sanierung' => 'Eingriffe in die Tragstruktur möglich', 'modernisierung' => 'Technische oder optische Verbesserungen'],
    ],

    'process_steps' => [
        ['title' => 'Kostenlose Erstberatung', 'description' => 'Wir besprechen Ihre Wünsche, das Material Ihrer Treppe und erste Ideen.'],
        ['title' => 'Vor-Ort-Besichtigung', 'description' => 'Wir analysieren den Zustand Ihrer Treppe, prüfen Statik, Stufen, Geländer und Beläge.'],
        ['title' => 'Sanierungskonzept & Angebot', 'description' => 'Sie erhalten einen detaillierten Plan mit allen Maßnahmen und transparenten Kosten.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen Sie Beläge, Farben, Geländerdesigns oder Beleuchtung aus.'],
        ['title' => 'Professionelle Ausführung', 'description' => 'Unsere Fachkräfte sanieren Ihre Treppe sauber, sicher und termingerecht.'],
        ['title' => 'Abnahme & Übergabe', 'description' => 'Wir prüfen gemeinsam das Ergebnis – Ihre Treppe ist sicher und schön.'],
    ],

    'pricing_title' => 'Was kostet eine Treppesanierung?',
    'pricing_description' => 'Die Kosten richten sich nach Material, Schadensbild und gewünschtem Umfang. Nach einer Besichtigung erhalten Sie ein individuelles Festpreisangebot.',

    'pricing' => [
        ['service' => 'Holztreppe schleifen & versiegeln', 'price' => '80 – 180 €/Stufe', 'details' => 'Je nach Zustand und Versiegelungsart'],
        ['service' => 'Holztreppe restaurieren (komplett)', 'price' => '150 – 350 €/Stufe', 'details' => 'Inkl. Reparaturen, Austausch, Schleifen, Versiegelung'],
        ['service' => 'Betontreppe reparieren', 'price' => '120 – 300 €/Stufe', 'details' => 'Je nach Schadensbild'],
        ['service' => 'Betontreppe beschichten', 'price' => '80 – 180 €/Stufe', 'details' => 'Farbe, Versiegelung oder Beschichtung'],
        ['service' => 'Neuer Stufenbelag', 'price' => '60 – 150 €/Stufe', 'details' => 'Material und Verlegung'],
        ['service' => 'Treppengeländer erneuern', 'price' => '150 – 400 €/lfm', 'details' => 'Material und Montage'],
    ],

    'pricing_note' => 'Die Preise verstehen sich als Richtwerte. Abhängig von örtlichen Gegebenheiten, Materialwahl und Aufwand können die Kosten variieren. Selbstverständlich erhalten Sie von uns ein detailliertes Festpreisangebot vor Beginn der Arbeiten.',

    'faqs' => [
        ['question' => 'Wie lange dauert eine Treppesanierung?', 'answer' => 'Eine reine Oberflächenbehandlung (Schleifen, Versiegeln) dauert 2-3 Tage. Bei umfangreichen Reparaturen oder einem kompletten Austausch sollten Sie mit 5-10 Tagen rechnen.'],
        ['question' => 'Kann ich meine Treppe während der Sanierung nutzen?', 'answer' => 'Während der Trocknungs- und Aushärtezeiten ist die Treppe gesperrt. Wir informieren Sie rechtzeitig und versuchen, die Ausfallzeiten so gering wie möglich zu halten. Bei mehrgeschossigen Häusern empfehlen wir, eine alternative Route einzuplanen.'],
        ['question' => 'Wie kann ich knarrende Holztreppen beheben?', 'answer' => 'Knarren entsteht meist durch Reibung zwischen Holz und Befestigungselementen. Wir untersuchen die Ursache (lose Schrauben, trockenes Holz, nachgebende Unterkonstruktion) und beheben sie durch Nachschrauben, Verkeilen oder Spezialschäume.'],
        ['question' => 'Was kostet eine Treppesanierung pro Stufe?', 'answer' => 'Eine einfache Aufarbeitung beginnt bei etwa 80 € pro Stufe. Aufwendige Sanierungen mit Materialtausch können bis zu 350 € pro Stufe kosten.'],
        ['question' => 'Kann ich eine Treppe selbst sanieren?', 'answer' => 'Schleifen und Streichen sind mit handwerklichem Geschick möglich. Bei statischen Problemen, Rissen in Betontreppen oder Geländerarbeiten sollten Sie jedoch einen Fachbetrieb beauftragen – Ihre Sicherheit steht an erster Stelle.'],
        ['question' => 'Wie lange hält eine Treppesanierung?', 'answer' => 'Bei fachgerechter Ausführung und normaler Beanspruchung hält eine Treppesanierung 10-20 Jahre. Regelmäßige Pflege (z. B. Nachölen von Holztreppen) verlängert die Lebensdauer zusätzlich.'],
    ],

    'gallery_images' => [
        ['url' => 'assets/referenzen/treppesanierung1.png', 'alt' => 'Holztreppe vorher nachher'],
        ['url' => 'assets/referenzen/treppesanierung2.png', 'alt' => 'Betontreppe saniert'],
        ['url' => 'assets/referenzen/treppesanierung3.png', 'alt' => 'Neues Treppengeländer'],
    ],

    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Bereit für Ihre Treppesanierung?',
    'cta_text' => 'Lassen Sie Ihre Treppe von unseren Experten prüfen. Wir erstellen ein individuelles Sanierungskonzept mit Festpreisgarantie.',
    'cta_button' => 'Kostenlose Beratung anfragen',
    
    'calculator_link' => '/sanierung.php',
    'calculator_text' => 'Sanierungskostenrechner',
];

// ✅ RRUGË E SAKTË - service-template.php është në të njëjtin folder
include __DIR__ . '/service-template.php';
?>