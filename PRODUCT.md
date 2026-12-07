# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Calon Pengantin (Customer):** Pasangan yang mengelola dan mempublikasikan undangan pernikahan digital elegan secara mandiri melalui pembelian template satu kali (*one-time purchase* via dompet digital).
- **Tamu Undangan (Guest):** Penerima undangan dari berbagai kelompok usia (muda hingga lansia) yang membuka tautan di ponsel pintar, melihat informasi acara, mengonfirmasi kehadiran (RSVP), mengirim ucapan doa, serta mengirim amplop digital/kado.
- **Admin Platform:** Pengelola operasional keuangan, verifikasi *top-up* saldo, penetapan harga template, dan pemantauan masa aktif undangan.

## Product Purpose

Platform SaaS undangan pernikahan digital modern berbasis **Laravel 13** yang memisahkan logika bisnis inti dengan ragam template visual. Menghadirkan pengalaman visual mewah, puitis, dan berbudaya dengan performa cepat di perangkat bergerak (*mobile*) serta tata letak editorial megah di desktop.

## Positioning

Kombinasi model pembelian satu kali (*one-time purchase*) berbasis saldo dompet dengan masa aktif pasti 1 tahun (365 hari), tanpa biaya langganan bulanan. Desain visual tiap template memiliki karakter estetika orisinal (Jawa botanikal, modern romantis, floral anggun) dengan menghindari kebiasaan desain AI generik (*anti-AI slop*).

## Operating Context

- **Teknologi Backend:** Laravel 13, PHP 8.3+, MySQL, Vite, Tailwind CSS v4.
- **Lokasi Template:** Terisolasi di `resources/views/templates/{template_slug}/` dengan berkas `manifest.json`.
- **Kontrak Data Terstandarisasi:** Seluruh template visual mengonsumsi variabel Blade: `$invitation`, `$couple`, `$events`, `$stories`, `$galleries`, `$gifts`, `$guest`, `$wishes`.
- **Viewport Utama:** Dioptimalkan untuk smartphone (360px - 480px) dan desktop Split-Screen (>= 1024px).

## Capabilities and Constraints

- **Satu Backend Inti, Banyak Template:** Dilarang membuat tabel, model, migration, atau controller baru hanya untuk menambahkan satu template undangan.
- **Arsitektur Desktop Split-Screen Editorial (Wajib Seragam):**
  - **Kolom Kiri (Editorial Showcase):** Terkunci paten (`position: fixed; top: 0; left: 0; width: calc(100% - 480px); height: 100vh; overflow: hidden; z-index: 10;`). Menampilkan cover photo HD, overlay gradien tematik, judul besar/nama mempelai, quote ayat, dan kontrol musik. Kolom kiri ini **DILARANG IKUT TER-SCROLL**.
  - **Kolom Kanan (Invitation Mobile Frame):** Menempati sisi kanan (`width: 480px; margin-left: auto; min-height: 100vh;`) dengan bayangan pemisah (`box-shadow: -15px 0 35px rgba(0,0,0,0.45); border-left: 1px solid rgba(255,255,255,0.08);`). Menampung seluruh isi undangan yang dapat digulir (*scrollable*).
- **Layar Sampul / Cover Gate (Wajib Fixed):** Layar pembuka / Virtual Envelope WAJIB menggunakan `position: fixed` terhadap viewport (`top: 0; left: 0; width: 100vw; height: 100vh; z-index: 9999;` dan pada desktop `right: 0; width: 480px;`). Dilarang keras menggunakan `position: absolute`.
- **Urutan Standar Section Pasca Buka:** Section Pertama yang WAJIB ditampilkan kepada tamu adalah Sambutan Tamu Kehormatan (Yth. Tamu / `#guestSection`):
  - Lencana "Tamu Kehormatan"
  - Label "Kepada Yth. Bapak/Ibu/Saudara/i:"
  - Nama Tamu: `{{ $guestName }}`
  - Pesan sambutan kehormatan.
- **Masa Aktif 1 Tahun:** Dihitung dari tanggal pembelian (`purchased_at` -> `expires_at`). Menonaktifkan undangan tidak menghentikan hitungan masa aktif. Akses publik diblokir jika waktu server `now() >= expires_at`.
- **Studio Kreasi (Client-Side Interactive Playground):** Seluruh template visual wajib menyediakan fitur Studio Kreasi untuk simulasi kustomisasi interaktif (nama, teks, foto via FileReader) secara lokal di memori browser tanpa mutasi database.

## Brand Commitments

- **Nama Brand:** Invitation by Ragnala (`invitation.ragnala.com`).
- **Tagline:** Setiap kabar bahagia layak dirayakan dengan meriah.
- **Standar Data & Foto Demo Template:** Seluruh template baru WAJIB menggunakan data dan aset resmi pasangan **Kaesang Pangarep & Erina Gudono** (tersedia di `public/templates/asmaraloka/`).
- **Tone & Voice:** Sopan, sakral, hangat, puitis, dan berkelas tinggi.

## Evidence on Hand

- Dokumen Kebutuhan Produk: `docs/PRD.md`
- Arsitektur Sistem: `docs/ARCHITECTURE.md`
- Sistem Desain: `docs/DESIGN_SYSTEM.md`
- Panduan Pembuatan Template: `docs/TEMPLATE_GUIDE.md`
- Pedoman Kerja Agen: `AGENTS.md`
- Template aktif dalam repositori: `asmaraloka`, `nilanjana`, `arunika`, `renjana`.

## Product Principles

1. **Craft Over Convenience (Anti-AI Slop):** Jangan gunakan font dan gaya generik (seperti font *Inter* atau *Roboto* di undangan sakral). Gunakan kombinasi tipografi serif berkarakter, script halus, dan ornamen visual bertema.
2. **Rock-Solid Fixed Covers:** Cover gate dan kolom showcase desktop tidak boleh pernah bergoyang atau tergeser saat di-scroll sebelum undangan dibuka.
3. **Inclusive Mobile Usability:** Navigasi, tombol musik, form ucapan, dan tombol RSVP harus mudah diakses dengan jempol satu tangan, dengan kontras teks yang ramah dibaca tamu lanjut usia.
4. **Data Isolation:** Presentasi visual Blade murni mengonsumsi data yang dikirim controller tanpa raw query atau modifikasi skema.

