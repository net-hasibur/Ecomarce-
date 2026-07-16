@extends('layouts.store') @section('content')
    <section class="mx-auto max-w-6xl px-5 py-14">
        <p class="font-bold uppercase tracking-widest text-orange-500">The collection</p>
        <h1 class="mt-2 text-4xl font-black">Designed to be used.</h1>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                <article class="rounded-2xl bg-white p-5 shadow-sm"><a href="{{ route('products.show', $product) }}">
                        <div class="flex aspect-[4/3] items-center justify-center rounded-xl bg-stone-100 text-5xl">
                            {{ $product->image ?: '✦' }}</div>
                        <h2 class="mt-4 text-lg font-bold">{{ $product->name }}</h2>
                        <p class="mt-1 text-orange-600">৳{{ number_format($product->price, 2) }}</p>
                    </a></article>
            @endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    </section>
@endsection
