<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            if (! Schema::hasColumn('orders', 'stripe_session_id')) {
                $t->string('stripe_session_id')->nullable()->unique();
            } if (! Schema::hasColumn('orders', 'stripe_payment_intent')) {
                $t->string('stripe_payment_intent')->nullable()->unique();
            }
        });
    }

    public function down(): void {}
};
