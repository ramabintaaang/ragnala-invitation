# Catatan Akses & Konfigurasi — Invitation by Ragnala

Dokumen ringkas berisi daftar URL penting, kredensial akun lokal/seeder, dan info database proyek **Invitation by Ragnala** (`invitation.ragnala.com`).

---

## 1. URL Penting

> **Base URL Lokal (`.env` `APP_URL`):** `http://localhost:8000`  
> **Base URL Produksi:** `https://invitation.ragnala.com`

### Autentikasi & Admin Panel
| Halaman | Path | URL Lokal |
| :--- | :--- | :--- |
| **Halaman Login** | `/login` | `http://localhost:8000/login` |
| **Registrasi Akun Baru** | `/register` | `http://localhost:8000/register` |
| **Dashboard Admin** *(otomatis redirect setelah login admin)* | `/admin` | `http://localhost:8000/admin` |
| **Verifikasi Top-Up Saldo** | `/admin/topups` | `http://localhost:8000/admin/topups` |
| **Manajemen Template & Landing Settings** | `/admin/templates` | `http://localhost:8000/admin/templates` |
| **Master Kategori Template** | `/admin/categories` | `http://localhost:8000/admin/categories` |
| **Undangan Klien ("Terima Jadi") & PIN Portal** | `/admin/invitations` | `http://localhost:8000/admin/invitations` |

### Dashboard Customer & Halaman Publik
| Halaman | Path | URL Lokal |
| :--- | :--- | :--- |
| **Landing Page** | `/` | `http://localhost:8000/` |
| **Katalog Template** | `/template` | `http://localhost:8000/template` |
| **Dashboard Customer** | `/dashboard` | `http://localhost:8000/dashboard` |
| **Dompet & Top-Up Customer** | `/dashboard/wallet` | `http://localhost:8000/dashboard/wallet` |
| **Demo Template** | `/demo/{slug}` | `http://localhost:8000/demo/asmaraloka` |
| **Undangan Publik** | `/u/{slug}` | `http://localhost:8000/u/kaesang-erina` |
| **Portal Pengantin (PIN)** | `/portal/{slug}` | `http://localhost:8000/portal/{slug}` |

---

## 2. Akun Login (Database Lokal `ragnala_invitation`)

### Akun Utama Ragnala (Seeder Resmi)
| Role | Nama | Email | Password | Akses |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Admin Invitation by Ragnala | `admin@ragnala.com` | `password` | `/admin` |
| **Customer (Demo)** | Demo Pelanggan | `demo@ragnala.com` | `password` | `/dashboard` |

### Akun Lama (Bawaan Migrasi Data Sebelumnya)
Akun berikut masih dipertahankan di tabel `users` karena terhubung dengan data undangan yang sudah ada (`kaesang-erina` pada `user_id = 2` dan `test-nilanjana` pada `user_id = 1`):

| ID | Role | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `1` | `admin` | `admin@berkahbahagia.id` | `password` | Pemilik undangan `test-nilanjana` |
| `2` | `customer` | `demo@berkahbahagia.id` | `password` | Pemilik undangan `kaesang-erina` |

> **Catatan Keamanan:** Password default `password` hanya untuk lingkungan lokal/development. Wajib ganti password admin sebelum deploy ke produksi (`invitation.ragnala.com`).

---

## 3. Database & Menjalankan Server Lokal

- **Database:** `ragnala_invitation` (MySQL `127.0.0.1:3306`)
- **Konfigurasi:** [`.env`](.env)

```bash
# Jalankan Laravel server lokal
php artisan serve

# Jalankan Vite dev server (jika sedang mengedit frontend)
npm run dev
```

