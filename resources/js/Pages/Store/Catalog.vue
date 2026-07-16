<script setup>
import Shell from '../../Components/Shell.vue';
import { Link } from '@inertiajs/vue3';

defineProps({ products: Object });
</script>

<template>
    <Shell>
        <section class="border-b border-slate-200 bg-white">
            <div class="mx-auto max-w-6xl px-5 py-12 sm:py-16">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-orange-500">The collection</p>
                <h1 class="mt-2 text-4xl font-black sm:text-5xl">Designed to be used.</h1>
                <p class="mt-4 max-w-xl text-slate-500">Browse every piece in the Luma range — built to last and made for daily life.</p>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-5 py-12 sm:py-16">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <Link v-for="p in products.data" :key="p.id" :href="`/products/${p.slug}`"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden bg-stone-100">
                        <img v-if="p.image_path" :src="`/storage/${p.image_path}`" :alt="p.name"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <span v-else class="text-sm font-semibold text-slate-400">No image uploaded</span>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="text-lg font-bold leading-snug group-hover:text-orange-600">{{ p.name }}</h2>
                        <p class="mt-auto pt-3 text-xl font-black text-slate-900">৳{{ p.price }}</p>
                    </div>
                </Link>
            </div>

            <p v-if="!products.data.length" class="py-16 text-center text-slate-500">No products available right now.</p>

            <div v-if="products.links && products.data.length" class="mt-12 flex flex-wrap justify-center gap-1">
                <template v-for="(link, i) in products.links" :key="i">
                    <Link v-if="link.url" :href="link.url"
                        class="flex h-10 min-w-10 items-center justify-center rounded-lg px-3 text-sm font-bold transition"
                        :class="link.active ? 'bg-slate-950 text-white' : 'border border-slate-200 bg-white text-slate-600 hover:border-orange-300 hover:text-orange-600'"
                        v-html="link.label" />
                    <span v-else
                        class="flex h-10 min-w-10 items-center justify-center rounded-lg px-3 text-sm font-bold text-slate-300"
                        v-html="link.label" />
                </template>
            </div>
        </section>
    </Shell>
</template>
