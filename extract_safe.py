import sys
sys.stdout.reconfigure(encoding='utf-8')

with open('final_read_output.txt', 'r', encoding='utf-8', errors='replace') as f:
    lines = f.readlines()

sections = [
    ('START_BLOG_INDEX', 'END_BLOG_INDEX', 'BLOG/INDEX.PHP', 30),
    ('START_DASH_INDEX', 'END_DASH_INDEX', 'DASHBOARD/BLOG/INDEX.PHP', 20),
    ('START_BLOGPOST', None, 'BLOG-POST.PHP', 60),
]

for start_marker, end_marker, title, preview_lines in sections:
    start_idx = next((i for i, l in enumerate(lines) if start_marker in l), None)
    
    if end_marker:
        end_idx = next((i for i, l in enumerate(lines) if end_marker in l), None)
    else:
        end_idx = len(lines)
    
    if start_idx is not None:
        print(f"\n{'='*70}")
        print(f"{title} (showing first {preview_lines} lines)")
        print('='*70)
        for line in lines[start_idx+1:min(start_idx+preview_lines+1, end_idx)]:
            try:
                print(line.rstrip())
            except:
                print("[ENCODING ERROR - SKIPPING LINE]")
