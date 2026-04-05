<?php

namespace App\Http\Controllers;

use App\Models\{EkatalogV6, EkatalogV5};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EkatalogController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', env('INAPROC_TAHUN', 2026));
        $search = $request->get('search');
        $tab = $request->get('tab', 'v6');
        $years = $this->getYears();

        $stats = [
            'total_v6' => EkatalogV6::where('tahun', $tahun)->count(),
            'total_v5' => EkatalogV5::where('tahun', $tahun)->count(),
            'total_nilai_v6' => EkatalogV6::where('tahun', $tahun)->sum('total'),
            'total_nilai_v5' => EkatalogV5::where('tahun', $tahun)->sum('total_harga'),
        ];

        $v6ByStatus = EkatalogV6::where('tahun', $tahun)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        $query = match ($tab) {
            'v5' => EkatalogV5::where('tahun', $tahun),
            default => EkatalogV6::where('tahun', $tahun),
        };

        if ($search) {
            $query->where(function ($q) use ($search, $tab) {
                if ($tab === 'v5') {
                    $q->where('nama_paket', 'like', "%{$search}%")
                      ->orWhere('nama_satker', 'like', "%{$search}%");
                } else {
                    $q->where('rup_name', 'like', "%{$search}%")
                      ->orWhere('nama_satker', 'like', "%{$search}%");
                }
            });
        }

        $data = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('ekatalog.index', compact(
            'tahun', 'years', 'stats', 'tab', 'search', 'data', 'v6ByStatus'
        ));
    }

    protected function getYears(): array
    {
        $years = [];
        for ($y = 2025; $y <= (int)date('Y') + 1; $y++) $years[] = $y;
        return $years;
    }
}
