<script setup>
import Shell from '../../Components/Shell.vue';
import { Link } from '@inertiajs/vue3';

defineProps({ products: Array });

const features = [
    ['Free delivery', 'On every order over ৳2,000', 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
    ['Secure payment', 'Cash on delivery or Stripe', 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z'],
    ['Easy returns', '14-day hassle-free returns', 'M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3'],
];
</script>

<template>
    <Shell>
        <section class="relative overflow-hidden bg-slate-950 text-white">
            <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-orange-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/4 h-80 w-80 rounded-full bg-orange-600/10 blur-3xl"></div>
            <div class="relative mx-auto max-w-6xl px-5 py-24 sm:py-32">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-bold uppercase tracking-[.2em] text-orange-300">
                    Everyday essentials
                </p>
                <h1 class="mt-6 max-w-3xl text-5xl font-black leading-[1.05] sm:text-6xl">
                    Objects made for the <span class="text-orange-400">rhythm</span> of real life.
                </h1>
                <p class="mt-6 max-w-xl text-lg text-slate-300">
                    A tightly edited collection of goods that are built to last and designed to be used, every single day.
                </p>
                <div class="mt-10 flex flex-wrap gap-3">
                    <Link href="/shop"
                        class="inline-flex items-center gap-2 rounded-full bg-orange-500 px-7 py-3.5 font-bold text-white shadow-lg shadow-orange-500/25 transition hover:bg-orange-400">
                        Explore collection
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </Link>
                    <Link href="/cart"
                        class="inline-flex items-center rounded-full border border-white/20 px-7 py-3.5 font-bold text-white transition hover:bg-white/10">
                        View bag
                    </Link>
                </div>
            </div>
        </section>

        <section class="border-b border-slate-200 bg-white">
            <div class="mx-auto grid max-w-6xl gap-6 px-5 py-8 sm:grid-cols-3">
                <div v-for="[title, note, icon] in features" :key="title" class="flex items-center gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-orange-50 text-orange-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" :d="icon" />
                        </svg>
                    </span>
                    <div>
                        <p class="font-bold">{{ title }}</p>
                        <p class="text-sm text-slate-500">{{ note }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-5 py-16 sm:py-20">
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.2em] text-orange-500">Fresh in</p>
                    <h2 class="mt-2 text-3xl font-black sm:text-4xl">New arrivals</h2>
                </div>
                <Link href="/shop" class="hidden shrink-0 text-sm font-bold text-slate-600 hover:text-orange-600 sm:inline-flex sm:items-center sm:gap-1">
                    View all
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </Link>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <Link v-for="p in products" :key="p.id" :href="`/products/${p.slug}`"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative flex aspect-square items-center justify-center overflow-hidden bg-orange-50">
                        <img v-if="p.image_path" :src="`/storage/${p.image_path}`" :alt="p.name"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <span v-else class="text-sm font-semibold text-slate-400">No image</span>
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <b class="font-bold leading-snug group-hover:text-orange-600">{{ p.name }}</b>
                        <span class="mt-auto pt-3 text-lg font-black text-slate-900">৳{{ p.price }}</span>
                    </div>
                </Link>
            </div>

            <p v-if="!products?.length" class="mt-10 text-center text-slate-500">No products yet. Check back soon.</p>
        </section>
    </Shell>
</template>
