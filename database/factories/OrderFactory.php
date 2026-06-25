<?php
// database/factories/OrderFactory.php

namespace Database\Factories;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    private static int $counter = 1;

    public function definition(): array
    {
        if (self::$counter === 1) {
            $todayPrefix = 'ORD-' . date('Ymd') . '-';
            $latestOrder = Order::where('order_number', 'like', $todayPrefix . '%')
                                ->orderBy('order_number', 'desc')
                                ->first();

            if ($latestOrder) {
                $lastCounter = (int) substr($latestOrder->order_number, -4);
                self::$counter = $lastCounter + 1;
            }
        }

        $status       = $this->faker->randomElement(['pending','processing','shipped','delivered','cancelled']);
        $shippingCost = $this->faker->randomElement([0, 9000, 15000, 25000, 35000]);
        $discount     = $this->faker->randomElement([0, 0, 0, 5000, 10000, 25000]);

        $paidAt    = in_array($status, ['processing','shipped','delivered'])
                        ? $this->faker->dateTimeBetween('-6 months', '-1 week')
                        : null;
        $shippedAt = in_array($status, ['shipped','delivered'])
                        ? $this->faker->dateTimeBetween($paidAt ?? '-5 months', 'now')
                        : null;

        return [
            'user_id'      => User::inRandomOrder()->value('id') ?? User::factory(),
            'order_number' => 'ORD-' . date('Ymd') . '-' . str_pad(self::$counter++, 4, '0', STR_PAD_LEFT),
            'status'       => $status,
            'subtotal'     => 0,
            'shipping_cost'=> $shippingCost,
            'discount'     => $discount,
            'total'        => 0,
            'notes'        => $this->faker->boolean(20) ? $this->faker->sentence() : null,
            'paid_at'      => $paidAt,
            'shipped_at'   => $shippedAt,
        ];
    }

    // Hook perbaikan ada di bagian configure() ini
    public function configure(): static
    {
        return $this->afterCreating(function (Order $order) {
            $totalItems = rand(1, 5);

            for ($i = 0; $i < $totalItems; $i++) {
                // Ambil produk acak yang valid dari database
                $product = Product::inRandomOrder()->first();

                if (!$product) {
                    $product = Product::factory()->create();
                }

                $quantity = rand(1, 5);
                $unitPrice = $product->price;

                // Tulis langsung ke database lewat model OrderItem tanpa menggunakan magic factory relation
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal'   => $unitPrice * $quantity,
                ]);
            }

            // Hitung ulang total belanjaan pada Order terkait
            $subtotal = $order->items()->sum('subtotal');

            $order->update([
                'subtotal' => $subtotal,
                'total'    => $subtotal + $order->shipping_cost - $order->discount,
            ]);
        });
    }

    public function delivered(): static
    {
        return $this->state(fn(array $a) => [
            'status'     => 'delivered',
            'paid_at'    => $this->faker->dateTimeBetween('-6 months', '-2 weeks'),
            'shipped_at' => $this->faker->dateTimeBetween('-2 weeks', '-3 days'),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn(array $a) => [
            'status'    => 'cancelled',
            'paid_at'   => null,
            'shipped_at'=> null,
        ]);
    }
}
