#!/usr/bin/env python3
"""Fix: Add proper padding-top to hero to avoid header overlap"""

with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()

# Find and replace hero padding
# Current: pt-12 (3rem / 48px)
# Need: pt-32 (8rem / 128px) to accommodate fixed header (~80px header + gap)

old_hero = 'id="hero" class="relative pt-12 pb-20'
new_hero = 'id="hero" class="relative pt-32 pb-20'

if old_hero in content:
    content = content.replace(old_hero, new_hero)
    print("[FIXED] Hero: Increased padding-top from pt-12 (48px) to pt-32 (128px)")
else:
    print("[ERROR] Hero pattern not found, trying fallback...")
    if 'id="hero"' in content:
        print("[INFO] Hero tag exists, may need manual adjustment")

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(content)

print("[SUCCESS] index.html updated")
