<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('settings')->insert([
            [
                'key' => 'site_name',
                'value' => 'Celine Beauty',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'site_email',
                'value' => 'ahmadkhadifar@gmail.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'site_phone',
                'value' => '+62 8966 2856 70',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'site_address',
                'value' => 'Jl. Krukut No. 15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'open_hours',
                'value' => 'Monday - Saturday: 09:00-20:00, Sunday: 10:00-17:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'site_description',
                'value' => 'Celine Beauty - Professional Beauty Services for You',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
