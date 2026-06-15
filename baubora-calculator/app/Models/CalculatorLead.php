<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalculatorLead extends Model
{
    use HasFactory;
    
    protected $table = 'calculator_leads';
    
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'city', 'postal_code',
        'property_type', 'living_area', 'estimated_min_price', 'estimated_max_price',
        'status', 'answers_json'
    ];
    
    protected $casts = [
        'answers_json' => 'array',
    ];
}