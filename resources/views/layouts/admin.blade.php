<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Invitation by Ragnala</title>
    <meta name="description" content="Panel Admin Platform Undangan Digital Invitation by Ragnala.">

    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="theme-color" content="#FAEDE8">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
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

            /* Compatibility variables for shared Admin views */
            --text-1:        var(--text-heading);
            --text-2:        var(--text-body);
            --text-3:        var(--text-muted);
            --surface:       #ffffff;
            --surface-2:     #ffffff;
            --surface-3:     #faf8f7;
            --surface-4:     #f4f1ef;
            --border:        var(--border-subtle);
            --brand-300:     #059669;
            --brand-400:     #059669;
            --brand-500:     #059669;
            --brand-600:     #047857;
            --success:       #059669;
            --danger:        #dc2626;
            --warning:       #d97706;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 16px; -webkit-text-size-adjust: 100%; }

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
            body { padding: 0; }
        }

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

        /* ── SIDEBAR (Identical to Customer Dashboard) ───────────────── */
        .app-sidebar {
            width: 235px;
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
            .app-sidebar.open { transform: translateX(0); }
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            margin-bottom: 32px;
            padding: 0 8px;
        }
        .brand-name {
            font-size: 1.24rem;
            font-weight: 700;
            color: var(--text-heading);
            letter-spacing: -0.03em;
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
        .nav-item:hover { color: var(--text-heading); background: #fbf7f5; }
        .nav-item.active { background: var(--mint-light); color: var(--mint-dark); font-weight: 600; }
        .nav-item i, .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; stroke-width: 2.2px; }
        .nav-item.active i, .nav-item.active svg { color: var(--mint-dark); }

        .nav-badge-coral {
            margin-left: auto;
            background: #fde8e3;
            color: #ea580c;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            min-width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid var(--border-subtle);
        }

        /* ── MAIN WORKSPACE & TOPBAR ─────────────────────────────────── */
        .app-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            background: #ffffff;
        }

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
            .app-topbar { padding: 0 16px; height: 66px; }
        }

        .topbar-left { display: flex; align-items: center; gap: 16px; }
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
            .mobile-toggle-btn { display: flex; align-items: center; justify-content: center; }
        }

        .topbar-page-title {
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--text-heading);
            letter-spacing: -0.025em;
        }

        .topbar-right { display: flex; align-items: center; gap: 14px; }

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
        .topbar-circle-btn:hover { transform: translateY(-1px); background: var(--mint-light); color: var(--mint-dark); }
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
            padding: 3px 10px 3px 4px;
            border-radius: 9999px;
            transition: background 0.15s ease;
        }
        .user-profile-badge:hover { background: #fbf7f5; }

        .user-avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #d2f4ea 0%, #e1f8f0 100%);
            border: 2px solid #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--mint-dark);
            flex-shrink: 0;
        }
        .user-info-text { display: flex; flex-direction: column; line-height: 1.2; }
        .user-info-name { font-size: 0.84rem; font-weight: 600; color: var(--text-heading); letter-spacing: -0.01em; }
        .user-info-role { font-size: 0.7rem; color: var(--mint-deep); font-weight: 600; }
        @media (max-width: 640px) { .user-info-text { display: none; } }

        .workspace-content {
            flex: 1;
            padding: 28px 32px 40px;
            overflow-y: auto;
        }
        @media (max-width: 768px) {
            .workspace-content { padding: 20px 16px 32px; }
        }

        /* ── SHARED DASHBOARD COMPONENTS ─────────────────────────────── */
        .page-header { margin-bottom: 24px; }
        .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--text-heading); letter-spacing: -0.02em; }
        .page-header p { font-size: 0.85rem; color: var(--text-muted); margin-top: 4px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(185px, 1fr)); gap: 16px; margin-bottom: 26px; }
        .stat-card {
            background: #ffffff;
            border: 1px solid var(--border-card);
            border-radius: var(--radius-card);
            padding: 20px;
            box-shadow: var(--shadow-card);
            transition: transform .2s ease, border-color .2s ease;
        }
        .stat-card:hover { transform: translateY(-2px); border-color: #e2d9d4; }
        .stat-icon { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; margin-bottom: 14px; }
        .stat-value { font-size: 1.65rem; font-weight: 800; color: var(--text-heading); letter-spacing: -0.03em; line-height: 1.1; margin-bottom: 4px; }
        .stat-label { font-size: 0.78rem; color: var(--text-muted); font-weight: 500; }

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
            gap: 12px;
            flex-wrap: wrap;
        }
        .card-title { font-size: 0.95rem; font-weight: 700; color: var(--text-heading); }

        .table { width: 100%; border-collapse: collapse; }
        .table th {
            padding: 12px 16px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
            text-align: left;
            background: #faf8f7;
            border-bottom: 1px solid var(--border-subtle);
        }
        .table td {
            padding: 14px 16px;
            font-size: 0.84rem;
            color: var(--text-body);
            border-bottom: 1px solid var(--border-subtle);
            vertical-align: middle;
        }
        .table tr:last-child td { border-bottom: none; }
        .table tbody tr:hover td { background: #fdfbfa; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: var(--radius-pill);
            font-size: 0.82rem;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
            font-family: inherit;
        }
        .btn-primary {
            background: var(--mint-deep);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.22);
        }
        .btn-primary:hover {
            background: var(--mint-dark);
            transform: translateY(-1px);
            color: #ffffff;
        }
        .btn-success {
            background: var(--mint-soft);
            color: var(--mint-dark);
            border-color: rgba(5, 150, 105, 0.25);
        }
        .btn-success:hover { background: var(--mint-light); }
        .btn-danger {
            background: #fef2f2;
            color: #dc2626;
            border-color: rgba(220, 38, 38, 0.22);
        }
        .btn-danger:hover { background: #fee2e2; }
        .btn-ghost {
            background: #f8fafc;
            color: var(--text-body);
            border-color: var(--border-card);
        }
        .btn-ghost:hover { background: #f1f5f9; color: var(--text-heading); }
        .btn-sm { padding: 6px 13px; font-size: 0.75rem; }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: var(--radius-pill);
            letter-spacing: 0.02em;
        }
        .badge-pending { background: #fef3c7; color: #b45309; border: 1px solid rgba(217, 119, 6, 0.2); }
        .badge-approved { background: var(--mint-soft); color: var(--mint-dark); border: 1px solid rgba(5, 150, 105, 0.22); }
        .badge-rejected { background: #fee2e2; color: #b91c1c; border: 1px solid rgba(220, 38, 38, 0.2); }

        /* Inputs & Dialogs (Warm Light Theme) */
        .admin-input, .admin-select, .admin-textarea {
            width: 100%;
            padding: 10px 13px;
            border-radius: 12px;
            border: 1px solid #e4e4e7;
            background: #faf8f7;
            color: var(--text-heading);
            font-size: 0.85rem;
            font-family: inherit;
            transition: border-color .15s, background-color .15s, box-shadow .15s;
        }
        .admin-input:focus, .admin-select:focus, .admin-textarea:focus {
            outline: none;
            border-color: var(--mint-deep);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
        }
        .admin-label {
            display: block;
            font-size: 0.76rem;
            color: var(--text-body);
            font-weight: 700;
            margin-bottom: 6px;
        }
        .admin-dialog {
            border: 1px solid var(--border-card);
            border-radius: 22px;
            background: #ffffff;
            color: var(--text-heading);
            box-shadow: 0 25px 60px rgba(24, 24, 27, 0.18);
            padding: 0;
            margin: auto;
        }
        .admin-dialog::backdrop {
            background: rgba(24, 24, 27, 0.45);
            backdrop-filter: blur(3px);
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

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(2px);
            z-index: 90;
        }
        .sidebar-backdrop.active { display: block; }
    </style>
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-frame">
        <aside class="app-sidebar" id="appSidebar">
            <a href="{{ route('admin.dashboard') }}" class="brand-logo">
                <img src="/images/branding/ragnala-symbol-gold.svg" alt="Invitation by Ragnala" style="width: 28px; height: 28px; object-fit: contain;" />
                <div class="brand-name" style="font-size: 1.08rem;">invitation<span style="color: #B3823E;">.ragnala</span></div>
            </a>

            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-grid"></i>
                    <span>Admin Dashboard</span>
                </a>

                <a href="{{ route('admin.invitations.index') }}"
                   class="nav-item {{ request()->routeIs('admin.invitations.*') ? 'active' : '' }}">
                    <i data-lucide="mail-plus"></i>
                    <span>Undangan Klien (PIN)</span>
                </a>

                <a href="{{ route('admin.templates.index') }}"
                   class="nav-item {{ request()->routeIs('admin.templates.*') ? 'active' : '' }}">
                    <i data-lucide="palette"></i>
                    <span>Katalog &amp; Landing</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i data-lucide="folder-tree"></i>
                    <span>Master Kategori</span>
                </a>

                <a href="{{ route('admin.topups.index') }}"
                   class="nav-item {{ request()->routeIs('admin.topups.*') ? 'active' : '' }}">
                    <i data-lucide="wallet"></i>
                    <span>Verifikasi Top-up</span>
                    @php $pendingTopups = \App\Models\TopupRequest::where('status', 'pending')->count(); @endphp
                    @if($pendingTopups > 0)
                        <span class="nav-badge-coral">{{ $pendingTopups }}</span>
                    @endif
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i data-lucide="user"></i>
                    <span>Profil Saya</span>
                </a>
            </nav>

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

        <div class="app-main">
            <header class="app-topbar">
                <div class="topbar-left">
                    <button type="button" class="mobile-toggle-btn" id="mobileMenuBtn" aria-label="Menu">
                        <i data-lucide="menu" style="width: 20px; height: 20px;"></i>
                    </button>
                    <h1 class="topbar-page-title">@yield('page-title', 'Admin Dashboard')</h1>
                </div>

                <div class="topbar-right">
                    <a href="{{ route('admin.topups.index') }}" class="topbar-circle-btn" title="Top-up Menunggu">
                        <i data-lucide="bell" style="width: 17px; height: 17px;"></i>
                        @if($pendingTopups > 0)
                            <span class="notification-dot"></span>
                        @endif
                    </a>

                    <a href="{{ route('profile.edit') }}" class="user-profile-badge">
                        <div class="user-avatar-circle">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="user-info-text">
                            <span class="user-info-name">{{ Auth::user()->name }}</span>
                            <span class="user-info-role">Administrator</span>
                        </div>
                    </a>
                </div>
            </header>

            <main class="workspace-content">
                @if(session('success'))
                    <div class="alert alert-success" role="alert">
                        <i data-lucide="check-circle-2" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger" role="alert">
                        <i data-lucide="alert-circle" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                        <span>{{ session('error') }}</span>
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
    @stack('scripts')
</body>
</html>
