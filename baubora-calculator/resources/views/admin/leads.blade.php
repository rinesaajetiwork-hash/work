<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Leads - Baubora Admin</title>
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

        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }

        .status-new {
            background: #28a745;
            color: #fff;
        }

        .status-contacted {
            background: #ffc107;
            color: #333;
        }

        .status-completed {
            background: #17a2b8;
            color: #fff;
        }

        /* Action Buttons */
        .view-link {
            color: #0d6efd;
            text-decoration: none;
            margin-right: 10px;
            padding: 4px 8px;
            border-radius: 4px;
            transition: 0.2s;
            display: inline-block;
        }

        .view-link:hover {
            background: #e7f1ff;
            text-decoration: none;
        }

        .delete-btn {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 4px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: 0.2s;
        }

        .delete-btn:hover {
            background: #c82333;
            transform: scale(1.02);
        }

        /* Pagination - Responsive */
        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pagination nav {
            display: inline-block;
        }

        .pagination .page-item {
            display: inline-block;
            margin: 0 2px;
        }

        .pagination .page-link {
            padding: 8px 12px;
            background: #fff;
            border: 1px solid #dee2e6;
            color: #0d6efd;
            text-decoration: none;
            border-radius: 4px;
            transition: 0.2s;
            display: inline-block;
        }

        .pagination .page-link:hover {
            background: #e7f1ff;
            border-color: #0d6efd;
        }

        .pagination .active .page-link {
            background: #0d6efd;
            color: #fff;
            border-color: #0d6efd;
        }

        .pagination .disabled .page-link {
            color: #999;
            cursor: not-allowed;
        }

        /* Logout button */
        .logout {
            background: #dc3545;
            margin-top: 50px;
        }

        .logout:hover {
            background: #c82333 !important;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state p {
            margin: 10px 0;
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

        /* Filter Bar */
        .filter-bar {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-input {
            flex: 1;
            min-width: 200px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        .filter-select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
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

            .header span {
                font-size: 12px;
            }

            .card {
                padding: 15px;
            }

            /* Make table horizontally scrollable on mobile */
            .card {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            table {
                font-size: 13px;
                min-width: 700px;
            }

            th, td {
                padding: 8px;
            }

            .view-link, .delete-btn {
                font-size: 11px;
                padding: 3px 6px;
            }

            .pagination .page-link {
                padding: 5px 10px;
                font-size: 12px;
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
                padding: 6px;
            }

            .view-link, .delete-btn {
                font-size: 10px;
                padding: 2px 5px;
                margin-right: 5px;
            }

            .filter-bar {
                flex-direction: column;
            }

            .filter-input, .filter-select {
                width: 100%;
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
        }

        /* Print styles */
        @media print {
            .sidebar,
            .menu-toggle,
            .sidebar-overlay,
            .filter-bar,
            .delete-btn,
            .pagination {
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

            .view-link {
                text-decoration: none;
                color: #333;
            }
        }

        /* Loading state */
        .loading {
            text-align: center;
            padding: 40px;
            color: #0d6efd;
        }

        .loading::after {
            content: "...";
            animation: dots 1.5s steps(4, end) infinite;
        }

        @keyframes dots {
            0%, 20% { content: "."; }
            40% { content: ".."; }
            60%, 100% { content: "..."; }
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
        <a href="/admin/leads" class="active">📋 Leads</a>
        <a href="/admin/logout" class="logout">🚪 Logout</a>
    </div>
    
    <div class="content">
        <div class="header">
            <h1>📋 Alle Leads ({{ $leads->total() }})</h1>
            <span>👤 {{ session('admin_name') }}</span>
        </div>
        
        <!-- Filter Bar (optional, improves UX) -->
        <div class="filter-bar">
            <input type="text" id="searchInput" class="filter-input" placeholder="🔍 Suchen nach Name, E-Mail..." autocomplete="off">
            <select id="statusFilter" class="filter-select">
                <option value="">📊 Alle Status</option>
                <option value="new">🆕 Neu</option>
                <option value="contacted">📞 Kontaktiert</option>
                <option value="completed">✅ Abgeschlossen</option>
            </select>
            <select id="propertyFilter" class="filter-select">
                <option value="">🏠 Alle Immobilientypen</option>
                <option value="single_family">🏡 Einfamilienhaus</option>
                <option value="multi_family">🏢 Mehrfamilienhaus</option>
                <option value="apartment">🏢 Eigentumswohnung</option>
            </select>
        </div>
        
        <div class="card">
            @if(count($leads) > 0)
            <div style="overflow-x: auto;">
                <table id="leadsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>E-Mail</th>
                            <th>Telefon</th>
                            <th>Immobilie</th>
                            <th>Fläche</th>
                            <th>Preis (min.)</th>
                            <th>Status</th>
                            <th>Datum</th>
                            <th>Aktion</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $lead)
                        <tr data-status="{{ $lead->status ?? 'new' }}" data-property="{{ $lead->property_type }}">
                            <td>{{ $lead->id }}</td>
                            <td>{{ $lead->first_name }} {{ $lead->last_name }}</td>
                            <td>{{ $lead->email }}</td>
                            <td>{{ $lead->phone ?: '-' }}</td>
                            <td>
                                @if($lead->property_type == 'single_family')
                                    🏡 Einfamilienhaus
                                @elseif($lead->property_type == 'multi_family')
                                    🏢 Mehrfamilienhaus
                                @elseif($lead->property_type == 'apartment')
                                    🏢 Eigentumswohnung
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $lead->living_area ? $lead->living_area . ' m²' : '-' }}</td>
                            <td>{{ number_format($lead->estimated_min_price ?? 0, 0, ',', '.') }} €</td>
                            <td>
                                @php
                                    $status = $lead->status ?? 'new';
                                    $badgeClass = 'status-new';
                                    $statusText = '🆕 Neu';
                                    if($status == 'contacted') {
                                        $badgeClass = 'status-contacted';
                                        $statusText = '📞 Kontaktiert';
                                    }
                                    if($status == 'completed') {
                                        $badgeClass = 'status-completed';
                                        $statusText = '✅ Abgeschlossen';
                                    }
                                @endphp
                                <span class="status-badge {{ $badgeClass }}">{{ $statusText }}</span>
                            </td>
                            <td>{{ $lead->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <a href="/admin/lead/{{ $lead->id }}" class="view-link" title="Details anzeigen">👁️</a>
                                <button class="delete-btn" onclick="deleteLead({{ $lead->id }})" title="Löschen">🗑️</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                {{ $leads->links() }}
            </div>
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

        // Delete lead function with CSRF token
        async function deleteLead(id) {
            if(confirm('⚠️ Lead wirklich löschen? Diese Aktion kann nicht rückgängig gemacht werden.')) {
                const deleteBtn = event.target;
                const originalText = deleteBtn.innerHTML;
                deleteBtn.innerHTML = '⏳';
                deleteBtn.disabled = true;
                
                try {
                    const response = await fetch(`/admin/lead/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    
                    const result = await response.json();
                    
                    if(result.success) {
                        // Show success message before reload
                        const row = deleteBtn.closest('tr');
                        row.style.backgroundColor = '#d4edda';
                        setTimeout(() => {
                            location.reload();
                        }, 300);
                    } else {
                        alert('Fehler beim Löschen des Leads: ' + (result.message || 'Unbekannter Fehler'));
                        deleteBtn.innerHTML = originalText;
                        deleteBtn.disabled = false;
                    }
                } catch (error) {
                    console.error('Delete error:', error);
                    alert('Fehler beim Löschen des Leads. Bitte versuchen Sie es später erneut.');
                    deleteBtn.innerHTML = originalText;
                    deleteBtn.disabled = false;
                }
            }
        }

        // Filter functionality (client-side filtering)
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const propertyFilter = document.getElementById('propertyFilter');
        const table = document.getElementById('leadsTable');
        
        function filterTable() {
            if (!table) return;
            
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
            const statusValue = statusFilter ? statusFilter.value : '';
            const propertyValue = propertyFilter ? propertyFilter.value : '';
            
            const rows = table.querySelectorAll('tbody tr');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const name = row.cells[1]?.textContent.toLowerCase() || '';
                const email = row.cells[2]?.textContent.toLowerCase() || '';
                const phone = row.cells[3]?.textContent.toLowerCase() || '';
                const rowStatus = row.getAttribute('data-status') || '';
                const rowProperty = row.getAttribute('data-property') || '';
                
                const matchesSearch = searchTerm === '' || 
                    name.includes(searchTerm) || 
                    email.includes(searchTerm) || 
                    phone.includes(searchTerm);
                    
                const matchesStatus = statusValue === '' || rowStatus === statusValue;
                const matchesProperty = propertyValue === '' || rowProperty === propertyValue;
                
                if (matchesSearch && matchesStatus && matchesProperty) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Show/hide no results message
            let noResultsMsg = document.getElementById('noResultsMsg');
            if (visibleCount === 0) {
                if (!noResultsMsg) {
                    noResultsMsg = document.createElement('tr');
                    noResultsMsg.id = 'noResultsMsg';
                    noResultsMsg.innerHTML = '<td colspan="10" style="text-align: center; padding: 40px; color: #999;">🔍 Keine Leads gefunden</td>';
                    table.querySelector('tbody').appendChild(noResultsMsg);
                }
                noResultsMsg.style.display = '';
            } else if (noResultsMsg) {
                noResultsMsg.style.display = 'none';
            }
        }
        
        // Add event listeners for filters
        if (searchInput) searchInput.addEventListener('keyup', filterTable);
        if (statusFilter) statusFilter.addEventListener('change', filterTable);
        if (propertyFilter) propertyFilter.addEventListener('change', filterTable);
    </script>
</body>
</html>