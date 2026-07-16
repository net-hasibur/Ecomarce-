<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
        } if (! Schema::hasColumn('orders', 'tax')) {
            Schema::table('orders', fn (Blueprint $t) => $t->decimal('tax', 10, 2)->default(0));
        } if (! Schema::hasColumn('order_items', 'product_id')) {
            Schema::table('order_items', fn (Blueprint $t) => $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete());
        }
    }

    public function down(): void {}
};
