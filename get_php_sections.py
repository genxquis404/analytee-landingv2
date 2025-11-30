import re

files = {
    'blog/index.php': 'blog_php',
    'dashboard/blog/index.php': 'dash_php',
    'blog-post.php': 'blogpost_php'
}

for fpath, fname in files.items():
    with open(fpath, 'r', encoding='utf-8', errors='ignore') as f:
        content = f.read()
    
    match = re.search(r'(<\?php.*?\?>)(.*)', content, re.DOTALL)
    if match:
        php_section = match.group(1)
        rest = match.group(2)
        with open(f'php_{fname}.txt', 'w', encoding='utf-8') as out:
            out.write(php_section)
        print(f"PHP section extracted: {fname}")
    else:
        print(f"No PHP section found: {fname}")
