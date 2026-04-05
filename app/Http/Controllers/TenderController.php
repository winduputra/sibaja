<?php

namespace App\Http\Controllers;

use App\Models\{TenderPengumuman, TenderKontrak, TenderSelesai};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenderController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', env('INAPROC_TAHUN', 2026));
        $search = $request->get('search');
        $tab = $request->get('tab', 'pengumuman');
        $years = $this->getYears();

        // Stats
        $stats = [
            'total_pengumuman' => TenderPengumuman::where('tahun', $tahun)->count(),
            'total_kontrak' => TenderKontrak::where('tahun', $tahun)->count(),
            'total_selesai' => TenderSelesai::where('tahun', $tahun)->count(),
            'total_pagu' => TenderPengumuman::where('tahun', $tahun)->sum('pagu'),
            'total_hps' => TenderPengumuman::where('tahun', $tahun)->sum('hps'),
            'total_nilai_kontrak' => TenderKontrak::where('tahun', $tahun)->sum('nilai_kontrak'),
        ];

        // Chart: by status
        $byStatus = TenderPengumuman::where('tahun', $tahun)
            ->select('status_tender', DB::raw('count(*) as total'))
            ->groupBy('status_tender')->pluck('total', 'status_tender');

        // Chart: by jenis
        $byJenis = TenderPengumuman::where('tahun', $tahun)
            ->select('jenis_pengadaan', DB::raw('count(*) as total'))
            ->groupBy('jenis_pengadaan')->pluck('total', 'jenis_pengadaan');

        // Chart: by metode
        $byMetode = TenderPengumuman::where('tahun', $tahun)
            ->select('mtd_pemilihan', DB::raw('count(*) as total'))
            ->groupBy('mtd_pemilihan')->pluck('total', 'mtd_pemilihan');

        // Data tables
        $query = match ($tab) {
            'kontrak' => TenderKontrak::where('tahun', $tahun),
            'selesai' => TenderSelesai::where('tahun', $tahun),
            default => TenderPengumuman::where('tahun', $tahun),
        };

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_paket', 'like', "%{$search}%")
                  ->orWhere('nama_satker', 'like', "%{$search}%");
            });
        }

        $data = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('tender.index', compact(
            'tahun', 'years', 'stats', 'tab', 'search', 'data',
            'byStatus', 'byJenis', 'byMetode'
        ));
    }

    protected function getYears(): array
    {
        $years = [];
        for ($y = 2025; $y <= (int)date('Y') + 1; $y++) $years[] = $y;
        return $years;
    }
}
