#!/usr/bin/env python3
with open('index.html', 'r', encoding='utf-8') as f:
    lines = f.readlines()

print(f"Total lines: {len(lines)}\n")

print("=== Lines 83-96 ===")
for i in range(82, min(96, len(lines))):
    print(f"{i+1}: {lines[i]}", end='')

print("\n\n=== Lines 124-128 ===")
for i in range(123, min(128, len(lines))):
    print(f"{i+1}: {lines[i]}", end='')

print("\n\n=== Lines 1870-1900 ===")
for i in range(1869, min(1900, len(lines))):
    print(f"{i+1}: {lines[i]}", end='')
