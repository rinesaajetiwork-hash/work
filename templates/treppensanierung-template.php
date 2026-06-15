<?php
require_once(__DIR__ . '/../includes/header.php');

$serviceName = $serviceName ?? 'Treppensanierung';
$pageFile = $pageFile ?? 'treppensanierung-sanierung.php';

$type = 'Sanierung';

if (str_contains($pageFile, 'renovierung')) {
    $type = 'Renovierung';
}

if (str_contains($pageFile, 'modernisierung')) {
    $type = 'Modernisierung';
}

$pageTitle = "Treppensanierung in München | Baubora";
$pageDescription = "Professionelle Treppensanierung in München. Treppen renovieren, modernisieren und sanieren mit Baubora.";
?>

<section class="hero-section">
    <div class="container">
        <div class="hero-content">

            <span class="subtitle">
                Baubora GmbH
            </span>

            <h1>
                Treppen<?= htmlspecialchars($type) ?> in München
            </h1>

            <p>
                Treppen gehören zu den am stärksten beanspruchten Bereichen
                eines Gebäudes. Mit einer professionellen Treppensanierung,
                Treppenrenovierung oder Treppenmodernisierung sorgen wir
                für Sicherheit, Optik und langfristigen Werterhalt.
            </p>

            <a href="/kontakt.php" class="btn-primary">
                Kostenlose Beratung
            </a>

        </div>
    </div>
</section>

<section class="service-content">
    <div class="container">

        <div class="section-title">
            <h2>
                Professionelle Treppenarbeiten
            </h2>

            <p>
                Baubora saniert und modernisiert Innen- und Außentreppen
                für Wohnhäuser, Mehrfamilienhäuser und Gewerbeobjekte.
            </p>
        </div>

        <div class="services-grid">

            <div class="service-card">
                <i class="fa-solid fa-stairs"></i>
                <h3>Treppensanierung</h3>
                <p>
                    Beschädigte Treppen werden fachgerecht instandgesetzt
                    und wieder sicher nutzbar gemacht.
                </p>
            </div>

            <div class="service-card">
                <i class="fa-solid fa-hammer"></i>
                <h3>Treppenrenovierung</h3>
                <p>
                    Optische Aufwertung bestehender Treppenanlagen
                    durch moderne Materialien und Oberflächen.
                </p>
            </div>

            <div class="service-card">
                <i class="fa-solid fa-building"></i>
                <h3>Treppenmodernisierung</h3>
                <p>
                    Anpassung älterer Treppen an moderne Anforderungen
                    hinsichtlich Design und Nutzung.
                </p>
            </div>

        </div>

    </div>
</section>

<section class="service-links">
    <div class="container">

        <div class="section-title">
            <h2>
                Weitere Leistungen
            </h2>
        </div>

        <div class="services-grid">

            <a href="/leistungen/treppensanierung/treppensanierung-sanierung.php" class="service-card">
                <h3>Treppensanierung</h3>
                <p>Schäden beseitigen und Treppen instandsetzen.</p>
            </a>

            <a href="/leistungen/treppensanierung/treppensanierung-renovierung.php" class="service-card">
                <h3>Treppenrenovierung</h3>
                <p>Optische Aufwertung und Erneuerung.</p>
            </a>

            <a href="/leistungen/treppensanierung/treppensanierung-modernisierung.php" class="service-card">
                <h3>Treppenmodernisierung</h3>
                <p>Moderne Gestaltung und nachhaltige Lösungen.</p>
            </a>

        </div>

    </div>
</section>

<section class="faq-section">
    <div class="container">

        <div class="section-title">
            <h2>
                Häufige Fragen zur Treppensanierung
            </h2>
        </div>

        <div class="faq-item">
            <h3>Wann sollte eine Treppe saniert werden?</h3>
            <p>
                Wenn Stufen beschädigt, rutschig oder optisch stark abgenutzt sind.
            </p>
        </div>

        <div class="faq-item">
            <h3>Kann eine alte Treppe modernisiert werden?</h3>
            <p>
                Ja. Viele bestehende Treppen können mit neuen Belägen,
                Geländern und Oberflächen modernisiert werden.
            </p>
        </div>

        <div class="faq-item">
            <h3>Übernimmt Baubora komplette Treppenprojekte?</h3>
            <p>
                Ja. Von der Planung bis zur fertigen Umsetzung erhalten
                Sie alle Leistungen aus einer Hand.
            </p>
        </div>

    </div>
</section>

<?php require_once(__DIR__ . '/../includes/footer.php'); ?>