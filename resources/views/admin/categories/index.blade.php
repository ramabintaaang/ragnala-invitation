@extends('layouts.admin')

@section('title', 'Master Kategori Template')
@section('page-title', 'Master Kategori Template')

@section('content')
<div class="page-header" style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;">
    <div>
        <h1>Master Kategori Template</h1>
        <p>Atur kategori induk (misal: Wedding, Syukuran &amp; Walimah) beserta sub-kategorinya (Adat, Luxury, Khitanan, Aqiqah). Kategori aktif otomatis tampil sebagai filter di halaman katalog publik <code>/template</code>.</p>
    </div>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <a href="{{ route('templates.catalog') }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost">
            <i data-lucide="external-link" style="width:14px;height:14px;"></i> Lihat di /template
        </a>
        <a href="{{ route('admin.templates.index') }}" class="btn btn-ghost">
            <i data-lucide="palette" style="width:14px;height:14px;"></i> Kelola Template
        </a>
        <button type="button" class="btn btn-primary" id="btnOpenNewCategory">
            <i data-lucide="plus" style="width:14px;height:14px;"></i> Tambah Kategori
        </button>
    </div>
</div>

{{-- ── DAFTAR KATEGORI BERTINGKAT ────────────────────────────────────── --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">Struktur Kategori ({{ $totalCategories }} kategori)</span>
        <span style="font-size:.74rem;color:var(--text-3);">Induk tampil di baris filter utama • Sub-kategori tampil saat induk dipilih</span>
    </div>

    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Kategori &amp; Hirarki</th>
                    <th>Slug</th>
                    <th>Urutan</th>
                    <th>Jumlah Template</th>
                    <th>Status di /template</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($parentCategories as $parent)
                @php
                    $parentPayload = [
                        'id'          => $parent->id,
                        'parent_id'   => null,
                        'name'        => $parent->name,
                        'slug'        => $parent->slug,
                        'description' => $parent->description ?? '',
                        'sort_order'  => (int) $parent->sort_order,
                        'is_active'   => (bool) $parent->is_active,
                    ];
                @endphp
                <tr style="background:rgba(250,248,247,0.7);">
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:var(--mint-soft);color:var(--mint-dark);flex-shrink:0;">
                                <i data-lucide="folder" style="width:14px;height:14px;"></i>
                            </span>
                            <div>
                                <div style="font-weight:800;color:var(--text-heading);">{{ $parent->name }}</div>
                                @if($parent->description)
                                    <div style="font-size:.73rem;color:var(--text-3);max-width:420px;">{{ $parent->description }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td><code>{{ $parent->slug }}</code></td>
                    <td>{{ $parent->sort_order }}</td>
                    <td>
                        @php
                            $childTemplatesSum = $parent->children->sum('templates_count');
                            $totalParentTemplates = $parent->templates_count + $childTemplatesSum;
                        @endphp
                        <span style="font-weight:700;">{{ $totalParentTemplates }}</span>
                        <span style="font-size:.72rem;color:var(--text-3);">({{ $parent->children->count() }} sub)</span>
                    </td>
                    <td>
                        @if($parent->is_active)
                            <span class="badge badge-approved">Aktif</span>
                        @else
                            <span class="badge badge-pending">Disembunyikan</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <button type="button" class="btn btn-ghost btn-sm btn-add-sub" data-parent-id="{{ $parent->id }}">
                                <i data-lucide="plus" style="width:12px;height:12px;"></i> Sub
                            </button>
                            <button type="button" class="btn btn-ghost btn-sm btn-edit-cat" data-cat='@json($parentPayload)'>
                                <i data-lucide="edit-2" style="width:12px;height:12px;"></i> Edit
                            </button>
                            <form method="POST" action="{{ route('admin.categories.toggle', $parent) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $parent->is_active ? 'btn-danger' : 'btn-success' }}">
                                    {{ $parent->is_active ? 'Sembunyikan' : 'Aktifkan' }}
                                </button>
                            </form>
                            @if($parent->children->isEmpty() && $parent->templates_count === 0)
                                <form method="POST" action="{{ route('admin.categories.destroy', $parent) }}" style="display:inline;" onsubmit="return confirm('Hapus kategori {{ $parent->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" style="color:#991B1B;">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>

                @foreach($parent->children as $child)
                @php
                    $childPayload = [
                        'id'          => $child->id,
                        'parent_id'   => $child->parent_id,
                        'name'        => $child->name,
                        'slug'        => $child->slug,
                        'description' => $child->description ?? '',
                        'sort_order'  => (int) $child->sort_order,
                        'is_active'   => (bool) $child->is_active,
                    ];
                @endphp
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;padding-left:28px;">
                            <span style="color:var(--text-3);font-size:.85rem;">↳</span>
                            <div>
                                <div style="font-weight:600;color:var(--text-1);">{{ $child->name }}</div>
                                @if($child->description)
                                    <div style="font-size:.72rem;color:var(--text-3);max-width:400px;">{{ $child->description }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td><code>{{ $child->slug }}</code></td>
                    <td>{{ $child->sort_order }}</td>
                    <td>{{ $child->templates_count }} template</td>
                    <td>
                        @if($child->is_active)
                            <span class="badge badge-approved">Aktif</span>
                        @else
                            <span class="badge badge-pending">Disembunyikan</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <button type="button" class="btn btn-ghost btn-sm btn-edit-cat" data-cat='@json($childPayload)'>
                                <i data-lucide="edit-2" style="width:12px;height:12px;"></i> Edit
                            </button>
                            <form method="POST" action="{{ route('admin.categories.toggle', $child) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $child->is_active ? 'btn-danger' : 'btn-success' }}">
                                    {{ $child->is_active ? 'Sembunyikan' : 'Aktifkan' }}
                                </button>
                            </form>
                            @if($child->templates_count === 0)
                                <form method="POST" action="{{ route('admin.categories.destroy', $child) }}" style="display:inline;" onsubmit="return confirm('Hapus sub-kategori {{ $child->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" style="color:#991B1B;">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:36px;color:var(--text-3);">
                        Belum ada kategori template. Klik "Tambah Kategori" untuk memulai.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── NATIVE DIALOG: TAMBAH / EDIT KATEGORI ─────────────────────────── --}}
<dialog id="categoryFormDialog" aria-labelledby="catDialogTitle" class="admin-dialog" style="width:min(520px,calc(100vw - 24px));max-height:calc(100dvh - 24px);overflow:hidden;">
    <div style="padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
        <h2 id="catDialogTitle" style="font-size:1.05rem;font-weight:700;color:var(--text-heading);">Tambah Kategori</h2>
        <button type="button" id="btnCloseCatDialog" class="btn btn-ghost btn-sm" aria-label="Tutup">
            <i data-lucide="x" style="width:15px;height:15px;"></i>
        </button>
    </div>

    <form id="categoryForm" method="POST" action="{{ route('admin.categories.store') }}" style="padding:22px;overflow-y:auto;max-height:calc(100dvh - 110px);display:flex;flex-direction:column;gap:14px;">
        @csrf
        <input type="hidden" name="_method" id="catMethodField" value="POST">

        <div>
            <label for="catParent" class="admin-label">Kategori Induk (Parent)</label>
            <select id="catParent" name="parent_id" class="admin-select">
                <option value="">— Tidak ada (Jadikan Kategori Induk) —</option>
                @foreach($parentOptions as $opt)
                    <option value="{{ $opt->id }}">{{ $opt->name }}</option>
                @endforeach
            </select>
            <div style="font-size:.7rem;color:var(--text-3);margin-top:4px;">Kosongkan untuk membuat kategori utama (mis. Wedding, Syukuran). Pilih induk untuk membuat sub-kategori (mis. Adat, Khitanan, Aqiqah).</div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
                <label for="catName" class="admin-label">Nama Kategori</label>
                <input type="text" id="catName" name="name" required placeholder="Misal: Aqiqah & Kelahiran" class="admin-input">
            </div>
            <div>
                <label for="catSlug" class="admin-label">Slug URL (Opsional)</label>
                <input type="text" id="catSlug" name="slug" placeholder="Otomatis dari nama" class="admin-input">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;align-items:end;">
            <div>
                <label for="catSort" class="admin-label">Urutan Tampil</label>
                <input type="number" id="catSort" name="sort_order" min="0" value="1" class="admin-input">
            </div>
            <label style="display:inline-flex;align-items:center;gap:8px;font-size:.82rem;cursor:pointer;padding-bottom:8px;">
                <input type="checkbox" id="catIsActive" name="is_active" value="1" checked>
                <span>Aktif &amp; Tampil di /template</span>
            </label>
        </div>

        <div>
            <label for="catDesc" class="admin-label">Deskripsi Singkat (Opsional)</label>
            <textarea id="catDesc" name="description" rows="2" class="admin-textarea" placeholder="Penjelasan singkat kategori..."></textarea>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:8px;border-top:1px solid var(--border);">
            <button type="button" id="btnCancelCatDialog" class="btn btn-ghost">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Kategori</button>
        </div>
    </form>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const dialog = document.getElementById('categoryFormDialog');
    const form = document.getElementById('categoryForm');
    const title = document.getElementById('catDialogTitle');
    const methodField = document.getElementById('catMethodField');
    const storeUrl = @json(route('admin.categories.store'));
    const updateBaseUrl = @json(url('admin/categories'));

    function openCreateModal(defaultParentId = '') {
        title.textContent = defaultParentId ? 'Tambah Sub-Kategori Baru' : 'Tambah Kategori Baru';
        form.action = storeUrl;
        methodField.value = 'POST';
        form.reset();
        document.getElementById('catParent').value = defaultParentId ? String(defaultParentId) : '';
        document.getElementById('catSort').value = 1;
        document.getElementById('catIsActive').checked = true;
        dialog.showModal();
    }

    function openEditModal(data) {
        title.textContent = 'Edit Kategori: ' + data.name;
        form.action = updateBaseUrl + '/' + data.id;
        methodField.value = 'PUT';
        document.getElementById('catParent').value = data.parent_id ? String(data.parent_id) : '';
        document.getElementById('catName').value = data.name || '';
        document.getElementById('catSlug').value = data.slug || '';
        document.getElementById('catSort').value = data.sort_order ?? 0;
        document.getElementById('catDesc').value = data.description || '';
        document.getElementById('catIsActive').checked = !!data.is_active;
        dialog.showModal();
    }

    document.getElementById('btnOpenNewCategory')?.addEventListener('click', () => openCreateModal(''));
    document.getElementById('btnCloseCatDialog')?.addEventListener('click', () => dialog.close());
    document.getElementById('btnCancelCatDialog')?.addEventListener('click', () => dialog.close());

    document.querySelectorAll('.btn-add-sub').forEach(btn => {
        btn.addEventListener('click', () => openCreateModal(btn.getAttribute('data-parent-id')));
    });

    document.querySelectorAll('.btn-edit-cat').forEach(btn => {
        btn.addEventListener('click', () => {
            const data = JSON.parse(btn.getAttribute('data-cat'));
            openEditModal(data);
        });
    });
});
</script>
@endsection

