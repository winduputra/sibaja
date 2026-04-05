<?php

namespace App\Http\Controllers;

use App\Models\{Swakelola, SwakelolaRealisasi, PencatatanNontender};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RealisasiController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', env('INAPROC_TAHUN', 2026));
        $search = $request->get('search');
        $tab = $request->get('tab', 'swakelola');
        $years = $this->getYears();

        $stats = [
            'total_swakelola' => Swakelola::where('tahun', $tahun)->count(),
            'total_pagu_swakelola' => Swakelola::where('tahun', $tahun)->sum('pagu'),
            'total_realisasi_swakelola' => Swakelola::where('tahun', $tahun)->sum('total_realisasi'),
            'total_realisasi_detail' => SwakelolaRealisasi::where('tahun', $tahun)->sum('nilai_realisasi'),
            'total_pencatatan_nt' => PencatatanNontender::where('tahun', $tahun)->count(),
            'total_realisasi_nt' => PencatatanNontender::where('tahun', $tahun)->sum('nilai_realisasi'),
        ];

        $byTipe = Swakelola::where('tahun', $tahun)
            ->select('tipe_swakelola_nama', DB::raw('count(*) as total'), DB::raw('sum(pagu) as total_pagu'))
            ->groupBy('tipe_swakelola_nama')->get();

        $query = match ($tab) {
            'realisasi' => SwakelolaRealisasi::where('tahun', $tahun),
            'pencatatan_nt' => PencatatanNontender::where('tahun', $tahun),
            default => Swakelola::where('tahun', $tahun),
        };

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_paket', 'like', "%{$search}%")
                  ->orWhere('nama_satker', 'like', "%{$search}%");
            });
        }

        $data = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('realisasi.index', compact(
            'tahun', 'years', 'stats', 'tab', 'search', 'data', 'byTipe'
        ));
    }

    protected function getYears(): array
    {
        $years = [];
        for ($y = 2025; $y <= (int)date('Y') + 1; $y++) $years[] = $y;
        return $years;
    }
}
