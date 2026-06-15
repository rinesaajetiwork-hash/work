<?php
// modernisierungscheck-embed.php - Kalkulator i pastër për modal
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .calculator-embed {
            font-family: 'Inter', sans-serif;
            background: #fff;
            padding: 30px;
            border-radius: 32px;
        }

        .badge {
            display: inline-block;
            background: #e7f1ff;
            color: #0d6efd;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .calc-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .calc-header h1 {
            font-size: 1.8rem;
            color: #1a2a3a;
            margin-bottom: 8px;
        }

        .calc-header p {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .progress-wrapper {
            margin-bottom: 40px;
        }

        .steps-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .step-dot {
            flex: 1;
            text-align: center;
            font-size: 0.7rem;
            color: #adb5bd;
            font-weight: 500;
        }

        .step-dot.active {
            color: #0d6efd;
        }

        .step-dot.completed {
            color: #28a745;
        }

        .step-dot .step-number {
            display: inline-block;
            width: 28px;
            height: 28px;
            background: #e9ecef;
            border-radius: 50%;
            line-height: 28px;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .step-dot.active .step-number {
            background: #0d6efd;
            color: #fff;
        }

        .step-dot.completed .step-number {
            background: #28a745;
            color: #fff;
        }

        .progress-bar-custom {
            height: 6px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill-custom {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #0d6efd, #0b5ed7);
            transition: width 0.4s ease;
        }

        .calc-step {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .calc-step.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(15px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .calc-step h2 {
            font-size: 1.5rem;
            color: #1a2a3a;
            margin-bottom: 8px;
        }

        .step-subtitle {
            color: #6c757d;
            margin-bottom: 24px;
            font-size: 0.85rem;
        }

        .option-card {
            border: 2px solid #e9ecef;
            border-radius: 16px;
            padding: 18px 24px;
            margin: 12px 0;
            cursor: pointer;
            transition: all 0.25s ease;
            background: #fff;
        }

        .option-card:hover {
            border-color: #0d6efd;
            background: #f8faff;
            transform: translateX(5px);
        }

        .option-card.selected {
            border-color: #0d6efd;
            background: linear-gradient(135deg, #e7f1ff, #f8faff);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.12);
        }

        .card-title {
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-desc {
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 6px;
            margin-left: 28px;
        }

        .input-field {
            margin: 20px 0;
        }

        .input-field label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            color: #1a2a3a;
            font-size: 0.9rem;
        }

        .input-field input,
        .input-field select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
        }

        .input-field input:focus,
        .input-field select:focus {
            outline: none;
            border-color: #0d6efd;
        }

        .btn-custom {
            background: #0d6efd;
            color: #fff;
            border: none;
            padding: 14px 32px;
            border-radius: 40px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-custom:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }

        .btn-secondary-custom {
            background: #6c757d;
        }

        .btn-secondary-custom:hover {
            background: #5a6268;
        }

        .button-group-custom {
            display: flex;
            justify-content: space-between;
            margin-top: 32px;
        }

        .result-box {
            text-align: center;
            padding: 20px;
        }

        .result-price {
            font-size: 56px;
            font-weight: 700;
            color: #0d6efd;
            margin: 20px 0;
        }

        .result-price small {
            font-size: 18px;
            font-weight: 400;
            color: #6c757d;
        }

        .checkmark-large {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #fff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .error-msg {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 6px;
        }

        .success-msg {
            background: #d4edda;
            color: #155724;
            padding: 14px;
            border-radius: 12px;
            margin-top: 20px;
            display: none;
        }

        @media (max-width: 640px) {
            .calculator-embed { padding: 20px; }
            .result-price { font-size: 36px; }
            .option-card { padding: 14px 18px; }
            .step-dot .step-number { width: 24px; height: 24px; line-height: 24px; font-size: 10px; }
            .step-dot { font-size: 0.6rem; }
        }
    </style>
</head>
<body>
<div class="calculator-embed">
    <div class="calc-header">
        <div class="badge">🏆 Kostenlos & unverbindlich</div>
        <h1>🏠 ModernisierungsCheck</h1>
        <p>Finden Sie heraus, welche Modernisierung sich für Ihr Haus lohnt</p>
    </div>

    <div class="progress-wrapper">
        <div class="steps-indicator">
            <div class="step-dot" id="step1Dot"><span class="step-number">1</span><br>Immobilie</div>
            <div class="step-dot" id="step2Dot"><span class="step-number">2</span><br>Maßnahme</div>
            <div class="step-dot" id="step3Dot"><span class="step-number">3</span><br>Daten</div>
            <div class="step-dot" id="step4Dot"><span class="step-number">4</span><br>Kontakt</div>
            <div class="step-dot" id="step5Dot"><span class="step-number">5</span><br>Ergebnis</div>
        </div>
        <div class="progress-bar-custom"><div class="progress-fill-custom" id="progressFill"></div></div>
    </div>

    <!-- Step 1 -->
    <div class="calc-step active" id="calcStep1">
        <h2>🏠 Welcher Immobilientyp?</h2>
        <div class="step-subtitle">Die Art Ihrer Immobilie beeinflusst die Förderung</div>
        <div class="option-card" data-value="single_family"><div class="card-title">🏡 Einfamilienhaus / Reihenhaus</div><div class="card-desc">Freistehendes Haus oder Reihenhaus mit eigenem Grundstück</div></div>
        <div class="option-card" data-value="multi_family"><div class="card-title">🏢 Mehrfamilienhaus (2-6 Parteien)</div><div class="card-desc">Mehrparteienhaus mit mehreren Wohneinheiten</div></div>
        <div class="option-card" data-value="apartment"><div class="card-title">🏢 Eigentumswohnung</div><div class="card-desc">Wohnung in einem Mehrfamilienhaus</div></div>
    </div>

    <!-- Step 2 -->
    <div class="calc-step" id="calcStep2">
        <h2>🔧 Welche Modernisierung planen Sie?</h2>
        <div class="step-subtitle">Wählen Sie die gewünschte Maßnahme aus</div>
        <div class="option-card" data-service-id="1"><div class="card-title">🧱 Fassadendämmung (WDVS)</div><div class="card-desc">Wärmedämmverbundsystem für Ihre Außenwände</div></div>
        <div class="option-card" data-service-id="2"><div class="card-title">🏠 Dachdämmung</div><div class="card-desc">Dämmung des Daches gegen Wärmeverlust</div></div>
        <div class="option-card" data-service-id="3"><div class="card-title">🪟 Fensteraustausch (3-fach)</div><div class="card-desc">Moderne 3-fach verglaste Fenster</div></div>
        <div class="option-card" data-service-id="4"><div class="card-title">🔥 Heizungsmodernisierung</div><div class="card-desc">Wärmepumpe, Brennwerttechnik oder Solarthermie</div></div>
        <div class="option-card" data-service-id="5"><div class="card-title">💨 Lüftungsanlage mit WRG</div><div class="card-desc">Wärmerückgewinnung für bessere Raumluft</div></div>
        <div class="option-card" data-service-id="6"><div class="card-title">☀️ Photovoltaik mit Speicher</div><div class="card-desc">Stromerzeugung aus Sonnenenergie</div></div>
    </div>

    <!-- Step 3 -->
    <div class="calc-step" id="calcStep3">
        <h2>📐 Details Ihrer Immobilie</h2>
        <div class="step-subtitle">Je genauer, desto besser die Schätzung</div>
        <div class="input-field"><label>📏 Wohnfläche (m²) *</label><input type="number" id="livingArea" placeholder="z.B. 120" value="120"><div class="error-msg" id="areaError"></div></div>
        <div class="input-field"><label>📅 Baujahr (optional)</label><input type="number" id="constructionYear" placeholder="z.B. 1990"></div>
        <div class="input-field"><label>🏗️ Anzahl der Vollgeschosse (optional)</label><select id="floors"><option value="1">1 Geschoss</option><option value="2" selected>2 Geschosse</option><option value="3">3 Geschosse</option><option value="4">4+ Geschosse</option></select></div>
    </div>

    <!-- Step 4 -->
    <div class="calc-step" id="calcStep4">
        <h2>📞 Ihre Kontaktdaten</h2>
        <div class="step-subtitle">Wir senden Ihnen das individuelle Angebot</div>
        <div class="input-field"><label>👤 Vorname *</label><input type="text" id="firstName" placeholder="Max"></div>
        <div class="input-field"><label>👤 Nachname</label><input type="text" id="lastName" placeholder="Mustermann"></div>
        <div class="input-field"><label>📧 E-Mail *</label><input type="email" id="email" placeholder="max@mustermann.de"></div>
        <div class="input-field"><label>📞 Telefon</label><input type="tel" id="phone" placeholder="+49 123 456789"></div>
        <div class="input-field"><label>📍 PLZ / Stadt</label><input type="text" id="city" placeholder="Berlin"></div>
        <div class="error-msg" id="contactError"></div>
    </div>

    <!-- Step 5 -->
    <div class="calc-step" id="calcStep5">
        <div class="result-box"><div class="checkmark-large">✅</div><h2>💶 Geschätzte Kosten</h2><div class="result-price"><span id="priceValue">---</span> <small>€</small></div><p style="color:#6c757d; font-size:0.85rem;"><strong>Inkl. MwSt.</strong> | Unverbindliche Schätzung</p><div class="success-msg" id="successMsg">✅ Ihre Anfrage wurde gespeichert!<br>Baubora wird Sie in 24h kontaktieren.</div></div>
    </div>

    <div class="button-group-custom"><button class="btn-custom btn-secondary-custom" id="prevBtn" style="display:none;">← Zurück</button><button class="btn-custom" id="nextBtn">Weiter →</button></div>
</div>

<script>
let currentStepIndex = 1;
let selectedProperty = null;
let selectedServiceId = null;
let answersHistory = {};

function updateProgress(step) {
    const percent = ((step - 1) / 4) * 100;
    const fill = document.getElementById('progressFill');
    if (fill) fill.style.width = percent + '%';
    for (let i = 1; i <= 5; i++) {
        const dot = document.getElementById(`step${i}Dot`);
        if (dot) {
            dot.classList.remove('active', 'completed');
            if (i < step) dot.classList.add('completed');
            if (i === step) dot.classList.add('active');
        }
    }
}

function showStep(step) {
    document.querySelectorAll('.calc-step').forEach(s => s.classList.remove('active'));
    const target = document.getElementById(`calcStep${step}`);
    if (target) target.classList.add('active');
    currentStepIndex = step;
    updateProgress(step);
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    if (prevBtn) prevBtn.style.display = step === 1 ? 'none' : 'inline-flex';
    if (nextBtn) {
        if (step === 5) {
            nextBtn.style.display = 'none';
        } else {
            nextBtn.style.display = 'inline-flex';
            nextBtn.innerHTML = step === 4 ? '📧 Angebot anfordern →' : 'Weiter →';
        }
    }
}

// Step 1 cards
document.querySelectorAll('#calcStep1 .option-card').forEach(card => {
    card.addEventListener('click', function() {
        document.querySelectorAll('#calcStep1 .option-card').forEach(c => c.classList.remove('selected'));
        this.classList.add('selected');
        selectedProperty = this.dataset.value;
        answersHistory.property_type = selectedProperty;
        showStep(2);
    });
});

// Step 2 cards
document.querySelectorAll('#calcStep2 .option-card').forEach(card => {
    card.addEventListener('click', function() {
        document.querySelectorAll('#calcStep2 .option-card').forEach(c => c.classList.remove('selected'));
        this.classList.add('selected');
        selectedServiceId = parseInt(this.dataset.serviceId);
        answersHistory.service_id = selectedServiceId;
        showStep(3);
    });
});

// Previous button
const prevBtn = document.getElementById('prevBtn');
if (prevBtn) {
    prevBtn.addEventListener('click', () => {
        if (currentStepIndex > 1) showStep(currentStepIndex - 1);
    });
}

// Next button
const nextBtn = document.getElementById('nextBtn');
if (nextBtn) {
    nextBtn.addEventListener('click', async () => {
        if (currentStepIndex === 3) {
            const area = document.getElementById('livingArea').value;
            if (!area || area <= 0) {
                const err = document.getElementById('areaError');
                if (err) err.innerText = 'Bitte geben Sie eine gültige Wohnfläche ein.';
                return;
            }
            const err = document.getElementById('areaError');
            if (err) err.innerText = '';
            answersHistory.living_area = parseFloat(area);
            answersHistory.construction_year = document.getElementById('constructionYear').value || null;
            answersHistory.floors = document.getElementById('floors').value;
            showStep(4);
        } 
        else if (currentStepIndex === 4) {
            const firstName = document.getElementById('firstName').value;
            const email = document.getElementById('email').value;
            if (!firstName || !email) {
                const err = document.getElementById('contactError');
                if (err) err.innerText = 'Bitte geben Sie Vorname und E-Mail ein.';
                return;
            }
            const err = document.getElementById('contactError');
            if (err) err.innerText = '';
            answersHistory.first_name = firstName;
            answersHistory.last_name = document.getElementById('lastName').value;
            answersHistory.email = email;
            answersHistory.phone = document.getElementById('phone').value;
            answersHistory.city = document.getElementById('city').value;
            
            const btn = nextBtn;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="loading-spinner"></span> Wird berechnet...';
            btn.disabled = true;
            
            try {
                const priceResponse = await fetch('https://baubora.de/baubora-calculator/public/api/modernisierungscheck/calculate', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        service_id: selectedServiceId,
                        living_area: answersHistory.living_area,
                        property_type: selectedProperty,
                        answers: answersHistory
                    })
                });
                const priceData = await priceResponse.json();
                if (priceData.success) {
                    const priceSpan = document.getElementById('priceValue');
                    if (priceSpan) priceSpan.innerHTML = priceData.total_price.toLocaleString('de-DE');
                    await fetch('/baubora-calculator/public/api/modernisierungscheck/save-lead', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            first_name: answersHistory.first_name,
                            last_name: answersHistory.last_name,
                            email: answersHistory.email,
                            phone: answersHistory.phone,
                            city: answersHistory.city,
                            property_type: selectedProperty,
                            living_area: answersHistory.living_area,
                            estimated_min_price: priceData.total_price * 0.9,
                            estimated_max_price: priceData.total_price * 1.1,
                            answers: answersHistory
                        })
                    });
                    const successMsg = document.getElementById('successMsg');
                    if (successMsg) successMsg.style.display = 'block';
                    showStep(5);
                } else {
                    throw new Error(priceData.error || 'Calculation failed');
                }
            } catch (error) {
                const errDiv = document.getElementById('contactError');
                if (errDiv) errDiv.innerText = 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es später erneut.';
            } finally {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }
    });
}
</script>
</body>
</html>