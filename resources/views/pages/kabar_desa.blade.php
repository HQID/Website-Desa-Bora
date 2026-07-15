@extends('layouts.public')

@section('title', 'Kabar Desa - Website Resmi Desa Bora')

@section('content')

<!-- Header Banner -->
<section class="relative w-full h-[300px] md:h-[400px] overflow-hidden">
    <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" alt="Kabar Desa" class="absolute inset-0 w-full h-full object-cover">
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
            <!-- Card 1 -->
            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full group">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1588880331179-bc9b93a8cb5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Berita" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 left-4 bg-primary text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">Pembangunan</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <div class="flex items-center gap-4 text-xs text-gray-400 mb-4 border-b border-gray-100 pb-4">
                        <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> 12 Juli 2026</span>
                        <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg> Admin Desa</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition line-clamp-2">Penyelesaian Rabat Beton Sepanjang 300m di Dusun 2</h3>
                    <p class="text-gray-600 text-sm mb-6 flex-grow line-clamp-3">Pemerintah Desa Bora bersama warga Dusun 2 telah sukses menyelesaikan proyek gotong royong pengecoran jalan rabat beton yang bersumber dari Dana Desa tahap awal.</p>
                    <a href="#" class="text-primary font-bold text-sm uppercase tracking-wider flex items-center gap-2 group-hover:gap-3 transition-all">Baca Lengkap <span class="text-xl">→</span></a>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full group">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1601056586321-df691df0f027?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Berita" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 left-4 bg-blue-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">Kesehatan</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <div class="flex items-center gap-4 text-xs text-gray-400 mb-4 border-b border-gray-100 pb-4">
                        <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> 10 Juli 2026</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition line-clamp-2">Pengadaan Alat Kesehatan Baru untuk 3 Posyandu</h3>
                    <p class="text-gray-600 text-sm mb-6 flex-grow line-clamp-3">Sebagai upaya mencegah stunting, Desa Bora mendistribusikan alat ukur dan timbangan digital akurasi tinggi ke seluruh posyandu yang ada di setiap dusun.</p>
                    <a href="#" class="text-primary font-bold text-sm uppercase tracking-wider flex items-center gap-2 group-hover:gap-3 transition-all">Baca Lengkap <span class="text-xl">→</span></a>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full group">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1534073828943-f801091bb18c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Berita" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 left-4 bg-orange-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">Bantuan</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <div class="flex items-center gap-4 text-xs text-gray-400 mb-4 border-b border-gray-100 pb-4">
                        <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> 05 Juli 2026</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition line-clamp-2">Bedah 13 Rumah Warga Kurang Mampu Telah Rampung</h3>
                    <p class="text-gray-600 text-sm mb-6 flex-grow line-clamp-3">Program bedah rumah sehat tahap pertama tahun ini telah diserahterimakan kepada 13 keluarga penerima manfaat.</p>
                    <a href="#" class="text-primary font-bold text-sm uppercase tracking-wider flex items-center gap-2 group-hover:gap-3 transition-all">Baca Lengkap <span class="text-xl">→</span></a>
                </div>
            </div>
            
            <!-- Card 4 -->
            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full group">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1577563908411-5077b6dc7624?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Berita" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 left-4 bg-green-600 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">Pertanian</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <div class="flex items-center gap-4 text-xs text-gray-400 mb-4 border-b border-gray-100 pb-4">
                        <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> 28 Juni 2026</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition line-clamp-2">Penyaluran Bibit Jagung Hibrida kepada Kelompok Tani</h3>
                    <p class="text-gray-600 text-sm mb-6 flex-grow line-clamp-3">Untuk meningkatkan produktivitas panen, desa menyalurkan 2 ton bibit unggul kepada perwakilan kelompok tani dari seluruh dusun.</p>
                    <a href="#" class="text-primary font-bold text-sm uppercase tracking-wider flex items-center gap-2 group-hover:gap-3 transition-all">Baca Lengkap <span class="text-xl">→</span></a>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-12">
            <nav class="flex items-center gap-2">
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-200 text-gray-400 hover:text-primary hover:border-primary transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-primary text-white font-bold shadow-md">1</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-200 text-gray-600 hover:bg-gray-50 transition">2</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-200 text-gray-600 hover:bg-gray-50 transition">3</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full border border-gray-200 text-gray-400 hover:text-primary hover:border-primary transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </nav>
        </div>

    </div>
</section>

@endsection
