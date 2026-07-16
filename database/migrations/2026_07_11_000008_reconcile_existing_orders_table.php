<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            if (! Schema::hasColumn('orders', 'number')) {
                $t->string('number')->nullable()->unique();
            }
            if (! Schema::hasColumn('orders', 'customer_name')) {
                $t->string('customer_name')->nullable();
            }
            if (! Schema::hasColumn('orders', 'email')) {
                $t->string('email')->nullable();
            }
            if (! Schema::hasColumn('orders', 'phone')) {
                $t->string('phone')->nullable();
            }
            if (! Schema::hasColumn('orders', 'address')) {
                $t->text('address')->nullable();
            }
            if (! Schema::hasColumn('orders', 'subtotal')) {
                $t->decimal('subtotal', 10, 2)->default(0);
            }
            if (! Schema::hasColumn('orders', 'discount')) {
                $t->decimal('discount', 10, 2)->default(0);
            }
            if (! Schema::hasColumn('orders', 'tax')) {
                $t->decimal('tax', 10, 2)->default(0);
            }
            if (! Schema::hasColumn('orders', 'total')) {
                $t->decimal('total', 10, 2)->default(0);
            }
            if (! Schema::hasColumn('orders', 'coupon_code')) {
                $t->string('coupon_code')->nullable();
            }
            if (! Schema::hasColumn('orders', 'payment_method')) {
                $t->string('payment_method')->nullable();
            }
            if (! Schema::hasColumn('orders', 'payment_status')) {
                $t->string('payment_status')->default('pending');
            }
            if (! Schema::hasColumn('orders', 'status')) {
                $t->string('status')->default('placed');
            }
            if (! Schema::hasColumn('orders', 'stripe_session_id')) {
                $t->string('stripe_session_id')->nullable()->unique();
            }
            if (! Schema::hasColumn('orders', 'stripe_payment_intent')) {
                $t->string('stripe_payment_intent')->nullable()->unique();
            }
            if (! Schema::hasColumn('orders', 'created_at')) {
                $t->timestamp('created_at')->nullable();
            }
            if (! Schema::hasColumn('orders', 'updated_at')) {
                $t->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void {}
};
