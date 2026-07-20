@extends('layouts.public')

@section('title', 'Profil & Sejarah - Website Resmi Desa Bora')

@section('content')

<!-- Header Banner -->
<section class="relative w-full h-[400px] md:h-[500px] overflow-hidden">
    <img src="{{ asset('images/bg-sejarah.webp') }}" alt="Pemandangan Desa Bora" class="absolute inset-0 w-full h-full object-cover">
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
        
        <!-- Visi & Misi -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 md:p-12 mb-12 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
            
            <div class="text-center mb-10 relative z-10">
                <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary font-bold text-sm tracking-wider uppercase mb-4">
                    Arah Pembangunan
                </span>
                <h2 class="text-3xl font-bold text-gray-900">Visi & Misi Desa Bora</h2>
                <div class="w-24 h-1 bg-primary mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 relative z-10">
                <!-- Visi -->
                <div>
                    <div class="w-12 h-12 rounded-xl bg-primary text-white flex items-center justify-center mb-6 shadow-md shadow-primary/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Visi</h3>
                    <p class="text-lg text-gray-700 leading-relaxed font-medium italic">
                        "Desa Bora yang mandiri dan kompetitif melalui pemberdayaan sumberdaya pembangunan berkelanjutan."
                    </p>
                </div>
                
                <!-- Misi -->
                <div>
                    <div class="w-12 h-12 rounded-xl bg-secondary text-primary flex items-center justify-center mb-6 border border-primary/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Misi</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3 text-gray-600">
                            <span class="w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">1</span>
                            Meningkatkan kualitas sumberdaya manusia dan pemberdayaan masyarakat (Human Resources dan Human Capital)
                        </li>
                        <li class="flex items-start gap-3 text-gray-600">
                            <span class="w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">2</span>
                            Meningkatkan ekonomi kerakyatan berbasis pertanian dan perkebunan.
                        </li>
                        <li class="flex items-start gap-3 text-gray-600">
                            <span class="w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">3</span>
                            Melaksanakan tugas dan fungsi pemerintahan desa yang baik dan amanah (Good Governance), Menegakkan supremasi hukum, dan mengaktualisasikan nilai-nilai transparansi dan akuntabilitas publik.
                        </li>
                        <li class="flex items-start gap-3 text-gray-600">
                            <span class="w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">4</span>
                            Melaksanakan pengelolaan, penataan, dan pelestarian sumber daya alam yang berwawasan lingkungan.
                        </li>
                        <li class="flex items-start gap-3 text-gray-600">
                            <span class="w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">5</span>
                            Meningkatkan Ketahanan Lembaga Kemasyarakatan dalam pembangunan (Social Capital).
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Struktur Organisasi Desa -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 md:p-12 mb-12">
            <div class="text-center mb-12">
                <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary font-bold text-sm tracking-wider uppercase mb-4">
                    Pemerintah Desa
                </span>
                <h2 class="text-3xl font-bold text-gray-900">Bagan Struktur Organisasi</h2>
                <div class="w-24 h-1 bg-primary mx-auto mt-6 rounded-full"></div>
            </div>

            <!-- CSS Grid Org Chart -->
            <div class="flex flex-col items-center justify-center py-10 overflow-x-auto w-full">
                <div class="min-w-[920px] text-center relative px-2 py-4">
                    
                    <!-- Trunk Line from Kades down to Kadus -->
                    <div class="absolute w-px bg-gray-300 left-1/2 top-16 bottom-24 -translate-x-1/2 z-0"></div>

                    <!-- Level 1: Kades & BPD -->
                    <div class="flex justify-center relative hover:z-50 h-20 items-center z-10">
                        <!-- Horizontal line to BPD -->
                        <div class="absolute h-px w-16 bg-gray-300 border-dashed border-t-2 border-gray-400 top-1/2 right-[calc(50%+7rem)] z-0"></div>
                        
                        <!-- BPD Box (Left) -->
                        <div class="absolute right-[calc(50%+11rem)] top-1/2 -translate-y-1/2 z-10">
                            <div class="bg-gray-100 border border-gray-300 text-gray-700 p-3 rounded-xl w-[160px] shadow-sm relative transition-all hover:shadow-md">
                                <p class="font-bold text-sm mb-0.5">BPD</p>
                                <p class="text-gray-500 text-xs">Achyar Syawal</p>
                            </div>
                        </div>

                        <!-- Kades Box (Center) -->
                        <div class="relative z-10 bg-primary border border-primary-dark text-white p-4 rounded-2xl w-[220px] shadow-lg transition-all hover:-translate-y-1 hover:shadow-xl mx-auto">
                            <p class="font-bold text-lg mb-1">Kepala Desa</p>
                            <p class="text-white/90 text-sm">Kusmayadi</p>
                        </div>
                    </div>

                    <!-- Level 2 & 3: Branches -->
                    <div class="w-full flex justify-center mt-12 relative z-10">
                        <!-- Horizontal Split Line from Left Center to Right Center -->
                        <div class="absolute h-px w-[472px] bg-gray-300 top-0 left-1/2 -translate-x-1/2 z-0"></div>
                        
                        <div class="flex justify-center gap-8 w-[912px]">
                            
                            <!-- LEFT SIDE (3 Kasi) -->
                            <div class="w-[440px] flex flex-col items-center relative">
                                <!-- Straight line down to Kasi distribution -->
                                <div class="w-px h-[124px] bg-gray-300 z-0"></div>
                                
                                <!-- Horizontal distribution for Kasis -->
                                <div class="relative w-full">
                                    <div class="absolute h-px w-[304px] bg-gray-300 top-0 left-1/2 -translate-x-1/2 z-0"></div>
                                    <div class="flex justify-between w-full pt-6 relative z-10">
                                        <!-- Kasi 1 -->
                                        <div class="relative w-[136px] group">
                                            <div class="absolute h-6 w-px bg-gray-300 bottom-full left-1/2 z-0"></div>
                                            <div class="bg-white border border-gray-200 text-gray-800 px-2 py-3 rounded-xl shadow-sm transition-all hover:-translate-y-1 hover:border-primary/50 hover:shadow-md relative z-10">
                                                <p class="font-bold text-[11px] mb-1 leading-tight">Kasi Pemerintahan</p>
                                                <p class="text-gray-500 text-[10px]">Nurhidayat</p>
                                            </div>
                                        </div>
                                        <!-- Kasi 2 -->
                                        <div class="relative w-[136px] group">
                                            <div class="absolute h-6 w-px bg-gray-300 bottom-full left-1/2 z-0"></div>
                                            <div class="bg-white border border-gray-200 text-gray-800 px-2 py-3 rounded-xl shadow-sm transition-all hover:-translate-y-1 hover:border-primary/50 hover:shadow-md relative z-10">
                                                <p class="font-bold text-[11px] mb-1 leading-tight">Kasi Kesejahteraan</p>
                                                <p class="text-gray-500 text-[10px]">Moh. Fadhil</p>
                                            </div>
                                        </div>
                                        <!-- Kasi 3 -->
                                        <div class="relative w-[136px] group">
                                            <div class="absolute h-6 w-px bg-gray-300 bottom-full left-1/2 z-0"></div>
                                            <div class="bg-white border border-gray-200 text-gray-800 px-2 py-3 rounded-xl shadow-sm transition-all hover:-translate-y-1 hover:border-primary/50 hover:shadow-md relative z-10">
                                                <p class="font-bold text-[11px] mb-1 leading-tight">Kasi Pelayanan</p>
                                                <p class="text-gray-500 text-[10px]">Salman Faris</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- RIGHT SIDE (Sekdes & Kaurs) -->
                            <div class="w-[440px] flex flex-col items-center relative">
                                <!-- Line connecting to Sekdes -->
                                <div class="w-px h-8 bg-gray-300 z-0"></div>
                                
                                <!-- Sekdes Box -->
                                <div class="bg-blue-50 border border-blue-200 text-blue-700 p-3 rounded-xl w-[200px] shadow-sm transition-all hover:-translate-y-1 hover:shadow-md relative z-10 h-[60px] flex flex-col justify-center">
                                    <p class="font-bold text-sm mb-0.5">Sekretaris Desa</p>
                                    <p class="text-blue-600 text-[11px]">Lutfin</p>
                                </div>
                                
                                <!-- Line down from Sekdes to Kaurs -->
                                <div class="w-px h-8 bg-gray-300 z-0"></div>
                                
                                <!-- Horizontal distribution for Kaurs -->
                                <div class="relative w-full">
                                    <div class="absolute h-px w-[304px] bg-gray-300 top-0 left-1/2 -translate-x-1/2 z-0"></div>
                                    <div class="flex justify-between w-full pt-6 relative z-10">
                                        <!-- Kaur 1 -->
                                        <div class="relative w-[136px] group">
                                            <div class="absolute h-6 w-px bg-gray-300 bottom-full left-1/2 z-0"></div>
                                            <div class="bg-white border border-gray-200 text-gray-800 px-2 py-3 rounded-xl shadow-sm transition-all hover:-translate-y-1 hover:border-primary/50 hover:shadow-md relative z-10">
                                                <p class="font-bold text-[11px] mb-1 leading-tight">Kaur Keuangan</p>
                                                <p class="text-gray-500 text-[10px]">Khairul Nizam</p>
                                            </div>
                                        </div>
                                        <!-- Kaur 2 -->
                                        <div class="relative w-[136px] group">
                                            <div class="absolute h-6 w-px bg-gray-300 bottom-full left-1/2 z-0"></div>
                                            <div class="bg-white border border-gray-200 text-gray-800 px-2 py-3 rounded-xl shadow-sm transition-all hover:-translate-y-1 hover:border-primary/50 hover:shadow-md relative z-10">
                                                <p class="font-bold text-[11px] mb-1 leading-tight">Kaur Umum & TU</p>
                                                <p class="text-gray-500 text-[10px]">Hamlan</p>
                                            </div>
                                        </div>
                                        <!-- Kaur 3 -->
                                        <div class="relative w-[136px] group">
                                            <div class="absolute h-6 w-px bg-gray-300 bottom-full left-1/2 z-0"></div>
                                            <div class="bg-white border border-gray-200 text-gray-800 px-2 py-3 rounded-xl shadow-sm transition-all hover:-translate-y-1 hover:border-primary/50 hover:shadow-md relative z-10">
                                                <p class="font-bold text-[11px] mb-1 leading-tight">Kaur Perencanaan</p>
                                                <p class="text-gray-500 text-[10px]">Bambang Cahyadi</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Level 4: Kadus -->
                    <div class="flex justify-center relative hover:z-50 mt-16 z-10">
                        <!-- Horizontal trunk line for Level 4 -->
                        <div class="absolute h-px w-[304px] bg-gray-300 top-0 left-1/2 -translate-x-1/2 z-0"></div>
                        
                        <div class="flex justify-between w-[440px] relative z-10 pt-6">
                            
                            <!-- Kadus 1 -->
                            <div class="relative w-[136px] group">
                                <div class="absolute h-6 w-px bg-gray-300 bottom-full left-1/2 z-0"></div>
                                <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-xl shadow-sm transition-all hover:-translate-y-1 hover:shadow-md relative z-10">
                                    <p class="font-bold text-[11px] mb-1">Kepala Dusun I</p>
                                    <p class="text-green-600/80 text-[10px]">Abd. Majid</p>
                                </div>
                            </div>
                            <!-- Kadus 2 -->
                            <div class="relative w-[136px] group">
                                <div class="absolute h-6 w-px bg-gray-300 bottom-full left-1/2 z-0"></div>
                                <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-xl shadow-sm transition-all hover:-translate-y-1 hover:shadow-md relative z-10">
                                    <p class="font-bold text-[11px] mb-1">Kepala Dusun II</p>
                                    <p class="text-green-600/80 text-[10px]">Muh. Karim</p>
                                </div>
                            </div>
                            <!-- Kadus 3 -->
                            <div class="relative w-[136px] group">
                                <div class="absolute h-6 w-px bg-gray-300 bottom-full left-1/2 z-0"></div>
                                <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-xl shadow-sm transition-all hover:-translate-y-1 hover:shadow-md relative z-10">
                                    <p class="font-bold text-[11px] mb-1">Kepala Dusun III</p>
                                    <p class="text-green-600/80 text-[10px]">Sulhan</p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Sejarah Singkat -->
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
