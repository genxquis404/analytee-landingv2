#!/usr/bin/env python3
with open('index.html', 'r', encoding='utf-8') as f:
    lines = f.readlines()

# Find the Plotly section end
for i in range(1870, min(1950, len(lines))):
    if '</script>' in lines[i]:
        print(f"{i+1}: {lines[i].strip()}")
        if i > 1872:
            print(f"\n--- Last Plotly related line found at line {i+1} ---")
            break

# Show lines 1898-1940 to find all script endings
print("\n=== Lines 1898-1940 ===")
for i in range(1897, min(1940, len(lines))):
    print(f"{i+1}: {repr(lines[i].rstrip())}")
