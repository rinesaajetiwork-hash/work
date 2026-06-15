<?php
//sanierung.php
require_once 'includes/header.php';

?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wohnungsanierung/Haussanierung in München - Baubora</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- EmailJS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
<style>
        * { font-family: 'Inter', sans-serif; }
        
        .hero-section {
            position: relative;
            min-height: 620px;
            background: url('assets/foto8.webp') center center/cover no-repeat;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            text-align: center;
            padding: 70px 5% 120px;
            overflow: hidden;
            margin-bottom: 0;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(255,255,255,0.96), rgba(255,255,255,0.82), rgba(255,255,255,0.35));
        }
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 950px;
        }
        .hero-content h2 {
            color: #12227E;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .hero-content h1 {
            color: #12227E;
            font-size: 50px;
            line-height: 1.1;
            font-weight: 600;
            margin-bottom: 24px;
        }
        .hero-features {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 18px;
        }
        .hero-feature {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #12227E;
            font-size: 14px;
            font-weight: 500;
        }
        .hero-feature i { color: #12227E; font-size: 14px; }

        .wizard-section {
            background: #12227E;
            padding: 60px 5%;
            width: 100%;
            max-width: 1400px;
            margin: -350px auto 0 auto;
            position: relative;
            z-index: 10;
            border-radius: 48px 48px 0 0;
        }
        .wizard-step { display: none; animation: slideInFromRight 0.4s ease-out; }
        .wizard-step.active { display: block; }
        @keyframes slideInFromRight {
            0% { opacity: 0; transform: translateX(60px); }
            100% { opacity: 1; transform: translateX(0); }
        }
        .wizard-container {
            max-width: 1200px;
            margin: 0 auto;
            border-radius: 28px;
            padding: 40px;
            background: transparent;
        }
        .step-title {
            font-size: 32px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 35px;
            background: #12227E;
            padding: 20px;
            border-radius: 20px;
            color: white;
        }
        .step-title-blue {
            font-size: 32px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 35px;
            color: white;
        }
        .wizard-desc {
            color: #ffffff;
            margin-bottom: 20px;
            text-align: center;
            background: rgba(0,0,0,0.2);
            padding: 10px;
            border-radius: 12px;
        }
        .wizard-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            justify-items: center;
            align-items: stretch;
        }
        .wizard-card {
            background: #fff;
            border: 2px solid #dbe4ff;
            border-radius: 18px;
            padding: 25px 15px;
            text-align: center;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #12227E;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 15px;
            min-height: 200px;
            width: 100%;
            max-width: 260px;
            position: relative;
        }
        .wizard-card i { font-size: 42px; color: #12227E; margin-bottom: 5px; transition: all 0.3s ease; }
        .wizard-card:hover {
            background: #12227E;
            color: #fff;
            transform: translateY(-5px);
        }
        .wizard-card:hover i { color: #fff; }
        .wizard-card.selected {
            background: #4CAF50;
            border-color: #4CAF50;
            color: white;
        }
        .wizard-card.selected i { color: white; }
        
        .meter-box {
            background: white;
            border-radius: 16px;
            padding: 15px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
        }
        .meter-box input {
            background: #f5f7fb;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 16px;
            font-weight: 600;
            width: 100px;
            text-align: center;
            color: #12227E;
        }
        .meter-box input:focus { outline: none; border-color: #12227E; }
        .meter-value {
            background: #12227E;
            color: white;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 700;
            font-size: 18px;
        }
        .meter-value span { font-size: 24px; font-weight: 900; }
        textarea {
            width: 100%;
            min-height: 120px;
            border: 2px solid #dbe4ff;
            border-radius: 16px;
            padding: 15px;
            margin-top: 25px;
            resize: vertical;
            font-family: 'Inter', sans-serif;
            background: white;
        }
        textarea:focus { outline: none; border-color: #12227E; }
        .contact-two-columns {
            display: flex;
            gap: 40px;
            align-items: stretch;
            width: 100%;
            margin-top: 20px;
        }
        .contact-left-image {
            flex: 0.7;
            min-width: 260px;
            border-radius: 28px;
            overflow: hidden;
        }
        .contact-left-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .contact-right-content {
            background: white;
            flex: 1.3;
            border-radius: 28px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        .contact-methods {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            width: 100%;
        }
        .contact-method-card {
            flex: 1;
            background: #f8fafc;
            border-radius: 20px;
            padding: 20px 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .contact-method-card:hover {
            transform: translateY(-5px);
            border-color: #12227E;
            background: white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .contact-method-card.selected {
            background: #12227E;
            border-color: #12227E;
            color: white;
        }
        .contact-method-card.selected .contact-method-icon { background: white; }
        .contact-method-card.selected .contact-method-icon i { color: #12227E; }
        .contact-method-card.selected h4,
        .contact-method-card.selected p { color: white; }
        .contact-method-icon {
            width: 60px;
            height: 60px;
            background: #12227E;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            transition: all 0.3s ease;
        }
        .contact-method-icon i { font-size: 24px; color: white; }
        .contact-method-card h4 { font-size: 16px; font-weight: 700; color: #12227E; margin-bottom: 5px; }
        .contact-method-card p { font-size: 12px; color: #64748b; }
        .anrede-group {
            display: flex;
            gap: 30px;
            margin-bottom: 25px;
        }
        .anrade-option {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 500;
            color: #1e293b;
        }
        .anrade-option input { width: 18px; height: 18px; accent-color: #12227E; cursor: pointer; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        .form-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .form-field label {
            font-size: 12px;
            font-weight: 700;
            color: #12227E;
            letter-spacing: 0.5px;
        }
        .form-field input {
            height: 48px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0 15px;
            font-size: 14px;
            background: #f8fafc;
            transition: all 0.3s;
        }
        .form-field input:focus {
            outline: none;
            border-color: #12227E;
            background: white;
        }
        .privacy-text {
            margin: 15px 0;
            text-align: left;
            font-size: 13px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .privacy-text i { color: #10b981; font-size: 16px; }
        .submit-btn {
            background: #12227E;
            color: white;
            border: none;
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }
        .submit-btn:hover {
            background: #0a0f2a;
            transform: translateY(-3px);
            gap: 18px;
        }
        .privacy-note {
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }
        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .thankyou-message {
            text-align: center;
            padding: 60px 30px;
            background: white;
            border-radius: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .thankyou-message i {
            font-size: 70px;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        .thankyou-message h3 {
            font-size: 32px;
            font-weight: 800;
            color: #12227E;
            margin-bottom: 15px;
        }
        .thankyou-message p {
            font-size: 18px;
            color: #475569;
        }
        .wizard-footer-section {
            background: #fff;
            padding: 30px 5%;
            margin-top: 40px;
            border-radius: 28px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            transition: all 0.3s ease;
        }
        .wizard-footer-container {
            max-width: 1100px;
            margin: auto;
        }
        .wizard-footer-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .stars { display: flex; gap: 5px; margin-bottom: 10px; }
        .stars i { color: #d8a146; }
        .wizard-rating-left h3 { font-size: 24px; font-weight: 800; color: #12227E; }
        .wizard-rating-left p { color: #6b7280; margin-top: 8px; }
        .wizard-progress-center { flex: 1; min-width: 280px; }
        .wizard-progress-bar {
            width: 100%;
            height: 24px;
            background: #e5e7eb;
            border-radius: 50px;
            overflow: hidden;
            position: relative;
        }
        .wizard-progress-fill {
            width: 11%;
            height: 100%;
            background: #12227E;
            transition: .4s ease;
        }
        #wizardPercent {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
        }
        .wizard-btn {
            background: #12227E;
            color: #fff;
            border: none;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s ease;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .wizard-btns {
            background: #12227E;
            color: #fff;
            border: none;
            padding: 14px 16px;
            border-radius: 50%;
            font-weight: 700;
            cursor: pointer;
            transition: .3s ease;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .wizard-btn:hover, .wizard-btns:hover { background: #1e3a8a; transform: translateY(-2px); }
        .prev-btn { background: #6b7280; }
        .prev-btn:hover { background: #4b5563; }
        .wizard-bottom-icons {
            display: flex;
            justify-content: center;
            gap: 60px;
            flex-wrap: wrap;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid #e5e7eb;
        }
        .wizard-icon-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #12227E;
            font-weight: 700;
        }
        .wizard-icon-item i { font-size: 20px; }
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* PARTNER SECTION */
        .partner-section {
            width: 95%;
            margin: auto;
            padding: 35px 0;
            background: #fff;
            overflow: hidden;
        }
        .partner-slider {
            display: flex;
            transition: transform .5s linear;
            align-items: center;
        }
        .partner-slide {
            flex-shrink: 0;
            padding: 0 4px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .partner-slide img {
            width: 100%;
            max-width: 170px;
            height: 95px;
            object-fit: contain;
            transition: .3s ease;
        }
        .partner-slide img:hover { transform: scale(1.05); }
        .partner-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 42px;
            height: 42px;
            border: none;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,.12);
            cursor: pointer;
            z-index: 20;
            font-size: 20px;
            color: #12227E;
            transition: .3s;
        }
        .partner-arrow:hover { background: #12227E; color: #fff; }
        .partner-dots {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 15px;
        }
        .partner-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #d1d5db;
            transition: .3s;
            cursor: pointer;
        }
        .partner-dot.active { background: #12227E; transform: scale(1.2); }

        /* ============================================================ */
        /*                    RESPONSIVE DESIGN                         */
        /* ============================================================ */

        /* Desktop i madh - 7 logo */
        @media (min-width: 1201px) { 
            .partner-slide { min-width: 14.285%; } 
        }

        /* Desktop i mesëm - 5 logo */
        @media (max-width: 1200px) and (min-width: 993px) { 
            .partner-slide { min-width: 20%; } 
        }

        /* Tablet - 4 logo */
        @media (max-width: 992px) and (min-width: 769px) { 
            .partner-slide { min-width: 25%; } 
        }

        /* Wizard Cards - Desktop (1200px+) */
        @media (min-width: 1201px) {
            .wizard-grid { grid-template-columns: repeat(4, 1fr); }
        }

        /* Wizard Cards - Desktop i vogël (993px - 1200px) */
        @media (max-width: 1200px) and (min-width: 993px) {
            .wizard-grid { grid-template-columns: repeat(3, 1fr); }
        }

        /* Wizard Cards - Tablet (769px - 992px) */
        @media (max-width: 992px) and (min-width: 769px) {
            .wizard-grid { grid-template-columns: repeat(2, 1fr); }
            .hero-content h1 { font-size: 42px; }
            .hero-section { min-height: 560px; }
        }

        /* Wizard Cards - Tablet i vogël / Mobile Landscape (481px - 768px) */
        @media (max-width: 768px) and (min-width: 481px) {
            .wizard-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }
            .wizard-card { max-width: 100%; min-height: 170px; }
            .hero-content h1 { font-size: 36px; }
            .hero-content h2 { font-size: 16px; }
            .hero-features { flex-direction: column; align-items: center; gap: 10px; }
            .partner-slide { min-width: 33.333%; }
            .partner-slide img { max-width: 130px; height: 80px; }
            .partner-arrow { width: 35px; height: 35px; font-size: 16px; }
        }

        /* Wizard Cards - Mobile Portrait (max-width: 480px) */
        @media (max-width: 480px) {
            .wizard-grid { grid-template-columns: 1fr; justify-items: center; gap: 14px; }
            .wizard-card { max-width: 280px; width: 100%; min-height: 150px; padding: 20px 12px; }
            .wizard-card i { font-size: 32px; }
            .wizard-card span { font-size: 14px; }
            
            .hero-content h1 { font-size: 28px !important; line-height: 1.2; margin-bottom: 20px; }
            .hero-content h2 { font-size: 16px !important; margin-bottom: 8px; }
            .hero-features { flex-direction: column; align-items: center; gap: 10px; }
            .hero-feature { font-size: 13px !important; }
            .hero-feature i { font-size: 14px; }
            .hero-section { min-height: 450px; padding: 60px 5% 100px; }
            
            .step-title, .step-title-blue { font-size: 22px; padding: 15px; }
            .meter-box { flex-direction: column; align-items: stretch; }
            .meter-box input { width: 100%; text-align: center; }
            .meter-value { text-align: center; }
            
            .partner-slide { min-width: 50%; padding: 0 6px; }
            .partner-slide img { max-width: 100px; height: 70px; }
            .partner-arrow { width: 32px; height: 32px; font-size: 14px; }
            .partner-section { padding: 25px 2%; width: 100%; }
            .partner-dots { gap: 6px; margin-top: 12px; }
            .partner-dot { width: 6px; height: 6px; }
        }

        /* Rregullime të përgjithshme për mobile */
        @media (max-width: 768px) {
            .wizard-section { margin-top: -160px; padding: 40px 20px; border-radius: 30px 30px 0 0; }
            .wizard-container { padding: 20px; }
            .contact-two-columns { flex-direction: column; }
            .contact-left-image { height: 450px; min-width: auto; }
            .contact-right-content { width: 100%; padding: 25px; }
            .contact-methods { flex-direction: column; gap: 12px; }
            .form-grid { grid-template-columns: 1fr; gap: 15px; }
            .anrede-group { justify-content: center; flex-wrap: wrap; gap: 20px; }
            .submit-btn { width: 100%; justify-content: center; }
            .wizard-footer-top { flex-direction: column; align-items: flex-start; }
            .wizard-progress-center { width: 100%; }
            .wizard-btn { flex: 1; justify-content: center; }
            .wizard-bottom-icons { flex-direction: column; align-items: flex-start; gap: 15px; }
            .faq-question h4 { font-size: 16px; }
            .faq-question { padding: 16px 20px; }
            .contact-btn { width: 100%; justify-content: center; }
        }

        /* Rregullime për kontakt formën në tablet */
        @media (max-width: 1100px) and (min-width: 769px) {
            .contact-two-columns { flex-direction: column; }
            .contact-left-image { min-width: auto; max-height: 280px; }
        }

        /* FAQ Accordion */
        .faq-item {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 16px;
        }
        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .faq-question:hover { background-color: #f8fafc; }
        .faq-question h4 { color: #12227E; font-weight: 700; font-size: 18px; margin: 0; }
        .faq-question i { color: #12227E; font-size: 18px; transition: transform 0.3s ease; }
        .faq-answer {
            display: none;
            background: #12227E;
            padding: 0 24px;
            transition: all 0.3s ease;
        }
        .faq-answer-inner {
            padding: 20px 0;
            color: white;
            line-height: 1.6;
        }
        .faq-item.open .faq-answer { display: block; }
        .faq-item.open .faq-question i { transform: rotate(180deg); }

        /* Contact Section */
        .contact-section-alt { padding: 80px 0; background: linear-gradient(135deg, #f5f7fa 0%, #ffffff 100%); }
        .contact-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #12227E;
            color: white;
            padding: 14px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            transition: .3s;
            margin: 5px;
        }
        .contact-btn:hover { background: #1e3a8a; transform: translateY(-3px); }
        
        /* Efekti gradient në wizard cards */
        .wizard-card {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .wizard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(139, 92, 246, 0.3) 45%,
                rgba(167, 139, 250, 0.4) 50%,
                rgba(139, 92, 246, 0.3) 55%,
                transparent 100%);
            transition: left 0.5s ease-in-out;
            pointer-events: none;
            z-index: 1;
        }
        .wizard-card:hover::before { left: 100%; }
        .wizard-card:hover { transform: scale(1.02); box-shadow: 0 15px 30px -10px rgba(139, 92, 246, 0.3); }
        .wizard-card:hover i { transform: scale(1.05); transition: transform 0.3s ease; }
  
  

    </style>
</head>
<body>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h2>Generalunternehmen</h2>
        <h1>Das Wohnungssanierung Sorglos Paket</h1>
        <div class="hero-features">
            <div class="hero-feature"><i class="fas fa-check-circle"></i><span>Transparente & schnelle Angebote</span></div>
            <div class="hero-feature"><i class="fas fa-check-circle"></i><span>Alle Leistungen rund um den Gebäudeservice</span></div>
            <div class="hero-feature"><i class="fas fa-check-circle"></i><span>Zuverlässige Arbeit & faire Preise</span></div>
        </div>
    </div>
</section>

<!-- WIZARD SECTION -->
<section class="wizard-section" id="wizardSection">
    <button class="wizard-btns prev-btn" id="prevBtn" style="display: none;"><i class="fas fa-arrow-left"></i></button>
               
    <div class="wizard-step active" data-step="1">
        <div class="wizard-container">
            <h2 class="step-title-blue">Welche Art von Sanierung benötigen Sie?</h2>
            <div class="wizard-grid">
                <div class="wizard-card"><i class="fas fa-home"></i><span>Wohnung / Einfamilienhaus</span></div>
                <div class="wizard-card"><i class="fas fa-building"></i><span>Mehrfamilienhaus</span></div>
                <div class="wizard-card"><i class="fas fa-store"></i><span>Laden / Filiale</span></div>
                <div class="wizard-card"><i class="fas fa-hotel"></i><span>Hotel / Pension</span></div>
                <div class="wizard-card"><i class="fas fa-briefcase"></i><span>Büro / Kanzlei</span></div>
                <div class="wizard-card"><i class="fas fa-stairs"></i><span>Treppenhaus</span></div>
                <div class="wizard-card"><i class="fas fa-car"></i><span>Garage</span></div>
                <div class="wizard-card"><i class="fas fa-industry"></i><span>Sonstiges Gewerbe (bitte beschreiben)</span></div>
            </div>
            <textarea id="step1Text" placeholder="Bitte beschreiben Sie Ihr Anliegen..." style="display: none;"></textarea>
        </div>
    </div>

    <div class="wizard-step" data-step="2">
        <div class="wizard-container">
            <h2 class="step-title">Wählen Sie eine oder mehrere Leistungen aus:</h2>
            <div class="wizard-grid multi-select">
                <div class="wizard-card"><i class="fas fa-trash"></i><span>Entkernung & Entsorgung</span></div>
                <div class="wizard-card"><i class="fas fa-bolt"></i><span>Elektrik</span></div>
                <div class="wizard-card"><i class="fas fa-faucet"></i><span>Sanitärarbeiten</span></div>
                <div class="wizard-card"><i class="fas fa-square"></i><span>Boden verlegen</span></div>
                <div class="wizard-card"><i class="fas fa-paint-brush"></i><span>Malerarbeiten</span></div>
                <div class="wizard-card"><i class="fas fa-border-all"></i><span>Trockenbau</span></div>
                <div class="wizard-card"><i class="fas fa-th"></i><span>Fliesen verlegen</span></div>
                <div class="wizard-card"><i class="fas fa-ellipsis-h"></i><span>Sonstiges</span></div>
            </div>
            <textarea id="step2Text" placeholder="Bitte beschreiben Sie Sonstiges..." style="display: none;"></textarea>
        </div>
    </div>

<div class="wizard-step" data-step="3">
    <div class="wizard-container">
        <h2 class="step-title">Wie groß ist die Fläche in Quadratmetern (m²)?</h2>

        <div class="meter-picker">

            <div class="meter-row">
                <div class="meter-number-label">ca.</div>
                <div class="meter-number" id="meterCount">30</div>
                <div class="meter-unit">m²</div>
            </div>

            <div class="meter-controls-stack">
                <button type="button" id="meterPlus" class="meter-control">
                    <i class="fas fa-chevron-up"></i>
                </button>
                <button type="button" id="meterMinus" class="meter-control">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>

            <input type="hidden" id="meterInput" value="30">

        </div>
    </div>
</div>

<style>
    .meter-picker {
        background: #fff;
        width: 380px;
        margin: 40px auto 0;
        padding: 20px 30px;
        border-radius: 32px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, .18);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .meter-row {
        display: flex;
        align-items: flex-end;
        gap: 8px;
        flex: 1;
    }

    .meter-number-label {
        font-size: 32px;
        font-weight: 700;
        color: #12227E;
        line-height: 1;
        margin-bottom: 4px;
    }

    .meter-number {
        font-size: 58px;
        font-weight: 500;
        color: #12227E;
        line-height: 1;
    }

    .meter-unit {
        font-size: 22px;
        font-weight: 800;
        color: #12227E;
        margin-bottom: 8px;
    }

    .meter-controls-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .meter-control {
        width: 46px;
        height: 46px;
        border: none;
        border-radius: 28px;
        background: #12227E;
        color: #fff;
        cursor: pointer;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .meter-control:hover {
        background: #1e3a8a;
        transform: scale(1.02);
    }

    @media (max-width: 768px) {
        .meter-picker {
            width: 100%;
            max-width: 360px;
            padding: 18px 24px;
            flex-direction: row;
            justify-content: space-between;
        }

        .meter-controls-stack {
            flex-direction: column;
            gap: 8px;
        }

        .meter-control {
            width: 42px;
            height: 42px;
        }

        .meter-number {
            font-size: 46px;
        }
        
        .meter-number-label {
            font-size: 26px;
        }

        .meter-unit {
            font-size: 18px;
            margin-bottom: 6px;
        }
    }

    @media (max-width: 480px) {
        .meter-picker {
            max-width: 320px;
            padding: 16px 20px;
        }

        .meter-control {
            width: 38px;
            height: 38px;
        }

        .meter-number {
            font-size: 40px;
        }
        
        .meter-number-label {
            font-size: 22px;
        }
        
        .meter-unit {
            font-size: 16px;
        }
    }
</style>

<script>
    // Ensure the meter logic works with the new layout (IDs remain the same)
    (function() {
        const meterInput = document.getElementById("meterInput");
        const meterMinus = document.getElementById("meterMinus");
        const meterPlus = document.getElementById("meterPlus");
        const meterCount = document.getElementById("meterCount");

        function setMeter(value) {
            let current = parseInt(value) || 1;
            if (current < 1) current = 1;
            if (current > 100000) current = 100000;
            if (meterInput) meterInput.value = current;
            if (meterCount) meterCount.innerText = current;
        }

        if (meterMinus && meterPlus && meterInput && meterCount) {
            // Remove existing listeners to avoid duplicates if this script runs multiple times
            const newMinus = meterMinus.cloneNode(true);
            const newPlus = meterPlus.cloneNode(true);
            meterMinus.parentNode.replaceChild(newMinus, meterMinus);
            meterPlus.parentNode.replaceChild(newPlus, meterPlus);

            newMinus.addEventListener("click", () => {
                let currentVal = parseInt(meterInput.value) || 1;
                setMeter(currentVal - 1);
            });

            newPlus.addEventListener("click", () => {
                let currentVal = parseInt(meterInput.value) || 1;
                setMeter(currentVal + 1);
            });
        }

        // Initialize display
        if (meterInput && meterCount) {
            setMeter(meterInput.value);
        }
    })();
</script>
    <div class="wizard-step" data-step="4">
        <div class="wizard-container">
            <h2 class="step-title">Welche Ausführung wünschen Sie?</h2>
            <div class="wizard-grid">
                <div class="wizard-card"><i class="fas fa-check-circle"></i><span>Basisausführung</span></div>
                <div class="wizard-card"><i class="fas fa-star"></i><span>Gehobener Standard</span></div>
                <div class="wizard-card"><i class="fas fa-gem"></i><span>Luxus Ausführung</span></div>
                <div class="wizard-card"><i class="fas fa-question-circle"></i><span>Nicht Sicher</span></div>
            </div>
        </div>
    </div>

    <div class="wizard-step" data-step="5">
        <div class="wizard-container">
            <h2 class="step-title">Sind Sie der/die Eigentümer/in?</h2>
            <div class="wizard-grid">
                <div class="wizard-card"><i class="fas fa-user-tie"></i><span>Ja, ich bin der Eigentümer / die Eigentümerin</span></div>
                <div class="wizard-card"><i class="fas fa-user-friends"></i><span>Ich bin Mieter/in</span></div>
                <div class="wizard-card"><i class="fas fa-building"></i><span>Wir sind die Verwaltung</span></div>
                <div class="wizard-card"><i class="fas fa-comment"></i><span>Sonstiges (bitte beschreiben)</span></div>
            </div>
            <textarea id="step5Text" placeholder="Text hier eingeben." style="display: none;"></textarea>
        </div>
    </div>

    <div class="wizard-step" data-step="6">
        <div class="wizard-container">
            <h2 class="step-title">Geht es um einen Versicherungsfall?</h2>
            <div class="flex justify-center items-center gap-5 flex-wrap">
                <div class="wizard-card flex items-center gap-3"><i class="fas fa-times-circle text-red-500 text-2xl"></i><span>Nein</span></div>
                <div class="wizard-card flex items-center gap-3"><i class="fas fa-check-circle text-green-500 text-2xl"></i><span>Ja</span></div>
            </div>
        </div>
    </div>

    <div class="wizard-step" data-step="7">
        <div class="wizard-container">
            <h2 class="step-title">Haben Sie zusätzliche Informationen?</h2>
            <p class="wizard-desc">Je mehr Details Sie angeben, desto präziser können wir ein Angebot für Sie unterbreiten.</p>
            <div class="flex justify-center items-center gap-5 flex-wrap">
                <div class="wizard-card flex items-center gap-3"><i class="fas fa-times text-red-500 text-xl"></i><span>Nein</span></div>
                <div class="wizard-card flex items-center gap-3"><i class="fas fa-edit text-blue-500 text-xl"></i><span>Ja (bitte beschreiben)</span></div>
            </div>
            <textarea id="additionalInfo" placeholder="Text hier eingeben.." style="display: none;"></textarea>
        </div>
    </div>

    <div class="wizard-step" data-step="8">
        <div class="wizard-container">
            <h2 class="step-title">Gewünschter Auftragsbeginn?</h2>
            <div class="wizard-grid">
                <div class="wizard-card"><i class="fas fa-clock"></i><span>Dringend</span></div>
                <div class="wizard-card"><i class="fas fa-calendar-week"></i><span>Ich bin flexibel</span></div>
                <div class="wizard-card"><i class="fas fa-calendar-day"></i><span>Innerhalb eines Monats</span></div>
                <div class="wizard-card"><i class="fas fa-calendar-month"></i><span>Mehr als ein Monat</span></div>
            </div>
        </div>
    </div>

    <div class="wizard-step" data-step="9">
        <div class="wizard-container" id="step9Container">
            <h2 class="step-title">Diese Angaben sind für Ihr persönliches Angebot wichtig</h2>
            <div class="contact-two-columns" id="contactFormWrapper">
                <div class="contact-left-image">
                    <img src="/assets/foto12.png" alt="Baubora Beratung">
                </div>
                <div class="contact-right-content">
                    <div class="contact-methods">
                        <div class="contact-method-card"><div class="contact-method-icon"><i class="fas fa-phone-alt"></i></div><h4>Telefonisch</h4><p>Wir rufen Sie zurück</p></div>
                        <div class="contact-method-card"><div class="contact-method-icon"><i class="fas fa-user-friends"></i></div><h4>Persönlich</h4><p>Vor Ort Beratung</p></div>
                        <div class="contact-method-card"><div class="contact-method-icon"><i class="fas fa-video"></i></div><h4>Video-Call</h4><p>Online Beratung</p></div>
                    </div>
                    <form class="wizard-form" id="contactForm">
                        <div class="anrede-group">
                            <label class="anrade-option"><input type="radio" name="anrede" value="frau"> Frau</label>
                            <label class="anrade-option"><input type="radio" name="anrede" value="herr"> Herr</label>
                            <label class="anrade-option"><input type="radio" name="anrede" value="divers"> Divers</label>
                        </div>
                        <div class="form-grid">
                            <div class="form-field"><label>VORNAME *</label><input type="text" id="vorname" placeholder="Vorname"></div>
                            <div class="form-field"><label>NACHNAME *</label><input type="text" id="nachname" placeholder="Nachname"></div>
                            <div class="form-field"><label>EMAIL *</label><input type="email" id="email" placeholder="Email"></div>
                            <div class="form-field"><label>PLZ *</label><input type="text" id="plz" placeholder="PLZ"></div>
                            <div class="form-field"><label>FIRMA</label><input type="text" id="firma" placeholder="Firma"></div>
                            <div class="form-field"><label>TELEFON *</label><input type="tel" id="telefon" placeholder="Telefon"></div>
                        </div>
                        <p class="privacy-text"><i class="fas fa-shield-alt"></i> Ihre Daten sind bei uns sicher. Das tun wir für den Datenschutz!</p>
                        <button type="submit" class="submit-btn" id="submitBtn">Angebot anfordern <i class="fas fa-arrow-right"></i></button>
                        <p class="privacy-note">Indem Sie auf den Button klicken, akzeptieren Sie die Datenschutzbestimmungen</p>
                    </form>
                </div>
            </div>
            <div id="thankYouMessage" style="display: none;" class="thankyou-message">
                <i class="fas fa-check-circle"></i>
                <h3>Vielen Dank für Ihre Anfrage!</h3>
                <p>Wir melden uns bei Ihnen, um gemeinsam mit Ihnen ein maßgeschneidertes Angebot für Sie zu entwickeln.</p>
            </div>
        </div>
    </div>
</section>

<div class="wizard-footer-section" id="wizardFooter">
    <div class="wizard-footer-container">
        <div class="wizard-footer-top">
            <div class="wizard-rating-left">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <h3>Höchste Kundenzufriedenheit</h3>
                <p>Durchschnittlich 4.83 | 397<br>Zufriedene Kunden</p>
            </div>
            <div class="wizard-progress-center">
                <div class="wizard-progress-bar"><div class="wizard-progress-fill" id="wizardProgress"></div><span id="wizardPercent">11%</span></div>
            </div>
            <button class="wizard-btn next-btn" id="nextBtn">Weiter <i class="fas fa-arrow-right"></i></button>
        </div>
        <div class="wizard-bottom-icons">
            <div class="wizard-icon-item"><i class="fas fa-check"></i><span>Herstellerunabhängig</span></div>
            <div class="wizard-icon-item"><i class="fas fa-check"></i><span>Kostenlos & Unverbindlich</span></div>
            <div class="wizard-icon-item"><i class="fas fa-check"></i><span>Festpreis garantiert</span></div>
        </div>
    </div>
</div>

<!-- PARTNER LOGOS SECTION -->
<section class="partner-section py-10 md:py-14 bg-white overflow-hidden -mt-6">
    <div class="w-[90%] mx-auto relative">
        <div class="overflow-hidden relative">
            <button class="partner-arrow absolute left-0 top-1/2 -translate-y-1/2 z-10 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white shadow-lg text-[#12227E] text-xl transition hover:bg-[#12227E] hover:text-white" id="partnerPrev">&#10094;</button>
            <div class="partner-slider flex transition-all duration-500 ease-in-out" id="partnerSlider">
                <?php for($i = 1; $i <= 9; $i++): ?>
                    <div class="partner-slide flex justify-center items-center p-2">
                        <img src="/assets/section2<?php echo $i; ?>.webp" alt="Partner Logo <?php echo $i; ?>" class="w-full max-w-[170px] md:max-w-[230px] lg:max-w-[280px] h-[90px] md:h-[130px] lg:h-[170px] object-contain transition duration-300 hover:scale-105">
                    </div>
                <?php endfor; ?>
            </div>
            <button class="partner-arrow absolute right-0 top-1/2 -translate-y-1/2 z-10 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white shadow-lg text-[#12227E] text-xl transition hover:bg-[#12227E] hover:text-white" id="partnerNext">&#10095;</button>
        </div>
        <div class="partner-dots flex justify-center items-center gap-1.5 mt-3" id="partnerDots"></div>
    </div>
</section>

<!-- ABOUT US SECTION -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="flex flex-col md:flex-row gap-20 items-center">
            <div class="md:w-1/2"><img src="/assets/foto6.webp" alt="Baubora Gebäudeservice" class="rounded-2xl shadow-xl w-full"></div>
            <div class="md:w-1/2">
                <h5 class="text-[#12227E] font-semibold tracking-wide">ÜBER UNS</h5>
                <h2 class="text-3xl md:text-4xl font-bold text-[#12227E] mt-2 mb-4">Baubora Gebäudeservice</h2>
                <p class="text-gray-600 leading-relaxed">Das Inhabergeführte Unternehmen hat sich durch seine zuverlässige und qualitative Arbeit im Markt behauptet. Wir setzen auf traditionelle Werte, Qualität und Zuverlässigkeit mit neuer Technik. Sparen Sie sich Zeit und Nerven, beziehen alle Leistungen aus einer Hand.</p>
                <a href="uber-uns.php" class="inline-flex items-center gap-2 mt-6 bg-[#12227E] text-white font-semibold px-6 py-3 rounded-md transition-all duration-300 hover:bg-[#1e3a8a] hover:gap-3 hover:-translate-y-1 shadow-md">Mehr über uns erfahren <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ SECTION -->
<section class="faq-section py-16" style="background: #12227E;">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="text-center mb-10">
            <h3 class="text-white font-semibold tracking-wide">HÄUFIGE FRAGEN</h3>
            <h2 class="text-3xl md:text-4xl font-bold text-white mt-2">Fragen und Antworten</h2>
            <p class="text-gray-300 mt-4">Haben Sie keine passende Antwort gefunden? Unsere Hotline steht Ihnen unter der Telefonnummer <strong class="text-white">0176 70320383</strong> mit Rat und Tat zur Seite.</p>
        </div>
        <div class="space-y-4">
            <div class="faq-item">
                <div class="faq-question">
                    <h4>Welche Kosten entstehen?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">Die Kosten für für eine Sanierung variieren nach dem Quadratmetern des Raumes und Art der Ausstattung. Gerne gestalten wir Ihre Räume nach Ihren Wünschen und gehen auf Ihre individuellen Vorstellungen ein. Gerne beraten wir Sie auch zu barrierefreien Räumen.</div>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <h4>Wie lange dauert eine Sanierung?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">Der zeitliche Umfang kann stark variieren. Eine gewöhnliche Sanierung dauert im Schnitt etwa zwei Wochen.</div>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <h4>Was ist vor der Planung zu beachten?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">Zu Ihrem Termin mit unseren Sanierungs-Profis können Sie gerne, wenn Sie möchten die folgenden Unterlagen bereithalten:<br><strong>-Skizze</strong> oder genauen <strong>Grundriss des Raumen.</strong><br>-Wenn Sie bereits eine Vorstellung haben, zeigen Sie uns diese gerne. Zum Beispiel als Foto, Screenshot oder auf Papier/Broschüre.</div>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <h4>Kann ich die Sanierung finanzieren?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">Es gibt spezielle Modernisierungskredite, mit denen Sie Ihre Sanierung zu günstigen Konditionen finanzieren können.<br><br>Ein Kredit kann sogar letztlich die bessere Variante sein, als etwa das angelegte Vermögen anzugreifen. Wir beraten Sie hierzu gerne in einem persönlichen Gespräch.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section-alt">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="text-center md:text-left">
                <h3 class="text-md text-[#12227E]">SERVICE UND KONTAKT</h3>
                <h2 class="text-3xl md:text-4xl font-bold text-[#12227E] mt-2">Wir sind für Sie da</h2>
                <p class="text-[#12227E] mt-4">Wir unterstützen Sie gerne in einem persönlichen Beratungsgespräch.</p>
                <div class="mt-6 space-y-4">
                    <a href="tel:017670320383" class="contact-btn"><i class="fas fa-phone-alt"></i> 0176 70320383</a>
                    <a href="mailto:info@baubora.de" class="contact-btn"><i class="fas fa-envelope"></i> info@baubora.de</a>
                </div>
            </div>
            <div class="w-full md:w-1/2"><img src="/assets/foto8.webp" alt="Kontakt" class="rounded-2xl shadow-2xl w-full"></div>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // EmailJS Configuration
    emailjs.init("23ZJxLf6Q6vHMwEuH");
    
    const steps = document.querySelectorAll(".wizard-step");
    const progress = document.getElementById("wizardProgress");
    const percent = document.getElementById("wizardPercent");
    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");
    const wizardFooter = document.getElementById("wizardFooter");
    let currentStep = 0;
    const totalSteps = steps.length;
    const percentages = [11, 22, 33, 44, 56, 67, 78, 89, 100];
    
    const contactFormWrapper = document.getElementById("contactFormWrapper");
    const thankYouMessage = document.getElementById("thankYouMessage");
    let isFormSubmitted = false;

    function getSelectedValues(stepElement) {
        const selectedCards = stepElement.querySelectorAll('.wizard-card.selected');
        return Array.from(selectedCards).map(card => card.querySelector('span')?.textContent || '').filter(t => t);
    }

    function getSelectedSingleValue(stepElement) {
        const selected = stepElement.querySelector('.wizard-card.selected');
        return selected ? selected.querySelector('span')?.textContent || '' : '';
    }

    function getStep1Data() {
        const step = document.querySelector('.wizard-step[data-step="1"]');
        const selected = getSelectedSingleValue(step);
        const additional = document.getElementById('step1Text')?.value || '';
        return { art: selected, beschreibung: additional };
    }

    function getStep2Data() {
        const step = document.querySelector('.wizard-step[data-step="2"]');
        const selected = getSelectedValues(step);
        const sonstiges = document.getElementById('step2Text')?.value || '';
        return { leistungen: selected, sonstiges: sonstiges };
    }

    function getStep3Data() {
        const meter = document.getElementById('meterInput')?.value || '67';
        return { flaeche: meter + ' m²' };
    }

    function getStep4Data() {
        const step = document.querySelector('.wizard-step[data-step="4"]');
        return { ausfuehrung: getSelectedSingleValue(step) };
    }

    function getStep5Data() {
        const step = document.querySelector('.wizard-step[data-step="5"]');
        const selected = getSelectedSingleValue(step);
        const sonstiges = document.getElementById('step5Text')?.value || '';
        return { eigentuemer: selected, beschreibung: sonstiges };
    }

    function getStep6Data() {
        const step = document.querySelector('.wizard-step[data-step="6"]');
        return { versicherungsfall: getSelectedSingleValue(step) };
    }

    function getStep7Data() {
        const step = document.querySelector('.wizard-step[data-step="7"]');
        const selected = getSelectedSingleValue(step);
        const info = document.getElementById('additionalInfo')?.value || '';
        return { zusatzinfo: selected, beschreibung: info };
    }

    function getStep8Data() {
        const step = document.querySelector('.wizard-step[data-step="8"]');
        return { auftragsbeginn: getSelectedSingleValue(step) };
    }

    function getContactData() {
        const anrede = document.querySelector('input[name="anrede"]:checked')?.value || '';
        return {
            anrede: anrede,
            vorname: document.getElementById('vorname')?.value.trim() || '',
            nachname: document.getElementById('nachname')?.value.trim() || '',
            email: document.getElementById('email')?.value.trim() || '',
            plz: document.getElementById('plz')?.value.trim() || '',
            firma: document.getElementById('firma')?.value.trim() || '',
            telefon: document.getElementById('telefon')?.value.trim() || ''
        };
    }

    function getAllFormData() {
        return {
            step1: getStep1Data(),
            step2: getStep2Data(),
            step3: getStep3Data(),
            step4: getStep4Data(),
            step5: getStep5Data(),
            step6: getStep6Data(),
            step7: getStep7Data(),
            step8: getStep8Data(),
            contact: getContactData()
        };
    }

    function showStep(index) {
        if (isFormSubmitted && index !== totalSteps - 1) return;
        steps.forEach(step => step.classList.remove("active"));
        steps[index].classList.add("active");
        if (progress && !isFormSubmitted) progress.style.width = percentages[index] + "%";
        if (percent && !isFormSubmitted) percent.innerText = percentages[index] + "%";
        prevBtn.style.display = (index === 0 || isFormSubmitted) ? "none" : "inline-flex";
        nextBtn.style.display = (index === totalSteps - 1 || isFormSubmitted) ? "none" : "inline-flex";
        if (index === totalSteps - 1 && isFormSubmitted) {
            if(contactFormWrapper) contactFormWrapper.style.display = "none";
            if(thankYouMessage) thankYouMessage.style.display = "block";
        } else if (index === totalSteps - 1 && !isFormSubmitted) {
            if(contactFormWrapper) contactFormWrapper.style.display = "flex";
            if(thankYouMessage) thankYouMessage.style.display = "none";
        }
        window.scrollTo({ top: document.querySelector(".wizard-section").offsetTop - 50, behavior: "smooth" });
    }

    function nextStep() { if (currentStep < totalSteps - 1 && !isFormSubmitted) { currentStep++; showStep(currentStep); } }
    function prevStep() { if (currentStep > 0 && !isFormSubmitted) { currentStep--; showStep(currentStep); } }

    // Single select for steps 1,4,5,6,8 (pa checkmark)
    [1, 4, 5, 6, 8].forEach(stepNum => {
        const step = document.querySelector(`.wizard-step[data-step="${stepNum}"]`);
        if (step) {
            step.querySelectorAll(".wizard-card").forEach(card => {
                card.addEventListener("click", (e) => {
                    if(isFormSubmitted) return;
                    const isSonstiges = card.querySelector('span')?.textContent.includes('Sonstiges');
                    step.querySelectorAll(".wizard-card").forEach(c => c.classList.remove("selected"));
                    card.classList.add("selected");
                    if (stepNum === 1) {
                        const textarea = document.getElementById('step1Text');
                        textarea.style.display = isSonstiges ? 'block' : 'none';
                        if (!isSonstiges) setTimeout(nextStep, 300);
                    }
                    else if (stepNum === 5) {
                        const textarea = document.getElementById('step5Text');
                        textarea.style.display = isSonstiges ? 'block' : 'none';
                        if (!isSonstiges) setTimeout(nextStep, 300);
                    }
                    else {
                        setTimeout(nextStep, 300);
                    }
                });
            });
        }
    });

    // Multi-select for step 2
    const step2Textarea = document.getElementById('step2Text');
    document.querySelectorAll('.wizard-step[data-step="2"] .wizard-card').forEach(card => {
        card.addEventListener('click', (e) => {
            if(isFormSubmitted) return;
            e.stopPropagation();
            card.classList.toggle('selected');
            const isSonstiges = card.querySelector('span')?.textContent.includes('Sonstiges');
            step2Textarea.style.display = (isSonstiges && card.classList.contains('selected')) ? 'block' : 'none';
        });
    });

    // Step 7 additional info
    const additionalInfo = document.getElementById('additionalInfo');
    document.querySelectorAll('.wizard-step[data-step="7"] .wizard-card').forEach(card => {
        card.addEventListener('click', () => {
            if(isFormSubmitted) return;
            const isJa = card.querySelector('span')?.textContent.includes('Ja');
            document.querySelectorAll('.wizard-step[data-step="7"] .wizard-card').forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            additionalInfo.style.display = isJa ? 'block' : 'none';
            if (!isJa) setTimeout(nextStep, 300);
        });
    });

const meterInput = document.getElementById("meterInput");
const meterMinus = document.getElementById("meterMinus");
const meterPlus = document.getElementById("meterPlus");
const meterCount = document.getElementById("meterCount");

function setMeter(value) {
    let current = parseInt(value) || 1;

    if (current < 1) current = 1;
    if (current > 500) current = 500;

    meterInput.value = current;
    meterCount.innerText = current;
}

if (meterInput && meterMinus && meterPlus && meterCount) {
    meterMinus.addEventListener("click", () => {
        setMeter(parseInt(meterInput.value) - 1);
    });

    meterPlus.addEventListener("click", () => {
        setMeter(parseInt(meterInput.value) + 1);
    });

    setMeter(meterInput.value);
}
    // EmailJS submission
    const contactForm = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    
    async function sendEmailViaEmailJS(formData) {
        const selectedMethod = document.querySelector('.contact-method-card.selected');
        const kontaktmethode = selectedMethod ? selectedMethod.querySelector('h4')?.textContent : 'Nicht ausgewählt';
        const referenceNumber = 'BAU-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
        const currentDate = new Date().toLocaleDateString('de-DE', { day: '2-digit', month: '2-digit', year: 'numeric' });
        
        const adminTemplateParams = {
            anrede: formData.contact.anrede || '-',
            vorname: formData.contact.vorname || '-',
            nachname: formData.contact.nachname || '-',
            email: formData.contact.email || '-',
            telefon: formData.contact.telefon || '-',
            plz: formData.contact.plz || '-',
            firma: formData.contact.firma || '-',
            kontaktmethode: kontaktmethode,
            step1_art: formData.step1.art || '-',
            step1_beschreibung: formData.step1.beschreibung || '-',
            step2_leistungen: formData.step2.leistungen.length > 0 ? formData.step2.leistungen.join(', ') : '-',
            step3_flaeche: formData.step3.flaeche || '-',
            step4_ausfuehrung: formData.step4.ausfuehrung || '-',
            step5_eigentuemer: formData.step5.eigentuemer || '-',
            step5_beschreibung: formData.step5.beschreibung || '-',
            step6_versicherungsfall: formData.step6.versicherungsfall || '-',
            step7_zusatzinfo: formData.step7.zusatzinfo || '-',
            step7_beschreibung: formData.step7.beschreibung || '-',
            step8_auftragsbeginn: formData.step8.auftragsbeginn || '-',
            timestamp: new Date().toLocaleString('de-DE'),
            reference_number: referenceNumber
        };
        
        const autoReplyParams = {
            to_email: formData.contact.email,
            vorname: formData.contact.vorname,
            nachname: formData.contact.nachname,
            reference_number: referenceNumber,
            current_date: currentDate
        };
        
        try {
            await emailjs.send('service_rmuhw26', 'template_baubora_anfrage', adminTemplateParams);
            await emailjs.send('service_rmuhw26', 'template_autoreply_baubo', autoReplyParams);
            return { success: true };
        } catch(error) {
            console.error('EmailJS Error:', error);
            return { success: false, message: error.text || 'Unknown error occurred' };
        }
    }
    
    if(contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const vorname = document.getElementById('vorname')?.value.trim();
            const nachname = document.getElementById('nachname')?.value.trim();
            const email = document.getElementById('email')?.value.trim();
            const plz = document.getElementById('plz')?.value.trim();
            const telefon = document.getElementById('telefon')?.value.trim();
            
            if(!vorname || !nachname || !email || !plz || !telefon) {
                alert("Bitte füllen Sie alle Pflichtfelder (*) aus.");
                return;
            }
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailRegex.test(email)) {
                alert("Bitte geben Sie eine gültige E-Mail-Adresse ein.");
                return;
            }
            
            const selectedMethod = document.querySelector('.contact-method-card.selected');
            if(!selectedMethod) {
                alert("Bitte wählen Sie eine Kontaktmethode aus (Telefonisch, Persönlich oder Video-Call).");
                return;
            }
            
            if(submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Wird gesendet...';
            }
            
            const formData = getAllFormData();
            const result = await sendEmailViaEmailJS(formData);
            
            if(result.success) {
                isFormSubmitted = true;
                if(contactFormWrapper) contactFormWrapper.style.display = "none";
                if(thankYouMessage) {
                    thankYouMessage.style.display = "block";
                    const successMsg = thankYouMessage.querySelector('p');
                    if(successMsg) {
                        successMsg.innerHTML = 'Ihre Anfrage wurde erfolgreich gesendet!<br><br>Wir haben Ihnen eine Bestätigungs-E-Mail gesendet.<br><br>Wir melden uns bei Ihnen innerhalb von 24 Stunden unter:<br><strong>' + telefon + '</strong> oder <strong>' + email + '</strong><br><br>Vielen Dank für Ihr Vertrauen!';
                    }
                }
                if(wizardFooter) wizardFooter.style.display = "none";
                if(prevBtn) prevBtn.style.display = "none";
                if(nextBtn) nextBtn.style.display = "none";
                if(progress && progress.parentElement && progress.parentElement.parentElement) {
                    progress.parentElement.parentElement.style.display = "none";
                }
                setTimeout(() => {
                    document.getElementById('step9Container')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 100);
            } else {
                alert('Fehler beim Senden: Bitte versuchen Sie es später erneut.');
                if(submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Angebot anfordern <i class="fas fa-arrow-right"></i>';
                }
            }
        });
    }

    if (nextBtn) nextBtn.addEventListener("click", nextStep);
    if (prevBtn) prevBtn.addEventListener("click", prevStep);
    
    showStep(0);
});

// PARTNER SLIDER
(function() {
    const slider = document.getElementById("partnerSlider");
    const prevBtn = document.getElementById("partnerPrev");
    const nextBtn = document.getElementById("partnerNext");
    const dotsContainer = document.getElementById("partnerDots");
    
    if (!slider) return;
    
    const originalSlides = slider.innerHTML;
    slider.innerHTML = originalSlides + originalSlides;
    const slides = document.querySelectorAll(".partner-slide");
    let currentIndex = 0;
    let autoSlide;
    let slidesPerView = 7;
    
    function getSlidesPerView() {
        if (window.innerWidth <= 480) return 2;
        if (window.innerWidth <= 768) return 3;
        if (window.innerWidth <= 992) return 4;
        if (window.innerWidth <= 1200) return 5;
        return 7;
    }
    
    function getSlideWidth() {
        const container = slider.parentElement;
        return container.clientWidth / slidesPerView;
    }
    
    function updateSlider(animate = true) {
        slidesPerView = getSlidesPerView();
        const slideWidth = getSlideWidth();
        if (!animate) slider.style.transition = "none";
        else slider.style.transition = "transform .5s linear";
        slider.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
        updateDots();
    }
    
    function updateDots() {
        const dots = document.querySelectorAll(".partner-dot");
        const activeIndex = currentIndex % 9;
        dots.forEach((dot, index) => {
            dot.classList.remove("active");
            if (index === activeIndex) dot.classList.add("active");
        });
    }
    
    function createDots() {
        if (!dotsContainer) return;
        dotsContainer.innerHTML = "";
        for (let i = 0; i < 9; i++) {
            const dot = document.createElement("div");
            dot.classList.add("partner-dot");
            if (i === 0) dot.classList.add("active");
            dot.addEventListener("click", () => {
                currentIndex = i;
                updateSlider();
                resetAutoSlide();
            });
            dotsContainer.appendChild(dot);
        }
    }
    
    function nextSlide() {
        currentIndex++;
        updateSlider();
        if (currentIndex >= 9) {
            setTimeout(() => {
                currentIndex = 0;
                updateSlider(false);
            }, 500);
        }
    }
    
    function prevSlide() {
        currentIndex = currentIndex <= 0 ? 8 : currentIndex - 1;
        updateSlider();
    }
    
    function resetAutoSlide() {
        if (autoSlide) {
            clearInterval(autoSlide);
            startAutoSlide();
        }
    }
    
    function startAutoSlide() {
        autoSlide = setInterval(nextSlide, 1200);
    }
    
    if (nextBtn) nextBtn.addEventListener("click", () => { nextSlide(); resetAutoSlide(); });
    if (prevBtn) prevBtn.addEventListener("click", () => { prevSlide(); resetAutoSlide(); });
    
    createDots();
    updateSlider(false);
    startAutoSlide();
    
    let resizeTimeout;
    window.addEventListener("resize", () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            slidesPerView = getSlidesPerView();
            updateSlider(false);
        }, 100);
    });
})();

// FAQ Accordion - Hap dhe mbyll me klikim
document.querySelectorAll('.faq-item').forEach(item => {
    const question = item.querySelector('.faq-question');
    
    question.addEventListener('click', () => {
        // Nese kjo pyetje eshte e hapur, mbylleni
        if (item.classList.contains('open')) {
            item.classList.remove('open');
        } else {
            // Nese jo, hapeni
            item.classList.add('open');
        }
    });
});
</script>

</body>
</html>

<?php require_once 'includes/footer.php'; ?>