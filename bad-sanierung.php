<?php
// bad-sanierung.php
// BADSANIERUNG - VERSION I PLOTË PËR DEEP SEARCH OPTIMIZATION
// DINAMIK PËR TË GJITHA QYTETET DHE LAGJET

// Marrim parametrat nga URL
$citySlug = $_GET['city'] ?? $_GET['stadt'] ?? 'muenchen';
$districtSlug = $_GET['district'] ?? $_GET['lagje'] ?? null;

// Përcaktojmë nëse është lagje apo qytet
$isDistrict = ($districtSlug !== null);

// Array i të gjitha qyteteve dhe lagjeve
$locations = [
    // Qytetet kryesore
    'muenchen' => [
        'name' => 'München',
        'slug' => 'muenchen',
        'type' => 'city',
        'areas' => ['München Mitte', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Maxvorstadt', 'Haidhausen', 'Neuhausen', 'Laim', 'Berg am Laim']
    ],
    'fuerstenfeldbruck' => [
        'name' => 'Fürstenfeldbruck',
        'slug' => 'fuerstenfeldbruck',
        'type' => 'city',
        'areas' => ['Fürstenfeldbruck Zentrum', 'Buchenau', 'Puchheim', 'Gröbenzell', 'Olching']
    ],
    'dachau' => [
        'name' => 'Dachau',
        'slug' => 'dachau',
        'type' => 'city',
        'areas' => ['Dachau Stadt', 'Augustenfeld', 'Etzenhausen', 'Pellheim', 'Karlsfeld']
    ],
    'starnberg' => [
        'name' => 'Starnberg',
        'slug' => 'starnberg',
        'type' => 'city',
        'areas' => ['Starnberg Zentrum', 'Percha', 'Hadorf', 'Hanfeld', 'Söcking']
    ],
    'erding' => [
        'name' => 'Erding',
        'slug' => 'erding',
        'type' => 'city',
        'areas' => ['Erding Zentrum', 'Altenerding', 'Aufhausen', 'Klettham', 'Langengeisling']
    ],
    'ebersberg' => [
        'name' => 'Ebersberg',
        'slug' => 'ebersberg',
        'type' => 'city',
        'areas' => ['Ebersberg Zentrum', 'Grafing', 'Zorneding', 'Kirchseeon', 'Steinhöring']
    ],
    'germering' => [
        'name' => 'Germering',
        'slug' => 'germering',
        'type' => 'city',
        'areas' => ['Germering Mitte', 'Unterpfaffenhofen', 'Neugermering', 'Harthaus']
    ],
    'unterschleissheim' => [
        'name' => 'Unterschleißheim',
        'slug' => 'unterschleissheim',
        'type' => 'city',
        'areas' => ['Unterschleißheim Zentrum', 'Lohhof', 'Mittenheim', 'Neuherberg']
    ],
    
    // Lagjet e München-it
    'schwabing' => [
        'name' => 'Schwabing',
        'slug' => 'schwabing',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Schwabing-West', 'Schwabing-Ost', 'Freimann', 'Altschwabing']
    ],
    'sendling' => [
        'name' => 'Sendling',
        'slug' => 'sendling',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Sendling-Westpark', 'Untersendling', 'Mittersendling']
    ],
    'giesing' => [
        'name' => 'Giesing',
        'slug' => 'giesing',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Giesing Zentrum', 'Obergiesing', 'Untergiesing', 'Harlaching']
    ],
    'pasing' => [
        'name' => 'Pasing',
        'slug' => 'pasing',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Pasing Zentrum', 'Pasing-Obermenzing', 'Am Westbad']
    ],
    'bogenhausen' => [
        'name' => 'Bogenhausen',
        'slug' => 'bogenhausen',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Bogenhausen Zentrum', 'Altbogenhausen', 'Oberföhring']
    ],
    'maxvorstadt' => [
        'name' => 'Maxvorstadt',
        'slug' => 'maxvorstadt',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Königsplatz', 'Universität', 'Pinakotheken']
    ],
    'haidhausen' => [
        'name' => 'Haidhausen',
        'slug' => 'haidhausen',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Haidhausen Zentrum', 'Kulturcampus', 'Weißenburger Platz']
    ],
    'neuhausen' => [
        'name' => 'Neuhausen',
        'slug' => 'neuhausen',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Neuhausen Zentrum', 'Nymphenburg', 'Rotkreuzplatz']
    ],
    'laim' => [
        'name' => 'Laim',
        'slug' => 'laim',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Laim Zentrum', 'Westkreuz', 'Friedenheimer Brücke']
    ],
    'berg-am-laim' => [
        'name' => 'Berg am Laim',
        'slug' => 'berg-am-laim',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Berg am Laim Zentrum', 'Ostbahnhof', 'Baumkirchen']
    ],
    'muenchen-mitte' => [
        'name' => 'München Mitte',
        'slug' => 'muenchen-mitte',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Altstadt', 'Lehel', 'Isarvorstadt']
    ],
    'muenchen-nord' => [
        'name' => 'München Nord',
        'slug' => 'muenchen-nord',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Milbertshofen', 'Am Hart', 'Feldmoching']
    ],
    'muenchen-sued' => [
        'name' => 'München Süd',
        'slug' => 'muenchen-sued',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Untergiesing', 'Harlaching', 'Thalkirchen']
    ],
    'muenchen-ost' => [
        'name' => 'München Ost',
        'slug' => 'muenchen-ost',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Bogenhausen', 'Berg am Laim', 'Trudering']
    ],
    'muenchen-west' => [
        'name' => 'München West',
        'slug' => 'muenchen-west',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Laim', 'Pasing', 'Aubing']
    ]
];

// Marrim të dhënat e lokacionit aktual
if ($isDistrict && isset($locations[$districtSlug])) {
    $currentLocation = $locations[$districtSlug];
    $cityName = $currentLocation['name'];
    $citySlug = $currentLocation['slug'];
    $parentCity = $currentLocation['parent_city'] ?? null;
    $isDistrictLocation = true;
} elseif (isset($locations[$citySlug])) {
    $currentLocation = $locations[$citySlug];
    $cityName = $currentLocation['name'];
    $citySlug = $currentLocation['slug'];
    $parentCity = null;
    $isDistrictLocation = false;
} else {
    $currentLocation = $locations['muenchen'];
    $cityName = 'München';
    $citySlug = 'muenchen';
    $parentCity = null;
    $isDistrictLocation = false;
}

// Përcaktojmë title-in dinamik për SEO
$locationNameForTitle = $cityName . ($parentCity ? ", " . $parentCity : "");
$pageTitle = "Badsanierung in " . $locationNameForTitle . " - Ihr Badezimmer-Experte für Modernisierung, barrierefreies Bad & Luxusbad | Baubora";
$pageDescription = "Professionelle Badsanierung in " . $locationNameForTitle . ". ✓ Komplettsanierung ✓ Barrierefreies Bad ✓ Luxusbad ✓ 3D-Planung ✓ Festpreisgarantie ✓ 5 Jahre Garantie. Jetzt kostenlos beraten lassen!";
$pageKeywords = "Badsanierung " . $cityName . ", Badezimmer Modernisierung " . $cityName . ", Badumbau " . $cityName . ", barrierefreies Bad " . $cityName . ", Luxusbad " . $cityName . ", Badrenovierung " . $cityName;
$heroTitle = "Professionelle Badsanierung in " . $cityName;
$heroSubtitle = "Ihr Bad-Experte in " . $locationNameForTitle;

require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="keywords" content="<?php echo $pageKeywords; ?>">
    
    <meta property="og:title" content="Badsanierung in <?php echo $cityName; ?> | Baubora">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:image" content="https://baubora.de/assets/referenzen/badsanierung-hero.jpg">
    <meta property="og:url" content="https://baubora.de/bad-sanierung-<?php echo $citySlug; ?>.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="de_DE">
    
    <link rel="canonical" href="https://baubora.de/bad-sanierung-<?php echo $citySlug; ?>.php">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f8fafc;
            color: #111827;
            overflow-x: hidden;
            width: 100%;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .reveal-fade-up, .reveal-fade-left, .reveal-fade-right, .reveal-scale {
            opacity: 0;
            visibility: hidden;
        }

        .reveal-fade-up.revealed {
            animation: fadeInUp 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards;
            visibility: visible;
        }
        .reveal-fade-left.revealed {
            animation: fadeInLeft 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards;
            visibility: visible;
        }
        .reveal-fade-right.revealed {
            animation: fadeInRight 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards;
            visibility: visible;
        }
        .reveal-scale.revealed {
            animation: fadeInScale 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards;
            visibility: visible;
        }

        .delay-1 { animation-delay: 0.1s !important; }
        .delay-2 { animation-delay: 0.2s !important; }
        .delay-3 { animation-delay: 0.3s !important; }
        .delay-4 { animation-delay: 0.4s !important; }
        .delay-5 { animation-delay: 0.5s !important; }
        .delay-6 { animation-delay: 0.6s !important; }

        .page-wrapper { width: 100%; max-width: 100%; overflow-x: hidden; }

        /* HERO SECTION */
        .hero {
            position: relative;
            width: 100%;
            padding: 120px 5% 120px;
            background: linear-gradient(135deg, rgba(18,34,126,.94), rgba(30,58,138,.92)), url('assets/referenzen/badsanierung1.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #fff;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            animation: rotate 25s linear infinite;
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #f59e0b, #fff, #f59e0b);
        }

        .hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 0 20px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 18px;
            border-radius: 999px;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.24);
            backdrop-filter: blur(10px);
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 72px);
            line-height: 1.05;
            font-weight: 900;
            letter-spacing: -1.5px;
            margin-bottom: 22px;
        }

        .hero p {
            max-width: 760px;
            margin: 0 auto 34px;
            font-size: clamp(16px, 2vw, 21px);
            line-height: 1.8;
            color: rgba(255,255,255,.9);
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat i {
            font-size: 28px;
            color: #f59e0b;
            margin-bottom: 8px;
            display: block;
        }

        .hero-stat .stat-number {
            font-size: 24px;
            font-weight: 900;
            display: block;
        }

        .hero-stat .stat-label {
            font-size: 12px;
            opacity: 0.85;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        /* BUTTONS */
        .btn-primary, .btn-secondary, .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 56px;
            padding: 0 28px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 800;
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .btn-primary {
            background: #fff;
            color: #12227E;
            box-shadow: 0 18px 45px rgba(0,0,0,.22);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(18,34,126,0.1), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before { left: 100%; }
        .btn-primary:hover { transform: translateY(-3px) scale(1.02); }

        .btn-secondary {
            color: #fff;
            border: 1px solid rgba(255,255,255,.35);
            background: rgba(255,255,255,.1);
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,.25);
            transform: translateY(-3px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #12227E;
            color: #12227E;
        }

        .btn-outline:hover {
            background: #12227E;
            color: #fff;
            transform: translateY(-3px);
        }

        /* SECTIONS */
        .section {
            width: 100%;
            padding: 80px 5%;
            position: relative;
            z-index: 5;
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
            width: 100%;
        }

        /* INTRO GRID */
        .intro-grid {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 30px;
            align-items: stretch;
        }

        .intro-card, .highlight-card {
            background: #fff;
            border-radius: 30px;
            padding: 32px;
            box-shadow: 0 20px 55px rgba(15,23,42,.08);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .intro-card:hover, .highlight-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 65px rgba(15,23,42,.12);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #12227E;
            font-weight: 900;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .8px;
            margin-bottom: 14px;
        }

        .eyebrow i { color: #f59e0b; }

        .intro-card h2, .section-title h2 {
            color: #12227E;
            font-size: clamp(28px, 4vw, 44px);
            line-height: 1.2;
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 18px;
        }

        .intro-card p, .section-title p {
            color: #4b5563;
            line-height: 1.7;
            font-size: 16px;
        }

        .highlight-card {
            background: linear-gradient(145deg, #12227E, #1e3a8a);
            color: #fff;
        }

        .highlight-card h3 {
            font-size: 26px;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .check-list {
            list-style: none;
            display: grid;
            gap: 12px;
        }

        .check-list li {
            display: flex;
            gap: 12px;
            line-height: 1.5;
            color: rgba(255,255,255,.92);
            transition: transform 0.2s;
        }

        .check-list li:hover { transform: translateX(5px); }
        .check-list i { color: #6ee7b7; margin-top: 3px; }

        /* SERVICES GRID */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 50px;
        }

        .service-card {
            background: #fff;
            padding: 35px 25px;
            border-radius: 28px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 18px 45px rgba(15,23,42,.07);
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 55px rgba(15,23,42,.15);
            border-color: rgba(18,34,126,0.2);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            border-radius: 25px;
            background: #eef2ff;
            color: #12227E;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 20px;
            transition: all 0.3s;
        }

        .service-card:hover .service-icon {
            transform: scale(1.05) rotate(5deg);
            background: #12227E;
            color: #fff;
        }

        .service-card h3 {
            color: #12227E;
            font-size: 22px;
            margin-bottom: 12px;
            font-weight: 900;
        }

        .service-card p {
            color: #6b7280;
            line-height: 1.6;
            font-size: 14px;
        }

        /* DEEP CONTENT SECTIONS */
        .deep-content-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-top: 40px;
        }

        .deep-content-card {
            background: #fff;
            border-radius: 28px;
            padding: 32px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s;
        }

        .deep-content-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0,0,0,0.1);
        }

        .deep-content-card h3 {
            color: #12227E;
            font-size: 22px;
            font-weight: 900;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .deep-content-card h3 i {
            color: #f59e0b;
            font-size: 28px;
        }

        .deep-content-card p {
            color: #4b5563;
            line-height: 1.7;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .deep-content-list {
            list-style: none;
            margin-top: 15px;
        }

        .deep-content-list li {
            padding: 10px 0;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            border-bottom: 1px solid #f3f4f6;
        }

        .deep-content-list li:last-child { border-bottom: none; }
        .deep-content-list li i {
            color: #10b981;
            margin-top: 3px;
            font-size: 18px;
        }

        /* PRICE TABLE */
        .price-table {
            background: #fff;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(0,0,0,0.05);
            margin-top: 40px;
        }

        .price-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .price-table th {
            background: #12227E;
            color: #fff;
            padding: 18px 24px;
            text-align: left;
            font-weight: 800;
            font-size: 16px;
        }

        .price-table td {
            padding: 16px 24px;
            border-bottom: 1px solid #e5e7eb;
            color: #374151;
        }

        .price-table tr:last-child td {
            border-bottom: none;
        }

        .price-table .price {
            font-weight: 800;
            color: #12227E;
            font-size: 18px;
        }

        /* PROCESS STEPS */
        .process { background: #f8fafc; }

        .steps {
            display: grid;
            gap: 20px;
            margin-top: 50px;
            counter-reset: step;
        }

        .step {
            counter-increment: step;
            background: #fff;
            border-radius: 24px;
            padding: 28px 32px;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 25px;
            align-items: start;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .step:hover {
            transform: translateX(8px);
            border-left: 4px solid #f59e0b;
        }

        .step::before {
            content: counter(step);
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #12227E;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 22px;
            transition: all 0.3s;
        }

        .step:hover::before {
            transform: scale(1.1);
            background: #f59e0b;
        }

        .step h3 {
            color: #12227E;
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: 900;
        }

        .step p {
            color: #6b7280;
            line-height: 1.6;
            font-size: 15px;
        }

        /* FAQ SECTION */
        .faq-section {
            background: #fff;
            border-radius: 28px;
            padding: 40px;
            margin-top: 50px;
        }

        .faq-grid {
            display: grid;
            gap: 16px;
            margin-top: 30px;
        }

        .faq-item {
            background: #f8fafc;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .faq-question {
            padding: 20px 25px;
            font-size: 18px;
            font-weight: 800;
            color: #12227E;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.3s;
        }

        .faq-question:hover {
            background: #f1f5f9;
        }

        .faq-question i {
            transition: transform 0.3s;
            color: #f59e0b;
        }

        .faq-question.active i {
            transform: rotate(180deg);
        }

        .faq-answer {
            padding: 0 25px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            color: #4b5563;
            line-height: 1.7;
            font-size: 15px;
        }

        .faq-answer.active {
            padding: 0 25px 20px 25px;
            max-height: 300px;
        }

        /* AREAS */
        .areas {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 35px;
            justify-content: center;
        }

        .location-link {
            background: #fff;
            border: 1px solid #e5e7eb;
            color: #12227E;
            padding: 10px 22px;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
            font-size: 14px;
        }

        .location-link:hover {
            transform: translateY(-3px);
            background: #12227E;
            color: #fff;
            border-color: #12227E;
        }

        /* CTA SECTION */
        .cta-section {
            width: 100%;
            padding: 80px 5%;
            background: linear-gradient(135deg, #12227E, #1e3a8a);
            color: #fff;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        .cta-section h2 {
            font-size: clamp(30px, 4vw, 48px);
            font-weight: 900;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .cta-section p {
            max-width: 650px;
            margin: 0 auto 30px;
            color: rgba(255,255,255,.9);
            font-size: 18px;
            line-height: 1.7;
            position: relative;
            z-index: 2;
        }

        .cta-section .btn-primary {
            position: relative;
            z-index: 2;
            background: #fff;
            color: #12227E;
        }

        .cta-section .btn-primary:hover {
            transform: scale(1.05);
        }

        /* FIXED CALCULATOR */
        .fixed-calculator {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 9999;
        }

        @supports (padding-bottom: env(safe-area-inset-bottom)) {
            .fixed-calculator {
                bottom: calc(20px + env(safe-area-inset-bottom));
                right: calc(20px + env(safe-area-inset-right));
            }
        }

        .calc-fixed-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #fff;
            padding: 15px 24px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 900;
            box-shadow: 0 16px 40px rgba(245,158,11,0.4);
            transition: all 0.3s ease;
            white-space: nowrap;
            animation: float 3s ease-in-out infinite;
        }

        .calc-fixed-btn:hover {
            transform: translateY(-5px);
            animation: none;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .intro-grid { grid-template-columns: 1fr; }
            .services-grid { grid-template-columns: 1fr; gap: 20px; }
            .deep-content-grid { grid-template-columns: 1fr; }
            .step { grid-template-columns: 1fr; text-align: center; gap: 15px; }
            .step::before { margin: 0 auto; }
            .hero { background-attachment: scroll; }
            .hero-stats { gap: 20px; }
            .hero-stat .stat-number { font-size: 20px; }
        }

        @media (max-width: 768px) {
            .hero { padding: 60px 5% 70px; }
            .hero h1 { font-size: 36px; }
            .hero-actions { flex-direction: column; align-items: center; }
            .btn-primary, .btn-secondary { width: 100%; max-width: 280px; }
            .section { padding: 60px 5%; }
            .price-table { overflow-x: auto; }
            .price-table table { min-width: 500px; }
            .fixed-calculator { right: 16px; bottom: 16px; }
            .calc-fixed-btn { padding: 12px 18px; font-size: 12px; gap: 8px; }
        }

        @media (max-width: 480px) {
            .hero { padding: 50px 5% 60px; }
            .hero h1 { font-size: 32px; }
            .hero-badge { font-size: 11px; padding: 6px 14px; }
            .hero p { font-size: 14px; }
            .section-title h2 { font-size: 28px; }
            .service-card { padding: 25px 18px; }
            .faq-question { font-size: 16px; padding: 16px 20px; }
            .location-link { padding: 8px 16px; font-size: 12px; }
        }
    </style>
</head>
<body>

<div class="page-wrapper">

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-inner">
            <div class="hero-badge">
                <i class="fa-solid fa-bath"></i>
                <?php echo $heroSubtitle; ?>
            </div>
            <h1><?php echo $heroTitle; ?></h1>
            <p>
                Ihr Badezimmer ist mehr als nur ein Raum – es ist Ihr persönlicher Wohlfühlort zum Entspannen und Auftanken. 
                Wir verwandeln Ihr Bad in <?php echo $cityName; ?><?php echo $parentCity ? ", " . $parentCity : ""; ?> in eine moderne, funktionale und stilvolle Wohlfühloase – 
                von der ersten Idee bis zur schlüsselfertigen Übergabe. ✓ Kostenlose Beratung ✓ 3D-Planung ✓ Festpreisgarantie ✓ 5 Jahre Garantie
            </p>
            
            <div class="hero-stats">
                <div class="hero-stat"><i class="fa-regular fa-calendar-check"></i><span class="stat-number">15+ Jahre</span><span class="stat-label">Erfahrung</span></div>
                <div class="hero-stat"><i class="fa-regular fa-smile"></i><span class="stat-number">850+</span><span class="stat-label">Zufriedene Kunden</span></div>
                <div class="hero-stat"><i class="fa-solid fa-clock"></i><span class="stat-number">1-3 Wochen</span><span class="stat-label">Sanierungsdauer</span></div>
                <div class="hero-stat"><i class="fa-solid fa-shield"></i><span class="stat-number">5 Jahre</span><span class="stat-label">Garantie</span></div>
            </div>
            
            <div class="hero-actions">
                <a href="kontakt.php" class="btn-primary">
                    Kostenlos beraten lassen <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="#faq" class="btn-secondary">
                    Häufige Fragen <i class="fa-solid fa-question-circle"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- INTRO SECTION -->
    <section class="section">
        <div class="container">
            <div class="intro-grid">
                <div class="intro-card reveal-fade-left">
                    <div class="eyebrow"><i class="fa-solid fa-bath"></i> Badsanierung aus einer Hand</div>
                    <h2>Ihr neues Bad in <?php echo $cityName; ?> – modern, sauber und perfekt geplant</h2>
                    <p>Ein neues Badezimmer steigert nicht nur den Wohnkomfort, sondern auch den Wert Ihrer Immobilie um bis zu 15%. Baubora begleitet Sie von der ersten Idee bis zur fertigen Übergabe: Planung, Demontage, Sanitär, Fliesen, Elektrik, Möbel und Endreinigung – alles aus einer Hand in <?php echo $cityName; ?><?php echo $parentCity ? " (" . $parentCity . ")" : ""; ?>.</p>
                    <p style="margin-top: 15px;">Dank unserer langjährigen Erfahrung und engen Zusammenarbeit mit renommierten Markenherstellern können wir Ihnen hochwertige Badezimmer zu fairen Festpreisen anbieten. Jede Badsanierung wird von unseren zertifizierten Meisterbetrieben durchgeführt und mit einer 5-jährigen Garantie abgesichert.</p>
                </div>
                <div class="highlight-card reveal-fade-right">
                    <h3><i class="fa-solid fa-medal"></i> Warum Baubora?</h3>
                    <ul class="check-list">
                        <li><i class="fa-solid fa-check-circle"></i> Kostenlose Beratung und transparente Planung</li>
                        <li><i class="fa-solid fa-check-circle"></i> Faire Festpreise ohne böse Überraschungen</li>
                        <li><i class="fa-solid fa-check-circle"></i> Kostenlose 3D-Badplanung & Visualisierung</li>
                        <li><i class="fa-solid fa-check-circle"></i> Alles aus einer Hand – von Demontage bis Übergabe</li>
                        <li><i class="fa-solid fa-check-circle"></i> Moderne Materialien von Villeroy & Boch, Duravit, Hansgrohe</li>
                        <li><i class="fa-solid fa-check-circle"></i> Saubere, termingerechte Umsetzung</li>
                        <li><i class="fa-solid fa-check-circle"></i> 5 Jahre Garantie auf alle Sanitärarbeiten</li>
                        <li><i class="fa-solid fa-check-circle"></i> Unterstützung bei Förderungen (barrierefreier Umbau)</li>
                    </ul>
                </div>
            </div>

            <!-- Services Grid -->
            <div class="section-title reveal-fade-up" style="margin-top: 60px;">
                <div class="eyebrow" style="justify-content: center;"><i class="fa-solid fa-cubes"></i> Unsere Leistungen</div>
                <h2>Alles aus einer Hand – Ihr neues Bad in <?php echo $cityName; ?></h2>
                <p>Von der Komplettsanierung bis zum barrierefreien Bad – wir bieten Ihnen maßgeschneiderte Lösungen für jede Anforderung und jedes Budget.</p>
            </div>

            <div class="services-grid">
                <div class="service-card reveal-scale delay-1">
                    <div class="service-icon"><i class="fa-solid fa-shower"></i></div>
                    <h3>Komplettsanierung</h3>
                    <p>Altes Bad raus, neues Bad rein – inklusive Fliesen, Sanitär, Elektrik, Beleuchtung, Möbel und Zubehör. Alles aus einer Hand zum Festpreis.</p>
                </div>
                <div class="service-card reveal-scale delay-2">
                    <div class="service-icon"><i class="fa-solid fa-universal-access"></i></div>
                    <h3>Barrierefreies Bad</h3>
                    <p>Bodengleiche Dusche, Haltegriffe, bodenebener Zugang und komfortable Lösungen für mehr Sicherheit und Lebensqualität im Alter.</p>
                </div>
                <div class="service-card reveal-scale delay-3">
                    <div class="service-icon"><i class="fa-solid fa-gem"></i></div>
                    <h3>Luxus-Bad</h3>
                    <p>Edle Natursteinoberflächen, Designer-Armaturen, intelligenten Lichtkonzepte und Spa-Feeling für Ihr Zuhause.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- DEEP CONTENT SECTION 1 -->
    <section class="section" style="background: #f0f4ff;">
        <div class="container">
            <div class="deep-content-grid">
                <div class="deep-content-card reveal-fade-up">
                    <h3><i class="fa-solid fa-circle-info"></i> Was kostet eine Badsanierung in <?php echo $cityName; ?>?</h3>
                    <p>Die Kosten für eine Badsanierung hängen von verschiedenen Faktoren ab: Größe des Badezimmers, gewählte Materialien, Umfang der Arbeiten und örtliche Gegebenheiten. Eine kleine Gästetoilette kann bereits ab 4.000 € saniert werden, während ein großzügiges Luxusbad mit 20 m² schnell 25.000 € oder mehr kosten kann.</p>
                    <p>Bei Baubora erhalten Sie immer ein individuelles Festpreisangebot – ohne versteckte Kosten! Wir beraten Sie transparent zu Ihren Möglichkeiten und erstellen ein maßgeschneidertes Konzept, das zu Ihren Wünschen und Ihrem Budget passt.</p>
                </div>
                
                <div class="deep-content-card reveal-fade-up delay-1">
                    <h3><i class="fa-solid fa-chart-line"></i> Badsanierung: Modernisierung, Sanierung oder Renovierung?</h3>
                    <p>Bei einer Badsanierung werden oft alle drei Bereiche kombiniert:</p>
                    <ul class="deep-content-list">
                        <li><i class="fa-solid fa-check"></i> <strong>Renovierung:</strong> Optische Auffrischung durch neue Fliesen, Farben oder Armaturen</li>
                        <li><i class="fa-solid fa-check"></i> <strong>Sanierung:</strong> Beseitigung von Schäden, Austausch alter Rohre und Leitungen</li>
                        <li><i class="fa-solid fa-check"></i> <strong>Modernisierung:</strong> Installation moderner Sanitärobjekte, Fußbodenheizung, Smart-Home-Lösungen</li>
                    </ul>
                </div>

                <div class="deep-content-card reveal-fade-up delay-2">
                    <h3><i class="fa-solid fa-gear"></i> Unser Badsanierungs-Prozess</h3>
                    <ul class="deep-content-list">
                        <li><i class="fa-solid fa-check"></i> <strong>Schritt 1:</strong> Kostenlose Beratung – Wir besprechen Ihre Wünsche und Ihr Budget</li>
                        <li><i class="fa-solid fa-check"></i> <strong>Schritt 2:</strong> Aufmaß & Bestandsanalyse vor Ort</li>
                        <li><i class="fa-solid fa-check"></i> <strong>Schritt 3:</strong> Kostenlose 3D-Planung & Visualisierung</li>
                        <li><i class="fa-solid fa-check"></i> <strong>Schritt 4:</strong> Festpreisangebot mit detaillierter Leistungsbeschreibung</li>
                        <li><i class="fa-solid fa-check"></i> <strong>Schritt 5:</strong> Demontage des alten Badezimmers</li>
                        <li><i class="fa-solid fa-check"></i> <strong>Schritt 6:</strong> Rohrinstallation & Elektroarbeiten</li>
                        <li><i class="fa-solid fa-check"></i> <strong>Schritt 7:</strong> Fliesenarbeiten, Verlegung, Abdichtung</li>
                        <li><i class="fa-solid fa-check"></i> <strong>Schritt 8:</strong> Montage von Sanitärobjekten, Möbeln & Accessoires</li>
                        <li><i class="fa-solid fa-check"></i> <strong>Schritt 9:</strong> Endreinigung & gemeinsame Abnahme</li>
                    </ul>
                </div>

                <div class="deep-content-card reveal-fade-up delay-3">
                    <h3><i class="fa-solid fa-hand-holding-heart"></i> Fördermöglichkeiten für Ihre Badsanierung</h3>
                    <p>Bei einem barrierefreien Badumbau unterstützt die KfW mit attraktiven Zuschüssen:</p>
                    <ul class="deep-content-list">
                        <li><i class="fa-solid fa-check"></i> KfW-Zuschuss "Altersgerecht Umbauen" – bis zu 6.250 € pro Wohneinheit</li>
                        <li><i class="fa-solid fa-check"></i> Förderung für Maßnahmen wie bodengleiche Dusche, Türverbreiterung, Haltegriffe</li>
                        <li><i class="fa-solid fa-check"></i> Steuerliche Absetzbarkeit von Handwerkerleistungen (20% der Lohnkosten)</li>
                    </ul>
                    <p>Wir beraten Sie kostenlos zu allen Fördermöglichkeiten und übernehmen gerne die Antragstellung für Sie!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICE TABLE SECTION -->
    <section class="section">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow" style="justify-content: center;"><i class="fa-solid fa-euro-sign"></i> Preisübersicht</div>
                <h2>Was kostet eine Badsanierung in <?php echo $cityName; ?>?</h2>
                <p>Hier finden Sie eine grobe Orientierung – für ein exaktes Angebot kontaktieren Sie uns gerne für eine kostenlose Beratung.</p>
            </div>

            <div class="price-table reveal-scale">
                <table>
                    <thead>
                        <tr><th>Leistung</th><th>Preis (ca.)</th><th>Details</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Komplettsanierung (Kleinbad, 4-6 m²)</td><td class="price">4.000 - 8.000 €</td><td>Inkl. Demontage, neue Fliesen, Sanitär, Elektrik</td></tr>
                        <tr><td>Komplettsanierung (Standardbad, 6-8 m²)</td><td class="price">8.000 - 15.000 €</td><td>Inkl. hochwertiger Materialien, Dusche/Wanne, Möbel</td></tr>
                        <tr><td>Komplettsanierung (Luxusbad, 8-15 m²)</td><td class="price">15.000 - 30.000 €</td><td>Designer-Armaturen, Naturstein, Fußbodenheizung, Spa-Bereich</td></tr>
                        <tr><td>Barrierefreier Badumbau</td><td class="price">10.000 - 25.000 €</td><td>Bodengleiche Dusche, Haltegriffe, KfW-Förderung möglich</td></tr>
                        <tr><td>Nur Duschkabine + Fliesen</td><td class="price">2.500 - 6.000 €</td><td>Austausch von Dusche und Fliesen im Bestandsbad</td></tr>
                        <tr><td>Nur WC + Waschbecken Austausch</td><td class="price">1.000 - 3.000 €</td><td>Modernisierung von WC und Waschtisch</td></tr>
                    </tbody>
                </table>
            </div>
            
            <p class="reveal-fade-up" style="text-align: center; margin-top: 25px; font-size: 14px; color: #6b7280;">
                <i class="fa-solid fa-info-circle"></i> Alle Preise sind Richtwerte und verstehen sich inkl. Mehrwertsteuer. Für ein verbindliches Angebot kontaktieren Sie uns bitte.
            </p>
        </div>
    </section>

    <!-- PROCESS STEPS SECTION -->
    <section class="section process">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow"><i class="fa-solid fa-list-check"></i> Ablauf</div>
                <h2>Ihr neues Bad in <?php echo $cityName; ?> – 5 einfache Schritte</h2>
                <p>Von der kostenlosen Beratung bis zur schlüsselfertigen Übergabe – transparent, professionell und zum Festpreis.</p>
            </div>
            
            <div class="steps">
                <div class="step reveal-fade-left delay-1">
                    <div>
                        <h3>Schritt 1: Kostenlose Beratung & Vor-Ort-Termin</h3>
                        <p>Unsere zertifizierten Sachverständigen beraten Sie persönlich, prüfen die Gegebenheiten vor Ort und besprechen Ihre Wünsche, Ihr Budget und die Möglichkeiten für Ihr neues Badezimmer in <?php echo $cityName; ?>.</p>
                    </div>
                </div>
                <div class="step reveal-fade-left delay-2">
                    <div>
                        <h3>Schritt 2: Kostenlose 3D-Badplanung</h3>
                        <p>Wir erstellen eine professionelle 3D-Visualisierung Ihres neuen Badezimmers. So sehen Sie bereits vor Baubeginn, wie Ihr neues Bad aussehen wird – inklusive Farben, Fliesen, Armaturen und Möbel.</p>
                    </div>
                </div>
                <div class="step reveal-fade-left delay-3">
                    <div>
                        <h3>Schritt 3: Transparentes Festpreisangebot</h3>
                        <p>Sie erhalten ein detailliertes Angebot ohne versteckte Kosten. Dank unserer Festpreisgarantie haben Sie von Anfang an volle Kostensicherheit – keine bösen Überraschungen!</p>
                    </div>
                </div>
                <div class="step reveal-fade-left delay-4">
                    <div>
                        <h3>Schritt 4: Fachgerechte Badsanierung</h3>
                        <p>Unsere erfahrenen Handwerker übernehmen alle Arbeiten – von der Demontage über Sanitär, Fliesen und Elektrik bis zur Endmontage. Alles aus einer Hand, koordiniert von einem festen Ansprechpartner.</p>
                    </div>
                </div>
                <div class="step reveal-fade-left delay-5">
                    <div>
                        <h3>Schritt 5: Qualitätskontrolle & Übergabe</h3>
                        <p>Nach Fertigstellung prüfen wir gemeinsam mit Ihnen alle Leistungen, beheben letzte Kleinigkeiten und übergeben Ihnen Ihr neues Badezimmer schlüsselfertig – inklusive 5 Jahre Garantie.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section class="section" id="faq">
        <div class="container">
            <div class="faq-section reveal-fade-up">
                <div class="section-title" style="margin-bottom: 0;">
                    <div class="eyebrow" style="justify-content: center;"><i class="fa-solid fa-question-circle"></i> Häufige Fragen</div>
                    <h2>Das fragen unsere Kunden zur Badsanierung</h2>
                    <p>Hier finden Sie Antworten auf die wichtigsten Fragen rund um Ihre Badezimmerrenovierung.</p>
                </div>

                <div class="faq-grid">
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFaq(this)">
                            Wie lange dauert eine Badsanierung in <?php echo $cityName; ?>?
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Die Dauer einer Badsanierung hängt vom Umfang der Arbeiten ab. Eine reine optische Renovierung (neue Fliesen, neues WC, Waschbecken) dauert etwa 3-5 Tage. Eine Komplettsanierung mit neuem Grundriss, neuen Leitungen und Fußbodenheizung kann 2-3 Wochen in Anspruch nehmen. Bei Baubora erhalten Sie vorab einen genauen Zeitplan.
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFaq(this)">
                            Kann ich während der Badsanierung zu Hause wohnen bleiben?
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Ja, in den meisten Fällen ist das möglich. Wir arbeiten sauber und staubarm, sodass der Rest Ihrer Wohnung kaum beeinträchtigt wird. Für die Dauer der Sanierung stellen wir Ihnen bei Bedarf ein mobiles WC und eine Notdusche zur Verfügung, damit Sie weiterhin alle Annehmlichkeiten haben.
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFaq(this)">
                            Was kostet eine Badsanierung in <?php echo $cityName; ?>?
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Die Kosten variieren je nach Größe, Materialien und Umfang. Eine kleine Gästetoilette kann ab 4.000 € saniert werden, ein Standardbad (6-8 m²) kostet zwischen 8.000-15.000 €, ein Luxusbad 15.000-30.000 €. Wir erstellen Ihnen gerne ein individuelles Festpreisangebot – kostenlos und unverbindlich!
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFaq(this)">
                            Übernimmt die Versicherung die Kosten für die Badsanierung?
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Bei einem Wasserschaden (z.B. Rohrbruch) übernimmt in der Regel die Gebäudeversicherung die Kosten für die Schadensbehebung und Wiederherstellung. Bei einem barrierefreien Badumbau fördert die KfW mit bis zu 6.250 €. Wir beraten Sie kostenlos zu allen Versicherungs- und Fördermöglichkeiten.
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFaq(this)">
                            Welche Materialien und Marken verwendet Baubora?
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Wir arbeiten ausschließlich mit hochwertigen Markenherstellern zusammen: Villeroy & Boch, Duravit, Hansgrohe, Grohe, Kaldewei, Bette, Keramag, Alape und vielen mehr. Auf Wunsch können Sie auch eigene Materialien mitbringen – wir beraten Sie gerne.
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFaq(this)">
                            Wie läuft die barrierefreie Badplanung ab?
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Bei der barrierefreien Badplanung analysieren wir Ihre individuellen Bedürfnisse vor Ort. Wir prüfen die räumlichen Gegebenheiten und beraten Sie zu optimalen Lösungen: bodengleiche Dusche, Haltegriffe an WC und Dusche, bodenebener Zugang, rutschfeste Fliesen, ausreichende Bewegungsflächen für Rollstuhlfahrer. Anschließend erstellen wir eine 3D-Planung und kümmern uns um die KfW-Förderanträge.
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFaq(this)">
                            Bekomme ich eine Garantie auf meine Badsanierung?
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Ja, auf alle Sanitär- und Fliesenarbeiten gewähren wir 5 Jahre Garantie. Auf die gelieferten Materialien gilt die Herstellergarantie der jeweiligen Marke (meist 2-5 Jahre, bei einigen Herstellern auch 10 Jahre). So sind Sie auf der sicheren Seite!
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFaq(this)">
                            Wie finde ich den richtigen Badsanierer in <?php echo $cityName; ?>?
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            Achten Sie bei der Wahl Ihres Badsanierers auf Erfahrung, Referenzen, transparente Angebote (Festpreis!), Garantie und einen festen Ansprechpartner. Baubora erfüllt all diese Kriterien: 15+ Jahre Erfahrung, über 850 zufriedene Kunden, Festpreisgarantie, 5 Jahre Garantie und persönliche Betreuung von der Planung bis zur Übergabe.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ALL LOCATIONS SECTION -->
    <section class="section">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow" style="justify-content: center;">
                    <i class="fa-solid fa-map-marked-alt"></i> 
                    Alle Standorte
                </div>
                <h2>Badsanierung in allen Stadtteilen und Umland</h2>
                <p>Wir sind für Sie da – in ganz München, allen Stadtteilen und den umliegenden Städten.</p>
            </div>
            
            <div style="text-align: center; margin-bottom: 30px;">
                <h3 style="color: #12227E; font-size: 22px; margin-bottom: 15px;">📍 München Stadtteile</h3>
                <div class="areas">
                    <a href="bad-sanierung.php?district=schwabing" class="location-link">Schwabing</a>
                    <a href="bad-sanierung.php?district=sendling" class="location-link">Sendling</a>
                    <a href="bad-sanierung.php?district=giesing" class="location-link">Giesing</a>
                    <a href="bad-sanierung.php?district=pasing" class="location-link">Pasing</a>
                    <a href="bad-sanierung.php?district=bogenhausen" class="location-link">Bogenhausen</a>
                    <a href="bad-sanierung.php?district=maxvorstadt" class="location-link">Maxvorstadt</a>
                    <a href="bad-sanierung.php?district=haidhausen" class="location-link">Haidhausen</a>
                    <a href="bad-sanierung.php?district=neuhausen" class="location-link">Neuhausen</a>
                    <a href="bad-sanierung.php?district=laim" class="location-link">Laim</a>
                    <a href="bad-sanierung.php?district=berg-am-laim" class="location-link">Berg am Laim</a>
                    <a href="bad-sanierung.php?district=muenchen-mitte" class="location-link">München Mitte</a>
                    <a href="bad-sanierung.php?district=muenchen-nord" class="location-link">München Nord</a>
                    <a href="bad-sanierung.php?district=muenchen-sued" class="location-link">München Süd</a>
                    <a href="bad-sanierung.php?district=muenchen-ost" class="location-link">München Ost</a>
                    <a href="bad-sanierung.php?district=muenchen-west" class="location-link">München West</a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <h3 style="color: #12227E; font-size: 22px; margin-bottom: 15px;">🏙️ Umland & Städte</h3>
                <div class="areas">
                    <a href="bad-sanierung.php?city=muenchen" class="location-link">München</a>
                    <a href="bad-sanierung.php?city=fuerstenfeldbruck" class="location-link">Fürstenfeldbruck</a>
                    <a href="bad-sanierung.php?city=dachau" class="location-link">Dachau</a>
                    <a href="bad-sanierung.php?city=starnberg" class="location-link">Starnberg</a>
                    <a href="bad-sanierung.php?city=erding" class="location-link">Erding</a>
                    <a href="bad-sanierung.php?city=ebersberg" class="location-link">Ebersberg</a>
                    <a href="bad-sanierung.php?city=germering" class="location-link">Germering</a>
                    <a href="bad-sanierung.php?city=unterschleissheim" class="location-link">Unterschleißheim</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="container">
            <h2 class="reveal-fade-up">Bereit für Ihr neues Badezimmer in <?php echo $cityName; ?>?</h2>
            <p class="reveal-fade-up delay-1">Starten Sie jetzt mit einer kostenlosen Anfrage. Baubora meldet sich schnellstmöglich und berät Sie persönlich zu Ihrem Projekt – ganz unverbindlich und kostenlos.</p>
            <a href="kontakt.php" class="btn-primary reveal-scale delay-2">Jetzt kostenlos anfragen <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>

</div>

<div class="fixed-calculator">
    <a href="bad-sanierung.php" class="calc-fixed-btn">
        <i class="fa-solid fa-calculator"></i>
        <span>Badsanierung Kostenrechner</span>
        <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>

<script>
function toggleFaq(element) {
    element.classList.toggle('active');
    const answer = element.nextElementSibling;
    answer.classList.toggle('active');
}

(function() {
    const revealElements = document.querySelectorAll('[class*="reveal-"]');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '50px' });
        
        revealElements.forEach(element => observer.observe(element));
    } else {
        function checkReveal() {
            revealElements.forEach(element => {
                const rect = element.getBoundingClientRect();
                const windowHeight = window.innerHeight || document.documentElement.clientHeight;
                if (rect.top <= windowHeight - 100 && !element.classList.contains('revealed')) {
                    element.classList.add('revealed');
                }
            });
        }
        window.addEventListener('scroll', checkReveal);
        window.addEventListener('resize', checkReveal);
        checkReveal();
    }
})();
</script>

</body>
</html>

<?php require_once 'includes/footer.php'; ?>