@extends('layouts.public')

@section('title', 'Transparansi Dana Desa - Website Resmi Desa Bora')

@section('content')

<!-- Header Banner -->
<section class="relative w-full h-[300px] md:h-[400px] overflow-hidden">
    <img src="{{ asset('images/bg-kabar.webp') }}" alt="Transparansi Dana" class="absolute inset-0 w-full h-full object-cover">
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
            
            <span class="inline-block py-1 px-3 rounded-full bg-primary text-white font-bold text-xs tracking-wider uppercase mb-6 relative z-10">Tahun Anggaran 2021</span>
            <h2 class="text-3xl font-bold text-gray-900 mb-2 relative z-10">Pagu Total Anggaran Utama</h2>
            <p class="text-gray-500 mb-8 relative z-10">Realisasi penyerapan dana desa untuk 3 wilayah dusun.</p>
            
            <div class="text-5xl md:text-7xl font-black text-primary mb-6 tracking-tight relative z-10">
                Rp 1.204.386.000
            </div>
            
            <div class="flex justify-center items-center gap-2 text-lg font-semibold text-green-600 bg-white inline-flex px-6 py-3 rounded-2xl shadow-sm border border-green-100 relative z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Terserap 100%
            </div>
        </div>
    </div>
</section>

<!-- Rincian APBDesa TA 2020 -->
<section class="py-16 bg-gray-50 border-t border-gray-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Laporan APBDesa TA. 2020</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Detail realisasi Pendapatan dan Belanja Desa Bora pada tahun anggaran 2020.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
            
            <!-- Pendapatan Desa -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Pendapatan Desa</h3>
                <div class="flex flex-col md:flex-row gap-8 items-center">
                    <div class="w-full md:w-1/2 relative h-48">
                        <canvas id="pendapatanChart"></canvas>
                    </div>
                    <div class="w-full md:w-1/2">
                        <table class="w-full text-sm text-left">
                            <tbody>
                                <tr class="border-b border-gray-50">
                                    <td class="py-2 font-semibold text-gray-700 flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#1e40af]"></span> Dana Desa</td>
                                    <td class="py-2 text-right text-gray-900">Rp 791.180.000</td>
                                </tr>
                                <tr class="border-b border-gray-50">
                                    <td class="py-2 font-semibold text-gray-700 flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#10b981]"></span> ADD</td>
                                    <td class="py-2 text-right text-gray-900">Rp 363.556.779</td>
                                </tr>
                                <tr>
                                    <td class="py-2 font-semibold text-gray-700 flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#db2777]"></span> BHP</td>
                                    <td class="py-2 text-right text-gray-900">Rp 7.928.319</td>
                                </tr>
                            </tbody>
                            <tfoot class="font-bold text-gray-900 border-t-2 border-gray-200">
                                <tr>
                                    <td class="py-3">Total Pendapatan</td>
                                    <td class="py-3 text-right text-primary">Rp 1.162.665.098</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Belanja Desa -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Belanja Desa</h3>
                <div class="flex flex-col md:flex-row gap-8 items-center">
                    <div class="w-full md:w-1/2 relative h-48">
                        <canvas id="belanjaChart"></canvas>
                    </div>
                    <div class="w-full md:w-1/2">
                        <table class="w-full text-xs sm:text-sm text-left">
                            <tbody>
                                <tr class="border-b border-gray-50">
                                    <td class="py-2 font-semibold text-gray-700 flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#1e3a8a]"></span> Pemerintahan</td>
                                    <td class="py-2 text-right text-gray-900">Rp 340.485.096</td>
                                </tr>
                                <tr class="border-b border-gray-50">
                                    <td class="py-2 font-semibold text-gray-700 flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#9d174d]"></span> Pembangunan</td>
                                    <td class="py-2 text-right text-gray-900">Rp 380.572.000</td>
                                </tr>
                                <tr class="border-b border-gray-50">
                                    <td class="py-2 font-semibold text-gray-700 flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#047857]"></span> Pembinaan</td>
                                    <td class="py-2 text-right text-gray-900">Rp 31.000.002</td>
                                </tr>
                                <tr class="border-b border-gray-50">
                                    <td class="py-2 font-semibold text-gray-700 flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#65a30d]"></span> Pemberdayaan</td>
                                    <td class="py-2 text-right text-gray-900">Rp 22.040.000</td>
                                </tr>
                                <tr>
                                    <td class="py-2 font-semibold text-gray-700 flex items-center gap-2 leading-tight"><span class="w-3 h-3 rounded-full bg-[#b91c1c] shrink-0"></span> Penanggulangan Bencana</td>
                                    <td class="py-2 text-right text-gray-900">Rp 340.588.000</td>
                                </tr>
                            </tbody>
                            <tfoot class="font-bold text-gray-900 border-t-2 border-gray-200">
                                <tr>
                                    <td class="py-3 text-sm">Total Belanja</td>
                                    <td class="py-3 text-right text-primary text-sm">Rp 1.114.685.098</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- Progres Transfer Kas -->
        <div class="bg-gradient-to-br from-primary to-primary-dark rounded-[32px] p-8 md:p-12 shadow-lg text-white">
            <div class="text-center mb-10">
                <h3 class="text-2xl font-bold mb-2">Transfer Rekening Kas Umum Daerah (RKUD) ke Rekening Kas Desa</h3>
                <p class="text-white/80">Alokasi Dana Desa Tahun 2020: <strong>Rp 1.162.665.098</strong></p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Tahap 1 -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center border border-white/20 hover:bg-white/20 transition">
                    <span class="text-red-300 font-bold uppercase tracking-wider text-sm mb-2 block">Tahap 1 (20%)</span>
                    <h4 class="text-2xl font-bold mb-6">Rp 257.654.075</h4>
                    <div class="w-24 h-24 mx-auto relative flex items-center justify-center bg-white/10 rounded-full">
                        <svg class="w-full h-full transform -rotate-90 absolute" viewBox="0 0 36 36">
                            <path class="text-white/20" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="text-white" stroke-dasharray="100, 100" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <span class="font-bold text-xl relative z-10">100%</span>
                    </div>
                    <p class="mt-4 text-sm font-medium">Realisasi Selesai</p>
                </div>

                <!-- Tahap 2 -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center border border-white/20 hover:bg-white/20 transition">
                    <span class="text-red-300 font-bold uppercase tracking-wider text-sm mb-2 block">Tahap 2 (40%)</span>
                    <h4 class="text-2xl font-bold mb-6">Rp 494.221.539</h4>
                    <div class="w-24 h-24 mx-auto relative flex items-center justify-center bg-white/10 rounded-full">
                        <svg class="w-full h-full transform -rotate-90 absolute" viewBox="0 0 36 36">
                            <path class="text-white/20" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="text-white" stroke-dasharray="100, 100" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <span class="font-bold text-xl relative z-10">100%</span>
                    </div>
                    <p class="mt-4 text-sm font-medium">Realisasi Selesai</p>
                </div>

                <!-- Tahap 3 -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center border border-white/20 hover:bg-white/20 transition">
                    <span class="text-red-300 font-bold uppercase tracking-wider text-sm mb-2 block">Tahap 3 (40%)</span>
                    <h4 class="text-2xl font-bold mb-6">Rp 494.221.539</h4>
                    <div class="w-24 h-24 mx-auto relative flex items-center justify-center bg-white/10 rounded-full">
                        <svg class="w-full h-full transform -rotate-90 absolute" viewBox="0 0 36 36">
                            <path class="text-white/20" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="text-white" stroke-dasharray="100, 100" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <span class="font-bold text-xl relative z-10">100%</span>
                    </div>
                    <p class="mt-4 text-sm font-medium">Realisasi Selesai</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Galeri Dokumentasi -->
<section class="py-16 md:py-24 bg-white border-t border-gray-100" id="galeri">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Galeri Dokumentasi Proyek</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Foto-foto bukti fisik progres pembangunan dan kegiatan pemerintahan desa.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($galleries as $gallery)
                <div class="bg-gray-50 rounded-2xl overflow-hidden shadow-sm group border border-gray-100">
                    <div class="aspect-w-4 aspect-h-3 relative overflow-hidden bg-gray-200">
                        <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full h-64 object-cover group-hover:scale-105 transition duration-500" loading="lazy">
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

<!-- Include Chart.js via CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Pendapatan Chart (Pie)
        const ctxPendapatan = document.getElementById('pendapatanChart').getContext('2d');
        new Chart(ctxPendapatan, {
            type: 'pie',
            data: {
                labels: ['Dana Desa', 'ADD', 'BHP'],
                datasets: [{
                    data: [791180000, 363556779, 7928319],
                    backgroundColor: ['#1e40af', '#10b981', '#db2777'], // Biru, Hijau, Pink
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) { label += ': '; }
                                label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(context.raw);
                                return label;
                            }
                        }
                    }
                }
            }
        });

        // 2. Belanja Chart (Doughnut)
        const ctxBelanja = document.getElementById('belanjaChart').getContext('2d');
        new Chart(ctxBelanja, {
            type: 'doughnut',
            data: {
                labels: ['Pemerintahan', 'Pembangunan', 'Pembinaan', 'Pemberdayaan', 'Bencana'],
                datasets: [{
                    data: [340485096, 380572000, 31000002, 22040000, 340588000],
                    backgroundColor: ['#1e3a8a', '#9d174d', '#047857', '#65a30d', '#b91c1c'], 
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) { label += ': '; }
                                label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(context.raw);
                                return label;
                            }
                        }
                    }
                }
            }
        });
    });
</script>

@endsection
