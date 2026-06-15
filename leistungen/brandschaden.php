<?php
// brandschaden.php
// Brandschaden Sanierung München - Professionelle Sanierung nach Brand

$serviceData = [
    'slug' => 'brandschaden',
    'short_name' => 'Brandschaden Sanierung',
    'service_type' => 'sanierung', // E RËNDËSISHME për titullin dinamik
    
    'title' => 'Brandschaden Sanierung - Professionelle Sanierung nach Brand | Baubora',
    'description' => '✅ Professionelle Brandschaden Sanierung in München ✅ 24h Notdienst ✅ Rußentfernung ✅ Geruchsbeseitigung ✅ Brandreinigung ✅ Versicherungsabwicklung.',
    'keywords' => 'Brandschaden Sanierung München, Brandschaden München, Rußentfernung, Brandgeruch beseitigen, Brandreinigung, 24h Notdienst München, Baubora München',

    'og_image' => 'assets/og/brandschaden1.png',
    'hero_image' => '/public/assets/referenzen/brandschaden1.png',

    'badge_icon' => 'fa-solid fa-fire-extinguisher',
    'badge_text' => 'Brandschaden Sanierung | 24h Notdienst München',
    'hero_title' => 'Brandschaden Sanierung – Wiederherstellung nach Feuer und Ruß',
    'hero_description' => 'Ein Brand hinterlässt nicht nur sichtbare Schäden, sondern auch unsichtbare Rußpartikel und anhaltende Gerüche. Wir sanieren Ihre Räume professionell – von der Rußentfernung bis zur Geruchsbeseitigung. 24h Notdienst in München.',

    'stats' => [
        ['icon' => 'fa-regular fa-clock', 'value' => '24/7', 'label' => 'Notdienst München'],
        ['icon' => 'fa-regular fa-smile', 'value' => '200+', 'label' => 'Sanierte Brandschäden'],
        ['icon' => 'fa-solid fa-bolt', 'value' => '1-4 Std.', 'label' => 'Reaktionszeit'],
        ['icon' => 'fa-solid fa-star', 'value' => '4.9/5', 'label' => 'Kundenbewertung'],
        ['icon' => 'fa-solid fa-hand-holding-heart', 'value' => 'Versicherung', 'label' => 'Abwicklung'],
        ['icon' => 'fa-solid fa-shield', 'value' => '5 Jahre', 'label' => 'Garantie'],
    ],

    // ============ 3 KARTAT (Sanierung, Renovierung, Modernisierung) ============
    'three_cards_section' => [
        'badge_text' => 'Ihr Brandschaden – Drei Wege',
        'title' => '<span>Brandschaden Sanierung München</span> – Sanierung, Renovierung oder Modernisierung?',
        'description' => 'Wählen Sie die passende Maßnahme für Ihren Brandschaden. Wir helfen Ihnen schnell, professionell und zuverlässig – mit 24h Notdienst in München.',
        'cards' => [
            [
                'title' => 'Brandschaden Sanierung',
                'url' => '/public/leistungen/brandschaden/brandschaden-sanierung.php ',
                'icon' => 'fa-solid fa-fire-extinguisher',
                'description' => 'Professionelle Brandschaden Sanierung – Rußentfernung, Geruchsbeseitigung, Brandreinigung, Wiederaufbau. Für eine vollständige Wiederherstellung.',
                'active' => true,
                'delay_class' => 'delay-1'
            ],
            [
                'title' => 'Brandschaden Renovierung',
                'url' => '/public/leistungen/brandschaden/brandschaden-renovierung.php',
                'icon' => 'fa-solid fa-brush',
                'description' => 'Optische Wiederherstellung – Putzreparatur, Malerarbeiten, neue Bodenbeläge, Renovierung nach dem Brandschaden.',
                'active' => false,
                'delay_class' => 'delay-2'
            ],
            [
                'title' => 'Brandschaden Modernisierung',
                'url' => '/public/leistungen/brandschaden/brandschaden-modernisierung.php',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Präventive Modernisierung – Rauchmelder, Brandschutzsysteme, feuerfeste Materialien für mehr Sicherheit.',
                'active' => false,
                'delay_class' => 'delay-3'
            ]
        ]
    ],

    'benefits_title' => 'Ihre Vorteile bei der Brandschaden Sanierung in München',
    'benefits_description' => 'Wir kümmern uns um alle Schritte – von der Sicherung bis zur vollständigen Wiederherstellung.',

    'benefits' => [
        ['icon' => 'fa-solid fa-shield-alt', 'title' => 'Sofortmaßnahmen', 'description' => 'Sicherung des Gebäudes und Schadensbegrenzung – schnelle Reaktion in München.'],
        ['icon' => 'fa-solid fa-wind', 'title' => 'Rußentfernung', 'description' => 'Professionelle Entfernung von Ruß und Brandrückständen – gesundheitlich unbedenklich.'],
        ['icon' => 'fa-solid fa-leaf', 'title' => 'Geruchsbeseitigung', 'description' => 'Ozonbehandlung und Neutralisation von Brandgeruch – dauerhaft und effektiv.'],
        ['icon' => 'fa-solid fa-file-signature', 'title' => 'Versicherungsabwicklung', 'description' => 'Unterstützung bei der Schadensmeldung und Abwicklung – wir kümmern uns um alles.'],
        ['icon' => 'fa-solid fa-biohazard', 'title' => 'Schadstoffentsorgung', 'description' => 'Fachgerechte Entsorgung von Brandrückständen und kontaminierten Materialien.'],
        ['icon' => 'fa-solid fa-shield', 'title' => '5 Jahre Garantie', 'description' => 'Auf alle Sanierungsarbeiten – für Ihre Sicherheit bei Baubora.'],
    ],

    'detailed_services' => [
        ['icon' => 'fa-solid fa-wind', 'name' => 'Rußentfernung'],
        ['icon' => 'fa-solid fa-leaf', 'name' => 'Geruchsbeseitigung'],
        ['icon' => 'fa-solid fa-brush', 'name' => 'Brandreinigung'],
        ['icon' => 'fa-solid fa-tshirt', 'name' => 'Textilreinigung'],
        ['icon' => 'fa-solid fa-biohazard', 'name' => 'Schadstoffentsorgung'],
        ['icon' => 'fa-solid fa-paint-roller', 'name' => 'Renovierung nach Brand'],
        ['icon' => 'fa-solid fa-hard-hat', 'name' => 'Statische Sanierung'],
        ['icon' => 'fa-solid fa-file-signature', 'name' => 'Versicherungsabwicklung'],
    ],

    'sub_services_title' => 'Unsere Brandschaden-Sanierungsleistungen in München im Detail',
    'sub_services' => [
        [
            'icon' => 'fa-solid fa-wind',
            'title' => 'Rußentfernung',
            'description' => '<strong>Professionelle Rußentfernung in München – Schutz Ihrer Gesundheit</strong><br><br>Ruß enthält gesundheitsschädliche Stoffe. Eine fachgerechte Entfernung ist daher unerlässlich.<br><br><strong>Verfahren:</strong><br>• Trockenreinigung (Staubsauger mit Spezialfiltern)<br>• Nassreinigung mit speziellen Reinigungsmitteln<br>• Chemische Reinigung (für empfindliche Oberflächen)<br>• Trockeneisstrahlen (schonende Methode)<br><br><strong>Vorteile:</strong><br>✓ Gesundheitsschutz für Ihre Familie<br>✓ Vollständige Entfernung auch unsichtbarer Partikel<br>✓ Fachgerechte Entsorgung des Rußes',
            'price' => '50 – 150 €/m²'
        ],
        [
            'icon' => 'fa-solid fa-leaf',
            'title' => 'Geruchsbeseitigung',
            'description' => '<strong>Brandgeruch beseitigen in München – Ozonbehandlung & mehr</strong><br><br>Brandgeruch setzt sich tief in Wände, Böden und Möbel fest. Unsere Verfahren neutralisieren Gerüche dauerhaft.<br><br><strong>Methoden:</strong><br>• Ozonbehandlung (oxidiert Geruchsmoleküle)<br>• Thermische Nebelung<br>• Aktivkohlefilter<br>• Hydrolyse (neutralisiert Gerüche)<br><br><strong>Vorteile:</strong><br>✓ Dauerhafte Geruchsbeseitigung<br>✓ Keine chemischen Rückstände<br>✓ Auch für empfindliche Materialien geeignet',
            'price' => '200 – 800 €/Raum'
        ],
        [
            'icon' => 'fa-solid fa-biohazard',
            'title' => 'Schadstoffentsorgung',
            'description' => '<strong>Fachgerechte Entsorgung von Brandrückständen in München</strong><br><br>Nach einem Brand können gesundheitsgefährdende Stoffe entstehen. Wir entsorgen diese fachgerecht und umweltfreundlich.<br><br><strong>Was wir entsorgen:</strong><br>• Verbrannte Baustoffe<br>• Rußbelastete Gegenstände<br>• Asbesthaltige Materialien (bei Altbauten)<br>• Kontaminierte Textilien<br><br><strong>Vorteile:</strong><br>✓ Fachgerechte und umweltfreundliche Entsorgung<br>✓ Einhaltung aller gesetzlichen Vorschriften<br>✓ Schutz Ihrer Gesundheit',
            'price' => 'nach Aufwand'
        ],
        [
            'icon' => 'fa-solid fa-hard-hat',
            'title' => 'Statische Sanierung',
            'description' => '<strong>Statische Sanierung nach Brand in München – Wiederherstellung der Bausubstanz</strong><br><br>Bei größeren Bränden kann die Statik des Gebäudes beeinträchtigt sein. Wir prüfen und sanieren betroffene Bauteile fachgerecht.<br><br><strong>Unsere Leistungen:</strong><br>• Statische Prüfung durch Fachleute<br>• Austausch beschädigter Balken<br>• Betonsanierung bei Brandschäden<br>• Verstärkung geschwächter Bauteile<br>• Wiederherstellung der Tragfähigkeit<br><br><strong>Vorteile:</strong><br>✓ Sicherheit für Ihr Gebäude<br>✓ Fachgerechte Sanierung durch Spezialisten<br>✓ Langfristige Stabilität',
            'price' => 'nach Aufwand'
        ],
    ],

    'intro_title' => 'Brandschaden Sanierung in München – Wiederherstellung nach Feuer',
    'intro_text' => 'Ein Brand ist eine der traumatischsten Erfahrungen für Haus- und Wohnungsbesitzer in München. Doch nicht nur die Flammen selbst verursachen Schäden – auch Ruß, Löschwasser und anhaltende Brandgerüche können Ihre Immobilie massiv beeinträchtigen. Eine professionelle Brandschaden Sanierung stellt nicht nur die Bausubstanz wieder her, sondern schützt auch Ihre Gesundheit vor den giftigen Rückständen. BAUBORA ist Ihr 24h Notdienst in München für Brandschäden aller Art.',

    'content_sections' => [
        [
            'title' => 'Sofortmaßnahmen nach einem Brand in München',
            'text' => 'Nach dem Brand und der Freigabe durch die Feuerwehr sollten Sie folgende Maßnahmen ergreifen:',
            'items' => [
                'Dokumentieren Sie alle Schäden mit Fotos (für die Versicherung)',
                'Lüften Sie die Räume, aber vermeiden Sie Durchzug (kann Ruß verteilen)',
                'Berühren Sie keine rußverschmutzten Oberflächen (Ruß ist gesundheitsschädlich)',
                'Decken Sie nicht beschädigte Gegenstände mit Folien ab',
                'Kontaktieren Sie uns – wir starten sofort mit der Brandreinigung und Sanierung'
            ]
        ],
        [
            'title' => 'Unser Brandschaden-Sanierungsprozess in München',
            'text' => 'Wir begleiten Sie Schritt für Schritt durch die Brandschaden Sanierung:',
            'items' => [
                'Schadensaufnahme und Dokumentation für die Versicherung',
                'Sicherung des Gebäudes (Abdeckungen, provisorische Sicherungen)',
                'Grobreinigung und Entfernung von Brandrückständen',
                'Professionelle Rußentfernung mit Spezialgeräten',
                'Neutralisierung von Brandgerüchen (Ozon, thermische Nebelung)',
                'Trocknung von Löschwasserschäden',
                'Wiederaufbau und Renovierung der beschädigten Bereiche'
            ]
        ],
        [
            'title' => 'Warum eine professionelle Brandschaden Sanierung entscheidend ist',
            'text' => 'Viele unterschätzen die langfristigen Folgen eines Brandschadens. Rußpartikel sind gesundheitsschädlich und können Krebs erregen. Brandgeruch setzt sich tief in Wände, Böden und Möbel fest und ist ohne professionelle Geräte kaum zu beseitigen. Löschwasser kann zu Schimmelbildung führen. Baubora setzt auf spezielle Reinigungsverfahren, hochwirksame Geruchsneutralisation und professionelle Trocknungstechnik, um Ihr Zuhause vollständig und sicher wiederherzustellen.'
        ],
    ],

    'comparison_title' => 'Vergleich verschiedener Brandschäden in München',
    'comparison' => [
        ['renovierung' => 'Kleinbrand (z.B. Fettbrand)', 'sanierung' => 'Oft nur Ruß und Geruch', 'modernisierung' => 'Schnelle Sanierung möglich'],
        ['renovierung' => 'Mittelbrand', 'sanierung' => 'Bau- und Löschwasserschäden', 'modernisierung' => 'Aufwendige Sanierung nötig'],
        ['renovierung' => 'Großbrand', 'sanierung' => 'Statische Schäden möglich', 'modernisierung' => 'Teilweiser Wiederaufbau'],
    ],

    'process_steps' => [
        ['title' => 'Notruf & Soforteinsatz', 'description' => 'Wir kommen schnellstmöglich vor Ort und sichern den Schaden – 1-4 Stunden Reaktionszeit.'],
        ['title' => 'Schadensaufnahme', 'description' => 'Dokumentation für die Versicherung – detailliert und professionell.'],
        ['title' => 'Rußentfernung', 'description' => 'Professionelle Reinigung aller Oberflächen mit Spezialgeräten.'],
        ['title' => 'Geruchsbeseitigung', 'description' => 'Ozonbehandlung und Neutralisation von Brandgeruch.'],
        ['title' => 'Trocknung', 'description' => 'Bei Löschwasserschäden – mit Hochleistungstrocknern.'],
        ['title' => 'Wiederaufbau', 'description' => 'Renovierung und Instandsetzung – alles aus einer Hand.'],
        ['title' => 'Übergabe', 'description' => 'Gemeinsame Abnahme – erst wenn Sie 100% zufrieden sind.'],
    ],

    'faqs' => [
        ['question' => 'Wie lange dauert eine Brandschaden Sanierung in München?', 'answer' => 'Die Dauer hängt vom Schadensausmaß ab: Eine einfache Brandreinigung mit Geruchsbeseitigung dauert 1-3 Tage. Bei umfangreichen Brandschäden mit Wiederaufbau kann die Sanierung mehrere Wochen dauern. Baubora erstellt Ihnen einen realistischen Zeitplan.'],
        ['question' => 'Wer zahlt die Brandschaden Sanierung in München?', 'answer' => 'In der Regel übernimmt die Gebäudeversicherung die Kosten für die Sanierung von Brandschäden. Auch die Hausratversicherung kommt für beschädigte Gegenstände auf. Baubora unterstützt Sie bei der Abwicklung mit Ihrer Versicherung.'],
        ['question' => 'Wie wird Brandgeruch beseitigt?', 'answer' => 'Baubora setzt verschiedene Verfahren ein: Ozonbehandlung (oxidiert Geruchsmoleküle), thermische Nebelung oder Aktivkohlefilter. Oft ist eine Kombination mehrerer Verfahren am effektivsten.'],
        ['question' => 'Ist Ruß gesundheitsschädlich?', 'answer' => 'Ja, Ruß enthält polyzyklische aromatische Kohlenwasserstoffe (PAK), die als krebserregend gelten. Deshalb ist eine professionelle Rußentfernung mit Schutzausrüstung so wichtig.'],
        ['question' => 'Kann ich die Reinigung nach einem Brand selbst durchführen?', 'answer' => 'Baubora rät dringend davon ab. Rußpartikel sind gesundheitsgefährdend und können ohne Fachwissen und Spezialgeräte nicht vollständig entfernt werden. Auch die Geruchsbeseitigung erfordert professionelle Verfahren.'],
        ['question' => 'Übernehmen Sie auch die Koordination mit der Versicherung?', 'answer' => 'Ja, Baubora übernimmt die komplette Kommunikation mit Ihrer Versicherung – von der Schadensmeldung bis zur Abrechnung. Sie haben weniger Arbeit und mehr Sicherheit.'],
        ['question' => 'Sanieren Sie auch nach Großbränden?', 'answer' => 'Ja, Baubora hat Erfahrung mit allen Größenordnungen von Brandschäden – von kleinen Fettbränden bis zu Großbränden mit statischen Schäden. Wir arbeiten mit spezialisierten Partnern für besonders komplexe Fälle.'],
    ],

    'faqs_title' => 'Häufige Fragen zur Brandschaden Sanierung in München',

    'gallery_title' => 'Brandschaden Sanierung München – Unsere Referenzen',
    'gallery_images' => [
        ['url' => 'assets/referenzen/brandschaden1.png', 'alt' => 'Brandschaden Sanierung München', 'caption' => 'Brandschaden Sanierung in München – Vorher/Nachher'],
        ['url' => 'assets/referenzen/brandschaden2.png', 'alt' => 'Rußentfernung nach Brand München', 'caption' => 'Rußentfernung in München – Professionelle Reinigung'],
        ['url' => 'assets/referenzen/brandschaden3.png', 'alt' => 'Geruchsbeseitigung mit Ozon München', 'caption' => 'Geruchsbeseitigung in München – Ozonbehandlung'],
    ],

    'service_areas_title' => 'Unsere Servicegebiete für Brandschaden Sanierung in München',
    'service_areas' => [
        'München', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Fürstenfeldbruck', 'Dachau', 'Starnberg'
    ],

    'cta_title' => 'Brandschaden in München? Wir helfen sofort!',
    'cta_text' => 'Rufen Sie uns an – unser 24h Notdienst ist sofort für Sie da. Wir kümmern uns um die professionelle Sanierung Ihres Brandschadens und übernehmen die Abwicklung mit Ihrer Versicherung. Über 200 erfolgreich sanierte Brandschäden in München.',
    'cta_button' => 'Notruf: Jetzt anrufen',
    
    'calculator_link' => '/brandschaden-kostenrechner.php',
    'calculator_text' => 'Brandschaden Kostenrechner',
];

include __DIR__ . '/service-template.php';
?>