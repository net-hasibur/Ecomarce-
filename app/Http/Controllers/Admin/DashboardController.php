<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->take(8)->get();

        return Inertia::render('Admin/Dashboard', ['metrics' => ['revenue' => (float) Order::where('payment_status', 'paid')->sum('total'), 'pending' => Order::whereIn('status', ['pending', 'processing'])->count(), 'lowStock' => Product::where('stock', '<=', 5)->count(), 'activeCoupons' => Coupon::where('is_active', true)->count()], 'orders' => $orders, 'lowStock' => Product::where('stock', '<=', 5)->orderBy('stock')->take(5)->get(['id', 'name', 'stock'])]);
    }

    public function updateOrder(Request $r, Order $order)
    {
        $order->update($r->validate(['status' => 'required|in:pending,processing,shipped,delivered']));

        return back()->with('success', 'Order fulfilment status updated.');
    }
}
