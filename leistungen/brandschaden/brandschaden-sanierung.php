<?php
// brandschaden/brandschaden-sanierung.php
// Brandschaden Sanierung München - Professionelle Sanierung nach Brand

$serviceData = [
    'slug' => 'brandschaden-sanierung',
    'short_name' => 'Brandschaden Sanierung',
    'service_type' => 'sanierung',
    
    // SEO
    'title' => 'Brandschaden Sanierung München - 24h Notdienst | Baubora',
    'description' => '✅ Professionelle Brandschaden Sanierung in München ✅ 24h Notdienst ✅ Rußentfernung ✅ Geruchsbeseitigung ✅ Brandreinigung ✅ Versicherungsabwicklung.',
    'keywords' => 'Brandschaden Sanierung München, Brandschaden München, Rußentfernung München, Brandgeruch beseitigen München, Brandreinigung München, 24h Notdienst München, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/brandschaden-og.jpg',
    'hero_image' => 'assets/referenzen/brandschaden-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-fire-extinguisher',
    'badge_text' => 'Brandschaden Sanierung | 24h Notdienst München',
    'hero_description' => 'Ein Brand hinterlässt nicht nur sichtbare Schäden, sondern auch unsichtbare Rußpartikel und anhaltende Gerüche. Wir sanieren Ihre Räume professionell – von der Rußentfernung bis zur Geruchsbeseitigung. 24h Notdienst in München. Über 200 erfolgreich sanierte Brandschäden.',
    
    // Calculator
    'calculator_link' => '/brandschaden-kostenrechner.php',
    'calculator_text' => 'Brandschaden Kostenrechner',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '24/7', 'label' => 'Notdienst München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '200+', 'label' => 'Sanierte Brandschäden'],
        ['icon' => 'fa-solid fa-bolt', 'value' => '1-4 Std.', 'label' => 'Reaktionszeit'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'value' => 'Versicherung', 'label' => 'Abwicklung'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihr Brandschaden – Drei Wege',
        'title' => '<span>Brandschaden Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zur Behebung Ihres Brandschadens in München. Ob Sanierung, Renovierung oder Modernisierung – wir helfen Ihnen schnell und professionell mit 24h Notdienst.',
        'cards' => [
            ['title' => 'Brandschaden Sanierung', 'url' => '/brandschaden/brandschaden-sanierung.php', 'icon' => 'fa-solid fa-fire-extinguisher', 'description' => 'Professionelle Brandschaden Sanierung – Rußentfernung, Geruchsbeseitigung, Brandreinigung, Wiederaufbau. Für eine vollständige Wiederherstellung.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Brandschaden Renovierung', 'url' => '/brandschaden/brandschaden-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Wiederherstellung – Putzreparatur, Malerarbeiten, neue Bodenbeläge, Renovierung nach dem Brandschaden.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Brandschaden Modernisierung', 'url' => '/brandschaden/brandschaden-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Präventive Modernisierung – Rauchmelder, Brandschutzsysteme, feuerfeste Materialien für mehr Sicherheit.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Brandschaden Sanierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche Brandschaden Sanierungen von Baubora in München.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/brandschaden-1.jpg', 'alt' => 'Brandschaden Sanierung München', 'caption' => 'Brandschaden Sanierung in München – Vorher/Nachher'],
        ['url' => 'assets/referenzen/brandschaden-2.jpg', 'alt' => 'Rußentfernung nach Brand München', 'caption' => 'Rußentfernung in München – Professionelle Reinigung'],
        ['url' => 'assets/referenzen/brandschaden-3.jpg', 'alt' => 'Geruchsbeseitigung mit Ozon München', 'caption' => 'Geruchsbeseitigung in München – Ozonbehandlung']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile bei der Brandschaden Sanierung in München',
    'benefits_description' => 'Wir kümmern uns um alle Schritte – von der Sicherung bis zur vollständigen Wiederherstellung.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-shield-alt', 'title' => 'Sofortmaßnahmen', 'description' => 'Sicherung des Gebäudes und Schadensbegrenzung – schnelle Reaktion in München.'],
        ['icon' => 'fa-solid fa-wind', 'title' => 'Rußentfernung', 'description' => 'Professionelle Entfernung von Ruß und Brandrückständen – gesundheitlich unbedenklich.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Geruchsbeseitigung', 'description' => 'Ozonbehandlung und Neutralisation von Brandgeruch – dauerhaft und effektiv.'],
        ['icon' => 'fa-solid fa-file-signature', 'title' => 'Versicherungsabwicklung', 'description' => 'Unterstützung bei der Schadensmeldung und Abwicklung – wir kümmern uns um alles.'],
        ['icon' => 'fa-solid fa-biohazard', 'title' => 'Schadstoffentsorgung', 'description' => 'Fachgerechte Entsorgung von Brandrückständen und kontaminierten Materialien.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre Brandschaden Sanierung in München mit 24h Notdienst',
    'intro_text' => 'Ein Brand ist eine der traumatischsten Erfahrungen für Haus- und Wohnungsbesitzer in München. Doch nicht nur die Flammen selbst verursachen Schäden – auch Ruß, Löschwasser und anhaltende Brandgerüche können Ihre Immobilie massiv beeinträchtigen. Eine professionelle Brandschaden Sanierung stellt nicht nur die Bausubstanz wieder her, sondern schützt auch Ihre Gesundheit vor den giftigen Rückständen. BAUBORA ist Ihr 24h Notdienst in München für Brandschäden aller Art. Über 200 erfolgreich sanierte Brandschäden.',
    
    // Sub Services
    'sub_services_title' => 'Unsere Brandschaden Sanierungsleistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-wind', 'title' => 'Rußentfernung', 'description' => 'Professionelle Rußentfernung mit Trockenreinigung, Nassreinigung, chemischer Reinigung oder Trockeneisstrahlen. Gesundheitsschutz für Ihre Familie.', 'price' => '50 – 150 €/m²'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Geruchsbeseitigung', 'description' => 'Ozonbehandlung, thermische Nebelung, Aktivkohlefilter oder Hydrolyse – dauerhafte Neutralisation von Brandgeruch.', 'price' => '200 – 800 €/Raum'],
        ['icon' => 'fa-solid fa-biohazard', 'title' => 'Schadstoffentsorgung', 'description' => 'Fachgerechte Entsorgung von verbrannten Baustoffen, rußbelasteten Gegenständen, asbesthaltigen Materialien und kontaminierten Textilien.', 'price' => 'nach Aufwand'],
        ['icon' => 'fa-solid fa-hard-hat', 'title' => 'Statische Sanierung', 'description' => 'Bei größeren Bränden: Statische Prüfung, Austausch beschädigter Balken, Betonsanierung, Verstärkung geschwächter Bauteile.', 'price' => 'nach Aufwand']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-wind', 'name' => 'Rußentfernung'],
        ['icon' => 'fa-solid fa-leaf', 'name' => 'Geruchsbeseitigung'],
        ['icon' => 'fa-solid fa-brush', 'name' => 'Brandreinigung'],
        ['icon' => 'fa-solid fa-tshirt', 'name' => 'Textilreinigung'],
        ['icon' => 'fa-solid fa-biohazard', 'name' => 'Schadstoffentsorgung'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Renovierung nach Brand'],
        ['icon' => 'fa-solid fa-hard-hat', 'name' => 'Statische Sanierung'],
        ['icon' => 'fa-solid fa-file-signature', 'name' => 'Versicherungsabwicklung']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Sofortmaßnahmen nach einem Brand in München', 'text' => 'Nach dem Brand und Freigabe durch die Feuerwehr: Schäden fotografieren (für Versicherung), lüften (aber Durchzug vermeiden), rußverschmutzte Oberflächen nicht berühren (gesundheitsschädlich), nicht beschädigte Gegenstände abdecken, Baubora 24h Notruf wählen.'],
        ['title' => 'Unser professioneller Sanierungsprozess bei Brandschäden', 'text' => 'Schadensaufnahme & Dokumentation, Sicherung des Gebäudes, Grobreinigung, Rußentfernung, Geruchsbeseitigung (Ozon), Trocknung von Löschwasser, Wiederaufbau – alles aus einer Hand.'],
        ['title' => 'Warum eine professionelle Brandschaden Sanierung entscheidend ist', 'text' => 'Rußpartikel sind gesundheitsschädlich (krebserregend) und setzen sich tief in Wände, Böden und Möbel fest. Brandgeruch ist ohne professionelle Geräte kaum zu beseitigen. Löschwasser kann zu Schimmel führen. Baubora setzt auf Spezialverfahren für Ihre Sicherheit.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Notruf & Soforteinsatz', 'description' => 'Wir kommen schnellstmöglich vor Ort und sichern den Schaden – 1-4 Stunden Reaktionszeit.'],
        ['title' => 'Schadensaufnahme', 'description' => 'Dokumentation für die Versicherung – detailliert und professionell.'],
        ['title' => 'Rußentfernung', 'description' => 'Professionelle Reinigung aller Oberflächen mit Spezialgeräten.'],
        ['title' => 'Geruchsbeseitigung', 'description' => 'Ozonbehandlung und Neutralisation von Brandgeruch.'],
        ['title' => 'Trocknung', 'description' => 'Bei Löschwasserschäden – mit Hochleistungstrocknern.'],
        ['title' => 'Wiederaufbau', 'description' => 'Renovierung und Instandsetzung – alles aus einer Hand.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie 100% zufrieden sind.']
    ],
    
    'process_steps_title' => 'Ihre Brandschaden Sanierung mit Baubora in 7 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie lange dauert eine Brandschaden Sanierung in München?', 'answer' => 'Brandreinigung mit Geruchsbeseitigung: 1-3 Tage. Umfangreiche Sanierung mit Wiederaufbau: mehrere Wochen. Baubora erstellt realistischen Zeitplan.'],
        ['question' => 'Wer zahlt die Brandschaden Sanierung in München?', 'answer' => 'Gebäudeversicherung übernimmt die Sanierung von Brandschäden, Hausratversicherung für beschädigte Gegenstände. Baubora hilft bei der Abwicklung.'],
        ['question' => 'Wie wird Brandgeruch beseitigt?', 'answer' => 'Ozonbehandlung (oxidiert Geruchsmoleküle), thermische Nebelung oder Aktivkohlefilter. Baubora wählt das optimale Verfahren.'],
        ['question' => 'Ist Ruß gesundheitsschädlich?', 'answer' => 'Ja, Ruß enthält krebserregende Stoffe (PAK). Deshalb ist professionelle Rußentfernung mit Schutzausrüstung wichtig.'],
        ['question' => 'Kann ich die Reinigung nach einem Brand selbst durchführen?', 'answer' => 'Baubora rät dringend davon ab. Rußpartikel sind gesundheitsgefährdend und ohne Spezialgeräte nicht vollständig entfernbar.'],
        ['question' => 'Übernehmen Sie auch die Koordination mit der Versicherung?', 'answer' => 'Ja, Baubora übernimmt die komplette Kommunikation mit Ihrer Versicherung – von der Schadensmeldung bis zur Abrechnung.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur Brandschaden Sanierung in München',
    
    // CTA
    'cta_title' => 'Brandschaden in München? Wir helfen sofort!',
    'cta_text' => 'Rufen Sie uns an – unser 24h Notdienst ist sofort für Sie da. Wir kümmern uns um die professionelle Sanierung Ihres Brandschadens und übernehmen die Abwicklung mit Ihrer Versicherung. Über 200 erfolgreich sanierte Brandschäden in München.',
    'cta_button' => 'Notruf: Jetzt anrufen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="brandschaden-sanierung-page">', $html);
echo $html;
?>