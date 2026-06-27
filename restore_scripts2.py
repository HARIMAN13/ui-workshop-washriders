import os

views_dir = r'd:\ui workshop semester 4\washriders\resources\views\dashboard'

scripts = {
    'bantuan.blade.php': """
@push('scripts')
<script>
function bantuanApp() {
    return {
        searchQuery: '',
        reportSubmitted: false,
        faqs: [
            { q: 'Berapa lama estimasi pengerjaan reguler?', a: 'Pengerjaan reguler memakan waktu sekitar 2-3 hari kerja sejak pakaian dijemput.' },
            { q: 'Apakah ada garansi jika pakaian rusak?', a: 'Ya, kami memberikan garansi 100% untuk pakaian yang rusak akibat proses pencucian kami sesuai S&K.' },
            { q: 'Bagaimana cara menggunakan voucher?', a: 'Pilih layanan, lalu di halaman Keranjang/Checkout, masukkan kode voucher dan klik Pakai.' }
        ]
    }
}
</script>
@endpush
"""
}

for filename, script_code in scripts.items():
    filepath = os.path.join(views_dir, filename)
    if os.path.exists(filepath):
        with open(filepath, 'r', encoding='utf-8') as f:
            content = f.read()
        
        if "function " + filename.replace('.blade.php', 'App') not in content and "function " + filename[:4] not in content:
            content = content.replace('@endsection', script_code + '\n@endsection')
            with open(filepath, 'w', encoding='utf-8') as f:
                f.write(content)
            print(f'Restored scripts in {filename}')
