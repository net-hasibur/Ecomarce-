@extends('layouts.store') @section('content')
    <section class="bg-slate-950 text-white">
        <div class="mx-auto max-w-6xl px-5 py-24">
            <p class="mb-4 text-sm font-bold uppercase tracking-[.25em] text-orange-400">Everyday essentials</p>
            <h1 class="max-w-3xl text-5xl font-black leading-tight">Objects made for the rhythm of real life.</h1><a
                href="{{ route('shop') }}" class="mt-8 inline-block rounded-full bg-orange-500 px-6 py-3 font-bold">Explore
                collection</a>
        </div>
    </section>
    <section class="mx-auto max-w-6xl px-5 py-16">
        <div class="mb-8 flex justify-between">
            <h2 class="text-3xl font-black">New arrivals</h2><a href="{{ route('shop') }}"
                class="font-semibold text-orange-600">View all →</a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($products as $product)
                <article class="group rounded-2xl bg-white p-4 shadow-sm"><a href="{{ route('products.show', $product) }}">
                        <div class="flex aspect-square items-center justify-center rounded-xl bg-orange-50 text-5xl">
                            {{ $product->image ?: '✦' }}</div>
                        <h3 class="mt-4 font-bold">{{ $product->name }}</h3>
                        <p class="mt-1 font-semibold text-orange-600">৳{{ number_format($product->price, 2) }}</p>
                </a></article>@empty<p>Add products from your database to begin.</p>
            @endforelse
        </div>
    </section>
@endsection
