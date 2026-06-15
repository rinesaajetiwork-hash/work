<?php
// kontakt.php
require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontakt | Partner für Bauprojekte in München - Baubora</title>
    
    <!-- Google Fonts & Styles -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- EmailJS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            overflow-x: hidden;
            background-color: #fff;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #002b5e, #004a99);
            color: white;
            text-align: center;
            padding: 60px 30px;
            height: 350px;
        }

        .hero h1 {
            font-size: 62px;
            margin-bottom: 15px;
            padding-top: 40px;
        }

        .hero p {
            font-size: 16px;
            max-width: 550px;
            margin: 0 auto;
            color: #a5a2a2;
        }

        /* Info Section me Foto */
        .info-section {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0;
            gap: 0;
            background: #fff;
        }

        .info-image {
            flex: 1;
            background-image: url('assets/kontakt1.webp');
            background-size: cover;
            background-position: center;
            min-height: 380px;
        }

        .info-text {
            flex: 1;
            background-color: #f5f7fa;
            padding: 40px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .info-text h2 {
            color: #002b5e;
            font-size: 36px;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .info-text .btn-primary {
            display: inline-block;
            background-color: #0056A7;
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            text-align: start;
            max-width: 400px;
            margin-top: 40px;
        }

        .info-text .btn-primary:hover {
            background-color: #003d7a;
            transform: translateY(-2px);
        }

        /* Contact Section - pa hapësirë midis divave */
        .contact-section {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0;
            gap: 0;
            background: #ffffff;
        }

        /* Ana e majtë - Formulari */
        .contact-left {
            flex: 1;
            background-color: #ffffff;
            padding: 40px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Ana e djathtë - Fotoja me tekst */
        .contact-right {
            flex: 1;
            background-image: url('assets/section4.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            min-height: 500px;
        }

        /* Mbulesa transparente */
        .contact-right::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(3, 8, 34, 0.2);
            transition: background 0.3s, border-radius 0.3s, opacity 0.3s;
            z-index: 0;
        }

        .contact-right .overlay-text {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            height: 100%;
            color: white;
            text-align: left;
            padding: 40px 35px;
        }

        .contact-right .overlay-text h5 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
            letter-spacing: 2px;
            color: #003d7a;
        }

        .contact-right .overlay-text h2 {
            font-size: 28px;
            margin-bottom: 15px;
            line-height: 1.3;
            color: #003d7a;
        }

        .contact-right .overlay-text p {
            font-size: 15px;
            line-height: 1.5;
            color: #003d7a;
        }

        /* Formulari */
        .contact-form h3 {
            color: #002b5e;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 12px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            font-family: 'Roboto', sans-serif;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #0056A7;
            outline: none;
        }

        .form-group textarea {
            resize: vertical;
        }

        .error-message {
            color: red;
            font-size: 11px;
            margin-top: 4px;
            display: block;
        }

        .btn-submit {
            background-color: #0056A7;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
            max-width: 240px;
        }

        .btn-submit:hover {
            background-color: #003d7a;
            transform: translateY(-2px);
        }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Success Message */
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            font-size: 14px;
        }

        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
            margin-right: 8px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 28px;
            }
            .hero {
                padding: 40px 20px;
            }
            
            .info-section {
                flex-direction: column;
            }
            
            .info-image {
                min-height: 250px;
            }
            
            .info-text {
                padding: 30px 25px;
            }
            
            .info-text h2 {
                font-size: 22px;
            }
            
            .contact-section {
                flex-direction: column;
            }
            
            .contact-left {
                padding: 30px 25px;
            }
            
            .contact-right {
                min-height: 350px;
            }
            
            .contact-right .overlay-text {
                padding: 30px 25px;
            }
            
            .contact-right .overlay-text h2 {
                font-size: 24px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .btn-submit {
                max-width: 100%;
            }
        }
        
        @media (min-width: 769px) and (max-width: 1024px) {
            .info-text h2 {
                font-size: 24px;
            }
            
            .contact-left {
                padding: 35px 30px;
            }
            
            .contact-right .overlay-text h2 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

<!-- Hero Section -->
<div class="hero">
    <h1>Wir freuen uns auf Sie!</h1>
    <p>Kontaktieren Sie uns heute und Sie erhalten innerhalb von 48 Stunden ein persönliches & unverbindliches Angebot.</p>
</div>
<br><br><br><br><br>

<!-- Info Section - Baubora plant, entwickelt und realisiert Projekte -->
<div class="info-section">
    <div class="info-image"></div>
    <div class="info-text">
        <h2>Baubora plant, entwickelt und realisiert Projekte im Raum MÜNCHEN und der Region</h2>
        <a href="dienstleistungen.php" class="btn-primary">Jetzt kostenlos und unverbindlich anfragen</a>
    </div>
</div>

<!-- Contact Section - Formulari në të majtë, Fotoja me tekst në të djathtë -->
<div class="contact-section">
    <div class="contact-right">
        <div class="overlay-text">
            <h5>Was ist Ihr Bauvorhaben?</h5>
            <h2>Jetzt kostenlos von einem Experten beraten lassen!</h2>
            <p>Wenn Sie sich für uns entscheiden, steigen wir sofort in Ihr Bauvorhaben ein. Schnell & zuverlässig!</p>
        </div>
    </div>
    <div class="contact-left">
        <div class="contact-form">
            <h3>Kontaktieren Sie uns noch heute</h3>
            
            <div id="successMessage" style="display: none;" class="success-message">
                <i class="fas fa-check-circle"></i> Vielen Dank für Ihre Nachricht! Wir haben Ihnen eine Bestätigungs-E-Mail gesendet. Wir werden uns schnellstmöglich bei Ihnen melden.
            </div>
            
            <div id="errorMessage" style="display: none;" class="error-message" style="margin-bottom: 15px; background: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px;"></div>
            
            <form id="contactForm">
                <div class="form-row">
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text" id="name" name="name" placeholder="Nachname">
                        <span class="error-message" id="error-name"></span>
                    </div>
                    <div class="form-group">
                        <label>Vorname *</label>
                        <input type="text" id="vorname" name="vorname" placeholder="Vorname">
                        <span class="error-message" id="error-vorname"></span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" id="email" name="email" placeholder="Ihre E-Mail-Adresse">
                    <span class="error-message" id="error-email"></span>
                </div>
                
                <div class="form-group">
                    <label>Telefonnummer</label>
                    <input type="tel" id="telefon" name="telefon" placeholder="Ihre Telefonnummer">
                    <span class="error-message" id="error-telefon"></span>
                </div>
                
                <div class="form-group">
                    <label>Ihre Nachricht *</label>
                    <textarea id="nachricht" name="nachricht" rows="4" placeholder="Ihre Nachricht"></textarea>
                    <span class="error-message" id="error-nachricht"></span>
                </div>
                
                <button type="submit" class="btn-submit" id="submitBtn">Nachricht absenden →</button>
            </form>
        </div>
    </div>
</div>
<br><br><br><br><br>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // EmailJS Configuration - KONFIGURIMI I SAKTË
    emailjs.init("23ZJxLf6Q6vHMwEuH");
    
    const contactForm = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    const successMessage = document.getElementById('successMessage');
    const errorMessage = document.getElementById('errorMessage');
    
    // Hide success/error messages initially
    if (successMessage) successMessage.style.display = 'none';
    if (errorMessage) errorMessage.style.display = 'none';
    
    // Clear error function
    function clearError(fieldId) {
        const errorSpan = document.getElementById(`error-${fieldId}`);
        if (errorSpan) {
            errorSpan.textContent = '';
        }
        const input = document.getElementById(fieldId);
        if (input) {
            input.style.borderColor = '#ddd';
        }
    }
    
    // Set error function
    function setError(fieldId, message) {
        const errorSpan = document.getElementById(`error-${fieldId}`);
        if (errorSpan) {
            errorSpan.textContent = message;
        }
        const input = document.getElementById(fieldId);
        if (input) {
            input.style.borderColor = 'red';
        }
    }
    
    // Validate form
    function validateForm() {
        let isValid = true;
        
        const name = document.getElementById('name')?.value.trim() || '';
        const vorname = document.getElementById('vorname')?.value.trim() || '';
        const email = document.getElementById('email')?.value.trim() || '';
        const telefon = document.getElementById('telefon')?.value.trim() || '';
        const nachricht = document.getElementById('nachricht')?.value.trim() || '';
        
        // Clear all errors
        ['name', 'vorname', 'email', 'nachricht'].forEach(field => clearError(field));
        
        // Validate name
        if (!name) {
            setError('name', 'Bitte geben Sie Ihren Nachnamen ein.');
            isValid = false;
        }
        
        // Validate vorname
        if (!vorname) {
            setError('vorname', 'Bitte geben Sie Ihren Vornamen ein.');
            isValid = false;
        }
        
        // Validate email
        if (!email) {
            setError('email', 'Bitte geben Sie Ihre E-Mail-Adresse ein.');
            isValid = false;
        } else {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                setError('email', 'Bitte geben Sie eine gültige E-Mail-Adresse ein.');
                isValid = false;
            }
        }
        
        // Validate nachricht
        if (!nachricht) {
            setError('nachricht', 'Bitte geben Sie Ihre Nachricht ein.');
            isValid = false;
        }
        
        return isValid;
    }
    
    // Send email via EmailJS
    async function sendEmailViaEmailJS(formData) {
        // Generate unique reference number
        const referenceNumber = 'KONTAKT-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
        const currentDate = new Date().toLocaleDateString('de-DE', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
        
        // Prepare data for ADMIN email
        const adminTemplateParams = {
            anrede: '-',
            vorname: formData.vorname,
            nachname: formData.name,
            email: formData.email,
            telefon: formData.telefon || '-',
            plz: '-',
            firma: '-',
            kontaktmethode: 'Kontaktformular',
            step1_art: 'Kontaktanfrage',
            step1_beschreibung: formData.nachricht,
            step2_leistungen: '-',
            step3_flaeche: '-',
            step4_ausfuehrung: '-',
            step5_eigentuemer: '-',
            step5_beschreibung: '-',
            step6_versicherungsfall: '-',
            step7_zusatzinfo: '-',
            step7_beschreibung: '-',
            step8_auftragsbeginn: '-',
            timestamp: new Date().toLocaleString('de-DE'),
            reference_number: referenceNumber,
            seite: 'Kontaktseite'
        };
        
        // Prepare data for AUTO-REPLY email to customer
        const autoReplyParams = {
            to_email: formData.email,
            vorname: formData.vorname,
            nachname: formData.name,
            reference_number: referenceNumber,
            current_date: currentDate
        };
        
        try {
            // 1. Send email to ADMIN
            const adminResult = await emailjs.send('service_rmuhw26', 'template_baubora_anfrage', adminTemplateParams);
            console.log('Admin email sent successfully:', adminResult);
            
            // 2. Send AUTO-REPLY to CUSTOMER
            const autoReplyResult = await emailjs.send('service_rmuhw26', 'template_autoreply_baubo', autoReplyParams);
            console.log('Auto-reply email sent successfully to:', formData.email);
            
            return { success: true };
            
        } catch(error) {
            console.error('EmailJS Error Details:', error);
            return { 
                success: false, 
                error: error,
                message: error.text || 'Unknown error occurred'
            };
        }
    }
    
    // Submit handler
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Hide previous messages
            if (successMessage) successMessage.style.display = 'none';
            if (errorMessage) errorMessage.style.display = 'none';
            
            // Validate form
            if (!validateForm()) {
                return;
            }
            
            // Get form data
            const formData = {
                name: document.getElementById('name')?.value.trim() || '',
                vorname: document.getElementById('vorname')?.value.trim() || '',
                email: document.getElementById('email')?.value.trim() || '',
                telefon: document.getElementById('telefon')?.value.trim() || '',
                nachricht: document.getElementById('nachricht')?.value.trim() || ''
            };
            
            // Disable submit button and show loading state
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Wird gesendet...';
            }
            
            const result = await sendEmailViaEmailJS(formData);
            
            if (result.success) {
                // Show success message
                if (successMessage) {
                    successMessage.style.display = 'block';
                }
                
                // Clear form
                contactForm.reset();
                
                // Hide error message if visible
                if (errorMessage) errorMessage.style.display = 'none';
                
                // Scroll to success message
                setTimeout(() => {
                    successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 100);
                
            } else {
                // Show error message
                if (errorMessage) {
                    let errorText = 'Fehler beim Senden: ';
                    if (result.error?.status === 412) {
                        errorText += 'Authentifizierungsfehler. Bitte versuchen Sie es später erneut.';
                    } else if (result.error?.status === 404) {
                        errorText += 'Service nicht gefunden. Bitte kontaktieren Sie uns telefonisch.';
                    } else {
                        errorText += result.message || 'Bitte versuchen Sie es später erneut.';
                    }
                    errorMessage.textContent = errorText;
                    errorMessage.style.display = 'block';
                    errorMessage.style.backgroundColor = '#f8d7da';
                    errorMessage.style.color = '#721c24';
                    errorMessage.style.padding = '12px';
                    errorMessage.style.borderRadius = '6px';
                    errorMessage.style.marginBottom = '15px';
                }
            }
            
            // Re-enable submit button
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Nachricht absenden →';
            }
        });
    }
    
    // Real-time validation on input
    const nameInput = document.getElementById('name');
    const vornameInput = document.getElementById('vorname');
    const emailInput = document.getElementById('email');
    const nachrichtInput = document.getElementById('nachricht');
    
    if (nameInput) nameInput.addEventListener('input', () => clearError('name'));
    if (vornameInput) vornameInput.addEventListener('input', () => clearError('vorname'));
    if (emailInput) emailInput.addEventListener('input', () => clearError('email'));
    if (nachrichtInput) nachrichtInput.addEventListener('input', () => clearError('nachricht'));
});
</script>

</body>
</html>

<?php
// kontakt.php
require_once 'includes/footer.php';
?>