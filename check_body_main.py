with open('index.html', 'r', encoding='utf-8') as f:
    lines = f.readlines()

print("[CHECK] Body/Main elements:")
for i, line in enumerate(lines):
    if '<body' in line:
        print(f"Line {i+1}: {line[:120]}")
        if 'margin' in line or 'style' in line:
            print("  WARNING: Found margin/style in body!")
    elif '<main' in line:
        print(f"Line {i+1}: {line[:120]}")
        if 'margin' in line or 'style' in line:
            print("  WARNING: Found margin/style in main!")

# Also check for header transform
print("\n[CHECK] Header transform:")
for i, line in enumerate(lines):
    if i > 200 and i < 350:  # Around header
        if 'transform' in line and 'translateY' in line:
            print(f"Line {i+1}: FOUND TRANSFORM - {line[:100]}")
