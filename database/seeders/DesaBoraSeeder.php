<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DesaBoraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Village Info
        DB::table('village_info')->insert([
            ['key' => 'nama_desa', 'value' => 'Bora'],
            ['key' => 'kecamatan', 'value' => 'Sigi Biromaru'],
            ['key' => 'kabupaten', 'value' => 'Sigi'],
            ['key' => 'provinsi', 'value' => 'Sulawesi Tengah'],
        ]);

        // Seed Statistics
        DB::table('statistics')->insert([
            ['group' => 'penduduk', 'key' => 'total', 'label' => 'Total Penduduk', 'value' => 2385, 'sort_order' => 1],
            ['group' => 'penduduk', 'key' => 'laki_laki', 'label' => 'Laki-laki', 'value' => 1200, 'sort_order' => 2],
            ['group' => 'penduduk', 'key' => 'perempuan', 'label' => 'Perempuan', 'value' => 1185, 'sort_order' => 3],
            ['group' => 'pekerjaan', 'key' => 'petani', 'label' => 'Petani', 'value' => 1095, 'sort_order' => 1],
        ]);
    }
}
