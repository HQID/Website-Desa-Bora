@extends('layouts.public')

@section('title', 'Infografis Data Desa - Website Resmi Desa Bora')

@section('content')

<!-- Header Banner -->
<section class="relative w-full h-[300px] md:h-[400px] overflow-hidden">
    <img src="{{ asset('images/welcomebora.webp') }}" alt="Data Infografis" class="absolute inset-0 w-full h-full object-cover object-center">
    <div class="absolute inset-0 bg-black/60"></div>
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 mt-16">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 tracking-tight">
            Infografis Desa Bora
        </h1>
        <p class="text-lg md:text-xl text-white/90 max-w-2xl font-light">
            Visualisasi data kependudukan, pendidikan, dan mata pencaharian warga.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        
        <div class="mb-12 text-center">
            <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary font-bold text-sm tracking-wider uppercase mb-4">
                Update Data Terbaru
            </span>
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Statistik Kependudukan</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Total Penduduk Desa Bora adalah <strong>{{ number_format(($stats['laki_laki']->value ?? 0) + ($stats['perempuan']->value ?? 0), 0, ',', '.') }} Jiwa</strong> berdasarkan rekapitulasi data terakhir.</p>
        </div>

        <!-- Population Highlight Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
            <div class="bg-blue-50 rounded-2xl p-6 text-center border border-blue-100 shadow-sm">
                <div class="w-12 h-12 mx-auto bg-blue-500 text-white rounded-full flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <h4 class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($stats['laki_laki']->value ?? 0, 0, ',', '.') }}</h4>
                <p class="text-sm font-medium text-blue-600">Laki-laki</p>
            </div>
            <div class="bg-pink-50 rounded-2xl p-6 text-center border border-pink-100 shadow-sm">
                <div class="w-12 h-12 mx-auto bg-pink-500 text-white rounded-full flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <h4 class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($stats['perempuan']->value ?? 0, 0, ',', '.') }}</h4>
                <p class="text-sm font-medium text-pink-600">Perempuan</p>
            </div>
            <div class="bg-emerald-50 rounded-2xl p-6 text-center border border-emerald-100 shadow-sm">
                <div class="w-12 h-12 mx-auto bg-emerald-500 text-white rounded-full flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h4 class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($stats['kk']->value ?? 0, 0, ',', '.') }}</h4>
                <p class="text-sm font-medium text-emerald-600">Kepala Keluarga (KK)</p>
            </div>
            <div class="bg-amber-50 rounded-2xl p-6 text-center border border-amber-100 shadow-sm">
                <div class="w-12 h-12 mx-auto bg-amber-500 text-white rounded-full flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <h4 class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($stats['rtm']->value ?? 0, 0, ',', '.') }}</h4>
                <p class="text-sm font-medium text-amber-600">Rumah Tangga Miskin</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            
            <!-- Chart 1: Gender (Pie) -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-lg font-bold text-gray-900 mb-6 text-center border-b border-gray-100 pb-4">Distribusi Gender</h3>
                <div class="relative h-64 w-full">
                    <canvas id="genderChart"></canvas>
                </div>
                <div class="mt-6 text-center">
                    <div class="flex justify-between items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg mb-2">
                        <span class="font-medium">Laki-laki</span>
                        <span class="font-bold">{{ number_format($stats['laki_laki']->value ?? 0, 0, ',', '.') }} Jiwa</span>
                    </div>
                    <div class="flex justify-between items-center px-4 py-2 bg-pink-50 text-pink-700 rounded-lg">
                        <span class="font-medium">Perempuan</span>
                        <span class="font-bold">{{ number_format($stats['perempuan']->value ?? 0, 0, ',', '.') }} Jiwa</span>
                    </div>
                </div>
            </div>

            <!-- Chart 2: Pendidikan (Bar) -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 lg:col-span-2">
                <h3 class="text-lg font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Tingkat Pendidikan Penduduk</h3>
                <div class="relative h-64 md:h-80 w-full">
                    <canvas id="pendidikanChart"></canvas>
                </div>
            </div>

            <!-- Chart 3: Pekerjaan (Horizontal Bar) -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 lg:col-span-3">
                <h3 class="text-lg font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Mata Pencaharian Utama</h3>
                <div class="relative h-80 md:h-[400px] w-full">
                    <canvas id="pekerjaanChart"></canvas>
                </div>
            </div>

        </div>

        <!-- Indeks Desa Membangun (IDM) -->
        <div class="mb-16 border-t border-gray-100 pt-16">
            <div class="text-center mb-10">
                <span class="inline-block py-1 px-3 rounded-full bg-indigo-100 text-indigo-700 font-bold text-sm tracking-wider uppercase mb-4">
                    Status Desa 2020
                </span>
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Indeks Desa Membangun (IDM)</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">Skoring ketahanan sosial, ekonomi, dan lingkungan Desa Bora berdasarkan standar kementerian.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Skor Total Card -->
                <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-lg flex flex-col justify-center items-center text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -mr-10 -mt-10"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full -ml-8 -mb-8"></div>
                    
                    <h3 class="text-indigo-100 font-medium mb-2 uppercase tracking-widest text-sm">Status Desa</h3>
                    <h4 class="text-4xl md:text-5xl font-bold mb-6">Maju</h4>
                    
                    <div class="w-full h-px bg-indigo-500/50 mb-6"></div>
                    
                    <h3 class="text-indigo-100 font-medium mb-1 text-sm">Skor Indeks Desa</h3>
                    <div class="text-5xl font-black tracking-tight">0,734</div>
                </div>
                
                <!-- Rincian Indeks -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between text-sm font-bold text-gray-700 mb-1">
                                <span>IKS (Ketahanan Sosial)</span>
                                <span class="text-blue-600">0,9029</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full" style="width: 90%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm font-bold text-gray-700 mb-1">
                                <span>IKE (Ketahanan Ekonomi)</span>
                                <span class="text-pink-500">0,6333</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-pink-500 h-2 rounded-full" style="width: 63%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm font-bold text-gray-700 mb-1">
                                <span>IKL (Ketahanan Lingkungan)</span>
                                <span class="text-emerald-500">0,6667</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-emerald-500 h-2 rounded-full" style="width: 66%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative h-48 w-full flex flex-col items-center">
                        <canvas id="idmChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peta Sosial & Kesehatan -->
        <div class="mb-16">
            <div class="text-center mb-8 border-t border-gray-100 pt-10">
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Peta Sosial & Kesehatan</h3>
                <p class="text-gray-500">Gambaran sasaran kesehatan primer dan pendidikan usia dini.</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <!-- PAUD -->
                <div class="bg-teal-50 rounded-3xl p-6 text-center border border-teal-100 shadow-sm relative overflow-hidden group hover:-translate-y-1 transition-transform">
                    <div class="w-14 h-14 mx-auto bg-teal-700 text-white rounded-full flex items-center justify-center mb-4 shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h4 class="text-3xl font-bold text-teal-900 mb-1">1</h4>
                    <p class="text-xs md:text-sm font-bold text-teal-700 uppercase tracking-wide">Jumlah PAUD</p>
                </div>

                <!-- Posyandu -->
                <div class="bg-emerald-50 rounded-3xl p-6 text-center border border-emerald-100 shadow-sm relative overflow-hidden group hover:-translate-y-1 transition-transform">
                    <div class="w-14 h-14 mx-auto bg-emerald-600 text-white rounded-full flex items-center justify-center mb-4 shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h4 class="text-3xl font-bold text-emerald-900 mb-1">1</h4>
                    <p class="text-xs md:text-sm font-bold text-emerald-700 uppercase tracking-wide">Jumlah Posyandu</p>
                </div>

                <!-- Balita -->
                <div class="bg-green-50 rounded-3xl p-6 text-center border border-green-100 shadow-sm relative overflow-hidden group hover:-translate-y-1 transition-transform">
                    <div class="w-14 h-14 mx-auto bg-green-500 text-white rounded-full flex items-center justify-center mb-4 shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-3xl font-bold text-green-900 mb-1">143</h4>
                    <p class="text-xs md:text-sm font-bold text-green-700 uppercase tracking-wide">Balita (Jiwa)</p>
                </div>

                <!-- Ibu Hamil -->
                <div class="bg-cyan-50 rounded-3xl p-6 text-center border border-cyan-100 shadow-sm relative overflow-hidden group hover:-translate-y-1 transition-transform">
                    <div class="w-14 h-14 mx-auto bg-cyan-400 text-white rounded-full flex items-center justify-center mb-4 shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <h4 class="text-3xl font-bold text-cyan-900 mb-1">27</h4>
                    <p class="text-xs md:text-sm font-bold text-cyan-700 uppercase tracking-wide">Ibu Hamil (Jiwa)</p>
                </div>
            </div>
        </div>

        <!-- Tables Section: Sarana & Organisasi -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Table 1: Kondisi Sarana dan Prasarana -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-primary/5 p-6 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Sarana & Prasarana</h3>
                    <span class="bg-white px-3 py-1 rounded-full text-xs font-bold text-primary shadow-sm">Data Fisik</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-sm">
                                <th class="p-4 font-semibold w-3/5">Uraian / Fasilitas</th>
                                <th class="p-4 font-semibold text-center w-1/5">Jumlah</th>
                                <th class="p-4 font-semibold text-center w-1/5">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Balai Desa</td><td class="p-4 text-center">1 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Kantor Desa</td><td class="p-4 text-center">1 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Sekolah Dasar (SD / Ibtidaiyah)</td><td class="p-4 text-center">3 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Sarana Air Bersih</td><td class="p-4 text-center">2 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Gedung Masjid</td><td class="p-4 text-center">3 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Musolla</td><td class="p-4 text-center">3 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Rumah Adat</td><td class="p-4 text-center">1 Unit</td><td class="p-4 text-center"><span class="text-red-600 bg-red-50 px-2 py-1 rounded-md text-xs font-bold">Rusak</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Kantor Bidang Kehutanan</td><td class="p-4 text-center">1 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Poskesdes</td><td class="p-4 text-center">1 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Puskesmas Pembantu</td><td class="p-4 text-center">1 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Lapangan Sepak Bola</td><td class="p-4 text-center">1 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">TK / PAUD</td><td class="p-4 text-center">1 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">SMP / Tsanawiyah</td><td class="p-4 text-center">2 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">SMA / SMK</td><td class="p-4 text-center">2 Unit</td><td class="p-4 text-center"><span class="text-green-600 bg-green-50 px-2 py-1 rounded-md text-xs font-bold">Baik</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Table 2: Organisasi -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden h-fit">
                <div class="bg-primary/5 p-6 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Lembaga & Organisasi</h3>
                    <span class="bg-white px-3 py-1 rounded-full text-xs font-bold text-primary shadow-sm">Desa Bora</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-sm">
                                <th class="p-4 font-semibold w-3/4">Nama Lembaga / Organisasi</th>
                                <th class="p-4 font-semibold text-center w-1/4">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Lembaga Adat</td><td class="p-4 text-center font-bold text-gray-900">1</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Badan Permusyawaratan Desa (BPD)</td><td class="p-4 text-center font-bold text-gray-900">1</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">PKK</td><td class="p-4 text-center font-bold text-gray-900">1</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Karang Taruna</td><td class="p-4 text-center font-bold text-gray-900">1</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">WIA</td><td class="p-4 text-center font-bold text-gray-900">1</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">BUMDES</td><td class="p-4 text-center font-bold text-gray-900">1</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Pencinta Alam</td><td class="p-4 text-center font-bold text-gray-900">2</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">RISMA</td><td class="p-4 text-center font-bold text-gray-900">1</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium">Pemuda Pencinta Seni Budaya</td><td class="p-4 text-center font-bold text-gray-900">1</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Include Chart.js via CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // 1. Gender Chart (Pie)
        const ctxGender = document.getElementById('genderChart').getContext('2d');
        new Chart(ctxGender, {
            type: 'doughnut',
            data: {
                labels: ['Laki-laki', 'Perempuan'],
                datasets: [{
                    data: [{{ $stats['laki_laki']->value ?? 0 }}, {{ $stats['perempuan']->value ?? 0 }}],
                    backgroundColor: ['#3b82f6', '#ec4899'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                cutout: '65%'
            }
        });

        // 2. Pendidikan Chart (Bar)
        const ctxPendidikan = document.getElementById('pendidikanChart').getContext('2d');
        new Chart(ctxPendidikan, {
            type: 'bar',
            data: {
                labels: [
                    'SD/Sederajat', 
                    'SLTP', 
                    'SLTA', 
                    'D1',
                    'D2',
                    'D3',
                    'S1',
                    'S2',
                    'S3'
                ],
                datasets: [{
                    label: 'Jumlah Penduduk (Orang)',
                    data: [
                        {{ $stats['edu_sd']->value ?? 0 }},
                        {{ $stats['edu_sltp']->value ?? 0 }},
                        {{ $stats['edu_slta']->value ?? 0 }},
                        {{ $stats['edu_d1']->value ?? 0 }},
                        {{ $stats['edu_d2']->value ?? 0 }},
                        {{ $stats['edu_d3']->value ?? 0 }},
                        {{ $stats['edu_s1']->value ?? 0 }},
                        {{ $stats['edu_s2']->value ?? 0 }},
                        {{ $stats['edu_s3']->value ?? 0 }}
                    ],
                    backgroundColor: '#16a34a', // Primary Green
                    borderRadius: 6,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [4, 4] } },
                    x: { grid: { display: false } }
                }
            }
        });

        // 3. Pekerjaan Chart (Horizontal Bar)
        const ctxPekerjaan = document.getElementById('pekerjaanChart').getContext('2d');
        new Chart(ctxPekerjaan, {
            type: 'bar',
            data: {
                labels: [
                    'Petani', 
                    'Buruh Tani', 
                    'Buruh Harian Lepas', 
                    'Pertukangan',
                    'UMKM',
                    'PNS / Honorer',
                    'Karyawan Swasta',
                    'Pedagang',
                    'Pengemudi / Ojek',
                    'Polri',
                    'TNI'
                ],
                datasets: [{
                    label: 'Jumlah Orang',
                    data: [
                        {{ $stats['job_petani']->value ?? 0 }},
                        {{ $stats['job_buruh_tani']->value ?? 0 }},
                        {{ $stats['job_buruh_harian']->value ?? 0 }},
                        {{ $stats['job_pertukangan']->value ?? 0 }},
                        {{ $stats['job_umkm']->value ?? 0 }},
                        {{ $stats['job_pns']->value ?? 0 }},
                        {{ $stats['job_karyawan']->value ?? 0 }},
                        {{ $stats['job_pedagang']->value ?? 0 }},
                        {{ $stats['job_ojek']->value ?? 0 }},
                        {{ $stats['job_polri']->value ?? 0 }},
                        {{ $stats['job_tni']->value ?? 0 }}
                    ],
                    backgroundColor: [
                        '#15803d', '#16a34a', '#22c55e', '#4ade80', '#86efac',
                        '#3b82f6', '#0ea5e9', '#f59e0b', '#f97316', '#ef4444', '#b91c1c'
                    ],
                    borderRadius: 6,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { beginAtZero: true, grid: { borderDash: [4, 4] } },
                    y: { grid: { display: false } }
                }
            }
        });

        // 4. IDM Chart (Pie)
        const ctxIdm = document.getElementById('idmChart').getContext('2d');
        new Chart(ctxIdm, {
            type: 'pie',
            data: {
                labels: ['IKS (34%)', 'IKE (33%)', 'IKL (33%)'],
                datasets: [{
                    data: [34, 33, 33],
                    backgroundColor: ['#3b82f6', '#ec4899', '#10b981'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right' }
                }
            }
        });
    });
</script>

@endsection
