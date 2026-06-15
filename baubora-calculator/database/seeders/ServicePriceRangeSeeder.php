
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServicePriceRange;

class ServicePriceRangeSeeder extends Seeder
{
    public function run()
    {
        // Për Fasadë (service_id = 1)
        ServicePriceRange::create([
            'service_id' => 1,
            'min_area' => 0,
            'max_area' => 100,
            'price_per_sqm' => 130.00
        ]);
        ServicePriceRange::create([
            'service_id' => 1,
            'min_area' => 101,
            'max_area' => 200,
            'price_per_sqm' => 115.00
        ]);
        ServicePriceRange::create([
            'service_id' => 1,
            'min_area' => 201,
            'max_area' => 500,
            'price_per_sqm' => 100.00
        ]);
        
        // Për Çati (service_id = 2)
        ServicePriceRange::create([
            'service_id' => 2,
            'min_area' => 0,
            'max_area' => 100,
            'price_per_sqm' => 100.00
        ]);
        ServicePriceRange::create([
            'service_id' => 2,
            'min_area' => 101,
            'max_area' => 200,
            'price_per_sqm' => 90.00
        ]);
        ServicePriceRange::create([
            'service_id' => 2,
            'min_area' => 201,
            'max_area' => 500,
            'price_per_sqm' => 80.00
        ]);
        
        // Për Ventilim (service_id = 5)
        ServicePriceRange::create([
            'service_id' => 5,
            'min_area' => 0,
            'max_area' => 100,
            'price_per_sqm' => 50.00
        ]);
        ServicePriceRange::create([
            'service_id' => 5,
            'min_area' => 101,
            'max_area' => 200,
            'price_per_sqm' => 45.00
        ]);
        ServicePriceRange::create([
            'service_id' => 5,
            'min_area' => 201,
            'max_area' => 500,
            'price_per_sqm' => 40.00
        ]);
    }
}