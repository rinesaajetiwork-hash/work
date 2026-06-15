<?php
// energetische/energetische-renovierung.php
// Energetische Renovierung München - Optische Aufwertung mit Energieeffizienz

$serviceData = [
    'slug' => 'energetische-renovierung',
    'short_name' => 'Energetische Renovierung',
    'service_type' => 'renovierung',
    
    'title' => 'Energetische Renovierung München - Optische Aufwertung | Baubora',
    'description' => '✅ Energetische Renovierung in München ✅ Neue Farben ✅ Moderne Oberflächen ✅ Erste Dämmmaßnahmen ✅ Kleine Investition, große Wirkung.',
    'keywords' => 'Energetische Renovierung München, Renovierung mit Energieeffizienz, Wohnung renovieren München, Haus renovieren München, Baubora München',
    
    'og_image' => 'assets/og/energetische-renovierung-og.jpg',
    'hero_image' => 'assets/referenzen/energetische-renovierung-hero.jpg',
    
    'badge_icon' => 'fa-solid fa-brush',
    'badge_text' => 'Energetische Renovierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Frische Farben, moderne Oberflächen und erste energetische Verbesserungen für Ihr Haus in München. Kleine Investition, große Wirkung – mit Baubora.',
    
    'calculator_link' => '/energetische-renovierung-kostenrechner.php',
    'calculator_text' => 'Renovierung Kostenrechner',
    
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '150+', 'label' => 'Renovierte Gebäude'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '2-4 Wochen', 'label' => 'Renovierungsdauer'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => 'ab 3.000€', 'label' => 'Flexibel'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie']
    ],
    
    'three_links' => [
        'badge_text' => 'Ihr Haus – Drei Wege',
        'title' => '<span>Energetische Renovierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrem energieeffizienten Haus in München. Die Renovierung ist die schnelle, kostengünstige Lösung für mehr Wohlfühlatmosphäre.',
        'cards' => [
            ['title' => 'Energetische Sanierung', 'url' => '/energetische/energetische-sanierung.php', 'icon' => 'fa-solid fa-leaf', 'description' => 'Professionelle energetische Sanierung in München.', 'active' => false, 'delay_class' => 'delay-1'],
            ['title' => 'Energetische Renovierung', 'url' => '/energetische/energetische-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Aufwertung mit energetischen Aspekten.', 'active' => true, 'delay_class' => 'delay-2'],
            ['title' => 'Energetische Modernisierung', 'url' => '/energetische/energetische-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen – Wärmepumpe, Smart-Home, Photovoltaik.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    'gallery_title' => 'Energetische Renovierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche energetische Renovierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/energetische-renovierung-1.jpg', 'alt' => 'Energetische Renovierung München - Neue Farben', 'caption' => 'Energetische Renovierung in München – Frische Farben'],
        ['url' => 'assets/referenzen/energetische-renovierung-2.jpg', 'alt' => 'Energetische Renovierung München - Neue Böden', 'caption' => 'Energetische Renovierung in München – Neue Bodenbeläge'],
        ['url' => 'assets/referenzen/energetische-renovierung-3.jpg', 'alt' => 'Energetische Renovierung München - Erste Dämmung', 'caption' => 'Energetische Renovierung in München – Erste Dämmmaßnahmen']
    ],
    
    'benefits_title' => 'Baubora Vorteile für Ihre energetische Renovierung in München',
    'benefits_description' => 'Frische Optik mit ersten energetischen Verbesserungen – kleine Investition, große Wirkung.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-brush', 'title' => 'Schnelle Umsetzung', 'description' => 'Renovierung in nur 2-4 Wochen in München.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Günstiger als Sanierung', 'description' => 'Sparen Sie bis zu 70% bei Baubora.'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'title' => 'Wenig Schmutz', 'description' => 'Minimale Staubentwicklung & saubere Arbeit.'],
        ['icon' => 'fa-solid fa-palette', 'title' => 'Kostenlose Farbberatung', 'description' => 'Wir finden den perfekten Look für Ihr Haus.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Erste Energieeinsparung', 'description' => 'Kleine Maßnahmen, große Wirkung auf Ihre Nebenkosten.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Für Ihre Sicherheit bei Baubora.']
    ],
    
    'intro_title' => 'Baubora – Ihre energetische Renovierung in München seit über 15 Jahren',
    'intro_text' => 'Eine energetische Renovierung mit Baubora ist die ideale Lösung, wenn Ihr Haus in München technisch in Ordnung ist, aber optisch nicht mehr gefällt. Neue Farben, moderne Oberflächen und erste energetische Verbesserungen – ohne Kosten einer Komplettsanierung. Über 150 Häuser in München renoviert.',
    
    'sub_services_title' => 'Unsere energetischen Renovierungsleistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'title' => 'Wände & Decken streichen', 'description' => 'Frische Farben für Ihr Haus in München. Moderne Farbkonzepte, schimmelresistente Qualität.', 'price' => 'ab 15 €/m²'],
        ['icon' => 'fa-solid fa-border-all', 'title' => 'Neue Bodenbeläge', 'description' => 'Laminat, Vinyl, Parkett – wir verlegen Ihren neuen Boden in München.', 'price' => 'ab 25 €/m²'],
        ['icon' => 'fa-solid fa-fill-drip', 'title' => 'Erste Dämmmaßnahmen', 'description' => 'Kellerdeckendämmung, Rohrisolierung – kleine Maßnahmen mit großer Wirkung.', 'price' => 'ab 40 €/m²'],
        ['icon' => 'fa-solid fa-lightbulb', 'title' => 'LED-Beleuchtung', 'description' => 'Moderne Beleuchtung für Ihr Haus in München – bis zu 80% Energieersparnis.', 'price' => 'ab 500 €']
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Wände streichen'],
        ['icon' => 'fa-solid fa-border-all', 'name' => 'Bodenbeläge'],
        ['icon' => 'fa-solid fa-fill-drip', 'name' => 'Erste Dämmung'],
        ['icon' => 'fa-solid fa-lightbulb', 'name' => 'LED-Beleuchtung'],
        ['icon' => 'fa-solid fa-door-open', 'name' => 'Türen erneuern'],
        ['icon' => 'fa-solid fa-window-maximize', 'name' => 'Fenster abdichten']
    ],
    
    'content_sections' => [
        ['title' => 'Baubora energetische Renovierung – So läuft Ihre Renovierung in München ab', 'text' => 'Ihre energetische Renovierung mit Baubora in nur 2-4 Wochen. Beratung, Materialauswahl, Renovierung, Übergabe – alles aus einer Hand.'],
        ['title' => 'Kleine Maßnahmen, große Wirkung – Energie sparen mit Baubora', 'text' => 'Schon kleine Maßnahmen wie LED-Beleuchtung, Kellerdeckendämmung oder Rohrisolierung reduzieren Ihre Energiekosten. Baubora berät Sie, welche Maßnahmen den größten Effekt erzielen.'],
        ['title' => 'Energetische Renovierung München – Kosten & Nutzen', 'text' => 'Wände streichen: 15-35 €/m², Neue Böden: 25-60 €/m², Erste Dämmung: 40-80 €/m², LED-Beleuchtung: 500-1.500€. Kleine Investition, große Wirkung auf Ihre Nebenkosten.']
    ],
    
    'process_steps' => [
        ['title' => 'Kostenlose Beratung', 'description' => 'Wir besuchen Sie in München, besprechen Wünsche & Budget.'],
        ['title' => 'Materialauswahl', 'description' => 'Gemeinsam wählen wir Farben & Materialien.'],
        ['title' => 'Renovierung', 'description' => 'Wir erneuern Farben, Böden & erste Dämmung.'],
        ['title' => 'Übergabe & Abnahme', 'description' => 'Gemeinsame Abnahme – erst wenn Sie zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre energetische Renovierung mit Baubora in 4 Schritten',
    
    'faqs' => [
        ['question' => 'Wie lange dauert eine energetische Renovierung in München?', 'answer' => 'Bei Baubora 2-4 Wochen. Bei Teilrenovierung 1-2 Wochen.'],
        ['question' => 'Was kostet eine energetische Renovierung in München?', 'answer' => '3.000-15.000€. Baubora erstellt individuelles Festpreisangebot.'],
        ['question' => 'Welche energetischen Verbesserungen sind am effektivsten?', 'answer' => 'LED-Beleuchtung, Kellerdeckendämmung, Rohrisolierung – kleine Investition, große Wirkung. Baubora berät Sie neutral.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur energetischen Renovierung in München',
    
    'cta_title' => 'Ihre energetische Renovierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Frische Optik mit ersten energetischen Verbesserungen.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="energetische-renovierung-page">', $html);
echo $html;
?>