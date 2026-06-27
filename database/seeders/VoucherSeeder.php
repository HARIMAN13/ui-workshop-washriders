<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        $vouchers = [
            [
                'kode'           => 'DISKON5K',
                'nama'           => 'Diskon Rp 5.000',
                'tipe'           => 'diskon_rupiah',
                'nilai'          => 5000,
                'biaya_poin'     => 50,
                'kuota'          => 100,
                'berlaku_hingga' => now()->addMonths(6),
            ],
            [
                'kode'           => 'DISKON10K',
                'nama'           => 'Diskon Rp 10.000',
                'tipe'           => 'diskon_rupiah',
                'nilai'          => 10000,
                'biaya_poin'     => 100,
                'kuota'          => 50,
                'berlaku_hingga' => now()->addMonths(6),
            ],
            [
                'kode'           => 'GRATISCUCI',
                'nama'           => 'Cuci Gratis 1 kg',
                'tipe'           => 'cuci_gratis',
                'nilai'          => 7000,
                'biaya_poin'     => 80,
                'kuota'          => null,
                'berlaku_hingga' => now()->addMonths(6),
            ],
        ];

        foreach ($vouchers as $v) {
            Voucher::updateOrCreate(['kode' => $v['kode']], $v);
        }
    }
}
