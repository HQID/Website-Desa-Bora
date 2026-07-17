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
                        "Terwujudnya Desa Bora yang Mandiri, Sejahtera, Transparan, dan Berbudaya melalui Tata Kelola Pemerintahan yang Bersih dan Inovatif."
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
                            Meningkatkan kualitas pelayanan publik berbasis digitalisasi dan transparansi.
                        </li>
                        <li class="flex items-start gap-3 text-gray-600">
                            <span class="w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">2</span>
                            Membangun dan memelihara infrastruktur dasar desa secara merata dan berkeadilan.
                        </li>
                        <li class="flex items-start gap-3 text-gray-600">
                            <span class="w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">3</span>
                            Memberdayakan ekonomi kerakyatan melalui dukungan terhadap UMKM dan sektor pertanian.
                        </li>
                        <li class="flex items-start gap-3 text-gray-600">
                            <span class="w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">4</span>
                            Melestarikan nilai-nilai budaya dan adat istiadat peninggalan Kerajaan Sigi.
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
            <div class="flex flex-col items-center justify-center py-4 overflow-x-auto">
                <div class="min-w-[800px] text-center">
                    
                    <!-- Level 1: Kades -->
                    <div class="flex justify-center mb-8 relative hover:z-50">
                        <!-- Line down -->
                        <div class="absolute h-8 w-px bg-gray-300 top-full left-1/2"></div>
                        
                        <div class="bg-primary text-white p-4 rounded-2xl w-64 shadow-lg relative z-10 hover:z-50 group cursor-pointer transition-all hover:shadow-xl hover:-translate-y-1">
                            <p class="font-bold text-lg mb-1">Kepala Desa</p>
                            <p class="text-white/80 text-sm">Nama Kades</p>
                            
                            <!-- Tooltip (Down, Center) -->
                            <div class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-64 bg-white text-gray-800 rounded-2xl p-4 shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform -translate-y-2 group-hover:translate-y-0 z-50 pointer-events-none text-left">
                                <div class="absolute -top-1.5 left-1/2 -translate-x-1/2 w-3 h-3 bg-white border-t border-l border-gray-100 transform rotate-45"></div>
                                <div class="flex items-center gap-3 mb-2 relative z-10">
                                    <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 border-2 border-primary/20 shadow-sm">
                                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=150&q=80" alt="Foto Kades" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm leading-tight text-gray-900">Nama Kades</p>
                                        <p class="text-[10px] text-primary uppercase font-bold tracking-wider mt-0.5">Kepala Desa</p>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 leading-relaxed relative z-10">Pemegang kekuasaan tertinggi di desa yang memimpin penyelenggaraan pemerintahan, pembangunan, dan pembinaan kemasyarakatan.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Level 2: Sekdes & BPD -->
                    <div class="flex justify-center mb-8 relative w-full hover:z-50">
                        <!-- Horizontal connector line from center to BPD -->
                        <div class="absolute h-px w-[10rem] bg-gray-300 top-1/2 right-1/2"></div>
                        
                        <!-- BPD (Left branch) -->
                        <div class="absolute right-[calc(50%+10rem)] top-1/2 -translate-y-1/2 flex items-center hover:z-50">
                            <div class="bg-gray-100 border border-gray-200 text-gray-700 p-3 rounded-xl w-48 shadow-sm relative z-10 hover:z-50 group cursor-pointer transition-all hover:shadow-md hover:border-gray-300">
                                <p class="font-bold text-sm mb-0.5">BPD</p>
                                <p class="text-gray-500 text-xs">Badan Permusyawaratan</p>

                                <!-- Tooltip (Down, Left Aligned) -->
                                <div class="absolute top-full left-0 mt-3 w-64 bg-white text-gray-800 rounded-2xl p-4 shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform -translate-y-2 group-hover:translate-y-0 z-50 pointer-events-none text-left">
                                    <div class="absolute -top-1.5 left-24 -translate-x-1/2 w-3 h-3 bg-white border-t border-l border-gray-100 transform rotate-45"></div>
                                    <div class="flex items-center gap-3 mb-2 relative z-10">
                                        <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 border-2 border-gray-200 shadow-sm">
                                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=150&q=80" alt="Foto BPD" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm leading-tight text-gray-900">Ketua BPD</p>
                                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-wider mt-0.5">Mitra Kades</p>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed relative z-10">Lembaga perwujudan demokrasi dalam penyelenggaraan pemerintahan desa yang membahas dan menyepakati Rancangan Peraturan Desa.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Sekdes (Center) -->
                        <div class="relative hover:z-50">
                            <!-- Line up -->
                            <div class="absolute h-8 w-px bg-gray-300 bottom-full left-1/2"></div>
                            <!-- Line down -->
                            <div class="absolute h-8 w-px bg-gray-300 top-full left-1/2"></div>
                            
                            <div class="bg-blue-50 border border-blue-200 text-blue-700 p-4 rounded-2xl w-64 shadow-md relative z-10 hover:z-50 group cursor-pointer transition-all hover:shadow-lg hover:-translate-y-1">
                                <p class="font-bold text-lg mb-1">Sekretaris Desa</p>
                                <p class="text-blue-500 text-sm">Nama Sekdes</p>
                                
                                <!-- Tooltip (Down, Center) -->
                                <div class="absolute top-full left-1/2 -translate-x-1/2 mt-3 w-64 bg-white text-gray-800 rounded-2xl p-4 shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform -translate-y-2 group-hover:translate-y-0 z-50 pointer-events-none text-left">
                                    <div class="absolute -top-1.5 left-1/2 -translate-x-1/2 w-3 h-3 bg-white border-t border-l border-gray-100 transform rotate-45"></div>
                                    <div class="flex items-center gap-3 mb-2 relative z-10">
                                        <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 border-2 border-blue-200 shadow-sm">
                                            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=150&q=80" alt="Foto Sekdes" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm leading-tight text-gray-900">Nama Sekdes</p>
                                            <p class="text-[10px] text-blue-600 uppercase font-bold tracking-wider mt-0.5">Sekdes</p>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed relative z-10">Membantu Kepala Desa dalam bidang administrasi pemerintahan serta mengoordinasikan urusan umum dan perlengkapan.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Level 3: Kaur & Kasi -->
                    <div class="flex justify-center mb-8 relative hover:z-50">
                        <!-- Horizontal trunk line for Kaur/Kasi -->
                        <div class="absolute h-px w-[600px] bg-gray-300 top-0 left-1/2 -translate-x-1/2"></div>
                        
                        <div class="flex justify-between w-[640px] pt-8 hover:z-50">
                            <!-- Branch 1: Kaur Keuangan -->
                            <div class="relative w-48 group cursor-pointer z-10 hover:z-50">
                                <div class="absolute h-8 w-px bg-gray-300 bottom-full left-1/2"></div>
                                <div class="bg-white border border-gray-200 text-gray-800 p-3 rounded-xl shadow-sm transition-all group-hover:shadow-md group-hover:border-primary/50 group-hover:-translate-y-0.5">
                                    <p class="font-bold text-sm mb-0.5">Kaur Keuangan</p>
                                    <p class="text-gray-500 text-xs">Nama Pejabat</p>
                                </div>
                                <!-- Tooltip (Up, Left Aligned) -->
                                <div class="absolute bottom-full left-0 mb-3 w-64 bg-white text-gray-800 rounded-2xl p-4 shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-50 pointer-events-none text-left">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 border-2 border-gray-200 shadow-sm">
                                            <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=150&q=80" alt="Foto Kaur" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm leading-tight text-gray-900">Nama Pejabat</p>
                                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-wider mt-0.5">Kaur Keuangan</p>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed">Bertanggung jawab atas administrasi keuangan desa dan penyusunan laporan APBDes.</p>
                                    <div class="absolute -bottom-1.5 left-24 -translate-x-1/2 w-3 h-3 bg-white border-b border-r border-gray-100 transform rotate-45"></div>
                                </div>
                            </div>
                            
                            <!-- Branch 2: Kasi Pemerintahan -->
                            <div class="relative w-48 group cursor-pointer z-10 hover:z-50">
                                <div class="absolute h-8 w-px bg-gray-300 bottom-full left-1/2"></div>
                                <div class="bg-white border border-gray-200 text-gray-800 p-3 rounded-xl shadow-sm transition-all group-hover:shadow-md group-hover:border-primary/50 group-hover:-translate-y-0.5">
                                    <p class="font-bold text-sm mb-0.5">Kasi Pemerintahan</p>
                                    <p class="text-gray-500 text-xs">Nama Pejabat</p>
                                </div>
                                <!-- Tooltip (Up, Center) -->
                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3 w-64 bg-white text-gray-800 rounded-2xl p-4 shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-50 pointer-events-none text-left">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 border-2 border-gray-200 shadow-sm">
                                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80" alt="Foto Kasi" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm leading-tight text-gray-900">Nama Pejabat</p>
                                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-wider mt-0.5">Kasi Pemerintahan</p>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed">Melaksanakan manajemen tata praja pemerintahan dan pembinaan ketentraman wilayah.</p>
                                    <div class="absolute -bottom-1.5 left-1/2 -translate-x-1/2 w-3 h-3 bg-white border-b border-r border-gray-100 transform rotate-45"></div>
                                </div>
                            </div>

                            <!-- Branch 3: Kasi Kesejahteraan -->
                            <div class="relative w-48 group cursor-pointer z-10 hover:z-50">
                                <div class="absolute h-8 w-px bg-gray-300 bottom-full left-1/2"></div>
                                <div class="bg-white border border-gray-200 text-gray-800 p-3 rounded-xl shadow-sm transition-all group-hover:shadow-md group-hover:border-primary/50 group-hover:-translate-y-0.5">
                                    <p class="font-bold text-sm mb-0.5">Kasi Kesejahteraan</p>
                                    <p class="text-gray-500 text-xs">Nama Pejabat</p>
                                </div>
                                <!-- Tooltip (Up, Right Aligned) -->
                                <div class="absolute bottom-full right-0 mb-3 w-64 bg-white text-gray-800 rounded-2xl p-4 shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-50 pointer-events-none text-left">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 border-2 border-gray-200 shadow-sm">
                                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=150&q=80" alt="Foto Kasi" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm leading-tight text-gray-900">Nama Pejabat</p>
                                            <p class="text-[10px] text-gray-500 uppercase font-bold tracking-wider mt-0.5">Kasi Kesejahteraan</p>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed">Melaksanakan pembangunan sarana prasarana perdesaan dan pembinaan kesehatan masyarakat.</p>
                                    <div class="absolute -bottom-1.5 right-24 -translate-x-1/2 w-3 h-3 bg-white border-b border-r border-gray-100 transform rotate-45"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Level 4: Kepala Dusun -->
                    <div class="flex justify-center relative hover:z-50">
                        <!-- Horizontal trunk line for Dusun -->
                        <div class="flex gap-6 hover:z-50">
                            <!-- Dusun 1 -->
                            <div class="relative group cursor-pointer z-10 hover:z-50">
                                <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-xl w-40 shadow-sm transition-all group-hover:shadow-md group-hover:-translate-y-0.5">
                                    <p class="font-bold text-sm mb-0.5">Kepala Dusun I</p>
                                    <p class="text-green-600/70 text-xs">Nama Kadus</p>
                                </div>
                                <!-- Tooltip (Up, Left Aligned) -->
                                <div class="absolute bottom-full left-0 mb-3 w-64 bg-white text-gray-800 rounded-2xl p-4 shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-50 pointer-events-none text-left">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 border-2 border-green-200 shadow-sm">
                                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&q=80" alt="Foto Kadus" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm leading-tight text-gray-900">Nama Kadus</p>
                                            <p class="text-[10px] text-green-600 uppercase font-bold tracking-wider mt-0.5">Kepala Dusun I</p>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed">Mengkoordinasikan warga dan pelaksanaan program desa di wilayah Dusun I.</p>
                                    <div class="absolute -bottom-1.5 left-20 -translate-x-1/2 w-3 h-3 bg-white border-b border-r border-gray-100 transform rotate-45"></div>
                                </div>
                            </div>
                            
                            <!-- Dusun 2 -->
                            <div class="relative group cursor-pointer z-10 hover:z-50">
                                <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-xl w-40 shadow-sm transition-all group-hover:shadow-md group-hover:-translate-y-0.5">
                                    <p class="font-bold text-sm mb-0.5">Kepala Dusun II</p>
                                    <p class="text-green-600/70 text-xs">Nama Kadus</p>
                                </div>
                                <!-- Tooltip (Up, Center) -->
                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3 w-64 bg-white text-gray-800 rounded-2xl p-4 shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-50 pointer-events-none text-left">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 border-2 border-green-200 shadow-sm">
                                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80" alt="Foto Kadus" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm leading-tight text-gray-900">Nama Kadus</p>
                                            <p class="text-[10px] text-green-600 uppercase font-bold tracking-wider mt-0.5">Kepala Dusun II</p>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed">Mengkoordinasikan warga dan pelaksanaan program desa di wilayah Dusun II.</p>
                                    <div class="absolute -bottom-1.5 left-1/2 -translate-x-1/2 w-3 h-3 bg-white border-b border-r border-gray-100 transform rotate-45"></div>
                                </div>
                            </div>

                            <!-- Dusun 3 -->
                            <div class="relative group cursor-pointer z-10 hover:z-50">
                                <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-xl w-40 shadow-sm transition-all group-hover:shadow-md group-hover:-translate-y-0.5">
                                    <p class="font-bold text-sm mb-0.5">Kepala Dusun III</p>
                                    <p class="text-green-600/70 text-xs">Nama Kadus</p>
                                </div>
                                <!-- Tooltip (Up, Right Aligned) -->
                                <div class="absolute bottom-full right-0 mb-3 w-64 bg-white text-gray-800 rounded-2xl p-4 shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-50 pointer-events-none text-left">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 border-2 border-green-200 shadow-sm">
                                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=150&q=80" alt="Foto Kadus" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm leading-tight text-gray-900">Nama Kadus</p>
                                            <p class="text-[10px] text-green-600 uppercase font-bold tracking-wider mt-0.5">Kepala Dusun III</p>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 leading-relaxed">Mengkoordinasikan warga dan pelaksanaan program desa di wilayah Dusun III.</p>
                                    <div class="absolute -bottom-1.5 right-20 -translate-x-1/2 w-3 h-3 bg-white border-b border-r border-gray-100 transform rotate-45"></div>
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
