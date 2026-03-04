<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Toko Bangunan') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    <!-- Alpine JS for interactions like dropdowns -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col selection:bg-orange-500 selection:text-white">
    <!-- Navbar -->
    <!-- Navbar -->
    <nav x-data="{ mobileMenuOpen: false }" class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 text-2xl font-extrabold tracking-tight text-gray-900 group">
                        <div class="bg-gradient-to-tr from-orange-600 to-red-500 text-white p-2 md:p-2.5 rounded-xl group-hover:rotate-12 transition-transform duration-300 shadow-md">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <span class="bg-clip-text text-transparent bg-gradient-to-r from-gray-900 to-gray-600 text-lg md:text-xl">Toko Berkah Jaya</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6 lg:space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-orange-600 font-semibold transition-colors duration-200">Beranda</a>
                    
                    <!-- Dropdown Kategori -->
                    <div class="relative" x-data="{ open: false }" @click.away="open = false" @close.stop="open = false">
                        <button @click="open = ! open" class="flex items-center text-gray-600 hover:text-orange-600 font-semibold transition-colors duration-200 focus:outline-none">
                            Kategori
                            <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-show="open" 
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute left-0 mt-4 w-56 rounded-xl shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50 overflow-hidden"
                            style="display: none;">
                            <div class="py-1">
                                @forelse($globalCategories ?? [] as $navCategory)
                                    <a href="{{ route('category.show', $navCategory->slug) }}" class="block px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                        {{ $navCategory->name }}
                                    </a>
                                @empty
                                    <span class="block px-4 py-2.5 text-sm text-gray-500">Belum ada kategori</span>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="relative w-48 lg:w-64">
                        <form action="{{ route('product.search') }}" method="GET" class="relative flex items-center w-full h-full">
                            <input type="text" name="q" placeholder="Cari material..." class="w-full bg-gray-100/50 border border-gray-200 text-gray-800 text-sm rounded-full focus:ring-orange-500 focus:border-orange-500 block pl-4 pr-10 py-2 transition-all duration-300" required>
                            <button type="submit" class="absolute right-0 flex items-center justify-center w-10 h-10 group">
                                <svg class="w-4 h-4 text-gray-400 group-hover:text-orange-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </button>
                        </form>
                    </div>
                    
                    <a href="https://wa.me/{{ env('WHATSAPP_NUMBER', '6281234567890') }}" target="_blank" class="bg-gradient-to-r from-orange-600 to-red-500 text-white px-5 py-2.5 rounded-full font-bold shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex items-center gap-2 whitespace-nowrap text-sm lg:text-base">
                        Hubungi Kami
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden gap-3">
                    <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-600 hover:text-orange-600 hover:bg-orange-50 focus:outline-none transition-colors" aria-expanded="false">
                        <span class="sr-only">Buka menu utama</span>
                        <svg x-show="!mobileMenuOpen" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenuOpen" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden bg-white border-t border-gray-100 shadow-xl absolute w-full max-h-[85vh] overflow-y-auto"
             style="display: none;"
             @click.away="mobileMenuOpen = false">
            <div class="px-4 pt-4 pb-6 space-y-4">
                <!-- Search Mobile -->
                <form action="{{ route('product.search') }}" method="GET" class="relative flex items-center w-full">
                    <input type="text" name="q" placeholder="Cari material, alat..." class="w-full bg-gray-50 border border-gray-200 text-gray-800 text-base rounded-xl focus:ring-orange-500 focus:border-orange-500 block pl-4 pr-12 py-3" required>
                    <button type="submit" class="absolute right-0 flex items-center justify-center w-12 h-12 text-gray-400 hover:text-orange-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </form>

                <div class="flex flex-col space-y-1">
                    <a href="{{ route('home') }}" class="block px-3 py-3 rounded-lg text-base font-semibold text-gray-900 hover:bg-orange-50 hover:text-orange-600 transition-colors">Beranda</a>
                    
                    <div x-data="{ openMobileCat: false }" class="border-t border-b border-gray-50 py-1">
                        <button @click="openMobileCat = !openMobileCat" class="w-full text-left flex items-center justify-between px-3 py-3 rounded-lg text-base font-semibold text-gray-900 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                            Kategori Produk
                            <svg :class="{'rotate-180': openMobileCat}" class="h-5 w-5 text-gray-500 transform transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="openMobileCat" class="pl-4 pr-3 py-2 space-y-1 bg-gray-50 rounded-lg mt-1" style="display: none;">
                            @forelse($globalCategories ?? [] as $navCategory)
                                <a href="{{ route('category.show', $navCategory->slug) }}" class="block px-3 py-2.5 rounded-md text-sm font-medium text-gray-700 hover:text-orange-600 hover:bg-orange-100 transition-colors">
                                    {{ $navCategory->name }}
                                </a>
                            @empty
                                <span class="block px-3 py-2 text-sm text-gray-500">Belum ada kategori</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <a href="https://wa.me/{{ env('WHATSAPP_NUMBER', '6281234567890') }}" target="_blank" class="w-full flex justify-center items-center gap-2 bg-gradient-to-r from-orange-600 to-red-500 text-white px-5 py-3.5 rounded-xl font-bold mt-2 shadow-md hover:shadow-lg transition-all active:scale-95">
                    Hubungi Kami via WhatsApp
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-20">
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-gray-300 border-t border-gray-800 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center gap-2 mb-4">
                <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="text-xl font-bold text-white tracking-wider">Toko Bangunan</span>
            </div>
            <p class="text-sm font-medium">&copy; {{ date('Y') }} Toko Bangunan & Pertanian. Dibuat dengan presisi untuk memenuhi kebutuhan Anda.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
