<script setup>
import Shell from '../../Components/Shell.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({ subtotal: Number, total: Number, discount: Number, tax: Number, coupon: Object });

const form = useForm({ customer_name: '', email: '', phone: '', address: '', payment_method: 'cod' });
const submit = () => form.post('/checkout');

const methods = [
    ['cod', 'Cash on delivery', 'Pay when your order arrives at your door.'],
    ['stripe', 'Card payment', 'Secure hosted checkout via Stripe.'],
];
</script>

<template>
    <Shell>
        <section class="mx-auto max-w-6xl px-5 py-12">
            <div class="grid gap-10 lg:grid-cols-[1fr_360px]">
                <form @submit.prevent="submit" class="rounded-2xl border border-slate-100 bg-white p-7 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-widest text-orange-500">Secure checkout</p>
                    <h1 class="mt-2 text-3xl font-black">A few final details</h1>

                    <div class="mt-7 space-y-5">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Full name</label>
                            <input v-model="form.customer_name" placeholder="Jane Doe"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                            <p v-if="form.errors.customer_name" class="mt-1 text-sm text-rose-500">{{ form.errors.customer_name }}</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
                                <input v-model="form.email" type="email" placeholder="jane@example.com"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                                <p v-if="form.errors.email" class="mt-1 text-sm text-rose-500">{{ form.errors.email }}</p>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Phone</label>
                                <input v-model="form.phone" placeholder="+880 1XXX-XXXXXX"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                                <p v-if="form.errors.phone" class="mt-1 text-sm text-rose-500">{{ form.errors.phone }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Delivery address</label>
                            <textarea v-model="form.address" rows="3" placeholder="Street, city, postal code"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100"></textarea>
                            <p v-if="form.errors.address" class="mt-1 text-sm text-rose-500">{{ form.errors.address }}</p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Payment method</label>
                            <div class="grid gap-3">
                                <label v-for="[id, name, note] in methods" :key="id"
                                    class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition"
                                    :class="form.payment_method === id ? 'border-orange-400 bg-orange-50/60 ring-2 ring-orange-100' : 'border-slate-200 hover:border-slate-300'">
                                    <input v-model="form.payment_method" type="radio" :value="id" class="mt-1 accent-orange-500">
                                    <span>
                                        <b class="block">{{ name }}</b>
                                        <span class="text-sm text-slate-500">{{ note }}</span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" :disabled="form.processing"
                        class="mt-7 w-full rounded-xl bg-slate-950 px-6 py-3.5 font-bold text-white transition hover:bg-slate-800 disabled:opacity-60">
                        {{ form.processing ? 'Placing order…' : 'Place secure order' }}
                    </button>
                </form>

                <aside class="h-fit rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold">Order summary</h2>
                    <div class="mt-5 space-y-3 text-sm">
                        <p class="flex justify-between"><span class="text-slate-500">Subtotal</span><span class="font-semibold">৳{{ subtotal.toFixed(2) }}</span></p>
                        <p v-if="coupon && discount" class="flex justify-between text-emerald-600">
                            <span>Coupon {{ coupon.code }}</span><span>−৳{{ discount.toFixed(2) }}</span>
                        </p>
                        <p class="flex justify-between"><span class="text-slate-500">VAT (5%)</span><span class="font-semibold">৳{{ tax.toFixed(2) }}</span></p>
                    </div>
                    <div class="mt-5 flex items-end justify-between border-t border-slate-100 pt-5">
                        <span class="font-bold">Total due</span>
                        <span class="text-3xl font-black">৳{{ total.toFixed(2) }}</span>
                    </div>
                    <p class="mt-4 flex items-center gap-2 text-xs text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                        Your payment information is encrypted and secure.
                    </p>
                </aside>
            </div>
        </section>
    </Shell>
</template>
