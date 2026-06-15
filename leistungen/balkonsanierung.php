<?php
// balkonsanierung.php

$serviceData = [
    'slug' => 'balkonsanierung',
    'short_name' => 'Balkonsanierung',
    'title' => 'Balkonsanierung - Professionelle Sanierung & Modernisierung | Baubora',
    'description' => 'Professionelle Balkonsanierung: Abdichtung, Betonsanierung, Geländererneuerung, Fliesenlegen. Ihr Experte für die Werterhaltung Ihres Balkons.',
    'keywords' => 'Balkonsanierung, Balkonabdichtung, Balkonrenovierung, Betonsanierung Balkon, Balkongeländer erneuern, Fliesenlegen Balkon',

    'og_image' => 'assets/og/balkonsanierung1.png',
    'hero_image' => '/public/assets/referenzen/balkonsanierung1.png',

    'badge_icon' => 'fa-solid fa-umbrella',
    'badge_text' => 'Balkonsanierung & Instandsetzung',

    'hero_title' => 'Balkonsanierung – Ihren Balkon professionell instand setzen',
    'hero_description' => 'Ein beschädigter Balkon kann zu Feuchtigkeitsschäden, Undichtigkeiten und Sicherheitsrisiken führen. Wir sanieren Ihren Balkon fachgerecht – von der Abdichtung bis zur optischen Aufwertung.',

    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '10+ Jahre', 'label' => 'Erfahrung'],
        ['icon' => 'fa-regular fa-smile', 'value' => '150+', 'label' => 'Sanierte Balkone'],
        ['icon' => 'fa-solid fa-clock', 'value' => '3-7 Tage', 'label' => 'Typische Dauer'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihr Balkon – Drei Wege',
        'title' => '<span>Balkonsanierung</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihren Balkon. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist – abhängig vom Zustand und Ihren Wünschen.',
        'cards' => [
            [
                'title' => 'Balkonsanierung',
                'url' => '/public/leistungen/balkonsanierung/balkonsanierung.php',
                'icon' => 'fa-solid fa-hammer',
                'description' => 'Professionelle Sanierung – Abdichtung, Betonsanierung, Beläge. Behebung von Schäden an der Bausubstanz.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Balkonrenovierung',
                'url' => '/public/leistungen/balkonsanierung/balkonrenovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Aufwertung – neue Beläge, frische Farben, moderne Akzente. Für einen frischen Look.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Balkonmodernisierung',
                'url' => '/public/leistungen/balkonsanierung/balkonmodernisierung.php',
                'icon' => 'fa-solid fa-wand-magic-sparkles',
                'description' => 'Moderne Materialien – WPC-Beläge, Design-Geländer, langlebige Lösungen für Ihren Balkon.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile bei der Balkonsanierung',
    'benefits_description' => 'Wir machen Ihren Balkon wieder sicher, dicht und schön – mit langlebigen Materialien und fachgerechter Ausführung.',

    'benefits' => [
        ['icon' => 'fa-solid fa-water', 'title' => 'Professionelle Abdichtung', 'description' => 'Sichere Abdichtung gegen Feuchtigkeit und Witterungseinflüsse.'],
        ['icon' => 'fa-solid fa-hard-hat', 'title' => 'Betonsanierung', 'description' => 'Reparatur von Rissen, Abplatzungen und Betonschäden.'],
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Optische Aufwertung', 'description' => 'Neue Fliesen, Beschichtungen oder Holzdecks für Ihren Balkon.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Werterhalt', 'description' => 'Schützen Sie Ihre Immobilie vor teuren Bauschäden.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-layer-group', 'name' => 'Balkonabdichtung'],
        ['icon' => 'fa-solid fa-brush', 'name' => 'Balkonbeschichtung'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Fliesenlegen Balkon'],
        ['icon' => 'fa-solid fa-tree', 'name' => 'Holzdeck Balkon'],
        ['icon' => 'fa-solid fa-hard-hat', 'name' => 'Betonsanierung Balkon'],
        ['icon' => 'fa-solid fa-fence', 'name' => 'Geländererneuerung'],
        ['icon' => 'fa-solid fa-droplet', 'name' => 'Abdichtung Balkonplatte'],
        ['icon' => 'fa-solid fa-wrench', 'name' => 'Balkonrenovierung komplett'],
    ],

    'sub_services_title' => 'Unsere Balkonsanierungs-Leistungen im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-water',
            'title' => 'Balkonabdichtung',
            'description' => '<strong>Professionelle Balkonabdichtung – Schutz vor Feuchtigkeit</strong><br><br>Eine fachgerechte Abdichtung ist das A und O bei der Balkonsanierung. Nur so wird Ihr Balkon dauerhaft dicht und die Bausubstanz geschützt.<br><br><strong>Unsere Abdichtungsverfahren:</strong><br>• Flüssigkunststoffabdichtung<br>• Bitumenabdichtung<br>• Kunststoffbahnen<br>• Epoxidharzbeschichtung<br><br><strong>Vorteile:</strong><br>✓ 100% wasserdicht<br>✓ Langlebig und UV-beständig<br>✓ Begehbar nach kurzer Trocknungszeit',
            'price' => '80 – 180 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-hard-hat',
            'title' => 'Betonsanierung Balkon',
            'description' => '<strong>Betonsanierung – Risse und Abplatzungen reparieren</strong><br><br>Balkone aus Beton sind besonders witterungsanfällig. Frost, Salz und Feuchtigkeit können zu Rissen, Abplatzungen und sogar zur Korrosion der Bewehrung führen.<br><br><strong>Unser Vorgehen:</strong><br>• Schadstellen freilegen<br>• Rost entfernen<br>• Korrosionsschutz auftragen<br>• Reparaturmörtel einbringen<br>• Oberflächenschutz<br><br><strong>Vorteile:</strong><br>✓ Statische Sicherheit wiederherstellen<br>✓ Werterhalt der Immobilie<br>✓ Verlängerung der Lebensdauer',
            'price' => '150 – 350 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-paint-roller',
            'title' => 'Balkonbeschichtung',
            'description' => '<strong>Balkonbeschichtung – Schutz und Optik in einem</strong><br><br>Eine hochwertige Balkonbeschichtung schützt Ihren Balkon vor Witterungseinflüssen und verleiht ihm gleichzeitig ein modernes Aussehen.<br><br><strong>Verfügbare Beschichtungen:</strong><br>• Kunstharzbeschichtung<br>• Epoxidharzbeschichtung<br>• Polyurethanbeschichtung<br>• Antirutschbeschichtung<br><br><strong>Vorteile:</strong><br>✓ Wasserfest und UV-beständig<br>✓ Rutschhemmend<br>✓ In vielen Farben erhältlich<br>✓ Pflegeleicht',
            'price' => '60 – 120 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-fence',
            'title' => 'Geländererneuerung',
            'description' => '<strong>Geländererneuerung – Sicherheit und Ästhetik</strong><br><br>Ein stabiles Geländer ist nicht nur Sicherheitsvorschrift, sondern prägt auch maßgeblich das Erscheinungsbild Ihres Balkons.<br><br><strong>Unsere Geländerlösungen:</strong><br>• Edelstahlgeländer<br>• Glasgeländer<br>• Holzgeländer<br>• Schmiedeeisen<br>• Aluminiumgeländer<br><br><strong>Vorteile:</strong><br>✓ Erhöhte Sicherheit<br>✓ Modernes Design<br>✓ Wartungsarme Materialien<br>✓ Individuelle Anpassung möglich',
            'price' => '150 – 500 €/lfm'
        ],
        [
            'icon' => 'fa-solid fa-grip',
            'title' => 'Fliesenlegen Balkon',
            'description' => '<strong>Fliesenlegen auf dem Balkon – professionell und wetterfest</strong><br><br>Fliesen sind eine der beliebtesten Bodenbeläge für Balkone. Sie sind pflegeleicht, langlebig und optisch ansprechend.<br><br><strong>Unsere Fliesenarbeiten:</strong><br>• Alten Belag entfernen<br>• Untergrund vorbereiten<br>• Gefälleausgleich<br>• Verlegung von Feinsteinzeug, Keramik oder Naturstein<br>• Verfugen<br><br><strong>Vorteile:</strong><br>✓ Frostsicher und UV-beständig<br>✓ Leichte Reinigung<br>✓ Große Auswahl an Designs<br>✓ Lange Lebensdauer',
            'price' => '80 – 180 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-tree',
            'title' => 'Holzdeck Balkon',
            'description' => '<strong>Holzdeck für Ihren Balkon – Natürliche Schönheit</strong><br><br>Ein Holzdeck verwandelt Ihren Balkon in eine warme, natürliche Wohlfühloase. Wir verwenden nur hochwertige, witterungsbeständige Hölzer.<br><br><strong>Unsere Holzarten:</strong><br>• Bangkirai<br>• Teak<br>• Douglasie<br>• Thermoholz<br>• WPC (Holz-Kunststoff-Kombination)<br><br><strong>Vorteile:</strong><br>✓ Natürliches Erscheinungsbild<br>✓ Angenehmes Barfußgefühl<br>✓ Langlebig bei richtiger Pflege<br>✓ Nachhaltig',
            'price' => '100 – 250 €/m²'
        ],
    ],

    'intro_title' => 'Balkonsanierung – Worauf Sie achten sollten',
    'intro_text' => 'Ein Balkon ist täglicher Witterung ausgesetzt: Regen, Frost, Schnee, UV-Strahlung und Temperaturschwankungen setzen der Bausubstanz zu. Ohne regelmäßige Wartung oder fachgerechte Sanierung können massive Schäden entstehen – von Undichtigkeiten über Betonabplatzungen bis hin zu statischen Problemen. Eine professionelle Balkonsanierung stellt die Funktionalität wieder her, beugt weiteren Schäden vor und wertet Ihre Immobilie optisch auf.',

    'content_sections' => [
        [
            'title' => 'Wann ist eine Balkonsanierung notwendig?',
            'text' => 'Nicht jeder Balkon benötigt sofort eine Sanierung. Doch es gibt eindeutige Warnsignale, die Sie ernst nehmen sollten: Sichtbare Risse im Beton, abgeplatzte Stellen, Wasserflecken an der Decke des darunter liegenden Raums, rostende Geländerteile, lose Fliesen oder eine brüchige Abdichtungsschicht. Ignorieren Sie diese Anzeichen nicht – je früher Sie handeln, desto geringer sind die Kosten und der Aufwand.',
            'items' => [
                'Risse oder Abplatzungen im Beton',
                'Wasserflecken an der Decke unter dem Balkon',
                'Rost an Geländer oder Bewehrung',
                'Lose oder beschädigte Fliesen',
                'Brüchige oder fehlende Fugen',
                'Stehendes Wasser nach Regen (mangelndes Gefälle)'
            ]
        ],
        [
            'title' => 'Balkonsanierung – Ein Überblick über die Sanierungsvarianten',
            'text' => 'Je nach Schadensbild und baulicher Gegebenheit kommen unterschiedliche Sanierungsvarianten in Frage. Wir analysieren Ihren Balkon vor Ort und empfehlen Ihnen die wirtschaftlichste und nachhaltigste Lösung:',
            'items' => [
                'Abdichtung mit Flüssigkunststoff – Ideal für Balkone mit komplexer Geometrie',
                'Abdichtung mit Bahnenware – Bewährte Lösung für Flachdachbalkone',
                'Betonsanierung mit Reparaturmörtel – Bei Schäden an der Tragstruktur',
                'Komplettsanierung – Bei stark beschädigten Balkonen mit neuem Aufbau'
            ]
        ],
        [
            'title' => 'Warum eine professionelle Balkonsanierung wichtig ist',
            'text' => 'Eine fachgerechte Balkonsanierung schützt nicht nur den Balkon selbst, sondern die gesamte Bausubstanz Ihres Hauses. Eindringende Feuchtigkeit kann zu Schimmelbildung, Schäden an der Fassade und sogar zu statischen Problemen führen. Ein sachgerecht sanierten Balkon hingegen steigert den Wohnkomfort, den Wert Ihrer Immobilie und vermeidet teure Folgeschäden.'
        ],
        [
            'title' => 'Der Unterschied: Renovierung, Sanierung oder Modernisierung am Balkon',
            'text' => 'Auch beim Balkon unterscheiden wir zwischen Renovierung, Sanierung und Modernisierung. Eine Renovierung umfasst rein optische Maßnahmen wie das Streichen des Geländers oder das Verlegen neuer Fliesen. Eine Sanierung behebt Schäden an der Bausubstanz – zum Beispiel an der Abdichtung oder am Beton. Eine Modernisierung steigert den Komfort, etwa durch eine neue Balkonbeschichtung, ein Glasgeländer oder eine integrierte Beleuchtung. Bei BAUBORA erhalten Sie alle drei Leistungen aus einer Hand.'
        ],
    ],

    'comparison_title' => 'Balkonsanierung im Vergleich zu Renovierung & Modernisierung',
    'comparison' => [
        ['renovierung' => 'Optische Auffrischung', 'sanierung' => 'Schadensbehebung', 'modernisierung' => 'Komfortsteigerung'],
        ['renovierung' => 'Neue Fliesen oder Farbe', 'sanierung' => 'Abdichtung erneuern', 'modernisierung' => 'Glasgeländer einbauen'],
        ['renovierung' => 'Keine Bauarbeiten notwendig', 'sanierung' => 'Eingriff in die Bausubstanz', 'modernisierung' => 'Technische Verbesserung'],
    ],

    'process_steps' => [
        ['title' => 'Kostenlose Erstberatung', 'description' => 'Wir besprechen Ihre Wünsche, prüfen erste Fotos oder kommen vor Ort vorbei.'],
        ['title' => 'Vor-Ort-Besichtigung', 'description' => 'Wir analysieren Schäden, prüfen die Abdichtung, den Beton und das Gefälle.'],
        ['title' => 'Sanierungskonzept & Angebot', 'description' => 'Sie erhalten einen detaillierten Plan mit allen Maßnahmen und transparenten Kosten.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen wir Fliesen, Beschichtung, Geländer oder Holzdeck aus.'],
        ['title' => 'Professionelle Ausführung', 'description' => 'Unsere Fachkräfte sanieren Ihren Balkon termingerecht und sauber.'],
        ['title' => 'Abnahme & Übergabe', 'description' => 'Wir prüfen gemeinsam das Ergebnis – Ihr Balkon ist wieder sicher und schön.'],
    ],

    'pricing_title' => 'Was kostet eine Balkonsanierung?',
    'pricing_description' => 'Die Kosten hängen von Größe, Schadensbild und gewünschter Ausstattung ab. Nach einer Besichtigung erhalten Sie ein individuelles Festpreisangebot.',

    'pricing' => [
        ['service' => 'Balkonabdichtung', 'price' => '80 – 180 €/m²', 'details' => 'Material und Ausführung, je nach Verfahren'],
        ['service' => 'Betonsanierung', 'price' => '150 – 350 €/m²', 'details' => 'Je nach Schadensbild und Tiefe der Sanierung'],
        ['service' => 'Balkonbeschichtung', 'price' => '60 – 120 €/m²', 'details' => 'Farbe und Ausführung nach Wahl'],
        ['service' => 'Fliesenlegen', 'price' => '80 – 180 €/m²', 'details' => 'Material und Verlegung'],
        ['service' => 'Holzdeck', 'price' => '100 – 250 €/m²', 'details' => 'Inkl. Unterkonstruktion und Montage'],
        ['service' => 'Geländererneuerung', 'price' => '150 – 500 €/lfm', 'details' => 'Material und Montage'],
    ],

    'pricing_note' => 'Die Preise sind Richtwerte. Nach einer Besichtigung erhalten Sie ein verbindliches und transparentes Festpreisangebot. Bei Kombination mehrerer Leistungen gewähren wir einen Paketrabatt.',

    'faqs' => [
        ['question' => 'Wie lange dauert eine Balkonsanierung?', 'answer' => 'Eine einfache Abdichtung oder Beschichtung dauert 2-3 Tage. Bei einer Komplettsanierung mit Betoninstandsetzung sollten Sie 5-7 Tage einplanen. Die Trocknungszeiten der Materialien sind dabei entscheidend.'],
        ['question' => 'Kann ich meinen Balkon während der Sanierung nutzen?', 'answer' => 'Während der Arbeiten ist der Balkon aus Sicherheitsgründen gesperrt. Wir arbeiten zügig, damit Sie Ihren Balkon schnell wieder nutzen können.'],
        ['question' => 'Wie erkenne ich einen sanierungsbedürftigen Balkon?', 'answer' => 'Typische Anzeichen sind Risse im Beton, abblätternde Farbe, Wasserflecken an der Decke des darunterliegenden Raums, rostende Geländerteile oder lose Fliesen. Auch wenn sich nach Regenfällen Pfützen bilden, ist das Gefälle oft nicht mehr ausreichend.'],
        ['question' => 'Was kostet eine Balkonsanierung pro qm?', 'answer' => 'Die Kosten variieren stark: Eine reine Beschichtung kostet ab 60 €/m², eine Abdichtung mit Flüssigkunststoff 80-180 €/m², eine Betonsanierung mit Reparaturmörtel 150-350 €/m². Komplettpakete liegen meist zwischen 200 und 500 €/m².'],
        ['question' => 'Kann ich einen Balkon selbst sanieren?', 'answer' => 'Kleinere Schönheitsreparaturen wie Streichen sind möglich. Bei Abdichtungsarbeiten oder Betonschäden raten wir jedoch dringend zu einem Fachbetrieb – Fehler können teure Folgeschäden verursachen.'],
        ['question' => 'Wie lange hält eine professionelle Balkonsanierung?', 'answer' => 'Bei fachgerechter Ausführung und hochwertigen Materialien hält eine Balkonsanierung 15-25 Jahre. Entscheidend sind die richtige Abdichtung, ein ausreichendes Gefälle und die regelmäßige Pflege.'],
    ],

    'gallery_images' => [
        ['url' => 'assets/referenzen/balkonsanierung1.png', 'alt' => 'Balkonsanierung Vorher Nachher'],
        ['url' => 'assets/referenzen/balkonsanierung2.png', 'alt' => 'Balkonabdichtung mit Flüssigkunststoff'],
        ['url' => 'assets/referenzen/balkonsanierung3.png', 'alt' => 'Neue Balkonfliesen verlegt'],
    ],

    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Bereit für Ihre Balkonsanierung?',
    'cta_text' => 'Lassen Sie Ihren Balkon von unseren Experten prüfen. Wir erstellen ein individuelles Sanierungskonzept mit Festpreisgarantie.',
    'cta_button' => 'Kostenlose Beratung anfragen',
    
    'calculator_link' => '/sanierung.php',
    'calculator_text' => 'Sanierungskostenrechner',
];

// Përdor service-template-in
include __DIR__ . '/service-template.php';
?>