<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RupPenyedia extends Model
{
    protected $table = 'rup_penyedia';
    protected $fillable = [
        'kd_rup', 'kd_satker', 'nama_satker', 'nama_paket', 'jenis_pengadaan',
        'metode_pengadaan', 'pagu', 'tipe_paket', 'uraian_pekerjaan',
        'tgl_pengumuman_paket', 'tgl_awal_pemilihan', 'tgl_akhir_pemilihan',
        'tgl_awal_kontrak', 'tgl_akhir_kontrak', 'tahun',
    ];
    protected $casts = ['pagu' => 'decimal:2'];
}
