import os
import re
import shutil

base_dir = r"c:/xampp/htdocs/SmartInventory"
os.chdir(base_dir)

file_mapping = {
    'login.php': 'auth',
    'logout.php': 'auth',
    'add_order.php': 'orders',
    'delete_order.php': 'orders',
    'edit_order.php': 'orders',
    'orders.php': 'orders',
    'update_order_status.php': 'orders',
    'add_product.php': 'products',
    'delete_product.php': 'products',
    'edit_product.php': 'products',
    'log_stock.php': 'products',
    'add_user.php': 'users',
    'delete_user.php': 'users',
    'manage_users.php': 'users',
    'header.php': 'includes',
    'footer.php': 'includes',
    'db.php': 'includes'
}

php_files = [f for f in os.listdir() if f.endswith('.php')]

for f in php_files:
    if f not in file_mapping:
        file_mapping[f] = '' # root

for f in php_files:
    with open(f, 'r', encoding='utf-8') as file:
        content = file.read()

    current_dir = file_mapping[f]

    # Rule 1: includes
    def repl_includes(match):
        directive = match.group(1)
        once = match.group(2) or ""
        spaces = match.group(3)
        quote = match.group(4)
        target = match.group(5)

        basename = target.split('/')[-1]
        
        if basename in php_files:
            target_dir = file_mapping.get(basename, '')
            if current_dir:
                rel_path = '../' + (target_dir + '/' if target_dir else '') + basename
            else:
                rel_path = (target_dir + '/' if target_dir else '') + basename
            return f"{directive}{once}{spaces}{quote}{rel_path}{quote}"
        return match.group(0)

    content = re.sub(r"(include|require)(_once)?(\s*\(?\s*)(['\"])([a-zA-Z0-9_./]+\.php)(\4)", repl_includes, content)

    # Rule 2: html href, src, action
    def repl_html(match):
        attr = match.group(1)
        quote = match.group(2)
        url = match.group(3)
        
        if url.startswith(('http', '#', 'mailto:')):
            return match.group(0)
            
        if url.startswith('/SmartInventory/'):
            return match.group(0)
            
        if '?' in url:
            path_part, query_part = url.split('?', 1)
            query_part = '?' + query_part
        else:
            path_part = url
            query_part = ''
            
        basename = path_part.split('/')[-1]
        
        if basename in php_files:
            target_dir = file_mapping.get(basename, '')
            new_path = '/SmartInventory/' + (target_dir + '/' if target_dir else '') + basename + query_part
            return f"{attr}={quote}{new_path}{quote}"
            
        if path_part.startswith(('assets/', 'uploads/')) or (basename and basename.endswith(('.css', '.js'))):
            clean_path = re.sub(r'^(\.\./)+', '', path_part)
            return f"{attr}={quote}/SmartInventory/{clean_path}{query_part}{quote}"
            
        return match.group(0)

    content = re.sub(r"(href|action|src)=(['\"])([^'\"]+)\2", repl_html, content)

    # Rule 3: headers
    def repl_header(match):
        quote = match.group(1)
        url = match.group(2)
        if url.startswith(('http', '/SmartInventory/')):
            return match.group(0)
            
        if '?' in url:
            path_part, query_part = url.split('?', 1)
            query_part = '?' + query_part
        else:
            path_part = url
            query_part = ''
            
        basename = path_part.split('/')[-1]
        if basename in php_files:
            target_dir = file_mapping.get(basename, '')
            new_path = '/SmartInventory/' + (target_dir + '/' if target_dir else '') + basename + query_part
            return f"header({quote}Location: {new_path}{quote})"
            
        return match.group(0)

    content = re.sub(r"header\s*\(\s*(['\"])Location:\s*([^'\"]+)\1\s*\)", repl_header, content)

    # Rule 4: uploads/
    # If the file is going to a subdirectory, fix "uploads/" to "../uploads/"
    if current_dir:
        content = re.sub(r"(['\"])uploads/\1", rf"\g<1>../uploads/\g<1>", content)

    with open(f, 'w', encoding='utf-8') as file:
        file.write(content)

# Move the files
for f in php_files:
    if file_mapping[f]:
        # ensure dir exists
        os.makedirs(file_mapping[f], exist_ok=True)
        shutil.move(f, os.path.join(file_mapping[f], f))

print("Refactoring complete.")
