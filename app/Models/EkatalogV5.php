<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EkatalogV5 extends Model
{
    protected $table = 'ekatalog_v5';
    protected $fillable = [
        'kd_paket', 'kd_rup', 'satker_id', 'nama_satker', 'nama_paket',
        'kode_anggaran', 'nama_sumber_dana', 'paket_status_str', 'tahun_anggaran',
        'jml_jenis_produk', 'harga_satuan', 'ongkos_kirim', 'total_harga', 'tahun',
    ];
    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'ongkos_kirim' => 'decimal:2',
        'total_harga' => 'decimal:2',
    ];
}
