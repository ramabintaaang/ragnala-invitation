@extends('layouts.admin')
@section('title', 'Manajemen Top-up')
@section('page-title', 'Manajemen Top-up')

@section('content')
<div class="page-header">
    <h1>Permintaan Top-up Saldo</h1>
    <p>Verifikasi dan kelola permintaan top-up dari pelanggan.</p>
</div>

{{-- Pending --}}
<div class="card" style="margin-bottom:28px;">
    <div class="card-header">
        <span class="card-title">
            <i data-lucide="clock" style="width:15px;height:15px;vertical-align:middle;margin-right:6px;color:#fbbf24;"></i>
            Menunggu Verifikasi
        </span>
        @if($pending->total() > 0)
        <span class="badge badge-pending">{{ $pending->total() }} permintaan</span>
        @endif
    </div>
    @if($pending->isNotEmpty())
    <table class="table">
        <thead><tr>
            <th>Pelanggan</th><th>Jumlah</th><th>Bukti Transfer</th><th>Waktu Kirim</th><th>Aksi</th>
        </tr></thead>
        <tbody>
            @foreach($pending as $req)
            <tr>
                <td>
                    <div style="font-weight:600;">{{ $req->user->name }}</div>
                    <div style="font-size:.72rem;color:var(--text-3);">{{ $req->user->email }}</div>
                </td>
                <td style="font-weight:700;color:var(--brand-300);font-size:.92rem;">
                    Rp {{ number_format($req->amount, 0, ',', '.') }}
                </td>
                <td>
                    <a href="{{ route('admin.topups.show', $req) }}" class="btn btn-ghost btn-sm">
                        <i data-lucide="eye" style="width:12px;height:12px;"></i>
                        Lihat Bukti
                    </a>
                </td>
                <td style="font-size:.78rem;color:var(--text-3);">{{ $req->created_at->format('d M Y, H:i') }}</td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <form method="POST" action="{{ route('admin.topups.approve', $req) }}">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui top-up ini dan tambahkan saldo ke dompet pelanggan?')">
                                <i data-lucide="check" style="width:12px;height:12px;"></i>
                                Setujui
                            </button>
                        </form>
                        <button class="btn btn-danger btn-sm" onclick="showRejectModal({{ $req->id }})">
                            <i data-lucide="x" style="width:12px;height:12px;"></i>
                            Tolak
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="padding:12px 16px;border-top:1px solid var(--border);">{{ $pending->links() }}</div>
    @else
    <div style="padding:40px;text-align:center;color:var(--text-3);">
        <i data-lucide="inbox" style="width:28px;height:28px;opacity:.3;margin-bottom:8px;display:block;margin-inline:auto;"></i>
        <p style="font-size:.84rem;">Tidak ada permintaan yang menunggu verifikasi.</p>
    </div>
    @endif
</div>

{{-- Processed --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">Riwayat Top-up Diproses</span>
    </div>
    @if($processed->isNotEmpty())
    <table class="table">
        <thead><tr>
            <th>Pelanggan</th><th>Jumlah</th><th>Status</th><th>Diproses</th><th>Catatan Admin</th>
        </tr></thead>
        <tbody>
            @foreach($processed as $req)
            <tr>
                <td>
                    <div style="font-weight:500;">{{ $req->user->name }}</div>
                </td>
                <td style="font-weight:600;color:var(--text-1);">Rp {{ number_format($req->amount, 0, ',', '.') }}</td>
                <td>
                    <span class="badge badge-{{ $req->status }}">
                        {{ $req->status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                    </span>
                </td>
                <td style="font-size:.78rem;color:var(--text-3);">{{ $req->verified_at?->format('d M Y, H:i') }}</td>
                <td style="font-size:.78rem;color:var(--text-3);">{{ $req->admin_notes ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="padding:12px 16px;border-top:1px solid var(--border);">{{ $processed->links() }}</div>
    @else
    <div style="padding:30px;text-align:center;color:var(--text-3);font-size:.84rem;">Belum ada riwayat.</div>
    @endif
</div>

{{-- Reject Modal --}}
<div id="reject-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:300;align-items:center;justify-content:center;padding:20px;">
    <div class="card" style="max-width:400px;width:100%;">
        <div class="card-header">
            <span class="card-title">Tolak Permintaan Top-up</span>
            <button onclick="closeRejectModal()" style="background:none;border:none;cursor:pointer;color:var(--text-3);">
                <i data-lucide="x" style="width:18px;height:18px;"></i>
            </button>
        </div>
        <div style="padding:20px;">
            <form id="reject-form" method="POST" action="">
                @csrf
                <label style="display:block;font-size:.8rem;font-weight:600;color:var(--text-2);margin-bottom:6px;">Alasan Penolakan <span style="color:var(--danger);">*</span></label>
                <textarea name="admin_notes" required rows="3"
                    style="width:100%;background:var(--surface-3);border:1px solid var(--border);border-radius:8px;padding:10px;color:var(--text-1);font-size:.85rem;resize:vertical;font-family:inherit;outline:none;"
                    placeholder="Contoh: Bukti transfer tidak jelas / nominal tidak sesuai"></textarea>
                <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center;margin-top:14px;">
                    Konfirmasi Penolakan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function showRejectModal(id) {
        document.getElementById('reject-form').action = `/admin/topups/${id}/reject`;
        document.getElementById('reject-modal').style.display = 'flex';
        lucide.createIcons();
    }
    function closeRejectModal() {
        document.getElementById('reject-modal').style.display = 'none';
    }
    document.getElementById('reject-modal').addEventListener('click', function(e) {
        if (e.target === this) closeRejectModal();
    });
</script>
@endsection
