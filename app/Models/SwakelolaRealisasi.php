<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SwakelolaRealisasi extends Model
{
    protected $table = 'swakelola_realisasi';
    protected $fillable = [
        'kd_swakelola_pct', 'kd_satker', 'rsk_id', 'jenis_realisasi',
        'dok_realisasi', 'ket_realisasi', 'nilai_realisasi', 'tgl_realisasi', 'tahun',
    ];
    protected $casts = ['nilai_realisasi' => 'decimal:2'];
}
