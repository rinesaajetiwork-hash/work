<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Kontrollo nëse admin-i ekziston para se ta krijosh
        if (!Admin::where('email', 'admin@baubora.de')->exists()) {
            Admin::create([
                'name' => 'Administrator',
                'email' => 'admin@baubora.de',
                'password' => Hash::make('Baubora2026!'),
            ]);
            $this->command->info('Admin user created successfully!');
        } else {
            $this->command->info('Admin user already exists!');
        }
    }
}