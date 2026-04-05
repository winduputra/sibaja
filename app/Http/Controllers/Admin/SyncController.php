<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SyncLog;
use App\Services\{DataSyncService, InaprocApiService};
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function index()
    {
        $logs = SyncLog::orderByDesc('id')->paginate(30);
        return view('admin.sync', compact('logs'));
    }

    public function sync(Request $request)
    {
        $group = $request->get('group', 'all');
        $tahun = (int) ($request->get('tahun') ?: env('INAPROC_TAHUN', 2026));

        $service = new DataSyncService(new InaprocApiService());

        try {
            if ($group === 'all') {
                $results = $service->syncAll($tahun);
            } else {
                $results = $service->syncGroup($group, $tahun);
            }

            $totalSynced = array_sum(array_column($results, 'synced'));
            $errors = count(array_filter($results, fn($r) => isset($r['error'])));

            return back()->with('success', "Sync selesai. {$totalSynced} records synced. {$errors} errors.");
        } catch (\Exception $e) {
            return back()->with('error', 'Sync gagal: ' . $e->getMessage());
        }
    }
}
