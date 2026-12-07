# Panduan Pembuatan Template (Template Developer Guide)
## Cara Menambah & Mengembangkan Template Undangan Baru

**Versi Dokumen:** 1.1.0  
**Sasaran:** Pengembang Frontend & Desainer UI/UX Platform Invitation by Ragnala  

---

## 1. Konsep Dasar Desain Template Modular

Platform **Invitation by Ragnala** (*"Setiap kabar bahagia layak dirayakan dengan meriah."*) dirancang agar template baru dapat dibuat dan dipasang semudah menambahkan satu folder Blade view baru, **tanpa perlu memodifikasi controller backend, tanpa membuat tabel baru, dan tanpa mengubah skema routing**.

Setiap template hanya bertindak sebagai 'lapisan presentasi' (*view presentation layer*) yang mengonsumsi kontrak data seragam dari backend Laravel.

---

## 2. Struktur Berkas Standar Template

Setiap template ditempatkan dalam direktori terpisah di:
`resources/views/templates/{template_slug}/`

```text
resources/views/templates/{template_slug}/
├── manifest.json              # [Wajib] Berkas konfigurasi & metadata template
├── index.blade.php            # [Wajib] Berkas utama template
├── components/                # [Direkomendasikan] Pecahan section terorganisir
│   ├── cover.blade.php        # Gerbang pembuka / amplop virtual
│   ├── couple.blade.php       # Profil kedua mempelai
│   ├── events.blade.php       # Informasi sesi acara & lokasi
│   ├── love-story.blade.php   # Kisah cinta (opsional)
│   ├── countdown.blade.php    # Hitung mundur waktu acara
│   ├── gallery.blade.php      # Foto & video prewedding (opsional)
│   ├── rsvp.blade.php         # Form konfirmasi kehadiran
│   ├── wishes.blade.php       # Form doa & dinding ucapan
│   ├── gift.blade.php         # Nomor rekening & alamat kado (opsional)
│   └── footer.blade.php       # Ucapan terima kasih & hak cipta
└── assets/                    # [Opsional] Gambar dekorasi, CSS khusus, atau audio
```

---

## 3. Berkas `manifest.json`

Berkas manifes wajib ada di setiap folder template untuk mendaftarkan metadata ke sistem:

```json
{
  "slug": "asmaraloka",
  "name": "Asmaraloka (Javanese Modern Royal Flora)",
  "version": "1.0.0",
  "category": "Tradisional Jawa Modern",
  "author": "Invitation by Ragnala",
  "thumbnail": "templates/asmaraloka/thumbnail-motion.webp",
  "supported_features": [
    "cover_gate",
    "background_music",
    "love_story",
    "countdown_timer",
    "multi_events",
    "rsvp_form",
    "wishes_wall",
    "digital_gift",
    "photo_gallery",
    "multi_language"
  ],
  "default_config": {
    "primary_color": "#8e8f51",
    "secondary_color": "#cfaa64",
    "background_color": "#fff7ed",
    "font_heading": "Hatolie",
    "font_body": "Cambo"
  }
}
```

---

## 4. Kontrak Variabel Data (View Contract)

Saat merender `templates.{slug}.index`, controller secara otomatis menyuplai variabel terstandarisasi berikut:

### 4.1 `$invitation`
Objek utama undangan (`App\Models\Invitation`):
- `$invitation->title`: Judul undangan (misal: "The Wedding of Kaesang & Erina")
- `$invitation->slug`: Slug URL publik
- `$invitation->cover_photo`: Path foto sampul utama
- `$invitation->music_url`: Path atau URL lagu latar
- `$invitation->quote_title`: Judul kutipan (misal: "Surat Ar-Rum : 21")
- `$invitation->quote_content`: Isi kutipan/doa pembuka

### 4.2 `$couple` (Standar Demo: Kaesang & Erina)
Koleksi data mempelai:
- **Pengantin Wanita:** Erina Sofia Gudono, B.A., M.P.A. (`call_name`: "Erina", foto: `/templates/asmaraloka/bride.jpg`)
- **Pengantin Pria:** Kaesang Pangarep, B.Sc. (`call_name`: "Kaesang", foto: `/templates/asmaraloka/groom.jpg`)
- Setiap template baru **wajib mengonsumsi data standar Kaesang & Erina** ini untuk tampilan demo pratinjau publik (`/demo/{slug}`).

### 4.3 `$events`
Koleksi sesi acara (`Illuminate\Support\Collection` dari `Event`):
- Loop menggunakan `@foreach($events as $event)`:
  - `$event->title`: Judul sesi (Akad Nikah / Resepsi)
  - `$event->event_date`: Objek Carbon tanggal acara
  - `$event->start_time`: Waktu mulai
  - `$event->end_time`: Waktu selesai
  - `$event->location_name`: Nama gedung / tempat
  - `$event->location_address`: Alamat lengkap
  - `$event->google_maps_url`: Tautan Google Maps

### 4.4 `$stories` (Koleksi Kisah Cinta)
- Loop `@foreach($stories as $story)`:
  - `$story->year_date`: Label tahun/waktu
  - `$story->title`: Judul momen
  - `$story->story`: Narasi cerita
  - `$story->image_url`: Foto kenangan (jika ada)

### 4.5 `$galleries` (Koleksi Galeri Media)
- Loop `@foreach($galleries as $gallery)`:
  - `$gallery->media_type`: 'image' atau 'youtube_video'
  - `$gallery->media_url`: URL media
  - `$gallery->caption`: Keterangan gambar

### 4.6 `$gifts` (Koleksi Rekening & Alamat Kado)
- Loop `@foreach($gifts as $gift)`:
  - `$gift->gift_type`: 'bank', 'ewallet', atau 'physical_address'
  - `$gift->provider_name`: Nama bank (BCA, Mandiri)
  - `$gift->account_number`: Nomor rekening
  - `$gift->account_holder`: Nama pemilik
  - `$gift->physical_address`: Alamat tujuan kado fisik

### 4.7 `$guest` (Data Tamu yang Mengakses)
- Bernilai `null` jika diakses secara umum tanpa parameter kode tamu.
- Jika ada tamu (`$guest != null`):
  - `$guest->name`: Nama tamu (misal: "Bapak Budi Santoso & Keluarga")
  - `$guest->code`: Kode unik tamu
  - `$guest->max_seats`: Kuota tamu maksimal
  - `$guest->status`: Status ('pending', 'opened', 'confirmed')

### 4.8 `$wishes` (Koleksi Doa & Ucapan)
- Berisi daftar ucapan yang telah disetujui, diurutkan dengan ucapan yang disematkan (*pinned*) di paling atas.

---

## 5. Aturan Wajib Template Developer (Security & Best Practices)

1. **Dilarang Query Database Mentah:**
   Jangan pernah menggunakan `DB::select()`, `App\Models\User::find()`, atau pemanggilan Eloquent langsung di dalam Blade template. Gunakan hanya variabel yang telah disediakan controller.
2. **Dukungan Graceful Degradation:**
   Pelanggan mungkin tidak mengisi cerita cinta atau galeri video. Gunakan selalu kondisional `@if(count($stories) > 0)` atau `@if(!empty($invitation->music_url))` sebelum merender section terkait.
3. **Penyajian Standar Split-Screen Desktop & Mobile-First (Wajib Seragam):**
   Wajib memastikan tata letak diuji pada lebar layar ponsel 360px hingga 480px. **Pada layar desktop (>= 1024px), SELURUH template WAJIB menggunakan Arsitektur Split-Screen Editorial**:
   - Kolom Kiri: Cover Editorial Showcase yang terkunci (`width: calc(100% - 480px); position: fixed; top: 0; left: 0; height: 100vh;`).
   - Kolom Kanan: Invitation Mobile Frame scrollable (`width: 480px; margin-left: auto; min-height: 100vh;`).
   Jika mengadopsi atau menyalin template dari sumber luar yang berformat satu kolom penuh, layout desktopnya **wajib direstrukturisasi** mengikuti standar ini.
4. **Keamanan Sanitasi XSS:**
   Gunakan selalu sintaks escape Blade `{{ $variable }}` untuk menampilkan teks dari pengguna. Jangan gunakan `{!! $variable !!}` kecuali untuk field tertentu yang telah disanitasi secara ketat oleh sistem backend.
5. **Gunakan Shared Component untuk Interaksi Kompleks:**
   Untuk formulir RSVP dan kirim ucapan, gunakan komponen bersama yang terhubung ke endpoint API standar platform agar keamanan CSRF dan validasi tetap konsisten di semua template.
6. **Layar Sampul (Cover Gate) Wajib Fixed Viewport (Tidak Boleh Ikut Ter-scroll):**
   Layar sampul pembuka (*Virtual Cover Gate*) WAJIB menggunakan `position: fixed` terhadap viewport (`top: 0; left: 0; width: 100vw; height: 100vh; z-index: 9999;` dan pada desktop `right: 0; width: 480px;`). Dilarang keras menggunakan `position: absolute` agar saat pengguna mencoba menggulir layar sebelum tombol "Buka Undangan" diklik, cover tetap kokoh terdiam di tempat dan tidak bergeser.
7. **Urutan Standar Section 1 Wajib Sambutan Yth. Tamu (`#guestSection`):**
   Setelah cover gate dibuka (atau setelah video motion welcoming selesai 4-5 detik), **Section Pertama yang WAJIB ditampilkan kepada pengunjung adalah Sambutan Tamu Kehormatan (Yth. Tamu / `#guestSection`)**:
   - Badge / Lencana "Tamu Kehormatan"
   - Label "Kepada Yth. Bapak/Ibu/Saudara/i:"
   - Nama Tamu: `{{ $guestName }}`
   - Pesan kehormatan dan permohonan doa restu.
   Baru kemudian dilanjutkan ke Section 2 (*The Wedding Of* / Hero), Section 3 (*Quote* / Doa), Section 4 (*Couple*), dst. Auto-scroll pasca-buka undangan WAJIB mengarahkan ke `#guestSection`.
8. **Ornamen Botanical Sticky dari Section Awal Sampai Akhir:**
   Pada template dengan tema floral/botanical, ornamen bunga atas dan efek kilau wajib dipasang secara sticky (`position: sticky; top: 0; z-index: 90; pointer-events: none; margin-bottom: -95px;`) agar terus menghiasi bagian atas layar secara persisten dari section awal hingga akhir tanpa menghalangi klik atau interaksi pengguna.
9. **Standar Fitur "Studio Kreasi" (Live Interactive Playground - Wajib di Seluruh Template):**
   Setiap template visual WAJIB menyertakan panel interaktif **Studio Kreasi** (dilarang menggunakan nama *"Imagination Room"*). Fitur ini memungkinkan calon pelanggan mempratinjau kustomisasi nama, teks, dan foto (via FileReader) secara lokal di browser tanpa menyimpan ke database. Rujuk panduan lengkap implementasi dan kontrak atribut `data-live` di [Spesifikasi Studio Kreasi](file:///Users/Rama/berkahbahagia/docs/STUDIO_KREASI.md).

---

## 6. Alur Pendaftaran Template Baru

1. Buat folder baru di `resources/views/templates/{slug_baru}`.
2. Tulis berkas `manifest.json` dan struktur view `index.blade.php`.
3. Jalankan perintah artisan sinkronisasi:
   ```bash
   php artisan template:sync
   ```
   *(Perintah ini akan membaca folder template, memvalidasi `manifest.json`, dan mencatatnya ke tabel database `templates` secara otomatis).*
4. Template baru langsung muncul di katalog pilihan pelanggan di Dashboard!

---

## 7. Kode Fondasi Wajib: Split-Screen Editorial Boilerplate

Gunakan struktur kerangka dasar ini setiap kali membuat template baru atau menyalin template eksternal:

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $invitation->title ?? 'The Wedding of Kaesang & Erina' }}</title>
    {{-- Fonts, styles, dsb. --}}
    <style>
        /* Kontainer Utama Split */
        .desktop-split-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Kolom Kiri: Fixed Editorial Showcase (Desktop >= 1024px) */
        .desktop-left-side {
            display: none;
        }

        @media (min-width: 1024px) {
            .desktop-left-side {
                display: flex;
                position: fixed;
                top: 0;
                left: 0;
                width: calc(100% - 480px);
                height: 100vh;
                height: 100dvh;
                background-image: linear-gradient(180deg, rgba(20, 20, 20, 0.4) 0%, rgba(10, 10, 10, 0.85) 100%),
                                  url('{{ $invitation->cover_photo ?: asset("templates/asmaraloka/prewedding-desktop.jpg") }}');
                background-size: cover;
                background-position: center;
                flex-direction: column;
                justify-content: space-between;
                padding: 60px 70px;
                color: #ffffff;
                z-index: 10;
                overflow: hidden;
            }
        }

        /* Kolom Kanan: Invitation Mobile Frame (Scrollable) */
        .invitation-frame-wrap {
            width: 100%;
            display: flex;
            justify-content: center;
            min-height: 100vh;
        }

        @media (min-width: 1024px) {
            .invitation-frame-wrap {
                width: 480px;
                margin-left: auto;
                flex-shrink: 0;
                box-shadow: -15px 0 35px rgba(0, 0, 0, 0.45);
                position: relative;
            }
        }
    </style>
</head>
<body>
    <div class="desktop-split-layout">
        {{-- 1. KOLOM KIRI (EDITORIAL DESKTOP) --}}
        <aside class="desktop-left-side">
            <div class="desktop-left-badge">THE WEDDING CELEBRATION</div>
            <div class="desktop-left-content">
                <h1 class="desktop-left-title">{{ $invitation->title ?? 'Kaesang & Erina' }}</h1>
                <p class="desktop-left-quote">"{{ $invitation->quote_content ?? 'Dan di antara tanda-tanda kekuasaan-Nya...' }}"</p>
            </div>
            <div class="desktop-left-footer">
                <span>Invitation by Ragnala</span>
            </div>
        </aside>

        {{-- 2. KOLOM KANAN (UNDANGAN MOBILE) --}}
        <main class="invitation-frame-wrap">
            <div class="invitation-mobile-frame w-full max-w-[480px]">
                {{-- Cover Gate / Virtual Envelope (Fixed Viewport) --}}
                @include('templates.' . $templateSlug . '.components.cover')

                {{-- Section 1 Wajib: Sambutan Tamu Kehormatan (#guestSection) --}}
                @include('templates.' . $templateSlug . '.components.guest-honor')

                {{-- Section 2 dst: Hero, Couple, Events, Gallery, RSVP, Wishes --}}
                {{-- Komponen Bersama Wajib: Wedding Photobooth & Global Footer --}}
                <x-wedding-photobooth :theme="$templateSlug" :invitation="$invitation" :couple="$couple" :events="$events" />
                <x-invitation-footer :theme="$templateSlug" />
            </div>
        </main>
    </div>
</body>
</html>
```

---

## 6. Standar Optimasi Performa & Aset Template Baru (Wajib Diikuti)

Agar setiap template baru tetap ringan dibuka di ponsel tamu pada jaringan 4G standar:

1. **Lazy & Preload Media:**
   - Elemen `<audio>` **wajib** memakai `preload="none"` agar file MP3 latar tidak diunduh sebelum pengguna membuka undangan / menekan tombol musik.
   - Elemen `<video>` motion banner **wajib** memakai `preload="metadata"` disertai `poster` WebP/JPG ringan.
   - Semua `<img>` galeri dan dekorasi di bawah layar pertama wajib memakai `loading="lazy" decoding="async"`.
2. **Batas Ukuran & Format Aset (`public/templates/{slug}/`):**
   - **Ornamen & Dekorasi Transparan:** Wajib format `.webp` (kompresi alpha, target `< 150 KB` per aset; hindari PNG ratusan KB/MB).
   - **Foto Demo (`bride.jpg`, `groom.jpg`, `gallery-*.jpg`, `prewedding-desktop.jpg`):** Maksimal lebar/tinggi `1100px–1400px` dengan kompresi JPEG ~80% (target `< 350–450 KB`).
   - **Video Motion (`motion.mp4`):** Resolusi maksimal lebar `720px` (H.264, CRF ~27, `+faststart`, tanpa stream audio jika *muted*, target `< 3 MB` untuk durasi 12–15 detik).
   - **Larangan File Duplikat:** Dilarang meninggalkan file duplikat ber-hash MD5 atau file mentah `*_original*` di direktori `public/templates/`.
3. **Komponen Bersama (Anti-Duplikasi):**
   - Gunakan `<x-wedding-photobooth>` dan `<x-invitation-footer>` agar seluruh template berbagi mesin frontend yang sama tanpa menduplikasi ratusan baris HTML/CSS/JS.
