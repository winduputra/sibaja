<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIBAJA') - Sistem Informasi Pengadaan Barang dan Jasa</title>
    <meta name="description" content="Sistem Informasi Pengadaan Barang dan Jasa Provinsi Lampung - Monitoring dan Transparansi Pengadaan Pemerintah">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --bg-primary: #060b18;
            --bg-secondary: #0d1525;
            --bg-card: rgba(13, 21, 42, 0.7);
            --bg-glass: rgba(15, 25, 50, 0.6);
            --border-color: rgba(0, 212, 255, 0.12);
            --border-glow: rgba(0, 212, 255, 0.3);
            --text-primary: #e8edf5;
            --text-secondary: #8892a4;
            --text-muted: #5a6478;
            --accent-blue: #00d4ff;
            --accent-purple: #7b2ff7;
            --accent-green: #00ff88;
            --accent-orange: #ff8c00;
            --accent-red: #ff3d71;
            --accent-pink: #ff6bc1;
            --gradient-1: linear-gradient(135deg, #00d4ff 0%, #7b2ff7 100%);
            --gradient-2: linear-gradient(135deg, #00ff88 0%, #00d4ff 100%);
            --gradient-3: linear-gradient(135deg, #7b2ff7 0%, #ff6bc1 100%);
            --gradient-4: linear-gradient(135deg, #ff8c00 0%, #ff3d71 100%);
            --shadow-glow: 0 0 20px rgba(0, 212, 255, 0.15);
            --sidebar-width: 260px;
            --topbar-height: 65px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(0, 212, 255, 0.05) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(123, 47, 247, 0.05) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 80%, rgba(0, 255, 136, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-brand img {
            width: 40px;
            height: 40px;
            border-radius: 10px;
        }

        .sidebar-brand h1 {
            font-size: 1.3rem;
            font-weight: 800;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 1px;
        }

        .sidebar-brand small {
            font-size: 0.65rem;
            color: var(--text-muted);
            display: block;
            letter-spacing: 0.5px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 15px 0;
            overflow-y: auto;
        }

        .sidebar-nav::-webkit-scrollbar { width: 3px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 3px; }

        .nav-section {
            padding: 8px 20px;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            position: relative;
        }

        .nav-link:hover {
            color: var(--text-primary);
            background: rgba(0, 212, 255, 0.05);
            border-left-color: var(--accent-blue);
        }

        .nav-link.active {
            color: var(--accent-blue);
            background: rgba(0, 212, 255, 0.08);
            border-left-color: var(--accent-blue);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 20px;
            background: var(--accent-blue);
            border-radius: 3px 0 0 3px;
        }

        .nav-link i { width: 20px; text-align: center; font-size: 0.9rem; }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .topbar {
            position: sticky;
            top: 0;
            height: var(--topbar-height);
            background: rgba(6, 11, 24, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 50;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-title {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px;
            background: var(--bg-glass);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 0.85rem;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--gradient-1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .badge-role {
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-admin { background: rgba(123, 47, 247, 0.2); color: var(--accent-purple); }
        .badge-user { background: rgba(0, 212, 255, 0.2); color: var(--accent-blue); }

        .page-content { padding: 30px; }

        /* Cards */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: var(--border-glow);
            box-shadow: var(--shadow-glow);
            transform: translateY(-2px);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%;
            height: 3px;
        }

        .stat-card.blue::before { background: var(--gradient-1); }
        .stat-card.green::before { background: var(--gradient-2); }
        .stat-card.purple::before { background: var(--gradient-3); }
        .stat-card.orange::before { background: var(--gradient-4); }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 16px;
        }

        .stat-card.blue .stat-icon { background: rgba(0, 212, 255, 0.12); color: var(--accent-blue); }
        .stat-card.green .stat-icon { background: rgba(0, 255, 136, 0.12); color: var(--accent-green); }
        .stat-card.purple .stat-icon { background: rgba(123, 47, 247, 0.12); color: var(--accent-purple); }
        .stat-card.orange .stat-icon { background: rgba(255, 140, 0, 0.12); color: var(--accent-orange); }

        .stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .stat-sub {
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        /* Chart Cards */
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
        }

        .chart-card:hover {
            border-color: var(--border-glow);
            box-shadow: var(--shadow-glow);
        }

        .chart-card h3 {
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chart-card h3 i { color: var(--accent-blue); }

        /* Data Table */
        .data-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .data-card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .data-card-header h3 {
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .data-card-header h3 i { color: var(--accent-blue); }

        .data-table-wrap { overflow-x: auto; }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.82rem;
        }

        .data-table th {
            background: rgba(0, 212, 255, 0.05);
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border-color);
            white-space: nowrap;
        }

        .data-table td {
            padding: 12px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.03);
            color: var(--text-primary);
            vertical-align: top;
        }

        .data-table tr:hover td {
            background: rgba(0, 212, 255, 0.03);
        }

        .data-table .text-right { text-align: right; }
        .data-table .text-center { text-align: center; }

        .text-truncate {
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Tabs */
        .tab-nav {
            display: flex;
            gap: 4px;
            padding: 4px;
            background: var(--bg-secondary);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            width: fit-content;
            margin-bottom: 24px;
        }

        .tab-link {
            padding: 8px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--text-secondary);
            transition: all 0.2s ease;
        }

        .tab-link:hover { color: var(--text-primary); }
        .tab-link.active {
            background: var(--accent-blue);
            color: #000;
            font-weight: 600;
        }

        /* Year Filter */
        .filter-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .filter-bar label {
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .filter-select, .filter-input {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 8px 14px;
            border-radius: 9px;
            font-size: 0.85rem;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s;
        }

        .filter-select:focus, .filter-input:focus {
            outline: none;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
        }

        .filter-input { width: 250px; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 9px;
            font-size: 0.82rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: var(--gradient-1);
            color: #000;
            border: none;
        }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
        }
        .btn-outline:hover {
            border-color: var(--accent-blue);
            color: var(--accent-blue);
        }

        .btn-success {
            background: rgba(0, 255, 136, 0.1);
            border: 1px solid rgba(0, 255, 136, 0.3);
            color: var(--accent-green);
        }
        .btn-success:hover { background: rgba(0, 255, 136, 0.2); }

        .btn-danger {
            background: rgba(255, 61, 113, 0.1);
            border: 1px solid rgba(255, 61, 113, 0.3);
            color: var(--accent-red);
        }
        .btn-danger:hover { background: rgba(255, 61, 113, 0.2); }

        .btn-sm { padding: 5px 10px; font-size: 0.75rem; }

        .btn-group { display: flex; gap: 6px; }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 4px;
            list-style: none;
            padding: 20px 24px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .pagination li a, .pagination li span {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            text-decoration: none;
            color: var(--text-secondary);
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            transition: all 0.2s;
        }

        .pagination li.active span {
            background: var(--accent-blue);
            color: #000;
            border-color: var(--accent-blue);
            font-weight: 600;
        }

        .pagination li a:hover {
            border-color: var(--accent-blue);
            color: var(--accent-blue);
        }

        .pagination li.disabled span {
            opacity: 0.3;
            cursor: not-allowed;
        }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: rgba(0, 255, 136, 0.08);
            border: 1px solid rgba(0, 255, 136, 0.2);
            color: var(--accent-green);
        }

        .alert-error {
            background: rgba(255, 61, 113, 0.08);
            border: 1px solid rgba(255, 61, 113, 0.2);
            color: var(--accent-red);
        }

        /* Forms */
        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }
        .form-input {
            width: 100%;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 0.85rem;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
        }

        /* Modal */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 200;
            justify-content: center;
            align-items: center;
        }

        .modal-backdrop.active { display: flex; }

        .modal {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 30px;
        }

        .modal h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        /* Rupiah formatting */
        .rupiah { font-variant-numeric: tabular-nums; }

        /* Responsive */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 1.2rem;
            cursor: pointer;
        }

        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .mobile-toggle { display: block; }
            .stat-grid { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
            .chart-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .page-content { padding: 15px; }
            .stat-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
            .filter-bar { flex-direction: column; align-items: stretch; }
            .filter-input { width: 100%; }
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: fadeInUp 0.4s ease forwards;
        }

        /* Number animation counter */
        .count-up { transition: all 0.5s ease; }

        /* Export buttons float */
        .export-bar {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        /* Status badges */
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.72rem;
            font-weight: 600;
        }
        .status-active { background: rgba(0,255,136,0.12); color: var(--accent-green); }
        .status-process { background: rgba(0,212,255,0.12); color: var(--accent-blue); }
        .status-done { background: rgba(123,47,247,0.12); color: var(--accent-purple); }
        .status-cancel { background: rgba(255,61,113,0.12); color: var(--accent-red); }

        /* Login Required Tooltip */
        .login-required {
            position: relative;
        }
        .login-required::after {
            content: 'Login untuk export';
            position: absolute;
            bottom: calc(100% + 5px);
            left: 50%;
            transform: translateX(-50%);
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.7rem;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
        }
        .login-required:hover::after { opacity: 1; }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b9/Lampung_coa.png/250px-Lampung_coa.png" alt="Logo Lampung">
            <div>
                <h1>SIBAJA</h1>
                <small>Provinsi Lampung</small>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">Menu Utama</div>
            <a href="{{ route('landing') }}" class="nav-link {{ request()->routeIs('landing') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>

            <div class="nav-section">Data Pengadaan</div>
            <a href="{{ route('rup') }}" class="nav-link {{ request()->routeIs('rup') ? 'active' : '' }}">
                <i class="fas fa-file-contract"></i> RUP
            </a>
            <a href="{{ route('tender') }}" class="nav-link {{ request()->routeIs('tender') ? 'active' : '' }}">
                <i class="fas fa-gavel"></i> Tender
            </a>
            <a href="{{ route('nontender') }}" class="nav-link {{ request()->routeIs('nontender') ? 'active' : '' }}">
                <i class="fas fa-handshake"></i> Non Tender
            </a>
            <a href="{{ route('ekatalog') }}" class="nav-link {{ request()->routeIs('ekatalog') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart"></i> E-Purchasing
            </a>
            <a href="{{ route('realisasi') }}" class="nav-link {{ request()->routeIs('realisasi') ? 'active' : '' }}">
                <i class="fas fa-check-double"></i> Realisasi
            </a>

            @auth
                @if(auth()->user()->isAdmin())
                <div class="nav-section">Administrasi</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i> Manajemen User
                </a>
                <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <i class="fas fa-cogs"></i> Pengaturan API
                </a>
                <a href="{{ route('admin.sync') }}" class="nav-link {{ request()->routeIs('admin.sync') ? 'active' : '' }}">
                    <i class="fas fa-sync-alt"></i> Sync Data
                </a>
                @endif
            @endauth
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="mobile-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
                    <i class="fas fa-bars"></i>
                </button>
                <h2 class="topbar-title">@yield('page-title', 'Dashboard')</h2>
            </div>
            <div class="topbar-right">
                @auth
                    <div class="user-info">
                        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <div>
                            <div style="font-weight:600;font-size:0.82rem">{{ auth()->user()->name }}</div>
                            <span class="badge-role {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                                {{ auth()->user()->role }}
                            </span>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm" title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                @endauth
            </div>
        </header>

        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success animate-in">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error animate-in">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script>
        // Format rupiah
        function formatRupiah(num) {
            if (num == null || isNaN(num)) return 'Rp 0';
            return 'Rp ' + Number(num).toLocaleString('id-ID');
        }

        // Chart.js defaults
        Chart.defaults.color = '#8892a4';
        Chart.defaults.borderColor = 'rgba(255,255,255,0.05)';
        Chart.defaults.font.family = 'Inter';

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.mobile-toggle');
            if (window.innerWidth <= 1024 && sidebar.classList.contains('open') &&
                !sidebar.contains(e.target) && !toggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
