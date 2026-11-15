#!/usr/bin/env python3
"""
Refined negative-space G generator inside Concept C (Infinity Love Knot).
Explores 3 precise ways to sculpt the white center into an unmistakable 'G':
1. 'Subtle Spur Negative G' - The two Concept C loops spaced out, with a clean black crossbar entering the white center.
2. 'Sculpted Negative G' - The inner white contour between the two spaced loops forms a classic uppercase G.
3. 'Negative Spark G' - Spaced loops with a central diamond core that anchors the negative-space G.
"""

import os

def create_neg_g_opt1():
    """
    Option 1: Subtle Spur Negative G
    Directly addresses: 'dia nempel ya, aku mau mungkin agak renggang, jadi ditengah (yg sekarang masih warna putih, itu sedikit bisa membentuk huruf G)'
    The two loops are separated with 18px clearance.
    The lower loop extends an elegant horizontal spur (Y=128, X=136..180) into the white lens.
    Looking at the white space: It flows around the top, left, bottom, and around the spur -> NEGATIVE G!
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Negative Space G (Spur)</title>
  <g transform="translate(128, 128) scale(0.85) translate(-128, -128)">
    <!-- Loop 1: Upper-Left Ribbon (Spaced out by 16px, framing top/left of white G) -->
    <path fill="#000000" d="
      M 80,36
      C 126,36 162,72 162,118
      C 162,132 156,146 146,158
      L 124,136
      C 128,130 130,124 130,118
      C 130,94 110,74 86,74
      C 62,74 42,94 42,118
      C 42,128 46,138 52,146
      L 28,170
      C 16,156 10,138 10,118
      C 10,72 42,36 80,36
      Z
    "/>
    <!-- Loop 2: Lower-Right Ribbon with Inward Horizontal Spur (framing bottom/right & crossbar of white G) -->
    <path fill="#000000" d="
      M 176,220
      C 130,220 94,184 94,138
      C 94,124 100,110 110,98
      L 132,120
      C 128,126 126,132 126,138
      C 126,162 146,182 170,182
      C 194,182 214,162 214,138
      L 214,116
      L 136,116
      L 136,142
      L 184,142
      C 184,152 178,162 170,168
      L 192,190
      C 208,176 218,156 220,134
      C 236,146 246,128 246,110
      L 246,138
      C 246,184 214,220 176,220
      Z
    "/>
  </g>
</svg>'''
    return svg

def create_neg_g_opt2():
    """
    Option 2: Sculpted Negative G
    The two loops are spaced out with an airy, breathing gap.
    The space between them in the center is an unmistakably carved uppercase 'G'.
    The top-right gap is the open mouth of the white G.
    A solid horizontal black crossbar defines the G's inner shelf.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Sculpted Negative G</title>
  <g transform="translate(128, 128) scale(0.85) translate(-128, -128)">
    <!-- Loop 1: Upper-Left (Crown & Left of G) -->
    <path fill="#000000" d="
      M 84,36
      C 130,36 166,70 168,114
      L 136,114
      C 134,88 112,68 84,68
      C 56,68 34,90 34,118
      C 34,132 40,144 48,154
      L 24,178
      C 12,162 4,141 4,118
      C 4,70 40,36 84,36
      Z
    "/>
    <!-- Loop 2: Lower-Right with G-Spur (Base, Right & Crossbar) -->
    <path fill="#000000" d="
      M 172,220
      C 126,220 90,186 88,142
      L 120,142
      C 122,168 144,188 172,188
      C 200,188 222,166 222,138
      L 222,116
      L 136,116
      L 136,144
      L 190,144
      C 190,154 182,164 172,172
      L 196,196
      C 214,178 226,154 226,128
      L 252,128
      C 252,176 216,220 172,220
      Z
    "/>
  </g>
</svg>'''
    return svg

def create_neg_g_opt3():
    """
    Option 3: Balanced Spaced Knot with Central White G
    The two loops from Concept C are strictly preserved, but spaced apart by 24px.
    In the center, an elegant horizontal bar bridges the right loop, perfectly
    carving a readable 'G' in the negative white space.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Balanced Spaced Knot G</title>
  <g transform="translate(128, 128) scale(0.82) translate(-128, -128)">
    <!-- Loop 1: Upper-Left (shifted -12, -12) -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 76,32
      C 120,32 156,68 156,112
      C 156,128 150,144 140,156
      L 116,132
      C 120,126 122,120 122,112
      C 122,90 104,72 82,72
      C 60,72 42,90 42,112
      C 42,122 46,130 52,138
      L 28,162
      C 16,148 10,131 10,112
      C 10,68 40,32 76,32
      Z
    "/>
    <!-- Loop 2: Lower-Right (shifted +12, +12) with horizontal crossbar into center -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 180,224
      C 136,224 100,188 100,144
      C 100,128 106,112 116,100
      L 140,124
      C 136,130 134,136 134,144
      C 134,166 152,184 174,184
      C 196,184 214,166 214,144
      L 214,124
      L 146,124
      L 146,150
      L 186,150
      C 186,156 182,164 174,170
      L 198,194
      C 214,178 226,156 226,132
      C 240,146 248,126 248,108
      L 248,144
      C 248,188 218,224 180,224
      Z
    "/>
  </g>
</svg>'''
    return svg

def create_lockup_svg(symbol_svg, title):
    start = symbol_svg.find('>') + 1
    end = symbol_svg.rfind('</svg>')
    inner = symbol_svg[start:end].strip()
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 880 256" width="880" height="256">
  <title>{title} Lockup</title>
  <g transform="translate(16, 0)">
    {inner}
  </g>
  <text x="270" y="138" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="78" font-weight="800" letter-spacing="4" fill="#000000">GEMPITA</text>
  <text x="274" y="184" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="20" font-weight="600" letter-spacing="14" fill="#666666">INVITATION</text>
</svg>'''

if __name__ == "__main__":
    os.makedirs("branding/v4/final", exist_ok=True)
    with open("branding/v4/final/neg-1.svg", "w") as f:
        f.write(create_neg_g_opt1())
    with open("branding/v4/final/neg-1-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_neg_g_opt1(), "Gempita - Negative Space G (Spur)"))

    with open("branding/v4/final/neg-2.svg", "w") as f:
        f.write(create_neg_g_opt2())
    with open("branding/v4/final/neg-2-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_neg_g_opt2(), "Gempita - Sculpted Negative G"))

    with open("branding/v4/final/neg-3.svg", "w") as f:
        f.write(create_neg_g_opt3())
    with open("branding/v4/final/neg-3-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_neg_g_opt3(), "Gempita - Balanced Spaced Knot G"))

    print("V4 negative-space G SVGs generated.")
