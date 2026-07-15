# Perubahan 15 Juli 2026: Reorder Layout Beranda

## Apa yang sudah dilakukan:
Mengubah urutan dan menambahkan seksi baru pada halaman Beranda (`welcome.blade.php`) sesuai instruksi. Desain tetap menggunakan tema *Inter* (tanpa serif) dan gaya komponen modern (putih bersih dengan aksen hijau).

**Urutan Seksi Baru:**
1. **Pengenalan (Hero)**: Latar belakang gambar dengan tombol navigasi *pill*.
2. **Profil & Monografi**: 3 kolom kotak putih yang menampilkan data kependudukan (2.385 Jiwa), status Pusat Administratif, dan Pusat Pertanian (dari `monografi.md`).
3. **Sambutan Kepala Desa**: Area teks panjang dari Kepala Desa beserta fotonya, dengan latar abu-abu/hijau super tipis agar berbeda dari seksi lain.
4. **Peta Desa**: Menggunakan fitur *iframe embed* Google Maps yang menunjuk ke koordinat area Bora, Sigi Biromaru, yang dibungkus dengan pinggiran membulat (rounded-3xl).
5. **Berita / Kabar Desa**: Tiga kartu berita dengan *badge* kategori (Pembangunan, Kesehatan, Bantuan).
6. **Transparansi (BARU)**: Seksi khusus yang merangkum poin dari `monografi.md` (Pagu Anggaran Rp1.204.386.000 dan penyerapan 100%). Menampilkan 4 kartu infrastruktur, sanitasi, sosial, dan fasilitas umum dengan warna ikon beragam agar lebih menarik.
7. **Sejarah Highlight**: Latar belakang hitam dengan teks "Peristiwa Perang Bora 1905" (dari `sejarah.md`).
8. **Potensi & Infrastruktur**: Tiga kartu menampilkan infrastruktur desa.
9. **Footer CTA**: Gambar mentari terbenam dan tombol "Lihat Data Transparansi".
