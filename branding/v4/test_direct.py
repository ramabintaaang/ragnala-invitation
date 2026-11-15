#!/usr/bin/env python3
"""
Test negative space G directly on Concept C geometry.
"""

import os

def test_neg_g():
    # Concept C base:
    # Subpath 1: Upper-left loop
    # Subpath 2: Lower-right loop
    # We move them 12px apart along (-10, -10) and (+10, +10) for "agak renggang"
    # And we add a horizontal bar into Subpath 2 at Y=128
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Concept C - Spaced with Negative G</title>
  <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
    <!-- Loop 1: Upper-Left (shifted -10, -10) -->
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
    <!-- Loop 2: Lower-Right (shifted +10, +10) with horizontal spur into center at Y=138 -->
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
      <!-- The spur forming the negative space G crossbar -->
      M 190,132
      L 125,132
      L 125,152
      L 190,152
      Z
    "/>
  </g>
</svg>'''
    return svg

with open("branding/v4/test_direct.svg", "w") as f:
    f.write(test_neg_g())
print("Saved test_direct.svg")
