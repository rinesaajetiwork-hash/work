<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ModernisierungsCheckController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/calculate', [CalculatorController::class, 'calculate']);
Route::post('/lead', [LeadController::class, 'store']);



// Shto këto rrugë të reja për ModernisierungsCheck
Route::post('/modernisierungscheck/calculate', [ModernisierungsCheckController::class, 'calculate']);
Route::post('/modernisierungscheck/save-lead', [ModernisierungsCheckController::class, 'saveLead']);