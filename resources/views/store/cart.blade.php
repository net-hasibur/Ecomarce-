@extends('layouts.store') @section('content')<section class="mx-auto max-w-5xl px-5 py-14">
        <h1 class="text-4xl font-black">Your bag</h1>
        @if ($cart)
            <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_340px]">
                <div class="space-y-4">
                    @foreach ($cart as $item)
                        <div class="flex items-center justify-between rounded-2xl bg-white p-5">
                            <div>
                                <h2 class="font-bold">{{ $item['name'] }}</h2>
                                <p class="text-orange-600">৳{{ number_format($item['price'], 2) }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <form method="POST" action="{{ route('cart.update', $item['id']) }}">@csrf
                                    @method('PATCH')<input name="quantity" onchange="this.form.submit()"
                                        class="w-16 rounded border p-2" type="number" min="1"
                                        value="{{ $item['quantity'] }}"></form>
                                <form method="POST" action="{{ route('cart.remove', $item['id']) }}">@csrf
                                    @method('DELETE')<button class="text-sm text-rose-600">Remove</button></form>
                            </div>
                        </div>
                    @endforeach
                </div>
                <aside class="h-fit rounded-2xl bg-slate-950 p-6 text-white">
                    <h2 class="text-xl font-bold">Order summary</h2>
                    <form method="POST" action="{{ route('cart.coupon') }}" class="mt-5">@csrf<input name="code"
                            placeholder="Coupon code" class="w-full rounded-lg p-3 text-slate-900"><button
                            class="mt-2 text-sm font-bold text-orange-400">Apply code</button>
                        @error('code')
                            <p class="mt-2 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </form>
                    <dl class="mt-6 space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt>Subtotal</dt>
                            <dd>৳{{ number_format($subtotal, 2) }}</dd>
                        </div>
                        @if ($coupon)
                            <div class="flex justify-between text-emerald-300">
                                <dt>{{ $coupon->code }}</dt>
                                <dd>−৳{{ number_format($discount, 2) }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between border-t border-slate-700 pt-4 text-lg font-bold">
                            <dt>Total</dt>
                            <dd>৳{{ number_format($total, 2) }}</dd>
                        </div>
                    </dl><a href="{{ route('checkout') }}"
                        class="mt-6 block rounded-xl bg-orange-500 p-3 text-center font-bold">Checkout</a>
                </aside>
        </div>@else<p class="mt-6 text-slate-600">Your bag is empty. <a class="font-bold text-orange-600"
                    href="{{ route('shop') }}">Start shopping.</a></p>
        @endif
</section>@endsection
