@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <!-- Header Pencarian -->
    <div class="bg-gradient-to-r from-orange-600 to-red-500 py-16 mb-12 shadow-inner">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col items-center">
            <h1 class="text-4xl md:text-5xl font-black text-white mb-4 drop-shadow-md">
                Katalog Produk
            </h1>
            
            <div class="w-full max-w-2xl mt-6 relative">
                <form action="{{ route('product.search') }}" method="GET" class="relative group">
                    <input type="text" name="q" value="{{ $query }}" placeholder="Cari nama atau deskripsi produk..." class="w-full bg-white/10 backdrop-blur-md border border-white/30 text-white placeholder-white/70 text-lg rounded-full focus:ring-2 focus:ring-white focus:border-white block pl-6 pr-14 py-4 transition-all duration-300 shadow-lg group-hover:bg-white/20" required>
                    <button type="submit" class="absolute inset-y-0 right-2 flex items-center justify-center bg-white text-orange-600 rounded-full h-10 w-10 my-auto shadow-md hover:bg-gray-50 hover:scale-105 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                    @if($query)
                        <a href="{{ route('home') }}" class="absolute -right-12 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/40 text-white rounded-full p-2 backdrop-blur-sm transition-colors" title="Batal Pencarian">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>
            </div>
            
            @if($query)
                <p class="text-white/90 text-lg mt-6 bg-black/20 px-6 py-2 rounded-full inline-block backdrop-blur-sm">
                    Menampilkan hasil pencarian untuk: <span class="font-bold text-white">"{{ $query }}"</span>
                </p>
            @endif
        </div>
    </div>

    <!-- Product Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">
                @if($query) Hasil Pencarian @else Semua Produk @endif
            </h2>
            <div class="text-sm text-gray-500 bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-100">
                Ditemukan <span class="font-bold text-orange-600">{{ $products->count() }}</span> dari <span class="font-bold text-gray-700">{{ $products->total() }}</span> produk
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
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md text-xs font-bold px-3 py-1.5 rounded-full text-orange-600 shadow-sm border border-orange-100">
                            {{ $product->category->name }}
                        </div>
                    </div>
                    <div class="p-6 flex-grow flex flex-col bg-white rounded-t-3xl -mt-4 relative z-10">
                        <h3 class="text-lg font-bold text-gray-900 mb-2 leading-snug line-clamp-2 group-hover:text-orange-600 transition-colors">{!! str_ireplace($query, "<mark class='bg-orange-200 text-orange-900 rounded px-1'>$query</mark>", $product->name) !!}</h3>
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
                <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center text-red-500 mb-6">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Produk Tidak Ditemukan</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-8">Maaf, kami tidak menemukan produk yang cocok dengan kata kunci <span class="font-bold text-gray-800">"{{ $query }}"</span>. Silakan coba kata kunci lain atau telusuri kategori produk kami.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-8 py-3.5 border border-transparent text-base font-bold rounded-xl text-white bg-gradient-to-r from-orange-600 to-red-500 hover:from-orange-500 hover:to-red-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    Kembali ke Beranda
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
