#!/usr/bin/env python3
"""
Evolution of Concept C ('Infinity Love Knot') into G.
3 precise interpretations of merging the interlocking knot with the letter 'G':
Option 1: 'Subtle Knot G' - Identical to C's interlocking links, but the lower link has an inner horizontal crossbar.
Option 2: 'Twin Wedding Bands G' - Two interlocking rings (wedding bands), where the second ring is an elegant G.
Option 3: 'Continuous Ribbon Knot G' - A seamless ribbon weaving an infinity loop that terminates in a G crossbar.
"""

import os
import math

def create_option_1():
    """
    Option 1: 'Subtle Knot G'
    Preserves the exact dual-link structure of Concept C.
    The upper-left link is an open rounded oval.
    The lower-right link interlocks through it and features a horizontal crossbar
    stepping into the center, subtly forming the letter G.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Subtle Knot G</title>
  <!-- Link 1: Upper-Left Ring (Concept C foundation) -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 94,40
    C 134,40 166,72 166,112
    C 166,128 160,144 150,156
    L 126,132
    C 130,126 132,120 132,112
    C 132,90 114,72 94,72
    C 74,72 56,90 56,112
    C 56,124 62,134 70,142
    L 46,166
    C 30,150 22,132 22,112
    C 22,72 54,40 94,40
    Z
  "/>
  <!-- Link 2: Interlocking Lower-Right G-Ring -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 162,216
    C 122,216 90,184 90,144
    C 90,128 96,112 106,100
    L 130,124
    C 126,130 124,136 124,144
    C 124,166 142,184 162,184
    C 182,184 200,166 200,144
    L 200,132
    L 156,132
    L 156,102
    L 232,102
    L 232,144
    C 232,184 202,216 162,216
    Z
  "/>
</svg>'''
    return svg

def create_option_2():
    """
    Option 2: 'Twin Wedding Bands G'
    Two interlocked circular bands (representing the sacred wedding rings):
    Left band is a pure circle of eternity;
    Right band interlocks through it, opening at the top and extending a proud G crossbar.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Twin Bands G</title>
  <!-- Ring 1: Left Eternal Wedding Band -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 96,56
    C 136,56 168,88 168,128
    C 168,136 166,144 163,152
    L 134,138
    C 135,135 136,131 136,128
    C 136,106 118,88 96,88
    C 74,88 56,106 56,128
    C 56,150 74,168 96,168
    C 106,168 116,164 122,158
    L 142,182
    C 130,194 114,200 96,200
    C 56,200 24,168 24,128
    C 24,88 56,56 96,56
    Z
  "/>
  <!-- Ring 2: Right Interlocking G Band -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 160,56
    C 176,56 190,62 202,72
    L 180,94
    C 174,89 168,88 160,88
    C 138,88 120,106 120,128
    C 120,132 121,135 122,138
    L 93,152
    C 90,144 88,136 88,128
    C 88,88 120,56 160,56
    Z
    M 160,200
    C 120,200 88,168 88,128
    L 120,128
    C 120,150 138,168 160,168
    C 182,168 200,150 200,128
    L 200,116
    L 152,116
    L 152,86
    L 232,86
    L 232,128
    C 232,168 200,200 160,200
    Z
  "/>
</svg>'''
    return svg

def create_option_3():
    """
    Option 3: 'Folded Ribbon G-Knot'
    A single folded ribbon that forms both the infinite loop knot
    and an elegant uppercase G, perfectly balanced and centered.
    """
    svg = '''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256">
  <title>Gempita - Folded Ribbon G</title>
  <!-- Continuous ribbon knot forming G -->
  <path fill="#000000" fill-rule="evenodd" d="
    M 128,32
    C 176,32 216,70 220,118
    L 186,122
    C 182,90 158,66 128,66
    C 94,66 66,94 66,128
    C 66,162 94,190 128,190
    C 152,190 172,176 182,154
    L 136,154
    L 136,124
    L 218,124
    L 218,142
    C 212,188 174,224 128,224
    C 75,224 32,181 32,128
    C 32,75 75,32 128,32
    Z
    M 112,94
    C 130,94 146,110 146,128
    C 146,146 130,162 112,162
    C 94,162 78,146 78,128
    C 78,110 94,94 112,94
    Z
  "/>
</svg>'''
    return svg

if __name__ == "__main__":
    os.makedirs("branding/v3", exist_ok=True)
    with open("branding/v3/opt1.svg", "w") as f:
        f.write(create_option_1())
    with open("branding/v3/opt2.svg", "w") as f:
        f.write(create_option_2())
    with open("branding/v3/opt3.svg", "w") as f:
        f.write(create_option_3())
    print("V3 options generated.")
