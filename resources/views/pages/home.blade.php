<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
                        'navy': '#3b82f6',
                        'gold': '#f59e0b',
                        'primary-blue': '#4f46e5'
                    }
                }
            }
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Header with Blue Background -->
    <header class="bg-white text-blue">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold">Kabar Jogja</h1>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 max-w-md mx-8">
                    <form action="{{ route('search') }}" method="GET" class="flex">
                        <input type="text" name="q" placeholder="Cari berita" 
                               class="flex-1 px-4 py-2 text-gray-900 rounded-l-lg border-0 focus:outline-none focus:ring-2 focus:ring-gold">
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-r-lg transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Login Button -->
                <div>
                    <a href="{{ route('filament.admin.auth.login') }}" 
                       class="px-6 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg font-medium transition-colors">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation Bar -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-center items-center">
                <!-- Desktop Navigation -->
                <div class="hidden md:flex space-x-8 py-3">
                    @if($categories->count() > 0)
                        @foreach($categories->take(6) as $category)
                            <a href="{{ route('category.show', $category->slug) }}" 
                               class="text-white hover:text-gold font-medium transition-colors px-4 py-2 rounded">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    @else
                        <a href="#" class="text-white hover:text-gold font-medium transition-colors px-4 py-2 rounded">Politik</a>
                        <a href="#" class="text-white hover:text-gold font-medium transition-colors px-4 py-2 rounded">Hukum</a>
                        <a href="#" class="text-white hover:text-gold font-medium transition-colors px-4 py-2 rounded">Ekonomi</a>
                        <a href="#" class="text-white hover:text-gold font-medium transition-colors px-4 py-2 rounded">Lingkungan</a>
                        <a href="#" class="text-white hover:text-gold font-medium transition-colors px-4 py-2 rounded">Olahraga</a>
                        <a href="#" class="text-white hover:text-gold font-medium transition-colors px-4 py-2 rounded">Info Publik</a>
                        <a href="#" class="text-white hover:text-gold font-medium transition-colors px-4 py-2 rounded">Lifestyle</a>
                    @endif
                </div>
                
                <!-- Mobile Navigation Toggle -->
                <div class="md:hidden flex justify-center py-3">
                    <button id="mobile-nav-toggle" class="text-white hover:text-gold font-medium">
                        <span class="mr-2">Menu</span>
                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Mobile Navigation Menu -->
                <div id="mobile-nav-menu" class="hidden md:hidden pb-3">
                    <div class="flex flex-col space-y-2 px-4">
                        @if($categories->count() > 0)
                            @foreach($categories->take(6) as $category)
                                <a href="{{ route('category.show', $category->slug) }}" 
                                   class="text-white hover:text-gold font-medium transition-colors py-2">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        @else
                            <a href="#" class="text-white hover:text-gold font-medium transition-colors py-2">Politik</a>
                            <a href="#" class="text-white hover:text-gold font-medium transition-colors py-2">Hukum</a>
                            <a href="#" class="text-white hover:text-gold font-medium transition-colors py-2">Ekonomi</a>
                            <a href="#" class="text-white hover:text-gold font-medium transition-colors py-2">Lingkungan</a>
                            <a href="#" class="text-white hover:text-gold font-medium transition-colors py-2">Olahraga</a>
                            <a href="#" class="text-white hover:text-gold font-medium transition-colors py-2">Info Publik</a>
                            <a href="#" class="text-white hover:text-gold font-medium transition-colors py-2">Lifestyle</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-6">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Featured Article (Left Column - spans 3 columns) -->
            <div class="lg:col-span-3">
                @if($featuredArticles->count() > 0)
                    @php $mainArticle = $featuredArticles->first() @endphp
                    <article class="relative mb-6 rounded-lg overflow-hidden shadow-lg group">
                        <a href="{{ route('article.show', $mainArticle->slug) }}" class="block">
                            @if($mainArticle->featured_image_url)
                                <img src="{{ $mainArticle->featured_image_url }}" 
                                     class="w-full h-96 object-cover transition-transform duration-300 group-hover:scale-105" 
                                     alt="{{ $mainArticle->title }}">
                            @else
                                <img src="https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?w=800&h=400&fit=crop&crop=center" 
                                     class="w-full h-96 object-cover transition-transform duration-300 group-hover:scale-105" 
                                     alt="Featured news">
                            @endif
                            
                            <!-- Voting Results Box (top right overlay) -->
                            <!-- <div class="absolute top-4 right-4 bg-black/80 text-white p-3 rounded-lg text-xs">
                                <div class="text-center">
                                    <div class="text-gold font-bold text-sm mb-1">Voting Result</div>
                                    <div class="space-y-1">
                                        <div class="flex justify-between"><span>JN PHYSIQ</span><span class="text-gold">142</span></div>
                                        <div class="flex justify-between"><span>ANAVAR</span><span class="text-gold">70</span></div>
                                        <div class="flex justify-between"><span>ABSTENTION</span><span class="text-gold">12</span></div>
                                    </div>
                                </div>
                            </div> -->
                            
                            <!-- Main Article Overlay -->
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/90 to-transparent p-6">
                                <div class="text-white">
                                    <div class="bg-blue-600 text-white px-3 py-1 text-xs font-bold mb-3 inline-block rounded">
                                        Berita Terkini
                                    </div>
                                    <h1 class="text-3xl font-bold mb-3 leading-tight">
                                        {{ $mainArticle->title ?? '4 Negara Barat Akui Palestina: Langkah Bersejarah di Tengah Perang Gaza' }}
                                    </h1>
                                    <p class="text-sm opacity-90 mb-4">
                                        {{ $mainArticle->category->name ?? 'Politik' }} • {{ $mainArticle->published_at ? $mainArticle->published_at->diffForHumans() : '7 menit yang lalu' }}
                                    </p>
                                    
                                    <!-- Sub Articles -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                        @if($featuredArticles->count() > 1)
                                            @foreach($featuredArticles->skip(1)->take(2) as $subArticle)
                                                <div class="text-sm">
                                                    <h3 class="font-medium hover:text-gold transition-colors">
                                                        {{ Str::limit($subArticle->title, 60) }}
                                                    </h3>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="text-sm">
                                                <h3 class="font-medium hover:text-gold transition-colors">
                                                    Balasan Erick Thohir ke Presiden FIFA
                                                </h3>
                                            </div>
                                            <div class="text-sm">
                                                <h3 class="font-medium hover:text-gold transition-colors">
                                                    Chelsea Tak Dapat Sponsor Lagi, Petinggi Klubnya Mundur
                                                </h3>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    </article>
                @else
                    <article class="relative mb-6 rounded-lg overflow-hidden shadow-lg group">
                        <img src="https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?w=800&h=400&fit=crop&crop=center" 
                             class="w-full h-96 object-cover transition-transform duration-300 group-hover:scale-105" 
                             alt="Featured news">
                        
                        <!-- Voting Results Box (top right overlay) -->
                        <div class="absolute top-4 right-4 bg-black/80 text-white p-3 rounded-lg text-xs">
                            <div class="text-center">
                                <div class="text-gold font-bold text-sm mb-1">Voting Result</div>
                                <div class="space-y-1">
                                    <div class="flex justify-between"><span>JN PHYSIQ</span><span class="text-gold">142</span></div>
                                    <div class="flex justify-between"><span>ANAVAR</span><span class="text-gold">70</span></div>
                                    <div class="flex justify-between"><span>ABSTENTION</span><span class="text-gold">12</span></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Main Article Overlay -->
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/90 to-transparent p-6">
                            <div class="text-white">
                                <div class="bg-blue-600 text-white px-3 py-1 text-xs font-bold mb-3 inline-block rounded">
                                    Berita Terkini
                                </div>
                                <h1 class="text-3xl font-bold mb-3 leading-tight">
                                    4 Negara Barat Akui Palestina: Langkah Bersejarah di Tengah Perang Gaza
                                </h1>
                                <p class="text-sm opacity-90 mb-4">
                                    Politik • 7 menit yang lalu
                                </p>
                                
                                <!-- Sub Articles -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                    <div class="text-sm">
                                        <h3 class="font-medium hover:text-gold transition-colors">
                                            Balasan Erick Thohir ke Presiden FIFA
                                        </h3>
                                    </div>
                                    <div class="text-sm">
                                        <h3 class="font-medium hover:text-gold transition-colors">
                                            Chelsea Tak Dapat Sponsor Lagi, Petinggi Klubnya Mundur
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endif



                <!-- Latest News Section (TERBARU) -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="bg-blue-600 text-white px-4 py-3 font-bold text-sm">
                        TERBARU
                    </div>
                    <div class="p-4 space-y-4">
                        @if($featuredArticles->count() > 1)
                            @foreach($featuredArticles->skip(1)->take(4) as $index => $article)
                            <article class="flex items-start space-x-3 pb-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                                <div class="flex-shrink-0">
                                    @if($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}"
                                         alt="{{ $article->title }}"
                                         loading="lazy"
                                         class="w-20 h-16 object-cover rounded">
                                    @else
                                    <div class="w-20 h-16 bg-gray-200 flex items-center justify-center rounded">
                                        <span class="text-gray-400 text-xs">No Image</span>
                                    </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="mb-1">
                                        <span class="text-xs text-blue-600 font-semibold uppercase">{{ $article->category->name ?? 'Politik' }}</span>
                                    </div>
                                    <h3 class="font-medium text-sm text-gray-900 leading-tight mb-2 hover:text-blue-600">
                                        <a href="{{ route('article.show', $article->slug) }}">
                                            {{ Str::limit($article->title, 80) }}
                                        </a>
                                    </h3>
                                    <div class="text-xs text-gray-500">
                                        {{ $article->published_at ? $article->published_at->format('d M Y, H:i') : '18 September 2023, 13:59' }} WIB
                                    </div>
                                </div>
                            </article>
                            @endforeach
                        @else
                            @for($i = 0; $i < 4; $i++)
                            <article class="flex items-start space-x-3 pb-4 {{ $i < 3 ? 'border-b border-gray-100' : '' }}">
                                <div class="flex-shrink-0">
                                    <img src="https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?w=80&h=60&fit=crop"
                                         alt="News article"
                                         class="w-20 h-16 object-cover rounded">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="mb-1">
                                        <span class="text-xs text-blue-600 font-semibold uppercase">Politik</span>
                                    </div>
                                    <h3 class="font-medium text-sm text-gray-900 leading-tight mb-2 hover:text-blue-600">
                                        <a href="#">
                                            Komposisi Anggota Partai Politik di Kabinet Prabowo Usai Reshuffle 17 September
                                        </a>
                                    </h3>
                                    <div class="text-xs text-gray-500">
                                        18 September 2023, 13:59 WIB
                                    </div>
                                </div>
                            </article>
                            @endfor
                        @endif
                        
                        <div class="text-center pt-2">
                            <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar (Right Column) -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Ad Banner -->
                <div class="bg-gray-200 h-64 flex items-center justify-center text-gray-500 text-sm rounded-lg">
                    <x-ad-banner position="sidebar" />
                </div>

                <!-- Popular Articles (TERPOPULER) -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="bg-blue-600 text-white px-4 py-3 font-bold text-sm">
                        TERPOPULER
                    </div>
                    <div class="p-4 space-y-3">
                        @if($popularArticles && $popularArticles->count() > 0)
                            @foreach($popularArticles->take(5) as $index => $popular)
                            <div class="flex items-start space-x-3 pb-3 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                    {{ $index + 1 }}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 leading-tight hover:text-blue-600">
                                        <a href="{{ route('article.show', $popular->slug) }}">
                                            {{ Str::limit($popular->title, 80) }}
                                        </a>
                                    </h4>
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $popular->category->name ?? 'Politik' }} • {{ $popular->published_at ? $popular->published_at->format('d M Y') : '17 Sep 2023' }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            @for($i = 0; $i < 5; $i++)
                            <div class="flex items-start space-x-3 pb-3 {{ $i < 4 ? 'border-b border-gray-100' : '' }}">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                    {{ $i + 1 }}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 leading-tight hover:text-blue-600">
                                        <a href="#">
                                            Komposisi Anggota Partai Politik di Kabinet Prabowo Usai Reshuffle 17 September
                                        </a>
                                    </h4>
                                    <div class="text-xs text-gray-500 mt-1">
                                        Politik • 17 Sep 2023
                                    </div>
                                </div>
                            </div>
                            @endfor
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Middle Ad Banner -->
    <div class="max-w-7xl mx-auto px-4 my-8">
        <x-ad-banner position="inline_content" />
    </div>

    <!-- Other News Section (LAINNYA) -->
    <section class="max-w-7xl mx-auto px-4 mb-12">
        <div class="flex items-center mb-6">
            <h2 class="bg-blue-600 text-white px-4 py-3 text-lg font-bold">LAINNYA</h2>
        </div>

        <!-- News Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($otherArticles as $otherArticle)
                <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <a href="{{ route('article.show', $otherArticle->slug) }}" class="block">
                        @if($otherArticle->featured_image_url)
                            <img src="{{ $otherArticle->featured_image_url }}"
                                 alt="{{ $otherArticle->title }}"
                                 loading="lazy"
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400 text-sm">{{ $otherArticle->category->name ?? 'Berita' }}</span>
                            </div>
                        @endif
                        <div class="p-4">
                            <div class="mb-2">
                                <span class="text-xs text-blue-600 font-semibold uppercase">{{ $otherArticle->category->name ?? 'Berita' }}</span>
                            </div>
                            <h3 class="font-bold text-sm text-gray-900 leading-tight mb-2 hover:text-blue-600 transition-colors line-clamp-2">
                                {{ Str::limit($otherArticle->title, 70) }}
                            </h3>
                            <p class="text-xs text-gray-600 mb-2 line-clamp-2">
                                {{ Str::limit($otherArticle->excerpt, 80) }}
                            </p>
                            <div class="text-xs text-gray-500">
                                {{ $otherArticle->published_at ? $otherArticle->published_at->format('d M Y, H:i') : now()->format('d M Y, H:i') }} WIB
                            </div>
                        </div>
                    </a>
                </article>
            @empty
                <!-- Fallback when no other articles available -->
                @for($i = 0; $i < 9; $i++)
                <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <a href="#" class="block">
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400 text-sm">Belum Ada Berita</span>
                        </div>
                        <div class="p-4">
                            <div class="mb-2">
                                <span class="text-xs text-blue-600 font-semibold uppercase">Berita</span>
                            </div>
                            <h3 class="font-bold text-sm text-gray-900 leading-tight mb-2 hover:text-blue-600 transition-colors line-clamp-2">
                                Belum ada artikel tersedia
                            </h3>
                            <p class="text-xs text-gray-600 mb-2 line-clamp-2">
                                Silakan tambahkan artikel melalui admin panel
                            </p>
                            <div class="text-xs text-gray-500">
                                {{ now()->format('d M Y, H:i') }} WIB
                            </div>
                        </div>
                    </a>
                </article>
                @endfor
            @endforelse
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

            // Mobile Navigation Toggle
            const mobileNavToggle = document.getElementById('mobile-nav-toggle');
            const mobileNavMenu = document.getElementById('mobile-nav-menu');
            
            if (mobileNavToggle && mobileNavMenu) {
                mobileNavToggle.addEventListener('click', function() {
                    mobileNavMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>