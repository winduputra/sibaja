<?php

namespace App\Http\Controllers;

use App\Models\{NontenderPengumuman, NontenderKontrak, NontenderSelesai, PencatatanNontender};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NonTenderController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', env('INAPROC_TAHUN', 2026));
        $search = $request->get('search');
        $tab = $request->get('tab', 'pengumuman');
        $years = $this->getYears();

        $stats = [
            'total_pengumuman' => NontenderPengumuman::where('tahun', $tahun)->count(),
            'total_kontrak' => NontenderKontrak::where('tahun', $tahun)->count(),
            'total_selesai' => NontenderSelesai::where('tahun', $tahun)->count(),
            'total_pencatatan' => PencatatanNontender::where('tahun', $tahun)->count(),
            'total_pagu' => NontenderPengumuman::where('tahun', $tahun)->sum('pagu'),
            'total_nilai_kontrak' => NontenderKontrak::where('tahun', $tahun)->sum('nilai_kontrak'),
            'total_realisasi' => PencatatanNontender::where('tahun', $tahun)->sum('nilai_realisasi'),
        ];

        $byStatus = NontenderPengumuman::where('tahun', $tahun)
            ->select('status_nontender', DB::raw('count(*) as total'))
            ->groupBy('status_nontender')->pluck('total', 'status_nontender');

        $byJenis = NontenderPengumuman::where('tahun', $tahun)
            ->select('jenis_pengadaan', DB::raw('count(*) as total'))
            ->groupBy('jenis_pengadaan')->pluck('total', 'jenis_pengadaan');

        $query = match ($tab) {
            'kontrak' => NontenderKontrak::where('tahun', $tahun),
            'selesai' => NontenderSelesai::where('tahun', $tahun),
            'pencatatan' => PencatatanNontender::where('tahun', $tahun),
            default => NontenderPengumuman::where('tahun', $tahun),
        };

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_paket', 'like', "%{$search}%")
                  ->orWhere('nama_satker', 'like', "%{$search}%");
            });
        }

        $data = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('nontender.index', compact(
            'tahun', 'years', 'stats', 'tab', 'search', 'data',
            'byStatus', 'byJenis'
        ));
    }

    protected function getYears(): array
    {
        $years = [];
        for ($y = 2025; $y <= (int)date('Y') + 1; $y++) $years[] = $y;
        return $years;
    }
}
