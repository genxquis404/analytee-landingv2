with open('final_read_output.txt', 'r', encoding='utf-8', errors='replace') as f:
    lines = f.readlines()

print(f"Total lines: {len(lines)}\n")

for i, line in enumerate(lines):
    if line.startswith("START_") or line.startswith("END_"):
        print(f"Line {i}: {line.strip()}")
