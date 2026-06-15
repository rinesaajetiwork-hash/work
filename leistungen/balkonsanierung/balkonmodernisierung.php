<?php
// balkonsanierung/balkonmodernisierung.php
// Balkonmodernisierung München - Moderne Materialien & Design

$serviceData = [
    'slug' => 'balkonmodernisierung',
    'short_name' => 'Balkonmodernisierung',
    'service_type' => 'modernisierung',
    
    // SEO
    'title' => 'Balkonmodernisierung München | Baubora - Moderne Materialien & Design',
    'description' => '✅ Moderne WPC-Beläge ✅ Design-Geländer ✅ Langlebig & pflegeleicht ✅ Bis zu 20 Jahre Haltbarkeit. Jetzt Ihren Balkon in München modernisieren lassen!',
    'keywords' => 'Balkonmodernisierung München, Balkon modernisieren München, WPC Balkonbelag München, Design Geländer München, langlebige Balkonbeläge München, Glasgeländer München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/balkonmodernisierung-og.jpg',
    'hero_image' => 'assets/referenzen/balkonmodernisierung-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-wand-magic-sparkles',
    'badge_text' => 'Balkonmodernisierung München | Moderne Lösungen seit 2010',
    'hero_description' => 'Ihr Balkon in München verdient moderne Materialien und zeitloses Design. Baubora modernisiert mit WPC-Belägen, Design-Geländern und langlebigen Lösungen – stilvoll, pflegeleicht & zukunftssicher.',
    
    // Calculator
    'calculator_link' => '/balkonmodernisierung-kostenrechner.php',
    'calculator_text' => 'Balkonmodernisierung Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '200+ Balkone', 'label' => 'Modernisiert in München'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '3-7 Tage', 'label' => 'Modernisierungsdauer'],
        ['icon' => 'fa-solid fa-leaf', 'value' => 'Langlebig', 'label' => 'Materialien'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihr Balkon – Drei Wege',
        'title' => '<span>Balkonmodernisierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrem perfekten Balkon in München. Die Modernisierung bringt moderne Materialien, zeitloses Design und langlebige Lösungen.',
        'cards' => [
            [
                'title' => 'Balkonsanierung',
                'url' => '/balkonsanierung/balkonsanierung.php',
                'icon' => 'fa-solid fa-hammer',
                'description' => 'Professionelle Sanierung in München – Abdichtung, Beton, Beläge. Behebung von Schäden an der Bausubstanz.',
                'active' => false,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Balkonrenovierung',
                'url' => '/balkonsanierung/balkonrenovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Aufwertung Ihres Balkons in München – neue Beläge, frische Farben, moderne Akzente.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Balkonmodernisierung',
                'url' => '/balkonsanierung/balkonmodernisierung.php',
                'icon' => 'fa-solid fa-wand-magic-sparkles',
                'description' => 'Moderne Materialien für Ihren Balkon in München – WPC-Beläge, Design-Geländer, langlebige Lösungen.',
                'active' => true,
                'delay_class' => 'delay-3'
            ]
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Balkonmodernisierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Balkonmodernisierungen von Baubora in München. Modernes Design, langlebige Materialien.',
    'gallery_images' => [
        ['url' => '/assets/referenzen/balkon-modernisierung-1.jpg', 'alt' => 'Balkonmodernisierung München Schwabing - WPC-Beläge', 'caption' => 'Balkonmodernisierung in Schwabing – WPC-Beläge & Glasgeländer'],
        ['url' => '/assets/referenzen/balkon-modernisierung-2.jpg', 'alt' => 'Balkonmodernisierung München Sendling - Design-Geländer', 'caption' => 'Balkonmodernisierung in Sendling – Edelstahlgeländer & moderne Fliesen'],
        ['url' => '/assets/referenzen/balkon-modernisierung-3.jpg', 'alt' => 'Balkonmodernisierung München Bogenhausen - Komplett', 'caption' => 'Balkonmodernisierung in Bogenhausen – Komplett modernisiert mit LED-Beleuchtung'],
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile für Ihre Balkonmodernisierung in München',
    'benefits_description' => 'Wir machen Ihren Balkon modern, stilvoll und langlebig – mit hochwertigen Materialien und zeitlosem Design.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-tree', 'title' => 'WPC-Beläge', 'description' => 'Holzoptik ohne Pflegeaufwand – langlebig, wetterfest & UV-beständig.'],
        ['icon' => 'fa-solid fa-grip', 'title' => 'Moderne Fliesen', 'description' => 'Rutschfeste, pflegeleichte Fliesen in vielen Designs – ideal für Balkone.'],
        ['icon' => 'fa-solid fa-shield-halved', 'title' => 'Design-Geländer', 'description' => 'Edelstahl, Glas oder Aluminium – für mehr Sicherheit & moderne Optik.'],
        ['icon' => 'fa-solid fa-lightbulb', 'title' => 'LED-Beleuchtung', 'description' => 'Moderne Balkonbeleuchtung für gemütliche Abende im Freien.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Festpreisgarantie', 'description' => 'Keine versteckten Kosten – transparent kalkuliert & garantiert.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Modernisierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Balkonmodernisierung in München seit über 15 Jahren',
    'intro_text' => 'Eine Balkonmodernisierung mit Baubora bringt moderne Materialien und zeitloses Design auf Ihren Balkon in München. WPC-Beläge in Holzoptik ohne Pflegeaufwand, Design-Geländer aus Edelstahl oder Glas, langlebige Fliesen und moderne LED-Beleuchtung – mehr Komfort, weniger Pflege, höhere Lebensdauer. Über 200 Balkone in München erfolgreich modernisiert. Unsere Kunden schätzen die Kombination aus modernster Materialien, hochwertiger Verarbeitung und fairen Preisen. Eine Balkonmodernisierung ist die ideale Lösung, wenn Sie Wert auf zeitloses Design, Langlebigkeit und geringen Pflegeaufwand legen. Wir beraten Sie kostenlos zu allen Materialien und zeigen Ihnen die besten Lösungen für Ihren Balkon.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Balkonmodernisierung Leistungen in München',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-tree', 
            'title' => 'WPC-Beläge', 
            'description' => '<strong>Moderne WPC-Beläge für Ihren Balkon in München – Holzoptik ohne Pflege</strong><br><br>WPC (Wood Plastic Composite) vereint die natürliche Optik von Holz mit den praktischen Eigenschaften von Kunststoff. Pflegeleicht, langlebig und wetterfest.<br><br><strong>Vorteile von WPC:</strong><br>• Natürliche Holzoptik<br>• Kein Streichen oder Ölen notwendig<br>• Wetterfest und UV-beständig<br>• Rutschhemmend<br>• Lange Lebensdauer (15-20 Jahre)<br><br><strong>Farbauswahl:</strong><br>✓ Teak<br>✓ Eiche<br>✓ Walnuss<br>✓ Grau<br>✓ Anthrazit', 
            'price' => 'ab 2.500 €'
        ],
        [
            'icon' => 'fa-solid fa-grip', 
            'title' => 'Moderne Fliesen', 
            'description' => '<strong>Zeitlose Fliesen für Ihren Balkon in München – langlebig & pflegeleicht</strong><br><br>Moderne Fliesen sind die perfekte Wahl für alle, die Wert auf Langlebigkeit und einfache Pflege legen. Frostsicher, rutschhemmend und in vielen Designs erhältlich.<br><br><strong>Verfügbare Fliesenarten:</strong><br>• Feinsteinzeug (besonders robust)<br>• Keramikfliesen (große Auswahl)<br>• Naturstein (Marmor, Schiefer, Granit)<br>• Betonwerkstein (moderner Look)<br><br><strong>Vorteile:</strong><br>✓ Frostsicher und UV-beständig<br>✓ Leichte Reinigung<br>✓ Große Designauswahl<br>✓ Lange Lebensdauer (20+ Jahre)', 
            'price' => 'ab 2.000 €'
        ],
        [
            'icon' => 'fa-solid fa-shield-halved', 
            'title' => 'Design-Geländer', 
            'description' => '<strong>Moderne Geländer für Ihren Balkon in München – Sicherheit trifft Design</strong><br><br>Ein modernes Geländer ist nicht nur Sicherheitsvorschrift, sondern setzt auch architektonische Akzente. Wir bieten eine große Auswahl an Materialien und Designs.<br><br><strong>Unsere Geländerlösungen:</strong><br>• Edelstahlgeländer (modern & langlebig)<br>• Glasgeländer (für freie Sicht)<br>• Aluminiumgeländer (leicht & korrosionsbeständig)<br>• Kombinationen aus Holz & Metall<br><br><strong>Vorteile:</strong><br>✓ Erhöhte Sicherheit<br>✓ Zeitloses Design<br>✓ Wartungsarme Materialien<br>✓ Individuelle Anpassung möglich', 
            'price' => 'ab 2.000 €'
        ],
        [
            'icon' => 'fa-solid fa-lightbulb', 
            'title' => 'LED-Balkonbeleuchtung', 
            'description' => '<strong>Moderne Beleuchtung für Ihren Balkon in München – Gemütliche Atmosphäre</strong><br><br>Mit moderner LED-Beleuchtung wird Ihr Balkon auch am Abend zu einem gemütlichen Ort. Wir installieren dezente, wetterfeste Leuchten.<br><br><strong>Unsere Beleuchtungslösungen:</strong><br>• LED-Streifen unter dem Geländer<br>• Einbaustrahler im Boden<br>• Wandleuchten an der Hauswand<br>• Stufenbeleuchtung für mehr Sicherheit<br>• Fernbedienung & Dimmfunktion<br><br><strong>Vorteile:</strong><br>✓ Gemütliche Atmosphäre<br>✓ Erhöhte Sicherheit<br>✓ Bis zu 80% Energieersparnis<br>✓ Lange Lebensdauer (50.000+ Stunden)', 
            'price' => 'ab 500 €'
        ],
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-tree', 'name' => 'WPC-Beläge'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Moderne Fliesen'],
        ['icon' => 'fa-solid fa-shield-halved', 'name' => 'Design-Geländer'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'LED-Beleuchtung'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Abdichtung'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Oberflächen'],
        ['icon' => 'fa-solid fa-window-maximize', 'name' => 'Glasgeländer'],
        ['icon' => 'fa-solid fa-couch', 'name' => 'Balkonmöbel'],
        ['icon' => 'fa-solid fa-leaf', 'name' => 'Begrünung'],
        ['icon' => 'fa-solid fa-wind', 'name' => 'Sichtschutz'],
        ['icon' => 'fa-solid fa-sun', 'name' => 'Markise'],
        ['icon' => 'fa-solid fa-plug', 'name' => 'Steckdosen'],
    ],
    
    // Content Sections
    'content_sections' => [
        [
            'title' => 'WPC vs. Fliesen – Welcher Belag ist der richtige für Ihren Balkon in München?',
            'text' => 'Beide Materialien haben ihre Vorteile: WPC bietet eine natürliche Holzoptik ohne Pflegeaufwand und ist angenehm barfuß. Fliesen sind extrem langlebig, frostsicher und in unzähligen Designs erhältlich. Baubora berät Sie neutral basierend auf Ihren Wünschen, Ihrem Budget und der Nutzung Ihres Balkons.'
        ],
        [
            'title' => 'Balkonmodernisierung mit Glasgeländer – Der Blickfang für Ihr Zuhause in München',
            'text' => 'Ein Glasgeländer ist der Inbegriff moderner Balkongestaltung. Es bietet freie Sicht, lässt Ihren Balkon größer wirken und setzt elegante Akzente. Wir installieren bruchsicheres Sicherheitsglas (ESG oder VSG) mit Edelstahlhaltern. Das Glas ist wartungsarm und wetterfest. Gerne beraten wir Sie zu den verschiedenen Varianten – mit oder ohne Rahmen, in klar oder satiniert.',
            'items' => [
                'Sicherheitsglas (ESG/VSG) – bruchsicher & sicher',
                'Edelstahlhalter – modern & korrosionsbeständig',
                'Rahmenlos oder mit Rahmen – ganz nach Ihrem Geschmack',
                'Klar oder satiniert – für mehr Privatsphäre'
            ]
        ],
        [
            'title' => 'Balkonmodernisierung München – Kosten, Materialien & Förderung',
            'text' => 'Die Kosten einer Balkonmodernisierung in München variieren je nach Material und Umfang. WPC-Beläge: 2.500-5.000€, moderne Fliesen: 2.000-4.500€, Design-Geländer: 2.000-5.000€, LED-Beleuchtung: 500-1.500€, Komplettmodernisierung: 6.000-14.000€. Für energetische Maßnahmen (z.B. Wärmedämmung) gibt es unter Umständen KfW-Förderung – wir beraten Sie kostenlos.',
            'items' => [
                'WPC-Beläge: 2.500 - 5.000 €',
                'Moderne Fliesen: 2.000 - 4.500 €',
                'Design-Geländer: 2.000 - 5.000 €',
                'LED-Beleuchtung: 500 - 1.500 €',
                'Komplettmodernisierung: 6.000 - 14.000 €',
                'KfW-Förderung bei energetischen Maßnahmen möglich'
            ]
        ],
        [
            'title' => 'Warum BAUBORA Ihre erste Wahl für Balkonmodernisierung in München ist',
            'text' => 'BAUBORA steht für Innovation, Qualität und Transparenz. Wir sind spezialisiert auf moderne Balkongestaltung mit hochwertigen Materialien und haben über 200 Balkone in München erfolgreich modernisiert. Unsere Festpreisgarantie schützt Sie vor unangenehmen Überraschungen. Wir beraten Sie kostenlos zu Materialien und Designs – überzeugen Sie sich selbst von unserer Qualität!'
        ],
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Kostenlose Beratung', 'description' => 'Wir besprechen Ihre Wünsche, zeigen Materialien und machen einen ersten Plan. Dauer: ca. 1-2 Stunden.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen Sie Beläge, Geländer und Beleuchtung aus – nach Ihrem Geschmack.'],
        ['title' => 'Modernisierung', 'description' => 'Wir modernisieren Ihren Balkon mit hochwertigen Materialien – sauber & termingerecht.'],
        ['title' => 'Übergabe & Einweisung', 'description' => 'Wir übergeben Ihren modernisierten Balkon und zeigen Ihnen alle Funktionen.'],
    ],
    
    'process_steps_title' => 'Ihre Balkonmodernisierung mit Baubora in 4 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Was kostet eine Balkonmodernisierung in München?', 'answer' => 'Die Kosten liegen zwischen 2.000 € für eine einfache Modernisierung (neue Beläge) und 14.000 € für eine Komplettmodernisierung mit WPC, Design-Geländer und LED-Beleuchtung. Baubora erstellt Ihnen gerne ein individuelles Festpreisangebot – kostenlos und unverbindlich.'],
        ['question' => 'Wie lange dauert eine Balkonmodernisierung?', 'answer' => 'Eine Balkonmodernisierung dauert bei Baubora in der Regel 3-7 Tage, je nach Umfang der Arbeiten und Materialien.'],
        ['question' => 'Was ist besser: WPC oder Fliesen?', 'answer' => 'Beides hat Vorteile: WPC bietet Holzoptik ohne Pflege und ist angenehm barfuß. Fliesen sind extrem langlebig und frostsicher. Baubora berät Sie neutral basierend auf Ihren Wünschen.'],
        ['question' => 'Wie lange hält eine modernisierte Balkon?', 'answer' => 'Bei fachgerechter Ausführung und hochwertigen Materialien hält eine Balkonmodernisierung 15-25 Jahre. Baubora gibt Ihnen 5 Jahre Garantie auf alle Arbeiten.'],
        ['question' => 'Gibt es Förderungen für die Balkonmodernisierung?', 'answer' => 'Für rein optische Modernisierungen gibt es keine Förderung. Bei energetischen Maßnahmen (Wärmedämmung) kann KfW-Förderung möglich sein – wir beraten Sie kostenlos.'],
        ['question' => 'Kann ich mein Geländer selbst auswählen?', 'answer' => 'Ja, Baubora zeigt Ihnen verschiedene Optionen – von Edelstahl über Glas bis zu Aluminium. Sie entscheiden, welches Design am besten zu Ihrem Balkon passt.'],
        ['question' => 'Modernisieren Sie auch Balkone in Münchner Altbauten?', 'answer' => 'Ja, wir haben umfangreiche Erfahrung mit Balkonen in Altbauten in ganz München (Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Isarvorstadt, Sendling, Giesing).'],
    ],
    
    'faqs_title' => 'Häufige Fragen zur Balkonmodernisierung in München',
    
    // CTA
    'cta_title' => 'Ihre Balkonmodernisierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Wir zeigen Ihnen moderne Materialien, zeitlose Designs und die besten Lösungen für Ihren Balkon. Über 200 zufriedene Kunden vertrauen bereits auf BAUBORA.',
    'cta_button' => 'Kostenlose Beratung anfragen',
];

// Përfshijmë template-in
ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

// Shtojmë klasën specifike për body
$custom_css = '<style>
.balkonmodernisierung-page .hero-modern {
    background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
}
.balkonmodernisierung-page .three-link-card.active {
    border-color: #f59e0b;
}
</style>';

$html = str_replace('</head>', $custom_css . '</head>', $html);
$html = str_replace('<body>', '<body class="balkonmodernisierung-page">', $html);

echo $html;
?>