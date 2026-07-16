<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CartController extends Controller
{
    private function cart(): array
    {
        $raw = session('cart', []);
        $cart = [];
        foreach ($raw as $key => $item) {
            if (! is_array($item)) {
                continue;
            }
            $id = $item['id'] ?? $item['product_id'] ?? $key;
            $product = Product::find($id);
            if (! $product) {
                continue;
            }
            $quantity = max(1, (int) ($item['quantity'] ?? $item['qty'] ?? 1));
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'quantity' => min($product->stock, $quantity),
            ];
        }
        if ($cart !== $raw) {
            session(['cart' => $cart]);
        }

        return $cart;
    }

    public function index()
    {
        return Inertia::render('Store/Cart', $this->summary());
    }

    public function add(Request $r, Product $product)
    {
        $qty = max(1, (int) $r->input('quantity', 1));
        $cart = $this->cart();
        $cart[$product->id] = ['id' => $product->id, 'name' => $product->name, 'price' => (float) $product->price, 'quantity' => min($product->stock, ($cart[$product->id]['quantity'] ?? 0) + $qty)];
        session(['cart' => $cart]);

        return back()->with('success', "{$product->name} added to your bag.");
    }

    public function update(Request $r, Product $product)
    {
        $cart = $this->cart();
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = min($product->stock, max(1, (int) $r->quantity));
        } session(['cart' => $cart]);

        return back();
    }

    public function remove(Product $product)
    {
        $cart = $this->cart();
        unset($cart[$product->id]);
        session(['cart' => $cart, 'coupon' => null]);

        return back();
    }

    public function coupon(Request $r)
    {
        $subtotal = $this->summary()['subtotal'];
        $coupon = Coupon::where('code', strtoupper(trim($r->code)))->first();
        if (! $coupon || ! $coupon->validFor($subtotal)) {
            session()->forget('coupon');

            return back()->withErrors(['code' => 'This code is unavailable or does not meet the order requirements.']);
        } session(['coupon' => $coupon->id]);

        return back()->with('success', 'Coupon applied — your saving is reflected below.');
    }

    public function summary(): array
    {
        $cart = $this->cart();
        $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
        $coupon = session('coupon') ? Coupon::find(session('coupon')) : null;
        if (! $coupon || ! $coupon->validFor($subtotal)) {
            $coupon = null;
        } $discount = $coupon ? $coupon->discountFor($subtotal) : 0;

        $tax = round(max(0, $subtotal - $discount) * 0.05, 2);

        return compact('cart', 'subtotal', 'coupon', 'discount', 'tax') + ['total' => max(0, $subtotal - $discount) + $tax];
    }
}
