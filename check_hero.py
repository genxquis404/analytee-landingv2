with open('index.html', 'r', encoding='utf-8') as f:
    lines = f.readlines()

print("[CHECK] Hero Section:")
for i, line in enumerate(lines):
    if 'id="hero"' in line or 'class="' in line and 'hero-section' in line:
        print(f"Line {i+1}: {line[:120]}")
        if 'margin' in line or 'mt-' in line:
            print(f"  WARNING: Found margin class!")
