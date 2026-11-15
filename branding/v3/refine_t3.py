#!/usr/bin/env python3
"""
Refining the best knot-G directions based on t3.png:
Option A: 'Precision Knot G' - Exact Concept C geometry with uniform 34px ribbon weight and smooth G crossbar.
Option B: 'Ribbon Embrace G' - Both loops gracefully curve with rounded terminals, forming an unmistakable G.
Option C: 'Twin Rings G' - Two interlocking circular wedding bands where the right band is a sculpted G.
"""

import os

def create_option_a_precision():
    """
    Option A: Precision Knot G
    Refinement of t3.png:
    - Uniform ribbon thickness (34px everywhere)
    - Perfectly parallel 20px clearance gap where loops interlock
    - Exact 45-degree tilt
    - Clean horizontal crossbar at the equator
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Precision Knot G</title>
  <g transform="translate(128, 128) scale(0.85) translate(-128, -128)">
    <!-- Loop 1: Upper-Left Oval Ring -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 88,40
      C 134,40 170,76 170,122
      C 170,140 164,156 154,168
      L 128,142
      C 133,136 136,129 136,122
      C 136,95 115,74 88,74
      C 61,74 40,95 40,122
      C 40,132 44,142 50,150
      L 24,176
      C 14,161 8,142 8,122
      C 8,76 44,40 88,40
      Z
    "/>
    <!-- Loop 2: Lower-Right Interlocking G Ring -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 168,216
      C 122,216 86,180 86,134
      C 86,116 92,100 102,88
      L 128,114
      C 123,120 120,127 120,134
      C 120,161 141,182 168,182
      C 195,182 216,161 216,134
      L 216,124
      L 156,124
      L 156,92
      L 248,92
      L 248,134
      C 248,180 212,216 168,216
      Z
    "/>
  </g>
</svg>'''
    return svg

def create_option_b_soft_ribbon():
    """
    Option B: Soft Ribbon Knot G
    The terminals of the ribbon are rounded, giving it a friendly, warm, wedding-ribbon aesthetic.
    The crossbar curves gracefully into the center.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Soft Ribbon Knot G</title>
  <g transform="translate(128, 128) scale(0.85) translate(-128, -128)">
    <!-- Loop 1: Upper-Left Ribbon with rounded caps -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 88,40
      C 134,40 170,76 170,122
      C 170,138 165,152 156,164
      C 152,170 144,172 138,168
      C 132,164 130,156 134,150
      C 135,142 136,132 136,122
      C 136,95 115,74 88,74
      C 61,74 40,95 40,122
      C 40,132 43,142 49,150
      C 54,156 53,165 47,170
      C 41,175 32,174 27,168
      C 15,154 8,139 8,122
      C 8,76 44,40 88,40
      Z
    "/>
    <!-- Loop 2: Lower-Right Interlocking G with rounded crossbar -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 168,216
      C 122,216 86,180 86,134
      C 86,118 91,104 100,92
      C 104,86 113,85 119,89
      C 125,93 126,102 122,108
      C 121,116 120,125 120,134
      C 120,161 141,182 168,182
      C 195,182 216,161 216,134
      L 216,128
      C 216,121 210,116 204,116
      L 156,116
      C 147,116 140,109 140,100
      C 140,91 147,84 156,84
      L 220,84
      C 236,84 248,97 248,114
      L 248,134
      C 248,180 212,216 168,216
      Z
    "/>
  </g>
</svg>'''
    return svg

def create_option_c_interlocked_rings():
    """
    Option C: Interlocked Rings G (Cincin Kawin & Gempita G)
    Left: Pure wedding band of eternity.
    Right: Interlocking band shaped as an authoritative modern G.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Wedding Rings G</title>
  <!-- Ring 1: Left Circle Band -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 94,48
    C 138,48 174,84 174,128
    C 174,136 172,144 169,152
    L 138,138
    C 139,135 140,131 140,128
    C 140,103 119,82 94,82
    C 69,82 48,103 48,128
    C 48,153 69,174 94,174
    C 104,174 113,171 120,165
    L 138,191
    C 126,202 111,208 94,208
    C 50,208 14,172 14,128
    C 14,84 50,48 94,48
    Z
  "/>
  <!-- Ring 2: Right Interlocking G Band -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 162,48
    C 179,48 195,54 208,66
    L 185,89
    C 178,84 171,82 162,82
    C 137,82 116,103 116,128
    C 116,131 117,135 118,138
    L 87,152
    C 84,144 82,136 82,128
    C 82,84 118,48 162,48
    Z
    M 162,208
    C 118,208 82,172 82,128
    L 116,128
    C 116,153 137,174 162,174
    C 187,174 208,153 208,128
    L 208,114
    L 148,114
    L 148,82
    L 242,82
    L 242,128
    C 242,172 206,208 162,208
    Z
  "/>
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
    os.makedirs("branding/v3/final", exist_ok=True)
    with open("branding/v3/final/opt-a.svg", "w") as f:
        f.write(create_option_a_precision())
    with open("branding/v3/final/opt-a-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_option_a_precision(), "Gempita - Precision Knot G"))

    with open("branding/v3/final/opt-b.svg", "w") as f:
        f.write(create_option_b_soft_ribbon())
    with open("branding/v3/final/opt-b-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_option_b_soft_ribbon(), "Gempita - Soft Ribbon Knot G"))

    with open("branding/v3/final/opt-c.svg", "w") as f:
        f.write(create_option_c_interlocked_rings())
    with open("branding/v3/final/opt-c-lockup.svg", "w") as f:
        f.write(create_lockup_svg(create_option_c_interlocked_rings(), "Gempita - Wedding Rings G"))

    print("Final options written.")
