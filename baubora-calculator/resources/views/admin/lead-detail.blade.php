<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Lead Detail #{{ $lead->id }} - Baubora Admin</title>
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

        .sidebar a:hover {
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
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 1.8rem;
            color: #333;
        }

        .back-link {
            color: #0d6efd;
            text-decoration: none;
            padding: 8px 16px;
            background: #e7f1ff;
            border-radius: 8px;
            transition: 0.3s;
            display: inline-block;
        }

        .back-link:hover {
            background: #d0e4ff;
            transform: translateX(-3px);
        }

        /* Cards */
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #f0f4f8;
            padding-bottom: 10px;
            font-size: 1.4rem;
        }

        /* Grid für Informationen - Responsive */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .info-item {
            padding: 12px;
            background: #f8f9fa;
            border-radius: 10px;
            transition: all 0.2s;
        }

        .info-item:hover {
            background: #e7f1ff;
        }

        .info-item label {
            font-weight: 600;
            color: #666;
            display: block;
            margin-bottom: 5px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-item .value {
            font-size: 16px;
            color: #333;
            word-break: break-word;
        }

        /* JSON View */
        .json-view {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', 'Monaco', monospace;
            font-size: 13px;
            white-space: pre-wrap;
            word-wrap: break-word;
            overflow-x: auto;
            max-height: 500px;
            overflow-y: auto;
        }

        .json-view pre {
            margin: 0;
            font-family: inherit;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-new {
            background: #28a745;
            color: #fff;
        }

        .badge-contacted {
            background: #ffc107;
            color: #333;
        }

        .badge-completed {
            background: #17a2b8;
            color: #fff;
        }

        /* Price Range */
        .price-range {
            font-size: 20px;
            font-weight: bold;
            color: #0d6efd;
        }

        /* Logout button */
        .logout {
            background: #dc3545;
            margin-top: 50px;
        }

        .logout:hover {
            background: #c82333 !important;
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

            .back-link {
                align-self: center;
            }

            .card {
                padding: 18px;
            }

            .card h2 {
                font-size: 1.2rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .info-item {
                padding: 10px;
            }

            .info-item .value {
                font-size: 14px;
            }

            .price-range {
                font-size: 18px;
            }

            .json-view {
                font-size: 11px;
                max-height: 400px;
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

            .back-link {
                font-size: 13px;
                padding: 6px 12px;
            }

            .card {
                padding: 12px;
            }

            .card h2 {
                font-size: 1.1rem;
                margin-bottom: 15px;
            }

            .info-item {
                padding: 8px;
            }

            .info-item label {
                font-size: 10px;
            }

            .info-item .value {
                font-size: 13px;
            }

            .price-range {
                font-size: 16px;
            }

            .json-view {
                font-size: 10px;
                max-height: 350px;
                padding: 10px;
            }

            .badge {
                font-size: 10px;
                padding: 3px 8px;
            }
        }

        /* Tablet landscape */
        @media (min-width: 769px) and (max-width: 1024px) {
            .content {
                margin-left: 260px;
                padding: 20px;
            }

            .info-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }

            .header h1 {
                font-size: 1.6rem;
            }
        }

        /* Print styles */
        @media print {
            .sidebar,
            .menu-toggle,
            .sidebar-overlay,
            .back-link {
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

            .json-view {
                background: #f8f9fa;
                color: #333;
                border: 1px solid #ddd;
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
        <a href="/admin/services">⚙️ Services & Preise</a>
        <a href="/admin/leads">📋 Leads</a>
        <a href="/admin/logout" class="logout">🚪 Logout</a>
    </div>
    
    <div class="content">
        <div class="header">
            <h1>📄 Lead Details #{{ $lead->id }}</h1>
            <a href="/admin/leads" class="back-link">← Zurück zu Leads</a>
        </div>
        
        <!-- Kontakt Informationen -->
        <div class="card">
            <h2>📞 Kontaktinformationen</h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Vorname</label>
                    <div class="value">{{ $lead->first_name ?: '-' }}</div>
                </div>
                <div class="info-item">
                    <label>Nachname</label>
                    <div class="value">{{ $lead->last_name ?: '-' }}</div>
                </div>
                <div class="info-item">
                    <label>E-Mail</label>
                    <div class="value">{{ $lead->email ?: '-' }}</div>
                </div>
                <div class="info-item">
                    <label>Telefon</label>
                    <div class="value">{{ $lead->phone ?: '-' }}</div>
                </div>
                <div class="info-item">
                    <label>Stadt</label>
                    <div class="value">{{ $lead->city ?: '-' }}</div>
                </div>
                <div class="info-item">
                    <label>PLZ</label>
                    <div class="value">{{ $lead->postal_code ?: '-' }}</div>
                </div>
            </div>
        </div>
        
        <!-- Immobilien Informationen -->
        <div class="card">
            <h2>🏠 Immobilieninformationen</h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Immobilientyp</label>
                    <div class="value">
                        @if($lead->property_type == 'single_family')
                            🏡 Einfamilienhaus / Reihenhaus
                        @elseif($lead->property_type == 'multi_family')
                            🏢 Mehrfamilienhaus (2-6 Parteien)
                        @elseif($lead->property_type == 'apartment')
                            🏢 Eigentumswohnung
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="info-item">
                    <label>Wohnfläche</label>
                    <div class="value">{{ $lead->living_area ? $lead->living_area . ' m²' : '-' }}</div>
                </div>
                <div class="info-item">
                    <label>Baujahr</label>
                    <div class="value">{{ $lead->construction_year ?: '-' }}</div>
                </div>
            </div>
        </div>
        
        <!-- Preis Information -->
        <div class="card">
            <h2>💰 Preisinformationen</h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Geschätzte Kosten (min.)</label>
                    <div class="value price-range">{{ number_format($lead->estimated_min_price ?? 0, 0, ',', '.') }} €</div>
                </div>
                <div class="info-item">
                    <label>Geschätzte Kosten (max.)</label>
                    <div class="value price-range">{{ number_format($lead->estimated_max_price ?? 0, 0, ',', '.') }} €</div>
                </div>
                <div class="info-item">
                    <label>Status</label>
                    <div class="value">
                        @php
                            $status = $lead->status ?? 'new';
                            $badgeClass = 'badge-new';
                            if($status == 'contacted') $badgeClass = 'badge-contacted';
                            if($status == 'completed') $badgeClass = 'badge-completed';
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                            @if($status == 'new') 🆕 Neu
                            @elseif($status == 'contacted') 📞 Kontaktiert
                            @elseif($status == 'completed') ✅ Abgeschlossen
                            @else {{ $status }}
                            @endif
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <label>Erstellt am</label>
                    <div class="value">{{ $lead->created_at->format('d.m.Y H:i:s') }}</div>
                </div>
                <div class="info-item">
                    <label>Letzte Aktualisierung</label>
                    <div class="value">{{ $lead->updated_at->format('d.m.Y H:i:s') }}</div>
                </div>
            </div>
        </div>
        
        <!-- JSON Antworten -->
        <div class="card">
            <h2>📋 Alle Antworten des Kunden (JSON)</h2>
            <div class="json-view">
                <pre>{{ json_encode($lead->answers_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle functionality
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('active');
            
            // Prevent body scroll when sidebar is open on mobile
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

        // Close sidebar when a link is clicked (mobile)
        const sidebarLinks = sidebar.querySelectorAll('a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    toggleSidebar();
                }
            });
        });

        // Close sidebar on window resize if open and screen becomes larger
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768 && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    </script>
</body>
</html>