<?php
// service2_template.php - Template i ri modern për Sanierung/Renovierung/Modernisierung
// FULL WIDTH VERSION - 100% width me elemente të centruara
// NGJYRAT: #1d2a8c (blu e thellë) + E bardhë + Jeshile (#10b981)

if (!isset($serviceData)) {
    header('Location: /index.php');
    exit;
}

$pageTitle = $serviceData['title'] . " | Baubora";
$pageDescription = $serviceData['description'];
$pageKeywords = $serviceData['keywords'];

// Përcakto llojin e faqes për titullin dinamik
$serviceType = $serviceData['service_type'] ?? 'sanierung';
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords); ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="BAUBORA">
    
    <link rel="canonical" href="https://baubora.de/<?php echo $serviceData['slug']; ?>.php">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        /* ============================================
           MODERN FULL WIDTH TEMPLATE
           NGJYRA KRYESORE: #1d2a8c
           ============================================ */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #ffffff; color: #1e293b; overflow-x: hidden; }
        
        /* Animations */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInScale { from { opacity: 0; transform: scale(0.92); } to { opacity: 1; transform: scale(1); } }
        @keyframes slideInLeft { from { opacity: 0; transform: translateX(-50px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes slideInRight { from { opacity: 0; transform: translateX(50px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-8px); } 100% { transform: translateY(0px); } }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(29,42,140,0.4); } 70% { box-shadow: 0 0 0 15px rgba(29,42,140,0); } 100% { box-shadow: 0 0 0 0 rgba(29,42,140,0); } }
        
        .reveal-fade-up, .reveal-scale, .reveal-left, .reveal-right { opacity: 0; visibility: hidden; }
        .reveal-fade-up.revealed { animation: fadeInUp 0.8s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; visibility: visible; }
        .reveal-scale.revealed { animation: fadeInScale 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; visibility: visible; }
        .reveal-left.revealed { animation: slideInLeft 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; visibility: visible; }
        .reveal-right.revealed { animation: slideInRight 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; visibility: visible; }
        .delay-1 { animation-delay: 0.1s !important; }
        .delay-2 { animation-delay: 0.2s !important; }
        .delay-3 { animation-delay: 0.3s !important; }
        .delay-4 { animation-delay: 0.4s !important; }
        
        /* Container */
        .container { max-width: 100%; margin: 0 auto; width: 100%; padding: 0 24px; }
        
        /* Hero Section - Me #1d2a8c */
        .hero-modern {
            position: relative;
            display: flex;
            align-items: center;
            padding: 120px 5% 100px;
            background: linear-gradient(135deg, #1d2a8c 0%, #2d3eb3 50%, #1d2a8c 100%);
            overflow: hidden;
        }
        .hero-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><circle cx="100" cy="100" r="80" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="2"/><circle cx="100" cy="100" r="60" fill="none" stroke="rgba(255,255,255,0.03)" stroke-width="1"/></svg>');
            background-size: 300px;
            pointer-events: none;
        }
        .hero-modern .hero-inner { max-width: 1280px; margin: 0 auto; position: relative; z-index: 2; text-align: center; }
        .hero-badge { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.15); padding: 6px 16px; border-radius: 100px; font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 24px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.25); }
        .hero-modern h1 { font-size: clamp(38px, 5.5vw, 68px); font-weight: 800; line-height: 1.1; margin-bottom: 24px; color: #fff; letter-spacing: -2px; }
        .hero-modern h1 span { color: #e0e7ff; position: relative; display: inline-block; }
        .hero-modern h1 span::after { content: ''; position: absolute; bottom: -8px; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #fff, transparent); border-radius: 2px; }
        .hero-description { font-size: 18px; line-height: 1.6; color: rgba(255,255,255,0.9); max-width: 650px; margin: 0 auto 32px; }
        .hero-stats { display: flex; justify-content: center; gap: 24px; flex-wrap: wrap; margin-bottom: 40px; }
        .hero-stat { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); padding: 12px 24px; border-radius: 60px; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; gap: 12px; transition: all 0.3s; cursor: pointer; }
        .hero-stat:hover { background: rgba(255,255,255,0.2); transform: translateY(-3px); border-color: #fff; }
        .hero-stat i { font-size: 28px; color: #fff; }
        .hero-stat strong { font-size: 20px; font-weight: 800; color: #fff; display: block; }
        .hero-stat span { font-size: 12px; color: rgba(255,255,255,0.85); }
        .hero-actions { display: flex; justify-content: center; gap: 16px; flex-wrap: wrap; }
        .btn-primary { background: #fff; color: #1d2a8c; padding: 14px 32px; border-radius: 50px; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 10px; transition: all 0.3s; box-shadow: 0 10px 30px rgba(0,0,0,0.15); border: none; cursor: pointer; }
        .btn-primary:hover { background: #f8fafc; transform: translateY(-3px); box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
        .btn-secondary { background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); color: #fff; padding: 14px 32px; border-radius: 50px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; border: 1px solid rgba(255,255,255,0.3); transition: all 0.3s; cursor: pointer; }
        .btn-secondary:hover { background: rgba(255,255,255,0.25); transform: translateY(-3px); }
        
        /* Section Header */
        .section-header { text-align: center; max-width: 800px; margin: 0 auto 50px; }
        .section-badge { display: inline-block; background: #e8eaf5; color: #1d2a8c; padding: 5px 14px; border-radius: 50px; font-size: 12px; font-weight: 700; margin-bottom: 16px; letter-spacing: 1px; }
        .section-header h2 { font-size: clamp(28px, 4vw, 42px); font-weight: 800; color: #1e293b; margin-bottom: 16px; }
        .section-header h2 span { color: #1d2a8c; }
        .section-header p { color: #64748b; font-size: 17px; line-height: 1.6; }
        
        /* 3 Links Section - Horizontal Cards */
        .three-links-modern { padding: 80px 5%; background: #fff; width: 100%; }
        .three-cards-horizontal { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; max-width: 100%; margin: 0 auto; }
        .horizontal-card { background: #fff; border-radius: 24px; padding: 32px; text-align: center; transition: all 0.4s; border: 1px solid #e2e8f0; position: relative; overflow: hidden; text-decoration: none; display: block; cursor: pointer; }
        .horizontal-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: #1d2a8c; transform: scaleX(0); transition: transform 0.4s; transform-origin: left; }
        .horizontal-card:hover::before { transform: scaleX(1); }
        .horizontal-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); border-color: #1d2a8c; }
        .horizontal-card.active { border: 2px solid #1d2a8c; background: linear-gradient(135deg, #fff, #e8eaf5); }
        .card-icon { width: 70px; height: 70px; background: linear-gradient(135deg, #e8eaf5, #d8dcef); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; transition: all 0.3s; }
        .horizontal-card:hover .card-icon { background: #1d2a8c; transform: scale(1.05); }
        .horizontal-card:hover .card-icon i { color: #fff; }
        .card-icon i { font-size: 32px; color: #1d2a8c; transition: all 0.3s; }
        .horizontal-card h3 { font-size: 22px; font-weight: 800; color: #1e293b; margin-bottom: 10px; }
        .horizontal-card.active h3 { color: #1d2a8c; }
        .horizontal-card p { color: #64748b; font-size: 14px; line-height: 1.6; }
        .active-badge { position: absolute; top: 12px; right: 12px; background: #10b981; color: #fff; font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 20px; }
        
        /* Benefits - Minimal Cards */
        .benefits-modern { padding: 80px 5%; background: #f8fafc; width: 100%; }
        .benefits-grid-minimal { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; max-width: 100%; margin: 0 auto; }
        .benefit-minimal { background: #fff; border-radius: 20px; padding: 32px; transition: all 0.3s; border: 1px solid #e2e8f0; text-align: center; cursor: pointer; }
        .benefit-minimal:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.05); border-color: #1d2a8c; }
        .benefit-minimal i { font-size: 42px; color: #1d2a8c; margin-bottom: 20px; display: block; }
        .benefit-minimal h3 { font-size: 18px; font-weight: 800; color: #1e293b; margin-bottom: 8px; }
        .benefit-minimal p { color: #64748b; font-size: 14px; line-height: 1.6; }
        
        /* Intro Highlight */
        .intro-highlight { padding: 80px 5%; background: #fff; width: 100%; }
        .intro-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center; max-width: 100%; margin: 0 auto; }
        .intro-stat-card { background: #f8fafc; border-radius: 20px; padding: 25px 20px; text-align: center; border: 1px solid #e2e8f0; transition: all 0.3s; cursor: pointer; }
        .intro-stat-card:hover { transform: translateY(-8px); box-shadow: 0 20px 30px rgba(0,0,0,0.05); border-color: #1d2a8c; }
        .intro-stat-card i { font-size: 38px; color: #1d2a8c; margin-bottom: 12px; display: block; }
        .intro-stat-card .stat-value { font-size: 28px; font-weight: 800; color: #1e293b; }
        .intro-stat-card .stat-label { color: #64748b; font-size: 13px; margin-top: 5px; }
        .intro-toggle-btn { display: inline-flex; align-items: center; gap: 8px; background: #1d2a8c; color: #fff; padding: 12px 28px; border-radius: 50px; font-weight: 700; font-size: 14px; border: none; cursor: pointer; transition: all 0.3s; }
        .intro-toggle-btn:hover { background: #2d3eb3; transform: translateY(-2px); }
        
        /* Premium Services - Me #1d2a8c */
        .premium-services { padding: 80px 5%; background: linear-gradient(135deg, #1d2a8c, #2d3eb3); width: 100%; }
        .premium-services .section-header .section-badge { background: rgba(255,255,255,0.2); color: #fff; }
        .premium-services .section-header h2 { color: #fff; }
        .premium-services .section-header p { color: rgba(255,255,255,0.85); }
        .premium-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; max-width: 100%; margin: 0 auto; }
        .premium-card { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 24px; padding: 32px; border: 1px solid rgba(255,255,255,0.15); transition: all 0.4s; cursor: pointer; }
        .premium-card:hover { transform: translateY(-10px); background: rgba(255,255,255,0.15); border-color: #fff; }
        .premium-icon { width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 18px; display: flex; align-items: center; justify-content: center; }
        .premium-icon i { font-size: 28px; color: #fff; }
        .premium-price { background: rgba(16,185,129,0.2); padding: 5px 15px; border-radius: 30px; }
        .premium-price span { color: #10b981; font-weight: 700; }
        .premium-card h3 { font-size: 22px; font-weight: 800; color: #fff; margin-bottom: 12px; }
        .premium-desc { color: rgba(255,255,255,0.85); font-size: 14px; line-height: 1.6; max-height: 80px; overflow: hidden; transition: max-height 0.4s; }
        .premium-more-btn { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: #fff; padding: 8px 20px; border-radius: 30px; margin-top: 20px; cursor: pointer; font-size: 13px; font-weight: 600; transition: all 0.3s; width: 100%; }
        .premium-more-btn:hover { background: #fff; color: #1d2a8c; border-color: #fff; }
        
        /* Detailed Services Floating Icons */
        .floating-icons { padding: 80px 5%; background: #f8fafc; width: 100%; }
        .floating-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; max-width: 100%; margin: 0 auto; }
        .floating-item { background: #fff; border-radius: 16px; padding: 20px; text-align: center; transition: all 0.3s; cursor: pointer; border: 1px solid #e2e8f0; }
        .floating-item:hover { transform: translateY(-8px) scale(1.02); background: #e8eaf5; border-color: #1d2a8c; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .floating-item i { font-size: 36px; color: #1d2a8c; margin-bottom: 12px; display: block; }
        .floating-item span { font-weight: 600; color: #1e293b; font-size: 14px; }
        
        /* Gallery */
        .gallery-modern { padding: 80px 5%; background: #fff; width: 100%; }
        .gallery-grid-modern { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; max-width: 100%; margin: 0 auto; }
        .gallery-item-modern { position: relative; border-radius: 20px; overflow: hidden; cursor: pointer; aspect-ratio: 4/3; }
        .gallery-item-modern img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        .gallery-item-modern:hover img { transform: scale(1.08); }
        .gallery-overlay-modern { position: absolute; inset: 0; background: rgba(29,42,140,0.85); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; }
        .gallery-item-modern:hover .gallery-overlay-modern { opacity: 1; }
        .gallery-overlay-modern i { font-size: 42px; color: #fff; }
        
        /* Lightbox */
        .gallery-lightbox { position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 10000; justify-content: center; align-items: center; cursor: pointer; display: none; }
        .gallery-lightbox img { max-width: 90%; max-height: 90%; border-radius: 12px; box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
        .lightbox-close { position: absolute; top: 20px; right: 30px; font-size: 48px; color: #fff; cursor: pointer; transition: transform 0.3s; }
        .lightbox-close:hover { transform: scale(1.1); }
        
        /* Timeline Process - Me #1d2a8c */
        .timeline-section { padding: 80px 5%; background: linear-gradient(135deg, #1d2a8c, #2d3eb3); width: 100%; }
        .timeline-section .section-header .section-badge { background: rgba(255,255,255,0.2); color: #fff; }
        .timeline-section .section-header h2 { color: #fff; }
        .timeline-section .section-header p { color: rgba(255,255,255,0.85); }
        .timeline { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; max-width: 100%; margin: 0 auto; position: relative; }
        .timeline-step { text-align: center; position: relative; background: rgba(255,255,255,0.08); backdrop-filter: blur(10px); padding: 32px 24px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.15); transition: all 0.3s; cursor: pointer; }
        .timeline-step:hover { transform: translateY(-5px); background: rgba(255,255,255,0.15); border-color: #fff; }
        .step-number { width: 50px; height: 50px; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800; margin: 0 auto 20px; color: #fff; position: relative; z-index: 2; }
        .timeline-step h3 { font-size: 18px; font-weight: 700; color: #fff; margin-bottom: 10px; }
        .timeline-step p { font-size: 13px; color: rgba(255,255,255,0.8); line-height: 1.6; }
        
        /* Testimonials */
        .testimonials { padding: 80px 5%; background: #f8fafc; width: 100%; }
        .testimonials-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; max-width: 100%; margin: 0 auto; }
        .testimonial-card { background: #fff; border-radius: 24px; padding: 32px; border: 1px solid #e2e8f0; transition: all 0.3s; cursor: pointer; }
        .testimonial-card:hover { transform: translateY(-8px); box-shadow: 0 20px 35px rgba(0,0,0,0.08); border-color: #1d2a8c; }
        .testimonial-card .quote-icon { font-size: 36px; color: #1d2a8c; opacity: 0.2; margin-bottom: 20px; display: block; }
        .testimonial-card p { color: #475569; line-height: 1.7; margin-bottom: 20px; }
        .testimonial-avatar { width: 50px; height: 50px; background: #e8eaf5; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .testimonial-avatar i { font-size: 24px; color: #1d2a8c; }
        .testimonial-name { font-weight: 700; color: #1e293b; }
        .testimonial-stars { color: #10b981; font-size: 12px; margin-top: 4px; letter-spacing: 2px; }
        
        /* Video CTA - Me #1d2a8c */
        .video-cta { padding: 100px 5%; background: linear-gradient(135deg, #1d2a8c, #2d3eb3); position: relative; overflow: hidden; width: 100%; }
        .video-cta::before { content: ''; position: absolute; top: -50%; right: -20%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(255,255,255,0.08), transparent); border-radius: 50%; }
        .video-cta .section-badge { background: rgba(255,255,255,0.2); color: #fff; }
        .video-cta h2 { font-size: clamp(28px, 4vw, 42px); font-weight: 800; color: #fff; margin: 20px 0; }
        .video-cta p { color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 30px; }
        .video-cta .btn-primary { background: #fff; color: #1d2a8c; }
        .video-cta .btn-primary:hover { background: #f8fafc; color: #2d3eb3; }
        
        /* FAQ */
        .faq-modern { padding: 80px 5%; background: #fff; width: 100%; }
        .faq-accordion { max-width: 100%; margin: 0 auto; }
        .faq-item-modern { background: #fff; border-radius: 20px; margin-bottom: 16px; border: 1px solid #e2e8f0; overflow: hidden; cursor: pointer; }
        .faq-question-modern { padding: 22px 28px; font-size: 18px; font-weight: 800; color: #1e293b; cursor: pointer; display: flex; justify-content: space-between; align-items: center; transition: background 0.3s; }
        .faq-question-modern:hover { background: #f8fafc; }
        .faq-question-modern i { color: #1d2a8c; transition: transform 0.3s; }
        .faq-question-modern.active i { transform: rotate(180deg); }
        .faq-answer-modern { padding: 0 28px; max-height: 0; overflow: hidden; transition: all 0.3s ease; color: #64748b; line-height: 1.7; }
        .faq-answer-modern.active { padding: 0 28px 22px; max-height: 500px; }
        
        /* CTA Modern - Me #1d2a8c */
        .cta-modern { padding: 80px 5%; background: #1d2a8c; text-align: center; width: 100%; }
        .cta-modern h2 { font-size: clamp(32px, 4vw, 46px); font-weight: 800; color: #fff; margin-bottom: 16px; }
        .cta-modern p { color: rgba(255,255,255,0.9); margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto; }
        .cta-modern .btn-primary { background: #fff; color: #1d2a8c; }
        .cta-modern .btn-primary:hover { background: #f8fafc; transform: translateY(-3px); }
        
        /* Floating Calculator */
        .floating-calculator { position: fixed; right: 25px; bottom: 25px; z-index: 1000; }
        .calc-btn { display: flex; align-items: center; gap: 10px; background: #10b981; color: #fff; padding: 14px 24px; border-radius: 50px; text-decoration: none; font-weight: 700; box-shadow: 0 10px 25px rgba(0,0,0,0.15); transition: all 0.3s; animation: pulse 2s infinite; border: none; cursor: pointer; }
        .calc-btn:hover { transform: translateY(-5px); animation: none; background: #059669; color: #fff; }
        
        /* Responsive */
        @media (max-width: 1100px) {
            .three-cards-horizontal, .benefits-grid-minimal, .timeline { grid-template-columns: repeat(2, 1fr); }
            .gallery-grid-modern { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 992px) {
            .intro-grid { grid-template-columns: 1fr; gap: 40px; text-align: center; }
            .intro-content { text-align: center; }
            .intro-toggle-btn { margin: 0 auto; }
            .section-badge { margin-left: auto; margin-right: auto; }
        }
        @media (max-width: 768px) {
            .hero-modern { padding: 80px 5% 60px; }
            .hero-modern h1 { font-size: 32px; }
            .hero-stats { gap: 16px; }
            .hero-stat { padding: 8px 16px; }
            .hero-stat i { font-size: 22px; }
            .hero-stat strong { font-size: 16px; }
            .hero-actions { flex-direction: column; align-items: center; }
            .btn-primary, .btn-secondary { width: 100%; max-width: 280px; justify-content: center; }
            .three-cards-horizontal, .benefits-grid-minimal, .timeline, .gallery-grid-modern, .premium-grid { grid-template-columns: 1fr; }
            .floating-grid { grid-template-columns: repeat(2, 1fr); }
            .floating-calculator { right: 16px; bottom: 16px; }
            .calc-btn { padding: 10px 18px; font-size: 12px; gap: 8px; }
            .container { padding: 0 16px; }
        }
        @media (max-width: 480px) {
            .floating-grid { grid-template-columns: 1fr; }
            .intro-stat-card .stat-value { font-size: 24px; }
            .intro-stat-card i { font-size: 32px; }
        }
    </style>
</head>
<body>

<!-- ==================== HERO SECTION ==================== -->
<section class="hero-modern">
    <div class="hero-inner">
        <div class="hero-badge reveal-left">
            <i class="<?php echo $serviceData['badge_icon']; ?>"></i>
            <?php echo $serviceData['badge_text']; ?>
        </div>
        <h1 class="reveal-left delay-1">
            <?php 
            $serviceTitle = $serviceData['short_name'] ?? 'Sanierung';
            echo $serviceTitle . ' <span>München</span>';
            ?>
        </h1>
        <p class="hero-description reveal-left delay-2"><?php echo $serviceData['hero_description']; ?></p>
        
        <?php if (!empty($serviceData['stats'])): ?>
        <div class="hero-stats reveal-left delay-2">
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
        <?php endif; ?>
        
        <div class="hero-actions reveal-left delay-3">
            <a href="../../kontakt.php" class="btn-primary">Kostenloses Angebot <i class="fa-solid fa-arrow-right"></i></a>
          
        </div>
    </div>
</section>

<!-- ==================== 3 LINKS SECTION ==================== -->
<?php if (!empty($serviceData['three_cards_section'])): ?>
<section class="three-links-modern">
    <div class="section-header reveal-fade-up">
        <div class="section-badge">Ihre Wahl</div>
        <h2><?php echo $serviceData['three_cards_section']['title']; ?></h2>
        <p><?php echo $serviceData['three_cards_section']['description']; ?></p>
    </div>
    <div class="three-cards-horizontal">
        <?php foreach ($serviceData['three_cards_section']['cards'] as $card): ?>
        <a href="<?php echo $card['url']; ?>" class="horizontal-card <?php echo isset($card['active']) && $card['active'] ? 'active' : ''; ?> reveal-scale">
            <div class="card-icon"><i class="<?php echo $card['icon']; ?>"></i></div>
            <h3><?php echo htmlspecialchars($card['title']); ?></h3>
            <p><?php echo htmlspecialchars($card['description']); ?></p>
            <?php if(isset($card['active']) && $card['active']): ?>
            <div class="active-badge">Aktuelle Seite</div>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ==================== BENEFITS SECTION ==================== -->
<section class="benefits-modern">
    <div class="section-header reveal-fade-up">
        <div class="section-badge">Ihre Vorteile</div>
        <h2><?php echo $serviceData['benefits_title']; ?></h2>
        <p><?php echo $serviceData['benefits_description']; ?></p>
    </div>
    <div class="benefits-grid-minimal">
        <?php $i = 1; foreach (array_slice($serviceData['benefits'], 0, 6) as $benefit): ?>
        <div class="benefit-minimal reveal-scale delay-<?php echo min($i, 3); ?>">
            <i class="<?php echo $benefit['icon']; ?>"></i>
            <h3><?php echo $benefit['title']; ?></h3>
            <p><?php echo $benefit['description']; ?></p>
        </div>
        <?php $i++; endforeach; ?>
    </div>
</section>

<!-- ==================== INTRO HIGHLIGHT ==================== -->
<?php if (!empty($serviceData['intro_text'])): ?>
<section class="intro-highlight">
    <div class="container">
        <div class="intro-grid">
            <div class="intro-content reveal-left">
                <div class="section-badge">Über BAUBORA</div>
                <h2 style="font-size: clamp(24px, 5vw, 38px); font-weight: 800; color: #1e293b; margin-bottom: 20px; line-height: 1.3;">
                    <?php echo $serviceData['intro_title']; ?>
                </h2>
                <div class="intro-text" id="introShort" style="color: #475569; line-height: 1.7; margin-bottom: 25px; font-size: 16px;">
                    <?php 
                    $shortIntro = strlen($serviceData['intro_text']) > 350 ? mb_substr($serviceData['intro_text'], 0, 350) . '...' : $serviceData['intro_text'];
                    echo nl2br(htmlspecialchars($shortIntro)); 
                    ?>
                </div>
                <div class="intro-full" id="introFull" style="display: none; color: #475569; line-height: 1.7; margin-bottom: 25px; font-size: 16px;">
                    <?php echo nl2br(htmlspecialchars($serviceData['intro_text'])); ?>
                </div>
                <button onclick="toggleIntro()" class="intro-toggle-btn" id="introToggleBtn">
                    <i class="fa-solid fa-chevron-down"></i> Mehr erfahren
                </button>
            </div>
            
            <div class="intro-stats-grid reveal-right" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <?php 
                $statItems = [
                    ['icon' => 'fa-solid fa-calendar-check', 'value' => '15+', 'label' => 'Jahre Erfahrung'],
                    ['icon' => 'fa-solid fa-smile', 'value' => '450+', 'label' => 'Zufriedene Kunden'],
                    ['icon' => 'fa-solid fa-trophy', 'value' => '100%', 'label' => 'Qualität'],
                    ['icon' => 'fa-solid fa-clock', 'value' => '24/7', 'label' => 'Support'],
                ];
                foreach($statItems as $stat): 
                ?>
                <div class="intro-stat-card">
                    <i class="<?php echo $stat['icon']; ?>"></i>
                    <div class="stat-value"><?php echo $stat['value']; ?></div>
                    <div class="stat-label"><?php echo $stat['label']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ==================== PREMIUM SERVICES ==================== -->
<?php if (!empty($serviceData['sub_services'])): ?>
<section class="premium-services">
    <div class="section-header reveal-fade-up">
        <div class="section-badge">Unsere Leistungen</div>
        <h2><?php echo $serviceData['sub_services_title']; ?></h2>
        <p>Maßgeschneiderte Lösungen für jedes Budget</p>
    </div>
    <div class="premium-grid">
        <?php foreach (array_slice($serviceData['sub_services'], 0, 4) as $index => $sub): ?>
        <div class="premium-card reveal-scale delay-<?php echo min($index+1, 3); ?>">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div class="premium-icon">
                    <i class="<?php echo $sub['icon']; ?>"></i>
                </div>
                <?php if (isset($sub['price'])): ?>
                <div class="premium-price">
                    <span><?php echo $sub['price']; ?></span>
                </div>
                <?php endif; ?>
            </div>
            <h3><?php echo $sub['title']; ?></h3>
            <div class="premium-desc" id="premiumDesc-<?php echo $index; ?>">
                <?php echo strip_tags($sub['description']); ?>
            </div>
           
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ==================== DETAILED SERVICES ==================== -->
<?php if (!empty($serviceData['detailed_services'])): ?>
<section class="floating-icons">
    <div class="section-header reveal-fade-up">
        <div class="section-badge">Von A bis Z</div>
        <h2>Alles aus einer Hand</h2>
        <p>Wir übernehmen alle Gewerke – damit Sie nur einen Ansprechpartner haben</p>
    </div>
    <div class="floating-grid">
        <?php foreach (array_slice($serviceData['detailed_services'], 0, 12) as $index => $service): ?>
        <div class="floating-item reveal-scale delay-<?php echo min(($index % 3) + 1, 3); ?>">
            <i class="<?php echo $service['icon']; ?>"></i>
            <span><?php echo $service['name']; ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>





<!-- ==================== TIMELINE PROCESS ==================== -->
<section class="timeline-section">
    <div class="section-header reveal-fade-up">
        <div class="section-badge">So arbeiten wir</div>
        <h2><?php echo $serviceData['process_steps_title'] ?? 'Ihr Weg zum Ziel'; ?></h2>
        <p>Transparent, zuverlässig und termingerecht – unser Versprechen</p>
    </div>
    <div class="timeline">
        <?php foreach (array_slice($serviceData['process_steps'], 0, 3) as $index => $step): ?>
        <div class="timeline-step reveal-scale delay-<?php echo $index+1; ?>">
            <div class="step-number"><?php echo $index + 1; ?></div>
            <h3><?php echo $step['title']; ?></h3>
            <p><?php echo $step['description']; ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ==================== TESTIMONIALS ==================== -->
<section class="testimonials">
    <div class="section-header reveal-fade-up">
        <div class="section-badge">Kundenstimmen</div>
        <h2>Was unsere Kunden sagen</h2>
        <p>Über 450 zufriedene Kunden vertrauen auf BAUBORA</p>
    </div>
    <div class="testimonials-grid">
        <div class="testimonial-card reveal-left delay-1">
            <i class="fa-solid fa-quote-left quote-icon"></i>
            <p>"Absolute Empfehlung! Die Sanierung wurde termingerecht und sauber durchgeführt. Die 3D-Planung war kostenlos und hat uns sehr geholfen."</p>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div class="testimonial-avatar"><i class="fa-solid fa-user"></i></div>
                <div>
                    <div class="testimonial-name">Markus S.</div>
                    <div class="testimonial-stars">★★★★★</div>
                </div>
            </div>
        </div>
        <div class="testimonial-card reveal-scale delay-2">
            <i class="fa-solid fa-quote-left quote-icon"></i>
            <p>"Sehr professionell von der Beratung bis zur Umsetzung. Festpreisgarantie hat gehalten – keine versteckten Kosten. Gerne wieder!"</p>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div class="testimonial-avatar"><i class="fa-solid fa-user"></i></div>
                <div>
                    <div class="testimonial-name">Sabine K.</div>
                    <div class="testimonial-stars">★★★★★</div>
                </div>
            </div>
        </div>
        <div class="testimonial-card reveal-right delay-3">
            <i class="fa-solid fa-quote-left quote-icon"></i>
            <p>"Das barrierefreie Bad ist perfekt geworden. Die Mitarbeiter waren sehr zuvorkommend und haben alles sauber hinterlassen."</p>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div class="testimonial-avatar"><i class="fa-solid fa-user"></i></div>
                <div>
                    <div class="testimonial-name">Thomas W.</div>
                    <div class="testimonial-stars">★★★★★</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== 3D PLANUNG CTA ==================== -->
<section class="video-cta">
    <div class="section-header reveal-fade-up">
        <div class="section-badge">Kostenlose 3D-Planung</div>
        <h2>Sehen Sie Ihr Traumprojekt<br>bevor es gebaut wird</h2>
        <p>Mit unserer fotorealistischen 3D-Visualisierung sehen Sie Ihr Projekt schon vor Baubeginn – in allen Details und aus jedem Winkel.</p>
        <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
            <a href="/kontakt.php" class="btn-primary">Jetzt 3D-Planung anfordern <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ==================== FAQ ==================== -->
<?php if (!empty($serviceData['faqs'])): ?>
<section class="faq-modern">
    <div class="section-header reveal-fade-up">
        <div class="section-badge">Häufige Fragen</div>
        <h2><?php echo $serviceData['faqs_title'] ?? 'Das fragen unsere Kunden'; ?></h2>
        <p>Antworten auf die wichtigsten Fragen</p>
    </div>
    <div class="faq-accordion">
        <?php foreach (array_slice($serviceData['faqs'], 0, 5) as $faq): ?>
        <div class="faq-item-modern reveal-fade-up">
            <div class="faq-question-modern" onclick="toggleFaq(this)">
                <?php echo htmlspecialchars($faq['question']); ?> <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="faq-answer-modern"><?php echo nl2br(htmlspecialchars($faq['answer'])); ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ==================== CTA SECTION ==================== -->
<section class="cta-modern">
    <div class="container">
        <h2><?php echo $serviceData['cta_title'] ?? 'Bereit für Ihr Projekt?'; ?></h2>
        <p><?php echo $serviceData['cta_text'] ?? 'Vereinbaren Sie noch heute Ihr kostenloses Beratungsgespräch.'; ?></p>
        <a href="/kontakt.php" class="btn-primary">Jetzt anfragen <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<!-- ==================== FLOATING CALCULATOR ==================== -->


<script>
// Toggle FAQ
function toggleFaq(element) {
    element.classList.toggle('active');
    element.nextElementSibling.classList.toggle('active');
}

// Toggle Intro Text
let introExpanded = false;
function toggleIntro() {
    const shortText = document.getElementById('introShort');
    const fullText = document.getElementById('introFull');
    const btn = document.getElementById('introToggleBtn');
    
    if (!introExpanded) {
        shortText.style.display = 'none';
        fullText.style.display = 'block';
        btn.innerHTML = '<i class="fa-solid fa-chevron-up"></i> Weniger anzeigen';
        introExpanded = true;
    } else {
        shortText.style.display = 'block';
        fullText.style.display = 'none';
        btn.innerHTML = '<i class="fa-solid fa-chevron-down"></i> Mehr erfahren';
        introExpanded = false;
    }
}

// Toggle Premium Description
let premiumStates = {};
function togglePremiumDesc(index) {
    const desc = document.getElementById('premiumDesc-' + index);
    const btn = document.querySelectorAll('.premium-more-btn')[index];
    
    if (!premiumStates[index]) {
        desc.style.maxHeight = '500px';
        btn.innerHTML = '<i class="fa-solid fa-chevron-up"></i> Weniger Details';
        premiumStates[index] = true;
    } else {
        desc.style.maxHeight = '80px';
        btn.innerHTML = '<i class="fa-solid fa-chevron-down"></i> Mehr Details';
        premiumStates[index] = false;
    }
}

// Lightbox functions
function openLightbox(imageUrl) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    lightbox.style.display = 'flex';
    lightboxImg.src = imageUrl;
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.style.display = 'none';
    document.body.style.overflow = '';
}

// Close lightbox with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Scroll Reveal
(function() {
    const elements = document.querySelectorAll('.reveal-fade-up, .reveal-scale, .reveal-left, .reveal-right');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '50px' });
    elements.forEach(el => observer.observe(el));
})();

// Hover effects for floating items
document.querySelectorAll('.floating-item').forEach(item => {
    item.addEventListener('mouseenter', () => {
        item.style.transform = 'translateY(-8px) scale(1.02)';
        item.style.background = '#e8eaf5';
        item.style.borderColor = '#1d2a8c';
    });
    item.addEventListener('mouseleave', () => {
        item.style.transform = 'translateY(0) scale(1)';
        item.style.background = '#fff';
        item.style.borderColor = '#e2e8f0';
    });
});
</script>

</body>
</html>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>