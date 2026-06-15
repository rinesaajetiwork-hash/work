<?php
// teilsanierung-template.php
// FULL WIDTH VERSION - Të gjitha seksionet janë 100% width
// Kjo është një TEMPLATE e vetme për të gjitha qytetet dhe lagjet

// Marrim parametrat nga URL ose nga array
$citySlug = $_GET['city'] ?? $_GET['stadt'] ?? 'muenchen';
$districtSlug = $_GET['district'] ?? $_GET['lagje'] ?? null;

// Përcaktojmë nëse është lagje apo qytet
$isDistrict = ($districtSlug !== null);

// Array i të gjitha qyteteve dhe lagjeve me të dhënat e tyre
$locations = [
    // Qytetet kryesore
    'muenchen' => [
        'name' => 'München',
        'title_name' => 'München',
        'slug' => 'muenchen',
        'type' => 'city',
        'areas' => ['München Mitte', 'Schwabing', 'Sendling', 'Giesing', 'Pasing', 'Bogenhausen', 'Maxvorstadt', 'Haidhausen', 'Neuhausen', 'Laim', 'Berg am Laim']
    ],
    'fuerstenfeldbruck' => [
        'name' => 'Fürstenfeldbruck',
        'title_name' => 'Fürstenfeldbruck',
        'slug' => 'fuerstenfeldbruck',
        'type' => 'city',
        'areas' => ['Fürstenfeldbruck Zentrum', 'Buchenau', 'Puchheim', 'Gröbenzell', 'Olching']
    ],
    'dachau' => [
        'name' => 'Dachau',
        'title_name' => 'Dachau',
        'slug' => 'dachau',
        'type' => 'city',
        'areas' => ['Dachau Stadt', 'Augustenfeld', 'Etzenhausen', 'Pellheim', 'Karlsfeld']
    ],
    'starnberg' => [
        'name' => 'Starnberg',
        'title_name' => 'Starnberg',
        'slug' => 'starnberg',
        'type' => 'city',
        'areas' => ['Starnberg Zentrum', 'Percha', 'Hadorf', 'Hanfeld', 'Söcking']
    ],
    'erding' => [
        'name' => 'Erding',
        'title_name' => 'Erding',
        'slug' => 'erding',
        'type' => 'city',
        'areas' => ['Erding Zentrum', 'Altenerding', 'Aufhausen', 'Klettham']
    ],
    'ebersberg' => [
        'name' => 'Ebersberg',
        'title_name' => 'Ebersberg',
        'slug' => 'ebersberg',
        'type' => 'city',
        'areas' => ['Ebersberg Zentrum', 'Grafing', 'Zorneding', 'Kirchseeon']
    ],
    'germering' => [
        'name' => 'Germering',
        'title_name' => 'Germering',
        'slug' => 'germering',
        'type' => 'city',
        'areas' => ['Germering Mitte', 'Unterpfaffenhofen', 'Neugermering']
    ],
    'unterschleissheim' => [
        'name' => 'Unterschleißheim',
        'title_name' => 'Unterschleißheim',
        'slug' => 'unterschleissheim',
        'type' => 'city',
        'areas' => ['Unterschleißheim Zentrum', 'Lohhof', 'Mittenheim']
    ],
    
    // Lagjet e München-it
    'schwabing' => [
        'name' => 'Schwabing',
        'title_name' => 'Schwabing',
        'slug' => 'schwabing',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Schwabing-West', 'Schwabing-Ost', 'Freimann']
    ],
    'sendling' => [
        'name' => 'Sendling',
        'title_name' => 'Sendling',
        'slug' => 'sendling',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Sendling-Westpark', 'Untersendling', 'Mittersendling']
    ],
    'giesing' => [
        'name' => 'Giesing',
        'title_name' => 'Giesing',
        'slug' => 'giesing',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Giesing Zentrum', 'Obergiesing', 'Untergiesing']
    ],
    'pasing' => [
        'name' => 'Pasing',
        'title_name' => 'Pasing',
        'slug' => 'pasing',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Pasing Zentrum', 'Pasing-Obermenzing', 'Am Westbad']
    ],
    'bogenhausen' => [
        'name' => 'Bogenhausen',
        'title_name' => 'Bogenhausen',
        'slug' => 'bogenhausen',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Bogenhausen Zentrum', 'Altbogenhausen', 'Oberföhring']
    ],
    'maxvorstadt' => [
        'name' => 'Maxvorstadt',
        'title_name' => 'Maxvorstadt',
        'slug' => 'maxvorstadt',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Königsplatz', 'Universität', 'Pinakotheken']
    ],
    'haidhausen' => [
        'name' => 'Haidhausen',
        'title_name' => 'Haidhausen',
        'slug' => 'haidhausen',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Haidhausen Zentrum', 'Kulturcampus', 'Weißenburger Platz']
    ],
    'neuhausen' => [
        'name' => 'Neuhausen',
        'title_name' => 'Neuhausen',
        'slug' => 'neuhausen',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Neuhausen Zentrum', 'Nymphenburg', 'Rotkreuzplatz']
    ],
    'laim' => [
        'name' => 'Laim',
        'title_name' => 'Laim',
        'slug' => 'laim',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Laim Zentrum', 'Westkreuz', 'Friedenheimer Brücke']
    ],
    'berg-am-laim' => [
        'name' => 'Berg am Laim',
        'title_name' => 'Berg am Laim',
        'slug' => 'berg-am-laim',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Berg am Laim Zentrum', 'Ostbahnhof', 'Baumkirchen']
    ],
    'muenchen-mitte' => [
        'name' => 'München Mitte',
        'title_name' => 'München Mitte',
        'slug' => 'muenchen-mitte',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Altstadt', 'Lehel', 'Isarvorstadt']
    ],
    'muenchen-nord' => [
        'name' => 'München Nord',
        'title_name' => 'München Nord',
        'slug' => 'muenchen-nord',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Milbertshofen', 'Am Hart', 'Feldmoching']
    ],
    'muenchen-sued' => [
        'name' => 'München Süd',
        'title_name' => 'München Süd',
        'slug' => 'muenchen-sued',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Untergiesing', 'Harlaching', 'Thalkirchen']
    ],
    'muenchen-ost' => [
        'name' => 'München Ost',
        'title_name' => 'München Ost',
        'slug' => 'muenchen-ost',
        'parent_city' => 'München',
        'parent_slug' => 'muenchen',
        'type' => 'district',
        'areas' => ['Bogenhausen', 'Berg am Laim', 'Trudering']
    ],
    'muenchen-west' => [
        'name' => 'München West',
        'title_name' => 'München West',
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
    // Default - München
    $currentLocation = $locations['muenchen'];
    $cityName = 'München';
    $citySlug = 'muenchen';
    $parentCity = null;
    $isDistrictLocation = false;
}

// Përcaktojmë title-in dinamik
if ($isDistrictLocation && $parentCity) {
    $pageTitle = "Teilsanierung in " . $cityName . ", " . $parentCity . " - Professionelle Renovierung | Baubora";
    $pageDescription = "Teilsanierung in " . $cityName . ", " . $parentCity . ": Malerarbeiten, Bodenverlegung, Trockenbau, Elektrik. Ihr Partner für hochwertige Renovierungen zum Festpreis in " . $cityName . ".";
    $pageKeywords = "Teilsanierung " . $cityName . ", Renovierung " . $cityName . ", Maler " . $cityName . ", Bodenverlegung " . $cityName . ", " . $parentCity;
    $heroTitle = "Professionelle Teilsanierung in " . $cityName;
    $heroSubtitle = "Ihr Renovierungs-Experte in " . $cityName . ", " . $parentCity;
} else {
    $pageTitle = "Teilsanierung in " . $cityName . " - Professionelle Renovierung & Modernisierung | Baubora";
    $pageDescription = "Teilsanierung in " . $cityName . ": Malerarbeiten, Bodenverlegung, Trockenbau, Elektrik. Ihr Partner für hochwertige Renovierungen zum Festpreis.";
    $pageKeywords = "Teilsanierung " . $cityName . ", Renovierung " . $cityName . ", Maler " . $cityName . ", Bodenverlegung " . $cityName;
    $heroTitle = "Professionelle Teilsanierung in " . $cityName;
    $heroSubtitle = "Ihr Renovierungs-Experte in " . $cityName;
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
    
    <meta property="og:title" content="Teilsanierung in <?php echo $cityName; ?> | Baubora">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:image" content="https://baubora.de/assets/referenzen/renovierung1.png">
    <meta property="og:url" content="https://baubora.de/teilsanierung-<?php echo $citySlug; ?>.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="de_DE">
    
    <link rel="canonical" href="https://baubora.de/teilsanierung-<?php echo $citySlug; ?>.php">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        /* I GJITHË STILI I NJËJTË SI MË PËRPARA */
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

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-100%); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(100%); }
            to { opacity: 1; transform: translateX(0); }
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
        .reveal-scale,
        .reveal-slide-left,
        .reveal-slide-right {
            opacity: 0;
            visibility: hidden;
        }

        .reveal-fade-up.revealed,
        .reveal-fade-left.revealed,
        .reveal-fade-right.revealed,
        .reveal-scale.revealed,
        .reveal-slide-left.revealed,
        .reveal-slide-right.revealed {
            visibility: visible;
        }

        .reveal-fade-up.revealed { animation: fadeInUp 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; }
        .reveal-fade-left.revealed { animation: fadeInLeft 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; }
        .reveal-fade-right.revealed { animation: fadeInRight 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; }
        .reveal-scale.revealed { animation: fadeInScale 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; }
        .reveal-slide-left.revealed { animation: slideInLeft 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; }
        .reveal-slide-right.revealed { animation: slideInRight 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; }

        .delay-1 { animation-delay: 0.1s !important; }
        .delay-2 { animation-delay: 0.2s !important; }
        .delay-3 { animation-delay: 0.3s !important; }
        .delay-4 { animation-delay: 0.4s !important; }
        .delay-5 { animation-delay: 0.5s !important; }
        .delay-6 { animation-delay: 0.6s !important; }
        .delay-7 { animation-delay: 0.7s !important; }
        .delay-8 { animation-delay: 0.8s !important; }

        .page-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        .hero {
            position: relative;
            width: 100%;
            padding: 100px 5% 100px;
            background: linear-gradient(135deg, rgba(18,34,126,.94), rgba(30,58,138,.92)), url('../assets/referenzen/renovierung1.png');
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
            animation: fadeInUp 0.8s ease-out 0.1s forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero p {
            max-width: 760px;
            margin: 0 auto 34px;
            font-size: clamp(16px, 2vw, 21px);
            line-height: 1.8;
            color: rgba(255,255,255,.9);
            animation: fadeInUp 0.8s ease-out 0.2s forwards;
            opacity: 0;
            transform: translateY(30px);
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

        .section {
            width: 100%;
            padding: 80px 5%;
            position: relative;
            z-index: 5;
        }

        .container, .containere {
            max-width: 100%;
            margin: 0 auto;
            width: 100%;
        }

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

        .info-comparison {
            background: #fff;
            border-radius: 32px;
            padding: 40px;
            margin-top: 50px;
            box-shadow: 0 20px 45px rgba(15,23,42,.08);
            border: 1px solid #e5e7eb;
        }
        
        .info-comparison h3 {
            font-size: 26px;
            font-weight: 800;
            color: #12227E;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        
        .intro-text {
            font-size: 16px;
            color: #374151;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        
        .comparison-table {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin: 20px 0 25px;
        }
        
        .comp-card {
            background: #f8fafc;
            border-radius: 24px;
            padding: 24px;
            border-left: 4px solid #12227E;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .comp-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(15,23,42,.1);
        }
        
        .comp-card h4 {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 12px;
            color: #12227E;
        }
        
        .comp-card p {
            color: #4b5563;
            line-height: 1.65;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .comp-card ul {
            list-style: none;
            padding-left: 0;
        }
        
        .comp-card li {
            font-size: 13px;
            padding: 6px 0;
            display: flex;
            gap: 8px;
            align-items: center;
            color: #374151;
        }
        
        .comp-card li i {
            color: #10b981;
            width: 18px;
            font-size: 13px;
        }
        
        .baubora-footer {
            background: #eef2ff;
            border-radius: 20px;
            padding: 22px 28px;
            margin-top: 20px;
        }
        
        .baubora-footer p {
            font-weight: 700;
            color: #12227E;
            margin-bottom: 8px;
            font-size: 16px;
        }
        
        .baubora-footer .text {
            color: #1f2937;
            line-height: 1.6;
            font-weight: normal;
            font-size: 15px;
        }

        .planning-section {
            background: linear-gradient(135deg, #f0f4ff 0%, #e8edf8 100%);
            border-radius: 40px;
            margin: 0;
            padding: 50px;
            transition: all 0.3s;
        }

        .planning-section:hover { box-shadow: 0 20px 45px rgba(15,23,42,.1); }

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
            padding: 6px 0;
            transition: transform 0.2s;
            flex-wrap: wrap;
        }

        .planning-feature:hover { transform: translateX(5px); }
        .planning-feature i { color: #10b981; font-size: 20px; transition: transform 0.2s; }
        .planning-feature:hover i { transform: scale(1.1); }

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

        .gallery-section { background: #fff; }
        .section-title { text-align: center; margin: 0 auto 50px; }

        .gallery-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .gallery-item {
            width: 100%;
            overflow: hidden;
            border-radius: 24px;
            transition: all 0.4s ease;
            cursor: pointer;
            position: relative;
            aspect-ratio: 4 / 3;
            background-color: #e5e7eb;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 45px rgba(0,0,0,0.15);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img { transform: scale(1.05); }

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
            border-left: 4px solid #f59e0b;
            box-shadow: 0 20px 45px rgba(15,23,42,.12);
        }

        .step::before {
            content: counter(step);
            width: 50px;
            height: 50px;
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
            font-size: 15px;
        }

        .areas {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 35px;
            justify-content: center;
        }

        .areas span, .location-link {
            background: #fff;
            border: 1px solid #e5e7eb;
            color: #12227E;
            padding: 10px 20px;
            border-radius: 999px;
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(15,23,42,.05);
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .areas span:hover, .location-link:hover {
            transform: translateY(-3px) scale(1.05);
            background: #12227E;
            color: #fff;
            border-color: #12227E;
            box-shadow: 0 15px 30px rgba(18,34,126,0.2);
        }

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

        .services-flex-wrapper {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 30px;
        }

        .service-link-card {
            display: flex;
            align-items: center;
            gap: 20px;
            background: #fff;
            border-radius: 24px;
            padding: 24px 28px;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 25px rgba(15,23,42,.05);
            width: 100%;
        }

        .service-link-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 45px rgba(15,23,42,.15);
            border-color: #12227E;
        }

        .service-link-icon {
            width: 60px;
            height: 60px;
            background: #eef2ff;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #12227E;
            transition: all 0.3s;
            flex-shrink: 0;
        }

        .service-link-card:hover .service-link-icon {
            background: #12227E;
            color: #fff;
            transform: scale(1.05) rotate(5deg);
        }

        .service-link-content h3 {
            color: #12227E;
            font-size: 18px;
            font-weight: 900;
            margin-bottom: 6px;
        }

        .service-link-content p {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 10px;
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

        .service-link-card:hover .link-arrow {
            gap: 12px;
        }

        .info-text {
            text-align: center;
            margin-top: 40px;
        }

        .info-text p {
            color: #4b5563;
            font-size: 15px;
        }

        .info-text i {
            color: #12227E;
            margin-right: 8px;
        }

        @media (max-width: 1200px) {
            .services-grid, .services-flex-wrapper { grid-template-columns: repeat(2, 1fr); }
        }
        
        @media (max-width: 992px) {
            .intro-grid, .planning-grid { grid-template-columns: 1fr; }
            .comparison-table { grid-template-columns: repeat(2, 1fr); }
            .gallery-list { grid-template-columns: repeat(2, 1fr); }
            .hero { background-attachment: scroll; }
        }
        
        @media (max-width: 768px) {
            .hero { padding: 60px 5% 70px; }
            .hero h1 { font-size: 36px; }
            .services-grid, .services-flex-wrapper, .gallery-list { grid-template-columns: 1fr; }
            .comparison-table { grid-template-columns: 1fr; }
            .step { grid-template-columns: 1fr; text-align: center; }
            .step::before { margin: 0 auto; }
            .gallery-item { aspect-ratio: 16 / 10; }
            .service-link-card { flex-direction: column; text-align: center; }
        }
        
        @media (max-width: 480px) {
            .hero h1 { font-size: 32px; }
            .gallery-item { aspect-ratio: 16 / 9; }
        }
    </style>
</head>
<body>

<div class="page-wrapper">

<section class="hero" style="background: linear-gradient(135deg, rgba(18,34,126,.85), rgba(30,58,138,.85)), url('assets/referenzen/renovierung6.png'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="hero-inner">
        <div class="hero-badge">
            <i class="fa-solid fa-house-chimney-window"></i>
            <?php echo $heroSubtitle; ?>
        </div>
        <h1><?php echo $heroTitle; ?></h1>
        <p>
            Wir verwandeln Ihre Wohnung oder Ihr Haus in <?php echo $cityName; ?><?php echo $parentCity ? ", " . $parentCity : ""; ?> in einen modernen, funktionalen und hochwertigen Wohlfühlraum –
            sauber geplant, zuverlässig umgesetzt und transparent kalkuliert.
        </p>
        <div class="hero-actions">
            <a href="../kontakt.php" class="btn-primary">
                Kostenlos beraten lassen
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="../renovierung.php" class="btn-secondary">
                TeilsanierungKostenrechner <i class="fa-solid fa-calculator"></i>
            </a>
        </div>
    </div>
</section>

    <section class="section">
        <div class="container">
            <div class="intro-grid">
                <div class="intro-card reveal-fade-left">
                    <div class="eyebrow">
                        <i class="fa-solid fa-house-chimney"></i>
                        Teilsanierung aus einer Hand
                    </div>
                    <h2>Ihr Zuhause – modern, sauber und perfekt renoviert</h2>
                    <p>
                        Eine Teilsanierung steigert nicht nur den Wohnkomfort, sondern auch den Wert Ihrer Immobilie.
                        Baubora begleitet Sie von der ersten Idee bis zur fertigen Übergabe: Planung, Demontage,
                        Malerarbeiten, Bodenverlegung, Elektrik, Trockenbau und Endreinigung – in <?php echo $cityName; ?><?php echo $parentCity ? " (" . $parentCity . ")" : ""; ?>.
                    </p>
                </div>
                <div class="highlight-card reveal-fade-right">
                    <h3>Warum Baubora?</h3>
                    <ul class="check-list">
                        <li><i class="fa-solid fa-check-circle"></i> Kostenlose Beratung und transparente Planung</li>
                        <li><i class="fa-solid fa-check-circle"></i> Faire Festpreise ohne böse Überraschungen</li>
                        <li><i class="fa-solid fa-check-circle"></i> Alles aus einer Hand – von Demontage bis Übergabe</li>
                        <li><i class="fa-solid fa-check-circle"></i> Moderne Materialien und hochwertige Ausführung</li>
                        <li><i class="fa-solid fa-check-circle"></i> Saubere, termingerechte Umsetzung</li>
                        <li><i class="fa-solid fa-check-circle"></i> 5 Jahre Garantie auf alle Renovierungsarbeiten</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== WEITERE SANIERUNGSLEISTUNGEN SECTION ========== -->
    <section class="section" style="background: #f8fafc;">
        <div class="containere">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow" style="justify-content: center;">
                    <i class="fa-solid fa-plus-circle"></i> 
                    Weitere Sanierungsleistungen
                </div>
                <h2>Entdecken Sie unsere weiteren Leistungen</h2>
                <p>Neben der Teilsanierung bieten wir Ihnen auch diese professionellen Sanierungsdienstleistungen aus einer Hand an.</p>
            </div>
            
            <div class="services-flex-wrapper">
                <a href="/public/leistungen/balkonsanierung.php" class="service-link-card reveal-scale delay-1">
                    <div class="service-link-icon"><i class="fa-solid fa-umbrella"></i></div>
                    <div class="service-link-content">
                        <h3>Balkonsanierung</h3>
                        <p>Professionelle Abdichtung, Betonsanierung und optische Aufwertung Ihres Balkons.</p>
                        <span class="link-arrow">Jetzt entdecken <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </a>
                
                <a href="/public/leistungen/treppesanierung.php" class="service-link-card reveal-scale delay-2">
                    <div class="service-link-icon"><i class="fa-solid fa-stairs"></i></div>
                    <div class="service-link-content">
                        <h3>Treppesanierung</h3>
                        <p>Sanierung von Beton-, Holz- und Metalltreppen – für mehr Sicherheit und Ästhetik.</p>
                        <span class="link-arrow">Jetzt entdecken <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </a>
                
                <a href="/public/leistungen/fassadensanierung.php" class="service-link-card reveal-scale delay-3">
                    <div class="service-link-icon"><i class="fa-solid fa-building"></i></div>
                    <div class="service-link-content">
                        <h3>Fassadensanierung</h3>
                        <p>Wärmedämmung, Putzarbeiten, RissSanierung und moderne Fassadengestaltung.</p>
                        <span class="link-arrow">Jetzt entdecken <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
            
            <div class="info-text">
                <p><i class="fa-solid fa-info-circle"></i> Klicken Sie auf eine der Leistungen, um mehr über unsere professionellen Sanierungslösungen zu erfahren.</p>
            </div>
        </div>
    </section>
    <!-- ========== END WEITERE SANIERUNGSLEISTUNGEN SECTION ========== -->

    <section class="section">
        <div class="container">
            <div class="info-comparison reveal-fade-up">
                <h3>
                    <i class="fa-solid fa-clipboard-list"></i> 
                    Sanierung, Renovierung oder Modernisierung – Was braucht Ihr Haus wirklich?
                </h3>
                <p class="intro-text">
                    Viele Eigentümer möchten ihr Haus verbessern, wissen aber nicht genau, ob eine Renovierung, Sanierung oder Modernisierung notwendig ist. 
                    Die Begriffe werden im Alltag oft gleich verwendet, beschreiben jedoch unterschiedliche Maßnahmen. 
                    Wer den Unterschied kennt, kann bessere Entscheidungen treffen und unnötige Kosten vermeiden.
                </p>
                
                <div class="comparison-table">
                    <div class="comp-card">
                        <h4>🖌️ Renovierung</h4>
                        <p><strong>Wenn das Haus wieder schön aussehen soll</strong> – rein optische Aufwertung ohne Eingriff in die Bausubstanz.</p>
                        <ul>
                            <li><i class="fa-solid fa-check"></i> Wände streichen / tapezieren</li>
                            <li><i class="fa-solid fa-check"></i> Bodenbeläge erneuern</li>
                            <li><i class="fa-solid fa-check"></i> Innentüren aufarbeiten</li>
                            <li><i class="fa-solid fa-check"></i> Decken & Oberflächen verschönern</li>
                            <li><i class="fa-solid fa-check"></i> Kleinere Schönheitsreparaturen</li>
                        </ul>
                        <p style="margin-top: 10px; font-style: italic; font-size: 13px;">✅ Sinnvoll, wenn das Gebäude technisch intakt ist, aber optisch modernisiert werden soll.</p>
                    </div>
                    
                    <div class="comp-card">
                        <h4>🔧 Sanierung</h4>
                        <p><strong>Wenn Schäden behoben werden müssen</strong> – Beseitigung von Mängeln, Schäden oder technischen Defiziten.</p>
                        <ul>
                            <li><i class="fa-solid fa-check"></i> Schimmelbeseitigung</li>
                            <li><i class="fa-solid fa-check"></i> Feuchtigkeitsschäden beheben</li>
                            <li><i class="fa-solid fa-check"></i> Dach- & Fassadensanierung</li>
                            <li><i class="fa-solid fa-check"></i> Erneuerung von Wasser-/Elektroleitungen</li>
                            <li><i class="fa-solid fa-check"></i> Behebung von Rissen & Bauschäden</li>
                        </ul>
                        <p style="margin-top: 10px; font-style: italic; font-size: 13px;">✅ Erforderlich, wenn Bausubstanz oder technische Infrastruktur beeinträchtigt ist.</p>
                    </div>
                    
                    <div class="comp-card">
                        <h4>⚡ Modernisierung</h4>
                        <p><strong>Das Haus fit für die Zukunft machen</strong> – technische, energetische oder funktionale Verbesserung.</p>
                        <ul>
                            <li><i class="fa-solid fa-check"></i> Austausch alter Fenster</li>
                            <li><i class="fa-solid fa-check"></i> Wärmedämmung (Fassade/Dach)</li>
                            <li><i class="fa-solid fa-check"></i> Moderne Heizsysteme</li>
                            <li><i class="fa-solid fa-check"></i> Fußbodenheizung / Smart Home</li>
                            <li><i class="fa-solid fa-check"></i> Barrierefreie Umbauten</li>
                        </ul>
                        <p style="margin-top: 10px; font-style: italic; font-size: 13px;">✅ Steigert Wohnkomfort, senkt Energiekosten und erhöht den Immobilienwert.</p>
                    </div>
                </div>
                
                <div class="baubora-footer">
                    <p><i class="fa-solid fa-handshake"></i> BAUBORA – Ihr Partner für professionelle Haussanierungen</p>
                    <p class="text">Ob einzelne Sanierungsarbeiten oder die komplette Erneuerung Ihres Hauses – BAUBORA begleitet Sie von der Planung bis zur Fertigstellung. Wir analysieren den Zustand Ihrer Immobilie, beraten Sie transparent und entwickeln ein individuelles Sanierungskonzept, das zu Ihren Anforderungen und Ihrem Budget passt. Werterhalt, Wohnkomfort und Energieeffizienz – alles aus einer Hand.</p>
                </div>
            </div>

            <div class="services-grid">
                <div class="service-card reveal-scale delay-1">
                    <div class="service-icon"><i class="fa-solid fa-paint-brush"></i></div>
                    <h3>Malerarbeiten</h3>
                    <p>Wände & Decken streichen, Tapezieren, Putzarbeiten – alles aus einer Hand.</p>
                </div>
                <div class="service-card reveal-scale delay-2">
                    <div class="service-icon"><i class="fa-solid fa-square"></i></div>
                    <h3>Bodenverlegung</h3>
                    <p>Parkett, Laminat, Vinyl, Teppich – professionell verlegt von unseren Experten.</p>
                </div>
                <div class="service-card reveal-scale delay-3">
                    <div class="service-icon"><i class="fa-solid fa-bolt"></i></div>
                    <h3>Elektroarbeiten</h3>
                    <p>Steckdosen, Schalter, Leitungen – sicher und nach modernsten Standards.</p>
                </div>
                <div class="service-card reveal-scale delay-4">
                    <div class="service-icon"><i class="fa-solid fa-border-all"></i></div>
                    <h3>Trockenbau</h3>
                    <p>Wände einziehen, Decken abhängen – flexible Raumlösungen für Ihr Zuhause.</p>
                </div>
                <div class="service-card reveal-scale delay-5">
                    <div class="service-icon"><i class="fa-solid fa-th"></i></div>
                    <h3>Fliesenlegen</h3>
                    <p>Fachgerechte Verlegung von Wand- und Bodenfliesen in allen Formaten.</p>
                </div>
                <div class="service-card reveal-scale delay-6">
                    <div class="service-icon"><i class="fa-solid fa-water"></i></div>
                    <h3>Sanitär</h3>
                    <p>Installation von Waschbecken, Toiletten, Armaturen – fachmännisch und sauber.</p>
                </div>
                <div class="service-card reveal-scale delay-7">
                    <div class="service-icon"><i class="fa-solid fa-door-open"></i></div>
                    <h3>Tür- & Fenstermontage</h3>
                    <p>Neue Türen und Fenster – professionell eingebaut und abgedichtet.</p>
                </div>
                <div class="service-card reveal-scale delay-8">
                    <div class="service-icon"><i class="fa-solid fa-trash"></i></div>
                    <h3>Entrümpelung</h3>
                    <p>Alte Möbel, Teppiche und Materialien – wir räumen auf und entsorgen.</p>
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
                        <p>Erfolgreiche Renovierungsprojekte brauchen mehr als nur Handwerker – sie brauchen durchdachte Planung und professionelle Bauleitung. Baubora bietet Ihnen beides aus einer Hand.</p>
                        <div class="planning-features">
                            <div class="planning-feature"><i class="fa-solid fa-check-circle"></i><span>Individuelle Beratung & Planung</span></div>
                            <div class="planning-feature"><i class="fa-solid fa-check-circle"></i><span>Koordination aller Gewerke</span></div>
                            <div class="planning-feature"><i class="fa-solid fa-check-circle"></i><span>Qualitätssicherung vor Ort</span></div>
                            <div class="planning-feature"><i class="fa-solid fa-check-circle"></i><span>Kostenkontrolle & Termintreue</span></div>
                            <div class="planning-feature"><i class="fa-solid fa-check-circle"></i><span>Abnahme & Übergabe</span></div>
                        </div>
                        <a href="../planung-bauleitung-muenchen.php" class="btn-outline" style="margin-top: 20px; display: inline-flex;">
                            Mehr zur Planung & Bauleitung
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="planning-image">
                        <img src="/public/assets/referenzen/renovierung8.png" alt="Architektur Planung <?php echo $cityName; ?>" onerror="this.src='https://placehold.co/600x400/12227E/white?text=Planung+%26+Bauleitung'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== GALLERY SECTION ========== -->
    <section class="section gallery-section" id="referenzen">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow"><i class="fa-solid fa-camera"></i> Referenzen</div>
                <h2>Unsere Teilsanierungen in <?php echo $cityName; ?></h2>
                <p>Jede Referenz wird groß und einzeln angezeigt, damit unsere Arbeiten hochwertig, klar und professionell wirken – besonders auch auf mobilen Geräten.</p>
            </div>
            <div class="gallery-list">
                <div class="gallery-item reveal-scale delay-1">
                    <img src="/public/assets/referenzen/renovierung6.png" alt="Teilsanierung <?php echo $cityName; ?> Referenz 1" loading="lazy">
                </div>
                <div class="gallery-item reveal-scale delay-2">
                    <img src="/public/assets/referenzen/renovierung4.png" alt="Teilsanierung <?php echo $cityName; ?> Referenz 2" loading="lazy">
                </div>
                <div class="gallery-item reveal-scale delay-3">
                    <img src="/public/assets/referenzen/renovierung5.png" alt="Teilsanierung <?php echo $cityName; ?> Referenz 3" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <section class="section process">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow"><i class="fa-solid fa-list-check"></i> Ablauf</div>
                <h2>Unser Prozess in 6 Schritten</h2>
                <p>Transparent, strukturiert und verständlich – damit Sie immer wissen, was als Nächstes passiert.</p>
            </div>
            <div class="steps">
                <div class="step reveal-fade-left delay-1"><div><h3>Kostenlose Beratung</h3><p>Wir besprechen Ihre Wünsche, Ihr Budget und die Möglichkeiten für Ihre Teilsanierung in <?php echo $cityName; ?>.</p></div></div>
                <div class="step reveal-fade-left delay-2"><div><h3>Aufmaß vor Ort</h3><p>Wir prüfen den Bestand, nehmen Maße und analysieren die technischen Voraussetzungen.</p></div></div>
                <div class="step reveal-fade-left delay-3"><div><h3>Planung & Angebot</h3><p>Sie erhalten eine klare Planung und ein transparentes Angebot mit fairer Kalkulation.</p></div></div>
                <div class="step reveal-fade-left delay-4"><div><h3>Demontage & Vorbereitung</h3><p>Alte Materialien werden sauber entfernt und der Raum wird fachgerecht vorbereitet.</p></div></div>
                <div class="step reveal-fade-left delay-5"><div><h3>Umsetzung</h3><p>Maler, Boden, Elektrik, Sanitär und Trockenbau werden professionell umgesetzt.</p></div></div>
                <div class="step reveal-fade-left delay-6"><div><h3>Übergabe</h3><p>Wir prüfen gemeinsam das Ergebnis und übergeben Ihnen Ihr renoviertes Zuhause.</p></div></div>
            </div>
        </div>
    </section>

    <!-- ========== ALL LOCATIONS SECTION - Dinamik ========== -->
    <section class="section">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow" style="justify-content: center;">
                    <i class="fa-solid fa-map-marked-alt"></i> 
                    Alle Standorte
                </div>
                <h2>Teilsanierung in allen Stadtteilen und Umland</h2>
                <p>Wir sind für Sie da – in ganz München, allen Stadtteilen und den umliegenden Städten.</p>
            </div>
            
            <div style="text-align: center; margin-bottom: 30px;">
                <h3 style="color: #12227E; font-size: 22px; margin-bottom: 15px;">📍 München Stadtteile</h3>
                <div class="areas">
                    <a href="teilsanierung.php?district=schwabing" class="location-link reveal-scale delay-1">Schwabing</a>
                    <a href="teilsanierung.php?district=sendling" class="location-link reveal-scale delay-2">Sendling</a>
                    <a href="teilsanierung.php?district=giesing" class="location-link reveal-scale delay-3">Giesing</a>
                    <a href="teilsanierung.php?district=pasing" class="location-link reveal-scale delay-4">Pasing</a>
                    <a href="teilsanierung.php?district=bogenhausen" class="location-link reveal-scale delay-5">Bogenhausen</a>
                    <a href="teilsanierung.php?district=maxvorstadt" class="location-link reveal-scale delay-6">Maxvorstadt</a>
                    <a href="teilsanierung.php?district=haidhausen" class="location-link reveal-scale delay-1">Haidhausen</a>
                    <a href="teilsanierung.php?district=neuhausen" class="location-link reveal-scale delay-2">Neuhausen</a>
                    <a href="teilsanierung.php?district=laim" class="location-link reveal-scale delay-3">Laim</a>
                    <a href="teilsanierung.php?district=berg-am-laim" class="location-link reveal-scale delay-4">Berg am Laim</a>
                    <a href="teilsanierung.php?district=muenchen-mitte" class="location-link reveal-scale delay-5">München Mitte</a>
                    <a href="teilsanierung.php?district=muenchen-nord" class="location-link reveal-scale delay-6">München Nord</a>
                    <a href="teilsanierung.php?district=muenchen-sued" class="location-link reveal-scale delay-1">München Süd</a>
                    <a href="teilsanierung.php?district=muenchen-ost" class="location-link reveal-scale delay-2">München Ost</a>
                    <a href="teilsanierung.php?district=muenchen-west" class="location-link reveal-scale delay-3">München West</a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <h3 style="color: #12227E; font-size: 22px; margin-bottom: 15px;">🏙️ Umland & Städte</h3>
                <div class="areas">
                    <a href="teilsanierung.php?city=muenchen" class="location-link reveal-scale delay-1">München</a>
                    <a href="teilsanierung.php?city=fuerstenfeldbruck" class="location-link reveal-scale delay-1">Fürstenfeldbruck</a>
                    <a href="teilsanierung.php?city=dachau" class="location-link reveal-scale delay-2">Dachau</a>
                    <a href="teilsanierung.php?city=starnberg" class="location-link reveal-scale delay-3">Starnberg</a>
                    <a href="teilsanierung.php?city=erding" class="location-link reveal-scale delay-4">Erding</a>
                    <a href="teilsanierung.php?city=ebersberg" class="location-link reveal-scale delay-5">Ebersberg</a>
                    <a href="teilsanierung.php?city=germering" class="location-link reveal-scale delay-6">Germering</a>
                    <a href="teilsanierung.php?city=unterschleissheim" class="location-link reveal-scale delay-1">Unterschleißheim</a>
                </div>
            </div>
            
            <!-- Gjithashtu shfaqim edhe lagjet për qytetin aktual nëse është qytet -->
            <?php if (!$isDistrictLocation && $citySlug == 'muenchen'): ?>
            <div style="text-align: center; margin-top: 30px;">
                <p style="color: #6b7280; font-size: 14px;">
                    <i class="fa-solid fa-info-circle"></i> 
                    Sie suchen eine Teilsanierung in einem bestimmten Stadtteil? 
                    Klicken Sie auf die entsprechenden Links oben.
                </p>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- ========== END ALL LOCATIONS SECTION ========== -->

    <section class="cta-section">
        <div class="container">
            <h2 class="reveal-fade-up">Bereit für Ihre Teilsanierung in <?php echo $cityName; ?>?</h2>
            <p class="reveal-fade-up delay-1">Starten Sie jetzt mit einer kostenlosen Anfrage. Baubora meldet sich schnellstmöglich und berät Sie persönlich zu Ihrem Projekt.</p>
            <a href="../kontakt.php" class="btn-primary reveal-scale delay-2">Jetzt kostenlos anfragen <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>

</div>

<div class="fixed-calculator">
    <a href="../renovierung.php" class="calc-fixed-btn">
        <i class="fa-solid fa-calculator"></i>
        <span>TeilsanierungKostenrechner</span>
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
    
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach(item => {
        item.addEventListener('click', function() {
            const img = this.querySelector('img');
            if (img) {
                const modal = document.createElement('div');
                modal.style.position = 'fixed';
                modal.style.top = '0';
                modal.style.left = '0';
                modal.style.width = '100%';
                modal.style.height = '100%';
                modal.style.backgroundColor = 'rgba(0,0,0,0.95)';
                modal.style.zIndex = '10000';
                modal.style.display = 'flex';
                modal.style.alignItems = 'center';
                modal.style.justifyContent = 'center';
                modal.style.cursor = 'pointer';
                modal.style.opacity = '0';
                modal.style.transition = 'opacity 0.3s';
                
                const modalImg = document.createElement('img');
                modalImg.src = img.src;
                modalImg.alt = img.alt;
                modalImg.style.maxWidth = '90%';
                modalImg.style.maxHeight = '90%';
                modalImg.style.borderRadius = '12px';
                modalImg.style.boxShadow = '0 0 40px rgba(0,0,0,0.5)';
                
                modal.appendChild(modalImg);
                document.body.appendChild(modal);
                
                setTimeout(() => modal.style.opacity = '1', 10);
                
                modal.addEventListener('click', () => {
                    modal.style.opacity = '0';
                    setTimeout(() => modal.remove(), 300);
                });
                
                document.addEventListener('keydown', function escHandler(e) {
                    if (e.key === 'Escape') {
                        modal.style.opacity = '0';
                        setTimeout(() => {
                            modal.remove();
                            document.removeEventListener('keydown', escHandler);
                        }, 300);
                    }
                });
            }
        });
    });
})();
</script>

</body>
</html>

<?php require_once '../includes/footer.php'; ?>