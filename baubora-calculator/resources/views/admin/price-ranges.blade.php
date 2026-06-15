<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Preisranges - {{ $service->name }} - Baubora Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background: #f0f4f8; 
        }
        
        /* Sidebar - Responsive */
        .sidebar { 
            width: 260px; 
            background: #1a2a3a; 
            color: #fff; 
            position: fixed; 
            height: 100%; 
            padding: 20px; 
            transition: transform 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }
        
             /* Mobile menu button - RIGHT SIDE */
            .menu-toggle {
                display: none;
                position: fixed;
                top: 15px;
                right: 15px;  /* ← NDRYSHUAR NË RIGHT */
                z-index: 1001;
                background: #1a2a3a;
                color: white;
                border: none;
                padding: 10px 15px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 20px;
                transition: 0.3s;
            } 
                  @media (max-width: 768px) {
                /* ... kodi ekzistues ... */

                /* Shto këtë për të dhënë hapësirë në anën e djathtë */
                .content {
                    margin-left: 0;
                    padding: 70px 15px 15px 15px;
                }

                /* Opsionale: Nëse dëshironi që header të ketë hapësirë */
                .header {
                    padding-right: 50px; /* Hapësirë për hamburger menu */
                }
            }

        
        .menu-toggle:hover {
            background: #0d6efd;
        }
        
        .sidebar h3 { 
            margin-bottom: 30px; 
            text-align: center; 
            font-size: 1.5rem;
        }
        
        .sidebar a { 
            display: block; 
            color: #fff; 
            text-decoration: none; 
            padding: 12px 15px; 
            margin: 5px 0; 
            border-radius: 8px; 
            transition: 0.3s;
        }
        
        .sidebar a:hover, 
        .sidebar a.active { 
            background: #0d6efd; 
        }
        
        .content { 
            margin-left: 260px; 
            padding: 30px; 
            transition: margin-left 0.3s ease;
        }
        
        /* Header */
        .header { 
            background: #fff; 
            padding: 20px; 
            border-radius: 12px; 
            margin-bottom: 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .header h1 { 
            font-size: 1.5rem; 
            color: #333;
            word-break: break-word;
        }
        
        /* Cards */
        .card { 
            background: #fff; 
            border-radius: 12px; 
            padding: 20px; 
            margin-bottom: 20px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .card:hover {
            transform: translateY(-2px);
        }
        
        .card h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        /* Form styling */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
            font-size: 13px;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        
        .form-field {
            flex: 1;
            min-width: 150px;
        }
        
        input, select {
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.2s;
            width: 100%;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
        }
        
        /* Table */
        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            min-width: 500px;
        }
        
        th, td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #eee; 
        }
        
        th { 
            background: #f8f9fa; 
            font-weight: 600;
            color: #555;
            position: sticky;
            top: 0;
        }
        
        tr:hover { 
            background: #f8f9fa; 
        }
        
        /* Buttons */
        .btn { 
            background: #0d6efd; 
            color: #fff; 
            border: none; 
            padding: 8px 16px; 
            border-radius: 6px; 
            cursor: pointer; 
            transition: 0.2s;
            font-size: 14px;
        }
        
        .btn:hover {
            transform: translateY(-1px);
            filter: brightness(105%);
        }
        
        .btn-danger { 
            background: #dc3545; 
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-success { 
            background: #28a745; 
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        
        .btn-sm {
            padding: 4px 8px;
            font-size: 12px;
        }
        
        /* Modal */
        .modal { 
            display: none; 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0,0,0,0.5); 
            justify-content: center; 
            align-items: center; 
            z-index: 2000;
        }
        
        .modal-content { 
            background: #fff; 
            border-radius: 12px; 
            padding: 25px; 
            width: 450px; 
            max-width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalFadeIn 0.3s ease;
        }
        
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-content h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .modal-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        /* Success message */
        .success-message { 
            background: #d4edda; 
            color: #155724; 
            padding: 12px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            display: none; 
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Back link */
        .back-link { 
            color: #0d6efd; 
            text-decoration: none; 
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 12px;
            background: #e7f1ff;
            border-radius: 8px;
            transition: 0.2s;
        }
        
        .back-link:hover {
            background: #d0e4ff;
            transform: translateX(-3px);
        }
        
        /* Price row */
        .price-row { 
            transition: 0.2s; 
        }
        
        .price-row:hover { 
            background: #f8f9fa; 
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .empty-state p {
            margin: 10px 0;
        }
        
        /* Price preview */
        .price-preview {
            background: #e7f1ff;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            color: #0d6efd;
        }
        
        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        .sidebar-overlay.active {
            display: block;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Loading spinner */
        .loading-spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid #fff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.6s linear infinite;
            margin-right: 5px;
            vertical-align: middle;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* ========== RESPONSIVE DESIGN ========== */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .content {
                margin-left: 0;
                padding: 70px 15px 15px 15px;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .header h1 {
                font-size: 1.3rem;
            }
            
            .card {
                padding: 15px;
            }
            
            .card h2 {
                font-size: 1.2rem;
            }
            
            .form-row {
                flex-direction: column;
            }
            
            .form-field {
                width: 100%;
            }
            
            .table-container {
                overflow-x: auto;
            }
            
            table {
                font-size: 13px;
            }
            
            th, td {
                padding: 8px;
            }
            
            .btn {
                padding: 6px 12px;
                font-size: 12px;
            }
            
            .modal-content {
                padding: 20px;
                width: 95%;
            }
        }
        
        @media (max-width: 480px) {
            .content {
                padding: 60px 10px 10px 10px;
            }
            
            .header {
                padding: 15px;
            }
            
            .header h1 {
                font-size: 1.1rem;
            }
            
            .back-link {
                font-size: 12px;
                padding: 6px 10px;
            }
            
            .card {
                padding: 12px;
            }
            
            .card h2 {
                font-size: 1.1rem;
            }
            
            table {
                font-size: 11px;
            }
            
            th, td {
                padding: 6px;
            }
            
            .btn {
                padding: 4px 8px;
                font-size: 11px;
            }
            
            input {
                padding: 8px;
                font-size: 13px;
            }
        }
        
        /* Tablet landscape */
        @media (min-width: 769px) and (max-width: 1024px) {
            .content {
                margin-left: 260px;
                padding: 20px;
            }
            
            .form-row {
                flex-wrap: wrap;
            }
        }
        
        /* Print styles */
        @media print {
            .sidebar,
            .menu-toggle,
            .sidebar-overlay,
            .btn,
            .back-link,
            .modal {
                display: none !important;
            }
            
            .content {
                margin-left: 0;
                padding: 0;
            }
            
            .card {
                break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            table {
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Button -->
    <button class="menu-toggle" id="menuToggle">☰</button>
    
    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="sidebar" id="sidebar">
        <h3>🏠 Baubora Admin</h3>
        <a href="/admin/dashboard">📊 Dashboard</a>
        <a href="/admin/services" class="active">⚙️ Services & Preise</a>
        <a href="/admin/leads">📋 Leads</a>
        <a href="/admin/logout" style="margin-top:50px; background:#dc3545">🚪 Logout</a>
    </div>
    
    <div class="content">
        <div class="header">
            <h1>💰 Preisranges: {{ $service->name }}</h1>
            <a href="/admin/services" class="back-link">← Zurück zu Services</a>
        </div>
        
        <div id="successMessage" class="success-message"></div>
        
        <!-- Formulari për shtimin e rangut të ri -->
        <div class="card">
            <h2>➕ Neuen Preisbereich hinzufügen</h2>
            <form id="addRangeForm">
                @csrf
                <div class="form-row">
                    <div class="form-field">
                        <label>Von (m²) *</label>
                        <input type="number" name="from_value" id="from_value" placeholder="z.B. 0" required>
                    </div>
                    <div class="form-field">
                        <label>Bis (m²) *</label>
                        <input type="number" name="to_value" id="to_value" placeholder="z.B. 50" required>
                    </div>
                    <div class="form-field">
                        <label>Preis pro m² (€) *</label>
                        <input type="number" step="0.01" name="unit_price" id="unit_price" placeholder="z.B. 150.00" required>
                    </div>
                    <div class="form-field">
                        <button type="submit" class="btn btn-success" style="margin-top: 24px;">➕ Hinzufügen</button>
                    </div>
                </div>
            </form>
            <div class="price-preview" style="margin-top: 15px;">
                💡 Tipp: Preisbereiche werden nach der Wohnfläche berechnet. Wenn die Fläche in einen Bereich fällt, wird der entsprechende Preis/m² verwendet.
            </div>
        </div>
        
        <!-- Lista e range-ve ekzistuese -->
        <div class="card">
            <h2>📋 Vorhandene Preisbereiche</h2>
            
            @if(count($priceRanges) > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Von (m²)</th>
                            <th>Bis (m²)</th>
                            <th>Preis/m²</th>
                            <th style="width: 120px;">Aktion</th>
                        </tr>
                    </thead>
                    <tbody id="priceRangesTable">
                        @foreach($priceRanges as $range)
                        <tr id="row-{{ $range->id }}" class="price-row">
                            <td><strong>{{ $range->from_value }}</strong> m²</td>
                            <td><strong>{{ $range->to_value }}</strong> m²</td>
                            <td><strong style="color: #28a745;">{{ number_format($range->unit_price, 2) }} €</strong> / m²</td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editRange({{ $range->id }}, {{ $range->from_value }}, {{ $range->to_value }}, {{ $range->unit_price }})" title="Bearbeiten">✏️</button>
                                <button class="btn btn-danger btn-sm" onclick="deleteRange({{ $range->id }})" title="Löschen">🗑️</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state">
                <p>📭 Keine Preisbereiche vorhanden.</p>
                <p>Fügen Sie oben einen neuen Preisbereich hinzu.</p>
            </div>
            @endif
        </div>
        
        <!-- Beispiel Preview für Berechnung -->
        @if(count($priceRanges) > 0)
        <div class="card">
            <h2>📊 Beispielberechnung</h2>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                @foreach($priceRanges->take(3) as $range)
                <div style="background: #f8f9fa; padding: 12px; border-radius: 8px; flex: 1; min-width: 150px;">
                    <div style="font-weight: bold;">{{ $range->from_value }}-{{ $range->to_value }} m²</div>
                    <div style="color: #28a745; font-size: 18px;">{{ number_format($range->unit_price, 2) }} €/m²</div>
                    <div style="font-size: 12px; color: #666;">z.B. 100 m² = {{ number_format($range->unit_price * 100, 2) }} €</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    
    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>✏️ Preisbereich bearbeiten</h2>
            <form id="editRangeForm">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Von (m²) *</label>
                    <input type="number" name="from_value" id="edit_from_value" required>
                </div>
                <div class="form-group">
                    <label>Bis (m²) *</label>
                    <input type="number" name="to_value" id="edit_to_value" required>
                </div>
                <div class="form-group">
                    <label>Preis pro m² (€) *</label>
                    <input type="number" step="0.01" name="unit_price" id="edit_unit_price" required>
                </div>
                <div class="modal-buttons">
                    <button type="submit" class="btn btn-success">💾 Speichern</button>
                    <button type="button" class="btn btn-danger" onclick="closeModal()">❌ Abbrechen</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        let currentRangeId = null;
        
        // Mobile sidebar toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        function toggleSidebar() {
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('active');
            if (sidebar.classList.contains('open')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }
        
        if (menuToggle) {
            menuToggle.addEventListener('click', toggleSidebar);
        }
        
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', toggleSidebar);
        }
        
        const sidebarLinks = sidebar.querySelectorAll('a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    toggleSidebar();
                }
            });
        });
        
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768 && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
        
        // Add new price range
        document.getElementById('addRangeForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitBtn = document.querySelector('#addRangeForm button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="loading-spinner"></span> Wird hinzugefügt...';
            submitBtn.disabled = true;
            
            const formData = new FormData();
            formData.append('from_value', document.getElementById('from_value').value);
            formData.append('to_value', document.getElementById('to_value').value);
            formData.append('unit_price', document.getElementById('unit_price').value);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            
            try {
                const response = await fetch(`/admin/service/{{ $service->id }}/price-range`, {
                    method: 'POST',
                    body: formData
                });
                
                if (response.ok) {
                    showMessage('✅ Preisbereich erfolgreich hinzugefügt!');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    const error = await response.json();
                    alert('Fehler: ' + (error.message || 'Unbekannter Fehler'));
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            } catch (error) {
                alert('Fehler: ' + error.message);
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
        
        // Edit range
        function editRange(id, fromValue, toValue, price) {
            currentRangeId = id;
            document.getElementById('edit_from_value').value = fromValue;
            document.getElementById('edit_to_value').value = toValue;
            document.getElementById('edit_unit_price').value = price;
            document.getElementById('editModal').style.display = 'flex';
        }
        
        // Save changes
        document.getElementById('editRangeForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitBtn = document.querySelector('#editRangeForm button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="loading-spinner"></span> Wird gespeichert...';
            submitBtn.disabled = true;
            
            const data = {
                from_value: document.getElementById('edit_from_value').value,
                to_value: document.getElementById('edit_to_value').value,
                unit_price: document.getElementById('edit_unit_price').value,
                _token: document.querySelector('meta[name="csrf-token"]').content,
                _method: 'PUT'
            };
            
            try {
                const response = await fetch(`/admin/price-range/${currentRangeId}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showMessage('✅ Preisbereich erfolgreich aktualisiert!');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    alert('Fehler beim Aktualisieren: ' + (result.message || 'Unbekannter Fehler'));
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            } catch (error) {
                alert('Fehler: ' + error.message);
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
        
        // Delete range
        async function deleteRange(id) {
            if(confirm('⚠️ Preisbereich wirklich löschen? Diese Aktion kann nicht rückgängig gemacht werden.')) {
                const row = document.getElementById(`row-${id}`);
                if (row) row.style.opacity = '0.5';
                
                try {
                    const response = await fetch(`/admin/price-range/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showMessage('✅ Preisbereich erfolgreich gelöscht!');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        alert('Fehler beim Löschen: ' + (result.message || 'Unbekannter Fehler'));
                        if (row) row.style.opacity = '1';
                    }
                } catch (error) {
                    alert('Fehler: ' + error.message);
                    if (row) row.style.opacity = '1';
                }
            }
        }
        
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        function showMessage(msg) {
            const msgDiv = document.getElementById('successMessage');
            msgDiv.innerHTML = msg;
            msgDiv.style.display = 'block';
            setTimeout(() => {
                msgDiv.style.display = 'none';
            }, 2000);
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) closeModal();
        }
    </script>
</body>
</html>