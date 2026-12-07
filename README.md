# Invitation by Ragnala — Platform Undangan Digital Multi-Template

<p align="center">
  <strong>Platform SaaS Undangan Digital Multi-Template Berbasis Laravel 13</strong><br>
  <em>"Setiap kabar bahagia layak dirayakan dengan meriah."</em><br>
  Bagian dari ekosistem <a href="https://ragnala.com"><strong>Ragnala</strong></a> (<code>ragnala.com</code>) • Domain produk: <code>invitation.ragnala.com</code>
</p>

---

## 1. Tentang Proyek

**Invitation by Ragnala** (`invitation.ragnala.com`) adalah platform undangan digital modern di bawah naungan ekosistem **Ragnala** (`ragnala.com`, bersama *Photobooth by Ragnala* dan *Tech by Ragnala*) yang memungkinkan calon pengantin maupun penyelenggara acara syukuran membuat, mengelola, dan membagikan undangan digital secara mandiri maupun melalui layanan **Terima Jadi**.

Prinsip arsitektur dan model bisnis platform ini:
- **Model Pembelian Satu Kali (One-Time Purchase):** Setiap undangan dibeli secara terpisah menggunakan saldo dompet (*wallet balance*) pelanggan, tanpa biaya langganan bulanan (*no subscription*).
- **Masa Aktif 1 Tahun (365 Hari):** Dihitung sejak transaksi pembelian berhasil, dengan penjaga masa aktif otomatis (*Expiration Guard*).
- **Satu Backend Laravel 13 Terpadu:** Autentikasi, dompet saldo, manajemen multi-undangan, data mempelai/acara, kisah cinta, galeri, amplop digital, daftar tamu, RSVP, ucapan doa, serta Portal PIN klien.
- **Master Kategori Bertingkat (2-Level):** Kategori Induk (mis. *Wedding*, *Syukuran & Walimah*) dan Sub-Kategori (mis. *Adat & Budaya Nusantara*, *Luxury & Premium*, *Modern & Minimalis*, *Khitanan*, *Aqiqah & Kelahiran*) yang dikelola Admin dan langsung tersinkron ke katalog publik `/template`.
- **Katalog Template Dinamis & Studio Kreasi:** Desain visual dipisahkan penuh dari data, mendukung *Split-Screen Editorial Desktop*, *Live Demo* (`/demo/{slug}`), dan *Wedding Photobooth* interaktif.

---

## 2. Fitur Utama Platform

### A. Admin Platform (`/admin`)
- **Dashboard Admin (`/admin`):** Metrik operasional, pengguna, undangan, dan transaksi platform.
- **Manajemen Undangan Klien & PIN (`/admin/invitations`):** Pembuatan undangan paket *Terima Jadi* (concierge), pengaturan PIN Portal pengantin, dan transfer kepemilikan undangan.
- **Katalog Template & Pengaturan Landing (`/admin/templates`):** Tambah/edit template, harga, masa aktif, tema warna badge, status aktif, serta pengaturan WhatsApp Admin & harga paket di landing page.
- **Master Kategori Template (`/admin/categories`):** CRUD lengkap kategori induk & sub-kategori (`template_categories`), pengaturan urutan tampil, serta toggle aktif/sembunyi di halaman `/template`.
- **Verifikasi Top-Up Saldo (`/admin/topups`):** Pemeriksaan bukti transfer, persetujuan/penolakan top-up, dan mutasi saldo atomik.

### B. Dashboard Pelanggan (`/dashboard`)
- Registrasi mandiri, login, dan manajemen profil.
- **Dompet Saldo (*Wallet*):** Cek saldo aktif, ajukan top-up manual dengan bukti transfer, dan pantau riwayat mutasi.
- **Manajemen Multi-Undangan:** Pembelian template instan via saldo, wizard pengisian data terstruktur (Mempelai, Multi-Acara, Kisah Cinta, Galeri, Tanda Kasih Digital), kontrol status (*Draft*, *Published*, *Inactive*, *Expired*), dan pratinjau instan.
- **Manajemen Tamu & RSVP:** Pembuatan kode personalisasi tamu, generator pesan undangan siap kirim ke WhatsApp, serta pantauan RSVP dan dinding ucapan doa real-time.

### C. Portal Pengantin Terima Jadi (`/portal/{slug}`)
- Akses ringan berbasis **PIN** khusus klien paket *Terima Jadi* tanpa perlu login akun penuh: kelola daftar tamu, salin link WA personal, moderasi ucapan, dan pembaruan dasar acara.

### D. Landing Page, Katalog Publik (`/template`), & Undangan (`/u/{slug}`)
- **Landing & Katalog Interaktif (React + Vite):** Filter bertingkat Kategori Induk & Sub-Kategori dari database, pencarian tema, *Live Demo* (`/demo/{slug}`), dan pemesanan *Terima Jadi* via WhatsApp.
- **Undangan Publik (`/u/{slug}`):** *Cover Envelope Gate*, musik latar otomatis, *Split-Screen Desktop*, hitung mundur acara + Google Calendar, navigasi Google Maps, RSVP AJAX, dinding doa, amplop digital sekali klik, serta *Wedding Photobooth* 5 filter & photostrip 3-pose.

---

## 3. Tumpukan Teknologi (Tech Stack)

- **Backend Framework:** Laravel 13 (PHP 8.3+)
- **Database:** MySQL 8.0+
- **Frontend Views & Landing:** Laravel Blade + React 19 (Landing & Katalog `/template`), Framer Motion, Lucide Icons
- **Styling:** Tailwind CSS v3/v4 + Vanilla CSS untuk animasi mikro
- **Asset Bundler:** Vite 8
- **Testing:** PHPUnit 12

---

## 4. Indeks Dokumentasi Teknis

Seluruh dokumentasi teknis tersedia di folder [`docs/`](docs/):

1. [**Product Requirements Document (PRD)**](docs/PRD.md) — Visi produk, model pembelian satu kali, siklus masa aktif 1 tahun, persona pengguna, dan ruang lingkup MVP.
2. [**System Architecture**](docs/ARCHITECTURE.md) — Diagram arsitektur sistem, alur transaksi dompet & pembelian, verifikasi top-up, dan Expiration Guard.
3. [**Database Schema & ERD**](docs/DATABASE.md) — Rancangan tabel database (termasuk `template_categories`, `templates`, `wallets`, `topup_requests`, `wallet_transactions`, `invitations`).
4. [**Design System**](docs/DESIGN_SYSTEM.md) — Token warna, tipografi, animasi CSS, dan komponen UI undangan.
5. [**Landing Page Palette**](docs/LANDING_PAGE_PALETTE.md) — Token desain editorial landing page & dashboard.
6. [**Template Developer Guide**](docs/TEMPLATE_GUIDE.md) — Panduan membuat dan mendaftarkan template undangan baru secara modular.
7. [**Spesifikasi Studio Kreasi**](docs/STUDIO_KREASI.md) — Standar editor pratinjau langsung untuk seluruh template.
8. [**Security & Data Isolation**](docs/SECURITY.md) — Keamanan finansial dompet, isolasi multi-tenant, proteksi tamu, dan pemblokiran akses kedaluwarsa.
9. [**Implementation Roadmap**](docs/ROADMAP.md) — Tahapan pengembangan platform.

---

## 5. Panduan Instalasi Cepat (Quick Start)

### Prasyarat
- PHP >= 8.3 (dengan ekstensi `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`)
- Composer >= 2.6
- Node.js >= 18.x & NPM
- MySQL >= 8.0

### Langkah Instalasi
1. Kloning repositori dan masuk ke direktori proyek:
   ```bash
   git clone https://github.com/ramabintaaang/ragnala-invitation.git
   cd ragnala-invitation
   ```

2. Pasang dependensi PHP dan Node:
   ```bash
   composer install
   npm install
   ```

3. Siapkan berkas konfigurasi lingkungan dan database `ragnala_invitation`:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi `DB_DATABASE=ragnala_invitation` beserta `DB_USERNAME` dan `DB_PASSWORD` di `.env`.

4. Jalankan migrasi dan seeder awal:
   ```bash
   php artisan migrate --seed
   ```

5. Tautkan storage publik dan build aset frontend:
   ```bash
   php artisan storage:link
   npm run build
   ```

6. Jalankan server lokal:
   ```bash
   php artisan serve
   # dan di terminal terpisah saat pengembangan frontend:
   npm run dev
   ```

7. **Akses Lokal & Akun Seeder Default:**
   - **Login:** `http://127.0.0.1:8000/login`
   - **Admin Panel:** `http://127.0.0.1:8000/admin` (`admin@ragnala.com` / `password`)
   - **Customer Demo:** `http://127.0.0.1:8000/dashboard` (`demo@ragnala.com` / `password`)
   - **Katalog Publik:** `http://127.0.0.1:8000/template`

---

## 6. Lisensi

Platform ini dikembangkan untuk proyek **Invitation by Ragnala** (`invitation.ragnala.com`) — bagian dari ekosistem **Ragnala** (`ragnala.com`).
