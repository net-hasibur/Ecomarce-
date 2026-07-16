<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['user_id', 'number', 'order_number', 'public_token', 'customer_name', 'email', 'phone', 'address', 'subtotal', 'discount', 'tax', 'total', 'coupon_code', 'payment_method', 'payment_status', 'status', 'stripe_session_id', 'stripe_payment_intent'];

    protected function casts(): array
    {
        return ['subtotal' => 'decimal:2', 'discount' => 'decimal:2', 'tax' => 'decimal:2', 'total' => 'decimal:2'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'public_token';
    }
}
