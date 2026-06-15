<?php
// fassadensanierung.php
// Fassadensanierung München - Professionelle Fassadeninstandsetzung

$serviceData = [
    'slug' => 'fassadensanierung',
    'short_name' => 'Fassadensanierung',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Fassadensanierung - Professionelle Fassadeninstandsetzung | Baubora',
    'description' => '✅ Professionelle Fassadensanierung ✅ Wärmedämmung ✅ Putzarbeiten ✅ Fassadenanstriche ✅ Riss- und Schimmelsanierung ✅ Bis zu 70% Energieeinsparung ✅ KfW/BAFA Förderung möglich.',
    'keywords' => 'Fassadensanierung München, Wärmedämmverbundsystem München, Fassadenputz München, Fassadenanstrich München, RissSanierung, Schimmelsanierung Fassade, Baubora München',

    'og_image' => 'assets/og/fassadensanierung1.png',
    'hero_image' => '/public/assets/referenzen/fassadensanierung1.png',

    'badge_icon' => 'fa-solid fa-building',
    'badge_text' => 'Fassadensanierung | Seit 2010 Ihr Partner',
    'hero_title' => 'Fassadensanierung – Ihre Hausfassade professionell instand setzen',
    'hero_description' => 'Risse, Ausblühungen, Algenbewuchs oder eine unzureichende Dämmung: Eine professionelle Fassadensanierung in München schützt Ihr Haus vor Witterung, senkt Energiekosten und steigert den Immobilienwert. Über 250 zufriedene Kunden vertrauen uns.',

    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung in München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '250+', 'label' => 'Sanierte Fassaden'],
        ['icon' => 'fa-solid fa-leaf', 'value' => 'bis 70%', 'label' => 'Energieeinsparung'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-hand-holding-euro', 'value' => 'bis 35%', 'label' => 'Förderung möglich'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihre Fassade – Drei Wege',
        'title' => '<span>Fassadensanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihre Fassade. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist – abhängig vom Zustand, Ihren Wünschen und Ihrem Budget.',
        'cards' => [
            [
                'title' => 'Fassadensanierung',
                'url' => '/public/leistungen/fassadensanierung/fassadensanierung.php',
                'icon' => 'fa-solid fa-hammer',
                'description' => 'Professionelle Fassadensanierung – Reparatur von Putzschäden, Rissen und Witterungsschäden. Für eine solide, dichte Fassade.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Fassadenrenovierung',
                'url' => '/public/leistungen/fassadensanierung/fassadenrenovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Aufwertung – neuer Anstrich, frische Farben, moderne Putzstrukturen. Für eine schöne, gepflegte Optik.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Fassadenmodernisierung',
                'url' => '/public/leistungen/fassadensanierung/fassadenmodernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Moderne Lösungen – Wärmedämmverbundsystem (WDVS), energetische Sanierung, smarte Fassadentechnik. Für maximale Energieeffizienz.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile bei der Fassadensanierung in München',
    'benefits_description' => 'Wir machen Ihre Fassade wieder dicht, energieeffizient und optisch ansprechend – mit nachhaltigen Materialien und fachgerechter Ausführung.',

    'benefits' => [
        ['icon' => 'fa-solid fa-temperature-high', 'title' => 'Energieeffizienz', 'description' => 'Senken Sie Ihre Heizkosten durch optimale Dämmung – bis zu 70% Ersparnis.'],
        ['icon' => 'fa-solid fa-water', 'title' => 'Wetterschutz', 'description' => 'Schützen Sie Ihr Haus vor Regen, Frost, Hitze und Witterungseinflüssen.'],
        ['icon' => 'fa-solid fa-brush', 'title' => 'Optische Aufwertung', 'description' => 'Neue Farben, moderne Putzstrukturen für ein frisches, zeitgemäßes Aussehen.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Wertsteigerung', 'description' => 'Steigern Sie den Marktwert Ihrer Immobilie in München nachhaltig.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Förderberatung', 'description' => 'Wir prüfen KfW- und BAFA-Fördermöglichkeiten für Ihre Fassade.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-layer-group', 'name' => 'Wärmedämmverbundsystem (WDVS)'],
        ['icon' => 'fa-solid fa-brush', 'name' => 'Fassadenputz erneuern'],
        ['icon' => 'fa-solid fa-palette', 'name' => 'Fassadenanstrich'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'name' => 'RissSanierung'],
        ['icon' => 'fa-solid fa-biohazard', 'name' => 'Schimmelsanierung Fassade'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Ausblühungen entfernen'],
        ['icon' => 'fa-solid fa-microscope', 'name' => 'Fassadenanalyse & Beratung'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'name' => 'Förderberatung (KfW, BAFA)'],
    ],

    'sub_services_title' => 'Unsere Fassadensanierungs-Leistungen im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-layer-group',
            'title' => 'Wärmedämmverbundsystem (WDVS)',
            'description' => '<strong>Wärmedämmverbundsystem – Energie sparen mit System</strong><br><br>Ein WDVS ist die effektivste Methode, um Ihre Fassade energetisch zu sanieren und gleichzeitig optisch aufzuwerten.<br><br><strong>Unser WDVS-Aufbau:</strong><br>• Dämmstoffplatten (EPS, Mineralwolle, Holzfaser)<br>• Armierungsschicht mit Gewebe<br>• Grundputz<br>• Oberputz (Edelputz, Kratzputz, Strukturputz)<br>• Schlussbeschichtung<br><br><strong>Vorteile:</strong><br>✓ Bis zu 70% Energieeinsparung<br>✓ Attraktive Förderung durch KfW/BAFA (bis zu 35%)<br>✓ Verbesserter Schallschutz<br>✓ Wertsteigerung der Immobilie',
            'price' => '120 – 250 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-brush',
            'title' => 'Fassadenputz erneuern',
            'description' => '<strong>Fassadenputz erneuern – Frische Optik und Schutz</strong><br><br>Alter, rissiger oder abblätternder Putz schützt die Fassade nicht mehr ausreichend und lässt das Haus ungepflegt wirken.<br><br><strong>Unsere Putzarten:</strong><br>• Mineralputz – atmungsaktiv, diffusionsoffen<br>• Kunstharzputz – besonders widerstandsfähig<br>• Silikonharzputz – wasserabweisend, schmutzabweisend<br>• Kalkputz – natürlich, reguliert Feuchtigkeit<br>• Lehmputz – ökologisch, reguliert Raumklima<br><br><strong>Vorteile:</strong><br>✓ Schutz vor Witterung<br>✓ Frisches, modernes Erscheinungsbild<br>✓ Individuelle Farb- und Strukturwahl',
            'price' => '60 – 120 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-hand-holding-heart',
            'title' => 'RissSanierung',
            'description' => '<strong>RissSanierung – Schäden fachgerecht beheben</strong><br><br>Risse in der Fassade sind nicht nur optisch störend, sondern können auch zu Feuchtigkeitsschäden führen.<br><br><strong>Unser RissSanierungs-Verfahren:</strong><br>• Rissanalyse und Ursachenforschung<br>• Reinigung und Vorbereitung des Risses<br>• Verfüllung mit speziellem Rissmörtel<br>• Bei Setzrissen: Injektionsverfahren<br>• Armierung und Überspachtelung<br><br><strong>Vorteile:</strong><br>✓ Dauerhafte Abdichtung<br>✓ Vermeidung von Folgeschäden<br>✓ Optisch unsichtbare Reparatur',
            'price' => '50 – 150 €/lfm'
        ],
        [
            'icon' => 'fa-solid fa-palette',
            'title' => 'Fassadenanstrich',
            'description' => '<strong>Fassadenanstrich – Farbe mit Schutzfunktion</strong><br><br>Ein hochwertiger Fassadenanstrich wertet Ihr Haus optisch auf und schützt es gleichzeitig vor Witterungseinflüssen.<br><br><strong>Unsere Farben:</strong><br>• Silikatfarbe – mineralisch, diffusionsoffen<br>• Dispersionsfarbe – wasserbasiert, deckend<br>• Silikonharzfarbe – wasserabweisend, atmungsaktiv<br><br><strong>Vorteile:</strong><br>✓ UV-beständig, farbecht<br>✓ Atmungsaktiv (beugt Schimmel vor)<br>✓ Schmutzabweisend (Lotuseffekt)<br>✓ Große Farbauswahl',
            'price' => '30 – 70 €/m²'
        ],
    ],

    'intro_title' => 'Fassadensanierung in München – Investieren Sie in die Zukunft Ihres Hauses',
    'intro_text' => 'Die Fassade ist die Visitenkarte Ihres Hauses. Sie schützt die Bausubstanz vor Wind, Wetter und Temperaturschwankungen. Eine beschädigte, ungedämmte oder optisch veraltete Fassade kann zu erheblichen Problemen führen: Wärmeverlust, Feuchtigkeitsschäden, Schimmelbildung und nicht zuletzt einem sinkenden Immobilienwert. Eine professionelle Fassadensanierung in München behebt diese Mängel nachhaltig. Mit BAUBORA erhalten Sie bis zu 35% Förderung durch KfW und BAFA.',

    'content_sections' => [
        [
            'title' => 'Wann ist eine Fassadensanierung in München sinnvoll?',
            'text' => 'Nicht jede kleine Unregelmäßigkeit erfordert eine komplette Sanierung. Eine Fassadensanierung wird jedoch empfohlen, wenn:',
            'items' => [
                'Risse oder Abplatzungen im Putz sichtbar sind',
                'Die Farbe ausbleicht, abblättert oder sich Algen, Moos oder Flechten gebildet haben',
                'Sie hohe Heizkosten haben (unzureichende Dämmung)',
                'Feuchtigkeit von außen eindringt (innen feuchte Stellen, Schimmel)',
                'Die Fassade nicht mehr den heutigen energetischen Standards entspricht',
                'Sie die Optik Ihres Hauses grundlegend verbessern möchten'
            ]
        ],
        [
            'title' => 'Fassadensanierung in München – Die unterschiedlichen Varianten',
            'text' => 'Je nach Zustand und Zielen kommen verschiedene Sanierungsvarianten in Frage:',
            'items' => [
                'Reine optische Sanierung: Putzreparatur, Reinigung, neuer Anstrich',
                'Teilsanierung: Betroffene Bereiche punktuell instand setzen',
                'Energetische Sanierung: Aufbringen eines Wärmedämmverbundsystems (WDVS)',
                'Komplettsanierung: Alter Putz wird komplett entfernt, neuer Putz + Dämmung + Anstrich'
            ]
        ],
        [
            'title' => 'Warum eine professionelle Fassadensanierung wichtig ist',
            'text' => 'Die Fassade ist ein komplexes System aus Putz, Mauerwerk und Dämmschichten. Fehler bei der Sanierung können teure Folgeschäden verursachen. Falsche Materialien können die Atmungsaktivität der Fassade beeinträchtigen und zu Schimmelbildung führen. Eine unsachgemäße Dämmung kann Wärmebrücken verursachen. Baubora arbeitet mit geprüften Systemen und garantiert fachgerechte Ausführung.'
        ],
    ],

    'comparison_title' => 'Fassadensanierung im Vergleich zu Renovierung & Modernisierung',
    'comparison' => [
        ['renovierung' => 'Optische Auffrischung', 'sanierung' => 'Reparatur von Schäden', 'modernisierung' => 'Energetische Verbesserung'],
        ['renovierung' => 'Neuer Anstrich', 'sanierung' => 'Putzreparatur, RissSanierung', 'modernisierung' => 'Wärmedämmverbundsystem (WDVS)'],
        ['renovierung' => 'Geringe Investition', 'sanierung' => 'Mittlere Investition', 'modernisierung' => 'Höhere Investition, aber hohe Einsparungen'],
    ],

    'process_steps' => [
        ['title' => 'Kostenlose Erstberatung', 'description' => 'Wir besprechen Ihre Wünsche, machen erste Fotos oder kommen vor Ort vorbei.'],
        ['title' => 'Vor-Ort-Analyse', 'description' => 'Wir prüfen den Zustand des Putzes, bestehende Schäden, Feuchtigkeit und Dämmeigenschaften.'],
        ['title' => 'Sanierungskonzept & Angebot', 'description' => 'Sie erhalten einen detaillierten Plan mit allen Maßnahmen und transparenten Kosten.'],
        ['title' => 'Förderberatung', 'description' => 'Wir prüfen mögliche KfW- oder BAFA-Zuschüsse für energetische Maßnahmen.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen Sie Putzart, Farbe und Struktur Ihrer Fassade.'],
        ['title' => 'Professionelle Ausführung', 'description' => 'Unsere Fachkräfte sanieren Ihre Fassade termingerecht und sauber.'],
        ['title' => 'Abnahme & Übergabe', 'description' => 'Wir prüfen gemeinsam das Ergebnis – Ihre Fassade ist wieder dicht und schön.'],
    ],

    'pricing_title' => 'Was kostet eine Fassadensanierung in München?',
    'pricing_description' => 'Die Kosten hängen von Größe, Zustand, Materialwahl und gewünschten Maßnahmen ab. Nach einer Besichtigung erhalten Sie ein individuelles Festpreisangebot.',

    'pricing' => [
        ['service' => 'Fassadenreinigung', 'price' => '15 – 35 €/m²', 'details' => 'Hochdruckreinigung, schonende Verfahren'],
        ['service' => 'Fassadenanstrich', 'price' => '30 – 70 €/m²', 'details' => 'Material und Ausführung, je nach Farbe und Putz'],
        ['service' => 'Putzreparatur', 'price' => '50 – 120 €/m²', 'details' => 'Je nach Schadensbild und Fläche'],
        ['service' => 'Wärmedämmverbundsystem (WDVS)', 'price' => '120 – 250 €/m²', 'details' => 'Inkl. Dämmung, Putz und Beschichtung'],
        ['service' => 'RissSanierung', 'price' => '50 – 150 €/lfm', 'details' => 'Je nach Rissbreite und -tiefe'],
    ],

    'pricing_note' => 'Bei einer Kombination mehrerer Leistungen (z. B. WDVS + Anstrich) gewähren wir attraktive Paketpreise. Fördersätze von KfW und BAFA können die Investitionskosten erheblich senken – wir beraten Sie gerne.',

    'faqs' => [
        ['question' => 'Wie lange dauert eine Fassadensanierung in München?', 'answer' => 'Eine einfache Fassadenreinigung mit Anstrich dauert etwa 3-7 Tage. Ein Wärmedämmverbundsystem (WDVS) benötigt je nach Größe und Witterung 2-4 Wochen. Trocknungszeiten der Putze und Beschichtungen müssen dabei berücksichtigt werden.'],
        ['question' => 'Gibt es Förderungen für die Fassadensanierung in München?', 'answer' => 'Ja. Für energetische Fassadensanierungen (WDVS) gewährt die KfW Zuschüsse oder zinsgünstige Darlehen. Auch die BAFA fördert Einzelmaßnahmen an der Gebäudehülle. Baubora hilft Ihnen bei der Antragstellung.'],
        ['question' => 'Was kostet eine Fassadensanierung pro Quadratmeter?', 'answer' => 'Die Kosten variieren stark: Ein reiner Anstrich kostet ab 30 €/m², eine WDVS-Sanierung liegt zwischen 120 und 250 €/m². Entscheidend sind Putzart, Dämmstoffdicke, Gerüstkosten und eventuelle Vorarbeiten.'],
        ['question' => 'Wie oft muss eine Fassade saniert werden?', 'answer' => 'Bei fachgerechter Ausführung hält eine Fassadensanierung 20-30 Jahre. Ein reiner Anstrich ist bereits nach 8-12 Jahren fällig. Regelmäßige Inspektionen (alle 5 Jahre) verlängern die Lebensdauer.'],
        ['question' => 'Kann ich meine Fassade selbst streichen?', 'answer' => 'Kleinere Ausbesserungen sind möglich. Bei kompletten Anstrichen oder Putzarbeiten raten wir zu einem Fachbetrieb. Gründe: Sicherheit (Gerüst), fachgerechte Untergrundvorbereitung, Wahl des richtigen Materials und Gewährleistung.'],
        ['question' => 'Was ist der Unterschied zwischen WDVS und Vorsatzschale?', 'answer' => 'Ein WDVS wird direkt auf die bestehende Fassade aufgebracht. Eine Vorsatzschale ist eine separate, vorgehängte Konstruktion (meist aus Holz oder Metall). WDVS ist kostengünstiger und die häufigere Lösung.'],
        ['question' => 'Sanieren Sie auch Fassaden in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat umfangreiche Erfahrung mit Fassadensanierungen in Altbauten in ganz München (Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing).'],
    ],

    'faqs_title' => 'Häufige Fragen zur Fassadensanierung in München',

    'gallery_title' => 'Fassadensanierung München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/fassadensanierung1.png', 'alt' => 'Fassadensanierung München - WDVS vorher nachher', 'caption' => 'Fassadensanierung in München – WDVS mit moderner Optik'],
        ['url' => 'assets/referenzen/fassadensanierung2.png', 'alt' => 'Fassadenputz erneuert München', 'caption' => 'Fassadenputz erneuert in München – Frischer Look'],
        ['url' => 'assets/referenzen/fassadensanierung3.png', 'alt' => 'Moderne Fassadengestaltung München', 'caption' => 'Moderne Fassadengestaltung in München – Zeitgemäß & stilvoll'],
    ],

    'service_areas_title' => 'Unsere Servicegebiete für Fassadensanierung in München',
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Bereit für Ihre Fassadensanierung in München?',
    'cta_text' => 'Lassen Sie Ihre Fassade von unseren Experten prüfen. Wir erstellen ein individuelles Sanierungskonzept mit Festpreisgarantie und beraten Sie zu Fördermöglichkeiten. Über 250 zufriedene Kunden vertrauen auf Baubora.',
    'cta_button' => 'Kostenlose Beratung anfragen',
    
    'calculator_link' => '/fassadensanierung-kostenrechner.php',
    'calculator_text' => 'Fassadensanierung Kostenrechner',
];

include __DIR__ . '/service-template.php';
?>