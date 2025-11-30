import re

with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()

# Find header line
match = re.search(r'<header[^>]*class="([^"]*)"', content)
if match:
    print("Header class found:")
    print(f"  {match.group(1)[:200]}")
else:
    print("Header not found")
