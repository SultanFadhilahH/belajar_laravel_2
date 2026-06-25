<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(rand(2, 4), true);

        return [
            'category_id'  => Category::query()->inRandomOrder()->value('id'),
            'name'         => ucwords($name),
            'slug'         => Str::slug($name),
            'price'        => $this->faker->randomFloat(2, 10000, 5000000),
            'stock'        => $this->faker->numberBetween(0, 500),
            'description'  => $this->faker->paragraphs(3, true),
            'status'       => $this->faker->randomElement(['active', 'inactive']),
            'is_featured'  => $this->faker->boolean(20),
            'rating'       => $this->faker->randomFloat(1, 1, 5),
            'review_count' => 0, // <-- Tambahkan default 0 di sini agar aman saat create produk baru
        ];
    }

    // State: produk aktif saja
    public function active(): static
    {
        return $this->state(['status' => 'active', 'stock' => rand(10, 100)]);
    }

    // State: produk featured
    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }

    // State: stok habis (status diubah jadi inactive karena out_of_stock ditolak database)
    public function outOfStock(): static
    {
        return $this->state(['status' => 'inactive', 'stock' => 0]);
    }

    // State khusus untuk mengisi rating (review_count DIKEMBALIKAN agar seeder tidak error)
    public function withRating(): static
    {
        return $this->state(fn(array $attributes) => [
            'rating'       => $this->faker->randomFloat(1, 1, 5),
            'review_count' => $this->faker->numberBetween(1, 100), // <-- Menghasilkan angka acak 1-100 (Bukan NULL)
        ]);
    }
}
