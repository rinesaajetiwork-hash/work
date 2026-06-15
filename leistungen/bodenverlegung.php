<?php
// bodenverlegung.php
// Bodenverlegung München - Parkett, Laminat, Vinyl

$serviceData = [
    'slug' => 'bodenverlegung',
    'short_name' => 'Bodenverlegung',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Bodenverlegung in München - Parkett, Laminat, Vinyl | Baubora',
    'description' => '✅ Professionelle Bodenverlegung in München ✅ Parkett ✅ Laminat ✅ Vinyl ✅ Teppich ✅ Ihr Experte für hochwertige Bodenbeläge zum Festpreis.',
    'keywords' => 'Bodenverlegung München, Parkett verlegen München, Laminat verlegen München, Vinylboden München, Teppichboden München, Baubora München',

    'og_image' => 'assets/og/bodenverlegung1.png',
    'hero_image' => '/public/assets/referenzen/bodenverlegung1.png',

    'badge_icon' => 'fa-solid fa-square',
    'badge_text' => 'Bodenverlegung | Seit 2010 Ihr Partner',
    'hero_title' => 'Bodenverlegung – Perfekte Böden für Ihr Zuhause',
    'hero_description' => 'Ob edles Parkett, pflegeleichtes Laminat oder moderner Vinylboden – wir verlegen Ihren neuen Bodenbelag professionell, sauber und termingerecht. Über 700 zufriedene Kunden in München vertrauen uns.',

    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung in München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '700+', 'label' => 'Zufriedene Kunden'],
        ['icon' => 'fa-solid fa-square', 'value' => '40.000+ m²', 'label' => 'Verlegte Böden'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihr Boden – Drei Wege',
        'title' => '<span>Bodenverlegung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihren Boden. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist – abhängig vom Zustand des Untergrunds und Ihren Wünschen.',
        'cards' => [
            [
                'title' => 'Bodenverlegung Sanierung',
                'url' => '/public/leistungen/bodenverlegung/bodenverlegung-sanierung.php',
                'icon' => 'fa-solid fa-square',
                'description' => 'Professionelle Bodenverlegung – Untergrundvorbereitung, Trittschalldämmung, präzise Verlegung, Fußleistenmontage. Für einen langlebigen, perfekten Boden.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Bodenverlegung Renovierung',
                'url' => '/public/leistungen/bodenverlegung/bodenverlegung-renovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Auffrischung – neuer Bodenbelag auf bestehendem Untergrund, moderne Designs, frische Farbakzente.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Bodenverlegung Modernisierung',
                'url' => '/public/leistungen/bodenverlegung/bodenverlegung-modernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Moderne Lösungen – Designböden, Fußbodenheizung, smarte Untergründe, hochwertige Materialien für mehr Komfort.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile bei der Bodenverlegung in München',
    'benefits_description' => 'Ein neuer Boden verwandelt Ihren Raum komplett – wir machen es richtig.',

    'benefits' => [
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Saubere Verlegung', 'description' => 'Wir arbeiten sauber und schützen Ihre Räume professionell ab.'],
        ['icon' => 'fa-solid fa-couch', 'title' => 'Möbelservice', 'description' => 'Wir räumen Möbel und bauen sie wieder auf – Sie müssen nichts tun.'],
        ['icon' => 'fa-solid fa-trash', 'title' => 'Alten Boden entfernen', 'description' => 'Wir entsorgen Ihren alten Bodenbelag fachgerecht – kompletter Service.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Festpreisgarantie', 'description' => 'Transparente Kosten ohne böse Überraschungen – was wir versprechen, halten wir.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Wertsteigerung', 'description' => 'Ein neuer Boden steigert den Wert Ihrer Immobilie in München.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Bodenverlegearbeiten – für Ihre Sicherheit bei Baubora.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-tree', 'name' => 'Parkettverlegung'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Laminat verlegen'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Vinylboden'],
        ['icon' => 'fa-solid fa-rug', 'name' => 'Teppichboden'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Feuchtraum-Vinyl'],
        ['icon' => 'fa-solid fa-hard-hat', 'name' => 'Untergrundvorbereitung'],
        ['icon' => 'fa-solid fa-chalkboard-user', 'name' => 'Trittschalldämmung'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'name' => 'Versiegelung & Pflege'],
    ],

    'sub_services_title' => 'Unsere Bodenverlege-Leistungen in München im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-tree',
            'title' => 'Parkettverlegung',
            'description' => '<strong>Parkettverlegung in München – Natürliche Eleganz für Ihr Zuhause</strong><br><br>Parkett ist der Klassiker unter den Bodenbelägen – natürlich, warm und wertsteigernd. Wir verlegen Parkett fachgerecht und präzise.<br><br><strong>Parkettarten:</strong><br>• Fertigparkett (vorgeölt oder versiegelt)<br>• Landhausdiele (robust, rustikale Optik)<br>• Fischgrätparkett (klassisch-elegant)<br>• Stabparkett (für aufwändige Muster)<br>• Industrieparkett (modern, große Stäbe)<br><br><strong>Vorteile:</strong><br>✓ Natürlicher, warmer Bodenbelag<br>✓ Wertsteigerung der Immobilie in München<br>✓ Nachhaltig und langlebig (20-30 Jahre)',
            'price' => '60 – 150 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-border-all',
            'title' => 'Laminat verlegen',
            'description' => '<strong>Laminat verlegen in München – Günstig, robust und pflegeleicht</strong><br><br>Laminat ist der ideale Bodenbelag für alle, die eine robuste und günstige Lösung suchen. Wir verlegen Laminat schnell und sauber.<br><br><strong>Laminatarten:</strong><br>• Klick-Laminat (einfaches Verlegesystem)<br>• Wohnraum-Laminat (für normale Beanspruchung)<br>• Objekt-Laminat (für starke Beanspruchung)<br>• Design-Laminat (Stein- oder Holzoptik)<br>• Feuchtraum-Laminat (für Bäder und Küchen)<br><br><strong>Vorteile:</strong><br>✓ Preiswert und pflegeleicht<br>✓ Große Auswahl an Dekoren<br>✓ Kratzfest und stoßfest',
            'price' => '30 – 80 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-grip',
            'title' => 'Vinylboden',
            'description' => '<strong>Vinylboden verlegen in München – Modern, wasserfest und komfortabel</strong><br><br>Vinylböden sind die moderne Alternative zu Laminat – besonders für Feuchträume ideal. Wir verlegen Vinyl professionell.<br><br><strong>Vinylarten:</strong><br>• Klick-Vinyl (einfaches Verlegesystem)<br>• Klebe-Vinyl (besonders dünn und formstabil)<br>• Design-Vinyl (in Holz- oder Steinoptik)<br>• Feuchtraum-Vinyl (100% wasserdicht)<br><br><strong>Vorteile:</strong><br>✓ 100% wasserfest (ideal für Bad und Küche)<br>✓ Trittschalldämmend<br>✓ Warmes Barfußgefühl',
            'price' => '40 – 100 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-rug',
            'title' => 'Teppichboden',
            'description' => '<strong>Teppichboden verlegen in München – Weich, warm und gemütlich</strong><br><br>Teppichboden sorgt für eine warme, gemütliche Atmosphäre und ist angenehm barfuß. Wir verlegen Teppichboden fachgerecht.<br><br><strong>Teppicharten:</strong><br>• Schlingenware (robust, ideal für Flure)<br>• Velours (weich, ideal für Wohn- und Schlafzimmer)<br>• Hoch-/Tiefflor (moderne Optik)<br>• Naturfaserteppiche (Jute, Sisal, Kokos)<br><br><strong>Vorteile:</strong><br>✓ Warm und weich – ideal für Schlaf- und Wohnzimmer<br>✓ Gute Trittschalldämmung<br>✓ Große Auswahl an Farben und Designs',
            'price' => '20 – 40 €/m²'
        ],
    ],

    'intro_title' => 'Bodenverlegung in München – Der Boden ist die Basis Ihres Zuhauses',
    'intro_text' => 'Der Bodenbelag prägt maßgeblich die Atmosphäre eines Raumes. Ob edles Parkett, moderner Vinylboden oder klassisches Laminat – die Wahl des richtigen Bodenbelags und vor allem die fachgerechte Verlegung entscheiden über Langlebigkeit, Optik und Wohnkomfort. Unsere Bodenleger in München sorgen für einen planebenen, sauber verlegten Boden, der Freude macht. Über 700 zufriedene Kunden vertrauen auf Baubora.',

    'content_sections' => [
        [
            'title' => 'Der richtige Bodenbelag für jeden Raum in München',
            'text' => 'Nicht jeder Bodenbelag ist für jeden Raum geeignet. Baubora berät Sie professionell:',
            'items' => [
                'Wohnzimmer – Parkett oder hochwertiges Laminat (warme, gemütliche Atmosphäre)',
                'Schlafzimmer – Parkett, Vinyl oder Teppich (angenehmes Barfußgefühl, Wärme)',
                'Küche – Vinyl (wasserdicht, pflegeleicht) oder Fliesen',
                'Badezimmer – Vinyl (100% wasserdicht) oder Fliesen',
                'Flur & Diele – Laminat oder Vinyl (robust, pflegeleicht)',
                'Kinderzimmer – Vinyl oder Kork (weich, warm, nachgiebig)'
            ]
        ],
        [
            'title' => 'Unser Ablauf bei der Bodenverlegung in München',
            'text' => 'Wir arbeiten systematisch, um ein perfektes Ergebnis zu erzielen:',
            'items' => [
                'Beratung zur Auswahl des passenden Bodenbelags – kostenlos',
                'Untergrundprüfung (Ebenheit, Feuchtigkeit, Festigkeit)',
                'Ggf. Ausgleichsmasse oder Grundierung des Untergrunds',
                'Verlegung der Trittschalldämmung für besseren Schallschutz',
                'Fachgerechte Verlegung des Bodenbelags – präzise und sauber',
                'Montage von Fußleisten und Übergangsprofilen – perfekter Abschluss',
                'Alten Boden entsorgen (auf Wunsch) – kompletter Service'
            ]
        ],
        [
            'title' => 'Warum professionelle Bodenverlegung sich lohnt',
            'text' => 'Professionelle Bodenverlegung ist eine Investition in Ihr Zuhause. Ein falsch verlegter Boden kann zu Knarzen, welligen Stellen oder sogar Schäden führen. Baubora verwendet hochwertige Materialien, arbeitet sauber und termingerecht – und gibt Ihnen 5 Jahre Garantie. Sparen Sie nicht an der Qualität – Ihr Boden wird es Ihnen danken.'
        ],
    ],

    'comparison_title' => 'Vergleich der Bodenbeläge für Ihr Zuhause in München',
    'comparison' => [
        ['renovierung' => 'Parkett', 'sanierung' => 'Natürlich, warm, wertsteigernd', 'modernisierung' => 'Pflegeintensiver, teurer'],
        ['renovierung' => 'Laminat', 'sanierung' => 'Robust, günstig, pflegeleicht', 'modernisierung' => 'Künstliche Optik, nicht wasserfest'],
        ['renovierung' => 'Vinyl', 'sanierung' => 'Wasserfest, komfortabel, modern', 'modernisierung' => 'Design, aber nicht so natürlich wie Holz'],
    ],

    'process_steps' => [
        ['title' => 'Beratung & Materialauswahl', 'description' => 'Wir beraten Sie bei Bodenbelag, Farbe, Stärke und Qualität – kostenlos.'],
        ['title' => 'Kostenloses Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot ohne versteckte Kosten.'],
        ['title' => 'Untergrundvorbereitung', 'description' => 'Ausgleich, Grundierung, Trittschalldämmung – für perfekte Basis.'],
        ['title' => 'Bodenverlegung', 'description' => 'Fachgerechte Verlegung nach Herstellervorgaben – präzise und sauber.'],
        ['title' => 'Fußleisten & Profile', 'description' => 'Montage von Sockelleisten und Übergangsprofilen – perfekter Abschluss.'],
        ['title' => 'Reinigung & Übergabe', 'description' => 'Abschließende Reinigung und gemeinsame Abnahme – erst wenn Sie zufrieden sind.'],
    ],

    'pricing_title' => 'Was kostet Bodenverlegung in München?',
    'pricing_description' => 'Die Kosten hängen vom Bodenbelag, der Fläche und dem Untergrund ab.',

    'pricing' => [
        ['service' => 'Laminat verlegen', 'price' => '25 – 50 €/m²', 'details' => 'Ohne Material, inkl. Trittschalldämmung'],
        ['service' => 'Vinylboden (Klick)', 'price' => '30 – 60 €/m²', 'details' => 'Ohne Material, inkl. Trittschalldämmung'],
        ['service' => 'Vinylboden (Kleben)', 'price' => '35 – 70 €/m²', 'details' => 'Aufwändiger, spezieller Kleber erforderlich'],
        ['service' => 'Parkett verlegen', 'price' => '40 – 90 €/m²', 'details' => 'Je nach Parkettart und Verlegemuster'],
        ['service' => 'Teppichboden verlegen', 'price' => '20 – 40 €/m²', 'details' => 'Inkl. Zuschnitt und Verklebung'],
        ['service' => 'Alten Boden entfernen', 'price' => '10 – 20 €/m²', 'details' => 'Inkl. fachgerechter Entsorgung'],
    ],

    'pricing_note' => 'Die genannten Preise sind Richtwerte. Material- und Sockelleistenpreise kommen ggf. hinzu. Nach einer Besichtigung erhalten Sie ein detailliertes Festpreisangebot.',

    'faqs' => [
        ['question' => 'Wie lange dauert die Bodenverlegung in München für einen Raum?', 'answer' => 'Ein durchschnittliches Wohnzimmer (ca. 25 m²) benötigt bei Laminat oder Vinyl 1 Tag, bei Parkett 1-2 Tage. Hinzu kommen ggf. die Untergrundvorbereitung und das Entfernen des alten Bodenbelags.'],
        ['question' => 'Was ist besser – Laminat oder Vinyl?', 'answer' => 'Das hängt von den Anforderungen ab: Laminat ist günstiger und kratzfester, aber nicht wasserfest. Vinyl ist wasserfest, komfortabler (wärmer, leiser) und ideal für Feuchträume, aber etwas teurer. Baubora berät Sie neutral.'],
        ['question' => 'Welcher Bodenbelag ist am pflegeleichtesten in München?', 'answer' => 'Laminat und Vinyl sind am pflegeleichtesten – regelmäßiges Staubsaugen und Wischen mit feuchtem Mopp genügt. Parkett ist pflegeintensiver (regelmäßiges Ölen oder Versiegeln nötig).'],
        ['question' => 'Wie verlegt man Parkett am besten – schwimmend oder vollflächig verklebt?', 'answer' => 'Schwimmende Verlegung ist einfacher und bei Fußbodenheizung vorteilhaft. Vollflächige Verklebung sorgt für besseren Trittschall und ein stabileres Gefühl, ist aber aufwändiger. Baubora empfiehlt Ihnen die beste Methode für Ihr Projekt.'],
        ['question' => 'Kann man Vinyl auf alten Fliesen verlegen?', 'answer' => 'Ja, das ist oft möglich. Der Untergrund muss sauber, fest und eben sein. Ggf. muss eine Ausgleichsmasse aufgetragen werden. Baubora prüft den Untergrund vorab.'],
        ['question' => 'Wie reinige ich Laminat richtig?', 'answer' => 'Staubsaugen oder fegen Sie regelmäßig. Wischen Sie mit einem gut ausgewrungenen Mopp und einem speziellen Laminatreiniger. Vermeiden Sie stehende Nässe – Laminat ist nicht wasserfest.'],
        ['question' => 'Verlegen Sie auch Böden in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat umfangreiche Erfahrung mit Bodenverlegung in Altbauten in ganz München (Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing). Besonders in Altbauten ist eine gründliche Untergrundvorbereitung wichtig.'],
    ],

    'faqs_title' => 'Häufige Fragen zur Bodenverlegung in München',

    'gallery_title' => 'Bodenverlegung München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/bodenverlegung1.png', 'alt' => 'Parkettverlegung München', 'caption' => 'Parkettverlegung in München – Edles Fischgrätmuster'],
        ['url' => 'assets/referenzen/bodenverlegung2.png', 'alt' => 'Laminat verlegt München', 'caption' => 'Laminat verlegt in München – Schnell und sauber'],
        ['url' => 'assets/referenzen/bodenverlegung3.png', 'alt' => 'Vinylboden im Bad München', 'caption' => 'Vinylboden im Bad in München – 100% wasserfest'],
    ],

    'service_areas_title' => 'Unsere Servicegebiete für Bodenverlegung in München',
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Neuen Boden in München verlegen lassen?',
    'cta_text' => 'Vereinbaren Sie einen Termin für ein unverbindliches Beratungsgespräch. Baubora erstellt Ihnen ein transparentes Festpreisangebot. Über 700 zufriedene Kunden vertrauen uns bereits.',
    'cta_button' => 'Jetzt Angebot anfragen',
    
    'calculator_link' => '/bodenverlegung-kostenrechner.php',
    'calculator_text' => 'Bodenverlegung Kostenrechner',
];

include __DIR__ . '/service-template.php';
?>