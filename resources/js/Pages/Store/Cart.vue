<script setup>
import Shell from '../../Components/Shell.vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage();
const props = defineProps({ cart: Object, subtotal: Number, discount: Number, tax: Number, total: Number, coupon: Object });
const code = ref(props.coupon?.code || '');

const setQty = (i, q) => router.patch(`/cart/${i.id}`, { quantity: Math.max(1, q) }, { preserveScroll: true });
const update = (i, e) => setQty(i, parseInt(e.target.value) || 1);
const remove = i => router.delete(`/cart/${i.id}`, { preserveScroll: true });
const coupon = () => router.post('/coupon', { code: code.value }, { preserveScroll: true });

const isEmpty = computed(() => !Object.keys(props.cart).length);
</script>

<template>
    <Shell>
        <section class="mx-auto max-w-6xl px-5 py-12">
            <h1 class="text-4xl font-black">Your bag</h1>

            <div v-if="!isEmpty" class="mt-8 grid gap-8 lg:grid-cols-[1fr_360px]">
                <div class="space-y-4">
                    <article v-for="i in cart" :key="i.id"
                        class="flex items-center gap-4 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-orange-50 text-lg font-black text-orange-300">
                            {{ i.name.charAt(0) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <b class="block truncate">{{ i.name }}</b>
                            <p class="text-sm text-slate-500">৳{{ i.price }} each</p>
                            <button @click="remove(i)"
                                class="mt-1 text-sm font-semibold text-rose-500 hover:text-rose-700">Remove</button>
                        </div>
                        <div class="flex items-center rounded-lg border border-slate-200">
                            <button @click="setQty(i, i.quantity - 1)"
                                class="flex h-9 w-9 items-center justify-center font-bold text-slate-500 hover:text-slate-900">−</button>
                            <input :value="i.quantity" @change="update(i, $event)" type="number" min="1"
                                class="w-10 border-0 bg-transparent p-0 text-center font-bold focus:outline-none">
                            <button @click="setQty(i, i.quantity + 1)"
                                class="flex h-9 w-9 items-center justify-center font-bold text-slate-500 hover:text-slate-900">+</button>
                        </div>
                        <div class="w-20 text-right font-bold">৳{{ (i.price * i.quantity).toFixed(2) }}</div>
                    </article>

                    <Link href="/shop" class="inline-flex items-center gap-1 text-sm font-semibold text-slate-500 hover:text-orange-600">
                        ← Continue shopping
                    </Link>
                </div>

                <aside class="h-fit rounded-2xl bg-slate-950 p-6 text-white">
                    <h2 class="text-lg font-bold">Order summary</h2>

                    <form @submit.prevent="coupon" class="mt-5">
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Have a coupon?</label>
                        <div class="flex gap-2">
                            <input v-model="code" placeholder="Enter code"
                                class="min-w-0 flex-1 rounded-lg bg-white px-3 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-orange-400">
                            <button class="rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-black whitespace-nowrap hover:bg-orange-400">Apply</button>
                        </div>
                        <p v-if="page.props.errors?.code" class="mt-2 text-sm text-rose-300">{{ page.props.errors.code }}</p>
                        <p v-else class="mt-2 text-xs text-slate-400">The discount is applied before VAT.</p>
                    </form>

                    <div class="mt-6 space-y-3 border-t border-white/10 pt-5 text-sm">
                        <p class="flex justify-between"><span class="text-slate-300">Subtotal</span><span>৳{{ subtotal.toFixed(2) }}</span></p>
                        <p v-if="coupon && discount" class="flex justify-between text-emerald-300">
                            <span>Coupon {{ coupon.code }}</span><span>−৳{{ discount.toFixed(2) }}</span>
                        </p>
                        <p class="flex justify-between text-slate-300"><span>VAT (5%)</span><span>৳{{ tax.toFixed(2) }}</span></p>
                        <p class="flex justify-between border-t border-white/10 pt-3 text-lg font-black">
                            <span>Total</span><span>৳{{ total.toFixed(2) }}</span>
                        </p>
                    </div>

                    <Link href="/checkout"
                        class="mt-6 block rounded-xl bg-orange-500 py-3.5 text-center font-bold transition hover:bg-orange-400">
                        Proceed to checkout
                    </Link>
                </aside>
            </div>

            <div v-else class="mt-10 flex flex-col items-center rounded-2xl border border-dashed border-slate-200 bg-white py-20 text-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-orange-50 text-orange-400">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" /></svg>
                </div>
                <p class="mt-5 text-lg font-bold">Your bag is empty</p>
                <p class="mt-1 text-sm text-slate-500">Looks like you haven't added anything yet.</p>
                <Link href="/shop" class="mt-6 rounded-full bg-slate-950 px-6 py-3 font-bold text-white hover:bg-slate-800">Shop now</Link>
            </div>
        </section>
    </Shell>
</template>
