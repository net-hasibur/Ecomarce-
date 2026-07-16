<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $t) {
                $t->id();
                $t->string('number')->unique();
                $t->string('customer_name');
                $t->string('email');
                $t->string('phone');
                $t->text('address');
                $t->decimal('subtotal', 10, 2);
                $t->decimal('discount', 10, 2)->default(0);
                $t->decimal('total', 10, 2);
                $t->string('coupon_code')->nullable();
                $t->string('payment_method');
                $t->string('payment_status')->default('pending');
                $t->string('status')->default('placed');
                $t->timestamps();
            });
        } if (! Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $t) {
                $t->id();
                $t->foreignId('order_id')->constrained()->cascadeOnDelete();
                $t->string('product_name');
                $t->decimal('unit_price', 10, 2);
                $t->unsignedInteger('quantity');
                $t->decimal('line_total', 10, 2);
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
