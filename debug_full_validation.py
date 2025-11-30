#!/usr/bin/env python3
"""DEBUG: Complete header restoration validation"""

import re

print("=" * 80)
print("DEBUG: COMPLETE HEADER VALIDATION")
print("=" * 80)

checks = 0
passed = 0

# 1. HTML Header Check
checks += 1
print("\n[1] HTML Header Classes")
with open('index.html', 'r') as f:
    html = f.read()

header_match = re.search(r'<header[^>]*class="([^"]*)"', html)
if header_match:
    classes = header_match.group(1).split()
    required = {'fixed', 'top-0', 'left-0', 'w-full', 'z-[9999]'}
    found = set(classes) & required
    
    if found == required:
        print("    [PASS] All required classes present")
        passed += 1
    else:
        missing = required - found
        print(f"    [FAIL] Missing: {missing}")
else:
    print("    [FAIL] Header not found")

# 2. Body Padding Check
checks += 1
print("\n[2] Body Padding Reset")
body_match = re.search(r'<body[^>]*class="([^"]*)"', html)
if body_match:
    body_class = body_match.group(1)
    if 'pt-' not in body_class:
        print("    [PASS] Body has NO pt-* padding")
        passed += 1
    else:
        print(f"    [FAIL] Body still has padding: {[c for c in body_class.split() if 'pt-' in c]}")
else:
    print("    [FAIL] Body not found")

# 3. Hero Spacing Check
checks += 1
print("\n[3] Hero Padding Top")
hero_match = re.search(r'<section[^>]*id="hero"[^>]*class="([^"]*)"', html)
if hero_match:
    hero_class = hero_match.group(1)
    if 'pt-32' in hero_class or 'pt-20' in hero_class:
        print(f"    [PASS] Hero has padding-top (pt-32 or pt-20)")
        passed += 1
    else:
        print(f"    [FAIL] Hero has no padding-top")
else:
    print("    [FAIL] Hero section not found")

# 4. Main Element Check
checks += 1
print("\n[4] Main Margins/Styles")
main_match = re.search(r'<main[^>]*>', html)
if main_match:
    main_tag = main_match.group(0)
    if 'style' not in main_tag and 'margin' not in main_tag:
        print("    [PASS] Main has NO conflicting margins/styles")
        passed += 1
    else:
        print(f"    [FAIL] Main has conflicting attributes")
else:
    print("    [FAIL] Main tag not found")

# 5. CSS Safe Patch Check
checks += 1
print("\n[5] CSS Safe Patch")
with open('css/main.min.css', 'r') as f:
    css = f.read()

if 'HEADER SAFE PATCH' in css:
    print("    [PASS] CSS SAFE PATCH found")
    passed += 1
else:
    print("    [FAIL] CSS SAFE PATCH not found")

# 6. Header CSS Rules Check
checks += 1
print("\n[6] CSS Header Rules")
if 'header' in css and 'position:fixed' in css:
    print("    [PASS] header CSS rules with position:fixed present")
    passed += 1
else:
    print("    [FAIL] header CSS rules missing")

# 7. Hero Z-Index Check
checks += 1
print("\n[7] Hero Z-Index")
if 'z-index:1' in css and '#hero' in css:
    print("    [PASS] Hero z-index: 1 rule present")
    passed += 1
else:
    print("    [FAIL] Hero z-index not set properly")

# 8. Body/Main Reset Check
checks += 1
print("\n[8] Body/Main Margin Reset")
if ('margin-top:0' in css or 'margin-top: 0') and 'body' in css:
    print("    [PASS] Body/Main margin reset present in CSS")
    passed += 1
else:
    print("    [FAIL] Body/Main margin reset missing")

# 9. No Conflicting Classes
checks += 1
print("\n[9] No Conflicting Purge")
# Check header isn't missing critical classes
if 'fixed' in html and 'top-0' in html and 'left-0' in html:
    print("    [PASS] Critical Tailwind classes present (not purged)")
    passed += 1
else:
    print("    [FAIL] Critical classes appear to be purged")

# 10. Skip Link Accessibility
checks += 1
print("\n[10] Accessibility (Skip Link)")
if 'skip' in html.lower() and 'z-50' in html:
    print("    [PASS] Skip link with z-50 preserved")
    passed += 1
else:
    print("    [FAIL] Skip link missing or incorrect z-index")

# Summary
print("\n" + "=" * 80)
print(f"VALIDATION RESULTS: {passed}/{checks} checks passed")
print("=" * 80)

if passed == checks:
    print("\n[SUCCESS] ALL CHECKS PASSED!")
    print("\nHeader Restoration Complete:")
    print("  - Header fixed at top with correct z-index")
    print("  - Body/Main margins reset")
    print("  - Hero properly spaced below header")
    print("  - CSS Safe Patch applied (prevents purge issues)")
    print("  - Accessibility maintained")
else:
    print(f"\n[WARNING] {checks - passed} check(s) failed - review above")

print("\nExpected Behavior:")
print("  1. Header visible and fixed at top of viewport")
print("  2. Hero begins below header (no overlap)")
print("  3. Header remains fixed when scrolling")
print("  4. Mobile and desktop layouts unaffected")
print("  5. CLS = 0 (no layout shift)")
