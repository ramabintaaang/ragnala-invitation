#!/usr/bin/env python3
"""
Non-lettermark symbol generator for Gempita Invitation.
Explores 3 completely new symbolic / pictorial directions:
1. 'Radiant Spark' (Kemeriahan / Celebration Starburst)
2. 'Grand Archway' (Pintu Gerbang Undangan & Pesta)
3. 'Twin Bloom' (Dua Hati & Kelopak Bunga Pernikahan Abadi)
"""

import os
import math

def create_symbol_1():
    """
    Direction 1: 'Radiant Spark' (Celebration Starburst / Kilau Gempita)
    An 8-point geometric celebration jewel composed of a primary 4-point diamond star
    interlocked with 4 diagonal radiant facets. Bold, radiant, scales down to 16px.
    """
    # 256x256 canvas, center (128, 128)
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Radiant Spark</title>
  <!-- Primary 4-point diamond star -->
  <path fill="#000000" d="
    M 128,24
    Q 128,100 52,128
    Q 128,156 128,232
    Q 128,156 204,128
    Q 128,100 128,24
    Z
  "/>
  <!-- Secondary 4 diagonal celebration rays -->
  <path fill="#000000" d="
    M 128,74 L 140,116 L 182,128 L 140,140 L 128,182 L 116,140 L 74,128 L 116,116 Z
  "/>
  <!-- Central core diamond cutout for optical depth and lightness -->
  <path fill="#ffffff" d="
    M 128,108 L 148,128 L 128,148 L 108,128 Z
  "/>
</svg>'''

def create_symbol_1_mono():
    """Single-compound path version for 100% one-color purity (using evenodd)"""
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Radiant Spark</title>
  <path fill="#000000" fill-rule="evenodd" d="
    M 128,24
    Q 128,100 52,128
    Q 128,156 128,232
    Q 128,156 204,128
    Q 128,100 128,24
    Z
    M 128,68
    L 142,114
    L 188,128
    L 142,142
    L 128,188
    L 114,142
    L 68,128
    L 114,114
    Z
    M 128,104
    L 152,128
    L 128,152
    L 104,128
    Z
  "/>
</svg>'''

def create_symbol_2():
    """
    Direction 2: 'Grand Archway' (Gerbang Undangan Bahagia)
    An architectural wedding portal with a celebration star illuminating the threshold.
    Evokes entering the grand wedding hall and opening the virtual invitation.
    """
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Grand Archway</title>
  <!-- Architectural Archway: outer R=88, inner R=52, pillar height 100 -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 128,32
    C 76.6,32 36,72.6 36,124
    L 36,224
    L 76,224
    L 76,124
    C 76,95.3 99.3,72 128,72
    C 156.7,72 180,95.3 180,124
    L 180,224
    L 220,224
    L 220,124
    C 220,72.6 179.4,32 128,32
    Z
    M 128,110
    Q 128,136 102,136
    Q 128,136 128,162
    Q 128,136 154,136
    Q 128,136 128,110
    Z
  "/>
</svg>'''

def create_symbol_3():
    """
    Direction 3: 'Twin Bloom' (Dua Hati & Kelopak Bunga Bahagia)
    Two intertwined, blooming petals forming an abstract heart and infinity curve.
    Celebrates romantic union, warmth, and blossoming happiness.
    """
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Twin Bloom</title>
  <!-- Symmetrical blooming heart petals -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 128,68
    C 142,42 172,32 198,46
    C 226,60 234,96 216,126
    C 198,156 154,196 128,220
    C 102,196 58,156 40,126
    C 22,96 30,60 58,46
    C 84,32 114,42 128,68
    Z
    M 128,102
    C 118,80 96,72 76,82
    C 56,92 50,118 64,138
    C 78,160 110,190 128,206
    C 146,190 178,160 192,138
    C 206,118 200,92 180,82
    C 160,72 138,80 128,102
    Z
    M 128,124
    Q 128,142 112,142
    Q 128,142 128,160
    Q 128,142 144,142
    Q 128,142 128,124
    Z
  "/>
</svg>'''

def create_lockup(symbol_svg_path, name_title):
    pass

if __name__ == "__main__":
    os.makedirs("branding/symbols", exist_ok=True)
    with open("branding/symbols/symbol-1-spark.svg", "w") as f:
        f.write(create_symbol_1_mono())
    with open("branding/symbols/symbol-2-arch.svg", "w") as f:
        f.write(create_symbol_2())
    with open("branding/symbols/symbol-3-bloom.svg", "w") as f:
        f.write(create_symbol_3())
    print("New symbols generated.")
