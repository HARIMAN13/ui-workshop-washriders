<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /* ==============================
       DUMMY DATA (fallback jika DB kosong)
       ============================== */
    private function getDummyArticles(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Tips Merawat Pakaian Putih Agar Tetap Cemerlang',
                'slug' => 'tips-merawat-pakaian-putih',
                'image' => 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?w=600&h=400&fit=crop',
                'content' => 'Pakaian putih memang terlihat elegan, tetapi perawatannya membutuhkan perhatian khusus. Berikut beberapa tips yang bisa Anda terapkan untuk menjaga pakaian putih tetap cemerlang. Pertama, pisahkan pakaian putih dari pakaian berwarna saat mencuci. Kedua, gunakan deterjen khusus untuk pakaian putih yang mengandung optical brightener. Ketiga, hindari penggunaan pemutih klorin secara berlebihan karena dapat merusak serat kain. Keempat, jemur pakaian putih di bawah sinar matahari langsung untuk efek pemutihan alami. Kelima, simpan pakaian putih di tempat yang kering dan berventilasi baik.',
                'status' => 'published',
                'created_at' => now()->subDays(1)->format('d M Y'),
            ],
            [
                'id' => 2,
                'title' => 'Cara Menghilangkan Noda Membandel pada Baju',
                'slug' => 'cara-menghilangkan-noda-membandel',
                'image' => 'https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?w=600&h=400&fit=crop',
                'content' => 'Noda membandel seperti minyak, kopi, atau tinta seringkali membuat kita frustasi. Namun dengan teknik yang tepat, noda-noda tersebut bisa dihilangkan. Untuk noda minyak, taburkan tepung maizena dan diamkan 15 menit sebelum dicuci. Untuk noda kopi, rendam dalam campuran air hangat dan cuka selama 30 menit. Noda tinta bisa diatasi dengan alkohol isopropil yang diteteskan pada area yang terkena. Untuk noda darah, gunakan air dingin (bukan air panas) dan rendaman hidrogen peroksida. Kunci utamanya adalah menangani noda sesegera mungkin sebelum mengering.',
                'status' => 'published',
                'created_at' => now()->subDays(3)->format('d M Y'),
            ],
            [
                'id' => 3,
                'title' => 'Panduan Lengkap Dry Cleaning: Kapan Harus Menggunakannya?',
                'slug' => 'panduan-lengkap-dry-cleaning',
                'image' => 'https://images.unsplash.com/photo-1545173168-9f1947eebb7f?w=600&h=400&fit=crop',
                'content' => 'Dry cleaning adalah proses pembersihan pakaian menggunakan pelarut kimia, bukan air. Metode ini sangat cocok untuk bahan-bahan sensitif seperti sutra, wol, kasmir, dan beludru. Anda sebaiknya menggunakan layanan dry cleaning untuk jas formal, gaun pesta, mantel berbahan wol, dan pakaian dengan detail manik-manik atau bordir. Proses dry cleaning di WashRiders menggunakan pelarut ramah lingkungan yang aman untuk kain sekaligus efektif membersihkan noda. Frekuensi dry cleaning yang disarankan adalah setiap 3-4 kali pemakaian untuk jas, dan setelah setiap pemakaian untuk gaun pesta.',
                'status' => 'published',
                'created_at' => now()->subDays(5)->format('d M Y'),
            ],
            [
                'id' => 4,
                'title' => 'Mengapa Sepatu Harus Dicuci Secara Profesional?',
                'slug' => 'sepatu-cuci-profesional',
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=400&fit=crop',
                'content' => 'Banyak orang meremehkan kebersihan sepatu, padahal sepatu yang kotor bisa menjadi sarang bakteri dan jamur. Mencuci sepatu secara profesional memiliki banyak keuntungan. Pertama, teknisi profesional memahami jenis bahan sepatu dan menggunakan produk pembersih yang sesuai. Kedua, proses pengeringan yang tepat mencegah kerusakan lem dan sol sepatu. Ketiga, treatment khusus seperti deodorizing dan waterproofing hanya bisa dilakukan di tempat cuci profesional. WashRiders menyediakan layanan deep cleaning untuk semua jenis sepatu, mulai dari sneakers, sepatu kulit, hingga sepatu olahraga.',
                'status' => 'published',
                'created_at' => now()->subDays(7)->format('d M Y'),
            ],
            [
                'id' => 5,
                'title' => '5 Kesalahan Umum Saat Mencuci Baju di Rumah',
                'slug' => '5-kesalahan-umum-mencuci-baju',
                'image' => 'https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?w=600&h=400&fit=crop',
                'content' => 'Mencuci baju terlihat mudah, tapi ada banyak kesalahan yang sering dilakukan. Pertama, tidak memisahkan cucian berdasarkan warna dan jenis bahan. Kedua, menggunakan terlalu banyak deterjen yang justru meninggalkan residu. Ketiga, mencuci dengan air terlalu panas yang bisa menyusutkan pakaian. Keempat, mengabaikan label perawatan yang tertera di pakaian. Kelima, mengeringkan pakaian dengan dryer pada suhu tinggi yang bisa merusak serat kain. Dengan menggunakan layanan laundry profesional seperti WashRiders, Anda bisa menghindari semua kesalahan ini.',
                'status' => 'published',
                'created_at' => now()->subDays(10)->format('d M Y'),
            ],
            [
                'id' => 6,
                'title' => 'Cara Merawat Helm Agar Tetap Higienis dan Tahan Lama',
                'slug' => 'cara-merawat-helm',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=600&h=400&fit=crop',
                'content' => 'Helm yang dipakai setiap hari rentan terhadap keringat, bakteri, dan bau tidak sedap. Merawat helm secara rutin sangat penting untuk kesehatan dan kenyamanan berkendara. Bersihkan interior helm minimal sebulan sekali dengan air sabun lembut. Gunakan spray anti-bakteri khusus helm setelah setiap pemakaian. Hindari menyimpan helm di tempat lembab atau terkena sinar matahari langsung dalam waktu lama. Untuk pembersihan mendalam, WashRiders menyediakan layanan cuci helm profesional yang meliputi pembersihan interior, eksterior, dan treatment anti-bakteri.',
                'status' => 'published',
                'created_at' => now()->subDays(12)->format('d M Y'),
            ],
            [
                'id' => 7,
                'title' => 'Kenali Jenis Bahan Kain dan Cara Perawatannya',
                'slug' => 'jenis-bahan-kain-perawatan',
                'image' => 'https://images.unsplash.com/photo-1558171813-4c088753af8f?w=600&h=400&fit=crop',
                'content' => 'Setiap jenis bahan kain memiliki karakteristik dan cara perawatan yang berbeda. Katun adalah bahan yang paling mudah dirawat, bisa dicuci dengan mesin pada suhu normal. Polyester tahan lama dan cepat kering, cocok dicuci dengan air dingin. Sutra membutuhkan perawatan ekstra, sebaiknya dicuci tangan atau dry clean. Wol mudah menyusut jika dicuci dengan air panas, gunakan air dingin dan deterjen khusus wol. Linen cenderung mudah kusut, setrika saat masih lembab untuk hasil terbaik. Denim sebaiknya dicuci terbalik untuk menjaga warna.',
                'status' => 'published',
                'created_at' => now()->subDays(14)->format('d M Y'),
            ],
            [
                'id' => 8,
                'title' => 'WashRiders Hadir: Revolusi Laundry di Surabaya',
                'slug' => 'washriders-revolusi-laundry-surabaya',
                'image' => 'https://images.unsplash.com/photo-1517677129300-07b130802f46?w=600&h=400&fit=crop',
                'content' => 'WashRiders resmi hadir di Surabaya sebagai platform laundry delivery modern berbasis kurir. Kami menghubungkan pelanggan dengan mitra laundry terverifikasi melalui aplikasi yang mudah digunakan. Dengan WashRiders, Anda tidak perlu lagi repot pergi ke tempat laundry. Cukup pesan dari smartphone, kurir kami akan menjemput pakaian kotor Anda dan mengantarkan kembali dalam keadaan bersih dan rapi. Kami menyediakan berbagai layanan mulai dari cuci reguler, setrika, dry clean, hingga cuci sepatu dan helm. Semua dengan harga transparan dan proses yang bisa dipantau secara real-time.',
                'status' => 'published',
                'created_at' => now()->subDays(20)->format('d M Y'),
            ],
        ];
    }

    /* ==============================
       PUBLIC — Arsip Artikel
       ============================== */
    public function index()
    {
        $articles = Article::published()->latest()->get();

        // Fallback dinonaktifkan agar sesuai dengan CMS
        // if ($articles->isEmpty()) {
        //     $articles = collect($this->getDummyArticles())->map(function ($item) {
        //         return (object) $item;
        //     });
        // }

        return view('articles.index', compact('articles'));
    }

    /* ==============================
       PUBLIC — Detail Artikel
       ============================== */
    public function show(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->first();

        // Fallback dinonaktifkan
        if (!$article) {
            abort(404);
        }

        return view('articles.show', compact('article'));
    }

    /* ==============================
       ADMIN — List Artikel
       ============================== */
    public function adminIndex()
    {
        $articles = Article::with('admin')->latest()->get();
        return view('dashboard.admin-artikel', compact('articles'));
    }

    /* ==============================
       ADMIN — Simpan Artikel Baru
       ============================== */
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|string|max:500',
            'status'  => 'required|in:draft,published',
        ]);

        Article::create([
            'title'    => $request->title,
            'slug'     => Str::slug($request->title),
            'image'    => $request->image,
            'content'  => $request->content,
            'status'   => $request->status,
            'admin_id' => Auth::id(),
        ]);

        return redirect()->route('admin.artikel')->with('success', 'Artikel berhasil ditambahkan!');
    }

    /* ==============================
       ADMIN — Update Artikel
       ============================== */
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|string|max:500',
            'status'  => 'required|in:draft,published',
        ]);

        $article->update([
            'title'   => $request->title,
            'slug'    => Str::slug($request->title),
            'image'   => $request->image,
            'content' => $request->content,
            'status'  => $request->status,
        ]);

        return redirect()->route('admin.artikel')->with('success', 'Artikel berhasil diperbarui!');
    }

    /* ==============================
       ADMIN — Hapus Artikel
       ============================== */
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.artikel')->with('success', 'Artikel berhasil dihapus!');
    }
}
