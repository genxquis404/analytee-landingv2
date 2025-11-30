#!/usr/bin/env python3
with open('index.html', 'r', encoding='utf-8') as f:
    lines = f.readlines()

# Get the complete Plotly block from line 1871 to 1910
start = 1870
end = 1910

block = ''.join(lines[start:end])
print("COMPLETE PLOTLY BLOCK:")
print("=" * 80)
print(repr(block))
