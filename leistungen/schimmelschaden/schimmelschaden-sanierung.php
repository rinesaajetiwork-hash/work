<?php
// schimmelschaden/schimmelschaden-sanierung.php
// Schimmelschaden Sanierung München - Professionelle Schimmelentfernung

$serviceData = [
    'slug' => 'schimmelschaden-sanierung',
    'short_name' => 'Schimmelschaden Sanierung',
    'service_type' => 'sanierung',
    
    // SEO
    'title' => 'Schimmelschaden Sanierung München - Professionelle Schimmelentfernung | Baubora',
    'description' => '✅ Professionelle Schimmelschaden Sanierung in München ✅ Schimmelentfernung ✅ Ursachenbeseitigung ✅ Gesundes Wohnklima ✅ 800+ sanierte Schäden.',
    'keywords' => 'Schimmelschaden Sanierung München, Schimmelentfernung München, Schimmelbekämpfung, Schimmelsanierung München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/schimmelschaden-og.jpg',
    'hero_image' => 'assets/referenzen/schimmelschaden-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-biohazard',
    'badge_text' => 'Schimmelschaden Sanierung | Seit 2010 Ihr Partner',
    'hero_description' => 'Schimmel in der Wohnung ist nicht nur unschön, sondern auch gesundheitsgefährdend. Wir entfernen Schimmel fachgerecht und beseitigen die Ursachen dauerhaft. Über 800 erfolgreich sanierte Schimmelschäden in München.',
    
    // Calculator
    'calculator_link' => '/schimmelschaden-kostenrechner.php',
    'calculator_text' => 'Schimmelsanierung Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-smile', 'value' => '800+', 'label' => 'Sanierte Schäden'],
        ['icon' => 'fa-solid fa-microscope', 'value' => '100%', 'label' => 'Ursachenbeseitigung'],
        ['icon' => 'fa-solid fa-shield-alt', 'value' => '5 Jahre', 'label' => 'Garantie'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'value' => 'Gesundheit', 'label' => 'Ihrer Familie'],
        ['icon' => 'fa-solid fa-leaf', 'value' => 'Nachhaltig', 'label' => 'Lösungen'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihr Schimmelschaden – Drei Wege',
        'title' => '<span>Schimmelschaden Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zur Behebung Ihres Schimmelschadens in München. Wir entfernen Schimmel fachgerecht und beseitigen die Ursachen dauerhaft – für ein gesundes Wohnklima.',
        'cards' => [
            ['title' => 'Schimmelschaden Sanierung', 'url' => '/schimmelschaden/schimmelschaden-sanierung.php', 'icon' => 'fa-solid fa-biohazard', 'description' => 'Professionelle Schimmelsanierung – Schimmelentfernung, Ursachenanalyse, Sanierung von Schimmelschäden. Für ein gesundes Wohnklima.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Schimmelschaden Renovierung', 'url' => '/schimmelschaden/schimmelschaden-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Wiederherstellung – Putzreparatur, Malerarbeiten, neue Oberflächen nach der Schimmelentfernung.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Schimmelschaden Modernisierung', 'url' => '/schimmelschaden/schimmelschaden-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Präventive Modernisierung – Lüftungssysteme, Feuchtigkeitssensoren, Anti-Schimmel-Beschichtungen für mehr Sicherheit.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Schimmelsanierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Schimmelsanierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/schimmelschaden-1.jpg', 'alt' => 'Schimmelentfernung vorher nachher München', 'caption' => 'Schimmelentfernung in München – Vorher/Nachher'],
        ['url' => 'assets/referenzen/schimmelschaden-2.jpg', 'alt' => 'Schimmelsanierung im Bad München', 'caption' => 'Schimmelsanierung in München – Badezimmer'],
        ['url' => 'assets/referenzen/schimmelschaden-3.jpg', 'alt' => 'Thermografie bei Schimmelanalyse München', 'caption' => 'Schimmelanalyse in München – Thermografie zur Ursachenfindung']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile bei der Schimmelsanierung in München',
    'benefits_description' => 'Wir bekämpfen nicht nur den Schimmel, sondern beseitigen auch die Ursachen für ein dauerhaft schimmelfreies Zuhause.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-microscope', 'title' => 'Ursachenanalyse', 'description' => 'Präzise Analyse der Schimmelursachen (Feuchtigkeit, Lüftung, Bauschäden) – professionell und gründlich.'],
        ['icon' => 'fa-solid fa-biohazard', 'title' => 'Fachgerechte Entfernung', 'description' => 'Professionelle Schimmelentfernung mit Spezialgeräten und Schutzausrüstung – sicher für Sie und Ihre Familie.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Nachhaltige Lösung', 'description' => 'Ursachenbeseitigung für dauerhaften Erfolg – kein wiederkehrender Schimmel.'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'title' => 'Gesundheitsschutz', 'description' => 'Schutz Ihrer Familie vor gesundheitlichen Risiken durch Schimmel – Allergien, Asthma, Atemwegserkrankungen.'],
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Wertsteigerung', 'description' => 'Eine schimmelfreie Immobilie steigert den Marktwert und die Attraktivität.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Schimmelsanierung in München seit über 15 Jahren',
    'intro_text' => 'Schimmel in der Wohnung ist nicht nur ein optisches Problem – er stellt eine ernsthafte Gesundheitsgefahr dar. Schimmelsporen können Allergien, Asthma und andere Atemwegserkrankungen auslösen oder verschlimmern. Besonders gefährdet sind Kinder, ältere Menschen und Personen mit geschwächtem Immunsystem. Gleichzeitig greift Schimmel die Bausubstanz an und kann langfristig zu massiven Bauschäden führen. BAUBORA ist Ihr Partner für professionelle Schimmelsanierung in München mit über 800 erfolgreich sanierten Fällen.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Schimmelsanierungsleistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-microscope', 'title' => 'Schimmelanalyse', 'description' => 'Professionelle Schimmelanalyse: Sichtprüfung, Feuchtemessung, Abklatschproben, Raumluftmessung, Thermografie. Genaue Identifikation der Schimmelart und Ursachen.', 'price' => '150 – 400 €'],
        ['icon' => 'fa-solid fa-biohazard', 'title' => 'Schimmelentfernung', 'description' => 'Fachgerechte Schimmelentfernung: mechanisch, chemisch, thermisch oder mit Trockeneisstrahlen. Schutzausrüstung für Ihre Sicherheit.', 'price' => '80 – 250 €/m²'],
        ['icon' => 'fa-solid fa-fan', 'title' => 'Raumluftreinigung', 'description' => 'HEPA-Filter, UV-C-Licht, Luftwäscher, Aktivkohlefilter – Entfernung von Schimmelsporen und Gerüchen aus der Raumluft.', 'price' => '200 – 500 €'],
        ['icon' => 'fa-solid fa-water', 'title' => 'Feuchtigkeitsmessung', 'description' => 'Kapazitive Feuchtemessung, Widerstandsmessung, CM-Messung, Thermografie – präzise Bestimmung der Feuchtigkeit in Wänden und Böden.', 'price' => '100 – 300 €']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-microscope', 'name' => 'Schimmelanalyse'],
        ['icon' => 'fa-solid fa-biohazard', 'name' => 'Schimmelentfernung'],
        ['icon' => 'fa-solid fa-fan', 'name' => 'Raumluftreinigung'],
        ['icon' => 'fa-solid fa-water', 'name' => 'Feuchtigkeitsmessung'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Renovierung nach Schimmel'],
        ['icon' => 'fa-solid fa-house-flood', 'name' => 'Schimmelprävention'],
        ['icon' => 'fa-solid fa-file-signature', 'name' => 'Gutachten & Dokumentation'],
        ['icon' => 'fa-solid fa-hand-sparkles', 'name' => 'Sanierung von Folgeschäden']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Typische Ursachen für Schimmel in der Wohnung in München', 'text' => 'Schimmel entsteht immer dort, wo Feuchtigkeit auf unzureichend belüftete oder baulich ungünstige Bedingungen trifft.', 'items' => [
            'Unzureichendes Lüftungsverhalten (besonders in Schlafzimmern und Bädern)',
            'Bauliche Mängel (Wärmebrücken, unzureichende Dämmung)',
            'Wasserschäden (Rohrbruch, undichte Stelle, eindringende Feuchtigkeit)',
            'Kondenswasser an kalten Außenwänden oder Fenstern',
            'Aufsteigende Feuchtigkeit aus dem Keller',
            'Falsches Heizverhalten (zu niedrige Raumtemperaturen)'
        ]],
        ['title' => 'Unser Schimmelsanierungs-Prozess in München', 'text' => 'Schadensanalyse & Ursachenforschung, Einkapselung des Arbeitsbereichs, fachgerechte Entfernung des Schimmels, Behandlung mit Schutzmitteln, Beseitigung der Ursachen, erneute Messung zur Erfolgskontrolle, Renovierung und Wiederherstellung.'],
        ['title' => 'Warum eine professionelle Schimmelsanierung entscheidend ist', 'text' => 'Wer Schimmel einfach überstreicht oder mit Hausmitteln behandelt, riskiert eine Ausbreitung der Sporen und gesundheitliche Schäden. Zudem wird die Ursache nicht beseitigt, sodass der Schimmel immer wieder kommt. Baubora setzt auf professionelle Analyse, fachgerechte Entfernung mit Schutzausrüstung und dauerhafte Ursachenbeseitigung.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Schadensanalyse', 'description' => 'Wir analysieren die Art und Ursache des Schimmels – mit modernster Messtechnik.'],
        ['title' => 'Angebot & Konzept', 'description' => 'Sie erhalten ein detailliertes Sanierungskonzept mit Festpreisgarantie.'],
        ['title' => 'Abschottung', 'description' => 'Wir schotten den Arbeitsbereich ab – kein Sporenflug in andere Räume.'],
        ['title' => 'Schimmelentfernung', 'description' => 'Fachgerechte Entfernung mit Spezialmethoden und Schutzausrüstung.'],
        ['title' => 'Ursachenbeseitigung', 'description' => 'Dauerhafte Lösung durch Behebung der Ursachen – kein wiederkehrender Schimmel.'],
        ['title' => 'Erfolgskontrolle', 'description' => 'Messung der Raumluft und Oberflächen auf Schimmelfreiheit – dokumentiert.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie 100% zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Schimmelsanierung mit Baubora in 7 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Ist Schimmel immer gesundheitsschädlich?', 'answer' => 'Nicht jeder Schimmel ist gleich gefährlich, aber grundsätzlich sollten Sie Schimmel immer professionell entfernen lassen. Besonders schwarzer Schimmel (Aspergillus niger) kann starke gesundheitliche Beschwerden auslösen. Baubora analysiert die Schimmelart.'],
        ['question' => 'Kann ich Schimmel selbst entfernen?', 'answer' => 'Kleine Schimmelflecken (bis 0,5 m²) können Sie mit Alkohol (70-80%) selbst entfernen. Bei größeren Flächen, wiederkehrendem Schimmel oder gesundheitlichen Beschwerden sollten Sie einen Fachbetrieb beauftragen. Baubora berät kostenlos.'],
        ['question' => 'Was kostet eine Schimmelsanierung in München?', 'answer' => 'Kleinere Flächen (bis 5 m²): 500-1.500 €. Großflächiger Befall oder bauliche Ursachen: mehrere tausend Euro. Baubora erstellt transparentes Festpreisangebot.'],
        ['question' => 'Wie lange dauert eine Schimmelsanierung in München?', 'answer' => 'Einfache Schimmelentfernung: 1-2 Tage. Umfangreiche Sanierung mit Ursachenbeseitigung: mehrere Wochen. Baubora erstellt realistischen Zeitplan.'],
        ['question' => 'Übernimmt die Versicherung die Kosten für Schimmelsanierung?', 'answer' => 'Bei Schimmel durch versicherten Wasserschaden (Rohrbruch) übernimmt die Gebäudeversicherung. Bei baulichen Mängeln oder falschem Lüftungsverhalten zahlen Sie selbst. Baubora hilft bei der Klärung.'],
        ['question' => 'Wie beuge ich Schimmel vor?', 'answer' => 'Richtig lüften (Stoßlüften 3-4x täglich 5-10 Minuten), ausreichend heizen (mindestens 18°C), Feuchtigkeitsquellen reduzieren, Raumtemperatur nicht zu stark absenken. Baubora berät individuell.'],
        ['question' => 'Sanieren Sie auch Schimmel in Münchner Altbauten?', 'answer' => 'Ja, Baubora hat Erfahrung mit Schimmelsanierungen in Altbauten in Schwabing, Maxvorstadt, Haidhausen, Au, Lehel, Sendling, Giesing.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Schimmelsanierung in München',
    
    // CTA
    'cta_title' => 'Schimmel in München entdeckt? Handeln Sie jetzt!',
    'cta_text' => 'Schimmel ist nicht nur unschön, sondern gefährdet Ihre Gesundheit. Wir entfernen Schimmel fachgerecht und beseitigen die Ursachen dauerhaft. Über 800 erfolgreich sanierte Schimmelschäden in München. Kostenlose Erstberatung!',
    'cta_button' => 'Jetzt Schimmel sanieren lassen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="schimmelschaden-sanierung-page">', $html);
echo $html;
?>