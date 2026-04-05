<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EkatalogV6 extends Model
{
    protected $table = 'ekatalog_v6';
    protected $fillable = [
        'order_id', 'kode_satker', 'nama_satker', 'kode_penyedia', 'rekan_id',
        'rup_code', 'rup_name', 'fiscal_year', 'funding_source', 'status',
        'shipment_status', 'shipping_fee', 'total', 'total_qty', 'count_product',
        'order_date', 'tahun',
    ];
    protected $casts = [
        'shipping_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];
}
