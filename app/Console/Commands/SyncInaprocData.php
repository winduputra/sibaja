<?php

namespace App\Console\Commands;

use App\Services\DataSyncService;
use App\Services\InaprocApiService;
use Illuminate\Console\Command;

class SyncInaprocData extends Command
{
    protected $signature = 'sibaja:sync
        {--api=all : Sync specific API group (all, rup, tender, nontender, swakelola, ekatalog)}
        {--tahun= : Tahun data to sync (default from .env)}';

    protected $description = 'Sync data from INAPROC API to local database';

    public function handle(): int
    {
        $apiGroup = $this->option('api');
        $tahun = (int) ($this->option('tahun') ?: env('INAPROC_TAHUN', 2026));

        $this->info("╔══════════════════════════════════════════════╗");
        $this->info("║     SIBAJA - INAPROC Data Sync               ║");
        $this->info("╠══════════════════════════════════════════════╣");
        $this->info("║  API Group : {$apiGroup}");
        $this->info("║  Tahun     : {$tahun}");
        $this->info("╚══════════════════════════════════════════════╝");
        $this->newLine();

        $service = new DataSyncService(new InaprocApiService());

        $startTime = microtime(true);

        if ($apiGroup === 'all') {
            $results = $service->syncAll($tahun, function ($message) {
                $this->line("  " . $message);
            });
        } else {
            $results = $service->syncGroup($apiGroup, $tahun, function ($message) {
                $this->line("  " . $message);
            });
        }

        $elapsed = round(microtime(true) - $startTime, 2);

        $this->newLine();
        $this->info("═══════════════════════════════════════════════");
        $this->info("  Sync Summary (completed in {$elapsed}s)");
        $this->info("═══════════════════════════════════════════════");

        $totalSynced = 0;
        $totalSkipped = 0;
        $errors = 0;

        foreach ($results as $api => $result) {
            $status = isset($result['error']) ? '✗' : '✓';
            $synced = $result['synced'] ?? 0;
            $skipped = $result['skipped'] ?? 0;
            $totalSynced += $synced;
            $totalSkipped += $skipped;

            if (isset($result['error'])) {
                $errors++;
                $this->error("  {$status} {$api}: {$result['error']}");
            } else {
                $this->info("  {$status} {$api}: {$synced} synced, {$skipped} skipped");
            }
        }

        $this->newLine();
        $this->info("  Total: {$totalSynced} synced, {$totalSkipped} skipped, {$errors} errors");

        return $errors > 0 ? Command::FAILURE : Command::SUCCESS;
    }
}
