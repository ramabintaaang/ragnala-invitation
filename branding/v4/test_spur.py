#!/usr/bin/env python3
"""
Testing integrated spur into Loop 2 inner contour to form negative-space G.
"""

def create_integrated_spur():
    # Loop 1: Upper-left (translated -14, -14)
    # Loop 2: Lower-right (translated +14, +14) with inner contour stepping into the white center
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Negative Space G in Knot</title>
  <g transform="translate(128, 128) scale(0.78) translate(-128, -128)">
    <!-- Loop 1: Upper-Left (Spaced out for breathing room) -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 74,30
      C 118,30 154,66 154,110
      C 154,128 148,144 138,158
      L 160,180
      C 178,160 190,134 190,106
      C 190,42 138,-10 74,-10
      C 28,-10 -10,28 -10,74
      C -10,102 2,128 22,148
      L 44,126
      C 34,112 28,96 28,78
      C 28,52 48,30 74,30
      Z
    "/>
    <!-- Loop 2: Lower-Right with integrated horizontal crossbar stepping into the white center -->
    <path fill="#000000" fill-rule="evenodd" d="
      M 182,226
      C 138,226 102,190 102,146
      C 102,128 108,112 118,98
      L 96,76
      C 78,96 66,122 66,150
      C 66,214 118,266 182,266
      C 228,266 266,228 266,182
      C 266,154 254,128 234,108
      L 212,130
      C 222,144 226,158 226,172
      L 226,132
      L 140,132
      L 140,160
      L 182,160
      C 198,160 216,174 216,190
      C 210,208 198,226 182,226
      Z
    "/>
  </g>
</svg>'''
    return svg

with open("branding/v4/test_spur.svg", "w") as f:
    f.write(create_integrated_spur())
print("Wrote test_spur.svg")
