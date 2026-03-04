@extends('layouts.app')

@section('content')
<!-- Hero Slider Section -->
<div class="relative overflow-hidden bg-gray-900 w-full" x-data="heroSlider()">
    <!-- Slides Container -->
    <div class="relative h-[400px] sm:h-[500px] md:h-[600px] w-full">
        <template x-for="(slide, index) in slides" :key="index">
            <div x-show="currentSlide === index"
                 x-transition:enter="transition ease-out duration-1000 transform"
                 x-transition:enter-start="opacity-0 translate-x-12 scale-95"
                 x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                 x-transition:leave="transition ease-in duration-700 transform absolute inset-0 z-0"
                 x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                 x-transition:leave-end="opacity-0 -translate-x-12 scale-105"
                 class="absolute inset-0 w-full h-full flex items-center">
                
                <!-- Background Image & Overlay -->
                <div class="absolute inset-0 z-0">
                    <img :src="slide.image" class="w-full h-full object-cover object-center" :alt="slide.title">
                    <div class="absolute inset-0 bg-gradient-to-r from-gray-900/90 via-gray-900/70 to-transparent"></div>
                </div>

                <!-- Slide Content -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
                    <div class="max-w-2xl">
                        <span x-text="slide.badge" class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold tracking-wider text-orange-400 bg-orange-500/10 border border-orange-500/20 backdrop-blur-sm mb-6 uppercase"></span>
                        <h1 class="text-4xl sm:text-5xl md:text-6xl font-black text-white tracking-tight mb-6 leading-tight drop-shadow-md" x-html="slide.title"></h1>
                        <p class="text-lg sm:text-xl text-gray-300 mb-10 font-medium drop-shadow" x-text="slide.description"></p>
                        
                        <div class="flex flex-wrap gap-4">
                            <a :href="slide.primaryLink" class="bg-gradient-to-r from-orange-600 to-red-500 text-white rounded-full px-8 py-4 font-bold text-lg hover:from-orange-500 hover:to-red-400 transition-all shadow-[0_0_20px_rgba(234,88,12,0.3)] hover:shadow-[0_0_30px_rgba(234,88,12,0.5)] transform hover:-translate-y-1">
                                Belanja Sekarang
                            </a>
                            <a :href="slide.secondaryLink" class="bg-white/10 backdrop-blur-md text-white border border-white/20 rounded-full px-8 py-4 font-bold text-lg hover:bg-white/20 transition-all shadow-sm transform hover:-translate-y-1">
                                Lihat Promo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Navigation Controls -->
    <div class="absolute bottom-8 left-0 right-0 z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-end">
            <!-- Indicators -->
            <div class="flex gap-3">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="goToSlide(index)"
                            class="h-2 rounded-full transition-all duration-300 focus:outline-none"
                            :class="currentSlide === index ? 'w-10 bg-orange-500' : 'w-3 bg-white/40 hover:bg-white/70'"></button>
                </template>
            </div>
            
            <!-- Arrows -->
            <div class="hidden sm:flex gap-4">
                <button @click="prev()" class="w-12 h-12 rounded-full bg-black/30 backdrop-blur-md border border-white/10 text-white flex items-center justify-center hover:bg-orange-600 transition-colors focus:outline-none group">
                    <svg class="w-6 h-6 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button @click="next()" class="w-12 h-12 rounded-full bg-black/30 backdrop-blur-md border border-white/10 text-white flex items-center justify-center hover:bg-orange-600 transition-colors focus:outline-none group">
                    <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Require Alpine.js via CDN for UI interactivity in layout first -->
@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        // Pass PHP array of slides directly to Javascript
        @php
            $mappedSlides = $slides->map(function($slide) {
                return [
                    'image' => asset('storage/' . $slide->image_path),
                    'badge' => $slide->badge ?? '',
                    'title' => $slide->title,
                    'description' => $slide->description ?? '',
                    'primaryLink' => $slide->primary_link ?? '#products',
                    'secondaryLink' => $slide->secondary_link ?? '#'
                ];
            })->toArray();
        @endphp
        const phpSlides = {!! json_encode($mappedSlides, JSON_UNESCAPED_SLASHES) !!};

        Alpine.data('heroSlider', () => ({
            currentSlide: 0,
            interval: null,
            slides: phpSlides.length > 0 ? phpSlides : [
                {
                    image: 'https://images.unsplash.com/photo-1541888085270-4cc20ef54252?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',
                    badge: 'Selamat Datang',
                    title: 'Pusat <span class="text-orange-500">Material</span><br/>Bangunan',
                    description: 'Silakan login sebagai admin untuk mengubah banner ini melalui Pengaturan Slider.',
                    primaryLink: '#products',
                    secondaryLink: '#'
                }
            ],
            init() {
                if(this.slides.length > 1) {
                    this.startAutoPlay();
                }
            },
            startAutoPlay() {
                this.interval = setInterval(() => {
                    this.next();
                }, 6000);
            },
            resetAutoPlay() {
                clearInterval(this.interval);
                if(this.slides.length > 1) {
                    this.startAutoPlay();
                }
            },
            next() {
                this.currentSlide = (this.currentSlide === this.slides.length - 1) ? 0 : this.currentSlide + 1;
                this.resetAutoPlay();
            },
            prev() {
                this.currentSlide = (this.currentSlide === 0) ? this.slides.length - 1 : this.currentSlide - 1;
                this.resetAutoPlay();
            },
            goToSlide(index) {
                this.currentSlide = index;
                this.resetAutoPlay();
            }
        }));
    });
</script>
@endpush

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" id="products">
    
    <!-- Categories -->
    <div class="mb-16">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900 relative">
                Kategori Pilihan
                <span class="absolute -bottom-2 left-0 w-1/3 h-1 bg-gradient-to-r from-orange-600 to-red-500 rounded-full"></span>
            </h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('category.show', $category->slug) }}" class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 flex items-center p-6 border border-gray-100 group transform hover:-translate-y-1">
                <div class="p-4 rounded-xl bg-orange-50 text-orange-600 group-hover:bg-gradient-to-br group-hover:from-orange-600 group-hover:to-red-500 group-hover:text-white transition-all duration-300 shadow-sm">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div class="ml-5 text-left">
                    <h3 class="text-xl font-bold text-gray-900 group-hover:text-orange-600 transition-colors">{{ $category->name }}</h3>
                    <p class="text-sm font-medium text-gray-500 mt-1">{{ $category->products_count }} Produk Tersedia</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Featured Products -->
    <div>
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900 relative">
                Produk Terbaru
                <span class="absolute -bottom-2 left-0 w-1/3 h-1 bg-gradient-to-r from-orange-600 to-red-500 rounded-full"></span>
            </h2>
        </div>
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
                    <h3 class="text-lg font-bold text-gray-900 mb-2 leading-snug line-clamp-2 group-hover:text-orange-600 transition-colors">{{ $product->name }}</h3>
                    <p class="text-2xl font-black text-gray-900 mb-6 mt-auto">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <a href="{{ route('product.show', $product->slug) }}" class="block w-full text-center bg-gray-50 hover:bg-gradient-to-r hover:from-orange-600 hover:to-red-500 hover:text-white text-gray-900 font-bold py-3.5 rounded-xl transition-all duration-300 shadow-sm hover:shadow-orange-500/30">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Customer Reviews Section -->
    <div class="mt-24 mb-10">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900 relative">
                Ulasan Pembeli
                <span class="absolute -bottom-2 left-0 w-1/3 h-1 bg-gradient-to-r from-orange-600 to-red-500 rounded-full"></span>
            </h2>
        </div>
        
        @if(isset($reviews) && $reviews->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            @foreach($reviews as $review)
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 relative group flex flex-col h-full transform hover:-translate-y-1">
                <div class="absolute -top-5 right-8 text-orange-200 opacity-50 group-hover:opacity-100 group-hover:text-orange-500 transition-all duration-500">
                    <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M10.667 12c-2.208 0-4-1.792-4-4s1.792-4 4-4c2.208 0 4 1.792 4 4v4h-4v4h4v4h-8v-12h4zm16 0c-2.208 0-4-1.792-4-4s1.792-4 4-4c2.208 0 4 1.792 4 4v4h-4v4h4v4h-8v-12h4z"/></svg>
                </div>
                
                <div class="flex items-center space-x-1 mb-4">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    @endfor
                </div>
                
                <p class="text-gray-600 italic mb-8 relative z-10 flex-grow leading-relaxed">"{!! nl2br(e($review->content)) !!}"</p>
                
                <div class="flex items-center mt-auto">
                    <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-orange-100 bg-orange-50 mr-4 flex-shrink-0 relative">
                        @if($review->image_path)
                            <img src="{{ asset('storage/' . $review->image_path) }}" alt="{{ $review->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-orange-600 font-bold text-lg">
                                {{ substr($review->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">{{ $review->name }}</h4>
                        @if($review->role)
                            <p class="text-sm font-medium text-orange-600">{{ $review->role }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="bg-gray-50 rounded-2xl p-8 text-center border border-gray-100 mb-16">
            <p class="text-gray-500">Belum ada ulasan untuk saat ini. Jadilah yang pertama memberikan ulasan!</p>
        </div>
        @endif

        <!-- Public Review Submission Form (Minimalist) -->
        <div id="form-ulasan" class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 max-w-2xl mx-auto mt-6">
            <div class="mb-6 border-b border-gray-50 pb-4 text-center sm:text-left">
                <h3 class="text-xl font-bold text-gray-900">Bagaimana Pengalaman Anda?</h3>
                <p class="text-sm text-gray-500 mt-1">Bagikan ulasan Anda berbelanja di tempat kami.</p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 text-green-700 p-3 mb-6 rounded-lg text-sm border border-green-100 flex items-start">
                    <svg class="h-5 w-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('reviews.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-orange-500 focus:border-orange-500 block p-2.5 transition-colors" placeholder="Nama Anda">
                    </div>
                    <div>
                        <label for="role" class="block text-xs font-semibold text-gray-700 mb-1">Profesi (Opsional)</label>
                        <input type="text" name="role" id="role" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-orange-500 focus:border-orange-500 block p-2.5 transition-colors" placeholder="Cth: Kontraktor">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Penilaian <span class="text-red-500">*</span></label>
                        <select name="rating" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-orange-500 focus:border-orange-500 block p-2.5 transition-colors">
                            <option value="5">⭐⭐⭐⭐⭐ Sangat Memuaskan</option>
                            <option value="4">⭐⭐⭐⭐ Memuaskan</option>
                            <option value="3">⭐⭐⭐ Cukup</option>
                            <option value="2">⭐⭐ Kurang</option>
                            <option value="1">⭐ Sangat Kurang</option>
                        </select>
                    </div>
                    <div>
                        <label for="image" class="block text-xs font-semibold text-gray-700 mb-1">Foto (Opsional)</label>
                        <input type="file" name="image" id="image" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 transition-colors border border-gray-200 rounded-lg p-1 bg-gray-50">
                    </div>
                </div>

                <div>
                    <label for="content" class="block text-xs font-semibold text-gray-700 mb-1">Ulasan <span class="text-red-500">*</span></label>
                    <textarea name="content" id="content" rows="3" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-orange-500 focus:border-orange-500 block p-2.5 transition-colors resize-none" placeholder="Tuliskan pengalaman Anda..."></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full sm:w-auto bg-gray-900 hover:bg-orange-600 text-white font-semibold py-2.5 px-6 rounded-lg transition-colors duration-200 text-sm">
                        Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
