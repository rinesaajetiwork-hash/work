<?php
// sanitaer.php
// Sanitärinstallation München - Professionelle Sanitärarbeiten

$serviceData = [
    'slug' => 'sanitaer',
    'short_name' => 'Sanitärinstallation',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Sanitärinstallation in München - Professionelle Sanitärarbeiten | Baubora',
    'description' => '✅ Professionelle Sanitärinstallation in München ✅ Badinstallation ✅ WC Montage ✅ Armaturen ✅ Rohrleitungen ✅ Ihr Sanitär-Experte zum Festpreis.',
    'keywords' => 'Sanitärinstallation München, Sanitär München, Badinstallation München, WC Montage München, Armaturen montieren München, Baubora München',

    'og_image' => 'assets/og/sanitaer1.png',
    'hero_image' => '/public/assets/referenzen/sanitaer1.png',

    'badge_icon' => 'fa-solid fa-water',
    'badge_text' => 'Sanitärinstallation  | Seit 2010 Ihr Partner',
    'hero_title' => 'Sanitärinstallation – Ihr Experte für Bad & Sanitär',
    'hero_description' => 'Von der Montage neuer Armaturen bis zur kompletten Badinstallation – wir übernehmen alle Sanitärarbeiten fachgerecht, sauber und zum Festpreis. Über 900 zufriedene Kunden in München vertrauen uns.',

    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung in München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '900+', 'label' => 'Zufriedene Kunden'],
        ['icon' => 'fa-solid fa-bath', 'value' => '500+', 'label' => 'Installierte Bäder'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihre Sanitärinstallation – Drei Wege',
        'title' => '<span>Sanitärinstallation München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihre Sanitärinstallation. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist – abhängig vom Zustand Ihrer Leitungen und Ihren Wünschen.',
        'cards' => [
            [
                'title' => 'Sanitärinstallation Sanierung',
                'url' => '/public/leistungen/sanitaer/sanitaer-sanierung.php',
                'icon' => 'fa-solid fa-water',
                'description' => 'Professionelle Sanitärinstallation – Rohrverlegung, Abdichtung, Montage von Sanitärobjekten. Für eine sichere, dichte und langlebige Installation.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Sanitärinstallation Renovierung',
                'url' => '/public/leistungen/sanitaer/sanitaer-renovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Auffrischung – Austausch von Armaturen, WC, Waschbecken, modernes Design, frische Akzente.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Sanitärinstallation Modernisierung',
                'url' => '/public/leistungen/sanitaer/sanitaer-modernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Moderne Lösungen – smarte Armaturen, wassersparende Technik, Fußbodenheizung, Vorwandinstallationen, Design-Heizkörper.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile bei der Sanitärinstallation in München',
    'benefits_description' => 'Wir sorgen dafür, dass Ihr Bad funktioniert – zuverlässig, sicher und schön.',

    'benefits' => [
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Saubere Montage', 'description' => 'Wir arbeiten sauber und hinterlassen eine aufgeräumte Baustelle – keine unschönen Überraschungen.'],
        ['icon' => 'fa-solid fa-shield-alt', 'title' => 'Dichtheitsprüfung', 'description' => 'Wir prüfen alle Anschlüsse auf Dichtheit – 100% Sicherheit vor Wasserschäden.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Zukunftsorientiert', 'description' => 'Wir beraten zu modernen, wassersparenden Lösungen – sparen Sie Wasser und Geld.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Festpreisgarantie', 'description' => 'Transparente Kosten ohne böse Überraschungen – was wir versprechen, halten wir.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Wassersparend', 'description' => 'Moderne Armaturen reduzieren den Wasserverbrauch um bis zu 50%.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanitärinstallationen – für Ihre Sicherheit bei Baubora.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-bath', 'name' => 'Badinstallation'],
        ['icon' => 'fa-solid fa-toilet', 'name' => 'WC Montage'],
        ['icon' => 'fa-solid fa-shower', 'name' => 'Duschinstallation'],
        ['icon' => 'fa-solid fa-faucet', 'name' => 'Armaturen montieren'],
        ['icon' => 'fa-solid fa-sink', 'name' => 'Waschbecken montieren'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Rohrleitungen'],
        ['icon' => 'fa-solid fa-truck', 'name' => 'Spülmaschine anschließen'],
        ['icon' => 'fa-solid fa-tint', 'name' => 'Warmwassergeräte'],
    ],

    'sub_services_title' => 'Unsere Sanitärleistungen in München im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-bath',
            'title' => 'Badinstallation',
            'description' => '<strong>Komplette Badinstallation in München – Ihr neues Bad funktioniert</strong><br><br>Im Rahmen Ihrer Badsanierung oder Modernisierung übernehmen wir die komplette Sanitärinstallation. Alles aus einer Hand – perfekt aufeinander abgestimmt.<br><br><strong>Leistungen:</strong><br>• Montage von Badewannen und Duschen<br>• Installation von Waschbecken und WC<br>• Montage von Armaturen und Thermostaten<br>• Anschluss von Spülmaschine und Waschmaschine<br>• Rohrverlegung in der Wand<br>• Dichtheitsprüfung aller Leitungen<br><br><strong>Vorteile:</strong><br>✓ Alles aus einer Hand – perfekt aufeinander abgestimmt<br>✓ Fachgerechte Ausführung nach aktuellen Normen<br>✓ Dichtheitsgarantie',
            'price' => 'nach Aufwand'
        ],
        [
            'icon' => 'fa-solid fa-toilet',
            'title' => 'WC Montage',
            'description' => '<strong>WC Montage in München – Moderne WCs professionell installieren</strong><br><br>Ob Stand-WC oder moderne Vorwandinstallation – wir montieren Ihr neues WC fachgerecht. Wir beraten Sie zur optimalen Lösung für Ihr Bad.<br><br><strong>Montagearten:</strong><br>• Stand-WC (klassisch, einfach zu installieren)<br>• Vorwandinstallation (modern, bodenfrei, leichte Reinigung)<br>• Wand-WC (ultramodern, schwebende Optik)<br>• Barrierefreies WC (höhenverstellbar, bodengleich)<br><br><strong>Vorteile:</strong><br>✓ Dichte und sichere Montage<br>✓ Optimale Positionierung und Höhe<br>✓ Bei Vorwandinstallation: zusätzlicher Stauraum möglich',
            'price' => '150 – 500 €'
        ],
        [
            'icon' => 'fa-solid fa-shower',
            'title' => 'Duschinstallation',
            'description' => '<strong>Duschinstallation in München – Modern, komfortabel, sicher</strong><br><br>Wir installieren Ihre neue Dusche – von der bodengleichen Dusche bis zur Duschkabine. Für mehr Komfort und Sicherheit in Ihrem Bad.<br><br><strong>Duscharten:</strong><br>• Bodengleiche Dusche (barrierefrei, modern)<br>• Duschwanne mit Aufbau (klassisch, einfach)<br>• Duschkabine mit Glaswänden (edel, offen)<br>• Duschsysteme mit Thermostat<br>• Regenduschen und Handbrausen<br><br><strong>Vorteile:</strong><br>✓ Fachgerechte Abdichtung der Dusche<br>✓ Optimale Höhe und Positionierung<br>✓ Beratung zu barrierefreien Lösungen',
            'price' => '200 – 800 €'
        ],
        [
            'icon' => 'fa-solid fa-faucet',
            'title' => 'Armaturen montieren',
            'description' => '<strong>Armaturen montieren in München – Modern, wassersparend, stilvoll</strong><br><br>Neue Armaturen werten Ihr Bad optisch auf und sparen gleichzeitig Wasser. Wir montieren alle Arten von Armaturen fachgerecht.<br><br><strong>Armaturenarten:</strong><br>• Einhebelmischer (einfach, präzise)<br>• Thermostatarmatur (konstante Temperatur)<br>• Berührungslose Armaturen (hygienisch, modern)<br>• Waschtischarmaturen (verschiedene Designs)<br>• Duscharmaturen (für Dusche und Badewanne)<br><br><strong>Vorteile:</strong><br>✓ Bis zu 50% Wasserersparnis<br>✓ Kein Tropfen mehr – dichte Montage<br>✓ Große Auswahl an Designs',
            'price' => '50 – 150 €'
        ],
    ],

    'intro_title' => 'Sanitärinstallation in München – Die Basis für ein funktionierendes Bad',
    'intro_text' => 'Eine fachgerechte Sanitärinstallation ist die Grundlage für ein komfortables, sicheres und langlebiges Bad. Fehler bei der Rohrverlegung, undichte Anschlüsse oder falsch dimensionierte Leitungen können zu teuren Folgeschäden führen. Unsere Sanitärinstallateure in München bringen die notwendige Erfahrung und Qualifikation mit, um Ihr Bad professionell auszustatten – von der Wasser- und Abwasserinstallation bis zur Montage von Badewanne, Dusche und WC. Über 900 zufriedene Kunden vertrauen auf Baubora.',

    'content_sections' => [
        [
            'title' => 'Sanitärinstallation in München – Neubau, Renovierung und Modernisierung',
            'text' => 'Ob Neubau, Renovierung oder Modernisierung – wir übernehmen alle Sanitärarbeiten in München:',
            'items' => [
                'Neubau – komplette Rohrverlegung, Installation von Bädern und Gäste-WCs',
                'Badsanierung – Demontage alter Sanitärobjekte, neue Rohrleitungen, Montage neuer Armaturen',
                'Modernisierung – Austausch alter Armaturen, WC, Badewanne gegen moderne, wassersparende Modelle',
                'Notfälle – Rohrbruch-Reparatur, undichte Anschlüsse, verstopfte Leitungen'
            ]
        ],
        [
            'title' => 'Unser Ablauf bei der Sanitärinstallation in München',
            'text' => 'Wir arbeiten systematisch, um ein perfektes Ergebnis zu erzielen:',
            'items' => [
                'Beratung zu Sanitärobjekten, Armaturen und Materialien – kostenlos',
                'Demontage alter Sanitärobjekte (bei Renovierung) – fachgerecht',
                'Rohrverlegung und Anschluss der Wasserleitungen – nach aktuellen Normen',
                'Abflussrohre mit Gefälle verlegen – für optimalen Wasserabfluss',
                'Montage von Badewanne, Dusche, WC, Waschbecken – präzise und sicher',
                'Montage von Armaturen und Thermostaten – moderne Technik',
                'Dichtheitsprüfung aller Leitungen und Anschlüsse – 100% Sicherheit',
                'Einweisung in die Bedienung und Pflege – damit Sie Bescheid wissen'
            ]
        ],
        [
            'title' => 'Warum professionelle Sanitärinstallation sich lohnt',
            'text' => 'Professionelle Sanitärinstallation ist eine Investition in Ihr Zuhause. Falsch verlegte Leitungen können zu Wasserschäden, Schimmel oder sogar statischen Problemen führen. Baubora verwendet hochwertige Materialien, arbeitet sauber und termingerecht – und gibt Ihnen 5 Jahre Garantie. Sparen Sie nicht an der Qualität – Ihre Wasserleitungen werden es Ihnen danken.'
        ],
    ],

    'comparison_title' => 'Vergleich moderner Sanitärlösungen für Ihr Zuhause in München',
    'comparison' => [
        ['renovierung' => 'Stand-WC', 'sanierung' => 'Klassisch, günstig', 'modernisierung' => 'Einfache Reinigung, leicht zu installieren'],
        ['renovierung' => 'Vorwand-WC', 'sanierung' => 'Modern, bodenfrei', 'modernisierung' => 'Leichte Reinigung, schwebende Optik, teurer'],
        ['renovierung' => 'Bodengleiche Dusche', 'sanierung' => 'Barrierefrei, modern', 'modernisierung' => 'Aufwändige Installation, sehr komfortabel'],
    ],

    'process_steps' => [
        ['title' => 'Beratung & Planung', 'description' => 'Wir beraten Sie zu Sanitärobjekten, Armaturen und Installationstechnik – kostenlos.'],
        ['title' => 'Kostenloses Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot ohne versteckte Kosten.'],
        ['title' => 'Demontage (bei Renovierung)', 'description' => 'Fachgerechter Ausbau alter Sanitärobjekte – sauber und termingerecht.'],
        ['title' => 'Rohrinstallation', 'description' => 'Verlegung von Wasser- und Abwasserleitungen – nach aktuellen Normen.'],
        ['title' => 'Montage', 'description' => 'Montage von Badewanne, WC, Waschbecken, Armaturen – präzise und sicher.'],
        ['title' => 'Dichtheitsprüfung', 'description' => 'Prüfung aller Leitungen auf Dichtheit – 100% Sicherheit vor Wasserschäden.'],
        ['title' => 'Einweisung & Übergabe', 'description' => 'Einweisung in die Bedienung und gemeinsame Abnahme – erst wenn Sie zufrieden sind.'],
    ],

    'pricing_title' => 'Was kostet eine Sanitärinstallation in München?',
    'pricing_description' => 'Die Kosten hängen vom Umfang der Arbeiten, den gewählten Sanitärobjekten und dem Aufwand ab.',

    'pricing' => [
        ['service' => 'WC Montage (Stand)', 'price' => '150 – 250 €', 'details' => 'Montage und Anschluss eines Stand-WCs'],
        ['service' => 'WC Montage (Vorwand)', 'price' => '300 – 500 €', 'details' => 'Inkl. Vorwandinstallation'],
        ['service' => 'Waschbecken montieren', 'price' => '100 – 200 €', 'details' => 'Montage und Anschluss'],
        ['service' => 'Armaturen montieren', 'price' => '50 – 150 €', 'details' => 'Pro Armatur'],
        ['service' => 'Dusche installieren', 'price' => '200 – 800 €', 'details' => 'Je nach Duschtyp und Aufwand'],
        ['service' => 'Badewanne installieren', 'price' => '300 – 700 €', 'details' => 'Je nach Wannentyp und Aufwand'],
    ],

    'pricing_note' => 'Die genannten Preise sind Richtwerte. Sanitärobjekte und Armaturen werden separat berechnet. Nach einer Besichtigung erhalten Sie ein detailliertes Festpreisangebot.',

    'faqs' => [
        ['question' => 'Wie lange hält eine Sanitärinstallation in München?', 'answer' => 'Bei fachgerechter Ausführung und hochwertigen Materialien hält eine Sanitärinstallation 20-30 Jahre. Armaturen und Dichtungen sollten früher ausgetauscht werden (10-15 Jahre). Baubora gibt Ihnen 5 Jahre Garantie.'],
        ['question' => 'Was kostet eine komplette Badinstallation in München?', 'answer' => 'Die reinen Installationskosten für ein durchschnittliches Bad (ca. 8-12 m²) liegen zwischen 2.000 und 5.000 €, zuzüglich Material (Fliesen, Sanitärobjekte, Armaturen). Ein Komplettpaket mit allem kann 8.000-15.000 € kosten. Baubora erstellt Ihnen ein transparentes Angebot.'],
        ['question' => 'Kann ich eine Spülmaschine selbst anschließen?', 'answer' => 'Ja, wenn Sie handwerklich geschickt sind und die Anschlüsse vorhanden sind. Der Anschluss an Wasser und Abwasser ist einfach. Bei Unsicherheit oder fehlenden Anschlüssen sollten Sie einen Fachmann beauftragen – Baubora hilft Ihnen gerne.'],
        ['question' => 'Wie oft sollte man Armaturen austauschen?', 'answer' => 'Hochwertige Armaturen halten 10-15 Jahre. Bei Kalkablagerungen, Undichtigkeiten oder wenn die Optik nicht mehr gefällt, ist ein Austausch sinnvoll. Baubora berät Sie zu modernen, wassersparenden Modellen.'],
        ['question' => 'Was kostet eine Vorwandinstallation in München?', 'answer' => 'Eine Vorwandinstallation (Material und Montage) kostet 300-600 €. Dazu kommen die Kosten für WC und Spülkasten (200-600 €). Insgesamt 500-1.200 €. Baubora erstellt Ihnen ein individuelles Angebot.'],
        ['question' => 'Wie erkenne ich eine undichte Stelle in der Wand?', 'answer' => 'Typische Anzeichen sind: feuchte Stellen, abblätternde Farbe, Stockflecken, plötzlich erhöhte Wasserrechnung oder rauschende Geräusche. Baubora ortet die Leckage mit modernen Messgeräten, ohne die Wand aufzustemmen.'],
        ['question' => 'Führen Sie auch Sanitärinstallationen in Münchner Altbauten durch?', 'answer' => 'Ja, Baubora hat umfangreiche Erfahrung mit Sanitärinstallationen in Altbauten in ganz München (Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing). Besonders in Altbauten ist eine gründliche Planung wichtig.'],
    ],

    'faqs_title' => 'Häufige Fragen zur Sanitärinstallation in München',

    'gallery_title' => 'Sanitärinstallation München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/sanitaer1.png', 'alt' => 'Badinstallation München', 'caption' => 'Badinstallation in München – Komplett aus einer Hand'],
        ['url' => 'assets/referenzen/sanitaer2.png', 'alt' => 'WC Montage München', 'caption' => 'WC Montage in München – Fachgerecht installiert'],
        ['url' => 'assets/referenzen/sanitaer3.png', 'alt' => 'Armaturen Montage München', 'caption' => 'Armaturen Montage in München – Moderne, wassersparende Technik'],
    ],

    'service_areas_title' => 'Unsere Servicegebiete für Sanitärinstallation in München',
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Sanitärinstallation für Ihr Bad in München?',
    'cta_text' => 'Vereinbaren Sie einen Termin für ein unverbindliches Beratungsgespräch. Baubora erstellt Ihnen ein transparentes Festpreisangebot. Über 900 zufriedene Kunden vertrauen uns bereits.',
    'cta_button' => 'Jetzt Angebot anfragen',
    
    'calculator_link' => '/sanitaer-kostenrechner.php',
    'calculator_text' => 'Sanitär Kostenrechner',
];

include __DIR__ . '/service-template.php';
?>