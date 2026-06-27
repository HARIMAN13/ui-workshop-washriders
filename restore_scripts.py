import os

views_dir = r'd:\ui workshop semester 4\washriders\resources\views\dashboard'

scripts = {
    'cart.blade.php': """
@push('scripts')
<script>
function cartApp() {
    return {
        items: [
            { slug: 'pakaian', nama: 'Cuci Pakaian Komplit', harga: 6000, satuan: 'kg', qty: 3, img: 'pakaian.png', removed: false },
            { slug: 'sepatu', nama: 'Cuci Sepatu Premium', harga: 25000, satuan: 'PCS', qty: 1, img: 'sepatu.png', removed: false },
        ],
        voucherCode: '',
        voucherApplied: false,
        voucherDiscount: 0,
        activeItems() {
            return this.items.filter(i => !i.removed);
        },
        increaseQty(idx) {
            this.items[idx].qty++;
        },
        decreaseQty(idx) {
            if (this.items[idx].qty > 1) this.items[idx].qty--;
        },
        removeItem(idx) {
            this.items[idx].removed = true;
            if(this.activeItems().length === 0) {
                this.voucherApplied = false;
                this.voucherDiscount = 0;
            }
        },
        subtotal() {
            return this.activeItems().reduce((sum, item) => sum + (item.harga * item.qty), 0);
        },
        total() {
            let t = this.subtotal() + 5000 + 1000;
            if (this.voucherApplied) t -= this.voucherDiscount;
            return Math.max(0, t);
        },
        applyVoucher() {
            if(this.voucherCode.trim() === 'WASH10' || this.voucherCode.trim() === 'BEDCOVER50') {
                this.voucherApplied = true;
                this.voucherDiscount = 10000;
                alert('Voucher berhasil digunakan! Diskon Rp 10.000');
            } else {
                alert('Kode voucher tidak valid.');
                this.voucherApplied = false;
                this.voucherDiscount = 0;
            }
        }
    }
}
</script>
@endpush
""",

    'checkout.blade.php': """
@push('scripts')
<script>
function checkoutApp() {
    return {
        paymentMethod: 'gopay',
        subtotal: 43000,
        ongkir: 5000,
        biayaLayanan: 1000,
        voucherDiscount: 10000,
        total() {
            return this.subtotal + this.ongkir + this.biayaLayanan - this.voucherDiscount;
        }
    }
}
</script>
@endpush
""",

    'pesanan.blade.php': """
@push('scripts')
<script>
function pesananApp() {
    return {
        activeTab: 'proses',
        ordersProses: [
            { id: '1138', title: 'Cuci Pakaian + Sepatu', status: 'Dijemput', date: 'Hari ini, 10:30', price: 'Rp 39.000', icon: 'M13 10V3L4 14h7v7l9-11h-7z' }
        ],
        ordersRiwayat: [
            { id: '1137', title: 'Cuci Bedcover', status: 'Selesai', date: 'Kemarin, 14:20', price: 'Rp 25.000', icon: 'M5 13l4 4L19 7' },
            { id: '1136', title: 'Cuci Helm', status: 'Selesai', date: '10 Jun, 09:15', price: 'Rp 20.000', icon: 'M5 13l4 4L19 7' }
        ]
    }
}
</script>
@endpush
""",

    'transaksi.blade.php': """
@push('scripts')
<script>
function trackingApp() {
    return {
        showDetails: false,
        activeStep: 2,
        steps: [
            { title: 'Menunggu Kurir', time: '10:30', desc: 'Kurir sedang dicarikan untuk Anda.' },
            { title: 'Kurir Menuju Lokasi', time: '10:35', desc: 'Hariman sedang menuju titik penjemputan.' },
            { title: 'Pakaian Dicuci', time: '', desc: 'Mitra sedang memproses pesanan Anda.' },
            { title: 'Pesanan Diantar', time: '', desc: 'Kurir mengantar kembali pesanan Anda.' },
            { title: 'Selesai', time: '', desc: 'Pesanan telah diterima.' }
        ]
    }
}
</script>
@endpush
""",

    'vouchers.blade.php': """
@push('scripts')
<script>
function voucherApp() {
    return {
        activeTab: 'tersedia',
        vouchers: [
            { id: 1, title: 'Diskon 50% Bedcover', code: 'BEDCOVER50', exp: 'Hari ini', type: 'Promo Khusus', color: 'teal', used: false },
            { id: 2, title: 'Potongan Ongkir Rp 5.000', code: 'WASHONGKIR', exp: 'Besok', type: 'Pengiriman', color: 'orange', used: false },
            { id: 3, title: 'Diskon 10% Semua Layanan', code: 'WASH10', exp: '14 Hari lagi', type: 'Semua Layanan', color: 'indigo', used: false }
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
        
        # Check if it already has the script
        if "function " + filename.replace('.blade.php', 'App') not in content and "function " + filename[:4] not in content:
            # Inject before @endsection
            content = content.replace('@endsection', script_code + '\n@endsection')
            with open(filepath, 'w', encoding='utf-8') as f:
                f.write(content)
            print(f'Restored scripts in {filename}')
