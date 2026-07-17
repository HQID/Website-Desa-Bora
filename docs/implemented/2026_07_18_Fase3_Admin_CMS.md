# Perubahan 18 Juli 2026: Penyelesaian Fase 3 (CMS Admin Backend)

## Apa yang sudah dilakukan:
Menyelesaikan pengembangan modul *backend* untuk mengelola konten dan data secara dinamis dari *database* (Fase 3), serta menghubungkan data tersebut agar tampil langsung di halaman navigasi publik (Kabar Desa, Infografis, Transparansi).

1. **Persiapan Model (Database)**:
   - Membuat model `BudgetYear` dan `GalleryItem` untuk manajemen transparansi.
   - Sebelumnya juga telah ada model `Post` dan `Statistic` sesuai migrasi `2026_07_14_000000_create_desa_bora_tables.php`.

2. **Dashboard Controller (`app/Http/Controllers/Admin/DashboardController.php`)**:
   - Memperbarui halaman utama panel Admin agar menampilkan angka asli dari database (total Postingan, total Publikasi, jumlah Penduduk, dan jumlah Foto Galeri).

3. **Modul Kabar Desa (CRUD Posts)**:
   - Membuat `PostController` untuk mengurus *Create, Read, Update, Delete*.
   - Membuat rute *resource* `/admin/posts`.
   - Membuat tampilan admin `posts/index.blade.php` (daftar tabel dengan filter status tayang).
   - Membuat tampilan admin `posts/form.blade.php` (editor konten, status draf/publik, pemilihan kategori, dan unggah *featured image*).

4. **Modul Statistik (Mass-Update)**:
   - Membuat `StatisticController` untuk memperbarui data monografi (Kependudukan, Pendidikan, Pekerjaan).
   - Menerapkan sistem *mass-update*, di mana admin dapat mengedit semua angka statistik langsung di satu halaman (`statistics/index.blade.php`) dan menyimpannya sekaligus.

5. **Modul Transparansi (Galeri)**:
   - Membuat `GalleryController` dan rute *resource* `/admin/gallery`.
   - Membuat tampilan unggah foto baru (`gallery/form.blade.php`) dengan fungsi penyimpanan gambar.
   - Membuat tampilan galeri di sisi admin (`gallery/index.blade.php`) beserta opsi hapus foto.

6. **Integrasi Halaman Publik (`app/Http/Controllers/PageController.php`)**:
   - Memindahkan *routing* `Route::view` sebelumnya menjadi `Route::get` yang memanggil fungsi di `PageController`.
   - Mengubah halaman publik `/kabar-desa` agar me-render data dari `Post::where('status', 'published')`.
   - Mengubah halaman `/infografis` agar data di grafik *Chart.js* (gender, pendidikan, pekerjaan) diambil langsung dari `Statistic`.
   - Menambahkan bagian "Galeri Dokumentasi" baru di halaman `/transparansi` untuk menampilkan *loop* foto-foto proyek yang diambil dari `GalleryItem`.

## Catatan Eksekusi:
Jika ini di-deploy atau diuji ulang di environment lokal, wajib mengeksekusi:
- `php artisan migrate`
- `php artisan storage:link` (agar gambar yang diunggah ke CMS dapat dibaca oleh publik).
