<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    protected array $modelMap = [
        'tender_pengumuman' => \App\Models\TenderPengumuman::class,
        'tender_kontrak' => \App\Models\TenderKontrak::class,
        'tender_selesai' => \App\Models\TenderSelesai::class,
        'nontender_pengumuman' => \App\Models\NontenderPengumuman::class,
        'nontender_kontrak' => \App\Models\NontenderKontrak::class,
        'nontender_selesai' => \App\Models\NontenderSelesai::class,
        'pencatatan_nontender' => \App\Models\PencatatanNontender::class,
        'rup_penyedia' => \App\Models\RupPenyedia::class,
        'rup_swakelola' => \App\Models\RupSwakelola::class,
        'ekatalog_v6' => \App\Models\EkatalogV6::class,
        'ekatalog_v5' => \App\Models\EkatalogV5::class,
        'swakelola' => \App\Models\Swakelola::class,
        'swakelola_realisasi' => \App\Models\SwakelolaRealisasi::class,
    ];

    public function exportPdf(Request $request, string $type)
    {
        $tahun = $request->get('tahun', env('INAPROC_TAHUN', 2026));
        $modelClass = $this->modelMap[$type] ?? null;

        if (!$modelClass) {
            abort(404, 'Tipe data tidak ditemukan.');
        }

        $data = $modelClass::where('tahun', $tahun)->get();
        $title = $this->getTitle($type);

        $pdf = Pdf::loadView('exports.pdf', compact('data', 'title', 'tahun', 'type'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("sibaja_{$type}_{$tahun}.pdf");
    }

    public function exportExcel(Request $request, string $type)
    {
        $tahun = $request->get('tahun', env('INAPROC_TAHUN', 2026));
        $modelClass = $this->modelMap[$type] ?? null;

        if (!$modelClass) {
            abort(404, 'Tipe data tidak ditemukan.');
        }

        $data = $modelClass::where('tahun', $tahun)->get();
        $title = $this->getTitle($type);

        $filename = "sibaja_{$type}_{$tahun}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($data, $title) {
            $file = fopen('php://output', 'w');
            // BOM for Excel UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            if ($data->isNotEmpty()) {
                // Headers
                $columns = array_keys($data->first()->toArray());
                $columns = array_filter($columns, fn($c) => !in_array($c, ['id', 'created_at', 'updated_at']));
                fputcsv($file, $columns);

                // Data rows
                foreach ($data as $row) {
                    $rowData = [];
                    foreach ($columns as $col) {
                        $rowData[] = $row->{$col};
                    }
                    fputcsv($file, $rowData);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function getTitle(string $type): string
    {
        return match ($type) {
            'tender_pengumuman' => 'Tender - Pengumuman',
            'tender_kontrak' => 'Tender - Kontrak',
            'tender_selesai' => 'Tender - Selesai',
            'nontender_pengumuman' => 'Non Tender - Pengumuman',
            'nontender_kontrak' => 'Non Tender - Kontrak',
            'nontender_selesai' => 'Non Tender - Selesai',
            'pencatatan_nontender' => 'Pencatatan Non Tender - Realisasi',
            'rup_penyedia' => 'RUP - Paket Penyedia',
            'rup_swakelola' => 'RUP - Paket Swakelola',
            'ekatalog_v6' => 'E-Katalog V6',
            'ekatalog_v5' => 'E-Katalog V5 (Archive)',
            'swakelola' => 'Swakelola',
            'swakelola_realisasi' => 'Swakelola - Realisasi',
            default => ucfirst(str_replace('_', ' ', $type)),
        };
    }
}
