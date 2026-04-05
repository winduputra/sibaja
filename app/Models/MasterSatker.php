<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterSatker extends Model
{
    protected $table = 'master_satker';
    protected $fillable = ['kd_satker', 'nama_satker', 'tahun_aktif', 'tahun_filter'];
}
