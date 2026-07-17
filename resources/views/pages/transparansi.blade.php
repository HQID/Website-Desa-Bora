@extends('layouts.public')

@section('title', 'Transparansi Dana Desa - Website Resmi Desa Bora')

@section('content')

<!-- Header Banner -->
<section class="relative w-full h-[300px] md:h-[400px] overflow-hidden">
    <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" alt="Transparansi Dana" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/60"></div>
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 mt-16">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 tracking-tight">
            Transparansi Dana Desa
        </h1>
        <p class="text-lg md:text-xl text-white/90 max-w-2xl font-light">
            Komitmen wujudkan tata kelola pemerintahan desa yang bersih, terbuka, dan akuntabel.
        </p>
    </div>
</section>

<!-- Ringkasan Anggaran -->
<section class="py-16 md:py-24 bg-white relative">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        <div class="bg-primary/5 border border-primary/20 rounded-[40px] p-8 md:p-16 text-center max-w-4xl mx-auto shadow-sm relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-primary/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-primary/10 rounded-full blur-3xl"></div>
            
            <span class="inline-block py-1 px-3 rounded-full bg-primary text-white font-bold text-xs tracking-wider uppercase mb-6 relative z-10">Tahun Anggaran Berjalan</span>
            <h2 class="text-3xl font-bold text-gray-900 mb-2 relative z-10">Pagu Total Anggaran Utama</h2>
            <p class="text-gray-500 mb-8 relative z-10">Sumber pendanaan dari APBN, APBD, dan Pendapatan Asli Desa.</p>
            
            <div class="text-5xl md:text-7xl font-black text-primary mb-6 tracking-tight relative z-10">
                Rp 1.204.386.000
            </div>
            
            <div class="flex justify-center items-center gap-2 text-lg font-semibold text-green-600 bg-white inline-flex px-6 py-3 rounded-2xl shadow-sm border border-green-100 relative z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Terserap 100% Sesuai RKPDes
            </div>
        </div>
    </div>
</section>

<!-- Realisasi Pembangunan -->
<section class="py-16 bg-gray-50" id="pembangunan">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Realisasi Pembangunan Fisik</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Penggunaan dana difokuskan pada lima pilar utama untuk meningkatkan kesejahteraan, konektivitas, dan kesehatan masyarakat desa.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Pembangunan 1 -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Infrastruktur Jalan</h3>
                <p class="text-gray-600 mb-4 line-relaxed">Pembangunan jalan Rabat Beton sepanjang 800 meter yang menghubungkan area pertanian warga dengan jalan utama kabupaten, mengurangi biaya transportasi hasil panen.</p>
                <div class="flex flex-wrap gap-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-md">Dusun 1 & 2</span>
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-md">100% Selesai</span>
                </div>
            </div>

            <!-- Pembangunan 2 -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Drainase & Sanitasi</h3>
                <p class="text-gray-600 mb-4 line-relaxed">Pembangunan drainase desa sepanjang 450 meter untuk mencegah genangan air saat musim hujan serta pendirian fasilitas MCK Umum bagi warga.</p>
                <div class="flex flex-wrap gap-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-md">Lingkar Desa</span>
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-md">100% Selesai</span>
                </div>
            </div>

            <!-- Pembangunan 3 -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="w-14 h-14 bg-cyan-50 text-cyan-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Fasilitas Air Bersih</h3>
                <p class="text-gray-600 mb-4 line-relaxed">Pembangunan 2 unit Bak Air Bersih beserta sistem perpipaan untuk mengalirkan mata air pegunungan langsung ke pemukiman warga.</p>
                <div class="flex flex-wrap gap-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-md">Dusun 3</span>
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-md">100% Selesai</span>
                </div>
            </div>

            <!-- Pembangunan 4 -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Fasilitas Umum & Sosial</h3>
                <p class="text-gray-600 mb-4 line-relaxed">Pembangunan Balai Pertemuan Dusun baru, renovasi total Rumah Adat, dan pembuatan pagar permanen untuk PAUD/TK desa.</p>
                <div class="flex flex-wrap gap-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-md">Pusat Desa</span>
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-md">100% Selesai</span>
                </div>
            </div>

            <!-- Pembangunan 5 -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition lg:col-span-2">
                <div class="w-14 h-14 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Kesehatan & Pemukiman Layak</h3>
                <p class="text-gray-600 mb-4 line-relaxed">Pengadaan Alat Kesehatan (Alkes) modern untuk Posyandu di setiap dusun guna menekan angka stunting. Selain itu, pemerintah desa juga mengeksekusi program Bedah Rumah Sehat sebanyak 13 unit bagi keluarga pra-sejahtera.</p>
                <div class="flex flex-wrap gap-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-md">Tersebar</span>
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-md">100% Selesai</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Galeri Dokumentasi -->
<section class="py-16 md:py-24 bg-white" id="galeri">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Galeri Dokumentasi Proyek</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Foto-foto bukti fisik progres pembangunan dan kegiatan pemerintahan desa.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($galleries as $gallery)
                <div class="bg-gray-50 rounded-2xl overflow-hidden shadow-sm group border border-gray-100">
                    <div class="aspect-w-4 aspect-h-3 relative overflow-hidden bg-gray-200">
                        <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                            <div>
                                <h3 class="text-white font-bold text-lg leading-tight mb-2 transform translate-y-4 group-hover:translate-y-0 transition duration-300">{{ $gallery->title }}</h3>
                                @if($gallery->caption)
                                    <p class="text-white/80 text-sm line-clamp-2 transform translate-y-4 group-hover:translate-y-0 transition duration-300 delay-75">{{ $gallery->caption }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <p class="text-gray-500 text-lg">Belum ada dokumentasi foto yang diunggah.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
