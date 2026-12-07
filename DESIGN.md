---
name: Invitation by Ragnala Design System
description: Sistem Desain Visual Undangan Digital Multi-Template & Dashboard Invitation by Ragnala ("Setiap kabar bahagia layak dirayakan dengan meriah.")
colors:
  primary: "#636345"
  primary-light: "#8E8F51"
  secondary: "#CFAA64"
  secondary-alt: "#D6A850"
  neutral-bg: "#FFF7ED"
  neutral-dark: "#1E293B"
  accent-rose: "#BB576D"
  arun-burgundy: "#934b60"
  arun-gold: "#e0af34"
  arun-gold-dark: "#8f6814"
  renjana-teal: "#1f6d71"
  renjana-sage: "#5f726d"
  dash-bg: "#FFF2EE"
  dash-mint: "#D2F4EA"
  dash-mint-dark: "#0D9488"
  dash-peach: "#FED7D2"
  dash-peach-dark: "#BE123C"
typography:
  display:
    fontFamily: "Hatolie, Cormorant Garamond, BauerBodoni, Bodoni Moda, NotoSerifDisplay, Cormorant Upright, Playfair Display, serif"
    lineHeight: 1.1
    letterSpacing: "0.02em"
  script:
    fontFamily: "Citadel Script, CitadelScript, Alex Brush, Great Vibes, BickhamScript, BodegaScript, cursive"
    lineHeight: 1.2
  body:
    fontFamily: "Instrument Sans, Cambo, Lora, Outfit, LoraCustom, Amiri, serif"
    lineHeight: 1.6
  dashboard:
    fontFamily: "Outfit, Plus Jakarta Sans, Instrument Sans, SFMono-Regular, sans-serif"
    lineHeight: 1.5
rounded:
  sm: "6px"
  md: "12px"
  lg: "16px"
  xl: "24px"
  full: "9999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
  2xl: "48px"
components:
  cover-gate:
    backgroundColor: "{colors.neutral-bg}"
    textColor: "{colors.primary}"
  btn-primary:
    backgroundColor: "{colors.primary-light}"
    textColor: "{colors.neutral-bg}"
    rounded: "{rounded.full}"
    padding: "12px 32px"
  btn-gold:
    backgroundColor: "{colors.secondary}"
    textColor: "#FFFFFF"
    rounded: "{rounded.full}"
    padding: "12px 28px"
  card-transparent:
    backgroundColor: "rgba(255, 247, 237, 0.85)"
    textColor: "{colors.primary}"
    rounded: "{rounded.xl}"
    padding: "24px"
---

## Overview

Sistem Desain **Invitation by Ragnala** ("Setiap kabar bahagia layak dirayakan dengan meriah.") mencakup dua dunia antarmuka utama:
1. **Undangan Pernikahan Publik (Visual Mode: Experience & Persuade):** Berfokus pada estetika sakral, romantis, dan berkarakter (misal: Jawa botanikal modern pada Asmaraloka, keemasan anggun pada Arunika, dan floral segar pada Nilanjana). Menolak kebiasaan desain AI generik (*anti-AI slop*) seperti pemakaian font sans-serif default (Inter/Roboto), card abu-abu membosankan, atau gradien ungu-biru.
2. **Dashboard Pelanggan & Admin (Visual Mode: Operate):** Mengusung tema *Soft Pastel Luxury Minimalist* dengan nuansa blush peach lembut, kartu melengkung mewah (*super-rounded*), dan aksen hijau mint/peach untuk mempermudah pemantauan saldo serta undangan.

---

## Colors

### 1. Palet Undangan Publik (Asmaraloka / Luxury Series)
- **Kertas Warm Ivory (`#FFF7ED`):** Kanvas dasar yang memberikan kehangatan tekstur kertas undangan cetak mewah.
- **Deep Olive Earth (`#636345`):** Warna utama tipografi, judul, dan ornamen penyeimbang.
- **Antique Gold (`#CFAA64` / `#D6A850`):** Aksen nama mempelai, bingkai kartu, monogram, dan detail ornamen sakral.
- **Olive Sage (`#8E8F51`):** Warna pendukung untuk tanggal, sub-teks, dan tombol primer.
- **Dusty Rose / Mawar Teduh (`#BB576D`):** Aksen emosional pada bunga dan kutipan romantis.

### 2. Palet Dashboard (Customer & Super Admin)
- **Canvas Peach (`#FFF2EE` / `#FDF5F2`):** Latar belakang seluruh antarmuka dashboard.
- **Card Pure White (`#FFFFFF`):** Kontainer kartu metrik dan tabel.
- **Mint Pastel (`#D2F4EA`, teks `#0D9488`):** Kartu saldo, badge status `Published`, dan tombol aksi primer.
- **Peach Pastel (`#FED7D2`, teks `#BE123C`):** Kartu RSVP, badge status `Draft`, dan penanda highlight.
- **Dark Slate (`#1E293B`):** Tipografi angka statistik dan judul halaman.

---

## Typography

### Prinsip Utama (Anti-AI Slop)
- **DILARANG** menggunakan font *Inter*, *Roboto*, atau *Space Grotesk* sebagai font utama pada template undangan pernikahan. Undangan sakral wajib menggunakan kombinasi serif klasik atau kontemporer yang elegan.

### Pasangan Tipografi Undangan Publik:
1. **Heading & Nama Mempelai:** Font Serif Berkarakter (`Hatolie`, `Cormorant Garamond`, `Cinzel`, `BauerBodoni`). Memberikan bobot sakral dan agung.
2. **Aksen & Monogram:** Font Script / Kaligrafi (`Citadel Script`, `Alex Brush`, `Great Vibes`, `BickhamScriptThree`).
3. **Isi Paragraf & Ayat:** Font Serif Halus (`Cambo`, `Instrument Sans`, `Spectral`). Ukuran minimal 14px agar ramah bagi tamu lansia.

### Tipografi Dashboard:
- Menggunakan Sans-serif geometris modern dan bersih: `Plus Jakarta Sans` atau `Instrument Sans` dengan hierarki angka tebal (*tabular numbers*) untuk data statistik.

---

## Layout

### 1. Tata Letak Desktop Undangan (Wajib Split-Screen Editorial)
Setiap template visual yang diakses pada layar lebar ($\ge 1024\text{px}$) **WAJIB** menerapkan struktur Split-Screen Editorial Layout:
- **Kolom Kiri (Editorial Showcase):**
  - Lebar: `calc(100% - 480px)`
  - Posisi: `position: fixed; top: 0; left: 0; height: 100vh; overflow: hidden; z-index: 10;`
  - Konten: Foto cover HD full-bleed, overlay gradien tematik, judul besar nama mempelai, quote ayat, dan kontrol musik.
  - **Larangan Keras:** Kolom kiri ini **DILARANG IKUT TER-SCROLL**.
- **Kolom Kanan (Invitation Mobile Frame):**
  - Lebar: Tetap `480px` (`margin-left: auto; min-height: 100vh;`).
  - Pemisah: `box-shadow: -15px 0 35px rgba(0,0,0,0.45); border-left: 1px solid rgba(255,255,255,0.08);`.
  - Konten: Seluruh section undangan yang dapat digulir (*scrollable*).

### 2. Tata Letak Mobile Undangan (360px - 480px)
- Seluruh konten tampil satu kolom penuh (*full-width*) dengan padding sisi yang nyaman (`px-4` hingga `px-6`).
- Elemen interaktif ramah jangkauan jempol (*thumb-zone friendly*).

### 3. Layar Sampul / Virtual Envelope Gate
- Wajib menggunakan `position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 9999;` (pada desktop menyesuaikan frame `480px`).
- **Dilarang keras** menggunakan `position: absolute` agar cover tidak bisa tergeser sebelum tombol "Buka Undangan" diklik.

### 4. Urutan Standar Section Pasca Buka
1. **Section 1 (Wajib):** Sambutan Tamu Kehormatan (`#guestSection`):
   - Lencana "Tamu Kehormatan"
   - Label "Kepada Yth. Bapak/Ibu/Saudara/i:"
   - Nama Tamu: `{{ $guestName }}`
2. **Section 2:** Ayat Doa / The Wedding Of
3. **Section 3:** Profil Mempelai Pria & Wanita
4. **Section 4:** Jadwal Acara (Akad & Resepsi) + Countdown Timer
5. **Section 5:** Cerita Cinta (Love Story) & Galeri Foto
6. **Section 6:** Amplop Digital / Tanda Kasih
7. **Section 7:** Konfirmasi Kehadiran (RSVP) & Doa Buku Tamu
8. **Section 8:** Penutup & Komponen Footer Standar (`<x-invitation-footer />`)

---

## Elevation & Depth

- **Bayangan Frame Desktop:** `-15px 0 35px rgba(0, 0, 0, 0.45)` untuk memisahkan panel kiri editorial dari frame undangan.
- **Kartu Transparan (Glassmorphism Halus):** `backdrop-blur-md bg-white/70 border border-amber-200/40 shadow-sm`.
- **Tombol Melayang:** Tombol kontrol musik dan floating navigation menggunakan elevasi `shadow-lg` dengan transisi halus saat disentuh/hover.

---

## Shapes

- **Undangan Publik:**
  - Kartu acara & doa: Sudut membulat medium hingga lebar (`rounded-2xl` / `rounded-3xl`).
  - Bingkai foto pengantin: Bentuk kubah mesjid/kubah Jawa (*arch dome*), oval klasik, atau ornamen floral lengkung.
  - Tombol aksi: Bentuk pil membulat sempurna (`rounded-full`).
- **Dashboard:**
  - Seluruh kartu statistik dan kontainer menggunakan sudut membulat modern (`rounded-3xl` / `rounded-2xl`).

---

## Components

### 1. Tombol Buka Undangan (Cover Gate Button)
- Menggunakan gradien halus emas antik atau zaitun dengan animasi denyut lembut (*pulse/ripple*).
- Ikon surat atau amplop dengan teks "Buka Undangan".

### 2. Kontrol Musik Latar (Music Player Floating Pill)
- Berada di posisi melayang yang tidak menutupi teks penting (`bottom-6 left-6` di desktop kiri, atau `bottom-20 right-4` di ponsel).
- Ikon disc berputar saat audio diputar, berhenti saat pause.

### 3. Ornamen Sticky Botanical
- Pada tema floral/botanikal, ornamen atas bersifat sticky (`position: sticky; top: 0; pointer-events: none;`) dari awal hingga akhir halaman untuk mempertahankan konsistensi visual.

---

## Do's and Don'ts

### DO:
- **Gunakan Tipografi Berkarakter:** Padukan font serif klasik untuk nama mempelai dan script untuk aksen romantis.
- **Jaga Kestabilan Layout:** Pastikan cover gate dan showcase desktop terkunci paten dengan `position: fixed`.
- **Prioritaskan Aksesibilitas:** Pastikan teks keterangan acara dan rekening bank memiliki kontras minimal WCAG AA agar terbaca jelas oleh tamu segala usia.
- **Gunakan Data Resmi Demo:** Wajib memakai data pasangan **Kaesang Pangarep & Erina Gudono** untuk seluruh demo template baru.

### DON'T:
- **JANGAN gunakan "AI Slop":** Dilarang memakai font default generik (Inter/Roboto) untuk judul undangan sakral.
- **JANGAN buat layout desktop melebar 1 kolom penuh:** Semua template wajib menganut Arsitektur Split-Screen Editorial di layar lebar.
- **JANGAN biarkan cover gate bergeser saat di-scroll:** Dilarang menggunakan `position: absolute` pada Virtual Envelope.
- **JANGAN ubah skema database/controller** hanya untuk menambah template visual baru.

