<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statistic;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public function index()
    {
        // Fetch all statistics grouped by 'group'
        $statistics = Statistic::orderBy('sort_order')->get()->groupBy('group');
        
        // If empty (first run), we can seed some defaults here or let the view handle it.
        if ($statistics->isEmpty()) {
            $defaultStats = [
                ['group' => 'penduduk', 'key' => 'laki_laki', 'label' => 'Laki-laki', 'value' => 0, 'sort_order' => 1],
                ['group' => 'penduduk', 'key' => 'perempuan', 'label' => 'Perempuan', 'value' => 0, 'sort_order' => 2],
                ['group' => 'pendidikan', 'key' => 'sd', 'label' => 'Tamat SD/Sederajat', 'value' => 0, 'sort_order' => 1],
                ['group' => 'pendidikan', 'key' => 'smp', 'label' => 'Tamat SMP/Sederajat', 'value' => 0, 'sort_order' => 2],
                ['group' => 'pendidikan', 'key' => 'sma', 'label' => 'Tamat SMA/Sederajat', 'value' => 0, 'sort_order' => 3],
                ['group' => 'pendidikan', 'key' => 'sarjana', 'label' => 'Sarjana (S1/S2/S3)', 'value' => 0, 'sort_order' => 4],
                ['group' => 'pekerjaan', 'key' => 'petani', 'label' => 'Petani/Pekebun', 'value' => 0, 'sort_order' => 1],
                ['group' => 'pekerjaan', 'key' => 'pns', 'label' => 'PNS/TNI/POLRI', 'value' => 0, 'sort_order' => 2],
                ['group' => 'pekerjaan', 'key' => 'wiraswasta', 'label' => 'Wiraswasta', 'value' => 0, 'sort_order' => 3],
                ['group' => 'pekerjaan', 'key' => 'lainnya', 'label' => 'Lainnya', 'value' => 0, 'sort_order' => 4],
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
