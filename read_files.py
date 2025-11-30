#!/usr/bin/env python3
import os

files = {
    'blog/index.php': 'blog_index',
    'dashboard/blog/index.php': 'dash_blog_index',
    'blog-post.php': 'blog_post'
}

for fpath, fname in files.items():
    try:
        with open(fpath, 'r', encoding='utf-8', errors='ignore') as f:
            content = f.read()
        with open(f'temp_{fname}.txt', 'w', encoding='utf-8') as out:
            out.write(content)
        print(f"OK: {fpath}")
    except Exception as e:
        print(f"ERROR {fpath}: {e}")
