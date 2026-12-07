@extends('layouts.admin')

@section('title', 'Undangan Klien & PIN Portal')
@section('page-title', 'Undangan Klien & Portal PIN')

@section('content')
<div class="page-header" style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;">
    <div>
        <h1>Undangan Klien &amp; Portal PIN</h1>
        <p>Buat undangan Terima Jadi, kelola kontennya, atur PIN Portal untuk pengantin, dan transfer kepemilikan jika klien membuat akun.</p>
    </div>
    <div style="display:flex;gap:10px;align-items:center;">
        <button type="button" class="btn btn-primary" id="btnOpenCreateInvitation">
            <i data-lucide="plus-circle" style="width:15px;height:15px;"></i> Buat Undangan Terima Jadi
        </button>
    </div>
</div>

{{-- ── ONE-TIME FLASH BANNER: PORTAL CREDENTIALS & WA HANDOFF ── --}}
@if(session('created_portal_info'))
    @php
        $info = session('created_portal_info');
    @endphp
    <div class="card" style="margin-bottom:22px;border-color:rgba(5,150,105,.35);background:linear-gradient(135deg,#e1f8f0 0%,#ffffff 75%);">
        <div style="padding:22px;">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:14px;">
                <div>
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--mint-deep);margin-bottom:4px;">
                        Akses Portal Pengantin Siap Diserahkan
                    </div>
                    <h2 style="font-size:1.08rem;font-weight:800;color:var(--text-heading);margin:0;">{{ $info['title'] }}</h2>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <button type="button" class="btn btn-primary btn-sm" id="btnCopyWaHandoff">
                        <i data-lucide="copy" style="width:14px;height:14px;"></i> Salin Pesan Serah Terima WA
                    </button>
                    <a href="https://wa.me/?text={{ rawurlencode($info['wa_text']) }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost btn-sm">
                        <i data-lucide="message-circle" style="width:14px;height:14px;"></i> Kirim via WhatsApp
                    </a>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px;">
                <div style="background:#ffffff;border:1px solid rgba(5,150,105,.18);border-radius:14px;padding:12px 14px;">
                    <div style="font-size:.72rem;color:var(--text-3);font-weight:600;margin-bottom:4px;">Link Undangan Publik</div>
                    <div style="font-size:.82rem;color:var(--text-heading);word-break:break-all;font-weight:600;">{{ $info['public_url'] }}</div>
                </div>
                <div style="background:#ffffff;border:1px solid rgba(5,150,105,.18);border-radius:14px;padding:12px 14px;">
                    <div style="font-size:.72rem;color:var(--text-3);font-weight:600;margin-bottom:4px;">Portal Pengantin (Tamu, WA &amp; RSVP)</div>
                    <div style="font-size:.82rem;color:var(--text-heading);word-break:break-all;font-weight:600;">{{ $info['portal_url'] }}</div>
                </div>
                <div style="background:#ffffff;border:1.5px solid var(--mint-deep);border-radius:14px;padding:12px 14px;">
                    <div style="font-size:.72rem;color:var(--mint-dark);font-weight:700;margin-bottom:4px;">PIN Akses Portal</div>
                    <div style="font-size:1.3rem;font-weight:800;letter-spacing:.2em;color:var(--mint-deep);font-family:monospace;">{{ $info['pin'] }}</div>
                </div>
            </div>

            <textarea id="waHandoffText" readonly style="position:absolute;left:-9999px;">{{ $info['wa_text'] }}</textarea>
        </div>
    </div>
@endif

{{-- ── FILTER & SEARCH BAR ─────────────────────────────────────── --}}
<div class="card" style="margin-bottom:20px;">
    <div style="padding:16px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('admin.invitations.index', array_filter(['q' => $search, 'type' => 'all'])) }}"
               class="btn btn-sm {{ $filter === 'all' ? 'btn-primary' : 'btn-ghost' }}">
                Semua Undangan
            </a>
            <a href="{{ route('admin.invitations.index', array_filter(['q' => $search, 'type' => 'concierge'])) }}"
               class="btn btn-sm {{ $filter === 'concierge' ? 'btn-primary' : 'btn-ghost' }}">
                Terima Jadi (Concierge)
            </a>
            <a href="{{ route('admin.invitations.index', array_filter(['q' => $search, 'type' => 'diy'])) }}"
               class="btn btn-sm {{ $filter === 'diy' ? 'btn-primary' : 'btn-ghost' }}">
                Buat Sendiri (DIY)
            </a>
        </div>

        <form method="GET" action="{{ route('admin.invitations.index') }}" style="display:flex;gap:8px;align-items:center;">
            <input type="hidden" name="type" value="{{ $filter }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul, slug, nama/email..."
                   class="admin-input" style="width:240px;padding:8px 12px;">
            <button type="submit" class="btn btn-ghost btn-sm">Cari</button>
        </form>
    </div>
</div>

{{-- ── INVITATIONS TABLE ───────────────────────────────────────── --}}
<div class="card">
    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Undangan &amp; Template</th>
                    <th>Pemilik / Info Klien</th>
                    <th>Status &amp; Aktif</th>
                    <th>Portal PIN &amp; Data</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invitations as $inv)
                    @php
                        $cfg = $inv->custom_config ?? [];
                        $isConcierge = (bool) ($cfg['is_concierge'] ?? false);
                        $pinEnabled = (bool) ($cfg['client_pin_enabled'] ?? false);
                        $canEdit = (bool) ($cfg['client_can_edit'] ?? false);
                    @endphp
                    <tr>
                        <td style="vertical-align:top;">
                            <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:4px;">
                                <span style="font-weight:700;color:var(--text-heading);font-size:.92rem;">{{ $inv->title }}</span>
                                @if($isConcierge)
                                    <span class="badge badge-approved" style="font-size:.66rem;">Terima Jadi</span>
                                @else
                                    <span class="badge" style="background:var(--peach-light);color:#c2410c;font-size:.66rem;">DIY</span>
                                @endif
                            </div>
                            <div style="font-size:.76rem;color:var(--text-3);">
                                Template: <span style="color:var(--text-body);font-weight:600;">{{ $inv->template->name ?? '-' }}</span>
                                &bull; <code style="color:var(--mint-dark);background:var(--mint-soft);padding:2px 6px;border-radius:6px;">/u/{{ $inv->slug }}</code>
                            </div>
                        </td>

                        <td style="vertical-align:top;font-size:.82rem;">
                            <div style="font-weight:600;color:var(--text-heading);">{{ $inv->user->name ?? 'Admin' }}</div>
                            <div style="font-size:.74rem;color:var(--text-3);">{{ $inv->user->email ?? '-' }}</div>
                            @if(!empty($cfg['client_name']) || !empty($cfg['client_whatsapp']))
                                <div style="margin-top:6px;padding-top:5px;border-top:1px dashed var(--border-subtle);font-size:.74rem;color:#b45309;font-weight:600;">
                                    Klien: {{ $cfg['client_name'] ?? '-' }}
                                    @if(!empty($cfg['client_whatsapp']))
                                        ({{ $cfg['client_whatsapp'] }})
                                    @endif
                                </div>
                            @endif
                        </td>

                        <td style="vertical-align:top;">
                            @if($inv->isExpired())
                                <span class="badge badge-rejected">Expired</span>
                            @elseif($inv->status === 'published')
                                <span class="badge badge-approved">Published</span>
                            @elseif($inv->status === 'inactive')
                                <span class="badge" style="background:#f4f4f5;color:#52525b;">Nonaktif</span>
                            @else
                                <span class="badge badge-pending">Draft</span>
                            @endif
                            <div style="font-size:.73rem;color:var(--text-3);margin-top:6px;">
                                Sisa {{ $inv->remainingDays() }} hari<br>
                                <span style="font-size:.7rem;">Harga: Rp {{ number_format((float) $inv->price_paid, 0, ',', '.') }}</span>
                            </div>
                        </td>

                        <td style="vertical-align:top;font-size:.78rem;">
                            <div style="margin-bottom:4px;">
                                @if($pinEnabled)
                                    <span style="color:var(--mint-deep);font-weight:700;">PIN Portal Aktif</span>
                                    @if($canEdit)
                                        <span style="color:#d97706;font-size:.72rem;font-weight:600;"> (+ Edit Ringan)</span>
                                    @endif
                                @else
                                    <span style="color:var(--text-3);">PIN Belum Aktif</span>
                                @endif
                            </div>
                            <div style="color:var(--text-3);font-size:.73rem;">
                                {{ $inv->guests_count }} tamu &bull; {{ $inv->rsvps_count }} RSVP &bull; {{ $inv->wishes_count }} ucapan
                            </div>
                            <div style="margin-top:5px;">
                                <a href="{{ route('portal.show', $inv->slug) }}" target="_blank" rel="noopener noreferrer"
                                   style="font-size:.74rem;color:var(--mint-deep);font-weight:600;text-decoration:underline;">
                                    /portal/{{ $inv->slug }}
                                </a>
                            </div>
                        </td>

                        <td style="vertical-align:top;text-align:right;">
                            <div style="display:inline-flex;gap:6px;flex-wrap:wrap;justify-content:flex-end;">
                                <a href="{{ route('customer.invitations.show', $inv) }}" class="btn btn-primary btn-sm">
                                    <i data-lucide="pencil" style="width:13px;height:13px;"></i> Isi / Kelola Konten
                                </a>
                                <button type="button"
                                        class="btn btn-ghost btn-sm btn-open-pin-modal"
                                        data-action="{{ route('admin.invitations.pin', $inv) }}"
                                        data-title="{{ $inv->title }}"
                                        data-portal-url="{{ route('portal.show', $inv->slug) }}"
                                        data-pin-enabled="{{ $pinEnabled ? '1' : '0' }}"
                                        data-can-edit="{{ $canEdit ? '1' : '0' }}">
                                    <i data-lucide="key-round" style="width:13px;height:13px;"></i> Portal &amp; PIN
                                </button>
                                <button type="button"
                                        class="btn btn-ghost btn-sm btn-open-transfer-modal"
                                        data-action="{{ route('admin.invitations.transfer', $inv) }}"
                                        data-title="{{ $inv->title }}"
                                        data-current-owner="{{ $inv->user->name ?? 'Admin' }} ({{ $inv->user->email ?? '-' }})">
                                    <i data-lucide="arrow-right-left" style="width:13px;height:13px;"></i> Transfer Akun
                                </button>
                                <a href="{{ route('invitation.public', $inv->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost btn-sm" title="Lihat Undangan Publik">
                                    <i data-lucide="external-link" style="width:13px;height:13px;"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:36px;text-align:center;color:var(--text-3);">
                            Belum ada data undangan yang cocok dengan filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($invitations->hasPages())
        <div style="padding:16px 20px;border-top:1px solid var(--border);">
            {{ $invitations->links() }}
        </div>
    @endif
</div>

{{-- ── MODAL 1: BUAT UNDANGAN TERIMA JADI ─────────────────────── --}}
<dialog id="modalCreateInvitation" class="admin-dialog" style="max-width:620px;width:92%;">
    <form method="POST" action="{{ route('admin.invitations.store') }}" style="padding:24px;">
        @csrf
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--border);">
            <h3 style="margin:0;font-size:1.05rem;font-weight:700;color:var(--text-heading);">Buat Undangan Terima Jadi (Admin)</h3>
            <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalCreateInvitation').close()">Tutup</button>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-bottom:14px;">
            <div>
                <label for="create_template_id" class="admin-label">Pilih Template</label>
                <select id="create_template_id" name="template_id" required class="admin-select">
                    @foreach($templates as $tpl)
                        <option value="{{ $tpl->id }}">{{ $tpl->name }} (DIY Rp {{ number_format((float) $tpl->price, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="create_price_paid" class="admin-label">Harga Kesepakatan (Rp)</label>
                <input type="number" id="create_price_paid" name="price_paid" required min="0"
                       value="{{ old('price_paid', $landingSettings['concierge_price']) }}" class="admin-input">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-bottom:14px;">
            <div>
                <label for="create_title" class="admin-label">Judul Undangan</label>
                <input type="text" id="create_title" name="title" required placeholder="cth: The Wedding of Raka & Nia"
                       value="{{ old('title') }}" class="admin-input">
            </div>
            <div>
                <label for="create_slug" class="admin-label">Slug URL (Opsional)</label>
                <input type="text" id="create_slug" name="slug" placeholder="otomatis-dari-judul"
                       value="{{ old('slug') }}" class="admin-input">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-bottom:14px;">
            <div>
                <label for="create_client_name" class="admin-label">Nama Klien / Pengantin</label>
                <input type="text" id="create_client_name" name="client_name" placeholder="cth: Raka & Nia"
                       value="{{ old('client_name') }}" class="admin-input">
            </div>
            <div>
                <label for="create_client_whatsapp" class="admin-label">WhatsApp Klien</label>
                <input type="text" id="create_client_whatsapp" name="client_whatsapp" placeholder="0812xxxx"
                       value="{{ old('client_whatsapp') }}" class="admin-input">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:18px;">
            <div>
                <label for="create_status" class="admin-label">Status Awal</label>
                <select id="create_status" name="status" class="admin-select">
                    <option value="published">Langsung Published</option>
                    <option value="draft">Draft (Disiapkan Dulu)</option>
                </select>
            </div>
            <div>
                <label for="create_client_pin" class="admin-label">PIN Portal (Opsional)</label>
                <input type="text" id="create_client_pin" name="client_pin" inputmode="numeric" placeholder="Kosong = Acak 6 digit" class="admin-input">
            </div>
            <div>
                <label for="create_user_id" class="admin-label">Akun Pemilik (Opsional)</label>
                <select id="create_user_id" name="user_id" class="admin-select">
                    <option value="">Dikelola Admin (Tanpa Akun Klien)</option>
                    @foreach($customers as $cust)
                        <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->email }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:12px;border-top:1px solid var(--border);">
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalCreateInvitation').close()">Batal</button>
            <button type="submit" class="btn btn-primary">Buat Undangan &amp; Generate PIN</button>
        </div>
    </form>
</dialog>

{{-- ── MODAL 2: KELOLA PORTAL & PIN ───────────────────────────── --}}
<dialog id="modalPortalPin" class="admin-dialog" style="max-width:480px;width:92%;">
    <form method="POST" id="formPortalPin" action="" style="padding:24px;">
        @csrf
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid var(--border);">
            <h3 style="margin:0;font-size:1.02rem;font-weight:700;color:var(--text-heading);">Atur Portal PIN Pengantin</h3>
            <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalPortalPin').close()">Tutup</button>
        </div>
        <p id="pinModalTitle" style="font-size:.86rem;color:var(--mint-deep);margin:0 0 12px;font-weight:700;"></p>

        <div style="margin-bottom:14px;background:var(--mint-soft);border:1px solid rgba(5,150,105,.2);border-radius:12px;padding:10px 12px;font-size:.78rem;">
            Link Portal: <a id="pinModalPortalLink" href="#" target="_blank" rel="noopener noreferrer" style="color:var(--mint-dark);font-weight:600;word-break:break-all;"></a>
        </div>

        <div style="margin-bottom:14px;">
            <label style="display:flex;align-items:center;gap:8px;font-size:.84rem;cursor:pointer;margin-bottom:8px;color:var(--text-heading);font-weight:500;">
                <input type="checkbox" name="client_pin_enabled" id="pinModalEnabled" value="1">
                <span>Aktifkan Portal PIN untuk Pengantin</span>
            </label>
            <label style="display:flex;align-items:center;gap:8px;font-size:.84rem;cursor:pointer;color:var(--text-heading);font-weight:500;">
                <input type="checkbox" name="client_can_edit" id="pinModalCanEdit" value="1">
                <span>Izinkan Klien Edit Teks Dasar (Judul &amp; Kutipan)</span>
            </label>
        </div>

        <div style="margin-bottom:12px;">
            <label for="pinModalNewPin" class="admin-label">
                Ganti PIN Baru (4-8 digit, kosongkan jika tidak mengganti PIN)
            </label>
            <input type="text" name="client_pin" id="pinModalNewPin" inputmode="numeric" placeholder="cth: 482910" class="admin-input">
        </div>

        <label style="display:flex;align-items:center;gap:8px;font-size:.8rem;color:#b45309;font-weight:600;cursor:pointer;margin-bottom:18px;">
            <input type="checkbox" name="generate_random" id="pinModalRandom" value="1">
            <span>Atau buat PIN acak 6 digit baru otomatis (keluar sesi lama)</span>
        </label>

        <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:12px;border-top:1px solid var(--border);">
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalPortalPin').close()">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Pengaturan PIN</button>
        </div>
    </form>
</dialog>

{{-- ── MODAL 3: TRANSFER KEPEMILIKAN KE AKUN CUSTOMER ─────────── --}}
<dialog id="modalTransferOwner" class="admin-dialog" style="max-width:480px;width:92%;">
    <form method="POST" id="formTransferOwner" action="" style="padding:24px;">
        @csrf
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid var(--border);">
            <h3 style="margin:0;font-size:1.02rem;font-weight:700;color:var(--text-heading);">Transfer Kepemilikan ke Akun Klien</h3>
            <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalTransferOwner').close()">Tutup</button>
        </div>

        <p id="transferModalTitle" style="font-size:.88rem;color:var(--text-heading);font-weight:700;margin:0 0 4px;"></p>
        <p id="transferModalOwner" style="font-size:.78rem;color:var(--text-3);margin:0 0 14px;"></p>

        <div style="background:var(--mint-soft);border:1px solid rgba(5,150,105,.22);border-radius:12px;padding:12px;font-size:.78rem;color:var(--mint-dark);margin-bottom:16px;line-height:1.5;">
            100% pengaturan undangan, foto galeri, daftar tamu, RSVP, ucapan, masa aktif, dan link publik <code>/u/slug</code> akan otomatis berpindah ke Dashboard Customer milik email tujuan tanpa mengubah link tamu.
        </div>

        <div style="margin-bottom:18px;">
            <label for="transferCustomerEmail" class="admin-label">
                Email Akun Customer Tujuan
            </label>
            <input type="email" name="customer_email" id="transferCustomerEmail" list="customerEmailsList" required
                   placeholder="pengantin@email.com" class="admin-input">
            <datalist id="customerEmailsList">
                @foreach($customers as $cust)
                    <option value="{{ $cust->email }}">{{ $cust->name }}</option>
                @endforeach
            </datalist>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:12px;border-top:1px solid var(--border);">
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalTransferOwner').close()">Batal</button>
            <button type="submit" class="btn btn-primary">Transfer Sekarang</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
    document.getElementById('btnOpenCreateInvitation')?.addEventListener('click', () => {
        document.getElementById('modalCreateInvitation')?.showModal();
    });

    document.getElementById('btnCopyWaHandoff')?.addEventListener('click', async function () {
        const txt = document.getElementById('waHandoffText')?.value || '';
        if (!txt) return;
        try {
            await navigator.clipboard.writeText(txt);
            const original = this.innerHTML;
            this.textContent = 'Pesan WA Disalin!';
            setTimeout(() => { this.innerHTML = original; }, 2200);
        } catch (e) {
            alert('Gagal menyalin otomatis. Gunakan tombol Kirim via WhatsApp.');
        }
    });

    document.querySelectorAll('.btn-open-pin-modal').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('formPortalPin').action = btn.dataset.action;
            document.getElementById('pinModalTitle').textContent = btn.dataset.title;
            const link = document.getElementById('pinModalPortalLink');
            link.href = btn.dataset.portalUrl;
            link.textContent = btn.dataset.portalUrl;
            document.getElementById('pinModalEnabled').checked = btn.dataset.pinEnabled === '1';
            document.getElementById('pinModalCanEdit').checked = btn.dataset.canEdit === '1';
            document.getElementById('pinModalNewPin').value = '';
            document.getElementById('pinModalRandom').checked = false;
            document.getElementById('modalPortalPin').showModal();
        });
    });

    document.querySelectorAll('.btn-open-transfer-modal').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('formTransferOwner').action = btn.dataset.action;
            document.getElementById('transferModalTitle').textContent = btn.dataset.title;
            document.getElementById('transferModalOwner').textContent = 'Pemilik saat ini: ' + btn.dataset.currentOwner;
            document.getElementById('transferCustomerEmail').value = '';
            document.getElementById('modalTransferOwner').showModal();
        });
    });
</script>
@endpush
