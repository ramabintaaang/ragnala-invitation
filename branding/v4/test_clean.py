#!/usr/bin/env python3
"""
Test clean spur path without self-intersection.
"""

def create_clean_spur():
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Clean Negative G Knot</title>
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
    <!-- Loop 2: Lower-Right with clean horizontal crossbar stepping into white center -->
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
      L 136,130
      L 136,154
      L 182,154
      C 190,172 188,198 182,226
      Z
    "/>
  </g>
</svg>'''
    return svg

with open("branding/v4/test_clean.svg", "w") as f:
    f.write(create_clean_spur())
print("Saved test_clean.svg")
