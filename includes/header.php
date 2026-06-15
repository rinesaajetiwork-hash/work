<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baubora - Sanierung, Badsanierung, Renovierung & Mikrozement</title>

    <link rel="shortcut icon" href="assets/favicon.ico?v=2" type="image/x-icon">
    <link rel="icon" href="assets/favicon.ico?v=2" type="image/x-icon">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="topbar">
    <div class="topbar-container">
        <a href="mailto:info@baubora.de" class="top-link">
            <i class="fa-regular fa-envelope"></i>
            info@baubora.de
        </a>

        <a href="https://wa.me/4917670320383" target="_blank" rel="noopener noreferrer" class="top-link">
            <i class="fa-brands fa-whatsapp"></i>
            0176 70320383
        </a>
    </div>
</div>

<header class="header">

    <a href="index.php" class="logo">
        <img src="/assets/Baubora-1.svg" alt="Baubora">
    </a>

    <button class="hamburger" id="hamburger" type="button" aria-label="Menü öffnen">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <nav class="navbar" id="navbar">

        <a href="/index.php" class="<?= ($current_page == 'index') ? 'active' : '' ?>">Home</a>

        <a href="/uber-uns.php" class="<?= ($current_page == 'uber-uns') ? 'active' : '' ?>">Über Uns</a>

        <div class="dropdown">
            <a href="/dienstleistungen.php" class="dropdown-toggle">
                Dienstleistungen
                <i class="fa-solid fa-chevron-down"></i>
            </a>

            <div class="dropdown-content">
                <a href="/komplettsanierung.php">Komplettsanierung</a>
                <a href="/teilsanierung.php">Teilsanierung</a>
                <a href="/schadensanierung.php">Schadensanierung</a>
                <a href="/innenausbau.php">Innenausbau</a>
                <a href="/planung-bauleitung-muenchen.php">Planung</a>
                <a href="/bad-sanierung.php">Badsanierung</a>
                <a href="/mikrozement.php">Mikrozement</a>
                   <!-- <a href="/sanierung-in-muenchen.php">Sanierung</a>
                <a href="/badsanierung-in-muenchen.php">Badsanierung</a>
                <a href="/renovierung-in-muenchen.php">Renovierung</a>
                <a href="/planung-bauleitung-muenchen.php">Planung</a>
                  <a href="/mikrozement.php">Mikrozement</a> -->

            </div>
        </div>

        <a href="/kostenrechner.php" class="<?= ($current_page == 'kostenrechner') ? 'active' : '' ?>">Kostenrechner</a>

        <a href="/referenzen.php" class="<?= ($current_page == 'referenzen') ? 'active' : '' ?>">Referenzen</a>

        <a href="/kontakt.php" class="<?= ($current_page == 'kontakt') ? 'active' : '' ?>">Kontakt</a>

        <a href="/kontakt.php" class="mobile-btn">Kostenlos Anfragen</a>

    </nav>

    <a href="/dienstleistungen.php" class="header-btn">
        JETZT KOSTENLOS ANFRAGEN
    </a>

</header>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    overflow-x: hidden;
}

.topbar {
    background: #1d2a8c;
    padding: 10px 7%;
    position: sticky;
    top: 0;
    z-index: 1002;
}

.topbar-container {
    display: flex;
    align-items: center;
    gap: 25px;
}

.top-link {
    color: #fff;
    text-decoration: none;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: .3s;
}

.top-link:hover {
    opacity: .75;
}

.header {
    background: #fff;
    padding: 14px 7%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #1d2a8c;
    position: relative;
    z-index: 1001;
}

.logo img {
    width: 230px;
    display: block;
}

.navbar {
    display: flex;
    align-items: center;
    gap: 35px;
}

.navbar a {
    text-decoration: none;
    color: #1d2a8c;
    font-size: 17px;
    font-weight: 600;
    transition: .3s;
}

.navbar a:hover,
.navbar a.active {
    color: #111d6b;
}

.dropdown {
    position: relative;
}

.dropdown-toggle {
    display: flex;
    align-items: center;
    gap: 6px;
}

.dropdown-content {
    position: absolute;
    top: 100%;
    left: 0;
    background: #fff;
    min-width: 220px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,.12);
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: .25s ease;
    z-index: 1005;
}

.dropdown:hover .dropdown-content {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-content a {
    display: block;
    padding: 14px 18px;
    font-size: 15px;
    white-space: nowrap;
}

.dropdown-content a:hover {
    background: #f1f1f1;
}

.header-btn {
    background: #1d2a8c;
    color: #fff;
    text-decoration: none;
    padding: 15px 22px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
    transition: .3s;
    white-space: nowrap;
}

.header-btn:hover {
    background: #111d6b;
}

.mobile-btn {
    display: none;
}

.hamburger {
    display: none;
    flex-direction: column;
    justify-content: center;
    gap: 5px;
    width: 42px;
    height: 42px;
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 0;
}

.hamburger span {
    width: 28px;
    height: 3px;
    background: #1d2a8c;
    border-radius: 10px;
    transition: .3s;
}

/* TABLET + MOBILE */
@media (max-width: 1480px) {
    .topbar {
        padding: 10px 5%;
    }

    .header {
        padding: 14px 5%;
        position: sticky;
        top: 0;
        background: #fff;
    }

    .logo img {
        width: 190px;
    }

    .header-btn {
        display: none;
    }

    .hamburger {
        display: flex;
        z-index: 1003;
    }

    .navbar {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: #fff;
        flex-direction: column;
        align-items: stretch;
        gap: 0;
        display: none;
        padding: 10px 0 18px;
        box-shadow: 0 12px 25px rgba(0,0,0,.10);
        border-bottom: 1px solid #e5e5e5;
        z-index: 1000;
        max-height: calc(100vh - 120px);
        overflow-y: auto;
    }

    .navbar.active {
        display: flex;
    }

    .navbar a {
        width: 100%;
        padding: 16px 25px;
        font-size: 16px;
    }

    .dropdown {
        width: 100%;
        position: relative;
    }

    .dropdown-toggle {
        justify-content: space-between;
        width: 100%;
        padding: 16px 25px;
    }

    .dropdown-content {
        position: relative;
        top: auto;
        left: auto;
        opacity: 1;
        visibility: visible;
        transform: none;
        display: none;
        box-shadow: none;
        border-radius: 0;
        width: 100%;
        background: #f7f7f7;
        transition: none;
        margin-top: 0;
        z-index: 1005;
    }

    .dropdown.active .dropdown-content {
        display: block;
    }

    .dropdown-content a {
        padding: 14px 25px 14px 45px;
        white-space: normal;
    }

    .mobile-btn {
        display: inline-flex !important;
        width: fit-content !important;
        align-self: center;
        justify-content: center;
        margin: 18px auto 5px;
        padding: 13px 24px !important;
        background: #1d2a8c;
        color: #fff !important;
        border-radius: 8px;
        font-weight: bold;
        text-align: center;
    }

    .hamburger.active span:nth-child(1) {
        transform: rotate(45deg) translate(6px, 6px);
    }

    .hamburger.active span:nth-child(2) {
        opacity: 0;
    }

    .hamburger.active span:nth-child(3) {
        transform: rotate(-45deg) translate(6px, -6px);
    }
}

/* MOBILE */
@media (max-width: 768px) {
    .topbar-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .top-link {
        font-size: 14px;
    }

    .logo img {
        width: 160px;
    }
    
    .navbar {
        max-height: calc(100vh - 100px);
    }
}

@media (max-width: 480px) {
    .navbar .mobile-btn {
        max-width: 85%;
        font-size: 14px;
        padding: 12px 20px !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hamburger = document.getElementById('hamburger');
    const navbar = document.getElementById('navbar');
    const dropdowns = document.querySelectorAll('.dropdown');

    hamburger.addEventListener('click', function () {
        hamburger.classList.toggle('active');
        navbar.classList.toggle('active');
    });

    dropdowns.forEach(function (dropdown) {
        const toggle = dropdown.querySelector('.dropdown-toggle');

        toggle.addEventListener('click', function (e) {
            if (window.innerWidth <= 1100) {
                e.preventDefault();
                dropdown.classList.toggle('active');
            }
        });
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 1100) {
            hamburger.classList.remove('active');
            navbar.classList.remove('active');

            dropdowns.forEach(function (dropdown) {
                dropdown.classList.remove('active');
            });
        }
    });
});
</script>

</body>
</html>