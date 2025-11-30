import sys
sys.stdout.reconfigure(encoding='utf-8')

files = [
    'blog/index.php',
    'dashboard/blog/index.php',
    'blog-post.php'
]

for fpath in files:
    with open(fpath, 'r', encoding='utf-8', errors='replace') as f:
        content = f.read()
    
    outfile = fpath.replace('/', '_').replace('.', '_') + '_full.txt'
    with open(outfile, 'w', encoding='utf-8') as out:
        out.write(content)
    
    print(f"Saved {len(content)} chars to {outfile}")
