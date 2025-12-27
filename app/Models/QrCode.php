<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    protected $fillable = [
        'batch_id', 'token', 'status'
    ];

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function scans()
    {
        return $this->hasMany(QrScan::class);
    }
}