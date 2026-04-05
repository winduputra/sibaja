<?php

namespace App\Http\Controllers;

use App\Models\{RupPenyedia, RupSwakelola, TenderPengumuman, TenderKontrak, TenderSelesai,
    NontenderPengumuman, NontenderKontrak, NontenderSelesai,
    EkatalogV6, EkatalogV5, Swakelola, SwakelolaRealisasi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', env('INAPROC_TAHUN', 2026));
        $years = $this->getAvailableYears();

        // Summary stats
        $stats = [
            'total_paket_rup' => RupPenyedia::where('tahun', $tahun)->count() + RupSwakelola::where('tahun', $tahun)->count(),
            'total_pagu_rup' => RupPenyedia::where('tahun', $tahun)->sum('pagu') + RupSwakelola::where('tahun', $tahun)->sum('pagu'),
            'total_tender' => TenderPengumuman::where('tahun', $tahun)->count(),
            'total_nilai_tender' => TenderKontrak::where('tahun', $tahun)->sum('nilai_kontrak'),
            'total_nontender' => NontenderPengumuman::where('tahun', $tahun)->count(),
            'total_nilai_nontender' => NontenderKontrak::where('tahun', $tahun)->sum('nilai_kontrak'),
            'total_epurchasing' => EkatalogV6::where('tahun', $tahun)->count() + EkatalogV5::where('tahun', $tahun)->count(),
            'total_nilai_epurchasing' => EkatalogV6::where('tahun', $tahun)->sum('total') + EkatalogV5::where('tahun', $tahun)->sum('total_harga'),
            'total_swakelola' => Swakelola::where('tahun', $tahun)->count(),
            'total_realisasi_swakelola' => Swakelola::where('tahun', $tahun)->sum('total_realisasi'),
        ];

        // Charts data
        $tenderByStatus = TenderPengumuman::where('tahun', $tahun)
            ->select('status_tender', DB::raw('count(*) as total'))
            ->groupBy('status_tender')
            ->pluck('total', 'status_tender');

        $tenderByJenis = TenderPengumuman::where('tahun', $tahun)
            ->select('jenis_pengadaan', DB::raw('count(*) as total'))
            ->groupBy('jenis_pengadaan')
            ->pluck('total', 'jenis_pengadaan');

        $topSatker = TenderPengumuman::where('tahun', $tahun)
            ->select('nama_satker', DB::raw('count(*) as total_paket'), DB::raw('sum(pagu) as total_pagu'))
            ->groupBy('nama_satker')
            ->orderByDesc('total_pagu')
            ->limit(10)
            ->get();

        $nontenderByStatus = NontenderPengumuman::where('tahun', $tahun)
            ->select('status_nontender', DB::raw('count(*) as total'))
            ->groupBy('status_nontender')
            ->pluck('total', 'status_nontender');

        return view('dashboard', compact(
            'tahun', 'years', 'stats',
            'tenderByStatus', 'tenderByJenis', 'topSatker', 'nontenderByStatus'
        ));
    }

    protected function getAvailableYears(): array
    {
        $currentYear = (int) date('Y');
        $years = [];
        for ($y = 2025; $y <= $currentYear + 1; $y++) {
            $years[] = $y;
        }
        return $years;
    }
}
