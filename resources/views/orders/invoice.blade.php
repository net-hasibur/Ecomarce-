@extends('layouts.store') @section('content')
    <section class="mx-auto max-w-3xl px-5 py-14">
        <div class="rounded-3xl bg-white p-8 shadow-sm">
            <div class="flex justify-between border-b pb-8">
                <div>
                    <p class="text-2xl font-black">luma<span class="text-orange-500">.</span></p>
                    <p class="mt-2 text-sm text-slate-500">Order {{ $order->number }}</p>
                </div>
                <div class="text-right text-sm"><b class="uppercase text-emerald-600">{{ $order->status }}</b>
                    <p class="mt-2">{{ $order->created_at->format('d M Y') }}</p>
                </div>
            </div>
            <div class="grid gap-8 py-8 text-sm sm:grid-cols-2">
                <div><b>Bill to</b>
                    <p class="mt-2 text-slate-600">
                        {{ $order->customer_name }}<br>{{ $order->email }}<br>{{ $order->phone }}<br>{!! nl2br(e($order->address)) !!}
                    </p>
                </div>
                <div><b>Payment</b>
                    <p class="mt-2 capitalize text-slate-600">{{ str_replace('_', ' ', $order->payment_method) }} ·
                        {{ $order->payment_status }}</p>
                </div>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="border-y text-slate-500">
                    <tr>
                        <th class="py-3">Item</th>
                        <th>Qty</th>
                        <th class="text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="py-4 font-semibold">{{ $item->product_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-right">৳{{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <dl class="ml-auto mt-5 max-w-xs space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt>Subtotal</dt>
                    <dd>৳{{ number_format($order->subtotal, 2) }}</dd>
                </div>
                @if ($order->discount)
                    <div class="flex justify-between text-emerald-600">
                        <dt>Coupon {{ $order->coupon_code }}</dt>
                        <dd>−৳{{ number_format($order->discount, 2) }}</dd>
                    </div>
                @endif
                <div class="flex justify-between border-t pt-3 text-lg font-black">
                    <dt>Total</dt>
                    <dd>৳{{ number_format($order->total, 2) }}</dd>
                </div>
            </dl>
        </div>
    </section>
@endsection
