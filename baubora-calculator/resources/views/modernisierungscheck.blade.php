<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ModernisierungsCheck | Baubora - Ihr Energieberater</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: white;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 750px;
            margin: 0 auto;
            background: #fff;
            border-radius: 32px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 1.8rem;
            color: #1a2a3a;
            margin-bottom: 8px;
        }

        .header p {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .badge {
            display: inline-block;
            background: #e7f1ff;
            color: #0d6efd;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-bottom: 16px;
        }

        /* Progress Bar */
        .progress-container {
            margin-bottom: 40px;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .step-indicator {
            flex: 1;
            text-align: center;
            font-size: 0.75rem;
            color: #adb5bd;
            font-weight: 500;
            position: relative;
        }

        .step-indicator.active {
            color: #0d6efd;
        }

        .step-indicator.completed {
            color: #28a745;
        }

        .progress-bar {
            height: 6px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #0d6efd, #0b5ed7);
            transition: width 0.4s ease;
            border-radius: 10px;
        }

        /* Steps */
        .step {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .step.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .step h2 {
            font-size: 1.5rem;
            color: #1a2a3a;
            margin-bottom: 8px;
        }

        .step-subtitle {
            color: #6c757d;
            margin-bottom: 24px;
            font-size: 0.9rem;
        }

        /* Cards */
        .card {
            border: 2px solid #e9ecef;
            border-radius: 16px;
            padding: 18px 24px;
            margin: 12px 0;
            cursor: pointer;
            transition: all 0.25s ease;
            background: #fff;
        }

        .card:hover {
            border-color: #0d6efd;
            background: #f8faff;
            transform: translateX(4px);
        }

        .card.selected {
            border-color: #0d6efd;
            background: linear-gradient(135deg, #e7f1ff, #f8faff);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
        }

        .card-icon {
            font-size: 1.5rem;
            margin-right: 12px;
        }

        .card-title {
            font-weight: 600;
            font-size: 1rem;
        }

        .card-desc {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 4px;
        }

        /* Inputs */
        .input-group {
            margin: 20px 0;
        }

        .input-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            color: #1a2a3a;
        }

        input, select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
        }

        /* Buttons */
        .btn {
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
            gap: 8px;
        }

        .btn:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 32px;
        }

        /* Result */
        .result-card {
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

        .checkmark {
            font-size: 64px;
            margin-bottom: 20px;
        }

        /* Loading */
        .loading {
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

        /* Error */
        .error {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 8px;
        }

        /* Success message */
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 12px;
            margin-top: 16px;
            display: none;
        }

        /* Responsive */
        @media (max-width: 640px) {
            .container {
                padding: 24px;
            }
            .result-price {
                font-size: 36px;
            }
            .card {
                padding: 14px 18px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="badge">🏆 Kostenlos & unverbindlich</div>
        <h1>🏠 ModernisierungsCheck</h1>
        <p>Finden Sie heraus, welche Modernisierung sich für Ihr Haus lohnt</p>
    </div>

    <div class="progress-container">
        <div class="progress-steps">
            <div class="step-indicator" id="step1Indicator">1. Immobilie</div>
            <div class="step-indicator" id="step2Indicator">2. Maßnahme</div>
            <div class="step-indicator" id="step3Indicator">3. Daten</div>
            <div class="step-indicator" id="step4Indicator">4. Kontakt</div>
            <div class="step-indicator" id="step5Indicator">5. Ergebnis</div>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" id="progressFill"></div>
        </div>
    </div>

    <!-- Step 1: Immobilientyp -->
    <div class="step active" id="step1">
        <h2>🏠 Welcher Immobilientyp?</h2>
        <div class="step-subtitle">Die Art Ihrer Immobilie beeinflusst die Förderung</div>
        
        <div class="card" data-value="single_family">
            <div class="card-title">🏡 Einfamilienhaus / Reihenhaus</div>
            <div class="card-desc">Freistehendes Haus oder Reihenhaus mit eigenem Grundstück</div>
        </div>
        <div class="card" data-value="multi_family">
            <div class="card-title">🏢 Mehrfamilienhaus (2-6 Parteien)</div>
            <div class="card-desc">Mehrparteienhaus mit mehreren Wohneinheiten</div>
        </div>
        <div class="card" data-value="apartment">
            <div class="card-title">🏢 Eigentumswohnung</div>
            <div class="card-desc">Wohnung in einem Mehrfamilienhaus</div>
        </div>
    </div>

    <!-- Step 2: Modernisierungsmaßnahme -->
    <div class="step" id="step2">
        <h2>🔧 Welche Modernisierung planen Sie?</h2>
        <div class="step-subtitle">Wählen Sie die gewünschte Maßnahme aus</div>
        
        <div class="card" data-service-id="1">
            <div class="card-title">🧱 Fassadendämmung (WDVS)</div>
            <div class="card-desc">Wärmedämmverbundsystem für Ihre Außenwände</div>
        </div>
        <div class="card" data-service-id="2">
            <div class="card-title">🏠 Dachdämmung</div>
            <div class="card-desc">Dämmung des Daches gegen Wärmeverlust</div>
        </div>
        <div class="card" data-service-id="3">
            <div class="card-title">🪟 Fensteraustausch (3-fach)</div>
            <div class="card-desc">Moderne 3-fach verglaste Fenster</div>
        </div>
        <div class="card" data-service-id="4">
            <div class="card-title">🔥 Heizungsmodernisierung</div>
            <div class="card-desc">Wärmepumpe, Brennwerttechnik oder Solarthermie</div>
        </div>
        <div class="card" data-service-id="5">
            <div class="card-title">💨 Lüftungsanlage mit WRG</div>
            <div class="card-desc">Wärmerückgewinnung für bessere Raumluft</div>
        </div>
        <div class="card" data-service-id="6">
            <div class="card-title">☀️ Photovoltaik mit Speicher</div>
            <div class="card-desc">Stromerzeugung aus Sonnenenergie</div>
        </div>
    </div>

    <!-- Step 3: Fläche & Details -->
    <div class="step" id="step3">
        <h2>📐 Details Ihrer Immobilie</h2>
        <div class="step-subtitle">Je genauer, desto besser die Schätzung</div>
        
        <div class="input-group">
            <label>📏 Wohnfläche (m²) *</label>
            <input type="number" id="livingArea" placeholder="z.B. 120" value="120">
            <div class="error" id="areaError"></div>
        </div>
        
        <div class="input-group" id="constructionYearGroup">
            <label>📅 Baujahr (optional)</label>
            <input type="number" id="constructionYear" placeholder="z.B. 1990">
        </div>
        
        <div class="input-group" id="floorsGroup">
            <label>🏗️ Anzahl der Vollgeschosse (optional)</label>
            <select id="floors">
                <option value="1">1 Geschoss</option>
                <option value="2" selected>2 Geschosse</option>
                <option value="3">3 Geschosse</option>
                <option value="4">4+ Geschosse</option>
            </select>
        </div>
    </div>

    <!-- Step 4: Kontaktdaten -->
    <div class="step" id="step4">
        <h2>📞 Ihre Kontaktdaten</h2>
        <div class="step-subtitle">Wir senden Ihnen das individuelle Angebot</div>
        
        <div class="input-group">
            <label>👤 Vorname *</label>
            <input type="text" id="firstName" placeholder="Max">
        </div>
        
        <div class="input-group">
            <label>👤 Nachname</label>
            <input type="text" id="lastName" placeholder="Mustermann">
        </div>
        
        <div class="input-group">
            <label>📧 E-Mail *</label>
            <input type="email" id="email" placeholder="max@mustermann.de">
        </div>
        
        <div class="input-group">
            <label>📞 Telefon</label>
            <input type="tel" id="phone" placeholder="+49 123 456789">
        </div>
        
        <div class="input-group">
            <label>📍 PLZ / Stadt</label>
            <input type="text" id="city" placeholder="Berlin">
        </div>
        
        <div class="error" id="contactError"></div>
    </div>

    <!-- Step 5: Ergebnis -->
    <div class="step" id="step5">
        <div class="result-card">
            <div class="checkmark">✅</div>
            <h2>💶 Geschätzte Kosten</h2>
            <div class="result-price" id="resultPrice">
                <span id="priceValue">---</span> <small>€</small>
            </div>
            <p style="color: #6c757d; margin-top: 16px;">
                <strong>Inkl. MwSt.</strong> | Unverbindliche Schätzung<br>
                Basierend auf Ihren Angaben und aktuellen Marktpreisen
            </p>
            <div class="success-message" id="successMessage">
                ✅ Ihre Anfrage wurde gespeichert!<br>
                Baubora wird Sie in 24h kontaktieren.
            </div>
        </div>
    </div>

    <div class="button-group">
        <button class="btn btn-secondary" id="prevBtn" style="display: none;">← Zurück</button>
        <button class="btn" id="nextBtn">Weiter →</button>
    </div>
</div>
<script>
let currentStep = 1;
let selectedProperty = null;
let selectedServiceId = null;
let answersHistory = {};
let isCalculating = false;

function updateProgress() {
    const steps = [1, 2, 3, 4, 5];
    const currentIndex = steps.indexOf(currentStep);
    const percent = (currentIndex / (steps.length - 1)) * 100;
    document.getElementById('progressFill').style.width = percent + '%';
    
    // Update step indicators
    for (let i = 1; i <= 5; i++) {
        const indicator = document.getElementById(`step${i}Indicator`);
        if (indicator) {
            indicator.classList.remove('active', 'completed');
            if (i < currentStep) {
                indicator.classList.add('completed');
            } else if (i === currentStep) {
                indicator.classList.add('active');
            }
        }
    }
}

function showStep(step) {
    document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
    document.getElementById(`step${step}`).classList.add('active');
    currentStep = step;
    updateProgress();
    
    // Show/hide back button
    document.getElementById('prevBtn').style.display = step === 1 ? 'none' : 'inline-flex';
    
    // Change next button text on last step
    const nextBtn = document.getElementById('nextBtn');
    if (step === 5) {
        nextBtn.style.display = 'none';
    } else {
        nextBtn.style.display = 'inline-flex';
        if (step === 4) {
            nextBtn.innerHTML = '📧 Angebot anfordern →';
        } else {
            nextBtn.innerHTML = 'Weiter →';
        }
    }
}

// Event listeners for cards
document.querySelectorAll('#step1 .card').forEach(card => {
    card.addEventListener('click', function() {
        document.querySelectorAll('#step1 .card').forEach(c => c.classList.remove('selected'));
        this.classList.add('selected');
        selectedProperty = this.dataset.value;
        answersHistory.property_type = selectedProperty;
    });
});

document.querySelectorAll('#step2 .card').forEach(card => {
    card.addEventListener('click', function() {
        document.querySelectorAll('#step2 .card').forEach(c => c.classList.remove('selected'));
        this.classList.add('selected');
        selectedServiceId = parseInt(this.dataset.serviceId);
        answersHistory.service_id = selectedServiceId;
        
        // Auto-advance after selection
        setTimeout(() => showStep(3), 300);
    });
});

// Previous button
document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentStep > 1) {
        showStep(currentStep - 1);
    }
});

// Next button
document.getElementById('nextBtn').addEventListener('click', async () => {
    // Prevent double clicks
    if (isCalculating) return;
    
    // Validation for step 1
    if (currentStep === 1 && !selectedProperty) {
        alert('Bitte wählen Sie einen Immobilientyp.');
        return;
    }
    
    // Validation for step 2
    if (currentStep === 2 && !selectedServiceId) {
        alert('Bitte wählen Sie eine Modernisierungsmaßnahme.');
        return;
    }
    
    // Handle step 3 validation
    if (currentStep === 3) {
        const area = document.getElementById('livingArea').value;
        if (!area || area <= 0) {
            document.getElementById('areaError').innerText = 'Bitte geben Sie eine gültige Wohnfläche ein.';
            return;
        }
        document.getElementById('areaError').innerText = '';
        answersHistory.living_area = parseFloat(area);
        answersHistory.construction_year = document.getElementById('constructionYear').value || null;
        answersHistory.floors = document.getElementById('floors').value;
        
        showStep(4);
        return;
    }
    
    // Handle step 4 - Calculate and save
    if (currentStep === 4) {
        const firstName = document.getElementById('firstName').value;
        const email = document.getElementById('email').value;
        
        if (!firstName || !email) {
            document.getElementById('contactError').innerText = 'Bitte geben Sie Vorname und E-Mail ein.';
            return;
        }
        document.getElementById('contactError').innerText = '';
        
        answersHistory.first_name = firstName;
        answersHistory.last_name = document.getElementById('lastName').value;
        answersHistory.email = email;
        answersHistory.phone = document.getElementById('phone').value;
        answersHistory.city = document.getElementById('city').value;
        
        // Show loading state
        isCalculating = true;
        const nextBtn = document.getElementById('nextBtn');
        const originalText = nextBtn.innerHTML;
        nextBtn.innerHTML = '<span class="loading"></span> Wird berechnet...';
        nextBtn.disabled = true;
        
        try {
            await calculateAndSave();
            showStep(5);
        } catch (error) {
            console.error('Error:', error);
            document.getElementById('contactError').innerText = 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es später erneut.';
        } finally {
            // Reset button state
            nextBtn.innerHTML = originalText;
            nextBtn.disabled = false;
            isCalculating = false;
        }
        return;
    }
    
    // Default: go to next step
    if (currentStep < 4) {
        showStep(currentStep + 1);
    }
});

async function calculateAndSave() {
    try {
        const payload = {
            service_id: selectedServiceId,
            living_area: answersHistory.living_area,
            property_type: selectedProperty,
            answers: answersHistory
        };
        
        // Add units for windows
        if (selectedServiceId === 3 && answersHistory.window_count) {
            payload.units = answersHistory.window_count;
        }
        
        // Calculate price
        const priceResponse = await fetch('/api/modernisierungscheck/calculate', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        
        const priceData = await priceResponse.json();
        
        if (priceData.success) {
            // Display price
            document.getElementById('priceValue').innerHTML = 
                priceData.total_price.toLocaleString('de-DE');
            
            // Save lead
            const saveResponse = await fetch('/api/modernisierungscheck/save-lead', {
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
            
            const saveData = await saveResponse.json();
            
            if (saveData.success) {
                document.getElementById('successMessage').style.display = 'block';
            }
        } else {
            throw new Error(priceData.error || 'Calculation failed');
        }
    } catch (error) {
        console.error('Error:', error);
        throw error;
    }
}

// Initialize
updateProgress();

// Optional: Add window count step for windows (if needed)
// For now, we'll skip step 4 for windows since it's not in the HTML
// But we can add it back if needed
</script>
</body>
</html>