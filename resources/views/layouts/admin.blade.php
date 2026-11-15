<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Gempita Invitation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --sidebar-w:260px;--header-h:64px;
            --brand-300:#d9a869;--brand-400:#c8873b;--brand-500:#b8691a;--brand-600:#9a5515;
            --surface:#0a0a0a;--surface-2:#141414;--surface-3:#1e1e1e;--surface-4:#282828;
            --text-1:#f4f0ea;--text-2:#b0a899;--text-3:#706860;
            --border:rgba(255,255,255,.06);--success:#22c55e;--danger:#ef4444;--warning:#f59e0b;
            --admin-accent:#6366f1;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Outfit',sans-serif;background:var(--surface);color:var(--text-1);display:flex;min-height:100vh;}
        .sidebar{width:var(--sidebar-w);min-height:100vh;background:var(--surface-2);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:100;}
        .sidebar-brand{padding:20px;border-bottom:1px solid var(--border);}
        .sidebar-brand-logo{display:flex;align-items:center;gap:10px;text-decoration:none;}
        .brand-icon{width:38px;height:38px;background:linear-gradient(135deg,var(--admin-accent),#4f46e5);border-radius:10px;display:grid;place-items:center;color:white;font-size:.85rem;font-weight:700;flex-shrink:0;}
        .brand-name{font-size:.92rem;font-weight:700;color:var(--text-1);line-height:1.2;}
        .brand-sub{font-size:.66rem;color:var(--text-3);text-transform:uppercase;letter-spacing:.04em;}
        .sidebar-nav{padding:12px;flex:1;}
        .nav-label{font-size:.63rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--text-3);padding:8px 8px 4px;margin-top:8px;}
        .nav-link{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;text-decoration:none;color:var(--text-2);font-size:.86rem;font-weight:500;transition:all .15s;margin-bottom:2px;border:none;background:none;cursor:pointer;width:100%;}
        .nav-link:hover{background:var(--surface-3);color:var(--text-1);}
        .nav-link.active{background:rgba(99,102,241,.15);color:#a5b4fc;border:1px solid rgba(99,102,241,.2);}
        .nav-icon{width:15px;height:15px;flex-shrink:0;}
        .nav-badge{margin-left:auto;background:var(--danger);color:white;font-size:.62rem;font-weight:700;padding:1px 6px;border-radius:20px;}
        .sidebar-footer{padding:12px;border-top:1px solid var(--border);}
        .admin-chip{display:inline-flex;align-items:center;gap:4px;background:rgba(99,102,241,.15);border:1px solid rgba(99,102,241,.2);color:#a5b4fc;font-size:.68rem;font-weight:600;padding:2px 8px;border-radius:20px;text-transform:uppercase;letter-spacing:.04em;}
        .main-wrap{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;}
        .topbar{height:var(--header-h);background:var(--surface-2);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 28px;position:sticky;top:0;z-index:50;}
        .page-content{flex:1;padding:28px;max-width:1200px;width:100%;}
        .page-header{margin-bottom:28px;}
        .page-header h1{font-size:1.4rem;font-weight:700;letter-spacing:-.02em;}
        .page-header p{font-size:.87rem;color:var(--text-2);margin-top:4px;}
        .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:28px;}
        .stat-card{background:var(--surface-2);border:1px solid var(--border);border-radius:14px;padding:20px;transition:transform .2s,border-color .2s;}
        .stat-card:hover{transform:translateY(-2px);border-color:rgba(255,255,255,.1);}
        .stat-icon{width:40px;height:40px;border-radius:10px;display:grid;place-items:center;margin-bottom:14px;}
        .stat-value{font-size:1.7rem;font-weight:700;letter-spacing:-.03em;line-height:1;margin-bottom:6px;}
        .stat-label{font-size:.77rem;color:var(--text-2);}
        .card{background:var(--surface-2);border:1px solid var(--border);border-radius:14px;overflow:hidden;}
        .card-header{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
        .card-title{font-size:.9rem;font-weight:600;}
        .table{width:100%;border-collapse:collapse;}
        .table th{padding:10px 16px;font-size:.72rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--text-3);text-align:left;border-bottom:1px solid var(--border);}
        .table td{padding:12px 16px;font-size:.83rem;color:var(--text-1);border-bottom:1px solid var(--border);}
        .table tr:last-child td{border-bottom:none;}
        .table tr:hover td{background:var(--surface-3);}
        .btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:7px;font-size:.8rem;font-weight:600;border:none;cursor:pointer;text-decoration:none;transition:all .15s;white-space:nowrap;}
        .btn-primary{background:linear-gradient(135deg,var(--brand-500),var(--brand-600));color:white;}
        .btn-primary:hover{background:linear-gradient(135deg,var(--brand-400),var(--brand-500));transform:translateY(-1px);}
        .btn-success{background:rgba(34,197,94,.15);color:#4ade80;border:1px solid rgba(34,197,94,.2);}
        .btn-success:hover{background:rgba(34,197,94,.25);}
        .btn-danger{background:rgba(239,68,68,.12);color:#f87171;border:1px solid rgba(239,68,68,.18);}
        .btn-danger:hover{background:rgba(239,68,68,.22);}
        .btn-ghost{background:var(--surface-3);color:var(--text-2);border:1px solid var(--border);}
        .btn-ghost:hover{background:var(--surface-4);color:var(--text-1);}
        .btn-sm{padding:4px 10px;font-size:.73rem;}
        .badge{display:inline-flex;align-items:center;font-size:.68rem;font-weight:600;padding:2px 8px;border-radius:20px;text-transform:uppercase;letter-spacing:.03em;}
        .badge-pending{background:rgba(245,158,11,.1);color:#fbbf24;border:1px solid rgba(245,158,11,.15);}
        .badge-approved{background:rgba(34,197,94,.12);color:#4ade80;border:1px solid rgba(34,197,94,.2);}
        .badge-rejected{background:rgba(239,68,68,.1);color:#f87171;border:1px solid rgba(239,68,68,.15);}
        .alert{padding:12px 16px;border-radius:10px;font-size:.84rem;margin-bottom:20px;display:flex;align-items:flex-start;gap:10px;}
        .alert-success{background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.2);color:#4ade80;}
        .alert-danger{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);color:#f87171;}
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-logo">
            <div class="brand-icon">A</div>
            <div>
                <div class="brand-name">Gempita Invitation</div>
                <div class="brand-sub">Admin Panel</div>
            </div>
        </a>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Platform</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard" class="nav-icon"></i> Dashboard
        </a>
        <a href="{{ route('admin.topups.index') }}" class="nav-link {{ request()->routeIs('admin.topups.*') ? 'active' : '' }}">
            <i data-lucide="wallet" class="nav-icon"></i> Top-up Requests
            @php $pending = \App\Models\TopupRequest::where('status','pending')->count(); @endphp
            @if($pending > 0)<span class="nav-badge">{{ $pending }}</span>@endif
        </a>
    </nav>
    <div class="sidebar-footer">
        <div style="display:flex;align-items:center;gap:10px;background:var(--surface-3);border-radius:10px;padding:10px 12px;margin-bottom:8px;">
            <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--admin-accent),#4f46e5);border-radius:50%;display:grid;place-items:center;font-size:.8rem;font-weight:700;flex-shrink:0;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <div style="font-size:.8rem;font-weight:600;color:var(--text-1);">{{ Auth::user()->name }}</div>
                <div class="admin-chip">Admin</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link">
                <i data-lucide="log-out" class="nav-icon"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<div class="main-wrap">
    <header class="topbar">
        <span style="font-size:1rem;font-weight:600;">@yield('page-title', 'Admin Dashboard')</span>
        <span class="admin-chip">✦ Mode Admin</span>
    </header>
    <main class="page-content">
        @if(session('success'))
        <div class="alert alert-success">
            <i data-lucide="check-circle" style="width:15px;height:15px;flex-shrink:0;"></i>
            {{ session('success') }}
        </div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger">
            <i data-lucide="alert-circle" style="width:15px;height:15px;flex-shrink:0;"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
        @endif
        @yield('content')
    </main>
</div>
<script>lucide.createIcons();</script>
</body>
</html>
