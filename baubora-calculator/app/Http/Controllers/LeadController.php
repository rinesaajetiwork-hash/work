<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalculatorLead;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $lead = CalculatorLead::create([

            'first_name' => $request->first_name,

            'email' => $request->email,

            'phone' => $request->phone,

            'living_area' => $request->area,

            'estimated_min_price' => $request->price,

            'estimated_max_price' => $request->price,

        ]);

        return response()->json([
            'success' => true
        ]);
    }
}