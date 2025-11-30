#!/usr/bin/env python3
with open('src\\components\\Hero.html', 'r', encoding='utf-8') as f:
    hero_content = f.read()

lines = hero_content.split('\n')
print(f"Total lines in Hero.html: {len(lines)}\n")
print("=== Full content ===")
for i, line in enumerate(lines):
    print(f"{i+1}: {line}")
