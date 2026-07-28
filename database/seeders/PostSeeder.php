<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    public function run()
    {
        $posts = [
            [
                'title' => 'Pelaksanaan Posyandu Rutin Desa Bora',
                'category' => 'berita',
                'content' => '<p>Kegiatan Posyandu balita dan ibu hamil rutin dilaksanakan di Desa Bora pada tanggal 10 Juli 2026. Kegiatan ini bertujuan untuk memantau tumbuh kembang balita serta kesehatan ibu hamil yang ada di wilayah desa. Turut hadir bidan desa beserta kader posyandu yang dengan antusias melayani masyarakat.</p>',
                'featured_image' => 'images/berita/posyandu-bora.webp',
                'status' => 'published',
                'published_at' => Carbon::parse('2026-07-10 09:00:00'),
            ],
            [
                'title' => 'Pemaparan Program Kerja Mahasiswa KKN 117 Tematik Saintek UNTAD',
                'category' => 'berita',
                'content' => '<p>Pada tanggal 12 Juli 2026, mahasiswa KKN (Kuliah Kerja Nyata) angkatan 117 Tematik Saintek dari Universitas Tadulako (UNTAD) menggelar pemaparan program kerja di Aula Kantor Desa Bora. Acara ini dihadiri oleh Pemerintah Desa Bora beserta tokoh masyarakat. Pemaparan ini memaparkan rencana inovasi dan kolaborasi teknologi tepat guna untuk memajukan potensi desa.</p>',
                'featured_image' => 'images/berita/proker.webp',
                'status' => 'published',
                'published_at' => Carbon::parse('2026-07-12 10:00:00'),
            ],
            [
                'title' => 'Senam Zumba Bersama Ibu-ibu Desa dan Mahasiswa KKN 117',
                'category' => 'agenda',
                'content' => '<p>Untuk menjaga kebugaran jasmani serta mempererat tali silaturahmi, Pemerintah Desa Bora bersama ibu-ibu desa mengadakan senam Zumba bersama mahasiswa KKN Tematik 117 Saintek UNTAD. Kegiatan seru ini diselenggarakan pada tanggal 26 Juli 2026 di lapangan desa, dan diikuti dengan penuh semangat oleh seluruh peserta.</p>',
                'featured_image' => 'images/berita/zumba.webp',
                'status' => 'published',
                'published_at' => Carbon::parse('2026-07-26 16:30:00'),
            ],
        ];

        foreach ($posts as $post) {
            $post['slug'] = Str::slug($post['title']);
            Post::updateOrCreate(
                ['slug' => $post['slug']], // Update jika sudah ada berdasarkan slug
                $post
            );
        }
    }
}
