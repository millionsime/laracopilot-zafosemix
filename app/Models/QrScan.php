<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrScan extends Model
{
    protected $fillable = [
        'qr_code_id', 'scan_time', 'location', 'scan_count'
    ];

    public function qrCode()
    {
        return $this->belongsTo(QrCode::class);
    }
}