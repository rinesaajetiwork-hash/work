<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicePriceRange extends Model
{
    use HasFactory;

    protected $table = 'service_price_ranges';

    protected $fillable = [
        'service_id', 
        'from_value', 
        'to_value', 
        'unit_price'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}