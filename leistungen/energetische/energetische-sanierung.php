<?php
// energetische/energetische-sanierung.php
// Energetische Sanierung München - Professionelle Sanierung

$serviceData = [
    'slug' => 'energetische-sanierung',
    'short_name' => 'Energetische Sanierung',
    'service_type' => 'sanierung', // sanierung, renovierung, modernisierung
    
    // SEO
    'title' => 'Energetische Sanierung München - Energieeffizienz steigern | Baubora',
    'description' => '✅ Professionelle energetische Sanierung in München ✅ Dämmung ✅ Fenstertausch ✅ Heizungsoptimierung ✅ Bis zu 70% Energieersparnis ✅ Bis zu 55% Förderung durch KfW & BAFA.',
    'keywords' => 'Energetische Sanierung München, Energieeffizienz, Wärmedämmung, Wärmepumpe, KfW Förderung, BAFA Förderung, Baubora München',
    
    // Bilder
    'og_image' => 'assets/og/energetische-sanierung-og.jpg',
    'hero_image' => 'assets/referenzen/energetische-sanierung-hero.jpg',
    
    // Hero
    'badge_icon' => 'fa-solid fa-leaf',
    'badge_text' => 'Energetische Sanierung München | Seit 2010 Ihr Partner',
    'hero_description' => 'Senken Sie Ihre Energiekosten nachhaltig mit moderner Dämmung, neuen Fenstern und effizienten Heizsystemen – mit bis zu 55% Förderung durch KfW & BAFA. Über 100 zufriedene Kunden in München vertrauen uns.',
    
    // Calculator
    'calculator_link' => '/energetische-sanierung-kostenrechner.php',
    'calculator_text' => 'Energieberatung anfragen',
    
    // Stats
    'stats' => [
        ['icon' => 'fa-solid fa-chart-line', 'value' => 'bis 70%', 'label' => 'Energieersparnis'],
        ['icon' => 'fa-solid fa-hand-holding-euro', 'value' => 'bis 55%', 'label' => 'Förderung möglich'],
        ['icon' => 'fa-solid fa-house-circle-check', 'value' => '100+', 'label' => 'Sanierte Gebäude'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-euro-sign', 'value' => '-30%', 'label' => 'Heizkostenersparnis'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],
    
    // ============ 3 LINKS ============
    'three_links' => [
        'badge_text' => 'Ihr Haus – Drei Wege',
        'title' => '<span>Energetische Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Baubora bietet Ihnen drei Wege zu Ihrem energieeffizienten Haus in München. Ob Sanierung, Renovierung oder Modernisierung – wir finden die optimale Lösung mit maximaler Förderung.',
        'cards' => [
            ['title' => 'Energetische Sanierung', 'url' => '/energetische/energetische-sanierung.php', 'icon' => 'fa-solid fa-leaf', 'description' => 'Professionelle energetische Sanierung in München – Dämmung, Fenstertausch, Heizungsoptimierung für maximale Energieeffizienz.', 'active' => true, 'delay_class' => 'delay-1'],
            ['title' => 'Energetische Renovierung', 'url' => '/energetische/energetische-renovierung.php', 'icon' => 'fa-solid fa-brush', 'description' => 'Optische Auffrischung mit energetischen Aspekten – neue Farben, moderne Oberflächen und erste Dämmmaßnahmen.', 'active' => false, 'delay_class' => 'delay-2'],
            ['title' => 'Energetische Modernisierung', 'url' => '/energetische/energetische-modernisierung.php', 'icon' => 'fa-solid fa-microchip', 'description' => 'Moderne Lösungen – Wärmepumpe, Smart-Home, Photovoltaik, Lüftungsanlage mit Wärmerückgewinnung.', 'active' => false, 'delay_class' => 'delay-3']
        ]
    ],
    
    // Gallery
    'gallery_title' => 'Energetische Sanierung München – Unsere Referenzen',
    'gallery_description' => 'Erfolgreiche energetische Sanierungen von Baubora in München. Bis zu 70% Energieersparnis.',
    'gallery_images' => [
        ['url' => 'assets/referenzen/energetische-sanierung-1.jpg', 'alt' => 'Energetische Sanierung München - Fassadendämmung', 'caption' => 'Energetische Sanierung in München – Fassadendämmung mit WDVS'],
        ['url' => 'assets/referenzen/energetische-sanierung-2.jpg', 'alt' => 'Wärmepumpe Installation München', 'caption' => 'Wärmepumpen-Installation in München – Moderne Heiztechnik'],
        ['url' => 'assets/referenzen/energetische-sanierung-3.jpg', 'alt' => 'Fenstertausch München - 3-fach Verglasung', 'caption' => 'Fenstertausch in München – 3-fach Wärmeschutzverglasung']
    ],
    
    // Benefits
    'benefits_title' => 'Baubora Vorteile für Ihre energetische Sanierung in München',
    'benefits_description' => 'Investieren Sie in die Zukunft Ihres Hauses – mit hoher Förderung und langfristiger Ersparnis.',
    
    'benefits' => [
        ['icon' => 'fa-solid fa-chart-line', 'title' => 'Geringere Heizkosten', 'description' => 'Sparen Sie bis zu 70% Ihrer Energiekosten durch professionelle Sanierung.'],
        ['icon' => 'fa-solid fa-building-columns', 'title' => 'KfW & BAFA Förderung', 'description' => 'Zuschüsse bis zu 55% für Energieeffizienzmaßnahmen durch KfW und BAFA.'],
        ['icon' => 'fa-solid fa-chart-simple', 'title' => 'Wertsteigerung', 'description' => 'Steigern Sie den Wert Ihrer Immobilie in München nachhaltig.'],
        ['icon' => 'fa-solid fa-earth-europe', 'title' => 'Klimaschutz', 'description' => 'Reduzieren Sie Ihren CO2-Fußabdruck aktiv mit Baubora.'],
        ['icon' => 'fa-solid fa-hand-holding-usd', 'title' => 'Förderberatung', 'description' => 'Wir prüfen alle Fördermöglichkeiten und kümmern uns um die Antragstellung.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],
    
    // Intro Text
    'intro_title' => 'Baubora – Ihre energetische Sanierung in München seit über 15 Jahren',
    'intro_text' => 'Eine energetische Sanierung mit Baubora in München senkt Ihre Heizkosten nachhaltig und steigert den Wert Ihrer Immobilie. Wir analysieren Ihren Energieverbrauch, erstellen einen individuellen Sanierungsfahrplan (iSFP) und setzen alle Maßnahmen professionell um – mit bis zu 55% Förderung durch KfW & BAFA. Über 100 zufriedene Kunden vertrauen uns.',
    
    // Sub Services
    'sub_services_title' => 'Unsere energetischen Sanierungsleistungen in München',
    'sub_services' => [
        ['icon' => 'fa-solid fa-fill-drip', 'title' => 'Fassadendämmung (WDVS)', 'description' => 'Wärmedämmverbundsystem – die effektivste Außendämmung. Reduziert Heizkosten um bis zu 30%. BAFA-Förderung bis 20% + iSFP-Bonus 5%.', 'price' => '120 – 250 €/m²'],
        ['icon' => 'fa-solid fa-home', 'title' => 'Dachdämmung', 'description' => 'Wärme steigt nach oben – eine professionelle Dachdämmung schließt Energieverluste zuverlässig. BAFA-Förderung bis 20% + iSFP-Bonus 5%.', 'price' => '80 – 150 €/m²'],
        ['icon' => 'fa-solid fa-window-maximize', 'title' => 'Fenstertausch', 'description' => '3-fach Wärmeschutzverglasung – reduziert Wärmeverluste drastisch. BAFA-Förderung bis 20% + iSFP-Bonus 5%.', 'price' => '500 – 800 €/Fenster'],
        ['icon' => 'fa-solid fa-temperature-high', 'title' => 'Wärmepumpe', 'description' => 'Heizen mit Umweltenergie aus Luft, Erde oder Grundwasser. KfW-Förderung bis zu 55% (35% Basis + 20% Geschwindigkeitsbonus).', 'price' => '18.000 – 35.000 €']
    ],
    
    // Detailed Services
    'detailed_services' => [
        ['icon' => 'fa-solid fa-fill-drip', 'name' => 'Fassadendämmung'],
        ['icon' => 'fa-solid fa-home', 'name' => 'Dachdämmung'],
        ['icon' => 'fa-solid fa-window-maximize', 'name' => 'Fenstertausch'],
        ['icon' => 'fa-solid fa-temperature-high', 'name' => 'Wärmepumpe'],
        ['icon' => 'fa-solid fa-wind', 'name' => 'Lüftungsanlage'],
        ['icon' => 'fa-solid fa-solar-panel', 'name' => 'Solarthermie'],
        ['icon' => 'fa-solid fa-droplet', 'name' => 'Kellerdeckendämmung'],
        ['icon' => 'fa-solid fa-file-signature', 'name' => 'Förderberatung']
    ],
    
    // Content Sections
    'content_sections' => [
        ['title' => 'Baubora energetische Sanierung – So läuft Ihre Sanierung in München ab', 'text' => 'Ihre energetische Sanierung mit Baubora in München: Energieberatung, Fördercheck, iSFP-Erstellung, Maßnahmenplan, Umsetzung, Förderabwicklung, Energieausweis – alles aus einer Hand.'],
        ['title' => 'Welche Förderungen gibt es für die energetische Sanierung in München?', 'text' => 'KfW fördert Energieeffizienzhäuser mit 15-25%, BAFA fördert Einzelmaßnahmen mit 20-35%. Mit iSFP erhalten Sie zusätzlich 5% Bonus. Kombination mehrerer Maßnahmen kann zu Zuschüssen über 55% führen. Baubora berät kostenlos.'],
        ['title' => 'Lohnt sich eine energetische Sanierung in München finanziell?', 'text' => 'Ja! Amortisationszeit 5-15 Jahre. Fassadendämmung spart 20-30% Heizkosten, Fenstertausch 15-20%, Wärmepumpe bis zu 50% im Vergleich zu Ölheizung. Plus hohe Förderungen und Wertsteigerung.'],
        ['title' => 'Baubora – Ihr Partner für energetische Sanierung in München', 'text' => 'Baubora steht für Qualität, Transparenz und maximale Förderung. Über 15 Jahre Erfahrung, 100+ sanierte Gebäude, Festpreisgarantie – überzeugen Sie sich selbst.']
    ],
    
    // Process Steps
    'process_steps' => [
        ['title' => 'Energieberatung', 'description' => 'Analyse Ihres aktuellen Energieverbrauchs und Potenziale.'],
        ['title' => 'Fördercheck', 'description' => 'Prüfung aller KfW- und BAFA-Fördermöglichkeiten.'],
        ['title' => 'Maßnahmenplan', 'description' => 'Individueller Sanierungsfahrplan (iSFP) für maximale Effizienz.'],
        ['title' => 'Umsetzung', 'description' => 'Professionelle Durchführung aller Maßnahmen – aus einer Hand.'],
        ['title' => 'Förderabwicklung', 'description' => 'Wir kümmern uns um die komplette Förderabwicklung.'],
        ['title' => 'Energieausweis', 'description' => 'Ausstellung des neuen Energieausweises nach Sanierung.']
    ],
    
    'process_steps_title' => 'Ihre energetische Sanierung mit Baubora in 6 Schritten',
    
    // FAQs
    'faqs' => [
        ['question' => 'Wie hoch ist die Förderung für energetische Sanierung in München?', 'answer' => 'KfW: 15-25%, BAFA: 20-35%, mit iSFP-Bonus +5%. Kombination mehrerer Maßnahmen kann zu Zuschüssen über 55% führen. Baubora berät kostenlos.'],
        ['question' => 'Lohnt sich eine energetische Sanierung finanziell?', 'answer' => 'Ja! Sie sparen langfristig Heizkosten (30-70%), steigern den Immobilienwert um bis zu 20% und profitieren von hohen Förderungen. Amortisation 5-15 Jahre.'],
        ['question' => 'Was ist ein individueller Sanierungsfahrplan (iSFP)?', 'answer' => 'Ein iSFP zeigt Schritt für Schritt, welche Maßnahmen sinnvoll sind – mit 5% extra Förderung. Baubora erstellt den iSFP für Sie.'],
        ['question' => 'Kann ich die Maßnahmen kombinieren?', 'answer' => 'Ja, kombinierte Maßnahmen (Dämmung + Fenster + Heizung) werden besonders gut gefördert. Baubora berät optimal.'],
        ['question' => 'Wie lange dauert eine energetische Sanierung in München?', 'answer' => 'Fenstertausch 1-3 Tage, Fassadendämmung 2-4 Wochen, Komplettsanierung 4-8 Wochen. Baubora erstellt realistischen Zeitplan.']
    ],
    
    'faqs_title' => 'Häufige Fragen zur energetischen Sanierung in München',
    
    // CTA
    'cta_title' => 'Ihre energetische Sanierung in München – Jetzt kostenlos beraten lassen',
    'cta_text' => 'Vereinbaren Sie ein kostenloses Beratungsgespräch mit Baubora. Wir zeigen Ihnen, welche Maßnahmen sinnvoll sind – mit maximaler Förderung. Bis zu 55% Zuschuss möglich.',
    'cta_button' => 'Kostenlose Energieberatung anfragen'
];

ob_start();
include __DIR__ . '/../service2_template.php';
$html = ob_get_clean();

$html = str_replace('<body>', '<body class="energetische-sanierung-page">', $html);
echo $html;
?>