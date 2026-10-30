@extends('layouts.customer')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- ── Greeting ──────────────────────────────────────────────────────── --}}
<div class="page-header">
    <h1>Selamat datang, {{ explode(' ', Auth::user()->name)[0] }}! 👋</h1>
    <p>Kelola semua undangan digital Anda dalam satu tempat.</p>
</div>

{{-- ── Stat Cards ────────────────────────────────────────────────────── --}}
<div class="stats-grid">
    {{-- Saldo Dompet --}}
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, rgba(184,105,26,.2), rgba(184,105,26,.05));">
            <i data-lucide="wallet" style="width:20px;height:20px;color:var(--brand-400);"></i>
        </div>
        <div class="stat-value" style="font-size:1.3rem;">
            Rp {{ number_format($wallet?->balance ?? 0, 0, ',', '.') }}
        </div>
        <div class="stat-label">Saldo Dompet</div>
        <div class="stat-change">
            <a href="{{ route('customer.wallet.topup') }}" style="color:var(--brand-300);text-decoration:none;font-size:0.75rem;">
                + Top-up sekarang →
            </a>
        </div>
    </div>

    {{-- Total Undangan --}}
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(99,102,241,.12);">
            <i data-lucide="mail" style="width:20px;height:20px;color:#818cf8;"></i>
        </div>
        <div class="stat-value">{{ $totalInvitations }}</div>
        <div class="stat-label">Total Undangan</div>
        <div style="margin-top:8px;">
            <span class="stat-change" style="color:#818cf8;">{{ $activeInvitations }} aktif</span>
        </div>
    </div>

    {{-- Total Konfirmasi Hadir --}}
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(34,197,94,.1);">
            <i data-lucide="users" style="width:20px;height:20px;color:#4ade80;"></i>
        </div>
        <div class="stat-value">{{ $totalRsvps }}</div>
        <div class="stat-label">Konfirmasi Hadir</div>
    </div>

    {{-- Total Ucapan --}}
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(244,63,94,.1);">
            <i data-lucide="heart" style="width:20px;height:20px;color:#fb7185;"></i>
        </div>
        <div class="stat-value">{{ $totalWishes }}</div>
        <div class="stat-label">Total Ucapan & Doa</div>
    </div>
</div>

{{-- ── Main Content Area ─────────────────────────────────────────────── --}}
<div class="two-col" style="gap:24px;">

    {{-- Recent Invitations --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Undangan Terbaru</span>
            <a href="{{ route('customer.invitations.index') }}" class="btn btn-ghost btn-sm">Lihat Semua</a>
        </div>
        <div class="card-body">
            @forelse($recentInvitations as $inv)
            <div class="inv-item">
                <div class="inv-thumb">♡</div>
                <div style="min-width:0;">
                    <div class="inv-name">{{ $inv->title }}</div>
                    <div class="inv-meta">
                        {{ $inv->template->name }} •
                        @if($inv->expires_at)
                            Berakhir {{ $inv->expires_at->diffForHumans() }}
                        @else
                            Belum aktif
                        @endif
                    </div>
                </div>
                <span class="inv-status status-{{ $inv->status }}">{{ $inv->status }}</span>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon">📨</div>
                <p>Belum ada undangan.<br>
                <a href="{{ route('customer.invitations.create') }}" style="color:var(--brand-300);">Buat undangan pertamamu →</a></p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Pending Topups & Quick Actions --}}
    <div style="display:flex;flex-direction:column;gap:20px;">

        {{-- Quick Actions --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Aksi Cepat</span>
            </div>
            <div class="card-body" style="padding:16px;display:flex;flex-direction:column;gap:10px;">
                <a href="{{ route('customer.invitations.create') }}" class="btn btn-primary" style="justify-content:center;">
                    <i data-lucide="plus-circle" style="width:15px;height:15px;"></i>
                    Buat Undangan Baru
                </a>
                <a href="{{ route('customer.wallet.topup') }}" class="btn btn-ghost" style="justify-content:center;">
                    <i data-lucide="arrow-up-circle" style="width:15px;height:15px;"></i>
                    Top-up Saldo
                </a>
            </div>
        </div>

        {{-- Pending Topups --}}
        @if($pendingTopups->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <span class="card-title">Permintaan Top-up</span>
                <span class="nav-badge">{{ $pendingTopups->count() }}</span>
            </div>
            <div class="card-body">
                @foreach($pendingTopups as $topup)
                <div class="inv-item">
                    <div class="stat-icon" style="background:rgba(245,158,11,.1);margin:0;width:36px;height:36px;border-radius:8px;flex-shrink:0;">
                        <i data-lucide="clock" style="width:16px;height:16px;color:#fbbf24;"></i>
                    </div>
                    <div>
                        <div class="inv-name">Rp {{ number_format($topup->amount, 0, ',', '.') }}</div>
                        <div class="inv-meta">{{ $topup->created_at->diffForHumans() }}</div>
                    </div>
                    <span class="inv-status status-inactive">Menunggu</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Info Card --}}
        <div class="card" style="background: linear-gradient(135deg, rgba(184,105,26,.12), rgba(184,105,26,.04)); border-color: rgba(184,105,26,.2);">
            <div class="card-body" style="padding:16px;">
                <div style="display:flex;align-items:flex-start;gap:10px;">
                    <i data-lucide="info" style="width:16px;height:16px;color:var(--brand-400);margin-top:2px;flex-shrink:0;"></i>
                    <div>
                        <div style="font-size:0.82rem;font-weight:600;color:var(--brand-300);margin-bottom:4px;">Cara Kerja Platform</div>
                        <div style="font-size:0.78rem;color:var(--text-2);line-height:1.6;">
                            Top-up saldo → Pilih template → Beli undangan → Isi data → Publikasi. Masa aktif 1 tahun sejak pembelian.
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
