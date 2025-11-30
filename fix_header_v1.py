#!/usr/bin/env python3
"""Fix: Restore fixed header positioning"""

with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()

# Find and replace header class
old = 'class="fixed w-full z-40 bg-white/95'
new = 'class="fixed top-0 left-0 w-full z-[9999] bg-white/95'

if old in content:
    content = content.replace(old, new)
    print("[FIXED] Header: Added top-0 left-0, increased z-index to z-[9999]")
else:
    print("[ERROR] Header pattern not found")

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(content)

print("[SUCCESS] index.html updated")
