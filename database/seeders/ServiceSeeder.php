<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'slug'        => 'pakaian',
                'nama'        => 'Pakaian',
                'harga'       => 10000,
                'harga_label' => 'Rp 10.000',
                'satuan'      => 'kg',
                'min_order'   => '1 kg',
                'image'       => 'pakaian.png',
                'deskripsi'   => 'Layanan cuci pakaian lengkap dari WashRiders meliputi proses pencucian, pengeringan, penyetrikaan, hingga pelipatan rapi. Kami menggunakan deterjen premium yang aman untuk semua jenis bahan kain dan kulit sensitif. Setiap pakaian ditangani secara profesional dengan memperhatikan label perawatan masing-masing. Hasil cucian dijamin bersih, wangi, dan siap pakai untuk aktivitas harian Anda.',
            ],
            [
                'slug'        => 'setrika',
                'nama'        => 'Setrika',
                'harga'       => 5000,
                'harga_label' => 'Rp 5.000',
                'satuan'      => 'kg',
                'min_order'   => '1 kg',
                'image'       => 'setrika.png',
                'deskripsi'   => 'Layanan setrika presisi dari WashRiders menggunakan peralatan profesional dengan pengaturan suhu yang tepat sesuai jenis bahan pakaian Anda. Hasil setrikaan rapi tanpa lipatan yang tidak diinginkan. Kami memahami bahwa setiap bahan membutuhkan penanganan berbeda — dari katun, linen, hingga sutra. Pakaian Anda akan terlihat sempurna dan siap untuk dikenakan ke kantor atau acara formal.',
            ],
            [
                'slug'        => 'bedcover',
                'nama'        => 'Bedcover',
                'harga'       => 25000,
                'harga_label' => 'Rp 25.000',
                'satuan'      => 'pcs',
                'min_order'   => '1 pcs',
                'image'       => 'bedcover.png',
                'deskripsi'   => 'Layanan cuci bedcover dan sprei profesional dari WashRiders. Kami menggunakan deterjen khusus yang aman namun efektif membersihkan noda, tungau debu, dan bakteri yang bersembunyi di serat kain bedcover. Proses pengeringan optimal memastikan bedcover tidak lembab dan tidak berbau. Hasil cucian lembut, wangi, dan higienis — menjadikan tidur Anda lebih nyaman dan sehat setiap malam.',
            ],
            [
                'slug'        => 'dryclean',
                'nama'        => 'Dry Clean',
                'harga'       => 30000,
                'harga_label' => 'Rp 30.000',
                'satuan'      => 'pcs',
                'min_order'   => '1 pcs',
                'image'       => 'dryclean.png',
                'deskripsi'   => 'Layanan dry cleaning premium dari WashRiders khusus untuk pakaian berbahan sensitif dan bernilai tinggi. Cocok untuk jas formal, gaun pesta, mantel wol, dan pakaian dengan detail manik-manik atau bordir. Proses dry cleaning kami menggunakan pelarut ramah lingkungan yang efektif membersihkan noda tanpa merusak serat kain. Setiap pakaian ditangani dengan ekstra hati-hati untuk menjaga bentuk, warna, dan kualitas aslinya.',
            ],
            [
                'slug'        => 'sepatu',
                'nama'        => 'Sepatu',
                'harga'       => 25000,
                'harga_label' => 'Rp 25.000',
                'satuan'      => 'pcs',
                'min_order'   => '1 pasang',
                'image'       => 'sepatu.png',
                'deskripsi'   => 'Layanan deep cleaning sepatu profesional dari WashRiders untuk semua jenis sepatu — sneakers, sepatu kulit, sepatu olahraga, hingga sepatu kanvas. Proses pembersihan menyeluruh meliputi pencucian upper, midsole, outsole, dan insole. Kami menggunakan produk pembersih khusus yang aman untuk setiap jenis bahan sepatu. Treatment tambahan seperti deodorizing dan waterproofing tersedia untuk perlindungan ekstra.',
            ],
            [
                'slug'        => 'helm',
                'nama'        => 'Helm',
                'harga'       => 20000,
                'harga_label' => 'Rp 20.000',
                'satuan'      => 'pcs',
                'min_order'   => '1 pcs',
                'image'       => 'helm.png',
                'deskripsi'   => 'Layanan cuci helm profesional dari WashRiders untuk menjaga kebersihan dan kenyamanan berkendara Anda. Proses pembersihan menyeluruh meliputi interior (busa dan kain pelapis), eksterior (shell), dan visor. Kami menggunakan produk anti-bakteri khusus untuk menghilangkan bau, keringat, dan bakteri yang menempel. Helm Anda akan kembali segar, higienis, dan nyaman dipakai setiap hari.',
            ],
            [
                'slug'        => 'tas',
                'nama'        => 'Tas',
                'harga'       => 20000,
                'harga_label' => 'Rp 20.000',
                'satuan'      => 'pcs',
                'min_order'   => '1 pcs',
                'image'       => 'tas.png',
                'deskripsi'   => 'Layanan spa dan pembersihan detail untuk berbagai jenis tas dari WashRiders. Mulai dari ransel, tas selempang, tote bag, hingga koper — kami menangani semuanya. Proses pembersihan meliputi bagian eksterior, interior, resleting, dan tali. Kami menggunakan produk perawatan khusus yang disesuaikan dengan bahan tas (kanvas, kulit, nylon, polyester). Tas Anda akan kembali bersih, wangi, dan tampak seperti baru.',
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
