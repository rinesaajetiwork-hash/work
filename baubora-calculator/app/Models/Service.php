<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit',
        'calculation_type',
        'base_price_per_sqm',
        'base_price_per_unit',
        'base_price_flat',
        'active'
    ];
}