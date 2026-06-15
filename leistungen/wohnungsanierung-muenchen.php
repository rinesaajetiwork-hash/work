<?php
// wohnungsanierung-muenchen.php
// Professionelle Wohnungsanierung in München

$serviceData = [
    'slug' => 'wohnungsanierung-muenchen',
    'short_name' => 'Wohnungsanierung',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    'hero_title'=>'Wohnungsanierung',
    // SEO
    'title' => 'Wohnungsanierung München - Professionelle Wohnungsmodernisierung | Baubora',
    'description' => 'Professionelle Wohnungsanierung in München. Komplettsanierung, Teilmodernisierung, Badsanierung & mehr. Kostenlose Beratung & Festpreisgarantie.',
    'keywords' => 'Wohnungsanierung München, Wohnungsmodernisierung, Wohnungssanierung, Altbausanierung München, Wohnungsrenovierung München',
    
    'og_image' => 'assets/og/wohnungsanierung.png',
    'hero_image' => '/public/assets/referenzen/sanierung3.png',
    
    // Hero Section
    'badge_icon' => 'fa-solid fa-building',
    'badge_text' => 'Spezialist für Wohnungsanierung | Seit 2010 in München',
    'hero_description' => 'Ihre Wohnung verdient das Beste – wir modernisieren sie komplett oder teilweise. Von der Altbausanierung bis zur Luxusmodernisierung. Über 500 zufriedene Kunden in München vertrauen uns.',
  
    // Statistikat
    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung in München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '500+', 'label' => 'Zufriedene Kunden'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '4-8 Wochen', 'label' => 'Typische Dauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihre Wohnung – Drei Wege',
        'title' => '<span>Wohnungsanierung</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihre Wohnung. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist – abhängig vom Zustand, Ihren Wünschen und Ihrem Budget.',
        'cards' => [
            [
                'title' => 'Wohnungsanierung',
                'url' => '/public/leistungen/wohnungssanierung/wohnungssanierung.php',
                'icon' => 'fa-solid fa-hammer',
                'description' => 'Professionelle Sanierung – Beseitigung von Mängeln, Schäden und veralteter Technik. Für eine solide Basis.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Wohnungsrenovierung',
                'url' => '/public/leistungen/wohnungssanierung/wohnungsrenovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Auffrischung – neue Farben, moderne Oberflächen, frische Akzente. Für mehr Wohlfühlatmosphäre.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Wohnungsmodernisierung',
                'url' => '/public/leistungen/wohnungssanierung/wohnungsmodernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Moderne Lösungen – Smart-Home, energiesparende Technik, zeitgemäßes Design. Für mehr Komfort und Effizienz.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],
    
    // Benefitët
    'benefits_title' => 'Ihre Vorteile bei der Wohnungsanierung in München',
    'benefits_description' => 'Wir übernehmen die gesamte Verantwortung – von der Planung bis zur schlüsselfertigen Übergabe.',
    'benefits' => [
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für alle Gewerke – spart Zeit und Nerven.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Festpreisgarantie', 'description' => 'Transparente Kosten ohne böse Überraschungen.'],
        ['icon' => 'fa-solid fa-clock', 'title' => 'Termintreue', 'description' => 'Wir halten unsere Versprechen und Zeitpläne ein.'],
        ['icon' => 'fa-solid fa-building', 'title' => 'Bauleitung vor Ort', 'description' => 'Persönlicher Projektleiter für maximale Qualität.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Förderberatung', 'description' => 'Wir prüfen mögliche Förderungen für Ihre Wohnung.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle unsere Arbeiten – für Ihre Sicherheit.'],
    ],
    
    // Intro tekst
    'intro_title' => 'Wohnungsanierung, Renovierung oder Modernisierung – was braucht Ihre Wohnung wirklich?',
    'intro_text' => 'Viele Eigentümer möchten ihre Wohnung verbessern, sind aber unsicher, welche Maßnahmen wirklich sinnvoll sind. Reicht eine optische Auffrischung, müssen technische Mängel behoben werden oder lohnt sich eine umfassende Modernisierung? Genau hier setzen wir an: Wir analysieren den Zustand Ihrer Wohnung, priorisieren die richtigen Schritte und setzen die Sanierung sauber, termingerecht und aus einer Hand um.',
    
    // Shërbimet e detajuara (ikonat e vogla)
    'detailed_services' => [
        ['icon' => 'fa-solid fa-bath', 'name' => 'Badsanierung'],
        ['icon' => 'fa-solid fa-utensils', 'name' => 'Küchenmodernisierung'],
        ['icon' => 'fa-solid fa-square', 'name' => 'Bodenbeläge & Wände'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Elektroinstallation'],
        ['icon' => 'fa-solid fa-faucet', 'name' => 'Sanitärinstallation'],
        ['icon' => 'fa-solid fa-door-open', 'name' => 'Türen & Fenster'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Malerarbeiten'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Trockenbau'],
    ],
    
    // Shërbimet kryesore me përshkrime të plota
    'sub_services_title' => 'Unsere Wohnungsanierungs-Leistungen im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-puzzle-piece',
            'title' => 'Teilsanierung',
            'description' => '<strong>Teilsanierung – einzelne Räume oder Bereiche gezielt modernisieren</strong><br><br>Nicht jede Wohnung braucht eine Komplettsanierung. Häufig reicht es aus, einzelne Räume oder Bauteile gezielt zu erneuern, um Komfort, Optik und Funktion deutlich zu verbessern.<br><br><strong>Typische Maßnahmen:</strong><br>• Badsanierung<br>• Küchenmodernisierung<br>• Neue Bodenbeläge<br>• Maler- und Spachtelarbeiten<br>• Teilweise Elektro- oder Sanitärarbeiten<br><br><strong>Vorteile:</strong><br>✓ geringere Eingriffe<br>✓ schneller umsetzbar<br>✓ flexibel nach Prioritäten planbar<br>✓ ideal bei begrenztem Budget',
            'price' => 'individuelles Angebot'
        ],
        [
            'icon' => 'fa-solid fa-house-circle-check',
            'title' => 'Komplettsanierung',
            'description' => '<strong>Komplettsanierung – die gesamte Wohnung neu denken und erneuern</strong><br><br>Bei einer Komplettsanierung werden mehrere Gewerke in einem abgestimmten Ablauf zusammengeführt. Das ist besonders sinnvoll, wenn Oberflächen, Technik und Raumwirkung gleichzeitig verbessert werden sollen.<br><br><strong>Typische Leistungen:</strong><br>• Rückbau alter Oberflächen<br>• Elektro- und Sanitärmodernisierung<br>• Bad und Küche erneuern<br>• Böden, Wände und Decken überarbeiten<br>• Türen tauschen<br>• Trockenbau und Raumoptimierung<br><br><strong>Vorteile:</strong><br>✓ einheitliches Ergebnis<br>✓ saubere Koordination aller Gewerke<br>✓ weniger Schnittstellenprobleme<br>✓ deutliche Aufwertung der Wohnung',
            'price' => 'individuelles Angebot'
        ],
        [
            'icon' => 'fa-solid fa-landmark',
            'title' => 'Altbauwohnung sanieren',
            'description' => '<strong>Altbauwohnung sanieren – Charakter erhalten, Technik modernisieren</strong><br><br>Altbauwohnungen haben Charme, stellen aber oft besondere Anforderungen. Unebene Wände, alte Installationen, historische Details oder schwierige Bestandsanschlüsse erfordern Erfahrung und saubere Planung.<br><br><strong>Typische Schwerpunkte:</strong><br>• Alte Elektrik prüfen und erneuern<br>• Sanitärleitungen modernisieren<br>• Böden und Untergründe aufarbeiten<br>• Raumwirkung verbessern, ohne den Altbaucharakter zu verlieren<br>• Fenster-, Tür- und Anschlussdetails sauber lösen<br><br><strong>Vorteile:</strong><br>✓ historischer Charakter bleibt erhalten<br>✓ technische Sicherheit steigt<br>✓ Wohnkomfort wird deutlich verbessert<br>✓ ideal für Eigennutzung und Wertsteigerung',
            'price' => 'individuelles Angebot'
        ],
        [
            'icon' => 'fa-solid fa-bath',
            'title' => 'Bad- & Küchensanierung',
            'description' => '<strong>Bad und Küche – die wichtigsten Räume funktional und modern erneuern</strong><br><br>Bad und Küche entscheiden oft darüber, ob eine Wohnung zeitgemäß wirkt. Gerade hier treffen Gestaltung, Technik und Alltagstauglichkeit direkt aufeinander.<br><br><strong>Typische Maßnahmen:</strong><br>• Neue Fliesen und Oberflächen<br>• Sanitär- und Elektroanschlüsse erneuern<br>• Barrierearme Lösungen im Bad<br>• Stauraum und Arbeitsflächen in der Küche optimieren<br>• Beleuchtung und Belüftung verbessern<br><br><strong>Vorteile:</strong><br>✓ hoher Nutzen im Alltag<br>✓ starke optische Aufwertung<br>✓ bessere Funktion und Hygiene<br>✓ besonders relevant für Vermietung und Verkauf',
            'price' => 'individuelles Angebot'
        ],
        [
            'icon' => 'fa-solid fa-vector-square',
            'title' => 'Grundrissoptimierung',
            'description' => '<strong>Grundriss und Raumgefühl verbessern – aus wenig Fläche mehr herausholen</strong><br><br>Gerade in Wohnungen zählt jeder Quadratmeter. Mit gezielten Eingriffen lassen sich Abläufe verbessern, Stauraum schaffen und Räume heller, großzügiger und funktionaler wirken lassen.<br><br><strong>Mögliche Maßnahmen:</strong><br>• Nichttragende Wände anpassen<br>• Trockenbau für Stauraum oder Zonierung<br>• Offene Wohnküchen schaffen<br>• Beleuchtungskonzepte verbessern<br>• Kleine Bäder oder Flure effizienter strukturieren<br><br><strong>Vorteile:</strong><br>✓ bessere Nutzung der vorhandenen Fläche<br>✓ moderneres Wohngefühl<br>✓ mehr Licht und Offenheit<br>✓ besonders sinnvoll bei älteren Grundrissen',
            'price' => 'individuelles Angebot'
        ],
        [
            'icon' => 'fa-solid fa-key',
            'title' => 'Sanierung vor Vermietung',
            'description' => '<strong>Wohnung für Neuvermietung oder Verkauf vorbereiten</strong><br><br>Wer eine Wohnung neu vermieten oder verkaufen möchte, braucht keine überzogene Luxusausstattung – sondern eine saubere, marktgerechte und verlässliche Modernisierung mit gutem Kosten-Nutzen-Verhältnis.<br><br><strong>Typische Maßnahmen:</strong><br>• Wände, Decken und Böden auffrischen<br>• Bad und Küche optisch modernisieren<br>• Mängel und Gebrauchsspuren beseitigen<br>• Elektrik und Beleuchtung aufwerten<br>• Türen, Beschläge und Details erneuern<br><br><strong>Vorteile:</strong><br>✓ schnellerer Vermarktungsprozess<br>✓ besserer erster Eindruck<br>✓ mehr Marktattraktivität<br>✓ wertige, aber budgetbewusste Umsetzung',
            'price' => 'individuelles Angebot'
        ],
    ],
    
    // Shpjegimi i shërbimeve
    'service_explanation' => [
        'title' => 'Was versteht man unter einer Wohnungsanierung?',
        'text' => 'Unter einer Wohnungsanierung versteht man die gezielte Erneuerung, Instandsetzung oder Modernisierung einer Wohnung. Je nach Ausgangslage reicht das von einer optischen Auffrischung bis zur umfassenden technischen und gestalterischen Erneuerung mehrerer Räume oder der gesamten Wohnung.',
        'description' => 'Je nach Zustand und Ziel kommen unterschiedliche Maßnahmen infrage:',
        'types_list' => [
            'Teilsanierung',
            'Komplettsanierung',
            'Altbauwohnung sanieren',
            'Bad- und Küchensanierung',
            'Raumoptimierung',
            'Modernisierung vor Vermietung oder Verkauf'
        ],
        'expert_text' => 'Wir prüfen den tatsächlichen Bedarf Ihrer Wohnung und entwickeln daraus ein Sanierungskonzept, das zu Nutzung, Budget und Zeitplan passt.'
    ],
    
    // Krahasimi Renovierung vs Sanierung vs Modernisierung
    'comparison_title' => 'Renovierung, Sanierung oder Modernisierung – Der Unterschied auf einen Blick',
    'sanierung_vergleich' => [
        [
            'art' => 'Renovierung',
            'beschreibung' => 'Optische Auffrischung ohne tiefere technische Eingriffe',
            'beispiele' => ['Streichen', 'Tapeten erneuern', 'Oberflächen modernisieren']
        ],
        [
            'art' => 'Sanierung',
            'beschreibung' => 'Beseitigung von Mängeln, Schäden oder veralteter Technik',
            'beispiele' => ['Leitungen erneuern', 'Feuchtigkeitsschäden beheben', 'Bad technisch neu aufbauen']
        ],
        [
            'art' => 'Modernisierung',
            'beschreibung' => 'Dauerhafte Verbesserung von Komfort, Funktion oder Effizienz',
            'beispiele' => ['Bessere Raumaufteilung', 'Moderne Elektrik', 'Effizientere Fenster oder Lüftung']
        ]
    ],
    
    // Përmbajtje shtesë (seksione me tekst të gjatë)
    'content_sections' => [
        [
            'title' => 'Wann reicht eine Renovierung aus?',
            'text' => 'Eine Renovierung ist sinnvoll, wenn die Wohnung technisch intakt ist, aber optisch nicht mehr zeitgemäß wirkt. Typische Beispiele sind vergilbte Wände, abgenutzte Bodenbeläge, alte Innentüren oder ein insgesamt abgewohnter Eindruck. In solchen Fällen genügt häufig eine saubere Auffrischung, um die Wohnung wieder modern und gepflegt wirken zu lassen.'
        ],
        [
            'title' => 'Wann ist eine echte Sanierung notwendig?',
            'text' => 'Eine Sanierung wird notwendig, wenn technische, funktionale oder bauliche Probleme vorliegen. Dazu zählen veraltete Elektroinstallationen, alte Sanitäranschlüsse, Feuchtigkeit, beschädigte Untergründe oder ein Bad, das nicht mehr dem heutigen Standard entspricht. Dann reicht reine Kosmetik nicht aus.'
        ],
        [
            'title' => 'Was ist bei Eigentumswohnungen besonders wichtig?',
            'text' => 'Bei Eigentumswohnungen sollte früh geprüft werden, ob Maßnahmen ausschließlich innerhalb der Wohnung bleiben oder ob auch gemeinschaftlich relevante Bereiche berührt werden. Je früher die Abstimmung mit Hausverwaltung oder Eigentümergemeinschaft erfolgt, desto reibungsloser läuft das Projekt.'
        ],
        [
            'title' => 'Teilweise wohnen oder vollständig ausziehen?',
            'text' => 'Bei kleineren Maßnahmen kann die Wohnung oft abschnittsweise weiter genutzt werden. Bei einer Komplettsanierung mit Bad, Küche, Staub, Demontage und mehreren Gewerken gleichzeitig ist ein vorübergehender Auszug in vielen Fällen die entspanntere Lösung.'
        ],
        [
            'title' => 'Warum lohnt sich eine Wohnungsmodernisierung langfristig?',
            'text' => 'Eine gute Wohnungsanierung verbessert nicht nur die Optik, sondern auch den Alltag. Bessere Abläufe, moderne Oberflächen, zeitgemäße Technik und hochwertige Details machen die Wohnung angenehmer, attraktiver und langfristig wertbeständiger – sowohl bei Eigennutzung als auch bei Vermietung oder Verkauf.'
        ],
        [
            'title' => 'Alles aus einer Hand spart Zeit, Geld und Nerven',
            'text' => 'Gerade in Wohnungen führen schlecht koordinierte Gewerke schnell zu Verzögerungen, Staub, Nacharbeiten und unnötigen Zusatzkosten. Ein durchdachter Ablauf mit zentraler Bauleitung sorgt dafür, dass Rückbau, Installation, Oberflächen und Endmontage sauber ineinandergreifen.'
        ],
    ],
    
    'extra_benefits_text' => [
        'title' => 'Wohnungsanierung in München – mehr Wohnkomfort, bessere Technik und langfristiger Werterhalt',
        'content' => '<p>Eine professionelle Wohnungsanierung ist weit mehr als neue Farbe an den Wänden. Sie verbessert den Alltag, erhöht den Wohnkomfort und bringt Ihre Wohnung technisch, funktional und optisch auf den aktuellen Stand. Besonders bei älteren Wohnungen lohnt sich der Blick hinter Oberflächen: veraltete Elektrik, alte Leitungen, ungünstige Raumaufteilungen oder abgewohnte Bäder und Küchen kosten nicht nur Komfort, sondern langfristig auch Wert.</p><p>Ob Eigentumswohnung, Altbauwohnung, Kapitalanlage oder Wohnung vor Neuvermietung – wir planen jede Maßnahme passend zu Objekt, Budget und Ziel. Von der gezielten Teilsanierung bis zur kompletten Wohnungsmodernisierung koordinieren wir alle Gewerke und sorgen für einen durchdachten Ablauf mit klaren Zuständigkeiten.</p>'
    ],
    
    // Procesi i punës
    'process_steps_title' => 'Unser Sanierungsprozess',
    'process_steps' => [
        ['title' => 'Kostenlose Erstberatung', 'description' => 'Wir besprechen Ihre Ziele, den Zustand der Wohnung, Ihr Budget und den gewünschten Standard.'],
        ['title' => 'Vor-Ort-Besichtigung', 'description' => 'Wir prüfen Räume, Oberflächen, Anschlüsse, Leitungen, Untergründe und mögliche Besonderheiten.'],
        ['title' => 'Konzept & Prioritäten', 'description' => 'Wir klären, ob eine Teilmodernisierung ausreicht oder mehrere Gewerke gemeinsam umgesetzt werden sollten.'],
        ['title' => 'Angebot & Planung', 'description' => 'Sie erhalten eine transparente Planung mit klaren Leistungen und einem nachvollziehbaren Angebot.'],
        ['title' => 'Sanierung & Modernisierung', 'description' => 'Bad, Küche, Böden, Wände, Elektrik, Sanitär werden koordiniert und fachgerecht umgesetzt.'],
        ['title' => 'Qualitätskontrolle', 'description' => 'Während der Ausführung prüfen wir Details, Übergänge und Ausführungsqualität laufend.'],
        ['title' => 'Abnahme & Übergabe', 'description' => 'Zum Schluss gehen wir alle Leistungen gemeinsam durch und übergeben Ihre modernisierte Wohnung.'],
    ],
    
    // Çmimet
    'pricing_title' => 'Preisübersicht für Wohnungsanierung in München',
    'pricing_description' => 'Transparente Kosten – keine versteckten Gebühren',
    'pricing' => [
        ['service' => 'Wohnungsanierung (50m²)', 'price' => '25.000 - 50.000 €', 'details' => 'Komplettsanierung inkl. Bad & Küche'],
        ['service' => 'Wohnungsanierung (80m²)', 'price' => '40.000 - 80.000 €', 'details' => 'Je nach Ausstattung und Umfang'],
        ['service' => 'Teilsanierung (Wohnung)', 'price' => '15.000 - 35.000 €', 'details' => 'z.B. nur Bad + Boden + Maler'],
        ['service' => 'Badsanierung Wohnung', 'price' => '8.000 - 25.000 €', 'details' => 'Standard bis Luxus'],
    ],
    
    // Galeria e imazheve
    'gallery_title' => 'Referenzen – Wohnungsanierung München',
    'gallery_images' => [
        ['url' => 'assets/referenzen/sanierung1.png', 'alt' => 'Wohnungsanierung München - Vorher Nachher', 'caption' => 'Wohnungsanierung in München – Komplett modernisiert'],
        ['url' => 'assets/referenzen/sanierung2.png', 'alt' => 'Moderne Wohnungsmodernisierung München', 'caption' => 'Wohnungsmodernisierung in München – Moderne Küche & Bad'],
        ['url' => 'assets/referenzen/sanierung3.png', 'alt' => 'Wohnungssanierung mit Einbauküche', 'caption' => 'Wohnungssanierung in München – Mit neuer Einbauküche'],
        ['url' => 'assets/referenzen/sanierung4.png', 'alt' => 'Badsanierung in München Wohnung', 'caption' => 'Badsanierung in München – Modernes Wohlfühlbad'],
        ['url' => 'assets/referenzen/sanierung5.png', 'alt' => 'Wohnungsrenovierung München Altbau', 'caption' => 'Altbausanierung in München – Charakter erhalten'],
    ],
    
    // Zonat e shërbimit
    'service_areas_title' => 'Unsere Servicegebiete in München',
    'service_areas' => [
        'München Mitte', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 
        'Bogenhausen', 'Haidhausen', 'Maxvorstadt', 'Neuhausen', 'Au-Haidhausen'
    ],
    
    // FAQs
    'faqs_title' => 'Häufige Fragen zur Wohnungsanierung in München',
    'faqs' => [
        [
            'question' => 'Was ist der Unterschied zwischen Wohnungsrenovierung, Sanierung und Modernisierung?',
            'answer' => 'Eine Renovierung verbessert vor allem die Optik. Eine Sanierung behebt Mängel, Schäden oder veraltete Technik. Eine Modernisierung hebt Komfort, Funktion oder Effizienz dauerhaft auf ein höheres Niveau.'
        ],
        [
            'question' => 'Wie lange dauert eine Wohnungsanierung in München?',
            'answer' => 'Das hängt stark vom Umfang ab. Eine Teilsanierung einzelner Räume dauert 2-4 Wochen, eine Komplettsanierung 4-8 Wochen. Nach der Besichtigung erstellen wir einen realistischen Zeitplan.'
        ],
        [
            'question' => 'Kann ich während der Sanierung in der Wohnung bleiben?',
            'answer' => 'Bei kleineren Teilmaßnahmen ist das oft möglich. Bei einer umfassenden Wohnungsanierung mit Bad, Küche, Staubschutz und mehreren parallelen Arbeiten empfehlen wir meist eine vorübergehende Ausweichlösung.'
        ],
        [
            'question' => 'Brauche ich bei einer Eigentumswohnung die Zustimmung der WEG?',
            'answer' => 'Wenn Maßnahmen nur innerhalb Ihrer Wohnung stattfinden, ist der Abstimmungsbedarf oft geringer. Sobald jedoch gemeinschaftlich relevante Bereiche berührt werden, sollte die Hausverwaltung oder WEG frühzeitig eingebunden werden.'
        ],
        [
            'question' => 'Gibt es Förderungen für eine Wohnungsanierung in München?',
            'answer' => 'Förderungen kommen vor allem bei energetischen Maßnahmen infrage – zum Beispiel bei Fenstern, Dämmung, Lüftung, Heizung oder größeren Effizienzmaßnahmen. Reine Schönheitsarbeiten sind in der Regel nicht förderfähig. Wir zeigen Ihnen, welche Schritte sinnvoll sind.'
        ],
        [
            'question' => 'Übernehmen Sie die Koordination aller Handwerker?',
            'answer' => 'Ja. Wir koordinieren die einzelnen Gewerke, überwachen den Ablauf und sorgen dafür, dass die Arbeiten zeitlich und technisch sauber aufeinander abgestimmt sind.'
        ],
        [
            'question' => 'Sanieren Sie auch Wohnungen vor Vermietung oder Verkauf?',
            'answer' => 'Ja. Gerade vor Neuvermietung oder Verkauf sind gezielte Maßnahmen mit gutem Kosten-Nutzen-Verhältnis besonders sinnvoll. Wir beraten, welche Arbeiten die Wohnung sichtbar aufwerten, ohne unnötig zu überinvestieren.'
        ],
    ],
    
    // CTA
    'cta_title' => 'Jetzt Wohnungsanierung in München professionell planen',
    'cta_text' => 'Lassen Sie Ihre Wohnung fachgerecht prüfen. Wir zeigen Ihnen, welche Maßnahmen wirklich sinnvoll sind – von der Teilsanierung einzelner Räume bis zur kompletten Wohnungsmodernisierung.',
    'cta_button' => 'Kostenlose Beratung anfragen',
    
    'calculator_link' => '/wohnungsanierung-kostenrechner.php',
    'calculator_text' => 'Wohnungsanierung Kostenrechner',
];

include 'service-template.php';
?>