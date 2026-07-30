@extends('layouts.public')

@section('title', 'Website Resmi Desa Bora')

@section('content')

<!-- 1. Hero Section -->
<section class="relative w-full h-[600px] md:h-[700px] lg:h-[800px] overflow-hidden">
    <!-- Hero Background Image -->
    <img src="{{ asset('images/bg-beranda.webp') }}" alt="Pemandangan Desa Bora" class="absolute inset-0 w-full h-full object-cover object-center">
    
    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-black/10"></div>
    
    <!-- Hero Content -->
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 mt-16">
        <h1 class="text-4xl md:text-5xl lg:text-7xl text-white mb-4 tracking-tight font-bold">
            Jelajahi Pesona Desa Bora
        </h1>
        <p class="text-lg md:text-xl text-white/90 mb-10 max-w-2xl font-light">
            Harmoni budaya Kerajaan Sigi dan keindahan alam di jantung Kabupaten Sigi.
        </p>
        
        <!-- Pill Search/Action Bar -->
        <div class="bg-white p-2 rounded-full shadow-2xl flex flex-col sm:flex-row items-center w-full max-w-2xl gap-2 transition-transform hover:scale-[1.01]">
            <div class="flex-grow px-6 py-2 text-left w-full sm:w-auto">
                <span class="text-sm font-semibold text-gray-800 block">Cari Informasi</span>
                <span class="text-xs text-gray-500">Sejarah, Berita, Transparansi...</span>
            </div>
            <button class="bg-primary hover:bg-primary-dark text-white rounded-full px-8 py-4 font-medium transition w-full sm:w-auto">
                Cari
            </button>
        </div>
        
        <!-- Quick Link Buttons -->
        <div class="flex gap-4 mt-8">
            <a href="/profil/sejarah" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-full font-medium transition text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Jelajahi Profil
            </a>
            <a href="/kabar-desa" class="bg-white text-gray-800 hover:bg-gray-50 px-6 py-3 rounded-full font-medium transition text-sm flex items-center gap-2">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"></path></svg>
                Baca Berita
            </a>
        </div>
    </div>

    <!-- Video Tour Floating Button -->
    <div class="absolute bottom-10 left-10">
        <button onclick="document.getElementById('videoModal').classList.remove('hidden')" class="bg-white/20 backdrop-blur-md text-white border border-white/30 px-4 py-2 rounded-full font-medium text-sm flex items-center gap-3 hover:bg-white/30 transition cursor-pointer shadow-lg hover:shadow-xl">
            <div class="w-8 h-8 rounded-full bg-white text-primary flex items-center justify-center pl-1 shadow-sm">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"></path></svg>
            </div>
            Tonton Video Profil
        </button>
    </div>

    <!-- Video Modal -->
    <div id="videoModal" class="fixed inset-0 z-[100] hidden bg-black/90 flex items-center justify-center p-4 md:p-10 backdrop-blur-sm transition-all duration-300">
        <div class="relative w-full max-w-5xl mx-auto">
            <!-- Tombol Tutup -->
            <button onclick="document.getElementById('videoModal').classList.add('hidden'); document.getElementById('youtubeIframe').src = document.getElementById('youtubeIframe').src;" class="absolute -top-12 right-0 md:-right-4 text-white/80 hover:text-white transition font-semibold flex items-center gap-2 cursor-pointer z-10 bg-white/10 hover:bg-white/20 px-4 py-2 rounded-full backdrop-blur-md">
                <span>Tutup</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            
            <!-- Video Container -->
            <div class="aspect-video rounded-2xl overflow-hidden shadow-2xl border border-white/10 w-full bg-black/50">
                <iframe id="youtubeIframe" class="w-full h-full" src="https://www.youtube.com/embed/wD2CP7SFny4?si=P8KlScsw4k0wzv7d" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

<!-- 2. Profil & Monografi -->
<section class="py-20 px-4 md:px-12 lg:px-20 max-w-7xl mx-auto">
    <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-6">Profil & Monografi Desa</h2>
        <p class="text-gray-600 leading-relaxed text-lg max-w-3xl mx-auto">
            Desa Bora merupakan Ibu Kota Kabupaten Sigi dan pusat Kecamatan Sigi Kota. Sebuah permata yang menggabungkan sejarah panjang dan komitmen kuat terhadap pembangunan warga, dengan luas wilayah ± 63,02 km².
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Feature 1 -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition text-center group">
            <div class="w-16 h-16 mx-auto rounded-full bg-secondary text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <h4 class="text-2xl font-bold text-gray-900 mb-2">2.385 Jiwa</h4>
            <p class="text-gray-500 text-sm">Total penduduk dengan 684 KK, hidup harmonis membangun desa.</p>
        </div>
        <!-- Feature 2 -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition text-center group">
            <div class="w-16 h-16 mx-auto rounded-full bg-secondary text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path></svg>
            </div>
            <h4 class="text-2xl font-bold text-gray-900 mb-2">Pusat Administratif</h4>
            <p class="text-gray-500 text-sm">Berjarak hanya ± 1 km dari Kantor Bupati, menjadi sentral strategis Sigi.</p>
        </div>
        <!-- Feature 3 -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition text-center group">
            <div class="w-16 h-16 mx-auto rounded-full bg-secondary text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h4 class="text-2xl font-bold text-gray-900 mb-2">Pusat Pertanian</h4>
            <p class="text-gray-500 text-sm">Sebanyak 1.095 warga bermatapencaharian sebagai petani, menopang ketahanan pangan.</p>
        </div>
    </div>
</section>

<!-- 3. Sambutan Kepala Desa -->
<section class="py-20 bg-secondary/30 relative">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">
        <div class="bg-white rounded-[40px] shadow-xl overflow-hidden border border-gray-100">
            <div class="flex flex-col md:flex-row">
                <div class="md:w-2/5 h-64 md:h-auto relative">
                    <img src="https://images.unsplash.com/photo-1556157382-97eda2d62296?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Kepala Desa Bora" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent md:hidden"></div>
                </div>
                <div class="md:w-3/5 p-10 md:p-14 flex flex-col justify-center">
                    <span class="text-primary font-bold tracking-wider uppercase text-xs mb-3 block">Sambutan</span>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Kepala Desa Bora</h2>
                    <div class="prose prose-lg text-gray-600 mb-8 max-w-none">
                        <p class="italic text-gray-500 mb-4">"Assalamu'alaikum Warahmatullahi Wabarakatuh,"</p>
                        <p class="mb-4">Selamat datang di website resmi Desa Bora. Kami sangat bangga dapat menghadirkan portal informasi ini sebagai wujud komitmen kami terhadap transparansi, akuntabilitas, dan pelayanan publik yang lebih baik di era digital.</p>
                        <p>Desa Bora memiliki sejarah panjang sejak era Kerajaan Sigi hingga hari ini. Melalui website ini, mari kita bersama-sama membangun desa, mempromosikan potensi daerah, dan memajukan kesejahteraan masyarakat.</p>
                    </div>
                    <div class="flex items-center gap-4 mt-auto border-t border-gray-100 pt-6">
                        <div>
                            <p class="font-bold text-gray-900 text-lg">Bpk. Kusmayadi</p>
                            <p class="text-primary font-medium text-sm">Kepala Desa Bora</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Peta Desa (Google Maps Embed) -->
<section class="py-20">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Peta Wilayah Desa</h2>
            <p class="text-gray-500">Berbatasan dengan Desa Watunonju di utara dan Desa Sibowi di selatan.</p>
        </div>
        
        <div class="w-full h-[400px] md:h-[500px] rounded-[32px] overflow-hidden shadow-lg border border-gray-100 bg-gray-100 relative">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15954.851996540347!2d119.9575!3d-1.011!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d8bebb2b781f8f9%3A0x6b825227d8137ba9!2sBora%2C%20Sigi%20Biromaru%2C%20Sigi%20Regency%2C%20Central%20Sulawesi!5e0!3m2!1sen!2sid!4v1715000000000!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            
            <!-- Disclaimer Warning -->
            <div class="absolute bottom-4 right-4 bg-amber-50/90 backdrop-blur-md border border-amber-200 text-amber-800 p-3 sm:p-4 rounded-2xl shadow-lg max-w-xs sm:max-w-sm flex gap-3 items-start pointer-events-none">
                <svg class="w-5 h-5 shrink-0 mt-0.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <p class="text-[11px] sm:text-xs leading-relaxed font-medium">
                    <strong>Catatan:</strong> Batas wilayah yang ditampilkan pada layanan peta merupakan representasi pihak ketiga dan mungkin memiliki perbedaan dengan batas administratif resmi Desa Bora.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 5. Berita / Kabar Desa -->
<section class="py-20 bg-gray-50 border-y border-gray-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-7xl">
        <h2 class="text-4xl font-bold text-gray-900 mb-2">Kabar Terkini</h2>
        <p class="text-gray-500 mb-12">Berita, pengumuman, dan pencapaian terbaru dari Desa Bora.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            @forelse($latest_posts as $post)
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full group">
                    <div class="relative h-48 overflow-hidden bg-gray-100">
                        @if($post->featured_image)
                            <img src="{{ Str::startsWith($post->featured_image, 'images/') ? asset($post->featured_image) : Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                        @else
                            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80" alt="Placeholder" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                        @endif
                        <div class="absolute top-4 left-4 bg-primary text-white text-xs font-bold px-3 py-1 rounded-full capitalize">{{ $post->category }}</div>
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-center gap-4 text-xs text-gray-400 mb-3 border-b border-gray-100 pb-3">
                            <span class="flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> {{ $post->published_at ? $post->published_at->diffForHumans() : $post->created_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition line-clamp-2">{{ $post->title }}</h3>
                        <p class="text-gray-600 text-sm mb-6 flex-grow line-clamp-3">{{ Str::limit(strip_tags($post->content), 100) }}</p>
                        
                        <button onclick="openNewsModal({{ $post->id }})" class="text-primary font-bold text-sm uppercase tracking-wider flex items-center gap-2 group-hover:gap-3 transition-all cursor-pointer">Baca Selengkapnya <span class="text-xl">→</span></button>
                        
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
                <div class="col-span-full py-8 text-center text-gray-500">
                    Belum ada kabar desa yang diterbitkan.
                </div>
            @endforelse
        </div>
        
        <div class="mt-12">
            <a href="/kabar-desa" class="inline-block border border-gray-300 text-gray-700 hover:border-primary hover:text-primary px-8 py-3 rounded-full font-medium transition">
                Lihat Semua Berita
            </a>
        </div>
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

<!-- 6. Transparansi Dana Desa -->
<section class="py-20 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/2 h-full bg-secondary/50 -z-10 rounded-l-[100px]"></div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        <div class="flex flex-col lg:flex-row gap-12 items-center">
            <div class="lg:w-1/2">
                <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary font-bold text-xs tracking-wider uppercase mb-4">Transparansi Publik</span>
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Realisasi Dana Desa</h2>
                <p class="text-gray-600 mb-8 leading-relaxed text-lg">
                    Komitmen Pemerintah Desa Bora dalam mengelola anggaran secara terbuka dan transparan demi kesejahteraan bersama seluruh lapisan masyarakat.
                </p>
                
                <div class="bg-white p-8 rounded-3xl shadow-lg border border-gray-100 mb-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-primary/10 rounded-bl-[100px] -mr-4 -mt-4"></div>
                    <p class="text-sm text-gray-500 font-medium mb-1">Total Pagu Anggaran Utama</p>
                    <h3 class="text-4xl font-bold text-primary mb-2">Rp1.204.386.000</h3>
                    <div class="flex items-center gap-2 text-sm font-semibold text-green-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Terserap 100% di 3 Dusun
                    </div>
                </div>
                
                <a href="/transparansi" class="text-primary font-bold text-sm uppercase tracking-wider flex items-center gap-2 hover:gap-3 transition-all">
                    Lihat Rincian Penggunaan <span class="text-xl">→</span>
                </a>
            </div>
            
            <div class="lg:w-1/2 w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="w-10 h-10 rounded-full bg-secondary text-primary flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-1">Infrastruktur</h4>
                        <p class="text-xs text-gray-500">Pembangunan Jalan Rabat Beton 800m & Drainase 450m.</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mt-0 sm:mt-8">
                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-1">Kesehatan & Sanitasi</h4>
                        <p class="text-xs text-gray-500">Pengadaan Alkes Posyandu & Pembangunan 2 unit Bak Air Bersih.</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="w-10 h-10 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-1">Sosial Masyarakat</h4>
                        <p class="text-xs text-gray-500">Program Bedah Rumah Sehat 13 Unit untuk keluarga pra-sejahtera.</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mt-0 sm:mt-8">
                        <div class="w-10 h-10 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-1">Fasilitas Umum</h4>
                        <p class="text-xs text-gray-500">Renovasi Rumah Adat & Pemagaran TK/PAUD desa.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. Featured (Sejarah Highlight) -->
<section class="py-20 bg-gray-900 text-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        <div class="flex flex-col-reverse lg:flex-row items-center gap-16">
            <div class="lg:w-1/2">
                <span class="text-primary font-bold text-xs tracking-wider uppercase mb-3 block">Kilas Balik Sejarah</span>
                <h3 class="text-4xl font-bold mb-6 text-white">Peristiwa Perang Bora (1905)</h3>
                <p class="text-gray-300 text-lg mb-8 line-relaxed">
                    Pahlawan desa yang dipimpin oleh tokoh adat <strong>Pue Ngiro</strong> mengorganisasi pasukan pemuda Sigi menggunakan strategi kepung dari pekuburan raja. Perang pecah 7 kali untuk mengusir penjajah Belanda yang melakukan tindakan sewenang-wenang.
                </p>
                <a href="/profil/sejarah" class="inline-block bg-primary hover:bg-primary-dark text-white px-8 py-3 rounded-full font-bold transition">
                    Baca Sejarah Lengkap
                </a>
            </div>
            <div class="lg:w-1/2 w-full">
                <div class="relative w-full h-[400px] rounded-[32px] overflow-hidden group shadow-2xl shadow-black/50">
                    <img src="{{ asset('images/kubur-raja.webp') }}" alt="Sejarah" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 opacity-80">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Top Attractions / Potensi -->
<section class="py-20 max-w-7xl mx-auto px-4 md:px-8">
    <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Potensi & Infrastruktur</h2>
        <p class="text-gray-500">Membangun sarana dan prasarana demi kesejahteraan warga Bora.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Item 1 -->
        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition duration-300 group">
            <div class="h-56 overflow-hidden relative">
                <img src="{{ asset('images/jalan-beton.webp') }}" alt="Infrastruktur" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur rounded-full px-3 py-1.5 text-xs font-bold text-gray-800 flex items-center gap-2 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-primary"></span> Infrastruktur
                </div>
            </div>
            <div class="p-8">
                <h4 class="text-xl font-bold text-gray-900 mb-3">Jalan Rabat Beton</h4>
                <p class="text-sm text-gray-500 mb-6 line-relaxed">Pembangunan jalan mulus di seluruh dusun untuk memperlancar mobilitas warga dan distribusi hasil panen pertanian.</p>
                <a href="/transparansi" class="text-primary font-bold text-sm uppercase tracking-wider flex items-center gap-2 group-hover:gap-3 transition-all">Lihat Detail <span class="text-xl leading-none">→</span></a>
            </div>
        </div>
        <!-- Item 2 -->
        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition duration-300 group">
            <div class="h-56 overflow-hidden relative">
                <img src="{{ asset('images/airpanas-bora.webp') }}" alt="Pariwisata" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur rounded-full px-3 py-1.5 text-xs font-bold text-gray-800 flex items-center gap-2 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-primary"></span> Pariwisata
                </div>
            </div>
            <div class="p-8">
                <h4 class="text-xl font-bold text-gray-900 mb-3">Permandian Air Panas</h4>
                <p class="text-sm text-gray-500 mb-6 line-relaxed">Destinasi wisata lokal dengan sumber air panas belerang alami yang menyehatkan, terletak di kawasan strategis desa.</p>
                <a href="/profil/sejarah" class="text-primary font-bold text-sm uppercase tracking-wider flex items-center gap-2 group-hover:gap-3 transition-all">Lihat Detail <span class="text-xl leading-none">→</span></a>
            </div>
        </div>
        <!-- Item 3 -->
        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition duration-300 group">
            <div class="h-56 overflow-hidden relative">
                <img src="{{ asset('images/berita/posyandu-bora.webp') }}" alt="Kesehatan" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur rounded-full px-3 py-1.5 text-xs font-bold text-gray-800 flex items-center gap-2 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-primary"></span> Fasilitas Kesehatan
                </div>
            </div>
            <div class="p-8">
                <h4 class="text-xl font-bold text-gray-900 mb-3">Posyandu Terpadu</h4>
                <p class="text-sm text-gray-500 mb-6 line-relaxed">Fasilitas pelayanan kesehatan dasar dan penimbangan balita yang dikelola oleh, dari, dan untuk masyarakat desa.</p>
                <a href="/transparansi" class="text-primary font-bold text-sm uppercase tracking-wider flex items-center gap-2 group-hover:gap-3 transition-all">Lihat Detail <span class="text-xl leading-none">→</span></a>
            </div>
        </div>
    </div>
</section>

<!-- 9. Footer Pre-CTA -->
<section>
    <div class="relative w-full h-[400px]">
        <img src="{{ asset('images/pemandangan-bora.webp') }}" alt="Pemandangan Bora" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Mari Bangun Desa Bora</h2>
            <p class="text-white/90 text-lg md:text-xl mb-10 max-w-2xl font-light">
                Pantau terus perkembangan, transparansi dana, dan program kesejahteraan masyarakat melalui portal ini.
            </p>
            <a href="/transparansi" class="bg-primary hover:bg-primary-dark text-white px-10 py-4 rounded-full font-bold transition shadow-xl hover:shadow-primary/30">
                Lihat Data Transparansi
            </a>
        </div>
    </div>
</section>

@endsection
