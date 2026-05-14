<?php

namespace Database\Factories;

use App\Models\Review;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'booking_id' => null, // Optionally link to a booking if needed
            'rating' => $this->faker->numberBetween(4, 5),
            'comment' => $this->faker->realText(80),
            'status' => 'approved',
        ];
    }
}
