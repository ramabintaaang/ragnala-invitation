<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Pengantin — {{ $invitation->title }} | Invitation by Ragnala</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --bg-canvas: #FAEDE8;
            --surface: #FFFFFF;
            --surface-soft: #FAF8F7;
            --border: #EFE6E1;
            --text-1: #18181B;
            --text-2: #52525B;
            --text-3: #71717A;
            --emerald: #059669;
            --emerald-dark: #047857;
            --emerald-bg: #E1F8F0;
            --coral: #F87171;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Outfit', system-ui, -apple-system, sans-serif;
            background: var(--bg-canvas);
            color: var(--text-1);
            min-height: 100vh;
            padding: 20px 14px 48px;
        }
        .portal-wrap {
            max-width: 1120px;
            margin: 0 auto;
        }
        .topbar {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 10px 30px rgba(24,24,27,0.04);
            margin-bottom: 18px;
        }
        .brand-row { display: flex; align-items: center; gap: 12px; }
        .brand-logo {
            width: 42px; height: 42px; border-radius: 12px;
            background: linear-gradient(135deg, #9E691A, #DFAC42, #FFF5C2);
            padding: 2px; flex-shrink: 0;
        }
        .brand-logo-inner {
            width: 100%; height: 100%; background: #fff; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; padding: 5px;
        }
        .brand-logo-inner img { width: 100%; height: 100%; object-fit: contain; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 9px 15px; border-radius: 12px; font-weight: 700; font-size: .82rem;
            border: 1px solid transparent; cursor: pointer; text-decoration: none;
            transition: all .15s ease; font-family: inherit;
        }
        .btn-primary { background: var(--emerald); color: #fff; }
        .btn-primary:hover { background: var(--emerald-dark); }
        .btn-soft { background: var(--surface-soft); color: var(--text-1); border-color: var(--border); }
        .btn-soft:hover { background: #F3ECE9; }
        .btn-emerald-soft { background: var(--emerald-bg); color: #065F46; }
        .btn-emerald-soft:hover { background: #D1FAE5; }
        .btn-danger-soft { background: #FEF2F2; color: #B91C1C; border-color: #FECACA; }
        .btn-danger-soft:hover { background: #FEE2E2; }
        .btn-sm { padding: 7px 11px; font-size: .76rem; border-radius: 10px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 16px 18px;
        }
        .stat-label { font-size: .75rem; font-weight: 600; color: var(--text-3); margin-bottom: 6px; }
        .stat-val { font-size: 1.6rem; font-weight: 900; color: var(--text-1); line-height: 1.1; }

        .tabs-bar {
            display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px;
        }
        .tab-btn {
            padding: 10px 16px; border-radius: 14px; border: 1px solid var(--border);
            background: rgba(255,255,255,.7); color: var(--text-2); font-weight: 700;
            font-size: .84rem; cursor: pointer; font-family: inherit;
            display: inline-flex; align-items: center; gap: 7px;
        }
        .tab-btn.active {
            background: var(--text-1); color: #fff; border-color: var(--text-1);
        }

        .panel-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 20px 22px;
            box-shadow: 0 10px 30px rgba(24,24,27,0.03);
        }
        .panel-section { display: none; }
        .panel-section.active { display: block; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 12px;
        }
        .field-label { display: block; font-size: .76rem; font-weight: 700; color: var(--text-2); margin-bottom: 5px; }
        .field-input, .field-textarea {
            width: 100%; padding: 10px 12px; border-radius: 12px;
            border: 1px solid #E4E4E7; background: var(--surface-soft);
            color: var(--text-1); font-size: .84rem; font-family: inherit;
        }
        .field-input:focus, .field-textarea:focus {
            outline: none; border-color: var(--emerald); background: #fff;
            box-shadow: 0 0 0 3px rgba(5,150,105,.12);
        }

        .list-table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        .list-table th {
            text-align: left; font-size: .74rem; text-transform: uppercase; letter-spacing: .04em;
            color: var(--text-3); padding: 10px 12px; border-bottom: 1px solid var(--border);
        }
        .list-table td {
            padding: 13px 12px; border-bottom: 1px solid #F4F4F5; font-size: .84rem; vertical-align: middle;
        }
        .badge {
            display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px;
            font-size: .7rem; font-weight: 700;
        }
        .badge-green { background: var(--emerald-bg); color: #065F46; }
        .badge-gray { background: #F4F4F5; color: #52525B; }
        .badge-red { background: #FEF2F2; color: #B91C1C; }
        .badge-gold { background: #FEF3C7; color: #92400E; }

        .toast {
            position: fixed; bottom: 20px; right: 20px; z-index: 9999;
            background: var(--text-1); color: #fff; padding: 11px 16px; border-radius: 12px;
            font-size: .82rem; font-weight: 600; box-shadow: 0 12px 30px rgba(0,0,0,.2);
            display: none;
        }
    </style>
</head>
<body>
<div class="portal-wrap">

    {{-- ── TOPBAR ──────────────────────────────────────────── --}}
    <header class="topbar">
        <div class="brand-row">
            <div class="brand-logo">
                <div class="brand-logo-inner">
                    <img src="/images/branding/ragnala-symbol-gold.svg" alt="Invitation by Ragnala">
                </div>
            </div>
            <div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    <h1 style="margin:0;font-size:1.15rem;font-weight:900;">{{ $invitation->title }}</h1>
                    <span class="badge badge-green">Aktif {{ $invitation->remainingDays() }} hari lagi</span>
                </div>
                <div style="font-size:.78rem;color:var(--text-3);margin-top:2px;">
                    Portal Pengantin &bull; Template {{ $invitation->template->name ?? '-' }} &bull; Link:
                    <code style="color:var(--text-1);">/u/{{ $invitation->slug }}</code>
                </div>
            </div>
        </div>

        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <button type="button" class="btn btn-soft btn-sm" id="btnCopyPublicUrl"
                    data-url="{{ route('invitation.public', $invitation->slug) }}">
                <i data-lucide="copy" style="width:14px;height:14px;"></i> Salin Link Undangan
            </button>
            <a href="{{ route('invitation.public', $invitation->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-emerald-soft btn-sm">
                <i data-lucide="external-link" style="width:14px;height:14px;"></i> Buka Undangan
            </a>
            <form method="POST" action="{{ route('portal.logout', $invitation->slug) }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-danger-soft btn-sm">
                    <i data-lucide="lock" style="width:14px;height:14px;"></i> Kunci Portal
                </button>
            </form>
        </div>
    </header>

    {{-- ── STATS CARDS ─────────────────────────────────────── --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Tamu Undangan</div>
            <div class="stat-val" id="statTotalGuests">{{ $stats['total_guests'] }}</div>
            <div style="font-size:.73rem;color:var(--emerald);font-weight:700;margin-top:4px;">
                {{ $guests->whereIn('status', ['opened', 'confirmed'])->count() }} sudah membuka undangan
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Konfirmasi Hadir</div>
            <div class="stat-val" style="color:var(--emerald);">{{ $stats['rsvp_attending'] }} <span style="font-size:.82rem;font-weight:600;color:var(--text-3);">orang</span></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Tidak Bisa Hadir</div>
            <div class="stat-val" style="color:#DC2626;">{{ $stats['rsvp_declined'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Ucapan &amp; Doa</div>
            <div class="stat-val" id="statTotalWishes">{{ $stats['total_wishes'] }}</div>
        </div>
    </div>

    {{-- ── NAVIGATION TABS ─────────────────────────────────── --}}
    <div class="tabs-bar" role="tablist">
        <button type="button" class="tab-btn active" data-tab="tab-guests">
            <i data-lucide="send" style="width:15px;height:15px;"></i> Kirim WA &amp; Buku Tamu
        </button>
        <button type="button" class="tab-btn" data-tab="tab-rsvps">
            <i data-lucide="calendar-check-2" style="width:15px;height:15px;"></i> Rekap RSVP ({{ $rsvps->count() }})
        </button>
        <button type="button" class="tab-btn" data-tab="tab-wishes">
            <i data-lucide="heart-handshake" style="width:15px;height:15px;"></i> Doa &amp; Ucapan ({{ $wishes->count() }})
        </button>
        @if($canEdit)
            <button type="button" class="tab-btn" data-tab="tab-basic">
                <i data-lucide="pencil" style="width:15px;height:15px;"></i> Edit Teks Undangan
            </button>
        @endif
    </div>

    {{-- ── TAB 1: TAMU & KIRIM WHATSAPP ────────────────────── --}}
    <section id="tab-guests" class="panel-card panel-section active">
        <h2 style="margin:0 0 4px;font-size:1.05rem;font-weight:800;">Tambah Tamu &amp; Sebar Undangan WhatsApp</h2>
        <p style="margin:0 0 16px;font-size:.82rem;color:var(--text-3);">
            Setiap tamu mendapat link khusus (<code>?to=KODE</code>) agar nama tamu otomatis tercetak di sampul undangan.
        </p>

        <form id="formAddGuest" style="background:var(--surface-soft);border:1px solid var(--border);border-radius:16px;padding:16px;margin-bottom:18px;">
            <div class="form-grid">
                <div>
                    <label for="guest_name" class="field-label">Nama Tamu *</label>
                    <input type="text" id="guest_name" name="name" required placeholder="cth: Bpk. Budi Santoso &amp; Keluarga" class="field-input">
                </div>
                <div>
                    <label for="guest_phone" class="field-label">Nomor WhatsApp (Opsional)</label>
                    <input type="text" id="guest_phone" name="phone" placeholder="0812xxxx / 62812xxxx" class="field-input">
                </div>
                <div>
                    <label for="guest_category" class="field-label">Kategori</label>
                    <input type="text" id="guest_category" name="category" value="Umum" placeholder="Keluarga / Teman / VIP" class="field-input">
                </div>
                <div>
                    <label for="guest_seats" class="field-label">Kuota Kursi</label>
                    <input type="number" id="guest_seats" name="max_seats" value="2" min="1" max="20" class="field-input">
                </div>
            </div>
            <div style="margin-top:12px;display:flex;justify-content:flex-end;">
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="user-plus" style="width:15px;height:15px;"></i> Tambah Tamu
                </button>
            </div>
        </form>

        <x-wa-message-composer :invitation="$invitation" :save-url="route('portal.wa-template', $invitation->slug)" />

        <div style="overflow-x:auto;">
            <table class="list-table" id="guestsTable">
                <thead>
                    <tr>
                        <th>Nama Tamu</th>
                        <th>Kategori</th>
                        <th>WhatsApp</th>
                        <th>Kode Link</th>
                        <th>Status</th>
                        <th style="text-align:right;">Aksi Sebar</th>
                    </tr>
                </thead>
                <tbody id="guestsTbody">
                    @forelse($guests as $guest)
                        @php
                            $guestUrl = route('invitation.public', $invitation->slug) . '?to=' . $guest->code;
                            $guestPhone = $guest->phone_number ?? $guest->phone ?? '';
                        @endphp
                        <tr data-guest-id="{{ $guest->id }}">
                            <td>
                                <div style="font-weight:700;">{{ $guest->name }}</div>
                                <div style="font-size:.73rem;color:var(--text-3);">Kuota {{ $guest->max_seats }} orang</div>
                            </td>
                            <td><span class="badge badge-gray">{{ $guest->category ?? 'Umum' }}</span></td>
                            <td style="font-size:.8rem;color:var(--text-2);">{{ $guestPhone ?: '-' }}</td>
                            <td><code style="font-size:.78rem;color:#065F46;background:#E1F8F0;padding:3px 7px;border-radius:6px;">{{ $guest->code }}</code></td>
                            <td>
                                @if($guest->status === 'opened')
                                    <span class="badge badge-green">Sudah Dibuka</span>
                                @elseif($guest->status === 'confirmed')
                                    <span class="badge badge-green">Sudah Konfirmasi</span>
                                @else
                                    <span class="badge badge-gray">Belum Dibuka</span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex;gap:6px;flex-wrap:wrap;justify-content:flex-end;">
                                    <button type="button" class="btn btn-soft btn-sm btn-copy-guest"
                                            data-name="{{ $guest->name }}" data-url="{{ $guestUrl }}">
                                        Salin Pesan
                                    </button>
                                    <button type="button" class="btn btn-emerald-soft btn-sm btn-send-wa"
                                            data-name="{{ $guest->name }}" data-phone="{{ $guestPhone }}" data-url="{{ $guestUrl }}">
                                        Kirim WA
                                    </button>
                                    <button type="button" class="btn btn-danger-soft btn-sm btn-delete-guest"
                                            data-id="{{ $guest->id }}">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyGuestsRow">
                            <td colspan="6" style="text-align:center;color:var(--text-3);padding:26px;">
                                Belum ada tamu. Tambahkan tamu di formulir di atas untuk mulai menyebar link undangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ── TAB 2: REKAP RSVP ───────────────────────────────── --}}
    <section id="tab-rsvps" class="panel-card panel-section">
        <h2 style="margin:0 0 4px;font-size:1.05rem;font-weight:800;">Rekap Konfirmasi Kehadiran (RSVP)</h2>
        <p style="margin:0 0 12px;font-size:.82rem;color:var(--text-3);">Daftar tamu yang mengisi konfirmasi kehadiran dari halaman undangan.</p>

        <div style="overflow-x:auto;">
            <table class="list-table">
                <thead>
                    <tr>
                        <th>Nama Pengirim</th>
                        <th>Status</th>
                        <th>Jumlah Tamu</th>
                        <th>Catatan</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rsvps as $rsvp)
                        <tr>
                            <td style="font-weight:700;">{{ $rsvp->sender_name }}</td>
                            <td>
                                @if($rsvp->attendance_status === 'attending')
                                    <span class="badge badge-green">Hadir</span>
                                @elseif($rsvp->attendance_status === 'not_attending')
                                    <span class="badge badge-red">Tidak Hadir</span>
                                @else
                                    <span class="badge badge-gray">{{ $rsvp->attendance_status }}</span>
                                @endif
                            </td>
                            <td>{{ $rsvp->total_guests }} orang</td>
                            <td style="color:var(--text-2);">{{ $rsvp->notes ?: '-' }}</td>
                            <td style="font-size:.76rem;color:var(--text-3);">{{ $rsvp->created_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:var(--text-3);padding:26px;">
                                Belum ada konfirmasi RSVP yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ── TAB 3: DOA & UCAPAN ─────────────────────────────── --}}
    <section id="tab-wishes" class="panel-card panel-section">
        <h2 style="margin:0 0 4px;font-size:1.05rem;font-weight:800;">Moderasi Doa &amp; Ucapan Tamu</h2>
        <p style="margin:0 0 16px;font-size:.82rem;color:var(--text-3);">Sematkan ucapan favorit atau hapus ucapan yang tidak sesuai.</p>

        <div style="display:grid;gap:12px;">
            @forelse($wishes as $wish)
                <div class="wish-item" data-wish-id="{{ $wish->id }}"
                     style="border:1px solid var(--border);border-radius:16px;padding:15px 16px;background:var(--surface-soft);display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                    <div style="flex:1;min-width:220px;">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap;">
                            <span style="font-weight:800;">{{ $wish->sender_name }}</span>
                            @if($wish->is_pinned)
                                <span class="badge badge-gold wish-pin-badge">Disematkan</span>
                            @endif
                            <span style="font-size:.74rem;color:var(--text-3);">{{ $wish->created_at?->diffForHumans() }}</span>
                        </div>
                        <p style="margin:0;font-size:.86rem;line-height:1.5;color:var(--text-2);">{{ $wish->message }}</p>
                    </div>

                    <div style="display:flex;align-items:flex-start;gap:6px;">
                        <button type="button" class="btn btn-soft btn-sm btn-toggle-pin" data-id="{{ $wish->id }}">
                            {{ $wish->is_pinned ? 'Lepas Semat' : 'Sematkan' }}
                        </button>
                        <button type="button" class="btn btn-danger-soft btn-sm btn-delete-wish" data-id="{{ $wish->id }}">
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div style="text-align:center;color:var(--text-3);padding:26px;">
                    Belum ada ucapan doa dari tamu.
                </div>
            @endforelse
        </div>
    </section>

    {{-- ── TAB 4: EDIT RINGAN (OPSIONAL DARI ADMIN) ────────── --}}
    @if($canEdit)
        <section id="tab-basic" class="panel-card panel-section">
            <h2 style="margin:0 0 4px;font-size:1.05rem;font-weight:800;">Edit Teks Dasar Undangan</h2>
            <p style="margin:0 0 16px;font-size:.82rem;color:var(--text-3);">
                Admin mengizinkan Anda mengubah judul dan kutipan ayat/puisi undangan. Untuk perubahan tata letak penuh, hubungi Admin atau buat akun Dashboard.
            </p>

            <form id="formBasicEdit" style="display:grid;gap:14px;max-width:680px;">
                <div>
                    <label for="basic_title" class="field-label">Judul Undangan</label>
                    <input type="text" id="basic_title" name="title" required value="{{ $invitation->title }}" class="field-input">
                </div>
                <div>
                    <label for="basic_quote_title" class="field-label">Sumber / Judul Kutipan</label>
                    <input type="text" id="basic_quote_title" name="quote_title" value="{{ $invitation->quote_title }}" class="field-input">
                </div>
                <div>
                    <label for="basic_quote_content" class="field-label">Isi Kutipan / Ayat</label>
                    <textarea id="basic_quote_content" name="quote_content" rows="4" class="field-textarea">{{ $invitation->quote_content }}</textarea>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan Teks</button>
                </div>
            </form>
        </section>
    @endif
</div>

<div class="toast" id="portalToast" role="status"></div>

<script>
    lucide.createIcons();

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const portalSlug = @json($invitation->slug);
    const routes = {
        guestSave: @json(route('portal.guests.save', $invitation->slug)),
        guestDeleteBase: @json(url('/portal/' . $invitation->slug . '/guests')),
        wishPinBase: @json(url('/portal/' . $invitation->slug . '/wishes')),
        basicUpdate: @json(route('portal.basic', $invitation->slug)),
    };

    function showToast(msg, isError = false) {
        const el = document.getElementById('portalToast');
        el.textContent = msg;
        el.style.background = isError ? '#991B1B' : '#18181B';
        el.style.display = 'block';
        setTimeout(() => { el.style.display = 'none'; }, 2800);
    }

    // Tabs switching
    document.querySelectorAll('.tab-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.panel-section').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(btn.dataset.tab)?.classList.add('active');
        });
    });

    // Copy public URL
    document.getElementById('btnCopyPublicUrl')?.addEventListener('click', async function () {
        await navigator.clipboard.writeText(this.dataset.url);
        showToast('Link undangan publik berhasil disalin!');
    });

    // Add Guest
    document.getElementById('formAddGuest')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const res = await fetch(routes.guestSave, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData,
        });
        const data = await res.json();
        if (!res.ok) {
            showToast(data.message || 'Gagal menambah tamu.');
            return;
        }

        document.getElementById('emptyGuestsRow')?.remove();
        const g = data.guest;
        const tr = document.createElement('tr');
        tr.dataset.guestId = g.id;

        const tdName = document.createElement('td');
        const nameDiv = document.createElement('div');
        nameDiv.style.fontWeight = '700';
        nameDiv.textContent = g.name;
        const seatDiv = document.createElement('div');
        seatDiv.style.fontSize = '.73rem';
        seatDiv.style.color = '#71717A';
        seatDiv.textContent = `Kuota ${g.max_seats} orang`;
        tdName.append(nameDiv, seatDiv);

        const tdCat = document.createElement('td');
        const catSpan = document.createElement('span');
        catSpan.className = 'badge badge-gray';
        catSpan.textContent = g.category || 'Umum';
        tdCat.append(catSpan);

        const gPhone = g.phone_number || g.phone || '';
        const tdPhone = document.createElement('td');
        tdPhone.style.fontSize = '.8rem';
        tdPhone.textContent = gPhone || '-';

        const tdCode = document.createElement('td');
        const codeEl = document.createElement('code');
        codeEl.style.cssText = 'font-size:.78rem;color:#065F46;background:#E1F8F0;padding:3px 7px;border-radius:6px;';
        codeEl.textContent = g.code;
        tdCode.append(codeEl);

        const tdStatus = document.createElement('td');
        const statusEl = document.createElement('span');
        statusEl.className = 'badge badge-gray';
        statusEl.textContent = 'Belum Dibuka';
        tdStatus.append(statusEl);

        const tdAct = document.createElement('td');
        tdAct.style.textAlign = 'right';
        const actWrap = document.createElement('div');
        actWrap.style.cssText = 'display:inline-flex;gap:6px;flex-wrap:wrap;justify-content:flex-end;';

        const btnCopy = document.createElement('button');
        btnCopy.type = 'button';
        btnCopy.className = 'btn btn-soft btn-sm btn-copy-guest';
        btnCopy.dataset.name = g.name;
        btnCopy.dataset.url = data.share_url;
        btnCopy.textContent = 'Salin Pesan';

        const btnWa = document.createElement('button');
        btnWa.type = 'button';
        btnWa.className = 'btn btn-emerald-soft btn-sm btn-send-wa';
        btnWa.dataset.name = g.name;
        btnWa.dataset.phone = gPhone;
        btnWa.dataset.url = data.share_url;
        btnWa.textContent = 'Kirim WA';

        const btnDel = document.createElement('button');
        btnDel.type = 'button';
        btnDel.className = 'btn btn-danger-soft btn-sm btn-delete-guest';
        btnDel.dataset.id = g.id;
        btnDel.textContent = 'Hapus';

        actWrap.append(btnCopy, btnWa, btnDel);
        tdAct.append(actWrap);

        tr.append(tdName, tdCat, tdPhone, tdCode, tdStatus, tdAct);
        document.getElementById('guestsTbody').prepend(tr);

        const statEl = document.getElementById('statTotalGuests');
        statEl.textContent = String(Number(statEl.textContent || 0) + 1);
        this.reset();
        document.getElementById('guest_category').value = 'Umum';
        document.getElementById('guest_seats').value = '2';
        showToast(data.message);
    });

    // Delegate guest actions
    document.getElementById('guestsTbody')?.addEventListener('click', async function (e) {
        const copyBtn = e.target.closest('.btn-copy-guest');
        if (copyBtn) {
            await window.copyCustomGuestWaMessage(copyBtn.dataset.name, copyBtn.dataset.url);
            return;
        }

        const waBtn = e.target.closest('.btn-send-wa');
        if (waBtn) {
            window.openCustomGuestWa(waBtn.dataset.name, waBtn.dataset.phone, waBtn.dataset.url);
            return;
        }

        const delBtn = e.target.closest('.btn-delete-guest');
        if (delBtn) {
            if (!confirm('Hapus tamu ini dari daftar?')) return;
            const id = delBtn.dataset.id;
            const res = await fetch(`${routes.guestDeleteBase}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            });
            if (res.ok) {
                delBtn.closest('tr')?.remove();
                const statEl = document.getElementById('statTotalGuests');
                statEl.textContent = String(Math.max(0, Number(statEl.textContent || 1) - 1));
                showToast('Tamu dihapus.');
            }
        }
    });

    // Wish pin & delete
    document.getElementById('tab-wishes')?.addEventListener('click', async function (e) {
        const pinBtn = e.target.closest('.btn-toggle-pin');
        if (pinBtn) {
            const id = pinBtn.dataset.id;
            const res = await fetch(`${routes.wishPinBase}/${id}/pin`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            });
            const data = await res.json();
            if (res.ok) {
                pinBtn.textContent = data.is_pinned ? 'Lepas Semat' : 'Sematkan';
                const card = pinBtn.closest('.wish-item');
                const existingBadge = card.querySelector('.wish-pin-badge');
                if (data.is_pinned && !existingBadge) {
                    const badge = document.createElement('span');
                    badge.className = 'badge badge-gold wish-pin-badge';
                    badge.textContent = 'Disematkan';
                    card.querySelector('span').after(badge);
                } else if (!data.is_pinned && existingBadge) {
                    existingBadge.remove();
                }
                showToast(data.message);
            }
            return;
        }

        const delWishBtn = e.target.closest('.btn-delete-wish');
        if (delWishBtn) {
            if (!confirm('Hapus ucapan ini?')) return;
            const id = delWishBtn.dataset.id;
            const res = await fetch(`${routes.wishPinBase}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            });
            if (res.ok) {
                delWishBtn.closest('.wish-item')?.remove();
                const statEl = document.getElementById('statTotalWishes');
                statEl.textContent = String(Math.max(0, Number(statEl.textContent || 1) - 1));
                showToast('Ucapan dihapus.');
            }
        }
    });

    // Basic edit form (when enabled)
    document.getElementById('formBasicEdit')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const res = await fetch(routes.basicUpdate, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: formData,
        });
        const data = await res.json();
        showToast(data.message || (res.ok ? 'Disimpan!' : 'Gagal menyimpan.'));
    });
</script>
</body>
</html>
