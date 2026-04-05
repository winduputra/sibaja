<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NontenderSelesai extends Model
{
    protected $table = 'nontender_selesai';
    protected $fillable = [
        'kd_nontender', 'kd_pkt_dce', 'kd_rup', 'kd_satker', 'nama_satker',
        'nama_paket', 'jenis_pengadaan', 'mtd_pemilihan', 'hps', 'pagu',
        'nilai_kontrak', 'nilai_negosiasi', 'nilai_penawaran', 'nilai_terkoreksi',
        'nilai_pdn_kontrak', 'nilai_umk_kontrak', 'status_nontender', 'sumber_dana',
        'tgl_selesai_nontender', 'tahun',
    ];
    protected $casts = [
        'hps' => 'decimal:2', 'pagu' => 'decimal:2',
        'nilai_kontrak' => 'decimal:2', 'nilai_negosiasi' => 'decimal:2',
        'nilai_penawaran' => 'decimal:2', 'nilai_terkoreksi' => 'decimal:2',
        'nilai_pdn_kontrak' => 'decimal:2', 'nilai_umk_kontrak' => 'decimal:2',
    ];
}
