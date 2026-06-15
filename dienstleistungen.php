<?php
// uber-uns.php
require_once 'includes/header.php';

?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Über uns - Bau- und Sanierungsservices in München | Baubora</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            overflow-x: hidden;
            background: #fff;
        }

        /* Hero Section */
        .uber-hero {
            position: relative;
            width: 100%;
            height: 65vh;
            min-height: 500px;
            overflow: hidden;
        }

        .uber-hero-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .uber-hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 10;
        }

        /* Blue Card Section */
        .blue-card-section {
            padding: 0 5%;
            margin-top: 40px;
            position: relative;
            z-index: 30;
            text-align: center;
        }

        .blue-card-container {
            max-width: 85%;
            margin: 0 auto;
            background: #12227E;
            border-radius: 24px;
            padding: 45px 50px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .blue-card-text p {
            color: white;
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 0;
        }

      
        /* Section Styles */
        .section-padding {
            padding: 80px 5%;
        }

        .container-custom {
            max-width: 1280px;
            margin: 0 auto;
        }

        .two-columns {
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .two-columns.reverse {
            flex-direction: row-reverse;
        }

        .content-col {
            flex: 1;
        }

        .image-col {
            flex: 1;
        }

        .image-col img {
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .content-col {
            background-color: white;
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .content-col h2 {
            color:#12227E;
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .content-col p {
            color: #4b5563;
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #f0f4ff 0%, #ffffff 100%);
            padding: 70px 5%;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .stat-card {
            background: white;
            padding: 45px 20px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 20px 35px -10px rgba(0,0,0,0.1);
            transition: 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 56px;
            font-weight: 800;
            color: #12227E;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 18px;
            color: #6b7280;
        }

        /* Difference Section */
        .difference-section {
            padding: 80px 5%;
            background: #12227E;
        }

        .difference-section .two-columns {
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .difference-section .two-columns.reverse {
            flex-direction: row-reverse;
        }

        .difference-section .values-col,
        .difference-section .content-col {
            flex: 1;
        }

        .difference-section .values-col h3 {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-bottom: 30px;
        }

        .difference-section .values-col p {
            font-size: 16px;
            line-height: 1.7;
            color: rgba(255,255,255,0.9);
            margin-bottom: 30px;
        }

        .difference-section .btn-difference {
            display: inline-block;
              background: white;
            color: #12227E;
            padding: 12px 28px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s ease;
            border: 1px solid white;
        }

        .difference-section .btn-difference:hover {
            background: #233ed8;;
            color: white;
            transform: translateY(-2px);
        }

       

        .difference-section .content-col h2 {
            font-size: 42px;
            font-weight: 700;
            color: white;
            margin-bottom: 25px;
            line-height: 1.2;
        }

        .difference-section .content-col p {
            font-size: 16px;
            line-height: 1.8;
            color: rgba(255,255,255,0.9);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .uber-hero {
                height: 40vh;
                min-height: 350px;
            }
            
            .blue-card-section {
                margin-top: -40px;
            }
            
            .blue-card-container {
                padding: 30px 25px;
                border-radius: 20px;
            }
            
            .blue-card-text p {
                font-size: 15px;
            }
            
            .btn-white {
                margin-top: 30px;
                padding: 12px 28px;
                font-size: 14px;
            }
            
            .two-columns, 
            .two-columns.reverse,
            .difference-section .two-columns,
            .difference-section .two-columns.reverse {
                flex-direction: column;
                gap: 40px;
            }
            
            .content-col h2 {
                font-size: 28px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .section-padding {
                padding: 50px 5%;
            }
            
            .difference-section {
                padding: 50px 5%;
            }
            
            .difference-section .content-col h2 {
                font-size: 28px;
            }
            
            .difference-section .values-col h3 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<!-- HERO SECTION -->
<div class="uber-hero">
    <img class="uber-hero-img" src="/assets/foto1.webp" alt="Über Baubora">
    <div class="uber-hero-overlay"></div>
</div>

<!-- BLUE CARD SECTION -->
<section class="blue-card-section">
    <div class="blue-card-container">
        <div class="blue-card-text">
            <p>Wir kümmern uns um alle Angelegenheiten und gehen mit Ihnen jeden einzelnen Punkt vor Baubeginn durch und verhindern potentielle Fehler schon da, wo andere sie nicht erkennen.</p>
        </div>
    </div>
</section>
<br><br><br><!-- SERVICES SECTION - 4 Cards -->
<section class="services-section">
    <div class="container-custom">
        <div class="services-grid">
            <!-- Card 1 - Wohnungssanierung / Haussanierung -->
             <div>
            <div class="service-card">
                <div class="service-image">
                    <img src="/assets/foto2.webp" alt="Wohnungssanierung / Haussanierung">
                </div>
                <div class="service-content">
                    <h3>Wohnungssanierung / Haussanierung</h3>
                    <p>Langjährige Erfahrung, umfassendes Know-How und hochwertiger Service machen uns zu Ihrem Ansprechpartner für alle Fragen rund um Bausanierung.</p>
               </div>
               </div>
               <br> 
                     <a href="sanierung.php" class="service-btn">Kostenloses Angebot</a>
               
            </div>
            <div>
            <!-- Card 2 - Teil-Sanierung oder Renovierung -->
            <div class="service-card">
                <div class="service-image">
                    <img src="/assets/foto3.webp" alt="Teil-Sanierung oder Renovierung">
                </div>
                <div class="service-content">
                    <h3>Teil-Sanierung oder Renovierung</h3>
                    <p>Wir modernisieren einzelne Bereiche Ihres Zuhauses gezielt und professionell – präzise geplant und hochwertig umgesetzt, ganz nach Ihren Wünschen.</p>
             </div>
                </div>
               <br> 
                       <a href="renovierung.php" class="service-btn">Kostenloses Angebot</a>
               
            </div>
                <div>
            <!-- Card 3 - Badsanierung -->
            <div class="service-card">
                <div class="service-image">
                    <img src="/assets/foto5.webp" alt="Badsanierung">
                </div>
                <div class="service-content">
                    <h3>Badsanierung</h3>
                    <p>Wir bieten Ihnen eine kostenlose 3D-Visualisierung an, um Ihre Vorstellungen lebendig werden zu lassen – bevor die Arbeiten beginnen!</p>
         </div>
                </div>
                <br>
                       <a href="badsanierung.php" class="service-btn">Kostenloses Angebot</a>
               
            </div>
<div>
            <!-- Card 4 - Baugutachten, Architektur, Statik und Bauplanung -->
            <div class="service-card">
                <div class="service-image">
                    <img src="/assets/foto4.webp" alt="Baugutachten, Architektur, Statik und Bauplanung">
                </div>
                <div class="service-content">
                    <h3>Baugutachten, Architektur, Statik und Bauplanung</h3>
                    <p>Wir modernisieren einzelne Bereiche Ihres Zuhauses gezielt und professionell – präzise geplant und hochwertig umgesetzt, ganz nach Ihren Wünschen.</p>
            </div>
                </div>
                <br>
                        <a href="planung.php" class="service-btn">Kostenloses Angebot</a>
               
            </div>
        </div>
    </div>
</section>

<style>
/* Services Section */
.services-section {
    padding: 80px 5%;
    background: #fff;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    max-width: 90%;
    margin: 0 auto;
}

.service-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    position: relative;
    display: flex;
    flex-direction: column;
    height: 90%;
}

/* Efekti i vijës blu në fund */
.service-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: #12227E;
    transform: scaleX(0);
    transition: transform 0.3s ease;
    transform-origin: center;
}

.service-card:hover::after {
    transform: scaleX(1);
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.service-image {
    width: 100%;
    height: 220px;
    overflow: hidden;
}

.service-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

/* Zoom i fotos */
.service-card:hover .service-image img {
    transform: scale(1.08);
}

.service-content {
    padding: 25px 20px 30px;
    text-align: center;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

/* Ndryshimi i ngjyrës së titullit */
.service-content h3 {
    color: #12227E;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 15px;
    line-height: 1.3;
    min-height: 52px;
    transition: color 0.3s ease;
}

.service-card:hover .service-content h3 {
    color: #1e3a8a;
}

.service-content p {
    color: #6b7280;
    font-size: 16px;
    line-height: 1.7;
   
    flex-grow: 1;
}

/* Butoni - tani normal pa wrapper shtesë */
.service-btn {
    display: inline-block;
    background: #12227E;
    color: #fff;
    padding: 12px 24px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
    text-align: center;
    box-sizing: border-box;
    margin-top: auto;
}

.service-btn:hover {
    background: #1e3a8a;
    transform: translateY(-2px);
}

/* Desktop Large */
@media (max-width: 1200px) {
    .services-grid {
        gap: 25px;
    }
    
    .service-content h3 {
        font-size: 18px;
        min-height: 48px;
    }
}

/* Tablet */
@media (max-width: 1024px) {
    .services-section {
        padding: 60px 5%;
    }
    
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }
    
    .service-image {
        height: 200px;
    }
    
    .service-content {
        padding: 20px 18px 25px;
    }
    
    .service-content h3 {
        font-size: 18px;
        min-height: auto;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .services-section {
        padding: 50px 4%;
    }
    
    .services-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .service-image {
        height: 200px;
    }
    
    .service-content {
        padding: 20px 15px 25px;
    }
    
    .service-content h3 {
        font-size: 18px;
    }
    
    .service-content p {
        font-size: 13px;
    }
    
        
    .service-btn {
        padding: 10px 20px;
        font-size: 13px;
        margin-bottom:70px;
    }
}

/* Small Mobile */
@media (max-width: 480px) {
    .services-section {
        padding: 40px 4%;
    }
    
    .service-image {
        height: 180px;
    }
    
    .service-content {
        padding: 18px 12px 20px;
    }
    
    .service-content h3 {
        font-size: 16px;
    }
}
</style>
<br><br>
<!-- SECTION: Das macht unsere Erfahrung aus -->
<section class="difference-section">
    <div class="container-custom">
        <div class="two-columns reverse">
            <div class="values-col">
                <h3>Das macht unsere Erfahrung aus Spezialisiert auf Ihr Bauvorhaben</h3>
                <p>Sie stehen im Mittelpunkt unserer Arbeit. Mit frischen Ideen, hoher Baukompetenz und der Erfahrung aus über 15 Jahren entwickeln und realisieren wir Ihr individuelles Bauvorhaben – kostenbewusst, qualitätsgerecht und vertragskonform.</p>
                <a href="kontakt.php" class="btn-difference">Jetzt mehr erfahren →</a>
            </div>
            <div class="content-col">
                <img src="/assets/section9.webp" alt="Baubora Erfahrung" style="width:100%; border-radius:16px;">
            </div>
        </div>
    </div>
</section>
<br><br><br>

<!-- PROZESS SECTION - 4 Steps -->
<section class="prozess-section">
    <div class="container-custom">
        <div class="prozess-grid">
            <!-- Step 1 -->
            <div class="prozess-card">
                <div class="prozess-icon">
                    <i class="fab fa-rocketchat"></i>
                </div>
                <h3>ERSTKONTAKT /
                    <br> ANGEBOTS­ANFRAGE</h3>
                <p>Senden Sie uns über das Kontaktformular die Beschreibung Ihres Sanierungswunsches. Wir kontaktieren Sie innerhalb von 24 Stunden für einen Besichtigungstermin.</p>
            </div>

            <!-- Step 2 -->
            <div class="prozess-card">
                <div class="prozess-icon">
                    <i class="fas fa-building"></i>
                </div>
                <h3>OBJEKT-
                    <br>­BESICHTIGUNG</h3>
                <p>Sie erhalten von uns einen unverbindlichen Besichtigungstermin. Bei diesem gehen wir auf Ihre Wünsche ein und beraten Sie, welche Ausführungen sehr wichtig sind.</p>
            </div>

            <!-- Step 3 -->
            <div class="prozess-card">
                <div class="prozess-icon">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <h3>ANGEBOT-
                    <br>S­BERECHNUNG</h3>
                <p>Sie erhalten in den nächsten Tagen ein Angebot über die einzelnen Gewerke. Natürlich erklären wir Ihnen die einzelnen Positionen.</p>
            </div>

            <!-- Step 4 -->
            <div class="prozess-card">
                <div class="prozess-icon">
                    <i class="fas fa-file-contract"></i>
                </div>
                <h3>VERTRAGSAB-
                    <br>WICKLUNG</h3>
                <p>Wichtig im Bau, sich immer rechtlich abzusichern nach VOB. Sie erhalten von uns Verträge, die Sie persönlich schützen.</p>
            </div>
        </div>
    </div>
</section>

<style>
/* Prozess Section */
.prozess-section {
    padding: 80px 5%;

}

.prozess-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    max-width: 1280px;
    margin: 0 auto;
}

.prozess-card {
    background: white;
    border-radius: 20px;
    padding: 50px 25px; /* e zgjata divin */
    text-align: center;
    transition: 0.3s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid #d2d2db;
    min-height: 400px; /* lartësi më e madhe */
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}

.prozess-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: -40px auto 20px; /* ikona më afër lart */
    transition: 0.3s ease;
}

.prozess-icon i {
    font-size: 42px;
    color: #12227E;
}
.prozess-card h3 {
    color: #12227E;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 15px;
    line-height: 1.4;
    min-height: 50px;
}

.prozess-card p {
    color: #6b7280;
    font-size: 16px;
    line-height: 1.7;
}

/* Responsive */
@media (max-width: 1024px) {
    .prozess-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }
}

@media (max-width: 640px) {
    .prozess-section {
        padding: 50px 5%;
    }
    
    .prozess-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .prozess-card {
        padding: 30px 20px;
    }
    
    .prozess-card h3 {
        font-size: 16px;
        min-height: auto;
    }
}
</style>

</body>
</html>

<?php require_once 'includes/footer.php'; ?>