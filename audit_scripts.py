with open('index.html', 'r', encoding='utf-8') as f:
    content = f.read()

import re
inline_scripts = re.findall(r'<script[^>]*>(.*?)</script>', content, re.DOTALL)
deferred = len([s for s in content.split('<script') if 'defer' in s])

print(f"Total <script> tags: {len(re.findall(r'<script', content))}")
print(f"Inline scripts: {len(inline_scripts)}")
print(f"Deferred scripts: {deferred}")
print(f"External scripts: {len(re.findall(r'<script[^>]*src=', content))}")

form_submit = 'contact-form' in content
i18n = 'data-i18n' in content
faq = 'loadFAQs' in content
charts = 'Plotly' in content

print(f"\nConsolidation candidates:")
print(f"- Form submission handler: {'YES' if form_submit else 'NO'}")
print(f"- i18n logic: {'YES' if i18n else 'NO'}")
print(f"- FAQ loading: {'YES' if faq else 'NO'}")
print(f"- Plotly charts: {'YES' if charts else 'NO'}")
