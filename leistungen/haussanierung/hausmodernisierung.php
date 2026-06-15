<?php
// haussanierung/hausmodernisierung.php
// Hausmodernisierung München - Smarte Technik

$serviceData = [
    'slug' => 'hausmodernisierung',
    'short_name' => 'Hausmodernisierung',
    'service_type' => 'modernisierung',
    
    'title' => 'Hausmodernisierung München - Smarte Technik | Baubora',
    'description' => '✅ Smart-Home Integration ✅ Energiesparende Technik ✅ Wärmepumpe ✅ Photovoltaik ✅ KfW-Förderung möglich ✅ Bis zu 70% Energieersparnis.',
    'keywords' => 'Hausmodernisierung München, Smart Home Haus München, energiesparende Technik München, Wärmepumpe München, Photovoltaik München, Baubora München',
    
    'og_image' => 'assets/og/hausmodernisierung-og.jpg',
    'hero_image' => 'assets/referenzen/hausmodernisierung-hero.jpg',
    
    'badge_icon' => 'fa-solid fa-microchip',
    'badge_text' => 'Hausmodernisierung München | Smarte Technik',
    'hero_description' => 'Ihr Haus in München verdient moderne Technik. Baubora modernisiert mit Smart-Home, Wärmepumpe, Photovoltaik und energiesparenden Lösungen. Mehr Komfort, weniger Kosten.',
    
    'calculator_link' => '/hausmodernisierung-kostenrechner.php',
    'calculator_text' => 'Hausmodernisierung Kostenrechner',
    
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '15+ Jahre', 'label' => 'Erfahrung München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '200+', 'label' => 'Modernisierte Häuser'],
        ['icon' => 'fa-solid fa-gauge-high', 'value' => '6-12 Wochen', 'label' => 'Modernisierungsdauer'],
        ['icon' => 'fa-solid fa-leaf', 'value' => '-70%', 'label' => 'Energieersparnis'],
        ['icon' => 'fa-solid fa-hand-holding-euro', 'value' => 'bis 55%', 'label' => 'Förderung möglich'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Bewertung']
    ],
    
    'three_links' => [
        'badge_text' => 'Ihr Haus – Drei Wege',
        'title' => '<span>Hausmodernisierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrem perfekten Haus in München. Die Modernisierung bringt moderne Technik und zeitloses Design.',
        'cards' => [
            ['title' => 'Haussanierung', 'url' => '/haussanierung/haussanierung.php', 'icon' => 'fa-solid fa-hammer', 'description' => 'Professionelle Sanierung in München.', 'active' => false, 'delay_class' => 'delay-1'],
            ['title' => 'Hausrenovierung', 'url' => '/haussanierung/hausrenovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Aufwertung in München.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Hausmodernisierung', 'url' => '/haussanierung/hausmodernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen für Ihr Haus in München.', 'active' => true, 'delay_class' => 'delay-3']
        ]
    ],
    
    'gallery_title' => 'Hausmodernisierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Hausmodernisierungen von Baubora in München. Smarte Technik, modernes Design.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/hausmodernisierung-1.jpg', 'alt' => 'Hausmodernisierung München Schwabing - Wärmepumpe', 'caption' => 'Hausmodernisierung in Schwabing – Wärmepumpe & Photovoltaik'],
        ['url' => 'assets/referenzen/hausmodernisierung-2.jpg', 'alt' => 'Hausmodernisierung München Sendling - Smart-Home', 'caption' => 'Hausmodernisierung in Sendling – Smart-Home Steuerung'],
        ['url' => 'assets/referenzen/hausmodernisierung-3.jpg', 'alt' => 'Hausmodernisierung München Bogenhausen - Dämmung', 'caption' => 'Hausmodernisierung in Bogenhausen – Fassadendämmung']
    ],
    
    'benefits_title' => 'Baubora Vorteile für Ihre Hausmodernisierung in München',
    'benefits_description' => 'Wir machen Ihr Haus zukunftssicher – smart, energieeffizient, komfortabel.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-microchip', 'title' => 'Smart-Home', 'description' => 'Steuern Sie Ihr Haus per App – von Baubora.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Energieeffizienz', 'description' => 'Bis zu 70% Energieersparnis in München.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'KfW-Förderung', 'description' => 'Bis zu 55% Förderung für Ihr Haus.'],
        ['icon' => 'fa-solid fa-solar-panel', 'title' => 'Photovoltaik', 'description' => 'Strom aus Sonnenenergie – für Ihr Haus.'],
        ['icon' => 'fa-solid fa-temperature-high', 'title' => 'Wärmepumpe', 'description' => 'Heizen mit Umweltenergie – effizient & umweltfreundlich.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Für Ihre Sicherheit bei Baubora.']
    ],
    
    'intro_title' => 'Baubora – Ihre Hausmodernisierung in München seit über 15 Jahren',
    'intro_text' => 'Eine Hausmodernisierung mit Baubora bringt Ihr Haus in München auf den neuesten technischen Stand. Smart-Home, Wärmepumpe, Photovoltaik, Fassadendämmung – mehr Komfort, weniger Kosten. Über 200 Häuser modernisiert. KfW und BAFA fördern viele Maßnahmen mit bis zu 55% – wir beraten kostenlos.',
    
    'sub_services_title' => 'Unsere Hausmodernisierung Leistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-microchip', 'title' => 'Smart-Home', 'description' => 'Intelligente Steuerung für Ihr Haus in München. Beleuchtung, Heizung, Rollos, Sicherheit per App.', 'price' => 'ab 3.000 €'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Energetische Sanierung', 'description' => 'Fassadendämmung, Dachdämmung, Kellerdeckendämmung – für niedrigere Heizkosten.', 'price' => 'ab 10.000 €'],
        ['icon' => 'fa-solid fa-temperature-high', 'title' => 'Wärmepumpe', 'description' => 'Heizen mit Umweltenergie – Luft-Wasser, Erdwärme oder Grundwasser. KfW-Förderung bis 55%.', 'price' => 'ab 18.000 €'],
        ['icon' => 'fa-solid fa-solar-panel', 'title' => 'Photovoltaik', 'description' => 'Strom aus Sonnenenergie für Ihr Haus in München. Mit Speicher für maximale Unabhängigkeit.', 'price' => 'ab 8.000 €']
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-microchip', 'name' => 'Smart-Home'],
        ['icon' => 'fa-solid fa-leaf', 'name' => 'Energetische Sanierung'],
        ['icon' => 'fa-solid fa-temperature-high', 'name' => 'Wärmepumpe'],
        ['icon' => 'fa-solid fa-solar-panel', 'name' => 'Photovoltaik'],
        ['icon' => 'fa-solid fa-fill-drip', 'name' => 'Fassadendämmung'],
        ['icon' => 'fa-solid fa-home', 'name' => 'Dachdämmung'],
        ['icon' => 'fa-solid fa-window-maximize', 'name' => 'Fenstertausch'],
        ['icon' => 'fa-solid fa-wind', 'name' => 'Lüftungsanlage']
    ],
    
    'content_sections' => [
        ['title' => 'Smart-Home im Haus – Baubora macht Ihr Haus intelligent in München', 'text' => 'Mit Baubora wird Ihr Haus in München intelligent. Steuern Sie Beleuchtung, Heizung, Rollos, Alarmanlage per App. Mehr Komfort, mehr Sicherheit, weniger Energieverbrauch.'],
        ['title' => 'Energie sparen mit Baubora – Bis zu 70% Kostenersparnis in München', 'text' => 'Eine energetische Modernisierung mit Baubora senkt Ihre Energiekosten drastisch. Fassadendämmung: bis zu 30% Einsparung, Wärmepumpe: bis zu 50% Einsparung, Photovoltaik: bis zu 70% Einsparung. KfW fördert mit bis zu 55%.'],
        ['title' => 'Hausmodernisierung München – Kosten, Förderung & Wirtschaftlichkeit', 'text' => 'Fassadendämmung: 10.000-30.000€, Wärmepumpe: 18.000-35.000€, Photovoltaik: 8.000-20.000€, Komplettmodernisierung: 30.000-80.000€. KfW-Förderung bis zu 55% möglich – Amortisation in 8-15 Jahren.']
    ],
    
    'process_steps' => [
        ['title' => 'Kostenlose Energieberatung', 'description' => 'Wir analysieren Ihren Energieverbrauch und Ihre Potenziale.'],
        ['title' => 'Technologieauswahl', 'description' => 'Wir empfehlen die besten Lösungen für Ihr Haus.'],
        ['title' => 'Förderberatung', 'description' => 'KfW- und BAFA-Förderung prüfen & beantragen.'],
        ['title' => 'Modernisierung', 'description' => 'Professionelle Umsetzung – sauber & termingerecht.'],
        ['title' => 'Einweisung & Übergabe', 'description' => 'Wir zeigen Ihnen alle Funktionen im Detail.']
    ],
    
    'process_steps_title' => 'Ihre Hausmodernisierung mit Baubora in 5 Schritten',
    
    'faqs' => [
        ['question' => 'Was kostet eine Hausmodernisierung in München?', 'answer' => '8.000-80.000€. Baubora erstellt individuelles Angebot.'],
        ['question' => 'Gibt es Förderungen für die Hausmodernisierung?', 'answer' => 'Ja, KfW und BAFA fördern mit bis zu 55%. Baubora berät kostenlos.'],
        ['question' => 'Wie lange dauert eine Hausmodernisierung in München?', 'answer' => '6-12 Wochen, abhängig vom Umfang der Maßnahmen.'],
        ['question' => 'Lohnt sich eine Wärmepumpe im Altbau?', 'answer' => 'Ja, mit entsprechender Dämmung und Heizflächen. Baubora prüft Ihr Haus individuell.'],
        ['question' => 'Wie hoch ist die Förderung für eine Wärmepumpe?', 'answer' => 'Bis zu 55% (35% Basis + 20% Geschwindigkeitsbonus). Baubora hilft bei der Antragstellung.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Hausmodernisierung in München',
    
    'cta_title' => 'Ihre Hausmodernisierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Mehr Komfort, weniger Kosten für Ihr Haus. KfW-Förderung bis zu 55% möglich.',
    'cta_button' => 'Kostenlose Beratung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="hausmodernisierung-page">', $html);
echo $html;
?>