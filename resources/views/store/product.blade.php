@extends('layouts.store') @section('content')
    <section class="mx-auto grid max-w-5xl gap-12 px-5 py-16 md:grid-cols-2">
        <div class="flex aspect-square items-center justify-center rounded-3xl bg-orange-50 text-8xl">
            {{ $product->image ?: '✦' }}</div>
        <div><a href="{{ route('shop') }}" class="text-sm font-bold text-orange-600">← Back to shop</a>
            <h1 class="mt-5 text-4xl font-black">{{ $product->name }}</h1>
            <p class="mt-4 text-2xl font-bold text-orange-600">৳{{ number_format($product->price, 2) }}</p>
            <p class="mt-6 leading-7 text-slate-600">{{ $product->description }}</p>
            <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-8 flex gap-3">@csrf<input name="quantity"
                    type="number" min="1" max="{{ $product->stock }}" value="1"
                    class="w-20 rounded-xl border p-3"><button
                    class="rounded-xl bg-slate-950 px-6 py-3 font-bold text-white"
                    @disabled(!$product->stock)>{{ $product->stock ? 'Add to bag' : 'Sold out' }}</button></form>
        </div>
    </section>
@endsection
