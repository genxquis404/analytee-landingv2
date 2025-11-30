css_patch = """
/* HEADER SAFE PATCH */
header,#header{position:fixed!important;top:0!important;left:0!important;width:100%!important;z-index:9999!important}
#hero,.hero{position:relative!important;z-index:1!important;margin-top:0!important}
body,main{margin-top:0!important;padding-top:0!important}
"""

with open('css/main.min.css', 'r') as f:
    css = f.read()

if 'HEADER SAFE PATCH' not in css:
    with open('css/main.min.css', 'a') as f:
        f.write(css_patch)
    print("PATCH ADDED")
else:
    print("PATCH EXISTS")
