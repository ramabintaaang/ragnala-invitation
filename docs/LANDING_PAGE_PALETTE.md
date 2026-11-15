# Panduan Palet Warna & Desain Landing Page
## Gempita Invitation — "Soft Warm Editorial & Pastel Luxury"
> *Dokumen ini merupakan panduan visual dan token desain resmi yang diselaraskan dengan antarmuka Dashboard Gempita Invitation untuk implementasi Landing Page.*

---

## 1. Konsep & Filosofi Desain

Palet antarmuka **Gempita Invitation** mengusung konsep **_Soft Warm Editorial & Pastel Luxury_**. 
- **Warmth (Kehangatan):** Nuansa *Warm Peach* (`#FAEDE8` & `#FDECE7`) menggantikan latar putih polos yang dingin, menghadirkan atmosfer perayaan cinta yang manis, intim, dan bersahabat.
- **Freshness & Trust (Kesegaran & Keyakinan):** Aksen *Fresh Mint / Emerald* (`#059669` & `#E1F8F0`) memberikan kontras aksi primer yang tegas untuk tombol konversi, status aktif, dan elemen saldo/keberuntungan.
- **Structure & Elegance (Kemewahan & Ketegasan):** Kartu putih bersih (`#FFFFFF`) dengan sudut membulat lebar (*super-rounded* `20px` - `32px`) serta tipografi gelap pekat (`#18181B`) menjamin keterbacaan tinggi dan nuansa editorial modern ala majalah pernikahan kontemporer.

---

## 2. Tabel Token Warna Resmi

### A. Latar Belakang & Kanvas (Surfaces & Backgrounds)
| Token Name | Hex Code | RGB | Keterangan & Penggunaan |
| :--- | :--- | :--- | :--- |
| `gempita-bg-outer` | `#FAEDE8` | `rgb(250, 237, 232)` | Latar belakang seluruh halaman (*body background* / kanvas luar) |
| `gempita-bg-card` | `#FFFFFF` | `rgb(255, 255, 255)` | Kontainer kartu fitur, floating container hero, navbar sticky |
| `gempita-bg-subtle` | `#FAF8F7` | `rgb(250, 248, 247)` | Latar kolom formulir, kartu dalam (*inner card*), hover state |

### B. Mint Emerald (Aksi Primer, Sukses, Keberuntungan)
| Token Name | Hex Code | RGB | Keterangan & Penggunaan |
| :--- | :--- | :--- | :--- |
| `gempita-mint-deep` | `#059669` | `rgb(5, 150, 105)` | **Warna Utama Aksi Primer (CTA)**: Tombol "Buat Undangan", tombol transaksi |
| `gempita-mint-dark` | `#065F46` | `rgb(6, 95, 70)` | Warna hover tombol primer, teks kontras tinggi di atas pill mint |
| `gempita-mint-soft` | `#E1F8F0` | `rgb(225, 248, 240)` | Latar badge status `Published`, lencana fitur unggulan, notifikasi |
| `gempita-mint-light` | `#D2F4EA` | `rgb(210, 244, 234)` | Latar kartu metrik statistik, hover menu navigasi aktif |

### C. Peach & Coral (Aksen Romantis & Brand Signature)
| Token Name | Hex Code | RGB | Keterangan & Penggunaan |
| :--- | :--- | :--- | :--- |
| `gempita-coral` | `#F87171` | `rgb(248, 113, 113)` | Aksen brand logo (*invitation*), titik notifikasi, highlight kata kunci |
| `gempita-peach-soft` | `#FEF2EE` | `rgb(254, 242, 238)` | Latar badge promo, pill diskon, highlight testimoni |
| `gempita-peach-light` | `#FDECE7` | `rgb(253, 236, 231)` | Latar kartu metrik sekunder, background avatar |
| `gempita-peach-dark` | `#991B1B` | `rgb(153, 27, 27)` | Teks tajam di atas latar peach, teks bahaya/peringatan |

### D. Tipografi & Kontras Teks
| Token Name | Hex Code | RGB | Keterangan & Penggunaan |
| :--- | :--- | :--- | :--- |
| `gempita-text-heading` | `#18181B` | `rgb(24, 24, 27)` | Judul utama (*H1/H2*), nama brand, angka harga/statistik |
| `gempita-text-body` | `#3F3F46` | `rgb(63, 63, 70)` | Paragraf penjelas, deskripsi fitur, teks artikel |
| `gempita-text-muted` | `#71717A` | `rgb(113, 113, 122)` | Keterangan sub-teks, placeholder, tanggal, metadata |
| `gempita-text-light` | `#A1A1AA` | `rgb(161, 161, 170)` | Ikon pendukung sekunder, teks footer hak cipta |

### E. Garis Tepi & Pembatas (Borders)
| Token Name | Hex Code | RGB | Keterangan & Penggunaan |
| :--- | :--- | :--- | :--- |
| `gempita-border` | `#F0EBE8` | `rgb(240, 235, 232)` | Garis tepi kartu, pemisah section, batas kontainer |
| `gempita-border-subtle` | `#F3ECE9` | `rgb(243, 236, 233)` | Garis pembatas tipis antar baris menu / list |
| `gempita-border-input` | `#EBDCD5` | `rgb(235, 220, 213)` | Garis tepi input teks, dropdown, dan search box |

---

## 3. Gradien Khas (Signature Gradients)

1. **Brand Sparkle Gradient (Ikon Logo):**
   ```css
   background: linear-gradient(135deg, #F87171 0%, #059669 100%);
   ```
2. **Kartu Pastel Mint (Fitur/Katalog):**
   ```css
   background: linear-gradient(135deg, #E0F8EF 0%, #EDFBF6 100%);
   ```
3. **Kartu Pastel Peach (Penawaran/Testimoni):**
   ```css
   background: linear-gradient(135deg, #FDECE7 0%, #FFF1EC 100%);
   ```
4. **Hero Ambient Glow (Overlay Lingkaran Halus):**
   ```css
   background: radial-gradient(circle, rgba(210, 244, 234, 0.45) 0%, rgba(254, 242, 238, 0) 70%);
   ```

---

## 4. Tipografi & Bentuk (Typography & Geometry)

### Tipografi
- **Font Utama Antarmuka & Angka:** `Outfit`, sans-serif (`font-family: 'Outfit', sans-serif;`). Karakter geometris, modern, dan sangat bersih untuk dashboard serta landing page.
- **Font Aksen Judul Mewah (Opsional untuk Landing Page):** `Cormorant Garamond`, serif — memberikan sentuhan agung dan sakral khas pernikahan ketika dipadukan dengan Outfit.

### Bentuk & Sudut Membulat (*Border Radius*)
- **Grand Outer Frame:** `32px` (`rounded-3xl` / `--radius-outer`)
- **Kartu Fitur & Template:** `20px` (`rounded-2xl` / `--radius-card`)
- **Formulir & Tombol Kotak:** `12px` - `14px` (`rounded-xl`)
- **Pills, Lencana & Tombol CTA:** `9999px` (`rounded-full` / `--radius-pill`)

### Elevasi & Bayangan (*Shadows*)
- **Grand Floating Frame (Hero Section / Navbar Sticky):**
  ```css
  box-shadow: 0 24px 70px rgba(220, 140, 130, 0.15), 0 4px 20px rgba(0, 0, 0, 0.03);
  ```
- **Kartu Konten / Pilihan Paket:**
  ```css
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
  ```
- **Tombol CTA Melayang (Glow Hover):**
  ```css
  box-shadow: 0 6px 20px rgba(5, 150, 105, 0.32);
  ```

---

## 5. Cuplikan Kode Siap Pakai

### A. CSS Native Variables (`:root`)
Tempelkan kode ini pada berkas CSS utama Anda:

```css
:root {
    /* Backgrounds & Canvas */
    --gempita-bg-outer:      #FAEDE8;
    --gempita-bg-card:       #FFFFFF;
    --gempita-bg-subtle:     #FAF8F7;

    /* Mint Palette (Primary Actions & Prosperity) */
    --gempita-mint-deep:     #059669;
    --gempita-mint-dark:     #065F46;
    --gempita-mint-soft:     #E1F8F0;
    --gempita-mint-light:    #D2F4EA;

    /* Peach & Coral Palette (Romance & Accents) */
    --gempita-coral:         #F87171;
    --gempita-peach-soft:    #FEF2EE;
    --gempita-peach-light:   #FDECE7;
    --gempita-peach-dark:    #991B1B;

    /* Typography & Contrast */
    --gempita-text-heading:  #18181B;
    --gempita-text-body:     #3F3F46;
    --gempita-text-muted:    #71717A;
    --gempita-text-light:    #A1A1AA;

    /* Borders */
    --gempita-border:        #F0EBE8;
    --gempita-border-subtle: #F3ECE9;
    --gempita-border-input:  #EBDCD5;

    /* Shapes & Elevation */
    --radius-outer:          32px;
    --radius-card:           20px;
    --radius-pill:           9999px;
    --shadow-frame:          0 24px 70px rgba(220, 140, 130, 0.15), 0 4px 20px rgba(0, 0, 0, 0.03);
    --shadow-card:           0 4px 20px rgba(0, 0, 0, 0.02);
    --shadow-cta:            0 4px 14px rgba(5, 150, 105, 0.28);
}
```

### B. Konfigurasi Tailwind CSS (`tailwind.config.js`)
Gunakan konfigurasi berikut agar Anda dapat menggunakan utility class seperti `bg-gempita-bg`, `text-gempita-mint`, `border-gempita-border`, dll.:

```javascript
/** @type {import('tailwindcss').Config} */
export default {
  theme: {
    extend: {
      colors: {
        gempita: {
          bg: '#FAEDE8',
          card: '#FFFFFF',
          subtle: '#FAF8F7',
          mint: {
            DEFAULT: '#059669',
            dark: '#065F46',
            soft: '#E1F8F0',
            light: '#D2F4EA',
          },
          peach: {
            DEFAULT: '#F87171',
            dark: '#991B1B',
            soft: '#FEF2EE',
            light: '#FDECE7',
          },
          text: {
            heading: '#18181B',
            body: '#3F3F46',
            muted: '#71717A',
            light: '#A1A1AA',
          },
          border: {
            DEFAULT: '#F0EBE8',
            subtle: '#F3ECE9',
            input: '#EBDCD5',
          }
        }
      },
      borderRadius: {
        'card': '20px',
        'outer': '32px',
      },
      boxShadow: {
        'frame': '0 24px 70px rgba(220, 140, 130, 0.15), 0 4px 20px rgba(0, 0, 0, 0.03)',
        'card': '0 4px 20px rgba(0, 0, 0, 0.02)',
        'cta': '0 4px 14px rgba(5, 150, 105, 0.28)',
      }
    }
  }
}
```

---

## 6. Panduan Penerapan pada Komponen Landing Page

1. **Header / Navbar:**
   - Gunakan kontainer mengambang berlatar putih `#FFFFFF` dengan `rounded-full` atau `rounded-2xl`, border tipis `#F0EBE8`, dan bayangan halus.
   - Logo bertuliskan `gempita` (`#18181B`) dan `invitation` (`#F87171`) dengan ikon sparkle gradien.
   - Tombol masuk/daftar menggunakan pill mint `#059669`.

2. **Hero Section:**
   - Background canvas: `#FAEDE8`.
   - Judul utama: `#18181B`, gunakan teks gradien untuk kata kunci utama:
     ```html
     <span class="bg-gradient-to-r from-[#F87171] to-[#059669] bg-clip-text text-transparent">Meriah & Berkesan</span>
     ```
   - Tombol Call-to-Action (CTA):
     ```html
     <a href="/register" class="bg-[#059669] hover:bg-[#065F46] text-white font-semibold px-8 py-3.5 rounded-full shadow-lg hover:shadow-xl transition-all">
         Mulai Buat Undangan
     </a>
     ```

3. **Showcase Template Undangan:**
   - Kartu template berlatar putih `#FFFFFF` dengan `border-radius: 20px`, border `#F0EBE8`.
   - Badge kategori menggunakan pill mint lembut (`bg-[#E1F8F0] text-[#065F46]`) atau peach lembut (`bg-[#FEF2EE] text-[#991B1B]`).

4. **Kelebihan / Fitur Utama:**
   - Tampilkan kartu metrik atau benefit dengan latar pastel ganjil-genap: bergantian antara gradien mint halus (`#E0F8EF`) dan gradien peach halus (`#FDECE7`).

5. **Footer:**
   - Dapat menggunakan latar `#FAEDE8` yang menyatu dengan kanvas atasnya, atau putih kartu `#FFFFFF` dengan border atas `#F0EBE8`.

