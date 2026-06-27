import os, re

views_dir = r'd:\ui workshop semester 4\washriders\resources\views\dashboard'
layout_path = r'd:\ui workshop semester 4\washriders\resources\views\layouts\dashboard.blade.php'

with open(layout_path, 'r', encoding='utf-8') as f:
    layout = f.read()

layout = layout.replace('focus:outline-none lg:hidden', 'focus:outline-none')
layout = layout.replace("url('/cart')", "route('cart')")
layout = layout.replace("url('/vouchers')", "route('vouchers')")
layout = layout.replace("url('/chat')", "route('chat')")

layout = re.sub(r"request\(\)->is\('cart'\)", "request()->routeIs('cart')", layout)
layout = re.sub(r"request\(\)->is\('vouchers'\)", "request()->routeIs('vouchers')", layout)
layout = re.sub(r"request\(\)->is\('chat'\)", "request()->routeIs('chat')", layout)

with open(layout_path, 'w', encoding='utf-8') as f:
    f.write(layout)

files_to_refactor = ['cart.blade.php', 'checkout.blade.php', 'transaksi.blade.php', 'vouchers.blade.php', 'droppoint.blade.php', 'pesanan.blade.php', 'profile.blade.php', 'settings.blade.php', 'bantuan.blade.php']

for filename in files_to_refactor:
    filepath = os.path.join(views_dir, filename)
    if not os.path.exists(filepath): continue
    
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()
    
    if "@extends('layouts.dashboard')" in content: continue

    title = filename.replace('.blade.php', '').capitalize()
    if title == 'Droppoint': title = 'Drop Point'
    if title == 'Pesanan': title = 'Pesanan Saya'

    header_end = content.find('</header>')
    if header_end != -1:
        start_idx = header_end + len('</header>')
    else:
        main_start = content.find('<main')
        start_idx = content.find('>', main_start) + 1 if main_start != -1 else 0

    main_end = content.rfind('</main>')
    if main_end != -1:
        end_idx = main_end
    else:
        end_idx = content.rfind('</body>')

    body_content = content[start_idx:end_idx].strip()

    script_start = body_content.rfind('<script>')
    script_content = ''
    if script_start != -1:
        script_content = body_content[script_start:]
        body_content = body_content[:script_start].strip()
        
        script_content = re.sub(r'const sidebar = document\.getElementById.*?addEventListener.*?toggleSidebar\);', '', script_content, flags=re.DOTALL)
        script_content = re.sub(r'<script>\s*</script>', '', script_content)
        
        if script_content.strip():
            script_content = f"\n@push('scripts')\n{script_content}\n@endpush"

    new_content = f"@extends('layouts.dashboard')\n@section('title', '{title}')\n\n@section('content')\n{body_content}\n{script_content}\n@endsection\n"

    with open(filepath, 'w', encoding='utf-8') as f:
        f.write(new_content)
    
    print(f'Refactored {filename}')
