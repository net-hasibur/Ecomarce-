<script setup>
import Shell from '../../Components/Shell.vue';
import { Link, router } from '@inertiajs/vue3';
defineProps({ metrics: Object, orders: Array, lowStock: Array });
const change = (order, event) => router.patch(`/admin/orders/${order.id}`, { status: event.target.value }, { preserveScroll: true });
</script>
<template>
    <Shell>
        <section class="mx-auto max-w-6xl px-5 py-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="font-black uppercase tracking-[.2em] text-orange-500">Operations</p>
                    <h1 class="mt-2 text-4xl font-black">Store command centre</h1>
                    <p class="mt-2 text-slate-500">Prioritise fulfilment, inventory, and customer delivery.</p>
                </div><button @click="router.post('/admin/logout')"
                    class="rounded-lg border border-rose-200 px-3 py-2 text-sm font-bold text-rose-700">Sign
                    out</button>
            </div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <article class="rounded-2xl bg-slate-950 p-5 text-white">
                    <p class="text-sm text-slate-300">Confirmed revenue</p><b class="mt-2 block text-3xl">৳{{
                        metrics.revenue }}</b>
                    <p class="mt-3 text-xs text-slate-400">Paid Stripe orders</p>
                </article>
                <article class="rounded-2xl bg-orange-500 p-5 text-white">
                    <p class="text-sm text-orange-100">Needs fulfilment</p><b class="mt-2 block text-3xl">{{
                        metrics.pending }}</b>
                    <p class="mt-3 text-xs text-orange-100">Pending or processing</p>
                </article>
                <article class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Low-stock alerts</p><b class="mt-2 block text-3xl">{{
                        metrics.lowStock }}</b>
                    <Link href="/admin/products" class="mt-3 block text-xs font-bold text-orange-600">Open inventory →
                    </Link>
                </article>
                <article class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Active coupons</p><b class="mt-2 block text-3xl">{{
                        metrics.activeCoupons }}</b>
                    <Link href="/admin/coupons" class="mt-3 block text-xs font-bold text-orange-600">Manage offers →
                    </Link>
                </article>
            </div>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                <Link href="/admin/orders" class="rounded-2xl border bg-white p-5 hover:border-orange-300"><b>Fulfil
                        orders</b>
                    <p class="mt-1 text-sm text-slate-500">Open buyer details, packing list and address.</p>
                </Link>
                <Link href="/admin/products/create" class="rounded-2xl border bg-white p-5 hover:border-orange-300">
                    <b>Add a product</b>
                    <p class="mt-1 text-sm text-slate-500">Publish a new item with price, stock and category.</p>
                </Link>
                <Link href="/admin/coupons/create" class="rounded-2xl border bg-white p-5 hover:border-orange-300">
                    <b>Create an offer</b>
                    <p class="mt-1 text-sm text-slate-500">Set discount, expiry, usage and order minimum.</p>
                </Link>
            </div>
            <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
                <section class="rounded-3xl bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-black">Fulfilment queue</h2>
                            <p class="text-sm text-slate-500">Open an order to see exactly what to pack and where to
                                deliver it.</p>
                        </div>
                        <Link href="/admin/orders" class="font-bold text-orange-600">All orders →</Link>
                    </div>
                    <div class="mt-5 divide-y">
                        <div v-for="o in orders" :key="o.id"
                            class="flex flex-wrap items-center justify-between gap-3 py-4">
                            <div>
                                <Link :href="`/admin/orders/${o.id}`" class="font-bold hover:text-orange-600">{{
                                    o.number
                                    || o.order_number}}</Link>
                                <p class="text-sm text-slate-500">{{ o.customer_name || 'Legacy order' }} · ৳{{ o.total
                                    }} ·
                                    {{ o.payment_method }}</p>
                            </div>
                            <div class="flex items-center gap-3"><span class="text-xs font-bold uppercase"
                                    :class="o.payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600'">{{
                                    o.payment_status }}</span><select :value="o.status" @change="change(o, $event)"
                                    class="rounded-lg border p-2 text-sm">
                                    <option value="pending">Pending</option>
                                    <option value="processing">Processing</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="delivered">Delivered</option>
                                </select></div>
                        </div>
                        <p v-if="!orders.length" class="py-8 text-center text-slate-500">No orders yet.</p>
                    </div>
                </section>
                <aside class="rounded-3xl bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-black">Inventory alerts</h2>
                    <p class="mt-1 text-sm text-slate-500">Restock these items before they sell out.</p>
                    <div class="mt-5 space-y-3">
                        <div v-for="p in lowStock" :key="p.id"
                            class="flex items-center justify-between rounded-xl bg-rose-50 p-3"><span
                                class="font-semibold">{{ p.name }}</span><span
                                class="rounded-full bg-white px-2 py-1 text-xs font-bold text-rose-600">{{ p.stock }}
                                left</span></div>
                        <p v-if="!lowStock.length" class="rounded-xl bg-emerald-50 p-3 text-sm text-emerald-700">
                            Inventory looks healthy.</p>
                    </div>
                    <Link href="/admin/products" class="mt-5 block text-sm font-bold text-orange-600">View catalog →
                    </Link>
                </aside>
            </div>
        </section>
    </Shell>
</template>
