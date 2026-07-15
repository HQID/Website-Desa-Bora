# Rancangan Implementasi — Website Profil Desa Bora (FINAL)

> Berdasarkan: [PRD Website Profil Desa Bora v2.0](file:///c:/Users/asus/Desktop/desabora-web/docs/PRD%20Website%20Profil%20Desa%20Bora%20v2.0%20%28Laravel%20Monolith%29.md)

## 1. Keputusan Final

| Aspek | Keputusan |
|-------|-----------|
| **CSS Framework** | Tailwind CSS — dikonfigurasi melalui Laravel Vite untuk UI yang modern dan *custom* |
| **Tema Warna** | Putih / Abu-abu muda dengan aksen Hijau (nuansa alam/desa yang bersih, natural, dan modern) |
| **Mode Tampilan** | Light mode saja |
| **Bahasa** | Bahasa Indonesia |
| **Konten** | Placeholder + seed data dari PRD |
| **Peta** | Embed Google Maps |
| **Rich Text Editor** | CKEditor 5 (CDN) |
| **Admin** | Single admin account |
| **SEO** | Implementasi dasar (meta tags, OG, sitemap) |
| **Analytics** | Slot GA tag (belum aktif) |
| **Testing** | Skip untuk MVP |
| **Inisialisasi** | Langsung di folder `desabora-web/` |

---

## 2. Design System — Palet Warna

```text
Primary (Hijau):     #16A34A (hijau alam/desa)        → Navbar, Tombol, Aksen, Ikon utama
Primary Dark:        #15803D                          → Hover state untuk tombol/link
Secondary (Hijau Muda): #F0FDF4                       → Background section alternating / highlight halus
White:               #FFFFFF                          → Background utama aplikasi
Off-White:           #F9FAFB                          → Background section abu terang
Dark Text:           #1F2937                          → Body text utama
Medium Text:         #6B7280                          → Caption, teks sekunder
Light Border:        #E5E7EB                          → Card border, divider
Hero Overlay:        rgba(22, 163, 74, 0.7)           → Overlay hijau di hero banner
```

---

## 3. Arsitektur Teknis

### 3.1 Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 11.x (PHP 8.2+) |
| Frontend | Blade + Tailwind CSS (via Vite) |
| Database | MySQL 8.0 |
| Charts | Chart.js 4.x (CDN) |
| Rich Text | CKEditor 5 (CDN) |
| Image Processing | Intervention Image v3 |
| Icons | Heroicons / FontAwesome (via SVG/CDN) |
| Font | Google Fonts — **Inter** (modern, readable) |
| Deploy | FTP ke Hostinger |

### 3.2 Database Schema

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        timestamp created_at
    }

    posts {
        bigint id PK
        string title
        string slug UK
        text content
        string featured_image "nullable"
        enum status "draft, published"
        enum category "berita, pengumuman, agenda"
        timestamp published_at "nullable"
        timestamps created_at
    }

    statistics {
        bigint id PK
        string group "penduduk, pendidikan, pekerjaan"
        string key "laki_laki, perempuan, sd, smp..."
        string label "Laki-laki, Perempuan, SD..."
        integer value
        integer sort_order
        timestamps created_at
    }

    budget_years {
        bigint id PK
        year fiscal_year
        bigint total_budget
        bigint absorbed_budget
        text description "nullable"
        timestamps created_at
    }

    gallery_items {
        bigint id PK
        bigint budget_year_id FK
        string title
        string image_path
        text caption "nullable"
        integer sort_order
        timestamps created_at
    }

    village_info {
        bigint id PK
        string key UK "nama_desa, kecamatan, sambutan..."
        text value
        timestamps created_at
    }

    budget_years ||--o{ gallery_items : "has photos"
```

### 3.3 Routes

```text
GET  /                      → Beranda
GET  /profil/sejarah        → Sejarah Desa
GET  /infografis            → Grafik Demografi & Anggaran
GET  /kabar-desa            → Daftar Berita
GET  /kabar-desa/{slug}     → Detail Berita
GET  /transparansi          → Dana Desa & Galeri

GET  /admin/login           → Login Form
POST /admin/login           → Auth
GET  /admin/dashboard       → Dashboard CMS
     /admin/posts           → CRUD Berita (resource)
GET  /admin/statistics      → Form Edit Statistik
PUT  /admin/statistics      → Update Statistik
     /admin/gallery         → CRUD Galeri (resource)
```

---

## 4. Strategi Optimasi & Setup

| Aspek | Implementasi |
|-------|-------------|
| **Storage** | `Storage::disk('public')` + PHP symlink script |
| **Kompresi Gambar** | Intervention Image: max 1200px, quality 75% |
| **Chart** | Client-side Chart.js CDN (zero server load) |
| **Caching** | `php artisan config:cache`, `view:cache` |
| **Assets** | Chart.js, CKEditor, Fonts via CDN, Tailwind via Vite build |
| **Deploy** | FTP upload (termasuk folder build Vite `public/build`) |

---

## 5. Fase Pengerjaan

| Fase | Scope |
|------|-------|
| **Fase 1** | Inisialisasi proyek, konfigurasi Tailwind CSS via Vite, DB migrations, seeders, layouts Blade utama. |
| **Fase 2** | Halaman publik: Beranda, Sejarah, Infografis, Kabar Desa, Transparansi (fokus desain UI/UX dengan Tailwind). |
| **Fase 3** | Panel admin: Auth, Dashboard, CRUD Berita, Edit Statistik, Galeri. |
| **Fase 4** | Optimasi: kompresi gambar, SEO meta tags, responsive polish, deploy script. |
