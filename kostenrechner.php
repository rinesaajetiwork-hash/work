<?php
// index.php
require_once 'includes/header.php';

?>
<!DOCTYPE html>
        <html lang="de">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
            <title><?php echo htmlspecialchars($pageTitle); ?></title>
            <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
            <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords); ?>">
            <meta name="author" content="<?php echo htmlspecialchars($pageAuthor); ?>">
            <meta name="robots" content="<?php echo htmlspecialchars($pageRobots); ?>">
            <link rel="canonical" href="<?php echo htmlspecialchars($pageCanonical); ?>">
            <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
          
        </head>
        <body>
         <!-- KALKULATORI MODERNISIERUNGSCHECK - DIZAJN MODERN -->
<style>
    /* Kalkulatori Modern */
    .calc-modern {
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-radius: 0;
        padding: 60px 20px;
        margin: 0;
        width: 100%;
        font-family: 'Inter', sans-serif;
    }
    
    .calc-modern-container {
        max-width: 900px;
        margin: 0 auto;
    }
    
    .calc-modern-header {
        text-align: center;
        margin-bottom: 50px;
    }
    
    .calc-modern-badge {
        display: inline-block;
        background: linear-gradient(135deg, #0d6efd, #0b5ed7);
        color: white;
        padding: 6px 16px;
        border-radius: 40px;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
    }
    
    .calc-modern-header h2 {
        font-size: 38px;
        color: #1a2a3a;
        margin-bottom: 15px;
        font-weight: 700;
    }
    
    .calc-modern-header p {
        color: #6c757d;
        font-size: 16px;
        max-width: 500px;
        margin: 0 auto;
    }
    
    /* Progress Indicator Modern */
    .calc-modern-progress {
        margin-bottom: 50px;
        padding: 0 20px;
    }
    
    .calc-modern-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin-bottom: 20px;
    }
    
    .calc-modern-steps::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 2px;
        background: #e9ecef;
        z-index: 1;
    }
    
    .calc-modern-step {
        text-align: center;
        position: relative;
        z-index: 2;
        flex: 1;
    }
    
    .calc-modern-step .step-circle {
        width: 42px;
        height: 42px;
        background: #fff;
        border: 2px solid #e9ecef;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-weight: 700;
        color: #adb5bd;
        transition: all 0.3s;
    }
    
    .calc-modern-step.active .step-circle {
        background: #0d6efd;
        border-color: #0d6efd;
        color: white;
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
    }
    
    .calc-modern-step.completed .step-circle {
        background: #28a745;
        border-color: #28a745;
        color: white;
    }
    
    .calc-modern-step .step-label {
        font-size: 12px;
        color: #adb5bd;
        font-weight: 500;
    }
    
    .calc-modern-step.active .step-label {
        color: #0d6efd;
    }
    
    .calc-modern-step.completed .step-label {
        color: #28a745;
    }
    
    /* Progress Bar */
    .calc-modern-progress-bar {
        height: 4px;
        background: #e9ecef;
        border-radius: 4px;
        overflow: hidden;
    }
    
    .calc-modern-progress-fill {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, #0d6efd, #0b5ed7);
        transition: width 0.4s ease;
    }
    
    /* Panels */
    .calc-modern-panel {
        display: none;
        animation: fadeInUp 0.4s ease;
    }
    
    .calc-modern-panel.active-panel {
        display: block;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .calc-modern-panel h3 {
        font-size: 26px;
        color: #1a2a3a;
        margin-bottom: 30px;
        font-weight: 600;
    }
    
    /* Cards Modern */
    .calc-modern-card {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 20px;
        padding: 20px 24px;
        margin: 16px 0;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .calc-modern-card:hover {
        border-color: #0d6efd;
        transform: translateX(5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }
    
    .calc-modern-card.selected {
        border-color: #0d6efd;
        background: linear-gradient(135deg, #e7f1ff, #f8faff);
        box-shadow: 0 10px 25px rgba(13, 110, 253, 0.1);
    }
    
    .calc-modern-card-icon {
        font-size: 28px;
    }
    
    .calc-modern-card-content {
        flex: 1;
    }
    
    .calc-modern-card-title {
        font-weight: 600;
        font-size: 17px;
        color: #1a2a3a;
        margin-bottom: 4px;
    }
    
    .calc-modern-card-desc {
        font-size: 13px;
        color: #6c757d;
    }
    
    /* Inputs Modern */
    .calc-modern-input-group {
        margin-bottom: 25px;
    }
    
    .calc-modern-input-group label {
        display: block;
        font-weight: 500;
        margin-bottom: 8px;
        color: #1a2a3a;
        font-size: 14px;
    }
    
    .calc-modern-input-group input {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e9ecef;
        border-radius: 14px;
        font-size: 16px;
        transition: all 0.2s;
    }
    
    .calc-modern-input-group input:focus {
        outline: none;
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }
    
 /* Kontenieri i butonave */
.calc-modern-btn-group {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
    margin-top: 30px;
    flex-wrap: wrap;
}

/* Butonat */
.calc-modern-btn {
    background: #0d6efd;
    color: white;
    border: none;
    padding: 14px 32px;
    border-radius: 50px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.calc-modern-btn:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
}

/* Butoni Back (gri) */
.calc-modern-btn-back {
    background: #6c757d;
}

.calc-modern-btn-back:hover {
    background: #5a6268;
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
}

/* Responsive për mobile */
@media (max-width: 768px) {
    .calc-modern-btn-group {
        gap: 15px;
        margin-top: 25px;
    }
    
    .calc-modern-btn {
        padding: 12px 24px;
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .calc-modern-btn-group {
        flex-direction: column;
        gap: 12px;
    }
    
    .calc-modern-btn {
        width: 100%;
        justify-content: center;
        padding: 12px 20px;
    }
}
    
    /* Result Modern */
    .calc-modern-result {
        text-align: center;
        padding: 30px;
        background: linear-gradient(135deg, #e7f1ff, #f8faff);
        border-radius: 24px;
    }
    
    .calc-modern-result-price {
        font-size: 64px;
        font-weight: 800;
        color: #0d6efd;
        margin: 20px 0;
    }
    
    .calc-modern-result-price small {
        font-size: 20px;
        font-weight: 400;
    }
    
    .calc-modern-success {
        background: #d4edda;
        color: #155724;
        padding: 16px;
        border-radius: 16px;
        margin-top: 20px;
        display: none;
    }
    
    .calc-modern-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }
    
    .calc-modern-loading {
        display: inline-block;
        width: 18px;
        height: 18px;
        border: 2px solid white;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spinModern 0.6s linear infinite;
        margin-right: 8px;
    }
    
    @keyframes spinModern {
        to { transform: rotate(360deg); }
    }
    
    @media (max-width: 768px) {
        .calc-modern { padding: 40px 16px; }
        .calc-modern-header h2 { font-size: 28px; }
        .calc-modern-panel h3 { font-size: 22px; }
        .calc-modern-result-price { font-size: 44px; }
        .calc-modern-card { padding: 16px 18px; }
        .calc-modern-step .step-circle { width: 34px; height: 34px; font-size: 14px; }
        .calc-modern-step .step-label { font-size: 10px; }
    }
</style>

<div class="calc-modern">
    <div class="calc-modern-container">
        <div class="calc-modern-header">
            <div class="calc-modern-badge">
                <i class="fas fa-calculator"></i> Kostenlos & unverbindlich
            </div>
            <h2>🏠 ModernisierungsCheck</h2>
            <p>Finden Sie heraus, welche Modernisierung sich für Ihr Haus lohnt</p>
        </div>
        
        <div class="calc-modern-progress">
            <div class="calc-modern-steps">
                <div class="calc-modern-step" id="mStep1">
                    <div class="step-circle">1</div>
                    <div class="step-label">Immobilie</div>
                </div>
                <div class="calc-modern-step" id="mStep2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Maßnahme</div>
                </div>
                <div class="calc-modern-step" id="mStep3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Daten</div>
                </div>
                <div class="calc-modern-step" id="mStep4">
                    <div class="step-circle">4</div>
                    <div class="step-label">Kontakt</div>
                </div>
                <div class="calc-modern-step" id="mStep5">
                    <div class="step-circle">5</div>
                    <div class="step-label">Ergebnis</div>
                </div>
            </div>
            <div class="calc-modern-progress-bar">
                <div class="calc-modern-progress-fill" id="mProgressFill"></div>
            </div>
        </div>
        
        <!-- Step 1 - Single select (vetëm një opsion) -->
        <div class="calc-modern-panel active-panel" id="mPanel1">
            <h3>🏠 Welcher Immobilientyp?</h3>
            <div class="calc-modern-card" data-value="single_family">
                <div class="calc-modern-card-icon">🏡</div>
                <div class="calc-modern-card-content">
                    <div class="calc-modern-card-title">Einfamilienhaus / Reihenhaus</div>
                    <div class="calc-modern-card-desc">Freistehendes Haus mit eigenem Grundstück</div>
                </div>
            </div>
            <div class="calc-modern-card" data-value="multi_family">
                <div class="calc-modern-card-icon">🏢</div>
                <div class="calc-modern-card-content">
                    <div class="calc-modern-card-title">Mehrfamilienhaus (2-6 Parteien)</div>
                    <div class="calc-modern-card-desc">Mehrparteienhaus mit mehreren Wohneinheiten</div>
                </div>
            </div>
            <div class="calc-modern-card" data-value="apartment">
                <div class="calc-modern-card-icon">🏢</div>
                <div class="calc-modern-card-content">
                    <div class="calc-modern-card-title">Eigentumswohnung</div>
                    <div class="calc-modern-card-desc">Wohnung in einem Mehrfamilienhaus</div>
                </div>
            </div>
        </div>
        
        <!-- Step 2 - MULTI-SELECT (mund të zgjedhësh më shumë se një Modernisierung) -->
        <div class="calc-modern-panel" id="mPanel2">
            <h3>🔧 Welche Modernisierung planen Sie?</h3>
            <p style="color: #6c757d; margin-bottom: 20px; font-size: 14px;">✅ Mehrfachauswahl möglich - Wählen Sie alle zutreffenden Maßnahmen aus</p>
            <div class="calc-modern-card" data-service-id="1">
                <div class="calc-modern-card-icon">🧱</div>
                <div class="calc-modern-card-content">
                    <div class="calc-modern-card-title">Fassadendämmung (WDVS)</div>
                    <div class="calc-modern-card-desc">Wärmedämmverbundsystem für Ihre Außenwände</div>
                </div>
            </div>
            <div class="calc-modern-card" data-service-id="2">
                <div class="calc-modern-card-icon">🏠</div>
                <div class="calc-modern-card-content">
                    <div class="calc-modern-card-title">Dachdämmung</div>
                    <div class="calc-modern-card-desc">Dämmung des Daches gegen Wärmeverlust</div>
                </div>
            </div>
            <div class="calc-modern-card" data-service-id="3">
                <div class="calc-modern-card-icon">🪟</div>
                <div class="calc-modern-card-content">
                    <div class="calc-modern-card-title">Fensteraustausch (3-fach)</div>
                    <div class="calc-modern-card-desc">Moderne 3-fach verglaste Fenster</div>
                </div>
            </div>
            <div class="calc-modern-card" data-service-id="4">
                <div class="calc-modern-card-icon">🔥</div>
                <div class="calc-modern-card-content">
                    <div class="calc-modern-card-title">Heizungsmodernisierung</div>
                    <div class="calc-modern-card-desc">Wärmepumpe, Brennwerttechnik oder Solarthermie</div>
                </div>
            </div>
            <div class="calc-modern-card" data-service-id="5">
                <div class="calc-modern-card-icon">💨</div>
                <div class="calc-modern-card-content">
                    <div class="calc-modern-card-title">Lüftungsanlage mit WRG</div>
                    <div class="calc-modern-card-desc">Wärmerückgewinnung für bessere Raumluft</div>
                </div>
            </div>
            <div class="calc-modern-card" data-service-id="6">
                <div class="calc-modern-card-icon">☀️</div>
                <div class="calc-modern-card-content">
                    <div class="calc-modern-card-title">Photovoltaik mit Speicher</div>
                    <div class="calc-modern-card-desc">Stromerzeugung aus Sonnenenergie</div>
                </div>
            </div>
        </div>
        
        <!-- Step 3 -->
        <div class="calc-modern-panel" id="mPanel3">
            <h3>📐 Details Ihrer Immobilie</h3>
            <div class="calc-modern-input-group">
                <label>📏 Wohnfläche (m²) *</label>
                <input type="number" id="mArea" placeholder="z.B. 120" value="120">
                <div class="calc-modern-error" id="mAreaError"></div>
            </div>
            <div class="calc-modern-input-group">
                <label>📅 Baujahr (optional)</label>
                <input type="number" id="mYear" placeholder="z.B. 1990">
            </div>
        </div>
        
        <!-- Step 4 -->
        <div class="calc-modern-panel" id="mPanel4">
            <h3>📞 Ihre Kontaktdaten</h3>
            <div class="calc-modern-input-group">
                <label>👤 Vorname *</label>
                <input type="text" id="mFirstName" placeholder="Max">
            </div>
            <div class="calc-modern-input-group">
                <label>👤 Nachname</label>
                <input type="text" id="mLastName" placeholder="Mustermann">
            </div>
            <div class="calc-modern-input-group">
                <label>📧 E-Mail *</label>
                <input type="email" id="mEmail" placeholder="max@mustermann.de">
            </div>
            <div class="calc-modern-input-group">
                <label>📞 Telefon</label>
                <input type="tel" id="mPhone" placeholder="+49 123 456789">
            </div>
            <div class="calc-modern-input-group">
                <label>📍 Stadt / PLZ</label>
                <input type="text" id="mCity" placeholder="Berlin">
            </div>
            <div class="calc-modern-error" id="mContactError"></div>
        </div>
        
        <!-- Step 5 -->
        <div class="calc-modern-panel" id="mPanel5">
            <div class="calc-modern-result">
                <div style="font-size: 48px;">✅</div>
                <h3 style="margin-bottom: 10px;">💶 Geschätzte Kosten</h3>
                <div class="calc-modern-result-price">
                    <span id="mPrice">---</span> <small>€</small>
                </div>
                <p style="color: #6c757d; font-size: 13px;">
                    <strong>Inkl. MwSt.</strong> | Unverbindliche Schätzung
                </p>
                <div class="calc-modern-success" id="mSuccess">
                    ✅ Ihre Anfrage wurde gespeichert!<br>Baubora wird Sie in 24h kontaktieren.
                </div>
            </div>
        </div>
        
        <div class="calc-modern-btn-group">
            <button class="calc-modern-btn calc-modern-btn-back" id="mPrevBtn" style="display: none;">← Zurück</button>
            <button class="calc-modern-btn" id="mNextBtn">Weiter →</button>
        </div>
    </div>
</div>

<script>
let mStep = 1;
let mProperty = null;
let mSelectedServices = []; // Array për shumë service ID (multi-select)
let mData = {};

function updateMProgress() {
    let percent = ((mStep - 1) / 4) * 100;
    let fill = document.getElementById('mProgressFill');
    if (fill) fill.style.width = percent + '%';
    for (let i = 1; i <= 5; i++) {
        let step = document.getElementById('mStep' + i);
        if (step) {
            step.classList.remove('active', 'completed');
            if (i < mStep) step.classList.add('completed');
            if (i === mStep) step.classList.add('active');
        }
    }
}

function showMPanel(step) {
    for (let i = 1; i <= 5; i++) {
        let panel = document.getElementById('mPanel' + i);
        if (panel) panel.classList.remove('active-panel');
    }
    let activePanel = document.getElementById('mPanel' + step);
    if (activePanel) activePanel.classList.add('active-panel');
    mStep = step;
    updateMProgress();
    let prevBtn = document.getElementById('mPrevBtn');
    let nextBtn = document.getElementById('mNextBtn');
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

// Step 1 cards - Single select (vetëm një)
document.querySelectorAll('#mPanel1 .calc-modern-card').forEach(card => {
    card.onclick = function() {
        document.querySelectorAll('#mPanel1 .calc-modern-card').forEach(c => c.classList.remove('selected'));
        this.classList.add('selected');
        mProperty = this.dataset.value;
        mData.property_type = mProperty;
        showMPanel(2);
    };
});

// Step 2 cards - MULTI-SELECT (mund të zgjedhësh më shumë se një)
document.querySelectorAll('#mPanel2 .calc-modern-card').forEach(card => {
    card.onclick = function(e) {
        e.stopPropagation();
        // Toggle selected class
        this.classList.toggle('selected');
        
        const serviceId = parseInt(this.dataset.serviceId);
        
        if (this.classList.contains('selected')) {
            // Shto service ID në array nëse nuk ekziston
            if (!mSelectedServices.includes(serviceId)) {
                mSelectedServices.push(serviceId);
            }
        } else {
            // Hiq service ID nga array
            const index = mSelectedServices.indexOf(serviceId);
            if (index > -1) {
                mSelectedServices.splice(index, 1);
            }
        }
        
        mData.service_ids = mSelectedServices;
        console.log('Selected services:', mSelectedServices);
    };
});

// Previous button
let prevBtn = document.getElementById('mPrevBtn');
if (prevBtn) {
    prevBtn.onclick = () => { if (mStep > 1) showMPanel(mStep - 1); };
}

// Next button
let nextBtn = document.getElementById('mNextBtn');
if (nextBtn) {
    nextBtn.onclick = async () => {
        if (mStep === 2) {
            // Kontrollo nëse të paktën një service është zgjedhur
            if (mSelectedServices.length === 0) {
                alert("Bitte wählen Sie mindestens eine Modernisierungsmaßnahme aus.");
                return;
            }
            showMPanel(3);
        }
        else if (mStep === 3) {
            let area = document.getElementById('mArea').value;
            if (!area || area <= 0) {
                let areaError = document.getElementById('mAreaError');
                if (areaError) areaError.innerText = 'Bitte geben Sie eine gültige Wohnfläche ein.';
                return;
            }
            let areaError = document.getElementById('mAreaError');
            if (areaError) areaError.innerText = '';
            mData.living_area = parseFloat(area);
            mData.construction_year = document.getElementById('mYear').value || null;
            showMPanel(4);
        }
        else if (mStep === 4) {
            let name = document.getElementById('mFirstName').value;
            let lastName = document.getElementById('mLastName').value;
            let email = document.getElementById('mEmail').value;
            let phone = document.getElementById('mPhone').value;
            
            if (!name) {
                let contactError = document.getElementById('mContactError');
                if (contactError) contactError.innerText = 'Bitte geben Sie Ihren Vornamen ein.';
                return;
            }
            if (!email) {
                let contactError = document.getElementById('mContactError');
                if (contactError) contactError.innerText = 'Bitte geben Sie Ihre E-Mail-Adresse ein.';
                return;
            }
            const emailRegex = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            if (!emailRegex.test(email)) {
                let contactError = document.getElementById('mContactError');
                if (contactError) contactError.innerText = 'Bitte geben Sie eine gültige E-Mail-Adresse ein (z.B. name@domain.de).';
                return;
            }
            if (phone && phone.length > 0) {
                const phoneRegex = /^[+\d\s\-\(\)]{8,20}$/;
                if (!phoneRegex.test(phone)) {
                    let contactError = document.getElementById('mContactError');
                    if (contactError) contactError.innerText = 'Bitte geben Sie eine gültige Telefonnummer ein.';
                    return;
                }
            }
            
            let contactError = document.getElementById('mContactError');
            if (contactError) contactError.innerText = '';
            mData.first_name = name;
            mData.last_name = lastName;
            mData.email = email;
            mData.phone = phone;
            mData.city = document.getElementById('mCity')?.value || '';
            
            const nextBtnElement = document.getElementById('mNextBtn');
            const originalText = nextBtnElement.innerHTML;
            nextBtnElement.innerHTML = '<span class="calc-modern-loading"></span> Wird berechnet...';
            nextBtnElement.disabled = true;
            
            try {
                // Dërgo të gjitha service_ids në API
                const calculateResponse = await fetch('/baubora-calculator/public/api/modernisierungscheck/calculate', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        service_ids: mSelectedServices, // Array me shumë ID
                        living_area: mData.living_area,
                        property_type: mProperty,
                        answers: mData
                    })
                });
                const calculateResult = await calculateResponse.json();
                if (calculateResult.success) {
                    const priceSpan = document.getElementById('mPrice');
                    if (priceSpan) priceSpan.innerHTML = calculateResult.total_price.toLocaleString('de-DE');
                    const saveResponse = await fetch('/baubora-calculator/public/api/modernisierungscheck/save-lead', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            first_name: mData.first_name, last_name: mData.last_name, email: mData.email,
                            phone: mData.phone, city: mData.city, property_type: mProperty,
                            living_area: mData.living_area,
                            service_ids: mSelectedServices,
                            estimated_min_price: calculateResult.total_price * 0.9,
                            estimated_max_price: calculateResult.total_price * 1.1,
                            answers: mData
                        })
                    });
                    const saveResult = await saveResponse.json();
                    if (saveResult.success) {
                        const successMsg = document.getElementById('mSuccess');
                        if (successMsg) successMsg.style.display = 'block';
                    }
                }
                showMPanel(5);
            } catch (error) {
                const contactError = document.getElementById('mContactError');
                if (contactError) contactError.innerText = 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es später erneut.';
            } finally {
                nextBtnElement.innerHTML = originalText;
                nextBtnElement.disabled = false;
            }
        }
        else if (mStep < 4) {
            showMPanel(mStep + 1);
        }
    };
}
</script>
        </body>
        </html>
<?php
// index.php
require_once 'includes/footer.php';

?>