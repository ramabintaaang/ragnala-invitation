# Spesifikasi Standar Fitur "Studio Kreasi"
## Live Interactive Playground & Client-Side Sandbox untuk Seluruh Template

**Versi Dokumen:** 1.1.0  
**Status:** Wajib (*Mandatory*) untuk seluruh template undangan digital "Invitation by Ragnala"  
**Penulis:** Rekayasa Platform Invitation by Ragnala  
> *Tagline: "Setiap kabar bahagia layak dirayakan dengan meriah."*

---

## 1. Latar Belakang & Filosofi Fitur

Pada platform undangan digital komersial (seperti Invitato yang menggunakan nama *"Imagination Room"*), calon pengantin menginginkan kemampuan untuk **mencoba (*test-drive*) template secara langsung** sebelum memutuskan untuk membeli.

Untuk membedakan platform **Invitation by Ragnala** dengan identitas yang lebih orisinal, anggun, dan profesional, fitur ini resmi dinamai:

> ### 🎨 **Studio Kreasi**
> *Simulasi Interaktif & Pratinjau Kustomisasi Langsung (In-Browser Playground)*

### Prinsip Utama Fitur:
1. **100% Client-Side In-Memory:**
   - Seluruh perubahan data (CRUD nama, gelar, orang tua, teks, dan foto) diproses murni di memori browser pengguna (*client-side*).
   - **Dilarang memutasi atau menyimpan data ke database server.**
   - Bebas biaya request backend (*zero latency, zero server compute overhead*).
2. **Foto Lokal via FileReader API:**
   - Pengunjung dapat mengunggah foto mereka sendiri dari galeri ponsel/laptop.
   - Foto dikonversi ke format base64 `DataURL` secara instan dan dirender pada pigura foto template tanpa pernah diunggah ke server publik.
3. **Data Default Wajib Kaesang & Erina:**
   - Saat halaman pertama kali dimuat, template selalu menampilkan data resmi pasangan **Kaesang Pangarep & Erina Gudono**.
   - Tersedia tombol **"Reset Semula"** yang dalam 1 klik mengembalikan semua elemen DOM ke data default Kaesang & Erina.
4. **Jalur Konversi Pembelian (Conversion CTA):**
   - Panel Studio Kreasi wajib menyertakan tombol aksi **"Pakai Template Ini"** yang mengarahkan calon mempelai ke alur registrasi / order dashboard (`route('register')` atau `/dashboard/invitations/create?template={slug}`).

---

## 2. Kontrak Standar Atribut DOM (`data-live`)

Setiap elemen di dalam template visual yang menampilkan data dinamis wajib disematkan atribut `data-live` terstandarisasi. Hal ini memastikan skrip Studio Kreasi dapat mengontrol template mana pun secara seragam:

| Atribut DOM | Deskripsi Elemen | Contoh Target di Template |
| :--- | :--- | :--- |
| `data-live="couple-title"` | Judul nama panggilan kedua mempelai format `"Erina & Kaesang"` | Cover gate, desktop showcase, Section 1 heading |
| `data-live="couple-title-reverse"` | Judul nama pasangan format `"Kaesang & Erina"` | Footer penutup, watermark |
| `data-live="groom-call"` | Nama panggilan mempelai pria | Kartu mempelai pria (`.couple-callname`) |
| `data-live="groom-full"` | Nama lengkap & gelar mempelai pria | Kartu mempelai pria (`.couple-name`) |
| `data-live="groom-parents"` | Teks nama ayah & ibu mempelai pria | Profil keluarga pria |
| `data-live="groom-photo"` | Tag `<img>` avatar foto mempelai pria | Pigura foto pria |
| `data-live="bride-call"` | Nama panggilan mempelai wanita | Kartu mempelai wanita (`.couple-callname`) |
| `data-live="bride-full"` | Nama lengkap & gelar mempelai wanita | Kartu mempelai wanita (`.couple-name`) |
| `data-live="bride-parents"` | Teks nama ayah & ibu mempelai wanita | Profil keluarga wanita |
| `data-live="bride-photo"` | Tag `<img>` avatar foto mempelai wanita | Pigura foto wanita |
| `data-live="guest-name"` | Nama tamu kehormatan | Kartu amplop cover & salam kehormatan Section 1 |
| `data-live="quote-text"` | Isi teks ayat suci / mutiara doa | Kolom kiri showcase & frame ayat Section 1 |
| `data-live="quote-ref"` | Referensi ayat / surat (e.g. `QS. Ar-Rum: 21`) | Rujukan kutipan ayat |

---

## 3. Titik Pemicu (*Trigger Points*) UI

Setiap template wajib menyediakan 2 titik akses untuk membuka panel Studio Kreasi:

### 3.1 Layar Desktop (>= 1024px)
Ditempatkan di bagian bawah kolom kiri (*Editorial Showcase*):
```html
<button type="button" class="desktop-kreasi-pill" id="btnOpenStudioKreasi" aria-label="Buka Studio Kreasi Simulasi Desain">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
    </svg>
    <span>Studio Kreasi</span>
</button>
```

### 3.2 Layar Mobile (< 1024px)
Ditempatkan melayang (*floating action button*) di pojok kanan bawah (di atas kontrol pemutar musik):
```html
<button id="btnMobileStudioKreasi" type="button" class="mobile-kreasi-pill" title="Studio Kreasi" aria-label="Buka Studio Kreasi Simulasi Undangan">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
    </svg>
    <span>Studio Kreasi</span>
</button>
```

---

## 4. Struktur Markup Standar Drawer (`#kreasiPanel`)

Struktur panel ini disisipkan sebelum penutup `</body>`:

```blade
{{-- BACKDROP BLUR --}}
<div id="kreasiBackdrop" class="studio-kreasi-backdrop" aria-hidden="true"></div>

{{-- DRAWER MODAL / BOTTOM SHEET --}}
<aside id="kreasiPanel" class="studio-kreasi-panel" aria-label="Studio Kreasi Simulasi Undangan" role="dialog" aria-modal="true" aria-hidden="true">
    {{-- Header --}}
    <div class="kreasi-header">
        <div>
            <span class="kreasi-badge">Simulasi Interaktif</span>
            <h2 class="kreasi-title">Studio Kreasi</h2>
            <p class="kreasi-desc">Coba kustomisasi nama, teks & foto pengantin secara langsung di browser tanpa menyimpan ke database.</p>
        </div>
        <button type="button" id="btnCloseKreasi" class="kreasi-close-btn" aria-label="Tutup Studio Kreasi">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Tabs Navigasi --}}
    <div class="kreasi-tabs" role="tablist">
        <button type="button" class="kreasi-tab-btn active" data-tab="tabMempelai" role="tab" aria-selected="true">Mempelai</button>
        <button type="button" class="kreasi-tab-btn" data-tab="tabFoto" role="tab" aria-selected="false">Foto</button>
        <button type="button" class="kreasi-tab-btn" data-tab="tabTamu" role="tab" aria-selected="false">Tamu & Kutipan</button>
    </div>

    {{-- Konten Formulir (Scrollable) --}}
    <div class="kreasi-body">
        {{-- TAB 1: MEMPELAI --}}
        <div id="tabMempelai" class="kreasi-tab-content active" role="tabpanel">
            <div class="kreasi-group-title">Mempelai Pria (Groom)</div>
            <div class="kreasi-field">
                <label for="skGroomCall" class="kreasi-label">Nama Panggilan Pria</label>
                <input type="text" id="skGroomCall" class="kreasi-input" placeholder="Contoh: Kaesang" value="{{ $groom?->call_name ?? 'Kaesang' }}">
            </div>
            <div class="kreasi-field">
                <label for="skGroomFull" class="kreasi-label">Nama Lengkap & Gelar Pria</label>
                <input type="text" id="skGroomFull" class="kreasi-input" placeholder="Contoh: Kaesang Pangarep, B.Sc." value="{{ $groom?->name ?? 'Kaesang Pangarep, B.Sc.' }}">
            </div>
            <div class="kreasi-field">
                <label for="skGroomParents" class="kreasi-label">Nama Orang Tua Pria</label>
                <input type="text" id="skGroomParents" class="kreasi-input" placeholder="Ayah & Ibu Pria" value="{{ ($groom?->father_name ?? 'Ir. H. Joko Widodo') . ' & ' . ($groom?->mother_name ?? 'Hj. Iriana') }}">
            </div>

            <div class="kreasi-group-title" style="margin-top: 24px;">Mempelai Wanita (Bride)</div>
            <div class="kreasi-field">
                <label for="skBrideCall" class="kreasi-label">Nama Panggilan Wanita</label>
                <input type="text" id="skBrideCall" class="kreasi-input" placeholder="Contoh: Erina" value="{{ $bride?->call_name ?? 'Erina' }}">
            </div>
            <div class="kreasi-field">
                <label for="skBrideFull" class="kreasi-label">Nama Lengkap & Gelar Wanita</label>
                <input type="text" id="skBrideFull" class="kreasi-input" placeholder="Contoh: Erina Sofia Gudono, B.A., M.P.A." value="{{ $bride?->name ?? 'Erina Sofia Gudono, B.A., M.P.A.' }}">
            </div>
            <div class="kreasi-field">
                <label for="skBrideParents" class="kreasi-label">Nama Orang Tua Wanita</label>
                <input type="text" id="skBrideParents" class="kreasi-input" placeholder="Ayah & Ibu Wanita" value="{{ ($bride?->father_name ?? 'Alm. Prof. Dr. Mohammad Gudono, MBA.') . ' & ' . ($bride?->mother_name ?? 'Dra. Sofiatun Gudono, M.Si.') }}">
            </div>
        </div>

        {{-- TAB 2: FOTO & MEDIA --}}
        <div id="tabFoto" class="kreasi-tab-content" role="tabpanel" style="display: none;">
            <div class="kreasi-field">
                <label for="skGroomPhoto" class="kreasi-label">Ganti Foto Mempelai Pria</label>
                <input type="file" id="skGroomPhoto" accept="image/*" class="kreasi-input">
                <div class="kreasi-file-tip">Unggah foto dari perangkat Anda untuk melihat pratinjau avatar pria secara instan.</div>
            </div>

            <div class="kreasi-field" style="margin-top: 20px;">
                <label for="skBridePhoto" class="kreasi-label">Ganti Foto Mempelai Wanita</label>
                <input type="file" id="skBridePhoto" accept="image/*" class="kreasi-input">
                <div class="kreasi-file-tip">Unggah foto dari perangkat Anda untuk melihat pratinjau avatar wanita secara instan.</div>
            </div>

            <div class="kreasi-info-card">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Foto diproses langsung di memori browser Anda (tidak diunggah ke server / database).</span>
            </div>
        </div>

        {{-- TAB 3: TAMU & KUTIPAN --}}
        <div id="tabTamu" class="kreasi-tab-content" role="tabpanel" style="display: none;">
            <div class="kreasi-field">
                <label for="skGuestName" class="kreasi-label">Nama Tamu Kehormatan</label>
                <input type="text" id="skGuestName" class="kreasi-input" placeholder="Contoh: Bapak Joko & Ibu Iriana" value="{{ $guestName }}">
                <div class="kreasi-file-tip">Uji bagaimana nama tamu Anda tampil di kartu amplop pembuka dan section kehormatan.</div>
            </div>

            <div class="kreasi-field" style="margin-top: 20px;">
                <label for="skQuoteText" class="kreasi-label">Kutipan Ayat / Doa</label>
                <textarea id="skQuoteText" rows="4" class="kreasi-input" style="height: auto; resize: vertical;">"And of His signs is that He created for you from yourselves mates that you may find tranquillity in them, and He placed between you affection and mercy. Indeed in that are signs for a people who give thought"</textarea>
            </div>

            <div class="kreasi-field">
                <label for="skQuoteRef" class="kreasi-label">Referensi Kutipan</label>
                <input type="text" id="skQuoteRef" class="kreasi-input" placeholder="Contoh: QS. Ar-Rum: 21" value="{{ $invitation->quote_title ?? 'QS. Ar-Rum: 21' }}">
            </div>
        </div>
    </div>

    {{-- Footer Actions --}}
    <div class="kreasi-footer">
        <button type="button" id="btnResetKreasi" class="kreasi-btn-reset">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Reset Semula
        </button>
        <button type="button" id="btnApplyKreasi" class="kreasi-btn-apply">
            Tutup & Lihat
        </button>
        <a href="{{ route('register') }}" class="kreasi-btn-order" target="_blank">
            Pakai Template Ini
        </a>
    </div>
</aside>
```

---

## 5. Modul JavaScript Standar (*Reusable Script*)

Modul berikut menangani reaktivitas input secara *real-time*, pratinjau foto `FileReader`, pergantian tab, dan fungsi *reset*:

```javascript
document.addEventListener('DOMContentLoaded', function () {
    const btnOpenKreasi = document.getElementById('btnOpenStudioKreasi');
    const btnMobileKreasi = document.getElementById('btnMobileStudioKreasi');
    const btnCloseKreasi = document.getElementById('btnCloseKreasi');
    const btnApplyKreasi = document.getElementById('btnApplyKreasi');
    const btnResetKreasi = document.getElementById('btnResetKreasi');
    const kreasiPanel = document.getElementById('kreasiPanel');
    const kreasiBackdrop = document.getElementById('kreasiBackdrop');

    // 1. Simpan Snapshot Data Awal (Kaesang & Erina)
    const defaultState = {
        groomCall: '{{ $groom?->call_name ?? 'Kaesang' }}',
        groomFull: '{{ $groom?->name ?? 'Kaesang Pangarep, B.Sc.' }}',
        groomParents: '{{ ($groom?->father_name ?? 'Ir. H. Joko Widodo') . ' & ' . ($groom?->mother_name ?? 'Hj. Iriana') }}',
        groomPhoto: '{{ $groomPhoto }}',
        brideCall: '{{ $bride?->call_name ?? 'Erina' }}',
        brideFull: '{{ $bride?->name ?? 'Erina Sofia Gudono, B.A., M.P.A.' }}',
        brideParents: '{{ ($bride?->father_name ?? 'Alm. Prof. Dr. Mohammad Gudono, MBA.') . ' & ' . ($bride?->mother_name ?? 'Dra. Sofiatun Gudono, M.Si.') }}',
        bridePhoto: '{{ $bridePhoto }}',
        guestName: '{{ $guestName }}',
        quoteText: 'And of His signs is that He created for you from yourselves mates that you may find tranquillity in them, and He placed between you affection and mercy. Indeed in that are signs for a people who give thought',
        quoteRef: '{{ $invitation->quote_title ?? 'QS. Ar-Rum: 21' }}'
    };

    function openKreasi() {
        if (kreasiPanel) {
            kreasiPanel.classList.add('is-active');
            kreasiPanel.setAttribute('aria-hidden', 'false');
        }
        if (kreasiBackdrop) {
            kreasiBackdrop.classList.add('is-active');
            kreasiBackdrop.setAttribute('aria-hidden', 'false');
        }
    }

    function closeKreasi() {
        if (kreasiPanel) {
            kreasiPanel.classList.remove('is-active');
            kreasiPanel.setAttribute('aria-hidden', 'true');
        }
        if (kreasiBackdrop) {
            kreasiBackdrop.classList.remove('is-active');
            kreasiBackdrop.setAttribute('aria-hidden', 'true');
        }
    }

    if (btnOpenKreasi) btnOpenKreasi.addEventListener('click', openKreasi);
    if (btnMobileKreasi) btnMobileKreasi.addEventListener('click', openKreasi);
    if (btnCloseKreasi) btnCloseKreasi.addEventListener('click', closeKreasi);
    if (btnApplyKreasi) btnApplyKreasi.addEventListener('click', closeKreasi);
    if (kreasiBackdrop) kreasiBackdrop.addEventListener('click', closeKreasi);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && kreasiPanel && kreasiPanel.classList.contains('is-active')) {
            closeKreasi();
        }
    });

    // 2. Tab Navigation
    document.querySelectorAll('.kreasi-tab-btn').forEach(tabBtn => {
        tabBtn.addEventListener('click', function () {
            document.querySelectorAll('.kreasi-tab-btn').forEach(b => {
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });
            document.querySelectorAll('.kreasi-tab-content').forEach(c => {
                c.classList.remove('active');
                c.style.display = 'none';
            });
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');
            const targetTab = document.getElementById(this.getAttribute('data-tab'));
            if (targetTab) {
                targetTab.classList.add('active');
                targetTab.style.display = 'block';
            }
        });
    });

    // 3. Helper Penggabungan Nama Pasangan
    function updateCoupleTitles() {
        const bCall = document.getElementById('skBrideCall')?.value.trim() || defaultState.brideCall;
        const gCall = document.getElementById('skGroomCall')?.value.trim() || defaultState.groomCall;

        document.querySelectorAll('[data-live="couple-title"]').forEach(el => {
            el.textContent = `${bCall} & ${gCall}`;
        });
        document.querySelectorAll('[data-live="couple-title-reverse"]').forEach(el => {
            el.textContent = `${gCall} & ${bCall}`;
        });
    }

    // 4. Reactive Listeners
    const inputGroomCall = document.getElementById('skGroomCall');
    if (inputGroomCall) {
        inputGroomCall.addEventListener('input', function () {
            const val = this.value.trim() || defaultState.groomCall;
            document.querySelectorAll('[data-live="groom-call"]').forEach(el => el.textContent = val);
            updateCoupleTitles();
        });
    }

    const inputGroomFull = document.getElementById('skGroomFull');
    if (inputGroomFull) {
        inputGroomFull.addEventListener('input', function () {
            const val = this.value.trim() || defaultState.groomFull;
            document.querySelectorAll('[data-live="groom-full"]').forEach(el => el.textContent = val);
        });
    }

    const inputGroomParents = document.getElementById('skGroomParents');
    if (inputGroomParents) {
        inputGroomParents.addEventListener('input', function () {
            const val = this.value.trim() || defaultState.groomParents;
            document.querySelectorAll('[data-live="groom-parents"]').forEach(el => el.textContent = val);
        });
    }

    const inputBrideCall = document.getElementById('skBrideCall');
    if (inputBrideCall) {
        inputBrideCall.addEventListener('input', function () {
            const val = this.value.trim() || defaultState.brideCall;
            document.querySelectorAll('[data-live="bride-call"]').forEach(el => el.textContent = val);
            updateCoupleTitles();
        });
    }

    const inputBrideFull = document.getElementById('skBrideFull');
    if (inputBrideFull) {
        inputBrideFull.addEventListener('input', function () {
            const val = this.value.trim() || defaultState.brideFull;
            document.querySelectorAll('[data-live="bride-full"]').forEach(el => el.textContent = val);
        });
    }

    const inputBrideParents = document.getElementById('skBrideParents');
    if (inputBrideParents) {
        inputBrideParents.addEventListener('input', function () {
            const val = this.value.trim() || defaultState.brideParents;
            document.querySelectorAll('[data-live="bride-parents"]').forEach(el => el.textContent = val);
        });
    }

    // 5. Upload Foto Instan via FileReader
    const inputGroomPhoto = document.getElementById('skGroomPhoto');
    if (inputGroomPhoto) {
        inputGroomPhoto.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.querySelectorAll('[data-live="groom-photo"]').forEach(img => {
                        img.src = e.target.result;
                    });
                };
                reader.readAsDataURL(file);
            }
        });
    }

    const inputBridePhoto = document.getElementById('skBridePhoto');
    if (inputBridePhoto) {
        inputBridePhoto.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.querySelectorAll('[data-live="bride-photo"]').forEach(img => {
                        img.src = e.target.result;
                    });
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // 6. Nama Tamu
    const inputGuest = document.getElementById('skGuestName');
    if (inputGuest) {
        inputGuest.addEventListener('input', function () {
            const val = this.value.trim() || defaultState.guestName;
            document.querySelectorAll('[data-live="guest-name"]').forEach(el => el.textContent = val);
        });
    }

    // 7. Kutipan Ayat
    const inputQuote = document.getElementById('skQuoteText');
    if (inputQuote) {
        inputQuote.addEventListener('input', function () {
            const val = this.value.trim() || defaultState.quoteText;
            document.querySelectorAll('[data-live="quote-text"]').forEach(el => el.textContent = val);
        });
    }

    const inputRef = document.getElementById('skQuoteRef');
    if (inputRef) {
        inputRef.addEventListener('input', function () {
            const val = this.value.trim() || defaultState.quoteRef;
            document.querySelectorAll('[data-live="quote-ref"]').forEach(el => {
                el.textContent = val.startsWith('(') ? val : `(${val})`;
            });
        });
    }

    // 8. Handler Reset ke Data Kaesang & Erina
    if (btnResetKreasi) {
        btnResetKreasi.addEventListener('click', function () {
            if (inputGroomCall) inputGroomCall.value = defaultState.groomCall;
            if (inputGroomFull) inputGroomFull.value = defaultState.groomFull;
            if (inputGroomParents) inputGroomParents.value = defaultState.groomParents;
            if (inputBrideCall) inputBrideCall.value = defaultState.brideCall;
            if (inputBrideFull) inputBrideFull.value = defaultState.brideFull;
            if (inputBrideParents) inputBrideParents.value = defaultState.brideParents;
            if (inputGuest) inputGuest.value = defaultState.guestName;
            if (inputQuote) inputQuote.value = defaultState.quoteText;
            if (inputRef) inputRef.value = defaultState.quoteRef;
            if (inputGroomPhoto) inputGroomPhoto.value = '';
            if (inputBridePhoto) inputBridePhoto.value = '';

            document.querySelectorAll('[data-live="groom-call"]').forEach(el => el.textContent = defaultState.groomCall);
            document.querySelectorAll('[data-live="groom-full"]').forEach(el => el.textContent = defaultState.groomFull);
            document.querySelectorAll('[data-live="groom-parents"]').forEach(el => el.textContent = defaultState.groomParents);
            document.querySelectorAll('[data-live="bride-call"]').forEach(el => el.textContent = defaultState.brideCall);
            document.querySelectorAll('[data-live="bride-full"]').forEach(el => el.textContent = defaultState.brideFull);
            document.querySelectorAll('[data-live="bride-parents"]').forEach(el => el.textContent = defaultState.brideParents);
            document.querySelectorAll('[data-live="groom-photo"]').forEach(el => el.src = defaultState.groomPhoto);
            document.querySelectorAll('[data-live="bride-photo"]').forEach(el => el.src = defaultState.bridePhoto);
            document.querySelectorAll('[data-live="guest-name"]').forEach(el => el.textContent = defaultState.guestName);
            document.querySelectorAll('[data-live="quote-text"]').forEach(el => el.textContent = defaultState.quoteText);
            document.querySelectorAll('[data-live="quote-ref"]').forEach(el => el.textContent = `(${defaultState.quoteRef})`);
            updateCoupleTitles();
        });
    }
});
```

---

## 6. Checklist Verifikasi Template Baru

Setiap agen AI atau pengembang yang membuat template baru wajib memeriksa daftar ini sebelum menyetujui template:
- [ ] Tombol desktop `.desktop-kreasi-pill` dengan teks **"Studio Kreasi"** tampil rapi di kolom kiri bawah showcase.
- [ ] Tombol mobile `.mobile-kreasi-pill` melayang di layar ponsel (< 1024px) dengan touch target $\ge 44 \times 44$px.
- [ ] Seluruh elemen dinamis di halaman memiliki atribut `data-live="..."` yang sesuai.
- [ ] Mengubah nama pengantin di form langsung mengubah teks judul dan kartu secara instan.
- [ ] Mengunggah foto baru via tab Foto langsung mengganti gambar avatar pengantin tanpa memicu reload atau network request.
- [ ] Mengklik "Reset Semula" mengembalikan seluruh nama dan foto ke Kaesang & Erina.
- [ ] Menekan tombol `Esc` menutup drawer modal dengan halus.

