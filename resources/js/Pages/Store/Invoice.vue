<script
    setup>    import Shell from '../../Components/Shell.vue'; defineProps({ order: Object }); const download = () => window.print()</script>
<template>
    <Shell>
        <section class="mx-auto max-w-3xl px-5 py-14">
            <div class="mb-5 flex justify-end print:hidden"><button @click="download"
                    class="rounded-xl bg-slate-950 px-4 py-3 font-bold text-white">Download / save as PDF</button></div>
            <div class="rounded-3xl bg-white p-8 shadow-sm">
                <div class="flex justify-between border-b pb-6">
                    <div>
                        <h1 class="text-2xl font-black">luma<span class="text-orange-500">.</span></h1>
                        <p>Order {{ order.number }}</p>
                    </div><b class="uppercase text-emerald-600">{{ order.payment_status }}</b>
                </div>
                <div class="py-6 text-sm"><b>Bill to</b>
                    <p>{{ order.customer_name }} · {{ order.email }}<br>{{ order.address }}</p>
                    <p class="mt-3 capitalize text-slate-500">Payment: {{ order.payment_method.replace('_', ' ') }}</p>
                </div>
                <div v-for="item in order.items" class="flex justify-between border-t py-4"><span>{{ item.product_name
                        }}
                        × {{ item.quantity }}</span><b>৳{{ item.line_total }}</b></div>
                <div class="ml-auto mt-5 max-w-xs space-y-2">
                    <p class="flex justify-between"><span>Subtotal</span><span>৳{{ order.subtotal }}</span></p>
                    <p v-if="order.discount" class="flex justify-between text-emerald-600"><span>Coupon
                            {{ order.coupon_code }}</span><span>−৳{{ order.discount }}</span></p>
                    <p class="flex justify-between"><span>VAT (5%)</span><span>৳{{ order.tax }}</span></p>
                    <p class="flex justify-between border-t pt-3 text-lg font-black">
                        <span>Total</span><span>৳{{ order.total }}</span>
                    </p>
                </div>
            </div>
        </section>
    </Shell>
</template>
