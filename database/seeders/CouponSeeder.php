<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $coupons = [
      ['code'=>'HEMAT10','discount_type'=>'percent',
       'discount_value'=>10,'min_order'=>50000,
       'expires_at'=>now()->addDays(30),
       'usage_limit'=>100,'used_count'=>45],
      ['code'=>'GRATIS20','discount_type'=>'fixed',
       'discount_value'=>20000,'min_order'=>100000,
       'expires_at'=>now()->addDays(7),
       'usage_limit'=>50,'used_count'=>50],
      ['code'=>'SALE30','discount_type'=>'percent',
       'discount_value'=>30,'min_order'=>200000,
       'expires_at'=>now()->subDays(5), // expired
       'usage_limit'=>200,'used_count'=>180],
      ['code'=>'WELCOME','discount_type'=>'fixed',
       'discount_value'=>15000,'min_order'=>0,
       'expires_at'=>now()->addMonths(3),
       'usage_limit'=>null,'used_count'=>320],
    ];

    foreach ($coupons as $c) {
        \App\Models\Coupon::firstOrCreate(
            ['code' => $c['code']], $c
        );
    }
    $this->command->info('✅ Data kupon berhasil dibuat.');
}
}
