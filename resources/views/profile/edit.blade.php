@php
    $layout = (auth()->check() && auth()->user()->role === 'admin') ? 'layouts.admin' : 'layouts.customer';
@endphp

@extends($layout)

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<style>
    /* ── PROFILE CONTAINER & GRID ────────────────────────────────────────── */
    .profile-container {
        display: flex;
        flex-direction: column;
        gap: 24px;
        max-width: 1280px;
        margin: 0 auto;
    }

    /* ── PROFILE HERO CARD ──────────────────────────────────────────────── */
    .profile-hero-card {
        background: linear-gradient(135deg, #ffffff 0%, #faf8f7 100%);
        border: 1px solid var(--border-card, #f0ebe8);
        border-radius: var(--radius-card, 20px);
        padding: 28px 32px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        position: relative;
        overflow: hidden;
    }

    .profile-hero-card::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(210, 244, 234, 0.5) 0%, rgba(255, 255, 255, 0) 70%);
        pointer-events: none;
        border-radius: 50%;
    }

    .profile-hero-left {
        display: flex;
        align-items: center;
        gap: 20px;
        min-width: 0;
    }

    .profile-avatar-circle-lg {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fcd5ce 0%, #faede8 100%);
        border: 3px solid #ffffff;
        box-shadow: 0 4px 16px rgba(248, 113, 113, 0.2);
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 1.6rem;
        color: #991b1b;
        flex-shrink: 0;
        letter-spacing: -0.02em;
    }

    .profile-hero-details {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .profile-hero-name {
        font-size: 1.55rem;
        font-weight: 800;
        color: var(--text-heading, #18181b);
        letter-spacing: -0.025em;
        line-height: 1.2;
    }

    .profile-hero-meta {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .profile-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 9999px;
    }

    .profile-badge-pill.mint {
        background: var(--mint-soft, #e1f8f0);
        color: var(--mint-dark, #065f46);
        border: 1px solid rgba(5, 150, 105, 0.15);
    }

    .profile-badge-pill.peach {
        background: var(--peach-soft, #fef2ee);
        color: var(--peach-dark, #991b1b);
        border: 1px solid rgba(248, 113, 113, 0.15);
    }

    .profile-hero-joined {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.78rem;
        color: var(--text-muted, #71717a);
    }

    .profile-hero-joined i, .profile-hero-joined svg {
        width: 14px;
        height: 14px;
    }

    /* Hero Quick Stats */
    .profile-hero-stats {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .profile-stat-box {
        background: #ffffff;
        border: 1px solid var(--border-subtle, #f3ece9);
        border-radius: 16px;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .profile-stat-icon-wrap {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .profile-stat-icon-wrap.mint {
        background: var(--mint-light, #d2f4ea);
        color: var(--mint-deep, #059669);
    }

    .profile-stat-icon-wrap.peach {
        background: var(--peach-light, #fdece7);
        color: #ea580c;
    }

    .profile-stat-label {
        font-size: 0.72rem;
        color: var(--text-muted, #71717a);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .profile-stat-val {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--text-heading, #18181b);
        line-height: 1.1;
    }

    /* ── TWO-COLUMN FORMS GRID ───────────────────────────────────────── */
    .profile-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    @media (max-width: 960px) {
        .profile-grid-2 {
            grid-template-columns: 1fr;
        }
        .profile-hero-card {
            padding: 22px;
        }
        .profile-hero-left {
            width: 100%;
        }
        .profile-hero-stats {
            width: 100%;
        }
        .profile-stat-box {
            flex: 1;
            min-width: 140px;
        }
    }

    /* ── SECTION CARDS ───────────────────────────────────────────────── */
    .profile-section-card {
        background: #ffffff;
        border: 1px solid var(--border-card, #f0ebe8);
        border-radius: var(--radius-card, 20px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .profile-card-header {
        padding: 22px 26px;
        border-bottom: 1px solid var(--border-subtle, #f3ece9);
        background: #ffffff;
    }

    .profile-card-header-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .profile-header-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .profile-header-icon-box.mint {
        background: var(--mint-soft, #e1f8f0);
        color: var(--mint-dark, #065f46);
    }

    .profile-header-icon-box.peach {
        background: var(--peach-soft, #fef2ee);
        color: var(--peach-dark, #991b1b);
    }

    .profile-header-icon-box i, .profile-header-icon-box svg {
        width: 20px;
        height: 20px;
    }

    .profile-card-heading {
        font-size: 1.08rem;
        font-weight: 700;
        color: var(--text-heading, #18181b);
        letter-spacing: -0.015em;
        line-height: 1.2;
    }

    .profile-card-subheading {
        font-size: 0.78rem;
        color: var(--text-muted, #71717a);
        margin-top: 3px;
    }

    .profile-card-body {
        padding: 26px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    /* ── FORM ELEMENTS ──────────────────────────────────────────────── */
    .profile-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
        flex: 1;
    }

    .profile-form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .profile-form-label {
        font-size: 0.81rem;
        font-weight: 600;
        color: var(--text-body, #3f3f46);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .required-star {
        color: #ef4444;
        font-weight: 700;
    }

    .profile-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .profile-input-icon {
        position: absolute;
        left: 14px;
        color: #a1a1aa;
        display: flex;
        align-items: center;
        pointer-events: none;
    }

    .profile-input-icon i, .profile-input-icon svg {
        width: 17px;
        height: 17px;
    }

    .profile-input {
        width: 100%;
        background: #faf8f7;
        border: 1px solid #ebdcd5;
        border-radius: 12px;
        padding: 10px 14px 10px 42px;
        font-family: inherit;
        font-size: 0.86rem;
        color: var(--text-heading, #18181b);
        transition: all 0.2s ease;
        outline: none;
    }

    .profile-input:focus {
        background: #ffffff;
        border-color: var(--mint-deep, #059669);
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
    }

    .profile-input.is-invalid {
        border-color: #ef4444;
        background: #fff8f8;
    }

    .profile-field-hint {
        font-size: 0.72rem;
        color: var(--text-muted, #71717a);
        margin-top: 2px;
    }

    .profile-field-error {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.74rem;
        color: #ef4444;
        font-weight: 500;
        margin-top: 3px;
    }

    .profile-field-error i, .profile-field-error svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
    }

    .profile-badges-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .profile-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 0.76rem;
        font-weight: 600;
    }

    .profile-tag.role {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }

    .profile-tag.status-active {
        background: var(--mint-soft, #e1f8f0);
        color: var(--mint-dark, #065f46);
        border: 1px solid rgba(5, 150, 105, 0.2);
    }

    .profile-tag.status-suspended {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fee2e2;
    }

    .profile-tag i, .profile-tag svg {
        width: 14px;
        height: 14px;
    }

    /* Verification Notice */
    .profile-unverified-notice {
        margin-top: 8px;
        padding: 10px 14px;
        background: #fffbeb;
        border: 1px solid #fef3c7;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .profile-unverified-notice .notice-text {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.76rem;
        color: #b45309;
        font-weight: 500;
    }

    .btn-resend-verification {
        background: transparent;
        border: none;
        color: #b45309;
        font-size: 0.74rem;
        font-weight: 700;
        text-decoration: underline;
        cursor: pointer;
        padding: 0;
    }

    .profile-verification-success {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        font-size: 0.75rem;
        color: #065f46;
        font-weight: 600;
    }

    /* Form Actions */
    .profile-form-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid var(--border-subtle, #f3ece9);
        flex-wrap: wrap;
    }

    .btn-profile-primary {
        background: var(--mint-deep, #059669);
        color: #ffffff;
        padding: 10px 22px;
        border-radius: var(--radius-pill, 9999px);
        font-family: inherit;
        font-size: 0.84rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .btn-profile-primary:hover {
        background: var(--mint-dark, #065f46);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
    }

    .btn-profile-primary i, .btn-profile-primary svg {
        width: 16px;
        height: 16px;
    }

    .profile-action-feedback {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: var(--radius-pill, 9999px);
    }

    .profile-action-feedback.success {
        background: var(--mint-soft, #e1f8f0);
        color: var(--mint-dark, #065f46);
        border: 1px solid rgba(5, 150, 105, 0.2);
    }

    .profile-action-feedback i, .profile-action-feedback svg {
        width: 14px;
        height: 14px;
    }

    /* ── DANGER ZONE CARD ────────────────────────────────────────────── */
    .profile-danger-card {
        background: linear-gradient(135deg, #fffaf9 0%, #ffffff 100%);
        border: 1px solid #fee2e2;
        border-radius: var(--radius-card, 20px);
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    .profile-danger-body {
        padding: 24px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .profile-danger-content {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        max-width: 760px;
    }

    .profile-danger-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #fee2e2;
        color: #dc2626;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .profile-danger-icon-box i, .profile-danger-icon-box svg {
        width: 20px;
        height: 20px;
    }

    .profile-danger-title {
        font-size: 1rem;
        font-weight: 700;
        color: #991b1b;
        letter-spacing: -0.01em;
    }

    .profile-danger-desc {
        font-size: 0.8rem;
        color: var(--text-muted, #71717a);
        line-height: 1.45;
        margin-top: 4px;
    }

    .btn-danger-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: var(--radius-pill, 9999px);
        background: #ffffff;
        color: #dc2626;
        border: 1px solid #fca5a5;
        font-family: inherit;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-danger-outline:hover {
        background: #fee2e2;
        border-color: #f87171;
        color: #991b1b;
    }

    .btn-danger-outline i, .btn-danger-outline svg {
        width: 15px;
        height: 15px;
    }

    /* ── ALPINE MODAL ────────────────────────────────────────────────── */
    .profile-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 1050;
        background: rgba(24, 24, 27, 0.45);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .profile-modal-box {
        background: #ffffff;
        border-radius: var(--radius-card, 20px);
        width: 100%;
        max-width: 500px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.2);
        border: 1px solid var(--border-subtle, #f3ece9);
        overflow: hidden;
    }

    .profile-modal-header {
        padding: 22px 24px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        border-bottom: 1px solid var(--border-subtle, #f3ece9);
        position: relative;
    }

    .profile-modal-icon-danger {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #fee2e2;
        color: #dc2626;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .profile-modal-icon-danger i, .profile-modal-icon-danger svg {
        width: 20px;
        height: 20px;
    }

    .profile-modal-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--text-heading, #18181b);
        letter-spacing: -0.01em;
    }

    .profile-modal-subtitle {
        font-size: 0.76rem;
        color: var(--text-muted, #71717a);
        margin-top: 2px;
    }

    .profile-modal-close {
        margin-left: auto;
        background: transparent;
        border: none;
        color: #a1a1aa;
        cursor: pointer;
        padding: 4px;
        border-radius: 8px;
        display: grid;
        place-items: center;
    }

    .profile-modal-close:hover {
        background: #f4f4f5;
        color: #18181b;
    }

    .profile-modal-close i, .profile-modal-close svg {
        width: 18px;
        height: 18px;
    }

    .profile-modal-content {
        padding: 22px 24px;
    }

    .profile-modal-warning-text {
        font-size: 0.82rem;
        color: var(--text-body, #3f3f46);
        line-height: 1.5;
        background: #fff8f8;
        border: 1px solid #fee2e2;
        border-radius: 12px;
        padding: 12px 14px;
    }

    .profile-modal-footer {
        padding: 16px 24px 20px;
        background: #faf8f7;
        border-top: 1px solid var(--border-subtle, #f3ece9);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-modal-cancel {
        padding: 9px 18px;
        border-radius: var(--radius-pill, 9999px);
        background: #ffffff;
        border: 1px solid var(--border-subtle, #f3ece9);
        color: var(--text-body, #3f3f46);
        font-family: inherit;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-modal-cancel:hover {
        background: #f4f4f5;
    }

    .btn-modal-delete {
        padding: 9px 20px;
        border-radius: var(--radius-pill, 9999px);
        background: #dc2626;
        border: none;
        color: #ffffff;
        font-family: inherit;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
    }

    .btn-modal-delete:hover {
        background: #b91c1c;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(220, 38, 38, 0.35);
    }

    .btn-modal-delete i, .btn-modal-delete svg {
        width: 15px;
        height: 15px;
    }
</style>

<div class="profile-container">

    {{-- ── PROFILE HERO SUMMARY CARD ────────────────────────────────────── --}}
    <div class="profile-hero-card">
        <div class="profile-hero-left">
            <div class="profile-avatar-circle-lg">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="profile-hero-details">
                <h2 class="profile-hero-name">{{ $user->name }}</h2>
                <div class="profile-hero-meta">
                    <span class="profile-badge-pill {{ $user->role === 'admin' ? 'peach' : 'mint' }}">
                        <i data-lucide="{{ $user->role === 'admin' ? 'shield-check' : 'sparkles' }}" style="width: 12px; height: 12px;"></i>
                        {{ $user->role === 'admin' ? 'Administrator' : 'Pelanggan Gempita' }}
                    </span>

                    <span class="profile-badge-pill mint">
                        <i data-lucide="check-circle-2" style="width: 12px; height: 12px;"></i>
                        Akun Aktif
                    </span>

                    <span class="profile-hero-joined">
                        <i data-lucide="calendar"></i>
                        Bergabung {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Hero Quick Stats (For Customers) --}}
        @if($user->isCustomer())
        <div class="profile-hero-stats">
            <div class="profile-stat-box">
                <div class="profile-stat-icon-wrap mint">
                    <i data-lucide="mail" style="width: 18px; height: 18px;"></i>
                </div>
                <div>
                    <div class="profile-stat-label">Undangan</div>
                    <div class="profile-stat-val">{{ $user->invitations()->count() }}</div>
                </div>
            </div>

            <div class="profile-stat-box">
                <div class="profile-stat-icon-wrap peach">
                    <i data-lucide="wallet" style="width: 18px; height: 18px;"></i>
                </div>
                <div>
                    <div class="profile-stat-label">Saldo Dompet</div>
                    <div class="profile-stat-val">Rp {{ number_format($user->wallet?->balance ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- ── TWO-COLUMN SETTINGS FORM GRID ──────────────────────────────── --}}
    <div class="profile-grid-2">
        {{-- Left: Informasi Profil --}}
        <div>
            @include('profile.partials.update-profile-information-form')
        </div>

        {{-- Right: Keamanan & Password --}}
        <div>
            @include('profile.partials.update-password-form')
        </div>
    </div>

    {{-- ── FULL-WIDTH DANGER ZONE (HAPUS AKUN) ────────────────────────── --}}
    <div>
        @include('profile.partials.delete-user-form')
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endsection
