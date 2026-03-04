<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - {{ config('app.name', 'Toko Bangunan') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex h-screen antialiased text-gray-900">
    
    <!-- Sidebar -->
    <aside class="bg-gray-900 text-white w-64 flex-shrink-0 flex flex-col hidden md:flex">
        <div class="h-16 flex items-center px-6 bg-gray-900 font-bold text-xl tracking-widest uppercase border-b border-gray-800">
            Admin Panel
        </div>
        <div class="flex-grow flex flex-col mt-6 px-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-orange-600 font-bold text-white' : 'bg-gray-900 text-gray-300 hover:bg-gray-800' }} rounded-lg transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.categories.*') ? 'bg-orange-600 font-bold text-white' : 'bg-gray-900 text-gray-300 hover:bg-gray-800 hover:text-white' }} rounded-lg transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                Kategori
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.products.*') ? 'bg-orange-600 font-bold text-white' : 'bg-gray-900 text-gray-300 hover:bg-gray-800 hover:text-white' }} rounded-lg transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Produk
            </a>
            <a href="{{ route('admin.slides.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.slides.*') ? 'bg-orange-600 font-bold' : 'bg-gray-900 text-gray-300 hover:bg-gray-800' }} text-white rounded-lg transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Hero Slider
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.reviews.*') ? 'bg-orange-600 font-bold' : 'bg-gray-900 text-gray-300 hover:bg-gray-800' }} text-white rounded-lg transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                Ulasan Pembeli
            </a>
            <a href="{{ route('home') }}" target="_blank" class="flex items-center px-4 py-3 bg-gray-900 text-gray-300 rounded-lg hover:bg-gray-800 hover:text-white transition">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                Lihat Web
            </a>
        </div>
    </aside>

    <!-- Content -->
    <div class="flex-grow flex flex-col min-w-0 bg-gray-50 overflow-hidden">
        <!-- Top Header -->
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 z-10">
            <div class="md:hidden">
                <span class="font-bold text-xl">Admin Panel</span>
            </div>
            <div class="ml-auto flex items-center gap-4">
                <span class="text-sm font-medium text-gray-500">{{ auth()->user()->name ?? 'Administrator' }}</span>
                <div class="h-8 w-8 rounded-full bg-orange-600 text-white flex items-center justify-center font-bold">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                
                <div class="border-l border-gray-200 pl-4 ml-2">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800 flex items-center gap-1 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Main content area -->
        <main class="flex-grow overflow-y-auto p-6 lg:p-10">
            @if(session('success'))
            <div class="bg-green-100 ring-1 ring-green-500/50 text-green-700 p-4 mb-6 rounded-xl flex items-start" role="alert">
                <svg class="h-5 w-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif
            
            @if(session('error'))
            <div class="bg-red-50 ring-1 ring-red-500/50 text-red-700 p-4 mb-6 rounded-xl flex items-start" role="alert">
                <svg class="h-5 w-5 text-red-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif            
            @yield('content')
        </main>
    </div>
</body>
</html>
