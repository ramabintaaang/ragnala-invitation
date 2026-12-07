@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <h1>Overview Platform</h1>
    <p>Pantau aktivitas platform Invitation by Ragnala secara real-time.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:var(--mint-soft);">
            <i data-lucide="users" style="width:20px;height:20px;color:var(--mint-deep);"></i>
        </div>
        <div class="stat-value">{{ $stats['total_users'] }}</div>
        <div class="stat-label">Total Pelanggan</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:var(--peach-light);">
            <i data-lucide="mail" style="width:20px;height:20px;color:#ea580c;"></i>
        </div>
        <div class="stat-value">{{ $stats['total_invitations'] }}</div>
        <div class="stat-label">Total Undangan</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:var(--mint-soft);">
            <i data-lucide="globe" style="width:20px;height:20px;color:var(--mint-deep);"></i>
        </div>
        <div class="stat-value">{{ $stats['active_invitations'] }}</div>
        <div class="stat-label">Undangan Aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3c7;">
            <i data-lucide="clock" style="width:20px;height:20px;color:#d97706;"></i>
        </div>
        <div class="stat-value">{{ $stats['pending_topups'] }}</div>
        <div class="stat-label">Topup Pending</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:var(--mint-soft);">
            <i data-lucide="trending-up" style="width:20px;height:20px;color:var(--mint-deep);"></i>
        </div>
        <div class="stat-value" style="font-size:1.2rem;color:var(--mint-deep);">Rp {{ number_format($stats['revenue_total'], 0, ',', '.') }}</div>
        <div class="stat-label">Total Pendapatan</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px;">

    {{-- Pending Topups Table --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Permintaan Top-up Menunggu Verifikasi</span>
            <a href="{{ route('admin.topups.index') }}" class="btn btn-ghost btn-sm">Lihat Semua</a>
        </div>
        @if($recentTopups->isNotEmpty())
        <table class="table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Jumlah</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentTopups as $topup)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $topup->user->name }}</div>
                        <div style="font-size:.72rem;color:var(--text-3);">{{ $topup->user->email }}</div>
                    </td>
                    <td style="font-weight:700;color:var(--mint-deep);">Rp {{ number_format($topup->amount, 0, ',', '.') }}</td>
                    <td style="color:var(--text-3);font-size:.78rem;">{{ $topup->created_at->diffForHumans() }}</td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <form method="POST" action="{{ route('admin.topups.approve', $topup) }}">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui top-up ini?')">
                                    <i data-lucide="check" style="width:12px;height:12px;"></i>
                                    Setujui
                                </button>
                            </form>
                            <a href="{{ route('admin.topups.show', $topup) }}" class="btn btn-ghost btn-sm">Detail</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div style="padding:40px;text-align:center;color:var(--text-3);">
            <i data-lucide="check-circle" style="width:32px;height:32px;opacity:.3;margin-bottom:8px;"></i>
            <p style="font-size:.84rem;">Tidak ada permintaan top-up yang menunggu.</p>
        </div>
        @endif
    </div>

    {{-- Recent Users --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Pelanggan Terbaru</span>
        </div>
        <div>
            @foreach($recentUsers as $user)
            <div style="display:flex;align-items:center;gap:12px;padding:12px 20px;border-bottom:1px solid var(--border);">
                <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#fcd5ce,#faede8);color:#991b1b;display:grid;place-items:center;font-size:.82rem;font-weight:700;flex-shrink:0;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div style="min-width:0;">
                    <div style="font-size:.84rem;font-weight:600;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $user->name }}</div>
                    <div style="font-size:.72rem;color:var(--text-3);">{{ $user->created_at->format('d M Y') }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
