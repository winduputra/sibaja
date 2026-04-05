<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    protected $fillable = [
        'api_name', 'status', 'records_synced', 'records_skipped',
        'error_message', 'tahun', 'started_at', 'completed_at',
    ];
    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
}
