<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenderPengumuman extends Model
{
    protected $table = 'tender_pengumuman';
    protected $fillable = [
        'kd_tender', 'kd_pkt_dce', 'kd_rup', 'kd_satker', 'nama_satker',
        'nama_paket', 'jenis_pengadaan', 'mtd_pemilihan', 'hps', 'pagu',
        'status_tender', 'sumber_dana', 'tanggal_status', 'tgl_pengumuman_tender', 'tahun',
    ];
    protected $casts = ['hps' => 'decimal:2', 'pagu' => 'decimal:2'];
}
