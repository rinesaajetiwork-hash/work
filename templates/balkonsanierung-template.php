<?php
require_once(__DIR__ . '/../includes/header.php');

$serviceName = $serviceName ?? 'Balkonsanierung';
$pageFile = $pageFile ?? 'balkonsanierung.php';

$type = 'Sanierung';

if (str_contains($pageFile, 'renovierung')) {
    $type = 'Renovierung';
}

if (str_contains($pageFile, 'modernisierung')) {
    $type = 'Modernisierung';
}

$pageTitle = "Balkon$type in München | Baubora";
$pageDescription = "Professionelle Balkon$type in München: Abdichtung, Beläge, Geländer, Betonsanierung und Modernisierung aus einer Hand.";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <link rel="canonical" href="https://baubora.de/leistungen/balkonsanierung/<?= htmlspecialchars($pageFile) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        .page {
            width: 100%;
            overflow-x: hidden;
        }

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
                url('/public/assets/referenzen/sanierung4.png');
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

        .btn:hover {
            transform: translateY(-3px);
        }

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

        .service-card p {
            color: #4b5563;
        }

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
        .dark .title p {
            color: #fff;
        }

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
            .cta-box {
                grid-template-columns: 1fr;
            }

            .quick-grid,
            .process-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .service-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .section {
                padding: 50px 5%;
            }

            .hero {
                min-height: auto;
                padding: 70px 0;
            }

            .quick-grid {
                grid-template-columns: 1fr;
                margin-top: 0;
            }

            .process-grid {
                grid-template-columns: 1fr;
            }

            .hero-card,
            .info-card,
            .cta-box {
                padding: 24px;
                border-radius: 22px;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<div class="page">

    <section class="section hero">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow">
                    <i class="fa-solid fa-border-top-left"></i>
                    Balkon<?= htmlspecialchars($type) ?> München
                </div>

                <h1>Balkon<?= htmlspecialchars($type) ?> in München professionell umsetzen</h1>

                <p>
                    Baubora realisiert professionelle Balkon<?= htmlspecialchars($type) ?> in München.
                    Von der Abdichtung über neue Bodenbeläge bis zur Modernisierung von Geländern
                    und Außenflächen erhalten Sie eine langlebige und hochwertige Lösung aus einer Hand.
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
                    <li><i class="fa-solid fa-check-circle"></i> Balkonabdichtung und Feuchtigkeitsschutz</li>
                    <li><i class="fa-solid fa-check-circle"></i> Betonsanierung und Risssanierung</li>
                    <li><i class="fa-solid fa-check-circle"></i> Neue Beläge und Oberflächen</li>
                    <li><i class="fa-solid fa-check-circle"></i> Geländer-Modernisierung</li>
                    <li><i class="fa-solid fa-check-circle"></i> Komplette Balkonaufwertung aus einer Hand</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top:0;">
        <div class="container quick-grid">
            <div class="quick-card">
                <i class="fa-solid fa-water"></i>
                <h3>Abdichtung</h3>
                <p>Schutz vor Feuchtigkeit, Rissen und Folgeschäden.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-hammer"></i>
                <h3>Betonsanierung</h3>
                <p>Beschädigte Balkonflächen fachgerecht instand setzen.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-border-top-left"></i>
                <h3>Neue Beläge</h3>
                <p>Moderne, langlebige und pflegeleichte Balkonbeläge.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-shield-halved"></i>
                <h3>Wertsteigerung</h3>
                <p>Mehr Sicherheit, bessere Optik und höhere Immobilienqualität.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container info-grid">
            <div class="info-card">
                <h3>Was gehört zur Balkon<?= htmlspecialchars($type) ?>?</h3>
                <p>
                    Eine professionelle Balkon<?= htmlspecialchars($type) ?> umfasst je nach Zustand die Prüfung der Bausubstanz,
                    die Abdichtung gegen Feuchtigkeit, Betonsanierung, Risssanierung, neue Beläge, Geländerarbeiten
                    und die optische Aufwertung der Außenfläche.
                </p>
                <p>
                    Besonders bei älteren Balkonen ist eine saubere Ausführung wichtig, damit Feuchtigkeit nicht in Beton,
                    Fassade oder angrenzende Wohnbereiche eindringen kann.
                </p>
            </div>

            <div class="info-card">
                <h3>Für welche Balkone eignet sich Baubora?</h3>
                <p>
                    Baubora unterstützt Eigentümer, Vermieter und Hausverwaltungen bei der Sanierung von Balkonen,
                    Terrassen und Außenbereichen.
                </p>
                <p>
                    Ob kleine Reparatur, neue Abdichtung oder komplette Balkonmodernisierung – die Arbeiten werden
                    strukturiert geplant und sauber ausgeführt.
                </p>
            </div>
        </div>
    </section>

    <section class="section" style="background:#fff;">
        <div class="container">
            <div class="title center">
                <div class="eyebrow">
                    <i class="fa-solid fa-layer-group"></i>
                    Weitere Balkon-Leistungen
                </div>
                <h2>Balkon sanieren, renovieren oder modernisieren</h2>
                <p>
                    Diese drei Leistungsseiten bleiben miteinander verbunden und helfen Besuchern, schnell die passende Lösung zu finden.
                </p>
            </div>

            <div class="service-grid">
                <a href="/public/leistungen/balkonsanierung/balkonsanierung.php" class="service-card">
                    <i class="fa-solid fa-hammer"></i>
                    <h3>Balkonsanierung</h3>
                    <p>Technische Sanierung von Balkonabdichtung, Beton, Belag und Geländer.</p>
                </a>

                <a href="/public/leistungen/balkonsanierung/balkonrenovierung.php" class="service-card">
                    <i class="fa-solid fa-brush"></i>
                    <h3>Balkonrenovierung</h3>
                    <p>Optische Aufwertung von Balkonflächen, Oberflächen und Belägen.</p>
                </a>

                <a href="/public/leistungen/balkonsanierung/balkonmodernisierung.php" class="service-card">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <h3>Balkonmodernisierung</h3>
                    <p>Moderner Balkon mit langlebigen Materialien und hochwertiger Ausführung.</p>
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
                <h2>So läuft Ihre Balkon<?= htmlspecialchars($type) ?> ab</h2>
                <p>Ein sauberer Ablauf sorgt für weniger Stress und ein hochwertiges Ergebnis.</p>
            </div>

            <div class="process-grid">
                <div class="step">
                    <span>1</span>
                    <h3>Beratung</h3>
                    <p>Zustand, Schäden, Wünsche und technische Möglichkeiten werden aufgenommen.</p>
                </div>
                <div class="step">
                    <span>2</span>
                    <h3>Prüfung</h3>
                    <p>Abdichtung, Belag, Beton, Geländer und Anschlüsse werden geprüft.</p>
                </div>
                <div class="step">
                    <span>3</span>
                    <h3>Angebot</h3>
                    <p>Sie erhalten ein transparentes Angebot mit klarer Leistungsbeschreibung.</p>
                </div>
                <div class="step">
                    <span>4</span>
                    <h3>Umsetzung</h3>
                    <p>Abdichtung, Betonsanierung, Beläge und Geländerarbeiten werden koordiniert.</p>
                </div>
                <div class="step">
                    <span>5</span>
                    <h3>Übergabe</h3>
                    <p>Nach Qualitätskontrolle wird der Balkon sauber übergeben.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section dark">
        <div class="container">
            <div class="title center">
                <h2>Ihr moderner Balkon mit Baubora</h2>
                <p>
                    Von der Abdichtung bis zur optischen Aufwertung erhalten Sie eine klare,
                    moderne und professionelle Lösung aus einer Hand.
                </p>
            </div>

            <div class="cta-box">
                <div>
                    <h2>Kostenlose Beratung sichern</h2>
                    <p>Starten Sie Ihre Balkon<?= htmlspecialchars($type) ?> mit einer unverbindlichen Anfrage.</p>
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
                <h2>Häufige Fragen zur Balkon<?= htmlspecialchars($type) ?></h2>
            </div>

            <div class="faq">
                <details open>
                    <summary>Was kostet eine Balkon<?= htmlspecialchars($type) ?>?</summary>
                    <p>
                        Die Kosten hängen von Größe, Zustand, Abdichtung, Belägen, Geländer und Umfang der Arbeiten ab.
                        Nach einer Prüfung kann Baubora ein transparentes Angebot erstellen.
                    </p>
                </details>

                <details>
                    <summary>Wie lange dauert eine Balkon<?= htmlspecialchars($type) ?>?</summary>
                    <p>
                        Je nach Umfang kann die Umsetzung wenige Tage bis mehrere Wochen dauern.
                        Entscheidend sind Zustand, Abdichtung, Trocknungszeiten und Materialauswahl.
                    </p>
                </details>

                <details>
                    <summary>Wann ist eine Balkonabdichtung notwendig?</summary>
                    <p>
                        Eine Abdichtung ist notwendig, wenn Feuchtigkeit eindringt, Risse sichtbar sind,
                        Beläge beschädigt sind oder Schäden am Beton entstehen.
                    </p>
                </details>

                <details>
                    <summary>Kann Baubora komplette Balkonmodernisierungen durchführen?</summary>
                    <p>
                        Ja. Baubora übernimmt Planung, Abdichtung, Beläge, Betonsanierung und optische Aufwertung
                        als koordinierte Leistung aus einer Hand.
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