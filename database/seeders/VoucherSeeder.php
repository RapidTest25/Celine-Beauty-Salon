<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Voucher;
use Carbon\Carbon;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vouchers = [
            [
                'code' => 'WELCOME10',
                'name' => 'Welcome Bonus',
                'type' => 'percentage',
                'value' => 10.00,
                'description' => 'Welcome bonus - 10% discount for new customers',
                'usage_limit' => 100,
                'used_count' => 0,
                'min_amount' => 50000,
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addDays(30),
                'active' => true,
            ],
            [
                'code' => 'SUMMER25',
                'name' => 'Summer Special',
                'type' => 'percentage',
                'value' => 25.00,
                'description' => 'Summer special - 25% discount on all services',
                'usage_limit' => 50,
                'used_count' => 0,
                'min_amount' => 100000,
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addDays(60),
                'active' => true,
            ],
            [
                'code' => 'FIXED50K',
                'name' => 'Fixed Discount',
                'type' => 'fixed',
                'value' => 50000.00,
                'description' => 'Fixed discount - IDR 50,000 off your order',
                'usage_limit' => 200,
                'used_count' => 0,
                'min_amount' => 150000,
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addDays(45),
                'active' => true,
            ],
            [
                'code' => 'VIP20',
                'name' => 'VIP Member',
                'type' => 'percentage',
                'value' => 20.00,
                'description' => 'VIP member exclusive - 20% discount',
                'usage_limit' => 20,
                'used_count' => 0,
                'min_amount' => 200000,
                'valid_from' => Carbon::now(),
                'valid_until' => Carbon::now()->addDays(90),
                'active' => true,
            ],
            [
                'code' => 'EXPIRED',
                'name' => 'Expired Test',
                'type' => 'percentage',
                'value' => 15.00,
                'description' => 'Expired voucher for testing',
                'usage_limit' => 10,
                'used_count' => 5,
                'min_amount' => 50000,
                'valid_from' => Carbon::now()->subDays(30),
                'valid_until' => Carbon::now()->subDays(5),
                'active' => false,
            ],
        ];

        foreach ($vouchers as $voucher) {
            Voucher::create($voucher);
        }
    }
}
