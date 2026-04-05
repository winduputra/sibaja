<?php

namespace App\Services;

use App\Models\{
    MasterSatker, RupPenyedia, RupSwakelola,
    NontenderKontrak, NontenderPengumuman, NontenderSelesai, PencatatanNontender,
    TenderPengumuman, TenderKontrak, TenderSelesai,
    Swakelola, SwakelolaRealisasi,
    EkatalogV6, EkatalogV5, InstansiSatker, SyncLog
};
use Illuminate\Support\Facades\Log;

class DataSyncService
{
    protected InaprocApiService $api;

    public function __construct(InaprocApiService $api)
    {
        $this->api = $api;
    }

    /**
     * Sync all APIs
     */
    public function syncAll(int $tahun, ?callable $onProgress = null): array
    {
        $results = [];

        $apis = [
            'instansi_satker',
            'master_satker',
            'rup_penyedia',
            'rup_swakelola',
            'nontender_kontrak',
            'nontender_pengumuman',
            'nontender_selesai',
            'pencatatan_nontender',
            'tender_pengumuman',
            'tender_kontrak',
            'tender_selesai',
            'swakelola',
            'swakelola_realisasi',
            'ekatalog_v6',
            'ekatalog_v5',
        ];

        foreach ($apis as $apiName) {
            if ($onProgress) {
                $onProgress("Syncing {$apiName}...");
            }

            try {
                $result = $this->{"sync" . str_replace('_', '', ucwords($apiName, '_'))}($tahun);
                $results[$apiName] = $result;

                if ($onProgress) {
                    $onProgress("  ✓ {$apiName}: {$result['synced']} synced, {$result['skipped']} skipped");
                }
            } catch (\Exception $e) {
                $results[$apiName] = ['synced' => 0, 'skipped' => 0, 'error' => $e->getMessage()];

                if ($onProgress) {
                    $onProgress("  ✗ {$apiName}: " . $e->getMessage());
                }

                Log::error("Sync error for {$apiName}", ['error' => $e->getMessage()]);
            }
        }

        return $results;
    }

    /**
     * Sync by group
     */
    public function syncGroup(string $group, int $tahun, ?callable $onProgress = null): array
    {
        $groups = [
            'rup' => ['master_satker', 'rup_penyedia', 'rup_swakelola'],
            'tender' => ['tender_pengumuman', 'tender_kontrak', 'tender_selesai'],
            'nontender' => ['nontender_kontrak', 'nontender_pengumuman', 'nontender_selesai', 'pencatatan_nontender'],
            'swakelola' => ['swakelola', 'swakelola_realisasi'],
            'ekatalog' => ['ekatalog_v6', 'ekatalog_v5', 'instansi_satker'],
        ];

        $apis = $groups[$group] ?? [];
        $results = [];

        foreach ($apis as $apiName) {
            if ($onProgress) $onProgress("Syncing {$apiName}...");

            try {
                $result = $this->{"sync" . str_replace('_', '', ucwords($apiName, '_'))}($tahun);
                $results[$apiName] = $result;
                if ($onProgress) $onProgress("  ✓ {$apiName}: {$result['synced']} synced, {$result['skipped']} skipped");
            } catch (\Exception $e) {
                $results[$apiName] = ['synced' => 0, 'skipped' => 0, 'error' => $e->getMessage()];
                if ($onProgress) $onProgress("  ✗ {$apiName}: " . $e->getMessage());
            }
        }

        return $results;
    }

    // ========================================
    // Individual sync methods
    // ========================================

    public function syncInstansiSatker(int $tahun = 0): array
    {
        $log = $this->startLog('instansi_satker', $tahun);
        $data = $this->api->fetchInstansiSatker();

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            $kdSatker = $item['kd_satker'] ?? null;
            if (!$kdSatker) { $skipped++; continue; }

            InstansiSatker::updateOrCreate(
                ['kd_satker' => $kdSatker],
                ['nama_satker' => $item['nama_satker'] ?? null]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncMasterSatker(int $tahun): array
    {
        $log = $this->startLog('master_satker', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_MASTER_SATKER'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            // Condition: tahun_aktif must contain the specified year
            $tahunAktif = $item['tahun_aktif'] ?? '';
            if (is_array($tahunAktif)) {
                $tahunAktif = implode(', ', $tahunAktif);
            }

            if (stripos((string)$tahunAktif, (string)$tahun) === false) {
                $skipped++;
                continue;
            }

            MasterSatker::updateOrCreate(
                ['kd_satker' => $item['kd_satker'], 'tahun_filter' => $tahun],
                [
                    'nama_satker' => $item['nama_satker'] ?? null,
                    'tahun_aktif' => is_array($item['tahun_aktif'] ?? null) ? implode(', ', $item['tahun_aktif']) : ($item['tahun_aktif'] ?? null),
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncRupPenyedia(int $tahun): array
    {
        $log = $this->startLog('rup_penyedia', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_PAKET_PENYEDIA'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            // Condition: status_aktif_rup must be true AND status_umumkan_rup must be "Terumumkan"
            if (empty($item['status_aktif_rup']) || ($item['status_umumkan_rup'] ?? '') !== 'Terumumkan') {
                $skipped++;
                continue;
            }

            RupPenyedia::updateOrCreate(
                ['kd_rup' => $item['kd_rup'], 'tahun' => $tahun],
                [
                    'kd_satker' => $item['kd_satker'] ?? null,
                    'nama_satker' => $this->resolveSatkerName($item),
                    'nama_paket' => $item['nama_paket'] ?? null,
                    'jenis_pengadaan' => $item['jenis_pengadaan'] ?? null,
                    'metode_pengadaan' => $item['metode_pengadaan'] ?? null,
                    'pagu' => $item['pagu'] ?? 0,
                    'tipe_paket' => $item['tipe_paket'] ?? null,
                    'uraian_pekerjaan' => $item['urarian_pekerjaan'] ?? $item['uraian_pekerjaan'] ?? null,
                    'tgl_pengumuman_paket' => $this->parseDate($item['tgl_pengumuman_paket'] ?? null),
                    'tgl_awal_pemilihan' => $this->parseDate($item['tgl_awal_pemilihan'] ?? null),
                    'tgl_akhir_pemilihan' => $this->parseDate($item['tgl_akhir_pemilihan'] ?? null),
                    'tgl_awal_kontrak' => $this->parseDate($item['tgl_awal_kontrak'] ?? null),
                    'tgl_akhir_kontrak' => $this->parseDate($item['tgl_akhir_kontrak'] ?? null),
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncRupSwakelola(int $tahun): array
    {
        $log = $this->startLog('rup_swakelola', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_PAKET_SWAKELOLA'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            if (empty($item['status_aktif_rup']) || ($item['status_umumkan_rup'] ?? '') !== 'Terumumkan') {
                $skipped++;
                continue;
            }

            RupSwakelola::updateOrCreate(
                ['kd_rup' => $item['kd_rup'], 'tahun' => $tahun],
                [
                    'kd_satker' => $item['kd_satker'] ?? null,
                    'nama_satker' => $this->resolveSatkerName($item),
                    'nama_paket' => $item['nama_paket'] ?? null,
                    'pagu' => $item['pagu'] ?? 0,
                    'uraian_pekerjaan' => $item['uraian_pekerjaan'] ?? null,
                    'tgl_pengumuman_paket' => $this->parseDate($item['tgl_pengumuman_paket'] ?? null),
                    'tgl_buat_paket' => $this->parseDate($item['tgl_buat_paket'] ?? null),
                    'tgl_awal_pelaksanaan_kontrak' => $this->parseDate($item['tgl_awal_pelaksanaan_kontrak'] ?? null),
                    'tgl_akhir_pelaksanaan_kontrak' => $this->parseDate($item['tgl_akhir_pelaksanaan_kontrak'] ?? null),
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncNontenderKontrak(int $tahun): array
    {
        $log = $this->startLog('nontender_kontrak', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_NONTENDER_KONTRAK'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            NontenderKontrak::updateOrCreate(
                ['kd_nontender' => $item['kd_nontender'], 'tahun' => $tahun],
                [
                    'kd_satker' => $item['kd_satker'] ?? null,
                    'nama_satker' => $this->resolveSatkerName($item),
                    'nama_paket' => $item['nama_paket'] ?? null,
                    'jenis_kontrak' => $item['jenis_kontrak'] ?? null,
                    'mtd_pengadaan' => $item['mtd_pengadaan'] ?? null,
                    'bentuk_usaha_penyedia' => $item['bentuk_usaha_penyedia'] ?? null,
                    'kota_kontrak' => $item['kota_kontrak'] ?? null,
                    'nilai_kontrak' => $item['nilai_kontrak'] ?? 0,
                    'nilai_pdn_kontrak' => $item['nilai_pdn_kontrak'] ?? 0,
                    'nilai_umk_kontrak' => $item['nilai_umk_kontrak'] ?? 0,
                    'no_sppbj' => $item['no_sppbj'] ?? null,
                    'status_kontrak' => $item['status_kontrak'] ?? null,
                    'tgl_kontrak' => $this->parseDate($item['tgl_kontrak'] ?? null),
                    'apakah_addendum' => $item['apakah_addendum'] ?? false,
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncNontenderPengumuman(int $tahun): array
    {
        $log = $this->startLog('nontender_pengumuman', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_NONTENDER_PENGUMUMAN'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            NontenderPengumuman::updateOrCreate(
                ['kd_nontender' => $item['kd_nontender'], 'tahun' => $tahun],
                [
                    'kd_pkt_dce' => $item['kd_pkt_dce'] ?? null,
                    'kd_rup' => $item['kd_rup'] ?? null,
                    'kd_satker' => $item['kd_satker'] ?? null,
                    'nama_satker' => $this->resolveSatkerName($item),
                    'nama_paket' => $item['nama_paket'] ?? null,
                    'jenis_pengadaan' => $item['jenis_pengadaan'] ?? null,
                    'mtd_pemilihan' => $item['mtd_pemilihan'] ?? null,
                    'kualifikasi_paket' => $item['kualifikasi_paket'] ?? null,
                    'kontrak_pembayaran' => $item['kontrak_pembayaran'] ?? null,
                    'hps' => $item['hps'] ?? 0,
                    'pagu' => $item['pagu'] ?? 0,
                    'status_nontender' => $item['status_nontender'] ?? null,
                    'sumber_dana' => $item['sumber_dana'] ?? null,
                    'tgl_buat_paket' => $this->parseDate($item['tgl_buat_paket'] ?? null),
                    'tgl_pengumuman_nontender' => $this->parseDate($item['tgl_pengumuman_nontender'] ?? null),
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncNontenderSelesai(int $tahun): array
    {
        $log = $this->startLog('nontender_selesai', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_NONTENDER_SELESAI'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            NontenderSelesai::updateOrCreate(
                ['kd_nontender' => $item['kd_nontender'], 'tahun' => $tahun],
                [
                    'kd_pkt_dce' => $item['kd_pkt_dce'] ?? null,
                    'kd_rup' => $item['kd_rup'] ?? null,
                    'kd_satker' => $item['kd_satker'] ?? null,
                    'nama_satker' => $this->resolveSatkerName($item),
                    'nama_paket' => $item['nama_paket'] ?? null,
                    'jenis_pengadaan' => $item['jenis_pengadaan'] ?? null,
                    'mtd_pemilihan' => $item['mtd_pemilihan'] ?? null,
                    'hps' => $item['hps'] ?? 0,
                    'pagu' => $item['pagu'] ?? 0,
                    'nilai_kontrak' => $item['nilai_kontrak'] ?? 0,
                    'nilai_negosiasi' => $item['nilai_negosiasi'] ?? 0,
                    'nilai_penawaran' => $item['nilai_penawaran'] ?? 0,
                    'nilai_terkoreksi' => $item['nilai_terkoreksi'] ?? 0,
                    'nilai_pdn_kontrak' => $item['nilai_pdn_kontrak'] ?? 0,
                    'nilai_umk_kontrak' => $item['nilai_umk_kontrak'] ?? 0,
                    'status_nontender' => $item['status_nontender'] ?? null,
                    'sumber_dana' => $item['sumber_dana'] ?? null,
                    'tgl_selesai_nontender' => $this->parseDate($item['tgl_selesai_nontender'] ?? null),
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncPencatatanNontender(int $tahun): array
    {
        $log = $this->startLog('pencatatan_nontender', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_PENCATATAN_NONTENDER'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            PencatatanNontender::updateOrCreate(
                ['kd_nontender_pct' => $item['kd_nontender_pct'], 'tahun' => $tahun],
                [
                    'kd_paket_dce' => $item['kd_paket_dce'] ?? null,
                    'kd_rup_paket' => $item['kd_rup_paket'] ?? null,
                    'kd_satker' => $item['kd_satker'] ?? null,
                    'nama_satker' => $this->resolveSatkerName($item),
                    'nama_paket' => $item['nama_paket'] ?? null,
                    'jenis_realisasi' => $item['jenis_realisasi'] ?? null,
                    'dok_realisasi' => $item['dok_realisasi'] ?? null,
                    'ket_realisasi' => $item['ket_realisasi'] ?? null,
                    'nilai_realisasi' => $item['nilai_realisasi'] ?? 0,
                    'pagu' => $item['pagu'] ?? 0,
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncTenderPengumuman(int $tahun): array
    {
        $log = $this->startLog('tender_pengumuman', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_TENDER_PENGUMUMAN'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            TenderPengumuman::updateOrCreate(
                ['kd_tender' => $item['kd_tender'], 'tahun' => $tahun],
                [
                    'kd_pkt_dce' => $item['kd_pkt_dce'] ?? null,
                    'kd_rup' => $item['kd_rup'] ?? null,
                    'kd_satker' => $item['kd_satker'] ?? null,
                    'nama_satker' => $this->resolveSatkerName($item),
                    'nama_paket' => $item['nama_paket'] ?? null,
                    'jenis_pengadaan' => $item['jenis_pengadaan'] ?? null,
                    'mtd_pemilihan' => $item['mtd_pemilihan'] ?? null,
                    'hps' => $item['hps'] ?? 0,
                    'pagu' => $item['pagu'] ?? 0,
                    'status_tender' => $item['status_tender'] ?? null,
                    'sumber_dana' => $item['sumber_dana'] ?? null,
                    'tanggal_status' => $this->parseDate($item['tanggal_status'] ?? null),
                    'tgl_pengumuman_tender' => $this->parseDate($item['tgl_pengumuman_tender'] ?? null),
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncTenderKontrak(int $tahun): array
    {
        $log = $this->startLog('tender_kontrak', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_TENDER_KONTRAK'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            TenderKontrak::updateOrCreate(
                ['kd_tender' => $item['kd_tender'], 'tahun' => $tahun],
                [
                    'kd_satker' => $item['kd_satker'] ?? null,
                    'nama_satker' => $this->resolveSatkerName($item),
                    'nama_paket' => $item['nama_paket'] ?? null,
                    'jenis_kontrak' => $item['jenis_kontrak'] ?? null,
                    'nilai_kontrak' => $item['nilai_kontrak'] ?? 0,
                    'nilai_pdn_kontrak' => $item['nilai_pdn_kontrak'] ?? 0,
                    'nilai_umk_kontrak' => $item['nilai_umk_kontrak'] ?? 0,
                    'status_kontrak' => $item['status_kontrak'] ?? null,
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncTenderSelesai(int $tahun): array
    {
        $log = $this->startLog('tender_selesai', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_TENDER_SELESAI'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            TenderSelesai::updateOrCreate(
                ['kd_tender' => $item['kd_tender'], 'tahun' => $tahun],
                [
                    'kd_paket' => $item['kd_paket'] ?? null,
                    'kd_rup_paket' => $item['kd_rup_paket'] ?? null,
                    'nama_satker' => $item['nama_satker'] ?? null,
                    'hps' => $item['hps'] ?? 0,
                    'pagu' => $item['pagu'] ?? 0,
                    'nilai_kontrak' => $item['nilai_kontrak'] ?? 0,
                    'nilai_negosiasi' => $item['nilai_negosiasi'] ?? 0,
                    'nilai_penawaran' => $item['nilai_penawaran'] ?? 0,
                    'nilai_terkoreksi' => $item['nilai_terkoreksi'] ?? 0,
                    'nilai_pdn_kontrak' => $item['nilai_pdn_kontrak'] ?? 0,
                    'nilai_umk_kontrak' => $item['nilai_umk_kontrak'] ?? 0,
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncSwakelola(int $tahun): array
    {
        $log = $this->startLog('swakelola', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_SWAKELOLA'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            // Condition: status_swakelola_pct must be "Aktif"
            if (($item['status_swakelola_pct'] ?? '') !== 'Aktif') {
                $skipped++;
                continue;
            }

            Swakelola::updateOrCreate(
                ['kd_swakelola_pct' => $item['kd_swakelola_pct'], 'tahun' => $tahun],
                [
                    'kd_pkt_dce' => $item['kd_pkt_dce'] ?? null,
                    'kd_rup' => $item['kd_rup'] ?? null,
                    'kd_satker' => $item['kd_satker'] ?? null,
                    'kd_satker_str' => $item['kd_satker_str'] ?? null,
                    'nama_satker' => $this->resolveSatkerName($item),
                    'nama_paket' => $item['nama_paket'] ?? null,
                    'pagu' => $item['pagu'] ?? 0,
                    'nilai_pdn_pct' => $item['nilai_pdn_pct'] ?? 0,
                    'nilai_umk_pct' => $item['nilai_umk_pct'] ?? 0,
                    'total_realisasi' => $item['total_realisasi'] ?? 0,
                    'status_swakelola_pct' => $item['status_swakelola_pct'] ?? null,
                    'status_swakelola_pct_ket' => $item['status_swakelola_pct_ket'] ?? null,
                    'sumber_dana' => $item['sumber_dana'] ?? null,
                    'tipe_swakelola_nama' => $item['tipe_swakelola_nama'] ?? null,
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncSwakelolaRealisasi(int $tahun): array
    {
        $log = $this->startLog('swakelola_realisasi', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_SWAKELOLA_REALISASI'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            SwakelolaRealisasi::updateOrCreate(
                [
                    'kd_swakelola_pct' => $item['kd_swakelola_pct'],
                    'rsk_id' => $item['rsk_id'] ?? uniqid(),
                    'tahun' => $tahun,
                ],
                [
                    'kd_satker' => $item['kd_satker'] ?? null,
                    'jenis_realisasi' => $item['jenis_realisasi'] ?? null,
                    'dok_realisasi' => $item['dok_realisasi'] ?? null,
                    'ket_realisasi' => $item['ket_realisasi'] ?? null,
                    'nilai_realisasi' => $item['nilai_realisasi'] ?? 0,
                    'tgl_realisasi' => $this->parseDate($item['tgl_realisasi'] ?? null),
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncEkatalogV6(int $tahun): array
    {
        $log = $this->startLog('ekatalog_v6', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_EKATALOG_V6'), $tahun);

        $synced = 0;
        $skipped = 0;

        $allowedStatuses = ['PAYMENT_OUTSIDE_SYSTEM', 'COMPLETED', 'ON_PROCESS', 'ON_ADDENDUM'];
        $excludedStatuses = ['CANCELLED_ON_NEGOTIATION'];

        foreach ($data as $item) {
            $status = $item['status'] ?? '';
            $shipmentStatus = $item['shipment_status'] ?? '';

            // Exclude conditions
            if (in_array($status, $excludedStatuses)) { $skipped++; continue; }
            if ($shipmentStatus === 'DRAFT') { $skipped++; continue; }
            if (!isset($item['shipping_fee']) || $item['shipping_fee'] === null) { $skipped++; continue; }

            // Must be in allowed statuses
            if (!in_array($status, $allowedStatuses)) { $skipped++; continue; }

            EkatalogV6::updateOrCreate(
                ['order_id' => $item['order_id'], 'tahun' => $tahun],
                [
                    'kode_satker' => $item['kode_satker'] ?? null,
                    'nama_satker' => $item['nama_satker'] ?? null,
                    'kode_penyedia' => $item['kode_penyedia'] ?? null,
                    'rekan_id' => $item['rekan_id'] ?? null,
                    'rup_code' => $item['rup_code'] ?? null,
                    'rup_name' => $item['rup_name'] ?? null,
                    'fiscal_year' => $item['fiscal_year'] ?? null,
                    'funding_source' => $item['funding_source'] ?? null,
                    'status' => $status,
                    'shipment_status' => $shipmentStatus,
                    'shipping_fee' => $item['shipping_fee'] ?? 0,
                    'total' => $item['total'] ?? 0,
                    'total_qty' => $item['total_qty'] ?? 0,
                    'count_product' => $item['count_product'] ?? 0,
                    'order_date' => $this->parseDate($item['order_date'] ?? null),
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    public function syncEkatalogV5(int $tahun): array
    {
        $log = $this->startLog('ekatalog_v5', $tahun);
        $data = $this->api->fetchAll(env('INAPROC_URL_EKATALOG_V5'), $tahun);

        $synced = 0;
        $skipped = 0;

        foreach ($data as $item) {
            // If nama_satker is null, try to get from instansi_satker table
            $namaSatker = $item['nama_satker'] ?? null;
            if (!$namaSatker && isset($item['satker_id'])) {
                $instansi = InstansiSatker::where('kd_satker', $item['satker_id'])->first();
                $namaSatker = $instansi ? $instansi->nama_satker : null;
            }

            EkatalogV5::updateOrCreate(
                ['kd_paket' => $item['kd_paket'], 'tahun' => $tahun],
                [
                    'kd_rup' => $item['kd_rup'] ?? null,
                    'satker_id' => $item['satker_id'] ?? null,
                    'nama_satker' => $namaSatker,
                    'nama_paket' => $item['nama_paket'] ?? null,
                    'kode_anggaran' => $item['kode_anggaran'] ?? null,
                    'nama_sumber_dana' => $item['nama_sumber_dana'] ?? null,
                    'paket_status_str' => $item['paket_status_str'] ?? null,
                    'tahun_anggaran' => $item['tahun_anggaran'] ?? null,
                    'jml_jenis_produk' => $item['jml_jenis_produk'] ?? 0,
                    'harga_satuan' => $item['harga_satuan'] ?? 0,
                    'ongkos_kirim' => $item['ongkos_kirim'] ?? 0,
                    'total_harga' => $item['total_harga'] ?? 0,
                ]
            );
            $synced++;
        }

        $this->completeLog($log, $synced, $skipped);
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    // ========================================
    // Helper methods
    // ========================================

    protected function resolveSatkerName(array $item): ?string
    {
        $nama = $item['nama_satker'] ?? null;
        if ($nama) return $nama;

        $kdSatker = $item['kd_satker'] ?? null;
        if ($kdSatker) {
            $instansi = InstansiSatker::where('kd_satker', $kdSatker)->first();
            return $instansi ? $instansi->nama_satker : null;
        }

        return null;
    }

    protected function parseDate($value): ?string
    {
        if (!$value) return null;

        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    protected function startLog(string $apiName, int $tahun): SyncLog
    {
        return SyncLog::create([
            'api_name' => $apiName,
            'status' => 'running',
            'tahun' => $tahun,
            'started_at' => now(),
        ]);
    }

    protected function completeLog(SyncLog $log, int $synced, int $skipped, ?string $error = null): void
    {
        $log->update([
            'status' => $error ? 'failed' : 'success',
            'records_synced' => $synced,
            'records_skipped' => $skipped,
            'error_message' => $error,
            'completed_at' => now(),
        ]);
    }
}
