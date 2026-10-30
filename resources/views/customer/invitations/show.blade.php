@extends('layouts.customer')
@section('title', $invitation->title)
@section('page-title', 'Kelola Undangan')

@section('content')
{{-- Breadcrumb --}}
<div style="font-size:0.8rem;color:var(--text-3);margin-bottom:20px;">
    <a href="{{ route('customer.invitations.index') }}" style="color:var(--text-3);text-decoration:none;">Undangan Saya</a>
    <span style="margin:0 6px;">/</span>
    <span style="color:var(--text-1);">{{ $invitation->title }}</span>
</div>

{{-- Header --}}
<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;">
    <div>
        <h1 style="display:flex;align-items:center;gap:10px;">
            {{ $invitation->title }}
            <span class="inv-status status-{{ $invitation->isExpired() ? 'expired' : $invitation->status }}">
                {{ $invitation->isExpired() ? 'Expired' : ucfirst($invitation->status) }}
            </span>
        </h1>
        <p>Template: {{ $invitation->template->name }} • Masa aktif: {{ $invitation->remainingDays() }} hari tersisa</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        @if($invitation->status === 'published' && !$invitation->isExpired())
        <a href="{{ route('invitation.public', $invitation->slug) }}" target="_blank" class="btn btn-ghost">
            <i data-lucide="external-link" style="width:14px;height:14px;"></i>
            Lihat Publik
        </a>
        <form method="POST" action="{{ route('customer.invitations.unpublish', $invitation) }}">
            @csrf
            <button type="submit" class="btn btn-ghost">
                <i data-lucide="eye-off" style="width:14px;height:14px;"></i>
                Nonaktifkan
            </button>
        </form>
        @elseif($invitation->status !== 'expired' && !$invitation->isExpired())
        <form method="POST" action="{{ route('customer.invitations.publish', $invitation) }}">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i data-lucide="globe" style="width:14px;height:14px;"></i>
                Publikasi
            </button>
        </form>
        @endif
    </div>
</div>

{{-- ── Stats Row ─────────────────────────────────────────────────────── --}}
<div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(140px,1fr));margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(99,102,241,.12);">
            <i data-lucide="users" style="width:18px;height:18px;color:#818cf8;"></i>
        </div>
        <div class="stat-value" style="font-size:1.5rem;">{{ $stats['total_guests'] }}</div>
        <div class="stat-label">Total Tamu</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(34,197,94,.1);">
            <i data-lucide="check-circle" style="width:18px;height:18px;color:#4ade80;"></i>
        </div>
        <div class="stat-value" style="font-size:1.5rem;">{{ $stats['rsvp_attending'] }}</div>
        <div class="stat-label">Konfirmasi Hadir</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(239,68,68,.1);">
            <i data-lucide="x-circle" style="width:18px;height:18px;color:#f87171;"></i>
        </div>
        <div class="stat-value" style="font-size:1.5rem;">{{ $stats['rsvp_declined'] }}</div>
        <div class="stat-label">Tidak Hadir</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(244,63,94,.1);">
            <i data-lucide="heart" style="width:18px;height:18px;color:#fb7185;"></i>
        </div>
        <div class="stat-value" style="font-size:1.5rem;">{{ $stats['total_wishes'] }}</div>
        <div class="stat-label">Ucapan & Doa</div>
    </div>
</div>

{{-- ── Main Edit Tabs ─────────────────────────────────────────────────── --}}
<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;align-items:start;">

    <div>
        {{-- Basic Info --}}
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header">
                <span class="card-title">
                    <i data-lucide="edit-3" style="width:15px;height:15px;vertical-align:middle;margin-right:6px;"></i>
                    Informasi Dasar
                </span>
            </div>
            <div class="card-body" style="padding:20px;">
                <form method="POST" action="{{ route('customer.invitations.update', $invitation) }}">
                    @csrf @method('PATCH')
                    <div style="margin-bottom:14px;">
                        <label class="form-label">Judul Undangan</label>
                        <input type="text" name="title" value="{{ old('title', $invitation->title) }}"
                               class="form-input" required>
                    </div>
                    <div style="margin-bottom:14px;">
                        <label class="form-label">Ayat / Quote (Judul)</label>
                        <input type="text" name="quote_title" value="{{ old('quote_title', $invitation->quote_title) }}"
                               class="form-input" placeholder="Contoh: QS. Ar-Rum: 21">
                    </div>
                    <div style="margin-bottom:14px;">
                        <label class="form-label">Isi Quote</label>
                        <textarea name="quote_content" class="form-input" rows="3" placeholder="Dan di antara tanda-tanda kekuasaan-Nya...">{{ old('quote_content', $invitation->quote_content) }}</textarea>
                    </div>
                    <div style="margin-bottom:18px;">
                        <label class="form-label">Sumber Quote</label>
                        <input type="text" name="quote_source" value="{{ old('quote_source', $invitation->quote_source) }}"
                               class="form-input" placeholder="Contoh: Al-Qur'an">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" style="width:14px;height:14px;"></i>
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        {{-- Recent Wishes --}}
        @if($wishes->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i data-lucide="message-square" style="width:15px;height:15px;vertical-align:middle;margin-right:6px;"></i>
                    Ucapan Terbaru
                </span>
            </div>
            <div class="card-body">
                @foreach($wishes->take(5) as $wish)
                <div class="inv-item">
                    <div class="sidebar-avatar" style="width:32px;height:32px;font-size:0.75rem;flex-shrink:0;">
                        {{ strtoupper(substr($wish->sender_name, 0, 1)) }}
                    </div>
                    <div style="min-width:0;">
                        <div class="inv-name">{{ $wish->sender_name }}</div>
                        <div class="inv-meta" style="white-space:normal;line-height:1.4;">{{ Str::limit($wish->message, 80) }}</div>
                    </div>
                    @if($wish->is_pinned)
                    <i data-lucide="pin" style="width:13px;height:13px;color:var(--brand-400);flex-shrink:0;"></i>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Right Panel --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- Invitation URL --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Link Undangan</span>
            </div>
            <div class="card-body" style="padding:16px;">
                <div style="background:var(--surface-3);border-radius:8px;padding:10px 12px;font-size:0.75rem;color:var(--text-2);word-break:break-all;margin-bottom:10px;">
                    {{ url('/u/' . $invitation->slug) }}
                </div>
                <button onclick="copyLink()" class="btn btn-ghost btn-sm" style="width:100%;justify-content:center;">
                    <i data-lucide="copy" style="width:13px;height:13px;"></i>
                    Salin Link
                </button>
                <div style="margin-top:8px;font-size:0.72rem;color:var(--text-3);">
                    Tambahkan <code style="color:var(--brand-300);">?to=KODE_TAMU</code> untuk tamu spesifik.
                </div>
            </div>
        </div>

        {{-- Timeline --}}
        <div class="card">
            <div class="card-header"><span class="card-title">Masa Aktif</span></div>
            <div class="card-body" style="padding:16px;">
                <div style="font-size:0.78rem;color:var(--text-2);margin-bottom:6px;">Dibeli:</div>
                <div style="font-size:0.85rem;font-weight:600;color:var(--text-1);margin-bottom:12px;">
                    {{ $invitation->purchased_at?->format('d M Y, H:i') ?? '—' }}
                </div>
                <div style="font-size:0.78rem;color:var(--text-2);margin-bottom:6px;">Berakhir:</div>
                <div style="font-size:0.85rem;font-weight:600;color:{{ $invitation->isExpired() ? 'var(--danger)' : 'var(--brand-300)' }};">
                    {{ $invitation->expires_at?->format('d M Y') ?? '—' }}
                </div>
                @if(!$invitation->isExpired() && $invitation->expires_at)
                <div style="margin-top:12px;background:var(--surface-3);border-radius:6px;height:6px;overflow:hidden;">
                    @php
                        $total = $invitation->purchased_at?->diffInDays($invitation->expires_at) ?? 365;
                        $remaining = $invitation->remainingDays();
                        $pct = $total > 0 ? max(0, min(100, ($remaining / $total) * 100)) : 0;
                    @endphp
                    <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,var(--brand-400),var(--brand-600));border-radius:6px;transition:width .5s;"></div>
                </div>
                <div style="font-size:0.72rem;color:var(--text-3);margin-top:4px;">{{ $remaining }} hari tersisa</div>
                @endif
            </div>
        </div>

        {{-- Quick Links --}}
        <div class="card">
            <div class="card-header"><span class="card-title">Data Undangan</span></div>
            <div class="card-body" style="padding:12px;">
                @php $modules = $invitation->template->supported_modules ?? []; @endphp
                @if(in_array('bride_groom', $modules))
                <div class="nav-link" style="border-radius:6px;color:var(--text-2);font-size:0.82rem;">
                    <i data-lucide="heart-handshake" style="width:14px;height:14px;"></i>
                    Pengantin
                    <span style="margin-left:auto;font-size:0.75rem;color:var(--text-3);">{{ $invitation->brideGrooms->count() }} / 2</span>
                </div>
                @endif
                @if(in_array('events', $modules))
                <div class="nav-link" style="border-radius:6px;color:var(--text-2);font-size:0.82rem;">
                    <i data-lucide="calendar" style="width:14px;height:14px;"></i>
                    Acara
                    <span style="margin-left:auto;font-size:0.75rem;color:var(--text-3);">{{ $invitation->events->count() }} acara</span>
                </div>
                @endif
                @if(in_array('love_story', $modules))
                <div class="nav-link" style="border-radius:6px;color:var(--text-2);font-size:0.82rem;">
                    <i data-lucide="book-heart" style="width:14px;height:14px;"></i>
                    Our Story
                    <span style="margin-left:auto;font-size:0.75rem;color:var(--text-3);">{{ $invitation->loveStories->count() }} item</span>
                </div>
                @endif
                @if(in_array('gallery', $modules))
                <div class="nav-link" style="border-radius:6px;color:var(--text-2);font-size:0.82rem;">
                    <i data-lucide="image" style="width:14px;height:14px;"></i>
                    Galeri
                    <span style="margin-left:auto;font-size:0.75rem;color:var(--text-3);">{{ $invitation->galleries->count() }} foto</span>
                </div>
                @endif
                @if(in_array('guests', $modules))
                <div class="nav-link" style="border-radius:6px;color:var(--text-2);font-size:0.82rem;">
                    <i data-lucide="users" style="width:14px;height:14px;"></i>
                    Daftar Tamu
                    <span style="margin-left:auto;font-size:0.75rem;color:var(--text-3);">{{ $invitation->guests->count() }} tamu</span>
                </div>
                @endif
                <div style="padding:6px 12px;margin-top:4px;font-size:0.72rem;color:var(--text-3);">
                    <i data-lucide="info" style="width:11px;height:11px;vertical-align:middle;"></i>
                    Edit detail data via halaman masing-masing modul (coming soon).
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .form-label { display:block;font-size:0.8rem;font-weight:600;color:var(--text-2);margin-bottom:6px; }
    .form-input { width:100%;background:var(--surface-3);border:1px solid var(--border);border-radius:8px;padding:10px 14px;color:var(--text-1);font-size:0.87rem;outline:none;font-family:inherit;transition:border-color .15s; }
    .form-input:focus { border-color:var(--brand-400); }
    textarea.form-input { resize:vertical;min-height:80px; }
</style>

<script>
    function copyLink() {
        navigator.clipboard.writeText('{{ url("/u/" . $invitation->slug) }}').then(() => {
            alert('Link berhasil disalin!');
        });
    }
    lucide.createIcons();
</script>
@endsection
