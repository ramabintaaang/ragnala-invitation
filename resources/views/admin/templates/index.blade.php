@extends('layouts.admin')

@section('title', 'Katalog Template & Landing')
@section('page-title', 'Katalog Template & Pengaturan Landing Page')

@section('content')
<div class="page-header" style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;">
    <div>
        <h1>Katalog Template &amp; Landing Page</h1>
        <p>Atur daftar template undangan, harga, status aktif, serta kontak WhatsApp &amp; paket Terima Jadi di landing page.</p>
    </div>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">
            <i data-lucide="folder-tree" style="width:14px;height:14px;"></i> Master Kategori
        </a>
        <a href="{{ route('templates.catalog') }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost">
            <i data-lucide="external-link" style="width:14px;height:14px;"></i> Lihat Katalog Publik
        </a>
        <button type="button" class="btn btn-primary" id="btnOpenNewTemplate">
            <i data-lucide="plus" style="width:14px;height:14px;"></i> Tambah Template
        </button>
    </div>
</div>

{{-- ── 1. PENGATURAN LANDING PAGE & PAKET TERIMA JADI ───────────────── --}}
<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <span class="card-title">
            <i data-lucide="sliders-horizontal" style="width:15px;height:15px;vertical-align:middle;margin-right:6px;color:var(--mint-deep);"></i>
            Pengaturan Landing Page &amp; Paket Terima Jadi (WhatsApp Admin)
        </span>
    </div>
    <div style="padding:20px;">
        <form method="POST" action="{{ route('admin.landing-settings.update') }}">
            @csrf
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-bottom:16px;">
                <div>
                    <label for="whatsapp_number" class="admin-label">
                        Nomor WhatsApp Admin (Pesan Terima Jadi)
                    </label>
                    <input type="text" id="whatsapp_number" name="whatsapp_number" required
                           value="{{ old('whatsapp_number', $landingSettings['whatsapp_number']) }}"
                           placeholder="6281234567890" class="admin-input">
                    <div style="font-size:.7rem;color:var(--text-3);margin-top:4px;">Format internasional tanpa +, misal 6281234567890.</div>
                </div>

                <div>
                    <label for="concierge_price" class="admin-label">
                        Harga Paket Terima Jadi (Rp)
                    </label>
                    <input type="number" id="concierge_price" name="concierge_price" required min="0"
                           value="{{ old('concierge_price', $landingSettings['concierge_price']) }}"
                           class="admin-input">
                    <div style="font-size:.7rem;color:var(--text-3);margin-top:4px;">Ditampilkan di section Harga &amp; tombol Terima Jadi.</div>
                </div>

                <div>
                    <label for="hero_kicker" class="admin-label">
                        Badge Hero Landing Page
                    </label>
                    <input type="text" id="hero_kicker" name="hero_kicker" required
                           value="{{ old('hero_kicker', $landingSettings['hero_kicker']) }}"
                           class="admin-input">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;margin-bottom:16px;">
                <div>
                    <label for="diy_title" class="admin-label">
                        Judul Paket Buat Sendiri (DIY)
                    </label>
                    <input type="text" id="diy_title" name="diy_title" required
                           value="{{ old('diy_title', $landingSettings['diy_title']) }}"
                           class="admin-input" style="margin-bottom:8px;">
                    <textarea name="diy_subtitle" rows="2" required class="admin-textarea">{{ old('diy_subtitle', $landingSettings['diy_subtitle']) }}</textarea>
                </div>

                <div>
                    <label for="concierge_title" class="admin-label">
                        Judul Paket Terima Jadi (Concierge)
                    </label>
                    <input type="text" id="concierge_title" name="concierge_title" required
                           value="{{ old('concierge_title', $landingSettings['concierge_title']) }}"
                           class="admin-input" style="margin-bottom:8px;">
                    <textarea name="concierge_subtitle" rows="2" required class="admin-textarea">{{ old('concierge_subtitle', $landingSettings['concierge_subtitle']) }}</textarea>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;">
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save" style="width:14px;height:14px;"></i> Simpan Pengaturan Landing
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── 2. TABEL KATALOG TEMPLATE ─────────────────────────────────────── --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Katalog Template ({{ $templates->count() }})</span>
        <span style="font-size:.74rem;color:var(--text-3);">Template berstatus Aktif otomatis tampil di Landing Page</span>
    </div>

    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Template</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Masa Aktif</th>
                    <th>Dipakai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($templates as $tpl)
                @php
                    $cfg = $tpl->default_config ?? [];
                    $svgRel = "images/templates/covers/{$tpl->slug}.svg";
                    $thumb = $cfg['cover'] ?? (file_exists(public_path($svgRel)) ? '/' . $svgRel : ($tpl->thumbnail_url ?: '/images/templates/covers/asmaraloka.svg'));
                    $payload = [
                        'id'               => $tpl->id,
                        'name'             => $tpl->name,
                        'slug'             => $tpl->slug,
                        'category_id'      => $tpl->category_id,
                        'price'            => (int) $tpl->price,
                        'active_days'      => (int) $tpl->active_days,
                        'description'      => $tpl->description ?? '',
                        'is_active'        => (bool) $tpl->is_active,
                        'is_premium'       => (bool) $tpl->is_premium,
                        'landing_category' => $cfg['badge_theme'] ?? $cfg['landing_category'] ?? 'adat',
                        'series'           => $cfg['series'] ?? '',
                        'tag'              => $cfg['tag'] ?? '',
                        'primary_color'    => $cfg['primary_color'] ?? '#059669',
                        'secondary_color'  => $cfg['secondary_color'] ?? '#D6A850',
                        'cover'            => $cfg['cover'] ?? '',
                        'features_text'    => implode(', ', $cfg['features'] ?? ['Split-Screen Desktop', 'Musik Autoplay', 'Studio Kreasi', 'Wedding Photobooth']),
                    ];
                @endphp
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <img src="{{ $thumb }}" alt="{{ $tpl->name }}" style="width:52px;height:36px;object-fit:cover;border-radius:8px;border:1px solid var(--border);background:var(--surface-3);flex-shrink:0;">
                            <div>
                                <div style="font-weight:700;">{{ $tpl->name }}</div>
                                <div style="font-size:.73rem;color:var(--text-3);">{{ $tpl->slug }} @if(!empty($cfg['tag'])) • {{ $cfg['tag'] }} @endif</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($tpl->category?->parent)
                            <div style="font-size:.7rem;font-weight:700;color:var(--mint-dark);text-transform:uppercase;letter-spacing:.04em;">{{ $tpl->category->parent->name }}</div>
                            <div style="font-size:.8rem;color:var(--text-1);font-weight:600;">{{ $tpl->category->name }}</div>
                        @else
                            <span style="font-size:.8rem;color:var(--text-1);font-weight:600;">{{ $tpl->category?->name ?? '-' }}</span>
                        @endif
                    </td>
                    <td style="font-weight:700;color:var(--mint-deep);">
                        Rp {{ number_format($tpl->price, 0, ',', '.') }}
                    </td>
                    <td>{{ $tpl->active_days }} hari</td>
                    <td>{{ $tpl->invitations_count }} undangan</td>
                    <td>
                        @if($tpl->is_active)
                            <span class="badge badge-approved">Aktif di Landing</span>
                        @else
                            <span class="badge badge-pending">Disembunyikan</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <a href="{{ route('template.demo', $tpl->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost btn-sm">
                                <i data-lucide="eye" style="width:12px;height:12px;"></i> Demo
                            </a>
                            <button type="button" class="btn btn-ghost btn-sm btn-edit-tpl" data-tpl='@json($payload)'>
                                <i data-lucide="edit-2" style="width:12px;height:12px;"></i> Edit
                            </button>
                            <form method="POST" action="{{ route('admin.templates.toggle', $tpl) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $tpl->is_active ? 'btn-danger' : 'btn-success' }}">
                                    {{ $tpl->is_active ? 'Sembunyikan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:36px;color:var(--text-3);">
                        Belum ada data template di database.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── NATIVE DIALOG: TAMBAH / EDIT TEMPLATE ─────────────────────────── --}}
<dialog id="templateFormDialog" aria-labelledby="tplDialogTitle" class="admin-dialog" style="width:min(640px,calc(100vw - 24px));max-height:calc(100dvh - 24px);overflow:hidden;">
    <div style="padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
        <h2 id="tplDialogTitle" style="font-size:1.05rem;font-weight:700;color:var(--text-heading);">Tambah Template Baru</h2>
        <button type="button" id="btnCloseTplDialog" class="btn btn-ghost btn-sm" aria-label="Tutup">
            <i data-lucide="x" style="width:15px;height:15px;"></i>
        </button>
    </div>

    <form id="templateForm" method="POST" action="{{ route('admin.templates.store') }}" style="padding:22px;overflow-y:auto;max-height:calc(100dvh - 110px);display:flex;flex-direction:column;gap:14px;">
        @csrf
        <input type="hidden" name="_method" id="tplMethodField" value="POST">

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label for="tplName" class="admin-label">Nama Template</label>
                <input type="text" id="tplName" name="name" required class="admin-input">
            </div>
            <div>
                <label for="tplSlug" class="admin-label">Slug Folder View</label>
                <input type="text" id="tplSlug" name="slug" required placeholder="asmaraloka" class="admin-input">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
            <div>
                <label for="tplCategory" class="admin-label">Kategori</label>
                <select id="tplCategory" name="category_id" required class="admin-select">
                    @foreach($parentCategories as $parentCat)
                        @if($parentCat->children->isNotEmpty())
                            <optgroup label="{{ $parentCat->name }}">
                                <option value="{{ $parentCat->id }}">{{ $parentCat->name }} (Umum)</option>
                                @foreach($parentCat->children as $childCat)
                                    <option value="{{ $childCat->id }}">{{ $parentCat->name }} › {{ $childCat->name }}</option>
                                @endforeach
                            </optgroup>
                        @else
                            <option value="{{ $parentCat->id }}">{{ $parentCat->name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tplPrice" class="admin-label">Harga (Rp)</label>
                <input type="number" id="tplPrice" name="price" required min="0" value="99000" class="admin-input">
            </div>
            <div>
                <label for="tplDays" class="admin-label">Masa Aktif (Hari)</label>
                <input type="number" id="tplDays" name="active_days" required min="1" value="365" class="admin-input">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
            <div>
                <label for="tplLandingCat" class="admin-label">Tema Warna Badge</label>
                <select id="tplLandingCat" name="landing_category" class="admin-select">
                    <option value="adat">Hangat / Terakota</option>
                    <option value="botanical">Hijau Emerald / Mint</option>
                    <option value="classic">Mawar Klasik / Rose</option>
                    <option value="khitanan">Zamrud Islami</option>
                    <option value="modern">Netral Minimalis</option>
                </select>
            </div>
            <div>
                <label for="tplTag" class="admin-label">Badge Tag</label>
                <input type="text" id="tplTag" name="tag" placeholder="Klasik Jawa Keraton" class="admin-input">
            </div>
            <div>
                <label for="tplSeries" class="admin-label">Nama Seri</label>
                <input type="text" id="tplSeries" name="series" placeholder="Royal Javanese Heritage" class="admin-input">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 2fr;gap:12px;">
            <div>
                <label for="tplPrimaryColor" class="admin-label">Warna Primer</label>
                <input type="text" id="tplPrimaryColor" name="primary_color" placeholder="#636345" class="admin-input">
            </div>
            <div>
                <label for="tplSecondaryColor" class="admin-label">Warna Sekunder</label>
                <input type="text" id="tplSecondaryColor" name="secondary_color" placeholder="#D6A850" class="admin-input">
            </div>
            <div>
                <label for="tplCover" class="admin-label">Path Cover Landing (Opsional)</label>
                <input type="text" id="tplCover" name="cover" placeholder="/images/templates/covers/asmaraloka.svg" class="admin-input">
            </div>
        </div>

        <div>
            <label for="tplDesc" class="admin-label">Deskripsi di Landing Page</label>
            <textarea id="tplDesc" name="description" rows="2" class="admin-textarea"></textarea>
        </div>

        <div>
            <label for="tplFeatures" class="admin-label">Pill Fitur (pisahkan dengan koma)</label>
            <input type="text" id="tplFeatures" name="features_text" placeholder="Split-Screen Desktop, Musik Autoplay, Studio Kreasi, Wedding Photobooth" class="admin-input">
        </div>

        <div style="display:flex;gap:18px;align-items:center;">
            <label style="display:inline-flex;align-items:center;gap:8px;font-size:.82rem;cursor:pointer;">
                <input type="checkbox" id="tplIsActive" name="is_active" value="1" checked>
                <span>Aktif &amp; Tampilkan di Landing Page</span>
            </label>
            <label style="display:inline-flex;align-items:center;gap:8px;font-size:.82rem;cursor:pointer;">
                <input type="checkbox" id="tplIsPremium" name="is_premium" value="1" checked>
                <span>Seri Premium</span>
            </label>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:8px;border-top:1px solid var(--border);">
            <button type="button" id="btnCancelTplDialog" class="btn btn-ghost">Batal</button>
            <button type="submit" class="btn btn-primary" id="btnSaveTplDialog">Simpan Template</button>
        </div>
    </form>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const dialog = document.getElementById('templateFormDialog');
    const form = document.getElementById('templateForm');
    const title = document.getElementById('tplDialogTitle');
    const methodField = document.getElementById('tplMethodField');
    const storeUrl = @json(route('admin.templates.store'));
    const updateBaseUrl = @json(url('admin/templates'));

    const openBtn = document.getElementById('btnOpenNewTemplate');
    const closeBtn = document.getElementById('btnCloseTplDialog');
    const cancelBtn = document.getElementById('btnCancelTplDialog');

    function openCreateModal() {
        title.textContent = 'Tambah Template Baru';
        form.action = storeUrl;
        methodField.value = 'POST';
        form.reset();
        document.getElementById('tplPrice').value = 99000;
        document.getElementById('tplDays').value = 365;
        document.getElementById('tplIsActive').checked = true;
        document.getElementById('tplIsPremium').checked = true;
        document.getElementById('tplFeatures').value = 'Split-Screen Desktop, Musik Autoplay, Studio Kreasi, Wedding Photobooth';
        dialog.showModal();
    }

    function openEditModal(data) {
        title.textContent = 'Edit Template: ' + data.name;
        form.action = updateBaseUrl + '/' + data.id;
        methodField.value = 'PUT';
        document.getElementById('tplName').value = data.name || '';
        document.getElementById('tplSlug').value = data.slug || '';
        document.getElementById('tplCategory').value = data.category_id || '';
        document.getElementById('tplPrice').value = data.price ?? 99000;
        document.getElementById('tplDays').value = data.active_days ?? 365;
        document.getElementById('tplLandingCat').value = data.landing_category || 'adat';
        document.getElementById('tplTag').value = data.tag || '';
        document.getElementById('tplSeries').value = data.series || '';
        document.getElementById('tplPrimaryColor').value = data.primary_color || '';
        document.getElementById('tplSecondaryColor').value = data.secondary_color || '';
        document.getElementById('tplCover').value = data.cover || '';
        document.getElementById('tplDesc').value = data.description || '';
        document.getElementById('tplFeatures').value = data.features_text || '';
        document.getElementById('tplIsActive').checked = !!data.is_active;
        document.getElementById('tplIsPremium').checked = !!data.is_premium;
        dialog.showModal();
    }

    if (openBtn) openBtn.addEventListener('click', openCreateModal);
    if (closeBtn) closeBtn.addEventListener('click', () => dialog.close());
    if (cancelBtn) cancelBtn.addEventListener('click', () => dialog.close());

    document.querySelectorAll('.btn-edit-tpl').forEach(btn => {
        btn.addEventListener('click', () => {
            const data = JSON.parse(btn.getAttribute('data-tpl'));
            openEditModal(data);
        });
    });
});
</script>
@endsection

