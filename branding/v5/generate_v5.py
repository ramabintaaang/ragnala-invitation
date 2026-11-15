#!/usr/bin/env python3
"""
Negative-Space 'G' inside the Spaced Infinity Love Knot (Concept C).
3 distinct, high-craft executions:
Option A: 'Negative G - Inward Spur' (Pristine Concept C loops spaced out, right inner boundary extends clean 24px horizontal shelf into white center)
Option B: 'Negative G - The Open Portal' (Two spaced-out ribbon loops with a 24px breathing channel, forming an open white G in the center)
Option C: 'Negative G - Floating Spark Core' (The two spaced loops frame a white G counter, anchored by a delicate center diamond spur)
"""

import os

def create_neg_g_a():
    """
    Option A: 'Negative G - Inward Spur'
    Pristine Concept C loops, spaced apart by 20px along the axis.
    The right loop has a clean horizontal bar (crossbar) extending into the central white space.
    The white space wraps around it, forming a subtle, elegant negative-space 'G'.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Negative G Knot (Spur)</title>
  <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
    <!-- Loop 1: Upper-Left Oval Ribbon (Spaced out -10, -10) -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 78,34
      C 122,34 158,70 158,114
      C 158,132 152,148 142,162
      L 164,184
      C 182,164 194,138 194,110
      C 194,46 142,-6 78,-6
      C 32,-6 -6,32 -6,78
      C -6,106 6,132 26,152
      L 48,130
      C 38,116 32,100 32,82
      C 32,56 52,34 78,34
      Z
    "/>
    <!-- Loop 2: Lower-Right Ribbon (Spaced out +10, +10) with horizontal spur forming white G -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 178,222
      C 134,222 98,186 98,142
      C 98,124 104,108 114,94
      L 92,72
      C 74,92 62,118 62,146
      C 62,210 114,262 178,262
      C 224,262 262,224 262,178
      C 262,150 250,124 230,104
      L 208,126
      C 218,140 224,156 224,174
      C 224,200 204,222 178,222
      Z
      M 198,118
      L 136,118
      L 136,142
      L 198,142
      Z
    "/>
  </g>
</svg>'''
    return svg

def create_neg_g_b():
    """
    Option B: 'Negative G - The Open Portal'
    The two loops are spaced apart with 28px breathing channel.
    The upper-left loop frames the top and left of the white G.
    The lower-right loop frames the bottom and right, and terminates inward
    at the equator, making the entire white center an undeniable, gorgeous G.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Negative G Knot (Open Portal)</title>
  <g transform="translate(128, 128) scale(0.82) translate(-128, -128)">
    <!-- Loop 1: Upper-Left Ribbon (Shifted -14, -14) -->
    <path fill="#000000" d="
      M 74,30
      C 118,30 154,66 154,110
      C 154,126 148,140 138,152
      L 116,130
      C 122,124 126,118 126,110
      C 126,86 106,66 82,66
      C 58,66 38,86 38,110
      C 38,122 43,132 50,140
      L 28,162
      C 14,148 6,130 6,110
      C 6,66 40,30 74,30
      Z
    "/>
    <!-- Loop 2: Lower-Right Ribbon with G crossbar entering the white center -->
    <path fill="#000000" d="
      M 182,226
      C 138,226 102,190 102,146
      C 102,130 108,116 118,104
      L 140,126
      C 134,132 130,138 130,146
      C 130,170 150,190 174,190
      C 198,190 218,170 218,146
      L 218,122
      L 142,122
      L 142,148
      L 186,148
      C 186,154 182,162 174,168
      L 196,190
      C 214,174 226,152 226,128
      C 238,142 248,122 248,106
      L 248,146
      C 248,190 218,226 182,226
      Z
    "/>
  </g>
</svg>'''
    return svg

def create_neg_g_c():
    """
    Option C: 'Negative G - Floating Spark Core'
    The two loops of Concept C are spaced apart cleanly by 24px.
    In the central white lens, a black 4-point diamond star floats as the focal point,
    transforming the white space into a celebratory negative-space G spark.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Negative G Knot (Spark Core)</title>
  <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
    <!-- Loop 1: Upper-Left (Shifted -12, -12 for breathing room) -->
    <path fill="#000000" fill-rule="evenodd" d="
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
    <!-- Loop 2: Lower-Right (Shifted +12, +12) -->
    <path fill="#000000" fill-rule="evenodd" d="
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
    <!-- Floating Spark in the white center acting as the G crossbar / core -->
    <path fill="#000000" d="
      M 136,114
      Q 136,128 122,128
      Q 136,128 136,142
      Q 136,128 160,128
      Q 136,128 136,114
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
    os.makedirs("branding/v5", exist_ok=True)
    with open("branding/v5/neg-a.svg", "w") as f:
        f.write(create_neg_g_a())
    with open("branding/v5/neg-a-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_neg_g_a(), "Negative G - Spur"))

    with open("branding/v5/neg-b.svg", "w") as f:
        f.write(create_neg_g_b())
    with open("branding/v5/neg-b-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_neg_g_b(), "Negative G - Open Portal"))

    with open("branding/v5/neg-c.svg", "w") as f:
        f.write(create_neg_g_c())
    with open("branding/v5/neg-c-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_neg_g_c(), "Negative G - Spark Core"))

    print("V5 Negative G files created.")
