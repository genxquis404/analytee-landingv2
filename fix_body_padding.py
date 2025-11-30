#!/usr/bin/env python3
"""Fix: Remove body padding-top (conflicting with fixed header)"""

with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()

# Remove pt-20 from body
old_body = 'class="bg-white dark:bg-[#121212] text-[#4A4A4A] dark:text-[#E0E0E0] font-body overflow-x-hidden pt-20"'
new_body = 'class="bg-white dark:bg-[#121212] text-[#4A4A4A] dark:text-[#E0E0E0] font-body overflow-x-hidden"'

if old_body in content:
    content = content.replace(old_body, new_body)
    print("[FIXED] Body: Removed pt-20 (padding-top) that was conflicting with fixed header")
else:
    print("[ERROR] Body pattern not found")

with open('index.html', 'w', encoding='utf-8') as f:
    f.write(content)

print("[SUCCESS] index.html updated")
