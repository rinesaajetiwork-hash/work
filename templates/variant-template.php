<?php
// variant-template.php
// TEMPLATE I VETËM PËR TË GJITHA SHËRBIMET DHE QYTETET
// Vendose në: C:\xampp\htdocs\public\templates\variant-template.php

// Parametrat e detyrueshëm që duhen kaluar:
// $serviceData = array me të dhënat e shërbimit
// $cityName = emri i qytetit (optional)
// $citySlug = slug i qytetit (optional)

$serviceData = $serviceData ?? [];
$cityName = $cityName ?? 'München';
$citySlug = $citySlug ?? 'muenchen';

// Marrim parametrat nga URL (për dinamizëm)
$cityFromUrl = $_GET['city'] ?? $_GET['stadt'] ?? null;
$districtFromUrl = $_GET['district'] ?? $_GET['lagje'] ?? null;

if ($cityFromUrl) {
    $citySlug = $cityFromUrl;
    // Këtu mund të shtoni logjikë për të marrë emrin e qytetit nga DB ose array
    $cityNames = [
        'muenchen' => 'München',
        'dachau' => 'Dachau',
        'starnberg' => 'Starnberg',
        'fuerstenfeldbruck' => 'Fürstenfeldbruck',
        'erding' => 'Erding',
        'ebersberg' => 'Ebersberg',
        'germering' => 'Germering',
        'unterschleissheim' => 'Unterschleißheim'
    ];
    $cityName = $cityNames[$citySlug] ?? ucfirst($citySlug);
}

$isDistrict = ($districtFromUrl !== null);
$parentCity = null;

if ($isDistrict) {
    $districts = [
        'schwabing' => ['name' => 'Schwabing', 'parent' => 'München'],
        'sendling' => ['name' => 'Sendling', 'parent' => 'München'],
        'giesing' => ['name' => 'Giesing', 'parent' => 'München'],
        'pasing' => ['name' => 'Pasing', 'parent' => 'München'],
        'bogenhausen' => ['name' => 'Bogenhausen', 'parent' => 'München'],
        'maxvorstadt' => ['name' => 'Maxvorstadt', 'parent' => 'München'],
        'haidhausen' => ['name' => 'Haidhausen', 'parent' => 'München'],
        'neuhausen' => ['name' => 'Neuhausen', 'parent' => 'München'],
        'laim' => ['name' => 'Laim', 'parent' => 'München'],
        'berg-am-laim' => ['name' => 'Berg am Laim', 'parent' => 'München'],
        'muenchen-mitte' => ['name' => 'München Mitte', 'parent' => 'München'],
        'muenchen-nord' => ['name' => 'München Nord', 'parent' => 'München'],
        'muenchen-sued' => ['name' => 'München Süd', 'parent' => 'München'],
        'muenchen-ost' => ['name' => 'München Ost', 'parent' => 'München'],
        'muenchen-west' => ['name' => 'München West', 'parent' => 'München']
    ];
    
    if (isset($districts[$districtFromUrl])) {
        $cityName = $districts[$districtFromUrl]['name'];
        $parentCity = $districts[$districtFromUrl]['parent'];
    }
}

// Përcaktojmë title-in dinamik
$serviceShortName = $serviceData['short_name'] ?? 'Sanierung';
$locationStr = $cityName . ($parentCity ? ", " . $parentCity : "");
$pageTitle = $serviceData['title'] ?? $serviceShortName . " in " . $locationStr . " | Baubora";
$pageDescription = $serviceData['description'] ?? "Professionelle " . $serviceShortName . " in " . $locationStr . ". ✓ Qualität ✓ Erfahrung ✓ Festpreisgarantie";
$pageKeywords = $serviceData['keywords'] ?? $serviceShortName . " " . $cityName;

// Përcaktojmë llojin e shërbimit
$serviceType = $serviceData['service_type'] ?? 'sanierung';
$typeText = '';
if ($serviceType === 'sanierung') $typeText = 'Sanierung';
elseif ($serviceType === 'renovierung') $typeText = 'Renovierung';
elseif ($serviceType === 'modernisierung') $typeText = 'Modernisierung';

require_once(__DIR__ . '/../includes/header.php');
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($pageKeywords) ?>">
    <link rel="canonical" href="https://baubora.de/<?= htmlspecialchars($serviceData['slug'] ?? 'service') ?>-<?= htmlspecialchars($citySlug) ?>.php">
    
    <meta property="og:title" content="<?= htmlspecialchars($serviceShortName) ?> in <?= htmlspecialchars($cityName) ?> | Baubora">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta property="og:image" content="<?= $serviceData['og_image'] ?? 'assets/og/default-og.jpg' ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="de_DE">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; color: #111827; background: #f8fafc; line-height: 1.6; }
        a { text-decoration: none; }
        .page { width: 100%; overflow-x: hidden; }
        .section { width: 100%; padding: 70px 5%; }
        .container { width: 100%; max-width: 1320px; margin: 0 auto; }

        /* Hero Section */
        .hero {
            min-height: 600px;
            display: flex;
            align-items: center;
            color: #fff;
            background: linear-gradient(120deg, rgba(18,34,126,.94), rgba(30,58,138,.82)), url('<?= $serviceData['hero_image'] ?? '../assets/referenzen/hero-default.jpg' ?>');
            background-size: cover;
            background-position: center;
        }

        .hero-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 40px; align-items: center; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; color: #fbbf24; font-size: 13px; font-weight: 900; text-transform: uppercase; letter-spacing: .8px; margin-bottom: 18px; }
        h1 { font-size: clamp(38px, 6vw, 74px); line-height: 1.03; letter-spacing: -1.8px; margin-bottom: 24px; }
        .hero p { max-width: 760px; font-size: clamp(17px, 2vw, 22px); color: rgba(255,255,255,.92); margin-bottom: 30px; }
        .actions { display: flex; gap: 15px; flex-wrap: wrap; }

        .btn {
            min-height: 56px;
            padding: 0 28px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 900;
            transition: .25s ease;
            cursor: pointer;
        }

        .btn-primary { background: #fff; color: #12227e; box-shadow: 0 18px 40px rgba(0,0,0,.22); }
        .btn-primary:hover { transform: translateY(-3px); background: #f8fafc; }
        .btn-secondary { color: #fff; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.35); }
        .btn-secondary:hover { transform: translateY(-3px); background: rgba(255,255,255,.2); }

        .hero-card {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(12px);
            border-radius: 30px;
            padding: 30px;
        }

        .hero-card h3 { font-size: 25px; margin-bottom: 18px; }
        .check-list { list-style: none; display: grid; gap: 14px; }
        .check-list li { display: flex; gap: 12px; color: rgba(255,255,255,.94); }
        .check-list i { color: #6ee7b7; margin-top: 4px; }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 18px;
            margin-top: -45px;
            position: relative;
            z-index: 5;
        }

        .stat-card {
            background: #fff;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        
        .stat-card i { font-size: 28px; color: #12227e; margin-bottom: 10px; display: block; }
        .stat-card .stat-value { font-size: 24px; font-weight: 900; color: #12227e; display: block; }
        .stat-card .stat-label { font-size: 12px; color: #6b7280; }

        /* Title */
        .title { max-width: 880px; margin-bottom: 40px; }
        .title.center { text-align: center; margin-left: auto; margin-right: auto; }
        .title h2 { color: #12227e; font-size: clamp(30px, 4vw, 52px); line-height: 1.1; margin-bottom: 16px; letter-spacing: -1px; }
        .title p { color: #4b5563; font-size: 18px; }

        /* Three Cards Section */
        .three-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 30px;
        }
        
        .three-card {
            background: #fff;
            border-radius: 28px;
            padding: 32px;
            text-align: center;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
        }
        
        .three-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .three-card.active { border: 2px solid #12227e; background: #f8fafc; }
        .three-card .card-icon { width: 70px; height: 70px; border-radius: 20px; background: #eef2ff; color: #12227e; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 18px; }
        .three-card h3 { color: #12227e; font-size: 22px; margin-bottom: 12px; }
        .three-card p { color: #6b7280; font-size: 14px; line-height: 1.6; }

        /* Info Grid */
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; }
        .info-card { background: #fff; border-radius: 28px; padding: 34px; border: 1px solid #e5e7eb; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .info-card h3 { color: #12227e; font-size: 25px; margin-bottom: 14px; }
        .info-card p { color: #4b5563; margin-bottom: 14px; }

        /* Benefits Grid */
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 30px;
        }
        
        .benefit-card {
            background: #fff;
            border-radius: 24px;
            padding: 28px;
            text-align: center;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .benefit-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.08); }
        .benefit-card i { font-size: 40px; color: #12227e; margin-bottom: 15px; display: block; }
        .benefit-card h3 { color: #12227e; font-size: 20px; margin-bottom: 10px; }
        .benefit-card p { color: #6b7280; font-size: 14px; }

        /* Sub Services Grid */
        .sub-services-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-top: 30px;
        }
        
        .sub-service-card {
            background: #fff;
            border-radius: 24px;
            padding: 28px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .sub-service-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.08); }
        .sub-service-card i { font-size: 36px; color: #12227e; margin-bottom: 15px; display: block; }
        .sub-service-card h3 { color: #12227e; font-size: 20px; margin-bottom: 10px; }
        .sub-service-card p { color: #6b7280; font-size: 14px; margin-bottom: 12px; line-height: 1.6; }
        .sub-service-card .price { display: inline-block; background: #eef2ff; color: #12227e; padding: 5px 15px; border-radius: 20px; font-weight: 700; font-size: 14px; }

        /* Detailed Services */
        .detailed-services {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 30px;
        }
        
        .detailed-service {
            background: #f8fafc;
            border-radius: 16px;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #e5e7eb;
        }
        
        .detailed-service i { font-size: 24px; color: #12227e; }
        .detailed-service span { color: #374151; font-weight: 500; }

        /* Content Sections */
        .content-sections {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 30px;
        }
        
        .content-section {
            background: #fff;
            border-radius: 24px;
            padding: 28px;
            border: 1px solid #e5e7eb;
        }
        
        .content-section h3 { color: #12227e; font-size: 20px; margin-bottom: 12px; }
        .content-section p { color: #6b7280; font-size: 14px; line-height: 1.7; }

        /* Process Steps */
        .process-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-top: 30px;
        }
        
        .step-card {
            background: #fff;
            border-radius: 20px;
            padding: 24px;
            text-align: center;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .step-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        .step-card .step-number { width: 45px; height: 45px; border-radius: 50%; background: #12227e; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 20px; margin: 0 auto 15px; }
        .step-card h3 { color: #12227e; font-size: 18px; margin-bottom: 8px; }
        .step-card p { color: #6b7280; font-size: 13px; }

        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 30px;
        }
        
        .gallery-item {
            border-radius: 20px;
            overflow: hidden;
            aspect-ratio: 16/10;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
        .gallery-item:hover img { transform: scale(1.05); }
        .gallery-caption { padding: 12px; text-align: center; font-size: 13px; color: #6b7280; }

        /* FAQ */
        .faq-grid {
            display: grid;
            gap: 16px;
            max-width: 900px;
            margin: 0 auto;
        }
        
        .faq-item {
            background: #fff;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }
        
        .faq-question {
            padding: 20px 25px;
            font-size: 18px;
            font-weight: 800;
            color: #12227e;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .faq-question:hover { background: #f8fafc; }
        .faq-question i { transition: transform 0.3s; color: #f59e0b; }
        .faq-question.active i { transform: rotate(180deg); }
        
        .faq-answer {
            padding: 0 25px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            color: #4b5563;
        }
        
        .faq-answer.active { padding: 0 25px 20px 25px; max-height: 300px; }

        /* CTA Box */
        .cta-box {
            background: linear-gradient(135deg, #12227e, #1e3a8a);
            color: #fff;
            border-radius: 32px;
            padding: 50px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 30px;
            align-items: center;
        }
        
        .cta-box h2 { font-size: clamp(28px, 4vw, 40px); margin-bottom: 10px; color: #fff; }
        .cta-box p { color: rgba(255,255,255,.9); font-size: 16px; }
        .cta-box .btn-primary { background: #fff; color: #12227e; }

        /* Areas */
        .areas {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
            justify-content: center;
        }
        
        .location-link {
            background: #fff;
            border: 1px solid #e5e7eb;
            color: #12227E;
            padding: 10px 22px;
            border-radius: 999px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .location-link:hover { transform: translateY(-3px); background: #12227E; color: #fff; border-color: #12227E; }

        /* Dark Section */
        .dark { background: linear-gradient(135deg, #12227e, #1e3a8a); color: #fff; }
        .dark .title h2, .dark .title p { color: #fff; }

        /* Floating Calculator */
        .fixed-calculator {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 9999;
        }
        
        .calc-fixed-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #fff;
            padding: 14px 24px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 900;
            box-shadow: 0 16px 40px rgba(245,158,11,0.4);
            transition: all 0.3s ease;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0px); }
        }
        
        .calc-fixed-btn:hover { transform: translateY(-5px); animation: none; }

        /* Responsive */
        @media (max-width: 1100px) {
            .hero-grid, .info-grid, .cta-box { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(3, 1fr); }
            .three-cards, .benefits-grid, .sub-services-grid, .content-sections, .gallery-grid { grid-template-columns: 1fr; }
            .process-grid { grid-template-columns: repeat(2, 1fr); }
            .detailed-services { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 650px) {
            .section { padding: 50px 5%; }
            .hero { min-height: auto; padding: 60px 0; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .process-grid { grid-template-columns: 1fr; }
            .detailed-services { grid-template-columns: 1fr; }
            .hero-card, .info-card, .cta-box { padding: 24px; border-radius: 22px; }
            .btn { width: 100%; }
            .fixed-calculator { right: 16px; bottom: 16px; }
            .calc-fixed-btn { padding: 10px 18px; font-size: 12px; gap: 8px; }
        }
    </style>
</head>

<body>
<div class="page">

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow">
                    <i class="<?= $serviceData['badge_icon'] ?? 'fa-solid fa-building' ?>"></i>
                    <?= $serviceData['badge_text'] ?? $serviceShortName . " in " . $cityName ?>
                </div>

                <h1><?= $serviceShortName ?> in <?= $cityName ?><?= $parentCity ? " (" . $parentCity . ")" : "" ?></h1>

                <p><?= $serviceData['hero_description'] ?? $serviceShortName . " von Baubora in " . $cityName . ". Professionelle Ausführung, transparente Kosten und 5 Jahre Garantie." ?></p>

                <div class="actions">
                    <a href="/public/kontakt.php" class="btn btn-primary">
                        Kostenlos beraten lassen <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <?php if (isset($serviceData['calculator_link'])): ?>
                    <a href="<?= $serviceData['calculator_link'] ?>" class="btn btn-secondary">
                        <?= $serviceData['calculator_text'] ?? 'Kostenrechner starten' ?> <i class="fa-solid fa-calculator"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="hero-card">
                <h3>Ihre Vorteile</h3>
                <ul class="check-list">
                    <li><i class="fa-solid fa-check-circle"></i> Kostenlose Beratung & transparente Planung</li>
                    <li><i class="fa-solid fa-check-circle"></i> Faire Festpreise ohne versteckte Kosten</li>
                    <li><i class="fa-solid fa-check-circle"></i> Alles aus einer Hand – von Planung bis Übergabe</li>
                    <li><i class="fa-solid fa-check-circle"></i> Moderne Materialien & hochwertige Ausführung</li>
                    <li><i class="fa-solid fa-check-circle"></i> 5 Jahre Garantie auf alle Arbeiten</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <?php if (!empty($serviceData['stats'])): ?>
    <section class="section" style="padding-top:0;">
        <div class="container stats-grid">
            <?php foreach ($serviceData['stats'] as $stat): ?>
            <div class="stat-card">
                <i class="<?= $stat['icon'] ?>"></i>
                <span class="stat-value"><?= $stat['value'] ?></span>
                <span class="stat-label"><?= $stat['label'] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- THREE CARDS SECTION (Sanierung/Renovierung/Modernisierung) -->
    <?php if (!empty($serviceData['three_links'])): ?>
    <section class="section">
        <div class="container">
            <div class="title center">
                <div class="eyebrow">
                    <i class="<?= $serviceData['three_links']['badge_icon'] ?? 'fa-solid fa-clipboard-list' ?>"></i>
                    <?= $serviceData['three_links']['badge_text'] ?? 'Ihre Wahl' ?>
                </div>
                <h2><?= $serviceData['three_links']['title'] ?? 'Sanierung, Renovierung oder Modernisierung?' ?></h2>
                <p><?= $serviceData['three_links']['description'] ?? 'Baubora bietet Ihnen drei Wege zu Ihrem perfekten Zuhause.' ?></p>
            </div>
            
            <div class="three-cards">
                <?php foreach ($serviceData['three_links']['cards'] as $card): ?>
                <a href="<?= $card['url'] ?>" class="three-card <?= isset($card['active']) && $card['active'] ? 'active' : '' ?>">
                    <div class="card-icon"><i class="<?= $card['icon'] ?>"></i></div>
                    <h3><?= $card['title'] ?></h3>
                    <p><?= $card['description'] ?></p>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- INTRO SECTION -->
    <section class="section">
        <div class="container info-grid">
            <div class="info-card">
                <h3><?= $serviceData['intro_title'] ?? 'Professionelle ' . $serviceShortName . ' in ' . $cityName ?></h3>
                <p><?= $serviceData['intro_text'] ?? $serviceShortName . " von Baubora steht für Qualität, Transparenz und Zuverlässigkeit. Wir begleiten Sie von der ersten Idee bis zur schlüsselfertigen Übergabe." ?></p>
                <p>Ob komplette Sanierung, Renovierung oder Modernisierung – wir finden die perfekte Lösung für Ihr Zuhause in <?= $cityName ?>.</p>
            </div>
            
            <div class="info-card">
                <h3>Für wen ist <?= $serviceShortName ?> geeignet?</h3>
                <p>Baubora unterstützt Eigentümer, Käufer, Vermieter und Hausverwaltungen bei der Sanierung von Eigentumswohnungen, Häusern und Gewerbeimmobilien.</p>
                <p>Ob vor Einzug, Verkauf, Neuvermietung oder zur langfristigen Wertsteigerung – eine professionelle <?= $serviceShortName ?> verbessert Wohnkomfort, Optik und Nutzbarkeit.</p>
            </div>
        </div>
    </section>

    <!-- BENEFITS SECTION -->
    <?php if (!empty($serviceData['benefits'])): ?>
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <div class="title center">
                <div class="eyebrow"><i class="fa-solid fa-star"></i> Ihre Vorteile</div>
                <h2><?= $serviceData['benefits_title'] ?? 'Ihre Vorteile mit Baubora' ?></h2>
                <p><?= $serviceData['benefits_description'] ?? 'Warum Baubora die richtige Wahl für Ihre ' . $serviceShortName . ' ist.' ?></p>
            </div>
            
            <div class="benefits-grid">
                <?php foreach ($serviceData['benefits'] as $benefit): ?>
                <div class="benefit-card">
                    <i class="<?= $benefit['icon'] ?>"></i>
                    <h3><?= $benefit['title'] ?></h3>
                    <p><?= $benefit['description'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- SUB SERVICES SECTION -->
    <?php if (!empty($serviceData['sub_services'])): ?>
    <section class="section">
        <div class="container">
            <div class="title center">
                <div class="eyebrow"><i class="fa-solid fa-cubes"></i> Unsere Leistungen</div>
                <h2><?= $serviceData['sub_services_title'] ?? 'Unsere ' . $serviceShortName . ' Leistungen' ?></h2>
                <p>Maßgeschneiderte Lösungen für Ihre Bedürfnisse in <?= $cityName ?>.</p>
            </div>
            
            <div class="sub-services-grid">
                <?php foreach ($serviceData['sub_services'] as $sub): ?>
                <div class="sub-service-card">
                    <i class="<?= $sub['icon'] ?>"></i>
                    <h3><?= $sub['title'] ?></h3>
                    <p><?= $sub['description'] ?></p>
                    <?php if (isset($sub['price'])): ?>
                    <span class="price"><?= $sub['price'] ?></span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- DETAILED SERVICES SECTION -->
    <?php if (!empty($serviceData['detailed_services'])): ?>
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <div class="title center">
                <h2>Weitere <?= $serviceShortName ?> Leistungen</h2>
            </div>
            
            <div class="detailed-services">
                <?php foreach ($serviceData['detailed_services'] as $service): ?>
                <div class="detailed-service">
                    <i class="<?= $service['icon'] ?>"></i>
                    <span><?= $service['name'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- CONTENT SECTIONS -->
    <?php if (!empty($serviceData['content_sections'])): ?>
    <section class="section">
        <div class="container">
            <div class="content-sections">
                <?php foreach ($serviceData['content_sections'] as $content): ?>
                <div class="content-section">
                    <h3><?= $content['title'] ?></h3>
                    <p><?= $content['text'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- PROCESS STEPS SECTION -->
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <div class="title center">
                <div class="eyebrow"><i class="fa-solid fa-list-check"></i> Ablauf</div>
                <h2><?= $serviceData['process_steps_title'] ?? 'Ihre ' . $serviceShortName . ' in 5 Schritten' ?></h2>
                <p>Transparent, strukturiert und zuverlässig – damit Sie immer wissen, was als Nächstes passiert.</p>
            </div>
            
            <div class="process-grid">
                <?php foreach ($serviceData['process_steps'] as $index => $step): ?>
                <div class="step-card">
                    <div class="step-number"><?= $index + 1 ?></div>
                    <h3><?= $step['title'] ?></h3>
                    <p><?= $step['description'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- GALLERY SECTION -->
    <?php if (!empty($serviceData['gallery_images'])): ?>
    <section class="section">
        <div class="container">
            <div class="title center">
                <div class="eyebrow"><i class="fa-solid fa-camera"></i> Referenzen</div>
                <h2><?= $serviceData['gallery_title'] ?? $serviceShortName . ' in ' . $cityName . ' – Unsere Projekte' ?></h2>
                <p><?= $serviceData['gallery_description'] ?? 'Erfolgreich umgesetzte Projekte von Baubora in ' . $cityName ?></p>
            </div>
            
            <div class="gallery-grid">
                <?php foreach ($serviceData['gallery_images'] as $image): ?>
                <div class="gallery-item">
                    <img src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" loading="lazy">
                    <?php if (isset($image['caption'])): ?>
                    <div class="gallery-caption"><?= $image['caption'] ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- FAQ SECTION -->
    <?php if (!empty($serviceData['faqs'])): ?>
    <section class="section" style="background: #f8fafc;">
        <div class="container">
            <div class="title center">
                <div class="eyebrow"><i class="fa-solid fa-question-circle"></i> FAQ</div>
                <h2><?= $serviceData['faqs_title'] ?? 'Häufige Fragen zur ' . $serviceShortName ?></h2>
            </div>
            
            <div class="faq-grid">
                <?php foreach ($serviceData['faqs'] as $index => $faq): ?>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <?= $faq['question'] ?>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p><?= $faq['answer'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ALL LOCATIONS SECTION -->
    <section class="section">
        <div class="container">
            <div class="title center">
                <div class="eyebrow"><i class="fa-solid fa-map-marked-alt"></i> Alle Standorte</div>
                <h2><?= $serviceShortName ?> in allen Stadtteilen und Umland</h2>
                <p>Wir sind für Sie da – in ganz München, allen Stadtteilen und den umliegenden Städten.</p>
            </div>
            
            <div style="text-align: center; margin-bottom: 30px;">
                <h3 style="color: #12227E; font-size: 22px; margin-bottom: 15px;">📍 München Stadtteile</h3>
                <div class="areas">
                    <a href="?city=muenchen&district=schwabing" class="location-link">Schwabing</a>
                    <a href="?city=muenchen&district=sendling" class="location-link">Sendling</a>
                    <a href="?city=muenchen&district=giesing" class="location-link">Giesing</a>
                    <a href="?city=muenchen&district=pasing" class="location-link">Pasing</a>
                    <a href="?city=muenchen&district=bogenhausen" class="location-link">Bogenhausen</a>
                    <a href="?city=muenchen&district=maxvorstadt" class="location-link">Maxvorstadt</a>
                    <a href="?city=muenchen&district=haidhausen" class="location-link">Haidhausen</a>
                    <a href="?city=muenchen&district=neuhausen" class="location-link">Neuhausen</a>
                    <a href="?city=muenchen&district=laim" class="location-link">Laim</a>
                    <a href="?city=muenchen&district=berg-am-laim" class="location-link">Berg am Laim</a>
                    <a href="?city=muenchen&district=muenchen-mitte" class="location-link">München Mitte</a>
                    <a href="?city=muenchen&district=muenchen-nord" class="location-link">München Nord</a>
                    <a href="?city=muenchen&district=muenchen-sued" class="location-link">München Süd</a>
                    <a href="?city=muenchen&district=muenchen-ost" class="location-link">München Ost</a>
                    <a href="?city=muenchen&district=muenchen-west" class="location-link">München West</a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <h3 style="color: #12227E; font-size: 22px; margin-bottom: 15px;">🏙️ Umland & Städte</h3>
                <div class="areas">
                    <a href="?city=muenchen" class="location-link">München</a>
                    <a href="?city=fuerstenfeldbruck" class="location-link">Fürstenfeldbruck</a>
                    <a href="?city=dachau" class="location-link">Dachau</a>
                    <a href="?city=starnberg" class="location-link">Starnberg</a>
                    <a href="?city=erding" class="location-link">Erding</a>
                    <a href="?city=ebersberg" class="location-link">Ebersberg</a>
                    <a href="?city=germering" class="location-link">Germering</a>
                    <a href="?city=unterschleissheim" class="location-link">Unterschleißheim</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="dark">
        <div class="container">
            <div class="cta-box">
                <div>
                    <h2><?= $serviceData['cta_title'] ?? 'Kostenlose Beratung sichern' ?></h2>
                    <p><?= $serviceData['cta_text'] ?? 'Starten Sie Ihre ' . $serviceShortName . ' mit einer unverbindlichen Anfrage.' ?></p>
                </div>
                <a href="/public/kontakt.php" class="btn btn-primary">
                    Jetzt anfragen <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

</div>

<!-- FIXED CALCULATOR -->
<div class="fixed-calculator">
    <a href="<?= $serviceData['calculator_link'] ?? '/public/sanierung.php' ?>" class="calc-fixed-btn">
        <i class="fa-solid fa-calculator"></i>
        <span><?= $serviceData['calculator_text'] ?? 'Kostenrechner' ?></span>
        <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>

<script>
function toggleFaq(element) {
    element.classList.toggle('active');
    const answer = element.nextElementSibling;
    answer.classList.toggle('active');
}

// Scroll Reveal
(function() {
    const revealElements = document.querySelectorAll('.stat-card, .info-card, .benefit-card, .sub-service-card, .step-card, .gallery-item');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '50px' });
        
        revealElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });
    }
})();

// Gallery Lightbox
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
            modalImg.style.maxWidth = '90%';
            modalImg.style.maxHeight = '90%';
            modalImg.style.borderRadius = '12px';
            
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
</script>

</body>
</html>

<?php require_once(__DIR__ . '/../includes/footer.php'); ?>