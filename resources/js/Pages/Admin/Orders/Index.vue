<script
    setup>    import Shell from '../../../Components/Shell.vue'; import { router, Link } from '@inertiajs/vue3'; const props = defineProps({ orders: Object, filters: Object }); const search = e => router.get('/admin/orders', { search: e.target.value }, { preserveState: true, replace: true });</script>
<template>
    <Shell>
        <section class="mx-auto max-w-6xl px-5 py-14">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="font-bold uppercase tracking-widest text-orange-500">Admin panel</p>
                    <h1 class="text-4xl font-black">Orders</h1>
                </div><a href="/admin/products" class="rounded-xl bg-slate-950 px-4 py-3 font-bold text-white">Manage
                    products</a>
            </div><input :value="filters.search" @input="search" class="mt-7 w-full max-w-md rounded-xl border p-3"
                placeholder="Search order number or customer">
            <div class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm">
                <table class="w-full min-w-[760px] text-left">
                    <thead class="bg-slate-100 text-sm">
                        <tr>
                            <th class="p-4">Order</th>
                            <th>Customer</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="o in orders.data" class="border-t">
                            <td class="p-4 font-bold">{{ o.number || o.order_number }}</td>
                            <td>{{ o.customer_name || 'Legacy order' }}</td>
                            <td class="capitalize">{{ o.payment_method }} · {{ o.payment_status }}</td>
                            <td class="capitalize">{{ o.status }}</td>
                            <td>৳{{ o.total }}</td>
                            <td>
                                <Link :href="`/admin/orders/${o.id}`" class="font-bold text-orange-600">View order
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </Shell>
</template>
