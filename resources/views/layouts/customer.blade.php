<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Invitation by Ragnala</title>
    <meta name="description" content="Platform undangan digital pernikahan terpercaya.">

    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="theme-color" content="#14171A">

    {{-- Google Fonts: Outfit --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Lucide Icons (CDN) --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            /* Palette extracted directly from dashboard-example.webp */
            --bg-outer:      #faede8;
            --bg-card:       #ffffff;
            --mint-light:    #d2f4ea;
            --mint-soft:     #e1f8f0;
            --mint-deep:     #059669;
            --mint-dark:     #065f46;
            --peach-light:   #fdece7;
            --peach-soft:    #fef2ee;
            --peach-deep:    #f87171;
            --peach-dark:    #991b1b;
            --text-heading:  #18181b;
            --text-body:     #3f3f46;
            --text-muted:    #71717a;
            --text-light:    #a1a1aa;
            --border-subtle: #f3ece9;
            --border-card:   #f0ebe8;
            --radius-outer:  32px;
            --radius-card:   20px;
            --radius-pill:   9999px;
            --shadow-frame:  0 24px 70px rgba(220, 140, 130, 0.15), 0 4px 20px rgba(0, 0, 0, 0.03);
            --shadow-card:   0 4px 20px rgba(0, 0, 0, 0.02);

            /* Legacy compatibility variables */
            --text-1:        var(--text-heading);
            --text-2:        var(--text-body);
            --text-3:        var(--text-muted);
            --surface:       #ffffff;
            --surface-2:     #faf8f7;
            --surface-3:     #f4f1ef;
            --surface-4:     #ebe6e3;
            --border:        var(--border-subtle);
            --brand-400:     #059669;
            --brand-500:     #059669;
            --success:       #059669;
            --danger:        #ef4444;
            --warning:       #f59e0b;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            font-size: 16px;
            -webkit-text-size-adjust: 100%;
        }

        body {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-outer);
            color: var(--text-body);
            line-height: 1.5;
            min-height: 100vh;
            padding: 24px;
            display: flex;
            align-items: stretch;
            justify-content: center;
        }

        @media (max-width: 1024px) {
            body {
                padding: 0;
            }
        }

        /* ── THE GRAND DASHBOARD CONTAINER (White Rounded Card Frame) ── */
        .app-frame {
            width: 100%;
            max-width: 1680px;
            background: var(--bg-card);
            border-radius: var(--radius-outer);
            box-shadow: var(--shadow-frame);
            display: flex;
            min-height: calc(100vh - 48px);
            overflow: hidden;
            position: relative;
        }

        @media (max-width: 1024px) {
            .app-frame {
                border-radius: 0;
                min-height: 100vh;
                box-shadow: none;
            }
        }

        /* ── SIDEBAR (Left Navigation) ───────────────────────────────── */
        .app-sidebar {
            width: 230px;
            background: #ffffff;
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            padding: 28px 18px 24px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 100;
        }

        @media (max-width: 1024px) {
            .app-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                transform: translateX(-100%);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            }
            .app-sidebar.open {
                transform: translateX(0);
            }
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            margin-bottom: 32px;
            padding: 0 8px;
        }

        .brand-sparkle-icon {
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 1.28rem;
            font-weight: 700;
            color: var(--text-heading);
            letter-spacing: -0.03em;
        }

        .brand-name span {
            color: #f87171;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-radius: 14px;
            text-decoration: none;
            font-size: 0.86rem;
            font-weight: 500;
            color: var(--text-muted);
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-item:hover {
            color: var(--text-heading);
            background: #fbf7f5;
        }

        .nav-item.active {
            background: var(--mint-light);
            color: var(--mint-dark);
            font-weight: 600;
        }

        .nav-item i, .nav-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            stroke-width: 2.2px;
        }

        .nav-item.active i, .nav-item.active svg {
            color: var(--mint-dark);
        }

        .nav-badge-coral {
            margin-left: auto;
            background: #fde8e3;
            color: #ea580c;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            min-width: 18px;
            text-align: center;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid var(--border-subtle);
        }

        /* ── MAIN WORKSPACE (Topbar + Content Columns) ───────────────── */
        .app-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            background: #ffffff;
        }

        /* ── TOPBAR HEADER ───────────────────────────────────────────── */
        .app-topbar {
            height: 76px;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-subtle);
            background: #ffffff;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        @media (max-width: 768px) {
            .app-topbar {
                padding: 0 16px;
                height: 66px;
            }
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .mobile-toggle-btn {
            display: none;
            background: #f4edea;
            border: none;
            border-radius: 10px;
            padding: 8px;
            cursor: pointer;
            color: var(--text-heading);
        }

        @media (max-width: 1024px) {
            .mobile-toggle-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }

        .topbar-page-title {
            font-size: 1.55rem;
            font-weight: 700;
            color: var(--text-heading);
            letter-spacing: -0.025em;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-circle-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--mint-soft);
            color: var(--mint-deep);
            border: none;
            display: grid;
            place-items: center;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .topbar-circle-btn:hover {
            transform: translateY(-1px);
            background: var(--mint-light);
            color: var(--mint-dark);
        }

        .topbar-circle-btn .notification-dot {
            position: absolute;
            top: 9px;
            right: 10px;
            width: 7px;
            height: 7px;
            background: var(--peach-deep);
            border-radius: 50%;
            border: 1.5px solid #ffffff;
        }

        .user-profile-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            padding: 3px 8px 3px 4px;
            border-radius: 9999px;
            transition: background 0.15s ease;
        }

        .user-profile-badge:hover {
            background: #fbf7f5;
        }

        .user-avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #fcd5ce 0%, #faede8 100%);
            border: 2px solid #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: #991b1b;
            flex-shrink: 0;
            overflow: hidden;
        }

        .user-avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-info-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .user-info-name {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--text-heading);
            letter-spacing: -0.01em;
        }

        .user-info-role {
            font-size: 0.7rem;
            color: var(--text-light);
            text-transform: capitalize;
        }

        @media (max-width: 640px) {
            .user-info-text {
                display: none;
            }
        }

        /* ── BODY CONTENT AREA (Yield Container) ─────────────────────── */
        .workspace-content {
            flex: 1;
            padding: 28px 32px 40px;
            overflow-y: auto;
        }

        @media (max-width: 768px) {
            .workspace-content {
                padding: 20px 16px 32px;
            }
        }

        /* ── COMPATIBILITY & UTILITY STYLES FOR INNER PAGES ──────────── */
        .page-header {
            margin-bottom: 24px;
        }
        .page-header h1 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }
        .page-header p {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .card {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: var(--radius-card);
            overflow: hidden;
            box-shadow: var(--shadow-card);
        }
        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-heading);
        }
        .card-body {
            padding: 20px 22px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: var(--radius-pill);
            font-size: 0.82rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .btn-primary {
            background: var(--mint-deep);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
        }
        .btn-primary:hover {
            background: var(--mint-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
            color: #ffffff;
        }
        .btn-mint {
            background: var(--mint-soft);
            color: var(--mint-dark);
            font-weight: 600;
        }
        .btn-mint:hover {
            background: var(--mint-light);
            color: var(--mint-dark);
        }
        .btn-peach {
            background: var(--peach-light);
            color: #c2410c;
        }
        .btn-peach:hover {
            background: #fed7aa;
        }
        .btn-ghost {
            background: #f8fafc;
            color: var(--text-body);
            border: 1px solid var(--border-subtle);
        }
        .btn-ghost:hover {
            background: #f1f5f9;
            color: var(--text-heading);
        }
        .btn-sm {
            padding: 6px 14px;
            font-size: 0.76rem;
        }

        /* Status Pills */
        .inv-status {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: var(--radius-pill);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .status-published {
            background: var(--mint-soft);
            color: var(--mint-deep);
            border: 1px solid rgba(5, 150, 105, 0.2);
        }
        .status-draft {
            background: var(--peach-soft);
            color: #ea580c;
            border: 1px solid rgba(234, 88, 12, 0.2);
        }
        .status-inactive {
            background: #fef3c7;
            color: #d97706;
            border: 1px solid rgba(217, 119, 6, 0.2);
        }
        .status-expired {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid rgba(220, 38, 38, 0.2);
        }

        /* Alerts */
        .alert {
            padding: 12px 18px;
            border-radius: 14px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .alert-success {
            background: var(--mint-soft);
            border: 1px solid rgba(5, 150, 105, 0.2);
            color: var(--mint-dark);
        }
        .alert-danger {
            background: var(--peach-soft);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #b91c1c;
        }

        /* Sidebar backdrop for mobile */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(2px);
            z-index: 90;
        }
        .sidebar-backdrop.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    {{-- ── THE GRAND APP CONTAINER ─────────────────────────────────── --}}
    <div class="app-frame">
        {{-- Left Sidebar --}}
        <aside class="app-sidebar" id="appSidebar">
            {{-- Brand Logo matching byutie layout --}}
            <a href="{{ Auth::user()?->isAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="brand-logo">
                <img src="/images/branding/ragnala-symbol-gold.svg" alt="Invitation by Ragnala" style="width: 28px; height: 28px; object-fit: contain;" />
                <div class="brand-name" style="font-size: 1.08rem;">invitation<span style="color: #B3823E;">.ragnala</span></div>
            </a>

            {{-- Navigation Items --}}
            <nav class="sidebar-menu">
                @if(Auth::user()?->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-item">
                        <i data-lucide="layout-dashboard"></i>
                        <span>Admin Dashboard</span>
                    </a>
                    <a href="{{ route('admin.invitations.index') }}" class="nav-item active">
                        <i data-lucide="mail-plus"></i>
                        <span>Undangan Klien</span>
                    </a>
                    <a href="{{ route('admin.templates.index') }}" class="nav-item">
                        <i data-lucide="palette"></i>
                        <span>Katalog &amp; Landing</span>
                    </a>
                @else
                    <a href="{{ route('customer.dashboard') }}"
                       class="nav-item {{ request()->routeIs('dashboard', 'customer.dashboard') ? 'active' : '' }}">
                        <i data-lucide="layout-grid"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('customer.invitations.index') }}"
                       class="nav-item {{ (request()->routeIs('customer.invitations.*') && !request()->routeIs('customer.invitations.create')) ? 'active' : '' }}">
                        <i data-lucide="mail"></i>
                        <span>Undangan Saya</span>
                    </a>

                    <a href="{{ route('customer.invitations.create') }}"
                       class="nav-item {{ request()->routeIs('customer.invitations.create') ? 'active' : '' }}">
                        <i data-lucide="sparkles"></i>
                        <span>Beli Template</span>
                    </a>

                    <a href="{{ route('customer.wallet.index') }}"
                       class="nav-item {{ request()->routeIs('customer.wallet.*') ? 'active' : '' }}">
                        <i data-lucide="credit-card"></i>
                        <span>Dompet & Saldo</span>
                    </a>
                @endif

                <a href="{{ route('profile.edit') }}"
                   class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i data-lucide="user"></i>
                    <span>Profil Saya</span>
                </a>
            </nav>

            {{-- Sidebar Footer with Logout --}}
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-item" style="width: 100%; border: none; background: transparent; cursor: pointer; text-align: left;">
                        <i data-lucide="log-out"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Workspace --}}
        <div class="app-main">
            {{-- Topbar Header --}}
            <header class="app-topbar">
                <div class="topbar-left">
                    <button class="mobile-toggle-btn" id="mobileMenuBtn" aria-label="Menu">
                        <i data-lucide="menu" style="width: 20px; height: 20px;"></i>
                    </button>
                    <h1 class="topbar-page-title">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="topbar-right">
                    {{-- Search Circle Button --}}
                    <button type="button" class="topbar-circle-btn" title="Cari">
                        <i data-lucide="search" style="width: 17px; height: 17px;"></i>
                    </button>

                    {{-- Notification Bell Circle Button with Peach Indicator --}}
                    <button type="button" class="topbar-circle-btn" title="Notifikasi">
                        <i data-lucide="bell" style="width: 17px; height: 17px;"></i>
                        <span class="notification-dot"></span>
                    </button>

                    {{-- User Profile Pill (Anahera Jones style) --}}
                    <a href="{{ route('profile.edit') }}" class="user-profile-badge">
                        <div class="user-avatar-circle">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="user-info-text">
                            <span class="user-info-name">{{ Auth::user()->name }}</span>
                            <span class="user-info-role">{{ Auth::user()?->isAdmin() ? 'Administrator' : 'Pelanggan' }}</span>
                        </div>
                    </a>
                </div>
            </header>

            {{-- Content Area --}}
            <main class="workspace-content">
                {{-- Flash Notifications --}}
                @if(session('success'))
                <div class="alert alert-success" role="alert">
                    <i data-lucide="check-circle-2" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if(isset($errors) && $errors->any())
                <div class="alert alert-danger" role="alert">
                    <i data-lucide="alert-circle" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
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
    </div>

    <script>
        lucide.createIcons();

        // Responsive mobile drawer toggle
        const menuBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        if (menuBtn && sidebar && backdrop) {
            menuBtn.addEventListener('click', () => {
                sidebar.classList.add('open');
                backdrop.classList.add('active');
            });
            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('open');
                backdrop.classList.remove('active');
            });
        }
    </script>
</body>
</html>
