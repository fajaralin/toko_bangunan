@extends('layouts.admin')

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-100 mb-6">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-800">Edit Slide Utama</h2>
        <a href="{{ route('admin.slides.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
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

        <form action="{{ route('admin.slides.update', $slide->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Kolom Kiri -->
                <div class="space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Slide <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500" value="{{ old('title', $slide->title) }}" required>
                        <p class="mt-1 text-xs text-gray-500">Mendukung tag HTML seperti <code>&lt;span class="text-orange-500"&gt;Teks&lt;/span&gt;</code> atau <code>&lt;br/&gt;</code>.</p>
                    </div>

                    <div>
                        <label for="badge" class="block text-sm font-medium text-gray-700 mb-1">Label Tambahan (Badge)</label>
                        <input type="text" name="badge" id="badge" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500" value="{{ old('badge', $slide->badge) }}">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                        <textarea name="description" id="description" rows="3" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('description', $slide->description) }}</textarea>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="space-y-6">
                    <div>
                        <label for="primary_link" class="block text-sm font-medium text-gray-700 mb-1">Link Tombol Utama (Belanja Sekarang)</label>
                        <input type="text" name="primary_link" id="primary_link" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500" value="{{ old('primary_link', $slide->primary_link) }}">
                    </div>

                    <div>
                        <label for="secondary_link" class="block text-sm font-medium text-gray-700 mb-1">Link Tombol Kedua (Promosi)</label>
                        <input type="text" name="secondary_link" id="secondary_link" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500" value="{{ old('secondary_link', $slide->secondary_link) }}">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="order" class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil <span class="text-red-500">*</span></label>
                            <input type="number" name="order" id="order" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500" value="{{ old('order', $slide->order) }}" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Slide</label>
                            <div class="mt-2 flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500 h-5 w-5 cursor-pointer" {{ old('is_active', $slide->is_active) ? 'checked' : '' }}>
                                <label for="is_active" class="ml-2 text-sm text-gray-700 cursor-pointer">Tampilkan Slide Ini</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Gambar (Full Width) -->
            <div class="mb-8">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Gambar Slide</label>
                
                @if($slide->image_path)
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 mb-2">Gambar Saat Ini:</p>
                        <img src="{{ asset('storage/' . $slide->image_path) }}" alt="Current image" class="h-40 rounded-lg shadow-sm border border-gray-200 object-cover">
                    </div>
                @endif
                
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg bg-gray-50 hover:bg-gray-100 transition-colors">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex justify-center text-sm text-gray-600">
                            <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-orange-600 hover:text-orange-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-orange-500 px-2 py-1">
                                <span>Ganti file gambar baru</span>
                                <input id="image" name="image" type="file" class="sr-only" accept="image/*">
                            </label>
                        </div>
                        <p class="text-xs text-gray-500">
                            Kosongkan jika tidak ingin mengubah gambar. Maksimal 2MB.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.slides.index') }}" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-2.5 rounded-lg text-sm font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Simple preview implementation
    document.getElementById('image').addEventListener('change', function(e) {
        if(e.target.files && e.target.files[0]) {
            const container = e.target.closest('.border-dashed');
            container.style.backgroundColor = '#fff3e0';
            const fileName = document.createElement('p');
            fileName.textContent = 'File baru siap diunggah: ' + e.target.files[0].name;
            fileName.className = 'text-green-600 font-medium text-sm mt-2 font-bold';
            
            // remove existing name preview if any
            const existing = container.querySelector('.text-green-600');
            if(existing) existing.remove();
            
            container.querySelector('.text-center').appendChild(fileName);
        }
    });
</script>
@endsection
