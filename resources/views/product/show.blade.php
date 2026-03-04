@extends('layouts.app')

@section('content')
<div class="px-4 py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3 bg-white px-4 py-2 rounded-full shadow-sm border border-gray-100">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-orange-600 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                    Beranda
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ $product->category->name }}</span>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <span class="ml-1 text-sm font-semibold text-gray-800 md:ml-2 truncate max-w-[150px] sm:max-w-[300px]">{{ $product->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100/50">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-0">
            <!-- Product Image -->
            <div class="lg:col-span-2 bg-gradient-to-br from-gray-50 to-gray-100 p-8 flex items-center justify-center border-b md:border-b-0 md:border-r border-gray-100 relative group overflow-hidden">
                <div class="absolute inset-0 bg-white/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
                @if($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="max-w-full h-auto rounded-xl drop-shadow-xl group-hover:scale-105 transition-transform duration-500 relative z-10">
                @else
                    <div class="flex flex-col items-center justify-center text-gray-300">
                        <svg class="w-40 h-40 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-sm font-medium">Gambar tidak tersedia</span>
                    </div>
                @endif
            </div>

            <!-- Product Details -->
            <div class="lg:col-span-3 p-8 lg:p-12 flex flex-col relative">
                <!-- Decorative background blob -->
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-orange-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>

                <div class="mb-4 relative z-10">
                    <span class="bg-gradient-to-r from-orange-100 to-red-100 text-orange-800 text-xs font-bold px-3 py-1 rounded-full border border-orange-200 shadow-sm">{{ $product->category->name }}</span>
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-gray-900 tracking-tight mb-4 leading-tight relative z-10">{{ $product->name }}</h1>
                <div class="flex items-center mb-8 relative z-10">
                    <span class="text-4xl lg:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-red-500 drop-shadow-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>
                
                <div class="prose prose-sm sm:prose-base text-gray-600 mb-8 max-w-none flex-grow relative z-10">
                    <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Detail Produk
                    </h3>
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                        @if($product->description)
                            <p class="leading-relaxed text-gray-700 whitespace-pre-wrap">{{ $product->description }}</p>
                        @else
                            <p class="italic text-gray-400">Tidak ada deskripsi untuk produk ini.</p>
                        @endif
                    </div>
                </div>

                <div class="pt-8 mt-auto relative z-10 border-t border-gray-100">
                    @php
                        $waNumber = env('WHATSAPP_NUMBER', '6281234567890');
                        $message = "Halo, saya tertarik untuk membeli produk berikut:\n\n*Nama:* " . $product->name . "\n*Harga:* Rp " . number_format($product->price, 0, ',', '.') . "\n\nApakah stoknya masih tersedia?";
                        $waUrl = "https://wa.me/" . $waNumber . "?text=" . urlencode($message);
                    @endphp
                    <a href="{{ $waUrl }}" target="_blank" class="w-full flex items-center justify-center px-8 py-5 text-lg font-black rounded-2xl text-white bg-gradient-to-r from-[#25D366] to-[#128C7E] hover:from-[#20bd5a] hover:to-[#0f776a] shadow-lg shadow-green-500/30 transform hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                        <svg class="w-7 h-7 mr-3 drop-shadow-sm" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12.004 2.016C6.49 2.016 2.003 6.505 2.003 12.017c0 1.76.46 3.484 1.334 5.006L2 22l5.12-1.34c1.472.8 3.12 1.223 4.825 1.223h.005c5.512 0 9.998-4.488 9.998-10.003 0-2.67-1.04-5.18-2.93-7.067-1.888-1.89-4.4-2.8-7.01-2.8v-.004zm0 16.5c-1.488 0-2.95-.4-4.23-1.155l-.3-.18-3.138.823.836-3.06-.197-.314C4.22 13.064 3.69 11.53 3.69 9.876c0-4.58 3.725-8.307 8.3-8.307 2.223 0 4.31 .867 5.88 2.438 1.57 1.572 2.438 3.663 2.438 5.887 0 4.58-3.725 8.307-8.308 8.307zM16.545 14.12c-.226-.11-1.343-.66-1.55-.736-.208-.075-.36-.11-.512.112-.15.225-.584.736-.717.887-.13.15-.26.168-.485.056-.226-.11-1-.37-1.905-1.18-.707-.63-1.185-1.41-1.32-1.636-.13-.226-.013-.347.1-.46.103-.1.227-.26.34-.393.11-.132.15-.226.223-.375.076-.15.038-.283-.02-.395-.057-.11-.512-1.235-.7-1.69-.185-.445-.37-.384-.515-.39h-.436c-.15 0-.395.056-.6.284-.206.227-.787.77-.787 1.877 0 1.107.807 2.176.92 2.327.114.15 1.583 2.417 3.833 3.39.535.23 1.05.367 1.41.472.535.172 1.02.148 1.405.09.432-.066 1.343-.548 1.533-1.077.19-.53.19-.982.133-1.077-.058-.095-.21-.15-.436-.26z"></path></svg>
                        Beli via WhatsApp
                    </a>
                    <p class="text-sm font-medium text-center text-gray-500 mt-4 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Transaksi Aman, Cepat, dan Terpercaya
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
