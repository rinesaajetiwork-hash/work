<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServicePriceRange;

class CalculatorController extends Controller
{
    public function calculate(Request $request)
    {
        $serviceId = $request->service_id;
        $area = $request->area;

        $range = ServicePriceRange::where('service_id', $serviceId)
            ->where('from_value', '<=', $area)
            ->where(function ($query) use ($area) {
                $query->where('to_value', '>=', $area)
                      ->orWhereNull('to_value');
            })
            ->first();

        if (!$range) {
            return response()->json([
                'success' => false,
                'message' => 'No price range found'
            ], 404);
        }

        $totalPrice = $area * $range->unit_price;

        return response()->json([
            'success' => true,
            'service_id' => $serviceId,
            'area' => $area,
            'unit_price' => $range->unit_price,
            'total_price' => $totalPrice
        ]);
    }
}