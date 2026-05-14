<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seeder payment_methods
        \App\Models\PaymentMethod::insert([
            [
                'name' => 'BCA Transfer',
                'icon' => 'bca',
                'description' => 'Transfer to BCA account',
                'account_number' => '1234567890',
                'account_name' => 'Celine Beauty',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'DANA',
                'icon' => 'dana',
                'description' => 'Pay with DANA e-wallet',
                'account_number' => '+62 812 3456 7890',
                'account_name' => 'Celine Beauty',
                'qr_code' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'QRIS',
                'icon' => 'qris',
                'description' => 'Scan QR code to pay',
                'account_number' => null,
                'account_name' => null,
                'qr_code' => '/placeholder.svg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Seeder reviews (testimonials)
        $this->call([
            UserSeeder::class,
            ServiceSeeder::class,
            SettingSeeder::class,
            ReviewSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
