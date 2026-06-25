<?php

namespace Database\Factories;

use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    $rand = rand(1, 100);
    $rating = match(true) {
        $rand <= 40 => 5,
        $rand <= 70 => 4,
        $rand <= 90 => 3,
        $rand <= 95 => 2,
        default     => 1,
    };

    return [
        'user_id'    => \App\Models\User::inRandomOrder()
                            ->value('id'),
        'product_id' => \App\Models\Product::inRandomOrder()
                            ->value('id'),
        'rating'     => $rating,
        'comment'    => $this->faker->boolean(70)
                            ? $this->faker->paragraph()
                            : null,
    ];
}
}
