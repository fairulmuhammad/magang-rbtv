<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $title ?? 'Kabar Jogja - Portal Berita RBTV Jogja')</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ $description ?? 'Portal berita terkini Jogja dan sekitarnya. Dapatkan informasi politik, olahraga, teknologi, budaya, ekonomi, dan kesehatan dari RBTV Jogja.' }}">
    <meta name="keywords" content="{{ $keywords ?? 'berita jogja, rbtv, portal berita, jogja news, yogyakarta' }}">
    
    @yield('meta')
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="{{ $title ?? 'Kabar Jogja - Portal Berita RBTV Jogja' }}">
    <meta property="og:description" content="{{ $description ?? 'Portal berita terkini Jogja dan sekitarnya' }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('images/logo-og.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- News Ticker -->
    @if(isset($showTicker) && $showTicker)
    <div class="bg-red-600 text-white py-2 px-4 overflow-hidden">
        <div class="flex items-center">
            <span class="bg-white text-red-600 px-3 py-1 text-sm font-bold mr-4 rounded">BREAKING</span>
            <div class="ticker-content whitespace-nowrap animate-scroll">
                <span id="ticker-text">{{ $tickerText ?? 'Portal Berita Kabar Jogja - Informasi Terkini Yogyakarta dan Sekitarnya' }}</span>
            </div>
        </div>
    </div>
    @endif

    <!-- Header Ads (Outside Sticky) -->
    <div class="bg-gray-100 py-2 border-b">
        <div class="container mx-auto px-4">
            <x-ad-banner position="header" />
        </div>
    </div>

    <!-- Header Navigation (Sticky) -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Kabar Jogja Logo" class="h-10 w-auto">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">KABAR JOGJA</h1>
                            <p class="text-sm text-gray-600">Portal Berita RBTV Jogja</p>
                        </div>
                    </a>
                </div>
                
                <!-- Navigation Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Home</a>
                    @foreach($categories as $category)
                        <a href="{{ route('category.show', $category->slug) }}" 
                           class="text-gray-700 hover:text-blue-600 font-medium transition-colors">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
                
                <!-- Search Icon -->
                <div class="flex items-center space-x-4">
                    <button id="search-toggle" class="text-gray-600 hover:text-blue-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-toggle" class="md:hidden text-gray-600 hover:text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4 border-t border-gray-200">
                <div class="flex flex-col space-y-4 pt-4">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Home</a>
                    @foreach($categories as $category)
                        <a href="{{ route('category.show', $category->slug) }}" 
                           class="text-gray-700 hover:text-blue-600 font-medium transition-colors">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>
            
            <!-- Search Bar -->
            <div id="search-bar" class="hidden mt-4 pt-4 border-t border-gray-200">
                <form action="{{ route('search') }}" method="GET" class="flex">
                    <input 
                        type="text" 
                        name="q" 
                        placeholder="Cari artikel..." 
                        value="{{ request('q') }}"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 transition-colors">
                        Cari
                    </button>
                </form>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    @hasSection('content')
        @yield('content')
    @else
        <main class="container mx-auto px-4 py-8">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Content Area -->
                <div class="flex-1">
                    {{ $slot ?? '' }}
                </div>
                
                <!-- Sidebar -->
                <aside class="lg:w-80">
                    <x-sidebar />
                </aside>
            </div>
        </main>
    @endif

    <!-- Footer Ads (Before Footer) -->
    <div class="bg-gray-100 py-4 border-t">
        <div class="container mx-auto px-4">
            <x-ad-banner position="footer" />
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Kabar Jogja</h3>
                    <p class="text-gray-400 mb-4">
                        Portal berita terpercaya untuk informasi terkini Yogyakarta dan sekitarnya. 
                        Menyajikan berita politik, olahraga, teknologi, budaya, ekonomi, dan kesehatan.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.263.098.119.112.225.085.347-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.746-1.378l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.624 0 11.99-5.367 11.99-11.989C24.007 5.367 18.641.001.017.001z.017 0z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Kategori</h3>
                    <ul class="space-y-2">
                        @foreach($categories->take(6) as $category)
                        <li>
                            <a href="{{ route('category.show', $category->slug) }}" 
                               class="text-gray-400 hover:text-white transition-colors">
                                {{ $category->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak</h3>
                    <div class="text-gray-400 space-y-2">
                        <p>RBTV Jogja</p>
                        <p>Jl. Malioboro No. 123</p>
                        <p>Yogyakarta 55271</p>
                        <p>Email: redaksi@kabarjogja.rbtvjogja.tv</p>
                        <p>Telp: (0274) 123-4567</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Kabar Jogja - RBTV Jogja. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-toggle').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
        
        // Search toggle
        document.getElementById('search-toggle').addEventListener('click', function() {
            const searchBar = document.getElementById('search-bar');
            searchBar.classList.toggle('hidden');
        });
        
        // News ticker animation
        const ticker = document.getElementById('ticker-text');
        if (ticker) {
            setInterval(() => {
                ticker.style.transform = 'translateX(-100%)';
                setTimeout(() => {
                    ticker.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        ticker.style.transform = 'translateX(0)';
                    }, 100);
                }, 10000);
            }, 15000);
        }
    </script>
</body>
</html>