<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statistic;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public function index()
    {
        // Bersihkan data ganda/redundant pada statistik (menghindari double sum di dashboard)
        Statistic::where('group', 'penduduk')->whereIn('label', ['Total Penduduk', 'Total'])->delete();

        // Fetch all statistics grouped by 'group'
        $statistics = Statistic::orderBy('sort_order')->get()->groupBy('group');
        
        // If empty or missing categories (we'll just check if count is less than 24, which is the full set), re-seed.
        if (Statistic::count() < 24) {
            Statistic::truncate(); // Hapus semua agar bersih sebelum re-seed
            $defaultStats = [
                // Penduduk (4)
                ['group' => 'penduduk', 'key' => 'laki_laki', 'label' => 'Laki-laki', 'value' => 1229, 'sort_order' => 1],
                ['group' => 'penduduk', 'key' => 'perempuan', 'label' => 'Perempuan', 'value' => 1156, 'sort_order' => 2],
                ['group' => 'penduduk', 'key' => 'kk', 'label' => 'Kepala Keluarga (KK)', 'value' => 684, 'sort_order' => 3],
                ['group' => 'penduduk', 'key' => 'rtm', 'label' => 'Rumah Tangga Miskin', 'value' => 72, 'sort_order' => 4],
                
                // Pendidikan (9)
                ['group' => 'pendidikan', 'key' => 'edu_sd', 'label' => 'SD/Sederajat', 'value' => 713, 'sort_order' => 1],
                ['group' => 'pendidikan', 'key' => 'edu_sltp', 'label' => 'SLTP', 'value' => 477, 'sort_order' => 2],
                ['group' => 'pendidikan', 'key' => 'edu_slta', 'label' => 'SLTA', 'value' => 796, 'sort_order' => 3],
                ['group' => 'pendidikan', 'key' => 'edu_d1', 'label' => 'D1', 'value' => 7, 'sort_order' => 4],
                ['group' => 'pendidikan', 'key' => 'edu_d2', 'label' => 'D2', 'value' => 5, 'sort_order' => 5],
                ['group' => 'pendidikan', 'key' => 'edu_d3', 'label' => 'D3', 'value' => 12, 'sort_order' => 6],
                ['group' => 'pendidikan', 'key' => 'edu_s1', 'label' => 'S1', 'value' => 70, 'sort_order' => 7],
                ['group' => 'pendidikan', 'key' => 'edu_s2', 'label' => 'S2', 'value' => 2, 'sort_order' => 8],
                ['group' => 'pendidikan', 'key' => 'edu_s3', 'label' => 'S3', 'value' => 3, 'sort_order' => 9],
                
                // Pekerjaan (11)
                ['group' => 'pekerjaan', 'key' => 'job_petani', 'label' => 'Petani', 'value' => 1095, 'sort_order' => 1],
                ['group' => 'pekerjaan', 'key' => 'job_buruh_tani', 'label' => 'Buruh Tani', 'value' => 302, 'sort_order' => 2],
                ['group' => 'pekerjaan', 'key' => 'job_buruh_harian', 'label' => 'Buruh Harian Lepas', 'value' => 256, 'sort_order' => 3],
                ['group' => 'pekerjaan', 'key' => 'job_pertukangan', 'label' => 'Pertukangan', 'value' => 63, 'sort_order' => 4],
                ['group' => 'pekerjaan', 'key' => 'job_umkm', 'label' => 'UMKM', 'value' => 41, 'sort_order' => 5],
                ['group' => 'pekerjaan', 'key' => 'job_pns', 'label' => 'PNS / Honorer', 'value' => 31, 'sort_order' => 6],
                ['group' => 'pekerjaan', 'key' => 'job_karyawan', 'label' => 'Karyawan Swasta', 'value' => 21, 'sort_order' => 7],
                ['group' => 'pekerjaan', 'key' => 'job_pedagang', 'label' => 'Pedagang', 'value' => 15, 'sort_order' => 8],
                ['group' => 'pekerjaan', 'key' => 'job_ojek', 'label' => 'Pengemudi / Ojek', 'value' => 12, 'sort_order' => 9],
                ['group' => 'pekerjaan', 'key' => 'job_polri', 'label' => 'Polri', 'value' => 4, 'sort_order' => 10],
                ['group' => 'pekerjaan', 'key' => 'job_tni', 'label' => 'TNI', 'value' => 3, 'sort_order' => 11],
            ];
            Statistic::insert($defaultStats);
            $statistics = Statistic::orderBy('sort_order')->get()->groupBy('group');
        }

        return view('admin.statistics.index', compact('statistics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'stats' => 'required|array',
            'stats.*' => 'required|numeric|min:0',
        ]);

        foreach ($validated['stats'] as $id => $value) {
            Statistic::where('id', $id)->update(['value' => $value]);
        }

        return redirect()->route('admin.statistics.index')->with('success', 'Data statistik berhasil diperbarui.');
    }
}
