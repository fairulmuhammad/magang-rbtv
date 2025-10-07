<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kabar Jogja - Portal Berita Terpercaya</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Portal berita terkini Jogja - Politik, Ekonomi, Olahraga, dan Lifestyle">
    <meta name="keywords" content="berita jogja, news, rbtv, kabar jogja, portal berita">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'navy': '#1e3a8a',
                        'gold': '#d97706'
                    }
                }
            }
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <div class="flex overflow-hidden flex-col bg-white">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="container mx-auto px-4 py-4">
                <div class="flex justify-between items-center">
                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <h1 class="text-3xl font-bold text-gray-900">Kabar Jogja</h1>
                    </div>

                    <!-- Search Bar -->
                    <div class="flex-1 max-w-md mx-8">
                        <form action="{{ route('search') }}" method="GET" class="flex">
                            <input type="text" name="q" placeholder="Cari berita" class="flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="submit" class="px-4 py-2 bg-amber-400 text-white rounded-r-lg hover:bg-amber-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- Login Button -->
                    <div class="flex-shrink-0">
                        <button class="px-6 py-2 bg-yellow-600 text-white font-bold rounded-lg hover:bg-yellow-700 transition-colors">
                            Login
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Navigation Categories -->
        <nav class="bg-gradient-to-r from-blue-600 to-yellow-500">
            <div class="container mx-auto px-4">
                <div class="flex justify-center items-center space-x-1 py-3 overflow-x-auto">
                    @if($categories->count() > 0)
                        @foreach($categories->take(7) as $category)
                        <a href="{{ route('category.show', $category->slug) }}" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            {{ $category->name }}
                        </a>
                        @endforeach
                    @else
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Politik
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Hukum
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Ekonomi
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Lingkungan
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Olahraga
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Info Publik
                        </a>
                        <a href="#" class="px-4 py-2 text-white font-medium text-sm uppercase tracking-wide hover:bg-white hover:bg-opacity-20 transition-colors rounded whitespace-nowrap">
                            Lifestyle
                        </a>
                    @endif
                </div>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column - Main Content -->
                <section class="lg:col-span-2">
                    <div class="flex flex-col w-full max-md:mt-5 max-md:max-w-full">
                        <!-- Featured Article -->
                        @if($featuredArticles->count() > 0)
                            @php $mainArticle = $featuredArticles->first() @endphp
                            <article class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-lg">
                                <a href="{{ route('article.show', $mainArticle->slug) }}" class="block">
                                    @if($mainArticle->featured_image_url)
                                        <img src="{{ $mainArticle->featured_image_url }}" class="w-full h-80 object-cover" alt="{{ $mainArticle->title }}" onerror="this.src='{{ $mainArticle->image_placeholder }}'; this.onerror=null;">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1541872705-1f73c6400ec9?w=800&h=400&fit=crop&crop=center" class="w-full h-80 object-cover" alt="Featured news">
                                    @endif
                                    <!-- Overlay -->
                                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/80 to-transparent p-6">
                                        <div class="text-white">
                                            <h2 class="text-2xl font-bold mb-2 leading-tight">
                                                {{ $mainArticle->title }}
                                            </h2>
                                            <p class="text-sm opacity-90">
                                                {{ $mainArticle->category->name ?? 'Politik' }} | {{ $mainArticle->published_at ? $mainArticle->published_at->diffForHumans() : '7 menit yang lalu' }}
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </article>
                        @else
                            <article class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-lg">
                                <img src="https://images.unsplash.com/photo-1541872705-1f73c6400ec9?w=800&h=400&fit=crop&crop=center" class="w-full h-80 object-cover" alt="Featured news">
                                <!-- Overlay -->
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/80 to-transparent p-6">
                                    <div class="text-white">
                                        <h2 class="text-2xl font-bold mb-2 leading-tight">
                                            4 Negara Barat Akui Palestina: Langkah Bersejarah di Tengah Perang Gaza
                                        </h2>
                                        <p class="text-sm opacity-90">
                                            Politik | 7 menit yang lalu
                                        </p>
                                    </div>
                                </div>
                            </article>
                        @endif

                        <!-- Related News Section -->
                        <section class="mb-6 bg-gradient-to-r from-blue-600 to-yellow-500 rounded-lg">
                            <div class="p-6 text-white">
                                <h3 class="text-lg font-bold mb-4 border-b border-white/30 pb-2">
                                    Berita Terkait
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @if($featuredArticles->count() > 1)
                                        @foreach($featuredArticles->skip(1)->take(2) as $related)
                                            <a href="{{ route('article.show', $related->slug) }}" class="block hover:bg-white/10 p-3 rounded transition-colors">
                                                <h4 class="font-medium text-sm leading-tight">
                                                    {{ Str::limit($related->title, 80) }}
                                                </h4>
                                            </a>
                                        @endforeach
                                    @else
                                        <a href="#" class="block hover:bg-white/10 p-3 rounded transition-colors">
                                            <h4 class="font-medium text-sm leading-tight">
                                                Balasan Erick Thohir ke Presiden FIFA
                                            </h4>
                                        </a>
                                        <a href="#" class="block hover:bg-white/10 p-3 rounded transition-colors">
                                            <h4 class="font-medium text-sm leading-tight">
                                                Chelsea Tak Dapat Sponsor Lagi, Petinggi Klubnya Mundur
                                            </h4>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </section>

                        <!-- Latest News Section -->
                        <section class="mb-8">
                            <div class="flex items-center mb-6">
                                <h2 class="bg-blue-600 text-white px-4 py-2 text-lg font-bold rounded">TERBARU</h2>
                            </div>
                            
                            <div class="space-y-4">
                                @if($featuredArticles->count() > 1)
                                    @foreach($featuredArticles->skip(1)->take(4) as $article)
                                    <article class="flex items-start space-x-4 bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                                        <div class="flex-shrink-0">
                                            @if($article->featured_image_url)
                                            <img src="{{ $article->featured_image_url }}"
                                                 alt="{{ $article->title }}"
                                                 loading="lazy"
                                                 class="w-24 h-20 object-cover rounded border border-gray-200">
                                            @else
                                            <div class="w-24 h-20 bg-gray-200 flex items-center justify-center rounded border border-gray-200">
                                                <span class="text-gray-400 text-xs">No Image</span>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <div class="mb-1">
                                                <span class="text-xs text-blue-600 font-semibold uppercase">{{ $article->category->name ?? 'Politik' }}</span>
                                            </div>
                                            <h3 class="font-bold text-gray-900 leading-tight mb-2 hover:text-blue-600 cursor-pointer">
                                                <a href="{{ route('article.show', $article->slug) }}">
                                                    {{ $article->title }}
                                                </a>
                                            </h3>
                                            <div class="text-xs text-gray-500">
                                                {{ $article->published_at ? $article->published_at->format('d M Y, H:i') : '18 September 2025, 13:59' }} WIB
                                            </div>
                                        </div>
                                    </article>
                                    @endforeach
                                @else
                                    @for($i = 0; $i < 4; $i++)
                                    <article class="flex items-start space-x-4 bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                                        <div class="flex-shrink-0">
                                            <img src="https://images.unsplash.com/photo-{{ 1586339949916 + $i * 100 }}?w=150&h=100&fit=crop"
                                                 alt="News article"
                                                 class="w-24 h-20 object-cover rounded">
                                        </div>
                                        <div class="flex-1">
                                            <div class="mb-1">
                                                <span class="text-xs text-blue-600 font-semibold uppercase">POLITIK</span>
                                            </div>
                                            <h3 class="font-bold text-gray-900 leading-tight mb-2 hover:text-blue-600 cursor-pointer">
                                                Komposisi Anggota Partai Politik di Kabinet Prabowo Usai Reshuffle 17 September
                                            </h3>
                                            <div class="text-xs text-gray-500">
                                                18 September 2025, 1{{ $i + 3 }}:{{ 49 - ($i * 6) }} WIB
                                            </div>
                                        </div>
                                    </article>
                                    @endfor
                                @endif
                            </div>
                            
                            <div class="text-center mt-6">
                                <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                            </div>
                        </section>

                    </div>
                </section>

                <!-- Right Column - Sidebar -->
                <aside class="lg:col-span-1" aria-label="Sidebar content">
                    <!-- Ad Banner -->
                    <div class="mb-6 bg-gray-200 h-40 flex items-center justify-center rounded-lg">
                        <span class="text-gray-500">Ad Banner</span>
                    </div>

                    <!-- Popular News Section -->
                    <div class="bg-white rounded-lg shadow-sm mb-6">
                        <div class="bg-blue-600 text-white px-4 py-2 font-bold rounded-t-lg">TERPOPULER</div>
                        <div class="p-4">
                            <div class="space-y-4">
                                @if($popularArticles->count() > 0)
                                    @foreach($popularArticles as $index => $popular)
                                    <div class="flex items-start space-x-3 pb-3 border-b border-gray-100 last:border-b-0">
                                        <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                            {{ $index + 1 }}
                                        </span>
                                        <div class="flex-1">
                                            <a href="{{ route('article.show', $popular->slug) }}" class="block">
                                                <h4 class="text-sm font-semibold text-gray-800 leading-tight hover:text-blue-600 transition-colors">
                                                    {{ Str::limit($popular->title, 80) }}
                                                </h4>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $popular->category->name ?? 'Berita' }} • {{ $popular->published_at ? $popular->published_at->format('d M Y') : now()->format('d M Y') }}
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-8 text-gray-500">
                                        <p>Belum ada artikel populer</p>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="text-center mt-4 pt-4 border-t">
                                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                            </div>
                        </div>
                    </div>

                    <!-- Related Section -->
                    <div class="bg-white rounded-lg shadow-sm">
                        <div class="bg-blue-600 text-white px-4 py-2 font-bold rounded-t-lg">TERKAIT</div>
                        <div class="p-4">
                            <div class="space-y-4">
                                @if($latestArticles->count() > 0)
                                    @foreach($latestArticles as $index => $related)
                                    <div class="flex items-start space-x-3 pb-3 border-b border-gray-100 last:border-b-0">
                                        <span class="flex-shrink-0 w-6 h-6 bg-yellow-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                            {{ $index + 1 }}
                                        </span>
                                        <div class="flex-1">
                                            <a href="{{ route('article.show', $related->slug) }}" class="block">
                                                <h4 class="text-sm font-semibold text-gray-800 leading-tight hover:text-blue-600 transition-colors">
                                                    {{ Str::limit($related->title, 80) }}
                                                </h4>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $related->category->name ?? 'Berita' }} • {{ $related->published_at ? $related->published_at->format('d M Y') : now()->format('d M Y') }}
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-8 text-gray-500">
                                        <p>Belum ada artikel terkait</p>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="text-center mt-4 pt-4 border-t">
                                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </main>

        <!-- Middle Ad Banner -->
        <div class="flex overflow-hidden flex-col justify-center items-center self-center px-16 py-20 mt-16 max-w-full text-sm underline bg-gray-200 rounded-lg text-neutral-400 w-[874px] max-md:px-5 max-md:mt-10">
            <div>Ad Banner</div>
        </div>

        <!-- Middle Ad Banner -->
        <div class="container mx-auto px-4 my-12">
            <div class="bg-gray-200 h-32 flex items-center justify-center rounded-lg">
                <span class="text-gray-500 text-lg">Ad Banner</span>
            </div>
        </div>

        <!-- Other News Section -->
        <section class="container mx-auto px-4 mb-12">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Left Column - Other News Grid -->
                <div class="lg:col-span-3">
                    <div class="flex items-center mb-6">
                        <h2 class="bg-blue-600 text-white px-4 py-2 text-lg font-bold rounded">LAINNYA</h2>
                    </div>

                    <!-- News Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @if($featuredArticles->count() > 3)
                            @foreach($featuredArticles->skip(3)->take(9) as $otherArticle)
                            <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                                <a href="{{ route('article.show', $otherArticle->slug) }}" class="block">
                                    @if($otherArticle->featured_image_url)
                                        <img src="{{ $otherArticle->featured_image_url }}"
                                             alt="{{ $otherArticle->title }}"
                                             loading="lazy"
                                             onerror="this.src='{{ $otherArticle->image_placeholder }}'; this.onerror=null;"
                                             class="w-full h-48 object-cover">
                                    @else
                                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                            <span class="text-gray-400 text-sm">{{ $otherArticle->category->name ?? 'Berita' }}</span>
                                        </div>
                                    @endif
                                    <div class="p-4">
                                        <div class="mb-1">
                                            <span class="text-xs text-blue-600 font-semibold uppercase">{{ $otherArticle->category->name ?? 'Berita' }}</span>
                                        </div>
                                        <h3 class="font-bold text-sm text-gray-900 leading-tight mb-2 hover:text-blue-600 transition-colors">
                                            {{ Str::limit($otherArticle->title, 60) }}
                                        </h3>
                                        <div class="text-xs text-gray-500">
                                            {{ $otherArticle->published_at ? $otherArticle->published_at->format('d M Y, H:i') : now()->format('d M Y, H:i') }} WIB
                                        </div>
                                    </div>
                                </a>
                            </article>
                            @endforeach
                        @else
                            <div class="col-span-3 text-center py-12 text-gray-500">
                                <p>Belum ada artikel lainnya untuk ditampilkan</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="text-center mt-6">
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                    </div>
                </div>

                <!-- Right Column - Additional Related News -->
                <aside class="lg:col-span-1" aria-label="Additional related news">
                    <div class="bg-white rounded-lg shadow-sm">
                        <div class="bg-blue-600 text-white px-4 py-2 font-bold rounded-t-lg">TRENDING</div>
                        <div class="p-4">
                            <div class="space-y-4">
                                @if($popularArticles->count() > 0)
                                    @foreach($popularArticles as $index => $trending)
                                    <div class="flex items-start space-x-3 pb-3 border-b border-gray-100 last:border-b-0">
                                        <span class="flex-shrink-0 w-6 h-6 bg-red-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                            {{ $index + 1 }}
                                        </span>
                                        <div class="flex-1">
                                            <a href="{{ route('article.show', $trending->slug) }}" class="block">
                                                <h4 class="text-sm font-semibold text-gray-800 leading-tight hover:text-blue-600 transition-colors">
                                                    {{ Str::limit($trending->title, 70) }}
                                                </h4>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $trending->published_at ? $trending->published_at->diffForHumans() : '1 jam lalu' }}
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-8 text-gray-500">
                                        <p>Belum ada artikel trending</p>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="text-center mt-4 pt-4 border-t">
                                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-800 py-12 mt-12">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Logo Section -->
                    <div class="md:col-span-1">
                        <div class="flex items-center space-x-2 mb-4">
                            <img src="{{ asset('images/logo-footer.png') }}" alt="RBTV Logo" class="h-12 w-auto" />
                        </div>
                        <p class="text-gray-300 text-sm mb-4">Portal berita terpercaya Yogyakarta</p>
                        <div class="text-xs text-gray-400">
                            <p>© 2025 Kabar Jogja</p>
                            <p>PT Reksa Birama Televisi</p>
                            <p>All Rights Reserved.</p>
                        </div>
                    </div>

                    <!-- Navigation Links -->
                    <div class="md:col-span-2">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h4 class="text-white font-semibold mb-4">Tentang Kami</h4>
                                <ul class="space-y-2">
                                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors text-sm">Profil Perusahaan</a></li>
                                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors text-sm">Visi & Misi</a></li>
                                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors text-sm">Tim Redaksi</a></li>
                                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors text-sm">Karir</a></li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold mb-4">Layanan</h4>
                                <ul class="space-y-2">
                                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors text-sm">Siaran TV</a></li>
                                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors text-sm">Live Streaming</a></li>
                                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors text-sm">Program Acara</a></li>
                                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition-colors text-sm">Kontak Redaksi</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="md:col-span-1">
                        <h4 class="text-white font-semibold mb-4">Ikuti Kami</h4>
                        <div class="flex space-x-3 mb-4">
                            <a href="#" class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-red-600 rounded-lg flex items-center justify-center hover:bg-red-700 transition-colors">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-pink-600 rounded-lg flex items-center justify-center hover:bg-pink-700 transition-colors">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.263.098.119.112.225.085.347-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.746-1.378l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.624 0 11.99-5.367 11.99-11.989C24.007 5.367 18.641.001.017.001z"/>
                                </svg>
                            </a>
                        </div>
                        <div class="text-gray-400 text-sm">
                            <p class="mb-1">Email: info@rbtv.com</p>
                            <p>Phone: (0274) 123-4567</p>
                        </div>
                    </div>
                </div>

                <!-- Bottom Border -->
                <div class="border-t border-gray-700 mt-8 pt-6">
                    <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
                        <p>© 2025 PT Reksa Birama Televisi. Seluruh hak cipta dilindungi undang-undang.</p>
                        <div class="flex space-x-4 mt-2 md:mt-0">
                            <a href="#" class="hover:text-blue-400 transition-colors">Kebijakan Privasi</a>
                            <a href="#" class="hover:text-blue-400 transition-colors">Syarat & Ketentuan</a>
                            <a href="#" class="hover:text-blue-400 transition-colors">Sitemap</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Search Suggestions JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="q"]');
            const searchForm = searchInput?.closest('form');
            let searchTimeout;
            let suggestionsContainer;

            if (!searchInput) return;

            // Create suggestions container
            function createSuggestionsContainer() {
                if (suggestionsContainer) return;
                
                suggestionsContainer = document.createElement('div');
                suggestionsContainer.className = 'absolute top-full left-0 right-0 bg-white border border-gray-300 rounded-b-lg shadow-lg z-50 max-h-64 overflow-y-auto hidden';
                suggestionsContainer.style.marginTop = '-1px';
                
                const inputContainer = searchInput.parentElement;
                inputContainer.style.position = 'relative';
                inputContainer.appendChild(suggestionsContainer);
            }

            // Show suggestions
            function showSuggestions(data) {
                if (!suggestionsContainer) createSuggestionsContainer();
                
                suggestionsContainer.innerHTML = '';
                
                if (data.articles.length === 0 && data.categories.length === 0) {
                    suggestionsContainer.classList.add('hidden');
                    return;
                }

                // Add articles
                if (data.articles.length > 0) {
                    const articlesHeader = document.createElement('div');
                    articlesHeader.className = 'px-4 py-2 text-xs font-semibold text-gray-500 bg-gray-50 border-b';
                    articlesHeader.textContent = 'Artikel';
                    suggestionsContainer.appendChild(articlesHeader);

                    data.articles.forEach(article => {
                        const item = document.createElement('a');
                        item.href = `/article/${article.slug}`;
                        item.className = 'block px-4 py-3 hover:bg-blue-50 border-b border-gray-100 last:border-b-0';
                        item.innerHTML = `
                            <div class="text-sm font-medium text-gray-900">${article.title}</div>
                        `;
                        suggestionsContainer.appendChild(item);
                    });
                }

                // Add categories
                if (data.categories.length > 0) {
                    const categoriesHeader = document.createElement('div');
                    categoriesHeader.className = 'px-4 py-2 text-xs font-semibold text-gray-500 bg-gray-50 border-b';
                    categoriesHeader.textContent = 'Kategori';
                    suggestionsContainer.appendChild(categoriesHeader);

                    data.categories.forEach(category => {
                        const item = document.createElement('a');
                        item.href = `/category/${category.slug}`;
                        item.className = 'block px-4 py-3 hover:bg-blue-50 border-b border-gray-100 last:border-b-0';
                        item.innerHTML = `
                            <div class="text-sm font-medium text-blue-600">Kategori: ${category.name}</div>
                        `;
                        suggestionsContainer.appendChild(item);
                    });
                }

                suggestionsContainer.classList.remove('hidden');
            }

            // Hide suggestions
            function hideSuggestions() {
                if (suggestionsContainer) {
                    suggestionsContainer.classList.add('hidden');
                }
            }

            // Fetch suggestions
            function fetchSuggestions(query) {
                if (query.length < 2) {
                    hideSuggestions();
                    return;
                }

                fetch(`/api/search-suggestions?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => showSuggestions(data))
                    .catch(() => hideSuggestions());
            }

            // Search input event listeners
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                
                if (query.length >= 2) {
                    searchTimeout = setTimeout(() => fetchSuggestions(query), 300);
                } else {
                    hideSuggestions();
                }
            });

            searchInput.addEventListener('focus', function() {
                const query = this.value.trim();
                if (query.length >= 2) {
                    fetchSuggestions(query);
                }
            });

            // Hide suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchForm.contains(e.target)) {
                    hideSuggestions();
                }
            });

            // Keyboard navigation
            searchInput.addEventListener('keydown', function(e) {
                if (!suggestionsContainer || suggestionsContainer.classList.contains('hidden')) return;
                
                const items = suggestionsContainer.querySelectorAll('a');
                let currentIndex = -1;
                
                items.forEach((item, index) => {
                    if (item.classList.contains('bg-blue-100')) {
                        currentIndex = index;
                        item.classList.remove('bg-blue-100');
                    }
                });

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    currentIndex = currentIndex < items.length - 1 ? currentIndex + 1 : 0;
                    items[currentIndex].classList.add('bg-blue-100');
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    currentIndex = currentIndex > 0 ? currentIndex - 1 : items.length - 1;
                    items[currentIndex].classList.add('bg-blue-100');
                } else if (e.key === 'Enter' && currentIndex >= 0) {
                    e.preventDefault();
                    items[currentIndex].click();
                } else if (e.key === 'Escape') {
                    hideSuggestions();
                    searchInput.blur();
                }
            });
        });
    </script>
</body>
</html>

</body>
</html>