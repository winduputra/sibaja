<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'bearer_token' => env('INAPROC_BEARER_TOKEN'),
            'base_url' => env('INAPROC_BASE_URL'),
            'kode_klpd' => env('INAPROC_KODE_KLPD'),
            'tahun' => env('INAPROC_TAHUN'),
        ];

        // Override with database settings if exist
        foreach ($settings as $key => $value) {
            $dbValue = Setting::getValue("inaproc_{$key}");
            if ($dbValue) {
                $settings[$key] = $dbValue;
            }
        }

        $apiEndpoints = [
            'Master Satker' => env('INAPROC_URL_MASTER_SATKER'),
            'Paket Penyedia' => env('INAPROC_URL_PAKET_PENYEDIA'),
            'Paket Swakelola' => env('INAPROC_URL_PAKET_SWAKELOLA'),
            'Non Tender Kontrak' => env('INAPROC_URL_NONTENDER_KONTRAK'),
            'Non Tender Pengumuman' => env('INAPROC_URL_NONTENDER_PENGUMUMAN'),
            'Non Tender Selesai' => env('INAPROC_URL_NONTENDER_SELESAI'),
            'Pencatatan Non Tender' => env('INAPROC_URL_PENCATATAN_NONTENDER'),
            'Tender Pengumuman' => env('INAPROC_URL_TENDER_PENGUMUMAN'),
            'Tender Kontrak' => env('INAPROC_URL_TENDER_KONTRAK'),
            'Tender Selesai' => env('INAPROC_URL_TENDER_SELESAI'),
            'Swakelola' => env('INAPROC_URL_SWAKELOLA'),
            'Swakelola Realisasi' => env('INAPROC_URL_SWAKELOLA_REALISASI'),
            'E-Katalog V6' => env('INAPROC_URL_EKATALOG_V6'),
            'E-Katalog V5' => env('INAPROC_URL_EKATALOG_V5'),
            'Instansi Satker' => env('INAPROC_URL_INSTANSI_SATKER'),
        ];

        return view('admin.settings', compact('settings', 'apiEndpoints'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'bearer_token' => 'required|string',
            'base_url' => 'required|url',
        ]);

        Setting::setValue('inaproc_bearer_token', $request->bearer_token, 'api');
        Setting::setValue('inaproc_base_url', $request->base_url, 'api');

        if ($request->filled('kode_klpd')) {
            Setting::setValue('inaproc_kode_klpd', $request->kode_klpd, 'api');
        }

        // Update .env file for bearer token
        $this->updateEnvFile('INAPROC_BEARER_TOKEN', $request->bearer_token);
        $this->updateEnvFile('INAPROC_BASE_URL', $request->base_url);

        return back()->with('success', 'Settings berhasil diupdate.');
    }

    protected function updateEnvFile(string $key, string $value): void
    {
        $path = base_path('.env');
        $content = file_get_contents($path);

        if (strpos($content, "{$key}=") !== false) {
            $content = preg_replace(
                "/^{$key}=.*/m",
                "{$key}={$value}",
                $content
            );
        } else {
            $content .= "\n{$key}={$value}";
        }

        file_put_contents($path, $content);
    }
}
