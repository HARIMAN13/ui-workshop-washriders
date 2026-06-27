<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada admin
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $dummyArticles = [
            [
                'title' => 'Tips Merawat Pakaian Putih Agar Tetap Cemerlang',
                'image' => 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?w=600&h=400&fit=crop',
                'content' => 'Pakaian putih memang terlihat elegan, tetapi perawatannya membutuhkan perhatian khusus. Berikut beberapa tips yang bisa Anda terapkan untuk menjaga pakaian putih tetap cemerlang. Pertama, pisahkan pakaian putih dari pakaian berwarna saat mencuci. Kedua, gunakan deterjen khusus untuk pakaian putih yang mengandung optical brightener. Ketiga, hindari penggunaan pemutih klorin secara berlebihan karena dapat merusak serat kain. Keempat, jemur pakaian putih di bawah sinar matahari langsung untuk efek pemutihan alami. Kelima, simpan pakaian putih di tempat yang kering dan berventilasi baik.',
            ],
            [
                'title' => 'Cara Menghilangkan Noda Membandel pada Baju',
                'image' => 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?w=600&h=400&fit=crop',
                'content' => 'Noda membandel seperti minyak, kopi, atau tinta seringkali membuat kita frustasi. Namun dengan teknik yang tepat, noda-noda tersebut bisa dihilangkan. Untuk noda minyak, taburkan tepung maizena dan diamkan 15 menit sebelum dicuci. Untuk noda kopi, rendam dalam campuran air hangat dan cuka selama 30 menit. Noda tinta bisa diatasi dengan alkohol isopropil yang diteteskan pada area yang terkena. Untuk noda darah, gunakan air dingin (bukan air panas) dan rendaman hidrogen peroksida. Kunci utamanya adalah menangani noda sesegera mungkin sebelum mengering.',
            ],
            [
                'title' => 'Panduan Lengkap Dry Cleaning: Kapan Harus Menggunakannya?',
                'image' => 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?w=600&h=400&fit=crop',
                'content' => 'Dry cleaning adalah proses pembersihan pakaian menggunakan pelarut kimia, bukan air. Metode ini sangat cocok untuk bahan-bahan sensitif seperti sutra, wol, kasmir, dan beludru. Anda sebaiknya menggunakan layanan dry cleaning untuk jas formal, gaun pesta, mantel berbahan wol, dan pakaian dengan detail manik-manik atau bordir. Proses dry cleaning di WashRiders menggunakan pelarut ramah lingkungan yang aman untuk kain sekaligus efektif membersihkan noda. Frekuensi dry cleaning yang disarankan adalah setiap 3-4 kali pemakaian untuk jas, dan setelah setiap pemakaian untuk gaun pesta.',
            ],
            [
                'title' => 'Mengapa Sepatu Harus Dicuci Secara Profesional?',
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=400&fit=crop',
                'content' => 'Banyak orang meremehkan kebersihan sepatu, padahal sepatu yang kotor bisa menjadi sarang bakteri dan jamur. Mencuci sepatu secara profesional memiliki banyak keuntungan. Pertama, teknisi profesional memahami jenis bahan sepatu dan menggunakan produk pembersih yang sesuai. Kedua, proses pengeringan yang tepat mencegah kerusakan lem dan sol sepatu. Ketiga, treatment khusus seperti deodorizing dan waterproofing hanya bisa dilakukan di tempat cuci profesional. WashRiders menyediakan layanan deep cleaning untuk semua jenis sepatu, mulai dari sneakers, sepatu kulit, hingga sepatu olahraga.',
            ],
            [
                'title' => '5 Kesalahan Umum Saat Mencuci Baju di Rumah',
                'image' => 'https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?w=600&h=400&fit=crop',
                'content' => 'Mencuci baju terlihat mudah, tapi ada banyak kesalahan yang sering dilakukan. Pertama, tidak memisahkan cucian berdasarkan warna dan jenis bahan. Kedua, menggunakan terlalu banyak deterjen yang justru meninggalkan residu. Ketiga, mencuci dengan air terlalu panas yang bisa menyusutkan pakaian. Keempat, mengabaikan label perawatan yang tertera di pakaian. Kelima, mengeringkan pakaian dengan dryer pada suhu tinggi yang bisa merusak serat kain. Dengan menggunakan layanan laundry profesional seperti WashRiders, Anda bisa menghindari semua kesalahan ini.',
            ],
            [
                'title' => 'Cara Merawat Helm Agar Tetap Higienis dan Tahan Lama',
                'image' => 'https://images.unsplash.com/photo-1533558701576-23c65e0272fb?w=600&h=400&fit=crop',
                'content' => 'Helm yang dipakai setiap hari rentan terhadap keringat, bakteri, dan bau tidak sedap. Merawat helm secara rutin sangat penting untuk kesehatan dan kenyamanan berkendara. Bersihkan interior helm minimal sebulan sekali dengan air sabun lembut. Gunakan spray anti-bakteri khusus helm setelah setiap pemakaian. Hindari menyimpan helm di tempat lembab atau terkena sinar matahari langsung dalam waktu lama. Untuk pembersihan mendalam, WashRiders menyediakan layanan cuci helm profesional yang meliputi pembersihan interior, eksterior, dan treatment anti-bakteri.',
            ],
            [
                'title' => 'Kenali Jenis Bahan Kain dan Cara Perawatannya',
                'image' => 'https://images.unsplash.com/photo-1558171813-4c088753af8f?w=600&h=400&fit=crop',
                'content' => 'Setiap jenis bahan kain memiliki karakteristik dan cara perawatan yang berbeda. Katun adalah bahan yang paling mudah dirawat, bisa dicuci dengan mesin pada suhu normal. Polyester tahan lama dan cepat kering, cocok dicuci dengan air dingin. Sutra membutuhkan perawatan ekstra, sebaiknya dicuci tangan atau dry clean. Wol mudah menyusut jika dicuci dengan air panas, gunakan air dingin dan deterjen khusus wol. Linen cenderung mudah kusut, setrika saat masih lembab untuk hasil terbaik. Denim sebaiknya dicuci terbalik untuk menjaga warna.',
            ],
        ];

        foreach ($dummyArticles as $articleData) {
            Article::create([
                'title' => $articleData['title'],
                'slug' => Str::slug($articleData['title']),
                'image' => $articleData['image'],
                'content' => $articleData['content'],
                'status' => 'published',
                'admin_id' => $admin->id,
            ]);
        }
    }
}
