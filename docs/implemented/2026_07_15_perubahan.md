# Log Perubahan: 15 Juli 2026

## Fase 1: Inisialisasi & Setup Lingkungan
* **Environment**: Beralih dari penggunaan Docker (Laravel Sail) menjadi murni **Laragon Local Server** untuk mempercepat proses *development* dan menghindari limitasi akses *filesystem* pada OS Windows.
* **Proyek Baru**: Membuat ulang basis kode *fresh* instalasi Laravel 11/13 yang secara bawaan sudah membawa dukungan *native* untuk Tailwind CSS v4.

## Frontend & Desain (Sesuai Rancangan Baru)
* **Tailwind CSS v4 Konfigurasi**: Menambahkan deklarasi `@theme` kustom pada `resources/css/app.css` untuk mendaftarkan palet warna Hijau dan Putih (Primary: `#16A34A`, Primary Dark: `#15803D`, dll) serta menggunakan *font* utama **Inter**.
* **Layout Utama Publik (`public.blade.php`)**: Membangun struktur *wrapper* HTML yang komprehensif. Menyertakan *Navbar* yang responsif (memiliki *mobile menu toggler*), pengaturan letak konten, dan *Footer* yang informatif.
* **Halaman Beranda (`welcome.blade.php`)**: Merombak tampilan bawaan Laravel menjadi halaman presentasi profil desa yang memiliki:
    * **Hero Section**: *Banner* besar dengan teks selamat datang transparan (*glassmorphism*).
    * **Statistik Ringkas**: 4 kotak *card* angka yang melayang di atas batas *banner*.
    * **Sambutan Kades**: Area profil Kepala Desa yang mengutamakan tata letak yang bersih dan modern.

## Backend & Database (Sesuai PRD v2.0)
* **Migrations**: Membuat file migrasi tunggal `2026_07_14_000000_create_desa_bora_tables.php` yang secara langsung membangun 5 tabel utama yang dibutuhkan aplikasi monolitik ini:
    * `posts` (Untuk Kabar Desa / Berita)
    * `statistics` (Untuk data angka penduduk, pekerjaan)
    * `budget_years` & `gallery_items` (Untuk modul Transparansi)
    * `village_info` (Untuk teks profil dinamis)
* **Seeders**: Membuat `DesaBoraSeeder` dan mendaftarkannya di `DatabaseSeeder.php` untuk secara otomatis mengisi beberapa *row* data contoh agar desain langsung terlihat nyata (Data Nama Desa, Total Penduduk 2.385, dsb).
