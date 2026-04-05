<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenderSelesai extends Model
{
    protected $table = 'tender_selesai';
    protected $fillable = [
        'kd_tender', 'kd_paket', 'kd_rup_paket', 'nama_satker', 'hps', 'pagu',
        'nilai_kontrak', 'nilai_negosiasi', 'nilai_penawaran', 'nilai_terkoreksi',
        'nilai_pdn_kontrak', 'nilai_umk_kontrak', 'tahun',
    ];
    protected $casts = [
        'hps' => 'decimal:2', 'pagu' => 'decimal:2',
        'nilai_kontrak' => 'decimal:2', 'nilai_negosiasi' => 'decimal:2',
        'nilai_penawaran' => 'decimal:2', 'nilai_terkoreksi' => 'decimal:2',
        'nilai_pdn_kontrak' => 'decimal:2', 'nilai_umk_kontrak' => 'decimal:2',
    ];
}
