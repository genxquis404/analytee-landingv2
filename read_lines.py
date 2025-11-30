with open('index.html', 'r', encoding='utf-8') as f:
    lines = f.readlines()
    for i in range(97, 115):
        print(f"{i+1}: {repr(lines[i])}")
