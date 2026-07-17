@extends('layouts.admin')

@section('title', isset($post) ? 'Edit Kabar Desa' : 'Tulis Kabar Baru')

@section('content')

<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('admin.posts.index') }}" class="p-2 text-gray-500 hover:text-gray-900 hover:bg-white rounded-xl transition border border-transparent hover:border-gray-200 hover:shadow-sm">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div>
        <h2 class="text-2xl font-bold text-gray-900">{{ isset($post) ? 'Edit Kabar' : 'Tulis Kabar Baru' }}</h2>
        <p class="text-gray-500 mt-1">Isi detail kabar atau berita yang akan ditayangkan.</p>
    </div>
</div>

<form action="{{ isset($post) ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    @csrf
    @if(isset($post))
        @method('PUT')
    @endif

    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            
            <div class="mb-6">
                <label for="title" class="block text-sm font-semibold text-gray-900 mb-2">Judul Kabar/Berita <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title ?? '') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring focus:ring-primary/20 transition @error('title') border-red-500 @enderror" 
                       placeholder="Masukkan judul kabar desa...">
                @error('title')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-2">
                <label for="content" class="block text-sm font-semibold text-gray-900 mb-2">Isi Konten <span class="text-red-500">*</span></label>
                <textarea id="content" name="content" required rows="15"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring focus:ring-primary/20 transition @error('content') border-red-500 @enderror"
                          placeholder="Tulis isi berita di sini...">{{ old('content', $post->content ?? '') }}</textarea>
                <p class="text-xs text-gray-500 mt-2">Anda dapat menggunakan paragraf biasa. Untuk saat ini hanya teks standar yang didukung.</p>
                @error('content')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

    <!-- Sidebar Settings -->
    <div class="space-y-6">
        
        <!-- Publish Settings -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Pengaturan Tayang</h3>
            
            <div class="mb-5">
                <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">Status</label>
                <select id="status" name="status" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-primary focus:ring focus:ring-primary/20 transition bg-white">
                    <option value="published" {{ old('status', $post->status ?? '') == 'published' ? 'selected' : '' }}>Publik (Tayang)</option>
                    <option value="draft" {{ old('status', $post->status ?? '') == 'draft' ? 'selected' : '' }}>Draft (Simpan Sementara)</option>
                </select>
            </div>

            <div class="mb-5">
                <label for="category" class="block text-sm font-semibold text-gray-900 mb-2">Kategori</label>
                <select id="category" name="category" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-primary focus:ring focus:ring-primary/20 transition bg-white">
                    <option value="berita" {{ old('category', $post->category ?? '') == 'berita' ? 'selected' : '' }}>Berita</option>
                    <option value="pengumuman" {{ old('category', $post->category ?? '') == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    <option value="agenda" {{ old('category', $post->category ?? '') == 'agenda' ? 'selected' : '' }}>Agenda</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-primary text-white px-4 py-3 rounded-xl font-bold hover:bg-primary-dark transition shadow-md hover:shadow-lg">
                {{ isset($post) ? 'Simpan Perubahan' : 'Terbitkan Kabar' }}
            </button>
        </div>

        <!-- Featured Image -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Foto Sampul</h3>
            
            @if(isset($post) && $post->featured_image)
                <div class="mb-4 rounded-xl overflow-hidden border border-gray-200">
                    <img src="{{ Storage::url($post->featured_image) }}" alt="Thumbnail" class="w-full h-auto object-cover">
                </div>
            @endif

            <label class="block text-sm font-semibold text-gray-900 mb-2">Pilih Foto</label>
            <input type="file" name="featured_image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition">
            <p class="text-xs text-gray-500 mt-3 leading-relaxed">Format yang didukung: JPG, PNG, WEBP. Maksimal ukuran 2MB.</p>
            @error('featured_image')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

    </div>

</form>

@endsection
