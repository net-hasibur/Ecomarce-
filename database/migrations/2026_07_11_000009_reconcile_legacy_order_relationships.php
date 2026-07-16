<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'user_id')) {
            Schema::table('orders', fn (Blueprint $t) => $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete());
        } Schema::table('order_items', function (Blueprint $t) {
            if (! Schema::hasColumn('order_items', 'product_name')) {
                $t->string('product_name')->nullable();
            } if (! Schema::hasColumn('order_items', 'unit_price')) {
                $t->decimal('unit_price', 10, 2)->default(0);
            } if (! Schema::hasColumn('order_items', 'line_total')) {
                $t->decimal('line_total', 10, 2)->default(0);
            }
        });
    }

    public function down(): void {}
};
