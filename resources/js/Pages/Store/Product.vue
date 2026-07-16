<script setup>
import Shell from '../../Components/Shell.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({ product: Object });
const qty = ref(1);
const add = () => router.post(`/cart/${props.product.id}`, { quantity: qty.value }, { preserveScroll: true });
</script>

<template>
    <Shell>
        <section class="mx-auto max-w-6xl px-5 py-8">
            <nav class="flex items-center gap-2 text-sm text-slate-400">
                <Link href="/" class="hover:text-orange-600">Home</Link>
                <span>/</span>
                <Link href="/shop" class="hover:text-orange-600">Shop</Link>
                <span>/</span>
                <span class="text-slate-600">{{ product.name }}</span>
            </nav>
        </section>

        <section class="mx-auto grid max-w-6xl gap-10 px-5 pb-16 md:grid-cols-2">
            <div class="flex aspect-square items-center justify-center overflow-hidden rounded-3xl border border-slate-100 bg-stone-100">
                <img v-if="product.image_path" :src="`/storage/${product.image_path}`" :alt="product.name"
                    class="h-full w-full object-cover">
                <span v-else class="text-sm font-semibold text-slate-400">No image uploaded</span>
            </div>

            <div class="flex flex-col">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-orange-500">Product detail</p>
                <h1 class="mt-3 text-4xl font-black leading-tight">{{ product.name }}</h1>
                <p class="mt-4 text-3xl font-black text-slate-900">৳{{ product.price }}</p>

                <span v-if="product.stock"
                    class="mt-4 inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    In stock — {{ product.stock }} available
                </span>
                <span v-else
                    class="mt-4 inline-flex w-fit items-center gap-2 rounded-full bg-rose-50 px-3 py-1 text-sm font-semibold text-rose-700">
                    <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                    Sold out
                </span>

                <p class="mt-6 leading-relaxed text-slate-600">{{ product.description }}</p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <div v-if="product.stock" class="flex items-center rounded-xl border border-slate-200">
                        <button @click="qty = Math.max(1, qty - 1)"
                            class="flex h-12 w-12 items-center justify-center text-lg font-bold text-slate-500 hover:text-slate-900">−</button>
                        <span class="w-10 text-center font-bold">{{ qty }}</span>
                        <button @click="qty = Math.min(product.stock, qty + 1)"
                            class="flex h-12 w-12 items-center justify-center text-lg font-bold text-slate-500 hover:text-slate-900">+</button>
                    </div>

                    <button @click="add" :disabled="!product.stock"
                        class="flex-1 rounded-xl bg-slate-950 px-8 py-3.5 font-bold text-white transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:bg-slate-300">
                        {{ product.stock ? 'Add to bag' : 'Sold out' }}
                    </button>
                </div>

                <div class="mt-8 grid gap-3 border-t border-slate-100 pt-6 text-sm text-slate-500 sm:grid-cols-2">
                    <p class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                        Free delivery over ৳2,000
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        30-day easy returns
                    </p>
                </div>
            </div>
        </section>
    </Shell>
</template>
