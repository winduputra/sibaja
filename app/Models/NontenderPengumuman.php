<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NontenderPengumuman extends Model
{
    protected $table = 'nontender_pengumuman';
    protected $fillable = [
        'kd_nontender', 'kd_pkt_dce', 'kd_rup', 'kd_satker', 'nama_satker',
        'nama_paket', 'jenis_pengadaan', 'mtd_pemilihan', 'kualifikasi_paket',
        'kontrak_pembayaran', 'hps', 'pagu', 'status_nontender', 'sumber_dana',
        'tgl_buat_paket', 'tgl_pengumuman_nontender', 'tahun',
    ];
    protected $casts = ['hps' => 'decimal:2', 'pagu' => 'decimal:2'];
}
