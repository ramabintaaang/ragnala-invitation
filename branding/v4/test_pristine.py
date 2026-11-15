#!/usr/bin/env python3
"""
Pristine Concept C with spacing ('agak renggang') and negative-space G in the center.
Keeps 100% of the smooth, silky curves of Concept C that the user loved.
"""

import os

def create_pristine_spaced_neg_g():
    # Original Concept C:
    # Subpath 1: M 88,44 C 132,44 168,80 168,124 C 168,142 162,158 152,172 L 174,194 C 192,174 204,148 204,120 C 204,56 152,4 88,4 C 42,4 4,42 4,88 C 4,116 16,142 36,162 L 58,140 C 48,126 42,110 42,92 C 42,66 62,44 88,44 Z
    # Subpath 2: M 168,212 C 124,212 88,176 88,132 C 88,114 94,98 104,84 L 82,62 C 64,82 52,108 52,136 C 52,200 104,252 168,252 C 214,252 252,214 252,168 C 252,140 240,114 220,94 L 198,116 C 208,130 214,146 214,164 C 214,190 194,212 168,212 Z
    
    # We apply:
    # Loop 1: translate(-14, -14) -> opens up the center
    # Loop 2: translate(+14, +14) -> opens up the center
    # And into Loop 2, we add an inward horizontal tab at (Y=128, X=120..150) that connects to the inner loop.
    
    # Let's inspect coordinates of Loop 2 translated by (+14, +14):
    # (168, 212) -> (182, 226)
    # (88, 132) -> (102, 146)
    # The inner left apex is at (102, 146), inner right is around (182, 178)
    
    # In the white space at (128, 128), if we draw the spur cleanly:
    # Spur: from X=172 (on Loop 2 inner boundary) to X=120, height Y=118..138.
    
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Pristine Spaced Knot G</title>
  <g transform="translate(128, 128) scale(0.78) translate(-128, -128)">
    <!-- Loop 1: Upper-Left (translated -14, -14 for breathing room) -->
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
    <!-- Loop 2: Lower-Right (translated +14, +14) with pure horizontal crossbar into white center -->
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
      C 222,144 228,160 228,178
      C 228,204 208,226 182,226
      Z
      <!-- Inward Crossbar that enters the white space from the right, shaping the white G -->
      M 198,124
      L 128,124
      L 128,148
      L 198,148
      Z
    "/>
  </g>
</svg>'''
    return svg

with open("branding/v4/pristine_neg_g.svg", "w") as f:
    f.write(create_pristine_spaced_neg_g())
print("Pristine SVG written.")
