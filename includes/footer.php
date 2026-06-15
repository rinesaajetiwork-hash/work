<?php
// includes/footer.php
?>
<footer class="footer">

    <div class="footer-top">

        <!-- LOGO -->
        <div class="footer-logo">
            <img src="/assets/logo.svg" alt="Baubora Logo">
        </div>

        <!-- SOCIAL -->
        <div class="footer-social">
            <a href="https://www.facebook.com/Baubora/" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.instagram.com/baubora_de/" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
            <a href="https://x.com/Baubora_de" target="_blank" rel="noopener noreferrer"><i class="fab fa-x-twitter"></i></a>
            <a href="https://www.linkedin.com/company/baubora/" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
            <a href="https://www.youtube.com/channel/UCxQHdvNfOHOCASZmPK51Yag" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
            <a href="https://www.pinterest.com/" target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest-p"></i></a>
        </div>

    </div>

    <div class="footer-content">

        <!-- Adresse - Hapet në Google Maps -->
        <div class="footer-box">
            <h3><i class="fa-regular fa-map"></i> Adresse</h3>
            <a href="https://www.google.com/maps?q=Bäckerstr.+14b,+81241+München" target="_blank" rel="noopener noreferrer" class="address-link">
                <p>Bäckerstr. 14b, 81241 München</p>
            </a>
            <br>
            <h3><i class="fa-regular fa-envelope"></i> Kontaktieren Sie uns</h3>
            
            <a href="mailto:info@baubora.de?subject=Anfrage%20von%20Ihrer%20Website&body=Hallo%20Baubora%20Team," class="contact-link">
                <p><i class="fa-regular fa-envelope"></i> info@baubora.de</p>
            </a>
            
            <a href="https://wa.me/4917670320383?text=Hallo%20Baubora%20Team%2C%20ich%20habe%20eine%20Frage%20zu%20Ihren%20Dienstleistungen." target="_blank" rel="noopener noreferrer" class="link">
                <p><i class="fa-solid fa-phone"></i> 0176 70320383</p>
            </a>
           
            <a href="https://wa.me/498944439536?text=Hallo%20Baubora%20Team%2C%20ich%20habe%20eine%20Frage%20zu%20Ihren%20Dienstleistungen." target="_blank" rel="noopener noreferrer" class="link">
                <p><i class="fa-solid fa-phone"></i> 08944439536</p>
            </a>
        </div>

        <!-- Zeiten -->
        <div class="footer-box">
            <h3><i class="fa-regular fa-clock"></i> Geschäftszeiten</h3>
            <p>Montag: 08:00–17:00</p>
            <p>Dienstag: 08:00–17:00</p>
            <p>Mittwoch: 08:00–17:00</p>
            <p>Donnerstag: 08:00–17:00</p>
            <p>Freitag: 08:00–17:00</p>
            <p>Samstag: 09:00–14:00</p>
            <p>Sonntag: Geschlossen</p>
        </div>

        <!-- Links (Navigation) -->
        <div class="footer-box links">
            <h3><i class="fa-regular fa-compass"></i> Navigation</h3>
            
            <a href="/index.php">Home</a>
            <a href="/uber-uns.php">Über Uns</a>
            
            <a href="/dienstleistungen.php">Dienstleistungen in München</a>
            
            <!-- Nënfaqet me emra të plotë për SEO -->
            <a href="/sanierung-in-muenchen.php" class="sub-link">Sanierung in München</a>
            <a href="/badsanierung-in-muenchen.php" class="sub-link">Badsanierung in München</a>
            <a href="/renovierung-in-muenchen.php" class="sub-link">Renovierung in München</a>
            <a href="/planung-bauleitung-muenchen.php" class="sub-link">Planung & Bauleitung in München</a>
            
            <a href="/mikrozement.php" class="highlight-link">Mikrozement in München</a>
          <a href="/kostenrechner.php" class="highlight-link">Kostenrechner</a>
          
            <a href="/referenzen.php">Referenzen</a>
            <a href="/kontakt.php">Kontakt</a>
        </div>

    </div>

    <!-- BOTTOM SECTION - Copyright & Legal Links (në qendër) -->
    <div class="footer-bottom">
        <div class="copyright">
            <p>© 2026 Baubora GmbH</p>
            <p>Alle Rechte vorbehalten</p>
        </div>
        <div class="legal-links">
            <a href="/impressum.php">Impressum</a>
            <span class="separator">|</span>
            <a href="/datenschutz.php">Datenschutz</a>
        </div>
    </div>

</footer>

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

.footer{
    background:#07167a;
    color:#fff;
    width:100%;
    overflow-x:hidden;
}

/* TOP */
.footer-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid rgba(255,255,255,0.15);
    padding:35px 8%;
    margin-bottom:0;
    flex-wrap:wrap;
    gap:20px;
    background-color:rgba(3, 8, 34, 0.15);
}

.footer-logo img{
    width:240px;
    height:auto;
}

/* SOCIAL */
.footer-social{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

.footer-social a{
    width:38px;
    height:38px;
    border-radius:50%;
    border:2px solid #fff;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    text-decoration:none;
    transition:0.3s;
}

.footer-social a:hover{
    background:#fff;
    color:#07167a;
    transform:translateY(-3px);
}

/* CONTENT */
.footer-content{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:40px;
    padding:50px 8% 40px;
}

.footer-box h3{
    margin-bottom:20px;
    font-size:20px;
    font-weight:600;
    position:relative;
    display:inline-block;
    color:white;
}

.footer-box h3 i {
    margin-right:10px;
}

.footer-box p{
    margin-bottom:12px;
    line-height:1.7;
    color:#f1f1f1;
    font-size:15px;
}

/* Address & Contact Links */
.address-link,
.contact-link,
.link {
    text-decoration: none;
    display: block;
    transition: 0.3s;
}

.address-link:hover,
.contact-link:hover,
.link:hover {
    opacity: 0.8;
    transform: translateX(5px);
}

.address-link p,
.contact-link p,
.link p {
    margin-bottom:8px;
    display:inline-block;
}

.link {
    margin-bottom:8px;
}

.link i {
    width:25px;
}

/* Phone number specific */
.link p i,
.contact-link p i {
    margin-right:8px;
}

.footer-box.links{
    display:flex;
    flex-direction:column;
    gap:14px;
    text-align: left;
}

/* Stili per lidhjet e navigimit */
.footer-box.links a{
    color:#fff;
    text-decoration:none;
    transition:0.3s;
    text-align: left;
    font-size:15px;
    display:inline-block;
    width:fit-content;
}

.footer-box.links a.sub-link {
    font-size: 14px;
    opacity: 0.9;
    margin-left: 15px;
    position: relative;
}

.footer-box.links a.sub-link::before {
    content: "›";
    position: absolute;
    left: -12px;
    top: 0;
}

.footer-box.links a.highlight-link {
    color: #FFD700;
    font-weight: 600;
    margin-top: 5px;
}

.footer-box.links a:hover{
    opacity:0.7;
    transform:translateX(8px);
}

/* ========== BOTTOM SECTION - NË QENDËR ========== */
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.15);
    padding: 30px 8% 35px;
    text-align: center;
    background-color: rgba(3, 8, 34, 0.1);
}

.copyright {
    margin-bottom: 15px;
}

.copyright p {
    font-size: 14px;
    opacity: 0.8;
    line-height: 1.5;
}

.legal-links {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.legal-links a {
    color: #fff;
    text-decoration: none;
    font-size: 14px;
    opacity: 0.8;
    transition: 0.3s;
}

.legal-links a:hover {
    opacity: 1;
    text-decoration: underline;
}

.legal-links .separator {
    opacity: 0.5;
}

/* ========== RESPONSIVE DESIGN ========== */

/* TABLET (768px - 1024px) */
@media(min-width:768px) and (max-width:1024px){
    .footer-top {
        padding:30px 6%;
        flex-direction:row;
        justify-content:space-between;
    }
    
    .footer-logo img {
        width:200px;
    }
    
    .footer-content {
        padding:40px 6% 30px;
        gap:30px;
        grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    }
    
    .footer-box h3 {
        font-size:18px;
        margin-bottom:18px;
    }
    
    .footer-box p {
        font-size:14px;
    }
    
    .footer-social {
        gap:10px;
    }
    
    .footer-social a {
        width:35px;
        height:35px;
    }
    
    .footer-box.links a {
        font-size:14px;
    }
    
    .footer-bottom {
        padding: 25px 6% 30px;
    }
    
    .copyright p {
        font-size:13px;
    }
    
    .legal-links a {
        font-size:13px;
    }
}

/* MOBILE (up to 767px) */
@media(max-width:767px){
    .footer {
        padding-bottom:0;
    }
    
    .footer-top {
        flex-direction:column;
        align-items:center;
        text-align:center;
        padding:30px 5%;
        gap:25px;
    }
    
    .footer-logo img {
        width:180px;
    }
    
    .footer-social {
        justify-content:center;
        gap:12px;
    }
    
    .footer-social a {
        width:40px;
        height:40px;
    }
    
    .footer-content {
        grid-template-columns:1fr;
        gap:35px;
        padding:35px 5% 25px;
        text-align:center;
    }
    
    .footer-box {
        text-align:center;
    }
    
    .footer-box h3 {
        font-size:18px;
        margin-bottom:15px;
        display:block;
        text-align:center;
    }
    
    .footer-box p {
        font-size:14px;
        text-align:center;
    }
    
    .address-link,
    .contact-link,
    .link {
        text-align:center;
    }
    
    .address-link:hover,
    .contact-link:hover,
    .link:hover {
        transform:translateX(0);
    }
    
    .footer-box.links {
        align-items:center;
        text-align:center;
    }
    
    .footer-box.links a {
        text-align:center;
        width:auto;
    }
    
    .footer-box.links a.sub-link {
        margin-left: 0;
    }
    .footer-box.links a.sub-link::before {
        display: none;
    }
    
    .footer-box.links a:hover {
        transform:translateX(0);
        opacity:0.7;
    }
    
    .footer-bottom {
        padding: 25px 5% 30px;
    }
    
    .copyright p {
        font-size:12px;
    }
    
    .legal-links {
        gap: 6px;
    }
    
    .legal-links a {
        font-size:12px;
    }
    
    .link p i,
    .contact-link p i {
        margin-right:6px;
    }
}

/* SMALL MOBILE (up to 480px) */
@media(max-width:480px){
    .footer-top {
        padding:25px 4%;
    }
    
    .footer-logo img {
        width:150px;
    }
    
    .footer-social {
        gap:8px;
    }
    
    .footer-social a {
        width:35px;
        height:35px;
    }
    
    .footer-content {
        padding:30px 4% 20px;
        gap:30px;
    }
    
    .footer-box h3 {
        font-size:17px;
        margin-bottom:12px;
    }
    
    .footer-box p {
        font-size:13px;
        margin-bottom:10px;
        word-break:break-word;
    }
    
    .footer-box.links {
        gap:12px;
    }
    
    .footer-box.links a {
        font-size:13px;
    }
    
    .footer-bottom {
        padding: 20px 4% 25px;
    }
    
    .copyright {
        margin-bottom: 12px;
    }
    
    .copyright p {
        font-size:11px;
        margin-bottom:3px;
    }
    
    .legal-links a {
        font-size:11px;
    }
    
    .link, .contact-link, .address-link {
        padding:5px 0;
    }
}

/* LARGE DESKTOP (1200px+) */
@media(min-width:1200px){
    .footer-content {
        padding:60px 10% 50px;
        gap:50px;
    }
    
    .footer-top {
        padding:40px 10%;
    }
    
    .footer-bottom {
        padding: 35px 10% 40px;
    }
    
    .footer-box h3 {
        font-size:22px;
    }
    
    .footer-box p {
        font-size:16px;
    }
}

/* Fix for very large screens */
@media(min-width:1600px){
    .footer-content {
        padding:70px 15% 60px;
    }
    
    .footer-top {
        padding:45px 15%;
    }
    
    .footer-bottom {
        padding: 40px 15% 45px;
    }
}

/* Print styles */
@media print {
    .footer {
        background: #eee;
        color: #000;
    }
    
    .footer-social a {
        border-color: #000;
        color: #000;
    }
    
    .address-link, .contact-link, .link {
        text-decoration: underline;
    }
}

/* Accessibility - reduced motion */
@media (prefers-reduced-motion: reduce) {
    .footer-social a,
    .address-link,
    .contact-link,
    .link,
    .footer-box.links a {
        transition: none;
    }
    
    .footer-social a:hover,
    .address-link:hover,
    .contact-link:hover,
    .link:hover,
    .footer-box.links a:hover {
        transform: none;
    }
}

/* Hover effects only on devices that support hover */
@media (hover: hover) {
    .footer-social a:hover {
        transform: translateY(-3px);
    }
}
</style>