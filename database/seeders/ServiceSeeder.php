<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::insert([
            [
                'name' => 'Bridal Package',
                'description' => 'Complete bridal beauty treatment for your special day.',
                'price' => 1500000,
                'duration' => 180,
                'category' => 'Beauty',
                'home_service' => true,
                'home_price' => 1700000,
                'active' => true,
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Facial Treatment',
                'description' => 'Professional facial for glowing and healthy skin.',
                'price' => 250000,
                'duration' => 90,
                'category' => 'Skincare',
                'home_service' => true,
                'home_price' => 300000,
                'active' => true,
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hair Coloring',
                'description' => 'Trendy and safe hair coloring by expert stylists.',
                'price' => 500000,
                'duration' => 120,
                'category' => 'Hair',
                'home_service' => false,
                'home_price' => 0,
                'active' => true,
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Nail Art',
                'description' => 'Creative nail art and manicure for all occasions.',
                'price' => 200000,
                'duration' => 60,
                'category' => 'Nails',
                'home_service' => true,
                'home_price' => 250000,
                'active' => true,
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
