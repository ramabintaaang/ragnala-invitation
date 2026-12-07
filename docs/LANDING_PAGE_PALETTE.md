# Panduan Palet Warna & Desain Landing Page
## Invitation by Ragnala — "Soft Warm Editorial & Pastel Luxury"
> *Dokumen ini merupakan panduan visual dan token desain resmi yang diselaraskan dengan antarmuka Dashboard Invitation by Ragnala untuk implementasi Landing Page.*

---

## 1. Konsep & Filosofi Desain

Palet antarmuka **Invitation by Ragnala** mengusung konsep **_Soft Warm Editorial & Pastel Luxury_**. 
- **Warmth (Kehangatan):** Nuansa *Warm Peach* (`#FAEDE8` & `#FDECE7`) menggantikan latar putih polos yang dingin, menghadirkan atmosfer perayaan cinta yang manis, intim, dan bersahabat.
- **Freshness & Trust (Kesegaran & Keyakinan):** Aksen *Fresh Mint / Emerald* (`#059669` & `#E1F8F0`) memberikan kontras aksi primer yang tegas untuk tombol konversi, status aktif, dan elemen saldo/keberuntungan.
- **Structure & Elegance (Kemewahan & Ketegasan):** Kartu putih bersih (`#FFFFFF`) dengan sudut membulat lebar (*super-rounded* `20px` - `32px`) serta tipografi gelap pekat (`#18181B`) menjamin keterbacaan tinggi dan nuansa editorial modern ala majalah pernikahan kontemporer.

---

## 2. Tabel Token Warna Resmi

### A. Latar Belakang & Kanvas (Surfaces & Backgrounds)
| Token Name | Hex Code | RGB | Keterangan & Penggunaan |
| :--- | :--- | :--- | :--- |
| `ragnala-bg-outer` | `#FAEDE8` | `rgb(250, 237, 232)` | Latar belakang seluruh halaman (*body background* / kanvas luar) |
| `ragnala-bg-card` | `#FFFFFF` | `rgb(255, 255, 255)` | Kontainer kartu fitur, floating container hero, navbar sticky |
| `ragnala-bg-subtle` | `#FAF8F7` | `rgb(250, 248, 247)` | Latar kolom formulir, kartu dalam (*inner card*), hover state |

### B. Mint Emerald (Aksi Primer, Sukses, Keberuntungan)
| Token Name | Hex Code | RGB | Keterangan & Penggunaan |
| :--- | :--- | :--- | :--- |
| `ragnala-mint-deep` | `#059669` | `rgb(5, 150, 105)` | **Warna Utama Aksi Primer (CTA)**: Tombol "Buat Undangan", tombol transaksi |
| `ragnala-mint-dark` | `#065F46` | `rgb(6, 95, 70)` | Warna hover tombol primer, teks kontras tinggi di atas pill mint |
| `ragnala-mint-soft` | `#E1F8F0` | `rgb(225, 248, 240)` | Latar badge status `Published`, lencana fitur unggulan, notifikasi |
| `ragnala-mint-light` | `#D2F4EA` | `rgb(210, 244, 234)` | Latar kartu metrik statistik, hover menu navigasi aktif |

### C. Peach & Coral (Aksen Romantis & Brand Signature)
| Token Name | Hex Code | RGB | Keterangan & Penggunaan |
| :--- | :--- | :--- | :--- |
| `ragnala-coral` | `#F87171` | `rgb(248, 113, 113)` | Aksen brand logo (*invitation*), titik notifikasi, highlight kata kunci |
| `ragnala-peach-soft` | `#FEF2EE` | `rgb(254, 242, 238)` | Latar badge promo, pill diskon, highlight testimoni |
| `ragnala-peach-light` | `#FDECE7` | `rgb(253, 236, 231)` | Latar kartu metrik sekunder, background avatar |
| `ragnala-peach-dark` | `#991B1B` | `rgb(153, 27, 27)` | Teks tajam di atas latar peach, teks bahaya/peringatan |

### D. Tipografi & Kontras Teks
| Token Name | Hex Code | RGB | Keterangan & Penggunaan |
| :--- | :--- | :--- | :--- |
| `ragnala-text-heading` | `#18181B` | `rgb(24, 24, 27)` | Judul utama (*H1/H2*), nama brand, angka harga/statistik |
| `ragnala-text-body` | `#3F3F46` | `rgb(63, 63, 70)` | Paragraf penjelas, deskripsi fitur, teks artikel |
| `ragnala-text-muted` | `#71717A` | `rgb(113, 113, 122)` | Keterangan sub-teks, placeholder, tanggal, metadata |
| `ragnala-text-light` | `#A1A1AA` | `rgb(161, 161, 170)` | Ikon pendukung sekunder, teks footer hak cipta |

### E. Garis Tepi & Pembatas (Borders)
| Token Name | Hex Code | RGB | Keterangan & Penggunaan |
| :--- | :--- | :--- | :--- |
| `ragnala-border` | `#F0EBE8` | `rgb(240, 235, 232)` | Garis tepi kartu, pemisah section, batas kontainer |
| `ragnala-border-subtle` | `#F3ECE9` | `rgb(243, 236, 233)` | Garis pembatas tipis antar baris menu / list |
| `ragnala-border-input` | `#EBDCD5` | `rgb(235, 220, 213)` | Garis tepi input teks, dropdown, dan search box |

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
    --ragnala-bg-outer:      #FAEDE8;
    --ragnala-bg-card:       #FFFFFF;
    --ragnala-bg-subtle:     #FAF8F7;

    /* Mint Palette (Primary Actions & Prosperity) */
    --ragnala-mint-deep:     #059669;
    --ragnala-mint-dark:     #065F46;
    --ragnala-mint-soft:     #E1F8F0;
    --ragnala-mint-light:    #D2F4EA;

    /* Peach & Coral Palette (Romance & Accents) */
    --ragnala-coral:         #F87171;
    --ragnala-peach-soft:    #FEF2EE;
    --ragnala-peach-light:   #FDECE7;
    --ragnala-peach-dark:    #991B1B;

    /* Typography & Contrast */
    --ragnala-text-heading:  #18181B;
    --ragnala-text-body:     #3F3F46;
    --ragnala-text-muted:    #71717A;
    --ragnala-text-light:    #A1A1AA;

    /* Borders */
    --ragnala-border:        #F0EBE8;
    --ragnala-border-subtle: #F3ECE9;
    --ragnala-border-input:  #EBDCD5;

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
Gunakan konfigurasi berikut agar Anda dapat menggunakan utility class seperti `bg-ragnala-bg`, `text-ragnala-mint`, `border-ragnala-border`, dll.:

```javascript
/** @type {import('tailwindcss').Config} */
export default {
  theme: {
    extend: {
      colors: {
        ragnala: {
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
   - Logo lockup **Invitation by Ragnala** dengan simbol simpul emas 24K & pendaran kilau.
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

