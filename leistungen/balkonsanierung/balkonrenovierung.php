<?php
// balkonsanierung/balkonrenovierung.php
// Balkonrenovierung München - Optische Aufwertung

$serviceData = [
    'slug' => 'balkonrenovierung',
    'short_name' => 'Balkonrenovierung',
    'service_type' => 'renovierung',
    
    // SEO
    'title' => 'Balkonrenovierung München | Baubora - Optische Aufwertung für Ihren Balkon',
    'description' => '✅ Neue Beläge ✅ Frische Optik ✅ Schnelle Umsetzung in 2-5 Tagen ✅ Festpreisgarantie. Jetzt Ihren Balkon in München renovieren lassen!',
    'keywords' => 'Balkonrenovierung München, Balkon renovieren München, neue Balkonbeläge München, Balkon verschönern München, Balkonbeschichtung München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/balkonrenovierung-og.jpg',
    'hero_image' => 'assets/referenzen/balkonrenovierung-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-brush',
    'badge_text' => 'Balkonrenovierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Ihr Balkon in München verdient eine optische Aufwertung. Baubora renoviert Beläge, Oberflächen und Geländer – schnell, sauber & fair. Über 250 zufriedene Kunden vertrauen uns bereits.',
    
    // Calculator
    'calculator_link' => '/balkonrenovierung-kostenrechner.php',
    'calculator_text' => 'Balkonrenovierung Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '250+ Balkone', 'label' => 'Renoviert in München'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '2-5 Tage', 'label' => 'Renovierungsdauer'],
        ['icon' => 'fa-solid fa-palette', 'value' => 'Modern', 'label' => 'Design'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihr Balkon – Drei Wege',
        'title' => '<span>Balkonrenovierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrem perfekten Balkon in München. Die Renovierung ist die schnelle, kostengünstige Lösung für mehr Wohlfühlatmosphäre.',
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
                'active' => true,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Balkonmodernisierung',
                'url' => '/balkonsanierung/balkonmodernisierung.php',
                'icon' => 'fa-solid fa-wand-magic-sparkles',
                'description' => 'Moderne Materialien für Ihren Balkon in München – WPC-Beläge, Design-Geländer, langlebige Lösungen.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Balkonrenovierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Balkonrenovierungen von Baubora in München. Frische Optik für Ihren Balkon.',
    'gallery_images' => [
        ['url' => '/assets/referenzen/balkon-renovierung-1.jpg', 'alt' => 'Balkonrenovierung München Schwabing - Neue Beläge', 'caption' => 'Balkonrenovierung in Schwabing – Neue WPC-Beläge & frischer Look'],
        ['url' => '/assets/referenzen/balkon-renovierung-2.jpg', 'alt' => 'Balkonrenovierung München Sendling - Geländer & Oberflächen', 'caption' => 'Balkonrenovierung in Sendling – Geländer & Oberflächen erneuert'],
        ['url' => '/assets/referenzen/balkon-renovierung-3.jpg', 'alt' => 'Balkonrenovierung München Bogenhausen - Komplett erneuert', 'caption' => 'Balkonrenovierung in Bogenhausen – Komplett optisch aufgewertet'],
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile für Ihre Balkonrenovierung in München',
    'benefits_description' => 'Wir machen Ihren Balkon optisch rundum erneuert – schnell, sauber & zuverlässig.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-brush', 'title' => 'Schnelle Umsetzung', 'description' => 'Renovierung in nur 2-5 Tagen in München – minimale Beeinträchtigung.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Günstiger als Sanierung', 'description' => 'Sparen Sie bis zu 50% im Vergleich zur Komplettsanierung bei Baubora.'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Wenig Schmutz', 'description' => 'Minimale Staubentwicklung & saubere Arbeitsweise – wir hinterlassen alles blitzblank.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Farbberatung', 'description' => 'Wir finden den perfekten Look für Ihren Balkon in München – moderne Farbkonzepte.'],
        ['icon' => 'fa-solid fa-handshake', 'title' => 'Alles aus einer Hand', 'description' => 'Ein Ansprechpartner für Beläge, Oberflächen & Geländer – spart Zeit & Nerven.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Renovierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Balkonrenovierung in München seit über 15 Jahren',
    'intro_text' => 'Eine Balkonrenovierung mit Baubora ist die ideale Lösung, wenn Ihr Balkon in München technisch noch in Ordnung ist, aber optisch nicht mehr gefällt. Neue Beläge, frische Farben, moderne Geländer – ohne Kosten und Aufwand einer Komplettsanierung. Über 250 Balkone in München erfolgreich renoviert. Unsere Kunden schätzen unsere schnelle, saubere Arbeitsweise und die transparenten Festpreise. Von der ersten Beratung bis zur Schlüsselübergabe begleiten wir Sie kompetent und zuverlässig. Eine Balkonrenovierung umfasst typischerweise das Erneuern von Belägen, das Streichen oder Beschichten von Oberflächen sowie die optische Aufwertung von Geländern. Je nach Wunsch und Budget können wir auch nur einzelne Elemente erneuern – sprechen Sie uns einfach an!',
    
    // Sub Services
    'sub_services_title' => 'Unsere Balkonrenovierung Leistungen in München',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-border-all', 
            'title' => 'Neue Beläge', 
            'description' => '<strong>Moderne Balkonbeläge für Ihr Zuhause in München</strong><br><br>Ein neuer Bodenbelag verleiht Ihrem Balkon sofort ein frisches, modernes Aussehen. Wir bieten eine große Auswahl an langlebigen und pflegeleichten Materialien.<br><br><strong>Verfügbare Beläge:</strong><br>• WPC (Holz-Kunststoff-Kombination)<br>• Kunststofffliesen<br>• Keramikfliesen (frostsicher)<br>• Holzdecks aus Bangkirai oder Teak<br>• Betonwerkstein<br><br><strong>Vorteile:</strong><br>✓ Wetterfest und UV-beständig<br>✓ Pflegeleicht und langlebig<br>✓ Große Designauswahl<br>✓ Rutschhemmend', 
            'price' => 'ab 2.000 €'
        ],
        [
            'icon' => 'fa-solid fa-brush', 
            'title' => 'Oberflächenbehandlung', 
            'description' => '<strong>Frische Farben für Ihren Balkon in München</strong><br><br>Eine professionelle Oberflächenbehandlung lässt Ihren Balkon in neuem Glanz erstrahlen – ohne großen Aufwand und Kosten.<br><br><strong>Unsere Leistungen:</strong><br>• Gründliche Reinigung des Untergrunds<br>• Grundierung für bessere Haftung<br>• Neue Beschichtung in Wunschfarbe<br>• Versiegelung für langanhaltenden Schutz<br>• Antirutschbeschichtung optional<br><br><strong>Vorteile:</strong><br>✓ Frische Optik in wenigen Tagen<br>✓ Schutz vor Witterung<br>✓ Große Farbauswahl<br>✓ Kostengünstige Lösung', 
            'price' => 'ab 800 €'
        ],
        [
            'icon' => 'fa-solid fa-shield-halved', 
            'title' => 'Geländer aufwerten', 
            'description' => '<strong>Mehr Sicherheit & Optik für Ihr Balkongeländer in München</strong><br><br>Das Geländer prägt maßgeblich das Erscheinungsbild Ihres Balkons. Wir reinigen, streichen oder erneuern es fachgerecht.<br><br><strong>Unsere Leistungen:</strong><br>• Gründliche Reinigung und Entrostung<br>• Neuanstrich in Wunschfarbe<br>• Austausch beschädigter Teile<br>• Komplett neue Geländer (Edelstahl, Glas, Holz)<br>• Erhöhung der Sicherheit<br><br><strong>Vorteile:</strong><br>✓ Moderne Optik<br>✓ Erhöhte Sicherheit<br>✓ Witterungsschutz<br>✓ Individuelle Gestaltung', 
            'price' => 'ab 1.200 €'
        ],
        [
            'icon' => 'fa-solid fa-palette', 
            'title' => 'Farbgestaltung & Design', 
            'description' => '<strong>Professionelle Farbberatung für Ihren Balkon in München</strong><br><br>Die richtige Farbgestaltung kann Wunder bewirken. Wir beraten Sie neutral und finden den perfekten Look für Ihren Balkon.<br><br><strong>Unsere Beratung:</strong><br>• Analyse Ihrer Wünsche<br>• Farbkonzepte für Boden, Geländer & Wände<br>• Moderne Trendfarben<br>• Harmonie mit der Fassade<br>• Vorher-Nachher-Visualisierung<br><br><strong>Vorteile:</strong><br>✓ Professionelle Farbberatung kostenlos<br>✓ Modernes, stimmiges Gesamtbild<br>✓ Wertsteigerung Ihrer Immobilie<br>✓ Individuelle Lösung', 
            'price' => 'ab 500 €'
        ],
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Neue Beläge verlegen'],
        ['icon' => 'fa-solid fa-brush', 'name' => 'Oberflächen beschichten'],
        ['icon' => 'fa-solid fa-shield-halved', 'name' => 'Geländer aufbereiten'],
        ['icon' => 'fa-solid fa-palette', 'name' => 'Farbgestaltung'],
        ['icon' => 'fa-solid fa-grip', 'name' => 'Fliesen erneuern'],
        ['icon' => 'fa-solid fa-tree', 'name' => 'Holzdecks'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Streicharbeiten'],
        ['icon' => 'fa-solid fa-wrench', 'name' => 'Kleinreparaturen'],
        ['icon' => 'fa-solid fa-droplet', 'name' => 'Reinigung & Versiegelung'],
        ['icon' => 'fa-solid fa-wind', 'name' => 'Sichtschutz anbringen'],
        ['icon' => 'fa-solid fa-leaf', 'name' => 'Begrünung'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'Balkonbeleuchtung'],
    ],
    
    // Content Sections
    'content_sections' => [
        [
            'title' => 'Ablauf einer professionellen Balkonrenovierung mit Baubora',
            'text' => 'Eine Balkonrenovierung mit Baubora in München ist unkompliziert und schnell. Unser bewährter 4-Schritte-Prozess sorgt für maximale Transparenz und ein perfektes Ergebnis. Die typische Renovierungsdauer beträgt nur 2-5 Tage für einen Standardbalkon (10-15m²). In dieser Zeit sind wir täglich vor Ort und halten Sie über den Fortschritt auf dem Laufenden. Alle Arbeiten – vom Belag über die Oberflächenbehandlung bis zum Geländer – werden von uns koordiniert. Sie haben einen festen Ansprechpartner, der den gesamten Prozess steuert und überwacht.'
        ],
        [
            'title' => 'Balkonrenovierung auf Budget – Große Wirkung mit kleinem Geld in München',
            'text' => 'Nicht immer muss der gesamte Balkon neu gemacht werden. Oft reicht eine gezielte Renovierung einzelner Elemente, um Ihren Balkon wieder frisch und modern wirken zu lassen. Wir beraten Sie, welche Maßnahmen den größten Effekt erzielen – passend zu Ihrem Budget.',
            'items' => [
                'Nur neue Beläge: ab 2.000 €',
                'Nur Geländer aufwerten: ab 1.200 €',
                'Nur Oberflächenbehandlung: ab 800 €',
                'Nur Farbgestaltung: ab 500 €',
                'Komplettrenovierung (alles neu): ab 4.500 €'
            ]
        ],
        [
            'title' => 'Balkonrenovierung München – Kosten, Preise & Einsparpotenzial',
            'text' => 'Die Kosten einer Balkonrenovierung in München variieren je nach Umfang. Eine Teilrenovierung (neue Beläge + Oberflächenbehandlung) kostet zwischen 2.500 und 5.000 Euro, eine Komplettrenovierung (alles neu) zwischen 4.500 und 12.000 Euro. Im Vergleich zur Komplettsanierung sparen Sie bis zu 50%. Gerne erstellen wir Ihnen ein individuelles Festpreisangebot vor Ort – kostenlos und unverbindlich.',
            'items' => [
                'Teilrenovierung (Beläge + Oberfläche): 2.500 - 5.000 €',
                'Komplettrenovierung (alles neu): 4.500 - 12.000 €',
                'Nur Geländer + Oberfläche: 1.800 - 3.500 €',
                'Nur Beläge: 2.000 - 4.000 €',
                'Steuerliche Absetzbarkeit (20% der Arbeitskosten)'
            ]
        ],
        [
            'title' => 'Warum BAUBORA Ihre erste Wahl für Balkonrenovierung in München ist',
            'text' => 'BAUBORA steht für Qualität, Transparenz und Termintreue. Wir sind ein zertifizierter Sanierungsfachbetrieb mit über 15 Jahren Erfahrung in München und Umgebung. Unsere Festpreisgarantie schützt Sie vor unangenehmen Überraschungen – was wir versprechen, halten wir. Wir koordinieren alle Gewerke aus einer Hand und sind während der gesamten Renovierung Ihr persönlicher Ansprechpartner. Mehr als 250 zufriedene Kunden vertrauen uns bereits. Überzeugen Sie sich selbst von unserer Qualität und vereinbaren Sie ein kostenloses Beratungsgespräch vor Ort.'
        ],
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Kostenlose Beratung', 'description' => 'Wir besuchen Sie in München, besprechen Ihre Wünsche, Ihr Budget und machen einen ersten Plan. Dauer: ca. 1 Stunde.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen wir Beläge, Farben und Geländer – nach Ihrem Geschmack und Budget.'],
        ['title' => 'Renovierung', 'description' => 'Wir erneuern Beläge, Oberflächen und Geländer – sauber, schnell und termingerecht.'],
        ['title' => 'Übergabe & Abnahme', 'description' => 'Wir übergeben Ihren renovierten Balkon besenrein und prüfen alles gemeinsam mit Ihnen.'],
    ],
    
    'process_steps_title' => 'Ihre Balkonrenovierung mit Baubora in 4 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange dauert eine Balkonrenovierung in München?', 'answer' => 'Eine Balkonrenovierung dauert bei Baubora in der Regel 2-5 Werktage, je nach Umfang. Bei einer Teilrenovierung (nur Oberflächenbehandlung) kann es sogar nur 1-2 Tage dauern.'],
        ['question' => 'Was kostet eine Balkonrenovierung in München?', 'answer' => 'Die Kosten liegen zwischen 500 € für eine kleine Renovierung (nur Farbgestaltung) und 12.000 € für eine Komplettrenovierung (alles neu). Wir erstellen Ihnen gerne ein individuelles Festpreisangebot – kostenlos und unverbindlich.'],
        ['question' => 'Kann ich meinen Balkon während der Renovierung nutzen?', 'answer' => 'Bei einer Renovierung ist der Balkon für einige Tage nicht nutzbar. Wir arbeiten zügig, damit Sie Ihren Balkon schnell wieder genießen können. Die reine Arbeitszeit beträgt 2-5 Tage.'],
        ['question' => 'Welche Beläge sind am besten für meinen Balkon?', 'answer' => 'Das hängt von Ihren Vorlieben ab: WPC bietet Holzoptik ohne Pflegeaufwand, Fliesen sind besonders langlebig und rutschfest, Kunststoff ist kostengünstig. Baubora berät Sie neutral und zeigt Ihnen alle Optionen.'],
        ['question' => 'Muss ich bei einer Renovierung ausziehen?', 'answer' => 'Nein, bei einer Balkonrenovierung müssen Sie nicht ausziehen. Die Arbeiten beschränken sich auf den Außenbereich und dauern maximal eine Woche.'],
        ['question' => 'Gibt es eine Garantie auf die Renovierung?', 'answer' => 'Ja, Baubora gibt auf alle Renovierungsarbeiten 5 Jahre Garantie. Die Hersteller der Materialien geben zusätzliche Produktgarantien.'],
        ['question' => 'Renovieren Sie auch Balkone in Münchner Altbauten?', 'answer' => 'Ja, wir haben umfangreiche Erfahrung mit Balkonen in Altbauten in ganz München (Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Isarvorstadt, Sendling, Giesing).'],
    ],
    
    'faqs_title' => 'Häufige Fragen zur Balkonrenovierung in München',
    
    // CTA
    'cta_title' => 'Ihre Balkonrenovierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses und unverbindliches Beratungsgespräch vor Ort. Wir besprechen Ihre Wünsche, Ihr Budget und zeigen Ihnen die besten Lösungen für Ihre Balkonrenovierung. Mehr als 250 zufriedene Kunden vertrauen bereits auf BAUBORA.',
    'cta_button' => 'Kostenlose Beratung anfragen',
];

// Përfshijmë template-in
ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

// Shtojmë klasën specifike për body
$custom_css = '<style>
.balkonrenovierung-page .hero-modern {
    background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
}
.balkonrenovierung-page .three-link-card.active {
    border-color: #f59e0b;
}
</style>';

$html = str_replace('</head>', $custom_css . '</head>', $html);
$html = str_replace('<body>', '<body class="balkonrenovierung-page">', $html);

echo $html;
?>