<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenderKontrak extends Model
{
    protected $table = 'tender_kontrak';
    protected $fillable = [
        'kd_tender', 'kd_satker', 'nama_satker', 'nama_paket', 'jenis_kontrak',
        'nilai_kontrak', 'nilai_pdn_kontrak', 'nilai_umk_kontrak', 'status_kontrak', 'tahun',
    ];
    protected $casts = [
        'nilai_kontrak' => 'decimal:2',
        'nilai_pdn_kontrak' => 'decimal:2',
        'nilai_umk_kontrak' => 'decimal:2',
    ];
}
