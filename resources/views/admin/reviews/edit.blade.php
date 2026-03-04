@extends('layouts.admin')

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-100 mb-6">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-800">Edit Ulasan Pembeli</h2>
        <a href="{{ route('admin.reviews.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
            &larr; Kembali ke Daftar
        </a>
    </div>
    
    <div class="p-6">
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Terdapat {{ $errors->count() }} kesalahan pada inputan Anda:</h3>
                        <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Kolom Kiri -->
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Pembeli <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500" value="{{ old('name', $review->name) }}" required>
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Peran / Profesi (Opsional)</label>
                        <input type="text" name="role" id="role" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500" value="{{ old('role', $review->role) }}">
                    </div>

                    <div>
                        <label for="rating" class="block text-sm font-medium text-gray-700 mb-1">Bintang Rating (1-5) <span class="text-red-500">*</span></label>
                        <select name="rating" id="rating" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500" required>
                            <option value="5" {{ old('rating', $review->rating) == 5 ? 'selected' : '' }}>5 Bintang - Sangat Memuaskan</option>
                            <option value="4" {{ old('rating', $review->rating) == 4 ? 'selected' : '' }}>4 Bintang - Memuaskan</option>
                            <option value="3" {{ old('rating', $review->rating) == 3 ? 'selected' : '' }}>3 Bintang - Cukup</option>
                            <option value="2" {{ old('rating', $review->rating) == 2 ? 'selected' : '' }}>2 Bintang - Kurang</option>
                            <option value="1" {{ old('rating', $review->rating) == 1 ? 'selected' : '' }}>1 Bintang - Sangat Kurang</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Ulasan</label>
                        <div class="mt-2 flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500 h-5 w-5 cursor-pointer" {{ old('is_active', $review->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="ml-2 text-sm text-gray-700 cursor-pointer">Tampilkan ulasan ini di beranda</label>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="space-y-6">
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Isi Ulasan <span class="text-red-500">*</span></label>
                        <textarea name="content" id="content" rows="6" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500" required>{{ old('content', $review->content) }}</textarea>
                    </div>

                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Foto Pembeli (Opsional)</label>
                        <div class="mt-1 flex items-center">
                            <span class="inline-block h-16 w-16 overflow-hidden rounded-full bg-gray-100 flex-shrink-0">
                                @if($review->image_path)
                                    <img src="{{ asset('storage/' . $review->image_path) }}" class="h-full w-full object-cover">
                                @else
                                    <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                @endif
                            </span>
                            <div class="ml-5 flex flex-col items-start w-full">
                                <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:border-transparent p-2" id="image" name="image" type="file" accept="image/*">
                                <p class="mt-1 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah foto. JPG/PNG Maks 2MB.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.reviews.index') }}" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-2.5 rounded-lg text-sm font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                    Perbarui Ulasan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
