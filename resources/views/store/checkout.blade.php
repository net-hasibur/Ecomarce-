@extends('layouts.store') @section('content')
    <section class="mx-auto grid max-w-5xl gap-10 px-5 py-14 lg:grid-cols-[1fr_320px]">
        <form method="POST" action="{{ route('checkout.store') }}" class="rounded-2xl bg-white p-7 shadow-sm">@csrf<h1
                class="text-3xl font-black">Checkout</h1>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach (['customer_name' => 'Full name', 'email' => 'Email address', 'phone' => 'Phone'] as $field => $label)
                    <label
                        class="text-sm font-bold {{ $field === 'phone' ? 'sm:col-span-2' : '' }}">{{ $label }}<input
                            class="mt-1 w-full rounded-xl border p-3" name="{{ $field }}" value="{{ old($field) }}"
                            required></label>
                @endforeach
                <label class="text-sm font-bold sm:col-span-2">
                    Delivery address
                    <textarea class="mt-1 w-full rounded-xl border p-3" name="address" required>{{ old('address') }}</textarea>
                </label>
            </div>
            <fieldset class="mt-7">
                <legend class="font-bold">Payment method</legend>
                <div class="mt-3 grid gap-3">
                    @foreach (['cod' => 'Cash on delivery', 'sslcommerz' => 'SSLCommerz', 'stripe' => 'Stripe (international)'] as $value => $label)
                        <label class="rounded-xl border p-4"><input required name="payment_method"
                                value="{{ $value }}" type="radio" @checked(old('payment_method', 'cod') === $value)>
                            <b>{{ $label }}</b></label>
                    @endforeach
                </div>
            </fieldset><button class="mt-7 rounded-xl bg-orange-500 px-6 py-3 font-bold">Place order</button>
        </form>
        <aside class="h-fit rounded-2xl bg-orange-50 p-6">
            <h2 class="text-xl font-bold">Total due</h2>
            <p class="mt-3 text-3xl font-black">৳{{ number_format($total, 2) }}</p>
            <p class="mt-5 text-sm text-slate-600">Coupon saving: ৳{{ number_format($discount, 2) }}</p>
        </aside>
    </section>
@endsection
