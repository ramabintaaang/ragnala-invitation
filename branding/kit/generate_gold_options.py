import os
import subprocess

html_content = """<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    background: #0D0F11;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    color: #F3F4F6;
    padding: 40px;
  }
  .header {
    text-align: center;
    margin-bottom: 40px;
  }
  .header h1 {
    font-size: 28px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: #FFFFFF;
    margin-bottom: 8px;
  }
  .header p {
    font-size: 15px;
    color: #9CA3AF;
  }
  .grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
  }
  .card {
    background: #14171A;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    display: flex;
    flex-direction: column;
    gap: 20px;
  }
  .card-title {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
  }
  .card-title h2 {
    font-size: 20px;
    font-weight: 700;
    color: #FFF;
  }
  .card-badge {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    padding: 4px 10px;
    border-radius: 20px;
    background: rgba(212, 175, 55, 0.15);
    color: #F5D061;
    font-weight: 600;
  }
  .card-desc {
    font-size: 13px;
    color: #9CA3AF;
    line-height: 1.5;
  }
  .previews {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }
  .preview-box {
    border-radius: 14px;
    padding: 24px 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    position: relative;
  }
  .preview-box.dark {
    background: #08090A;
    border: 1px solid rgba(255, 255, 255, 0.06);
  }
  .preview-box.light {
    background: #FBF9F5;
    border: 1px solid #EAE5D9;
  }
  .preview-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.05em;
  }
  .dark .preview-label { color: #6B7280; }
  .light .preview-label { color: #8C8270; }
  .lockup-preview {
    margin-top: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
  }
</style>
</head>
<body>

<div class="header">
  <h1>Eksplorasi Emas Mengkilau (Shimmering & Lustrous Gold)</h1>
  <p>Pilihan efek kilau emas foil mewah, pendaran permata, dan pantulan cahaya logam mulia untuk <strong>Gempita Invitation</strong></p>
</div>

<div class="grid">

  <!-- OPTION 1: 24K Royal Gold Foil -->
  <div class="card">
    <div class="card-title">
      <h2>Opsi 1: 24K Royal Gold Foil</h2>
      <span class="card-badge">Foil Stamp Mewah</span>
    </div>
    <p class="card-desc">
      Gradien kilau logam multi-tingkat (spekuler emas 24 karat). Memiliki garis pantulan cahaya kontras tinggi dengan pendaran kilau putih di titik tertinggi layaknya stempel foil emas timbul pada kartu undangan premium.
    </p>
    <div class="previews">
      <div class="preview-box dark">
        <span class="preview-label">DI LATAR GELAP</span>
        <svg viewBox="0 0 256 256" width="110" height="110">
          <defs>
            <linearGradient id="gold24k_dark" x1="15%" y1="0%" x2="85%" y2="100%">
              <stop offset="0%" stop-color="#9E691A" />
              <stop offset="20%" stop-color="#DFAC42" />
              <stop offset="38%" stop-color="#FFF5C2" />
              <stop offset="52%" stop-color="#F2C457" />
              <stop offset="75%" stop-color="#B27821" />
              <stop offset="90%" stop-color="#FEDD7E" />
              <stop offset="100%" stop-color="#7B4E0D" />
            </linearGradient>
            <radialGradient id="spark24k_dark" cx="50%" cy="50%" r="50%">
              <stop offset="0%" stop-color="#FFFFFF" />
              <stop offset="25%" stop-color="#FFF8D6" />
              <stop offset="60%" stop-color="#F3C352" />
              <stop offset="100%" stop-color="#B27821" />
            </radialGradient>
            <filter id="glow1" x="-30%" y="-30%" width="160%" height="160%">
              <feGaussianBlur stdDeviation="3" result="blur" />
              <feComposite in="SourceGraphic" in2="blur" operator="over" />
            </filter>
          </defs>
          <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
            <!-- Upper Loop -->
            <path fill="url(#gold24k_dark)" fill-rule="evenodd" d="
              M 76,32 C 120,32 156,68 156,112 C 156,130 150,146 140,160 L 162,182 C 180,162 192,136 192,108 C 192,44 140,-8 76,-8 C 30,-8 -8,30 -8,76 C -8,104 4,130 24,150 L 46,128 C 36,114 30,98 30,80 C 30,54 50,32 76,32 Z
            "/>
            <!-- Lower Loop -->
            <path fill="url(#gold24k_dark)" fill-rule="evenodd" d="
              M 180,224 C 136,224 100,188 100,144 C 100,126 106,110 116,96 L 94,74 C 76,94 64,120 64,148 C 64,212 116,264 180,264 C 226,264 264,226 264,180 C 264,152 252,126 232,106 L 210,128 C 220,142 226,158 226,176 C 226,202 206,224 180,224 Z
            "/>
            <!-- Center Spark with Aura -->
            <circle cx="136" cy="128" r="16" fill="#F3C352" opacity="0.35" filter="url(#glow1)" />
            <path fill="url(#spark24k_dark)" d="
              M 136,110 Q 136,128 118,128 Q 136,128 136,146 Q 136,128 154,128 Q 136,128 136,110 Z
            "/>
            <circle cx="136" cy="128" r="2.5" fill="#FFFFFF" />
          </g>
        </svg>
      </div>

      <div class="preview-box light">
        <span class="preview-label">DI LATAR TERANG</span>
        <svg viewBox="0 0 256 256" width="110" height="110">
          <defs>
            <linearGradient id="gold24k_light" x1="15%" y1="0%" x2="85%" y2="100%">
              <stop offset="0%" stop-color="#8C5C15" />
              <stop offset="22%" stop-color="#C99432" />
              <stop offset="40%" stop-color="#FFF2B0" />
              <stop offset="55%" stop-color="#DFAC42" />
              <stop offset="78%" stop-color="#9E691A" />
              <stop offset="90%" stop-color="#E9B953" />
              <stop offset="100%" stop-color="#6E440A" />
            </linearGradient>
            <radialGradient id="spark24k_light" cx="50%" cy="50%" r="50%">
              <stop offset="0%" stop-color="#FFFFFF" />
              <stop offset="25%" stop-color="#FFF4BC" />
              <stop offset="60%" stop-color="#DFAC42" />
              <stop offset="100%" stop-color="#8C5C15" />
            </radialGradient>
          </defs>
          <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
            <!-- Upper Loop -->
            <path fill="url(#gold24k_light)" fill-rule="evenodd" d="
              M 76,32 C 120,32 156,68 156,112 C 156,130 150,146 140,160 L 162,182 C 180,162 192,136 192,108 C 192,44 140,-8 76,-8 C 30,-8 -8,30 -8,76 C -8,104 4,130 24,150 L 46,128 C 36,114 30,98 30,80 C 30,54 50,32 76,32 Z
            "/>
            <!-- Lower Loop -->
            <path fill="url(#gold24k_light)" fill-rule="evenodd" d="
              M 180,224 C 136,224 100,188 100,144 C 100,126 106,110 116,96 L 94,74 C 76,94 64,120 64,148 C 64,212 116,264 180,264 C 226,264 264,226 264,180 C 264,152 252,126 232,106 L 210,128 C 220,142 226,158 226,176 C 226,202 206,224 180,224 Z
            "/>
            <!-- Center Spark with Aura -->
            <circle cx="136" cy="128" r="16" fill="#DFAC42" opacity="0.30" filter="url(#glow1)" />
            <path fill="url(#spark24k_light)" d="
              M 136,110 Q 136,128 118,128 Q 136,128 136,146 Q 136,128 154,128 Q 136,128 136,110 Z
            "/>
            <circle cx="136" cy="128" r="2.5" fill="#FFFFFF" />
          </g>
        </svg>
      </div>
    </div>
  </div>

  <!-- OPTION 2: Champagne Luster & Crystal Spark -->
  <div class="card">
    <div class="card-title">
      <h2>Opsi 2: Champagne Luster & Crystal</h2>
      <span class="card-badge">Anggun & Berkilau Halus</span>
    </div>
    <p class="card-desc">
      Nuansa emas sampanye yang sangat bening, elegan, dan halus dengan pendaran kristal putih. Kilau terasa sejuk, modern, dan sangat editorial untuk pernikahan bergaya modern internasional.
    </p>
    <div class="previews">
      <div class="preview-box dark">
        <span class="preview-label">DI LATAR GELAP</span>
        <svg viewBox="0 0 256 256" width="110" height="110">
          <defs>
            <linearGradient id="champ_dark" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#A57D3A" />
              <stop offset="30%" stop-color="#EED596" />
              <stop offset="50%" stop-color="#FFFDF2" />
              <stop offset="70%" stop-color="#E5BE6C" />
              <stop offset="100%" stop-color="#8F6220" />
            </linearGradient>
            <radialGradient id="spark_champ_dark" cx="50%" cy="50%" r="50%">
              <stop offset="0%" stop-color="#FFFFFF" />
              <stop offset="40%" stop-color="#FFF8E0" />
              <stop offset="80%" stop-color="#E5BE6C" />
              <stop offset="100%" stop-color="#9C6F25" />
            </radialGradient>
          </defs>
          <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
            <!-- Upper Loop -->
            <path fill="url(#champ_dark)" fill-rule="evenodd" d="
              M 76,32 C 120,32 156,68 156,112 C 156,130 150,146 140,160 L 162,182 C 180,162 192,136 192,108 C 192,44 140,-8 76,-8 C 30,-8 -8,30 -8,76 C -8,104 4,130 24,150 L 46,128 C 36,114 30,98 30,80 C 30,54 50,32 76,32 Z
            "/>
            <!-- Lower Loop -->
            <path fill="url(#champ_dark)" fill-rule="evenodd" d="
              M 180,224 C 136,224 100,188 100,144 C 100,126 106,110 116,96 L 94,74 C 76,94 64,120 64,148 C 64,212 116,264 180,264 C 226,264 264,226 264,180 C 264,152 252,126 232,106 L 210,128 C 220,142 226,158 226,176 C 226,202 206,224 180,224 Z
            "/>
            <!-- Cross Rays + Center Spark -->
            <line x1="106" y1="128" x2="166" y2="128" stroke="#FFFFFF" stroke-width="1.2" opacity="0.75" />
            <line x1="136" y1="98" x2="136" y2="158" stroke="#FFFFFF" stroke-width="1.2" opacity="0.75" />
            <circle cx="136" cy="128" r="14" fill="#FFF4BC" opacity="0.4" filter="url(#glow1)" />
            <path fill="url(#spark_champ_dark)" d="
              M 136,112 Q 136,128 120,128 Q 136,128 136,144 Q 136,128 152,128 Q 136,128 136,112 Z
            "/>
            <circle cx="136" cy="128" r="3" fill="#FFFFFF" />
          </g>
        </svg>
      </div>

      <div class="preview-box light">
        <span class="preview-label">DI LATAR TERANG</span>
        <svg viewBox="0 0 256 256" width="110" height="110">
          <defs>
            <linearGradient id="champ_light" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#8C6524" />
              <stop offset="30%" stop-color="#CBAA64" />
              <stop offset="50%" stop-color="#FFFDF2" />
              <stop offset="70%" stop-color="#BD9549" />
              <stop offset="100%" stop-color="#704D12" />
            </linearGradient>
            <radialGradient id="spark_champ_light" cx="50%" cy="50%" r="50%">
              <stop offset="0%" stop-color="#FFFFFF" />
              <stop offset="40%" stop-color="#FFF6D1" />
              <stop offset="80%" stop-color="#BD9549" />
              <stop offset="100%" stop-color="#855B17" />
            </radialGradient>
          </defs>
          <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
            <!-- Upper Loop -->
            <path fill="url(#champ_light)" fill-rule="evenodd" d="
              M 76,32 C 120,32 156,68 156,112 C 156,130 150,146 140,160 L 162,182 C 180,162 192,136 192,108 C 192,44 140,-8 76,-8 C 30,-8 -8,30 -8,76 C -8,104 4,130 24,150 L 46,128 C 36,114 30,98 30,80 C 30,54 50,32 76,32 Z
            "/>
            <!-- Lower Loop -->
            <path fill="url(#champ_light)" fill-rule="evenodd" d="
              M 180,224 C 136,224 100,188 100,144 C 100,126 106,110 116,96 L 94,74 C 76,94 64,120 64,148 C 64,212 116,264 180,264 C 226,264 264,226 264,180 C 264,152 252,126 232,106 L 210,128 C 220,142 226,158 226,176 C 226,202 206,224 180,224 Z
            "/>
            <circle cx="136" cy="128" r="14" fill="#CBAA64" opacity="0.35" filter="url(#glow1)" />
            <path fill="url(#spark_champ_light)" d="
              M 136,112 Q 136,128 120,128 Q 136,128 136,144 Q 136,128 152,128 Q 136,128 136,112 Z
            "/>
            <circle cx="136" cy="128" r="2.5" fill="#FFFFFF" />
          </g>
        </svg>
      </div>
    </div>
  </div>

  <!-- OPTION 3: Duo Obsidian + Radiant Shining Jewel Core -->
  <div class="card">
    <div class="card-title">
      <h2>Opsi 3: Obsidian Ribbon + Shining Jewel</h2>
      <span class="card-badge">Kontras Ikonik Tinggi</span>
    </div>
    <p class="card-desc">
      Pita simpul tetap menggunakan warna Obsidian pekat yang berwibawa, namun pusat pendaran (Sparkle/Gempita) diberi kilau emas berlian yang memancarkan pendaran cahaya (lens flare & aura bintang emas).
    </p>
    <div class="previews">
      <div class="preview-box dark">
        <span class="preview-label">DI LATAR GELAP</span>
        <svg viewBox="0 0 256 256" width="110" height="110">
          <defs>
            <linearGradient id="white_ribbon_dark" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#FFFFFF" />
              <stop offset="100%" stop-color="#D1D5DB" />
            </linearGradient>
            <radialGradient id="jewel_radial_dark" cx="50%" cy="50%" r="50%">
              <stop offset="0%" stop-color="#FFFFFF" />
              <stop offset="20%" stop-color="#FFF9D6" />
              <stop offset="55%" stop-color="#F5B838" />
              <stop offset="85%" stop-color="#B87D16" />
              <stop offset="100%" stop-color="#6E4407" />
            </radialGradient>
          </defs>
          <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
            <!-- Upper Loop (Pure White on Dark) -->
            <path fill="url(#white_ribbon_dark)" fill-rule="evenodd" d="
              M 76,32 C 120,32 156,68 156,112 C 156,130 150,146 140,160 L 162,182 C 180,162 192,136 192,108 C 192,44 140,-8 76,-8 C 30,-8 -8,30 -8,76 C -8,104 4,130 24,150 L 46,128 C 36,114 30,98 30,80 C 30,54 50,32 76,32 Z
            "/>
            <!-- Lower Loop -->
            <path fill="url(#white_ribbon_dark)" fill-rule="evenodd" d="
              M 180,224 C 136,224 100,188 100,144 C 100,126 106,110 116,96 L 94,74 C 76,94 64,120 64,148 C 64,212 116,264 180,264 C 226,264 264,226 264,180 C 264,152 252,126 232,106 L 210,128 C 220,142 226,158 226,176 C 226,202 206,224 180,224 Z
            "/>
            <!-- Radiant Flare -->
            <circle cx="136" cy="128" r="22" fill="#F5B838" opacity="0.45" filter="url(#glow1)" />
            <circle cx="136" cy="128" r="12" fill="#FFF2A3" opacity="0.6" filter="url(#glow1)" />
            <path fill="url(#jewel_radial_dark)" d="
              M 136,108 Q 136,128 116,128 Q 136,128 136,148 Q 136,128 156,128 Q 136,128 136,108 Z
            "/>
            <!-- Center Hotspot -->
            <circle cx="136" cy="128" r="3.5" fill="#FFFFFF" />
          </g>
        </svg>
      </div>

      <div class="preview-box light">
        <span class="preview-label">DI LATAR TERANG</span>
        <svg viewBox="0 0 256 256" width="110" height="110">
          <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
            <!-- Upper Loop (Obsidian Ink on Light) -->
            <path fill="#14171A" fill-rule="evenodd" d="
              M 76,32 C 120,32 156,68 156,112 C 156,130 150,146 140,160 L 162,182 C 180,162 192,136 192,108 C 192,44 140,-8 76,-8 C 30,-8 -8,30 -8,76 C -8,104 4,130 24,150 L 46,128 C 36,114 30,98 30,80 C 30,54 50,32 76,32 Z
            "/>
            <!-- Lower Loop -->
            <path fill="#14171A" fill-rule="evenodd" d="
              M 180,224 C 136,224 100,188 100,144 C 100,126 106,110 116,96 L 94,74 C 76,94 64,120 64,148 C 64,212 116,264 180,264 C 226,264 264,226 264,180 C 264,152 252,126 232,106 L 210,128 C 220,142 226,158 226,176 C 226,202 206,224 180,224 Z
            "/>
            <!-- Shining Jewel -->
            <circle cx="136" cy="128" r="20" fill="#F5B838" opacity="0.3" filter="url(#glow1)" />
            <path fill="url(#jewel_radial_dark)" d="
              M 136,108 Q 136,128 116,128 Q 136,128 136,148 Q 136,128 156,128 Q 136,128 136,108 Z
            "/>
            <circle cx="136" cy="128" r="3.5" fill="#FFFFFF" />
          </g>
        </svg>
      </div>
    </div>
  </div>

  <!-- OPTION 4: Prismatic Sculpted 3D Gold -->
  <div class="card">
    <div class="card-title">
      <h2>Opsi 4: Prismatic Sculpted 3D Gold</h2>
      <span class="card-badge">Efek Tabung Logam 3D</span>
    </div>
    <p class="card-desc">
      Setiap lengkungan pita simpul memiliki sudut pencahayaan silindris mandiri (tubular chrome-gold) sehingga tampak bervolume, solid seperti gelang emas murni dengan kilau cermin reflektif.
    </p>
    <div class="previews">
      <div class="preview-box dark">
        <span class="preview-label">DI LATAR GELAP</span>
        <svg viewBox="0 0 256 256" width="110" height="110">
          <defs>
            <linearGradient id="prism_loop1" x1="0%" y1="0%" x2="100%" y2="80%">
              <stop offset="0%" stop-color="#FFEB99" />
              <stop offset="25%" stop-color="#D69C2E" />
              <stop offset="50%" stop-color="#FFF9D6" />
              <stop offset="70%" stop-color="#9C6B14" />
              <stop offset="100%" stop-color="#F5CE69" />
            </linearGradient>
            <linearGradient id="prism_loop2" x1="100%" y1="100%" x2="0%" y2="20%">
              <stop offset="0%" stop-color="#FFEB99" />
              <stop offset="25%" stop-color="#D69C2E" />
              <stop offset="50%" stop-color="#FFF9D6" />
              <stop offset="70%" stop-color="#9C6B14" />
              <stop offset="100%" stop-color="#F5CE69" />
            </linearGradient>
          </defs>
          <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
            <!-- Upper Loop with Loop 1 Gradient -->
            <path fill="url(#prism_loop1)" fill-rule="evenodd" d="
              M 76,32 C 120,32 156,68 156,112 C 156,130 150,146 140,160 L 162,182 C 180,162 192,136 192,108 C 192,44 140,-8 76,-8 C 30,-8 -8,30 -8,76 C -8,104 4,130 24,150 L 46,128 C 36,114 30,98 30,80 C 30,54 50,32 76,32 Z
            "/>
            <!-- Lower Loop with Loop 2 Gradient -->
            <path fill="url(#prism_loop2)" fill-rule="evenodd" d="
              M 180,224 C 136,224 100,188 100,144 C 100,126 106,110 116,96 L 94,74 C 76,94 64,120 64,148 C 64,212 116,264 180,264 C 226,264 264,226 264,180 C 264,152 252,126 232,106 L 210,128 C 220,142 226,158 226,176 C 226,202 206,224 180,224 Z
            "/>
            <!-- Center Diamond Jewel -->
            <circle cx="136" cy="128" r="18" fill="#FCE185" opacity="0.4" filter="url(#glow1)" />
            <path fill="url(#gold24k_dark)" d="
              M 136,108 Q 136,128 116,128 Q 136,128 136,148 Q 136,128 156,128 Q 136,128 136,108 Z
            "/>
            <circle cx="136" cy="128" r="3" fill="#FFFFFF" />
          </g>
        </svg>
      </div>

      <div class="preview-box light">
        <span class="preview-label">DI LATAR TERANG</span>
        <svg viewBox="0 0 256 256" width="110" height="110">
          <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
            <!-- Upper Loop -->
            <path fill="url(#prism_loop1)" fill-rule="evenodd" d="
              M 76,32 C 120,32 156,68 156,112 C 156,130 150,146 140,160 L 162,182 C 180,162 192,136 192,108 C 192,44 140,-8 76,-8 C 30,-8 -8,30 -8,76 C -8,104 4,130 24,150 L 46,128 C 36,114 30,98 30,80 C 30,54 50,32 76,32 Z
            "/>
            <!-- Lower Loop -->
            <path fill="url(#prism_loop2)" fill-rule="evenodd" d="
              M 180,224 C 136,224 100,188 100,144 C 100,126 106,110 116,96 L 94,74 C 76,94 64,120 64,148 C 64,212 116,264 180,264 C 226,264 264,226 264,180 C 264,152 252,126 232,106 L 210,128 C 220,142 226,158 226,176 C 226,202 206,224 180,224 Z
            "/>
            <circle cx="136" cy="128" r="18" fill="#FCE185" opacity="0.3" filter="url(#glow1)" />
            <path fill="url(#gold24k_light)" d="
              M 136,108 Q 136,128 116,128 Q 136,128 136,148 Q 136,128 156,128 Q 136,128 136,108 Z
            "/>
            <circle cx="136" cy="128" r="3" fill="#FFFFFF" />
          </g>
        </svg>
      </div>
    </div>
  </div>

</div>

</body>
</html>
"""

with open("branding/kit/gold-options.html", "w") as f:
    f.write(html_content)

print("Saved branding/kit/gold-options.html")

chrome_cmd = [
    "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome",
    "--headless=new",
    "--screenshot=/Users/Rama/.gemini/antigravity/brain/f836a7aa-9477-4a0e-a027-7e883d248a05/shimmering-gold-options.png",
    "--window-size=1280,1050",
    "--default-background-color=00000000",
    os.path.abspath("branding/kit/gold-options.html")
]

subprocess.run(chrome_cmd, check=True)
print("Rendered shimmering-gold-options.png")
