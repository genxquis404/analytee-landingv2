#!/usr/bin/env python3
"""ARCHITECT: Complete header audit after modifications"""

import re

with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()

print("=" * 80)
print("ARCHITECT: FULL HEADER AUDIT (POST-MODIFICATION)")
print("=" * 80)

# 1. Header analysis
print("\n[1] HEADER ELEMENT ANALYSIS")
header_match = re.search(r'<header[^>]*id="header"[^>]*class="([^"]*)"', content)
if header_match:
    header_class = header_match.group(1)
    print(f"    Classes: {header_class}")
    print(f"    - fixed: {'YES' if 'fixed' in header_class else 'NO'}")
    print(f"    - top-0: {'YES' if 'top-0' in header_class else 'NO'}")
    print(f"    - left-0: {'YES' if 'left-0' in header_class else 'NO'}")
    print(f"    - w-full: {'YES' if 'w-full' in header_class else 'NO'}")
    print(f"    - z-[9999]: {'YES' if 'z-[9999]' in header_class else 'NO'}")
else:
    print("    ERROR: Header not found")

# 2. Body analysis
print("\n[2] BODY ELEMENT ANALYSIS")
body_match = re.search(r'<body[^>]*class="([^"]*)"', content)
if body_match:
    body_class = body_match.group(1)
    print(f"    Classes length: {len(body_class)} chars")
    if 'pt-' in body_class:
        print(f"    WARNING: Found pt-* classes: {[c for c in body_class.split() if c.startswith('pt-')]}")
    else:
        print(f"    GOOD: No conflicting pt-* (padding-top)")
else:
    print("    ERROR: Body not found")

# 3. Hero analysis
print("\n[3] HERO SECTION ANALYSIS")
hero_match = re.search(r'<section[^>]*id="hero"[^>]*class="([^"]*)"', content)
if hero_match:
    hero_class = hero_match.group(1)
    print(f"    Classes: {hero_class[:100]}...")
    padding_top = [c for c in hero_class.split() if 'pt-' in c]
    print(f"    - Padding top: {padding_top if padding_top else 'NONE'}")
else:
    print("    ERROR: Hero not found")

# 4. Main analysis
print("\n[4] MAIN ELEMENT ANALYSIS")
main_match = re.search(r'<main[^>]*>', content)
if main_match:
    main_tag = main_match.group(0)
    if 'style' in main_tag:
        print(f"    WARNING: Found inline style in main")
    if 'margin' in main_tag:
        print(f"    WARNING: Found margin in main")
    else:
        print(f"    GOOD: No conflicting margins/styles")
else:
    print("    ERROR: Main not found")

# 5. CSS file check
print("\n[5] CSS FILE ANALYSIS")
try:
    with open('css/main.min.css', 'r', encoding='utf-8') as f:
        css_content = f.read()
    
    print(f"    File size: {len(css_content)} bytes")
    
    # Check for header safe patch
    if 'HEADER SAFE PATCH' in css_content:
        print("    GOOD: HEADER SAFE PATCH found in CSS")
    else:
        print("    WARNING: HEADER SAFE PATCH not in CSS (will be added)")
    
    # Check for critical classes
    has_fixed = 'position:fixed' in css_content
    has_z_9999 = '9999' in css_content
    
    print(f"    - position:fixed rules: {'YES' if has_fixed else 'NO'}")
    print(f"    - z-index 9999: {'YES' if has_z_9999 else 'NO'}")
except Exception as e:
    print(f"    ERROR: {e}")

print("\n" + "=" * 80)
print("DIAGNOSIS:")
print("=" * 80)
print("""
NEXT ACTIONS:
1. Confirm header HTML has all required classes (fixed top-0 left-0 z-[9999])
2. Add CSS SAFE PATCH to main.min.css (permanent fallback)
3. Verify hero spacing (pt-32)
4. Remove any body/main conflicting margins
5. Validate all changes with debug checks
""")
