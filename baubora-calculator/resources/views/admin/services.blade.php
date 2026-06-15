<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Services verwalten - Baubora Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        /* Mobile menu button */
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

        /* Content */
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
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 1.8rem;
            color: #333;
        }

        .header span {
            background: #e7f1ff;
            padding: 8px 16px;
            border-radius: 20px;
            color: #0d6efd;
            font-weight: 500;
            font-size: 14px;
        }

        /* Card */
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        /* Table - Responsive */
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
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

        /* Badges */
        .badge {
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 12px;
            color: #fff;
            display: inline-block;
        }

        .badge-active {
            background: #28a745;
        }

        .badge-inactive {
            background: #dc3545;
        }

        .badge-per-sqm {
            background: #17a2b8;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 10px;
        }

        .badge-per-unit {
            background: #fd7e14;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 10px;
        }

        .badge-flat {
            background: #6c757d;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 10px;
        }

        /* Buttons Container */
        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* Buttons - Desktop (show text) */
        .edit-btn {
            background: #0d6efd;
            color: #fff;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .edit-btn:hover {
            background: #0b5ed7;
            transform: translateY(-1px);
        }

        .price-btn {
            background: #28a745;
            color: #fff;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.2s;
        }

        .price-btn:hover {
            background: #218838;
            transform: translateY(-1px);
        }

        /* Button text - visible on desktop */
        .btn-text {
            display: inline;
        }

        .logout {
            background: #dc3545;
            margin-top: 50px;
        }

        .logout:hover {
            background: #c82333 !important;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            width: 500px;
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
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-content input,
        .modal-content select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.2s;
        }

        .modal-content input:focus,
        .modal-content select:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
        }

        .modal-content label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
            cursor: pointer;
        }

        .modal-content input[type="checkbox"] {
            width: auto;
            margin: 0;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
            font-size: 13px;
        }

        .save-btn {
            background: #28a745;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 10px;
            transition: 0.2s;
        }

        .save-btn:hover {
            background: #218838;
            transform: translateY(-1px);
        }

        .close-btn {
            background: #6c757d;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.2s;
        }

        .close-btn:hover {
            background: #5a6268;
        }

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

        /* Sidebar Overlay (mobile) */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Scrollbar styling */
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

        /* Calculation type styles */
        .calc-type {
            display: flex;
            gap: 15px;
            margin: 15px 0;
            flex-wrap: wrap;
        }

        .calc-type label {
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: normal;
        }

        /* Price fields container */
        .price-fields {
            margin-top: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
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
                font-size: 1.5rem;
            }

            .header span {
                font-size: 12px;
            }

            .card {
                padding: 15px;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            table {
                font-size: 13px;
                min-width: 700px;
            }

            th, td {
                padding: 10px 8px;
            }

            /* Mobile: Hide button text, show only icons - BUTTONS LARGER */
            .btn-text {
                display: none;
            }

            .action-buttons {
                gap: 12px;
                flex-direction: column;
            }

            .edit-btn, .price-btn {
                padding: 10px 14px;
                font-size: 16px;
                justify-content: center;
                min-width: 60px;
            }

            .edit-btn {
                background: #0d6efd;
            }

            .price-btn {
                background: #28a745;
            }

            /* Make icons larger on mobile */
            .edit-btn::before {
                content: "✏️";
                font-size: 18px;
            }

            .edit-btn span:first-child {
                display: none;
            }

            .price-btn::before {
                content: "💰";
                font-size: 18px;
            }

            .price-btn span:first-child {
                display: none;
            }

            /* Remove original icon emoji */
            .edit-btn span:not(.btn-text),
            .price-btn span:not(.btn-text) {
                display: none;
            }

            .modal-content {
                padding: 20px;
                width: 95%;
            }

            .modal-content h2 {
                font-size: 1.3rem;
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
                font-size: 1.3rem;
            }

            .card {
                padding: 10px;
            }

            table {
                font-size: 11px;
                min-width: 600px;
            }

            th, td {
                padding: 8px 6px;
            }

            .badge {
                font-size: 10px;
                padding: 2px 6px;
            }

            .edit-btn, .price-btn {
                padding: 8px 12px;
                font-size: 15px;
                min-width: 55px;
            }

            .action-buttons {
                gap: 10px;
            }

            .modal-content {
                padding: 15px;
            }

            .save-btn, .close-btn {
                padding: 8px 15px;
                font-size: 13px;
            }
        }

        /* Tablet landscape */
        @media (min-width: 769px) and (max-width: 1024px) {
            .content {
                margin-left: 260px;
                padding: 20px;
            }

            table {
                font-size: 13px;
            }

            th, td {
                padding: 10px;
            }

            /* Keep text on tablet */
            .btn-text {
                display: inline;
            }
        }

        /* Desktop - ensure text is visible */
        @media (min-width: 769px) {
            .btn-text {
                display: inline;
            }
            
            .action-buttons {
                flex-direction: row;
            }
        }

        /* Print styles */
        @media print {
            .sidebar,
            .menu-toggle,
            .sidebar-overlay,
            .edit-btn,
            .price-btn,
            .modal {
                display: none !important;
            }

            .content {
                margin-left: 0;
                padding: 0;
            }

            .card {
                box-shadow: none;
                padding: 0;
            }

            table {
                font-size: 10px;
            }

            .badge {
                print-color-adjust: exact;
            }
        }

        /* Loading spinner */
        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #fff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.6s linear infinite;
            margin-right: 5px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Quick stats bar */
        .stats-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .stat-mini {
            background: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 13px;
            color: #555;
        }

        .stat-mini strong {
            color: #0d6efd;
            font-size: 18px;
            margin-right: 5px;
        }

        /* Service name styling */
        .service-name {
            font-weight: 600;
            color: #1a2a3a;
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
        <a href="/admin/logout" class="logout">🚪 Logout</a>
    </div>
    
    <div class="content">
        <div class="header">
            <h1>⚙️ Services & Preise verwalten</h1>
            <span>👤 {{ session('admin_name') }}</span>
        </div>
        
        <!-- Quick Stats -->
        <div class="stats-bar">
            <div class="stat-mini"><strong>{{ $services->where('active', 1)->count() }}</strong> Aktive Services</div>
            <div class="stat-mini"><strong>{{ $services->where('active', 0)->count() }}</strong> Inaktive Services</div>
            <div class="stat-mini"><strong>{{ $services->count() }}</strong> Total</div>
        </div>
        
        <div class="card">
            <div id="successMessage" class="success-message">✅ Service erfolgreich aktualisiert!</div>
            
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Berechnung</th>
                            <th>Preis/m²</th>
                            <th>Preis/Einheit</th>
                            <th>Pauschale</th>
                            <th>Status</th>
                            <th>Aktion</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $service)
                        <tr>
                            <td>{{ $service->id }}</td>
                            <td><span class="service-name">{{ $service->name }}</span></td>
                            <td>
                                @if($service->calculation_type == 'per_sqm')
                                    <span class="badge-per-sqm">📐 pro m²</span>
                                @elseif($service->calculation_type == 'per_unit')
                                    <span class="badge-per-unit">🔢 pro Einheit</span>
                                @else
                                    <span class="badge-flat">💰 Pauschale</span>
                                @endif
                            </td>
                            <td>
                                @if($service->base_price_per_sqm)
                                    <strong>{{ number_format($service->base_price_per_sqm, 2) }} €</strong>
                                @else
                                    <span style="color:#999;">-</span>
                                @endif
                            </td>
                            <td>
                                @if($service->base_price_per_unit)
                                    <strong>{{ number_format($service->base_price_per_unit, 2) }} €</strong>
                                @else
                                    <span style="color:#999;">-</span>
                                @endif
                            </td>
                            <td>
                                @if($service->base_price_flat)
                                    <strong>{{ number_format($service->base_price_flat, 2) }} €</strong>
                                @else
                                    <span style="color:#999;">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $service->active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $service->active ? '● Aktiv' : '○ Inaktiv' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="edit-btn" onclick="editService({{ $service->id }})" title="Bearbeiten">
                                        <span>✏️</span><span class="btn-text"> Bearbeiten</span>
                                    </button>
                                    <a href="/admin/service/{{ $service->id }}/price-ranges" class="price-btn" title="Preisbereiche verwalten">
                                        <span>💰</span><span class="btn-text"> Preise</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>✏️ Service bearbeiten</h2>
            <form id="editForm">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label>Service Name *</label>
                    <input type="text" name="name" id="edit_name" placeholder="z.B. Fassadendämmung" required>
                </div>
                
                <div class="form-group">
                    <label>Berechnungstyp *</label>
                    <div class="calc-type">
                        <label>
                            <input type="radio" name="calculation_type" value="per_sqm" id="calc_per_sqm"> 
                            📐 pro m²
                        </label>
                        <label>
                            <input type="radio" name="calculation_type" value="per_unit" id="calc_per_unit"> 
                            🔢 pro Einheit
                        </label>
                        <label>
                            <input type="radio" name="calculation_type" value="flat" id="calc_flat"> 
                            💰 Pauschale
                        </label>
                    </div>
                </div>
                
                <div class="price-fields" id="priceFields">
                    <div class="form-group" id="price_sqm_group">
                        <label>Preis pro m² (€)</label>
                        <input type="number" step="0.01" name="base_price_per_sqm" id="edit_price_sqm" placeholder="z.B. 150.00">
                    </div>
                    <div class="form-group" id="price_unit_group" style="display: none;">
                        <label>Preis pro Einheit (€)</label>
                        <input type="number" step="0.01" name="base_price_per_unit" id="edit_price_unit" placeholder="z.B. 5000.00">
                    </div>
                    <div class="form-group" id="price_flat_group" style="display: none;">
                        <label>Pauschale (€)</label>
                        <input type="number" step="0.01" name="base_price_flat" id="edit_price_flat" placeholder="z.B. 25000.00">
                    </div>
                </div>
                
                <label>
                    <input type="checkbox" name="active" id="edit_active"> 
                    🟢 Aktiv (Service wird im Rechner angezeigt)
                </label>
                
                <div style="margin-top: 25px;">
                    <button type="submit" class="save-btn">💾 Speichern</button>
                    <button type="button" class="close-btn" onclick="closeModal()">❌ Abbrechen</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        let currentServiceId = null;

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

        // Show/hide price fields based on calculation type
        function updatePriceFields() {
            const calcType = document.querySelector('input[name="calculation_type"]:checked');
            if (!calcType) return;
            
            const sqmGroup = document.getElementById('price_sqm_group');
            const unitGroup = document.getElementById('price_unit_group');
            const flatGroup = document.getElementById('price_flat_group');
            
            sqmGroup.style.display = 'none';
            unitGroup.style.display = 'none';
            flatGroup.style.display = 'none';
            
            if (calcType.value === 'per_sqm') {
                sqmGroup.style.display = 'block';
            } else if (calcType.value === 'per_unit') {
                unitGroup.style.display = 'block';
            } else if (calcType.value === 'flat') {
                flatGroup.style.display = 'block';
            }
        }
        
        document.querySelectorAll('input[name="calculation_type"]').forEach(radio => {
            radio.addEventListener('change', updatePriceFields);
        });

        async function editService(id) {
            currentServiceId = id;
            try {
                const response = await fetch(`/admin/service/${id}/edit`);
                const service = await response.json();
                
                document.getElementById('edit_name').value = service.name;
                document.getElementById('edit_price_sqm').value = service.base_price_per_sqm || '';
                document.getElementById('edit_price_unit').value = service.base_price_per_unit || '';
                document.getElementById('edit_price_flat').value = service.base_price_flat || '';
                document.getElementById('edit_active').checked = service.active == 1;
                
                // Set calculation type radio
                const calcType = service.calculation_type || 'per_sqm';
                document.querySelector(`input[name="calculation_type"][value="${calcType}"]`).checked = true;
                updatePriceFields();
                
                document.getElementById('editModal').style.display = 'flex';
            } catch (error) {
                console.error('Error:', error);
                alert('Fehler beim Laden des Services: ' + error.message);
            }
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        document.getElementById('editForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const calcType = document.querySelector('input[name="calculation_type"]:checked');
            if (!calcType) {
                alert('Bitte wählen Sie einen Berechnungstyp aus.');
                return;
            }
            
            const data = {
                name: document.getElementById('edit_name').value,
                calculation_type: calcType.value,
                base_price_per_sqm: document.getElementById('edit_price_sqm').value || null,
                base_price_per_unit: document.getElementById('edit_price_unit').value || null,
                base_price_flat: document.getElementById('edit_price_flat').value || null,
                active: document.getElementById('edit_active').checked ? 1 : 0
            };
            
            const submitBtn = document.querySelector('#editForm .save-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="loading-spinner"></span> Speichern...';
            submitBtn.disabled = true;
            
            try {
                const response = await fetch(`/admin/service/${currentServiceId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    const msg = document.getElementById('successMessage');
                    msg.style.display = 'block';
                    setTimeout(() => {
                        msg.style.display = 'none';
                        location.reload();
                    }, 1500);
                } else {
                    alert('Fehler: ' + (result.message || 'Unbekannter Fehler'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Fehler beim Speichern. Bitte versuchen Sie es erneut.');
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });

        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>