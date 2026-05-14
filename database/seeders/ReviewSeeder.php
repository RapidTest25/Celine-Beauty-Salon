<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\User;
use App\Models\Booking;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $testimonials = [
            [
                'comment' => 'Amazing service! The home service was so convenient and the results were perfect for my wedding day.',
                'rating' => 5,
            ],
            [
                'comment' => 'Professional and relaxing experience. My skin has never looked better. Highly recommend!',
                'rating' => 5,
            ],
            [
                'comment' => 'The stylists are incredibly talented. Love my new hair color and the salon atmosphere is wonderful.',
                'rating' => 5,
            ],
        ];
        foreach ($testimonials as $testimonial) {
            Review::create([
                'user_id' => $user ? $user->id : null,
                'booking_id' => null,
                'rating' => $testimonial['rating'],
                'comment' => $testimonial['comment'],
                'status' => 'approved',
            ]);
        }
    }
}
