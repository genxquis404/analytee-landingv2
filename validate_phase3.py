#!/usr/bin/env python3
"""
Phase 3 Optimization Validation
Checks all improvements applied
"""

import os
import re

print("=" * 60)
print("PHASE 3 OPTIMIZATION VALIDATION REPORT")
print("=" * 60)

checks_passed = 0
checks_total = 0

# ============================================
# Check 1: Font Awesome consolidation
# ============================================
checks_total += 1
print("\n[1] Font Awesome Consolidation...")
with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()

import re
font_awesome_preload = len(re.findall(r'<link[^>]*rel="preload"[^>]*font-awesome', content)) > 0
font_awesome_refs = content.count('font-awesome/6.4.0')
if font_awesome_refs <= 2 and not font_awesome_preload:
    print("    [PASS] Preload removed, consolidated to 1-2 refs")
    checks_passed += 1
else:
    print(f"    [FAIL] Found {font_awesome_refs} refs, preload={'present' if font_awesome_preload else 'absent'}")

# ============================================
# Check 2: Lazy loading on images
# ============================================
checks_total += 1
print("\n[2] Image Lazy Loading...")
lazy_count = content.count('loading="lazy"')
if lazy_count >= 5:
    print(f"    [PASS] {lazy_count} images with loading='lazy'")
    checks_passed += 1
else:
    print(f"    [FAIL] Only {lazy_count} images with lazy loading (expected 5)")

# ============================================
# Check 3: Main.js loaded
# ============================================
checks_total += 1
print("\n[3] Main.js Loaded...")
if 'src/scripts/main.js' in content:
    print("    [PASS] main.js referenced in index.html")
    checks_passed += 1
else:
    print("    [FAIL] main.js not found in index.html")

# ============================================
# Check 4: Main.js file exists
# ============================================
checks_total += 1
print("\n[4] Main.js File Exists...")
if os.path.exists('src/scripts/main.js'):
    size = os.path.getsize('src/scripts/main.js')
    print(f"    [PASS] main.js exists ({size} bytes)")
    checks_passed += 1
else:
    print("    [FAIL] main.js file not found")

# ============================================
# Check 5: Lazyload.js removed
# ============================================
checks_total += 1
print("\n[5] Lazyload.js Removed...")
if not os.path.exists('src/scripts/lazyload.js'):
    print("    [PASS] lazyload.js successfully removed")
    checks_passed += 1
else:
    print("    [FAIL] lazyload.js still exists")

# ============================================
# Check 6: Analytics.js not loaded
# ============================================
checks_total += 1
print("\n[6] Analytics.js Not Loaded...")
if 'analytics.js' not in content:
    print("    [PASS] analytics.js not loaded (GTM is primary)")
    checks_passed += 1
else:
    print("    [FAIL] analytics.js found in HTML")

# ============================================
# Check 7: Cookies-GDPR still deferred
# ============================================
checks_total += 1
print("\n[7] Cookies-GDPR Deferred...")
if '<script src="src/scripts/cookies-gdpr.js" defer>' in content:
    print("    [PASS] cookies-gdpr.js with defer attribute")
    checks_passed += 1
else:
    print("    [FAIL] cookies-gdpr.js defer not found")

# ============================================
# Check 8: Plotly still deferred
# ============================================
checks_total += 1
print("\n[8] Plotly Deferred...")
if '<script defer src="https://cdn.plot.ly/plotly' in content:
    print("    [PASS] Plotly with defer attribute")
    checks_passed += 1
else:
    print("    [FAIL] Plotly defer not found")

# ============================================
# Check 9: Script count reasonable
# ============================================
checks_total += 1
print("\n[9] Script Count...")
script_tags = content.count('<script')
print(f"    Total <script> tags: {script_tags}")
if script_tags <= 15:  # Was 12, now adding main.js
    print(f"    [PASS] {script_tags} scripts (within acceptable range)")
    checks_passed += 1
else:
    print(f"    [FAIL] {script_tags} scripts (too many)")

# ============================================
# Check 10: File sizes validated
# ============================================
checks_total += 1
print("\n[10] File Sizes...")
sizes = {}
sizes['css'] = os.path.getsize('css/main.min.css') if os.path.exists('css/main.min.css') else 0
sizes['main.js'] = os.path.getsize('src/scripts/main.js') if os.path.exists('src/scripts/main.js') else 0
sizes['cookies'] = os.path.getsize('src/scripts/cookies-gdpr.js') if os.path.exists('src/scripts/cookies-gdpr.js') else 0
sizes['hero.webp'] = os.path.getsize('public/assets/hero.webp') if os.path.exists('public/assets/hero.webp') else 0

print(f"    CSS: {sizes['css']} bytes")
print(f"    Main.js: {sizes['main.js']} bytes")
print(f"    Cookies-GDPR: {sizes['cookies']} bytes")
print(f"    Hero.webp: {sizes['hero.webp']} bytes")
total_critical = sizes['css'] + sizes['main.js'] + sizes['cookies']
if total_critical < 150000:  # 150 KB total for critical resources
    print(f"    [PASS] Critical bundle {total_critical} bytes")
    checks_passed += 1
else:
    print(f"    [FAIL] Critical bundle {total_critical} bytes (too large)")

# ============================================
# SUMMARY
# ============================================
print("\n" + "=" * 60)
print(f"VALIDATION COMPLETE: {checks_passed}/{checks_total} checks passed")
print("=" * 60)

if checks_passed == checks_total:
    print("\nALL CHECKS PASSED - Phase 3 Ready for PageSpeed Testing")
else:
    print(f"\n{checks_total - checks_passed} checks failed - Review above")

print("\nNEXT STEPS:")
print("1. Run Google PageSpeed Insights on index.html")
print("2. Check Lighthouse metrics in Chrome DevTools")
print("3. Compare with baseline: LCP 2.1s, FCP 1.5s")
print("4. Target: PageSpeed >90 desktop, >80 mobile")
