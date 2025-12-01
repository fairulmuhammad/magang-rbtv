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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                        
                        
                    </div>
                </div>

                <!-- TERBARU Section -->
                <section class="mb-8">
                    <div class="flex items-center mb-6">
                        <h2 class="bg-blue-600 text-white px-4 py-2 text-lg font-bold">TERBARU</h2>
                    </div>
                    
                    <div class="space-y-4">
                        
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
                        <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow">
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
                        </article>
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
                   
                </div>

                <!-- TERKAIT Section -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="bg-blue-600 text-white px-4 py-2 font-bold">TERKAIT</div>
                    <div class="p-4">
                        
                        
                        <div class="text-center mt-4 pt-4 border-t">
                            <a href="#" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Lihat lainnya →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    
</body>
</html>