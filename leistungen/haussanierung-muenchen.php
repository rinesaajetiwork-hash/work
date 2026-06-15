<?php
// haussanierung-muenchen.php

$serviceData = [
    'slug' => 'haussanierung-muenchen',
    'short_name' => 'Haussanierung',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Haussanierung - Sanierung, Renovierung & Modernisierung aus einer Hand | Baubora',
    'description' => '✅ Professionelle Haussanierung in München ✅ Renovierung ✅ Sanierung ✅ Modernisierung ✅ Festpreisgarantie. Jetzt Ihr Haus in München sanieren lassen!',
    'keywords' => 'Haussanierung, Gebäudesanierung München, Hausmodernisierung München, Altbausanierung München, Fassadensanierung, Dachsanierung, Kellersanierung, Baubora München',

    'og_image' => 'assets/og/haussanierung1.png',
    'hero_image' => '/public/assets/referenzen/komplettsanierung1.png',

    'badge_icon' => 'fa-solid fa-house-chimney',
    'badge_text' => 'Haussanierung | Seit 2010 Ihr Partner',

    'hero_title' => 'Haussanierung – Ihr Haus fachgerecht erneuern',
    'hero_description' => 'Ob Renovierung, notwendige Sanierung oder energetische Modernisierung: BAUBORA analysiert den Zustand Ihres Hauses, plant alle Maßnahmen transparent und setzt Ihr Projekt professionell aus einer Hand um. Über 300 zufriedene Kunden in München vertrauen uns.',

    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung in München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '300+', 'label' => 'Sanierte Häuser'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '8-16 Wochen', 'label' => 'Typische Dauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-leaf', 'value' => '-70%', 'label' => 'Energieersparnis'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihr Haus – Drei Wege',
        'title' => '<span>Haussanierung </span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihr Haus. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist – abhängig vom Zustand, Ihren Wünschen und Ihrem Budget.',
        'cards' => [
            [
                'title' => 'Haussanierung',
                'url' => '/public/leistungen/haussanierung/haussanierung.php',
                'icon' => 'fa-solid fa-hammer',
                'description' => 'Professionelle Sanierung – Beseitigung von Schäden, Mängeln und veralteter Technik. Für eine solide Basis.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Hausrenovierung',
                'url' => '/public/leistungen/haussanierung/hausrenovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Auffrischung – neue Farben, moderne Oberflächen, frische Akzente. Für mehr Wohlfühlatmosphäre.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Hausmodernisierung',
                'url' => '/public/leistungen/haussanierung/hausmodernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Moderne Lösungen – Smart-Home, energiesparende Technik, zeitgemäßes Design. Für mehr Komfort und Effizienz.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'intro_title' => 'Sanierung, Renovierung oder Modernisierung – was braucht Ihr Haus wirklich?',
    'intro_text' => 'Viele Eigentümer möchten ihr Haus verbessern, wissen aber nicht genau, ob eine Renovierung, Sanierung oder Modernisierung notwendig ist. Die Begriffe werden im Alltag oft gleich verwendet, beschreiben jedoch unterschiedliche Maßnahmen. Wer den Unterschied kennt, kann bessere Entscheidungen treffen und unnötige Kosten vermeiden.',

    'benefits_title' => 'Ihre Vorteile bei der Haussanierung in München',
    'benefits_description' => 'Wir machen Ihr Haus fit für die Zukunft – sicher, energieeffizient, modern und wertbeständig.',

    'benefits' => [
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für alle Gewerke – von der Fassade bis zum Keller.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Festpreisgarantie', 'description' => 'Transparente Kosten ohne böse Überraschungen.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Energieeffizienz', 'description' => 'Bis zu 70% Energiekostenersparnis durch moderne Dämmung.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Förderberatung', 'description' => 'KfW & BAFA Fördermittel optimal nutzen.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Wertsteigerung', 'description' => 'Ihr Haus gewinnt an Wert durch professionelle Sanierung.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit.'],
    ],

    'extra_benefits_text' => [
        'title' => 'Haussanierung – Professionelle Sanierung, Modernisierung und Werterhalt aus einer Hand',
        'content' => '<p>Eine Haussanierung ist weit mehr als nur eine optische Verschönerung. Sie schafft neuen Wohnkomfort, verbessert die Energieeffizienz und steigert langfristig den Wert Ihrer Immobilie. Ob Altbau, Einfamilienhaus, Mehrfamilienhaus oder geerbte Immobilie – mit einer professionellen Haussanierung investieren Sie nachhaltig in Ihre Zukunft.</p><p>Bei BAUBORA erhalten Sie sämtliche Leistungen rund um die Haussanierung aus einer Hand. Von der ersten Beratung über die Planung bis zur schlüsselfertigen Umsetzung begleiten wir Sie zuverlässig und transparent.</p>'
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Renovierung'],
        ['icon' => 'fa-solid fa-screwdriver-wrench', 'name' => 'Sanierung'],
        ['icon' => 'fa-solid fa-house-chimney', 'name' => 'Modernisierung'],
        ['icon' => 'fa-solid fa-fill-drip', 'name' => 'Fassadensanierung'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Kellersanierung'],
        ['icon' => 'fa-solid fa-home', 'name' => 'Dachsanierung'],
        ['icon' => 'fa-solid fa-temperature-high', 'name' => 'Heizungsmodernisierung'],
        ['icon' => 'fa-solid fa-bolt', 'name' => 'Elektrosanierung'],
    ],

    'sub_services_title' => 'Unsere Haussanierungs-Leistungen im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-puzzle-piece',
            'title' => 'Teilsanierung',
            'description' => '<strong>Teilsanierung – Einzelne Bereiche gezielt modernisieren</strong><br><br>Nicht jedes Gebäude benötigt eine vollständige Sanierung. Oft reicht es aus, einzelne Bereiche gezielt zu erneuern.<br><br><strong>Typische Teilsanierungen:</strong><br>• Badsanierung<br>• Dachsanierung<br>• Fassadensanierung<br>• Fensteraustausch<br>• Heizungsmodernisierung<br>• Kellersanierung<br><br><strong>Vorteile:</strong><br>✓ Geringere Investitionskosten<br>✓ Flexible Umsetzung<br>✓ Schrittweise Modernisierung<br>✓ Werterhalt der Immobilie',
            'price' => '100 – 800 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-house-circle-check',
            'title' => 'Komplettsanierung',
            'description' => '<strong>Komplettsanierung – Das Haus rundum erneuern</strong><br><br>Eine Komplettsanierung umfasst die umfassende Modernisierung und Erneuerung eines Gebäudes. Dabei werden mehrere Gewerke gleichzeitig koordiniert, um ein optimales Ergebnis zu erzielen.<br><br><strong>Typische Leistungen:</strong><br>• Neue Elektroinstallation<br>• Erneuerung von Wasser- und Abwasserleitungen<br>• Badsanierung<br>• Heizungsmodernisierung<br>• Trockenbauarbeiten<br>• Bodenverlegung<br>• Malerarbeiten<br>• Fenster- und Türentausch<br>• Fassadenarbeiten<br><br><strong>Vorteile:</strong><br>✓ Alles aus einer Hand<br>✓ Höhere Energieeffizienz<br>✓ Wertsteigerung der Immobilie<br>✓ Modernes Wohnambiente<br>✓ Langfristige Kosteneinsparung',
            'price' => '500 – 1.500 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-building',
            'title' => 'Kernsanierung',
            'description' => '<strong>Kernsanierung – Komplette Entkernung und Neuaufbau</strong><br><br>Bei einer Kernsanierung wird das Gebäude komplett entkernt und neu aufgebaut. Dies ist besonders bei stark beschädigten Altbauten oder bei komplett neuer Raumaufteilung sinnvoll.<br><br><strong>Typische Leistungen:</strong><br>• Kompletter Rückbau bis auf die tragende Substanz<br>• Neue Elektroinstallation<br>• Komplette neue Wasser- und Abwasserleitungen<br>• Neue Heizungsanlage<br>• Komplett neue Bäder<br>• Neue Raumaufteilung<br>• Fußbodenheizung<br>• Hochwertige Ausstattung<br><br><strong>Vorteile:</strong><br>✓ Individuelle Grundrissgestaltung<br>✓ Modernste Haustechnik<br>✓ Höchste Energieeffizienz<br>✓ Keine Kompromisse bei der Raumaufteilung',
            'price' => '800 – 2.000 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-leaf',
            'title' => 'Energetische Sanierung',
            'description' => '<strong>Energetische Sanierung – Energiekosten dauerhaft senken</strong><br><br>Steigende Energiepreise machen eine energetische Sanierung besonders attraktiv. Durch moderne Dämmung und effiziente Heiztechnik können Energiekosten erheblich reduziert werden.<br><br><strong>Maßnahmen:</strong><br>• Fassadendämmung<br>• Dachdämmung<br>• Kellerdeckendämmung<br>• Fenstertausch<br>• Wärmepumpe<br>• Solaranlage<br>• Lüftungssysteme<br><br><strong>Vorteile:</strong><br>✓ Niedrigere Heizkosten<br>✓ Besseres Raumklima<br>✓ Höherer Immobilienwert<br>✓ Umweltfreundlicheres Wohnen<br><br><strong>Einsparpotenzial:</strong> Bis zu 70 % weniger Energieverbrauch möglich.',
            'price' => 'nach Bedarf'
        ],
        [
            'icon' => 'fa-solid fa-microchip',
            'title' => 'Modernisierung',
            'description' => '<strong>Modernisierung – Mehr Komfort und Energieeffizienz</strong><br><br>Während eine Sanierung Schäden beseitigt, verbessert eine Modernisierung den technischen Standard eines Gebäudes.<br><br><strong>Häufige Modernisierungsmaßnahmen:</strong><br>• Wärmepumpe<br>• Fußbodenheizung<br>• Smart-Home-Systeme<br>• Photovoltaikanlage<br>• Moderne Fenster<br>• Energiesparende Beleuchtung<br><br><strong>Warum modernisieren?</strong><br>Eine Modernisierung reduziert den Energieverbrauch, erhöht den Wohnkomfort und steigert den Immobilienwert nachhaltig.',
            'price' => '300 – 1.200 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-landmark',
            'title' => 'Altbausanierung',
            'description' => '<strong>Altbausanierung – Historischen Charme erhalten</strong><br><br>Altbauten besitzen einen besonderen Charakter, entsprechen jedoch oft nicht den heutigen technischen Anforderungen. Mit einer professionellen Altbausanierung verbinden wir den Erhalt wertvoller Bausubstanz mit moderner Wohnqualität.<br><br><strong>Leistungen:</strong><br>• Sanierung historischer Bausubstanz<br>• Energetische Modernisierung<br>• Dachsanierung<br>• Fassadensanierung<br>• Elektrik erneuern<br>• Sanitärmodernisierung',
            'price' => '700 – 2.500 €/m²'
        ],
    ],

    // Shpjegimi i shërbimeve
    'haussanierung_explanation' => [
        'title' => 'Was versteht man unter einer Haussanierung?',
        'text' => 'Unter einer Haussanierung versteht man die Instandsetzung, Modernisierung oder Erneuerung eines Gebäudes. Ziel ist es, Mängel zu beseitigen, die Bausubstanz zu erhalten und das Haus technisch sowie optisch auf den aktuellen Stand zu bringen.',
        'description' => 'Je nach Zustand der Immobilie kommen unterschiedliche Maßnahmen infrage:',
        'types_list' => ['Teilsanierung', 'Komplettsanierung', 'Kernsanierung', 'Energetische Sanierung', 'Modernisierung', 'Altbausanierung'],
        'expert_text' => 'Unsere Experten analysieren den Zustand Ihrer Immobilie und entwickeln ein individuelles Sanierungskonzept, das zu Ihren Anforderungen und Ihrem Budget passt.'
    ],

    // Krahasimi
    'sanierung_vergleich' => [
        ['art' => 'Renovierung', 'beschreibung' => 'Optische Verschönerung ohne Eingriffe in die Bausubstanz', 'beispiele' => ['Streichen', 'Tapezieren', 'Bodenbeläge erneuern']],
        ['art' => 'Sanierung', 'beschreibung' => 'Beseitigung von Schäden und Mängeln', 'beispiele' => ['Schimmel entfernen', 'Feuchtigkeitsschäden beheben', 'Leitungen erneuern']],
        ['art' => 'Modernisierung', 'beschreibung' => 'Verbesserung des technischen Standards', 'beispiele' => ['Wärmepumpe', 'Neue Fenster', 'Smart Home']]
    ],

    'comparison_title' => 'Der Unterschied auf einen Blick',
    'comparison' => [
        ['renovierung' => 'Optische Verbesserung', 'sanierung' => 'Schäden beseitigen', 'modernisierung' => 'Technische und energetische Verbesserung'],
        ['renovierung' => 'Schönheitsreparaturen', 'sanierung' => 'Werterhaltung', 'modernisierung' => 'Wertsteigerung'],
        ['renovierung' => 'Neue Farben und Oberflächen', 'sanierung' => 'Reparatur von Mängeln', 'modernisierung' => 'Mehr Komfort und Energieeffizienz'],
        ['renovierung' => 'Keine Eingriffe in die Bausubstanz', 'sanierung' => 'Eingriffe in die Bausubstanz möglich', 'modernisierung' => 'Anpassung an moderne Standards'],
    ],

    'process_steps' => [
        ['title' => 'Kostenlose Erstberatung', 'description' => 'Wir besprechen Ihre Wünsche, den Zustand Ihres Hauses, Ihr Budget und die Ziele der Maßnahme.'],
        ['title' => 'Vor-Ort-Besichtigung', 'description' => 'Wir prüfen Dach, Fassade, Keller, Leitungen, Heizung, Fenster, Feuchtigkeit und Bausubstanz.'],
        ['title' => 'Analyse & Empfehlung', 'description' => 'Wir klären, ob Renovierung ausreicht oder ob Sanierungs- und Modernisierungsmaßnahmen notwendig sind.'],
        ['title' => 'Sanierungskonzept', 'description' => 'Sie erhalten ein individuelles Konzept mit sinnvollen Maßnahmen, Prioritäten und transparentem Ablauf.'],
        ['title' => 'Förderberatung', 'description' => 'Wir prüfen mögliche Förderungen für energetische Sanierung, Dämmung, Fenster oder Heiztechnik.'],
        ['title' => 'Demontage & Vorbereitung', 'description' => 'Alte Bauteile, beschädigte Materialien und veraltete Installationen werden fachgerecht vorbereitet oder entfernt.'],
        ['title' => 'Sanierung & Modernisierung', 'description' => 'Schäden werden behoben, technische Anlagen erneuert und moderne, energieeffiziente Lösungen umgesetzt.'],
        ['title' => 'Abnahme & Übergabe', 'description' => 'Gemeinsam prüfen wir das Ergebnis und übergeben Ihnen Ihr saniertes Haus sauber und bezugsbereit.'],
    ],

    'content_sections' => [
        ['title' => 'Wann reicht eine Renovierung aus?', 'text' => 'Eine Renovierung eignet sich besonders, wenn das Gebäude technisch noch in gutem Zustand ist, aber optisch modernisiert werden soll. Beispiel: Die Wände sind vergilbt, der Laminatboden ist abgenutzt und die Türen zeigen Gebrauchsspuren. Das Haus funktioniert technisch einwandfrei, benötigt jedoch eine optische Auffrischung.'],
        ['title' => 'Wann ist eine Sanierung notwendig?', 'text' => 'Eine Sanierung wird erforderlich, wenn die Bausubstanz oder die technische Infrastruktur eines Gebäudes beeinträchtigt ist. Beispiel: Im Keller tritt Feuchtigkeit auf, die Elektrik entspricht nicht mehr aktuellen Sicherheitsstandards oder das Dach weist Undichtigkeiten auf. In solchen Fällen reicht eine Renovierung nicht aus.'],
        ['title' => 'Warum modernisieren?', 'text' => 'Die Anforderungen an Wohnkomfort und Energieeffizienz steigen kontinuierlich. Eine Modernisierung macht das Haus zukunftssicher und steigert gleichzeitig den Immobilienwert. Alte Heizsysteme, schlecht gedämmte Bauteile oder veraltete Fenster bieten häufig großes Einsparpotenzial.'],
        ['title' => 'In der Praxis werden alle drei Maßnahmen oft kombiniert', 'text' => 'Bei einer umfassenden Haussanierung greifen Renovierung, Sanierung und Modernisierung häufig ineinander. Beispielsweise werden zunächst Feuchtigkeitsschäden beseitigt, anschließend neue Fenster eingebaut und zum Abschluss Wände und Böden erneuert. Genau deshalb setzen viele Hausbesitzer auf eine Komplettsanierung aus einer Hand.'],
        ['title' => 'BAUBORA – Ihr Partner für professionelle Haussanierungen in München', 'text' => 'Ob einzelne Sanierungsarbeiten oder die komplette Erneuerung Ihres Hauses – BAUBORA begleitet Sie von der Planung bis zur Fertigstellung. Wir analysieren den Zustand Ihrer Immobilie, beraten transparent und entwickeln ein individuelles Sanierungskonzept, das zu Ihren Anforderungen und Ihrem Budget passt.']
    ],

    'gallery_title' => 'Haussanierung München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/haussanierung1.png', 'alt' => 'Haussanierung München - Fassade vorher nachher', 'caption' => 'Haussanierung in München – Fassadenmodernisierung'],
        ['url' => 'assets/referenzen/renovierung4.png', 'alt' => 'Komplette Haussanierung Einfamilienhaus München', 'caption' => 'Komplette Haussanierung in München – Einfamilienhaus'],
        ['url' => 'assets/referenzen/renovierung6.png', 'alt' => 'Kellersanierung mit Abdichtung München', 'caption' => 'Kellersanierung in München – Abdichtung & Trockenlegung'],
    ],

    'pricing_title' => 'Was kostet eine Haussanierung in München?',
    'pricing_description' => 'Die Kosten hängen stark vom Zustand des Hauses, der Wohnfläche, der Bausubstanz und dem gewünschten Umfang ab. Deshalb erhalten Sie bei BAUBORA immer ein individuelles Angebot nach Besichtigung.',
    'pricing' => [
        ['service' => 'Renovierung Haus', 'price' => 'nach Aufwand', 'details' => 'Malerarbeiten, Bodenbeläge, Türen, Decken und optische Auffrischung'],
        ['service' => 'Sanierung Haus', 'price' => 'nach Zustand', 'details' => 'Feuchtigkeit, Schimmel, Risse, Leitungen, Dach, Keller oder Fassade'],
        ['service' => 'Modernisierung Haus', 'price' => 'nach Umfang', 'details' => 'Fenster, Dämmung, Heizung, Smart Home und Energieeffizienz'],
        ['service' => 'Komplettsanierung Einfamilienhaus', 'price' => 'individuelles Angebot', 'details' => 'Kombination aus Sanierung, Modernisierung und Renovierung'],
        ['service' => 'Energetische Sanierung', 'price' => 'individuelles Angebot', 'details' => 'Dämmung, Fenster, Heiztechnik und Energieeinsparung'],
    ],

    'faqs' => [
        ['question' => 'Was kostet eine Haussanierung in München pro m²?', 'answer' => 'Die Kosten liegen je nach Umfang zwischen 500 und 1.500 €/m². Bei einer Kernsanierung können die Kosten bis zu 2.000 €/m² betragen. Baubora erstellt Ihnen ein individuelles Festpreisangebot.'],
        ['question' => 'Wann lohnt sich eine Kernsanierung?', 'answer' => 'Eine Kernsanierung lohnt sich besonders bei Altbauten, stark beschädigten Gebäuden oder bei einer umfassenden energetischen Modernisierung.'],
        ['question' => 'Wie lange dauert eine Haussanierung in München?', 'answer' => 'Je nach Umfang zwischen 2 und 12 Monaten. Baubora hält sich strikt an die vereinbarten Termine.'],
        ['question' => 'Kann man während einer Haussanierung im Haus wohnen?', 'answer' => 'Bei kleineren Teilsanierungen häufig ja. Bei einer Kernsanierung wird meist ein vorübergehender Auszug empfohlen.'],
        ['question' => 'Steigert eine Haussanierung den Immobilienwert?', 'answer' => 'Ja. Eine fachgerechte Sanierung erhöht in der Regel den Marktwert, die Energieeffizienz und die Attraktivität der Immobilie deutlich.'],
        ['question' => 'Was ist der Unterschied zwischen Renovierung, Sanierung und Modernisierung?', 'answer' => 'Eine Renovierung verbessert vor allem die Optik. Eine Sanierung beseitigt Schäden, Mängel oder technische Defizite. Eine Modernisierung verbessert das Haus technisch, energetisch oder funktional.'],
        ['question' => 'Wann ist eine Haussanierung notwendig?', 'answer' => 'Eine Haussanierung ist notwendig, wenn Schäden an Bausubstanz, Dach, Keller, Fassade, Leitungen oder technischen Anlagen vorhanden sind.'],
        ['question' => 'Übernimmt BAUBORA die komplette Koordination?', 'answer' => 'Ja. BAUBORA koordiniert alle notwendigen Gewerke, erstellt ein Sanierungskonzept und begleitet Ihr Projekt von der Planung bis zur Übergabe.'],
        ['question' => 'Gibt es Förderungen für die Haussanierung?', 'answer' => 'Ja, für energetische Sanierungen gibt es KfW- und BAFA-Förderungen. Baubora berät Sie kostenlos zu allen Möglichkeiten.'],
    ],

    'faqs_title' => 'Häufige Fragen zur Haussanierung in München',

    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Jetzt Ihre Haussanierung in München planen',
    'cta_text' => 'Lassen Sie Ihr Haus professionell prüfen. BAUBORA zeigt Ihnen, welche Maßnahmen wirklich notwendig sind – Renovierung, Sanierung, Modernisierung oder eine Kombination daraus.',
    'cta_button' => 'Kostenlose Beratung anfragen',
    
    'calculator_link' => '/haussanierung-kostenrechner.php',
    'calculator_text' => 'Haussanierung Kostenrechner',
];

$custom_css = '

<style>
/* Kjo CSS aplikohet vetëm për faqen haussanierung-muenchen */

/* 4 benefit kartat - 4 kolona në rresht */
.haussanierung-page .benefits-grid:first-of-type {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    width: 100%;
}

.haussanierung-page .benefits-grid:first-of-type .benefit-card {
    padding: 28px 20px;
}

/* 6 kartat e sub_services - 3 kolona në rresht */
.haussanierung-page .benefits-grid:last-of-type {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    width: 100%;
}

/* PROCESS STEPS - 4 kolona në rresht */
.haussanierung-page .process-steps {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    width: 100%;
}

/* GALLERY - për 3 foto në qendër */
.haussanierung-page .gallery-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    width: 100%;
    max-width: 900px;
    margin: 30px auto 0;
    justify-content: center;
}

.haussanierung-page .gallery-grid .gallery-item {
    border-radius: 20px;
    overflow: hidden;
    aspect-ratio: 16/10;
    cursor: pointer;
}

.haussanierung-page .gallery-grid .gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s;
}

.haussanierung-page .gallery-grid .gallery-item:hover img {
    transform: scale(1.05);
}

/* Pjesa tjetër e CSS-së... */
.haussanierung-page .benefits-grid:last-of-type .benefit-card {
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
    background: #fff;
    border-radius: 24px;
    padding: 32px;
    border: 1px solid #e5e7eb;
}

.haussanierung-page .benefits-grid:last-of-type .benefit-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 40px rgba(15,23,42,.15);
}

.haussanierung-page .benefits-grid:last-of-type .benefit-card p {
    flex: 1;
    line-height: 1.7;
    font-size: 15px;
    color: #4b5563;
}

.haussanierung-page .benefits-grid:last-of-type .benefit-card .benefit-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.haussanierung-page .benefits-grid:last-of-type .benefit-card .benefit-icon i {
    font-size: 36px;
    color: #12227E;
}

.haussanierung-page .benefits-grid:last-of-type .benefit-card h3 {
    font-size: 22px;
    font-weight: 900;
    text-align: center;
    color: #12227E;
    margin-bottom: 15px;
}

.haussanierung-page .benefits-grid:last-of-type .benefit-card .price-tag {
    margin-top: 20px;
    color: #f59e0b;
    font-weight: 800;
    font-size: 18px;
    text-align: center;
    padding-top: 15px;
    border-top: 1px solid #e5e7eb;
}

/* Për tekstin shpjegues */
.haussanierung-page .explanation-box {
    max-width: 1200px;
    margin: 60px auto 0;
    background: #fff;
    border-radius: 32px;
    padding: 40px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.haussanierung-page .explanation-box h3 {
    color: #12227E;
    font-size: 28px;
    font-weight: 900;
    margin-bottom: 20px;
    text-align: center;
}

.haussanierung-page .explanation-box .types-list {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin: 20px 0;
}

.haussanierung-page .explanation-box .type-badge {
    background: #eef2ff;
    padding: 8px 20px;
    border-radius: 999px;
    font-weight: 600;
    color: #12227E;
}

/* Responsive */
@media (max-width: 992px) {
    .haussanierung-page .benefits-grid:first-of-type {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .haussanierung-page .benefits-grid:last-of-type {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .haussanierung-page .process-steps {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .haussanierung-page .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        max-width: 100%;
    }
}

@media (max-width: 768px) {
    .haussanierung-page .benefits-grid:first-of-type,
    .haussanierung-page .benefits-grid:last-of-type,
    .haussanierung-page .process-steps,
    .haussanierung-page .gallery-grid {
        grid-template-columns: 1fr;
    }
    
    .haussanierung-page .benefits-grid:last-of-type .benefit-card {
        padding: 24px;
    }
    
    .haussanierung-page .explanation-box {
        padding: 24px;
    }
    
    .haussanierung-page .explanation-box h3 {
        font-size: 24px;
    }
}
@media (max-width: 768px) {
    /* Certifikata - pozicionohet sipër butonave */
    .haussanierung-page .hero-inner .cert-badge {
        margin-bottom: 20px;
        align-self: flex-start;
    }
    
    /* Butonat - në një kolonë */
    .haussanierung-page .hero-actions {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        margin-top: 10px;
    }
    
    .haussanierung-page .hero-actions .btn-primary,
    .haussanierung-page .hero-actions .btn-secondary {
        width: 100%;
        justify-content: center;
    }
    
    /* Statistikat - të qendruara */
    .haussanierung-page .hero-stats {
        justify-content: center;
        margin-bottom: 15px;
    }
}
</style>
';

// FIX: Largo "leistungen/" nga të gjitha URL-të në output
ob_start();
include 'service-template.php';
$html = ob_get_clean();

// Shto CSS-në e veçantë para mbylljes së </head>
$html = str_replace('</head>', $custom_css . '</head>', $html);

// Shto klasën 'haussanierung-page' në body
$html = str_replace('<body>', '<body class="haussanierung-page">', $html);

// Zëvendëso benefits-grid me sub-services-grid për 6 kartat
$html = str_replace('class="benefits-grid sub-services"', 'class="sub-services-grid"', $html);

// Zëvendëso divin e price për ta pasur me klasë price-tag
$html = str_replace('style="margin-top: 15px; color: #f59e0b; font-weight: 800;"', 'class="price-tag"', $html);

// Zëvendëso divin e tekstit shpjegues me klasë
$html = str_replace('style="max-width: 980px; margin: 50px auto 0; background: #fff; border-radius: 32px; padding: 40px; border: 1px solid #e5e7eb;"', 'class="explanation-box"', $html);

// Zëvendëso listën e llojeve me klasa
$html = str_replace('style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; margin: 20px 0;"', 'class="types-list"', $html);
$html = str_replace('style="background: #eef2ff; padding: 8px 20px; border-radius: 999px; font-weight: 600; color: #12227E;"', 'class="type-badge"', $html);

// Zëvendëso të gjitha linkat që përmbajnë "leistungen/"
$html = str_replace('leistungen/haussanierung-muenchen.php', 'haussanierung-muenchen.php', $html);
$html = str_replace('leistungen/wohnungsanierung-muenchen.php', 'wohnungsanierung-muenchen.php', $html);
$html = str_replace('href="leistungen/', 'href="/', $html);
$html = str_replace("href='leistungen/", "href='/", $html);
$html = str_replace('action="leistungen/', 'action="/', $html);

echo $html;
?>