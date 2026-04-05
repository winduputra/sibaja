<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NontenderKontrak extends Model
{
    protected $table = 'nontender_kontrak';
    protected $fillable = [
        'kd_nontender', 'kd_satker', 'nama_satker', 'nama_paket', 'jenis_kontrak',
        'mtd_pengadaan', 'bentuk_usaha_penyedia', 'kota_kontrak', 'nilai_kontrak',
        'nilai_pdn_kontrak', 'nilai_umk_kontrak', 'no_sppbj', 'status_kontrak',
        'tgl_kontrak', 'apakah_addendum', 'tahun',
    ];
    protected $casts = [
        'nilai_kontrak' => 'decimal:2',
        'nilai_pdn_kontrak' => 'decimal:2',
        'nilai_umk_kontrak' => 'decimal:2',
        'apakah_addendum' => 'boolean',
    ];
}
