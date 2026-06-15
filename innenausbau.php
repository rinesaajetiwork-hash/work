<?php
// innenausbau-template.php
// DINAMIK PËR TË GJITHA QYTETET DHE LAGJET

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
    $pageTitle = "Innenausbau in " . $cityName . ", " . $parentCity . " - Professionelle Ausbauarbeiten für Ihr Zuhause | Baubora";
    $pageDescription = "Professioneller Innenausbau in " . $cityName . ", " . $parentCity . ": Malerarbeiten, Fliesenlegen, Bodenverlegung, Sanitärinstallation. Ihr Partner für hochwertigen Innenausbau zum Festpreis.";
    $pageKeywords = "Innenausbau " . $cityName . ", Malerarbeiten " . $cityName . ", Fliesenlegen " . $cityName . ", Bodenverlegung " . $cityName;
    $heroTitle = "Professioneller Innenausbau in " . $cityName . " – Perfekte Räume für Ihr Zuhause";
    $heroSubtitle = "Innenausbau in " . $cityName . ", " . $parentCity;
} else {
    $pageTitle = "Innenausbau in " . $cityName . " - Professionelle Ausbauarbeiten für Ihr Zuhause | Baubora";
    $pageDescription = "Professioneller Innenausbau in " . $cityName . ": Malerarbeiten, Fliesenlegen, Bodenverlegung, Sanitärinstallation. Ihr Partner für hochwertigen Innenausbau zum Festpreis.";
    $pageKeywords = "Innenausbau " . $cityName . ", Malerarbeiten " . $cityName . ", Fliesenlegen " . $cityName . ", Bodenverlegung " . $cityName;
    $heroTitle = "Professioneller Innenausbau in " . $cityName . " – Perfekte Räume für Ihr Zuhause";
    $heroSubtitle = "Innenausbau in " . $cityName;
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
    
    <meta property="og:title" content="Innenausbau in <?php echo $cityName; ?> | Baubora">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:image" content="https://baubora.de/assets/referenzen/innenausbau-hero.jpg">
    <meta property="og:url" content="https://baubora.de/innenausbau-<?php echo $citySlug; ?>.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="de_DE">
    
    <link rel="canonical" href="https://baubora.de/innenausbau-<?php echo $citySlug; ?>.php">
    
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

        .page-wrapper { width: 100%; }

        /* HERO SECTION */
        .hero {
            position: relative;
            padding: 70px 5% 80px;
            background: linear-gradient(135deg, rgba(18,34,126,.92), rgba(30,58,138,.88)), url('assets/referenzen/innenausbau-hero.jpg');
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
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #f59e0b, #12227E, #f59e0b);
        }

        .hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 999px;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.24);
            backdrop-filter: blur(10px);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 56px);
            line-height: 1.15;
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 18px;
            animation: fadeInUp 0.8s ease-out 0.1s forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero p {
            max-width: 650px;
            margin: 0 auto 25px;
            font-size: clamp(15px, 1.8vw, 18px);
            line-height: 1.6;
            color: rgba(255,255,255,.92);
            animation: fadeInUp 0.8s ease-out 0.2s forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-bottom: 25px;
            animation: fadeInUp 0.8s ease-out 0.15s forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat i {
            font-size: 28px;
            color: #f59e0b;
            margin-bottom: 6px;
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
            animation: fadeInUp 0.8s ease-out 0.3s forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .btn-primary, .btn-secondary, .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 0 28px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 800;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .btn-primary {
            background: #fff;
            color: #12227E;
            box-shadow: 0 18px 30px rgba(0,0,0,.25);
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
        .btn-primary:hover { transform: translateY(-3px) scale(1.02); box-shadow: 0 25px 40px rgba(0,0,0,.3); }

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

        .section {
            padding: 60px 5%;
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
            border-radius: 32px;
            padding: 28px;
            box-shadow: 0 20px 45px rgba(15,23,42,.08);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .intro-card:hover, .highlight-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 55px rgba(15,23,42,.12);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #12227E;
            font-weight: 900;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }

        .eyebrow i { color: #f59e0b; }

        .intro-card h2, .section-title h2 {
            color: #12227E;
            font-size: clamp(28px, 4vw, 38px);
            line-height: 1.2;
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 18px;
        }

        .intro-card p, .section-title p {
            color: #4b5563;
            line-height: 1.7;
            font-size: 15px;
        }

        .highlight-card {
            background: linear-gradient(145deg, #12227E, #1e3a8a);
            color: #fff;
        }

        .highlight-card h3 { font-size: 24px; font-weight: 900; margin-bottom: 18px; }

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
        .check-list i { color: #6ee7b7; margin-top: 3px; font-size: 16px; }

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
            box-shadow: 0 18px 35px rgba(15,23,42,.07);
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 50px rgba(15,23,42,.15);
            border-color: rgba(18,34,126,0.2);
        }

        .service-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            background: #eef2ff;
            color: #12227E;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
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
            font-size: 13px;
        }

        /* DEEP CONTENT SECTIONS */
        .deep-content-wrap {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-top: 30px;
        }

        .deep-content-card {
            background: #fff;
            border-radius: 28px;
            padding: 30px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .deep-content-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0,0,0,0.1);
        }

        .deep-content-card h2, .deep-content-card h3 {
            color: #12227E;
            font-weight: 900;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .deep-content-card h2 i, .deep-content-card h3 i { color: #f59e0b; font-size: 24px; }
        .deep-content-card h2 { font-size: 24px; }
        .deep-content-card h3 { font-size: 20px; }

        .deep-content-card p {
            color: #4b5563;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .deep-content-list {
            list-style: none;
            margin: 18px 0 5px;
        }

        .deep-content-list li {
            padding: 8px 0;
            display: flex;
            gap: 10px;
            color: #374151;
            font-size: 14px;
            border-bottom: 1px solid #f3f4f6;
        }

        .deep-content-list li:last-child { border-bottom: none; }
        .deep-content-list li::before { content: '✓'; color: #10b981; font-weight: 900; }

        /* PROCESS STEPS */
        .process { background: #f8fafc; }

        .steps {
            display: grid;
            gap: 20px;
            margin-top: 40px;
            counter-reset: step;
        }

        .step {
            counter-increment: step;
            background: #fff;
            border-radius: 24px;
            padding: 22px 28px;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 20px;
            align-items: start;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .step:hover {
            transform: translateX(8px);
            border-left: 4px solid #12227E;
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
        }

        .step h3 { color: #12227E; font-size: 18px; margin-bottom: 8px; font-weight: 900; }
        .step p { color: #6b7280; line-height: 1.6; font-size: 14px; }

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
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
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
            padding: 70px 5%;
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

        .cta-section h2 { font-size: clamp(30px, 4vw, 42px); font-weight: 900; margin-bottom: 18px; position: relative; z-index: 2; }
        .cta-section p { max-width: 650px; margin: 0 auto 25px; color: rgba(255,255,255,.9); font-size: 16px; position: relative; z-index: 2; }
        .cta-section .btn-primary { position: relative; z-index: 2; background: #fff; color: #12227E; }
        .cta-section .btn-primary:hover { transform: scale(1.05); }

        /* FIXED CALCULATOR */
        .fixed-calculator {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 9999;
        }

        .calc-fixed-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #fff;
            padding: 14px 24px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 900;
            box-shadow: 0 16px 40px rgba(245,158,11,0.4);
            animation: float 3s ease-in-out infinite;
        }

        .calc-fixed-btn:hover { transform: translateY(-5px); animation: none; }

        @media (max-width: 1200px) {
            .services-grid { grid-template-columns: repeat(2, 1fr); }
            .deep-content-wrap { grid-template-columns: 1fr; }
        }

        @media (max-width: 992px) {
            .intro-grid { grid-template-columns: 1fr; }
            .section { padding: 50px 5%; }
            .hero { padding: 60px 5% 70px; background-attachment: scroll; }
        }

        @media (max-width: 768px) {
            .hero { padding: 50px 5% 60px; }
            .hero-stats { gap: 20px; }
            .hero-stat .stat-number { font-size: 20px; }
            .hero-stat i { font-size: 22px; }
            .hero-actions { flex-direction: column; align-items: center; }
            .btn-primary, .btn-secondary { width: 100%; max-width: 260px; min-height: 44px; font-size: 13px; }
            .services-grid { grid-template-columns: 1fr; gap: 20px; }
            .step { grid-template-columns: 1fr; text-align: center; gap: 15px; }
            .step::before { margin: 0 auto; }
            .fixed-calculator { right: 16px; bottom: 16px; }
            .calc-fixed-btn { padding: 12px 18px; font-size: 12px; gap: 8px; }
        }

        @media (max-width: 480px) {
            .hero { padding: 40px 5% 50px; }
            .hero h1 { font-size: 28px; }
            .hero-badge { font-size: 11px; padding: 6px 14px; margin-bottom: 15px; }
            .hero p { font-size: 14px; margin-bottom: 20px; }
            .section-title h2 { font-size: 28px; }
            .deep-content-card { padding: 20px; }
            .step { padding: 18px; }
            .location-link { padding: 8px 16px; font-size: 12px; }
        }
        /* HERO STATISTICS */
.hero-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-bottom: 35px;
    animation: fadeInUp 0.8s ease-out 0.15s forwards;
    opacity: 0;
    transform: translateY(30px);
    flex-wrap: wrap;
}

.hero-stat {
    text-align: center;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 12px 24px;
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s ease;
}

.hero-stat:hover {
    transform: translateY(-5px);
    background: rgba(255,255,255,0.2);
    border-color: rgba(255,255,255,0.4);
}

.hero-stat i {
    font-size: 24px;
    margin-right: 8px;
    color: #f59e0b;
}

.stat-number {
    font-size: 24px;
    font-weight: 900;
    margin: 0 5px;
}

.stat-label {
    font-size: 14px;
    font-weight: 500;
    opacity: 0.9;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-stats {
        gap: 15px;
    }
    
    .hero-stat {
        padding: 8px 16px;
    }
    
    .hero-stat i {
        font-size: 18px;
    }
    
    .stat-number {
        font-size: 18px;
    }
    
    .stat-label {
        font-size: 11px;
    }
}

@media (max-width: 550px) {
    .hero-stats {
        gap: 10px;
    }
    
    .hero-stat {
        padding: 6px 12px;
    }
    
    .hero-stat i {
        font-size: 14px;
        margin-right: 4px;
    }
    
    .stat-number {
        font-size: 13px;
    }
    
    .stat-label {
        font-size: 9px;
    }
}
    </style>
</head>

<body>

<div class="page-wrapper">

   <!-- HERO SECTION -->
<section class="hero" style="background: linear-gradient(135deg, rgba(18,34,126,.85), rgba(30,58,138,.85)), url('assets/referenzen/inneausbau.png'); background-size: fit; background-position: center; background-attachment: fixed;">
    <div class="hero-inner">
        <div class="hero-badge">
            <i class="fa-solid fa-tools"></i>
            <?php echo $heroSubtitle; ?>
        </div>
        <h1><?php echo $heroTitle; ?></h1>
        <p>
            Von der Idee bis zur fertigen Umsetzung – wir gestalten Ihre Räume nach Ihren Wünschen. Malerarbeiten, Fliesenlegen, Bodenverlegung und Sanitärinstallation aus einer Hand in <?php echo $cityName; ?><?php echo $parentCity ? ", " . $parentCity : ""; ?>.
        </p>
        
        <div class="hero-stats">
            <div class="hero-stat"><i class="fa-regular fa-calendar-check"></i><span class="stat-number">15+ Jahre</span><span class="stat-label">Erfahrung</span></div>
            <div class="hero-stat"><i class="fa-regular fa-smile"></i><span class="stat-number">800+</span><span class="stat-label">Zufriedene Kunden</span></div>
            <div class="hero-stat"><i class="fa-solid fa-clock"></i><span class="stat-number">2-8 Wochen</span><span class="stat-label">Typische Dauer</span></div>
        </div>
        
        <div class="hero-actions">
            <a href="kontakt.php" class="btn-primary">Kostenlos beraten lassen <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

    <!-- INTRO SECTION -->
    <section class="section">
        <div class="container">
            <div class="intro-grid">
                <div class="intro-card reveal-fade-left">
                    <div class="eyebrow"><i class="fa-solid fa-tools"></i> Innenausbau aus einer Hand</div>
                    <h2>Ihr Zuhause – perfekt geplant, professionell umgesetzt</h2>
                    <p>Wir verwandeln Ihre Räume in moderne, funktionale und hochwertige Wohlfühlorte. Vom ersten Entwurf bis zur schlüsselfertigen Übergabe – Baubora begleitet Sie zuverlässig durch Ihren Innenausbau in <?php echo $cityName; ?><?php echo $parentCity ? " (" . $parentCity . ")" : ""; ?>.</p>
                </div>
                <div class="highlight-card reveal-fade-right">
                    <h3>Warum Baubora?</h3>
                    <ul class="check-list">
                        <li><i class="fa-solid fa-check-circle"></i> Kostenlose Beratung und transparente Planung</li>
                        <li><i class="fa-solid fa-check-circle"></i> Faire Festpreise ohne böse Überraschungen</li>
                        <li><i class="fa-solid fa-check-circle"></i> Alles aus einer Hand – von der Planung bis zur Übergabe</li>
                        <li><i class="fa-solid fa-check-circle"></i> Moderne Materialien und hochwertige Ausführung</li>
                        <li><i class="fa-solid fa-check-circle"></i> Saubere, termingerechte Umsetzung</li>
                        <li><i class="fa-solid fa-check-circle"></i> 5 Jahre Garantie auf alle Arbeiten</li>
                    </ul>
                </div>
            </div>

            <!-- 4 SHËRBIMET KRYESORE -->
            <div class="section-title reveal-fade-up" style="margin-top: 50px;">
                <div class="eyebrow" style="justify-content: center;"><i class="fa-solid fa-cubes"></i> Unsere Leistungen</div>
                <h2>Innenausbau aus einer Hand</h2>
                <p>Von Malerarbeiten bis zur Sanitärinstallation – wir übernehmen alles für Sie.</p>
            </div>

            <div class="services-grid">
                <a href="leistungen/malerarbeiten.php" class="service-card reveal-scale delay-1">
                    <div class="service-icon"><i class="fa-solid fa-paint-roller"></i></div>
                    <h3>Malerarbeiten</h3>
                    <p>Wände & Decken streichen, Tapezieren, Putzarbeiten – alles aus einer Hand.</p>
                    <p style="margin-top: 15px; color: #f59e0b; font-weight: 600; font-size: 13px;">Mehr erfahren →</p>
                </a>
                <a href="leistungen/fliesenlegen.php" class="service-card reveal-scale delay-2">
                    <div class="service-icon"><i class="fa-solid fa-th"></i></div>
                    <h3>Fliesenlegen</h3>
                    <p>Fachgerechte Verlegung von Wand- und Bodenfliesen in allen Formaten.</p>
                    <p style="margin-top: 15px; color: #f59e0b; font-weight: 600; font-size: 13px;">Mehr erfahren →</p>
                </a>
                <a href="leistungen/bodenverlegung.php" class="service-card reveal-scale delay-3">
                    <div class="service-icon"><i class="fa-solid fa-square"></i></div>
                    <h3>Bodenverlegung</h3>
                    <p>Parkett, Laminat, Vinyl, Teppich – professionell verlegt.</p>
                    <p style="margin-top: 15px; color: #f59e0b; font-weight: 600; font-size: 13px;">Mehr erfahren →</p>
                </a>
                <a href="leistungen/sanitaer.php" class="service-card reveal-scale delay-4">
                    <div class="service-icon"><i class="fa-solid fa-water"></i></div>
                    <h3>Sanitärinstallation</h3>
                    <p>Installation von Waschbecken, Toiletten, Armaturen – fachmännisch und sauber.</p>
                    <p style="margin-top: 15px; color: #f59e0b; font-weight: 600; font-size: 13px;">Mehr erfahren →</p>
                </a>
            </div>
        </div>
    </section>

    <!-- DEEP CONTENT SECTIONS -->
    <section class="section" style="background: #f0f4ff;">
        <div class="container">
            <div class="deep-content-wrap">
                <div class="deep-content-card reveal-fade-up">
                    <h2><i class="fa-solid fa-circle-info"></i> Innenausbau – Was ist das?</h2>
                    <p>Der Innenausbau umfasst alle Arbeiten, die nach dem Rohbau anfallen, um aus einer leeren Hülle ein bewohnbares Zuhause zu machen. Dazu gehören Malerarbeiten, Bodenverlegung, Fliesenarbeiten, Sanitärinstallation, Elektroinstallation, Trockenbau und vieles mehr. Ein professioneller Innenausbau sorgt für Funktionalität, Ästhetik und Werterhalt Ihrer Immobilie.</p>
                </div>
                
                <div class="deep-content-card reveal-fade-left delay-1">
                    <h3><i class="fa-solid fa-chart-line"></i> Innenausbau: Renovierung, Sanierung oder Modernisierung?</h3>
                    <p>Beim Innenausbau werden oft alle drei Bereiche kombiniert:</p>
                    <ul class="deep-content-list">
                        <li><strong>Renovierung:</strong> Optische Auffrischung durch neue Farben, Böden oder Fliesen</li>
                        <li><strong>Sanierung:</strong> Beseitigung von Schäden, Austausch alter Leitungen</li>
                        <li><strong>Modernisierung:</strong> Installation moderner Sanitärobjekte, Fußbodenheizung, Smart Home</li>
                    </ul>
                </div>

                <div class="deep-content-card reveal-fade-left delay-2">
                    <h3><i class="fa-solid fa-gear"></i> Unser Innenausbau-Prozess</h3>
                    <ul class="deep-content-list">
                        <li>Kostenlose Beratung & Planung – wir besprechen Ihre Wünsche und Ihr Budget</li>
                        <li>Detailierte Angebotserstellung mit Festpreisgarantie</li>
                        <li>Abstimmung der Materialien, Farben und Ausführungen</li>
                        <li>Fachgerechte Ausführung durch erfahrene Handwerker</li>
                        <li>Regelmäßige Baustellenkontrolle und Fotodokumentation</li>
                        <li>Gemeinsame Abnahme und Übergabe Ihres neuen Zuhauses</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- PROCESS STEPS -->
    <section class="section process">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow"><i class="fa-solid fa-list-check"></i> Ablauf</div>
                <h2>So läuft Ihr Innenausbau mit Baubora ab</h2>
                <p>Transparent, strukturiert und verständlich – damit Sie immer wissen, was als Nächstes passiert.</p>
            </div>
            <div class="steps">
                <div class="step reveal-fade-left delay-1"><div><h3>Kostenlose Beratung</h3><p>Wir besprechen Ihre Wünsche, Ihr Budget und die Möglichkeiten für Ihren Innenausbau.</p></div></div>
                <div class="step reveal-fade-left delay-2"><div><h3>Aufmaß & Planung</h3><p>Wir nehmen Maße und erstellen einen detaillierten Plan für Ihr Projekt.</p></div></div>
                <div class="step reveal-fade-left delay-3"><div><h3>Angebot & Materialauswahl</h3><p>Sie erhalten ein transparentes Angebot und wählen Materialien und Farben aus.</p></div></div>
                <div class="step reveal-fade-left delay-4"><div><h3>Demontage & Vorbereitung</h3><p>Alte Materialien werden entfernt und der Raum wird vorbereitet.</p></div></div>
                <div class="step reveal-fade-left delay-5"><div><h3>Umsetzung</h3><p>Maler, Fliesenleger, Bodenleger und Sanitärinstallateure arbeiten Hand in Hand.</p></div></div>
                <div class="step reveal-fade-left delay-6"><div><h3>Übergabe</h3><p>Wir prüfen gemeinsam das Ergebnis und übergeben Ihr renoviertes Zuhause.</p></div></div>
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
                <h2>Innenausbau in allen Stadtteilen und Umland</h2>
                <p>Wir sind für Sie da – in ganz München, allen Stadtteilen und den umliegenden Städten.</p>
            </div>
            
            <div style="text-align: center; margin-bottom: 30px;">
                <h3 style="color: #12227E; font-size: 20px; margin-bottom: 15px;">📍 München Stadtteile</h3>
                <div class="areas">
                    <a href="innenausbau.php?district=schwabing" class="location-link">Schwabing</a>
                    <a href="innenausbau.php?district=sendling" class="location-link">Sendling</a>
                    <a href="innenausbau.php?district=giesing" class="location-link">Giesing</a>
                    <a href="innenausbau.php?district=pasing" class="location-link">Pasing</a>
                    <a href="innenausbau.php?district=bogenhausen" class="location-link">Bogenhausen</a>
                    <a href="innenausbau.php?district=maxvorstadt" class="location-link">Maxvorstadt</a>
                    <a href="innenausbau.php?district=haidhausen" class="location-link">Haidhausen</a>
                    <a href="innenausbau.php?district=neuhausen" class="location-link">Neuhausen</a>
                    <a href="innenausbau.php?district=laim" class="location-link">Laim</a>
                    <a href="innenausbau.php?district=berg-am-laim" class="location-link">Berg am Laim</a>
                    <a href="innenausbau.php?district=muenchen-mitte" class="location-link">München Mitte</a>
                    <a href="innenausbau.php?district=muenchen-nord" class="location-link">München Nord</a>
                    <a href="innenausbau.php?district=muenchen-sued" class="location-link">München Süd</a>
                    <a href="innenausbau.php?district=muenchen-ost" class="location-link">München Ost</a>
                    <a href="innenausbau.php?district=muenchen-west" class="location-link">München West</a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <h3 style="color: #12227E; font-size: 20px; margin-bottom: 15px;">🏙️ Umland & Städte</h3>
                <div class="areas">
                    <a href="innenausbau.php?city=muenchen" class="location-link">München</a>
                    <a href="innenausbau.php?city=fuerstenfeldbruck" class="location-link">Fürstenfeldbruck</a>
                    <a href="innenausbau.php?city=dachau" class="location-link">Dachau</a>
                    <a href="innenausbau.php?city=starnberg" class="location-link">Starnberg</a>
                    <a href="innenausbau.php?city=erding" class="location-link">Erding</a>
                    <a href="innenausbau.php?city=ebersberg" class="location-link">Ebersberg</a>
                    <a href="innenausbau.php?city=germering" class="location-link">Germering</a>
                    <a href="innenausbau.php?city=unterschleissheim" class="location-link">Unterschleißheim</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="container">
            <h2 class="reveal-fade-up">Bereit für Ihren Innenausbau in <?php echo $cityName; ?>?</h2>
            <p class="reveal-fade-up delay-1">Starten Sie jetzt mit einer kostenlosen Anfrage. Baubora meldet sich schnellstmöglich und berät Sie persönlich zu Ihrem Projekt.</p>
            <a href="kontakt.php" class="btn-primary reveal-scale delay-2">Jetzt kostenlos anfragen <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>

</div>

<div class="fixed-calculator">
    <a href="sanierung.php" class="calc-fixed-btn">
        <i class="fa-solid fa-calculator"></i>
        <span>Sanierungskostenrechner</span>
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