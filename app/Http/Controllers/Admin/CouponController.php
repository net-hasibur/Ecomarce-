<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CouponController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Coupons/Index', ['coupons' => Coupon::latest()->paginate(15)]);
    }

    public function create()
    {
        return Inertia::render('Admin/Coupons/Form', ['coupon' => new Coupon]);
    }

    public function store(Request $r)
    {
        Coupon::create($this->data($r));

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created.');
    }

    public function edit(Coupon $coupon)
    {
        return Inertia::render('Admin/Coupons/Form', compact('coupon'));
    }

    public function update(Request $r, Coupon $coupon)
    {
        $coupon->update($this->data($r));

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return back()->with('success', 'Coupon deleted.');
    }

    private function data(Request $r): array
    {
        return $r->validate(['code' => 'required|max:40|alpha_dash|unique:coupons,code,'.($r->coupon?->id), 'type' => 'required|in:flat,percentage', 'value' => 'required|numeric|min:0', 'minimum_order' => 'nullable|numeric|min:0', 'usage_limit' => 'nullable|integer|min:1', 'expires_at' => 'nullable|date', 'is_active' => 'nullable|boolean']) + ['is_active' => $r->boolean('is_active')];
    }
}
