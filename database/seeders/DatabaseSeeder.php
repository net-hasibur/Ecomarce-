<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(['email' => 'admin@luma.test'], [
            'name' => 'Luma Admin', 'password' => Hash::make('password'), 'is_admin' => true,
        ]);
        User::firstOrCreate(['email' => 'test@example.com'], [
            'name' => 'Test User',
            'password' => Hash::make('password'),
        ]);
        if (! Schema::hasColumn('products', 'category_id')) {
            Product::upsert([
                ['name' => 'Canvas Carryall', 'slug' => 'canvas-carryall', 'description' => 'A generous everyday tote in durable canvas.', 'price' => 1850, 'image' => null, 'stock' => 20, 'is_active' => true],
                ['name' => 'Morning Mug', 'slug' => 'morning-mug', 'description' => 'A hand-finished cup for an unhurried start.', 'price' => 680, 'image' => null, 'stock' => 35, 'is_active' => true],
                ['name' => 'Desk Notes', 'slug' => 'desk-notes', 'description' => 'A soft-cover notebook for ideas in motion.', 'price' => 420, 'image' => null, 'stock' => 50, 'is_active' => true],
                ['name' => 'Soft Throw', 'slug' => 'soft-throw', 'description' => 'A lightweight layer for quiet evenings.', 'price' => 2450, 'image' => null, 'stock' => 12, 'is_active' => true],
            ], ['slug'], ['name', 'description', 'price', 'image', 'stock', 'is_active']);
        }
        Coupon::updateOrCreate(['code' => 'WELCOME10'], ['type' => 'percentage', 'value' => 10, 'minimum_order' => 0, 'usage_limit' => 100, 'is_active' => true]);
    }
}
