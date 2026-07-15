# Perubahan 15 Juli 2026: Fase 2 (Logo & Halaman Sejarah)

## Apa yang sudah dilakukan:
1. **Pembaruan Logo di Navbar (`public.blade.php`)**:
   - Menghapus teks statis "LOGO".
   - Menggantinya dengan tag `<img>` yang mengambil aset gambar dari `public/sigi.ico`.
   - Menambahkan tipografi nama desa "Desa Bora" dan sub-judul "Kabupaten Sigi" di samping logo.
   - Menyempurnakan efek Javascript agar tulisan logo ikut merespons saat proses *scroll* (dari teks putih transparan menjadi teks warna tema solid).

2. **Pembuatan Halaman Profil & Sejarah**:
   - Menambahkan rute `/profil/sejarah` pada `routes/web.php`.
   - Membuat file tampilan baru `resources/views/pages/sejarah.blade.php`.
   - Mendesain *layout* khusus untuk membaca dokumen panjang (menggunakan pembungkus kontainer yang lebih sempit `max-w-5xl` agar nyaman dibaca).
   - Memasukkan seluruh konten teks dari file referensi `docs/sejarah.md` ke dalam halaman ini.
   - Menambahkan aksen visual berupa "Timeline" (Garis Waktu) untuk menceritakan babak peperangan Bora (1905-1906).
   - Mendesain tabel grid modern untuk menampilkan struktur jabatan Kerajaan Sigi.
