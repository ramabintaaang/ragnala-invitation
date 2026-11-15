#!/usr/bin/env python3
"""
Testing Negative-Space G inside the spaced Infinity Love Knot.
Loop 1 (Upper-Left) forms the top and left of the white G.
Loop 2 (Lower-Right) forms the bottom and right of the white G, with an inward crossbar.
The white space in the center is an unmistakable uppercase G.
"""

import os

def create_neg_g_test1():
    """
    Negative space G - Variant 1 (Direct evolution of Concept C):
    Loop 1: Arcs around top and left.
    Loop 2: Arcs around bottom and right, with an inward horizontal crossbar at equator (Y=128).
    The white central space forms the letter G.
    """
    # Canvas 256x256, center (128, 128)
    # White G counter: Center (124, 128), Radius ~56.
    # Opening at top-right: Angle 30° to 60° (gap between Loop 1 and Loop 2).
    # Crossbar: Black spur from X=180 to X=124 at Y=128 (height 32px, Y=112..144).
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Negative Space G (Variant 1)</title>
  <!-- Loop 1: Upper-Left Ribbon (Knot Loop 1, framing top and left of white G) -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 92,32
    C 134,32 168,64 172,104
    L 138,104
    C 134,78 116,58 92,58
    C 64,58 42,80 42,108
    C 42,122 48,134 56,144
    L 34,166
    C 20,150 12,130 12,108
    C 12,66 48,32 92,32
    Z
  "/>
  <!-- Loop 2: Lower-Right Ribbon (Knot Loop 2, framing bottom, right and inward crossbar of white G) -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 164,224
    C 120,224 84,192 80,152
    L 114,152
    C 118,178 138,198 164,198
    C 192,198 214,176 214,148
    L 214,116
    L 136,116
    L 136,144
    L 184,144
    L 184,148
    C 184,158 178,168 170,174
    L 192,196
    C 208,182 218,162 220,140
    C 236,152 244,136 244,116
    L 244,148
    C 244,190 208,224 164,224
    Z
  "/>
</svg>'''
    return svg

if __name__ == "__main__":
    os.makedirs("branding/v4", exist_ok=True)
    with open("branding/v4/test1.svg", "w") as f:
        f.write(create_neg_g_test1())
    print("Test 1 written.")
