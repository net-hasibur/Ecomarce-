<script
    setup>    import Shell from '../../../Components/Shell.vue'; import { Link, router } from '@inertiajs/vue3'; defineProps({ products: Object }); const del = id => { if (confirm('Delete this product?')) router.delete(`/admin/products/${id}`) }</script>
<template>
    <Shell>
        <section class="mx-auto max-w-6xl px-5 py-14">
            <div class="flex justify-between">
                <div>
                    <p class="font-bold uppercase tracking-widest text-orange-500">Catalog manager</p>
                    <h1 class="text-4xl font-black">Products</h1>
                </div>
                <Link href="/admin/products/create" class="rounded-xl bg-slate-950 px-4 py-3 font-bold text-white">Add
                    product</Link>
            </div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article v-for="p in products.data" class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex aspect-video items-center justify-center overflow-hidden rounded-xl bg-slate-100">
                        <img v-if="p.image_path" :src="`/storage/${p.image_path}`" :alt="p.name"
                            class="h-full w-full object-cover"><span v-else class="text-sm text-slate-500">No image
                            uploaded</span>
                    </div><b class="mt-4 block text-lg">{{ p.name }}</b>
                    <p class="text-orange-600">৳{{ p.price }} · {{ p.stock }} in stock</p>
                    <div class="mt-4">
                        <Link :href="`/admin/products/${p.id}/edit`" class="text-orange-600">Edit</Link><button
                            @click="del(p.id)" class="ml-4 text-rose-600">Delete</button>
                    </div>
                </article>
            </div>
        </section>
    </Shell>
</template>
