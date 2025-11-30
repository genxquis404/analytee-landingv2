with open('index.html', 'r', encoding='utf-8') as f:
    lines = f.readlines()
    img_lines = [(i+1, line) for i, line in enumerate(lines) if '<img src=' in line]
    for ln, content in img_lines:
        print(f"{ln}: {repr(content)}")
