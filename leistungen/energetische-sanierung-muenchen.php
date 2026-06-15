<?php
// energetische-sanierung-muenchen.php

$serviceData = [
    'slug' => 'energetische-sanierung-muenchen',
    'short_name' => 'Energetische Sanierung',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Energetische Sanierung München - Energieeffizienz steigern | Baubora',
    'description' => '✅ Professionelle energetische Sanierung in München ✅ Dämmung ✅ Fenstertausch ✅ Heizungsoptimierung ✅ Bis zu 70% Energieersparnis ✅ Bis zu 55% Förderung durch KfW & BAFA.',
    'keywords' => 'Energetische Sanierung München, Energieeffizienz, Dämmung, Wärmepumpe, KfW Förderung, BAFA Förderung, Baubora München',
    
    'og_image' => 'assets/og/energetische-sanierung.jpg',
    'hero_image' => '/public/assets/referenzen/Energetische.png',
    
    'badge_icon' => 'fa-solid fa-leaf',
    'badge_text' => 'Energetische Sanierung  | Seit 2010 Ihr Partner',
    'hero_title' => 'Energetische Sanierung',
    'hero_description' => 'Senken Sie Ihre Energiekosten nachhaltig mit moderner Dämmung, neuen Fenstern und effizienten Heizsystemen – mit bis zu 55% Förderung durch KfW & BAFA. Über 100 zufriedene Kunden in München vertrauen uns.',
    
    'stats' => [
        ['icon' => 'fa-solid fa-chart-line', 'value' => 'bis 70%', 'label' => 'Energieersparnis'],
        ['icon' => 'fa-solid fa-hand-holding-euro', 'value' => 'bis 55%', 'label' => 'Förderung möglich'],
        ['icon' => 'fa-solid fa-house-circle-check', 'value' => '100+', 'label' => 'Sanierte Gebäude'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => '-30%', 'label' => 'Heizkostenersparnis'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihr Haus – Drei Wege',
        'title' => '<span>Energetische Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende energetische Maßnahme für Ihr Haus. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist – mit maximaler Förderung durch KfW & BAFA.',
        'cards' => [
            [
                'title' => 'Energetische Sanierung',
                'url' => '/public/leistungen/energetische/energetische-sanierung.php',
                'icon' => 'fa-solid fa-leaf',
                'description' => 'Professionelle energetische Sanierung – Dämmung, Fenstertausch, Heizungsoptimierung für maximale Energieeffizienz.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Energetische Renovierung',
                'url' => '/public/leistungen/energetische/energetische-renovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Auffrischung mit energetischen Aspekten – neue Farben, moderne Oberflächen und erste Dämmmaßnahmen.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Energetische Modernisierung',
                'url' => '/public/leistungen/energetische/energetische-modernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Moderne Lösungen – Wärmepumpe, Smart-Home, Photovoltaik, Lüftungsanlage mit Wärmerückgewinnung.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'intro_title' => 'Energetische Sanierung – Eine Investition in die Zukunft Ihres Hauses',
    'intro_text' => 'Immer mehr Hausbesitzer in München entscheiden sich für eine energetische Sanierung. Angesichts steigender Energiepreise und neuer gesetzlicher Anforderungen lohnt es sich doppelt, in moderne Dämmtechnik, effiziente Heizsysteme und intelligente Gebäudetechnik zu investieren. Eine energetische Sanierung senkt nicht nur Ihre Heizkosten, sondern steigert auch den Wert Ihrer Immobilie nachhaltig. Mit BAUBORA erhalten Sie bis zu 55% Förderung durch KfW und BAFA.',
    
    'benefits_title' => 'Ihre Vorteile bei der energetischen Sanierung in München',
    'benefits_description' => 'Investieren Sie in die Zukunft Ihres Hauses – mit hoher Förderung und langfristiger Ersparnis.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Geringere Heizkosten', 'description' => 'Sparen Sie bis zu 70% Ihrer Energiekosten durch professionelle Sanierung.'],
        ['icon' => 'fa-solid fa-building-columns', 'title' => 'KfW & BAFA Förderung', 'description' => 'Zuschüsse bis zu 55% für Energieeffizienzmaßnahmen durch KfW und BAFA.'],
        ['icon' => 'fa-solid fa-chart-simple', 'title' => 'Wertsteigerung', 'description' => 'Steigern Sie den Wert Ihrer Immobilie in München nachhaltig.'],
        ['icon' => 'fa-solid fa-earth-europe', 'title' => 'Klimaschutz', 'description' => 'Reduzieren Sie Ihren CO2-Fußabdruck aktiv mit Baubora.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Förderberatung', 'description' => 'Wir prüfen alle Fördermöglichkeiten und kümmern uns um die Antragstellung.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    'extra_benefits_text' => [
        'title' => 'Energetische Sanierung – Professionelle Modernisierung für maximale Effizienz',
        'content' => '<p>Eine energetische Sanierung ist der effektivste Weg, um Ihre Energiekosten dauerhaft zu senken und gleichzeitig den Wohnkomfort zu erhöhen. Moderne Dämmsysteme, hochwertige Fenster und effiziente Heiztechnik arbeiten Hand in Hand, um Ihren Energieverbrauch drastisch zu reduzieren.</p><p>Bei BAUBORA erhalten Sie sämtliche Leistungen rund um die energetische Sanierung aus einer Hand. Von der ersten Energieberatung über die Planung bis zur fachgerechten Umsetzung begleiten wir Sie zuverlässig und transparent.</p><p>Besonders in München, wo die Immobilienpreise hoch sind und die energetischen Anforderungen steigen, lohnt sich eine professionelle Sanierung gleich mehrfach: niedrigere Nebenkosten, höhere Mieteinnahmen und ein besserer Wiederverkaufswert.</p>'
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-fill-drip', 'name' => 'Wärmedämmung (Fassade/Dach)'],
        ['icon' => 'fa-solid fa-window-maximize', 'name' => '3-fach Verglasung / Fenstertausch'],
        ['icon' => 'fa-solid fa-temperature-high', 'name' => 'Heizungsoptimierung / Wärmepumpe'],
        ['icon' => 'fa-solid fa-wind', 'name' => 'Lüftungsanlage mit Wärmerückgewinnung'],
        ['icon' => 'fa-solid fa-solar-panel', 'name' => 'Solarthermie / Photovoltaik'],
        ['icon' => 'fa-solid fa-droplet', 'name' => 'Wassersparende Technologien'],
    ],
    
    'sub_services_title' => 'Energetische Maßnahmen im Detail – Mit bis zu 55% Förderung',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-fill-drip', 
            'title' => 'Fassadendämmung (WDVS)', 
            'description' => '<strong>Wärmedämmverbundsystem – Die effektivste Außendämmung</strong><br><br>Die Fassadendämmung ist die Königsklasse der energetischen Sanierung. Mit einem modernen WDVS (Wärmedämmverbundsystem) reduzieren Sie Ihre Heizkosten um bis zu 30 Prozent.<br><br><strong>Vorteile der Fassadendämmung:</strong><br>• Gleichmäßige Raumtemperatur im Winter und Sommer<br>• Vermeidung von Wärmebrücken<br>• Schutz der Bausubstanz vor Witterung<br>• Schallschutz wird verbessert<br>• Wertsteigerung der Immobilie<br><br><strong>Geeignete Dämmstoffe:</strong><br>• EPS (Styropor) – kostengünstig und effizient<br>• Mineralwolle – brandschutztechnisch optimal<br>• Holzfaserdämmplatten – ökologische Alternative<br><br><strong>Förderung:</strong> BAFA bis 20% + iSFP-Bonus 5%', 
            'price' => '120-180 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-home', 
            'title' => 'Dachdämmung', 
            'description' => '<strong>Dachdämmung – Wärme steigt nach oben</strong><br><br>Über das unbewohnte Dach entweicht bis zu 20 Prozent der Wärme. Eine professionelle Dachdämmung schließt diese Energieverluste zuverlässig.<br><br><strong>Dämmvarianten:</strong><br>• Aufsparrendämmung – für bewohnte Dachgeschosse (beste Dämmwirkung)<br>• Zwischensparrendämmung – kostengünstige Lösung<br>• Untersparrendämmung – für bereits gedeckte Dächer<br><br><strong>Fördermöglichkeiten:</strong><br>• BAFA: Bis zu 20% Zuschuss für Einzelmaßnahmen<br>• KfW: Bis zu 35% für Effizienzhaus-Standards<br>• iSFP-Bonus: zusätzlich 5%', 
            'price' => '80-150 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-window-maximize', 
            'title' => 'Fenstertausch', 
            'description' => '<strong>3-fach Wärmeschutzverglasung – Keine Wärmeverluste mehr</strong><br><br>Alte Fenster sind oft die größten Energiefresser im Haus. Moderne 3-fach-verglaste Fenster reduzieren die Wärmeverluste drastisch.<br><br><strong>Vorteile neuer Fenster:</strong><br>• U-Wert bis zu 0,7 W/(m²K) – bis zu 70% besser als alte Fenster<br>• Verbesserter Schallschutz<br>• Höhere Einbruchsicherheit<br>• Keine Zugluft mehr<br>• Höherer Wohnkomfort<br><br><strong>Förderung:</strong> BAFA bis 20% + iSFP-Bonus 5%', 
            'price' => '500-800 €/Fenster'
        ],
        [
            'icon' => 'fa-solid fa-temperature-high', 
            'title' => 'Wärmepumpe', 
            'description' => '<strong>Wärmepumpe – Heizen mit Umweltenergie</strong><br><br>Eine Wärmepumpe nutzt kostenlose Umweltwärme aus Luft, Erde oder Grundwasser – die Heiztechnik der Zukunft.<br><br><strong>Arten von Wärmepumpen:</strong><br>• Luft-Wasser-Wärmepumpe – einfachste Installation, ideal für Sanierungen<br>• Sole-Wasser-Wärmepumpe (Erdwärme) – höchste Effizienz<br>• Wasser-Wasser-Wärmepumpe – konstant hohe Leistung<br><br><strong>Fördermöglichkeiten:</strong><br>• BAFA: Basis-Förderung 35% + Geschwindigkeitsbonus 20%<br>• Insgesamt bis zu 55% Zuschuss möglich!<br>• iSFP-Bonus: zusätzlich 5%', 
            'price' => '18.000-35.000 €'
        ],
        [
            'icon' => 'fa-solid fa-wind', 
            'title' => 'Lüftungsanlage', 
            'description' => '<strong>Lüftungsanlage mit Wärmerückgewinnung – Gesunde Raumluft</strong><br><br>Eine kontrollierte Wohnraumlüftung sorgt für ständig frische Luft ohne Wärmeverluste. Besonders nach einer Dämmung ist sie wichtig, um Schimmel zu vermeiden.<br><br><strong>Vorteile:</strong><br>• Bis zu 90% Wärmerückgewinnung<br>• Reduziert Schimmelrisiko<br>• Filtert Pollen und Feinstaub<br>• Senkt Heizkosten zusätzlich<br><br><strong>Arten:</strong><br>• Zentrale Anlage für Neubau/Kernsanierung<br>• Dezentrale Anlagen für Altbausanierung<br><br><strong>Förderung:</strong> BAFA bis 20% + iSFP-Bonus 5%', 
            'price' => '2.500-8.000 €'
        ],
        [
            'icon' => 'fa-solid fa-solar-panel', 
            'title' => 'Solarthermie & PV', 
            'description' => '<strong>Solarthermie und Photovoltaik – Sonnenenergie nutzen</strong><br><br>Nutzen Sie die kostenlose Sonnenenergie für Warmwasser, Heizungsunterstützung oder Stromerzeugung.<br><br><strong>Solarthermie:</strong><br>• Deckt 60-70% des Warmwasserbedarfs<br>• Unterstützt die Heizung im Winter<br>• BAFA Förderung bis 35%<br><br><strong>Photovoltaik:</strong><br>• Strom für Wärmepumpe und Haushalt<br>• Einspeisevergütung oder Eigenverbrauch<br>• KfW Förderung für Speicher<br><br><strong>Förderung:</strong> KfW & BAFA bis zu 35%', 
            'price' => '8.000-20.000 €'
        ],
    ],
    
    'energetische_explanation' => [
        'title' => 'Was versteht man unter einer energetischen Sanierung?',
        'text' => 'Unter einer energetischen Sanierung versteht man alle baulichen Maßnahmen, die den Energieverbrauch eines Gebäudes nachhaltig reduzieren. Ziel ist es, Heizkosten zu senken, den Wohnkomfort zu erhöhen und die Umwelt zu schonen.',
        'description' => 'Die wichtigsten Maßnahmen einer energetischen Sanierung sind:',
        'types_list' => ['Fassadendämmung', 'Dachdämmung', 'Fenstertausch', 'Heizungsoptimierung', 'Wärmepumpe', 'Lüftungsanlage', 'Solarthermie'],
        'expert_text' => 'Unsere Energieberater analysieren den Zustand Ihrer Immobilie und erstellen einen individuellen Sanierungsfahrplan (iSFP), der Ihnen Schritt für Schritt zeigt, welche Maßnahmen sinnvoll sind – inklusive 5% Extra-Förderung.'
    ],
    
    'foerderung_vergleich' => [
        ['art' => 'KfW-Förderung', 'beschreibung' => 'Förderung für komplettes Effizienzhaus', 'beispiele' => ['Effizienzhaus 40', 'Effizienzhaus 55', 'Effizienzhaus Denkmal']],
        ['art' => 'BAFA-Förderung', 'beschreibung' => 'Förderung für Einzelmaßnahmen', 'beispiele' => ['Fassadendämmung', 'Fenstertausch', 'Wärmepumpe', 'Lüftungsanlage']],
        ['art' => 'iSFP-Bonus', 'beschreibung' => 'Zusätzliche Förderung mit Sanierungsfahrplan', 'beispiele' => ['5% Extra auf alle Maßnahmen', 'Individueller Maßnahmenplan']],
    ],

    'comparison_title' => 'Renovierung vs. Sanierung vs. Modernisierung (energetisch)',
    'comparison' => [
        ['renovierung' => 'Neue Farbe, neue Tapete', 'sanierung' => 'Schimmel beseitigen, Feuchtigkeit', 'modernisierung' => 'Wärmedämmung, neue Fenster'],
        ['renovierung' => 'Keine Energieeinsparung', 'sanierung' => 'Behebung von energetischen Mängeln', 'modernisierung' => 'Bis zu 70% Energieeinsparung'],
        ['renovierung' => 'Keine Förderung', 'sanierung' => 'Teilweise förderfähig (BAFA)', 'modernisierung' => 'Bis zu 55% Förderung (KfW/BAFA)'],
        ['renovierung' => 'Oberflächen verschönern', 'sanierung' => 'Bausubstanz reparieren', 'modernisierung' => 'Gebäudewert steigern + Klimaschutz'],
        ['renovierung' => 'Geringe Investition', 'sanierung' => 'Mittlere Investition', 'modernisierung' => 'Höhere Investition, aber hohe Einsparung'],
    ],

    'process_steps' => [
        ['title' => 'Energieberatung', 'description' => 'Analyse Ihres aktuellen Energieverbrauchs und Potenziale.'],
        ['title' => 'Fördercheck', 'description' => 'Prüfung aller KfW- und BAFA-Fördermöglichkeiten.'],
        ['title' => 'Maßnahmenplan', 'description' => 'Individueller Sanierungsfahrplan für maximale Effizienz.'],
        ['title' => 'Umsetzung', 'description' => 'Professionelle Durchführung aller Maßnahmen.'],
        ['title' => 'Förderabwicklung', 'description' => 'Wir kümmern uns um die komplette Förderabwicklung.'],
        ['title' => 'Energieausweis', 'description' => 'Ausstellung des neuen Energieausweises nach Sanierung.'],
    ],
    
    'pricing_title' => 'Was kostet eine energetische Sanierung in München?',
    'pricing_description' => 'Die Kosten hängen stark vom Zustand Ihres Hauses, der gewählten Dämmstärke, der Fensteranzahl und dem Heizungssystem ab. Deshalb erhalten Sie bei BAUBORA immer ein individuelles Angebot nach einer professionellen Vor-Ort-Besichtigung.',
    
    'pricing' => [
        ['service' => 'Fassadendämmung (WDVS)', 'price' => '120 - 180 €/m²', 'details' => 'Inkl. Putz und Farbe, Dämmstärke 12-20 cm'],
        ['service' => 'Dachdämmung', 'price' => '80 - 150 €/m²', 'details' => 'Zwischen- oder Aufsparrendämmung inkl. Dampfbremse'],
        ['service' => 'Fenstertausch (3-fach)', 'price' => '500 - 800 €', 'details' => 'Pro Fenster inkl. Einbau und Entsorgung'],
        ['service' => 'Wärmepumpe (Luft-Wasser)', 'price' => '18.000 - 35.000 €', 'details' => 'Inkl. Installation und Inbetriebnahme'],
        ['service' => 'Lüftungsanlage', 'price' => '2.500 - 8.000 €', 'details' => 'Dezentral oder zentral mit Wärmerückgewinnung'],
        ['service' => 'Kellerdeckendämmung', 'price' => '40 - 80 €/m²', 'details' => 'Dämmung gegen unbeheizten Keller'],
    ],
    
    'content_sections' => [
        ['title' => 'Lohnt sich eine energetische Sanierung wirklich in München?', 'text' => 'Ja, eine energetische Sanierung lohnt sich fast immer. Die Amortisationszeit beträgt je nach Maßnahme zwischen 5 und 15 Jahren. Bei einer Fassadendämmung sparen Sie jährlich 20-30% Heizkosten, bei einem Fenstertausch 15-20% und bei einer neuen Wärmepumpe bis zu 50% im Vergleich zu einer alten Ölheizung. Hinzu kommen attraktive Förderungen, die die Investitionskosten deutlich reduzieren.'],
        ['title' => 'Welche Förderungen gibt es für die energetische Sanierung in München?', 'text' => 'Die KfW fördert Energieeffizienzhäuser mit Zuschüssen von 15-25%. Die BAFA fördert Einzelmaßnahmen wie Dämmung, Fenstertausch und Heizungsoptimierung mit 20-35%. Mit einem individuellen Sanierungsfahrplan (iSFP) erhalten Sie zusätzlich 5% Bonus. Besonders attraktiv: Die Kombination mehrerer Maßnahmen wird besonders gut gefördert und kann zu Zuschüssen von über 55% führen. Baubora berät Sie kostenlos.'],
        ['title' => 'Wann ist eine Dämmung besonders sinnvoll?', 'text' => 'Eine Dämmung ist besonders sinnvoll, wenn Ihr Haus vor 1995 gebaut wurde und noch keine oder eine unzureichende Dämmung besitzt. Typische Anzeichen: kalte Außenwände im Winter, Zugluft an Fenstern und Türen, hohe Heizkosten, Schimmelbildung an Außenwänden. Eine professionelle Wärmebildkamera-Untersuchung zeigt genau, wo Ihr Haus Energie verliert.'],
        ['title' => 'Kombination von Maßnahmen für maximale Effizienz', 'text' => 'Die beste Wirkung erzielen Sie durch eine Kombination mehrerer Maßnahmen. Beispiel: Neue 3-fach-verglaste Fenster + Fassadendämmung + moderne Wärmepumpe. So reduzieren Sie Ihren Energieverbrauch um bis zu 70% und erreichen den Standard eines KfW-Effizienzhauses 55 oder besser. Die kombinierte Förderung macht diese Rundum-Sanierung besonders attraktiv.'],
        ['title' => 'BAUBORA – Ihr Partner für energetische Sanierung in München', 'text' => 'Ob einzelne Dämmmaßnahmen, Fenstertausch oder die komplette Modernisierung Ihres Heizungssystems – BAUBORA begleitet Sie von der ersten Energieberatung bis zur erfolgreichen Förderabwicklung. Wir analysieren den Ist-Zustand Ihrer Immobilie, erstellen einen individuellen Sanierungsfahrplan und setzen alle Maßnahmen professionell aus einer Hand um. Profitieren Sie von unserer langjährigen Erfahrung in München und Umgebung.']
    ],

    'gallery_title' => 'Energetische Sanierung München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/Energetische.png', 'alt' => 'Energetische Sanierung Fassade vorher nachher München', 'caption' => 'Energetische Sanierung in München – Fassadendämmung mit WDVS'],
        ['url' => 'assets/referenzen/Energetische1.png', 'alt' => 'Wärmepumpe Installation Einfamilienhaus München', 'caption' => 'Wärmepumpen-Installation in München – Moderne Heiztechnik'],
        ['url' => 'assets/referenzen/Energetische3.png', 'alt' => 'Fenstertausch 3-fach Verglasung Altbau München', 'caption' => 'Fenstertausch in München – 3-fach Wärmeschutzverglasung'],
    ],
    
    'faqs' => [
        ['question' => 'Wie hoch ist die Förderung für energetische Sanierung in München?', 'answer' => 'KfW fördert Energieeffizienzhäuser mit 15-25% Zuschuss, BAFA Einzelmaßnahmen mit 20-35%. Mit iSFP-Bonus (individueller Sanierungsfahrplan) erhalten Sie zusätzlich 5%. Bei Kombination mehrerer Maßnahmen sind Zuschüsse über 55% möglich. Baubora berät Sie kostenlos zu Ihren individuellen Fördermöglichkeiten.'],
        ['question' => 'Lohnt sich eine energetische Sanierung finanziell?', 'answer' => 'Ja! Sie sparen langfristig Heizkosten (30-70%), steigern den Immobilienwert um bis zu 20% und profitieren von hohen Förderungen. Bei einer Fassadendämmung amortisiert sich die Investition oft schon nach 8-12 Jahren durch die eingesparten Energiekosten.'],
        ['question' => 'Was ist ein individueller Sanierungsfahrplan (iSFP)?', 'answer' => 'Ein iSFP zeigt Ihnen Schritt für Schritt, welche Maßnahmen in welcher Reihenfolge sinnvoll sind. Der iSFP wird von einem zertifizierten Energieberater erstellt und bringt Ihnen 5% extra Förderung auf alle umgesetzten Maßnahmen. Ein iSFP ist besonders für geplante Komplettsanierungen empfehlenswert.'],
        ['question' => 'Kann ich die Maßnahmen kombinieren?', 'answer' => 'Ja, kombinierte Maßnahmen (Dämmung + Fenster + Heizung) werden besonders gut gefördert. Mit einem Sanierungsfahrplan (iSFP) erreichen Sie oft KfW-Effizienzhaus-Standards mit Zuschüssen von 25-55%. Baubora berät Sie optimal.'],
        ['question' => 'Wie lange dauert eine energetische Sanierung in München?', 'answer' => 'Eine einzelne Maßnahme wie Fenstertausch dauert 1-3 Tage, eine Fassadendämmung 2-4 Wochen, eine Komplettsanierung mit Wärmepumpe 4-8 Wochen. Die genaue Dauer hängt vom Umfang und der Witterung ab.'],
        ['question' => 'Muss ich während der Sanierung ausziehen?', 'answer' => 'Bei Fassadendämmung und Fenstertausch können Sie in der Regel im Haus wohnen bleiben. Bei Dachdämmung oder kompletter Heizungssanierung kann es zu kurzen Beeinträchtigungen kommen – ein Auszug ist meist nicht nötig.'],
        ['question' => 'Was kostet ein Energieberater?', 'answer' => 'Die Kosten für einen Energieberater liegen zwischen 500-1.500€, abhängig vom Umfang. Diese Kosten werden oft durch die höhere Förderung (iSFP-Bonus 5%) mehr als ausgeglichen. Viele Energieberatungen werden zusätzlich gefördert.'],
        ['question' => 'Welche Dämmung ist die beste für mein Haus in München?', 'answer' => 'Die beste Dämmung hängt von Ihrem Haus ab: WDVS mit EPS ist kostengünstig und effizient, Mineralwolle ist brandschutztechnisch optimal, Holzfaserdämmung ist ökologisch. Baubora berät Sie individuell.'],
    ],
    
    'faqs_title' => 'Häufige Fragen zur energetischen Sanierung in München',

    'service_areas_title' => 'Unsere Servicegebiete für energetische Sanierung',
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg', 'Germering', 'Gröbenzell', 'Olching'
    ],
    
    'cta_title' => 'Jetzt energetische Sanierung in München planen – mit bis zu 55% Förderung',
    'cta_text' => 'Lassen Sie Ihr Haus professionell auf Energieeffizienz prüfen. BAUBORA zeigt Ihnen, welche Maßnahmen wirklich sinnvoll sind – und welche Förderungen Sie maximal nutzen können. Kostenlose Erstberatung in München.',
    'cta_button' => 'Kostenlose Energieberatung anfragen',
    
    'calculator_link' => '/energetische-sanierung-kostenrechner.php',
    'calculator_text' => 'Energieberatung anfragen',
];

$custom_css = '
<style>
/* ============================================
   ENERGETISCHE SANIERUNG PAGE - CUSTOM CSS
   ============================================ */

.energetische-page .benefits-grid:first-of-type {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    width: 100%;
}

.energetische-page .sub-services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    width: 100%;
}

.energetische-page .sub-services-grid .service-card {
    background: white;
    border-radius: 24px;
    padding: 32px;
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.energetische-page .sub-services-grid .service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 40px rgba(15,23,42,0.12);
}

.energetische-page .sub-services-grid .service-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.energetische-page .sub-services-grid .service-icon i {
    font-size: 36px;
    color: #15803d;
}

.energetische-page .sub-services-grid h3 {
    font-size: 22px;
    font-weight: 800;
    color: #166534;
    margin-bottom: 20px;
    text-align: center;
}

.energetische-page .sub-services-grid p {
    font-size: 14px;
    line-height: 1.7;
    color: #4b5563;
    margin-bottom: 16px;
    flex: 1;
}

.energetische-page .sub-services-grid .price-tag {
    display: inline-block;
    background: #dcfce7;
    color: #15803d;
    padding: 8px 20px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 15px;
    margin-top: 16px;
    text-align: center;
    align-self: center;
}

.energetische-page .explanation-box {
    max-width: 1200px;
    margin: 60px auto 0;
    background: #fff;
    border-radius: 32px;
    padding: 40px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.energetische-page .explanation-box h3 {
    color: #15803d;
    font-size: 28px;
    font-weight: 900;
    margin-bottom: 20px;
    text-align: center;
}

.energetische-page .explanation-box .types-list {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin: 20px 0;
}

.energetische-page .explanation-box .type-badge {
    background: #dcfce7;
    padding: 8px 20px;
    border-radius: 999px;
    font-weight: 600;
    color: #15803d;
}

/* ===== TABELAT ===== */
.energetische-page .pricing-table,
.energetische-page .comparison-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    display: table;
}

.energetische-page .pricing-table th,
.energetische-page .pricing-table td,
.energetische-page .comparison-table th,
.energetische-page .comparison-table td {
    padding: 18px 24px;
    text-align: left;
    border-bottom: 1px solid #e5e7eb;
}

.energetische-page .pricing-table th,
.energetische-page .comparison-table th {
    background: #15803d;
    color: white;
    font-weight: 700;
}

.energetische-page .pricing-table tr:last-child td,
.energetische-page .comparison-table tr:last-child td {
    border-bottom: none;
}

.energetische-page .pricing-table .price {
    font-weight: 800;
    color: #15803d;
    white-space: nowrap;
}

.energetische-page .process-steps {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    width: 100%;
}

.energetische-page .process-steps .step-card {
    background: white;
    border-radius: 20px;
    padding: 28px;
    text-align: center;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}

.energetische-page .process-steps .step-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 30px rgba(0,0,0,0.08);
}

.energetische-page .detailed-services {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin: 30px 0;
}

.energetische-page .detailed-service-item {
    background: #f0fdf4;
    padding: 24px 20px;
    border-radius: 20px;
    text-align: center;
    transition: all 0.3s;
    border: 1px solid #dcfce7;
}

.energetische-page .detailed-service-item:hover {
    background: #15803d;
    transform: translateY(-5px);
}

.energetische-page .detailed-service-item:hover i,
.energetische-page .detailed-service-item:hover span {
    color: white !important;
}

.energetische-page .detailed-service-item i {
    font-size: 40px;
    color: #15803d;
    margin-bottom: 12px;
    display: block;
}

.energetische-page .detailed-service-item span {
    font-weight: 600;
    color: #1e293b;
}

.energetische-page .gallery-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    width: 100%;
    max-width: 900px;
    margin: 40px auto 0;
    justify-content: center;
}

.energetische-page .gallery-grid .gallery-item {
    border-radius: 20px;
    overflow: hidden;
    aspect-ratio: 16 / 10;
    cursor: pointer;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.energetische-page .gallery-grid .gallery-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 30px rgba(0,0,0,0.15);
}

.energetische-page .gallery-grid .gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.energetische-page .gallery-grid .gallery-item:hover img {
    transform: scale(1.05);
}

.energetische-page .faq-item {
    background: white;
    border-radius: 16px;
    margin-bottom: 16px;
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.energetische-page .faq-question {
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

.energetische-page .faq-question:hover {
    background: #f1f5f9;
}

.energetische-page .faq-question i {
    color: #15803d;
    transition: transform 0.3s;
}

.energetische-page .faq-question.active i {
    transform: rotate(180deg);
}

.energetische-page .faq-answer {
    padding: 0 24px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
    color: #4b5563;
    line-height: 1.6;
}

.energetische-page .faq-answer.active {
    padding: 0 24px 20px 24px;
    max-height: 500px;
}

.energetische-page .service-areas {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin-top: 20px;
}

.energetische-page .service-area-badge {
    background: #dcfce7;
    padding: 8px 20px;
    border-radius: 999px;
    font-weight: 500;
    color: #15803d;
    font-size: 14px;
    transition: all 0.2s;
}

.energetische-page .service-area-badge:hover {
    background: #15803d;
    color: white;
    transform: translateY(-2px);
}

.energetische-page .content-sections {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin: 50px 0;
}

.energetische-page .content-section {
    background: #fff;
    border-radius: 24px;
    padding: 32px;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    height: 100%;
}

.energetische-page .content-section:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 30px rgba(0,0,0,0.08);
}

.energetische-page .content-section h3 {
    color: #15803d;
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 20px;
}

.energetische-page .content-section p {
    color: #4b5563;
    line-height: 1.7;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 992px) {
    .energetische-page .benefits-grid:first-of-type,
    .energetische-page .sub-services-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .energetische-page .process-steps {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .energetische-page .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        max-width: 100%;
    }
    
    .energetische-page .detailed-services {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .energetische-page .content-sections {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .energetische-page .benefits-grid:first-of-type,
    .energetische-page .sub-services-grid,
    .energetische-page .process-steps,
    .energetische-page .gallery-grid,
    .energetische-page .detailed-services,
    .energetische-page .content-sections {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .energetische-page .sub-services-grid .service-card {
        padding: 24px;
    }
    
    .energetische-page .pricing-table,
    .energetische-page .comparison-table {
        display: block !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        white-space: nowrap !important;
        -webkit-overflow-scrolling: touch;
        width: 100%;
        border-radius: 16px;
    }
    
    .energetische-page .pricing-table th,
    .energetische-page .pricing-table td,
    .energetische-page .comparison-table th,
    .energetische-page .comparison-table td {
        padding: 12px 16px;
        white-space: nowrap !important;
        display: table-cell;
    }
    
    .energetische-page .faq-question {
        padding: 16px;
        font-size: 16px;
    }
    
    .energetische-page .faq-answer.active {
        max-height: 500px;
    }
    
    .energetische-page .explanation-box {
        padding: 24px;
    }
    
    .energetische-page .explanation-box h3 {
        font-size: 24px;
    }
}

@media (min-width: 641px) {
    .energetische-page .pricing-table,
    .energetische-page .comparison-table {
        display: table !important;
        overflow-x: visible !important;
        white-space: normal !important;
        width: 100%;
    }
    
    .energetische-page .pricing-table th,
    .energetische-page .pricing-table td,
    .energetische-page .comparison-table th,
    .energetische-page .comparison-table td {
        white-space: normal !important;
        padding: 18px 24px;
    }
}

.energetic-lightbox {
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

.energetic-lightbox img {
    max-width: 90%;
    max-height: 90%;
    border-radius: 12px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    animation: fadeIn 0.3s ease;
}

.energetic-lightbox-close {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 40px;
    color: white;
    cursor: pointer;
    transition: transform 0.2s;
}

.energetic-lightbox-close:hover {
    transform: scale(1.1);
}

@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
</style>
';

$lightbox_js = '
<script>
(function() {
    var galleryItems = document.querySelectorAll(".energetische-page .gallery-item");
    
    function openLightbox(imgSrc, altText) {
        var lightbox = document.createElement("div");
        lightbox.className = "energetic-lightbox";
        
        var closeBtn = document.createElement("div");
        closeBtn.className = "energetic-lightbox-close";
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
    var faqQuestions = document.querySelectorAll(".energetische-page .faq-question");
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
$html = str_replace('<body>', '<body class="energetische-page">', $html);
$html = str_replace('class="benefits-grid sub-services"', 'class="sub-services-grid"', $html);
$html = str_replace('style="margin-top: 15px; color: #f59e0b; font-weight: 800;"', 'class="price-tag"', $html);
$html = str_replace('leistungen/energetische-sanierung-muenchen.php', 'energetische-sanierung-muenchen.php', $html);
$html = str_replace('href="leistungen/', 'href="/', $html);
$html = str_replace("href='leistungen/", "href='/", $html);
$html = str_replace('action="leistungen/', 'action="/', $html);

echo $html;
?>