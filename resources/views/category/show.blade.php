@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <!-- Header Kategori -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <!-- Breadcrumbs -->
        <nav class="flex mb-4 text-sm font-medium text-gray-500 space-x-2">
            <a href="{{ route('home') }}" class="hover:text-orange-600 transition-colors flex items-center">
                Beranda
            </a>
            <span>/</span>
            <span class="text-gray-900">{{ $category->name }}</span>
        </nav>

        <div class="relative rounded-2xl overflow-hidden shadow-sm flex flex-col justify-center min-h-[160px] md:min-h-[200px]">
            @if($category->image_path)
                <!-- Dynamic Background Image -->
                <div class="absolute inset-0 z-0">
                    <img src="{{ asset('storage/' . $category->image_path) }}" alt="{{ $category->name }}" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-r from-gray-900/90 to-gray-900/50"></div>
                </div>
            @else
                <!-- Default Background if no image -->
                <div class="absolute inset-0 z-0 bg-white border border-gray-100"></div>
            @endif

            <div class="relative z-10 p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-8 h-1 {{ $category->image_path ? 'bg-orange-500' : 'bg-orange-500' }} rounded-full"></span>
                        <h1 class="text-3xl font-bold {{ $category->image_path ? 'text-white' : 'text-gray-900' }}">
                            {{ $category->name }}
                        </h1>
                    </div>
                    <p class="{{ $category->image_path ? 'text-gray-300' : 'text-gray-500' }} text-base max-w-2xl">
                        Menampilkan <span class="font-semibold {{ $category->image_path ? 'text-white' : 'text-gray-800' }}">{{ $category->products_count ?? $products->total() }}</span> produk bangunan berkualitas.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Produk</h2>
            <div class="text-sm text-gray-500 bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-100">
                Menampilkan <span class="font-bold text-orange-600">{{ $products->count() }}</span> dari total <span class="font-bold text-gray-700">{{ $products->total() }}</span> produk
            </div>
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($products as $product)
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 flex flex-col group transform hover:-translate-y-2">
                    <div class="h-56 bg-gray-50 relative overflow-hidden flex items-center justify-center p-4">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 drop-shadow-md">
                        @else
                            <div class="text-gray-300 group-hover:text-orange-200 transition-colors duration-300">
                                <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6 flex-grow flex flex-col bg-white rounded-t-3xl -mt-4 relative z-10">
                        <h3 class="text-lg font-bold text-gray-900 mb-2 leading-snug line-clamp-2 group-hover:text-orange-600 transition-colors">{{ $product->name }}</h3>
                        <p class="text-2xl font-black text-gray-900 mb-6 mt-auto">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <a href="{{ route('product.show', $product->slug) }}" class="block w-full text-center bg-gray-50 hover:bg-gradient-to-r hover:from-orange-600 hover:to-red-500 hover:text-white text-gray-900 font-bold py-3.5 rounded-xl transition-all duration-300 shadow-sm hover:shadow-orange-500/30">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links('pagination::tailwind') }}
            </div>
            
        @else
            <div class="bg-white rounded-3xl p-12 text-center shadow-sm border border-gray-100 flex flex-col items-center justify-center">
                <div class="w-24 h-24 bg-orange-50 rounded-full flex items-center justify-center text-orange-500 mb-6">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Produk</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-8">Maaf, saat ini belum ada produk yang tersedia untuk kategori ini. Silakan periksa kembali nanti atau lihat kategori lainnya.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-8 py-3.5 border border-transparent text-base font-bold rounded-xl text-white bg-gradient-to-r from-orange-600 to-red-500 hover:from-orange-500 hover:to-red-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    Kembali ke Beranda
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
