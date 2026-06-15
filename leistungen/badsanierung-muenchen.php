<?php
// badsanierung-muenchen.php

$serviceData = [
    'slug' => 'badsanierung-muenchen',
    'short_name' => 'Badsanierung',
    'title' => 'Badsanierung - Ihr Badezimmer-Experte | Baubora',
    'description' => 'Professionelle Badsanierung. Komplettrenovierung, barrierefreies Bad, Luxusbad mit 3D-Visualisierung. Kostenlose Beratung & Festpreisgarantie. Jetzt Angebot sichern!',
    'keywords' => 'Badsanierung München, Badezimmer Modernisierung, Badumbau München, barrierefreies Bad, Luxusbad, Badrenovierung, Sanitär München, Fliesenleger München',
    'og_image' => 'assets/og/badsanierung.png',
    'calculator_link' => '/badsanierung.php',
    'calculator_text' => 'Badsanierung Rechner',
    'hero_image' => '/public/assets/referenzen/banjo2.jpg',
    
    'badge_icon' => 'fa-solid fa-bath',
    'badge_text' => 'Badsanierung aus einer Hand',
    'hero_title' => 'Ihr neues <span style="color:blue">Badezimmer</span>',
    'hero_description' => 'Wir verwandeln Ihr Bad in einen modernen Wohlfühlraum – mit hochwertigen Materialien, fachgerechter Planung und transparenter Festpreisgarantie. Über 450 zufriedene Kunden in München vertrauen uns bereits.',
       // ============ SEKSIONI I 3 KARTAVE ============
    'three_cards_section' => [
        'badge_text' => 'Ihr Bad – Drei Wege',
        'title' => '<span>Badsanierung</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihr Badezimmer. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist.',
        'cards' => [
            [
                'title' => 'Badsanierung',
                'url' => '/public/leistungen/badsanierung/badsanierung.php',
                'icon' => 'fa-solid fa-screwdriver-wrench',
                'description' => 'Beseitigung von Schäden, Mängeln und technischen Defiziten. Für eine solide, sichere Basis.',
                'active' => true,  // Kjo është faqja aktuale
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Badrenovierung',
                'url' => '/public/leistungen/badsanierung/badrenovierung.php',
                'icon' => 'fa-solid fa-paint-roller',
                'description' => 'Optische Verschönerung ohne Eingriffe in die Bausubstanz. Frische Farben, neue Oberflächen.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Badmodernisierung',
                'url' => '/public/leistungen/badsanierung/badmodernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Verbesserung des technischen Standards. Mehr Komfort, Energieeffizienz und Zukunftssicherheit.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung'],
        ['icon' => 'fa-regular fa-smile', 'value' => '450+ Bäder', 'label' => 'Renoviert'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '7-14 Tage', 'label' => 'Typische Dauer'],
        ['icon' => 'fa-solid fa-hand-holding-euro', 'value' => 'bis 4.000€', 'label' => 'Förderung möglich'],
    ],
    
    'benefits_title' => 'Ihre Vorteile bei der Badsanierung',
    'benefits_description' => 'Wir machen Ihr Traumbad wahr – stressfrei, sauber und termingerecht. Vertrauen Sie auf unsere langjährige Erfahrung in München.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-laptop', 'title' => 'Kostenlose 3D-Visualisierung', 'description' => 'Sehen Sie Ihr neues Bad bereits vor Baubeginn in fotorealistischer Qualität. Wir zeigen Ihnen genau, wie Ihr Traumbad später aussieht.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Festpreisgarantie', 'description' => 'Keine versteckten Kosten – alles transparent kalkuliert. Was wir versprechen, halten wir. Nachträgliche Überraschungen gibt es bei uns nicht.'],
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Wir koordinieren alle Gewerke – Sanitär, Fliesen, Elektrik, Möbel, Trockenbau. Sie haben nur einen Ansprechpartner und sparen Zeit & Nerven.'],
        ['icon' => 'fa-solid fa-clock', 'title' => 'Termintreu & sauber', 'description' => 'Pünktliche Fertigstellung und saubere Baustelle. Wir respektieren Ihr Zuhause und hinterlassen nach jeder Arbeitstag eine ordentliche Baustelle.'],
    ],
    
    'intro_title' => 'Badsanierung in München – Ihr Vertrauenspartner für moderne Badezimmer',
    'intro_text' => 'Ein neues Badezimmer ist eine der besten Investitionen in Ihre Immobilie. Ob moderne Komplettsanierung, barrierefreies Bad oder luxuriöses Wellnessbad – BAUBORA realisiert Ihr Traumbad mit Leidenschaft und Präzision. Mit über 15 Jahren Erfahrung und mehr als 450 renovierten Bädern in München und Umgebung wissen wir, worauf es ankommt. Unsere Kunden schätzen unsere transparente Festpreisgarantie, die kostenlose 3D-Visualisierung und die termingerechte, saubere Umsetzung. Wir begleiten Sie von der ersten Idee bis zur Schlüsselübergabe – kompetent, zuverlässig und mit viel Herzblut für Ihr Projekt.',
    
    'extra_benefits_text' => [
        'title' => 'Badsanierung – Mehr als nur Fliesen und Armaturen',
        'content' => '<p>Bei einer professionellen Badsanierung geht es um viel mehr als nur Optik. Wir schaffen Räume, in denen Sie sich wohlfühlen und die gleichzeitig Ihren Alltag erleichtern. Moderne Sanitäranlagen sparen Wasser und Energie, bodengleiche Duschen bieten mehr Sicherheit und durchdachte Beleuchtungskonzepte schaffen die perfekte Atmosphäre.</p><p>Als Ihr zuverlässiger Partner für Badsanierung in München begleiten wir Sie von der ersten Idee bis zur Schlüsselübergabe. Wir beraten Sie neutral zu Materialien, Armaturen und Fliesen – ohne Verkaufsdruck. Unser Team koordiniert alle Gewerke (Sanitär, Fliesenleger, Elektriker, Maler, Trockenbauer), damit Sie einen stressfreien Umbauprozess erleben.</p><p>Besonders in München, wo die Anforderungen an Wohnqualität und Barrierefreiheit steigen, ist eine professionelle Badsanierung der Schlüssel zu mehr Lebenskomfort und Werterhalt Ihrer Immobilie. Investieren Sie in Ihr Zuhause – wir machen es möglich!</p>'
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-shower', 'name' => 'Dusche & Badewanne'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Sanitärinstallation'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Fliesenverlegung'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Badbeleuchtung'],
        ['icon' => 'fa-solid fa-draw-polygon', 'name' => 'Badmöbel'],
        ['icon' => 'fa-solid fa-universal-access', 'name' => 'Barrierefreies Bad'],
        ['icon' => 'fa-solid fa-fan', 'name' => 'Badlüftung'],
        ['icon' => 'fa-solid fa-temperature-high', 'name' => 'Fußbodenheizung'],
        ['icon' => 'fa-solid fa-water-ladder', 'name' => 'Whirlpool-Installation'],
        ['icon' => 'fa-solid fa-microchip', 'name' => 'Smart-Home-Integration'],
    ],
    
    'sub_services_title' => 'Unsere Badsanierungs-Leistungen im Überblick',
    'sub_services' => [
        ['icon' => 'fa-solid fa-bath', 'title' => 'Komplettsanierung', 'description' => '<strong>Altes Bad raus, neues Bad rein</strong><br><br>Wir übernehmen die komplette Demontage Ihres alten Badezimmers, entsorgen alle Materialien fachgerecht und bauen Ihr neues Bad nach Ihren Wünschen auf. Von der Planung über die 3D-Visualisierung bis zur schlüsselfertigen Übergabe – alles aus einer Hand.<br><br><strong>Inklusive:</strong><br>• Demontage & Entsorgung<br>• Neue Fliesen & Möbel<br>• Neue Sanitärobjekte<br>• Elektroinstallation & Beleuchtung', 'price' => 'ab 8.000 €'],
        ['icon' => 'fa-solid fa-wheelchair', 'title' => 'Barrierefreies Bad', 'description' => '<strong>Mehr Sicherheit & Lebensqualität für alle</strong><br><br>Ein barrierefreies Bad ist nicht nur für Menschen mit Mobilitätseinschränkungen sinnvoll. Bodengleiche Duschen, Haltegriffe und bodenebene Zugänge bieten allen Familienmitgliedern mehr Sicherheit und Komfort.<br><br><strong>Fördermöglichkeiten:</strong><br>• KfW-Zuschuss bis 4.000 €<br>• Pflegekasse (Pflegegrad ab 1)<br>• Steuerliche Absetzbarkeit', 'price' => 'ab 12.000 €'],
        ['icon' => 'fa-solid fa-gem', 'title' => 'Luxusbad', 'description' => '<strong>Wellness-Oase für zu Hause</strong><br><br>Verwandeln Sie Ihr Badezimmer in eine private Wellness-Oase. Mit hochwertigen Natursteinfliesen, Designer-Armaturen, Whirlpool oder Dampfdusche, Fußbodenheizung und smarter Steuerung schaffen wir ein Luxusbad der Extraklasse.<br><br><strong>Highlights:</strong><br>• Designer-Armaturen von Markenherstellern<br>• Whirlpool oder Dampfdusche<br>• Natursteinfliesen (Marmor, Schiefer, Travertin)<br>• Fußbodenheizung im gesamten Bad', 'price' => 'ab 18.000 €'],
        ['icon' => 'fa-solid fa-droplet', 'title' => 'Teilrenovierung', 'description' => '<strong>Budgetfreundliche Badmodernisierung</strong><br><br>Nicht immer muss das gesamte Bad neu gemacht werden. Oft reicht eine Teilrenovierung, um Ihr Bad wieder frisch und modern wirken zu lassen. Wir beraten Sie, welche Maßnahmen den größten Effekt erzielen.<br><br><strong>Möglichkeiten:</strong><br>• Neue Fliesen + Dusche (ab 4.000 €)<br>• Neues WC + Waschtisch (ab 2.500 €)<br>• Neue Armaturen + Beleuchtung (ab 1.500 €)', 'price' => 'ab 4.000 €'],
    ],
    
    'content_sections' => [
        [
            'title' => 'Wie läuft eine professionelle Badsanierung ab?',
            'text' => 'Eine Badsanierung erfordert sorgfältige Planung und professionelle Ausführung. Bei BAUBORA arbeiten wir nach einem bewährten 6-Schritte-Prozess, der Ihnen maximale Sicherheit und Transparenz bietet. Von der ersten Beratung vor Ort bis zur schlüsselfertigen Übergabe sind wir Ihr verlässlicher Partner. Die typische Sanierungsdauer beträgt 7-14 Tage für ein Standardbad (6-8m²). In dieser Zeit sind wir täglich vor Ort und halten Sie über den Fortschritt auf dem Laufenden. Dank unserer langjährigen Erfahrung und festen Handwerkerteams können wir Terminüberschreitungen praktisch ausschließen.'
        ],
        [
            'title' => 'Barrierefreies Bad – Mehr Sicherheit und Lebensqualität',
            'text' => 'Ein barrierefreies Bad ist eine Investition in die Zukunft. Es bietet nicht nur Menschen mit Mobilitätseinschränkungen mehr Sicherheit und Unabhängigkeit, sondern steigert auch den Wert Ihrer Immobilie nachhaltig. Die KfW und Pflegekassen fördern barrierefreie Badumbauten mit Zuschüssen bis zu 4.000 Euro. Bereits ab Pflegegrad 1 haben Sie Anspruch auf Zuschüsse. Wir beraten Sie umfassend zu den Fördermöglichkeiten und kümmern uns um die gesamte Antragstellung. Ihr barrierefreies Bad wird fachgerecht nach DIN 18040 umgesetzt.',
            'items' => ['Bodengleiche Dusche ohne Stolperkante', 'Haltegriffe nach DIN 18040 (WC, Dusche, Waschtisch)', 'Türverbreiterung für Rollstuhl (min. 90 cm)', 'Unterputz-Waschtisch mit Anfahrbarkeit', 'Bodenebener Zugang ohne Schwellen', 'Notrufsystem auf Wunsch', 'Unterfahrbare Waschtische']
        ],
        [
            'title' => 'Luxusbad mit Wellness-Charakter – Ihr privates Spa',
            'text' => 'Verwandeln Sie Ihr Badezimmer in eine private Wellness-Oase. Mit hochwertigen Natursteinfliesen, Designer-Armaturen von Markenherstellern wie Duravit, Villeroy & Boch oder Hansgrohe, einem Whirlpool oder einer Dampfdusche, Fußbodenheizung und smarten Steuerungssystemen schaffen wir ein Luxusbad, das keine Wünsche offenlässt. Unsere 3D-Visualisierung zeigt Ihnen Ihr Traumbad bereits vor Baubeginn in fotorealistischer Qualität. Lassen Sie sich inspirieren von unseren Luxusbad-Referenzen.',
            'items' => ['Whirlpool oder Whirlwanne (verschiedene Größen)', 'Dampfdusche mit Chromatherapie und Aromatherapie', 'Fußbodenheizung im gesamten Bad', 'Designer-Armaturen in Matt-Schwarz oder Gold', 'Natursteinfliesen (Marmor, Schiefer, Travertin, Onyx)', 'Smart-Home-Integration (Beleuchtung, Temperatur, Musik)', 'Beheizte Spiegel mit Anti-Beschlag-Funktion']
        ],
        [
            'title' => 'Badsanierung München – Kosten, Preise & Förderungen',
            'text' => 'Die Kosten einer Badsanierung in München variieren je nach Größe, Ausstattung und Aufwand. Ein Standardbad (6-8m²) kostet zwischen 8.000 und 15.000 Euro, ein Luxusbad (8-10m²) zwischen 18.000 und 35.000 Euro. Für barrierefreie Badumbauten gibt es attraktive Zuschüsse von KfW und Pflegekassen bis zu 4.000 Euro. Wir erstellen Ihnen ein transparentes Festpreisangebot ohne versteckte Kosten. Bei einer Teilrenovierung liegen die Kosten zwischen 4.000 und 10.000 Euro, abhängig vom Umfang. Gerne beraten wir Sie kostenlos vor Ort und erstellen ein individuelles Angebot.',
            'items' => ['Standardbad (6-8m²): 8.000 - 15.000 €', 'Luxusbad (8-10m²): 18.000 - 35.000 €', 'Barrierefreies Bad: 12.000 - 25.000 €', 'Teilrenovierung: 4.000 - 10.000 €', 'KfW-Förderung bis 4.000 €', 'Pflegekassen-Zuschuss ab Pflegegrad 1', 'Steuerliche Absetzbarkeit (20% der Arbeitskosten)']
        ],
        [
            'title' => 'Moderne Bäder – Die neuesten Trends 2024/2025',
            'text' => 'Die Badtrends der nächsten Jahre setzen auf Natürlichkeit, Nachhaltigkeit und smarte Technologien. Immer beliebter werden bodengleiche Duschen in XXL-Format (120x120 cm oder größer), matt schwarze oder goldene Armaturen, Natursteinfliesen in warmen Erdtönen und integrierte Beleuchtungskonzepte mit RGB-LEDs. Auch wassersparende Technologien wie Spartenduschköpfe (max. 6-9 l/min) und smarte WC-Steuerungen mit Sitzheizung, Bidetfunktion und Selbstreinigung sind stark gefragt. Wir setzen die neuesten Trends fachgerecht um und beraten Sie zu den besten Lösungen für Ihr Bad, die zu Ihrem Stil und Budget passen.',
            'items' => ['Bodengleiche XXL-Dusche (120x120 cm oder mehr)', 'Mattschwarze oder gebürstete Messing-Armaturen', 'Natursteinfliesen (Schiefer, Travertin, Marmor, Kalkstein)', 'Spiegelschränke mit integrierter RGB-LED-Beleuchtung', 'Smarte WC-Steuerung mit Sitzheizung und Bidetfunktion', 'Wassersparende Armaturen (bis zu 50% Wasserersparnis)', 'Minimalistische Badmöbel mit Push-to-Open-Technik', 'Vliestapeten für Bäder (schimmelresistent)']
        ],
        [
            'title' => 'Warum BAUBORA Ihre erste Wahl für Badsanierung in München ist',
            'text' => 'BAUBORA steht für Qualität, Transparenz und Termintreue. Wir sind ein zertifizierter Sanierungsfachbetrieb mit über 15 Jahren Erfahrung in München und Umgebung. Unsere Festpreisgarantie schützt Sie vor unangenehmen Überraschungen – was wir versprechen, halten wir. Die kostenlose 3D-Visualisierung lässt Sie Ihr Traumbad schon vor Baubeginn erleben. Wir koordinieren alle Gewerke aus einer Hand (Sanitär, Fliesen, Elektrik, Maler, Trockenbauer) und sind während der gesamten Sanierung Ihr persönlicher Ansprechpartner. Mehr als 450 zufriedene Kunden vertrauen uns bereits. Überzeugen Sie sich selbst von unserer Qualität und vereinbaren Sie ein kostenloses Beratungsgespräch vor Ort.'
        ]
    ],
    
    'energetic_tips' => [
        'title' => 'Energie und Wasser sparen im Bad – So senken Sie Ihre Nebenkosten',
        'content' => 'Auch bei der Badsanierung lässt sich Energie sparen. Moderne Spülkästen mit Spartaste (3/6 Liter oder 2/4 Liter), wassersparende Duschköpfe mit max. 6-9 Liter pro Minute, LED-Beleuchtung mit Bewegungsmelder, eine gut gedämmte Fußbodenheizung in Kombination mit einer Wärmepumpe sowie perfekt gedämmte Rohrleitungen reduzieren Ihren Energie- und Wasserverbrauch um bis zu 40 Prozent. Eine durchdachte Badplanung zahlt sich doppelt aus: Sie schonen die Umwelt und senken dauerhaft Ihre Nebenkosten. Wir beraten Sie zu den effizientesten und nachhaltigsten Lösungen für Ihr neues Bad.'
    ],
    
    'process_steps' => [
        ['title' => 'Kostenlose Beratung vor Ort', 'description' => 'Wir besuchen Sie in München, besprechen Ihre Wünsche, Ihr Budget und vermessen Ihr Bad vor Ort. Ca. 1-2 Stunden.'],
        ['title' => 'Kostenlose 3D-Badplanung', 'description' => 'Sie erhalten eine fotorealistische 3D-Visualisierung Ihres neuen Badezimmers – genau so, wie es später aussehen wird.'],
        ['title' => 'Festpreisangebot', 'description' => 'Sie bekommen ein transparentes Festpreisangebot ohne versteckte Kosten. Was wir versprechen, halten wir.'],
        ['title' => 'Demontage & Vorbereitung', 'description' => 'Alte Fliesen, Sanitärobjekte, Möbel werden fachgerecht entfernt und entsorgt – sauber und termingerecht.'],
        ['title' => 'Fachgerechte Installation', 'description' => 'Fliesenverlegung, Sanitärinstallation, Elektrik, Möbelmontage – alle Gewerke aus einer Hand, koordiniert durch einen Bauleiter.'],
        ['title' => 'Übergabe & Abnahme', 'description' => 'Wir übergeben Ihr neues Bad besenrein, prüfen alles mit Ihnen gemeinsam und weisen Sie in alle Funktionen ein.'],
    ],
    
    'process_title' => 'Ihr Weg zum neuen Traumbad in 6 einfachen Schritten',
    
    'comparison_title' => 'Renovierung vs. Sanierung vs. Modernisierung – Der Unterschied für Ihr Bad',
    'comparison' => [
        ['renovierung' => 'Definition', 'sanierung' => 'Optische Verschönerung', 'modernisierung' => 'Schäden beseitigen'],
        ['renovierung' => 'Energieeffizienz', 'sanierung' => 'Keine Verbesserung', 'modernisierung' => 'Deutliche Verbesserung (30-50%)'],
        ['renovierung' => 'Förderung möglich', 'sanierung' => 'Keine Förderung', 'modernisierung' => 'Bis zu 4.000 € bei Barrierefreiheit'],
        ['renovierung' => 'Typische Maßnahmen', 'sanierung' => 'Neue Fliesen, neue Möbel, neue Farbe', 'modernisierung' => 'Neue Leitungen, Dämmung, barrierefreier Umbau'],
        ['renovierung' => 'Dauer', 'sanierung' => '3-7 Tage', 'modernisierung' => '7-21 Tage'],
        ['renovierung' => 'Investition (6-8m²)', 'sanierung' => '4.000 - 10.000 €', 'modernisierung' => '12.000 - 25.000 €'],
        ['renovierung' => 'Wertsteigerung', 'sanierung' => 'Mittel', 'modernisierung' => 'Hoch'],
    ],
    
    'gallery_images' => [
        ['url' => 'assets/referenzen/banjo1.jpg', 'alt' => 'Moderne Badsanierung München - Helles Badezimmer mit bodentiefer Dusche und Natursteinfliesen'],
        ['url' => 'assets/referenzen/banjo2.jpg', 'alt' => 'Barrierefreies Bad München - Bodengleiche Dusche, Haltegriffe, rollstuhlgerecht nach DIN 18040'],
        ['url' => 'assets/referenzen/banjo3.jpg', 'alt' => 'Luxusbad München - Whirlpool, Designer-Armaturen, Fußbodenheizung, Naturstein'],
    ],
    
    'gallery_title' => 'Referenzen – Realisierte Badsanierungen in München',
    
    'pricing' => [
        ['service' => 'Badsanierung (Standard, 6-8m²)', 'price' => '8.000 - 15.000 €', 'details' => 'Standardfliesen, Markenarmaturen, WC, Waschtisch, Dusche oder Wanne, inkl. Demontage & Montage'],
        ['service' => 'Badsanierung (Luxus, 8-10m²)', 'price' => '18.000 - 35.000 €', 'details' => 'Designfliesen oder Naturstein, Designer-Armaturen, Whirlpool oder Dampfdusche, Fußbodenheizung'],
        ['service' => 'Barrierefreies Bad (6-8m²)', 'price' => '12.000 - 25.000 €', 'details' => 'Bodengleiche Dusche, Haltegriffe, bodenebener Zugang, Förderung bis 4.000 € möglich'],
        ['service' => 'Teilrenovierung Bad', 'price' => '4.000 - 10.000 €', 'details' => 'z.B. neue Dusche + Fliesen oder WC + Waschtisch + Armaturen'],
    ],
    
    'faqs' => [
        ['question' => 'Wie lange dauert eine Badsanierung in München?', 'answer' => 'Eine Standard-Badsanierung (6-8m²) dauert ca. 7-14 Tage. Bei aufwendigeren Projekten mit Fußbodenheizung, Luxusausstattung oder barrierefreiem Umbau rechnen Sie mit 2-3 Wochen. Wir halten uns strikt an die vereinbarten Termine.'],
        ['question' => 'Kann ich während der Sanierung mein Bad nutzen?', 'answer' => 'Während der Kernarbeitszeit (ca. 5-7 Tage) ist das Bad komplett nicht nutzbar. Wir empfehlen, vorab eine Ausweichmöglichkeit zu organisieren (Nachbarn, Freunde, Familie). Gerne organisieren wir für Sie auf Wunsch einen Sanitärcontainer.'],
        ['question' => 'Ist die 3D-Planung wirklich kostenlos?', 'answer' => 'Ja, die fotorealistische 3D-Visualisierung Ihres neuen Badezimmers ist für unsere Kunden komplett kostenlos. Sie erhalten die Visualisierung bereits vor Vertragsabschluss, damit Sie genau wissen, was Sie erwartet.'],
        ['question' => 'Was kostet eine Badsanierung in München (aktuelle Preise 2024/2025)?', 'answer' => 'Eine Standardbadsanierung (6-8m²) kostet zwischen 8.000-15.000 €, ein Luxusbad zwischen 18.000-35.000 €, ein barrierefreies Bad zwischen 12.000-25.000 €. Gerne erstellen wir Ihnen ein individuelles Festpreisangebot vor Ort – kostenlos und unverbindlich.'],
        ['question' => 'Wer koordiniert die Handwerker bei der Badsanierung?', 'answer' => 'Wir übernehmen die komplette Koordination aller Gewerke (Sanitär, Fliesenleger, Elektriker, Maler, Trockenbauer, eventuell Statiker). Sie haben einen persönlichen Bauleiter als festen Ansprechpartner, der den gesamten Prozess steuert und überwacht.'],
        ['question' => 'Gibt es Förderungen für die Badsanierung?', 'answer' => 'Ja, für barrierefreie Badumbauten gibt es attraktive Förderungen: KfW-Zuschuss bis 4.000 €, Zuschuss der Pflegekasse (bereits ab Pflegegrad 1) sowie steuerliche Absetzbarkeit der Handwerkerleistungen (20% der Arbeitskosten). Wir beraten Sie kostenlos zu allen Fördermöglichkeiten und helfen bei der Antragstellung.'],
        ['question' => 'Welche Materialien und Marken verwenden Sie?', 'answer' => 'Wir arbeiten mit führenden Markenherstellern zusammen: Duravit, Villeroy & Boch, Hansgrohe, Grohe, Keramag, Geberit, TECE, Schlüter-Systeme und vielen mehr. Gerne berücksichtigen wir auch Ihre speziellen Wünsche und setzen diese um.'],
        ['question' => 'Wie läuft die Abnahme der Badsanierung ab?', 'answer' => 'Gemeinsam mit Ihnen prüfen wir jede einzelne Gewerkeleistung: Funktion der Sanitäranlagen, Dichtheit der Leitungen, korrekte Fliesenverlegung, einwandfreie Elektroinstallation, Funktion der Lüftung. Erst wenn Sie zu 100% zufrieden sind, erfolgt die offizielle Abnahme.'],
        ['question' => 'Gibt es eine Garantie auf die Badsanierung?', 'answer' => 'Ja, wir geben auf alle unsere Leistungen 5 Jahre Garantie. Die Hersteller der Sanitärmaterialien geben darüber hinaus eigene Produktgarantien (teils bis zu 10-15 Jahre). Sie sind bei uns also bestens abgesichert.'],
        ['question' => 'Sanieren Sie auch in Münchner Altbauten / Denkmalgeschützten Gebäuden?', 'answer' => 'Ja, wir haben umfangreiche Erfahrung mit Altbauten und denkmalgeschützten Gebäuden in München (Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Isarvorstadt). Wir kennen die besonderen Herausforderungen und arbeiten eng mit den Denkmalschutzbehörden zusammen.'],
    ],
    
    'faqs_title' => 'Häufige Fragen zur Badsanierung in München',
    
    'service_areas' => [
        'München Mitte', 'Schwabing', 'Schwabing-West', 'Sendling', 'Sendling-Westpark', 'Giesing', 'Harlaching', 'Pasing', 'Pasing-Obermenzing', 'Bogenhausen', 'Haidhausen', 'Au-Haidhausen', 'Neuhausen', 'Neuhausen-Nymphenburg', 'Maxvorstadt', 'Ludwigsvorstadt', 'Isarvorstadt', 'Lehel', 'Berg am Laim', 'Trudering-Riem', 'Ramersdorf-Perlach', 'Obergiesing', 'Untergiesing', 'Fürstenfeldbruck', 'Dachau', 'Starnberg', 'Germering', 'Gröbenzell', 'Olching', 'Garching', 'Unterschleißheim'
    ],
    
    'service_areas_title' => 'Servicegebiete – Wo wir in München und Umgebung für Sie da sind',
    
    'cta_title' => 'Jetzt Ihre Badsanierung in München planen – Kostenlose Beratung',
    'cta_text' => 'Vereinbaren Sie ein kostenloses und unverbindliches Beratungsgespräch vor Ort. Wir besprechen Ihre Wünsche, Ihr Budget, erstellen eine erste Einschätzung und zeigen Ihnen die besten Lösungen für Ihr neues Traumbad. Mehr als 450 zufriedene Kunden vertrauen bereits auf BAUBORA.',
    'cta_button' => 'Kostenlose Beratung anfragen',
];

$custom_css = '
<style>
/* ============================================
   BADSANIERUNG PAGE - CUSTOM CSS
   ============================================ */

.badsanierung-page .benefits-grid:first-of-type {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    width: 100%;
}

.badsanierung-page .sub-services-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    width: 100%;
}

.badsanierung-page .sub-services-grid .service-card {
    background: white;
    border-radius: 24px;
    padding: 32px 24px;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.badsanierung-page .sub-services-grid .service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 40px rgba(15,23,42,0.12);
}

.badsanierung-page .sub-services-grid .service-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.badsanierung-page .sub-services-grid .service-icon i {
    font-size: 36px;
    color: #12227E;
}

.badsanierung-page .sub-services-grid h3 {
    font-size: 20px;
    font-weight: 800;
    color: #12227E;
    margin-bottom: 12px;
}

.badsanierung-page .sub-services-grid p {
    font-size: 14px;
    line-height: 1.6;
    color: #4b5563;
    margin-bottom: 16px;
    flex: 1;
}

.badsanierung-page .sub-services-grid .price-tag {
    display: inline-block;
    background: #fef3c7;
    color: #d97706;
    padding: 6px 16px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 15px;
    margin-top: 8px;
}

.badsanierung-page .process-steps {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    width: 100%;
}

.badsanierung-page .process-steps .step-card {
    background: white;
    border-radius: 20px;
    padding: 28px;
    text-align: center;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}

.badsanierung-page .process-steps .step-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 30px rgba(0,0,0,0.08);
}

/* ===== TABELAT - Desktop Normal ===== */
.badsanierung-page .pricing-table,
.badsanierung-page .comparison-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 24px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    display: table;
}

.badsanierung-page .pricing-table th,
.badsanierung-page .pricing-table td,
.badsanierung-page .comparison-table th,
.badsanierung-page .comparison-table td {
    padding: 18px 24px;
    text-align: left;
    border-bottom: 1px solid #e5e7eb;
}

.badsanierung-page .pricing-table th,
.badsanierung-page .comparison-table th {
    background: #12227E;
    color: white;
    font-weight: 700;
}

.badsanierung-page .pricing-table tr:last-child td,
.badsanierung-page .comparison-table tr:last-child td {
    border-bottom: none;
}

.badsanierung-page .pricing-table .price {
    font-weight: 800;
    color: #f59e0b;
    white-space: nowrap;
}

.badsanierung-page .gallery-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    width: 100%;
    max-width: 1000px;
    margin: 40px auto 0;
    justify-content: center;
}

.badsanierung-page .gallery-grid .gallery-item {
    border-radius: 20px;
    overflow: hidden;
    aspect-ratio: 4 / 3;
    cursor: pointer;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.badsanierung-page .gallery-grid .gallery-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 30px rgba(0,0,0,0.15);
}

.badsanierung-page .gallery-grid .gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.badsanierung-page .gallery-grid .gallery-item:hover img {
    transform: scale(1.05);
}

.badsanierung-page .faq-item {
    background: white;
    border-radius: 16px;
    margin-bottom: 16px;
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.badsanierung-page .faq-question {
    padding: 20px 24px;
    font-weight: 700;
    font-size: 18px;
    color: #1e293b;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fafc;
    transition: background 0.2s;
}

.badsanierung-page .faq-question:hover {
    background: #f1f5f9;
}

.badsanierung-page .faq-question i {
    color: #f59e0b;
    transition: transform 0.3s;
}

.badsanierung-page .faq-question.active i {
    transform: rotate(180deg);
}

.badsanierung-page .faq-answer {
    padding: 0 24px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
    color: #4b5563;
    line-height: 1.6;
}

.badsanierung-page .faq-answer.active {
    padding: 0 24px 20px 24px;
    max-height: 500px;
}

.badsanierung-page .service-areas {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin-top: 20px;
}

.badsanierung-page .service-area-badge {
    background: #eef2ff;
    padding: 8px 20px;
    border-radius: 999px;
    font-weight: 500;
    color: #12227E;
    font-size: 14px;
    transition: all 0.2s;
}

.badsanierung-page .service-area-badge:hover {
    background: #12227E;
    color: white;
    transform: translateY(-2px);
}

.badsanierung-page .detailed-services {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    margin: 30px 0;
}

.badsanierung-page .detailed-service-item {
    background: #f8fafc;
    padding: 20px;
    border-radius: 16px;
    text-align: center;
    transition: all 0.3s;
    border: 1px solid #e5e7eb;
}

.badsanierung-page .detailed-service-item:hover {
    background: #12227E;
    transform: translateY(-3px);
}

.badsanierung-page .detailed-service-item:hover i,
.badsanierung-page .detailed-service-item:hover span {
    color: white !important;
}

.badsanierung-page .detailed-service-item i {
    font-size: 32px;
    color: #12227E;
    margin-bottom: 12px;
    display: block;
}

.badsanierung-page .detailed-service-item span {
    font-weight: 600;
    color: #1e293b;
    font-size: 13px;
}

.badsanierung-page .content-sections {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin: 50px 0;
}

.badsanierung-page .content-section {
    background: #fff;
    border-radius: 24px;
    padding: 32px;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    height: 100%;
}

.badsanierung-page .content-section:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 30px rgba(0,0,0,0.08);
}

.badsanierung-page .content-section h3 {
    color: #12227E;
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 20px;
}

.badsanierung-page .content-section p {
    color: #4b5563;
    line-height: 1.7;
    margin-bottom: 16px;
}

.badsanierung-page .content-section ul {
    margin-top: 16px;
    padding-left: 20px;
}

.badsanierung-page .content-section li {
    color: #4b5563;
    line-height: 1.6;
    margin-bottom: 8px;
}

.badsanierung-page .energetic-tips-box {
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    border-radius: 24px;
    padding: 32px;
    margin: 40px 0;
    text-align: center;
}

.badsanierung-page .energetic-tips-box h3 {
    color: #12227E;
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 16px;
}

.badsanierung-page .energetic-tips-box p {
    color: #1e293b;
    line-height: 1.7;
    max-width: 800px;
    margin: 0 auto;
}

/* ===== RESPONSIVE - Tablet ===== */
@media (max-width: 1200px) {
    .badsanierung-page .detailed-services {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 992px) {
    .badsanierung-page .benefits-grid:first-of-type,
    .badsanierung-page .sub-services-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .badsanierung-page .process-steps {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .badsanierung-page .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        max-width: 100%;
    }
    
    .badsanierung-page .detailed-services {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .badsanierung-page .content-sections {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* ===== MOBILE - Scroll horizontal per tabelat ===== */
@media (max-width: 780px) {
    .badsanierung-page .benefits-grid:first-of-type,
    .badsanierung-page .sub-services-grid,
    .badsanierung-page .process-steps,
    .badsanierung-page .gallery-grid,
    .badsanierung-page .detailed-services,
    .badsanierung-page .content-sections {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .badsanierung-page .sub-services-grid .service-card {
        padding: 24px;
    }
    
    /* Scroll horizontal per te dyja tabelat */
    .badsanierung-page .pricing-table,
    .badsanierung-page .comparison-table {
        display: block !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        white-space: nowrap !important;
        -webkit-overflow-scrolling: touch;
        width: 100%;
        border-radius: 16px;
    }
    
    .badsanierung-page .pricing-table th,
    .badsanierung-page .pricing-table td,
    .badsanierung-page .comparison-table th,
    .badsanierung-page .comparison-table td {
        padding: 12px 16px;
        white-space: nowrap !important;
    }
    
    .badsanierung-page .faq-question {
        padding: 16px;
        font-size: 16px;
    }
    
    .badsanierung-page .energetic-tips-box {
        padding: 24px;
    }
    
    .badsanierung-page .energetic-tips-box h3 {
        font-size: 20px;
    }
}

/* ===== DESKTOP - Asnje scroll ===== */
@media (min-width: 781px) {
    .badsanierung-page .pricing-table,
    .badsanierung-page .comparison-table {
        display: table !important;
        overflow-x: visible !important;
        white-space: normal !important;
        width: 100%;
    }
    
    .badsanierung-page .pricing-table th,
    .badsanierung-page .pricing-table td,
    .badsanierung-page .comparison-table th,
    .badsanierung-page .comparison-table td {
        white-space: normal !important;
        padding: 18px 24px;
    }
}

@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

.bad-lightbox {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.95);
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    backdrop-filter: blur(5px);
}

.bad-lightbox img {
    max-width: 90%;
    max-height: 90%;
    border-radius: 12px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    animation: fadeIn 0.3s ease;
}

.bad-lightbox-close {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 40px;
    color: white;
    cursor: pointer;
    transition: transform 0.2s;
}

.bad-lightbox-close:hover {
    transform: scale(1.1);
}
</style>
';

$lightbox_js = '
<script>
(function() {
    var galleryItems = document.querySelectorAll(".badsanierung-page .gallery-item");
    
    function openLightbox(imgSrc, altText) {
        var lightbox = document.createElement("div");
        lightbox.className = "bad-lightbox";
        
        var closeBtn = document.createElement("div");
        closeBtn.className = "bad-lightbox-close";
        closeBtn.innerHTML = "&times;";
        
        var img = document.createElement("img");
        img.src = imgSrc;
        img.alt = altText;
        
        lightbox.appendChild(closeBtn);
        lightbox.appendChild(img);
        document.body.appendChild(lightbox);
        document.body.style.overflow = "hidden";
        
        function closeLightbox() {
            lightbox.remove();
            document.body.style.overflow = "";
        }
        
        lightbox.addEventListener("click", closeLightbox);
        closeBtn.addEventListener("click", function(e) {
            e.stopPropagation();
            closeLightbox();
        });
        
        document.addEventListener("keydown", function escHandler(e) {
            if (e.key === "Escape") {
                closeLightbox();
                document.removeEventListener("keydown", escHandler);
            }
        });
    }
    
    if (galleryItems.length) {
        for (var i = 0; i < galleryItems.length; i++) {
            var item = galleryItems[i];
            var img = item.querySelector("img");
            if (img) {
                item.addEventListener("click", (function(image) {
                    return function() {
                        openLightbox(image.src, image.alt);
                    };
                })(img));
            }
        }
    }
})();

document.addEventListener("DOMContentLoaded", function() {
    var faqQuestions = document.querySelectorAll(".badsanierung-page .faq-question");
    if (faqQuestions.length) {
        for (var i = 0; i < faqQuestions.length; i++) {
            faqQuestions[i].addEventListener("click", function() {
                var answer = this.nextElementSibling;
                var icon = this.querySelector("i");
                
                answer.classList.toggle("active");
                this.classList.toggle("active");
                
                if (icon) {
                    if (answer.classList.contains("active")) {
                        icon.style.transform = "rotate(180deg)";
                    } else {
                        icon.style.transform = "rotate(0deg)";
                    }
                }
            });
        }
    }
});
</script>
';

ob_start();
include 'service-template.php';
$html = ob_get_clean();

$html = str_replace('</head>', $custom_css . '</head>', $html);
$html = str_replace('</body>', $lightbox_js . '</body>', $html);
$html = str_replace('<body>', '<body class="badsanierung-page">', $html);
$html = str_replace('class="benefits-grid sub-services"', 'class="sub-services-grid"', $html);
$html = str_replace('style="margin-top: 15px; color: #f59e0b; font-weight: 800;"', 'class="price-tag"', $html);
$html = str_replace('leistungen/badsanierung-muenchen.php', 'badsanierung-muenchen.php', $html);
$html = str_replace('href="leistungen/', 'href="/', $html);
$html = str_replace("href='leistungen/", "href='/", $html);
$html = str_replace('action="leistungen/', 'action="/', $html);

echo $html;
?>