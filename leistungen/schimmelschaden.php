<?php
// schimmelschaden.php
// Schimmelschaden Sanierung München - Professionelle Schimmelentfernung

$serviceData = [
    'slug' => 'schimmelschaden',
    'short_name' => 'Schimmelschaden Sanierung',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Schimmelschaden Sanierung - Professionelle Schimmelentfernung | Baubora',
    'description' => '✅ Professionelle Schimmelschaden Sanierung in München ✅ Schimmelentfernung ✅ Ursachenbeseitigung ✅ Gesundes Wohnklima ✅ 800+ sanierte Schäden.',
    'keywords' => 'Schimmelschaden Sanierung München, Schimmelentfernung München, Schimmelbekämpfung, Schimmelsanierung München, Baubora München',

    'og_image' => 'assets/og/schimmelschaden1.png',
    'hero_image' => '/public/assets/referenzen/schimmelschaden1.png',

    'badge_icon' => 'fa-solid fa-biohazard',
    'badge_text' => 'Schimmelschaden Sanierung | Seit 2010 Ihr Partner in München',
    'hero_title' => 'Schimmelschaden Sanierung – Gesundes Wohnklima ohne Schimmel',
    'hero_description' => 'Schimmel in der Wohnung ist nicht nur unschön, sondern auch gesundheitsgefährdend. Wir entfernen Schimmel fachgerecht und beseitigen die Ursachen dauerhaft. Über 800 erfolgreich sanierte Schimmelschäden.',

    'stats' => [
        ['icon' => 'fa-regular fa-smile', 'value' => '800+', 'label' => 'Sanierte Schimmelschäden'],
        ['icon' => 'fa-solid fa-microscope', 'value' => '100%', 'label' => 'Ursachenbeseitigung'],
        ['icon' => 'fa-solid fa-shield-alt', 'value' => '5 Jahre', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'value' => 'Gesundheit', 'label' => 'Ihrer Familie'],
        ['icon' => 'fa-solid fa-leaf', 'value' => 'Nachhaltig', 'label' => 'Lösungen'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihr Schimmelschaden – Drei Wege',
        'title' => '<span>Schimmelschaden Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihren Schimmelschaden. Wir entfernen Schimmel fachgerecht und beseitigen die Ursachen dauerhaft – für ein gesundes Wohnklima.',
        'cards' => [
            [
                'title' => 'Schimmelschaden Sanierung',
                'url' => '/public/leistungen/schimmelschaden/schimmelschaden-sanierung.php',
                'icon' => 'fa-solid fa-biohazard',
                'description' => 'Professionelle Schimmelsanierung – Schimmelentfernung, Ursachenanalyse, Sanierung von Schimmelschäden. Für ein gesundes Wohnklima.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Schimmelschaden Renovierung',
                'url' => '/public/leistungen/schimmelschaden/schimmelschaden-renovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Wiederherstellung – Putzreparatur, Malerarbeiten, neue Oberflächen nach der Schimmelentfernung.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Schimmelschaden Modernisierung',
                'url' => '/public/leistungen/schimmelschaden/schimmelschaden-modernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Präventive Modernisierung – Lüftungssysteme, Feuchtigkeitssensoren, Anti-Schimmel-Beschichtungen für mehr Sicherheit.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile bei der Schimmelsanierung in München',
    'benefits_description' => 'Wir bekämpfen nicht nur den Schimmel, sondern beseitigen auch die Ursachen für ein dauerhaft schimmelfreies Zuhause.',

    'benefits' => [
        ['icon' => 'fa-solid fa-microscope', 'title' => 'Ursachenanalyse', 'description' => 'Präzise Analyse der Schimmelursachen (Feuchtigkeit, Lüftung, Bauschäden) – professionell und gründlich.'],
        ['icon' => 'fa-solid fa-biohazard', 'title' => 'Fachgerechte Entfernung', 'description' => 'Professionelle Schimmelentfernung mit Spezialgeräten und Schutzausrüstung – sicher für Sie und Ihre Familie.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Nachhaltige Lösung', 'description' => 'Ursachenbeseitigung für dauerhaften Erfolg – kein wiederkehrender Schimmel.'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'title' => 'Gesundheitsschutz', 'description' => 'Schutz Ihrer Familie vor gesundheitlichen Risiken durch Schimmel – Allergien, Asthma, Atemwegserkrankungen.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Wertsteigerung', 'description' => 'Eine schimmelfreie Immobilie steigert den Marktwert und die Attraktivität.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-microscope', 'name' => 'Schimmelanalyse'],
        ['icon' => 'fa-solid fa-biohazard', 'name' => 'Schimmelentfernung'],
        ['icon' => 'fa-solid fa-fan', 'name' => 'Raumluftreinigung'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Feuchtigkeitsmessung'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Renovierung nach Schimmel'],
        ['icon' => 'fa-solid fa-house-flood', 'name' => 'Schimmelprävention'],
        ['icon' => 'fa-solid fa-file-signature', 'name' => 'Gutachten & Dokumentation'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'name' => 'Sanierung von Folgeschäden'],
    ],

    'sub_services_title' => 'Unsere Schimmelsanierungs-Leistungen in München im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-microscope',
            'title' => 'Schimmelanalyse',
            'description' => '<strong>Professionelle Schimmelanalyse in München – Ursachenfindung ist das A und O</strong><br><br>Bevor wir mit der Sanierung beginnen, analysieren wir die Art des Schimmels und die Ursachen. Eine gründliche Analyse ist entscheidend für den Sanierungserfolg.<br><br><strong>Analyse-Methoden:</strong><br>• Sichtprüfung und Feuchtemessung<br>• Abklatschproben (mikrobiologische Untersuchung)<br>• Raumluftmessung (Schimmelsporen in der Luft)<br>• Thermografie (Wärmebild zur Ortung von Kältebrücken)<br>• Bauteilöffnung (bei Verdacht auf verdeckten Schimmel)<br><br><strong>Vorteile:</strong><br>✓ Genaue Identifikation der Schimmelart<br>✓ Präzise Ursachenfindung<br>✓ Grundlage für effektive Sanierung',
            'price' => '150 – 400 €'
        ],
        [
            'icon' => 'fa-solid fa-biohazard',
            'title' => 'Schimmelentfernung',
            'description' => '<strong>Fachgerechte Schimmelentfernung in München – Sicher und effektiv</strong><br><br>Wir entfernen Schimmel mit professionellen Methoden und schützen dabei Ihre Gesundheit. Unsere Mitarbeiter arbeiten mit Schutzausrüstung und Spezialgeräten.<br><br><strong>Sanierungsverfahren:</strong><br>• Mechanische Entfernung (Abschleifen, Fräsen)<br>• Chemische Behandlung mit Schimmeltötenden Mitteln<br>• Thermische Behandlung (Heißluft bei starkem Befall)<br>• Trockeneisstrahlen (schonende Methode)<br>• Ozonbehandlung (bei starkem Geruch)<br><br><strong>Vorteile:</strong><br>✓ Vollständige Entfernung des Schimmels<br>✓ Keine Gesundheitsrisiken durch Schutzausrüstung<br>✓ Fachgerechte Entsorgung der Rückstände',
            'price' => '80 – 250 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-fan',
            'title' => 'Raumluftreinigung',
            'description' => '<strong>Raumluftreinigung in München – Befreite Luft nach der Sanierung</strong><br><br>Nach der Schimmelentfernung reinigen wir die Raumluft von Schimmelsporen und Gerüchen. So stellen wir sicher, dass Ihre Wohnung wieder gesunde Luft hat.<br><br><strong>Reinigungsverfahren:</strong><br>• HEPA-Filter (entfernt Schimmelsporen aus der Luft)<br>• UV-C-Licht (tötet Schimmelsporen ab)<br>• Luftwäscher (bindet Partikel)<br>• Aktivkohlefilter (bindet Gerüche)<br><br><strong>Vorteile:</strong><br>✓ Entfernung von Schimmelsporen aus der Luft<br>✓ Beseitigung von muffigen Gerüchen<br>✓ Gesundes Raumklima nach der Sanierung',
            'price' => '200 – 500 €'
        ],
        [
            'icon' => 'fa-solid fa-water',
            'title' => 'Feuchtigkeitsmessung',
            'description' => '<strong>Professionelle Feuchtigkeitsmessung in München – Basis jeder Schimmelsanierung</strong><br><br>Eine gründliche Feuchtigkeitsmessung ist die Grundlage jeder erfolgreichen Schimmelsanierung. Wir nutzen modernste Messgeräte für präzise Ergebnisse.<br><br><strong>Messmethoden:</strong><br>• Kapazitive Feuchtemessung (zerstörungsfrei)<br>• Widerstandsmessung (für genaue Werte)<br>• CM-Messung (für Beton und Estrich)<br>• Thermografie (Wärmebild für Feuchteverteilung)<br><br><strong>Vorteile:</strong><br>✓ Präzise Bestimmung der Feuchtigkeit<br>✓ Identifikation aller feuchten Bereiche<br>✓ Grundlage für gezielte Trocknung',
            'price' => '100 – 300 €'
        ],
    ],

    'intro_title' => 'Schimmelschaden Sanierung in München – Gesundheit und Bausubstanz schützen',
    'intro_text' => 'Schimmel in der Wohnung ist nicht nur ein optisches Problem – er stellt eine ernsthafte Gesundheitsgefahr dar. Schimmelsporen können Allergien, Asthma und andere Atemwegserkrankungen auslösen oder verschlimmern. Besonders gefährdet sind Kinder, ältere Menschen und Personen mit geschwächtem Immunsystem. Gleichzeitig greift Schimmel die Bausubstanz an und kann langfristig zu massiven Bauschäden führen. BAUBORA ist Ihr Partner für professionelle Schimmelsanierung in München mit über 800 erfolgreich sanierten Fällen.',

    'content_sections' => [
        [
            'title' => 'Typische Ursachen für Schimmel in der Wohnung in München',
            'text' => 'Schimmel entsteht immer dort, wo Feuchtigkeit auf unzureichend belüftete oder baulich ungünstige Bedingungen trifft. Die häufigsten Ursachen sind:',
            'items' => [
                'Unzureichendes Lüftungsverhalten (besonders in Schlafzimmern und Bädern)',
                'Bauliche Mängel (Wärmebrücken, unzureichende Dämmung)',
                'Wasserschäden (Rohrbruch, undichte Stelle, eindringende Feuchtigkeit)',
                'Kondenswasser an kalten Außenwänden oder Fenstern',
                'Aufsteigende Feuchtigkeit aus dem Keller (bei fehlender Horizontalsperre)',
                'Falsches Heizverhalten (zu niedrige Raumtemperaturen)'
            ]
        ],
        [
            'title' => 'Unser Schimmelsanierungs-Prozess in München',
            'text' => 'Wir gehen bei der Schimmelsanierung systematisch und nachhaltig vor:',
            'items' => [
                'Schadensanalyse und Ursachenforschung (Feuchtemessung, Thermografie)',
                'Einkapselung des Arbeitsbereichs (Schutz vor Sporenflug)',
                'Fachgerechte Entfernung des Schimmels (mechanisch und/oder chemisch)',
                'Behandlung mit Schutzmitteln (Vorbeugung gegen Neubefall)',
                'Beseitigung der Ursachen (Verbesserung der Lüftung, Behebung von Bauschäden)',
                'Erneute Messung zur Erfolgskontrolle',
                'Bei Bedarf: Renovierung und Wiederherstellung der Oberflächen'
            ]
        ],
        [
            'title' => 'Warum eine professionelle Schimmelsanierung entscheidend ist',
            'text' => 'Viele unterschätzen die Risiken einer unsachgemäßen Schimmelentfernung. Wer Schimmel einfach überstreicht oder mit Hausmitteln behandelt, riskiert eine Ausbreitung der Sporen und gesundheitliche Schäden. Zudem wird die Ursache nicht beseitigt, sodass der Schimmel immer wieder kommt. Baubora setzt auf professionelle Analyse, fachgerechte Entfernung mit Schutzausrüstung und dauerhafte Ursachenbeseitigung – für ein gesundes, schimmelfreies Zuhause.'
        ],
    ],

    'comparison_title' => 'Schimmelarten und ihre Besonderheiten in München',
    'comparison' => [
        ['renovierung' => 'Schwarzer Schimmel (Aspergillus niger)', 'sanierung' => 'Häufigste Art, stark gesundheitsgefährdend', 'modernisierung' => 'Aufwändige Sanierung nötig'],
        ['renovierung' => 'Grüner Schimmel (Penicillium)', 'sanierung' => 'Oft an Lebensmitteln, aber auch an Wänden', 'modernisierung' => 'Weniger gefährlich, aber behandlungsbedürftig'],
        ['renovierung' => 'Weißer Schimmel', 'sanierung' => 'Oft ein Zeichen von Baufäule', 'modernisierung' => 'Bauteilöffnung oft notwendig'],
    ],

    'process_steps' => [
        ['title' => 'Schadensanalyse', 'description' => 'Wir analysieren die Art und Ursache des Schimmels – mit modernster Messtechnik.'],
        ['title' => 'Angebot & Konzept', 'description' => 'Sie erhalten ein detailliertes Sanierungskonzept mit Festpreisgarantie.'],
        ['title' => 'Abschottung', 'description' => 'Wir schotten den Arbeitsbereich ab – kein Sporenflug in andere Räume.'],
        ['title' => 'Schimmelentfernung', 'description' => 'Fachgerechte Entfernung mit Spezialmethoden und Schutzausrüstung.'],
        ['title' => 'Ursachenbeseitigung', 'description' => 'Dauerhafte Lösung durch Behebung der Ursachen – kein wiederkehrender Schimmel.'],
        ['title' => 'Erfolgskontrolle', 'description' => 'Messung der Raumluft und Oberflächen auf Schimmelfreiheit – dokumentiert.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie 100% zufrieden sind.'],
    ],

    'faqs' => [
        ['question' => 'Ist Schimmel immer gesundheitsschädlich?', 'answer' => 'Nicht jeder Schimmel ist gleich gefährlich, aber grundsätzlich sollten Sie Schimmel immer professionell entfernen lassen. Besonders schwarzer Schimmel (Aspergillus niger) kann starke gesundheitliche Beschwerden auslösen. Baubora analysiert die Schimmelart und wählt die passende Sanierungsmethode.'],
        ['question' => 'Kann ich Schimmel selbst entfernen?', 'answer' => 'Kleine Schimmelflecken (bis 0,5 m²) können Sie mit Alkohol (70-80%) selbst entfernen. Bei größeren Flächen, wiederkehrendem Schimmel oder wenn gesundheitliche Beschwerden auftreten, sollten Sie unbedingt einen Fachbetrieb beauftragen. Baubora berät Sie kostenlos.'],
        ['question' => 'Was kostet eine Schimmelsanierung in München?', 'answer' => 'Die Kosten hängen von der Befallsgröße und der Ursache ab. Für kleinere Flächen (bis 5 m²) liegen die Kosten bei 500-1.500 €. Bei großflächigem Befall oder baulichen Ursachen kann die Sanierung mehrere tausend Euro kosten. Baubora erstellt Ihnen ein transparentes Festpreisangebot.'],
        ['question' => 'Wie lange dauert eine Schimmelsanierung in München?', 'answer' => 'Eine einfache Schimmelentfernung auf kleiner Fläche dauert 1-2 Tage. Bei umfangreichen Sanierungen mit Ursachenbeseitigung (z.B. Abdichtung von Außenwänden) kann die Maßnahme mehrere Wochen dauern.'],
        ['question' => 'Übernimmt die Versicherung die Kosten für Schimmelsanierung?', 'answer' => 'Das ist von der Ursache abhängig. Bei Schimmel durch einen versicherten Wasserschaden (z.B. Rohrbruch) übernimmt die Gebäudeversicherung die Kosten. Bei Schimmel durch bauliche Mängel oder falsches Lüftungsverhalten zahlen Sie in der Regel selbst. Baubora hilft Ihnen bei der Klärung.'],
        ['question' => 'Wie beuge ich Schimmel vor?', 'answer' => 'Richtig lüften (Stoßlüften 3-4x täglich 5-10 Minuten), ausreichend heizen (mindestens 18°C in allen Räumen), Feuchtigkeitsquellen reduzieren (Wäsche nicht in Wohnräumen trocknen), Raumtemperatur nicht zu stark absenken. Baubora berät Sie individuell.'],
        ['question' => 'Sanieren Sie auch Schimmel in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat umfangreiche Erfahrung mit Schimmelsanierungen in Altbauten in ganz München (Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing). Besonders in Altbauten sind gründliche Analyse und Ursachenbeseitigung wichtig.'],
    ],

    'faqs_title' => 'Häufige Fragen zur Schimmelsanierung in München',

    'gallery_title' => 'Schimmelsanierung München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/schimmelschaden1.png', 'alt' => 'Schimmelentfernung vorher nachher München', 'caption' => 'Schimmelentfernung in München – Vorher/Nachher'],
        ['url' => 'assets/referenzen/schimmelschaden2.png', 'alt' => 'Schimmelsanierung im Bad München', 'caption' => 'Schimmelsanierung in München – Badezimmer'],
        ['url' => 'assets/referenzen/schimmelschaden3.png', 'alt' => 'Thermografie bei Schimmelanalyse München', 'caption' => 'Schimmelanalyse in München – Thermografie zur Ursachenfindung'],
    ],

    'service_areas_title' => 'Unsere Servicegebiete für Schimmelsanierung in München',
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Schimmel in München entdeckt? Handeln Sie jetzt!',
    'cta_text' => 'Schimmel ist nicht nur unschön, sondern gefährdet Ihre Gesundheit. Wir entfernen Schimmel fachgerecht und beseitigen die Ursachen dauerhaft. Über 800 erfolgreich sanierte Schimmelschäden in München. Kostenlose Erstberatung!',
    'cta_button' => 'Jetzt Schimmel sanieren lassen',
    
    'calculator_link' => '/schimmelsanierung-kostenrechner.php',
    'calculator_text' => 'Schimmelsanierung Kostenrechner',
];

include __DIR__ . '/service-template.php';
?>