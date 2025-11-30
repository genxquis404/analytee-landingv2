import re

with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()

# Check if font-awesome preload exists
if 'font-awesome' in content and 'rel="preload"' in content:
    # Find all preload tags
    preloads = re.findall(r'<link[^>]*rel="preload"[^>]*href="[^"]*font-awesome[^"]*"', content)
    print(f"Font Awesome preload tags found: {len(preloads)}")
    for p in preloads:
        print(f"  {p}")
else:
    print("No Font Awesome preload found")

# Check Font Awesome stylesheet
fa_styles = re.findall(r'<link[^>]*font-awesome[^>]*>', content)
print(f"\nFont Awesome stylesheet tags: {len(fa_styles)}")
for style in fa_styles:
    print(f"  {style[:100]}...")
