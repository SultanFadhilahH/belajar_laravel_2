<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
   protected $fillable = [
    'code','discount_type','discount_value',
    'min_order','expires_at',
    'usage_limit','used_count',
];

protected $casts = [
    'expires_at'     => 'datetime',
    'discount_value' => 'decimal:2',
    'min_order'      => 'decimal:2',
];
}
