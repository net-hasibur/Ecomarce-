<script setup>
import Shell from '../../../Components/Shell.vue';
import { useForm } from '@inertiajs/vue3';
const props = defineProps({ coupon: Object });
const form = useForm({ code: props.coupon.code || '', type: props.coupon.type || 'percentage', value: props.coupon.value || '', minimum_order: props.coupon.minimum_order || 0, usage_limit: props.coupon.usage_limit || '', expires_at: props.coupon.expires_at?.slice(0, 10) || '', is_active: props.coupon.is_active ?? true });
const save = () => props.coupon.id ? form.put(`/admin/coupons/${props.coupon.id}`) : form.post('/admin/coupons');
</script>
<template>
    <Shell>
        <section class="mx-auto max-w-2xl px-5 py-14">
            <p class="font-bold uppercase tracking-widest text-orange-500">Coupon studio</p>
            <h1 class="mt-2 text-3xl font-black">{{ coupon.id ? 'Edit coupon' : 'Create coupon' }}</h1>
            <form @submit.prevent="save" class="mt-7 grid gap-5 rounded-2xl bg-white p-7 shadow-sm"><label
                    class="grid gap-1 text-sm font-bold">Coupon code<input v-model="form.code"
                        class="rounded-xl border p-3 font-mono" placeholder="e.g. EID20"><span v-if="form.errors.code"
                        class="text-rose-600">{{ form.errors.code }}</span></label>
                <div class="grid gap-5 sm:grid-cols-2"><label class="grid gap-1 text-sm font-bold">Discount type<select
                            v-model="form.type" class="rounded-xl border p-3">
                            <option value="percentage">Percentage (%)</option>
                            <option value="flat">Flat amount (৳)</option>
                        </select></label><label class="grid gap-1 text-sm font-bold">Discount value<input
                            v-model="form.value" class="rounded-xl border p-3" type="number" min="0" step=".01"
                            placeholder="10"></label></div>
                <div class="rounded-xl border border-orange-100 bg-orange-50 p-4"><label
                        class="grid gap-1 text-sm font-bold text-slate-900">Required order amount (৳)<input
                            v-model="form.minimum_order" class="rounded-xl border bg-white p-3" type="number" min="0"
                            step=".01" placeholder="0"><span class="font-normal text-slate-600">The buyer must have this
                            subtotal or more before this coupon can be applied. Use 0 to allow every
                            order.</span></label></div>
                <div class="grid gap-5 sm:grid-cols-2"><label class="grid gap-1 text-sm font-bold">Usage limit<input
                            v-model="form.usage_limit" class="rounded-xl border p-3" type="number" min="1"
                            placeholder="Leave blank for unlimited"></label><label
                        class="grid gap-1 text-sm font-bold">Expiry date<input v-model="form.expires_at"
                            class="rounded-xl border p-3" type="date"></label></div><label
                    class="text-sm font-bold"><input v-model="form.is_active" type="checkbox"> Coupon is active and can
                    be used</label><button class="rounded-xl bg-orange-500 px-5 py-3 font-bold"
                    :disabled="form.processing">Save coupon</button>
            </form>
        </section>
    </Shell>
</template>
