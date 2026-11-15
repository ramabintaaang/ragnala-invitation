#!/usr/bin/env python3
"""
Test refined knot-G concepts:
Concept 1: 'The Wedding Ring & G' (One pure wedding band interlocked with the Gempita G, Concept C style)
Concept 2: 'The Knot IS G' (Two interlocking ribbon loops that together trace the complete silhouette of uppercase G)
Concept 3: 'Infinity G Loop' (Concept C's 45-degree tilted knot, with a crisp equator crossbar)
"""

import os

def create_ring_and_g():
    """
    Concept 1: 'The Wedding Ring & G'
    Two interlocked bands in the exact visual style of Concept C:
    Left Band: Pristine circular wedding ring (eternity).
    Right Band: Bespoke uppercase G that interlocks through the ring.
    Together they form the ultimate digital invitation metaphor: Wedding Ring + Gempita.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Wedding Ring and G</title>
  <!-- Ring 1: Wedding Band (tilted 45°, oval link) -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 92,44
    C 130,44 162,74 162,112
    C 162,126 157,140 148,150
    L 124,126
    C 128,122 130,117 130,112
    C 130,92 114,76 92,76
    C 72,76 56,92 56,112
    C 56,122 60,130 66,136
    L 42,160
    C 30,148 24,131 24,112
    C 24,74 54,44 92,44
    Z
  "/>
  <!-- Ring 2: Interlocking Gempita G -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 194,76
    C 178,54 154,40 126,40
    L 126,72
    C 144,72 162,82 172,98
    L 194,76
    Z
    M 126,184
    C 96,184 72,160 72,130
    L 40,130
    C 40,178 78,216 126,216
    C 168,216 206,184 214,142
    L 214,116
    L 136,116
    L 136,146
    L 182,146
    C 174,168 152,184 126,184
    Z
  "/>
</svg>'''
    return svg

def create_knot_is_g():
    """
    Concept 2: 'The Knot IS G'
    Two ribbon links where the overall knot forms the letter G:
    Upper loop sweeps across top, lower loop sweeps around bottom and has an inward spur,
    interlocking at the 45-degree angle of Concept C.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - The Knot IS G</title>
  <!-- Upper Ribbon (Top curve of G and top knot loop) -->
  <path fill="#000000" d="
    M 184,68
    C 168,44 148,32 124,32
    C 76,32 36,70 34,120
    L 66,120
    C 68,88 94,64 124,64
    C 140,64 154,72 164,84
    L 134,114
    C 126,106 116,102 106,102
    C 90,102 76,116 76,132
    L 44,132
    C 44,98 72,70 106,70
    C 120,70 134,76 144,86
    L 184,68
    Z
  "/>
  <!-- Lower Ribbon (Base of G, upright, crossbar and interlocking knot loop) -->
  <path fill="#000000" d="
    M 124,224
    C 172,224 212,188 220,140
    L 220,116
    L 136,116
    L 136,148
    L 186,148
    C 178,172 154,192 124,192
    C 94,192 68,168 66,138
    L 34,138
    C 36,186 76,224 124,224
    Z
  "/>
</svg>'''
    return svg

def create_true_c_with_g():
    """
    Concept 3: 'Pure Concept C + G Crossbar'
    Takes the EXACT coordinates of Concept C from Round 2.
    Only difference: The lower loop's right side terminates in an elegant G crossbar
    pointing horizontally left into the center counter.
    """
    # In Concept C (Round 2):
    # Upper-left link: M 88,44 ... M 168,212 ...
    # Scaled by 0.80 at (128, 128)
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Pure Concept C with G</title>
  <g transform="translate(128, 128) scale(0.82) translate(-128, -128)">
    <!-- Link 1: Upper-Left Oval Ring (Unchanged from Concept C) -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 88,44
      C 132,44 168,80 168,124
      C 168,142 162,158 152,172
      L 174,194
      C 192,174 204,148 204,120
      C 204,56 152,4 88,4
      C 42,4 4,42 4,88
      C 4,116 16,142 36,162
      L 58,140
      C 48,126 42,110 42,92
      C 42,66 62,44 88,44
      Z
    "/>
    <!-- Link 2: Lower-Right Ring Evolved into G (crossbar at Y=132) -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 168,212
      C 124,212 88,176 88,132
      C 88,114 94,98 104,84
      L 82,62
      C 64,82 52,108 52,136
      C 52,200 104,252 168,252
      C 214,252 252,214 252,168
      L 252,124
      L 164,124
      L 164,156
      L 214,156
      C 212,178 194,212 168,212
      Z
    "/>
  </g>
</svg>'''
    return svg

if __name__ == "__main__":
    os.makedirs("branding/v3/test", exist_ok=True)
    with open("branding/v3/test/t1.svg", "w") as f:
        f.write(create_ring_and_g())
    with open("branding/v3/test/t2.svg", "w") as f:
        f.write(create_knot_is_g())
    with open("branding/v3/test/t3.svg", "w") as f:
        f.write(create_true_c_with_g())
    print("Test SVGs written.")
