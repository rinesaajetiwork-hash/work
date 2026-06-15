<?php
// planung-bauleitung-muenchen.php
require_once 'includes/header.php';

$pageTitle = "Planung & Bauleitung in München - Architekturleistungen | Baubora";
$pageDescription = "Architektur, Planung & Bauleitung in München. Vom Entwurf bis zur Bauabwicklung – wir begleiten Ihr Bauprojekt professionell.";
$pageKeywords = "Architekt München, Bauleitung München, Bauplanung München, Bauantrag München";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $pageDescription; ?>">
    <meta name="keywords" content="<?php echo $pageKeywords; ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="Planung & Bauleitung in München | Baubora">
    <meta property="og:description" content="Architektur, Planung & Bauleitung in München. Vom Entwurf bis zur Bauabwicklung – wir begleiten Ihr Bauprojekt professionell.">
    <meta property="og:image" content="https://baubora.de/assets/referenzen/planung1.png">
    <meta property="og:url" content="https://baubora.de/planung-bauleitung-muenchen.php">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="de_DE">
    
    <link rel="canonical" href="https://baubora.de/planung-bauleitung-muenchen.php">
    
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

        /* ==================== ANIMACIONET ==================== */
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

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        @keyframes borderPulse {
            0% { border-color: rgba(18,34,126,0.3); }
            50% { border-color: rgba(18,34,126,0.8); }
            100% { border-color: rgba(18,34,126,0.3); }
        }

        /* Scroll Reveal Classes */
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

        /* Delay Classes */
        .delay-1 { animation-delay: 0.1s !important; }
        .delay-2 { animation-delay: 0.2s !important; }
        .delay-3 { animation-delay: 0.3s !important; }
        .delay-4 { animation-delay: 0.4s !important; }
        .delay-5 { animation-delay: 0.5s !important; }
        .delay-6 { animation-delay: 0.6s !important; }

        .page-wrapper {
            width: 100%;
        }

        /* HERO SECTION */
        .hero {
            position: relative;
            padding: 100px 5% 100px;
            background: linear-gradient(135deg, rgba(18,34,126,.94), rgba(30,58,138,.92)), url('assets/referenzen/planung1.png');
            background-size: cover;
            background-position: center;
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
            max-width: 1180px;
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

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 24px 55px rgba(0,0,0,.28);
        }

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
            padding: 80px 5%;
            position: relative;
            z-index: 5;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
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

        .eyebrow i {
            transition: transform 0.3s;
        }

        .eyebrow:hover i {
            transform: rotate(10deg);
        }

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

        .check-list li:hover {
            transform: translateX(5px);
        }

        .check-list i {
            color: #6ee7b7;
            margin-top: 4px;
        }

        /* SERVICES GRID */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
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

        .service-card:hover::before {
            left: 100%;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 55px rgba(15,23,42,.15);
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

        /* PLANNING SECTION (Inner) */
        .planning-section-inner {
            background: linear-gradient(135deg, #f0f4ff 0%, #e8edf8 100%);
            border-radius: 40px;
            margin: 0;
            padding: 50px;
            transition: all 0.3s;
        }

        .planning-section-inner:hover {
            box-shadow: 0 20px 45px rgba(15,23,42,.1);
        }

        .planning-grid-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .planning-content-inner h3 {
            color: #12227E;
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 20px;
        }

        .planning-features-inner {
            display: grid;
            gap: 12px;
            margin: 20px 0;
        }

        .planning-feature-inner {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            padding: 6px 0;
            transition: transform 0.2s;
        }

        .planning-feature-inner:hover {
            transform: translateX(5px);
        }

        .planning-feature-inner i {
            color: #10b981;
            font-size: 20px;
            transition: transform 0.2s;
        }

        .planning-feature-inner:hover i {
            transform: scale(1.1);
        }

        .planning-image-inner {
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .planning-image-inner:hover {
            transform: scale(1.02);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .planning-image-inner img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s;
        }

        .planning-image-inner:hover img {
            transform: scale(1.05);
        }

        /* GALLERY SECTION */
        .gallery-section {
            background: #fff;
        }

        .section-title {
            text-align: center;
            max-width: 780px;
            margin: 0 auto 50px;
        }

        .gallery-list {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .gallery-item {
            width: 100%;
            overflow: hidden;
            border-radius: 28px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .gallery-item:hover {
            transform: scale(1.01);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .gallery-item img {
            width: 100%;
            aspect-ratio: 16/5;
            object-fit: cover;
            display: block;
            transition: transform 0.5s;
        }

        .gallery-item:hover img {
            transform: scale(1.03);
        }

        /* PROCESS SECTION */
        .process {
            background: #f8fafc;
        }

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

        /* SERVICE AREAS */
        .areas {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 35px;
            justify-content: center;
        }

        .areas span {
            background: #fff;
            border: 1px solid #e5e7eb;
            color: #12227E;
            padding: 10px 20px;
            border-radius: 999px;
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(15,23,42,.05);
            transition: all 0.3s;
            cursor: default;
        }

        .areas span:hover {
            transform: translateY(-3px) scale(1.05);
            background: #12227E;
            color: #fff;
            border-color: #12227E;
            box-shadow: 0 15px 30px rgba(18,34,126,0.2);
        }

        /* CTA SECTION */
        .cta-section {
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
        @media (max-width: 992px) {
            .intro-grid {
                grid-template-columns: 1fr;
            }

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .planning-grid-inner {
                grid-template-columns: 1fr;
            }
            
            .planning-section-inner {
                padding: 35px;
            }
            
            .section {
                padding: 60px 5%;
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 60px 5% 70px;
            }

            .hero h1 {
                letter-spacing: -0.8px;
            }

            .hero-actions {
                flex-direction: column;
                align-items: center;
            }

            .btn-primary,
            .btn-secondary,
            .btn-outline {
                width: 100%;
                max-width: 280px;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .gallery-list {
                gap: 20px;
            }

            .gallery-item,
            .gallery-item img {
                border-radius: 20px;
            }

            .gallery-item img {
                aspect-ratio: 16/9;
            }

            .step {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .step::before {
                margin: 0 auto;
            }

            .step:hover {
                transform: translateY(-5px);
            }

            .fixed-calculator {
                right: 16px;
                bottom: 16px;
            }
            
            @supports (padding-bottom: env(safe-area-inset-bottom)) {
                .fixed-calculator {
                    bottom: calc(16px + env(safe-area-inset-bottom));
                    right: calc(16px + env(safe-area-inset-right));
                }
            }

            .calc-fixed-btn {
                padding: 12px 20px;
                font-size: 13px;
                gap: 8px;
            }
        }

        @media (max-width: 480px) {
            .hero {
                padding: 50px 5% 60px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .service-card {
                padding: 22px 16px;
            }

            .section-title {
                margin-bottom: 35px;
            }

            .planning-section-inner {
                padding: 25px;
            }

            .planning-content-inner h3 {
                font-size: 24px;
            }

            .calc-fixed-btn span {
                display: inline-block;
                font-size: 11px;
            }
            
            .calc-fixed-btn {
                padding: 10px 16px;
            }
            
            .areas span {
                padding: 8px 16px;
                font-size: 13px;
            }
        }

        @media (min-width: 430px) and (min-height: 900px) {
            .fixed-calculator {
                bottom: 30px;
                right: 30px;
            }
            
            @supports (padding-bottom: env(safe-area-inset-bottom)) {
                .fixed-calculator {
                    bottom: max(30px, env(safe-area-inset-bottom));
                    right: max(30px, env(safe-area-inset-right));
                }
            }
            
            .calc-fixed-btn {
                padding: 16px 28px;
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <section class="hero">
        <div class="hero-inner">
            <div class="hero-badge">
                <i class="fa-solid fa-ruler-combined"></i>
                Architektur & Bauleitung
            </div>
            <h1>Planung & Bauleitung in München</h1>
            <p>
                Von der Idee bis zur Schlüsselübergabe – wir begleiten Ihr Bauprojekt professionell.
                Architektur, Planung und Bauleitung aus einer Hand für Ihr Bauvorhaben in München.
            </p>
            <div class="hero-actions">
                <a href="kontakt.php" class="btn-primary">
                    Kostenlos beraten lassen
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="planung.php" class="btn-secondary">
                    ModernisierungsCheck <i class="fa-solid fa-calculator"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="intro-grid">
                <div class="intro-card reveal-fade-left">
                    <div class="eyebrow">
                        <i class="fa-solid fa-ruler-combined"></i>
                        Architektur & Bauleitung aus einer Hand
                    </div>
                    <h2>Professionelle Planung für Ihr Bauprojekt</h2>
                    <p>
                        Ein erfolgreiches Bauprojekt benötigt mehr als nur Handwerker – es braucht durchdachte Planung 
                        und professionelle Bauleitung. Baubora bietet Ihnen umfassende Architekturleistungen und Bauleitung 
                        in München – von der ersten Skizze bis zur schlüsselfertigen Übergabe.
                    </p>
                </div>
                <div class="highlight-card reveal-fade-right">
                    <h3>Warum Baubora?</h3>
                    <ul class="check-list">
                        <li><i class="fa-solid fa-check-circle"></i> Kostenlose Beratung und transparente Planung</li>
                        <li><i class="fa-solid fa-check-circle"></i> Faire Festpreise ohne böse Überraschungen</li>
                        <li><i class="fa-solid fa-check-circle"></i> Alles aus einer Hand – von Entwurf bis Abnahme</li>
                        <li><i class="fa-solid fa-check-circle"></i> Erfahrene Architekten & Bauleiter</li>
                        <li><i class="fa-solid fa-check-circle"></i> Termingerechte und qualitätsbewusste Umsetzung</li>
                        <li><i class="fa-solid fa-check-circle"></i> 5 Jahre Garantie auf alle Planungsleistungen</li>
                    </ul>
                </div>
            </div>

            <div class="services-grid">
                <div class="service-card reveal-scale delay-1">
                    <div class="service-icon"><i class="fa-solid fa-pencil-ruler"></i></div>
                    <h3>Entwurfsplanung</h3>
                    <p>Erste Skizzen, Grundrisse und Visualisierungen für Ihr Bauprojekt.</p>
                </div>
                <div class="service-card reveal-scale delay-2">
                    <div class="service-icon"><i class="fa-solid fa-file-alt"></i></div>
                    <h3>Genehmigungsplanung</h3>
                    <p>Einreichung aller Unterlagen für die Baugenehmigung bei den Behörden.</p>
                </div>
                <div class="service-card reveal-scale delay-3">
                    <div class="service-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                    <h3>Bauleitung</h3>
                    <p>Professionelle Überwachung der Bauausführung vor Ort.</p>
                </div>
                <div class="service-card reveal-scale delay-4">
                    <div class="service-icon"><i class="fa-solid fa-calculator"></i></div>
                    <h3>Ausschreibung</h3>
                    <p>Vergabe der Gewerke an qualifizierte Handwerker.</p>
                </div>
                <div class="service-card reveal-scale delay-5">
                    <div class="service-icon"><i class="fa-solid fa-chart-line"></i></div>
                    <h3>Kostenkontrolle</h3>
                    <p>Transparente Überwachung der Baukosten während des gesamten Projekts.</p>
                </div>
                <div class="service-card reveal-scale delay-6">
                    <div class="service-icon"><i class="fa-solid fa-certificate"></i></div>
                    <h3>Abnahme</h3>
                    <p>Fachgerechte Abnahme aller Gewerke und Übergabe an Sie.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PLANUNG & BAULEITUNG INNER SEKSION -->
    <section class="section">
        <div class="container">
            <div class="planning-section-inner reveal-fade-up">
                <div class="planning-grid-inner">
                    <div class="planning-content-inner">
                        <div class="eyebrow">
                            <i class="fa-solid fa-gem"></i>
                            Ihr Vorteil
                        </div>
                        <h3>Warum professionelle Planung & Bauleitung?</h3>
                        <p>Eine professionelle Bauplanung und Bauleitung spart Zeit, Geld und Nerven. Wir übernehmen die komplette Verantwortung für Ihr Bauprojekt.</p>
                        <div class="planning-features-inner">
                            <div class="planning-feature-inner"><i class="fa-solid fa-check-circle"></i><span>Rechtssicherheit – Wir kümmern uns um alle behördlichen Anforderungen</span></div>
                            <div class="planning-feature-inner"><i class="fa-solid fa-check-circle"></i><span>Kostenkontrolle – Vermeidung von kostspieligen Fehlern</span></div>
                            <div class="planning-feature-inner"><i class="fa-solid fa-check-circle"></i><span>Termintreue – Professionelle Koordination aller Gewerke</span></div>
                            <div class="planning-feature-inner"><i class="fa-solid fa-check-circle"></i><span>Qualitätssicherung – Regelmäßige Baustellenkontrollen</span></div>
                            <div class="planning-feature-inner"><i class="fa-solid fa-check-circle"></i><span>Entlastung für Sie – Wir übernehmen die Projektverantwortung</span></div>
                        </div>
                    </div>
                    <div class="planning-image-inner">
                        <img src="assets/referenzen/planung7.png" alt="Architektur Planung München" onerror="this.src='https://placehold.co/600x400/12227E/white?text=Planung+%26+Bauleitung'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GALLERY SEKSION -->
    <section class="section gallery-section" id="referenzen">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow"><i class="fa-solid fa-camera"></i> Referenzen</div>
                <h2>Unsere Planungsprojekte</h2>
                <p>Jede Referenz wird groß und einzeln angezeigt, damit unsere Arbeit hochwertig, klar und professionell wirkt – besonders auch auf mobilen Geräten.</p>
            </div>
            <div class="gallery-list">
                <div class="gallery-item reveal-scale delay-1"><img src="assets/referenzen/planung3.png" alt="Planungsprojekt München Referenz 1"></div>
                <div class="gallery-item reveal-scale delay-2"><img src="assets/referenzen/planung4.png" alt="Planungsprojekt München Referenz 2"></div>
                <div class="gallery-item reveal-scale delay-3"><img src="assets/referenzen/planung5.png" alt="Planungsprojekt München Referenz 3"></div>
            </div>
        </div>
    </section>

    <!-- PROCESS SEKSION -->
    <section class="section process">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow"><i class="fa-solid fa-list-check"></i> Ablauf</div>
                <h2>Unser Planungsprozess in 6 Schritten</h2>
                <p>Transparent, strukturiert und verständlich – damit Sie immer wissen, was als Nächstes passiert.</p>
            </div>
            <div class="steps">
                <div class="step reveal-fade-left delay-1"><div><h3>Kostenlose Beratung</h3><p>Wir besprechen Ihre Wünsche, Ihr Budget und die Möglichkeiten für Ihr Bauprojekt.</p></div></div>
                <div class="step reveal-fade-left delay-2"><div><h3>Bestandsaufnahme</h3><p>Wir analysieren den Bestand, nehmen Maße und prüfen die Rahmenbedingungen.</p></div></div>
                <div class="step reveal-fade-left delay-3"><div><h3>Entwurfsplanung</h3><p>Sie erhalten erste Skizzen, Grundrisse und eine Visualisierung Ihres Projekts.</p></div></div>
                <div class="step reveal-fade-left delay-4"><div><h3>Genehmigungsplanung</h3><p>Wir reichen alle Unterlagen für die Baugenehmigung bei den Behörden ein.</p></div></div>
                <div class="step reveal-fade-left delay-5"><div><h3>Ausschreibung & Vergabe</h3><p>Wir holen Angebote ein und vergeben die Gewerke an qualifizierte Handwerker.</p></div></div>
                <div class="step reveal-fade-left delay-6"><div><h3>Bauleitung & Übergabe</h3><p>Wir überwachen die Bauausführung und übergeben Ihnen Ihr fertiges Projekt.</p></div></div>
            </div>
        </div>
    </section>

    <!-- SERVICE AREAS SEKSION -->
    <section class="section">
        <div class="container">
            <div class="section-title reveal-fade-up">
                <div class="eyebrow"><i class="fa-solid fa-location-dot"></i> Servicegebiet</div>
                <h2>Planung & Bauleitung in München und Umgebung</h2>
                <p>Wir sind in ganz München und im Umland für Sie im Einsatz.</p>
            </div>
            <div class="areas">
                <span class="reveal-scale delay-1">München Mitte</span>
                <span class="reveal-scale delay-2">Schwabing</span>
                <span class="reveal-scale delay-3">Sendling</span>
                <span class="reveal-scale delay-4">Giesing</span>
                <span class="reveal-scale delay-5">Pasing</span>
                <span class="reveal-scale delay-6">Bogenhausen</span>
                <span class="reveal-scale delay-1">Fürstenfeldbruck</span>
                <span class="reveal-scale delay-2">Dachau</span>
                <span class="reveal-scale delay-3">Starnberg</span>
            </div>
        </div>
    </section>

    <!-- CTA SEKSION -->
    <section class="cta-section">
        <div class="container">
            <h2 class="reveal-fade-up">Bereit für Ihr Bauprojekt?</h2>
            <p class="reveal-fade-up delay-1">Starten Sie jetzt mit einer kostenlosen Anfrage. Baubora meldet sich schnellstmöglich und berät Sie persönlich zu Ihrem Projekt.</p>
            <a href="kontakt.php" class="btn-primary reveal-scale delay-2">Jetzt kostenlos anfragen <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>

</div>

<!-- FIXED CALCULATOR -->
<div class="fixed-calculator">
    <a href="planung.php" class="calc-fixed-btn">
        <i class="fa-solid fa-calculator"></i>
        <span>PlanungKostenrechner</span>
        <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>

<script>
// Scroll Reveal Animation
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
        // Fallback për browserët e vjetër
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
    
    // Gallery Modal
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
                
                // Mbyllja me tastin ESC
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

<?php require_once 'includes/footer.php'; ?>