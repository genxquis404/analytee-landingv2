#!/usr/bin/env python3
with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract section 1: Line 84 (preload)
lines = content.split('\n')

print("=== SECTION 1: Preload (lines 84-84) ===")
print(repr(lines[83]))

print("\n=== SECTION 2: Tailwind CDN + config (lines 94-122) ===")
for i in range(93, 122):
    print(f"{i+1}: {repr(lines[i])}")

print("\n=== SECTION 3: Font Awesome (lines 124-128) ===")
for i in range(123, 128):
    print(f"{i+1}: {repr(lines[i])}")

print("\n=== SECTION 4: Plotly (lines 1871-1898) ===")
for i in range(1870, min(1899, len(lines))):
    print(f"{i+1}: {repr(lines[i])}")
