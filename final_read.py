#!/usr/bin/env python3
import sys

files_to_read = [
    ('blog/index.php', 'BLOG_INDEX'),
    ('dashboard/blog/index.php', 'DASH_INDEX'),
    ('blog-post.php', 'BLOGPOST')
]

for fpath, marker in files_to_read:
    try:
        with open(fpath, 'r', encoding='utf-8', errors='replace') as f:
            content = f.read()
        
        print(f"START_{marker}")
        print(content)
        print(f"END_{marker}")
        print("\n" * 3)
    except Exception as e:
        print(f"ERROR_{marker}: {e}")
