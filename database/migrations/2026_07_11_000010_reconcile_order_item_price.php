<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('order_items', 'price')) {
            Schema::table('order_items', fn (Blueprint $t) => $t->decimal('price', 10, 2)->default(0));
        }
    }

    public function down(): void {}
};
