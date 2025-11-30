files = {
    'temp_blog_index.txt': 2000,
    'temp_dash_blog_index.txt': 5000,
    'temp_blog_post.txt': 3000
}

for fname, limit in files.items():
    try:
        with open(fname, 'r', encoding='utf-8', errors='ignore') as f:
            content = f.read()
        print(f"\n{'='*70}")
        print(f"FILE: {fname}")
        print('='*70)
        print(content[:limit])
        if len(content) > limit:
            print(f"\n... [TRUNCATED - Total: {len(content)} chars] ...")
    except Exception as e:
        print(f"ERROR {fname}: {e}")
