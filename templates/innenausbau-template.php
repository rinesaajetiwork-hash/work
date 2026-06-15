


<?php
require_once(__DIR__ . '/../includes/header.php');
$locationName = $locationName ?? 'München';
$locationSlug = $locationSlug ?? 'muenchen';

$pageTitle = "Innenausbau in $locationName | Baubora";
$pageDescription = "Innenausbau in $locationName: Malerarbeiten, Fliesen, Böden und Sanitärarbeiten aus einer Hand.";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <link rel="canonical" href="https://baubora.de/landingpages/<?= $locationSlug ?>/komplettsanierung-<?= $locationSlug ?>.php">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background: #f8fafc;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        .lp-wrap {
            width: 100%;
            overflow: hidden;
        }

        .lp-section {
            width: 100%;
            padding: 70px 5%;
        }

        .lp-container {
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
        }

        .hero {
            min-height: 680px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(120deg, rgba(18,34,126,.94), rgba(30,58,138,.82)),
                url('/public/assets/referenzen/sanierung1.png');
            background-size: cover;
            background-position: center;
            color: #fff;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 40px;
            align-items: center;
        }

        .eyebrow {
            display: inline-flex;
            gap: 8px;
            align-items: center;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #fbbf24;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-size: clamp(38px, 6vw, 76px);
            line-height: 1.02;
            font-weight: 900;
            letter-spacing: -1.8px;
            margin-bottom: 24px;
        }

        .hero p {
            max-width: 760px;
            font-size: clamp(17px, 2vw, 22px);
            color: rgba(255,255,255,.92);
            margin-bottom: 30px;
        }

        .hero-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 56px;
            padding: 0 26px;
            border-radius: 999px;
            font-weight: 900;
            transition: .25s ease;
        }

        .btn-primary {
            background: #fff;
            color: #12227e;
            box-shadow: 0 18px 40px rgba(0,0,0,.22);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
        }

        .btn-secondary {
            color: #fff;
            border: 1px solid rgba(255,255,255,.35);
            background: rgba(255,255,255,.12);
        }

        .hero-card {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(12px);
            border-radius: 30px;
            padding: 30px;
        }

        .hero-card h3 {
            font-size: 24px;
            margin-bottom: 18px;
        }

        .hero-list {
            list-style: none;
            display: grid;
            gap: 14px;
        }

        .hero-list li {
            display: flex;
            gap: 12px;
            color: rgba(255,255,255,.94);
        }

        .hero-list i {
            color: #6ee7b7;
            margin-top: 4px;
        }

        .trust-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: -45px;
            position: relative;
            z-index: 5;
        }

        .trust-card {
            background: #fff;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 18px 50px rgba(15,23,42,.12);
            border: 1px solid #e5e7eb;
        }

        .trust-card i {
            color: #12227e;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .trust-card h3 {
            color: #12227e;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .section-title {
            max-width: 880px;
            margin-bottom: 40px;
        }

        .section-title.center {
            text-align: center;
            margin-left: auto;
            margin-right: auto;
        }

        .section-title h2 {
            color: #12227e;
            font-size: clamp(30px, 4vw, 52px);
            line-height: 1.1;
            letter-spacing: -1px;
            margin-bottom: 16px;
        }

        .section-title p {
            font-size: 18px;
            color: #4b5563;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            align-items: stretch;
        }

        .text-card {
            background: #fff;
            border-radius: 28px;
            padding: 34px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 18px 45px rgba(15,23,42,.07);
        }

        .text-card h3 {
            color: #12227e;
            font-size: 25px;
            margin-bottom: 14px;
        }

        .text-card p {
            color: #4b5563;
            margin-bottom: 14px;
        }

        .service-links {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .service-link {
            background: #fff;
            border-radius: 28px;
            padding: 30px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 16px 40px rgba(15,23,42,.07);
            color: #111827;
            transition: .25s ease;
        }

        .service-link:hover {
            transform: translateY(-6px);
            box-shadow: 0 26px 55px rgba(15,23,42,.14);
        }

        .service-link i {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: #eef2ff;
            color: #12227e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 18px;
        }

        .service-link h3 {
            color: #12227e;
            font-size: 23px;
            margin-bottom: 10px;
        }

        .process-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
        }

        .step {
            background: #fff;
            border-radius: 24px;
            padding: 24px;
            border: 1px solid #e5e7eb;
        }

        .step span {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #12227e;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            margin-bottom: 15px;
        }

        .step h3 {
            color: #12227e;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .dark {
            background: linear-gradient(135deg, #12227e, #1e3a8a);
            color: #fff;
        }

        .dark .section-title h2,
        .dark .section-title p {
            color: #fff;
        }

        .faq {
            display: grid;
            gap: 14px;
            max-width: 980px;
            margin: 0 auto;
        }

        .faq details {
            background: #fff;
            border-radius: 20px;
            padding: 22px 26px;
            border: 1px solid #e5e7eb;
        }

        .faq summary {
            cursor: pointer;
            font-weight: 900;
            color: #12227e;
            font-size: 18px;
        }

        .faq p {
            margin-top: 12px;
            color: #4b5563;
        }

        .cta-box {
            background: #fff;
            border-radius: 32px;
            padding: 44px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 25px;
            align-items: center;
            box-shadow: 0 22px 60px rgba(0,0,0,.2);
        }

        .cta-box h2 {
            color: #12227e;
            font-size: clamp(28px, 4vw, 44px);
            margin-bottom: 10px;
        }

        .cta-box p {
            color: #4b5563;
            font-size: 18px;
        }
        .service-links {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 18px;
        }
        .service-links {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        @media (max-width: 1100px) {
            .service-links {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 650px) {
            .service-links {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 1200px) {
            .service-links {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 650px) {
            .service-links {
                grid-template-columns: 1fr;
            }
        }
                @media (max-width: 1100px) {
                    .hero-grid,
                    .content-grid,
                    .cta-box {
                        grid-template-columns: 1fr;
                    }

                    .trust-grid,
                    .process-grid {
                        grid-template-columns: repeat(2, 1fr);
                    }

                    .service-links {
                        grid-template-columns: 1fr;
                    }
                }

                @media (max-width: 650px) {
                    .lp-section {
                        padding: 50px 5%;
                    }

                    .hero {
                        min-height: auto;
                        padding: 70px 0;
                    }

                    .hero-card,
                    .text-card,
                    .cta-box {
                        padding: 24px;
                        border-radius: 22px;
                    }

                    .trust-grid,
                    .process-grid {
                        grid-template-columns: 1fr;
                        margin-top: 0;
                    }

                    .btn {
                        width: 100%;
                    }
                }
    </style>
</head>

<body>
<div class="lp-wrap">

    <section class="lp-section hero">
        <div class="lp-container hero-grid">
            <div>
                <div class="eyebrow"><i class="fa-solid fa-house-chimney"></i> Komplettsanierung <?= htmlspecialchars($locationName) ?></div>
       <h1>Innenausbau in <?= htmlspecialchars($locationName) ?> modern, sauber und hochwertig</h1>

          <p>
  Baubora realisiert professionellen Innenausbau in <?= htmlspecialchars($locationName) ?> – von Malerarbeiten über Fliesen und Böden bis zu Sanitärarbeiten. Ideal für Wohnungen, Häuser, Bäder und gewerbliche Räume.
 </p>
                <div class="hero-actions">
                    <a href="/public/kontakt.php" class="btn btn-primary">Kostenlos beraten lassen <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="/public/sanierung.php" class="btn btn-secondary">Kostenrechner starten <i class="fa-solid fa-calculator"></i></a>
                </div>
            </div>

            <div class="hero-card">
                <h3>Ihre Vorteile mit Baubora</h3>
                <ul class="hero-list">
                    <li><i class="fa-solid fa-check-circle"></i> Persönlicher Projektleiter von Planung bis Bauende</li>
                    <li><i class="fa-solid fa-check-circle"></i> Festpreis-Angebot mit transparenter Kalkulation</li>
                    <li><i class="fa-solid fa-check-circle"></i> 3D-Visualisierung für Bad, Wohnung oder Haus</li>
                    <li><i class="fa-solid fa-check-circle"></i> Alle Gewerke koordiniert aus einer Hand</li>
                    <li><i class="fa-solid fa-check-circle"></i> Saubere Ausführung, Fotodokumentation und Übergabe</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="lp-section" style="padding-top:0;">
        <div class="lp-container trust-grid">
            <div class="trust-card">
                <i class="fa-solid fa-ruler-combined"></i>
                <h3>Planung</h3>
                <p>Durchdachte Sanierungsplanung mit Materialauswahl, Ablaufplan und klaren Prioritäten.</p>
            </div>
            <div class="trust-card">
                <i class="fa-solid fa-euro-sign"></i>
                <h3>Festpreis</h3>
                <p>Transparente Angebote statt unklarer Kosten. Sie wissen vor Beginn, womit Sie rechnen können.</p>
            </div>
            <div class="trust-card">
                <i class="fa-solid fa-cubes"></i>
                <h3>3D-Visualisierung</h3>
                <p>Besonders bei Bädern und Wohnräumen sehen Sie vorab, wie das Ergebnis wirken kann.</p>
            </div>
            <div class="trust-card">
                <i class="fa-solid fa-helmet-safety"></i>
                <h3>Bauleitung</h3>
                <p>Ein Ansprechpartner koordiniert Gewerke, Termine, Qualität und Kommunikation.</p>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="lp-container content-grid">
            <div class="text-card">
                <h3>Was bedeutet Komplettsanierung in <?= htmlspecialchars($locationName) ?>?</h3>
                <p>
                    Eine Komplettsanierung umfasst alle wichtigen Arbeiten, die nötig sind, um eine Immobilie technisch,
                    optisch und funktional auf einen modernen Stand zu bringen. Dazu gehören je nach Objekt Demontage,
                    Trockenbau, Elektro, Sanitär, Heizung, Fliesen, Böden, Malerarbeiten, Badmodernisierung und Innenausbau.
                </p>
                <p>
                    Gerade in <?= htmlspecialchars($locationName) ?> ist eine saubere Planung wichtig, weil Bestand, Baujahr,
                    Grundriss und Nutzung stark variieren können. Baubora analysiert Ihr Objekt, entwickelt ein passendes Konzept
                    und koordiniert die Umsetzung mit erfahrenen Fachkräften.
                </p>
            </div>

            <div class="text-card">
                <h3>Für wen ist diese Leistung geeignet?</h3>
                <p>
                    Die Komplettsanierung eignet sich für Eigentümer, Käufer, Vermieter und Hausverwaltungen, die eine Wohnung
                    oder ein Haus vollständig modernisieren möchten. Auch vor Einzug, Verkauf oder Neuvermietung kann eine
                    strukturierte Sanierung den Wert und die Nutzbarkeit deutlich verbessern.
                </p>
                <p>
                    Ziel ist eine langlebige, hochwertige und saubere Lösung: modern im Design, technisch zuverlässig und
                    passend zu Budget, Zeitplan und gewünschtem Standard.
                </p>
            </div>
        </div>
    </section>

    <section class="lp-section" style="background:#fff;">
        <div class="lp-container">
            <div class="section-title center">
                <div class="eyebrow"><i class="fa-solid fa-layer-group"></i> Leistungen</div>
                <h2>Diese Bereiche gehören zur Komplettsanierung</h2>
                <p>Wählen Sie den passenden Bereich. Diese Links bleiben auf allen Komplettsanierung-Seiten gleich.</p>
            </div>

            <div class="service-links">
<a href="/public/leistungen/malerarbeiten/malerarbeiten-sanierung.php" class="service-link">
    <i class="fa-solid fa-paint-roller"></i>
    <h3>Malerarbeiten</h3>
    <p>Saubere Wand- und Deckenflächen, Spachtelarbeiten, Anstriche und moderne Oberflächen.</p>
</a>

<a href="/public/leistungen/fliesenarbeiten/fliesenarbeiten-sanierung.php" class="service-link">
    <i class="fa-solid fa-border-all"></i>
    <h3>Fliesenarbeiten</h3>
    <p>Fliesen für Bad, Küche, Boden und Wand – präzise verlegt und passend zum Designkonzept.</p>
</a>

<a href="/public/leistungen/bodenarbeiten/bodenarbeiten-sanierung.php" class="service-link">
    <i class="fa-solid fa-layer-group"></i>
    <h3>Bodenarbeiten</h3>
    <p>Vinyl, Laminat, Parkett, Fliesen oder Designboden inklusive Vorbereitung und sauberem Abschluss.</p>
</a>

<a href="/public/leistungen/sanitaerarbeiten/sanitaerarbeiten-sanierung.php" class="service-link">
    <i class="fa-solid fa-faucet"></i>
    <h3>Sanitärarbeiten</h3>
    <p>Sanitärinstallation, Anschlüsse, Dusche, WC, Waschtisch und moderne Badtechnik.</p>
</a>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="lp-container">
            <div class="section-title center">
                <div class="eyebrow"><i class="fa-solid fa-list-check"></i> Ablauf</div>
                <h2>So läuft Ihre Komplettsanierung ab</h2>
                <p>Ein klarer Ablauf sorgt für weniger Stress, bessere Kostenkontrolle und saubere Ergebnisse.</p>
            </div>

            <div class="process-grid">
                <div class="step"><span>1</span><h3>Anfrage</h3><p>Sie senden Ihr Vorhaben und erhalten eine erste Einschätzung.</p></div>
                <div class="step"><span>2</span><h3>Besichtigung</h3><p>Das Objekt wird geprüft, Wünsche und Zustand werden aufgenommen.</p></div>
                <div class="step"><span>3</span><h3>Planung</h3><p>Materialien, Gewerke, Zeitplan und Ausführung werden festgelegt.</p></div>
                <div class="step"><span>4</span><h3>Ausführung</h3><p>Die Arbeiten werden koordiniert, dokumentiert und kontrolliert.</p></div>
                <div class="step"><span>5</span><h3>Übergabe</h3><p>Nach Qualitätsprüfung erfolgt die saubere Übergabe des Projekts.</p></div>
            </div>
        </div>
    </section>

    <section class="lp-section dark">
        <div class="lp-container">
            <div class="section-title center">
                <h2>Komplettsanierung in <?= htmlspecialchars($locationName) ?> mit Baubora</h2>
                <p>
                    Baubora verbindet Planung, Bauleitung und Ausführung. Dadurch müssen Sie nicht mehrere Firmen einzeln koordinieren,
                    sondern haben einen zentralen Ansprechpartner für Ihr Sanierungsprojekt.
                </p>
            </div>

            <div class="cta-box">
                <div>
                    <h2>Kostenlose Beratung sichern</h2>
                    <p>Starten Sie Ihre Komplettsanierung in <?= htmlspecialchars($locationName) ?> mit einer unverbindlichen Anfrage.</p>
                </div>
                <a href="/public/kontakt.php" class="btn btn-primary">Jetzt anfragen <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="lp-container">
            <div class="section-title center">
                <div class="eyebrow"><i class="fa-solid fa-circle-question"></i> FAQ</div>
                <h2>Häufige Fragen zur Komplettsanierung</h2>
            </div>

            <div class="faq">
                <details open>
                    <summary>Was kostet eine Komplettsanierung in <?= htmlspecialchars($locationName) ?>?</summary>
                    <p>Die Kosten hängen von Fläche, Zustand, gewünschtem Standard, Materialien und Umfang der Arbeiten ab. Nach einer Besichtigung erstellt Baubora ein transparentes Angebot.</p>
                </details>

                <details>
                    <summary>Wie lange dauert eine Komplettsanierung?</summary>
                    <p>Die Dauer richtet sich nach Objektgröße und Leistungsumfang. Eine Wohnung ist oft schneller fertig als ein komplettes Haus mit mehreren Gewerken.</p>
                </details>

                <details>
                    <summary>Übernimmt Baubora auch Planung und Bauleitung?</summary>
                    <p>Ja. Planung, Koordination der Gewerke, Bauleitung, Qualitätskontrolle und Übergabe können aus einer Hand erfolgen.</p>
                </details>

                <details>
                    <summary>Kann ich vorab eine Visualisierung bekommen?</summary>
                    <p>Ja. Besonders bei Badsanierungen bietet Baubora 3D-Visualisierungen, damit Sie das Ergebnis vor Beginn besser einschätzen können.</p>
                </details>
            </div>
        </div>
    </section>

</div>
</body>
</html>
<?php

require_once(__DIR__ . '/../includes/footer.php');


?>