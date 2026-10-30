@extends('layouts.customer')
@section('title', 'Undangan Saya')
@section('page-title', 'Undangan Saya')

@section('content')
<div class="page-header" style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:12px;">
    <div>
        <h1>Undangan Saya</h1>
        <p>Kelola semua undangan digital yang Anda miliki.</p>
    </div>
    <a href="{{ route('customer.invitations.create') }}" class="btn btn-primary">
        <i data-lucide="plus" style="width:15px;height:15px;"></i>
        Buat Undangan Baru
    </a>
</div>

@if($invitations->isEmpty())
<div class="card">
    <div class="empty-state" style="padding:60px 20px;">
        <div style="font-size:3rem;margin-bottom:16px;opacity:.3;">📨</div>
        <h3 style="font-size:1rem;font-weight:600;color:var(--text-2);margin-bottom:8px;">Belum Ada Undangan</h3>
        <p style="color:var(--text-3);margin-bottom:20px;">Mulai dengan membeli template undangan pertama Anda.</p>
        <a href="{{ route('customer.invitations.create') }}" class="btn btn-primary">
            <i data-lucide="plus-circle" style="width:15px;height:15px;"></i>
            Buat Undangan Pertama
        </a>
    </div>
</div>
@else
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;">
    @foreach($invitations as $inv)
    <div class="card" style="transition:transform .2s ease,border-color .2s ease;" onmouseover="this.style.transform='translateY(-3px)';this.style.borderColor='rgba(255,255,255,.12)'" onmouseout="this.style.transform='';this.style.borderColor=''">
        {{-- Cover area --}}
        <div style="height:120px;background:linear-gradient(135deg,var(--brand-800),var(--surface-4));display:flex;align-items:center;justify-content:center;position:relative;">
            @if($inv->cover_photo)
                <img src="{{ Storage::url($inv->cover_photo) }}" alt="Cover" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
            @endif
            <div style="font-family:'Cormorant Garamond',serif;font-size:2rem;color:var(--brand-300);opacity:.6;z-index:1;">♡</div>
            <span class="inv-status status-{{ $inv->isExpired() ? 'expired' : $inv->status }}"
                  style="position:absolute;top:10px;right:10px;">
                {{ $inv->isExpired() ? 'Expired' : ucfirst($inv->status) }}
            </span>
        </div>

        {{-- Info --}}
        <div style="padding:16px;">
            <h3 style="font-size:0.95rem;font-weight:700;color:var(--text-1);margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                {{ $inv->title }}
            </h3>
            <p style="font-size:0.77rem;color:var(--text-3);margin-bottom:12px;">
                {{ $inv->template->name }} •
                @if($inv->expires_at)
                    @if($inv->isExpired())
                        <span style="color:var(--danger);">Kedaluwarsa {{ $inv->expires_at->format('d M Y') }}</span>
                    @else
                        {{ $inv->remainingDays() }} hari tersisa
                    @endif
                @else
                    —
                @endif
            </p>

            {{-- Stats row --}}
            <div style="display:flex;gap:16px;margin-bottom:14px;">
                <div style="text-align:center;">
                    <div style="font-size:1rem;font-weight:700;color:var(--text-1);">{{ $inv->guests_count ?? 0 }}</div>
                    <div style="font-size:0.65rem;color:var(--text-3);">Tamu</div>
                </div>
                <div style="text-align:center;">
                    <div style="font-size:1rem;font-weight:700;color:var(--text-1);">{{ $inv->rsvps_count ?? 0 }}</div>
                    <div style="font-size:0.65rem;color:var(--text-3);">RSVP</div>
                </div>
                <div style="text-align:center;">
                    <div style="font-size:1rem;font-weight:700;color:var(--text-1);">{{ $inv->wishes_count ?? 0 }}</div>
                    <div style="font-size:0.65rem;color:var(--text-3);">Ucapan</div>
                </div>
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:8px;">
                <a href="{{ route('customer.invitations.show', $inv) }}" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">
                    <i data-lucide="settings" style="width:13px;height:13px;"></i>
                    Kelola
                </a>
                @if($inv->status === 'published' && !$inv->isExpired())
                <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank" class="btn btn-ghost btn-sm" title="Lihat Halaman Publik">
                    <i data-lucide="external-link" style="width:13px;height:13px;"></i>
                </a>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div style="margin-top:24px;">
    {{ $invitations->links() }}
</div>
@endif
@endsection
