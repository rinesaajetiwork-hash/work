<?php
// fliesenlegen.php
// Fliesenlegen München - Professionelle Fliesenverlegung

$serviceData = [
    'slug' => 'fliesenlegen',
    'short_name' => 'Fliesenlegen',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Fliesenlegen in München - Professionelle Fliesenverlegung | Baubora',
    'description' => '✅ Professionelles Fliesenlegen in München ✅ Bodenfliesen ✅ Wandfliesen ✅ Naturstein ✅ Mosaik ✅ Qualität zum Festpreis.',
    'keywords' => 'Fliesenlegen München, Fliesenverlegung München, Fliesenleger München, Natursteinverlegung München, Baubora München',

    'og_image' => 'assets/og/fliesenlegen1.png',
    'hero_image' => '/public/assets/referenzen/fliesenlegen1.png',

    'badge_icon' => 'fa-solid fa-th',
    'badge_text' => 'Fliesenlegen München | Seit 2010 Ihr Partner',
    'hero_title' => 'Fliesenlegen  – Perfekte Fliesenverlegung für jedes Projekt',
    'hero_description' => 'Ob Badezimmer, Küche, Flur oder Terrasse – wir verlegen Fliesen und Naturstein fachgerecht, präzise und mit Leidenschaft fürs Detail. Über 600 zufriedene Kunden in München vertrauen uns.',

    'stats' => [
        ['icon' => 'fa-regular fa-calendar-check', 'value' => '15+ Jahre', 'label' => 'Erfahrung in München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '600+', 'label' => 'Zufriedene Kunden'],
        ['icon' => 'fa-solid fa-grip', 'value' => '30.000+ m²', 'label' => 'Verlegte Fliesen'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'Festpreis', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihre Fliesenarbeiten – Drei Wege',
        'title' => '<span>Fliesenlegen München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihre Fliesenarbeiten. Wir beraten Sie kostenlos, welche Option für Sie die richtige ist – abhängig vom Zustand des Untergrunds und Ihren Wünschen.',
        'cards' => [
            [
                'title' => 'Fliesenlegen Sanierung',
                'url' => '/public/leistungen/fliesenlegen/fliesenlegen-sanierung.php',
                'icon' => 'fa-solid fa-th',
                'description' => 'Professionelles Fliesenlegen – Untergrundvorbereitung, Abdichtung, präzise Verlegung, Verfugung. Für eine langlebige, wasserdichte Oberfläche.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Fliesenlegen Renovierung',
                'url' => '/public/leistungen/fliesenlegen/fliesenlegen-renovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Auffrischung – neue Fliesen auf bestehenden Untergrund, moderne Muster, frische Farbakzente.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Fliesenlegen Modernisierung',
                'url' => '/public/leistungen/fliesenlegen/fliesenlegen-modernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Moderne Lösungen – Großformatfliesen, Designermosaike, Naturstein, Fußbodenheizung, smarte Abdichtungssysteme.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile beim Fliesenlegen in München',
    'benefits_description' => 'Präzision, Qualität und Erfahrung – dafür stehen unsere Fliesenleger in München.',

    'benefits' => [
        ['icon' => 'fa-solid fa-grip', 'title' => 'Präzise Verlegung', 'description' => 'Planebene Fliesen ohne Stolperkanten – perfekt ausgerichtet.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Gefälleoptimierung', 'description' => 'Perfektes Gefälle für Duschen, Balkone und Terrassen – kein stehendes Wasser.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Beratung', 'description' => 'Beratung bei Fliesenarten, Formaten, Farben und Verlegemustern – professionell.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Festpreisgarantie', 'description' => 'Transparente Kosten ohne böse Überraschungen – was wir versprechen, halten wir.'],
        ['icon' => 'fa-solid fa-water', 'title' => 'Abdichtung nach DIN', 'description' => 'DIN-konforme Abdichtung im Nassbereich – sicher und wasserdicht.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Fliesenarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-grip', 'name' => 'Bodenfliesen verlegen'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Wandfliesen verlegen'],
        ['icon' => 'fa-solid fa-shower', 'name' => 'Duschfliesen'],
        ['icon' => 'fa-solid fa-fire', 'name' => 'Kaminfliesen'],
        ['icon' => 'fa-solid fa-tree', 'name' => 'Natursteinverlegung'],
        ['icon' => 'fa-solid fa-gem', 'name' => 'Mosaikverlegung'],
        ['icon' => 'fa-solid fa-bath', 'name' => 'Badsanierung Fliesen'],
        ['icon' => 'fa-solid fa-umbrella', 'name' => 'Balkonfliesen'],
    ],

    'sub_services_title' => 'Unsere Fliesenleger-Leistungen in München im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-grip',
            'title' => 'Bodenfliesen verlegen',
            'description' => '<strong>Professionelle Bodenfliesen in München – Langlebig und pflegeleicht</strong><br><br>Bodenfliesen sind die perfekte Wahl für stark frequentierte Bereiche wie Flure, Küchen oder Bäder. Wir verlegen sie präzise und langlebig.<br><br><strong>Verlegearten:</strong><br>• Dünnbettverlegung (für ebene Untergründe)<br>• Verbundverlegung (für Fußbodenheizung)<br>• Verlegung im Außenbereich (frostsicher)<br>• Großformatfliesen (ab 60x60 cm)<br><br><strong>Vorteile:</strong><br>✓ Planebene, rutschfeste Oberfläche<br>✓ Perfekt auf Fußbodenheizung abgestimmt<br>✓ Langlebig und pflegeleicht',
            'price' => '60 – 120 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-border-all',
            'title' => 'Wandfliesen verlegen',
            'description' => '<strong>Wandfliesen in München – Für hygienische und schöne Räume</strong><br><br>Besonders in Bädern, Küchen und Waschküchen sind Wandfliesen unverzichtbar. Wir verlegen sie sauber und präzise.<br><br><strong>Besonderheiten:</strong><br>• Abdichtung im Nassbereich (nach DIN 18534)<br>• Dehnungsfugen an Bauteilanschlüssen<br>• Verschiedene Verlegemuster (gerade, versetzt, diagonal)<br>• Fliesenschnitt für Steckdosen und Wasseranschlüsse<br><br><strong>Vorteile:</strong><br>✓ Leicht zu reinigen und hygienisch<br>✓ Schutz der Wände vor Feuchtigkeit und Spritzern<br>✓ Große Designvielfalt',
            'price' => '50 – 100 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-tree',
            'title' => 'Natursteinverlegung',
            'description' => '<strong>Natursteinverlegung in München – Einzigartige Eleganz für Ihr Zuhause</strong><br><br>Naturstein wie Marmor, Granit, Schiefer oder Travertin verleiht Ihren Räumen eine exklusive Note. Wir verlegen Naturstein fachgerecht.<br><br><strong>Natursteinarten:</strong><br>• Marmor – edel, elegant, vielseitig<br>• Granit – extrem hart, kratzfest, pflegeleicht<br>• Schiefer – rustikal, natürlich, einzigartige Struktur<br>• Travertin – mediterraner Charme, warme Optik<br>• Sandstein – natürlich, warm, gut für Terrassen<br><br><strong>Vorteile:</strong><br>✓ Einmalige, natürliche Optik<br>✓ Werterhöhung Ihrer Immobilie in München<br>✓ Extrem langlebig',
            'price' => '80 – 200 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-gem',
            'title' => 'Mosaikverlegung',
            'description' => '<strong>Mosaikverlegung in München – Kreative Akzente für Ihr Zuhause</strong><br><br>Mosaikfliesen sind ideal für kreative Akzente in Duschbereichen, als Spritzschutz oder als dekoratives Element. Wir verlegen Mosaik präzise.<br><br><strong>Mosaikarten:</strong><br>• Glasmosaik – farbenfroh, glänzend, ideal für Bäder<br>• Natursteinmosaik – edel, natürlich, einzigartig<br>• Metallmosaik – modern, industrieller Look<br>• Keramikmosaik – vielseitig, preiswert<br><br><strong>Vorteile:</strong><br>✓ Kreative Gestaltungsmöglichkeiten<br>✓ Ideal für verwinkelte Bereiche<br>✓ Leicht zu reinigen',
            'price' => '80 – 150 €/m²'
        ],
    ],

    'intro_title' => 'Fliesenlegen in München – Präzision, die man sieht',
    'intro_text' => 'Fliesenlegen ist eine der anspruchsvollsten Disziplinen im Innenausbau. Eine perfekte Fliesenverlegung erfordert Erfahrung, Geduld und eine ruhige Hand. Nur ein fachgerecht vorbereiteter Untergrund, die richtige Wahl von Fliesenkleber und Fugenmaterial sowie eine präzise Verlegung garantieren ein langlebiges, ästhetisches Ergebnis. Unsere Fliesenleger in München bringen all das mit. Über 600 zufriedene Kunden vertrauen auf Baubora.',

    'content_sections' => [
        [
            'title' => 'Die richtigen Fliesen für jeden Raum in München',
            'text' => 'Nicht jede Fliese ist für jeden Raum geeignet. Baubora berät Sie professionell:',
            'items' => [
                'Badezimmer – rutschhemmende Bodenfliesen (Rutschklasse R9 oder R10), wasserabweisende Wandfliesen',
                'Küche – pflegeleichte, fettabweisende Fliesen, idealerweise großformatig für weniger Fugen',
                'Flur & Eingangsbereich – besonders abriebfeste und kratzfeste Fliesen (Granit, Feinsteinzeug)',
                'Wohnzimmer – gemütliche Fliesen mit warmer Optik (Holzoptik, Steinoptik)',
                'Balkon & Terrasse – frostsichere und rutschhemmende Fliesen (Rutschklasse R11 oder höher)'
            ]
        ],
        [
            'title' => 'Unser Ablauf beim Fliesenlegen in München',
            'text' => 'Wir gehen systematisch vor, um ein perfektes Ergebnis zu erzielen:',
            'items' => [
                'Untergrundprüfung auf Ebenheit, Sauberkeit und Tragfähigkeit',
                'Ggf. Ausgleichsmasse oder Grundierung des Untergrunds',
                'Abdichtung im Nassbereich (Duschbereich, Bodenablauf) – nach DIN 18534',
                'Verlegung mit präzisem Fliesenkreuz und Wasserwaage',
                'Fugenschnitt und Versiegelung der Fugen in Wunschfarbe',
                'Abschließende Reinigung und Versiegelung (bei Naturstein)'
            ]
        ],
        [
            'title' => 'Warum professionelles Fliesenlegen sich lohnt',
            'text' => 'Professionelles Fliesenlegen ist eine Investition in Ihr Zuhause. Falsch verlegte Fliesen können zu unebenen Böden, Stolperfallen oder sogar Wasserschäden führen. Baubora verwendet hochwertige Materialien, arbeitet sauber und termingerecht – und gibt Ihnen 5 Jahre Garantie. Sparen Sie nicht an der Qualität – Ihr Boden wird es Ihnen danken.'
        ],
    ],

    'comparison_title' => 'Vergleich der Fliesenarten für Ihr Zuhause in München',
    'comparison' => [
        ['renovierung' => 'Keramikfliesen', 'sanierung' => 'Preiswert, vielseitig', 'modernisierung' => 'Für Wand und Boden geeignet'],
        ['renovierung' => 'Feinsteinzeug', 'sanierung' => 'Sehr hart, extrem langlebig', 'modernisierung' => 'Ideal für stark frequentierte Bereiche'],
        ['renovierung' => 'Naturstein', 'sanierung' => 'Edel, einzigartig', 'modernisierung' => 'Pflegeintensiver, aber sehr wertvoll'],
    ],

    'process_steps' => [
        ['title' => 'Beratung & Materialauswahl', 'description' => 'Wir beraten Sie bei Fliesenart, Format, Farbe und Verlegemuster – kostenlos.'],
        ['title' => 'Kostenloses Angebot', 'description' => 'Sie erhalten ein transparentes Festpreisangebot ohne versteckte Kosten.'],
        ['title' => 'Untergrundvorbereitung', 'description' => 'Ausgleich, Grundierung und Abdichtung – für perfekte Basis.'],
        ['title' => 'Fliesenverlegung', 'description' => 'Präzise Verlegung mit Fliesenkreuz und Wasserwaage – sauber und gerade.'],
        ['title' => 'Verfugung', 'description' => 'Fachgerechte Verfugung in Wunschfarbe – perfekter Abschluss.'],
        ['title' => 'Reinigung & Übergabe', 'description' => 'Abschließende Reinigung und gemeinsame Abnahme – erst wenn Sie zufrieden sind.'],
    ],

    'pricing_title' => 'Was kostet Fliesenlegen in München?',
    'pricing_description' => 'Die Kosten hängen von Fliesenart, Format, Untergrund und Verlegemuster ab.',

    'pricing' => [
        ['service' => 'Keramikfliesen (Boden)', 'price' => '60 – 100 €/m²', 'details' => 'Inkl. Kleber, Verfugung, ohne Fliesen'],
        ['service' => 'Keramikfliesen (Wand)', 'price' => '50 – 90 €/m²', 'details' => 'Inkl. Kleber, Verfugung, ohne Fliesen'],
        ['service' => 'Feinsteinzeug', 'price' => '70 – 130 €/m²', 'details' => 'Aufwändigerer Zuschnitt, höhere Materialkosten'],
        ['service' => 'Naturstein', 'price' => '80 – 200 €/m²', 'details' => 'Je nach Steinart und Aufwand'],
        ['service' => 'Mosaik', 'price' => '80 – 150 €/m²', 'details' => 'Aufwändiger, da viele Einzelfliesen'],
        ['service' => 'Abdichtung (Nassbereich)', 'price' => '25 – 40 €/m²', 'details' => 'DIN-konforme Abdichtung (Pflicht im Duschbereich)'],
    ],

    'pricing_note' => 'Fliesen und besondere Materialien werden in der Regel separat berechnet. Nach einer Besichtigung erhalten Sie ein detailliertes Festpreisangebot.',

    'faqs' => [
        ['question' => 'Wie lange dauert das Fliesenlegen für ein Badezimmer in München?', 'answer' => 'Ein durchschnittliches Badezimmer (ca. 8-12 m²) benötigt je nach Aufwand und Fliesengröße 2-4 Tage. Bei aufwendigen Mustern oder Naturstein kann es auch länger dauern. Baubora erstellt Ihnen einen realistischen Zeitplan.'],
        ['question' => 'Kann ich Fliesen auf alten Fliesen verlegen?', 'answer' => 'Das ist unter bestimmten Voraussetzungen möglich: Die alten Fliesen müssen fest sitzen, sauber und frei von Rissen sein. Baubora prüft den Untergrund und empfiehlt Ihnen die beste Vorgehensweise.'],
        ['question' => 'Welche Fliesengröße ist die richtige für mein Zuhause in München?', 'answer' => 'Große Fliesen (60x60 cm oder größer) lassen Räume größer wirken und haben weniger Fugen, sind aber aufwändiger zu verlegen. Kleine Fliesen (z.B. 10x10 cm) sind ideal für verwinkelte Räume oder als Mosaik. Baubora berät Sie gerne.'],
        ['question' => 'Wie reinige ich Fliesen richtig?', 'answer' => 'Normaler Wischmopp mit klarem Wasser oder mildem Reinigungsmittel reicht meist aus. Vermeiden Sie aggressive, scheuernde Reiniger, die die Oberfläche beschädigen können. Bei Naturstein sind spezielle Pflegemittel erforderlich.'],
        ['question' => 'Sind Fliesen für Fußbodenheizung geeignet?', 'answer' => 'Ja, Fliesen sind ideal für Fußbodenheizungen, da sie Wärme gut leiten. Baubora verwendet spezielle flexible Kleber und Dehnungsfugen, um Spannungen auszugleichen.'],
        ['question' => 'Was kostet eine Badezimmerfliesenlegung komplett in München?', 'answer' => 'Die reinen Verlegekosten für ein durchschnittliches Badezimmer liegen zwischen 800 und 2.000 €, zuzüglich Fliesen und Material. Nach einer Besichtigung erhalten Sie ein detailliertes Angebot von Baubora.'],
        ['question' => 'Verlegen Sie auch Fliesen in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat umfangreiche Erfahrung mit Fliesenlegen in Altbauten in ganz München (Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing). Besonders in Altbauten ist eine gründliche Untergrundvorbereitung wichtig.'],
    ],

    'faqs_title' => 'Häufige Fragen zum Fliesenlegen in München',

    'gallery_title' => 'Fliesenlegen München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/fliesenlegen1.png', 'alt' => 'Bodenfliesen verlegt München', 'caption' => 'Bodenfliesen verlegt in München – Präzise und sauber'],
        ['url' => 'assets/referenzen/fliesenlegen2.png', 'alt' => 'Wandfliesen im Bad München', 'caption' => 'Wandfliesen im Bad in München – Hygienisch und schön'],
        ['url' => 'assets/referenzen/fliesenlegen3.png', 'alt' => 'Natursteinfliesen München', 'caption' => 'Natursteinfliesen in München – Einzigartige Eleganz'],
    ],

    'service_areas_title' => 'Unsere Servicegebiete für Fliesenlegen in München',
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Neue Fliesen für Ihr Zuhause in München?',
    'cta_text' => 'Vereinbaren Sie einen Termin für ein unverbindliches Beratungsgespräch. Baubora erstellt Ihnen ein transparentes Festpreisangebot. Über 600 zufriedene Kunden vertrauen uns bereits.',
    'cta_button' => 'Jetzt Angebot anfragen',
    
    'calculator_link' => '/fliesenlegen-kostenrechner.php',
    'calculator_text' => 'Fliesenlegen Kostenrechner',
];

include __DIR__ . '/service-template.php';
?>