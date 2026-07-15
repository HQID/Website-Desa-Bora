@extends('layouts.public')

@section('title', 'Infografis Data Desa - Website Resmi Desa Bora')

@section('content')

<!-- Header Banner -->
<section class="relative w-full h-[300px] md:h-[400px] overflow-hidden">
    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" alt="Data Infografis" class="absolute inset-0 w-full h-full object-cover">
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
                Berdasarkan Data Monografi 2020
            </span>
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Statistik Kependudukan</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Total Penduduk Desa Bora adalah <strong>2.385 Jiwa</strong> yang terbagi ke dalam 684 Kepala Keluarga.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Chart 1: Gender (Pie) -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-lg font-bold text-gray-900 mb-6 text-center border-b border-gray-100 pb-4">Distribusi Gender</h3>
                <div class="relative h-64 w-full">
                    <canvas id="genderChart"></canvas>
                </div>
                <div class="mt-6 text-center">
                    <div class="flex justify-between items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg mb-2">
                        <span class="font-medium">Laki-laki</span>
                        <span class="font-bold">1.229 Jiwa</span>
                    </div>
                    <div class="flex justify-between items-center px-4 py-2 bg-pink-50 text-pink-700 rounded-lg">
                        <span class="font-medium">Perempuan</span>
                        <span class="font-bold">1.156 Jiwa</span>
                    </div>
                </div>
            </div>

            <!-- Chart 2: Pendidikan (Bar) -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 lg:col-span-2">
                <h3 class="text-lg font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Tingkat Pendidikan Penduduk</h3>
                <div class="relative h-64 md:h-80 w-full">
                    <canvas id="pendidikanChart"></canvas>
                </div>
                <p class="text-xs text-gray-400 mt-4 text-center">*Berdasarkan sampel 2.085 orang yang telah menyelesaikan jenjang pendidikan.</p>
            </div>

            <!-- Chart 3: Pekerjaan (Horizontal Bar) -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 lg:col-span-3">
                <h3 class="text-lg font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Mata Pencaharian Utama</h3>
                <div class="relative h-80 md:h-96 w-full">
                    <canvas id="pekerjaanChart"></canvas>
                </div>
                <p class="text-xs text-gray-400 mt-4 text-center">*Berdasarkan sampel 1.828 angkatan kerja aktif.</p>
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
                    data: [1229, 1156],
                    backgroundColor: ['#3b82f6', '#ec4899'], // Tailwind Blue-500 & Pink-500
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
                labels: ['SD/Sederajat', 'SLTP', 'SLTA', 'D1-D3', 'S1', 'S2-S3'],
                datasets: [{
                    label: 'Jumlah Penduduk',
                    data: [713, 477, 796, (7+5+12), 70, (2+3)],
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
            type: 'bar', // Using indexAxis: 'y' to make it horizontal
            data: {
                labels: ['Petani', 'Buruh Tani', 'Buruh Harian', 'Pertukangan', 'UMKM', 'PNS/Honorer', 'Lainnya'],
                datasets: [{
                    label: 'Jumlah Orang',
                    data: [1095, 302, 256, 63, 41, 31, (21+15+12+4+3)],
                    backgroundColor: [
                        '#16a34a', '#22c55e', '#4ade80', '#86efac', 
                        '#bbf7d0', '#14b8a6', '#94a3b8'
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
    });
</script>

@endsection
