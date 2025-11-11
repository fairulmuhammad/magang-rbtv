<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Article;
use App\Models\User;
use App\Models\Category;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $user = User::first();
        $categories = Category::all();
        
        if ($user && $categories->count() > 0) {
            $articles = [
                [
                    'title' => 'Festival Kesenian Yogyakarta 2025 Resmi Dibuka',
                    'content' => 'Festival Kesenian Yogyakarta (FKY) 2025 resmi dibuka dengan meriah di Taman Budaya Yogyakarta. Acara yang berlangsung selama dua minggu ini menampilkan berbagai pertunjukan seni tradisional dan kontemporer dari seniman lokal maupun internasional. Gubernur DIY turut hadir dalam pembukaan festival yang mengusung tema "Harmoni Budaya Nusantara" ini. Festival ini diharapkan dapat meningkatkan pariwisata budaya di Yogyakarta serta melestarikan nilai-nilai luhur budaya Indonesia.',
                    'category_id' => $categories->where('name', 'Budaya')->first()->id ?? $categories->first()->id,
                    'status' => 'published',
                    'published_at' => now()
                ],
                [
                    'title' => 'Pembangunan Jalan Tol Yogyakarta-Solo Mencapai 80 Persen',
                    'content' => 'Proyek pembangunan jalan tol Yogyakarta-Solo kini telah mencapai progress 80 persen. Jalan tol sepanjang 77 kilometer ini diharapkan dapat beroperasi pada tahun 2025 dan akan mempersingkat waktu tempuh antara Yogyakarta dan Solo menjadi hanya 45 menit. Pembangunan tol ini melibatkan investasi sebesar Rp 15 triliun dan akan meningkatkan konektivitas antara dua kota bersejarah tersebut.',
                    'category_id' => $categories->where('name', 'Ekonomi')->first()->id ?? $categories->first()->id,
                    'status' => 'published',
                    'published_at' => now()->subHour()
                ],
                [
                    'title' => 'Tim Persik Kediri Rekrut Pemain Muda Yogyakarta',
                    'content' => 'Tim sepak bola Persik Kediri mengumumkan perekrutan tiga pemain muda berbakat asal Yogyakarta untuk memperkuat skuad mereka di Liga 1. Ketiga pemain tersebut adalah lulusan akademi sepak bola terbaik di Yogyakarta yang telah menunjukkan performa impresif di kompetisi junior. Langkah ini diambil sebagai bagian dari strategi jangka panjang tim untuk mengembangkan talenta muda Indonesia.',
                    'category_id' => $categories->where('name', 'Olahraga')->first()->id ?? $categories->first()->id,
                    'status' => 'published',
                    'published_at' => now()->subHours(2)
                ],
                [
                    'title' => 'Universitas Gadjah Mada Luncurkan Program AI untuk Pertanian',
                    'content' => 'Universitas Gadjah Mada (UGM) meluncurkan program penelitian artificial intelligence (AI) untuk meningkatkan produktivitas pertanian di Indonesia. Program ini menggunakan teknologi machine learning untuk membantu petani dalam memprediksi cuaca, mengoptimalkan penggunaan pupuk, dan mendeteksi dini hama tanaman. Kolaborasi dengan berbagai startup teknologi diharapkan dapat menghasilkan solusi inovatif untuk tantangan pertanian modern.',
                    'category_id' => $categories->where('name', 'Teknologi')->first()->id ?? $categories->first()->id,
                    'status' => 'published',
                    'published_at' => now()->subHours(3)
                ]
            ];
            
            foreach ($articles as $articleData) {
                Article::create([
                    'user_id' => $user->id,
                    'category_id' => $articleData['category_id'],
                    'title' => $articleData['title'],
                    'slug' => \Illuminate\Support\Str::slug($articleData['title']),
                    'content' => $articleData['content'],
                    'status' => $articleData['status'],
                    'published_at' => $articleData['published_at']
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Article::truncate();
    }
};