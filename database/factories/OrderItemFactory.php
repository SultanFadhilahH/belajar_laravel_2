<?php
// database/factories/OrderItemFactory.php

namespace Database\Factories;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        // 1. Ambil produk secara acak dari database yang sudah ada
        $product = Product::inRandomOrder()->first();

        // Jika seandainya belum ada produk sama sekali, buat baru otomatis
        if (!$product) {
            $product = Product::factory()->create();
        }

        $quantity = $this->faker->numberBetween(1, 5);
        $unitPrice = $product->price; // <-- KUNCI: Ambil harga asli dari tabel products

        return [
            'product_id' => $product->id,
            'quantity'   => $quantity,
            'unit_price' => $unitPrice,
            'subtotal'   => $unitPrice * $quantity, // Subtotal langsung dihitung di sini
        ];
    }
}
