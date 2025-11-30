#!/usr/bin/env python3
import subprocess
import sys

try:
    from PIL import Image
except ImportError:
    print("Instalando Pillow...")
    subprocess.check_call([sys.executable, "-m", "pip", "install", "Pillow"])
    from PIL import Image

import os

png_path = 'public/assets/hero.png'
webp_path = 'public/assets/hero.webp'

if not os.path.exists(png_path):
    print(f"ERROR: {png_path} no encontrado")
    sys.exit(1)

print(f"Convirtiendo {png_path} a WebP...")

img = Image.open(png_path)
print(f"  Original size: {img.size}, Mode: {img.mode}")

# Convert palette to RGBA if necessary
if img.mode == 'P':
    img = img.convert('RGBA')

# Convert RGBA to RGB if necessary for better WebP compression
if img.mode == 'RGBA':
    rgb_img = Image.new('RGB', img.size, (255, 255, 255))
    rgb_img.paste(img, mask=img.split()[3])
    img = rgb_img

# Save as WebP with quality 80 for good balance
img.save(webp_path, 'WEBP', quality=80, method=6)

png_size = os.path.getsize(png_path) / 1024
webp_size = os.path.getsize(webp_path) / 1024

print(f"OK Conversion completada:")
print(f"  PNG:  {png_size:.2f} KB")
print(f"  WebP: {webp_size:.2f} KB")
print(f"  Reduccion: {(1 - webp_size/png_size)*100:.1f}%")
