import os
import re

base_dir = r"C:\Users\LENOVO\Downloads\connectverse new\CONNECTVERSE PALING NEW\resources\views"

# Admin replacement
admin_dir = os.path.join(base_dir, "admin")
admin_sidebar_pattern = re.compile(r'<div class="admin-sidebar">.*?</div>\s*</div>\s*</div>', re.DOTALL)
# Wait, <div class="admin-sidebar"> has nested divs. 
# It has: 
# <div class="admin-sidebar">
#    <div> ... </div>
#    <div class="menu"> ... </div>
# </div>
# Which is 3 closing divs in total.

admin_sidebar_str = """        <div class="admin-sidebar">
            <div>
                <div class="brand">ConnectVerse</div>
                <div class="menu">"""

def replace_admin(filepath):
    with open(filepath, "r", encoding="utf-8") as f:
        content = f.read()
    
    # We can use regex to find the admin-sidebar div and its content.
    # It starts with <div class="admin-sidebar"> and ends before <div class="admin-content-area">
    new_content = re.sub(
        r'[ \t]*<div class="admin-sidebar">.*?<div class="admin-content-area">',
        r'        @include(\'partials.admin-sidebar\')\n        <div class="admin-content-area">',
        content,
        flags=re.DOTALL
    )
    
    if new_content != content:
        with open(filepath, "w", encoding="utf-8") as f:
            f.write(new_content)
        print(f"Updated {filepath}")

for root, dirs, files in os.walk(admin_dir):
    for file in files:
        if file.endswith(".blade.php"):
            replace_admin(os.path.join(root, file))

# User replacement
user_dir = os.path.join(base_dir, "user")

def replace_user(filepath):
    with open(filepath, "r", encoding="utf-8") as f:
        content = f.read()
    
    # Replace navbar
    # <div class="navbar"> ... </div>  (contains nested divs)
    # Starts with <div class="navbar"> and ends with </div> right before <div class="main-container">
    # Let's match from <div class="navbar"> to <div class="main-container">
    new_content = re.sub(
        r'<div class="navbar">.*?<div class="main-container">',
        r'<div class="user-layout-wrapper">\n    @include(\'partials.user-sidebar\')\n    <div class="user-content-area">',
        content,
        flags=re.DOTALL
    )
    
    if new_content != content:
        # We need to add an extra </div> before </body> because we opened 2 divs (user-layout-wrapper and user-content-area)
        # but only main-container was closed.
        # Actually main-container is one div. user-layout-wrapper and user-content-area are two.
        # Let's find </body> and replace it with </div>\n</body>
        new_content = re.sub(r'</body>', r'    </div>\n</div>\n</body>', new_content)
        
        with open(filepath, "w", encoding="utf-8") as f:
            f.write(new_content)
        print(f"Updated {filepath}")

for root, dirs, files in os.walk(user_dir):
    for file in files:
        if file.endswith(".blade.php"):
            replace_user(os.path.join(root, file))
