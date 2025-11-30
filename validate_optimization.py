#!/usr/bin/env python3
import os
import sys

print("=" * 80)
print("VALIDACION DE OPTIMIZACION LCP - ANALYTEE LANDING")
print("=" * 80)

checks = []

# Check 1: CSS compiled file exists
print("\n[1] Verificando CSS compilado...")
if os.path.exists('css/main.min.css'):
    size = os.path.getsize('css/main.min.css') / 1024
    print(f"    OK - css/main.min.css existe ({size:.2f} KB)")
    checks.append(True)
else:
    print("    FALLO - css/main.min.css no encontrado")
    checks.append(False)

# Check 2: WebP image exists
print("\n[2] Verificando imagen WebP...")
if os.path.exists('public/assets/hero.webp'):
    size = os.path.getsize('public/assets/hero.webp') / 1024
    print(f"    OK - public/assets/hero.webp existe ({size:.2f} KB)")
    checks.append(True)
else:
    print("    FALLO - public/assets/hero.webp no encontrado")
    checks.append(False)

# Check 3: PNG fallback exists
print("\n[3] Verificando PNG fallback...")
if os.path.exists('public/assets/hero.png'):
    size = os.path.getsize('public/assets/hero.png') / 1024
    print(f"    OK - public/assets/hero.png existe ({size:.2f} KB)")
    checks.append(True)
else:
    print("    FALLO - public/assets/hero.png no encontrado")
    checks.append(False)

# Check 4: Tailwind CDN removed from index.html
print("\n[4] Verificando que Tailwind CDN fue removido...")
with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()
    if 'cdn.tailwindcss.com' not in content:
        print("    OK - Tailwind CDN no encontrado en index.html")
        checks.append(True)
    else:
        print("    FALLO - Tailwind CDN aun presente en index.html")
        checks.append(False)

# Check 5: CSS link present
print("\n[5] Verificando link a CSS compilado...")
if '<link rel="stylesheet" href="/css/main.min.css">' in content:
    print("    OK - Link a main.min.css encontrado")
    checks.append(True)
else:
    print("    FALLO - Link a main.min.css no encontrado")
    checks.append(False)

# Check 6: WebP preload present
print("\n[6] Verificando preload de WebP...")
if 'hero.webp' in content and 'fetchpriority' in content:
    print("    OK - Preload de hero.webp encontrado")
    checks.append(True)
else:
    print("    FALLO - Preload de hero.webp no encontrado")
    checks.append(False)

# Check 7: Plotly defer present
print("\n[7] Verificando Plotly defer...")
if '<script defer src="https://cdn.plot.ly' in content:
    print("    OK - Plotly script tiene defer")
    checks.append(True)
else:
    print("    FALLO - Plotly defer no encontrado")
    checks.append(False)

# Check 8: DOMContentLoaded for Plotly
print("\n[8] Verificando Plotly DOMContentLoaded...")
if "document.addEventListener('DOMContentLoaded'" in content and 'plotly' in content.lower():
    print("    OK - Plotly usa DOMContentLoaded")
    checks.append(True)
else:
    print("    FALLO - Plotly DOMContentLoaded no encontrado")
    checks.append(False)

# Check 9: Font Awesome async
print("\n[9] Verificando Font Awesome async...")
if 'media="print"' in content and 'fontawesome' in content.lower():
    print("    OK - Font Awesome cargado asincronicamente")
    checks.append(True)
else:
    print("    FALLO - Font Awesome async no encontrado")
    checks.append(False)

# Check 10: Hero.html simplified
print("\n[10] Verificando Hero.html simplificado...")
with open('src/components/Hero.html', 'r', encoding='utf-8') as f:
    hero_content = f.read()
    issues = []
    if 'blur-3xl' in hero_content:
        issues.append("blur-3xl aun presente")
    if 'animate-pulse' in hero_content:
        issues.append("animate-pulse aun presente")
    if 'animate-bounce' in hero_content:
        issues.append("animate-bounce aun presente")
    
    if not issues:
        print("    OK - Hero.html sin animaciones bloqueantes")
        checks.append(True)
    else:
        print(f"    FALLO - Encontrados: {', '.join(issues)}")
        checks.append(False)

# Check 11: Hero chart moved out
print("\n[11] Verificando que chart esta fuera del hero...")
if 'id="hero-charts"' in content:
    print("    OK - Seccion hero-charts encontrada")
    checks.append(True)
else:
    print("    FALLO - Seccion hero-charts no encontrada")
    checks.append(False)

# Summary
print("\n" + "=" * 80)
passed = sum(checks)
total = len(checks)
percentage = (passed / total) * 100

print(f"RESUMEN: {passed}/{total} validaciones pasadas ({percentage:.1f}%)")

if percentage == 100:
    print("\n✓ OPTIMIZACION COMPLETADA EXITOSAMENTE")
    print("\nPróximos pasos:")
    print("  1. Ejecutar: npm run build:css (si es necesario)")
    print("  2. Ejecutar Lighthouse para verificar métricas")
    print("  3. Validar en PageSpeed Insights")
    print("  4. Deploy y monitorear Core Web Vitals")
    sys.exit(0)
else:
    print(f"\n✗ ALGUNAS VALIDACIONES FALLARON ({total - passed} items)")
    print("Revisar los errores arriba")
    sys.exit(1)
