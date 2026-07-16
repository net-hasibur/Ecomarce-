<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'minimum_order', 'usage_limit', 'used_count', 'expires_at', 'is_active'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'is_active' => 'boolean', 'value' => 'decimal:2', 'minimum_order' => 'decimal:2'];
    }

    public function discountFor(float $subtotal): float
    {
        return $this->type === 'percentage' ? round($subtotal * ((float) $this->value / 100), 2) : min((float) $this->value, $subtotal);
    }

    public function validFor(float $subtotal): bool
    {
        return $this->is_active && (! $this->expires_at || $this->expires_at->endOfDay()->isFuture()) && (! $this->usage_limit || $this->used_count < $this->usage_limit) && $subtotal >= $this->minimum_order;
    }
}
