<?php
// sanitaer-heizung-muenchen.php


$serviceData = [
    'slug' => 'sanitaer-heizung-muenchen',
    'short_name' => 'Sanitär & Heizung',
    'title' => 'Sanitär & Heizung München - Modernisierung & Installation | Baubora',
    'description' => 'Professionelle Sanitär- und Heizungsmodernisierung in München. Badrenovierung, Heizungstausch, Wärmepumpe, Fußbodenheizung & mehr.',
    'keywords' => 'Sanitär München, Heizung München, Badrenovierung, Wärmepumpe, Heizungsmodernisierung',
    'og_image' => 'assets/og/sanitaer-heizung.png',
    
    // ✅ HERO FOTO SPECIFIKE PËR SANITÄR & HEIZUNG
    'hero_image' => 'assets/referenzen/Sanitar2.png',
    
    'badge_icon' => 'fa-solid fa-wrench',
    'badge_text' => 'Sanitär & Heizung aus einer Hand',
    'hero_title' => 'Moderne Sanitär- und Heizungstechnik in München',
    'hero_description' => 'Von der Badrenovierung bis zur Wärmepumpe – wir realisieren Ihre Sanitär- und Heizungsprojekte professionell und zuverlässig.',
    
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '24/7', 'label' => 'Notdienst'],
        ['icon' => 'fa-regular fa-smile', 'value' => '400+ Bäder', 'label' => 'Renoviert'],
        ['icon' => 'fa-solid fa-temperature-high', 'value' => '150+ Heizungen', 'label' => 'Modernisiert'],
    ],
    
    'benefits_title' => 'Ihre Vorteile bei Sanitär & Heizung',
    'benefits_description' => 'Fachkompetenz, schnelle Montage und faire Preise – das bieten wir Ihnen.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-truck-fast', 'title' => 'Schnelle Montage', 'description' => 'Wir arbeiten zügig und sauber – minimaler Aufwand für Sie.'],
        ['icon' => 'fa-solid fa-euro-sign', 'title' => 'Faire Preise', 'description' => 'Transparente Kosten und Festpreisgarantie.'],
        ['icon' => 'fa-solid fa-headset', 'title' => '24/7 Notdienst', 'description' => 'Bei Heizungsausfall sind wir sofort für Sie da.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Förderberatung', 'description' => 'BAFA & KfW Förderung für neue Heizungen.'],
    ],
    
    'detailed_services' => [
        ['icon' => 'fa-solid fa-bath', 'name' => 'Badrenovierung / Badsanierung'],
        ['icon' => 'fa-solid fa-faucet', 'name' => 'Sanitärinstallation'],
        ['icon' => 'fa-solid fa-temperature-high', 'name' => 'Heizungsmodernisierung'],
        ['icon' => 'fa-solid fa-solar-panel', 'name' => 'Wärmepumpen'],
        ['icon' => 'fa-solid fa-temperature-high', 'name' => 'Fußbodenheizung'],
        ['icon' => 'fa-solid fa-fire', 'name' => 'Gas-Brennwertheizungen'],
        ['icon' => 'fa-solid fa-tree', 'name' => 'Pelletheizungen'],
        ['icon' => 'fa-solid fa-chart-line', 'name' => 'Hydraulischer Abgleich'],
    ],
    
    'sub_services_title' => 'Unsere Sanitär & Heizungs-Leistungen',
    'sub_services' => [
        ['icon' => 'fa-solid fa-bath', 'title' => 'Badsanierung', 'description' => 'Komplettsanierung Ihres Badezimmers – von Demontage bis Endmontage.', 'price' => 'ab 8.000 €'],
        ['icon' => 'fa-solid fa-wheelchair', 'title' => 'Barrierefreies Bad', 'description' => 'Bodengleiche Dusche, Haltegriffe, bodenebene Dusche.', 'price' => 'ab 12.000 €'],
        ['icon' => 'fa-solid fa-solar-panel', 'title' => 'Wärmepumpe', 'description' => 'Luft-Wasser oder Sole-Wasser – effiziente Heiztechnik.', 'price' => 'ab 18.000 €'],
        ['icon' => 'fa-solid fa-fire', 'title' => 'Gas-Brennwertheizung', 'description' => 'Moderne Gasheizungen mit 98% Wirkungsgrad.', 'price' => 'ab 8.000 €'],
        ['icon' => 'fa-solid fa-temperature-high', 'title' => 'Fußbodenheizung', 'description' => 'Komfortable Wärmeverteilung – ideal für Wärmepumpen.', 'price' => '80-150 €/m²'],
    ],
    
    'process_steps' => [
        ['title' => 'Kostenlose Beratung', 'description' => 'Wir besprechen Ihre Wünsche und den Zustand Ihrer Anlage.'],
        ['title' => 'Vor-Ort-Besichtigung', 'description' => 'Analyse der bestehenden Anlagen und Aufmaß.'],
        ['title' => 'Angebot & Planung', 'description' => 'Sie erhalten ein transparentes Festpreisangebot.'],
        ['title' => 'Demontage', 'description' => 'Fachgerechter Ausbau alter Anlagen.'],
        ['title' => 'Installation', 'description' => 'Professioneller Einbau der neuen Technik.'],
        ['title' => 'Inbetriebnahme & Einweisung', 'description' => 'Wir erklären Ihnen die neue Anlage ausführlich.'],
    ],
    
    'pricing' => [
        ['service' => 'Badsanierung (Standard)', 'price' => '8.000 - 15.000 €', 'details' => '6-8m² mit Standardausstattung'],
        ['service' => 'Badsanierung (Luxus)', 'price' => '18.000 - 35.000 €', 'details' => 'Designbad mit Markenarmaturen'],
        ['service' => 'Wärmepumpe (Luft-Wasser)', 'price' => '18.000 - 35.000 €', 'details' => 'Inkl. Installation, Förderung abziehbar'],
        ['service' => 'Gas-Brennwertheizung', 'price' => '8.000 - 18.000 €', 'details' => 'Komplettaustausch'],
        ['service' => 'Fußbodenheizung', 'price' => '80 - 150 €/m²', 'details' => 'Nass- oder Trockenbausystem'],
    ],
    
    // ✅ GALERI FOTO SPECIFIKE PËR SANITÄR & HEIZUNG
    'gallery_images' => [
        ['url' => 'assets/referenzen/Sanitar.png', 'alt' => 'Badsanierung mit ebenerdiger Dusche München'],
        ['url' => 'assets/referenzen/Sanitar1.png', 'alt' => 'Wärmepumpe Installation Außeneinheit'],
        ['url' => 'assets/referenzen/Sanitar2.png', 'alt' => 'Fußbodenheizung Verlegung im Wohnzimmer'],
  ],
    
    'faqs' => [
        ['question' => 'Wie lange dauert eine Badrenovierung?', 'answer' => 'Eine Standard-Badsanierung dauert ca. 7-14 Tage. Bei aufwendigeren Projekten 2-3 Wochen.'],
        ['question' => 'Was kostet eine neue Heizung?', 'answer' => 'Eine Gas-Brennwertheizung kostet 8.000-18.000 €, eine Wärmepumpe 18.000-35.000 € (jeweils vor Förderung).'],
        ['question' => 'Gibt es Notdienst für Heizungsausfall?', 'answer' => 'Ja! Wir bieten 24/7 Notdienst für Heizungsausfälle und Sanitärprobleme in München.'],
        ['question' => 'Welche Förderung gibt es für Heizungen?', 'answer' => 'BAFA fördert Heizungstausch mit 20-35% (Wärmepumpe 35%, Gas-Hybrid 25%, Biomasse 30%).'],
    ],
    
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Haidhausen', 'Neuhausen'
    ],
];

include 'service-template.php';
?>