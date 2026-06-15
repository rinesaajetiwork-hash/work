<?php
// referenzen.php
require_once 'includes/header.php';

?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Referenzen | Echte Projekte - Baubora</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #fafbfc;
            overflow-x: hidden;
        }

        /* ================= HERO SECTION ================= */
        .hero-referenzen {
            background: linear-gradient(135deg, #0a0f2a 0%, #12227E 100%);
            padding: 100px 7% 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-referenzen::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.08), transparent 70%);
            top: -200px;
            right: -100px;
        }

        .hero-referenzen::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212,175,55,0.1), transparent 70%);
            bottom: -150px;
            left: -50px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(10px);
            padding: 8px 24px;
            border-radius: 100px;
            color: rgba(255,255,255,0.9);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.15);
        }

        .hero-referenzen h1 {
            font-size: 72px;
            font-weight: 900;
            color: white;
            line-height: 1.1;
            margin-bottom: 25px;
            letter-spacing: -2px;
        }

        .hero-referenzen h1 span {
            color: #FFD700;
        }

        .hero-referenzen p {
            color: rgba(255,255,255,0.85);
            font-size: 20px;
            line-height: 1.6;
            max-width: 700px;
            margin: 0 auto;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 60px;
            margin-top: 60px;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 48px;
            font-weight: 900;
            color: #FFD700;
            display: block;
        }

        .stat-label {
            color: rgba(255,255,255,0.7);
            font-size: 14px;
            margin-top: 8px;
        }

        /* ================= IMAGE COMPARE SLIDER (BEFORE/AFTER) ================= */
        .compare-section {
            padding: 80px 7%;
            background: linear-gradient(135deg, #f0f4fc 0%, #ffffff 100%);
        }

        .section-title {
            font-size: 48px;
            font-weight: 900;
            color: #0a0f2a;
            margin-bottom: 20px;
            letter-spacing: -1px;
            text-align: center;
        }

        .section-subtitle {
            color: #64748b;
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto 60px;
            text-align: center;
        }

        .compare-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        @media (max-width: 1024px) {
            .compare-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
        }

        @media (max-width: 768px) {
            .compare-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }

        .compare-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            transition: all 0.4s;
        }

        .compare-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 50px rgba(0,0,0,0.15);
        }

        .compare-title {
            background: #12227E;
            color: white;
            padding: 18px;
            font-weight: 700;
            font-size: 20px;
            text-align: center;
        }

        /* Image Compare Styles - FOTOT PLOTËSISHT STATIKE, PA ZMADHIM */
      .image-compare {
    position: relative;
    width: 100%;
    height: 650px;
    overflow: hidden;
    cursor: ew-resize;
    user-select: none;
    background: #f0f0f0;
}

.compare-before,
.compare-after {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.compare-before {
    z-index: 1;
}

.compare-after {
    z-index: 2;
    clip-path: inset(0 50% 0 0);
}

.compare-before img,
.compare-after img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    pointer-events: none;
    transition: none !important;
    transform: none !important;
}
        /* Sigurimi shtesë që asnjë hover të mos ndikojë */
        .compare-card:hover .compare-before img,
        .compare-card:hover .compare-after img,
        .image-compare:hover .compare-before img,
        .image-compare:hover .compare-after img {
            transform: none !important;
            scale: 1 !important;
            transition: none !important;
        }

        .compare-handle {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 4px;
            background: white;
            cursor: ew-resize;
            z-index: 3;
            left: 50%;
            transform: translateX(-50%);
            box-shadow: 0 0 0 2px rgba(0,0,0,0.2);
        }

        .compare-handle::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            z-index: 4;
        }

        .compare-handle::after {
            content: '⇄';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #12227E;
            font-size: 18px;
            font-weight: bold;
            z-index: 5;
            pointer-events: none;
        }

        .compare-labels {
            position: absolute;
            bottom: 20px;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            width: 100%;
            padding: 0 20px;
            pointer-events: none;
        }

        .compare-label {
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(8px);
            padding: 6px 16px;
            border-radius: 30px;
            color: white;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .compare-label.before {
            background: rgba(220, 53, 69, 0.85);
        }

        .compare-label.after {
            background: rgba(40, 167, 69, 0.85);
        }

        /* ================= FILTER BUTTONS ================= */
        .filter-section {
            padding: 50px 7% 30px;
            background: white;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .filter-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: transparent;
            border: 2px solid #e2e8f0;
            padding: 12px 28px;
            border-radius: 60px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #475569;
        }

        .filter-btn:hover {
            border-color: #12227E;
            color: #12227E;
        }

        .filter-btn.active {
            background: #12227E;
            border-color: #12227E;
            color: white;
        }

        /* ================= GALLERY GRID ================= */
        .gallery-section {
            padding: 60px 7% 100px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 30px;
        }

        .gallery-item {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            cursor: pointer;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.6s forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .gallery-item.hide {
            display: none;
        }

        .image-wrapper {
            position: relative;
            overflow: hidden;
            aspect-ratio: 4/3;
        }

        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .gallery-item:hover .image-wrapper img {
            transform: scale(1.08);
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.85), transparent 50%);
            opacity: 0;
            transition: opacity 0.4s ease;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            padding: 25px;
        }

        .gallery-item:hover .overlay {
            opacity: 1;
        }

        .project-info-overlay {
            color: white;
        }

        .project-info-overlay h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .project-info-overlay p {
            font-size: 14px;
            opacity: 0.9;
        }

        .zoom-icon {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(8px);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            transition: transform 0.3s;
        }

        .gallery-item:hover .zoom-icon {
            transform: scale(1.1);
        }

        .project-category-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(8px);
            padding: 6px 16px;
            border-radius: 50px;
            color: white;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            z-index: 2;
        }

        /* ================= CTA SECTION ================= */
        .cta-section {
            background: #12227E;
            padding: 80px 7%;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section h2 {
            font-size: 48px;
            font-weight: 900;
            color: white;
            margin-bottom: 20px;
        }

        .cta-section p {
            color: rgba(255,255,255,0.85);
            max-width: 600px;
            margin: 0 auto 35px;
            font-size: 18px;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: white;
            color: #12227E;
            padding: 16px 40px;
            border-radius: 60px;
            text-decoration: none;
            font-weight: 800;
            transition: all 0.3s;
        }

        .cta-btn:hover {
            transform: translateY(-3px);
            gap: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 968px) {
            .hero-referenzen h1 {
                font-size: 52px;
            }
            .section-title {
                font-size: 38px;
            }
            .compare-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .hero-referenzen h1 {
                font-size: 42px;
            }
            .section-title {
                font-size: 32px;
            }
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            .hero-stats {
                gap: 30px;
            }
            .stat-number {
                font-size: 32px;
            }
          .compare-handle {
    width: 6px;
}

.compare-handle::before {
    width: 70px;
    height: 70px;
    border: 4px solid #fff;
}

.compare-handle::after {
    font-size: 28px;
}
        }
    </style>
</head>
<body>



<!-- ================= BEFORE/AFTER COMPARE SLIDERS ================= -->
<section class="compare-section">
    <h2 class="section-title">Vorher / Nachher</h2>
    <p class="section-subtitle">Sehen Sie den Unterschied – echte Renovierungen von Baubora</p>

    <div class="compare-grid">
        <!-- BATHROOM RENOVATION -->
        <div class="compare-card">
            <div class="compare-title">🚿 Badezimmer Renovierung</div>
            <div class="image-compare" id="compare1">
                <div class="compare-before">
                    <img src="/assets/referenzen/foto1.jpeg" alt="Vorher" onerror="this.src='https://placehold.co/800x1000/f0f0f0/999?text=VORHER'">
                </div>
                <div class="compare-after">
                    <img src="/assets/referenzen/foto0.jpeg" alt="Nachher" onerror="this.src='https://placehold.co/800x1000/12227E/white?text=NACHHER'">
                </div>
                <div class="compare-handle"></div>
                <div class="compare-labels">
                    <span class="compare-label before">📸 VORHER</span>
                    <span class="compare-label after">✨ NACHHER</span>
                </div>
            </div>
        </div>

        <!-- KITCHEN RENOVATION -->
        <div class="compare-card">
            <div class="compare-title">🍳 Küchen Renovierung</div>
            <div class="image-compare" id="compare2">
                <div class="compare-before">
                    <img src="/assets/referenzen/foto4.jpeg" alt="Vorher" onerror="this.src='https://placehold.co/800x1000/f0f0f0/999?text=VORHER'">
                </div>
                <div class="compare-after" >
                    <img src="/assets/referenzen/foto3.jpeg" alt="Nachher" onerror="this.src='https://placehold.co/800x1000/12227E/white?text=NACHHER'">
                </div>
                <div class="compare-handle"></div>
                <div class="compare-labels">
                    <span class="compare-label before">📸 VORHER</span>
                    <span class="compare-label after">✨ NACHHER</span>
                </div>
            </div>
        </div>

        <!-- LIVING ROOM RENOVATION -->
        <div class="compare-card">
            <div class="compare-title">🛋️ Wohnzimmer Renovierung</div>
            <div class="image-compare" id="compare3">
                <div class="compare-before">
                    <img src="/assets/referenzen/foto6.jpeg" alt="Vorher" onerror="this.src='https://placehold.co/800x1000/f0f0f0/999?text=VORHER'">
                </div>
                <div class="compare-after" >
                    <img src="/assets/referenzen/foto5.jpeg" alt="Nachher" onerror="this.src='https://placehold.co/800x1000/12227E/white?text=NACHHER'">
                </div>
                <div class="compare-handle"></div>
                <div class="compare-labels">
                    <span class="compare-label before">📸 VORHER</span>
                    <span class="compare-label after">✨ NACHHER</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= FILTER ================= -->
<section class="filter-section">
    <div class="filter-buttons">
        <button class="filter-btn active" data-filter="all">Alle Projekte</button>
        <button class="filter-btn" data-filter="bath">🚿 Badsanierung</button>
        <button class="filter-btn" data-filter="kitchen">🍳 Küchen</button>
        <button class="filter-btn" data-filter="living">🛋️ Wohnzimmer</button>
        <button class="filter-btn" data-filter="bedroom">🛏️ Schlafzimmer</button>
        <button class="filter-btn" data-filter="floor">🏠 Bodenbeläge</button>
    </div>
</section>

<!-- ================= GALLERY ================= -->
<section class="gallery-section">
    <div class="gallery-grid" id="galleryGrid">
        <!-- BATHROOM PROJECTS -->
        <div class="gallery-item" data-category="bath">
            <div class="image-wrapper">
                <img src="assets/referenzen/banjo1.jpg" alt="Luxus Badezimmer Renovierung">
                <div class="project-category-badge">🚿 Badsanierung</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Luxus Badezimmer</h3>
                        <p>Mikrozement & Glasdusche</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="gallery-item" data-category="bath">
            <div class="image-wrapper">
                <img src="assets/referenzen/banjo2.jpg" alt="Modernes Badezimmer">
                <div class="project-category-badge">🚿 Badsanierung</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Modernes Bad</h3>
                        <p>Freistehende Badewanne</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="gallery-item" data-category="bath">
            <div class="image-wrapper">
                <img src="assets/referenzen/banjo5.jpg" alt="Premium Bad">
                <div class="project-category-badge">🚿 Badsanierung</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Premium Badezimmer</h3>
                        <p>Luxus Ambiente</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- KITCHEN PROJECTS -->
        <div class="gallery-item" data-category="kitchen">
            <div class="image-wrapper">
                <img src="assets/referenzen/kuzhin1.jpg" alt="Luxus Küche">
                <div class="project-category-badge">🍳 Küchen</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Luxus Küche</h3>
                        <p>Moderne Kücheninsel</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- LIVING ROOM PROJECTS -->
        <div class="gallery-item" data-category="living">
            <div class="image-wrapper">
                <img src="assets/referenzen/sallon1.jpg" alt="Wohnzimmer Design">
                <div class="project-category-badge">🛋️ Wohnzimmer</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Elegantes Wohnzimmer</h3>
                        <p>Moderner Minimalismus</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="gallery-item" data-category="living">
            <div class="image-wrapper">
                <img src="assets/referenzen/sallon2.jpg" alt="Luxus Wohnzimmer">
                <div class="project-category-badge">🛋️ Wohnzimmer</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Luxus Wohnzimmer</h3>
                        <p>Premium Design</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- BEDROOM PROJECTS -->
        <div class="gallery-item" data-category="bedroom">
            <div class="image-wrapper">
                <img src="assets/referenzen/dhom1.jpg" alt="Modernes Schlafzimmer">
                <div class="project-category-badge">🛏️ Schlafzimmer</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Modernes Schlafzimmer</h3>
                        <p>Wohnliche Atmosphäre</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="gallery-item" data-category="bedroom">
            <div class="image-wrapper">
                <img src="assets/referenzen/dhom2.jpg" alt="Premium Schlafzimmer">
                <div class="project-category-badge">🛏️ Schlafzimmer</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Premium Schlafzimmer</h3>
                        <p>Luxuriöses Ambiente</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="gallery-item" data-category="bedroom">
            <div class="image-wrapper">
                <img src="assets/referenzen/dhom3.jpg" alt="Luxus Raum">
                <div class="project-category-badge">🛏️ Schlafzimmer</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Luxus Schlafzimmer</h3>
                        <p>Zeitloses Design</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- FLOOR PROJECTS -->
        <div class="gallery-item" data-category="floor">
            <div class="image-wrapper">
                <img src="assets/referenzen/toka1.jpg" alt="Premium Boden">
                <div class="project-category-badge">🏠 Bodenbeläge</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Premium Boden</h3>
                        <p>Mikrozement Betonoptik</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="gallery-item" data-category="floor">
            <div class="image-wrapper">
                <img src="assets/referenzen/toka2.jpg" alt="Luxus Boden">
                <div class="project-category-badge">🏠 Bodenbeläge</div>
                <div class="overlay">
                    <div class="project-info-overlay">
                        <h3>Luxus Boden Design</h3>
                        <p>Nahtlose Eleganz</p>
                    </div>
                    <div class="zoom-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA SECTION ================= -->
<section class="cta-section">
    <h2>Bereit für Ihr Projekt?</h2>
    <p>Kontaktieren Sie uns für eine kostenlose Beratung – wir realisieren Ihre Traumräume!</p>
    <a href="kontakt.php" class="cta-btn">
        Jetzt anfragen <i class="fas fa-arrow-right"></i>
    </a>
</section>

<script>
    // ================= IMAGE COMPARE SLIDER - VETËM VIJA LËVIZ, FOTOT STATIKE =================
    function initImageCompare(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        const afterImage = container.querySelector('.compare-after');
        const handle = container.querySelector('.compare-handle');
        
        if (!afterImage || !handle) return;
        
        let isDragging = false;
        
        function updatePosition(clientX) {
            const rect = container.getBoundingClientRect();
            let x = clientX - rect.left;
            x = Math.max(0, Math.min(x, rect.width));
            const percent = (x / rect.width) * 100;
             afterImage.style.clipPath = `inset(0 ${100 - percent}% 0 0)`;
            handle.style.left = percent + '%';
        }
        
        function onMouseMove(e) {
            if (!isDragging) return;
            updatePosition(e.clientX);
        }
        
        function onTouchMove(e) {
            if (!isDragging) return;
            const touch = e.touches[0];
            updatePosition(touch.clientX);
        }
        
        function onMouseUp() {
            isDragging = false;
            document.removeEventListener('mousemove', onMouseMove);
            document.removeEventListener('mouseup', onMouseUp);
            document.removeEventListener('touchmove', onTouchMove);
            document.removeEventListener('touchend', onMouseUp);
        }
        
        handle.addEventListener('mousedown', (e) => {
            isDragging = true;
            document.addEventListener('mousemove', onMouseMove);
            document.addEventListener('mouseup', onMouseUp);
            e.preventDefault();
        });
        
        handle.addEventListener('touchstart', (e) => {
            isDragging = true;
            document.addEventListener('touchmove', onTouchMove);
            document.addEventListener('touchend', onMouseUp);
            e.preventDefault();
        });
        
        // Klikim në container për të lëvizur shiritin
        container.addEventListener('click', (e) => {
            if (e.target === handle || handle.contains(e.target)) return;
            updatePosition(e.clientX);
        });
        
        container.addEventListener('touchstart', (e) => {
            if (e.target === handle || handle.contains(e.target)) return;
            const touch = e.touches[0];
            updatePosition(touch.clientX);
        });
    }
    
    // Inicializo të tri slider-at
    initImageCompare('compare1');
    initImageCompare('compare2');
    initImageCompare('compare3');

    // ================= FILTER FUNCTIONALITY =================
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            const filterValue = button.getAttribute('data-filter');

            galleryItems.forEach(item => {
                if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                    item.classList.remove('hide');
                } else {
                    item.classList.add('hide');
                }
            });
        });
    });

    // ================= ZOOM ON CLICK PËR GALERINË =================
    document.querySelectorAll('.gallery-item').forEach(item => {
        item.addEventListener('click', (e) => {
            e.stopPropagation();
            const img = item.querySelector('img');
            const imgSrc = img.src;
            
            const modal = document.createElement('div');
            modal.style.position = 'fixed';
            modal.style.top = '0';
            modal.style.left = '0';
            modal.style.width = '100%';
            modal.style.height = '100%';
            modal.style.backgroundColor = 'rgba(0,0,0,0.95)';
            modal.style.zIndex = '100000';
            modal.style.display = 'flex';
            modal.style.alignItems = 'center';
            modal.style.justifyContent = 'center';
            modal.style.cursor = 'pointer';
            
            const closeBtn = document.createElement('div');
            closeBtn.innerHTML = '✕';
            closeBtn.style.position = 'absolute';
            closeBtn.style.top = '30px';
            closeBtn.style.right = '40px';
            closeBtn.style.color = 'white';
            closeBtn.style.fontSize = '40px';
            closeBtn.style.fontWeight = '300';
            closeBtn.style.cursor = 'pointer';
            closeBtn.style.zIndex = '100001';
            closeBtn.style.width = '50px';
            closeBtn.style.height = '50px';
            closeBtn.style.display = 'flex';
            closeBtn.style.alignItems = 'center';
            closeBtn.style.justifyContent = 'center';
            closeBtn.style.borderRadius = '50%';
            closeBtn.style.backgroundColor = 'rgba(255,255,255,0.1)';
            
            const zoomedImg = document.createElement('img');
            zoomedImg.src = imgSrc;
            zoomedImg.style.maxWidth = '90%';
            zoomedImg.style.maxHeight = '90%';
            zoomedImg.style.objectFit = 'contain';
            zoomedImg.style.borderRadius = '8px';
            zoomedImg.style.boxShadow = '0 20px 40px rgba(0,0,0,0.3)';
            
            modal.appendChild(closeBtn);
            modal.appendChild(zoomedImg);
            document.body.appendChild(modal);
            document.body.style.overflow = 'hidden';
            
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.remove();
                    document.body.style.overflow = '';
                }
            });
            
            closeBtn.addEventListener('click', () => {
                modal.remove();
                document.body.style.overflow = '';
            });
            
            document.addEventListener('keydown', function escapeHandler(e) {
                if (e.key === 'Escape') {
                    if (document.body.contains(modal)) {
                        modal.remove();
                        document.body.style.overflow = '';
                        document.removeEventListener('keydown', escapeHandler);
                    }
                }
            });
        });
    });
    
    // Animation on scroll për elementet
    const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    document.querySelectorAll('.gallery-item, .compare-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
</script>

</body>
</html>

<?php require_once 'includes/footer.php'; ?>