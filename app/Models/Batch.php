<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $fillable = [
        'product_id', 'batch_number', 'quantity', 'production_date'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function qrCodes()
    {
        return $this->hasMany(QrCode::class);
    }
}