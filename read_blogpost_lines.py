with open('blog-post.php', 'r', encoding='utf-8', errors='replace') as f:
    lines = f.readlines()

for i, line in enumerate(lines[:50], 1):
    print(f'{i:3d}: {line.rstrip()}')
