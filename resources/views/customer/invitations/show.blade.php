@extends('layouts.customer')
@section('title', 'Kelola Undangan: ' . $invitation->title)
@section('page-title', 'Kelola Undangan')

@section('content')
<style>
    /* ── KELOLA UNDANGAN AJAX HUB (Neo-Pastel Design) ───────────────── */
    .manage-inv-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
        background: #ffffff;
        padding: 24px;
        border-radius: 20px;
        border: 1px solid var(--border-card);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
    }

    .inv-header-title {
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--text-heading);
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .inv-header-meta {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .inv-header-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    /* ── TABS NAVIGATION (Soft Pill Bar) ────────────────────────────── */
    .module-tabs-nav {
        display: flex;
        gap: 8px;
        background: #ffffff;
        padding: 8px;
        border-radius: 16px;
        border: 1px solid var(--border-card);
        margin-bottom: 24px;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .module-tabs-nav::-webkit-scrollbar { display: none; }

    .module-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 12px;
        border: none;
        background: transparent;
        color: var(--text-muted);
        font-family: inherit;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .module-tab-btn:hover {
        background: #fbf7f5;
        color: var(--text-heading);
    }

    .module-tab-btn.active {
        background: var(--mint-light);
        color: var(--mint-dark);
    }

    .module-tab-btn i, .module-tab-btn svg {
        width: 16px;
        height: 16px;
    }

    /* ── TAB PANELS ─────────────────────────────────────────────────── */
    .tab-panel {
        display: none;
        animation: fadeIn 0.25s ease;
    }

    .tab-panel.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ── FORM ELEMENTS ──────────────────────────────────────────────── */
    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }
    @media (max-width: 768px) {
        .form-grid-2 { grid-template-columns: 1fr; }
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        color: #52525b;
        margin-bottom: 6px;
    }

    .form-control {
        width: 100%;
        background: #faf8f7;
        border: 1px solid #ebdcd5;
        border-radius: 12px;
        padding: 10px 14px;
        font-family: inherit;
        font-size: 0.85rem;
        color: var(--text-heading);
        transition: all 0.2s ease;
        outline: none;
    }

    .form-control:focus {
        background: #ffffff;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 80px;
    }

    /* ── FLOATING TOAST NOTIFICATION ────────────────────────────────── */
    .ajax-toast {
        position: fixed;
        bottom: 30px;
        right: 30px;
        padding: 14px 20px;
        border-radius: 14px;
        background: #065f46;
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 10px;
        z-index: 999;
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
    }

    .ajax-toast.show {
        transform: translateY(0);
        opacity: 1;
        pointer-events: auto;
    }

    .ajax-toast.error {
        background: #991b1b;
    }

    /* Table in lists */
    .item-list-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        border-bottom: 1px solid #f6f1ee;
        transition: background 0.15s ease;
    }
    .item-list-row:last-child { border-bottom: none; }
    .item-list-row:hover { background: #fdfaf8; }

    /* Modal dialog */
    .ajax-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(3px);
        z-index: 500;
        display: none;
        place-items: center;
        padding: 16px;
    }
    .ajax-modal-backdrop.open { display: grid; }

    .ajax-modal-box {
        background: #ffffff;
        border-radius: 24px;
        width: 100%;
        max-width: 540px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        animation: modalScale 0.2s ease;
    }

    @keyframes modalScale {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .modal-header {
        padding: 18px 24px;
        border-bottom: 1px solid #f3ece9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .modal-title { font-size: 1rem; font-weight: 700; color: var(--text-heading); }
    .modal-body { padding: 20px 24px; max-height: 80vh; overflow-y: auto; }
    .modal-footer {
        padding: 14px 24px;
        border-top: 1px solid #f3ece9;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        background: #faf8f7;
    }

    /* Modern Switch Slider for Section Visibility */
    .section-switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }
    .section-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .section-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #e4e4e7;
        transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 24px;
    }
    .section-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    .section-switch input:checked + .section-slider {
        background-color: var(--mint-dark, #0d9488);
    }
    .section-switch input:checked + .section-slider:before {
        transform: translateX(20px);
    }
</style>

{{-- Toast Alert Notification --}}
<div class="ajax-toast" id="ajaxToast">
    <i data-lucide="check-circle" id="toastIcon"></i>
    <span id="toastMsg">Berhasil disimpan!</span>
</div>

{{-- ── TOP HEADER & ACTIONS ─────────────────────────────────────────── --}}
<div class="manage-inv-header">
    <div>
        <div style="font-size: 0.75rem; color: #a1a1aa; margin-bottom: 4px;">
            <a href="{{ route('customer.invitations.index') }}" style="color: #71717a; text-decoration: none;">Undangan Saya</a>
            <span style="margin: 0 4px;">/</span>
            <span>Kelola Undangan</span>
        </div>
        <h1 class="inv-header-title">
            {{ $invitation->title }}
            <span class="inv-status status-{{ $invitation->isExpired() ? 'expired' : $invitation->status }}" id="invStatusBadge">
                {{ $invitation->isExpired() ? 'Expired' : ucfirst($invitation->status) }}
            </span>
        </h1>
        <div class="inv-header-meta">
            <span><strong>Template:</strong> {{ $invitation->template->name }}</span>
            <span>•</span>
            <span><strong>Slug:</strong> /u/{{ $invitation->slug }}</span>
            <span>•</span>
            <span><strong>Masa Aktif:</strong> {{ $invitation->remainingDays() }} hari tersisa</span>
        </div>
    </div>

    <div class="inv-header-actions">
        {{-- Link Publik Button --}}
        <a href="{{ route('invitation.public', $invitation->slug) }}" target="_blank" class="btn btn-mint">
            <i data-lucide="external-link" style="width: 14px; height: 14px;"></i>
            Lihat Undangan
        </a>

        {{-- Copy URL Button --}}
        <button type="button" class="btn btn-ghost" onclick="copyMainLink()">
            <i data-lucide="copy" style="width: 14px; height: 14px;"></i>
            Salin Link
        </button>

        {{-- Publish / Unpublish Toggle --}}
        <button type="button" class="btn btn-primary" id="btnTogglePublish" onclick="togglePublish()">
            <i data-lucide="{{ $invitation->status === 'published' ? 'eye-off' : 'globe' }}" style="width: 14px; height: 14px;"></i>
            <span id="btnPublishText">{{ $invitation->status === 'published' ? 'Jadikan Draft' : 'Publikasikan' }}</span>
        </button>
    </div>
</div>

{{-- ── TAB CONTROLS ─────────────────────────────────────────────────── --}}
<div class="module-tabs-nav">
    <button type="button" class="module-tab-btn active" onclick="switchTab('tabBasic', this)">
        <i data-lucide="settings-2"></i>
        Informasi Dasar
    </button>
    <button type="button" class="module-tab-btn" onclick="switchTab('tabCouples', this)">
        <i data-lucide="heart"></i>
        Mempelai
    </button>
    <button type="button" class="module-tab-btn" onclick="switchTab('tabEvents', this)">
        <i data-lucide="calendar"></i>
        Jadwal Acara
    </button>
    <button type="button" class="module-tab-btn" onclick="switchTab('tabStories', this)">
        <i data-lucide="book-heart"></i>
        Cerita Cinta
    </button>
    <button type="button" class="module-tab-btn" onclick="switchTab('tabGalleries', this)">
        <i data-lucide="image"></i>
        Galeri & Video
    </button>
    <button type="button" class="module-tab-btn" onclick="switchTab('tabGifts', this)">
        <i data-lucide="gift"></i>
        Tanda Kasih
    </button>
    <button type="button" class="module-tab-btn" onclick="switchTab('tabGuests', this)">
        <i data-lucide="users"></i>
        Daftar Tamu
    </button>
    <button type="button" class="module-tab-btn" onclick="switchTab('tabWishes', this)">
        <i data-lucide="message-square"></i>
        Buku Doa & RSVP
    </button>
</div>

{{-- ── TAB 1: INFORMASI DASAR ───────────────────────────────────────── --}}
<div class="tab-panel active" id="tabBasic">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Informasi Dasar & Video Undangan</span>
            <span style="font-size: 0.72rem; color: #a1a1aa;">Perubahan langsung tersimpan dengan AJAX</span>
        </div>
        <div class="card-body">
            <form id="formBasicInfo" onsubmit="saveBasicInfo(event)">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Judul Undangan *</label>
                        <input type="text" name="title" class="form-control" value="{{ $invitation->title }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Custom Slug (URL: /u/...) *</label>
                        <input type="text" name="slug" class="form-control" value="{{ $invitation->slug }}" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Judul Ayat / Kutipan</label>
                        <input type="text" name="quote_title" class="form-control" value="{{ $invitation->quote_title }}" placeholder="Contoh: QS. Ar-Rum: 21">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sumber Kutipan</label>
                        <input type="text" name="quote_source" class="form-control" value="{{ $invitation->quote_source }}" placeholder="Contoh: Al-Qur'an">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Teks Kutipan / Doa</label>
                    <textarea name="quote_content" class="form-control" rows="3" placeholder="Dan di antara tanda-tanda kebesaran-Nya...">{{ $invitation->quote_content }}</textarea>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">URL Musik Latar (Audio MP3)</label>
                        <input type="url" name="music_url" class="form-control" value="{{ $invitation->music_url }}" placeholder="https://...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">URL YouTube Prewedding Video</label>
                        <input type="url" name="prewedding_video_url" class="form-control"
                               value="{{ $invitation->custom_config['prewedding_video_url'] ?? '' }}" placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">URL YouTube Siaran Langsung (Live Stream)</label>
                        <input type="url" name="livestream_url" class="form-control"
                               value="{{ $invitation->custom_config['livestream_url'] ?? '' }}" placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">URL YouTube Video Lainnya / Highlight</label>
                        <input type="url" name="highlight_video_url" class="form-control"
                               value="{{ $invitation->custom_config['highlight_video_url'] ?? '' }}" placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; margin-top: 10px;">
                    <button type="submit" class="btn btn-primary" id="btnSaveBasic">
                        <i data-lucide="check"></i>
                        Simpan Informasi Dasar
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Card: Pengaturan Visibilitas Section (Show / Hide) --}}
    <div class="card" style="margin-top: 24px;">
        <div class="card-header">
            <div>
                <span class="card-title">Visibilitas Section (Show / Hide)</span>
                <p style="font-size: 0.75rem; color: #71717a; margin-top: 2px;">
                    Aktifkan atau sembunyikan section sesuai kebutuhan konten undangan Anda.
                </p>
            </div>
            <span style="font-size: 0.72rem; color: #10b981; font-weight: 600; display: flex; align-items: center; gap: 4px;">
                <i data-lucide="zap" style="width: 12px; height: 12px;"></i> Otomatis Tersimpan
            </span>
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                @php
                    $sectionItems = [
                        ['key' => 'quote', 'label' => 'Kutipan / Doa Suci', 'desc' => 'Teks ayat suci dan kutipan pembuka', 'icon' => 'quote'],
                        ['key' => 'countdown', 'label' => 'Hitung Mundur (Countdown)', 'desc' => 'Timer hari H acara utama', 'icon' => 'clock'],
                        ['key' => 'love_story', 'label' => 'Kisah Cinta (Our Story)', 'desc' => 'Timeline perjalanan kisah cinta', 'icon' => 'book-heart'],
                        ['key' => 'gallery', 'label' => 'Galeri Foto & Video', 'desc' => 'Album foto & video prewedding', 'icon' => 'image'],
                        ['key' => 'gift', 'label' => 'Tanda Kasih (Amplop Digital)', 'desc' => 'Rekening bank & kirim kado fisik', 'icon' => 'gift'],
                        ['key' => 'rsvp', 'label' => 'Formulir RSVP Kehadiran', 'desc' => 'Konfirmasi kehadiran dari tamu', 'icon' => 'check-circle'],
                        ['key' => 'wishes', 'label' => 'Buku Doa & Ucapan', 'desc' => 'Kolom ucapan selamat & doa restu', 'icon' => 'message-square'],
                        ['key' => 'livestream', 'label' => 'Siaran Langsung (Live)', 'desc' => 'Embed video YouTube live streaming', 'icon' => 'video'],
                    ];
                @endphp

                @foreach($sectionItems as $sItem)
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: #faf8f7; border: 1px solid #f0e6e2; border-radius: 14px; transition: all 0.2s ease;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: #ffffff; display: flex; align-items: center; justify-content: center; color: #0d9488; border: 1px solid #eddcd7; flex-shrink: 0;">
                            <i data-lucide="{{ $sItem['icon'] }}" style="width: 18px; height: 18px;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-heading);">{{ $sItem['label'] }}</div>
                            <div style="font-size: 0.72rem; color: #71717a;">{{ $sItem['desc'] }}</div>
                        </div>
                    </div>
                    <label class="section-switch">
                        <input type="checkbox"
                               id="switch_sec_{{ $sItem['key'] }}"
                               onchange="toggleSectionAjax('{{ $sItem['key'] }}', this.checked)"
                               {{ $invitation->isSectionVisible($sItem['key']) ? 'checked' : '' }}>
                        <span class="section-slider"></span>
                    </label>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ── TAB 2: DATA MEMPELAI (BRIDE & GROOM) ─────────────────────────── --}}
<div class="tab-panel" id="tabCouples">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Data Mempelai Pria & Wanita</span>
        </div>
        <div class="card-body">
            <form id="formCouples" onsubmit="saveCouples(event)">
                {{-- Mempelai Wanita --}}
                <div style="padding-bottom: 20px; border-bottom: 1px solid #f3ece9; margin-bottom: 20px;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: #991b1b; margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="heart" style="width: 16px; height: 16px;"></i>
                        Mempelai Wanita
                    </h3>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap & Gelar *</label>
                            <input type="text" name="bride_full_name" class="form-control" value="{{ $bride->full_name ?? 'Sekar Ayu S.H., M.H.' }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Panggilan *</label>
                            <input type="text" name="bride_call_name" class="form-control" value="{{ $bride->call_name ?? 'Sekar' }}" required>
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Nama Ayah</label>
                            <input type="text" name="bride_father_name" class="form-control" value="{{ $bride->father_name ?? '' }}" placeholder="Nama Ayah Mempelai Wanita">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Ibu</label>
                            <input type="text" name="bride_mother_name" class="form-control" value="{{ $bride->mother_name ?? '' }}" placeholder="Nama Ibu Mempelai Wanita">
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Keterangan Urutan Anak</label>
                            <input type="text" name="bride_order_text" class="form-control" value="{{ $bride->order_text ?? 'Putri ketiga dari' }}" placeholder="Contoh: Putri ketiga dari">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Username Instagram</label>
                            <input type="text" name="bride_instagram" class="form-control" value="{{ $bride->instagram ?? '' }}" placeholder="erinagudono">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">URL Foto Mempelai Wanita (Opsional)</label>
                        <input type="url" name="bride_photo_url" class="form-control" value="{{ $bride->photo_url ?? '' }}" placeholder="https://... atau /templates/asmaraloka/bride.jpg">
                    </div>
                </div>

                {{-- Mempelai Pria --}}
                <div>
                    <h3 style="font-size: 1rem; font-weight: 700; color: #047857; margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="user" style="width: 16px; height: 16px;"></i>
                        Mempelai Pria
                    </h3>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap & Gelar *</label>
                            <input type="text" name="groom_full_name" class="form-control" value="{{ $groom->full_name ?? 'Kaesang Pangarep, B.Sc.' }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Panggilan *</label>
                            <input type="text" name="groom_call_name" class="form-control" value="{{ $groom->call_name ?? 'Kaesang' }}" required>
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Nama Ayah</label>
                            <input type="text" name="groom_father_name" class="form-control" value="{{ $groom->father_name ?? '' }}" placeholder="Nama Ayah Mempelai Pria">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Ibu</label>
                            <input type="text" name="groom_mother_name" class="form-control" value="{{ $groom->mother_name ?? '' }}" placeholder="Nama Ibu Mempelai Pria">
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Keterangan Urutan Anak</label>
                            <input type="text" name="groom_order_text" class="form-control" value="{{ $groom->order_text ?? 'Putra bungsu dari' }}" placeholder="Contoh: Putra bungsu dari">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Username Instagram</label>
                            <input type="text" name="groom_instagram" class="form-control" value="{{ $groom->instagram ?? '' }}" placeholder="kaesangp">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">URL Foto Mempelai Pria (Opsional)</label>
                        <input type="url" name="groom_photo_url" class="form-control" value="{{ $groom->photo_url ?? '' }}" placeholder="https://... atau /templates/asmaraloka/groom.jpg">
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; margin-top: 24px;">
                    <button type="submit" class="btn btn-primary" id="btnSaveCouples">
                        <i data-lucide="check"></i>
                        Simpan Data Mempelai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ── TAB 3: ACARA & JADWAL (EVENTS) ───────────────────────────────── --}}
<div class="tab-panel" id="tabEvents">
    <div class="card">
        <div class="card-header">
            <div>
                <span class="card-title">Jadwal Rangkaian Acara</span>
                <div style="font-size: 0.72rem; color: #a1a1aa; margin-top: 2px;">Akad Nikah, Resepsi, Syukuran, dll.</div>
            </div>
            <button type="button" class="btn btn-primary btn-sm" onclick="openEventModal()">
                <i data-lucide="plus"></i>
                Tambah Acara
            </button>
        </div>
        <div class="card-body" style="padding: 0;">
            <div id="eventsListContainer">
                @forelse($events as $ev)
                <div class="item-list-row" id="eventRow{{ $ev->id }}">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <strong style="color: #18181b; font-size: 0.9rem;">{{ $ev->title }}</strong>
                            <span class="inv-status status-published" style="font-size: 0.68rem;">{{ $ev->event_type }}</span>
                        </div>
                        <div style="font-size: 0.78rem; color: #71717a; margin-top: 4px;">
                            📅 {{ $ev->event_date?->format('d M Y') }} • ⏰ {{ $ev->start_time }} - {{ $ev->end_time ?: 'Selesai' }} {{ $ev->timezone }}
                        </div>
                        <div style="font-size: 0.75rem; color: #a1a1aa; margin-top: 2px;">
                            📍 {{ $ev->location_name }} ({{ $ev->location_address ?: 'Alamat belum diatur' }})
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button type="button" class="btn btn-ghost btn-sm" onclick='editEventData(@json($ev))'>
                            <i data-lucide="edit-2"></i>
                        </button>
                        <button type="button" class="btn btn-peach btn-sm" onclick="deleteEventAjax({{ $ev->id }})">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div style="padding: 30px; text-align: center; color: #a1a1aa;">
                    Belum ada jadwal acara. Klik "Tambah Acara" di atas.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ── TAB 4: CERITA CINTA (LOVE STORIES) ───────────────────────────── --}}
<div class="tab-panel" id="tabStories">
    <div class="card">
        <div class="card-header">
            <div>
                <span class="card-title">Cerita Cinta (Love Story)</span>
                <div style="font-size: 0.72rem; color: #a1a1aa; margin-top: 2px;">Kisah perjalanan kasih dari perjumpaan hingga pelaminan</div>
            </div>
            <button type="button" class="btn btn-primary btn-sm" onclick="openStoryModal()">
                <i data-lucide="plus"></i>
                Tambah Kisah
            </button>
        </div>
        <div class="card-body" style="padding: 0;">
            <div id="storiesListContainer">
                @forelse($stories as $st)
                <div class="item-list-row" id="storyRow{{ $st->id }}">
                    <div style="max-width: 80%;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="inv-status status-draft" style="font-size: 0.68rem;">{{ $st->year_date }}</span>
                            <strong style="color: #18181b; font-size: 0.88rem;">{{ $st->title }}</strong>
                        </div>
                        <div style="font-size: 0.78rem; color: #52525b; margin-top: 4px; line-height: 1.4;">
                            {{ $st->story }}
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button type="button" class="btn btn-ghost btn-sm" onclick='editStoryData(@json($st))'>
                            <i data-lucide="edit-2"></i>
                        </button>
                        <button type="button" class="btn btn-peach btn-sm" onclick="deleteStoryAjax({{ $st->id }})">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div style="padding: 30px; text-align: center; color: #a1a1aa;">
                    Belum ada cerita cinta yang ditambahkan.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ── TAB 5: GALERI FOTO & VIDEO ───────────────────────────────────── --}}
<div class="tab-panel" id="tabGalleries">
    <div class="card">
        <div class="card-header">
            <div>
                <span class="card-title">Galeri Foto & Video Prewedding</span>
            </div>
            <button type="button" class="btn btn-primary btn-sm" onclick="openGalleryModal()">
                <i data-lucide="plus"></i>
                Tambah Foto / Video
            </button>
        </div>
        <div class="card-body" style="padding: 0;">
            <div id="galleriesListContainer">
                @forelse($galleries as $gl)
                <div class="item-list-row" id="galleryRow{{ $gl->id }}">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        @if($gl->media_type === 'photo')
                        <img src="{{ $gl->media_url }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;" alt="Gallery">
                        @else
                        <div style="width: 50px; height: 50px; border-radius: 8px; background: #fee2e2; color: #ea580c; display: grid; place-items: center;">
                            <i data-lucide="play" style="width: 20px; height: 20px;"></i>
                        </div>
                        @endif
                        <div>
                            <div style="font-weight: 600; color: #18181b; font-size: 0.85rem;">{{ $gl->caption ?: 'Media Galeri' }}</div>
                            <div style="font-size: 0.72rem; color: #a1a1aa; word-break: break-all;">{{ Str::limit($gl->media_url, 60) }}</div>
                        </div>
                    </div>
                    <div>
                        <button type="button" class="btn btn-peach btn-sm" onclick="deleteGalleryAjax({{ $gl->id }})">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div style="padding: 30px; text-align: center; color: #a1a1aa;">
                    Belum ada media galeri. Tambahkan foto atau tautan video di atas.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ── TAB 6: TANDA KASIH & REKENING (GIFTS) ─────────────────────────── --}}
<div class="tab-panel" id="tabGifts">
    <div class="card">
        <div class="card-header">
            <div>
                <span class="card-title">Tanda Kasih (Wedding Gift)</span>
                <div style="font-size: 0.72rem; color: #a1a1aa; margin-top: 2px;">Nomor Rekening Bank, Dompet Digital & Alamat Kirim Kado</div>
            </div>
            <button type="button" class="btn btn-primary btn-sm" onclick="openGiftModal()">
                <i data-lucide="plus"></i>
                Tambah Rekening / Kado
            </button>
        </div>
        <div class="card-body" style="padding: 0;">
            <div id="giftsListContainer">
                @forelse($gifts as $gf)
                <div class="item-list-row" id="giftRow{{ $gf->id }}">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <strong style="color: #18181b; font-size: 0.88rem;">{{ $gf->bank_name ?: ($gf->type ? ucfirst($gf->type) : 'Kado') }}</strong>
                            <span class="inv-status status-published" style="font-size: 0.68rem;">{{ $gf->type ? strtoupper($gf->type) : 'KADO' }}</span>
                        </div>
                        @if($gf->account_number)
                        <div style="font-size: 0.78rem; color: #047857; font-weight: 600; margin-top: 3px;">
                            No. Rekening: {{ $gf->account_number }} (a.n {{ $gf->account_name }})
                        </div>
                        @endif
                        @if($gf->address)
                        <div style="font-size: 0.75rem; color: #71717a; margin-top: 2px;">
                            Alamat: {{ $gf->address }}
                        </div>
                        @endif
                    </div>
                    <div>
                        <button type="button" class="btn btn-peach btn-sm" onclick="deleteGiftAjax({{ $gf->id }})">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div style="padding: 30px; text-align: center; color: #a1a1aa;">
                    Belum ada rekening atau dompet digital yang didaftarkan.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ── TAB 7: DAFTAR TAMU (GUESTS & INVITATIONS LINK) ────────────────── --}}
<div class="tab-panel" id="tabGuests">
    <div class="card">
        <div class="card-header">
            <div>
                <span class="card-title">Daftar Tamu Undangan</span>
                <div style="font-size: 0.72rem; color: #a1a1aa; margin-top: 2px;">Generate link personal dan kirim undangan via WhatsApp</div>
            </div>
            <button type="button" class="btn btn-primary btn-sm" onclick="openGuestModal()">
                <i data-lucide="user-plus"></i>
                Tambah Tamu
            </button>
        </div>
        <div class="card-body" style="padding: 0;">
            <div id="guestsListContainer">
                @forelse($guests as $gu)
                @php
                    $guestUrl = url('/u/' . $invitation->slug . '?code=' . $gu->code);
                    $waText = urlencode("Halo {$gu->name}, kami bermaksud mengundang Anda untuk menghadiri pernikahan kami. Buka undangan digital melalui tautan berikut:\n{$guestUrl}\n\nTerima kasih.");
                @endphp
                <div class="item-list-row" id="guestRow{{ $gu->id }}">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <strong style="color: #18181b; font-size: 0.88rem;">{{ $gu->name }}</strong>
                            <span class="inv-status status-published" style="font-size: 0.68rem;">{{ $gu->category ?: 'Tamu' }}</span>
                            <span style="font-size: 0.72rem; color: #71717a;">({{ $gu->max_seats }} Kursi)</span>
                        </div>
                        <div style="font-size: 0.75rem; color: #a1a1aa; margin-top: 3px;">
                            Kode: <code>{{ $gu->code }}</code> • Status: {{ $gu->status ? ucfirst($gu->status) : 'Pending' }}
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <button type="button" class="btn btn-ghost btn-sm" onclick="copyGuestLink('{{ $guestUrl }}')" title="Salin Link Personal">
                            <i data-lucide="copy" style="width: 13px; height: 13px;"></i>
                            Salin Link
                        </button>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $gu->phone_number ?? '') }}?text={{ $waText }}"
                           target="_blank" class="btn btn-mint btn-sm" title="Kirim via WhatsApp">
                            <i data-lucide="send" style="width: 13px; height: 13px;"></i>
                            WA
                        </a>
                        <button type="button" class="btn btn-peach btn-sm" onclick="deleteGuestAjax({{ $gu->id }})">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div style="padding: 30px; text-align: center; color: #a1a1aa;">
                    Belum ada tamu terdaftar. Klik "Tambah Tamu" di atas untuk menambahkan penerima undangan.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ── TAB 8: BUKU DOA & RSVP (WISHES & RSVPS) ───────────────────────── --}}
<div class="tab-panel" id="tabWishes">
    <div class="card">
        <div class="card-header">
            <div>
                <span class="card-title">Ucapan Doa & Konfirmasi RSVP</span>
                <div style="font-size: 0.72rem; color: #a1a1aa; margin-top: 2px;">Daftar doa restu dari para tamu yang masuk ke undangan</div>
            </div>
        </div>
        <div class="card-body" style="padding: 0;">
            <div id="wishesListContainer">
                @forelse($wishes as $wi)
                <div class="item-list-row" id="wishRow{{ $wi->id }}">
                    <div style="max-width: 80%;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <strong style="color: #18181b; font-size: 0.88rem;">{{ $wi->sender_name }}</strong>
                            @if($wi->is_pinned)
                                <span class="inv-status status-draft" style="font-size: 0.68rem;" id="pinBadge{{ $wi->id }}">Disematkan</span>
                            @endif
                        </div>
                        <div style="font-size: 0.8rem; color: #3f3f46; margin-top: 4px; line-height: 1.4;">
                            {{ $wi->message }}
                        </div>
                        <div style="font-size: 0.7rem; color: #a1a1aa; margin-top: 3px;">
                            {{ $wi->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button type="button" class="btn btn-ghost btn-sm" onclick="togglePinWishAjax({{ $wi->id }})" title="Sematkan di Atas">
                            <i data-lucide="pin" style="width: 14px; height: 14px;"></i>
                        </button>
                        <button type="button" class="btn btn-peach btn-sm" onclick="deleteWishAjax({{ $wi->id }})">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div style="padding: 30px; text-align: center; color: #a1a1aa;">
                    Belum ada ucapan doa yang dikirim oleh tamu.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ── MODAL: TAMBAH / EDIT ACARA ─────────────────────────────────────── --}}
<div class="ajax-modal-backdrop" id="eventModal">
    <div class="ajax-modal-box">
        <div class="modal-header">
            <h3 class="modal-title" id="eventModalTitle">Tambah Jadwal Acara</h3>
            <button type="button" style="background: none; border: none; font-size: 1.2rem; cursor: pointer;" onclick="closeModal('eventModal')">✕</button>
        </div>
        <form id="formEventModal" onsubmit="submitEventAjax(event)">
            <input type="hidden" name="id" id="eventId">
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Tipe Acara *</label>
                        <select name="event_type" id="eventType" class="form-control" required>
                            <option value="Akad Nikah">Akad Nikah</option>
                            <option value="Resepsi">Resepsi Pernikahan</option>
                            <option value="Pemberkatan">Pemberkatan</option>
                            <option value="Syukuran">Syukuran / Walimah</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama / Judul Acara *</label>
                        <input type="text" name="title" id="eventTitle" class="form-control" placeholder="Contoh: Akad Nikah" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Tanggal Acara *</label>
                        <input type="date" name="event_date" id="eventDate" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Zona Waktu</label>
                        <select name="timezone" id="eventTimezone" class="form-control">
                            <option value="WIB">WIB</option>
                            <option value="WITA">WITA</option>
                            <option value="WIT">WIT</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Jam Mulai *</label>
                        <input type="text" name="start_time" id="eventStartTime" class="form-control" placeholder="08:00" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jam Selesai</label>
                        <input type="text" name="end_time" id="eventEndTime" class="form-control" placeholder="11:00 atau Selesai">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Tempat / Gedung *</label>
                    <input type="text" name="location_name" id="eventLocationName" class="form-control" placeholder="Contoh: Masjid Agung / Grand Ballroom" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="location_address" id="eventLocationAddress" class="form-control" rows="2" placeholder="Jl. Gatot Subroto No. ..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Tautan Google Maps</label>
                    <input type="url" name="google_maps_url" id="eventMapsUrl" class="form-control" placeholder="https://maps.google.com/...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="closeModal('eventModal')">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSubmitEvent">Simpan Acara</button>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL: TAMBAH / EDIT CERITA CINTA ──────────────────────────────── --}}
<div class="ajax-modal-backdrop" id="storyModal">
    <div class="ajax-modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Cerita Cinta</h3>
            <button type="button" style="background: none; border: none; font-size: 1.2rem; cursor: pointer;" onclick="closeModal('storyModal')">✕</button>
        </div>
        <form id="formStoryModal" onsubmit="submitStoryAjax(event)">
            <input type="hidden" name="id" id="storyId">
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Tahun / Waktu *</label>
                        <input type="text" name="year_date" id="storyYear" class="form-control" placeholder="Contoh: 2021" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Judul Kisah *</label>
                        <input type="text" name="title" id="storyTitle" class="form-control" placeholder="Contoh: Pertama Kali Bertemu" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Isi Cerita *</label>
                    <textarea name="story" id="storyContent" class="form-control" rows="4" placeholder="Tuliskan momen manis perjalanan cinta Anda..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="closeModal('storyModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Cerita</button>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL: TAMBAH GALERI MEDIA ────────────────────────────────────── --}}
<div class="ajax-modal-backdrop" id="galleryModal">
    <div class="ajax-modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Media Galeri</h3>
            <button type="button" style="background: none; border: none; font-size: 1.2rem; cursor: pointer;" onclick="closeModal('galleryModal')">✕</button>
        </div>
        <form id="formGalleryModal" onsubmit="submitGalleryAjax(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Jenis Media *</label>
                    <select name="media_type" id="galleryType" class="form-control" required>
                        <option value="photo">Foto</option>
                        <option value="video">Video</option>
                        <option value="youtube">YouTube Embed URL</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">URL Berkas / Tautan Media *</label>
                    <input type="url" name="media_url" id="galleryUrl" class="form-control" placeholder="https://..." required>
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan / Caption</label>
                    <input type="text" name="caption" id="galleryCaption" class="form-control" placeholder="Momen prewedding di Bromo">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="closeModal('galleryModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Media</button>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL: TAMBAH REKENING / KADO ──────────────────────────────────── --}}
<div class="ajax-modal-backdrop" id="giftModal">
    <div class="ajax-modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Rekening / Kado Fisik</h3>
            <button type="button" style="background: none; border: none; font-size: 1.2rem; cursor: pointer;" onclick="closeModal('giftModal')">✕</button>
        </div>
        <form id="formGiftModal" onsubmit="submitGiftAjax(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Tipe Kado *</label>
                    <select name="type" id="giftType" class="form-control" required>
                        <option value="bank">Transfer Bank</option>
                        <option value="ewallet">Dompet Digital (E-Wallet)</option>
                        <option value="physical">Kirim Kado Fisik (Alamat)</option>
                    </select>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Bank / E-Wallet</label>
                        <input type="text" name="bank_name" id="giftBankName" class="form-control" placeholder="BCA / Mandiri / GoPay">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Rekening / No. HP</label>
                        <input type="text" name="account_number" id="giftAccNumber" class="form-control" placeholder="1234567890">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Atas Nama (Pemilik Rekening)</label>
                    <input type="text" name="account_name" id="giftAccName" class="form-control" placeholder="Sekar Ayu">
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat Penerima Kado Fisik</label>
                    <textarea name="address" id="giftAddress" class="form-control" rows="2" placeholder="Jika menerima kado fisik, tuliskan alamat pengiriman di sini..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="closeModal('giftModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL: TAMBAH TAMU ────────────────────────────────────────────── --}}
<div class="ajax-modal-backdrop" id="guestModal">
    <div class="ajax-modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Tamu Undangan</h3>
            <button type="button" style="background: none; border: none; font-size: 1.2rem; cursor: pointer;" onclick="closeModal('guestModal')">✕</button>
        </div>
        <form id="formGuestModal" onsubmit="submitGuestAjax(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Tamu / Pasangan / Rekan *</label>
                    <input type="text" name="name" id="guestName" class="form-control" placeholder="Contoh: Bpk. Budi Santoso & Keluarga" required>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nomor WhatsApp (Opsional)</label>
                        <input type="text" name="phone_number" id="guestPhone" class="form-control" placeholder="081234567890">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah Kuota Kursi</label>
                        <input type="number" name="max_seats" id="guestSeats" class="form-control" value="2" min="1" max="20">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori Tamu</label>
                    <input type="text" name="category" id="guestCategory" class="form-control" placeholder="Keluarga / Sahabat / Rekan Kerja">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="closeModal('guestModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Tamu</button>
            </div>
        </form>
    </div>
</div>

{{-- ── SCRIPT LOGIC (PURE AJAX CRUD) ─────────────────────────────────── --}}
<script>
    const INVITATION_ID = {{ $invitation->id }};
    const CSRF_TOKEN = '{{ csrf_token() }}';

    // ── Toast Helper ─────────────────────────────────────────────────
    function showToast(message, isError = false) {
        const toast = document.getElementById('ajaxToast');
        const msgEl = document.getElementById('toastMsg');
        if (!toast || !msgEl) return;

        msgEl.textContent = message;
        if (isError) {
            toast.classList.add('error');
        } else {
            toast.classList.remove('error');
        }
        toast.classList.add('show');
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3200);
    }

    // ── Tab Switcher ─────────────────────────────────────────────────
    function switchTab(tabId, btnElement) {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.module-tab-btn').forEach(b => b.classList.remove('active'));

        const targetPanel = document.getElementById(tabId);
        if (targetPanel) targetPanel.classList.add('active');
        if (btnElement) {
            btnElement.classList.add('active');
        } else {
            const btn = document.querySelector(`[onclick*="${tabId}"]`);
            if (btn) btn.classList.add('active');
        }
        try {
            localStorage.setItem('bb_inv_tab_' + INVITATION_ID, tabId);
            history.replaceState(null, null, '#' + tabId);
        } catch (e) {}
    }

    // ── Modal Helpers ────────────────────────────────────────────────
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.add('open');
    }
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.remove('open');
    }

    // ── Copy Link ────────────────────────────────────────────────────
    function copyMainLink() {
        navigator.clipboard.writeText('{{ url("/u/" . $invitation->slug) }}').then(() => {
            showToast('Tautan utama undangan berhasil disalin!');
        });
    }

    function copyGuestLink(url) {
        navigator.clipboard.writeText(url).then(() => {
            showToast('Tautan personal tamu berhasil disalin!');
        });
    }

    // ── 1. AJAX: Publish / Unpublish Toggle ───────────────────────────
    async function togglePublish() {
        const isPublished = '{{ $invitation->status }}' === 'published';
        const url = isPublished
            ? '{{ route("customer.invitations.unpublish", $invitation) }}'
            : '{{ route("customer.invitations.publish", $invitation) }}';

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            });
            showToast(isPublished ? 'Undangan dialihkan menjadi Draft.' : 'Undangan berhasil dipublikasikan!');
            setTimeout(() => location.reload(), 1000);
        } catch (e) {
            showToast('Gagal mengubah status publikasi.', true);
        }
    }

    // ── 2. AJAX: Simpan Informasi Dasar ──────────────────────────────
    async function saveBasicInfo(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSaveBasic');
        btn.disabled = true;

        const form = document.getElementById('formBasicInfo');
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            const res = await fetch('{{ route("customer.invitations.basic", $invitation) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result = await res.json();
            if (result.success) {
                showToast(result.message);
            } else {
                showToast(result.message || 'Terjadi kesalahan.', true);
            }
        } catch (err) {
            showToast('Gagal menyimpan informasi dasar.', true);
        } finally {
            btn.disabled = false;
        }
    }

    async function toggleSectionAjax(sectionKey, isChecked) {
        try {
            const res = await fetch('{{ route("customer.invitations.sections", $invitation) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    section: sectionKey,
                    visible: isChecked
                })
            });
            const result = await res.json();
            if (result.success) {
                showToast(result.message);
            } else {
                showToast('Gagal memperbarui visibilitas section.', true);
            }
        } catch (err) {
            showToast('Gagal memperbarui visibilitas section.', true);
        }
    }

    // ── 3. AJAX: Simpan Data Mempelai ────────────────────────────────
    async function saveCouples(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSaveCouples');
        btn.disabled = true;

        const form = document.getElementById('formCouples');
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            const res = await fetch('{{ route("customer.invitations.couples", $invitation) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result = await res.json();
            if (result.success) {
                showToast(result.message);
            } else {
                showToast('Gagal menyimpan data mempelai.', true);
            }
        } catch (err) {
            showToast('Terjadi kesalahan saat menyimpan.', true);
        } finally {
            btn.disabled = false;
        }
    }

    // ── 4. AJAX: CRUD Acara ──────────────────────────────────────────
    function openEventModal() {
        document.getElementById('eventId').value = '';
        document.getElementById('formEventModal').reset();
        document.getElementById('eventModalTitle').textContent = 'Tambah Jadwal Acara';
        openModal('eventModal');
    }

    function editEventData(ev) {
        document.getElementById('eventId').value = ev.id;
        document.getElementById('eventType').value = ev.event_type;
        document.getElementById('eventTitle').value = ev.title;
        document.getElementById('eventDate').value = ev.event_date ? ev.event_date.split('T')[0] : '';
        document.getElementById('eventStartTime').value = ev.start_time;
        document.getElementById('eventEndTime').value = ev.end_time || '';
        document.getElementById('eventTimezone').value = ev.timezone || 'WIB';
        document.getElementById('eventLocationName').value = ev.location_name;
        document.getElementById('eventLocationAddress').value = ev.location_address || '';
        document.getElementById('eventMapsUrl').value = ev.google_maps_url || '';
        document.getElementById('eventModalTitle').textContent = 'Edit Jadwal Acara';
        openModal('eventModal');
    }

    async function submitEventAjax(e) {
        e.preventDefault();
        const form = document.getElementById('formEventModal');
        const data = Object.fromEntries(new FormData(form).entries());

        try {
            const res = await fetch('{{ route("customer.invitations.events.save", $invitation) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result = await res.json();
            if (result.success) {
                showToast(result.message);
                closeModal('eventModal');
                setTimeout(() => location.reload(), 800);
            }
        } catch (err) {
            showToast('Gagal menyimpan acara.', true);
        }
    }

    async function deleteEventAjax(id) {
        if (!confirm('Yakin ingin menghapus acara ini?')) return;
        try {
            const res = await fetch(`/dashboard/invitations/${INVITATION_ID}/events/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            });
            const result = await res.json();
            if (result.success) {
                document.getElementById(`eventRow${id}`)?.remove();
                showToast(result.message);
            }
        } catch (e) {
            showToast('Gagal menghapus acara.', true);
        }
    }

    // ── 5. AJAX: CRUD Cerita Cinta ───────────────────────────────────
    function openStoryModal() {
        document.getElementById('storyId').value = '';
        document.getElementById('formStoryModal').reset();
        openModal('storyModal');
    }

    function editStoryData(st) {
        document.getElementById('storyId').value = st.id;
        document.getElementById('storyYear').value = st.year_date;
        document.getElementById('storyTitle').value = st.title;
        document.getElementById('storyContent').value = st.story;
        openModal('storyModal');
    }

    async function submitStoryAjax(e) {
        e.preventDefault();
        const form = document.getElementById('formStoryModal');
        const data = Object.fromEntries(new FormData(form).entries());

        try {
            const res = await fetch('{{ route("customer.invitations.stories.save", $invitation) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result = await res.json();
            if (result.success) {
                showToast(result.message);
                closeModal('storyModal');
                setTimeout(() => location.reload(), 800);
            }
        } catch (err) {
            showToast('Gagal menyimpan cerita cinta.', true);
        }
    }

    async function deleteStoryAjax(id) {
        if (!confirm('Hapus cerita ini?')) return;
        try {
            const res = await fetch(`/dashboard/invitations/${INVITATION_ID}/stories/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            });
            const result = await res.json();
            if (result.success) {
                document.getElementById(`storyRow${id}`)?.remove();
                showToast(result.message);
            }
        } catch (e) {
            showToast('Gagal menghapus cerita.', true);
        }
    }

    // ── 6. AJAX: CRUD Galeri ─────────────────────────────────────────
    function openGalleryModal() {
        document.getElementById('formGalleryModal').reset();
        openModal('galleryModal');
    }

    async function submitGalleryAjax(e) {
        e.preventDefault();
        const form = document.getElementById('formGalleryModal');
        const data = Object.fromEntries(new FormData(form).entries());

        try {
            const res = await fetch('{{ route("customer.invitations.galleries.save", $invitation) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result = await res.json();
            if (result.success) {
                showToast(result.message);
                closeModal('galleryModal');
                setTimeout(() => location.reload(), 800);
            }
        } catch (err) {
            showToast('Gagal menyimpan media galeri.', true);
        }
    }

    async function deleteGalleryAjax(id) {
        if (!confirm('Hapus media ini dari galeri?')) return;
        try {
            const res = await fetch(`/dashboard/invitations/${INVITATION_ID}/galleries/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            });
            const result = await res.json();
            if (result.success) {
                document.getElementById(`galleryRow${id}`)?.remove();
                showToast(result.message);
            }
        } catch (e) {
            showToast('Gagal menghapus media.', true);
        }
    }

    // ── 7. AJAX: CRUD Tanda Kasih / Rekening ─────────────────────────
    function openGiftModal() {
        document.getElementById('formGiftModal').reset();
        openModal('giftModal');
    }

    async function submitGiftAjax(e) {
        e.preventDefault();
        const form = document.getElementById('formGiftModal');
        const data = Object.fromEntries(new FormData(form).entries());

        try {
            const res = await fetch('{{ route("customer.invitations.gifts.save", $invitation) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result = await res.json();
            if (result.success) {
                showToast(result.message);
                closeModal('giftModal');
                setTimeout(() => location.reload(), 800);
            }
        } catch (err) {
            showToast('Gagal menyimpan data kado.', true);
        }
    }

    async function deleteGiftAjax(id) {
        if (!confirm('Hapus rekening / data kado ini?')) return;
        try {
            const res = await fetch(`/dashboard/invitations/${INVITATION_ID}/gifts/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            });
            const result = await res.json();
            if (result.success) {
                document.getElementById(`giftRow${id}`)?.remove();
                showToast(result.message);
            }
        } catch (e) {
            showToast('Gagal menghapus data kado.', true);
        }
    }

    // ── 8. AJAX: CRUD Tamu ───────────────────────────────────────────
    function openGuestModal() {
        document.getElementById('formGuestModal').reset();
        openModal('guestModal');
    }

    async function submitGuestAjax(e) {
        e.preventDefault();
        const form = document.getElementById('formGuestModal');
        const data = Object.fromEntries(new FormData(form).entries());

        try {
            const res = await fetch('{{ route("customer.invitations.guests.save", $invitation) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result = await res.json();
            if (result.success) {
                showToast(result.message);
                closeModal('guestModal');
                setTimeout(() => location.reload(), 800);
            }
        } catch (err) {
            showToast('Gagal menyimpan data tamu.', true);
        }
    }

    async function deleteGuestAjax(id) {
        if (!confirm('Hapus tamu ini dari daftar?')) return;
        try {
            const res = await fetch(`/dashboard/invitations/${INVITATION_ID}/guests/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            });
            const result = await res.json();
            if (result.success) {
                document.getElementById(`guestRow${id}`)?.remove();
                showToast(result.message);
            }
        } catch (e) {
            showToast('Gagal menghapus tamu.', true);
        }
    }

    // ── 9. AJAX: Toggle Pin Wish & Delete Wish ────────────────────────
    async function togglePinWishAjax(id) {
        try {
            const res = await fetch(`/dashboard/invitations/${INVITATION_ID}/wishes/${id}/toggle-pin`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            });
            const result = await res.json();
            if (result.success) {
                showToast(result.message);
                setTimeout(() => location.reload(), 600);
            }
        } catch (e) {
            showToast('Gagal mengubah pin ucapan.', true);
        }
    }

    async function deleteWishAjax(id) {
        if (!confirm('Hapus ucapan doa ini?')) return;
        try {
            const res = await fetch(`/dashboard/invitations/${INVITATION_ID}/wishes/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            });
            const result = await res.json();
            if (result.success) {
                document.getElementById(`wishRow${id}`)?.remove();
                showToast(result.message);
            }
        } catch (e) {
            showToast('Gagal menghapus ucapan.', true);
        }
    }

    // Render icons & restore tab on page load
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();

        // Restore active tab
        const hashTab = window.location.hash ? window.location.hash.substring(1) : null;
        let savedTab = hashTab;
        if (!savedTab) {
            try {
                savedTab = localStorage.getItem('bb_inv_tab_' + INVITATION_ID);
            } catch (e) {}
        }
        if (savedTab && document.getElementById(savedTab)) {
            switchTab(savedTab);
        }
    });
</script>
@endsection
