with open('final_read_output.txt', 'r', encoding='utf-8', errors='replace') as f:
    content = f.read()

lines = content.split('\n')
print(f"Total lines: {len(lines)}\n")

marker = "START_BLOG_INDEX"
start_idx = next((i for i, l in enumerate(lines) if marker in l), None)
end_idx = next((i for i, l in enumerate(lines) if "END_BLOG_INDEX" in l), None)

if start_idx and end_idx:
    print("="*70)
    print("BLOG/INDEX.PHP (first 50 lines)")
    print("="*70)
    for line in lines[start_idx+1:min(start_idx+50, end_idx)]:
        print(line)
    print("\n[... CONTINUE WITH EDITS ...]\n")

marker = "START_DASH_INDEX"
start_idx = next((i for i, l in enumerate(lines) if marker in l), None)
end_idx = next((i for i, l in enumerate(lines) if "END_DASH_INDEX" in l), None)

if start_idx and end_idx:
    print("="*70)
    print("DASHBOARD/BLOG/INDEX.PHP (first 50 lines)")
    print("="*70)
    for line in lines[start_idx+1:min(start_idx+50, end_idx)]:
        print(line)
    print("\n[... CONTINUE WITH EDITS ...]\n")

marker = "START_BLOGPOST"
start_idx = next((i for i, l in enumerate(lines) if marker in l), None)
end_idx = next((i for i, l in enumerate(lines) if "END_BLOGPOST" in l), None)

if start_idx and end_idx:
    print("="*70)
    print("BLOG-POST.PHP (first 50 lines)")
    print("="*70)
    for line in lines[start_idx+1:min(start_idx+50, end_idx)]:
        print(line)
