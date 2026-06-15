<?php
require_once(__DIR__ . '/../includes/header.php');

$serviceName = $serviceName ?? 'Wasserschaden';
$pageFile = $pageFile ?? 'wasserschaden-sanierung.php';

$type = 'Sanierung';

if (str_contains($pageFile, 'renovierung')) {
    $type = 'Renovierung';
}

if (str_contains($pageFile, 'modernisierung')) {
    $type = 'Modernisierung';
}

$pageTitle = "Wasserschaden $type in München | Baubora";
$pageDescription = "Professionelle Wasserschaden $type in München: Feuchtigkeitsschäden, Rückbau, Trocknung, Wiederaufbau, Malerarbeiten, Böden und Sanierung aus einer Hand.";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <link rel="canonical" href="https://baubora.de/leistungen/wasserschaden/<?= htmlspecialchars($pageFile) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; background: #f8fafc; line-height: 1.6; }
        a { text-decoration: none; }
        .page { width: 100%; overflow-x: hidden; }
        .section { width: 100%; padding: 70px 5%; }
        .container { width: 100%; max-width: 1320px; margin: 0 auto; }

        .hero {
            min-height: 660px;
            display: flex;
            align-items: center;
            color: #fff;
            background:
                linear-gradient(120deg, rgba(18,34,126,.94), rgba(30,58,138,.82)),
                url('/public/assets/referenzen/sanierung3.png');
            background-size: cover;
            background-position: center;
        }

        .hero-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 40px; align-items: center; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; color: #fbbf24; font-size: 13px; font-weight: 900; text-transform: uppercase; letter-spacing: .8px; margin-bottom: 18px; }
        h1 { font-size: clamp(38px, 6vw, 74px); line-height: 1.03; letter-spacing: -1.8px; margin-bottom: 24px; }
        .hero p { max-width: 760px; font-size: clamp(17px, 2vw, 22px); color: rgba(255,255,255,.92); margin-bottom: 30px; }
        .actions { display: flex; gap: 15px; flex-wrap: wrap; }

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

        .btn-primary { background: #fff; color: #12227e; box-shadow: 0 18px 40px rgba(0,0,0,.22); }
        .btn-secondary { color: #fff; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.35); }
        .btn:hover { transform: translateY(-3px); }

        .hero-card {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(12px);
            border-radius: 30px;
            padding: 30px;
        }

        .hero-card h3 { font-size: 25px; margin-bottom: 18px; }
        .check-list { list-style: none; display: grid; gap: 14px; }
        .check-list li { display: flex; gap: 12px; color: rgba(255,255,255,.94); }
        .check-list i { color: #6ee7b7; margin-top: 4px; }

        .quick-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-top: -45px; position: relative; z-index: 5; }

        .quick-card, .info-card, .service-card, .step, .faq details {
            background: #fff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 18px 45px rgba(15,23,42,.08);
        }

        .quick-card { border-radius: 24px; padding: 24px; }
        .quick-card i { color: #12227e; font-size: 28px; margin-bottom: 12px; }
        .quick-card h3 { color: #12227e; font-size: 18px; margin-bottom: 8px; }

        .title { max-width: 880px; margin-bottom: 40px; }
        .title.center { text-align: center; margin-left: auto; margin-right: auto; }
        .title h2 { color: #12227e; font-size: clamp(30px, 4vw, 52px); line-height: 1.1; margin-bottom: 16px; letter-spacing: -1px; }
        .title p { color: #4b5563; font-size: 18px; }

        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; }
        .info-card { border-radius: 28px; padding: 34px; }
        .info-card h3 { color: #12227e; font-size: 25px; margin-bottom: 14px; }
        .info-card p { color: #4b5563; margin-bottom: 14px; }

        .service-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .service-card { border-radius: 28px; padding: 30px; color: #111827; transition: .25s ease; }
        .service-card:hover { transform: translateY(-6px); box-shadow: 0 28px 60px rgba(15,23,42,.14); }
        .service-card i { width: 58px; height: 58px; border-radius: 18px; background: #eef2ff; color: #12227e; display: flex; align-items: center; justify-content: center; font-size: 26px; margin-bottom: 18px; }
        .service-card h3 { color: #12227e; font-size: 23px; margin-bottom: 10px; }
        .service-card p { color: #4b5563; }

        .process-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; }
        .step { border-radius: 24px; padding: 24px; }
        .step span { width: 42px; height: 42px; border-radius: 50%; background: #12227e; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 900; margin-bottom: 15px; }
        .step h3 { color: #12227e; font-size: 18px; margin-bottom: 8px; }

        .dark { background: linear-gradient(135deg, #12227e, #1e3a8a); color: #fff; }
        .dark .title h2, .dark .title p { color: #fff; }

        .faq { max-width: 980px; margin: 0 auto; display: grid; gap: 14px; }
        .faq details { border-radius: 20px; padding: 22px 26px; }
        .faq summary { cursor: pointer; font-size: 18px; font-weight: 900; color: #12227e; }
        .faq p { margin-top: 12px; color: #4b5563; }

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

        .cta-box h2 { color: #12227e; font-size: clamp(28px, 4vw, 44px); margin-bottom: 10px; }
        .cta-box p { color: #4b5563; font-size: 18px; }

        @media (max-width: 1100px) {
            .hero-grid, .info-grid, .cta-box { grid-template-columns: 1fr; }
            .quick-grid, .process-grid { grid-template-columns: repeat(2, 1fr); }
            .service-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 650px) {
            .section { padding: 50px 5%; }
            .hero { min-height: auto; padding: 70px 0; }
            .quick-grid { grid-template-columns: 1fr; margin-top: 0; }
            .process-grid { grid-template-columns: 1fr; }
            .hero-card, .info-card, .cta-box { padding: 24px; border-radius: 22px; }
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
                    <i class="fa-solid fa-droplet"></i>
                    Wasserschaden <?= htmlspecialchars($type) ?> München
                </div>

                <h1>Wasserschaden <?= htmlspecialchars($type) ?> in München professionell umsetzen</h1>

                <p>
                    Baubora unterstützt Sie bei Wasserschäden in München – von beschädigten Wänden,
                    Böden und Decken über Rückbau und Trocknungsvorbereitung bis zur vollständigen
                    Wiederherstellung betroffener Räume. Sie erhalten eine koordinierte Lösung aus einer Hand.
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
                    <li><i class="fa-solid fa-check-circle"></i> Prüfung betroffener Wände, Böden und Decken</li>
                    <li><i class="fa-solid fa-check-circle"></i> Rückbau beschädigter Materialien und Oberflächen</li>
                    <li><i class="fa-solid fa-check-circle"></i> Wiederaufbau mit Maler-, Boden- und Innenausbauarbeiten</li>
                    <li><i class="fa-solid fa-check-circle"></i> Unterstützung bei Feuchtigkeitsschäden und Folgeschäden</li>
                    <li><i class="fa-solid fa-check-circle"></i> Koordination aller Sanierungsarbeiten aus einer Hand</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top:0;">
        <div class="container quick-grid">
            <div class="quick-card">
                <i class="fa-solid fa-droplet"></i>
                <h3>Feuchtigkeit</h3>
                <p>Betroffene Flächen werden geprüft und bewertet.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-hammer"></i>
                <h3>Rückbau</h3>
                <p>Beschädigte Materialien werden sauber entfernt.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-wind"></i>
                <h3>Trocknung</h3>
                <p>Feuchte Bereiche werden für die Wiederherstellung vorbereitet.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-house-chimney"></i>
                <h3>Wiederaufbau</h3>
                <p>Räume werden sauber, funktional und hochwertig erneuert.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container info-grid">
            <div class="info-card">
                <h3>Was gehört zur Wasserschaden <?= htmlspecialchars($type) ?>?</h3>
                <p>
                    Ein Wasserschaden kann Wände, Böden, Decken, Putz, Fliesen, Holzbauteile und angrenzende Räume
                    betreffen. Eine professionelle Wasserschaden <?= htmlspecialchars($type) ?> umfasst die Prüfung
                    der betroffenen Bereiche, den Rückbau beschädigter Materialien und den fachgerechten Wiederaufbau.
                </p>
                <p>
                    Baubora koordiniert die notwendigen Gewerke, damit Oberflächen, Böden, Wände und Räume wieder
                    sauber, trocken und nutzbar werden.
                </p>
            </div>

            <div class="info-card">
                <h3>Warum Baubora bei Wasserschäden?</h3>
                <p>
                    Wasserschäden sollten schnell und strukturiert bearbeitet werden, damit Folgeschäden wie
                    Schimmel, beschädigte Böden oder lose Oberflächen reduziert werden.
                </p>
                <p>
                    Baubora übernimmt die Wiederherstellung mit Malerarbeiten, Bodenarbeiten, Fliesenarbeiten,
                    Trockenbau und Innenausbau koordiniert aus einer Hand.
                </p>
            </div>
        </div>
    </section>

    <section class="section" style="background:#fff;">
        <div class="container">
            <div class="title center">
                <div class="eyebrow">
                    <i class="fa-solid fa-layer-group"></i>
                    Weitere Wasserschaden-Leistungen
                </div>
                <h2>Wasserschaden sanieren, renovieren oder modernisieren</h2>
                <p>
                    Diese Leistungsseiten bleiben miteinander verbunden und helfen Besuchern,
                    schnell die passende Lösung nach einem Wasserschaden zu finden.
                </p>
            </div>

            <div class="service-grid">
                <a href="/public/leistungen/wasserschaden/wasserschaden-sanierung.php" class="service-card">
                    <i class="fa-solid fa-hammer"></i>
                    <h3>Wasserschaden Sanierung</h3>
                    <p>Fachgerechte Sanierung betroffener Bereiche nach Feuchtigkeits- und Wasserschäden.</p>
                </a>

                <a href="/public/leistungen/wasserschaden/wasserschaden-renovierung.php" class="service-card">
                    <i class="fa-solid fa-brush"></i>
                    <h3>Wasserschaden Renovierung</h3>
                    <p>Optische und funktionale Wiederherstellung beschädigter Räume und Oberflächen.</p>
                </a>

                <a href="/public/leistungen/wasserschaden/wasserschaden-modernisierung.php" class="service-card">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <h3>Wasserschaden Modernisierung</h3>
                    <p>Wiederaufbau mit modernen Materialien, Böden, Wänden und hochwertigem Innenausbau.</p>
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
                <h2>So läuft die Wasserschaden <?= htmlspecialchars($type) ?> ab</h2>
                <p>Ein strukturierter Ablauf hilft, betroffene Bereiche sauber und professionell wiederherzustellen.</p>
            </div>

            <div class="process-grid">
                <div class="step"><span>1</span><h3>Kontakt</h3><p>Sie schildern den Wasserschaden und erhalten eine erste Einschätzung.</p></div>
                <div class="step"><span>2</span><h3>Prüfung</h3><p>Betroffene Flächen, Feuchtigkeit und beschädigte Materialien werden geprüft.</p></div>
                <div class="step"><span>3</span><h3>Planung</h3><p>Rückbau, Trocknung, Wiederaufbau und Oberflächenarbeiten werden abgestimmt.</p></div>
                <div class="step"><span>4</span><h3>Ausführung</h3><p>Die notwendigen Sanierungsarbeiten werden sauber koordiniert und umgesetzt.</p></div>
                <div class="step"><span>5</span><h3>Übergabe</h3><p>Nach Qualitätskontrolle wird der Bereich wieder nutzbar übergeben.</p></div>
            </div>
        </div>
    </section>

    <section class="section dark">
        <div class="container">
            <div class="title center">
                <h2>Wasserschaden mit Baubora beheben</h2>
                <p>
                    Von Rückbau und Wiederherstellung bis zur optischen Erneuerung erhalten Sie
                    eine koordinierte und professionelle Lösung aus einer Hand.
                </p>
            </div>

            <div class="cta-box">
                <div>
                    <h2>Kostenlose Beratung sichern</h2>
                    <p>Starten Sie Ihre Wasserschaden <?= htmlspecialchars($type) ?> mit einer unverbindlichen Anfrage.</p>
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
                <h2>Häufige Fragen zu Wasserschäden</h2>
            </div>

            <div class="faq">
                <details open>
                    <summary>Was kostet eine Wasserschaden Sanierung?</summary>
                    <p>
                        Die Kosten hängen von Schadensumfang, betroffenen Flächen, Rückbau, Trocknung,
                        Materialien und Wiederaufbau ab.
                    </p>
                </details>

                <details>
                    <summary>Welche Bereiche sind nach einem Wasserschaden häufig betroffen?</summary>
                    <p>
                        Häufig betroffen sind Wände, Böden, Decken, Putz, Fliesen, Sockelleisten,
                        Dämmung und angrenzende Räume.
                    </p>
                </details>

                <details>
                    <summary>Kann Baubora betroffene Räume wiederherstellen?</summary>
                    <p>
                        Ja. Baubora kann Oberflächen, Böden, Wände, Decken und Innenausbauarbeiten
                        nach einem Wasserschaden koordinieren.
                    </p>
                </details>

                <details>
                    <summary>Warum sollte ein Wasserschaden schnell geprüft werden?</summary>
                    <p>
                        Feuchtigkeit kann zu Schimmel, Materialschäden und weiteren Folgeschäden führen.
                        Eine schnelle Prüfung und strukturierte Sanierung ist sinnvoll.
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