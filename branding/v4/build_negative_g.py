#!/usr/bin/env python3
"""
Negative-Space 'G' inside the Infinity Love Knot.
Directly solves the user's brief:
- Preserves the exact Concept C Infinity Love Knot aesthetic
- Spaced out with breathing room ("agak renggang")
- The white space in the middle forms an unmistakable uppercase 'G'
"""

import os
import math

def create_neg_g_1():
    """
    Variation 1: 'Negative Space G - Sculpted Ribbon'
    Loop 1 (Top-Left): Unchanged Concept C oval curve, spaced out.
    Loop 2 (Bottom-Right): Sweeps around base, and on the right side,
    a horizontal spur projects inward into the white center, forming
    the crossbar of the white 'G'. The top-right gap allows the white
    'G' to breathe.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Negative Space G (Knot 1)</title>
  <g transform="translate(128, 128) scale(0.85) translate(-128, -128)">
    <!-- Loop 1: Upper-Left Ribbon (Spaced out, forms top/left of white G) -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 80,36
      C 126,36 162,72 162,118
      C 162,126 160,134 156,142
      L 126,120
      C 127,119 128,118 128,116
      C 128,92 108,72 84,72
      C 60,72 40,92 40,116
      C 40,128 45,138 53,146
      L 29,170
      C 17,156 10,137 10,116
      C 10,72 42,36 80,36
      Z
    "/>
    <!-- Loop 2: Lower-Right Ribbon with Inward Spur forming White G Crossbar -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 176,220
      C 130,220 94,184 94,138
      C 94,130 96,122 100,114
      L 130,136
      C 129,137 128,138 128,140
      C 128,164 148,184 172,184
      C 196,184 216,164 216,140
      L 216,128
      L 142,128
      L 142,96
      L 248,96
      L 248,140
      C 248,184 216,220 176,220
      Z
    "/>
  </g>
</svg>'''
    return svg

def create_neg_g_2():
    """
    Variation 2: 'Pure Negative Space G - Fluid Aperture'
    The white central space is shaped like a classic circular uppercase G:
    Loop 1 wraps the top-left crown.
    Loop 2 wraps the bottom-right bowl.
    Between them at top-right is the white aperture.
    At Y=128, Loop 2 extends a solid horizontal bar into the center of the white space,
    so the white space clearly reads as a G.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Negative Space G (Knot 2)</title>
  <g transform="translate(128, 128) scale(0.85) translate(-128, -128)">
    <!-- Loop 1: Top-Left Arching Ribbon -->
    <path fill="#000000" d="
      M 84,36
      C 134,36 172,74 172,124
      L 138,124
      C 138,94 114,70 84,70
      C 54,70 30,94 30,124
      C 30,138 35,150 44,160
      L 20,184
      C 8,168 0,147 0,124
      C 0,74 38,36 84,36
      Z
    "/>
    <!-- Loop 2: Bottom-Right Interlocking Ribbon with G-shelf -->
    <path fill="#000000" d="
      M 172,220
      C 122,220 84,182 84,132
      L 118,132
      C 118,162 142,186 172,186
      C 202,186 226,162 226,132
      L 226,116
      L 144,116
      L 144,148
      L 194,148
      L 194,132
      C 194,146 182,158 172,158
      C 160,158 150,148 150,136
      L 218,136
      L 218,170
      C 206,188 190,202 172,220
      Z
      M 172,220
      C 222,220 256,182 256,132
      L 256,92
      L 192,92
      L 192,126
      L 226,126
      L 226,132
      C 226,162 202,186 172,186
      Z
    "/>
  </g>
</svg>'''
    return svg

def create_neg_g_3():
    """
    Variation 3: 'Negative Space G - Clean Dual Loop'
    Spaced-out Concept C ribbons with a mathematically pristine white G center.
    The outer ribbon bands are spaced by 24px ("renggang").
    The inner negative space is a pure, legible uppercase G formed by the inner edges.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Negative Space G (Knot 3)</title>
  <g transform="translate(128, 128) scale(0.85) translate(-128, -128)">
    <!-- Loop 1: Upper-Left Ribbon -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 88,36
      C 134,36 170,72 170,118
      L 136,118
      C 136,92 114,70 88,70
      C 62,70 40,92 40,118
      C 40,130 45,142 53,150
      L 29,174
      C 17,160 10,140 10,118
      C 10,72 46,36 88,36
      Z
    "/>
    <!-- Loop 2: Lower-Right Ribbon with clean horizontal bar extending into white center -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 168,220
      C 122,220 86,184 86,138
      C 86,128 89,118 94,108
      L 124,128
      C 121,131 120,134 120,138
      C 120,164 142,186 168,186
      C 194,186 216,164 216,138
      L 216,112
      L 138,112
      L 138,146
      L 184,146
      L 184,138
      C 184,147 177,154 168,154
      C 159,154 152,147 152,138
      L 248,138
      C 248,184 212,220 168,220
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
    with open("branding/v4/final/neg-a.svg", "w") as f:
        f.write(create_neg_g_1())
    with open("branding/v4/final/neg-a-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_neg_g_1(), "Negative Space G - Knot 1"))

    with open("branding/v4/final/neg-b.svg", "w") as f:
        f.write(create_neg_g_2())
    with open("branding/v4/final/neg-b-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_neg_g_2(), "Negative Space G - Knot 2"))

    with open("branding/v4/final/neg-c.svg", "w") as f:
        f.write(create_neg_g_3())
    with open("branding/v4/final/neg-c-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_neg_g_3(), "Negative Space G - Knot 3"))

    print("Negative G variations generated.")
