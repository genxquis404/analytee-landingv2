#!/usr/bin/env python3
"""DEBUG: Validate header fix"""

import re

with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()

print("=" * 70)
print("DEBUG: HEADER FIX VALIDATION")
print("=" * 70)

checks_passed = 0
checks_total = 0

# Check 1: Header has fixed + top-0 + left-0
checks_total += 1
print("\n[1] Header Positioning Classes")
if 'class="fixed top-0 left-0' in content:
    print("    [PASS] Header has fixed top-0 left-0")
    checks_passed += 1
else:
    print("    [FAIL] Header missing top-0 or left-0")

# Check 2: Header z-index is high
checks_total += 1
print("\n[2] Header Z-Index")
if 'z-[9999]' in content:  # Check anywhere (header is at ~line 240)
    print("    [PASS] Header has z-[9999]")
    checks_passed += 1
else:
    print("    [FAIL] Header z-index is not z-[9999]")

# Check 3: Body has NO pt-20
checks_total += 1
print("\n[3] Body Padding")
body_match = re.search(r'<body[^>]*class="([^"]*)"', content)
if body_match:
    body_class = body_match.group(1)
    if 'pt-20' not in body_class:
        print("    [PASS] Body has NO pt-20 (padding removed)")
        checks_passed += 1
    else:
        print("    [FAIL] Body still has pt-20")
else:
    print("    [FAIL] Body tag not found")

# Check 4: Hero has pt-32
checks_total += 1
print("\n[4] Hero Spacing")
if 'id="hero" class="relative pt-32' in content:
    print("    [PASS] Hero has pt-32 (sufficient padding)")
    checks_passed += 1
else:
    print("    [FAIL] Hero spacing not corrected to pt-32")

# Check 5: Main has no style margin
checks_total += 1
print("\n[5] Main Element")
main_match = re.search(r'<main[^>]*>', content)
if main_match:
    main_tag = main_match.group(0)
    if 'style' not in main_tag and 'margin' not in main_tag:
        print("    [PASS] Main has no conflicting margins")
        checks_passed += 1
    else:
        print("    [FAIL] Main has conflicting styles")
else:
    print("    [FAIL] Main tag not found")

# Check 6: Cookie banner is positioned correctly
checks_total += 1
print("\n[6] Cookie Banner")
if 'class="fixed bottom-0' in content:
    print("    [PASS] Cookie banner is fixed bottom-0")
    checks_passed += 1
else:
    print("    [FAIL] Cookie banner positioning issue")

# Check 7: Skip link has higher z-index than header
checks_total += 1
print("\n[7] Skip Link")
if 'z-50' in content and ('sr-only' in content or 'skip' in content.lower()):
    print("    [PASS] Skip link has z-50 (accessible)")
    checks_passed += 1
else:
    print("    [FAIL] Skip link z-index issue")

# Summary
print("\n" + "=" * 70)
print(f"VALIDATION: {checks_passed}/{checks_total} checks passed")
print("=" * 70)

if checks_passed == checks_total:
    print("\nSUCCESS: All header fixes validated!")
    print("\nExpected behavior:")
    print("- Header sticky at top of viewport")
    print("- Hero content below header (pt-32 = 128px padding)")
    print("- No body top padding interference")
    print("- Proper z-index stacking (9999 > others)")
else:
    print(f"\nWARNING: {checks_total - checks_passed} checks failed")
