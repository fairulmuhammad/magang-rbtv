<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $categories = Category::all();

        if (!$user || $categories->isEmpty()) {
            $this->command->warn('Please run UserSeeder and CategorySeeder first');
            return;
        }

        $articles = [
            // Featured Articles (will appear in main section)
            [
                'title' => '4 Negara Barat Akui Palestina: Langkah Bersejarah di Tengah Perang Gaza',
                'content' => 'Dalam perkembangan terbaru konflik Timur Tengah, empat negara Barat secara resmi mengakui kedaulatan Palestina. Langkah ini dianggap sebagai terobosan diplomatik yang signifikan di tengah eskalasi konflik Gaza yang terus berlangsung.',
                'excerpt' => 'Empat negara Barat secara resmi mengakui kedaulatan Palestina dalam langkah diplomatik bersejarah.',
                'is_featured' => true,
                'display_priority' => 100,
                'status' => 'published',
                'published_at' => now()->subHours(1),
            ],
            [
                'title' => 'Balasan Erick Thohir ke Presiden FIFA: Indonesia Siap Jadi Tuan Rumah Piala Dunia U-20',
                'content' => 'Menteri BUMN Erick Thohir memberikan respons tegas kepada Presiden FIFA terkait kemungkinan Indonesia menjadi tuan rumah Piala Dunia U-20. Pernyataan ini muncul setelah berbagai spekulasi mengenai kesiapan infrastruktur sepak bola Indonesia.',
                'excerpt' => 'Erick Thohir merespons Presiden FIFA tentang kemungkinan Indonesia jadi tuan rumah Piala Dunia U-20.',
                'is_featured' => true,
                'display_priority' => 90,
                'status' => 'published',
                'published_at' => now()->subHours(2),
            ],
            [
                'title' => 'Chelsea Tak Dapat Sponsor Lagi, Petinggi Klubnya Mundur',
                'content' => 'Klub sepak bola Chelsea menghadapi krisis setelah kehilangan sponsor utama dan mundurnya beberapa petinggi klub. Situasi ini menambah rumit kondisi finansial yang sudah tidak stabil sejak pergantian kepemilikan.',
                'excerpt' => 'Chelsea menghadapi krisis dengan kehilangan sponsor utama dan mundurnya petinggi klub.',
                'is_featured' => true,
                'display_priority' => 85,
                'status' => 'published',
                'published_at' => now()->subHours(3),
            ],
            [
                'title' => 'Presiden Jokowi Resmikan Jembatan Terpanjang di Indonesia',
                'content' => 'Presiden Joko Widodo meresmikan jembatan terpanjang di Indonesia yang menghubungkan dua pulau besar. Proyek infrastruktur strategis ini diharapkan dapat meningkatkan konektivitas dan pertumbuhan ekonomi daerah.',
                'excerpt' => 'Jokowi resmikan jembatan terpanjang Indonesia untuk tingkatkan konektivitas antar pulau.',
                'is_featured' => true,
                'display_priority' => 80,
                'status' => 'published',
                'published_at' => now()->subHours(4),
            ],

            // Other Articles (will appear in LAINNYA section)
            [
                'title' => 'Harga BBM Naik, Ini Dampaknya Terhadap Ekonomi Rakyat',
                'content' => 'Kenaikan harga bahan bakar minyak (BBM) memberikan dampak signifikan terhadap daya beli masyarakat. Ekonom memprediksi akan terjadi inflasi yang perlu diwaspadai pemerintah.',
                'excerpt' => 'Kenaikan BBM berdampak signifikan pada daya beli masyarakat dan potensi inflasi.',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subHours(5),
            ],
            [
                'title' => 'Teknologi AI Terbaru Dikembangkan Startup Indonesia',
                'content' => 'Startup teknologi Indonesia berhasil mengembangkan kecerdasan buatan (AI) terbaru yang dapat membantu sektor pendidikan. Inovasi ini mendapat apresiasi dari komunitas teknologi internasional.',
                'excerpt' => 'Startup Indonesia kembangkan AI terbaru untuk sektor pendidikan.',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subHours(6),
            ],
            [
                'title' => 'Festival Budaya Yogyakarta Menarik Wisatawan Mancanegara',
                'content' => 'Festival budaya tahunan di Yogyakarta berhasil menarik ribuan wisatawan mancanegara. Event ini menampilkan berbagai pertunjukan seni tradisional dan kuliner khas Jogja.',
                'excerpt' => 'Festival budaya Yogyakarta tarik ribuan wisatawan mancanegara.',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subHours(7),
            ],
            [
                'title' => 'Mahasiswa UGM Raih Juara Kompetisi Robotika Internasional',
                'content' => 'Tim robotika Universitas Gadjah Mada berhasil meraih juara pertama dalam kompetisi robotika internasional. Prestasi ini membanggakan dunia pendidikan Indonesia.',
                'excerpt' => 'Tim UGM juara pertama kompetisi robotika internasional.',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subHours(8),
            ],
            [
                'title' => 'Pasar Tradisional Malioboro Direnovasi, Pedagang Dapat Fasilitas Baru',
                'content' => 'Renovasi pasar tradisional di kawasan Malioboro memberikan fasilitas baru untuk para pedagang. Pembenahan ini diharapkan dapat meningkatkan kenyamanan pembeli dan penjual.',
                'excerpt' => 'Renovasi pasar Malioboro berikan fasilitas baru untuk pedagang.',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subHours(9),
            ],
            [
                'title' => 'Penemuan Situs Bersejarah Baru di Candi Borobudur',
                'content' => 'Arkeolog menemukan situs bersejarah baru di area sekitar Candi Borobudur. Penemuan ini diperkirakan dapat memberikan informasi tambahan tentang peradaban masa lalu.',
                'excerpt' => 'Arkeolog temukan situs bersejarah baru di sekitar Borobudur.',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subHours(10),
            ],
            [
                'title' => 'Program Beasiswa Gratis untuk Anak Kurang Mampu Diluncurkan',
                'content' => 'Pemerintah daerah meluncurkan program beasiswa gratis untuk anak-anak dari keluarga kurang mampu. Program ini mencakup biaya pendidikan dari SD hingga perguruan tinggi.',
                'excerpt' => 'Pemda luncurkan beasiswa gratis untuk anak kurang mampu.',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subHours(11),
            ],
            [
                'title' => 'Kampus UNY Terapkan Sistem Pembelajaran Hybrid',
                'content' => 'Universitas Negeri Yogyakarta menerapkan sistem pembelajaran hybrid yang mengombinasikan kuliah online dan offline. Sistem ini memberikan fleksibilitas lebih bagi mahasiswa.',
                'excerpt' => 'UNY terapkan sistem pembelajaran hybrid untuk fleksibilitas mahasiswa.',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subHours(12),
            ],
            [
                'title' => 'Produk UMKM Yogyakarta Mulai Merambah Pasar Ekspor',
                'content' => 'Usaha Mikro Kecil dan Menengah (UMKM) di Yogyakarta mulai merambah pasar ekspor dengan bantuan program pemerintah. Produk kerajinan dan makanan tradisional menjadi andalan utama.',
                'excerpt' => 'UMKM Yogyakarta merambah pasar ekspor dengan produk kerajinan.',
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subHours(13),
            ]
        ];

        foreach ($articles as $articleData) {
            $category = $categories->random();
            
            Article::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => $articleData['title'],
                'slug' => Str::slug($articleData['title']),
                'content' => $articleData['content'],
                'excerpt' => $articleData['excerpt'],
                'featured_image_url' => null, // Will use placeholder
                'status' => $articleData['status'],
                'published_at' => $articleData['published_at'],
                'is_featured' => $articleData['is_featured'] ?? false,
                'is_popular' => false,
                'is_trending' => false,
                'display_priority' => $articleData['display_priority'] ?? 0,
                'views_count' => rand(10, 1000),
            ]);
        }

        $this->command->info('Articles seeded successfully!');
    }
}
