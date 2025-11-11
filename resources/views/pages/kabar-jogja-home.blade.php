<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kabar Jogja - Portal Berita RBTV Jogja</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Portal berita terkini Jogja - Politik, Ekonomi, Olahraga, dan Lifestyle">
    <meta name="keywords" content="berita jogja, news, rbtv, kabar jogja, portal berita">
    
    <!-- Tailwind CSS -->
    @php
    $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
    @endphp
    @if(isset($manifest['resources/css/app.css']))
    <link rel="stylesheet" href="/build/{{ $manifest['resources/css/app.css']['file'] }}">
    @endif
    @if(isset($manifest['resources/js/app.js']))
    <script type="module" src="/build/{{ $manifest['resources/js/app.js']['file'] }}"></script>
    @endif
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <!-- Top Bar -->
        <div class="bg-blue-600 text-white">
            <div class="container mx-auto px-4 py-2 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <h1 class="text-xl font-bold">Kabar Jogja</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="search" 
                               placeholder="Cari berita" 
                               class="px-4 py-1 text-gray-800 rounded-full text-sm w-64 focus:outline-none">
                        <button class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>
                    <button class="bg-yellow-500 text-gray-800 px-4 py-1 rounded text-sm font-medium hover:bg-yellow-400">
                        Login
                    </button>
                </div>
            </div>
        </div>

        <!-- Navigation Categories -->
        <!-- <div class="bg-gradient-to-r from-blue-600 to-yellow-500">
            <div class="container mx-auto px-4">
                <nav class="flex items-center space-x-8 py-3">
                    <a href="#" class="text-white hover:text-yellow-200 font-medium text-sm uppercase tracking-wide transition-colors">Politik</a>
                    <a href="#" class="text-white hover:text-yellow-200 font-medium text-sm uppercase tracking-wide">Hukum</a>
                    <a href="#" class="text-white hover:text-yellow-200 font-medium text-sm uppercase tracking-wide">Ekonomi</a>
                    <a href="#" class="text-white hover:text-yellow-200 font-medium text-sm uppercase tracking-wide">Lingkungan</a>
                    <a href="#" class="text-white hover:text-yellow-200 font-medium text-sm uppercase tracking-wide">Olahraga</a>
                    <a href="#" class="text-white hover:text-yellow-200 font-medium text-sm uppercase tracking-wide">Info Publik</a>
                    <a href="#" class="text-white hover:text-yellow-200 font-medium text-sm uppercase tracking-wide">Lifestyle</a>
                </nav>
            </div>
        </div> -->
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Content -->
            <div class="lg:col-span-2">
                <!-- Featured Article with Overlay -->
                <div class="relative mb-6">
                    <div class="relative rounded-lg overflow-hidden shadow-lg">
                        <img src="https://images.unsplash.com/photo-1541872705-1f73c6400ec9?w=800&h=400&fit=crop&crop=center" 
                             alt="4 Negara Barat Akui Palestina" 
                             class="w-full h-80 object-cover">
                        
                        <!-- Voting Results Overlay -->
                        <!-- <div class="absolute top-4 right-4 bg-black bg-opacity-90 text-white p-4 rounded-lg">
                            <h4 class="text-sm font-bold mb-3 text-center">Voting Result</h4>
                            <div class="space-y-2 text-xs">
                                <div class="flex justify-between items-center">
                                    <span>IN FAVOUR</span>
                                    <span class="font-bold text-green-400">143</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>AGAINST</span>
                                    <span class="font-bold text-red-400">7</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>ABSTENTION</span>
                                    <span class="font-bold text-yellow-400">12</span>
                                </div>
                            </div>
                        </div> -->
                        
                        <!-- Article Title Overlay -->
                        <!-- <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/80 to-transparent p-6">
                            <div class="text-white">
                                <h2 class="text-xl font-bold mb-2 leading-tight">
                                    4 Negara Barat Akui Palestina: Langkah Bersejarah di Tengah Perang Gaza
                                </h2>
                                <div class="flex items-center space-x-4 text-sm">
                                    <span class="bg-blue-600 px-2 py-1 rounded text-xs">POLITIK</span>
                                    <span>POLITIK | Berita Populer</span>
                                </div>
                                <div class="mt-2 text-sm">
                                    <span class="bg-red-600 px-2 py-1 rounded text-xs font-semibold">Berita Terkait</span>
                                    <span class="ml-2">Buletin Erok Tujuh ke Presiden FIFA</span>
                                    <div class="mt-1">
                                        <span>Chandra Tak Dapat Sponsor Laga</span>
                                        <span class="ml-2">Perlunya Melatau Wonalu</span>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>

                <!-- TERBARU Section -->
                <section class="mb-8">
                    <div class="flex items-center mb-6">
                        <h2 class="bg-blue-600 text-white px-4 py-2 text-lg font-bold">TERBARU</h2>
                    </div>
                    
                    <div class="space-y-4">
                        <!-- News Item 1 -->
                        <!-- <article class="flex items-start space-x-4 bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex-shrink-0">
                                <img src="https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?w=150&h=100&fit=crop" 
                                     alt="Komposisi Anggota Partai Politik" 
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
                                    18 September 2024, 13:49 WIB
                                </div>
                            </div>
                        </article> -->

                        <!-- News Item 2 -->
                        <!-- <article class="flex items-start space-x-4 bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex-shrink-0">
                                <img src="https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?w=150&h=100&fit=crop" 
                                     alt="Komposisi Anggota Partai Politik" 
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
                                    18 September 2024, 13:25 WIB
                                </div>
                            </div>
                        </article> -->

                        <!-- News Item 3 -->
                        <!-- <article class="flex items-start space-x-4 bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex-shrink-0">
                                <img src="https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?w=150&h=100&fit=crop" 
                                     alt="Komposisi Anggota Partai Politik" 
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
                                    18 September 2024, 13:18 WIB
                                </div>
                            </div>
                        </article> -->

                        <!-- News Item 4 -->
                        <!-- <article class="flex items-start space-x-4 bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex-shrink-0">
                                <img src="https://images.unsplash.com/photo-1586339949916-3e9457bef6d3?w=150&h=100&fit=crop" 
                                     alt="Komposisi Anggota Partai Politik" 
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
                                    18 September 2024, 12:19 WIB
                                </div>
                            </div>
                        </article> -->
                    </div>
                    
                    <div class="text-center mt-6">
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                    </div>
                </section>

                <!-- Ad Banner -->
                <div class="mb-8 bg-gray-200 h-32 flex items-center justify-center rounded-lg">
                    <span class="text-gray-500 text-lg">Ad Banner</span>
                </div>

                <!-- LAINNYA Section -->
                <section>
                    <div class="flex items-center mb-6">
                        <h2 class="bg-blue-600 text-white px-4 py-2 text-lg font-bold">LAINNYA</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @for($i = 0; $i < 9; $i++)
                        <!-- <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                            <img src="https://images.unsplash.com/photo-{{ 1586339949916 + $i * 10 }}?w=300&h=200&fit=crop" 
                                 alt="News {{ $i + 1 }}" 
                                 class="w-full h-32 object-cover">
                            <div class="p-3">
                                <h3 class="font-bold text-sm text-gray-900 leading-tight mb-2 hover:text-blue-600 cursor-pointer">
                                    Komposisi Anggota Partai Politik di Kabinet Prabowo Usai Reshuffle 17 September
                                </h3>
                                <div class="text-xs text-gray-500">
                                    18 September 2024, 1{{ $i }}:49 WIB
                                </div>
                            </div>
                        </article> -->
                        @endfor
                    </div>
                    
                    <div class="text-center mt-6">
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                    </div>
                </section>
            </div>

            <!-- Right Sidebar -->
            <div class="lg:col-span-1">
                <!-- Ad Banner -->
                <div class="mb-6 bg-gray-200 h-40 flex items-center justify-center rounded-lg">
                    <span class="text-gray-500">Ad Banner</span>
                </div>

                <!-- TERPOPULER Section -->
                <div class="bg-white rounded-lg shadow-sm mb-6">
                    <div class="bg-blue-600 text-white px-4 py-2 font-bold">TERPOPULER</div>
                    <!-- <div class="p-4">
                        <div class="space-y-4">
                            @for($i = 1; $i <= 5; $i++)
                            <div class="flex items-start space-x-3 pb-3 border-b border-gray-100 last:border-b-0">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                    {{ $i }}
                                </span>
                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold text-gray-800 leading-tight hover:text-blue-600 cursor-pointer">
                                        Komposisi Anggota Partai Politik di Kabinet Prabowo Usai Reshuffle 17 September
                                    </h4>
                                </div>
                            </div>
                            @endfor
                        </div>
                        
                        <div class="text-center mt-4 pt-4 border-t">
                            <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                        </div>
                    </div> -->
                </div>

                <!-- TERKAIT Section -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="bg-blue-600 text-white px-4 py-2 font-bold">TERKAIT</div>
                    <div class="p-4">
                        <!-- <div class="space-y-4">
                            @for($i = 1; $i <= 5; $i++)
                            <div class="flex items-start space-x-3 pb-3 border-b border-gray-100 last:border-b-0">
                                <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white text-xs font-bold rounded flex items-center justify-center">
                                    {{ $i }}
                                </span>
                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold text-gray-800 leading-tight hover:text-blue-600 cursor-pointer">
                                        Komposisi Anggota Partai Politik di Kabinet Prabowo Usai Reshuffle 17 September
                                    </h4>
                                </div>
                            </div>
                            @endfor
                        </div> -->
                        
                        <div class="text-center mt-4 pt-4 border-t">
                            <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <!-- <footer class="bg-blue-600 text-white py-6 mt-12">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center space-x-4">
                    <div class="bg-white text-blue-600 px-3 py-2 rounded font-bold">
                        RBTV
                    </div>
                    <span class="text-sm">© 2024 Kabar Jogja. PT Ratna Buana Televisi. All Rights Reserved.</span>
                </div>
                
                <div class="flex items-center space-x-4 text-sm">
                    <a href="#" class="hover:text-blue-200">Tentang Kami</a>
                    <a href="#" class="hover:text-blue-200">Syarat</a>
                    <a href="#" class="hover:text-blue-200">Redaksi</a>
                    
                    <span>Contact Us:</span>
                    <div class="flex space-x-2">
                        <a href="#" class="w-6 h-6 bg-blue-700 rounded flex items-center justify-center hover:bg-blue-800">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-6 h-6 bg-blue-700 rounded flex items-center justify-center hover:bg-blue-800">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-6 h-6 bg-blue-700 rounded flex items-center justify-center hover:bg-blue-800">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.263.098.119.112.225.085.347-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.746-1.378l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.624 0 11.99-5.367 11.99-11.989C24.007 5.367 18.641.001.017.001z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-6 h-6 bg-blue-700 rounded flex items-center justify-center hover:bg-blue-800">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer> -->
</body>
</html>