<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalculatorLead;
use App\Models\Service;

class ModernisierungsCheckController extends Controller
{
    public function calculate(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'living_area' => 'nullable|numeric',
            'property_type' => 'nullable|string',
            'units' => 'nullable|integer',
            'answers' => 'nullable|array'
        ]);

        $service = Service::find($request->service_id);
        
        if (!$service) {
            return response()->json(['success' => false, 'error' => 'Service not found'], 404);
        }
        
        $total = 0;
        
        if ($service->calculation_type == 'per_unit') {
            // Për dritaret
            $units = $request->input('units', 8);
            $total = $service->base_price_per_unit * $units;
        } 
        elseif ($service->calculation_type == 'flat') {
            // Çmim fiks
            $total = $service->base_price_flat;
        } 
        else {
            // per_sqm - merr çmimin nga price ranges
            $area = $request->living_area ?? 100;
            
            // Gjej rangun e duhur të çmimit - Përdor from_value dhe to_value
            $priceRange = \App\Models\ServicePriceRange::where('service_id', $service->id)
                ->where('from_value', '<=', $area)
                ->where('to_value', '>=', $area)
                ->first();
            
            if ($priceRange) {
                $pricePerSqm = $priceRange->unit_price;  // Përdor unit_price
            } else {
                // Default price nëse nuk gjendet rang
                $pricePerSqm = $service->base_price_per_sqm ?? 100;
            }
            
            $total = $pricePerSqm * $area;
        }
        
        // Faktor rregullues sipas llojit të pronës
        if ($request->property_type == 'multi_family') {
            $total *= 1.25;
        } elseif ($request->property_type == 'apartment') {
            $total *= 0.9;
        }
        
        return response()->json([
            'success' => true,
            'total_price' => round($total, 2),
            'currency' => 'EUR',
            'service_name' => $service->name,
            'calculation_type' => $service->calculation_type,
            'area' => $area,
            'price_per_sqm' => $pricePerSqm ?? $service->base_price_per_sqm
        ]);
    }
    
    public function saveLead(Request $request)
    {
        $lead = CalculatorLead::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'property_type' => $request->property_type,
            'living_area' => $request->living_area,
            'estimated_min_price' => $request->estimated_min_price,
            'estimated_max_price' => $request->estimated_max_price,
            'status' => 'new',
            'answers_json' => $request->answers,
        ]);
        
        return response()->json([
            'success' => true, 
            'lead_id' => $lead->id,
            'message' => 'Lead saved successfully'
        ]);
    }
}