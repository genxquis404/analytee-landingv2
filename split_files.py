files = {
    'blog/index.php': 'blog_idx',
    'dashboard/blog/index.php': 'dash_idx',
    'blog-post.php': 'post_idx'
}

for fpath, prefix in files.items():
    with open(fpath, 'r', encoding='utf-8', errors='ignore') as f:
        content = f.read()
    
    split_size = 5000
    for i in range(0, len(content), split_size):
        chunk = content[i:i+split_size]
        part_num = i // split_size
        with open(f'{prefix}_part{part_num}.txt', 'w', encoding='utf-8') as out:
            out.write(chunk)
    
    total_parts = (len(content) + split_size - 1) // split_size
    print(f"{fpath}: {len(content)} bytes, {total_parts} parts")
