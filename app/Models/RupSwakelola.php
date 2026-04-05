<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RupSwakelola extends Model
{
    protected $table = 'rup_swakelola';
    protected $fillable = [
        'kd_rup', 'kd_satker', 'nama_satker', 'nama_paket', 'pagu',
        'uraian_pekerjaan', 'tgl_pengumuman_paket', 'tgl_buat_paket',
        'tgl_awal_pelaksanaan_kontrak', 'tgl_akhir_pelaksanaan_kontrak', 'tahun',
    ];
    protected $casts = ['pagu' => 'decimal:2'];
}
