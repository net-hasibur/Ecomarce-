@extends('layouts.store') @section('content')
    <section class="mx-auto max-w-6xl px-5 py-14">
        <div class="flex items-center justify-between">
            <div>
                <p class="font-bold uppercase tracking-widest text-orange-500">Admin panel</p>
                <h1 class="text-4xl font-black">Coupons</h1>
            </div><a class="rounded-xl bg-slate-950 px-4 py-3 font-bold text-white"
                href="{{ route('admin.coupons.create') }}">New coupon</a>
        </div>
        <div class="mt-8 overflow-hidden rounded-2xl bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-4">Code</th>
                        <th>Discount</th>
                        <th>Usage</th>
                        <th>Expiry</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($coupons as $coupon)
                        <tr class="border-t">
                            <td class="p-4 font-bold">{{ $coupon->code }} <span
                                    class="ml-2 text-xs {{ $coupon->is_active ? 'text-emerald-600' : 'text-rose-600' }}">{{ $coupon->is_active ? 'ACTIVE' : 'INACTIVE' }}</span>
                            </td>
                            <td>{{ $coupon->type === 'percentage' ? $coupon->value . '%' : '৳' . $coupon->value }}</td>
                            <td>{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }}</td>
                            <td>{{ $coupon->expires_at?->format('d M Y') ?? 'No expiry' }}</td>
                            <td><a class="text-orange-600" href="{{ route('admin.coupons.edit', $coupon) }}">Edit</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
