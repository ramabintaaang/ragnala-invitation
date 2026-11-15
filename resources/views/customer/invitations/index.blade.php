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
        {{-- Thumbnail / Cover Image Area --}}
        <div style="height: 160px; position: relative; overflow: hidden; background: #1c1917; display: flex; align-items: center; justify-content: center;">
            <img src="{{ $inv->cover_url }}"
                 alt="{{ $inv->title }}"
                 style="width: 100%; height: 100%; object-fit: cover; object-position: center; position: absolute; inset: 0; transition: transform 0.35s ease;"
                 onerror="this.onerror=null; this.src='{{ asset('templates/asmaraloka/prewedding-desktop.jpg') }}';"
                 onmouseover="this.style.transform='scale(1.05)'"
                 onmouseout="this.style.transform='scale(1)'">
            <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.6) 100%); pointer-events: none;"></div>

            {{-- Template Pill on Thumbnail --}}
            <span style="position: absolute; bottom: 10px; left: 12px; z-index: 2; background: rgba(255,255,255,0.92); backdrop-filter: blur(4px); color: #047857; font-size: 0.72rem; font-weight: 700; padding: 3px 10px; border-radius: 9999px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
                {{ $inv->template->name }}
            </span>

            {{-- Status Badge on Thumbnail --}}
            <span class="inv-status status-{{ $inv->isExpired() ? 'expired' : $inv->status }}"
                  style="position: absolute; top: 10px; right: 10px; z-index: 2; box-shadow: 0 2px 8px rgba(0,0,0,0.25);">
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
