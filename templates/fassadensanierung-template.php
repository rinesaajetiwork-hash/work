<?php
require_once(__DIR__ . '/../includes/header.php');

$serviceName = $serviceName ?? 'Fassadensanierung';
$pageFile = $pageFile ?? 'fassadensanierung.php';

$type = 'Sanierung';

if (str_contains($pageFile, 'renovierung')) {
    $type = 'Renovierung';
}

if (str_contains($pageFile, 'modernisierung')) {
    $type = 'Modernisierung';
}

$pageTitle = "Fassaden$type in München | Baubora";
$pageDescription = "Professionelle Fassaden$type in München: Putz, Anstrich, Risssanierung, Dämmung, Schutz und optische Aufwertung aus einer Hand.";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <link rel="canonical" href="https://baubora.de/leistungen/fassadensanierung/<?= htmlspecialchars($pageFile) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background: #f8fafc;
            line-height: 1.6;
        }

        a { text-decoration: none; }

        .page { width: 100%; overflow-x: hidden; }

        .section {
            width: 100%;
            padding: 70px 5%;
        }

        .container {
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
        }

        .hero {
            min-height: 660px;
            display: flex;
            align-items: center;
            color: #fff;
            background:
                linear-gradient(120deg, rgba(18,34,126,.94), rgba(30,58,138,.82)),
                url('/public/assets/referenzen/sanierung7.png');
            background-size: cover;
            background-position: center;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 40px;
            align-items: center;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fbbf24;
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .8px;
            margin-bottom: 18px;
        }

        h1 {
            font-size: clamp(38px, 6vw, 74px);
            line-height: 1.03;
            letter-spacing: -1.8px;
            margin-bottom: 24px;
        }

        .hero p {
            max-width: 760px;
            font-size: clamp(17px, 2vw, 22px);
            color: rgba(255,255,255,.92);
            margin-bottom: 30px;
        }

        .actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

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
        }

        .btn-primary {
            background: #fff;
            color: #12227e;
            box-shadow: 0 18px 40px rgba(0,0,0,.22);
        }

        .btn-secondary {
            color: #fff;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.35);
        }

        .btn:hover { transform: translateY(-3px); }

        .hero-card {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(12px);
            border-radius: 30px;
            padding: 30px;
        }

        .hero-card h3 {
            font-size: 25px;
            margin-bottom: 18px;
        }

        .check-list {
            list-style: none;
            display: grid;
            gap: 14px;
        }

        .check-list li {
            display: flex;
            gap: 12px;
            color: rgba(255,255,255,.94);
        }

        .check-list i {
            color: #6ee7b7;
            margin-top: 4px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: -45px;
            position: relative;
            z-index: 5;
        }

        .quick-card,
        .info-card,
        .service-card,
        .step,
        .faq details {
            background: #fff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 18px 45px rgba(15,23,42,.08);
        }

        .quick-card {
            border-radius: 24px;
            padding: 24px;
        }

        .quick-card i {
            color: #12227e;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .quick-card h3 {
            color: #12227e;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .title {
            max-width: 880px;
            margin-bottom: 40px;
        }

        .title.center {
            text-align: center;
            margin-left: auto;
            margin-right: auto;
        }

        .title h2 {
            color: #12227e;
            font-size: clamp(30px, 4vw, 52px);
            line-height: 1.1;
            margin-bottom: 16px;
            letter-spacing: -1px;
        }

        .title p {
            color: #4b5563;
            font-size: 18px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
        }

        .info-card {
            border-radius: 28px;
            padding: 34px;
        }

        .info-card h3 {
            color: #12227e;
            font-size: 25px;
            margin-bottom: 14px;
        }

        .info-card p {
            color: #4b5563;
            margin-bottom: 14px;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .service-card {
            border-radius: 28px;
            padding: 30px;
            color: #111827;
            transition: .25s ease;
        }

        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 28px 60px rgba(15,23,42,.14);
        }

        .service-card i {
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

        .service-card h3 {
            color: #12227e;
            font-size: 23px;
            margin-bottom: 10px;
        }

        .service-card p { color: #4b5563; }

        .process-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
        }

        .step {
            border-radius: 24px;
            padding: 24px;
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

        .dark .title h2,
        .dark .title p { color: #fff; }

        .faq {
            max-width: 980px;
            margin: 0 auto;
            display: grid;
            gap: 14px;
        }

        .faq details {
            border-radius: 20px;
            padding: 22px 26px;
        }

        .faq summary {
            cursor: pointer;
            font-size: 18px;
            font-weight: 900;
            color: #12227e;
        }

        .faq p {
            margin-top: 12px;
            color: #4b5563;
        }

        .cta-box {
            background: #fff;
            color: #111827;
            border-radius: 32px;
            padding: 44px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 25px;
            align-items: center;
            box-shadow: 0 24px 60px rgba(0,0,0,.2);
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

        @media (max-width: 1100px) {
            .hero-grid,
            .info-grid,
            .cta-box { grid-template-columns: 1fr; }

            .quick-grid,
            .process-grid { grid-template-columns: repeat(2, 1fr); }

            .service-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 650px) {
            .section { padding: 50px 5%; }

            .hero {
                min-height: auto;
                padding: 70px 0;
            }

            .quick-grid {
                grid-template-columns: 1fr;
                margin-top: 0;
            }

            .process-grid { grid-template-columns: 1fr; }

            .hero-card,
            .info-card,
            .cta-box {
                padding: 24px;
                border-radius: 22px;
            }

            .btn { width: 100%; }
        }
    </style>
</head>

<body>
<div class="page">

    <section class="section hero">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow">
                    <i class="fa-solid fa-building"></i>
                    Fassaden<?= htmlspecialchars($type) ?> München
                </div>

                <h1>Fassaden<?= htmlspecialchars($type) ?> in München professionell umsetzen</h1>

                <p>
                    Baubora realisiert professionelle Fassaden<?= htmlspecialchars($type) ?> in München – von Putz,
                    Risssanierung und Anstrich bis zu Dämmung, Schutz und optischer Aufwertung. Eine gepflegte Fassade
                    verbessert nicht nur die Optik, sondern schützt die Immobilie langfristig vor Witterung und Schäden.
                </p>

                <div class="actions">
                    <a href="/public/kontakt.php" class="btn btn-primary">
                        Kostenlos beraten lassen <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="/public/sanierung.php" class="btn btn-secondary">
                        Kostenrechner starten <i class="fa-solid fa-calculator"></i>
                    </a>
                </div>
            </div>

            <div class="hero-card">
                <h3>Leistungen im Überblick</h3>

                <ul class="check-list">
                    <li><i class="fa-solid fa-check-circle"></i> Fassadenprüfung und Zustandsanalyse</li>
                    <li><i class="fa-solid fa-check-circle"></i> Putzarbeiten, Risssanierung und Ausbesserung</li>
                    <li><i class="fa-solid fa-check-circle"></i> Fassadenanstrich und Oberflächenschutz</li>
                    <li><i class="fa-solid fa-check-circle"></i> Dämmung und energetische Verbesserung</li>
                    <li><i class="fa-solid fa-check-circle"></i> Komplette Fassadenaufwertung aus einer Hand</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top:0;">
        <div class="container quick-grid">
            <div class="quick-card">
                <i class="fa-solid fa-magnifying-glass"></i>
                <h3>Analyse</h3>
                <p>Zustand, Risse, Feuchtigkeit und Oberflächen werden geprüft.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-trowel-bricks"></i>
                <h3>Putz</h3>
                <p>Beschädigte Putzflächen werden fachgerecht erneuert.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-paint-roller"></i>
                <h3>Anstrich</h3>
                <p>Moderne Fassadenfarben schützen und werten optisch auf.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-leaf"></i>
                <h3>Dämmung</h3>
                <p>Energetische Verbesserung für mehr Effizienz und Komfort.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container info-grid">
            <div class="info-card">
                <h3>Was gehört zur Fassaden<?= htmlspecialchars($type) ?>?</h3>
                <p>
                    Eine professionelle Fassaden<?= htmlspecialchars($type) ?> umfasst je nach Zustand die Prüfung der Oberfläche,
                    Reinigung, Ausbesserung von Rissen, Putzarbeiten, Anstrich, Schutzbeschichtung und bei Bedarf
                    energetische Maßnahmen.
                </p>
                <p>
                    Besonders wichtig ist eine fachgerechte Vorbereitung, damit neue Beschichtungen dauerhaft halten
                    und die Fassade langfristig gegen Witterung, Feuchtigkeit und Verschleiß geschützt bleibt.
                </p>
            </div>

            <div class="info-card">
                <h3>Warum Baubora für Fassadenarbeiten?</h3>
                <p>
                    Baubora verbindet technische Sanierung mit sauberer Optik. Dadurch entsteht eine Fassade,
                    die nicht nur modern wirkt, sondern auch den Wert und Schutz der Immobilie verbessert.
                </p>
                <p>
                    Von kleinen Ausbesserungen bis zur kompletten Fassadenmodernisierung erhalten Sie Planung,
                    Koordination und Ausführung aus einer Hand.
                </p>
            </div>
        </div>
    </section>

    <section class="section" style="background:#fff;">
        <div class="container">
            <div class="title center">
                <div class="eyebrow">
                    <i class="fa-solid fa-layer-group"></i>
                    Weitere Fassaden-Leistungen
                </div>
                <h2>Fassade sanieren, renovieren oder modernisieren</h2>
                <p>
                    Diese drei Leistungsseiten bleiben miteinander verbunden und helfen Besuchern,
                    schnell die passende Lösung für ihre Fassade zu finden.
                </p>
            </div>

            <div class="service-grid">
                <a href="/public/leistungen/fassadensanierung/fassadensanierung.php" class="service-card">
                    <i class="fa-solid fa-hammer"></i>
                    <h3>Fassadensanierung</h3>
                    <p>Technische Sanierung von Putz, Rissen, Feuchtigkeitsschäden und Fassadenflächen.</p>
                </a>

                <a href="/public/leistungen/fassadensanierung/fassadenrenovierung.php" class="service-card">
                    <i class="fa-solid fa-brush"></i>
                    <h3>Fassadenrenovierung</h3>
                    <p>Optische Aufwertung durch neue Oberflächen, Farben und saubere Ausbesserungen.</p>
                </a>

                <a href="/public/leistungen/fassadensanierung/fassadenmodernisierung.php" class="service-card">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <h3>Fassadenmodernisierung</h3>
                    <p>Moderne Fassade mit langlebigen Materialien, Schutz und energetischer Verbesserung.</p>
                </a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="title center">
                <div class="eyebrow">
                    <i class="fa-solid fa-list-check"></i>
                    Ablauf
                </div>
                <h2>So läuft Ihre Fassaden<?= htmlspecialchars($type) ?> ab</h2>
                <p>Ein strukturierter Ablauf sorgt für dauerhaften Schutz und ein hochwertiges Ergebnis.</p>
            </div>

            <div class="process-grid">
                <div class="step">
                    <span>1</span>
                    <h3>Beratung</h3>
                    <p>Wünsche, Zustand, Schäden und technische Möglichkeiten werden aufgenommen.</p>
                </div>
                <div class="step">
                    <span>2</span>
                    <h3>Prüfung</h3>
                    <p>Putz, Risse, Feuchtigkeit, Anstrich und Untergrund werden bewertet.</p>
                </div>
                <div class="step">
                    <span>3</span>
                    <h3>Konzept</h3>
                    <p>Materialien, Farben, Schutzsysteme und mögliche Dämmmaßnahmen werden geplant.</p>
                </div>
                <div class="step">
                    <span>4</span>
                    <h3>Ausführung</h3>
                    <p>Reinigung, Ausbesserung, Putz, Anstrich oder Modernisierung werden umgesetzt.</p>
                </div>
                <div class="step">
                    <span>5</span>
                    <h3>Übergabe</h3>
                    <p>Nach Qualitätskontrolle wird die Fassade sauber übergeben.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section dark">
        <div class="container">
            <div class="title center">
                <h2>Ihre moderne Fassade mit Baubora</h2>
                <p>
                    Von der Analyse bis zur fertigen Oberfläche erhalten Sie eine hochwertige,
                    langlebige und professionelle Lösung aus einer Hand.
                </p>
            </div>

            <div class="cta-box">
                <div>
                    <h2>Kostenlose Beratung sichern</h2>
                    <p>Starten Sie Ihre Fassaden<?= htmlspecialchars($type) ?> mit einer unverbindlichen Anfrage.</p>
                </div>
                <a href="/public/kontakt.php" class="btn btn-primary">
                    Jetzt anfragen <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="title center">
                <div class="eyebrow">
                    <i class="fa-solid fa-circle-question"></i>
                    FAQ
                </div>
                <h2>Häufige Fragen zur Fassaden<?= htmlspecialchars($type) ?></h2>
            </div>

            <div class="faq">
                <details open>
                    <summary>Was kostet eine Fassaden<?= htmlspecialchars($type) ?>?</summary>
                    <p>
                        Die Kosten hängen von Fläche, Zustand, Gerüst, Putz, Anstrich, Dämmung und Umfang der Arbeiten ab.
                        Nach einer Prüfung kann Baubora ein transparentes Angebot erstellen.
                    </p>
                </details>

                <details>
                    <summary>Wann sollte eine Fassade saniert werden?</summary>
                    <p>
                        Wenn Risse, Feuchtigkeit, abplatzender Putz, Verfärbungen oder starke Witterungsspuren sichtbar sind,
                        sollte die Fassade geprüft und fachgerecht instand gesetzt werden.
                    </p>
                </details>

                <details>
                    <summary>Übernimmt Baubora auch Fassadenanstriche?</summary>
                    <p>
                        Ja. Baubora kann Fassaden reinigen, vorbereiten, ausbessern und mit passenden Fassadenfarben
                        dauerhaft schützen und optisch aufwerten.
                    </p>
                </details>

                <details>
                    <summary>Kann eine Fassadensanierung den Immobilienwert steigern?</summary>
                    <p>
                        Ja. Eine gepflegte und technisch intakte Fassade verbessert Optik, Schutz und Werterhalt
                        einer Immobilie deutlich.
                    </p>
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