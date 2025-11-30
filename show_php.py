files = ['php_blog_php.txt', 'php_dash_php.txt', 'php_blogpost_php.txt']
for fname in files:
    try:
        with open(fname, 'r', encoding='utf-8', errors='ignore') as f:
            content = f.read()
        print(f'\n====== {fname} ======')
        print(content)
    except:
        pass
