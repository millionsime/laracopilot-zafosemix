<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'formulation_info',
        'recommended_application_rate', 'manufacturing_location',
        'registration_status'
    ];

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }
}