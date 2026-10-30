<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Berkah Bahagia</title>
    <meta name="description" content="Platform undangan digital pernikahan terpercaya.">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

    {{-- Lucide Icons (CDN) --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sidebar-w: 260px;
            --header-h: 64px;
            --brand-50:  #fdf8f0;
            --brand-100: #f5e6cc;
            --brand-200: #e8c99a;
            --brand-300: #d9a869;
            --brand-400: #c8873b;
            --brand-500: #b8691a;
            --brand-600: #9a5515;
            --brand-700: #7a4010;
            --brand-800: #5c2e0b;
            --brand-900: #3d1e08;
            --surface:   #0f0f0f;
            --surface-2: #1a1a1a;
            --surface-3: #242424;
            --surface-4: #2e2e2e;
            --text-1:    #f4f0ea;
            --text-2:    #b0a899;
            --text-3:    #706860;
            --border:    rgba(255,255,255,0.07);
            --success:   #22c55e;
            --danger:    #ef4444;
            --warning:   #f59e0b;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 16px; -webkit-text-size-adjust: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface);
            color: var(--text-1);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ─────────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--surface-2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            transition: transform .3s cubic-bezier(.4,0,.2,1);
        }
        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .sidebar-brand-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--brand-400), var(--brand-600));
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: white;
            flex-shrink: 0;
        }
        .sidebar-brand-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-1);
            letter-spacing: -0.01em;
            line-height: 1.2;
        }
        .sidebar-brand-tagline {
            font-size: 0.68rem;
            color: var(--text-3);
            font-weight: 400;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .sidebar-nav { padding: 12px 12px; flex: 1; }
        .nav-section-label {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-3);
            padding: 8px 8px 4px;
            margin-top: 8px;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-2);
            font-size: 0.87rem;
            font-weight: 500;
            transition: all .15s ease;
            margin-bottom: 2px;
            position: relative;
        }
        .nav-link:hover {
            background: var(--surface-3);
            color: var(--text-1);
        }
        .nav-link.active {
            background: linear-gradient(135deg, rgba(184,105,26,.18), rgba(184,105,26,.08));
            color: var(--brand-300);
            border: 1px solid rgba(184,105,26,.2);
        }
        .nav-link .nav-icon { width: 16px; height: 16px; flex-shrink: 0; }
        .nav-badge {
            margin-left: auto;
            background: var(--brand-500);
            color: white;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 1px 7px;
            border-radius: 20px;
            min-width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid var(--border);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            background: var(--surface-3);
            margin-bottom: 8px;
        }
        .sidebar-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--brand-500), var(--brand-700));
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 0.85rem;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }
        .sidebar-user-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-1);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-role {
            font-size: 0.68rem;
            color: var(--text-3);
        }

        /* ── MAIN CONTENT ─────────────────────────────────────────── */
        .main-wrap {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ───────────────────────────────────────────────── */
        .topbar {
            height: var(--header-h);
            background: var(--surface-2);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(10px);
        }
        .topbar-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-1);
        }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .wallet-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, rgba(184,105,26,.15), rgba(184,105,26,.05));
            border: 1px solid rgba(184,105,26,.25);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--brand-300);
        }

        /* ── PAGE CONTENT ─────────────────────────────────────────── */
        .page-content {
            flex: 1;
            padding: 28px;
            max-width: 1200px;
            width: 100%;
        }
        .page-header {
            margin-bottom: 28px;
        }
        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-1);
            letter-spacing: -0.02em;
        }
        .page-header p {
            font-size: 0.875rem;
            color: var(--text-2);
            margin-top: 4px;
        }

        /* ── STAT CARDS ───────────────────────────────────────────── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            position: relative;
            overflow: hidden;
            transition: transform .2s ease, border-color .2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            border-color: rgba(255,255,255,.12);
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--brand-400), var(--brand-600));
            opacity: 0;
            transition: opacity .2s ease;
        }
        .stat-card:hover::before { opacity: 1; }
        .stat-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            margin-bottom: 14px;
        }
        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-1);
            letter-spacing: -0.03em;
            line-height: 1;
            margin-bottom: 6px;
        }
        .stat-label {
            font-size: 0.78rem;
            color: var(--text-2);
            font-weight: 500;
        }
        .stat-change {
            font-size: 0.72rem;
            color: var(--success);
            margin-top: 8px;
        }

        /* ── CARDS ────────────────────────────────────────────────── */
        .card {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }
        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-title {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--text-1);
        }
        .card-body { padding: 0; }

        /* ── INVITATION LIST ITEM ─────────────────────────────────── */
        .inv-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            transition: background .15s ease;
        }
        .inv-item:last-child { border-bottom: none; }
        .inv-item:hover { background: var(--surface-3); }
        .inv-thumb {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--brand-700), var(--brand-900));
            border-radius: 8px;
            display: grid;
            place-items: center;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            color: var(--brand-300);
            flex-shrink: 0;
        }
        .inv-name { font-size: 0.87rem; font-weight: 600; color: var(--text-1); }
        .inv-meta { font-size: 0.73rem; color: var(--text-3); margin-top: 2px; }
        .inv-status {
            margin-left: auto;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .status-published { background: rgba(34,197,94,.12); color: #4ade80; border: 1px solid rgba(34,197,94,.2); }
        .status-draft     { background: rgba(156,163,175,.1); color: #9ca3af; border: 1px solid rgba(156,163,175,.15); }
        .status-inactive  { background: rgba(245,158,11,.1); color: #fbbf24; border: 1px solid rgba(245,158,11,.15); }
        .status-expired   { background: rgba(239,68,68,.1); color: #f87171; border: 1px solid rgba(239,68,68,.15); }

        /* ── BUTTONS ──────────────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all .15s ease;
            white-space: nowrap;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--brand-500), var(--brand-700));
            color: white;
            box-shadow: 0 2px 8px rgba(184,105,26,.25);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--brand-400), var(--brand-600));
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(184,105,26,.35);
        }
        .btn-ghost {
            background: var(--surface-3);
            color: var(--text-2);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { background: var(--surface-4); color: var(--text-1); }
        .btn-sm { padding: 5px 10px; font-size: 0.75rem; }

        /* ── ALERTS ───────────────────────────────────────────────── */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .alert-success { background: rgba(34,197,94,.1); border: 1px solid rgba(34,197,94,.2); color: #4ade80; }
        .alert-danger  { background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.2); color: #f87171; }

        /* ── GRID LAYOUT ──────────────────────────────────────────── */
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .three-col { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }

        /* ── MISC ─────────────────────────────────────────────────── */
        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: var(--text-3);
        }
        .empty-state-icon { font-size: 2rem; margin-bottom: 10px; opacity: .4; }
        .empty-state p { font-size: 0.85rem; }

        /* ── MOBILE SIDEBAR OVERLAY ───────────────────────────────── */
        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrap { margin-left: 0; }
        }
    </style>
</head>
<body>
    {{-- ── SIDEBAR ──────────────────────────────────────────────────── --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('customer.dashboard') }}" class="sidebar-brand-logo">
                <div class="sidebar-brand-icon">B</div>
                <div>
                    <div class="sidebar-brand-name">Berkah Bahagia</div>
                    <div class="sidebar-brand-tagline">Platform Undangan</div>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Utama</div>
            <a href="{{ route('customer.dashboard') }}"
               class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" class="nav-icon"></i>
                Dashboard
            </a>
            <a href="{{ route('customer.invitations.index') }}"
               class="nav-link {{ request()->routeIs('customer.invitations.*') ? 'active' : '' }}">
                <i data-lucide="mail" class="nav-icon"></i>
                Undangan Saya
            </a>

            <div class="nav-section-label">Keuangan</div>
            <a href="{{ route('customer.wallet.index') }}"
               class="nav-link {{ request()->routeIs('customer.wallet.*') ? 'active' : '' }}">
                <i data-lucide="wallet" class="nav-icon"></i>
                Dompet & Top-up
            </a>

            <div class="nav-section-label">Akun</div>
            <a href="{{ route('profile.edit') }}"
               class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i data-lucide="user" class="nav-icon"></i>
                Profil Saya
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div style="min-width: 0;">
                    <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
                    <div class="sidebar-user-role">Pelanggan</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link" style="width:100%; border:none; background:none; cursor:pointer; text-align:left;">
                    <i data-lucide="log-out" class="nav-icon"></i>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ── MAIN CONTENT ──────────────────────────────────────────────── --}}
    <div class="main-wrap">
        {{-- Topbar --}}
        <header class="topbar">
            <div style="display:flex; align-items:center; gap: 12px;">
                <button id="sidebar-toggle" style="background:none;border:none;cursor:pointer;color:var(--text-2);display:none;" aria-label="Toggle Sidebar">
                    <i data-lucide="menu" style="width:20px;height:20px;"></i>
                </button>
                <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
            </div>
            <div class="topbar-right">
                @if(Auth::user()->wallet)
                <div class="wallet-badge">
                    <i data-lucide="wallet" style="width:14px;height:14px;"></i>
                    Rp {{ number_format(Auth::user()->wallet->balance, 0, ',', '.') }}
                </div>
                @endif
                <a href="{{ route('customer.invitations.create') }}" class="btn btn-primary btn-sm">
                    <i data-lucide="plus" style="width:14px;height:14px;"></i>
                    Buat Undangan
                </a>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="page-content">
            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="alert alert-success" role="alert">
                <i data-lucide="check-circle" style="width:16px;height:16px;flex-shrink:0;margin-top:2px;"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;margin-top:2px;"></i>
                <div>
                    @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                    @endforeach
                </div>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();

        // Sidebar toggle for mobile
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        if (sidebarToggle) {
            sidebarToggle.style.display = 'flex';
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('open');
            });
        }
    </script>
</body>
</html>
