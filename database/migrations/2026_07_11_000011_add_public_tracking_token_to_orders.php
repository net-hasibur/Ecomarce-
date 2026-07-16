<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'public_token')) {
            Schema::table('orders', fn (Blueprint $t) => $t->string('public_token')->nullable()->unique());
        } DB::table('orders')->whereNull('public_token')->orderBy('id')->eachById(function ($order) {
            DB::table('orders')->where('id', $order->id)->update(['public_token' => Str::random(40)]);
        });
    }

    public function down(): void {}
};
