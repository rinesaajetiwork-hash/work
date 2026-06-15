<?php require_once __DIR__ . '/../includes/header.php'; ?>

<?php
// service-template.php - Template i përbashkët për të gjitha faqet e shërbimeve
// FULL WIDTH VERSION - 100% width me elemente të centruara

if (!isset($serviceData)) {
    header('Location: /index.php');
    exit;
}

$pageTitle = $serviceData['title'] . " | Baubora";
$pageDescription = $serviceData['description'];
$pageKeywords = $serviceData['keywords'];
?>

<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
  <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords); ?>">
  <link rel="canonical" href="https://baubora.de/<?php echo $serviceData['slug']; ?>.php">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <style>
    /* ============================================
       FULL WIDTH VERSION - 100% WIDTH
       ============================================ */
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

    /* Animacionet */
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
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }

    @keyframes float {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-8px); }
      100% { transform: translateY(0px); }
    }

    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(18, 34, 126, 0.4); }
      70% { box-shadow: 0 0 0 15px rgba(18, 34, 126, 0); }
      100% { box-shadow: 0 0 0 0 rgba(18, 34, 126, 0); }
    }

    /* Scroll Reveal */
    .reveal-fade-up, .reveal-fade-left, .reveal-fade-right, .reveal-scale {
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

    /* Container i centruar */
    .container {
      max-width: 100%;
      margin: 0 auto;
      width: 100%;
      padding: 0 24px;
    }

    /* HERO SECTION - FULL WIDTH */
    .hero-service {
      position: relative;
      width: 100%;
      padding: 100px 5% 120px;
      background-size: cover;
      background-position: center;
      color: #fff;
      overflow: hidden;
    }

    .hero-service::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(18,34,126,0.92), rgba(30,58,138,0.88));
      z-index: 1;
    }

    .hero-service::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: #12227E;
      z-index: 2;
    }

    .hero-inner {
      max-width: 1280px;
      margin: 0 auto;
      position: relative;
      z-index: 3;
      text-align: center;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 8px 18px;
      border-radius: 999px;
      background: rgba(255,255,255,0.12);
      border: 1px solid rgba(255,255,255,0.25);
      backdrop-filter: blur(10px);
      font-size: 13px;
      font-weight: 700;
      margin-bottom: 25px;
    }

    .hero-service h1 {
      font-size: clamp(36px, 5vw, 64px);
      line-height: 1.1;
      font-weight: 900;
      letter-spacing: -1.5px;
      margin-bottom: 20px;
      max-width: 900px;
      margin-left: auto;
      margin-right: auto;
    }

    .hero-service .hero-description {
      max-width: 700px;
      font-size: 17px;
      line-height: 1.7;
      color: rgba(255,255,255,0.92);
      margin: 0 auto 30px;
    }

    .hero-stats {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
      margin-bottom: 30px;
    }

    .hero-stat {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .hero-stat i {
      font-size: 28px;
      color: #60a5fa;
    }

    .hero-stat strong {
      font-size: 20px;
      font-weight: 900;
      display: block;
    }

    .hero-stat span {
      font-size: 12px;
      opacity: 0.85;
    }

    .cert-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #10b981;
      color: #fff;
      padding: 8px 18px;
      border-radius: 999px;
      font-size: 13px;
      font-weight: 700;
      margin: 0 auto 25px;
      width: fit-content;
      animation: pulse 2s infinite;
    }

    .hero-actions {
      display: flex;
      justify-content: center;
      gap: 16px;
      flex-wrap: wrap;
    }

    /* BUTTONS */
    .btn-primary, .btn-secondary {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      padding: 14px 32px;
      border-radius: 999px;
      text-decoration: none;
      font-weight: 800;
      transition: all 0.3s ease;
      cursor: pointer;
      border: none;
      font-size: 15px;
    }

    .btn-primary {
      background: #fff;
      color: #12227E;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 35px rgba(0,0,0,0.2);
    }

    .btn-secondary {
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.3);
      color: #fff;
    }

    .btn-secondary:hover {
      background: rgba(255,255,255,0.2);
      transform: translateY(-3px);
    }

    /* SECTIONS - FULL WIDTH */
    .section {
      width: 100%;
      padding: 80px 5%;
      position: relative;
    }

    .section-title {
      text-align: center;
      max-width: 800px;
      margin: 0 auto 50px;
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

    .section-title h2 {
      color: #12227E;
      font-size: clamp(30px, 4vw, 46px);
      font-weight: 900;
      letter-spacing: -1px;
      margin-bottom: 20px;
    }

    .section-title p {
      color: #4b5563;
      font-size: 17px;
      line-height: 1.6;
    }

    /* 3 KARTAT SEKSIONI */
    .three-cards-section {
      background: #fff;
      padding: 60px 5%;
      width: 100%;
    }

    .three-cards-header {
      text-align: center;
      margin-bottom: 50px;
    }

    .badge-icon {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #12227E;
      color: #fff;
      padding: 6px 16px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .three-cards-header h2 {
      font-size: clamp(28px, 3.5vw, 42px);
      font-weight: 900;
      color: #12227E;
      margin-bottom: 15px;
    }

    .three-cards-header p {
      color: #4b5563;
      font-size: 17px;
      max-width: 700px;
      margin: 0 auto;
    }

    .three-cards-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      max-width: none;
      width: 100%;
      margin: 0 auto;
    }

    .three-card {
      background: #fff;
      border-radius: 28px;
      padding: 35px 28px;
      text-align: center;
      transition: all 0.4s ease;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      border: 1px solid #e5e7eb;
      text-decoration: none;
      display: block;
    }

    .three-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 25px 50px rgba(18,34,126,0.12);
      border-color: #12227E;
    }

    .three-card.active {
      border: 2px solid #12227E;
      background: linear-gradient(135deg, #fff, #eef2ff);
    }

    .three-card-icon {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, #eef2ff, #e0e7ff);
      border-radius: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 25px;
      transition: all 0.3s;
    }

    .three-card:hover .three-card-icon {
      background: #12227E;
      transform: scale(1.05);
    }

    .three-card-icon i {
      font-size: 38px;
      color: #12227E;
      transition: all 0.3s;
    }

    .three-card:hover .three-card-icon i {
      color: #fff;
    }

    .three-card h3 {
      font-size: 22px;
      font-weight: 900;
      color: #12227E;
      margin-bottom: 15px;
    }

    .three-card p {
      color: #6b7280;
      line-height: 1.6;
      font-size: 14px;
    }

    /* BENEFITS GRID - PËR BENEFITS */
    .benefits-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      max-width: none;
      width: 100%;
      margin: 0 auto;
    }

    .benefit-card {
      background: #fff;
      border-radius: 24px;
      padding: 32px;
      text-align: center;
      border: 1px solid #e5e7eb;
      transition: all 0.4s ease;
    }

    .benefit-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.08);
      border-color: #12227E;
    }

    .benefit-icon {
      width: 70px;
      height: 70px;
      background: #eef2ff;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      color: #12227E;
      margin: 0 auto 20px;
    }

    .benefit-card h3 {
      font-size: 20px;
      font-weight: 900;
      margin-bottom: 12px;
      color: #12227E;
    }

    .benefit-card p {
      color: #6b7280;
      line-height: 1.6;
      font-size: 14px;
    }

    /* SUB SERVICES GRID - PËR SUB SERVICES (ME READ MORE) */
    .sub-services-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 30px;
      width: 100%;
      max-width: none;
      margin: 0;
      align-items: start;
    }

    .sub-service-card {
      background: #fff;
      border-radius: 24px;
      padding: 32px;
      text-align: center;
      border: 1px solid #e5e7eb;
      transition: box-shadow 0.4s ease, border-color 0.4s ease;
      display: flex;
      flex-direction: column;
      height: auto;
      align-self: start;
    }

    .sub-service-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.08);
      border-color: #12227E;
    }

    .sub-service-icon {
      width: 70px;
      height: 70px;
      background: #eef2ff;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      color: #12227E;
      margin: 0 auto 20px;
    }

    .sub-service-card h3 {
      font-size: 20px;
      font-weight: 900;
      margin-bottom: 12px;
      color: #12227E;
    }

    /* Service Description - E PAVARUR PËR SECILËN KARTë */
    .service-description-wrapper {
      position: relative;
      margin-top: 10px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .service-description {
      overflow: hidden;
      transition: max-height 0.4s ease;
      line-height: 1.6;
      color: #6b7280;
      font-size: 14px;
      text-align: left;
    }

    .service-description.collapsed {
      max-height: 80px;
    }

    .service-description.expanded {
      max-height: 500px;
    }

    .read-more-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #eef2ff;
      border: none;
      color: #12227E;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      margin-top: 15px;
      padding: 8px 16px;
      border-radius: 999px;
      transition: all 0.3s ease;
      width: fit-content;
      align-self: center;
    }

    .read-more-btn:hover {
      background: #12227E;
      color: #fff;
    }

    .service-price {
      margin-top: 20px;
      color: #12227E;
      font-weight: 800;
      font-size: 16px;
      text-align: center;
    }

    /* FEATURES GRID */
    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      max-width: none;
      width: 100%;
      margin: 30px auto 0;
    }

    .feature-item {
      background: #fff;
      border-radius: 16px;
      padding: 18px 20px;
      display: flex;
      align-items: center;
      gap: 15px;
      border: 1px solid #e5e7eb;
      transition: all 0.3s ease;
    }

    .feature-item:hover {
      border-color: #12227E;
      transform: translateX(5px);
    }

    .feature-item i {
      font-size: 28px;
      color: #12227E;
      width: 45px;
    }

    .feature-item span {
      color: #374151;
      font-weight: 500;
      font-size: 15px;
    }

    /* PROCESS STEPS */
    .process-steps {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 20px;
      max-width: none;
      width: 100%;
      margin: 30px auto 0;
    }

    .process-step {
      text-align: center;
      background: #fff;
      padding: 30px 20px;
      border-radius: 20px;
      border: 1px solid #e5e7eb;
      transition: all 0.4s ease;
    }

    .process-step:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.08);
      border-color: #12227E;
    }

    .step-number {
      width: 50px;
      height: 50px;
      background: #12227E;
      color: #fff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      font-weight: 900;
      margin: 0 auto 20px;
    }

    .process-step h3 {
      color: #12227E;
      font-size: 18px;
      font-weight: 900;
      margin-bottom: 10px;
    }

    .process-step p {
      color: #6b7280;
      font-size: 13px;
      line-height: 1.5;
    }


    /* TEXT CONTENT SECTIONS */
    .content-wrap {
      width: 100%;
      max-width: 1100px;
      margin: 0 auto;
    }

    .text-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 24px;
      padding: 34px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.04);
      color: #4b5563;
      line-height: 1.75;
      font-size: 16px;
    }

    .text-card h2,
    .text-card h3 {
      color: #12227E;
      font-weight: 900;
      line-height: 1.25;
      margin-bottom: 16px;
    }

    .text-card h2 {
      font-size: clamp(26px, 3vw, 38px);
    }

    .text-card h3 {
      font-size: 22px;
      margin-top: 6px;
    }

    .text-card p {
      margin-bottom: 14px;
    }

    .text-card ul {
      margin: 16px 0 16px 22px;
    }

    .text-card li {
      margin-bottom: 8px;
    }

    .content-cards-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 24px;
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      align-items: start;
    }

    .content-info-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 22px;
      padding: 28px;
      color: #4b5563;
      line-height: 1.7;
      transition: all 0.3s ease;
    }

    .content-info-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 18px 35px rgba(0,0,0,0.07);
      border-color: #12227E;
    }

    .content-info-card h3 {
      color: #12227E;
      font-size: 20px;
      font-weight: 900;
      margin-bottom: 12px;
    }

    .comparison-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 24px;
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      align-items: start;
    }

    .comparison-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 22px;
      padding: 28px;
      line-height: 1.65;
      color: #4b5563;
      height: auto;
      align-self: start;
    }

    .comparison-card h3 {
      color: #12227E;
      font-size: 22px;
      font-weight: 900;
      margin-bottom: 12px;
    }

    .comparison-card ul {
      margin: 14px 0 0 18px;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 20px;
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      align-items: start;
    }

    .gallery-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 28px rgba(0,0,0,0.05);
    }

    .gallery-card img {
      display: block;
      width: 100%;
      height: 170px;
      object-fit: cover;
    }

    .gallery-card p {
      padding: 14px;
      color: #4b5563;
      font-size: 13px;
      line-height: 1.45;
      font-weight: 600;
    }

    .service-areas-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      justify-content: center;
      max-width: 1000px;
      margin: 0 auto;
    }

    .service-area-pill {
      background: #fff;
      color: #12227E;
      border: 1px solid #dbe3ff;
      border-radius: 999px;
      padding: 10px 18px;
      font-weight: 800;
      font-size: 14px;
    }

    /* PRICE TABLE */
    .pricing-table-wrapper {
      max-width: 1280px;
      margin: 0 auto;
      overflow-x: auto;
    }

    .pricing-table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 24px;
      overflow: hidden;
      border: 1px solid #e5e7eb;
    }

    .pricing-table th {
      background: #12227E;
      color: #fff;
      padding: 18px 24px;
      text-align: left;
      font-weight: 800;
      font-size: 16px;
    }

    .pricing-table td {
      padding: 14px 24px;
      border-bottom: 1px solid #e5e7eb;
      color: #4b5563;
    }

    .pricing-table tr:last-child td {
      border-bottom: none;
    }

    /* FAQ */
    .faq-grid {
      max-width: 900px;
      margin: 0 auto;
    }

    .faq-item {
      background: #fff;
      border-radius: 20px;
      margin-bottom: 16px;
      border: 1px solid #e5e7eb;
      overflow: hidden;
    }

    .faq-question {
      padding: 20px 24px;
      font-size: 18px;
      font-weight: 800;
      color: #12227E;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .faq-question:hover {
      background: #f8fafc;
    }

    .faq-question i {
      transition: transform 0.3s;
      color: #12227E;
    }

    .faq-question.active i {
      transform: rotate(180deg);
    }

    .faq-answer {
      padding: 0 24px;
      max-height: 0;
      overflow: hidden;
      transition: all 0.3s ease;
      color: #6b7280;
      line-height: 1.6;
    }

    .faq-answer.active {
      padding: 0 24px 20px 24px;
      max-height: 500px;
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

    .cta-section h2 {
      font-size: clamp(30px, 4vw, 48px);
      font-weight: 900;
      margin-bottom: 20px;
    }

    .cta-section p {
      max-width: 650px;
      margin: 0 auto 30px;
      color: rgba(255,255,255,0.9);
      font-size: 18px;
    }

    .cta-section .btn-primary {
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

    .calc-fixed-btn {
      display: flex;
      align-items: center;
      gap: 12px;
      background: #12227E;
      color: #fff;
      padding: 14px 24px;
      border-radius: 999px;
      text-decoration: none;
      font-weight: 900;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      transition: all 0.3s ease;
      animation: float 3s ease-in-out infinite;
    }

    .calc-fixed-btn:hover {
      transform: translateY(-5px);
      animation: none;
      background: #1e3a8a;
    }

    /* Background colors */
    .bg-light {
      background: #f8fafc;
    }

    .bg-white {
      background: #fff;
    }

    /* Responsive */
    @media (max-width: 1100px) {
      .benefits-grid,
      .sub-services-grid,
      .three-cards-grid,
      .features-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .process-steps {
        grid-template-columns: repeat(2, 1fr);
      }
      .comparison-grid,
      .gallery-grid,
      .content-cards-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 768px) {
      .section {
        padding: 60px 5%;
      }
      .hero-service {
        padding: 70px 5% 80px;
      }
      .hero-service h1 {
        font-size: 32px;
      }
      .hero-stats {
        gap: 20px;
      }
      .hero-stat strong {
        font-size: 18px;
      }
      .hero-actions {
        flex-direction: column;
        align-items: center;
      }
      .btn-primary, .btn-secondary {
        width: 100%;
        max-width: 280px;
        justify-content: center;
      }
      .benefits-grid,
      .sub-services-grid,
      .three-cards-grid,
      .features-grid,
      .process-steps,
      .comparison-grid,
      .gallery-grid,
      .content-cards-grid {
        grid-template-columns: 1fr;
      }
      .fixed-calculator {
        right: 16px;
        bottom: 16px;
      }
      .calc-fixed-btn {
        padding: 10px 18px;
        font-size: 12px;
        gap: 8px;
      }
      .container {
        padding: 0 16px;
      }
    }

    @media (max-width: 480px) {
      .hero-service h1 {
        font-size: 28px;
      }
      .hero-stat i {
        font-size: 22px;
      }
      .three-card {
        padding: 25px 20px;
      }
      .benefit-card, .sub-service-card {
        padding: 24px;
      }
      .faq-question {
        font-size: 16px;
        padding: 16px 20px;
      }
    }
    /* Card More Link - I njejtë për të gjitha kartat */
.card-more-link {
  margin-top: 20px;
  padding-top: 14px;
  border-top: 1px solid #e5e7eb;
  text-align: center;
}

.more-text {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 700;
  color: #f59e0b;
  transition: all 0.3s ease;
}

.three-card:hover .more-text {
  gap: 12px;
  color: #12227E;
}

.more-text i {
  font-size: 12px;
  transition: transform 0.3s ease;
}

.three-card:hover .more-text i {
  transform: translateX(4px);
}
  </style>
</head>
<body>

<!-- HERO SECTION -->
<section class="hero-service" style="background:  url('<?php echo $serviceData['hero_image']; ?>'); background-size: fit; background-position: center; background-attachment: fixed;">
  <div class="hero-inner">
    <div class="hero-badge">
      <i class="<?php echo $serviceData['badge_icon']; ?>"></i>
      <?php echo $serviceData['badge_text']; ?>
    </div>
    <h1><?php echo $serviceData['hero_title']; ?></h1>
    <div class="hero-description"><?php echo $serviceData['hero_description']; ?></div>
    
    <div class="hero-stats">
      <?php foreach ($serviceData['stats'] as $stat): ?>
      <div class="hero-stat">
        <i class="<?php echo $stat['icon']; ?>"></i>
        <div>
          <strong><?php echo $stat['value']; ?></strong>
          <span><?php echo $stat['label']; ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    
    <div class="cert-badge">
      <i class="fa-solid fa-certificate"></i> Zertifizierter Sanierungsfachbetrieb
    </div>
    
    <div class="hero-actions">
      <a href="/kontakt.php" class="btn-primary">
        Kostenloses Angebot <i class="fa-solid fa-arrow-right"></i>
      </a>
      <a href="<?php echo $serviceData['calculator_link'] ?? '/sanierung.php'; ?>" class="btn-secondary">
        <?php echo $serviceData['calculator_text'] ?? 'Sanierungskostenrechner'; ?>
        <i class="fa-solid fa-calculator"></i>
      </a>
    </div>
  </div>
</section>

<!-- ============ SEKSIONI I 3 KARTAVE ============ -->
<?php if (!empty($serviceData['three_cards_section'])): ?>
<section class="three-cards-section reveal-fade-up">
  <div class="three-cards-header">
    <div class="badge-icon">
      <i class="fa-solid fa-arrow-right-arrow-left"></i>
      <span><?php echo $serviceData['three_cards_section']['badge_text'] ?? 'Drei Wege zum Ziel'; ?></span>
    </div>
    <h2><?php echo $serviceData['three_cards_section']['title']; ?></h2>
    <p><?php echo $serviceData['three_cards_section']['description']; ?></p>
  </div>
  
  <div class="three-cards-grid">
    <?php foreach ($serviceData['three_cards_section']['cards'] as $card): ?>
    <a href="<?php echo $card['url']; ?>" class="three-card <?php echo isset($card['active']) && $card['active'] ? 'active' : ''; ?> reveal-scale <?php echo $card['delay_class'] ?? 'delay-1'; ?>">
      <div class="three-card-icon"><i class="<?php echo $card['icon']; ?>"></i></div>
      <h3><?php echo htmlspecialchars($card['title']); ?></h3>
      <p><?php echo htmlspecialchars($card['description']); ?></p>
      <!-- ✅ MEHR ERFAHREN - I NJËJTË PËR TË GJITHA KARTAT -->
      <div class="card-more-link">
        <span class="more-text">Mehr erfahren <i class="fa-solid fa-arrow-right"></i></span>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- BENEFITS SECTION -->
<section class="section bg-light">
  <div class="section-title reveal-fade-up">
    <div class="eyebrow"><i class="fa-solid fa-star"></i> Ihre Vorteile</div>
    <h2><?php echo $serviceData['benefits_title']; ?></h2>
    <p><?php echo $serviceData['benefits_description']; ?></p>
  </div>
  <div class="benefits-grid">
    <?php $i = 1; foreach ($serviceData['benefits'] as $benefit): ?>
    <div class="benefit-card reveal-scale delay-<?php echo min($i, 6); ?>">
      <div class="benefit-icon"><i class="<?php echo $benefit['icon']; ?>"></i></div>
      <h3><?php echo $benefit['title']; ?></h3>
      <p><?php echo $benefit['description']; ?></p>
    </div>
    <?php $i++; endforeach; ?>
  </div>
</section>

<!-- EXTRA BENEFITS TEXT -->
<?php if (!empty($serviceData['extra_benefits_text'])): ?>
<section class="section bg-white">
  <div class="content-wrap reveal-fade-up">
    <div class="text-card">
      <h2><?php echo $serviceData['extra_benefits_text']['title']; ?></h2>
      <?php echo $serviceData['extra_benefits_text']['content']; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- SUB SERVICES SECTION - ME READ MORE TË PAVARUR -->
<?php if (!empty($serviceData['sub_services'])): ?>
<section class="section bg-white">
  <div class="section-title reveal-fade-up">
    <div class="eyebrow"><i class="fa-solid fa-cubes"></i> Unsere Spezialisierung</div>
    <h2><?php echo $serviceData['sub_services_title']; ?></h2>
  </div>
  <div class="sub-services-grid">
    <?php $i = 1; foreach ($serviceData['sub_services'] as $sub): ?>
    <div class="sub-service-card reveal-scale delay-<?php echo min($i, 6); ?>">
      <div class="sub-service-icon"><i class="<?php echo $sub['icon']; ?>"></i></div>
      <h3><?php echo $sub['title']; ?></h3>
      <div class="service-description-wrapper" data-id="wrapper-<?php echo $i; ?>">
        <div class="service-description collapsed" id="desc-<?php echo $i; ?>">
          <?php echo $sub['description']; ?>
        </div>
        <button class="read-more-btn" data-id="<?php echo $i; ?>">
          <i class="fa-solid fa-chevron-down"></i> Mehr lesen
        </button>
      </div>
      <?php if (isset($sub['price'])): ?>
      <div class="service-price"><?php echo $sub['price']; ?></div>
      <?php endif; ?>
    </div>
    <?php $i++; endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- DETAILED SERVICES -->
<section class="section bg-light">
  <div class="section-title reveal-fade-up">
    <div class="eyebrow"><i class="fa-solid fa-list-check"></i> Im Detail</div>
    <h2>Das bieten wir Ihnen</h2>
  </div>
  <div class="features-grid">
    <?php foreach ($serviceData['detailed_services'] as $service): ?>
    <div class="feature-item reveal-scale">
      <i class="<?php echo $service['icon']; ?>"></i>
      <span><?php echo $service['name']; ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- SERVICE EXPLANATION -->
<?php if (!empty($serviceData['service_explanation'])): ?>
<section class="section bg-white">
  <div class="content-wrap reveal-fade-up">
    <div class="text-card">
      <h2><?php echo $serviceData['service_explanation']['title']; ?></h2>
      <p><?php echo $serviceData['service_explanation']['text']; ?></p>
      <?php if (!empty($serviceData['service_explanation']['description'])): ?>
        <p><?php echo $serviceData['service_explanation']['description']; ?></p>
      <?php endif; ?>
      <?php if (!empty($serviceData['service_explanation']['types_list'])): ?>
        <ul>
          <?php foreach ($serviceData['service_explanation']['types_list'] as $type): ?>
            <li><?php echo htmlspecialchars($type); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if (!empty($serviceData['service_explanation']['expert_text'])): ?>
        <p><strong><?php echo $serviceData['service_explanation']['expert_text']; ?></strong></p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- INTRO TEXT -->
<?php if (!empty($serviceData['intro_title']) || !empty($serviceData['intro_text'])): ?>
<section class="section bg-light">
  <div class="content-wrap reveal-fade-up">
    <div class="text-card">
      <?php if (!empty($serviceData['intro_title'])): ?>
        <h2><?php echo $serviceData['intro_title']; ?></h2>
      <?php endif; ?>
      <?php if (!empty($serviceData['intro_text'])): ?>
        <p><?php echo $serviceData['intro_text']; ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- COMPARISON SECTION -->
<?php if (!empty($serviceData['sanierung_vergleich'])): ?>
<section class="section bg-white">
  <div class="section-title reveal-fade-up">
    <div class="eyebrow"><i class="fa-solid fa-scale-balanced"></i> Vergleich</div>
    <h2><?php echo $serviceData['comparison_title'] ?? 'Renovierung, Sanierung oder Modernisierung'; ?></h2>
  </div>
  <div class="comparison-grid">
    <?php foreach ($serviceData['sanierung_vergleich'] as $item): ?>
    <div class="comparison-card reveal-scale">
      <h3><?php echo htmlspecialchars($item['art']); ?></h3>
      <p><?php echo htmlspecialchars($item['beschreibung']); ?></p>
      <?php if (!empty($item['beispiele'])): ?>
      <ul>
        <?php foreach ($item['beispiele'] as $beispiel): ?>
          <li><?php echo htmlspecialchars($beispiel); ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- CONTENT SECTIONS -->
<?php if (!empty($serviceData['content_sections'])): ?>
<section class="section bg-light">
  <div class="content-cards-grid">
    <?php foreach ($serviceData['content_sections'] as $content): ?>
    <div class="content-info-card reveal-scale">
      <h3><?php echo htmlspecialchars($content['title']); ?></h3>
      <p><?php echo htmlspecialchars($content['text']); ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- PROCESS STEPS -->
<section class="section bg-white">
  <div class="section-title reveal-fade-up">
    <div class="eyebrow"><i class="fa-solid fa-chart-line"></i> So arbeiten wir</div>
    <h2><?php echo $serviceData['process_steps_title'] ?? 'Ihr Weg zu Ihrem Traumprojekt'; ?></h2>
  </div>
  <div class="process-steps">
    <?php foreach ($serviceData['process_steps'] as $index => $step): ?>
    <div class="process-step reveal-scale delay-<?php echo min($index + 1, 6); ?>">
      <div class="step-number"><?php echo $index + 1; ?></div>
      <h3><?php echo $step['title']; ?></h3>
      <p><?php echo $step['description']; ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- PRICING SECTION -->
<?php if (!empty($serviceData['pricing'])): ?>
<section class="section bg-light">
  <div class="section-title reveal-fade-up">
    <div class="eyebrow"><i class="fa-solid fa-euro-sign"></i> Transparente Preise</div>
    <h2><?php echo $serviceData['pricing_title'] ?? 'Preisübersicht'; ?></h2>
    <?php if (!empty($serviceData['pricing_description'])): ?>
      <p><?php echo $serviceData['pricing_description']; ?></p>
    <?php endif; ?>
  </div>
  <div class="pricing-table-wrapper reveal-fade-up">
    <table class="pricing-table">
      <thead>
        <tr>
          <th>Leistung</th>
          <th>Preis ca.</th>
          <th>Details</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($serviceData['pricing'] as $row): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['service']); ?></td>
          <td><?php echo htmlspecialchars($row['price']); ?></td>
          <td><?php echo htmlspecialchars($row['details']); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>



<!-- SERVICE AREAS -->
<?php if (!empty($serviceData['service_areas'])): ?>
<section class="section bg-light">
  <div class="section-title reveal-fade-up">
    <div class="eyebrow"><i class="fa-solid fa-location-dot"></i> Servicegebiet</div>
    <h2><?php echo $serviceData['service_areas_title'] ?? 'Unsere Servicegebiete'; ?></h2>
  </div>
  <div class="service-areas-grid reveal-fade-up">
    <?php foreach ($serviceData['service_areas'] as $area): ?>
      <span class="service-area-pill"><?php echo htmlspecialchars($area); ?></span>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- FAQ SECTION -->
<?php if (!empty($serviceData['faqs'])): ?>
<section class="section bg-light">
  <div class="section-title reveal-fade-up">
    <div class="eyebrow"><i class="fa-solid fa-question-circle"></i> Häufige Fragen</div>
    <h2><?php echo $serviceData['faqs_title'] ?? 'Das fragen unsere Kunden'; ?></h2>
  </div>
  <div class="faq-grid">
    <?php foreach ($serviceData['faqs'] as $faq): ?>
    <div class="faq-item reveal-scale">
      <div class="faq-question" onclick="toggleFaq(this)">
        <?php echo htmlspecialchars($faq['question']); ?>
        <i class="fa-solid fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- CTA SECTION -->
<section class="cta-section">
  <div class="container">
    <h2><?php echo htmlspecialchars($serviceData['cta_title']); ?></h2>
    <p><?php echo htmlspecialchars($serviceData['cta_text']); ?></p>
    <a href="/kontakt.php" class="btn-primary">
      <?php echo htmlspecialchars($serviceData['cta_button']); ?>
      <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</section>

<!-- FIXED CALCULATOR -->
<div class="fixed-calculator">
  <a href="<?php echo $serviceData['calculator_link'] ?? '/sanierung.php'; ?>" class="calc-fixed-btn">
    <i class="fa-solid fa-calculator"></i>
    <span><?php echo $serviceData['calculator_text'] ?? 'Sanierungskostenrechner'; ?></span>
    <i class="fa-solid fa-arrow-right"></i>
  </a>
</div>

<script>
function toggleFaq(element) {
  element.classList.toggle('active');
  element.nextElementSibling.classList.toggle('active');
}

// Funksioni për read more - i pavarur për çdo kartë
document.addEventListener('DOMContentLoaded', function() {
  const readMoreBtns = document.querySelectorAll('.read-more-btn');

  readMoreBtns.forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();

      const id = this.getAttribute('data-id');
      const description = document.getElementById('desc-' + id);

      if (!description) return;

      description.classList.toggle('collapsed');
      description.classList.toggle('expanded');

      const isExpanded = description.classList.contains('expanded');

      this.innerHTML = isExpanded
        ? '<i class="fa-solid fa-chevron-up"></i> Weniger anzeigen'
        : '<i class="fa-solid fa-chevron-down"></i> Mehr lesen';
    });
  });
});

// Scroll Reveal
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
        if (rect.top <= window.innerHeight - 100 && !element.classList.contains('revealed')) {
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>