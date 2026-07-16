<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_coupon_discount_and_vat_are_persisted_on_a_cod_order(): void
    {
        $product = Product::create(['name' => 'Test mug', 'slug' => 'test-mug', 'price' => 1000, 'stock' => 5, 'is_active' => true]);
        Coupon::create(['code' => 'SAVE10', 'type' => 'percentage', 'value' => 10, 'minimum_order' => 500, 'is_active' => true]);
        $this->post(route('cart.add', $product), ['quantity' => 1])->assertRedirect();
        $this->post(route('cart.coupon'), ['code' => 'SAVE10'])->assertRedirect();
        $this->post(route('checkout.store'), ['customer_name' => 'Ada', 'email' => 'ada@example.test', 'phone' => '0123', 'address' => 'Dhaka', 'payment_method' => 'cod'])->assertRedirect();
        $this->assertDatabaseHas('orders', ['subtotal' => 1000, 'discount' => 100, 'tax' => 45, 'total' => 945, 'payment_method' => 'cod']);
    }
}
