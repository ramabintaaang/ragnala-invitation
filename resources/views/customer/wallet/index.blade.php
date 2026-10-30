@extends('layouts.customer')
@section('title', 'Dompet & Top-up')
@section('page-title', 'Dompet & Top-up')

@section('content')
<div class="page-header">
    <h1>Dompet Saya</h1>
    <p>Kelola saldo dan riwayat transaksi Anda.</p>
</div>

{{-- Wallet Balance Card --}}
<div class="card" style="margin-bottom:24px;background:linear-gradient(135deg, rgba(184,105,26,.15) 0%, var(--surface-2) 60%);border-color:rgba(184,105,26,.25);overflow:visible;position:relative;">
    <div class="card-body" style="padding:28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;">
        <div>
            <div style="font-size:0.8rem;color:var(--text-3);font-weight:500;letter-spacing:.05em;text-transform:uppercase;margin-bottom:8px;">Saldo Tersedia</div>
            <div style="font-size:2.5rem;font-weight:800;color:var(--text-1);letter-spacing:-0.04em;line-height:1;">
                Rp {{ number_format($wallet?->balance ?? 0, 0, ',', '.') }}
            </div>
            <div style="margin-top:6px;font-size:0.78rem;color:var(--text-3);">
                Saldo aman untuk pembelian undangan
            </div>
        </div>
        <a href="{{ route('customer.wallet.topup') }}" class="btn btn-primary" style="padding:12px 24px;font-size:0.9rem;">
            <i data-lucide="arrow-up-circle" style="width:16px;height:16px;"></i>
            Top-up Saldo
        </a>
    </div>
</div>

<div class="two-col" style="gap:24px;">

    {{-- Transaction History --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Riwayat Transaksi</span>
        </div>
        <div class="card-body">
            @forelse($transactions as $tx)
            <div style="display:flex;align-items:center;gap:12px;padding:12px 20px;border-bottom:1px solid var(--border);">
                <div style="width:36px;height:36px;border-radius:8px;display:grid;place-items:center;flex-shrink:0;
                    background:{{ $tx->type === 'credit' ? 'rgba(34,197,94,.12)' : 'rgba(239,68,68,.1)' }};">
                    <i data-lucide="{{ $tx->type === 'credit' ? 'arrow-down-left' : 'arrow-up-right' }}"
                       style="width:15px;height:15px;color:{{ $tx->type === 'credit' ? '#4ade80' : '#f87171' }};"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:0.83rem;font-weight:500;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $tx->description }}
                    </div>
                    <div style="font-size:0.72rem;color:var(--text-3);margin-top:1px;">
                        {{ $tx->created_at->format('d M Y, H:i') }}
                    </div>
                </div>
                <div style="font-size:0.88rem;font-weight:700;color:{{ $tx->type === 'credit' ? '#4ade80' : '#f87171' }};white-space:nowrap;">
                    {{ $tx->type === 'credit' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon">💸</div>
                <p>Belum ada riwayat transaksi.</p>
            </div>
            @endforelse
        </div>
        @if($transactions && $transactions->hasPages())
        <div style="padding:16px 20px;border-top:1px solid var(--border);">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>

    {{-- Topup Requests --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">Permintaan Top-up</span>
        </div>
        <div class="card-body">
            @forelse($topupRequests as $req)
            <div style="display:flex;align-items:center;gap:12px;padding:12px 20px;border-bottom:1px solid var(--border);">
                <div style="width:36px;height:36px;border-radius:8px;display:grid;place-items:center;flex-shrink:0;
                    background:{{ $req->status === 'approved' ? 'rgba(34,197,94,.12)' : ($req->status === 'rejected' ? 'rgba(239,68,68,.1)' : 'rgba(245,158,11,.1)') }};">
                    <i data-lucide="{{ $req->status === 'approved' ? 'check' : ($req->status === 'rejected' ? 'x' : 'clock') }}"
                       style="width:14px;height:14px;color:{{ $req->status === 'approved' ? '#4ade80' : ($req->status === 'rejected' ? '#f87171' : '#fbbf24') }};"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:0.83rem;font-weight:600;color:var(--text-1);">
                        Rp {{ number_format($req->amount, 0, ',', '.') }}
                    </div>
                    <div style="font-size:0.72rem;color:var(--text-3);">{{ $req->created_at->format('d M Y, H:i') }}</div>
                    @if($req->admin_notes)
                    <div style="font-size:0.72rem;color:var(--danger);margin-top:2px;">{{ $req->admin_notes }}</div>
                    @endif
                </div>
                <span class="inv-status {{ $req->status === 'approved' ? 'status-published' : ($req->status === 'rejected' ? 'status-expired' : 'status-inactive') }}">
                    {{ $req->status === 'approved' ? 'Disetujui' : ($req->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                </span>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon">📋</div>
                <p>Belum ada permintaan top-up.</p>
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
