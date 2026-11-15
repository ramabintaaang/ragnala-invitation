#!/usr/bin/env python3
"""
Master vector generator for Gempita Invitation logo concepts.
With perfectly balanced lockups (no overlapping text).
"""

import os

def create_concept_a():
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Celebration Spark</title>
  <path fill="#000000" d="
    M 188,68
    C 172,46 151,32 128,32
    C 75,32 32,75 32,128
    C 32,181 75,224 128,224
    C 176,224 216,189 224,140
    L 224,116
    L 132,116
    L 132,152
    L 186,152
    C 180,172 156,188 128,188
    C 95,188 68,161 68,128
    C 68,95 95,68 128,68
    C 142,68 156,76 166,90
    L 188,68
    Z
  "/>
  <path fill="#000000" d="
    M 198,34
    Q 198,54 178,54
    Q 198,54 198,74
    Q 198,54 218,54
    Q 198,54 198,34
    Z
  "/>
</svg>'''

def create_concept_a_lockup():
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 880 256" width="880" height="256">
  <title>Gempita - Celebration Spark Lockup</title>
  <g transform="translate(16, 0)">
    <path fill="#000000" d="
      M 188,68
      C 172,46 151,32 128,32
      C 75,32 32,75 32,128
      C 32,181 75,224 128,224
      C 176,224 216,189 224,140
      L 224,116
      L 132,116
      L 132,152
      L 186,152
      C 180,172 156,188 128,188
      C 95,188 68,161 68,128
      C 68,95 95,68 128,68
      C 142,68 156,76 166,90
      L 188,68
      Z
    "/>
    <path fill="#000000" d="
      M 198,34
      Q 198,54 178,54
      Q 198,54 198,74
      Q 198,54 218,54
      Q 198,54 198,34
      Z
    "/>
  </g>
  <text x="270" y="138" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="78" font-weight="800" letter-spacing="4" fill="#000000">GEMPITA</text>
  <text x="274" y="184" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="20" font-weight="600" letter-spacing="14" fill="#666666">INVITATION</text>
</svg>'''

def create_concept_b():
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Joy Ribbon</title>
  <path fill="#000000" fill-rule="evenodd" d="
    M 184,72
    C 169,47 150,32 128,32
    C 75,32 32,75 32,128
    C 32,181 75,224 128,224
    C 178,224 220,185 224,136
    L 224,120
    C 224,109 215,100 204,100
    L 136,100
    C 125,100 116,109 116,120
    C 116,131 125,140 136,140
    L 186,140
    C 178,168 155,188 128,188
    C 95,188 68,161 68,128
    C 68,95 95,68 128,68
    C 144,68 158,74 168,84
    Z
  "/>
</svg>'''

def create_concept_b_lockup():
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 880 256" width="880" height="256">
  <title>Gempita - Joy Ribbon Lockup</title>
  <g transform="translate(16, 0)">
    <path fill="#000000" fill-rule="evenodd" d="
      M 184,72
      C 169,47 150,32 128,32
      C 75,32 32,75 32,128
      C 32,181 75,224 128,224
      C 178,224 220,185 224,136
      L 224,120
      C 224,109 215,100 204,100
      L 136,100
      C 125,100 116,109 116,120
      C 116,131 125,140 136,140
      L 186,140
      C 178,168 155,188 128,188
      C 95,188 68,161 68,128
      C 68,95 95,68 128,68
      C 144,68 158,74 168,84
      Z
    "/>
  </g>
  <text x="270" y="138" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="78" font-weight="800" letter-spacing="4" fill="#000000">GEMPITA</text>
  <text x="274" y="184" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="20" font-weight="600" letter-spacing="14" fill="#666666">INVITATION</text>
</svg>'''

def create_concept_c():
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Royal Editorial</title>
  <path fill="#000000" d="
    M 194,76
    C 178,48 155,32 128,32
    C 72,32 30,76 30,128
    C 30,180 72,224 128,224
    C 180,224 218,184 222,136
    L 224,124
    L 136,124
    L 136,148
    L 194,148
    C 188,178 162,202 128,202
    C 88,202 54,170 54,128
    C 54,86 88,54 128,54
    C 148,54 166,62 176,76
    L 194,76
    Z
  "/>
  <circle cx="194" cy="76" r="14" fill="#000000"/>
</svg>'''

def create_concept_c_lockup():
    return '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 880 256" width="880" height="256">
  <title>Gempita - Royal Editorial Lockup</title>
  <g transform="translate(16, 0)">
    <path fill="#000000" d="
      M 194,76
      C 178,48 155,32 128,32
      C 72,32 30,76 30,128
      C 30,180 72,224 128,224
      C 180,224 218,184 222,136
      L 224,124
      L 136,124
      L 136,148
      L 194,148
      C 188,178 162,202 128,202
      C 88,202 54,170 54,128
      C 54,86 88,54 128,54
      C 148,54 166,62 176,76
      L 194,76
      Z
    "/>
    <circle cx="194" cy="76" r="14" fill="#000000"/>
  </g>
  <text x="270" y="138" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="78" font-weight="800" letter-spacing="4" fill="#000000">GEMPITA</text>
  <text x="274" y="184" font-family="-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif" font-size="20" font-weight="600" letter-spacing="14" fill="#666666">INVITATION</text>
</svg>'''

if __name__ == "__main__":
    os.makedirs("branding/concepts", exist_ok=True)
    with open("branding/concepts/concept-a.svg", "w") as f:
        f.write(create_concept_a())
    with open("branding/concepts/concept-a-lockup.svg", "w") as f:
        f.write(create_concept_a_lockup())

    with open("branding/concepts/concept-b.svg", "w") as f:
        f.write(create_concept_b())
    with open("branding/concepts/concept-b-lockup.svg", "w") as f:
        f.write(create_concept_b_lockup())

    with open("branding/concepts/concept-c.svg", "w") as f:
        f.write(create_concept_c())
    with open("branding/concepts/concept-c-lockup.svg", "w") as f:
        f.write(create_concept_c_lockup())

    print("Lockup typography perfected.")
