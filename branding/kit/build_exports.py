#!/usr/bin/env python3
"""
Generate complete production export pack for Invitation by Ragnala with 24K Royal Gold Foil.
"""

import os
import subprocess
import struct

EXPORT_DIR = "branding/kit/exports"
PUBLIC_DIR = "public"
BRANDING_IMG_DIR = "public/images/branding"

os.makedirs(EXPORT_DIR, exist_ok=True)
os.makedirs(BRANDING_IMG_DIR, exist_ok=True)

CHROME = "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"

def render_svg_to_png(svg_path, png_path, size, bg=None):
    """Render an SVG to PNG using headless Chrome for flawless gradient & filter fidelity."""
    abs_svg = os.path.abspath(svg_path)
    abs_png = os.path.abspath(png_path)
    
    bg_style = f"background: {bg};" if bg else "background: transparent;"
    html = f"""<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  * {{ margin: 0; padding: 0; box-sizing: border-box; }}
  html, body {{
    width: {size}px;
    height: {size}px;
    overflow: hidden;
    {bg_style}
    display: flex;
    align-items: center;
    justify-content: center;
  }}
  img {{
    width: 100%;
    height: 100%;
    object-fit: contain;
  }}
</style>
</head>
<body>
  <img src="file://{abs_svg}">
</body>
</html>"""
    
    tmp_html = f"{abs_png}.tmp.html"
    with open(tmp_html, "w") as f:
        f.write(html)
        
    cmd = [
        CHROME,
        "--headless=new",
        f"--screenshot={abs_png}",
        f"--window-size={size},{size}",
        "--default-background-color=00000000",
        tmp_html
    ]
    subprocess.run(cmd, check=True, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    if os.path.exists(tmp_html):
        os.remove(tmp_html)

def make_ico(png_files, ico_path):
    """Assemble a standard multi-resolution ICO file from PNGs."""
    # ICO header: reserved(2)=0, type(2)=1, count(2)
    header = struct.pack("<HHH", 0, 1, len(png_files))
    entries = []
    data_blobs = []
    offset = 6 + len(png_files) * 16

    for pf in png_files:
        with open(pf, "rb") as f:
            data = f.read()
        size = 16 if "16" in pf else (32 if "32" in pf else 48)
        w = size if size < 256 else 0
        h = size if size < 256 else 0
        entry = struct.pack("<BBBBHHII", w, h, 0, 0, 1, 32, len(data), offset)
        entries.append(entry)
        data_blobs.append(data)
        offset += len(data)

    with open(ico_path, "wb") as f:
        f.write(header)
        for e in entries:
            f.write(e)
        for d in data_blobs:
            f.write(d)

print("Rendering PNG ladders & app icons...")

# 1. Favicon PNGs
f16 = f"{EXPORT_DIR}/favicon-16.png"
f32 = f"{EXPORT_DIR}/favicon-32.png"
f48 = f"{EXPORT_DIR}/favicon-48.png"

render_svg_to_png("branding/kit/ragnala-symbol-gold.svg", f16, 16)
render_svg_to_png("branding/kit/ragnala-symbol-gold.svg", f32, 32)
render_svg_to_png("branding/kit/ragnala-symbol-gold.svg", f48, 48)

# Make ICO
make_ico([f16, f32, f48], f"{EXPORT_DIR}/favicon.ico")

# 2. Touch Icon & PWA Icons
render_svg_to_png("branding/kit/ragnala-symbol-gold.svg", f"{EXPORT_DIR}/apple-touch-icon.png", 180, bg="#14171A")
render_svg_to_png("branding/kit/ragnala-symbol-gold.svg", f"{EXPORT_DIR}/icon-192.png", 192, bg="#14171A")
render_svg_to_png("branding/kit/ragnala-symbol-gold.svg", f"{EXPORT_DIR}/icon-512.png", 512, bg="#14171A")

# 3. Copy favicon.svg
with open("branding/kit/ragnala-symbol-gold.svg", "r") as src, open(f"{EXPORT_DIR}/favicon.svg", "w") as dst:
    dst.write(src.read())

# 4. Full ladders for gold symbol
for s in [32, 64, 128, 256, 512, 1024]:
    render_svg_to_png("branding/kit/ragnala-symbol-gold.svg", f"{EXPORT_DIR}/ragnala-symbol-gold-{s}.png", s)

print("Export build completed successfully.")
