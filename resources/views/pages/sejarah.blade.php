@extends('layouts.public')

@section('title', 'Profil & Sejarah - Website Resmi Desa Bora')

@section('content')

<!-- Header Banner -->
<section class="relative w-full h-[400px] md:h-[500px] overflow-hidden">
    <img src="https://images.unsplash.com/photo-1506197603052-3cc9c3a201bd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" alt="Pemandangan Desa Bora" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 mt-16">
        <h1 class="text-4xl md:text-5xl lg:text-6xl text-white mb-4 font-bold tracking-tight">
            Profil & Sejarah Desa Bora
        </h1>
        <p class="text-lg md:text-xl text-white/90 max-w-2xl">
            Mengenal lebih dekat asal-usul, jejak pahlawan, dan pusat Kerajaan Sigi.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
        
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 md:p-12 mb-12">
            <div class="text-center mb-12">
                <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary font-bold text-sm tracking-wider uppercase mb-4">
                    Hari Ulang Tahun Desa: 3 Juli 1908
                </span>
                <h2 class="text-3xl font-bold text-gray-900">Sejarah Singkat</h2>
                <div class="w-24 h-1 bg-primary mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="prose prose-lg prose-green max-w-none text-gray-600">
                
                <div class="mb-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm">1</span>
                        Asal Muasal Nama
                    </h3>
                    <p class="leading-relaxed">
                        Nama "Bora" diambil dari salah satu jenis tanaman yang banyak tumbuh di wilayah ini pada masa lampau. Sebelum sistem pemerintahan desa dibentuk pada tahun 1908, Bora merupakan pusat dari Kerajaan Sigi yang sangat berpengaruh.
                    </p>
                </div>

                <div class="mb-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm">2</span>
                        Cerita Rakyat & Pembukaan Kampung
                    </h3>
                    <p class="leading-relaxed mb-4">
                        Menurut cerita masyarakat, wilayah ini pertama kali dilacak oleh pemburu bernama <strong>Were</strong> dan <strong>Guri</strong> dari Hilonga yang mengikuti jejak babi hutan bermata tombak perak dan emas. Jejak tersebut membawa mereka melewati daerah tumbuhan Bora, Sidondo, Kalukubula, hingga rawa-rawa kering tempat mereka bertemu warga Lando.
                    </p>
                    <p class="leading-relaxed">
                        Pembukaan lahan pertanian dimulai oleh warga dari <strong>Vonggo</strong> (sekarang dikenal sebagai warga Bolontina) dan bangsawan dari <strong>Hibula</strong> (menetap di daerah Mapane karena adanya sumber air panas). Bersama warga <strong>Levu</strong> dan <strong>Nunu Mbailo</strong>, mereka menetapkan batas wilayah menggunakan pusaka (Guma) hingga batas sungai Vuno. Lahan khusus untuk Raja disiapkan dengan nama "Uluhaku".
                    </p>
                </div>

                <div class="mb-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm">3</span>
                        Struktur Kerajaan Sigi
                    </h3>
                    <p class="leading-relaxed mb-6">
                        Berdasarkan catatan perjalanan Dr. N. Adriani dan Alb. C. Kruyt (1898), Sigi merupakan kerajaan besar yang berpusat di lembah Sigi dengan wilayah taklukan luas meliputi Sidondo, Sibowi, Sibalaya, Pakuli, Bangga, Kulawi, Lindu, Napu, Besoa, Bada, hingga Tawelia.
                    </p>
                    
                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                        <h4 class="font-bold text-gray-900 mb-4">Jabatan Pembantu Magau (Raja / Madika)</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3">
                            <div class="flex gap-2"><strong class="text-gray-900 w-32 shrink-0">Madika Malolo:</strong> <span>Wakil Raja</span></div>
                            <div class="flex gap-2"><strong class="text-gray-900 w-32 shrink-0">Madika Matua:</strong> <span>Penasihat Raja</span></div>
                            <div class="flex gap-2"><strong class="text-gray-900 w-32 shrink-0">Jogugu:</strong> <span>Utusan Raja</span></div>
                            <div class="flex gap-2"><strong class="text-gray-900 w-32 shrink-0">Galara:</strong> <span>Hakim</span></div>
                            <div class="flex gap-2"><strong class="text-gray-900 w-32 shrink-0">Punggawa:</strong> <span>Mengurus Pertanian</span></div>
                            <div class="flex gap-2"><strong class="text-gray-900 w-32 shrink-0">Pabisara:</strong> <span>Juru Bicara / Humas</span></div>
                            <div class="flex gap-2"><strong class="text-gray-900 w-32 shrink-0">Baligau:</strong> <span>Jaksa</span></div>
                            <div class="flex gap-2"><strong class="text-gray-900 w-32 shrink-0">Kapita:</strong> <span>Bagian Pertahanan</span></div>
                            <div class="flex gap-2"><strong class="text-gray-900 w-32 shrink-0">Tadulako:</strong> <span>Panglima Perang (Di bawah Magau)</span></div>
                            <div class="flex gap-2"><strong class="text-gray-900 w-32 shrink-0">Pila:</strong> <span>Pengawal Pribadi Magau</span></div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm">4</span>
                        Peristiwa Perang Bora (1905 - 1906)
                    </h3>
                    <div class="relative pl-6 md:pl-0">
                        <!-- Vertical line for timeline effect on desktop -->
                        <div class="hidden md:block absolute left-[28px] top-2 bottom-2 w-0.5 bg-gray-200"></div>
                        
                        <div class="md:pl-16 relative mb-8">
                            <div class="hidden md:block absolute left-6 top-1.5 w-3 h-3 rounded-full bg-primary ring-4 ring-white"></div>
                            <h4 class="font-bold text-gray-900 text-lg mb-2">1905 - Pemicu Perang</h4>
                            <p class="leading-relaxed bg-red-50 p-5 rounded-2xl border border-red-100 text-gray-700">
                                Perang dipicu ketika pasukan Belanda yang dipimpin Ince Dahlan memaksa dan menganiaya seorang warga bernama <strong>Suranaji</strong> untuk kerja bakti (Nujama) di bawah lumbung padi (Gampiri). Anak mantunya, <strong>Ranu Mpole</strong>, melawan dan menewaskan petinggi Belanda tersebut. Ranu Mpole gugur setelah dikeroyok pasukan Belanda.
                            </p>
                        </div>

                        <div class="md:pl-16 relative">
                            <div class="hidden md:block absolute left-6 top-1.5 w-3 h-3 rounded-full bg-primary ring-4 ring-white"></div>
                            <h4 class="font-bold text-gray-900 text-lg mb-2">1905-1906 - Perlawanan Pue Ngiro</h4>
                            <p class="leading-relaxed bg-green-50 p-5 rounded-2xl border border-green-100 text-gray-700">
                                Petinggi adat <strong>Pue Ngiro</strong> kemudian mengorganisasi pasukan pemuda Sigi menggunakan strategi kepung/intip (<em>Pobungga/Patiku</em>) dari pekuburan raja, dibantu oleh tokoh seperti Lasoso, Rituvaya, Kanahoki, dan Timpajori. Perang pecah sebanyak 7 kali. Peperangan baru berakhir setelah <strong>Ntondei</strong> (Madika Biromaru) membujuk paman mereka, Raja Sigi <strong>Daeng Masiri</strong>, untuk berdamai di Palu pada tahun 1906 demi menghindari pertumpahan darah lebih lanjut.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
