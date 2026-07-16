<script
    setup>    import Shell from '../../../Components/Shell.vue'; import { Link, router } from '@inertiajs/vue3'; defineProps({ coupons: Object }); const del = id => { if (confirm('Delete this coupon?')) router.delete(`/admin/coupons/${id}`) }</script>
<template>
    <Shell>
        <section class="mx-auto max-w-6xl px-5 py-14">
            <div class="flex justify-between">
                <div>
                    <p class="font-bold uppercase tracking-widest text-orange-500">Admin panel</p>
                    <h1 class="text-4xl font-black">Coupons</h1>
                </div>
                <Link href="/admin/coupons/create" class="rounded-xl bg-slate-950 px-4 py-3 font-bold text-white">New
                    coupon</Link>
            </div>
            <div class="mt-8 overflow-x-auto rounded-2xl bg-white shadow-sm">
                <table class="w-full min-w-[850px] text-left">
                    <thead class="bg-slate-100 text-sm">
                        <tr>
                            <th class="p-4">Code</th>
                            <th>Discount</th>
                            <th>Required order amount (৳)</th>
                            <th>Usage</th>
                            <th>Expiry</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="c in coupons.data" class="border-t">
                            <td class="p-4 font-bold">{{ c.code }}</td>
                            <td>{{ c.type === 'percentage' ? `${c.value}%` : `৳${c.value}` }}</td>
                            <td><span v-if="Number(c.minimum_order) > 0" class="font-semibold">৳{{
                                    Number(c.minimum_order).toFixed(2) }}</span><span v-else class="text-slate-500">No
                                    minimum</span></td>
                            <td>{{ c.used_count }} / {{ c.usage_limit || '∞' }}</td>
                            <td>{{ c.expires_at?.slice(0, 10) || 'No expiry' }}</td>
                            <td>
                                <Link :href="`/admin/coupons/${c.id}/edit`" class="text-orange-600">Edit</Link><button
                                    @click="del(c.id)" class="ml-3 text-rose-600">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </Shell>
</template>
