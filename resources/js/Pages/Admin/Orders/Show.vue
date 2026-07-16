<script
    setup>    import Shell from '../../../Components/Shell.vue'; import { router, Link } from '@inertiajs/vue3'; const props = defineProps({ order: Object }); const setStatus = e => router.patch(`/admin/orders/${props.order.id}`, { status: e.target.value });</script>
<template>
    <Shell>
        <section class="mx-auto max-w-5xl px-5 py-14">
            <Link href="/admin/orders" class="font-bold text-orange-600">← All orders</Link>
            <div class="mt-5 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="font-bold uppercase tracking-widest text-orange-500">Order fulfilment</p>
                    <h1 class="mt-2 text-3xl font-black">{{ order.number || order.order_number }}</h1>
                </div><select :value="order.status" @change="setStatus"
                    class="rounded-xl border bg-white p-3 font-bold">
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                </select>
            </div>
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <article class="rounded-2xl bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-black">Delivery details</h2>
                    <p class="mt-4 font-bold">{{ order.customer_name }}</p>
                    <p class="mt-1 text-slate-600">{{ order.phone }}<br>{{ order.email }}<br>{{ order.address }}</p>
                </article>
                <article class="rounded-2xl bg-slate-950 p-6 text-white">
                    <h2 class="text-lg font-black">Payment</h2>
                    <p class="mt-4 capitalize">{{ order.payment_method }} · {{ order.payment_status }}</p>
                    <p class="mt-2 text-3xl font-black">৳{{ order.total }}</p>
                    <p class="mt-1 text-sm text-slate-400">Order status: {{ order.status }}</p>
                </article>
            </div>
            <article class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-black">Items to pack</h2>
                <div v-for="item in order.items" class="flex justify-between border-b py-4 last:border-0">
                    <span><b>{{ item.product_name }}</b> <span class="text-slate-500">×
                            {{ item.quantity }}</span></span><b>৳{{ item.line_total }}</b>
                </div>
                <div class="ml-auto mt-5 max-w-xs space-y-2">
                    <p class="flex justify-between"><span>Subtotal</span><span>৳{{ order.subtotal }}</span></p>
                    <p class="flex justify-between"><span>Discount</span><span>−৳{{ order.discount }}</span></p>
                    <p class="flex justify-between"><span>VAT</span><span>৳{{ order.tax }}</span></p>
                    <p class="flex justify-between border-t pt-3 text-lg font-black">
                        <span>Total</span><span>৳{{ order.total }}</span>
                    </p>
                </div>
            </article>
        </section>
    </Shell>
</template>
