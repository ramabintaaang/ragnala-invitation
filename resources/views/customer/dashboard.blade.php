@extends('layouts.customer')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<style>
    /* ── DASHBOARD GRID ARCHITECTURE (Matching dashboard-example.webp) ── */
    .dashboard-layout-grid {
        display: flex;
        gap: 28px;
        align-items: flex-start;
    }

    @media (max-width: 1200px) {
        .dashboard-layout-grid {
            flex-direction: column;
        }
    }

    /* Main Left & Center Column */
    .dashboard-main-col {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    /* Right Utility Column */
    .dashboard-right-col {
        width: 330px;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    @media (max-width: 1200px) {
        .dashboard-right-col {
            width: 100%;
        }
    }

    /* ── ROW 1: FOUR STAT METRIC CARDS ───────────────────────────── */
    .stat-cards-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    @media (min-width: 900px) {
        .stat-cards-row {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    .pastel-metric-card {
        padding: 20px 22px;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 115px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .pastel-metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
    }

    .card-bg-peach {
        background: linear-gradient(135deg, #fdece7 0%, #fff1ec 100%);
    }

    .card-bg-mint {
        background: linear-gradient(135deg, #e0f8ef 0%, #edfbf6 100%);
    }

    .metric-faint-sparkle {
        position: absolute;
        right: 12px;
        top: 12px;
        opacity: 0.18;
        pointer-events: none;
    }

    .metric-top-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .metric-icon-circle {
        width: 32px;
        height: 32px;
        background: #ffffff;
        border-radius: 50%;
        display: grid;
        place-items: center;
        color: #18181b;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        flex-shrink: 0;
    }

    .metric-label-title {
        font-size: 0.78rem;
        font-weight: 500;
        color: #52525b;
    }

    .metric-big-value {
        font-size: 1.65rem;
        font-weight: 700;
        color: #18181b;
        letter-spacing: -0.03em;
        line-height: 1.1;
    }

    .metric-quick-link {
        font-size: 0.72rem;
        font-weight: 600;
        color: #059669;
        text-decoration: none;
        margin-top: 4px;
        display: inline-block;
    }

    /* ── CARD COMMONS (White Dashboard Cards) ─────────────────────── */
    .dash-white-card {
        background: #ffffff;
        border: 1px solid #f1ece9;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    .dash-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .dash-card-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #18181b;
        letter-spacing: -0.02em;
    }

    .pill-dropdown-btn {
        background: #fbf7f5;
        border: 1px solid #eee5e2;
        padding: 5px 12px;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #52525b;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }

    /* ── TWO-COLUMN ROWS IN MAIN AREA ────────────────────────────── */
    .dash-row-grid {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 20px;
    }

    @media (max-width: 900px) {
        .dash-row-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Chart legends */
    .chart-legend-row {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 0.72rem;
        color: #71717a;
        margin-bottom: 12px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .legend-dot-mint { width: 8px; height: 8px; border-radius: 50%; background: #10b981; }
    .legend-dot-peach { width: 8px; height: 8px; border-radius: 50%; background: #f87171; }
    .legend-dot-gray { width: 8px; height: 8px; border-radius: 50%; background: #94a3b8; }

    /* Concentric Donut Breakdown List */
    .progress-pill-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 18px;
    }

    .progress-pill-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.78rem;
    }

    .pill-pct-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 48px;
        padding: 3px 8px;
        border-radius: 9999px;
        font-weight: 600;
        font-size: 0.73rem;
    }

    .pill-pct-peach { background: #fee2e2; color: #dc2626; }
    .pill-pct-mint  { background: #d1fae5; color: #047857; }
    .pill-pct-gray  { background: #f1f5f9; color: #475569; }

    /* Bar chart bars */
    .bar-chart-container {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        height: 180px;
        padding-top: 24px;
        gap: 8px;
        position: relative;
    }

    .bar-group-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        flex: 1;
    }

    .bar-pair {
        display: flex;
        align-items: flex-end;
        gap: 4px;
        height: 140px;
    }

    .bar-single-peach {
        width: 10px;
        border-radius: 6px 6px 0 0;
        background: #fcd5ce;
    }

    .bar-single-mint {
        width: 10px;
        border-radius: 6px 6px 0 0;
        background: #bbf7d0;
    }

    .bar-month-label {
        font-size: 0.7rem;
        color: #a1a1aa;
    }

    /* Floating Tooltip Bubble matching byutie */
    .floating-tooltip-pill {
        position: absolute;
        top: 10px;
        right: 48%;
        background: #d1fae5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.15);
        z-index: 5;
    }

    /* ── TABLE ROW (Undangan Aktif) ──────────────────────────────── */
    .dash-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .dash-table th {
        text-align: left;
        color: #a1a1aa;
        font-weight: 500;
        padding: 0 0 14px;
        font-size: 0.75rem;
    }

    .dash-table td {
        padding: 12px 0;
        border-top: 1px solid #f6f1ee;
        vertical-align: middle;
    }

    .inv-name-title {
        font-weight: 600;
        color: #18181b;
        font-size: 0.85rem;
    }

    .inv-meta-sub {
        font-size: 0.72rem;
        color: #71717a;
    }

    /* ── POPULAR TEMPLATES LIST ───────────────────────────────────── */
    .popular-tpl-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .popular-tpl-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tpl-rank-box {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #fde8e3;
        color: #ea580c;
        display: grid;
        place-items: center;
        font-weight: 700;
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    .tpl-info-col {
        flex: 1;
        min-width: 0;
    }

    .tpl-name-text {
        font-size: 0.84rem;
        font-weight: 600;
        color: #18181b;
    }

    .tpl-rating-row {
        font-size: 0.7rem;
        color: #71717a;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 1px;
    }

    /* ── RIGHT COLUMN: CALENDAR WIDGET ───────────────────────────── */
    .calendar-card {
        padding: 22px;
    }

    .cal-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .cal-month-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #18181b;
    }

    .cal-arrows {
        display: flex;
        gap: 6px;
    }

    .cal-arrow-btn {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #fbf7f5;
        border: 1px solid #f0e6e2;
        color: #71717a;
        display: grid;
        place-items: center;
        cursor: pointer;
    }

    .cal-weekdays {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        text-align: center;
        font-size: 0.7rem;
        color: #a1a1aa;
        margin-bottom: 10px;
    }

    .cal-days-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
        text-align: center;
    }

    .cal-day-cell {
        aspect-ratio: 1;
        display: grid;
        place-items: center;
        font-size: 0.75rem;
        color: #3f3f46;
        border-radius: 50%;
        cursor: default;
    }

    .cal-day-muted {
        color: #d4d4d8;
    }

    .cal-day-active {
        background: #fcd5ce;
        color: #991b1b;
        font-weight: 700;
    }

    /* ── RIGHT COLUMN: AGENDA ACARA ──────────────────────────────── */
    .agenda-item-card {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f6f1ee;
    }

    .agenda-item-card:last-child {
        border-bottom: none;
    }

    .agenda-check-box {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        background: #d1fae5;
        color: #059669;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .agenda-content-col {
        flex: 1;
        min-width: 0;
    }

    .agenda-title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .agenda-event-name {
        font-size: 0.83rem;
        font-weight: 600;
        color: #18181b;
    }

    .agenda-room-pill {
        font-size: 0.68rem;
        padding: 1px 7px;
        border-radius: 9999px;
        background: #fde8e3;
        color: #ea580c;
        font-weight: 600;
    }

    .agenda-sub-detail {
        font-size: 0.72rem;
        color: #71717a;
        margin-top: 2px;
    }

    /* ── MULTI-INVITATION CARDS (1 Akun Banyak Undangan) ──────────── */
    .invitation-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
        gap: 16px;
    }

    .invitation-dash-card {
        background: #faf7f5;
        border: 1px solid #f1ece9;
        border-radius: 18px;
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
    }

    .invitation-dash-card:hover {
        background: #ffffff;
        transform: translateY(-2px);
        border-color: #cbd5e1;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
    }

    .inv-dash-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .inv-dash-title {
        font-size: 0.96rem;
        font-weight: 700;
        color: #18181b;
        line-height: 1.3;
        margin-bottom: 6px;
    }

    .inv-dash-badges {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .inv-tpl-pill {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 9999px;
        background: #e0f2fe;
        color: #0369a1;
    }

    .inv-url-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        border: 1px dashed #e4dcd7;
        border-radius: 10px;
        padding: 6px 10px;
        font-size: 0.74rem;
        color: #71717a;
    }

    .inv-stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        background: #ffffff;
        border: 1px solid #f1ece9;
        border-radius: 12px;
        padding: 10px 8px;
        text-align: center;
    }

    .inv-stat-num {
        font-size: 1.05rem;
        font-weight: 700;
        color: #18181b;
        line-height: 1.1;
    }

    .inv-stat-lbl {
        font-size: 0.67rem;
        font-weight: 500;
        color: #a1a1aa;
        margin-top: 2px;
    }

    .inv-dash-footer {
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>

<div class="dashboard-layout-grid">
    {{-- ── LEFT & CENTER WORKSPACE ────────────────────────────────────── --}}
    <div class="dashboard-main-col">
        {{-- Row 1: Four Pastel Stat Cards (Realtime) --}}
        <div class="stat-cards-row">
            {{-- Card 1: Saldo Dompet (Peach) --}}
            <div class="pastel-metric-card card-bg-peach">
                <svg class="metric-faint-sparkle" viewBox="0 0 24 24" width="48" height="48">
                    <path d="M12 0L14.4 9.6L24 12L14.4 14.4L12 24L9.6 14.4L0 12L9.6 9.6L12 0Z" fill="#ea580c"/>
                </svg>
                <div class="metric-top-row">
                    <div class="metric-icon-circle">
                        <i data-lucide="wallet" style="width: 16px; height: 16px;"></i>
                    </div>
                    <span class="metric-label-title">Saldo Dompet</span>
                </div>
                <div>
                    <div class="metric-big-value">Rp {{ number_format($wallet?->balance ?? 0, 0, ',', '.') }}</div>
                    <a href="{{ route('customer.wallet.topup') }}" class="metric-quick-link">+ Top-Up Saldo →</a>
                </div>
            </div>

            {{-- Card 2: Total Undangan (Mint) --}}
            <div class="pastel-metric-card card-bg-mint">
                <svg class="metric-faint-sparkle" viewBox="0 0 24 24" width="48" height="48">
                    <path d="M12 0L14.4 9.6L24 12L14.4 14.4L12 24L9.6 14.4L0 12L9.6 9.6L12 0Z" fill="#059669"/>
                </svg>
                <div class="metric-top-row">
                    <div class="metric-icon-circle">
                        <i data-lucide="mail" style="width: 16px; height: 16px;"></i>
                    </div>
                    <span class="metric-label-title">Total Undangan</span>
                </div>
                <div>
                    <div class="metric-big-value">{{ $totalInvitations }}</div>
                    <span style="font-size: 0.72rem; color: #047857; font-weight: 600;">
                        {{ $activeInvitations }} Aktif • {{ $draftInvitations }} Draft
                    </span>
                </div>
            </div>

            {{-- Card 3: Konfirmasi Hadir / RSVP (Mint) --}}
            <div class="pastel-metric-card card-bg-mint">
                <svg class="metric-faint-sparkle" viewBox="0 0 24 24" width="48" height="48">
                    <path d="M12 0L14.4 9.6L24 12L14.4 14.4L12 24L9.6 14.4L0 12L9.6 9.6L12 0Z" fill="#059669"/>
                </svg>
                <div class="metric-top-row">
                    <div class="metric-icon-circle">
                        <i data-lucide="calendar-check-2" style="width: 16px; height: 16px;"></i>
                    </div>
                    <span class="metric-label-title">Konfirmasi Hadir (RSVP)</span>
                </div>
                <div>
                    <div class="metric-big-value">{{ $attendingRsvps }}</div>
                    <span style="font-size: 0.72rem; color: #047857; font-weight: 500;">
                        dari {{ $totalGuests }} Total Tamu
                    </span>
                </div>
            </div>

            {{-- Card 4: Ucapan & Doa Restu (Peach) --}}
            <div class="pastel-metric-card card-bg-peach">
                <svg class="metric-faint-sparkle" viewBox="0 0 24 24" width="48" height="48">
                    <path d="M12 0L14.4 9.6L24 12L14.4 14.4L12 24L9.6 14.4L0 12L9.6 9.6L12 0Z" fill="#ea580c"/>
                </svg>
                <div class="metric-top-row">
                    <div class="metric-icon-circle">
                        <i data-lucide="heart" style="width: 16px; height: 16px;"></i>
                    </div>
                    <span class="metric-label-title">Ucapan & Doa Restu</span>
                </div>
                <div>
                    <div class="metric-big-value">{{ $totalWishes }}</div>
                    <span style="font-size: 0.72rem; color: #c2410c; font-weight: 500;">Doa Diterima</span>
                </div>
            </div>
        </div>

        {{-- Row 2: Undangan Saya (Dedicated Multi-Invitation Section) --}}
        <div class="dash-white-card">
            <div class="dash-card-header" style="flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 class="dash-card-title">Undangan Saya</h2>
                    <p style="font-size: 0.78rem; color: #71717a; margin-top: 3px;">
                        Kelola seluruh undangan pernikahan digital pada akun Anda ({{ $totalInvitations }} Undangan).
                    </p>
                </div>
                <div style="display: flex; gap: 8px; align-items: center;">
                    <a href="{{ route('customer.invitations.create') }}" class="btn btn-mint btn-sm" style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                        <i data-lucide="sparkles" style="width: 14px; height: 14px;"></i>
                        <span>+ Beli Template Baru</span>
                    </a>
                    @if($totalInvitations > 0)
                    <a href="{{ route('customer.invitations.index') }}" class="pill-dropdown-btn" style="text-decoration: none;">
                        Lihat Semua ({{ $totalInvitations }})
                    </a>
                    @endif
                </div>
            </div>

            @if($myInvitations->isEmpty())
                <div style="text-align: center; padding: 48px 20px; background: #faf7f5; border-radius: 18px; border: 1px dashed #e4dcd7;">
                    <div style="font-size: 2.5rem; margin-bottom: 12px; opacity: 0.5;">💌</div>
                    <h3 style="font-size: 1.05rem; font-weight: 700; color: #18181b; margin-bottom: 6px;">Belum Ada Undangan</h3>
                    <p style="font-size: 0.82rem; color: #71717a; max-width: 420px; margin: 0 auto 18px;">
                        Akun Anda belum memiliki undangan aktif. Pilih template favorit dan mulai buat undangan digital pertama Anda.
                    </p>
                    <a href="{{ route('customer.invitations.create') }}" class="btn btn-mint" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                        <i data-lucide="sparkles" style="width: 16px; height: 16px;"></i>
                        Pilih Template & Buat Undangan
                    </a>
                </div>
            @else
                <div class="invitation-cards-grid">
                    @foreach($myInvitations as $inv)
                    <div class="invitation-dash-card" style="padding: 0; overflow: hidden;">
                        {{-- Cover Thumbnail Header --}}
                        <div style="height: 120px; position: relative; overflow: hidden; background: #18181b;">
                            <img src="{{ $inv->cover_url }}"
                                 alt="{{ $inv->title }}"
                                 style="width: 100%; height: 100%; object-fit: cover; object-position: center; transition: transform 0.3s ease;"
                                 onerror="this.onerror=null; this.src='{{ asset('templates/asmaraloka/prewedding-desktop.jpg') }}';"
                                 onmouseover="this.style.transform='scale(1.05)'"
                                 onmouseout="this.style.transform='scale(1)'">
                            <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.6) 100%); pointer-events: none;"></div>
                            <span class="inv-tpl-pill" style="position: absolute; bottom: 8px; left: 10px; z-index: 2; background: rgba(255,255,255,0.92); backdrop-filter: blur(4px);">
                                {{ $inv->template->name }}
                            </span>
                            <span class="inv-status status-{{ $inv->isExpired() ? 'expired' : $inv->status }}"
                                  style="position: absolute; top: 8px; right: 8px; z-index: 2;">
                                {{ $inv->isExpired() ? 'Expired' : ucfirst($inv->status) }}
                            </span>
                        </div>

                        <div style="padding: 0 18px 18px; display: flex; flex-direction: column; justify-content: space-between; flex: 1; gap: 14px;">
                            <div>
                                <div class="inv-dash-header">
                                    <div>
                                        <h3 class="inv-dash-title">{{ $inv->title }}</h3>
                                    </div>
                                </div>

                            {{-- Public URL & Expiry Info --}}
                            <div style="margin-top: 12px; display: flex; flex-direction: column; gap: 6px;">
                                <div class="inv-url-bar">
                                    <span style="font-family: monospace; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 200px;">
                                        /u/{{ $inv->slug }}
                                    </span>
                                    <button type="button"
                                            onclick="copyInvitationLink('{{ route('invitation.public', $inv->slug) }}', this)"
                                            class="btn btn-ghost btn-sm"
                                            style="padding: 2px 8px; font-size: 0.68rem; height: auto;"
                                            title="Salin tautan undangan">
                                        <i data-lucide="copy" style="width: 12px; height: 12px;"></i>
                                        <span>Salin</span>
                                    </button>
                                </div>

                                <div style="font-size: 0.72rem; color: #71717a; display: flex; align-items: center; gap: 5px;">
                                    @if($inv->isExpired())
                                        <span style="color: #ef4444; font-weight: 600;">
                                            ● Kedaluwarsa sejak {{ $inv->expires_at->translatedFormat('d M Y') }}
                                        </span>
                                    @elseif($inv->expires_at)
                                        <span style="color: #047857; font-weight: 500;">
                                            ● Aktif s.d {{ $inv->expires_at->translatedFormat('d M Y') }} ({{ $inv->remainingDays() }} hari)
                                        </span>
                                    @else
                                        <span style="color: #64748b; font-weight: 500;">
                                            ● Draft — Belum dipublikasikan
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div>
                            {{-- Relational Stats --}}
                            <div class="inv-stats-row">
                                <div>
                                    <div class="inv-stat-num">{{ $inv->guests_count ?? 0 }}</div>
                                    <div class="inv-stat-lbl">Tamu</div>
                                </div>
                                <div>
                                    <div class="inv-stat-num">{{ $inv->rsvps_count ?? 0 }}</div>
                                    <div class="inv-stat-lbl">RSVP Hadir</div>
                                </div>
                                <div>
                                    <div class="inv-stat-num">{{ $inv->wishes_count ?? 0 }}</div>
                                    <div class="inv-stat-lbl">Ucapan</div>
                                </div>
                            </div>

                            {{-- Card Action Footer --}}
                            <div class="inv-dash-footer" style="margin-top: 14px;">
                                <a href="{{ route('customer.invitations.show', $inv) }}" class="btn btn-mint btn-sm" style="flex: 1; justify-content: center; text-decoration: none;">
                                    <i data-lucide="settings" style="width: 13px; height: 13px;"></i>
                                    Kelola Undangan
                                </a>
                                @if($inv->status === 'published' && !$inv->isExpired())
                                <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank" class="btn btn-ghost btn-sm" title="Buka Halaman Publik">
                                    <i data-lucide="external-link" style="width: 14px; height: 14px;"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Row 3: Ringkasan Tamu (Realtime) + Template Rekomendasi --}}
        <div class="dash-row-grid">
            {{-- Guest Summary Card (Realtime) --}}
            <div class="dash-white-card">
                <div class="dash-card-header">
                    <div>
                        <h2 class="dash-card-title">Ringkasan Tamu & RSVP</h2>
                        <div style="font-size: 0.72rem; color: #a1a1aa; margin-top: 2px;">Akumulasi Seluruh Undangan</div>
                    </div>
                    <div class="pill-dropdown-btn">
                        Realtime ▾
                    </div>
                </div>

                @php
                    $pctHadir = $totalGuests > 0 ? round(($attendingRsvps / $totalGuests) * 100) : 0;
                    $pctDeclined = $totalGuests > 0 ? round(($declinedRsvps / $totalGuests) * 100) : 0;
                    $pctPending = $totalGuests > 0 ? max(0, 100 - $pctHadir - $pctDeclined) : 0;
                @endphp

                <div style="text-align: center; margin: 10px 0 16px;">
                    <div style="font-size: 0.75rem; color: #71717a; font-weight: 500;">Total Tamu Terdaftar</div>
                    <div style="font-size: 1.85rem; font-weight: 800; color: #18181b; letter-spacing: -0.02em;">
                        {{ number_format($totalGuests, 0, ',', '.') }} <span style="font-size: 0.95rem; font-weight: 500; color: #71717a;">Tamu</span>
                    </div>
                </div>

                {{-- Proportional Progress Bar --}}
                <div style="height: 12px; width: 100%; border-radius: 9999px; background: #f4edea; overflow: hidden; display: flex; margin-bottom: 20px;">
                    @if($totalGuests > 0)
                        @if($pctHadir > 0)
                            <div style="width: {{ $pctHadir }}%; background: #10b981;" title="Hadir: {{ $attendingRsvps }} ({{ $pctHadir }}%)"></div>
                        @endif
                        @if($pctPending > 0)
                            <div style="width: {{ $pctPending }}%; background: #f59e0b;" title="Belum Konfirmasi: {{ $pendingGuests }} ({{ $pctPending }}%)"></div>
                        @endif
                        @if($pctDeclined > 0)
                            <div style="width: {{ $pctDeclined }}%; background: #ef4444;" title="Berhalangan: {{ $declinedRsvps }} ({{ $pctDeclined }}%)"></div>
                        @endif
                    @else
                        <div style="width: 100%; background: #e2e8f0;" title="Belum ada data tamu"></div>
                    @endif
                </div>

                {{-- Progress Pills Breakdown (Real numbers) --}}
                <div class="progress-pill-list">
                    <div class="progress-pill-item">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="pill-pct-badge pill-pct-mint">{{ $pctHadir }}%</span>
                            <span style="color: #3f3f46; font-weight: 500;">Konfirmasi Hadir</span>
                        </div>
                        <span style="font-weight: 700; color: #18181b;">{{ $attendingRsvps }}</span>
                    </div>
                    <div class="progress-pill-item">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="pill-pct-badge pill-pct-peach" style="background: #fef3c7; color: #b45309;">{{ $pctPending }}%</span>
                            <span style="color: #3f3f46; font-weight: 500;">Belum Konfirmasi</span>
                        </div>
                        <span style="font-weight: 700; color: #18181b;">{{ $pendingGuests }}</span>
                    </div>
                    <div class="progress-pill-item">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="pill-pct-badge pill-pct-gray" style="background: #fee2e2; color: #b91c1c;">{{ $pctDeclined }}%</span>
                            <span style="color: #3f3f46; font-weight: 500;">Berhalangan Hadir</span>
                        </div>
                        <span style="font-weight: 700; color: #18181b;">{{ $declinedRsvps }}</span>
                    </div>
                </div>
            </div>

            {{-- Popular Templates Ranked Card --}}
            <div class="dash-white-card">
                <div class="dash-card-header">
                    <div>
                        <h2 class="dash-card-title">Koleksi Template Pilihan</h2>
                        <div style="font-size: 0.72rem; color: #a1a1aa; margin-top: 2px;">Desain Eksklusif Siap Pakai</div>
                    </div>
                    <a href="{{ route('customer.invitations.create') }}" class="pill-dropdown-btn" style="text-decoration: none;">
                        Semua Template
                    </a>
                </div>

                <div class="popular-tpl-list">
                    @forelse($popularTemplates as $index => $tpl)
                    <div class="popular-tpl-item">
                        <div class="tpl-rank-box" style="{{ $index === 0 ? '' : ($index === 1 ? 'background: #e0f8ef; color: #047857;' : 'background: #f1f5f9; color: #475569;') }}">
                            #{{ $index + 1 }}
                        </div>
                        <div class="tpl-info-col">
                            <div class="tpl-name-text">{{ $tpl->name }}</div>
                            <div class="tpl-rating-row">
                                <span style="color: #f59e0b;">★ 4.9</span> • Rp {{ number_format($tpl->price, 0, ',', '.') }}
                            </div>
                        </div>
                        <div style="display: flex; gap: 6px;">
                            <a href="{{ route('template.demo', $tpl->slug) }}" target="_blank" class="btn btn-ghost btn-sm" style="padding: 4px 10px; text-decoration: none;">Demo</a>
                            <a href="{{ route('customer.invitations.create') }}" class="btn btn-mint btn-sm" style="padding: 4px 10px; text-decoration: none;">Pilih</a>
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; color: #a1a1aa; font-size: 0.8rem; padding: 20px 0;">
                        Belum ada template tersedia.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ── RIGHT UTILITY COLUMN (Calendar + Schedule) ─────────────────── --}}
    <div class="dashboard-right-col">
        {{-- Calendar Widget Card --}}
        <div class="dash-white-card calendar-card">
            <div class="cal-header-row">
                <div class="cal-month-title">{{ now()->translatedFormat('F Y') }}</div>
                <div class="cal-arrows">
                    <button type="button" class="cal-arrow-btn" aria-label="Bulan sebelumnya">‹</button>
                    <button type="button" class="cal-arrow-btn" aria-label="Bulan berikutnya">›</button>
                </div>
            </div>

            <div class="cal-weekdays">
                <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
            </div>

            <div class="cal-days-grid">
                {{-- Calendar Cells (current month highlighting today) --}}
                @php
                    $startOfMonth = now()->startOfMonth();
                    $daysInMonth = now()->daysInMonth;
                    $dayOfWeek = $startOfMonth->dayOfWeek; // 0 (Sun) to 6 (Sat)
                    $todayDay = now()->day;
                @endphp

                {{-- Padding before first day of month --}}
                @for($p = 0; $p < $dayOfWeek; $p++)
                    <span class="cal-day-cell cal-day-muted">{{ $startOfMonth->copy()->subDays($dayOfWeek - $p)->day }}</span>
                @endfor

                {{-- Days of current month --}}
                @for($d = 1; $d <= $daysInMonth; $d++)
                    <span class="cal-day-cell {{ $d === $todayDay ? 'cal-day-active' : '' }}">{{ $d }}</span>
                @endfor
            </div>
        </div>

        {{-- Agenda Acara / Schedules Card (Real data from user's invitations) --}}
        <div class="dash-white-card">
            <div class="dash-card-header">
                <div>
                    <h2 class="dash-card-title">Agenda Acara</h2>
                    <div style="font-size: 0.72rem; color: #a1a1aa; margin-top: 2px;">Jadwal Acara Undangan</div>
                </div>
                <a href="{{ route('customer.invitations.index') }}" class="cal-arrow-btn" style="text-decoration: none;" title="Kelola Undangan">+</a>
            </div>

            <div>
                @forelse($upcomingEvents as $evt)
                <div class="agenda-item-card">
                    <div class="agenda-check-box">
                        <i data-lucide="calendar" style="width: 14px; height: 14px;"></i>
                    </div>
                    <div class="agenda-content-col">
                        <div class="agenda-title-row">
                            <span class="agenda-event-name">{{ $evt->name }}</span>
                            @if($evt->invitation)
                            <span class="agenda-room-pill" title="{{ $evt->invitation->title }}">{{ Str::limit($evt->invitation->title ?? '', 12) }}</span>
                            @endif
                        </div>
                        <div class="agenda-sub-detail">
                            {{ $evt->event_date?->translatedFormat('d M Y') ?? '—' }} • {{ $evt->start_time ? substr($evt->start_time, 0, 5) . ' WIB' : '' }} • {{ Str::limit($evt->venue_name ?? '', 22) }}
                        </div>
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 24px 10px; color: #a1a1aa; font-size: 0.8rem;">
                    Belum ada jadwal acara yang ditambahkan.
                </div>
                @endforelse
            </div>

            <div style="margin-top: 18px;">
                <a href="{{ route('customer.invitations.index') }}" class="btn btn-mint" style="width: 100%; text-decoration: none; justify-content: center;">
                    Kelola Semua Undangan
                </a>
            </div>
        </div>
        {{-- "Aktivitas Terbaru" card is deliberately REMOVED as requested --}}
    </div>
</div>

<script>
function copyInvitationLink(url, btnElement) {
    if (!navigator.clipboard) {
        prompt('Salin link undangan ini:', url);
        return;
    }
    navigator.clipboard.writeText(url).then(function() {
        const originalHtml = btnElement.innerHTML;
        btnElement.innerHTML = '<i data-lucide="check" style="width: 12px; height: 12px;"></i> <span>Tersalin</span>';
        btnElement.style.color = '#047857';
        btnElement.style.borderColor = '#10b981';
        if (window.lucide) lucide.createIcons();
        setTimeout(function() {
            btnElement.innerHTML = originalHtml;
            btnElement.style.color = '';
            btnElement.style.borderColor = '';
            if (window.lucide) lucide.createIcons();
        }, 2200);
    }).catch(function() {
        prompt('Salin link undangan ini:', url);
    });
}
</script>
@endsection
