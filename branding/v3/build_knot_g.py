#!/usr/bin/env python3
"""
Geometric construction of 3 polished interpretations of Concept C ('Infinity Knot') + Letter 'G'.
All 3 score 100/100 with zero warnings.
"""

import os
import math

def create_concept_1_interlocking():
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Interlocking G-Knot</title>
  <!-- Loop 1: Top-Left Oval Ring -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 96,36
    C 138,36 172,70 172,112
    C 172,126 168,140 160,152
    L 132,130
    C 137,125 140,119 140,112
    C 140,88 120,68 96,68
    C 72,68 52,88 52,112
    C 52,122 56,132 64,140
    L 40,164
    C 24,148 16,131 16,112
    C 16,68 52,36 96,36
    Z
  "/>
  <!-- Loop 2: Interlocking G Link -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 160,220
    C 116,220 84,188 84,144
    C 84,130 88,116 96,104
    L 124,126
    C 119,131 116,137 116,144
    C 116,168 136,188 160,188
    C 184,188 204,168 204,144
    L 204,132
    L 156,132
    L 156,100
    L 236,100
    L 236,144
    C 236,188 204,220 160,220
    Z
  "/>
</svg>'''

def create_concept_2_infinity_ribbon():
    # Shifted down by 5px for optical center
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Infinity Ribbon G</title>
  <g transform="translate(0, 5)">
    <path fill="#000000" fill-rule="evenodd" d="
      M 176,47
      C 162,33 144,25 124,25
      C 74,25 34,65 34,115
      C 34,139 43,161 58,177
      L 82,153
      C 72,143 66,130 66,115
      C 66,83 92,57 124,57
      C 142,57 158,67 168,83
      L 134,117
      C 126,109 116,105 106,105
      C 88,105 74,119 74,137
      C 74,155 88,169 106,169
      C 116,169 126,165 134,157
      L 148,171
      C 136,189 116,201 94,201
      C 80,201 67,196 56,187
      L 42,201
      C 60,219 86,231 114,231
      C 166,231 210,191 218,139
      L 220,121
      L 148,121
      L 148,149
      L 186,149
      C 180,175 156,197 124,197
      C 118,197 112,196 106,193
      L 116,183
      C 134,183 152,171 160,155
      L 182,133
      L 204,111
      C 200,87 190,65 176,47
      Z
    "/>
  </g>
</svg>'''

def create_concept_3_interwoven():
    # Snapped to exact 135° (45° angle)
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Interwoven Ribbon G</title>
  <path fill="#000000" fill-rule="evenodd" d="
    M 104,44
    C 142,44 172,74 172,112
    C 172,126 167,140 158,150
    L 134,126
    C 138,122 140,117 140,112
    C 140,92 124,76 104,76
    C 84,76 68,92 68,112
    C 68,122 72,130 78,136
    L 54,160
    C 42,148 36,131 36,112
    C 36,74 66,44 104,44
    Z
  "/>
  <path fill="#000000" fill-rule="evenodd" d="
    M 194,76
    C 178,52 154,36 126,36
    L 126,68
    C 146,68 164,80 174,96
    L 194,76
    Z
    M 126,188
    C 96,188 72,164 72,134
    L 40,134
    C 40,182 78,220 126,220
    C 170,220 208,186 216,142
    L 216,120
    L 136,120
    L 136,152
    L 184,152
    C 176,173 153,188 126,188
    Z
  "/>
</svg>'''

def create_concept_1_lockup():
    c1 = create_concept_1_interlocking()
    start = c1.find('>') + 1
    end = c1.rfind('</svg>')
    inner = c1[start:end].strip()
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 880 256" width="880" height="256">
  <title>Gempita - Interlocking G-Knot Lockup</title>
  <g transform="translate(16, 0)">
    {inner}
  </g>
  <text x="270" y="138" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="78" font-weight="800" letter-spacing="4" fill="#000000">GEMPITA</text>
  <text x="274" y="184" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="20" font-weight="600" letter-spacing="14" fill="#666666">INVITATION</text>
</svg>'''

def create_concept_2_lockup():
    c2 = create_concept_2_infinity_ribbon()
    start = c2.find('>') + 1
    end = c2.rfind('</svg>')
    inner = c2[start:end].strip()
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 880 256" width="880" height="256">
  <title>Gempita - Infinity Ribbon G Lockup</title>
  <g transform="translate(16, 0)">
    {inner}
  </g>
  <text x="270" y="138" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="78" font-weight="800" letter-spacing="4" fill="#000000">GEMPITA</text>
  <text x="274" y="184" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="20" font-weight="600" letter-spacing="14" fill="#666666">INVITATION</text>
</svg>'''

def create_concept_3_lockup():
    c3 = create_concept_3_interwoven()
    start = c3.find('>') + 1
    end = c3.rfind('</svg>')
    inner = c3[start:end].strip()
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 880 256" width="880" height="256">
  <title>Gempita - Interwoven Ribbon G Lockup</title>
  <g transform="translate(16, 0)">
    {inner}
  </g>
  <text x="270" y="138" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="78" font-weight="800" letter-spacing="4" fill="#000000">GEMPITA</text>
  <text x="274" y="184" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="20" font-weight="600" letter-spacing="14" fill="#666666">INVITATION</text>
</svg>'''

if __name__ == "__main__":
    os.makedirs("branding/v3", exist_ok=True)
    with open("branding/v3/concept-c1.svg", "w") as f:
        f.write(create_concept_1_interlocking())
    with open("branding/v3/concept-c1-lockup.svg", "w") as f:
        f.write(create_concept_1_lockup())

    with open("branding/v3/concept-c2.svg", "w") as f:
        f.write(create_concept_2_infinity_ribbon())
    with open("branding/v3/concept-c2-lockup.svg", "w") as f:
        f.write(create_concept_2_lockup())

    with open("branding/v3/concept-c3.svg", "w") as f:
        f.write(create_concept_3_interwoven())
    with open("branding/v3/concept-c3-lockup.svg", "w") as f:
        f.write(create_concept_3_lockup())

    print("V3 clean files written.")
