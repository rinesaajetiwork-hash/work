<?php
require_once(__DIR__ . '/../includes/header.php');
$serviceName = $serviceName ?? 'Badsanierung';
$pageFile = $pageFile ?? 'badsanierung.php';

$type = 'Sanierung';

if (str_contains($pageFile, 'renovierung')) {
    $type = 'Renovierung';
}

if (str_contains($pageFile, 'modernisierung')) {
    $type = 'Modernisierung';
}

$pageTitle = "Bad$type in München | Baubora";
$pageDescription = "Professionelle Bad$type in München: 3D-Badplanung, Dusche, Wanne, Fliesen, Sanitär, Elektro und Umsetzung aus einer Hand.";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <link rel="canonical" href="https://baubora.de/leistungen/badsanierung/<?= htmlspecialchars($pageFile) ?>">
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
                url('/public/assets/referenzen/banjoo1.png');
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
                    <i class="fa-solid fa-bath"></i>
                    Bad<?= htmlspecialchars($type) ?> München
                </div>

                <h1>Bad<?= htmlspecialchars($type) ?> in München modern, sauber und aus einer Hand</h1>

                <p>
                    Baubora plant und realisiert Ihre Bad<?= htmlspecialchars($type) ?> in München – von der ersten Idee
                    über die 3D-Badplanung bis zur fertigen Übergabe. Ob kleines Gäste-WC, Familienbad oder hochwertiges
                    Wellnessbad: Sie erhalten eine strukturierte Umsetzung mit klarer Kostenkontrolle.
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
                    <li><i class="fa-solid fa-check-circle"></i> Kostenlose Beratung und Bedarfsermittlung</li>
                    <li><i class="fa-solid fa-check-circle"></i> 3D-Badplanung und Materialberatung</li>
                    <li><i class="fa-solid fa-check-circle"></i> Demontage, Sanitär, Fliesen, Elektro und Malerarbeiten</li>
                    <li><i class="fa-solid fa-check-circle"></i> Moderne Dusche, Badewanne, WC, Waschtisch und Armaturen</li>
                    <li><i class="fa-solid fa-check-circle"></i> Koordination aller Gewerke durch einen Ansprechpartner</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top:0;">
        <div class="container quick-grid">
            <div class="quick-card">
                <i class="fa-solid fa-cubes"></i>
                <h3>3D-Planung</h3>
                <p>Sie sehen vorab, wie Ihr neues Bad später wirken kann.</p>
            </div>
            <div class="quick-card">
                <i class="fa-solid fa-shower"></i>
                <h3>Komplettbad</h3>
                <p>Dusche, Wanne, WC, Waschtisch, Licht, Fliesen und Böden.</p>
            </div>
            <div class="quick-card">
                <i class="fa-solid fa-euro-sign"></i>
                <h3>Festpreis</h3>
                <p>Transparente Kalkulation statt unklarer Zusatzkosten.</p>
            </div>
            <div class="quick-card">
                <i class="fa-solid fa-helmet-safety"></i>
                <h3>Bauleitung</h3>
                <p>Ein Ansprechpartner koordiniert Termine und Qualität.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container info-grid">
            <div class="info-card">
                <h3>Was gehört zur Bad<?= htmlspecialchars($type) ?>?</h3>
                <p>
                    Eine professionelle Bad<?= htmlspecialchars($type) ?> umfasst weit mehr als neue Fliesen.
                    Je nach Zustand gehören Demontage, Trockenbau, Sanitärinstallation, Abdichtung, Elektroarbeiten,
                    Fliesenverlegung, Bodenaufbau, Malerarbeiten, Beleuchtung und die Montage neuer Sanitärobjekte dazu.
                </p>
                <p>
                    Baubora achtet auf funktionale Grundrisse, langlebige Materialien, saubere Anschlüsse und ein Design,
                    das zum Alltag passt. Ziel ist ein Badezimmer, das nicht nur gut aussieht, sondern dauerhaft funktioniert.
                </p>
            </div>

            <div class="info-card">
                <h3>Für welche Projekte eignet sich Baubora?</h3>
                <p>
                    Ob altes Badezimmer, kleines Bad, Gäste-WC, barrierearme Dusche oder hochwertige Komplettlösung:
                    Baubora begleitet private Eigentümer, Vermieter und Hausverwaltungen bei der Modernisierung von Bädern.
                </p>
                <p>
                    Besonders sinnvoll ist eine strukturierte Planung, wenn mehrere Gewerke beteiligt sind. So werden
                    Abläufe, Materialien und Kosten frühzeitig abgestimmt und sauber umgesetzt.
                </p>
            </div>
        </div>
    </section>

    <section class="section" style="background:#fff;">
        <div class="container">
            <div class="title center">
                <div class="eyebrow">
                    <i class="fa-solid fa-layer-group"></i>
                    Weitere Bad-Leistungen
                </div>
                <h2>Bad sanieren, renovieren oder modernisieren</h2>
                <p>
                    Diese drei Leistungsseiten bleiben miteinander verbunden und helfen Besuchern, schnell die passende Lösung zu finden.
                </p>
            </div>

            <div class="service-grid">
                <a href="/public/leistungen/badsanierung/badsanierung.php" class="service-card">
                    <i class="fa-solid fa-hammer"></i>
                    <h3>Badsanierung</h3>
                    <p>Komplette Sanierung alter Badezimmer inklusive Rückbau, Technik, Fliesen und neuer Ausstattung.</p>
                </a>

                <a href="/public/leistungen/badsanierung/badrenovierung.php" class="service-card">
                    <i class="fa-solid fa-brush"></i>
                    <h3>Badrenovierung</h3>
                    <p>Optische und funktionale Erneuerung, wenn das Bad modernisiert, aber nicht vollständig umgebaut werden muss.</p>
                </a>

                <a href="/public/leistungen/badsanierung/badmodernisierung.php" class="service-card">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <h3>Badmodernisierung</h3>
                    <p>Moderne Dusche, neue Fliesen, bessere Beleuchtung, hochwertigere Ausstattung und zeitgemäßes Design.</p>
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
                <h2>So läuft Ihre Bad<?= htmlspecialchars($type) ?> ab</h2>
                <p>Ein sauberer Ablauf sorgt für weniger Stress und ein hochwertiges Ergebnis.</p>
            </div>

            <div class="process-grid">
                <div class="step">
                    <span>1</span>
                    <h3>Beratung</h3>
                    <p>Wünsche, Budget, Zustand und technische Möglichkeiten werden aufgenommen.</p>
                </div>
                <div class="step">
                    <span>2</span>
                    <h3>Planung</h3>
                    <p>Grundriss, Ausstattung, Materialien und 3D-Visualisierung werden erstellt.</p>
                </div>
                <div class="step">
                    <span>3</span>
                    <h3>Angebot</h3>
                    <p>Sie erhalten ein transparentes Angebot mit klarer Leistungsbeschreibung.</p>
                </div>
                <div class="step">
                    <span>4</span>
                    <h3>Umsetzung</h3>
                    <p>Demontage, Installationen, Abdichtung, Fliesen und Montage werden koordiniert.</p>
                </div>
                <div class="step">
                    <span>5</span>
                    <h3>Übergabe</h3>
                    <p>Nach Qualitätskontrolle wird das neue Bad sauber übergeben.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section dark">
        <div class="container">
            <div class="title center">
                <h2>Ihr neues Bad mit Baubora</h2>
                <p>
                    Von der Planung bis zur Ausführung erhalten Sie eine klare, moderne und professionelle Lösung.
                    Baubora verbindet Design, Handwerk und Bauleitung aus einer Hand.
                </p>
            </div>

            <div class="cta-box">
                <div>
                    <h2>Kostenlose Beratung sichern</h2>
                    <p>Starten Sie Ihre Bad<?= htmlspecialchars($type) ?> mit einer unverbindlichen Anfrage.</p>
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
                <h2>Häufige Fragen zur Bad<?= htmlspecialchars($type) ?></h2>
            </div>

            <div class="faq">
                <details open>
                    <summary>Was kostet eine Bad<?= htmlspecialchars($type) ?>?</summary>
                    <p>Die Kosten hängen von Größe, Zustand, Ausstattung, Fliesen, Sanitärtechnik und gewünschtem Standard ab. Nach einer Besichtigung kann Baubora ein transparentes Angebot erstellen.</p>
                </details>

                <details>
                    <summary>Wie lange dauert eine Badsanierung?</summary>
                    <p>Die Dauer richtet sich nach Umfang und technischen Arbeiten. Ein komplett neues Bad benötigt meist mehr Zeit als eine reine Renovierung.</p>
                </details>

                <details>
                    <summary>Kann Baubora eine 3D-Badplanung erstellen?</summary>
                    <p>Ja. Eine 3D-Visualisierung hilft dabei, Raumaufteilung, Ausstattung und Design vor der Umsetzung besser zu beurteilen.</p>
                </details>

                <details>
                    <summary>Wer koordiniert Sanitär, Fliesen und Elektro?</summary>
                    <p>Baubora koordiniert die beteiligten Gewerke, damit Planung, Ablauf und Ausführung sauber zusammenpassen.</p>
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