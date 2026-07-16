<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $orders = Order::query()->when($r->search, fn ($q, $s) => $q->where('number', 'like', "%$s%")->orWhere('order_number', 'like', "%$s%")->orWhere('customer_name', 'like', "%$s%"))->latest()->paginate(20)->withQueryString();

        return Inertia::render('Admin/Orders/Index', ['orders' => $orders, 'filters' => $r->only('search')]);
    }

    public function show(Order $order)
    {
        return Inertia::render('Admin/Orders/Show', ['order' => $order->load('items')]);
    }
}
