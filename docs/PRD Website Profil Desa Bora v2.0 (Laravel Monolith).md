# **Product Requirement Document (PRD) \- Website Profil Desa Bora (Laravel Monolith Edition)**

**Version:** 2.0  
**Author:** Product Management Agent  
**Tech Stack:** Laravel 11+, Blade Templating, MySQL, Tailwind CSS, Chart.js (via CDN)  
**Deployment Target:** Hostinger Shared Hosting (No SSH, Unlimited Space, Small Cloud Resource)

## **1\. Executive Summary & Objective**

Dokumen ini menetapkan spesifikasi teknis dan fungsional final untuk pengembangan Website Profil Desa Bora menggunakan arsitektur **Laravel Monolith**. Website ini dirancang khusus agar dapat dideploy dengan mudah di lingkungan *shared hosting* tanpa akses SSH menggunakan FTP/File Manager, memanfaatkan penyimpanan lokal secara maksimal, namun tetap ringan saat diakses oleh warga karena keterbatasan *resource server*.

## **2\. Ruang Lingkup Data & Pemetaan Dokumen**

Seluruh data mentah dari dokumen desa ditransformasikan ke dalam modul data Laravel sebagai berikut:

* **Modul Sejarah (Rich Text):** Menyajikan narasi lengkap asal-usul nama Bora (tanaman Bora), era Kerajaan Sigi (Madika Daeng Masiri), kronologi 7 kali pertempuran Perang Bora (1905-1906), hingga daftar suksesi 18 Kepala Desa.  
* **Modul Geografis & Wisata:** Visualisasi batas wilayah administratif desa serta promosi potensi pariwisata Permandian Air Panas Bora.  
* **Modul Infografis Kependudukan:** Grafik dinamis untuk total 2.385 jiwa penduduk, struktur mata pencaharian (1.095 Petani), dan komposisi 9 jenjang pendidikan (dari SD hingga S3).  
* **Modul Transparansi & Pembangunan:** Rekapitulasi penyerapan Dana Desa (2017-2021) sebesar Rp1.204.386.000 disertai galeri foto dokumentasi pembangunan fisik (Drainase, MCK, Rabat Beton, Rumah Sehat, dan Balai Pertemuan).

## **3\. Arsitektur Informasi & Rencana Route (Web Routes)**

| Route URL | Controller & Action | Deskripsi / Fungsi Halaman   |
| :---- | :---- | :---- |
| / | HomeController@index | Beranda publik: Banner berita terbaru, widget grafik demografi ringkas, sambutan Kepala Desa. |
| /profil/sejarah | ProfileController@sejarah | Halaman statis rich-text memuat kisah Kerajaan Sigi, tokoh sejarah, dan linimasa perang desa. |
| /infografis | InfographicsController@index | Halaman grafik interaktif menggunakan **Chart.js (CDN)** untuk data penduduk & anggaran. |
| /kabar-desa | PostController@index | Daftar berita, pengumuman pemerintah desa, dan agenda kegiatan (sistem pagination). |
| /transparansi | BudgetController@index | Publikasi grafik Dana Desa dan dokumentasi foto proyek fisik infrastruktur desa. |
| /admin/login | Auth\\LoginController | Pintu masuk sistem CMS internal untuk perangkat desa (Autentikasi bawaan Laravel). |
| /admin/dashboard | Admin\\DashboardController | Panel kendali CMS untuk manajemen berita, update angka statistik, dan unggah foto dokumentasi. |

## **4\. Kebutuhan Fungsional Panel CMS Internal**

### **4.1 Autentikasi Keamanan (Form Login Admin)**

* Autentikasi satu tingkat menggunakan Guard bawaan Laravel untuk membatasi akses ke panel CMS internal khusus bagi perangkat desa yang ditunjuk sebagai admin.

### **4.2 CRUD Kabar Desa (Berita & Pengumuman)**

* Editor berbasis Rich Text (misalnya CKEditor atau Trix Editor via CDN) untuk mempermudah penulisan konten artikel berita desa.  
* Fitur upload \*Featured Image\* yang akan otomatis dikompresi ukurannya sebelum disimpan ke direktori lokal.

### **4.3 Manajemen Data Statistik & Pembangunan**

* Formulir sederhana untuk memperbarui angka monografi desa secara berkala tanpa perlu mengubah struktur kode program.  
* Form unggah foto proyek pembangunan Dana Desa yang langsung disimpan ke folder storage/app/public/pembangunan.

## **5\. Spesifikasi Teknis & Strategi Optimasi Server**

* **Penyimpanan Berkas Lokal (Laravel Storage):** Mengingat kapasitas hosting memiliki fitur \*Unlimited space\*, seluruh aset gambar berita dan dokumentasi proyek disimpan langsung di server lokal. Tautan simbolik akan diarahkan secara manual saat deployment menggunakan skrip PHP router jika perintah \*symlink\* dilarang oleh penyedia hosting.  
* **Kompresi Gambar Otomatis:** Proyek wajib mengintegrasikan pustaka pemrosesan gambar (seperti Intervention Image) pada Controller CMS. Setiap gambar yang diunggah wajib dikompresi ke resolusi maksimal 1200px lebar dengan kualitas 75% untuk menghemat penggunaan RAM pada \*Small Cloud Resource\* server hosting.  
* **Grafik Ringan (Frontend Rendering):** Dilarang menggunakan kompilasi \*Javascript heavy\* (seperti React/Vue kompilasi server). Visualisasi grafik infografis wajib menggunakan pustaka \*client-side vanilla JS\* via CDN (Chart.js) agar beban komputasi server \*shared hosting\* tetap nol.