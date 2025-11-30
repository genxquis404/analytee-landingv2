#!/usr/bin/env python3
import os
import subprocess

os.chdir('d:\\analytee-landingv2')

# Check if node_modules exists
if not os.path.exists('node_modules'):
    print("Instalando dependencias...")
    subprocess.run(['npm', 'install', '-D', 'tailwindcss', 'postcss', 'autoprefixer', 'cssnano'], check=True)

# Create tailwind config if not exists
if not os.path.exists('tailwind.config.js'):
    print("Creando tailwind.config.js...")
    config = """module.exports = {
  content: [
    'index.html',
    'src/components/**/*.html',
    'src/pages/**/*.html',
  ],
  theme: {
    extend: {},
  },
  plugins: [],
  safelist: []
}"""
    with open('tailwind.config.js', 'w') as f:
        f.write(config)

# Create postcss config
if not os.path.exists('postcss.config.js'):
    print("Creando postcss.config.js...")
    config = """module.exports = {
  plugins: {
    tailwindcss: {},
    autoprefixer: {},
    cssnano: {}
  }
}"""
    with open('postcss.config.js', 'w') as f:
        f.write(config)

# Compile CSS
print("Compilando CSS...")
result = subprocess.run([
    'npx', 'tailwindcss', 
    '-i', 'src/styles/global.css',
    '-o', 'dist/main.min.css',
    '--minify'
], capture_output=True, text=True)

if result.returncode == 0:
    print("✓ CSS compilado exitosamente en dist/main.min.css")
    # Check file size
    size = os.path.getsize('dist/main.min.css') / 1024
    print(f"  Tamaño: {size:.2f} KB")
else:
    print("✗ Error al compilar CSS:")
    print(result.stderr)
