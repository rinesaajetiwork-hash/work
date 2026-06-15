<?php
require_once(__DIR__ . '/../includes/header.php');

$serviceName = $serviceName ?? 'Sanitärarbeiten';
$pageFile = $pageFile ?? 'sanitaerarbeiten-sanierung.php';

$type = 'Sanierung';

if (str_contains($pageFile, 'renovierung')) {
    $type = 'Renovierung';
}

if (str_contains($pageFile, 'modernisierung')) {
    $type = 'Modernisierung';
}

$pageTitle = "Sanitärarbeiten $type in München | Baubora";
$pageDescription = "Professionelle Sanitärarbeiten in München: Bad, Dusche, WC, Waschtisch, Anschlüsse, Leitungen und Modernisierung aus einer Hand.";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <link rel="canonical" href="https://baubora.de/leistungen/sanitaerarbeiten/<?= htmlspecialchars($pageFile) ?>">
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
                url('/public/assets/referenzen/banjoo2.png');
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
                    <i class="fa-solid fa-faucet"></i>
                    Sanitärarbeiten <?= htmlspecialchars($type) ?> München
                </div>

                <h1>Sanitärarbeiten in München professionell aus einer Hand</h1>

                <p>
                    Baubora realisiert professionelle Sanitärarbeiten in München – von Anschlüssen,
                    Dusche, WC und Waschtisch bis zur vollständigen Badmodernisierung.
                    Sie erhalten eine saubere, koordinierte und hochwertige Lösung für Bad, Küche und Innenausbau.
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
                    <li><i class="fa-solid fa-check-circle"></i> Sanitärinstallation für Bad und Küche</li>
                    <li><i class="fa-solid fa-check-circle"></i> Dusche, WC, Waschtisch, Armaturen und Anschlüsse</li>
                    <li><i class="fa-solid fa-check-circle"></i> Modernisierung bestehender Sanitärbereiche</li>
                    <li><i class="fa-solid fa-check-circle"></i> Koordination mit Fliesen-, Maler- und Bodenarbeiten</li>
                    <li><i class="fa-solid fa-check-circle"></i> Saubere Umsetzung im Rahmen von Sanierung und Innenausbau</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top:0;">
        <div class="container quick-grid">
            <div class="quick-card">
                <i class="fa-solid fa-shower"></i>
                <h3>Dusche</h3>
                <p>Moderne Duschlösungen, Anschlüsse und Badtechnik.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-toilet"></i>
                <h3>WC</h3>
                <p>Sanitärobjekte fachgerecht montieren und modernisieren.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-sink"></i>
                <h3>Waschtisch</h3>
                <p>Waschtisch, Armaturen und Anschlüsse sauber umsetzen.</p>
            </div>

            <div class="quick-card">
                <i class="fa-solid fa-bath"></i>
                <h3>Bad</h3>
                <p>Sanitärarbeiten als Teil einer kompletten Badsanierung.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container info-grid">
            <div class="info-card">
                <h3>Was gehört zu professionellen Sanitärarbeiten?</h3>
                <p>
                    Professionelle Sanitärarbeiten umfassen die Planung und Umsetzung von Wasseranschlüssen,
                    Sanitärobjekten, Armaturen, Duschen, Badewannen, WCs und Waschtischen.
                    Besonders im Bad müssen Sanitär, Abdichtung, Fliesen und Innenausbau sauber zusammenspielen.
                </p>
                <p>
                    Baubora koordiniert Sanitärarbeiten im Rahmen von Sanierung, Renovierung und Modernisierung,
                    damit Technik, Funktion und Design zuverlässig zusammenpassen.
                </p>
            </div>

            <div class="info-card">
                <h3>Warum Baubora für Sanitärarbeiten?</h3>
                <p>
                    Sanitärarbeiten sind ein zentraler Bestandteil moderner Badezimmer und Küchen.
                    Baubora achtet auf funktionale Planung, saubere Anschlüsse, passende Ausstattung
                    und eine hochwertige Gesamtumsetzung.
                </p>
                <p>
                    Von der einzelnen Modernisierung bis zur kompletten Badsanierung erhalten Sie
                    Beratung, Planung und Ausführung koordiniert aus einer Hand.
                </p>
            </div>
        </div>
    </section>

    <section class="section" style="background:#fff;">
        <div class="container">
            <div class="title center">
                <div class="eyebrow">
                    <i class="fa-solid fa-layer-group"></i>
                    Weitere Sanitär-Leistungen
                </div>
                <h2>Sanitärarbeiten sanieren, renovieren oder modernisieren</h2>
                <p>
                    Diese Leistungsseiten bleiben miteinander verbunden und helfen Besuchern,
                    schnell die passende Lösung für ihre Sanitärarbeiten zu finden.
                </p>
            </div>

            <div class="service-grid">
                <a href="/public/leistungen/sanitaerarbeiten/sanitaerarbeiten-sanierung.php" class="service-card">
                    <i class="fa-solid fa-hammer"></i>
                    <h3>Sanitärarbeiten Sanierung</h3>
                    <p>Erneuerung beschädigter oder veralteter Sanitärbereiche im Bad oder Innenausbau.</p>
                </a>

                <a href="/public/leistungen/sanitaerarbeiten/sanitaerarbeiten-renovierung.php" class="service-card">
                    <i class="fa-solid fa-brush"></i>
                    <h3>Sanitärarbeiten Renovierung</h3>
                    <p>Optische und funktionale Aufwertung bestehender Sanitärbereiche.</p>
                </a>

                <a href="/public/leistungen/sanitaerarbeiten/sanitaerarbeiten-modernisierung.php" class="service-card">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <h3>Sanitärarbeiten Modernisierung</h3>
                    <p>Moderne Sanitärlösungen für Dusche, WC, Waschtisch, Armaturen und Badtechnik.</p>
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
                <h2>So laufen Ihre Sanitärarbeiten ab</h2>
                <p>Ein sauberer Ablauf sorgt für funktionale Technik und ein hochwertiges Ergebnis.</p>
            </div>

            <div class="process-grid">
                <div class="step"><span>1</span><h3>Beratung</h3><p>Wünsche, Bestand, Badgröße und technische Möglichkeiten werden besprochen.</p></div>
                <div class="step"><span>2</span><h3>Planung</h3><p>Anschlüsse, Sanitärobjekte, Ausstattung und Ablauf werden abgestimmt.</p></div>
                <div class="step"><span>3</span><h3>Auswahl</h3><p>Dusche, WC, Waschtisch, Armaturen und Materialien werden festgelegt.</p></div>
                <div class="step"><span>4</span><h3>Umsetzung</h3><p>Sanitärarbeiten werden mit Fliesen, Abdichtung und Innenausbau koordiniert.</p></div>
                <div class="step"><span>5</span><h3>Übergabe</h3><p>Nach Kontrolle wird der Sanitärbereich sauber übergeben.</p></div>
            </div>
        </div>
    </section>

    <section class="section dark">
        <div class="container">
            <div class="title center">
                <h2>Moderne Sanitärarbeiten mit Baubora</h2>
                <p>
                    Von der Beratung über Anschlüsse und Ausstattung bis zur fertigen Umsetzung
                    erhalten Sie eine professionelle und koordinierte Lösung aus einer Hand.
                </p>
            </div>

            <div class="cta-box">
                <div>
                    <h2>Kostenlose Beratung sichern</h2>
                    <p>Starten Sie Ihre Sanitärarbeiten mit einer unverbindlichen Anfrage.</p>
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
                <h2>Häufige Fragen zu Sanitärarbeiten</h2>
            </div>

            <div class="faq">
                <details open>
                    <summary>Was kosten professionelle Sanitärarbeiten?</summary>
                    <p>
                        Die Kosten hängen von Umfang, Sanitärobjekten, Anschlüssen, Badgröße,
                        Materialauswahl und notwendigen Begleitarbeiten ab.
                    </p>
                </details>

                <details>
                    <summary>Übernimmt Baubora komplette Badsanierungen?</summary>
                    <p>
                        Ja. Sanitärarbeiten können mit Fliesenarbeiten, Abdichtung, Malerarbeiten,
                        Bodenarbeiten und Innenausbau koordiniert werden.
                    </p>
                </details>

                <details>
                    <summary>Können alte Sanitärobjekte ersetzt werden?</summary>
                    <p>
                        Ja. Dusche, WC, Waschtisch, Armaturen und weitere Elemente können modernisiert
                        oder ausgetauscht werden.
                    </p>
                </details>

                <details>
                    <summary>Warum ist gute Planung bei Sanitärarbeiten wichtig?</summary>
                    <p>
                        Anschlüsse, Abdichtung, Fliesen und Raumaufteilung müssen zusammenpassen,
                        damit das Bad später funktional und langlebig ist.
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