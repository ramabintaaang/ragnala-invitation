# Panduan Agen AI (Agent Guidelines)
## Platform Undangan Digital Multi-Template "Invitation by Ragnala"
> *Tagline: "Setiap kabar bahagia layak dirayakan dengan meriah."*

Dokumen ini berisi pedoman operasional dan standar rekayasa perangkat lunak untuk setiap agen AI (Antigravity, Claude Code, Cursor, GitHub Copilot) yang bekerja pada repositori ini.

---

## 1. Prasyarat Lingkungan & Verifikasi

Sebelum menjalankan perintah atau mengembangkan fitur baru, pastikan lingkungan pengembang telah memenuhi spesifikasi:

```sh
php -v        # Minimal PHP 8.3.0
composer -V   # Minimal Composer 2.6+
node -v       # Minimal Node.js 18.x
npm -v
```

Jika perintah di atas belum tersedia pada sistem pengguna, pasang prasyarat sesuai sistem operasi:
- **macOS:** `/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"`
- **Linux:** `/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"`
- **Windows (PowerShell):** `Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))`

---

## 2. Gambaran Proyek & Batasan Arsitektur

Platform ini adalah sistem SaaS undangan pernikahan digital berbasis **Laravel 13** dengan model pembelian satu kali (*one-time purchase*) berbasis saldo dompet (*wallet*).

### Batasan Arsitektur Wajib:
1. **Satu Backend Inti, Banyak Template:**
   - Dilarang membuat tabel baru, model baru, controller baru, atau migration baru hanya untuk menambahkan satu template undangan baru.
   - Semua template visual harus mengonsumsi kontrak data terstandarisasi (`$invitation`, `$couple`, `$events`, `$stories`, `$galleries`, `$gifts`, `$guest`, `$wishes`).
   - **Standar Data & Foto Demo Template (Wajib Kaesang & Erina):** Seluruh template undangan baru yang dibuat di repositori ini WAJIB menggunakan data dan foto resmi pasangan **Kaesang Pangarep & Erina Gudono** (bukan nama acak dan jangan Rama & Shinta). Aset foto resmi tersedia di `public/templates/asmaraloka/` (`bride.jpg`, `groom.jpg`, `prewedding-desktop.jpg`, `gallery-1.jpg`).
2. **Pemisahan Data dan Presentasi:**
   - Folder template diisolasi di `resources/views/templates/{template_slug}/`.
   - Setiap template wajib memiliki `manifest.json`.
3. **Penyajian Standar Split-Screen Desktop & Mobile-First (Wajib Seragam di Seluruh Template):**
   - Setiap template wajib optimal di viewport layar ponsel (360px - 480px).
   - **Pada layar Desktop (>= 1024px), WAJIB menggunakan Arsitektur Split-Screen Editorial Layout**:
     - **Kolom Kiri (Editorial Showcase):** Terkunci paten (`position: fixed; top: 0; left: 0; width: calc(100% - 480px); height: 100vh; overflow: hidden; z-index: 10;`). Menampilkan cover photo HD, overlay gradien tematik, judul besar/nama mempelai, quote ayat, dan kontrol musik. Kolom kiri ini **DILARANG IKUT TER-SCROLL**.
     - **Kolom Kanan (Invitation Mobile Frame):** Menempati sisi kanan (`width: 480px; margin-left: auto; min-height: 100vh;`) dengan bayangan pemisah (`box-shadow: -15px 0 35px rgba(0,0,0,0.45); border-left: 1px solid rgba(255,255,255,0.08);`). Menampung seluruh isi undangan yang dapat digulir (*scrollable*).
   - **Aturan Adopsi Template Eksternal:** Apabila pengembang atau agen menyalin (*copy-porting*) template baru dari pihak ketiga (Invitato, Viding, Canva, dll.), tata letak desktopnya **WAJIB DIUBAH DAN DISERAGAMKAN** ke format Split-Screen Editorial ini (dilarang membiarkan tampilan desktop satu kolom melebar penuh atau frame mengambang di tengah kosong).
4. **Keamanan Tanpa Kompromi:**
   - Dilarang menggunakan `eval()` atau `Blade::render()` dari teks input pengguna.
   - Dilarang menulis query SQL mentah di dalam view Blade template.
   - Seluruh input ucapan doa dari publik wajib disanitasi dan di-escape untuk mencegah XSS.
   - Seluruh operasi CRUD di dashboard wajib memvalidasi kepemilikan tenant (`user_id`).
5. **Perilaku Layar Sampul / Cover Gate (Wajib Fixed, Tidak Boleh Ikut Ter-scroll):**
   - Layar pembuka (*Cover Gate* / *Virtual Envelope*) WAJIB menggunakan `position: fixed` terhadap viewport (`top: 0; left: 0; width: 100vw; height: 100vh; z-index: 9999;` dan pada desktop `right: 0; width: 480px;`).
   - Dilarang keras menggunakan `position: absolute` pada cover gate, agar saat pengguna mencoba scroll sebelum undangan dibuka, cover tidak ikut bergeser atau ter-scroll.
   - Pada viewport desktop dengan model split layout, kolom kiri (*Editorial Showcase*) WAJIB menggunakan `position: fixed; top: 0; left: 0; width: calc(100% - 480px); height: 100vh;` dengan kolom kanan `margin-left: auto; width: 480px;` sehingga cover editorial kiri tetap kokoh diam terkunci dan tidak pernah ikut ter-scroll saat kolom kanan undangan digulir.
6. **Urutan Standar Section Pasca-Buka Undangan (Section 1 Wajib Sambutan Yth. Tamu):**
   - Setelah gerbang pembuka dibuka (atau setelah video motion selesai 4-5 detik), **Section Pertama yang WAJIB ditampilkan kepada tamu adalah Sambutan Tamu Kehormatan (Yth. Tamu / `guestSection`)**:
     - Lencana "Tamu Kehormatan"
     - Label "Kepada Yth. Bapak/Ibu/Saudara/i:"
     - Nama Tamu: `{{ $guestName }}`
     - Pesan sambutan kehormatan.
   - Baru kemudian diikuti oleh Section The Wedding Of / Ayat Doa / Profil Pengantin.
   - Jika template memiliki video motion pembuka gerbang, auto-scroll setelah 4-5 detik WAJIB mengarahkan ke Section Yth. Tamu ini (`#guestSection`).
7. **Ornamen Botanical Sticky dari Section Awal Sampai Akhir:**
   - Template dengan tema botanical/floral (seperti Nilanjana) WAJIB menyajikan ornamen bunga & kilau atas yang sticky (`position: sticky; top: 0; z-index: 90; pointer-events: none; margin-bottom: -95px;`) sehingga terus menghiasi bagian atas layar secara konsisten dari section pembuka hingga section penutup tanpa menghalangi interaksi tombol pengguna.
8. **Standar Fitur "Studio Kreasi" (Live Interactive Playground, Wajib di Seluruh Template):**
   - Seluruh template undangan digital di repositori ini WAJIB menyediakan fitur **"Studio Kreasi"** (Dilarang menggunakan nama *"Imagination Room"* milik kompetitor).
   - Fitur ini merupakan *client-side sandbox* interaktif di mana pengunjung/calon pembeli dapat menguji coba mengubah (CRUD lokal) nama panggilan, nama lengkap, nama orang tua, foto pengantin (via `FileReader`), nama tamu, dan teks kutipan secara langsung di browser tanpa menyimpan ke database.
   - Wajib mematuhi kontrak atribut data `data-live="..."` sesuai [Spesifikasi Studio Kreasi](file:///Users/Rama/berkahbahagia/docs/STUDIO_KREASI.md).
   - Wajib menyediakan tombol panggil Desktop di kolom kiri editorial showcase (`.desktop-kreasi-pill`) dan tombol panggil Mobile yang melayang (`.mobile-kreasi-pill`).
   - Wajib memiliki tombol aksi "Reset Semula" untuk mengembalikan ke data default resmi Kaesang & Erina, serta tombol konversi "Pakai Template Ini".

---

## 3. Aturan Bisnis Finansial & Masa Aktif (Wajib Diikuti)

1. **Model Pembelian Satu Kali (One-Time Purchase):**
   - Dilarang membuat fitur langganan bulanan/berkala (*subscription*) pada tahap MVP.
   - Setiap undangan dibeli secara terpisah menggunakan saldo dompet (*wallet*).
   - Satu pelanggan dapat memiliki dan mengelola banyak undangan sekaligus.
   - Harga setiap template dapat berbeda dan dikonfigurasi dinamis oleh Admin melalui database (bukan nilai hardcoded).
2. **Transaksi Saldo Atomik & Snapshot Harga:**
   - Pemotongan saldo dompet dan instansiasi undangan wajib dibungkus dalam `DB::transaction()` dengan `lockForUpdate()` pada model `Wallet`.
   - Wajib mencatat mutasi pada `wallet_transactions` dan snapshot harga beli pada `invitations.price_paid`.
   - Pengeditan konten pada undangan yang sudah dibeli **dilarang memotong saldo lagi**.
3. **Penetapan & Hitungan Masa Aktif (1 Tahun):**
   - Masa aktif default adalah 1 tahun (365 hari) terhitung sejak tanggal transaksi pembelian berhasil (`purchased_at` -> `expires_at`).
   - Dilarang menghitung masa aktif dari tanggal undangan pertama kali dipublikasikan.
   - Menonaktifkan undangan (`status = 'inactive'`) **tidak menghentikan / tidak menjeda hitungan masa aktif**.
   - Tidak ada perpanjangan otomatis (*no auto-renewal*).
4. **Penegakan Status Undangan:**
   - Status resmi: `draft`, `published`, `inactive`, `expired`.
   - Status `expired` wajib dievaluasi berdasarkan perbandingan waktu server `now() >= expires_at`, bukan hanya dari input pengguna.
   - Akses publik ke undangan yang kedaluwarsa wajib diblokir.
   - **Retensi Data:** Dilarang menghapus baris data undangan dari database ketika masa aktif habis. Konten tetap disimpan utuh untuk kemungkinan reaktivasi di masa depan.
5. **Batasan Scope MVP:**
   - Fitur perpanjangan (renewal) ditunda dari scope MVP (jangan membuat tombol, keranjang, atau alur transaksi perpanjangan saat ini).
   - Alur top-up menggunakan pengajuan manual oleh pelanggan (upload struk) dan verifikasi persetujuan oleh Admin.

---

## 4. Konvensi Kode Laravel 13

1. **Routing:**
   - Route publik undangan: `/u/{slug}` (ditangani oleh `PublicInvitationController`).
   - Route dashboard pelanggan: `/dashboard/*` (ditangani oleh `Customer/*Controller` dengan middleware `auth`, `verified`).
   - Route platform admin: `/admin/*` (ditangani oleh `Admin/*Controller` dengan middleware `auth`, `role:admin`).
2. **Form Request & Validasi:**
   - Gunakan kelas dedicated `FormRequest` untuk validasi formulir kompleks (misal: `StoreTopupRequest`, `StoreInvitationRequest`, `StoreRsvpRequest`, `StoreWishRequest`).
   - Jangan menulis validasi manual berulang di dalam controller.
3. **Penanganan Berkas Unggahan:**
   - Bukti transfer top-up disimpan di disk privat: `storage/app/private/topups/{uuid}.ext`.
   - Media publik undangan disimpan melalui disk `public`: `storage/app/public/invitations/{uuid}/...`.
   - Beri nama acak dengan `Str::uuid()`.
   - Validasi ketat MIME type (magic bytes) dan ukuran berkas (maksimal 3MB foto, 5MB audio).

---

## 5. Indeks Referensi Dokumentasi

Sebelum memulai implementasi modul apa pun, agen **wajib** merujuk pada dokumen teknis yang relevan di direktori `docs/`:

- [PRD (Kebutuhan Produk)](file:///Users/Rama/ragnala-invitation/docs/PRD.md)
- [Arsitektur Sistem](file:///Users/Rama/ragnala-invitation/docs/ARCHITECTURE.md)
- [Rancangan Database & ERD](file:///Users/Rama/ragnala-invitation/docs/DATABASE.md)
- [Sistem Desain Visual](file:///Users/Rama/ragnala-invitation/docs/DESIGN_SYSTEM.md)
- [Palet Desain Landing Page](file:///Users/Rama/ragnala-invitation/docs/LANDING_PAGE_PALETTE.md)
- [Panduan Pembuatan Template](file:///Users/Rama/ragnala-invitation/docs/TEMPLATE_GUIDE.md)
- [Spesifikasi Studio Kreasi](file:///Users/Rama/ragnala-invitation/docs/STUDIO_KREASI.md)
- [Kebijakan Keamanan & Privasi](file:///Users/Rama/ragnala-invitation/docs/SECURITY.md)
- [Roadmap Implementasi](file:///Users/Rama/ragnala-invitation/docs/ROADMAP.md)

---

## 6. Protokol Kerja Agen

1. **Persetujuan Sebelum Mengubah Skema / Koding:**
   Jangan membuat migrasi, mengubah database, atau menulis kode implementasi sebelum perencanaan dan dokumentasi disetujui oleh pemilik proyek.
2. **Persetujuan Dependensi Baru:**
   Jangan menginstal paket composer atau npm baru tanpa menjelaskan alasan teknis dan manfaatnya terlebih dahulu.
3. **Kerahasiaan Kredensial:**
   Jangan pernah mencetak isi kredensial, password database, APP_KEY, atau token rahasia dari `.env` ke dalam laporan atau respons publik.
4. **Verifikasi Tes:**
   Setiap penambahan fitur baru wajib disertai atau diverifikasi dengan menjalankan pengujian otomatis:
   ```sh
   php artisan test
   ```
