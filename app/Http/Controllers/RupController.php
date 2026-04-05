<?php

namespace App\Http\Controllers;

use App\Models\{RupPenyedia, RupSwakelola, MasterSatker};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RupController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', env('INAPROC_TAHUN', 2026));
        $search = $request->get('search');
        $tab = $request->get('tab', 'penyedia');
        $years = $this->getYears();

        $stats = [
            'total_penyedia' => RupPenyedia::where('tahun', $tahun)->count(),
            'total_swakelola' => RupSwakelola::where('tahun', $tahun)->count(),
            'total_pagu_penyedia' => RupPenyedia::where('tahun', $tahun)->sum('pagu'),
            'total_pagu_swakelola' => RupSwakelola::where('tahun', $tahun)->sum('pagu'),
            'total_satker' => MasterSatker::where('tahun_filter', $tahun)->count(),
        ];

        $byJenis = RupPenyedia::where('tahun', $tahun)
            ->select('jenis_pengadaan', DB::raw('count(*) as total'), DB::raw('sum(pagu) as total_pagu'))
            ->groupBy('jenis_pengadaan')->get();

        $byMetode = RupPenyedia::where('tahun', $tahun)
            ->select('metode_pengadaan', DB::raw('count(*) as total'))
            ->groupBy('metode_pengadaan')->pluck('total', 'metode_pengadaan');

        $query = match ($tab) {
            'swakelola' => RupSwakelola::where('tahun', $tahun),
            default => RupPenyedia::where('tahun', $tahun),
        };

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_paket', 'like', "%{$search}%")
                  ->orWhere('nama_satker', 'like', "%{$search}%");
            });
        }

        $data = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('rup.index', compact(
            'tahun', 'years', 'stats', 'tab', 'search', 'data',
            'byJenis', 'byMetode'
        ));
    }

    protected function getYears(): array
    {
        $years = [];
        for ($y = 2025; $y <= (int)date('Y') + 1; $y++) $years[] = $y;
        return $years;
    }
}
