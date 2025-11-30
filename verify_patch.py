with open('css/main.min.css', 'r') as f:
    content = f.read()

if 'HEADER SAFE PATCH' in content:
    print("SUCCESS: PATCH FOUND")
    # Get last 300 chars
    print("\nLast 300 chars of CSS:")
    print(content[-300:])
else:
    print("ERROR: PATCH NOT FOUND")
