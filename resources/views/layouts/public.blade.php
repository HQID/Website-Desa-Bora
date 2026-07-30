<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website Resmi Desa Bora')</title>
    <!-- Primary Meta Tags -->
    <meta name="title" content="@yield('title', 'Website Resmi Desa Bora')">
    <meta name="description" content="@yield('meta_description', 'Portal informasi resmi Pemerintah Desa Bora, Kabupaten Sigi, Sulawesi Tengah. Menyajikan berita terkini, transparansi anggaran, dan potensi desa.')">
    <meta name="keywords" content="Desa Bora, Sigi, Sulawesi Tengah, Profil Desa, Transparansi Dana Desa, Kabar Desa">
    <meta name="author" content="Pemerintah Desa Bora">
    <meta name="theme-color" content="#16A34A">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Website Resmi Desa Bora')">
    <meta property="og:description" content="@yield('meta_description', 'Portal informasi resmi Pemerintah Desa Bora, Kabupaten Sigi. Cek kabar terkini dan pembangunan desa kami.')">
    <meta property="og:image" content="@yield('meta_image', asset('images/welcomebora.webp'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Website Resmi Desa Bora')">
    <meta property="twitter:description" content="@yield('meta_description', 'Portal informasi resmi Pemerintah Desa Bora, Kabupaten Sigi. Cek kabar terkini dan pembangunan desa kami.')">
    <meta property="twitter:image" content="@yield('meta_image', asset('images/welcomebora.webp'))">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans antialiased text-gray-800 flex flex-col min-h-screen">
    
    <!-- Navbar -->
    <header id="main-nav" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-black/20 backdrop-blur-sm text-white py-4">
        <div class="container mx-auto px-6 md:px-12">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="/" class="flex items-center gap-3 group">
                        <img src="{{ asset('sigi.png') }}" alt="Logo Sigi" class="h-10 w-auto">
                        <div class="flex flex-col">
                            <span id="logo-title" class="text-white font-bold text-lg leading-none transition-colors">Desa Bora</span>
                            <span id="logo-subtitle" class="text-white/80 font-medium text-xs transition-colors mt-0.5">Kabupaten Sigi</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex space-x-8">
                    <a href="/" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors border-b-2 border-transparent hover:border-white pb-1">Beranda</a>
                    <a href="/profil/sejarah" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors border-b-2 border-transparent hover:border-white pb-1">Profil & Sejarah</a>
                    <a href="/infografis" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors border-b-2 border-transparent hover:border-white pb-1">Infografis</a>
                    <a href="/kabar-desa" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors border-b-2 border-transparent hover:border-white pb-1">Kabar Desa</a>
                    <a href="/transparansi" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors border-b-2 border-transparent hover:border-white pb-1">Transparansi</a>
                </nav>

                <!-- Right Empty / Contact -->
                <div class="hidden md:flex">
                    <a href="/kontak" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors border-b-2 border-transparent hover:border-white pb-1">Kontak</a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="nav-link text-white p-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 absolute w-full shadow-lg left-0 top-full">
            <div class="px-4 pt-2 pb-6 space-y-1">
                <a href="/" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-secondary rounded-md">Beranda</a>
                <a href="/profil/sejarah" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-secondary rounded-md">Profil & Sejarah</a>
                <a href="/infografis" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-secondary rounded-md">Infografis</a>
                <a href="/kabar-desa" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-secondary rounded-md">Kabar Desa</a>
                <a href="/transparansi" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-secondary rounded-md">Transparansi</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#24343d] text-white pt-20 pb-10">
        <div class="px-6 md:px-16 max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="md:col-span-1">
                    <h3 class="text-xl font-bold mb-4">Desa Bora</h3>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">
                        Menemukan harmoni antara warisan sejarah Kerajaan Sigi dan pesona alam yang indah di Sulawesi Tengah.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-6">Akses Cepat</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><a href="/" class="hover:text-white transition flex items-center gap-2"><span class="text-primary">›</span> Beranda</a></li>
                        <li><a href="/profil/sejarah" class="hover:text-white transition flex items-center gap-2"><span class="text-primary">›</span> Profil Desa</a></li>
                        <li><a href="/infografis" class="hover:text-white transition flex items-center gap-2"><span class="text-primary">›</span> Infografis</a></li>
                        <li><a href="/kabar-desa" class="hover:text-white transition flex items-center gap-2"><span class="text-primary">›</span> Berita</a></li>
                        <li><a href="/kontak" class="hover:text-white transition flex items-center gap-2"><span class="text-primary">›</span> Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-6">Informasi Transparansi</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><a href="/transparansi" class="hover:text-white transition flex items-center gap-2"><span class="text-primary">›</span> Dana Desa</a></li>
                        <li><a href="/transparansi#pembangunan" class="hover:text-white transition flex items-center gap-2"><span class="text-primary">›</span> Pembangunan</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-6">Kontak Info</h4>
                    <ul class="space-y-4 text-sm text-gray-400">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-gray-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>Kantor Desa Bora,<br>Kec. Sigi Kota,<br>Kabupaten Sigi 94364</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>+62 822-9043-0812</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>operatorbora26@gmail.com
</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700/50 pt-8 flex flex-col md:flex-row justify-center items-center gap-6 text-xs text-gray-500">
                <div class="flex gap-4">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition">Terms of Use</a>
                    <a href="/admin/login" class="hover:text-white transition">Admin Login</a>
                </div>
                <p>&copy; {{ date('Y') }} Pemerintah Desa Bora. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar Scroll Effect
        const nav = document.getElementById('main-nav');
        const logoTitle = document.getElementById('logo-title');
        const logoSubtitle = document.getElementById('logo-subtitle');
        const navLinks = document.querySelectorAll('.nav-link');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                // Scrolled state
                nav.classList.remove('bg-black/20', 'backdrop-blur-sm', 'py-4');
                nav.classList.add('bg-white/95', 'backdrop-blur-md', 'shadow-sm', 'py-3');
                
                logoTitle.classList.remove('text-white');
                logoTitle.classList.add('text-primary');
                
                logoSubtitle.classList.remove('text-white/80');
                logoSubtitle.classList.add('text-gray-500');
                
                navLinks.forEach(link => {
                    link.classList.remove('text-white/90', 'hover:text-white', 'border-white');
                    link.classList.add('text-gray-700', 'hover:text-primary', 'hover:border-primary');
                });
            } else {
                // Top state
                nav.classList.add('bg-black/20', 'backdrop-blur-sm', 'py-4');
                nav.classList.remove('bg-white/95', 'backdrop-blur-md', 'shadow-sm', 'py-3');
                
                logoTitle.classList.add('text-white');
                logoTitle.classList.remove('text-primary');
                
                logoSubtitle.classList.add('text-white/80');
                logoSubtitle.classList.remove('text-gray-500');
                
                navLinks.forEach(link => {
                    link.classList.add('text-white/90', 'hover:text-white');
                    link.classList.remove('text-gray-700', 'hover:text-primary', 'hover:border-primary');
                });
            }
        });

        // Simple Mobile Menu Toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
