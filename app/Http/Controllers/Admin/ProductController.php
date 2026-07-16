<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Products/Index', ['products' => Product::latest()->paginate(20)]);
    }

    public function create()
    {
        return Inertia::render('Admin/Products/Form', ['product' => new Product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        Product::create($this->data($r));

        return redirect()->route('admin.products.index')->with('success', 'Product added to storefront.');
    }

    public function edit(Product $product)
    {
        return Inertia::render('Admin/Products/Form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $r, Product $product)
    {
        $product->update($this->data($r, $product));

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    private function data(Request $r, ?Product $product = null): array
    {
        $d = $r->validate(['name' => 'required|string|max:160', 'slug' => 'nullable|max:180|alpha_dash|unique:products,slug,'.($product?->id), 'description' => 'nullable|string', 'price' => 'required|numeric|min:0', 'stock' => 'required|integer|min:0', 'category_id' => 'required|exists:categories,id', 'image' => 'nullable|string|max:12', 'image_file' => 'nullable|image|max:4096', 'is_active' => 'nullable|boolean']);
        if ($r->hasFile('image_file')) {
            $d['image_path'] = $r->file('image_file')->store('products', 'public');
        }unset($d['image_file']);
        $d['slug'] = $d['slug'] ?: Str::slug($d['name']);
        $d['is_active'] = $r->boolean('is_active');

        return $d;
    }
}
