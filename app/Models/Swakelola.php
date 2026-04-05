<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Swakelola extends Model
{
    protected $table = 'swakelola';
    protected $fillable = [
        'kd_swakelola_pct', 'kd_pkt_dce', 'kd_rup', 'kd_satker', 'kd_satker_str',
        'nama_satker', 'nama_paket', 'pagu', 'nilai_pdn_pct', 'nilai_umk_pct',
        'total_realisasi', 'status_swakelola_pct', 'status_swakelola_pct_ket',
        'sumber_dana', 'tipe_swakelola_nama', 'tahun',
    ];
    protected $casts = [
        'pagu' => 'decimal:2',
        'nilai_pdn_pct' => 'decimal:2',
        'nilai_umk_pct' => 'decimal:2',
        'total_realisasi' => 'decimal:2',
    ];
}
