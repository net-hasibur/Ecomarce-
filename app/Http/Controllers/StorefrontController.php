<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Inertia\Inertia;

class StorefrontController extends Controller
{
    public function home()
    {
        return Inertia::render('Store/Home', ['products' => Product::where('is_active', true)->latest()->take(8)->get()]);
    }

    public function catalog()
    {
        return Inertia::render('Store/Catalog', ['products' => Product::where('is_active', true)->paginate(12)]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return Inertia::render('Store/Product', ['product' => $product]);
    }
}
