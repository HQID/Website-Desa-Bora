@extends('layouts.admin')

@section('title', 'Unggah Foto Baru')

@section('content')

<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('admin.gallery.index') }}" class="p-2 text-gray-500 hover:text-gray-900 hover:bg-white rounded-xl transition border border-transparent hover:border-gray-200 hover:shadow-sm">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Unggah Foto Transparansi</h2>
        <p class="text-gray-500 mt-1">Tambahkan dokumentasi kegiatan atau progres pembangunan desa.</p>
    </div>
</div>

<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-6">
            <label for="title" class="block text-sm font-semibold text-gray-900 mb-2">Judul Foto <span class="text-red-500">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring focus:ring-primary/20 transition @error('title') border-red-500 @enderror" 
                   placeholder="Contoh: Pengecoran Jalan Dusun I">
            @error('title')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="caption" class="block text-sm font-semibold text-gray-900 mb-2">Deskripsi / Keterangan Singkat</label>
            <textarea id="caption" name="caption" rows="3"
                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring focus:ring-primary/20 transition @error('caption') border-red-500 @enderror"
                      placeholder="Tambahkan keterangan jika diperlukan...">{{ old('caption') }}</textarea>
            @error('caption')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-8">
            <label class="block text-sm font-semibold text-gray-900 mb-2">File Foto <span class="text-red-500">*</span></label>
            
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl relative hover:border-primary transition group cursor-pointer bg-gray-50">
                <input type="file" name="image_path" required accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                       onchange="document.getElementById('file-name').textContent = this.files[0] ? this.files[0].name : 'Pilih File'">
                
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-primary transition" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <span class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-primary-dark focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary px-2">
                            <span>Upload foto</span>
                        </span>
                        <p class="pl-1">atau tarik dan lepas ke sini</p>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG, WEBP maks 3MB</p>
                    <p id="file-name" class="text-sm font-bold text-gray-900 mt-2 bg-gray-100 rounded px-2 py-1 hidden group-hover:inline-block border border-gray-200">Belum ada file dipilih</p>
                </div>
            </div>
            @error('image_path')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
            <a href="{{ route('admin.gallery.index') }}" class="px-6 py-2.5 rounded-xl text-gray-700 bg-gray-100 font-bold hover:bg-gray-200 transition">Batal</a>
            <button type="submit" class="bg-primary text-white px-8 py-2.5 rounded-xl font-bold hover:bg-primary-dark transition shadow-md hover:shadow-lg">
                Unggah Foto
            </button>
        </div>
    </form>
</div>

<script>
    // Show selected filename
    document.querySelector('input[type="file"]').addEventListener('change', function(e) {
        let fileName = e.target.files[0] ? e.target.files[0].name : 'Belum ada file dipilih';
        let fileNameEl = document.getElementById('file-name');
        fileNameEl.textContent = fileName;
        fileNameEl.classList.remove('hidden');
    });
</script>

@endsection
