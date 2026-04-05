<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PencatatanNontender extends Model
{
    protected $table = 'pencatatan_nontender';
    protected $fillable = [
        'kd_nontender_pct', 'kd_paket_dce', 'kd_rup_paket', 'kd_satker',
        'nama_satker', 'nama_paket', 'jenis_realisasi', 'dok_realisasi',
        'ket_realisasi', 'nilai_realisasi', 'pagu', 'tahun',
    ];
    protected $casts = ['nilai_realisasi' => 'decimal:2', 'pagu' => 'decimal:2'];
}
