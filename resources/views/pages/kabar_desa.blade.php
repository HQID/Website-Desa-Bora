@extends('layouts.public')

@section('title', 'Kabar Desa - Website Resmi Desa Bora')

@section('content')

<!-- Header Banner -->
<section class="relative w-full h-[300px] md:h-[400px] overflow-hidden">
    <img src="{{ asset('images/bg-kabar.webp') }}" alt="Kabar Desa" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/60"></div>
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 mt-16">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 tracking-tight">
            Kabar Desa Bora
        </h1>
        <p class="text-lg md:text-xl text-white/90 max-w-2xl font-light">
            Informasi, Berita, Pengumuman, dan Agenda Terbaru seputar Desa Bora.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="py-16 md:py-24 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        
        <!-- Category Filter -->
        <div class="flex flex-wrap items-center justify-center gap-4 mb-12">
            <a href="#" class="px-6 py-2 bg-primary text-white font-medium rounded-full shadow-md transition">Semua Berita</a>
            <a href="#" class="px-6 py-2 bg-white text-gray-600 hover:text-primary font-medium rounded-full shadow-sm border border-gray-200 transition">Pembangunan</a>
            <a href="#" class="px-6 py-2 bg-white text-gray-600 hover:text-primary font-medium rounded-full shadow-sm border border-gray-200 transition">Kesehatan</a>
            <a href="#" class="px-6 py-2 bg-white text-gray-600 hover:text-primary font-medium rounded-full shadow-sm border border-gray-200 transition">Pengumuman</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($posts as $post)
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full group">
                    <div class="relative h-56 overflow-hidden bg-gray-100">
                        @if($post->featured_image)
                            <img src="{{ Str::startsWith($post->featured_image, 'images/') ? asset($post->featured_image) : Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                        @else
                            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80" alt="Placeholder" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                        @endif
                        <div class="absolute top-4 left-4 bg-primary text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm capitalize">{{ $post->category }}</div>
                    </div>
                    <div class="p-8 flex flex-col flex-grow">
                        <div class="flex items-center gap-4 text-xs text-gray-400 mb-4 border-b border-gray-100 pb-4">
                            <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> {{ $post->published_at ? $post->published_at->translatedFormat('d F Y') : $post->created_at->translatedFormat('d F Y') }}</span>
                            <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg> Admin Desa</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition line-clamp-2">{{ $post->title }}</h3>
                        <p class="text-gray-600 text-sm mb-6 flex-grow line-clamp-3">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                        <button onclick="openNewsModal({{ $post->id }})" class="text-primary font-bold text-sm uppercase tracking-wider flex items-center gap-2 group-hover:gap-3 transition-all cursor-pointer">Baca Lengkap <span class="text-xl">→</span></button>
                        
                        <!-- Hidden data for modal -->
                        <div id="news-data-{{ $post->id }}" class="hidden" 
                             data-title="{{ $post->title }}" 
                             data-date="{{ $post->published_at ? $post->published_at->translatedFormat('d F Y') : $post->created_at->translatedFormat('d F Y') }}"
                             data-image="{{ $post->featured_image ? (Str::startsWith($post->featured_image, 'images/') ? asset($post->featured_image) : Storage::url($post->featured_image)) : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80' }}">
                            {!! $post->content !!}
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <p class="text-gray-500 text-lg">Belum ada kabar desa yang diterbitkan.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
            <div class="flex justify-center mt-12">
                {{ $posts->links() }}
            </div>
        @endif

    </div>

    <!-- News Detail Pop-up Modal -->
    <div id="newsModal" class="fixed inset-0 z-[100] hidden bg-black/80 flex items-center justify-center p-4 md:p-10 backdrop-blur-sm transition-all duration-300">
        <div class="relative w-full max-w-4xl max-h-[90vh] bg-white rounded-3xl overflow-hidden shadow-2xl flex flex-col md:flex-row">
            <!-- Close Button -->
            <button onclick="closeNewsModal()" class="absolute top-4 right-4 md:top-6 md:right-6 w-10 h-10 bg-black/10 hover:bg-red-500 text-gray-700 hover:text-white rounded-full flex items-center justify-center transition cursor-pointer z-10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            
            <!-- Image Side -->
            <div class="w-full md:w-2/5 h-64 md:h-auto relative bg-gray-100">
                <img id="modalImage" src="" alt="News Image" class="absolute inset-0 w-full h-full object-cover">
            </div>
            
            <!-- Content Side -->
            <div class="w-full md:w-3/5 p-8 md:p-12 overflow-y-auto max-h-[60vh] md:max-h-[90vh]">
                <div class="flex items-center gap-4 text-xs text-gray-500 mb-6 border-b border-gray-100 pb-4">
                    <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> <span id="modalDate"></span></span>
                    <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg> Admin Desa</span>
                </div>
                
                <h2 id="modalTitle" class="text-2xl md:text-3xl font-bold text-gray-900 mb-6 leading-snug"></h2>
                
                <div id="modalContent" class="prose prose-gray max-w-none text-gray-600 text-sm leading-relaxed">
                    <!-- Content goes here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function openNewsModal(postId) {
            const dataDiv = document.getElementById('news-data-' + postId);
            if(dataDiv) {
                document.getElementById('modalTitle').innerText = dataDiv.getAttribute('data-title');
                document.getElementById('modalDate').innerText = dataDiv.getAttribute('data-date');
                document.getElementById('modalImage').src = dataDiv.getAttribute('data-image');
                document.getElementById('modalContent').innerHTML = dataDiv.innerHTML;
                
                document.getElementById('newsModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Prevent scrolling under modal
            }
        }

        function closeNewsModal() {
            document.getElementById('newsModal').classList.add('hidden');
            document.body.style.overflow = 'auto'; // Restore scrolling
        }
        
        // Close on outside click
        document.getElementById('newsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeNewsModal();
            }
        });
    </script>
</section>

@endsection
