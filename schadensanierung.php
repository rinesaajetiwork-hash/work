<?php
// schadensanierung-template.php
// BLUE & WHITE ONLY VERSION - DINAMIK PËR TË GJITHA QYTETET DHE LAGJET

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
    $pageTitle = "Schadensanierung in " . $cityName . ", " . $parentCity . " - 24h Notdienst für Wasserschaden, Brandschaden, Schimmel & Rohrbruch | Baubora";
    $pageDescription = "Professionelle Schadensanierung in " . $cityName . ", " . $parentCity . ". 24h Notdienst für Wasserschaden, Brandschaden, Schimmelschaden & Rohrbruch. Schnelle Hilfe & Versicherungsabwicklung.";
    $pageKeywords = "Schadensanierung " . $cityName . ", Wasserschaden " . $cityName . ", Brandschaden " . $cityName . ", Schimmelschaden " . $cityName;
    $heroTitle = "Schadensanierung in " . $cityName . " – Schnelle Hilfe bei Wasserschaden, Brandschaden, Schimmel & Rohrbruch";
    $heroSubtitle = "24h Notdienst | Schadensanierung in " . $cityName . ", " . $parentCity;
} else {
    $pageTitle = "Schadensanierung in " . $cityName . " - 24h Notdienst für Wasserschaden, Brandschaden, Schimmel & Rohrbruch | Baubora";
    $pageDescription = "Professionelle Schadensanierung in " . $cityName . ". 24h Notdienst für Wasserschaden, Brandschaden, Schimmelschaden & Rohrbruch. Schnelle Hilfe & Versicherungsabwicklung.";
    $pageKeywords = "Schadensanierung " . $cityName . ", Wasserschaden " . $cityName . ", Brandschaden " . $cityName . ", Schimmelschaden " . $cityName;
    $heroTitle = "Schadensanierung in " . $cityName . " – Schnelle Hilfe bei Wasserschaden, Brandschaden, Schimmel & Rohrbruch";
    $heroSubtitle = "24h Notdienst | Schadensanierung in " . $cityName;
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
    
    <meta property="og:title" content="Schadensanierung in <?php echo $cityName; ?> | Baubora">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:image" content="https://baubora.de/assets/referenzen/schadensanierung-hero.jpg">
    <meta property="og:url" content="https://baubora.de/schadensanierung-<?php echo $citySlug; ?>.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="de_DE">
    
    <link rel="canonical" href="https://baubora.de/schadensanierung-<?php echo $citySlug; ?>.php">
    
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
            background: #ffffff;
            color: #1e293b;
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

        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(37,99,235,0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 15px rgba(37,99,235,0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(37,99,235,0); }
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

        /* EMERGENCY TOP BANNER */
        .emergency-top-banner {
            background: #1e40af;
            color: #fff;
            padding: 12px 5%;
            text-align: center;
            font-weight: 700;
            font-size: 14px;
            position: relative;
            z-index: 100;
        }

        .emergency-top-banner i {
            margin-right: 8px;
            animation: pulse 1s infinite;
        }

        .emergency-top-banner a {
            color: #fff;
            text-decoration: underline;
            font-weight: 900;
        }

        /* HERO SECTION */
        .hero {
            position: relative;
            padding: 70px 5% 80px;
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
            color: #fff;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" opacity="0.05"><path fill="%23ffffff" d="M0,0 L1000,0 L1000,1000 L0,1000 Z M200,200 L800,200 L800,800 L200,800 Z"/></svg>');
            background-size: 50px 50px;
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: #3b82f6;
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
            background: #2563eb;
            border: 1px solid rgba(255,255,255,.3);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 56px);
            line-height: 1.15;
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 18px;
        }

        .hero p {
            max-width: 650px;
            margin: 0 auto 25px;
            font-size: clamp(15px, 1.8vw, 18px);
            line-height: 1.6;
            color: rgba(255,255,255,.92);
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat i {
            font-size: 28px;
            color: #60a5fa;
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
        }

        /* BUTTONS */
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
            cursor: pointer;
        }

        .btn-primary {
            background: #fff;
            color: #1e3a8a;
            box-shadow: 0 18px 30px rgba(0,0,0,.15);
        }

        .btn-primary:hover { transform: translateY(-3px) scale(1.02); box-shadow: 0 25px 40px rgba(0,0,0,.2); }

        .btn-secondary {
            color: #fff;
            border: 1px solid rgba(255,255,255,.35);
            background: rgba(255,255,255,.1);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,.25);
            transform: translateY(-3px);
        }

        .btn-emergency {
            background: #2563eb;
            color: #fff;
            border: none;
            animation: pulse 2s infinite;
        }

        .btn-emergency:hover {
            transform: translateY(-3px) scale(1.02);
            animation: none;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #2563eb;
            color: #2563eb;
        }

        .btn-outline:hover {
            background: #2563eb;
            color: #fff;
            transform: translateY(-3px);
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
            box-shadow: 0 20px 45px rgba(0,0,0,.05);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .intro-card:hover, .highlight-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 55px rgba(0,0,0,.08);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #2563eb;
            font-weight: 900;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }

        .intro-card h2, .section-title h2 {
            color: #1e3a8a;
            font-size: clamp(28px, 4vw, 38px);
            line-height: 1.2;
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 18px;
        }

        .intro-card p, .section-title p {
            color: #475569;
            line-height: 1.7;
            font-size: 15px;
        }

        .highlight-card {
            background: linear-gradient(145deg, #1e3a8a, #1e40af);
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
        .check-list i { color: #60a5fa; margin-top: 3px; font-size: 16px; }

        /* DAMAGE SERVICES GRID */
        .damage-services-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-top: 40px;
        }

        .damage-service-card {
            background: #fff;
            padding: 24px 20px;
            border-radius: 28px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 18px 35px rgba(0,0,0,.04);
            transition: all 0.4s;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .damage-service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 50px rgba(0,0,0,.1);
            border-color: #2563eb;
        }

        .damage-service-icon {
            width: 70px;
            height: 70px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 15px;
            transition: all 0.3s;
            background: #eef2ff;
            color: #1e3a8a;
        }

        .damage-service-card:hover .damage-service-icon {
            transform: scale(1.05) rotate(5deg);
            background: #1e3a8a;
            color: #fff;
        }

        .damage-service-card h3 {
            color: #1e3a8a;
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: 900;
        }

        .damage-service-card p {
            color: #64748b;
            line-height: 1.6;
            font-size: 13px;
        }

        .service-link-btn {
            display: inline-block;
            margin-top: 15px;
            color: #2563eb;
            font-weight: 700;
            font-size: 13px;
            transition: all 0.3s;
        }

        .damage-service-card:hover .service-link-btn i { transform: translateX(3px); }
        .service-link-btn i { transition: transform 0.3s; }

        /* DEEP CONTENT WITH IMAGES */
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
            border: 1px solid #e2e8f0;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
            transition: all 0.3s;
        }

        .deep-content-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0,0,0,0.08);
        }

        .deep-content-card h2, .deep-content-card h3 {
            color: #1e3a8a;
            font-weight: 900;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .deep-content-card h2 i, .deep-content-card h3 i { color: #2563eb; font-size: 24px; }
        .deep-content-card h2 { font-size: 24px; }
        .deep-content-card h3 { font-size: 20px; }

        .deep-content-card p {
            color: #475569;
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
            color: #334155;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .deep-content-list li:last-child { border-bottom: none; }
        .deep-content-list li::before { content: '✓'; color: #2563eb; font-weight: 900; }

        /* COMPARISON SECTION */
        .comparison-section {
            background: #f8fafc;
            border-radius: 40px;
            padding: 40px;
            margin-top: 50px;
        }

        .comparison-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .comparison-header h2 {
            color: #1e3a8a;
            font-size: clamp(28px, 4vw, 36px);
            font-weight: 900;
            margin-bottom: 15px;
        }

        .four-columns {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .comparison-card {
            background: #fff;
            border-radius: 24px;
            padding: 20px;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .comparison-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 35px rgba(0,0,0,0.08);
        }

        .comparison-card .card-icon {
            width: 55px;
            height: 55px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 26px;
            background: #eef2ff;
            color: #1e3a8a;
        }

        .comparison-card h3 {
            font-size: 17px;
            font-weight: 900;
            text-align: center;
            margin-bottom: 12px;
            color: #1e3a8a;
        }

        .comparison-card ul {
            list-style: none;
            padding: 0;
        }

        .comparison-card li {
            padding: 5px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #475569;
        }

        .comparison-card li i { width: 18px; font-size: 12px; color: #2563eb; }

        .baubora-box {
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
            border-radius: 28px;
            padding: 30px;
            text-align: center;
            color: #fff;
        }

        .baubora-box h3 { font-size: 24px; font-weight: 900; margin-bottom: 15px; }
        .baubora-box p { font-size: 15px; line-height: 1.7; max-width: 650px; margin: 0 auto 20px; }

        .baubora-box .btn-outline-light {
            background: transparent;
            border: 2px solid rgba(255,255,255,0.5);
            color: #fff;
            padding: 10px 28px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .baubora-box .btn-outline-light:hover {
            background: #fff;
            color: #1e3a8a;
            transform: translateY(-3px);
        }

        /* PROCESS STEPS */
        .process { background: #ffffff; }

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
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .step:hover {
            transform: translateX(8px);
            border-left: 4px solid #2563eb;
        }

        .step::before {
            content: counter(step);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 18px;
        }

        .step h3 { color: #1e3a8a; font-size: 18px; margin-bottom: 8px; font-weight: 900; }
        .step p { color: #64748b; line-height: 1.6; font-size: 14px; }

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
            border: 1px solid #e2e8f0;
            color: #1e3a8a;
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
            background: #1e3a8a;
            color: #fff;
            border-color: #1e3a8a;
        }

        /* FAQ */
        .faq-grid {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background: #fff;
            border-radius: 20px;
            margin-bottom: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .faq-question {
            padding: 18px 24px;
            font-size: 17px;
            font-weight: 800;
            color: #1e3a8a;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-question:hover { background: #f8fafc; }
        .faq-question i { transition: transform .3s; color: #2563eb; }
        .faq-question.active i { transform: rotate(180deg); }

        .faq-answer {
            padding: 0 24px;
            max-height: 0;
            overflow: hidden;
            transition: all .3s ease;
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
        }

        .faq-answer.active { padding: 0 24px 18px; max-height: 500px; }

        /* CTA SECTION */
        .cta-section {
            padding: 70px 5%;
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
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
        .cta-section .btn-primary { position: relative; z-index: 2; background: #fff; color: #1e3a8a; }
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
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: #fff;
            padding: 14px 24px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 900;
            box-shadow: 0 16px 40px rgba(37,99,235,0.4);
            animation: pulse 2s infinite;
        }

        .calc-fixed-btn:hover { transform: translateY(-5px); animation: none; }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .damage-services-grid { grid-template-columns: repeat(2, 1fr); }
            .four-columns { grid-template-columns: repeat(2, 1fr); }
            .deep-content-wrap { grid-template-columns: 1fr; }
        }

        @media (max-width: 992px) {
            .intro-grid { grid-template-columns: 1fr; }
            .section { padding: 50px 5%; }
            .hero { padding: 60px 5% 70px; }
            .comparison-section { padding: 30px 20px; }
        }

        @media (max-width: 768px) {
            .hero { padding: 50px 5% 60px; }
            .hero-stats { gap: 20px; }
            .hero-stat .stat-number { font-size: 20px; }
            .hero-stat i { font-size: 22px; }
            .hero-actions { flex-direction: column; align-items: center; }
            .btn-primary, .btn-secondary, .btn-emergency { width: 100%; max-width: 260px; min-height: 44px; font-size: 13px; }
            .damage-services-grid { grid-template-columns: 1fr; gap: 20px; }
            .four-columns { grid-template-columns: 1fr; gap: 15px; }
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
            .hero-stats { gap: 15px; margin-bottom: 20px; }
            .hero-stat .stat-number { font-size: 18px; }
            .hero-stat i { font-size: 20px; }
            .section-title h2 { font-size: 28px; }
            .deep-content-card { padding: 20px; }
            .step { padding: 18px; }
            .location-link { padding: 8px 16px; font-size: 12px; }
            .faq-question { padding: 14px 18px; font-size: 15px; }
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

/* EMERGENCY BUTTON */
.btn-emergency {
    background: #dc2626 !important;
    border-color: #dc2626 !important;
    animation: pulse 2s infinite;
}

.btn-emergency:hover {
    background: #b91c1c !important;
    transform: translateY(-3px) scale(1.02);
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(220,38,38,0.7); }
    70% { box-shadow: 0 0 0 10px rgba(220,38,38,0); }
    100% { box-shadow: 0 0 0 0 rgba(220,38,38,0); }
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
        font-size: 14px;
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
<section class="hero" style="background: linear-gradient(135deg, rgba(18,34,126,.85), rgba(30,58,138,.85)), url('assets/referenzen/fotooo.png'); background-size: fit; background-position: center; background-attachment: fixed;">
    <div class="hero-inner">
        <div class="hero-badge">
            <i class="fa-solid fa-bell"></i>
            <?php echo $heroSubtitle; ?>
        </div>
        <h1><?php echo $heroTitle; ?></h1>
        <p>
            Ein Schadensfall erfordert sofortiges Handeln. Wir sind rund um die Uhr für Sie da – professionelle Schadensanierung aus einer Hand mit 24h Notdienst in <?php echo $cityName; ?><?php echo $parentCity ? ", " . $parentCity : ""; ?> und Umgebung.
        </p>
        
        <div class="hero-stats">
            <div class="hero-stat"><i class="fa-solid fa-clock"></i><span class="stat-number">24/7</span><span class="stat-label">Notdienst</span></div>
            <div class="hero-stat"><i class="fa-solid fa-face-smile"></i><span class="stat-number">500+</span><span class="stat-label">Sanierte Fälle</span></div>
            <div class="hero-stat"><i class="fa-solid fa-bolt"></i><span class="stat-number">1-4 Std.</span><span class="stat-label">Reaktionszeit</span></div>
        </div>
        
        <div class="hero-actions">
            <a href="kontakt.php" class="btn-primary">Kostenlos beraten lassen <i class="fa-solid fa-arrow-right"></i></a>
            <a href="tel:+4917670320383" class="btn-emergency btn-secondary"><i class="fa-solid fa-phone-alt"></i> 24h Notruf</a>
        </div>
    </div>
</section>

    <!-- INTRO SECTION -->
    <section class="section">
        <div class="container">
            <div class="intro-grid">
                <div class="intro-card reveal-fade-left">
                    <div class="eyebrow"><i class="fa-solid fa-shield-hart"></i> Schadensanierung aus einer Hand</div>
                    <h2>Ihr Gebäude – schnell, sicher und professionell instand gesetzt</h2>
                    <p>Ein Wasserschaden, Brandschaden, Schimmelbefall oder ein Rohrbruch können erhebliche Schäden an Ihrer Immobilie verursachen. Unsere erfahrenen Schadensspezialisten handeln sofort: Wir sichern den Schaden, beheben die Ursache und sanieren alle Folgeschäden professionell – von der Trocknung bis zur vollständigen Wiederherstellung in <?php echo $cityName; ?><?php echo $parentCity ? " (" . $parentCity . ")" : ""; ?>.</p>
                </div>
                <div class="highlight-card reveal-fade-right">
                    <h3><i class="fa-solid fa-check-circle"></i> Warum Baubora bei Schadensfällen?</h3>
                    <ul class="check-list">
                        <li><i class="fa-solid fa-bolt"></i> 24/7 Notdienst – schnelle Hilfe bei akuten Schäden</li>
                        <li><i class="fa-solid fa-microscope"></i> Professionelle Schadensanalyse und Ursachenfindung</li>
                        <li><i class="fa-solid fa-handshake"></i> Alles aus einer Hand – von der Sicherung bis zur Sanierung</li>
                        <li><i class="fa-solid fa-file-invoice"></i> Unterstützung bei der Versicherungsabwicklung</li>
                        <li><i class="fa-solid fa-gear"></i> Moderne Technik für Trocknung, Reinigung und Sanierung</li>
                    </ul>
                </div>
            </div>

            <!-- DAMAGE SERVICES GRID -->
            <div class="section-title reveal-fade-up" style="margin-top: 50px;">
                <div class="eyebrow" style="justify-content: center;"><i class="fa-solid fa-bolt"></i> Unsere Schadensanierungs-Leistungen</div>
                <h2>Wir helfen bei allen Schadensfällen</h2>
                <p>Ob Wasserschaden, Brandschaden, Schimmelbefall oder Rohrbruch – wir sind für Sie da, 24 Stunden am Tag, 7 Tage die Woche.</p>
            </div>

            <div class="damage-services-grid">
                <a href="leistungen/wasserschaden.php" class="damage-service-card reveal-scale delay-1">
                    <div class="damage-service-icon"><i class="fa-solid fa-water"></i></div>
                    <h3>Wasserschaden</h3>
                    <p>Schnelle Trocknung, Leckageortung und Sanierung von Wasser- und Feuchtigkeitsschäden.</p>
                    <span class="service-link-btn">Mehr erfahren <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="leistungen/brandschaden.php" class="damage-service-card reveal-scale delay-2">
                    <div class="damage-service-icon"><i class="fa-solid fa-fire-extinguisher"></i></div>
                    <h3>Brandschaden</h3>
                    <p>Rußentfernung, Geruchsbeseitigung und vollständige Sanierung nach Brandschäden.</p>
                    <span class="service-link-btn">Mehr erfahren <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="leistungen/schimmelschaden.php" class="damage-service-card reveal-scale delay-3">
                    <div class="damage-service-icon"><i class="fa-solid fa-biohazard"></i></div>
                    <h3>Schimmelschaden</h3>
                    <p>Fachgerechte Schimmelentfernung, Ursachenbeseitigung und Sanierung.</p>
                    <span class="service-link-btn">Mehr erfahren <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="leistungen/rohrbruch.php" class="damage-service-card reveal-scale delay-4">
                    <div class="damage-service-icon"><i class="fa-solid fa-bolt"></i></div>
                    <h3>Rohrbruch</h3>
                    <p>Präzise Leckageortung, Rohrreparatur und Wasserschadensanierung.</p>
                    <span class="service-link-btn">Mehr erfahren <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- DEEP CONTENT SECTIONS WITH IMAGES -->
    <section class="section" style="background: #ffffff;">
        <div class="container">
            <div class="deep-content-wrap">
                <div class="deep-content-card reveal-fade-up">
                    <h2><i class="fa-solid fa-circle-info"></i> Schadensanierung – Was tun im Schadensfall?</h2>
                    <p>Ein Schadensfall in der Wohnung oder im Haus ist immer ein Schock. Doch schnelles und richtiges Handeln kann Folgeschäden minimieren.</p>
                </div>
                
                <div class="deep-content-card reveal-fade-left delay-1">
                    <h3><i class="fa-solid fa-bell"></i> Sofortmaßnahmen bei einem Schadensfall</h3>
                    <ul class="deep-content-list">
                        <li><strong>Bei Wasserschaden:</strong> Hauptwasserhahn schließen, Strom abschalten, Wasser aufnehmen</li>
                        <li><strong>Bei Brandschaden:</strong> Gebäude lüften, Ruß nicht selbst entfernen</li>
                        <li><strong>Bei Schimmel:</strong> Raum schließen, betroffene Stellen nicht selbst behandeln</li>
                        <li><strong>Bei Rohrbruch:</strong> Hauptwasserhahn schließen, Strom abschalten</li>
                    </ul>
                </div>

                <div class="deep-content-card reveal-fade-left delay-2">
                    <h3><i class="fa-solid fa-gear"></i> Unsere Schadensanierungs-Prozess</h3>
                    <ul class="deep-content-list">
                        <li>Notruf & Soforteinsatz – Wir kommen schnellstmöglich vor Ort</li>
                        <li>Schadensaufnahme und Sicherung der betroffenen Bereiche</li>
                        <li>Ursachenanalyse mit modernster Messtechnik</li>
                        <li>Schadensbeseitigung und professionelle Trocknung</li>
                        <li>Sanierung und Wiederherstellung der Bausubstanz</li>
                        <li>Unterstützung bei der Versicherungsabwicklung</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- COMPARISON SECTION -->
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <div class="comparison-section reveal-fade-up">
                <div class="comparison-header">
                    <h2>Die verschiedenen Schadensarten im Überblick</h2>
                    <p>Wasserschaden, Brandschaden, Schimmel oder Rohrbruch – jede Schadensart erfordert spezifische Maßnahmen.</p>
                </div>

                <div class="four-columns">
                    <div class="comparison-card"><div class="card-icon"><i class="fa-solid fa-water"></i></div><h3>Wasserschaden</h3><ul><li><i class="fa-solid fa-check"></i> Wasserabsaugung</li><li><i class="fa-solid fa-check"></i> Trocknung</li><li><i class="fa-solid fa-check"></i> Leckageortung</li></ul></div>
                    <div class="comparison-card"><div class="card-icon"><i class="fa-solid fa-fire-extinguisher"></i></div><h3>Brandschaden</h3><ul><li><i class="fa-solid fa-check"></i> Rußentfernung</li><li><i class="fa-solid fa-check"></i> Geruchsbeseitigung</li><li><i class="fa-solid fa-check"></i> Wiederaufbau</li></ul></div>
                    <div class="comparison-card"><div class="card-icon"><i class="fa-solid fa-biohazard"></i></div><h3>Schimmelschaden</h3><ul><li><i class="fa-solid fa-check"></i> Schimmelanalyse</li><li><i class="fa-solid fa-check"></i> Entfernung</li><li><i class="fa-solid fa-check"></i> Ursachenbeseitigung</li></ul></div>
                    <div class="comparison-card"><div class="card-icon"><i class="fa-solid fa-bolt"></i></div><h3>Rohrbruch</h3><ul><li><i class="fa-solid fa-check"></i> Leckageortung</li><li><i class="fa-solid fa-check"></i> Rohrreparatur</li><li><i class="fa-solid fa-check"></i> Trocknung</li></ul></div>
                </div>

                <div class="baubora-box">
                    <h3>BAUBORA – Ihr Partner für professionelle Schadensanierung</h3>
                    <p>Ob akuter Wasserschaden, Brandschaden, Schimmelbefall oder Rohrbruch – wir sind rund um die Uhr für Sie da. Schnelle Hilfe, professionelle Schadensanalyse, fachgerechte Sanierung und Unterstützung bei der Versicherungsabwicklung – alles aus einer Hand.</p>
                    <a href="kontakt.php" class="btn-outline-light">Jetzt 24h Notdienst anfordern <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- PROCESS STEPS -->
    <section class="section process">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow"><i class="fa-solid fa-list-check"></i> Ablauf</div>
                <h2>So läuft Ihre Schadensanierung mit Baubora ab</h2>
            </div>
            <div class="steps">
                <div class="step reveal-fade-left delay-1"><div><h3>Notruf & Soforteinsatz</h3><p>Rufen Sie uns an – unser 24h Notdienst ist sofort für Sie da.</p></div></div>
                <div class="step reveal-fade-left delay-2"><div><h3>Schadensaufnahme & Sicherung</h3><p>Wir dokumentieren den Schaden für die Versicherung.</p></div></div>
                <div class="step reveal-fade-left delay-3"><div><h3>Ursachenanalyse</h3><p>Wir finden die Ursache des Schadens mit modernster Technik.</p></div></div>
                <div class="step reveal-fade-left delay-4"><div><h3>Schadensbeseitigung & Trocknung</h3><p>Wir entfernen Wasser, Ruß oder Schimmel und trocknen professionell.</p></div></div>
                <div class="step reveal-fade-left delay-5"><div><h3>Sanierung & Wiederherstellung</h3><p>Wir sanieren alle Schäden und stellen Ihren Zustand wieder her.</p></div></div>
                <div class="step reveal-fade-left delay-6"><div><h3>Versicherungsabwicklung</h3><p>Wir unterstützen Sie bei der Abwicklung mit Ihrer Versicherung.</p></div></div>
            </div>
        </div>
    </section>

    <!-- ALL LOCATIONS SECTION - DINAMIK -->
    <section class="section">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow" style="justify-content: center;"><i class="fa-solid fa-map-marked-alt"></i> Alle Standorte</div>
                <h2>Schadensanierung in allen Stadtteilen und Umland</h2>
                <p>Wir sind für Sie da – in ganz München, allen Stadtteilen und den umliegenden Städten.</p>
            </div>
            
            <div style="text-align: center; margin-bottom: 30px;">
                <h3 style="color: #1e3a8a; font-size: 20px; margin-bottom: 15px;">📍 München Stadtteile</h3>
                <div class="areas">
                    <a href="schadensanierung.php?district=schwabing" class="location-link">Schwabing</a>
                    <a href="schadensanierung.php?district=sendling" class="location-link">Sendling</a>
                    <a href="schadensanierung.php?district=giesing" class="location-link">Giesing</a>
                    <a href="schadensanierung.php?district=pasing" class="location-link">Pasing</a>
                    <a href="schadensanierung.php?district=bogenhausen" class="location-link">Bogenhausen</a>
                    <a href="schadensanierung.php?district=maxvorstadt" class="location-link">Maxvorstadt</a>
                    <a href="schadensanierung.php?district=haidhausen" class="location-link">Haidhausen</a>
                    <a href="schadensanierung.php?district=neuhausen" class="location-link">Neuhausen</a>
                    <a href="schadensanierung.php?district=laim" class="location-link">Laim</a>
                    <a href="schadensanierung.php?district=berg-am-laim" class="location-link">Berg am Laim</a>
                    <a href="schadensanierung.php?district=muenchen-mitte" class="location-link">München Mitte</a>
                    <a href="schadensanierung.php?district=muenchen-nord" class="location-link">München Nord</a>
                    <a href="schadensanierung.php?district=muenchen-sued" class="location-link">München Süd</a>
                    <a href="schadensanierung.php?district=muenchen-ost" class="location-link">München Ost</a>
                    <a href="schadensanierung.php?district=muenchen-west" class="location-link">München West</a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <h3 style="color: #1e3a8a; font-size: 20px; margin-bottom: 15px;">🏙️ Umland & Städte</h3>
                <div class="areas">
                    <a href="schadensanierung.php?city=muenchen" class="location-link">München</a>
                    <a href="schadensanierung.php?city=fuerstenfeldbruck" class="location-link">Fürstenfeldbruck</a>
                    <a href="schadensanierung.php?city=dachau" class="location-link">Dachau</a>
                    <a href="schadensanierung.php?city=starnberg" class="location-link">Starnberg</a>
                    <a href="schadensanierung.php?city=erding" class="location-link">Erding</a>
                    <a href="schadensanierung.php?city=ebersberg" class="location-link">Ebersberg</a>
                    <a href="schadensanierung.php?city=germering" class="location-link">Germering</a>
                    <a href="schadensanierung.php?city=unterschleissheim" class="location-link">Unterschleißheim</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow"><i class="fa-solid fa-question-circle"></i> Häufige Fragen</div>
                <h2>Das fragen unsere Kunden</h2>
            </div>
            <div class="faq-grid">
                <div class="faq-item"><div class="faq-question" onclick="toggleFaq(this)">Wie lange dauert eine Schadensanierung? <i class="fa-solid fa-chevron-down"></i></div><div class="faq-answer">Die Dauer hängt von der Schadensart ab. Eine Wasserschadentrocknung dauert 3-14 Tage, eine Brandschadensanierung 1-4 Wochen.</div></div>
                <div class="faq-item"><div class="faq-question" onclick="toggleFaq(this)">Übernimmt die Versicherung die Kosten? <i class="fa-solid fa-chevron-down"></i></div><div class="faq-answer">Bei Leitungswasserschäden und Brandschäden übernimmt die Gebäudeversicherung die Kosten. Wir unterstützen Sie bei der Abwicklung.</div></div>
                <div class="faq-item"><div class="faq-question" onclick="toggleFaq(this)">Ist Schimmel immer gesundheitsschädlich? <i class="fa-solid fa-chevron-down"></i></div><div class="faq-answer">Besonders schwarzer Schimmel kann gesundheitliche Beschwerden auslösen. Lassen Sie Schimmel immer professionell entfernen.</div></div>
                <div class="faq-item"><div class="faq-question" onclick="toggleFaq(this)">Wie läuft die Leckageortung ab? <i class="fa-solid fa-chevron-down"></i></div><div class="faq-answer">Wir nutzen akustische Ortung, Thermografie oder Tracergasverfahren – minimalinvasiv und präzise.</div></div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="container">
            <h2 class="reveal-fade-up">Akuter Schadensfall in <?php echo $cityName; ?>? Wir helfen sofort!</h2>
            <p class="reveal-fade-up delay-1">Rufen Sie uns an – unser 24h Notdienst ist rund um die Uhr für Sie erreichbar.</p>
            <a href="kontakt.php" class="btn-primary reveal-scale delay-2">Jetzt Notruf absetzen <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>

</div>

<div class="fixed-calculator">
    <a href="sanierung.php" class="calc-fixed-btn">
        <i class="fa-solid fa-calculator"></i>
        <span>Schadenskostenrechner</span>
        <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>

<script>
function toggleFaq(element) {
    element.classList.toggle('active');
    element.nextElementSibling.classList.toggle('active');
}

(function() {
    const revealElements = document.querySelectorAll('[class*="reveal-"]');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('revealed'); observer.unobserve(entry.target); } });
        }, { threshold: 0.1, rootMargin: '50px' });
        revealElements.forEach(element => observer.observe(element));
    } else {
        function checkReveal() {
            revealElements.forEach(element => {
                const rect = element.getBoundingClientRect();
                if (rect.top <= window.innerHeight - 100 && !element.classList.contains('revealed')) element.classList.add('revealed');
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