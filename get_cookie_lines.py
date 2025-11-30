with open('index.html', 'r', encoding='utf-8') as f:
    lines = f.readlines()
    for i, line in enumerate(lines):
        if 'cookies-gdpr' in line or 'plotly' in line.lower():
            print(f"{i+1}: {repr(line)}")
