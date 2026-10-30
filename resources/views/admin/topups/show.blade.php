@extends('layouts.admin')
@section('title', 'Detail Top-up')
@section('page-title', 'Detail Permintaan Top-up')

@section('content')
<div style="max-width:640px;">
    <div style="margin-bottom:20px;">
        <a href="{{ route('admin.topups.index') }}" style="color:var(--text-3);text-decoration:none;font-size:.82rem;">
            ← Kembali ke Daftar Top-up
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Info Permintaan #{{ $topupRequest->id }}</span>
            <span class="badge badge-{{ $topupRequest->status }}">
                {{ $topupRequest->status === 'pending' ? 'Menunggu' : ($topupRequest->status === 'approved' ? 'Disetujui' : 'Ditolak') }}
            </span>
        </div>
        <div style="padding:24px;display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div>
                <div style="font-size:.75rem;color:var(--text-3);font-weight:600;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px;">Pelanggan</div>
                <div style="font-size:.9rem;font-weight:600;color:var(--text-1);">{{ $topupRequest->user->name }}</div>
                <div style="font-size:.78rem;color:var(--text-3);">{{ $topupRequest->user->email }}</div>
            </div>
            <div>
                <div style="font-size:.75rem;color:var(--text-3);font-weight:600;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px;">Jumlah</div>
                <div style="font-size:1.4rem;font-weight:800;color:var(--brand-300);">Rp {{ number_format($topupRequest->amount, 0, ',', '.') }}</div>
            </div>
            <div>
                <div style="font-size:.75rem;color:var(--text-3);font-weight:600;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px;">Waktu Pengajuan</div>
                <div style="font-size:.88rem;color:var(--text-1);">{{ $topupRequest->created_at->format('d M Y, H:i') }}</div>
            </div>
            @if($topupRequest->verified_at)
            <div>
                <div style="font-size:.75rem;color:var(--text-3);font-weight:600;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px;">Waktu Diproses</div>
                <div style="font-size:.88rem;color:var(--text-1);">{{ $topupRequest->verified_at->format('d M Y, H:i') }}</div>
            </div>
            @endif
            @if($topupRequest->admin_notes)
            <div style="grid-column:span 2;">
                <div style="font-size:.75rem;color:var(--text-3);font-weight:600;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px;">Catatan Admin</div>
                <div style="font-size:.88rem;color:var(--danger);">{{ $topupRequest->admin_notes }}</div>
            </div>
            @endif
        </div>

        {{-- Proof Image --}}
        @if($topupRequest->proof_image)
        <div style="padding:0 24px 24px;">
            <div style="font-size:.75rem;color:var(--text-3);font-weight:600;text-transform:uppercase;letter-spacing:.04em;margin-bottom:10px;">Bukti Transfer</div>
            <div style="background:var(--surface-3);border-radius:10px;padding:12px;max-width:400px;">
                <img src="{{ Storage::disk('private')->url($topupRequest->proof_image) }}"
                     alt="Bukti Transfer"
                     style="width:100%;border-radius:8px;max-height:400px;object-fit:contain;"
                     onerror="this.style.display='none';this.nextSibling.style.display='block'">
                <div style="display:none;padding:20px;text-align:center;color:var(--text-3);font-size:.82rem;">
                    <i data-lucide="file-image" style="width:24px;height:24px;display:block;margin:0 auto 8px;opacity:.4;"></i>
                    File bukti tersimpan di server (akses terbatas).<br>
                    Path: {{ $topupRequest->proof_image }}
                </div>
            </div>
        </div>
        @endif

        {{-- Actions --}}
        @if($topupRequest->isPending())
        <div style="padding:16px 24px;border-top:1px solid var(--border);display:flex;gap:10px;">
            <form method="POST" action="{{ route('admin.topups.approve', $topupRequest) }}">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Setujui dan tambahkan saldo?')">
                    <i data-lucide="check-circle" style="width:14px;height:14px;"></i>
                    Setujui Top-up
                </button>
            </form>
            <button class="btn btn-danger" onclick="document.getElementById('reject-inline').style.display='block'">
                <i data-lucide="x-circle" style="width:14px;height:14px;"></i>
                Tolak
            </button>
        </div>
        <div id="reject-inline" style="display:none;padding:16px 24px;border-top:1px solid var(--border);">
            <form method="POST" action="{{ route('admin.topups.reject', $topupRequest) }}">
                @csrf
                <label style="display:block;font-size:.8rem;font-weight:600;color:var(--text-2);margin-bottom:6px;">Alasan Penolakan</label>
                <textarea name="admin_notes" required rows="2"
                    style="width:100%;background:var(--surface-3);border:1px solid var(--border);border-radius:8px;padding:10px;color:var(--text-1);font-size:.85rem;resize:vertical;font-family:inherit;outline:none;margin-bottom:10px;"
                    placeholder="Jelaskan alasan penolakan..."></textarea>
                <button type="submit" class="btn btn-danger">Konfirmasi Penolakan</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
