<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Dashboard - Baubora Admin</title>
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
        }

        /* Stats Cards - Responsive Grid */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            color: #0d6efd;
        }

        .stat-card .unit {
            font-size: 14px;
            color: #999;
            margin-left: 5px;
        }

        /* Leads Section */
        .leads-section {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        .leads-section h2 {
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Table - Responsive */
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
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

        .badge {
            background: #28a745;
            color: #fff;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }

        .logout {
            background: #dc3545;
            margin-top: 50px;
        }

        .logout:hover {
            background: #c82333 !important;
        }

        .view-link {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
        }

        .view-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state p {
            margin: 10px 0;
        }

        /* Responsive Design */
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

            .stats {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card .number {
                font-size: 28px;
            }

            .leads-section {
                padding: 15px;
            }

            .leads-section h2 {
                font-size: 1.3rem;
            }

            /* Make table horizontally scrollable on mobile */
            .leads-section {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            table {
                font-size: 13px;
            }

            th, td {
                padding: 8px;
            }
        }

        @media (max-width: 480px) {
            .content {
                padding: 60px 10px 10px 10px;
            }

            .header {
                padding: 15px;
            }

            .header span {
                font-size: 12px;
            }

            table {
                font-size: 11px;
            }

            th, td {
                padding: 6px;
            }

            .view-link {
                font-size: 11px;
            }
        }

        /* Overlay for mobile when sidebar is open */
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
    </style>
</head>
<body>
    <!-- Mobile Menu Button -->
    <button class="menu-toggle" id="menuToggle">☰</button>
    
    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="sidebar" id="sidebar">
        <h3>🏠 Baubora Admin</h3>
        <a href="/admin/dashboard" class="active">📊 Dashboard</a>
        <a href="/admin/services">⚙️ Services & Preise</a>
        <a href="/admin/leads">📋 Leads</a>
        <a href="/admin/logout" class="logout">🚪 Logout</a>
    </div>
    
    <div class="content">
        <div class="header">
            <h1>Dashboard</h1>
            <span>Willkommen, {{ session('admin_name') }}</span>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <h3>Total Leads</h3>
                <div class="number">{{ $totalLeads }}</div>
            </div>
            <div class="stat-card">
                <h3>Aktive Services</h3>
                <div class="number">{{ $services->where('active', 1)->count() }}</div>
            </div>
            <div class="stat-card">
                <h3>Services Gesamt</h3>
                <div class="number">{{ $services->count() }}</div>
            </div>
        </div>
        
        <div class="leads-section">
            <h2>
                📊 Letzte Leads 
                <span class="badge">10 neueste</span>
            </h2>
            
            @if(count($leads) > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>E-Mail</th>
                        <th>Immobilie</th>
                        <th>Fläche</th>
                        <th>Preis (min.)</th>
                        <th>Datum</th>
                        <th>Aktion</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leads as $lead)
                    <tr>
                        <td>{{ $lead->id }}</td>
                        <td>{{ $lead->first_name }} {{ $lead->last_name }}</td>
                        <td>{{ $lead->email }}</td>
                        <td>
                            @if($lead->property_type == 'single_family')
                                Einfamilienhaus
                            @elseif($lead->property_type == 'multi_family')
                                Mehrfamilienhaus
                            @elseif($lead->property_type == 'apartment')
                                Eigentumswohnung
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $lead->living_area ? $lead->living_area . ' m²' : '-' }}</td>
                        <td>{{ number_format($lead->estimated_min_price ?? 0, 0, ',', '.') }} €</td>
                        <td>{{ $lead->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            <a href="/admin/lead/{{ $lead->id }}" class="view-link">Details →</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <p>📭 Keine Leads vorhanden.</p>
                <p>Wenn Kunden den Modernisierungsrechner nutzen, werden hier die Daten angezeigt.</p>
            </div>
            @endif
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

        menuToggle.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', toggleSidebar);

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