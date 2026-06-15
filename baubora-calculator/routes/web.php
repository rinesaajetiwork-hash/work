<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/modernisierungscheck', function () {
    return view('modernisierungscheck');
});



// Admin routes (vetëm një herë)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login']);
    Route::get('/logout', [AdminController::class, 'logout']);
    
    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/services', [AdminController::class, 'services']);
        Route::get('/service/{id}/edit', [AdminController::class, 'editService']);
        Route::put('/service/{id}', [AdminController::class, 'updateService']);
        Route::post('/service/{id}', [AdminController::class, 'updateService']);
        Route::get('/leads', [AdminController::class, 'leads']);
        Route::get('/lead/{id}', [AdminController::class, 'showLead']);
        Route::delete('/lead/{id}', [AdminController::class, 'deleteLead']);
            // Price ranges management
        Route::get('/service/{serviceId}/price-ranges', [AdminController::class, 'priceRanges']);
        Route::post('/service/{serviceId}/price-range', [AdminController::class, 'addPriceRange']);
        Route::put('/price-range/{id}', [AdminController::class, 'updatePriceRange']);
        Route::delete('/price-range/{id}', [AdminController::class, 'deletePriceRange']);

    });
});
