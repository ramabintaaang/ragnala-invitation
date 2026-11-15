#!/usr/bin/env python3
"""
Master Kit Builder for Gempita Invitation Logo.
Builds the final approved design:
Option C: 'Spaced Knot + Center Spark G' (Infinity Love Knot with Jeweled Core)
With 24K Royal Gold Foil Metallic Gradient for genuine, gleaming luxury.
"""

import os

DEFS_GOLD_24K = """  <defs>
    <!-- 24K Royal Gold Foil Metallic Gradient -->
    <linearGradient id="gold24k" x1="15%" y1="0%" x2="85%" y2="100%">
      <stop offset="0%" stop-color="#9E691A" />
      <stop offset="20%" stop-color="#DFAC42" />
      <stop offset="38%" stop-color="#FFF5C2" />
      <stop offset="52%" stop-color="#F2C457" />
      <stop offset="75%" stop-color="#B27821" />
      <stop offset="90%" stop-color="#FEDD7E" />
      <stop offset="100%" stop-color="#7B4E0D" />
    </linearGradient>
    <!-- Shimmering Center Spark with Radial Gleam & White Hotspot -->
    <radialGradient id="spark24k" cx="50%" cy="50%" r="50%">
      <stop offset="0%" stop-color="#FFFFFF" />
      <stop offset="25%" stop-color="#FFF8D6" />
      <stop offset="60%" stop-color="#F3C352" />
      <stop offset="100%" stop-color="#B27821" />
    </radialGradient>
    <filter id="sparkGlow" x="-30%" y="-30%" width="160%" height="160%">
      <feGaussianBlur stdDeviation="3" result="blur" />
      <feComposite in="SourceGraphic" in2="blur" operator="over" />
    </filter>
  </defs>"""

def get_symbol_svg(mode="duo"):
    """
    Master Symbol: Spaced Infinity Love Knot with 24K Royal Gold Foil Shimmer.
    mode options:
      'duo': Obsidian Ink loops + 24K Royal Gold Foil Sparkle
      'gold': Full 24K Royal Gold Foil loops + Sparkle
      'white': White loops + 24K Royal Gold Foil Sparkle
      'mono-black': 100% black (no gradients)
      'mono-white': 100% white (no gradients)
    """
    if mode == "mono-black":
        loop_fill = "#000000"
        spark_markup = """    <path fill="#000000" d="
      M 136,112 Q 136,128 120,128 Q 136,128 136,144 Q 136,128 152,128 Q 136,128 136,112 Z
    "/>"""
        defs_markup = ""
    elif mode == "mono-white":
        loop_fill = "#FFFFFF"
        spark_markup = """    <path fill="#FFFFFF" d="
      M 136,112 Q 136,128 120,128 Q 136,128 136,144 Q 136,128 152,128 Q 136,128 136,112 Z
    "/>"""
        defs_markup = ""
    else:
        defs_markup = DEFS_GOLD_24K
        if mode == "gold":
            loop_fill = "url(#gold24k)"
        elif mode == "white":
            loop_fill = "#FFFFFF"
        else: # duo
            loop_fill = "#14171A"

        spark_markup = """    <!-- Center Celebration Sparkle with 24K Glow & Diamond Core -->
    <circle cx="136" cy="128" r="14" fill="#F3C352" opacity="0.35" filter="url(#sparkGlow)" />
    <path fill="url(#spark24k)" d="
      M 136,110 Q 136,128 118,128 Q 136,128 136,146 Q 136,128 154,128 Q 136,128 136,110 Z
    "/>
    <circle cx="136" cy="128" r="2.5" fill="#FFFFFF" />"""

    return f"""<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita Invitation - Brand Symbol</title>
{defs_markup}
  <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
    <!-- Loop 1: Upper-Left Ribbon (Shifted -12, -12 for breathing room) -->
    <path fill="{loop_fill}" fill-rule="evenodd" d="
      M 76,32
      C 120,32 156,68 156,112
      C 156,130 150,146 140,160
      L 162,182
      C 180,162 192,136 192,108
      C 192,44 140,-8 76,-8
      C 30,-8 -8,30 -8,76
      C -8,104 4,130 24,150
      L 46,128
      C 36,114 30,98 30,80
      C 30,54 50,32 76,32
      Z
    "/>
    <!-- Loop 2: Lower-Right Ribbon (Shifted +12, +12) -->
    <path fill="{loop_fill}" fill-rule="evenodd" d="
      M 180,224
      C 136,224 100,188 100,144
      C 100,126 106,110 116,96
      L 94,74
      C 76,94 64,120 64,148
      C 64,212 116,264 180,264
      C 226,264 264,226 264,180
      C 264,152 252,126 232,106
      L 210,128
      C 220,142 226,158 226,176
      C 226,202 206,224 180,224
      Z
    "/>
{spark_markup}
  </g>
</svg>"""

def get_horizontal_lockup(mode="duo"):
    """Horizontal Lockup: Symbol on Left + Typography on Right."""
    if mode == "mono-black":
        defs_markup = ""
        loop_fill = "#000000"
        title_fill = "#000000"
        sub_fill = "#666666"
        spark_markup = """    <path fill="#000000" d="
      M 136,112 Q 136,128 120,128 Q 136,128 136,144 Q 136,128 152,128 Q 136,128 136,112 Z
    "/>"""
    elif mode == "mono-white":
        defs_markup = ""
        loop_fill = "#FFFFFF"
        title_fill = "#FFFFFF"
        sub_fill = "#D1D5DB"
        spark_markup = """    <path fill="#FFFFFF" d="
      M 136,112 Q 136,128 120,128 Q 136,128 136,144 Q 136,128 152,128 Q 136,128 136,112 Z
    "/>"""
    else:
        defs_markup = DEFS_GOLD_24K
        if mode == "gold":
            loop_fill = "url(#gold24k)"
            title_fill = "url(#gold24k)"
            sub_fill = "#DFAC42"
        elif mode == "white":
            loop_fill = "#FFFFFF"
            title_fill = "#FFFFFF"
            sub_fill = "#DFAC42"
        else: # duo
            loop_fill = "#14171A"
            title_fill = "#14171A"
            sub_fill = "#B27821"

        spark_markup = """    <circle cx="136" cy="128" r="14" fill="#F3C352" opacity="0.35" filter="url(#sparkGlow)" />
    <path fill="url(#spark24k)" d="
      M 136,110 Q 136,128 118,128 Q 136,128 136,146 Q 136,128 154,128 Q 136,128 136,110 Z
    "/>
    <circle cx="136" cy="128" r="2.5" fill="#FFFFFF" />"""

    symbol_inner = f"""    <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
      <path fill="{loop_fill}" fill-rule="evenodd" d="
        M 76,32 C 120,32 156,68 156,112 C 156,130 150,146 140,160 L 162,182 C 180,162 192,136 192,108 C 192,44 140,-8 76,-8 C 30,-8 -8,30 -8,76 C -8,104 4,130 24,150 L 46,128 C 36,114 30,98 30,80 C 30,54 50,32 76,32 Z
      "/>
      <path fill="{loop_fill}" fill-rule="evenodd" d="
        M 180,224 C 136,224 100,188 100,144 C 100,126 106,110 116,96 L 94,74 C 76,94 64,120 64,148 C 64,212 116,264 180,264 C 226,264 264,226 264,180 C 264,152 252,126 232,106 L 210,128 C 220,142 226,158 226,176 C 226,202 206,224 180,224 Z
      "/>
{spark_markup}
    </g>"""

    return f"""<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 880 256" width="880" height="256">
  <title>Gempita Invitation - Horizontal Lockup</title>
{defs_markup}
  <g transform="translate(16, 0)">
{symbol_inner}
  </g>
  <text x="270" y="138" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Playfair Display', serif, sans-serif" font-size="78" font-weight="800" letter-spacing="4" fill="{title_fill}">GEMPITA</text>
  <text x="274" y="184" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="20" font-weight="600" letter-spacing="14" fill="{sub_fill}">INVITATION</text>
</svg>"""

def get_stacked_lockup(mode="duo"):
    """Stacked Lockup: Centered Symbol on Top + Typography Below."""
    if mode == "white":
        defs_markup = DEFS_GOLD_24K
        loop_fill = "#FFFFFF"
        title_fill = "#FFFFFF"
        sub_fill = "#DFAC42"
        spark_markup = """    <circle cx="136" cy="128" r="14" fill="#F3C352" opacity="0.35" filter="url(#sparkGlow)" />
    <path fill="url(#spark24k)" d="
      M 136,110 Q 136,128 118,128 Q 136,128 136,146 Q 136,128 154,128 Q 136,128 136,110 Z
    "/>
    <circle cx="136" cy="128" r="2.5" fill="#FFFFFF" />"""
    elif mode == "gold":
        defs_markup = DEFS_GOLD_24K
        loop_fill = "url(#gold24k)"
        title_fill = "url(#gold24k)"
        sub_fill = "#DFAC42"
        spark_markup = """    <circle cx="136" cy="128" r="14" fill="#F3C352" opacity="0.35" filter="url(#sparkGlow)" />
    <path fill="url(#spark24k)" d="
      M 136,110 Q 136,128 118,128 Q 136,128 136,146 Q 136,128 154,128 Q 136,128 136,110 Z
    "/>
    <circle cx="136" cy="128" r="2.5" fill="#FFFFFF" />"""
    else: # duo
        defs_markup = DEFS_GOLD_24K
        loop_fill = "#14171A"
        title_fill = "#14171A"
        sub_fill = "#B27821"
        spark_markup = """    <circle cx="136" cy="128" r="14" fill="#F3C352" opacity="0.35" filter="url(#sparkGlow)" />
    <path fill="url(#spark24k)" d="
      M 136,110 Q 136,128 118,128 Q 136,128 136,146 Q 136,128 154,128 Q 136,128 136,110 Z
    "/>
    <circle cx="136" cy="128" r="2.5" fill="#FFFFFF" />"""

    symbol_inner = f"""    <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
      <path fill="{loop_fill}" fill-rule="evenodd" d="
        M 76,32 C 120,32 156,68 156,112 C 156,130 150,146 140,160 L 162,182 C 180,162 192,136 192,108 C 192,44 140,-8 76,-8 C 30,-8 -8,30 -8,76 C -8,104 4,130 24,150 L 46,128 C 36,114 30,98 30,80 C 30,54 50,32 76,32 Z
      "/>
      <path fill="{loop_fill}" fill-rule="evenodd" d="
        M 180,224 C 136,224 100,188 100,144 C 100,126 106,110 116,96 L 94,74 C 76,94 64,120 64,148 C 64,212 116,264 180,264 C 226,264 264,226 264,180 C 264,152 252,126 232,106 L 210,128 C 220,142 226,158 226,176 C 226,202 206,224 180,224 Z
      "/>
{spark_markup}
    </g>"""

    return f"""<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="400" height="400">
  <title>Gempita Invitation - Stacked Lockup</title>
{defs_markup}
  <g transform="translate(72, 10)">
{symbol_inner}
  </g>
  <text x="200" y="310" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="46" font-weight="800" letter-spacing="4" fill="{title_fill}">GEMPITA</text>
  <text x="200" y="348" text-anchor="middle" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="14" font-weight="600" letter-spacing="10" fill="{sub_fill}">INVITATION</text>
</svg>"""

if __name__ == "__main__":
    out_dir = "branding/kit"
    os.makedirs(out_dir, exist_ok=True)
    
    # 1. Master Symbols
    with open(f"{out_dir}/gempita-symbol.svg", "w") as f:
        f.write(get_symbol_svg("duo"))
    with open(f"{out_dir}/gempita-symbol-black.svg", "w") as f:
        f.write(get_symbol_svg("mono-black"))
    with open(f"{out_dir}/gempita-symbol-gold.svg", "w") as f:
        f.write(get_symbol_svg("gold"))
    with open(f"{out_dir}/gempita-symbol-white.svg", "w") as f:
        f.write(get_symbol_svg("white"))
        
    # 2. Horizontal Lockups
    with open(f"{out_dir}/gempita-horizontal.svg", "w") as f:
        f.write(get_horizontal_lockup("duo"))
    with open(f"{out_dir}/gempita-horizontal-black.svg", "w") as f:
        f.write(get_horizontal_lockup("mono-black"))
    with open(f"{out_dir}/gempita-horizontal-gold.svg", "w") as f:
        f.write(get_horizontal_lockup("gold"))
    with open(f"{out_dir}/gempita-horizontal-white.svg", "w") as f:
        f.write(get_horizontal_lockup("white"))

    # 3. Stacked Lockups
    with open(f"{out_dir}/gempita-stacked.svg", "w") as f:
        f.write(get_stacked_lockup("duo"))
    with open(f"{out_dir}/gempita-stacked-gold.svg", "w") as f:
        f.write(get_stacked_lockup("gold"))
    with open(f"{out_dir}/gempita-stacked-white.svg", "w") as f:
        f.write(get_stacked_lockup("white"))

    print("Master kit vector assets generated with 24K Royal Gold Foil.")
