<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstansiSatker extends Model
{
    protected $table = 'instansi_satker';
    protected $fillable = ['kd_satker', 'nama_satker'];
}
