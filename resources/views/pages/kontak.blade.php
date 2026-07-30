@extends('layouts.public')

@section('title', 'Hubungi Kami - Website Resmi Desa Bora')

@section('content')

<!-- Header Banner -->
<section class="relative w-full h-[300px] md:h-[400px] overflow-hidden">
    <img src="{{ asset('images/welcomebora.webp') }}" alt="Kontak Kami" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/60"></div>
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 mt-16">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 tracking-tight">
            Hubungi Kami
        </h1>
        <p class="text-lg md:text-xl text-white/90 max-w-2xl font-light">
            Pemerintah Desa Bora selalu terbuka untuk masukan, saran, dan pelayanan masyarakat.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="py-16 md:py-24 bg-gray-50 relative">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10">
        
        <div class="flex flex-col lg:flex-row gap-12">
            
            <!-- Contact Info & Map -->
            <div class="lg:w-1/2">
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Informasi Kontak</h2>
                    
                    <ul class="space-y-6">
                        <li class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary/10 text-primary rounded-full flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Alamat Kantor</h4>
                                <p class="text-gray-600 mt-1">Jalan Pue Ngiro<br>Kecamatan Sigi Kota<br>Kabupaten Sigi, Sulawesi Tengah 94364</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary/10 text-primary rounded-full flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Email</h4>
                                <p class="text-gray-600 mt-1">operatorbora26@gmail.com
</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary/10 text-primary rounded-full flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Telepon / WhatsApp</h4>
                                <p class="text-gray-600 mt-1">+62 822-9043-0812</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="w-full h-[300px] rounded-3xl overflow-hidden shadow-sm border border-gray-100 bg-gray-200 relative">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15954.851996540347!2d119.9575!3d-1.011!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d8bebb2b781f8f9%3A0x6b825227d8137ba9!2sBora%2C%20Sigi%20Biromaru%2C%20Sigi%20Regency%2C%20Central%20Sulawesi!5e0!3m2!1sen!2sid!4v1715000000000!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    
                    <!-- Disclaimer Warning -->
                    <div class="absolute bottom-3 right-3 bg-amber-50/90 backdrop-blur-md border border-amber-200 text-amber-800 p-3 rounded-2xl shadow-lg max-w-xs flex gap-3 items-start pointer-events-none">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <p class="text-[11px] leading-relaxed font-medium">
                            <strong>Catatan:</strong> Batas wilayah yang ditampilkan pada layanan peta merupakan representasi pihak ketiga dan mungkin memiliki perbedaan dengan batas administratif resmi Desa Bora.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:w-1/2">
                <div class="bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Kirim Pesan</h2>
                    <p class="text-gray-500 mb-8 text-sm">Punya pertanyaan atau masukan untuk desa? Kirimkan pesan Anda melalui formulir di bawah ini.</p>
                    
                    <form id="contactForm" class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" id="name" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:ring-2 focus:ring-primary focus:border-transparent transition outline-none" placeholder="Masukkan nama">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                                <input type="text" id="phone" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:ring-2 focus:ring-primary focus:border-transparent transition outline-none" placeholder="08xx...">
                            </div>
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email (Opsional)</label>
                            <input type="email" id="email" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:ring-2 focus:ring-primary focus:border-transparent transition outline-none" placeholder="email@contoh.com">
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subjek / Perihal</label>
                            <select id="subject" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:ring-2 focus:ring-primary focus:border-transparent transition outline-none text-gray-700">
                                <option value="">Pilih Subjek...</option>
                                <option value="Pelayanan Publik">Pelayanan Publik</option>
                                <option value="Pengaduan Masyarakat">Pengaduan Masyarakat</option>
                                <option value="Permintaan Informasi">Permintaan Informasi</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Pesan Anda</label>
                            <textarea id="message" rows="5" class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:ring-2 focus:ring-primary focus:border-transparent transition outline-none resize-none" placeholder="Tuliskan pesan atau masukan Anda di sini..."></textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-8 rounded-xl shadow-md transition transform hover:-translate-y-0.5">
                            Kirim via WhatsApp
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const name = document.getElementById('name').value;
        const phone = document.getElementById('phone').value;
        const email = document.getElementById('email').value;
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value;
        
        if (!name || !subject || !message) {
            alert('Mohon lengkapi Nama, Subjek, dan Pesan terlebih dahulu.');
            return;
        }
        
        const targetNumber = '6282290430812';
        
        let waText = `Halo Admin Desa Bora, saya ${name}.\n`;
        if (phone) waText += `No. HP: ${phone}\n`;
        if (email) waText += `Email: ${email}\n`;
        waText += `\n*Subjek:* ${subject}\n\n*Pesan:*\n${message}`;
        
        const encodedText = encodeURIComponent(waText);
        const waUrl = `https://wa.me/${targetNumber}?text=${encodedText}`;
        
        window.open(waUrl, '_blank');
    });
</script>

@endsection
