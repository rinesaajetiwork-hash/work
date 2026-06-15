<?php
// komplettsanierung-template.php
// FULL WIDTH VERSION - DINAMIK PËR TË GJITHA QYTETET DHE LAGJET

// Marrim parametrat nga URL
$citySlug = $_GET['city'] ?? $_GET['stadt'] ?? 'muenchen';
$districtSlug = $_GET['district'] ?? $_GET['lagje'] ?? null;

// Përcaktojmë nëse është lagje apo qytet
$isDistrict = ($districtSlug !== null);

// Array i të gjitha qyteteve dhe lagjeve me të dhënat e tyre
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
        'areas' => ['Fürstenfeldbruck Zentrum', 'Buchenau', 'Puchheim']
    ],
    'dachau' => [
        'name' => 'Dachau',
        'slug' => 'dachau',
        'type' => 'city',
        'areas' => ['Dachau Stadt', 'Augustenfeld', 'Karlsfeld']
    ],
    'starnberg' => [
        'name' => 'Starnberg',
        'slug' => 'starnberg',
        'type' => 'city',
        'areas' => ['Starnberg Zentrum', 'Percha', 'Söcking']
    ],
    'erding' => [
        'name' => 'Erding',
        'slug' => 'erding',
        'type' => 'city',
        'areas' => ['Erding Zentrum', 'Altenerding', 'Klettham']
    ],
    'ebersberg' => [
        'name' => 'Ebersberg',
        'slug' => 'ebersberg',
        'type' => 'city',
        'areas' => ['Ebersberg Zentrum', 'Grafing', 'Kirchseeon']
    ],
    'germering' => [
        'name' => 'Germering',
        'slug' => 'germering',
        'type' => 'city',
        'areas' => ['Germering Mitte', 'Unterpfaffenhofen']
    ],
    'unterschleissheim' => [
        'name' => 'Unterschleißheim',
        'slug' => 'unterschleissheim',
        'type' => 'city',
        'areas' => ['Unterschleißheim Zentrum', 'Lohhof']
    ],
    
    // Lagjet e München-it
    'schwabing' => [
        'name' => 'Schwabing',
        'slug' => 'schwabing',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Schwabing-West', 'Schwabing-Ost', 'Freimann']
    ],
    'sendling' => [
        'name' => 'Sendling',
        'slug' => 'sendling',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Sendling-Westpark', 'Untersendling']
    ],
    'giesing' => [
        'name' => 'Giesing',
        'slug' => 'giesing',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Giesing Zentrum', 'Obergiesing']
    ],
    'pasing' => [
        'name' => 'Pasing',
        'slug' => 'pasing',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Pasing Zentrum', 'Pasing-Obermenzing']
    ],
    'bogenhausen' => [
        'name' => 'Bogenhausen',
        'slug' => 'bogenhausen',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Bogenhausen Zentrum', 'Altbogenhausen']
    ],
    'maxvorstadt' => [
        'name' => 'Maxvorstadt',
        'slug' => 'maxvorstadt',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Königsplatz', 'Universität']
    ],
    'haidhausen' => [
        'name' => 'Haidhausen',
        'slug' => 'haidhausen',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Haidhausen Zentrum', 'Weißenburger Platz']
    ],
    'neuhausen' => [
        'name' => 'Neuhausen',
        'slug' => 'neuhausen',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Neuhausen Zentrum', 'Rotkreuzplatz']
    ],
    'laim' => [
        'name' => 'Laim',
        'slug' => 'laim',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Laim Zentrum', 'Westkreuz']
    ],
    'berg-am-laim' => [
        'name' => 'Berg am Laim',
        'slug' => 'berg-am-laim',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Berg am Laim Zentrum', 'Ostbahnhof']
    ],
    'muenchen-mitte' => [
        'name' => 'München Mitte',
        'slug' => 'muenchen-mitte',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Altstadt', 'Lehel']
    ],
    'muenchen-nord' => [
        'name' => 'München Nord',
        'slug' => 'muenchen-nord',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Milbertshofen', 'Am Hart']
    ],
    'muenchen-sued' => [
        'name' => 'München Süd',
        'slug' => 'muenchen-sued',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Untergiesing', 'Harlaching']
    ],
    'muenchen-ost' => [
        'name' => 'München Ost',
        'slug' => 'muenchen-ost',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Bogenhausen', 'Trudering']
    ],
    'muenchen-west' => [
        'name' => 'München West',
        'slug' => 'muenchen-west',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Laim', 'Aubing']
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

// Përcaktojmë title-in dinamik
if ($isDistrictLocation && $parentCity) {
    $pageTitle = "Komplettsanierung in " . $cityName . ", " . $parentCity . " - Professionelle Haussanierung | Baubora";
    $pageDescription = "Professionelle Komplettsanierung in " . $cityName . ", " . $parentCity . ". Wohnungsanierung, Haussanierung, energetische Sanierung aus einer Hand. Kostenlose Beratung & Festpreisgarantie.";
    $pageKeywords = "Komplettsanierung " . $cityName . ", Wohnungsanierung " . $cityName . ", Haussanierung " . $cityName;
    $heroTitle = "Professionelle Komplettsanierung in " . $cityName;
    $heroSubtitle = "Ihr Sanierungs-Experte in " . $cityName . ", " . $parentCity;
} else {
    $pageTitle = "Komplettsanierung in " . $cityName . " - Professionelle Wohnungs- und Haussanierung | Baubora";
    $pageDescription = "Professionelle Komplettsanierung in " . $cityName . ". Wohnungsanierung, Haussanierung, energetische Sanierung aus einer Hand. Kostenlose Beratung & Festpreisgarantie.";
    $pageKeywords = "Komplettsanierung " . $cityName . ", Wohnungsanierung " . $cityName . ", Haussanierung " . $cityName;
    $heroTitle = "Professionelle Komplettsanierung in " . $cityName;
    $heroSubtitle = "Ihr Sanierungs-Experte in " . $cityName;
}

$areaList = $currentLocation['areas'];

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
    
    <meta property="og:title" content="Komplettsanierung in <?php echo $cityName; ?> | Baubora">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:image" content="https://baubora.de/assets/referenzen/sanierung1.png">
    <meta property="og:url" content="https://baubora.de/komplettsanierung-<?php echo $citySlug; ?>.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="de_DE">
    
    <link rel="canonical" href="https://baubora.de/komplettsanierung-<?php echo $citySlug; ?>.php">
    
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

        /* ==================== ANIMATIONEN ==================== */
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

        /* Scroll Reveal Classes */
        .reveal-fade-up,
        .reveal-fade-left,
        .reveal-fade-right,
        .reveal-scale {
            opacity: 0;
            visibility: hidden;
        }

        .reveal-fade-up.revealed,
        .reveal-fade-left.revealed,
        .reveal-fade-right.revealed,
        .reveal-scale.revealed {
            visibility: visible;
        }

        .reveal-fade-up.revealed { animation: fadeInUp 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; }
        .reveal-fade-left.revealed { animation: fadeInLeft 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; }
        .reveal-fade-right.revealed { animation: fadeInRight 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; }
        .reveal-scale.revealed { animation: fadeInScale 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; }

        .delay-1 { animation-delay: 0.1s !important; }
        .delay-2 { animation-delay: 0.2s !important; }
        .delay-3 { animation-delay: 0.3s !important; }
        .delay-4 { animation-delay: 0.4s !important; }
        .delay-5 { animation-delay: 0.5s !important; }
        .delay-6 { animation-delay: 0.6s !important; }

        .page-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        /* HERO SECTION */
        .hero {
            position: relative;
            width: 100%;
            padding: 100px 5% 100px;
            background: linear-gradient(135deg, rgba(18,34,126,.92), rgba(30,58,138,.88)), url('assets/referenzen/sanierung1.png');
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
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 72px);
            line-height: 1.05;
            font-weight: 900;
            letter-spacing: -1.5px;
            margin-bottom: 22px;
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero p {
            max-width: 760px;
            margin: 0 auto 34px;
            font-size: clamp(16px, 2vw, 21px);
            line-height: 1.8;
            color: rgba(255,255,255,.9);
            animation: fadeInUp 0.8s ease-out 0.1s forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease-out 0.2s forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        /* BUTTONS */
        .btn-primary,
        .btn-secondary,
        .btn-outline {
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
        .btn-primary:hover { transform: translateY(-3px) scale(1.02); box-shadow: 0 24px 55px rgba(0,0,0,.28); }

        .btn-secondary {
            color: #fff;
            border: 1px solid rgba(255,255,255,.35);
            background: rgba(255,255,255,.1);
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,.25);
            transform: translateY(-3px);
            border-color: rgba(255,255,255,.5);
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
            box-shadow: 0 10px 25px rgba(18,34,126,0.3);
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

        .intro-card,
        .highlight-card {
            background: #fff;
            border-radius: 30px;
            padding: 32px;
            box-shadow: 0 20px 55px rgba(15,23,42,.08);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .intro-card:hover,
        .highlight-card:hover {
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

        .eyebrow i { transition: transform 0.3s; }
        .eyebrow:hover i { transform: rotate(10deg); }

        .intro-card h2,
        .section-title h2 {
            color: #12227E;
            font-size: clamp(28px, 4vw, 44px);
            line-height: 1.15;
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 18px;
        }

        .intro-card p,
        .section-title p {
            color: #4b5563;
            line-height: 1.8;
            font-size: 17px;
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
            line-height: 1.6;
            color: rgba(255,255,255,.92);
            transition: transform 0.2s;
        }

        .check-list li:hover { transform: translateX(5px); }
        .check-list i { color: #6ee7b7; margin-top: 4px; }

        /* SERVICES GRID */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-top: 45px;
        }

        .service-card {
            background: #fff;
            padding: 28px 20px;
            border-radius: 28px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 18px 45px rgba(15,23,42,.07);
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            text-align: center;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            display: block;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(18,34,126,0.05), transparent);
            transition: left 0.5s;
        }

        .service-card:hover::before { left: 100%; }
        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 55px rgba(15,23,42,.15);
            border-color: rgba(18,34,126,0.2);
        }

        .service-icon {
            width: 65px;
            height: 65px;
            border-radius: 20px;
            background: #eef2ff;
            color: #12227E;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 18px;
            transition: all 0.3s;
        }

        .service-card:hover .service-icon {
            transform: scale(1.05) rotate(3deg);
            background: #12227E;
            color: #fff;
        }

        .service-card h3 {
            color: #12227E;
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: 900;
        }

        .service-card p {
            color: #6b7280;
            line-height: 1.6;
            font-size: 14px;
        }

        .link-arrow {
            color: #f59e0b;
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: gap 0.3s;
        }

        .service-card:hover .link-arrow {
            gap: 12px;
        }

        /* COMPARISON SECTION */
        .comparison-section {
            background: linear-gradient(135deg, #fef9e8 0%, #fff8eb 100%);
            border-radius: 40px;
            padding: 50px;
            margin-top: 50px;
            box-shadow: 0 20px 45px rgba(15,23,42,.08);
        }

        .comparison-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .comparison-header h2 {
            color: #12227E;
            font-size: clamp(28px, 4vw, 40px);
            font-weight: 900;
            margin-bottom: 16px;
        }

        .comparison-header p {
            color: #4b5563;
            font-size: 17px;
            line-height: 1.7;
            max-width: 800px;
            margin: 0 auto;
        }

        .three-columns {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 40px;
        }

        .comparison-card {
            background: #fff;
            border-radius: 28px;
            padding: 30px 24px;
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .comparison-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.12);
        }

        .card-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
        }

        .comparison-card:nth-child(1) .card-icon {
            background: #e0e7ff;
            color: #1e3a8a;
        }
        .comparison-card:nth-child(2) .card-icon {
            background: #fed7aa;
            color: #b45309;
        }
        .comparison-card:nth-child(3) .card-icon {
            background: #ccfbf1;
            color: #0f766e;
        }

        .comparison-card h3 {
            font-size: 24px;
            font-weight: 900;
            text-align: center;
            margin-bottom: 20px;
        }
        .comparison-card:nth-child(1) h3 { color: #1e3a8a; }
        .comparison-card:nth-child(2) h3 { color: #b45309; }
        .comparison-card:nth-child(3) h3 { color: #0f766e; }

        .comparison-card h4 {
            font-size: 16px;
            font-weight: 700;
            color: #374151;
            margin: 15px 0 8px;
            border-left: 3px solid currentColor;
            padding-left: 12px;
        }
        .comparison-card:nth-child(1) h4 { border-left-color: #1e3a8a; }
        .comparison-card:nth-child(2) h4 { border-left-color: #b45309; }
        .comparison-card:nth-child(3) h4 { border-left-color: #0f766e; }

        .comparison-card ul {
            list-style: none;
            padding: 0;
        }
        .comparison-card li {
            padding: 6px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #4b5563;
        }
        .comparison-card li i {
            width: 20px;
            font-size: 14px;
        }
        .comparison-card:nth-child(1) li i { color: #1e3a8a; }
        .comparison-card:nth-child(2) li i { color: #b45309; }
        .comparison-card:nth-child(3) li i { color: #0f766e; }

        .comparison-highlight {
            background: #eef2ff;
            border-radius: 20px;
            padding: 25px 30px;
            margin-top: 25px;
            border-left: 6px solid #f59e0b;
        }

        .comparison-highlight p {
            color: #1e3a8a;
            font-weight: 500;
            line-height: 1.7;
        }

        .comparison-highlight i {
            color: #f59e0b;
            margin-right: 10px;
        }

        .baubora-box {
            background: linear-gradient(135deg, #12227E, #1e3a8a);
            border-radius: 24px;
            padding: 35px;
            margin-top: 35px;
            text-align: center;
            color: #fff;
        }

        .baubora-box h3 {
            font-size: 26px;
            font-weight: 900;
            margin-bottom: 15px;
        }

        .baubora-box p {
            font-size: 16px;
            line-height: 1.7;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto 20px;
        }

        .baubora-box .btn-outline-light {
            background: transparent;
            border: 2px solid rgba(255,255,255,0.5);
            color: #fff;
            padding: 12px 30px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .baubora-box .btn-outline-light:hover {
            background: #fff;
            color: #12227E;
            border-color: #fff;
        }

        /* PLANNING SECTION */
        .planning-section {
            background: linear-gradient(135deg, #f0f4ff 0%, #e8edf8 100%);
            border-radius: 40px;
            margin: 0;
            padding: 50px;
            transition: all 0.3s;
        }

        .planning-section:hover {
            box-shadow: 0 20px 45px rgba(15,23,42,.1);
        }

        .planning-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .planning-content h3 {
            color: #12227E;
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 20px;
        }

        .planning-features {
            display: grid;
            gap: 12px;
            margin: 20px 0;
        }

        .planning-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            padding: 8px 0;
            transition: transform 0.2s;
        }

        .planning-feature:hover {
            transform: translateX(5px);
        }

        .planning-feature i {
            color: #10b981;
            font-size: 20px;
            transition: transform 0.2s;
        }

        .planning-feature:hover i {
            transform: scale(1.1);
        }

        .planning-image {
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .planning-image:hover {
            transform: scale(1.02);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .planning-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s;
        }

        .planning-image:hover img { transform: scale(1.05); }

        /* PROCESS SECTION */
        .process { background: #f8fafc; }

        .steps {
            display: grid;
            gap: 20px;
            margin-top: 45px;
            counter-reset: step;
        }

        .step {
            counter-increment: step;
            background: #fff;
            border-radius: 24px;
            padding: 24px 28px;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 20px;
            align-items: start;
            border: 1px solid #e5e7eb;
            box-shadow: 0 14px 35px rgba(15,23,42,.06);
            transition: all 0.3s ease;
        }

        .step:hover {
            transform: translateX(8px);
            border-left: 4px solid #12227E;
            box-shadow: 0 20px 45px rgba(15,23,42,.12);
        }

        .step::before {
            content: counter(step);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #12227E;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 18px;
            transition: all 0.3s;
        }

        .step:hover::before {
            transform: scale(1.1);
            background: #f59e0b;
        }

        .step h3 {
            color: #12227E;
            font-size: 19px;
            margin-bottom: 8px;
            font-weight: 900;
        }

        .step p {
            color: #6b7280;
            line-height: 1.6;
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
            padding: 10px 20px;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .location-link:hover {
            transform: translateY(-3px) scale(1.05);
            background: #12227E;
            color: #fff;
            border-color: #12227E;
            box-shadow: 0 15px 30px rgba(18,34,126,0.2);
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
            line-height: 1.8;
            font-size: 18px;
            position: relative;
            z-index: 2;
        }

        .cta-section .btn-primary {
            position: relative;
            z-index: 2;
            background: #fff;
            color: #12227E;
            transition: all 0.3s;
        }

        .cta-section .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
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
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 25px 50px rgba(245,158,11,0.5);
            animation: none;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .services-grid { grid-template-columns: repeat(2, 1fr); }
        }
        
        @media (max-width: 992px) {
            .intro-grid { grid-template-columns: 1fr; }
            .services-grid { grid-template-columns: repeat(2, 1fr); }
            .planning-grid { grid-template-columns: 1fr; }
            .planning-section { padding: 35px; }
            .section { padding: 60px 5%; }
            .hero { background-attachment: scroll; }
            .three-columns { grid-template-columns: 1fr; gap: 20px; }
            .comparison-section { padding: 30px 20px; }
        }
        
        @media (max-width: 768px) {
            .hero { padding: 60px 5% 70px; }
            .hero h1 { font-size: 36px; letter-spacing: -0.8px; }
            .hero-actions { flex-direction: column; align-items: center; }
            .btn-primary, .btn-secondary, .btn-outline { width: 100%; max-width: 280px; }
            .services-grid { grid-template-columns: 1fr; gap: 20px; }
            .step { grid-template-columns: 1fr; text-align: center; }
            .step::before { margin: 0 auto; }
            .fixed-calculator { right: 16px; bottom: 16px; }
            .calc-fixed-btn { padding: 12px 20px; font-size: 13px; gap: 8px; }
        }
        
        @media (max-width: 480px) {
            .hero { padding: 50px 5% 60px; }
            .hero h1 { font-size: 32px; }
            .service-card { padding: 22px 16px; }
            .section-title { margin-bottom: 35px; }
            .planning-section { padding: 25px; }
            .planning-content h3 { font-size: 24px; }
            .calc-fixed-btn span { display: inline-block; font-size: 11px; }
            .calc-fixed-btn { padding: 10px 16px; }
            .location-link { padding: 8px 16px; font-size: 13px; }
        }
        
        @media (min-width: 430px) and (min-height: 900px) {
            .fixed-calculator { bottom: 30px; right: 30px; }
            .calc-fixed-btn { padding: 16px 28px; font-size: 16px; }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <section class="hero">
        <div class="hero-inner">
            <div class="hero-badge">
                <i class="fa-solid fa-building"></i>
                <?php echo $heroSubtitle; ?>
            </div>
            <h1><?php echo $heroTitle; ?></h1>
            <p>
                Wir sanieren Ihre Wohnung oder Ihr Haus in <?php echo $cityName; ?><?php echo $parentCity ? ", " . $parentCity : ""; ?> – modern, effizient und nachhaltig.
                Von der energetischen Modernisierung bis zur kompletten Haussanierung aus einer Hand.
            </p>
            <div class="hero-actions">
                <a href="kontakt.php" class="btn-primary">
                    Kostenlos beraten lassen
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="sanierung.php" class="btn-secondary">
                    Komplettsanierungkostenrechner <i class="fa-solid fa-calculator"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="intro-grid">
                <div class="intro-card reveal-fade-left">
                    <div class="eyebrow">
                        <i class="fa-solid fa-building"></i>
                        Komplettsanierung aus einer Hand
                    </div>
                    <h2>Ihr Gebäude – modern, sicher und zukunftsfähig</h2>
                    <p>
                        Eine professionelle Komplettsanierung steigert nicht nur den Wohnkomfort, sondern auch den Wert Ihrer Immobilie.
                        Baubora begleitet Sie von der ersten Idee bis zur fertigen Übergabe: Planung, Förderung, 
                        Dämmung, Heizung, Fenster, Fassade und Innenausbau – in <?php echo $cityName; ?><?php echo $parentCity ? " (" . $parentCity . ")" : ""; ?>.
                    </p>
                </div>
                <div class="highlight-card reveal-fade-right">
                    <h3>Warum Baubora?</h3>
                    <ul class="check-list">
                        <li><i class="fa-solid fa-check-circle"></i> Kostenlose Beratung und transparente Planung</li>
                        <li><i class="fa-solid fa-check-circle"></i> Faire Festpreise ohne böse Überraschungen</li>
                        <li><i class="fa-solid fa-check-circle"></i> Förderberatung für KfW & BAFA</li>
                        <li><i class="fa-solid fa-check-circle"></i> Alles aus einer Hand – von Analyse bis Abnahme</li>
                        <li><i class="fa-solid fa-check-circle"></i> Moderne Materialien und hochwertige Ausführung</li>
                        <li><i class="fa-solid fa-check-circle"></i> 5 Jahre Garantie auf alle Sanierungsarbeiten</li>
                    </ul>
                </div>
            </div>

            <div class="services-grid">
                <a href="leistungen/wohnungsanierung-muenchen.php" class="service-card reveal-scale delay-1">
                    <div class="service-icon"><i class="fa-solid fa-home"></i></div>
                    <h3>Wohnungsanierung</h3>
                    <p>Komplette oder teilweise Modernisierung Ihrer Wohnung – von der Abnahme bis zur Übergabe.</p>
                    <span class="link-arrow">Jetzt entdecken <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="leistungen/haussanierung-muenchen.php" class="service-card reveal-scale delay-2">
                    <div class="service-icon"><i class="fa-solid fa-building"></i></div>
                    <h3>Haussanierung</h3>
                    <p>Von der Fassade bis zum Keller – wir sanieren Ihr Haus fachgerecht und effizient.</p>
                    <span class="link-arrow">Jetzt entdecken <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="leistungen/energetische-sanierung-muenchen.php" class="service-card reveal-scale delay-3">
                    <div class="service-icon"><i class="fa-solid fa-leaf"></i></div>
                    <h3>Energetische Sanierung</h3>
                    <p>Senken Sie Ihre Energiekosten mit moderner Dämmung, Fenstern und Heizungstechnik.</p>
                    <span class="link-arrow">Jetzt entdecken <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="leistungen/badsanierung-muenchen.php" class="service-card reveal-scale delay-4">
                    <div class="service-icon"><i class="fa-solid fa-bath"></i></div>
                    <h3>Badsanierung</h3>
                    <p>Modernisierung Ihres Badezimmers mit neuer Dusche, Wanne, Fliesen und Sanitärobjekten.</p>
                    <span class="link-arrow">Jetzt entdecken <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>

            <!-- COMPARISON SECTION -->
            <div class="comparison-section reveal-fade-up">
                <div class="comparison-header">
                    <div class="eyebrow" style="justify-content: center;">
                        <i class="fa-solid fa-clipboard-list"></i> Was braucht Ihr Haus wirklich?
                    </div>
                    <h2>Sanierung, Renovierung oder Modernisierung?</h2>
                    <p>Viele Eigentümer möchten ihr Haus verbessern, wissen aber nicht genau, ob eine Renovierung, Sanierung oder Modernisierung notwendig ist. Die Begriffe werden im Alltag oft gleich verwendet, beschreiben jedoch unterschiedliche Maßnahmen. Wer den Unterschied kennt, kann bessere Entscheidungen treffen und unnötige Kosten vermeiden.</p>
                </div>

                <div class="three-columns">
                    <div class="comparison-card">
                        <div class="card-icon"><i class="fa-solid fa-paint-roller"></i></div>
                        <h3>Renovierung</h3>
                        <p style="text-align: center; color: #6b7280; margin-bottom: 20px;"><strong>Wenn das Haus wieder schön aussehen soll</strong></p>
                        <h4>Typische Arbeiten</h4>
                        <ul>
                            <li><i class="fa-solid fa-check"></i> Wände streichen oder tapezieren</li>
                            <li><i class="fa-solid fa-check"></i> Bodenbeläge erneuern</li>
                            <li><i class="fa-solid fa-check"></i> Innentüren aufarbeiten</li>
                            <li><i class="fa-solid fa-check"></i> Decken und Oberflächen verschönern</li>
                        </ul>
                        <h4>Wann sinnvoll?</h4>
                        <p style="font-size: 14px; color: #4b5563; margin-top: 5px;">Das Gebäude ist technisch in gutem Zustand, benötigt aber eine optische Auffrischung.</p>
                    </div>

                    <div class="comparison-card">
                        <div class="card-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                        <h3>Sanierung</h3>
                        <p style="text-align: center; color: #6b7280; margin-bottom: 20px;"><strong>Wenn Schäden behoben werden müssen</strong></p>
                        <h4>Typische Maßnahmen</h4>
                        <ul>
                            <li><i class="fa-solid fa-check"></i> Schimmelbeseitigung</li>
                            <li><i class="fa-solid fa-check"></i> Feuchtigkeitsschäden beheben</li>
                            <li><i class="fa-solid fa-check"></i> Dachsanierung & Fassadensanierung</li>
                            <li><i class="fa-solid fa-check"></i> Erneuerung von Wasser- und Elektroleitungen</li>
                        </ul>
                        <h4>Wann notwendig?</h4>
                        <p style="font-size: 14px; color: #4b5563; margin-top: 5px;">Wenn Bausubstanz oder technische Infrastruktur beeinträchtigt sind.</p>
                    </div>

                    <div class="comparison-card">
                        <div class="card-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h3>Modernisierung</h3>
                        <p style="text-align: center; color: #6b7280; margin-bottom: 20px;"><strong>Das Haus fit für die Zukunft machen</strong></p>
                        <h4>Typische Maßnahmen</h4>
                        <ul>
                            <li><i class="fa-solid fa-check"></i> Austausch alter Fenster</li>
                            <li><i class="fa-solid fa-check"></i> Wärmedämmung von Fassade und Dach</li>
                            <li><i class="fa-solid fa-check"></i> Installation moderner Heizsysteme</li>
                            <li><i class="fa-solid fa-check"></i> Smart-Home-Technologien</li>
                        </ul>
                        <h4>Warum modernisieren?</h4>
                        <p style="font-size: 14px; color: #4b5563; margin-top: 5px;">Steigerung von Wohnkomfort, Energieeffizienz und Immobilienwert.</p>
                    </div>
                </div>

                <div class="comparison-highlight">
                    <p><i class="fa-solid fa-lightbulb"></i> <strong>Der Unterschied auf einen Blick:</strong> Renovierung = optische Verbesserung | Sanierung = Schäden beseitigen & Werterhalt | Modernisierung = technische Verbesserung & Wertsteigerung</p>
                </div>

                <div class="baubora-box">
                    <h3>BAUBORA – Ihr Partner für professionelle Komplettsanierungen</h3>
                    <p>Ob einzelne Sanierungsarbeiten oder die komplette Erneuerung Ihres Hauses – BAUBORA begleitet Sie von der Planung bis zur Fertigstellung. Wir analysieren den Zustand Ihrer Immobilie, beraten Sie transparent und entwickeln ein individuelles Sanierungskonzept, das zu Ihren Anforderungen und Ihrem Budget passt. Werterhalt, Wohnkomfort und Energieeffizienz – alles aus einer Hand.</p>
                    <a href="kontakt.php" class="btn-outline-light">Jetzt kostenlos beraten lassen <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="planning-section reveal-fade-up">
                <div class="planning-grid">
                    <div class="planning-content">
                        <div class="eyebrow">
                            <i class="fa-solid fa-ruler-combined"></i>
                            Von der Idee zur Umsetzung
                        </div>
                        <h3>Professionelle Planung & Bauleitung in <?php echo $cityName; ?></h3>
                        <p>Erfolgreiche Sanierungsprojekte brauchen mehr als nur Handwerker – sie brauchen durchdachte Planung und professionelle Bauleitung. Baubora bietet Ihnen beides aus einer Hand.</p>
                        <div class="planning-features">
                            <div class="planning-feature"><i class="fa-solid fa-check-circle"></i><span>Individuelle Sanierungsplanung</span></div>
                            <div class="planning-feature"><i class="fa-solid fa-check-circle"></i><span>Förderberatung (KfW, BAFA)</span></div>
                            <div class="planning-feature"><i class="fa-solid fa-check-circle"></i><span>Bauleitung & Qualitätssicherung</span></div>
                            <div class="planning-feature"><i class="fa-solid fa-check-circle"></i><span>Kostenkontrolle & Termintreue</span></div>
                            <div class="planning-feature"><i class="fa-solid fa-check-circle"></i><span>Abnahme & Übergabe</span></div>
                        </div>
                        <a href="planung-bauleitung-muenchen.php" class="btn-outline" style="margin-top: 20px; display: inline-flex;">
                            Mehr zur Planung & Bauleitung
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="planning-image">
                        <img src="assets/referenzen/sanierung7.png" alt="Architektur Planung <?php echo $cityName; ?>" onerror="this.src='https://placehold.co/600x400/12227E/white?text=Planung+%26+Bauleitung'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section process">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow"><i class="fa-solid fa-list-check"></i> Ablauf</div>
                <h2>So einfach läuft Ihre Sanierung mit Baubora</h2>
                <p>Transparent, strukturiert und verständlich – damit Sie immer wissen, was als Nächstes passiert.</p>
            </div>
            <div class="steps">
                <div class="step reveal-fade-left delay-1"><div><h3>Kostenlose Beratung durch zertifizierte Sachverständige</h3><p>Wir analysieren Ihr Vorhaben, prüfen die baulichen Gegebenheiten und beraten Sie umfassend und unverbindlich.</p></div></div>
                <div class="step reveal-fade-left delay-2"><div><h3>Kostenlose Planung & Visualisierung</h3><p>Profitieren Sie von unserer kostenlosen 3D-Badplanung sowie der kostenlosen Elektroplanung. So erhalten Sie bereits vor Baubeginn eine klare Vorstellung Ihres Projekts.</p></div></div>
                <div class="step reveal-fade-left delay-3"><div><h3>Transparentes Angebot mit Festpreisgarantie</h3><p>Sie erhalten ein detailliertes Angebot ohne versteckte Kosten. Mit unserer Festpreisgarantie haben Sie von Anfang an volle Planungssicherheit.</p></div></div>
                <div class="step reveal-fade-left delay-4"><div><h3>Professionelle Ausführung & Fotodokumentation</h3><p>Unsere erfahrenen Fachkräfte setzen Ihr Projekt termingerecht und fachgerecht um. Alle wichtigen Arbeitsschritte werden dokumentiert und für Sie nachvollziehbar festgehalten.</p></div></div>
                <div class="step reveal-fade-left delay-5"><div><h3>Qualitätskontrolle & Übergabe</h3><p>Nach Fertigstellung prüfen wir gemeinsam alle Leistungen und übergeben Ihnen Ihr modernisiertes Zuhause in einwandfreiem Zustand.</p></div></div>
            </div>
        </div>
    </section>

    <!-- ALL LOCATIONS SECTION - DINAMIK -->
    <section class="section">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow" style="justify-content: center;">
                    <i class="fa-solid fa-map-marked-alt"></i> 
                    Alle Standorte
                </div>
                <h2>Komplettsanierung in allen Stadtteilen und Umland</h2>
                <p>Wir sind für Sie da – in ganz München, allen Stadtteilen und den umliegenden Städten.</p>
            </div>
            
            <div style="text-align: center; margin-bottom: 30px;">
                <h3 style="color: #12227E; font-size: 22px; margin-bottom: 15px;">📍 München Stadtteile</h3>
                <div class="areas">
                    <a href="komplettsanierung.php?district=schwabing" class="location-link reveal-scale delay-1">Schwabing</a>
                    <a href="komplettsanierung.php?district=sendling" class="location-link reveal-scale delay-2">Sendling</a>
                    <a href="komplettsanierung.php?district=giesing" class="location-link reveal-scale delay-3">Giesing</a>
                    <a href="komplettsanierung.php?district=pasing" class="location-link reveal-scale delay-4">Pasing</a>
                    <a href="komplettsanierung.php?district=bogenhausen" class="location-link reveal-scale delay-5">Bogenhausen</a>
                    <a href="komplettsanierung.php?district=maxvorstadt" class="location-link reveal-scale delay-6">Maxvorstadt</a>
                    <a href="komplettsanierung.php?district=haidhausen" class="location-link reveal-scale delay-1">Haidhausen</a>
                    <a href="komplettsanierung.php?district=neuhausen" class="location-link reveal-scale delay-2">Neuhausen</a>
                    <a href="komplettsanierung.php?district=laim" class="location-link reveal-scale delay-3">Laim</a>
                    <a href="komplettsanierung.php?district=berg-am-laim" class="location-link reveal-scale delay-4">Berg am Laim</a>
                    <a href="komplettsanierung.php?district=muenchen-mitte" class="location-link reveal-scale delay-5">München Mitte</a>
                    <a href="komplettsanierung.php?district=muenchen-nord" class="location-link reveal-scale delay-6">München Nord</a>
                    <a href="komplettsanierung.php?district=muenchen-sued" class="location-link reveal-scale delay-1">München Süd</a>
                    <a href="komplettsanierung.php?district=muenchen-ost" class="location-link reveal-scale delay-2">München Ost</a>
                    <a href="komplettsanierung.php?district=muenchen-west" class="location-link reveal-scale delay-3">München West</a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <h3 style="color: #12227E; font-size: 22px; margin-bottom: 15px;">🏙️ Umland & Städte</h3>
                <div class="areas">
                    <a href="komplettsanierung.php?city=muenchen" class="location-link reveal-scale delay-1">München</a>
                    <a href="komplettsanierung.php?city=fuerstenfeldbruck" class="location-link reveal-scale delay-2">Fürstenfeldbruck</a>
                    <a href="komplettsanierung.php?city=dachau" class="location-link reveal-scale delay-3">Dachau</a>
                    <a href="komplettsanierung.php?city=starnberg" class="location-link reveal-scale delay-4">Starnberg</a>
                    <a href="komplettsanierung.php?city=erding" class="location-link reveal-scale delay-5">Erding</a>
                    <a href="komplettsanierung.php?city=ebersberg" class="location-link reveal-scale delay-6">Ebersberg</a>
                    <a href="komplettsanierung.php?city=germering" class="location-link reveal-scale delay-1">Germering</a>
                    <a href="komplettsanierung.php?city=unterschleissheim" class="location-link reveal-scale delay-2">Unterschleißheim</a>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <h2 class="reveal-fade-up">Bereit für Ihre Sanierung in <?php echo $cityName; ?>?</h2>
            <p class="reveal-fade-up delay-1">Starten Sie jetzt mit einer kostenlosen Anfrage. Baubora meldet sich schnellstmöglich und berät Sie persönlich zu Ihrem Projekt.</p>
            <a href="kontakt.php" class="btn-primary reveal-scale delay-2">Jetzt kostenlos anfragen <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>

</div>

<div class="fixed-calculator">
    <a href="sanierung.php" class="calc-fixed-btn">
        <i class="fa-solid fa-calculator"></i>
        <span>Komplettsanierungkostenrechner</span>
        <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>

<script>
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